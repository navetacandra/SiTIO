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
        : (in_array($status, ["pending", "verification"], true)
            ? $status
            : "rejected");

    return '<div class="badge ' .
        e($class) .
        '">' .
        e(ucfirst($status)) .
        "</div>";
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
    page_start("Error");
    echo "<p>" . e($message) . "</p>\n";

    if ($back !== "") {
        echo '<p><a href="' . e($back) . '">Back</a></p>' . "\n";
    }

    page_end();
    exit();
}
