<?php declare(strict_types=1);

if (!defined("BASE_URL")) {
    define("BASE_URL", "/SiTIO");
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

/**
 * Ubah path lampiran menjadi URL yang bisa dibuka browser.
 * Path absolut (http://... atau /uploads/...) dipakai apa adanya,
 * path relatif diberi prefix BASE_URL.
 */
function media_url(string $path): string
{
    if ($path === "") {
        return "";
    }

    return preg_match("~^(https?://|/)~", $path) === 1
        ? $path
        : BASE_URL . "/" . ltrim($path, "/");
}

/**
 * Ambil nilai lama dari $_POST untuk repopulate form.
 * Sudah di-escape; aman dipakai di value="" maupun <textarea>.
 */
function old(string $field, mixed $alternative = null): string
{
    $value = $_POST[$field] ?? ($alternative ?? "");
    return e(is_scalar($value) ? (string) $value : "");
}

/**
 * Deteksi MIME asli sebuah file memakai finfo (server-side).
 */
function mime_type(string $path): string|false
{
    return (new finfo(FILEINFO_MIME_TYPE))->file($path);
}

function is_pdf(string $path): bool
{
    return mime_type($path) === "application/pdf";
}

function current_user_id(): ?string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $id = $_SESSION["user_id"] ?? null;
    return is_string($id) && $id !== "" ? $id : null;
}

/**
 * User login aktif dari session (di-cache per request).
 */
function auth_user(): ?array
{
    if (array_key_exists("auth_user", $GLOBALS)) {
        return $GLOBALS["auth_user"];
    }

    $id = current_user_id();

    if ($id === null) {
        return $GLOBALS["auth_user"] = null;
    }

    require_once __DIR__ . "/../models/User.php";
    $user = (new User())->find($id);

    if ($user === false || !$user["is_active"]) {
        unset($_SESSION["user_id"]);
        return $GLOBALS["auth_user"] = null;
    }

    return $GLOBALS["auth_user"] = $user;
}

function auth_role(): ?string
{
    $user = auth_user();
    return $user === null ? null : (string) $user["role"];
}

function is_admin(): bool
{
    return auth_role() === "admin";
}

function require_auth(): array
{
    $user = auth_user();

    if ($user === null) {
        redirect("/login");
    }

    return $user;
}

/**
 * @param list<string> $roles
 */
function require_role(array $roles): array
{
    $user = require_auth();

    if (!in_array($user["role"], $roles, true)) {
        abort_http(403);
    }

    return $user;
}

/**
 * Tampilkan halaman error HTTP memakai desain design/eror.
 */
function abort_http(int $code): never
{
    $errors = [
        403 => ["Unauthorized", "unauthorized.svg"],
        404 => ["NotFound", "notfound.svg"],
        405 => ["NotAllowed", "notAllowed.svg"],
    ];

    if (!isset($errors[$code])) {
        $code = 404;
    }

    [$message, $image] = $errors[$code];

    http_response_code($code);

    $back = BASE_URL . "/login";
    if (isset($GLOBALS["conn"]) && auth_user() !== null) {
        $back = BASE_URL . "/dashboard";
    }

    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width">';
    echo "<title>{$code} {$message} - SiTIO PNJ</title>";
    echo '<link rel="stylesheet" href="' . e(BASE_URL . "/style.css") . '">';
    echo '<link rel="icon" type="image/png" href="' .
        e(BASE_URL . "/logo.png") .
        '">';
    echo '</head><body><main class="error-page"><div class="error-container">';
    echo '<div class="error-image"><img src="' .
        e(BASE_URL . "/" . $image) .
        '" alt="' .
        e($code . " " . $message) .
        '"></div>';
    echo '<div class="error-content"><h1>' .
        e($code) .
        '</h1><p class="error-message">' .
        e($message) .
        "</p>";
    echo '<a href="' .
        e($back) .
        '" class="btn-back">GO BACK</a></div></div></main></body></html>';
    exit();
}

/**
 * Simpan satu file upload PDF ke storage. Mengembalikan path relatif.
 * Melempar RuntimeException bila file bukan PDF atau melebihi batas.
 */
function save_pdf_upload(
    array $file,
    string $relativeDir,
    int $maxBytes,
): string {
    if ((int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Failed to upload file.");
    }

    if ((int) ($file["size"] ?? 0) > $maxBytes) {
        $mb = rtrim(rtrim(number_format($maxBytes / 1048576, 2), "0"), ".");
        throw new RuntimeException("The file must be {$mb}MB or smaller.");
    }

    $tmpName = (string) ($file["tmp_name"] ?? "");
    if ($tmpName === "" || !is_uploaded_file($tmpName)) {
        throw new RuntimeException("Failed to upload file.");
    }

    if (!is_pdf($tmpName)) {
        throw new RuntimeException("The file must be a PDF file.");
    }

    $dir = dirname(__DIR__) . "/" . trim($relativeDir, "/");
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException("Failed to upload file.");
    }

    $fileName = bin2hex(random_bytes(16)) . ".pdf";
    if (!move_uploaded_file($tmpName, $dir . "/" . $fileName)) {
        throw new RuntimeException("Failed to upload file.");
    }

    return trim($relativeDir, "/") . "/" . $fileName;
}

function page_start(string $title): void
{
    if (!isset($GLOBALS["active"]) || $GLOBALS["active"] === "") {
        $path = (string) parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH);
        if (str_starts_with($path, BASE_URL)) {
            $path = substr($path, strlen(BASE_URL));
        }
        $segment = explode("/", trim($path, "/"))[0] ?? "";
        $GLOBALS["active"] = $segment;
    }

    $active = (string) ($GLOBALS["active"] ?? "");
    require __DIR__ . "/_layouts/header.php";
}

function page_end(): void
{
    require __DIR__ . "/_layouts/footer.php";
}

function status_badge(string $status): string
{
    $class = in_array($status, ["approved", "done"], true)
        ? "approved"
        : (in_array($status, ["pending", "verification", "revision"], true)
            ? $status
            : "rejected");

    return '<span class="badge ' .
        e($class) .
        '">' .
        e(ucfirst($status)) .
        "</span>";
}

function upload_icon_svg(): string
{
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        '<path d="M12 3v12"></path>' .
        '<path d="m17 8-5-5-5 5"></path>' .
        '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>' .
        "</svg>";
}

function file_icon_svg(): string
{
    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>' .
        '<polyline points="14 2 14 8 20 8"></polyline>' .
        '<line x1="16" y1="13" x2="8" y2="13"></line>' .
        '<line x1="16" y1="17" x2="8" y2="17"></line>' .
        "</svg>";
}

function date_display(?string $value): string
{
    if ($value === null || $value === "") {
        return "-";
    }

    $time = strtotime($value);
    return $time === false ? e($value) : date("d M Y", $time);
}

function require_post(): void
{
    if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
        http_response_code(405);
        exit("Method Not Allowed");
    }
}

function redirect(string $path): never
{
    header("Location: " . BASE_URL . $path);
    exit();
}

function fail_page(string $message, string $back = ""): never
{
    http_response_code(400);

    if (auth_user() === null) {
        $back = $back === "" ? BASE_URL . "/login" : $back;
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width">';
        echo "<title>Error - SiTIO PNJ</title>";
        echo '<link rel="stylesheet" href="' .
            e(BASE_URL . "/style.css") .
            '">';
        echo '</head><body><main class="error-page"><div class="error-container">';
        echo '<div class="error-content"><h1>400</h1>';
        echo '<p class="error-message">' . e($message) . "</p>";
        echo '<a href="' . e($back) . '" class="btn-back">GO BACK</a>';
        echo "</div></div></main></body></html>";
        exit();
    }

    page_start("Error");
    echo "<p>" . e($message) . "</p>\n";

    if ($back !== "") {
        echo '<p><a href="' . e($back) . '" class="back">Back</a></p>' . "\n";
    }

    page_end();
    exit();
}

// Tolak akses langsung ke file halaman; semua request harus lewat index.php.
if (!defined("SITIO_ENTRY")) {
    abort_http(404);
}
