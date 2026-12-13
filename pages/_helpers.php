<?php declare(strict_types=1);

if (!defined("BASE_URL")) {
    define("BASE_URL", "/SiTIO");
}

// File upload disimpan di luar web root agar tidak bisa diakses langsung.
if (!defined("UPLOAD_ROOT")) {
    define("UPLOAD_ROOT", dirname(__DIR__, 2) . "/sitio-uploads");
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

/**
 * Ubah path lampiran menjadi URL yang bisa dibuka browser.
 * Path http(s) dipakai apa adanya; path uploads/ disajikan lewat
 * route /files yang memeriksa login dan kepemilikan.
 */
function media_url(string $path): string
{
    if ($path === "") {
        return "";
    }

    if (preg_match("~^(https?://|/)~", $path) === 1) {
        return $path;
    }

    return BASE_URL . "/files?path=" . urlencode(ltrim($path, "/"));
}

/**
 * Path fisik file upload. File disimpan di UPLOAD_ROOT, di luar web root.
 */
function storage_path(string $path): string
{
    $path = str_replace("\\", "/", ltrim($path, "/"));

    if (!str_starts_with($path, "uploads/")) {
        throw new InvalidArgumentException("Invalid file path.");
    }

    return UPLOAD_ROOT . "/" . substr($path, strlen("uploads/"));
}

/**
 * Simpan ID pengajuan tamu (inbound / ticket) di session agar tamu bisa
 * melihat daftar, detail, dan lampiran miliknya tanpa perlu akun.
 */
function guest_remember_id(string $bucket, string $id): void
{
    if ($id === "") {
        return;
    }

    start_session();
    $ids = $_SESSION[$bucket] ?? [];
    if (!is_array($ids)) {
        $ids = [];
    }
    if (!in_array($id, $ids, true)) {
        $ids[] = $id;
        $_SESSION[$bucket] = $ids;
    }
}

/**
 * @return list<string>
 */
function guest_ids(string $bucket): array
{
    start_session();
    $ids = $_SESSION[$bucket] ?? [];
    return is_array($ids)
        ? array_values(array_filter(array_map("strval", $ids)))
        : [];
}

function guest_has_id(string $bucket, string $id): bool
{
    return $id !== "" && in_array($id, guest_ids($bucket), true);
}

/**
 * True bila tamu berhak membaca file upload milik inbound/ticket di session-nya.
 */
function guest_can_access_file(string $path): bool
{
    global $conn;

    $inboundIds = guest_ids("guest_inbound_ids");
    if ($inboundIds !== []) {
        $placeholders = implode(",", array_fill(0, count($inboundIds), "?"));
        $stmt = $conn->prepare(
            "SELECT 1 FROM inbound_requests
            WHERE deleted_at IS NULL
                AND inbound_request_id IN ({$placeholders})
                AND ? IN (loa_file, paspor_file, final_letter)
            LIMIT 1",
        );
        $stmt->execute([...$inboundIds, $path]);
        if ($stmt->fetchColumn() !== false) {
            return true;
        }
    }

    $ticketIds = guest_ids("guest_ticket_ids");
    if ($ticketIds !== []) {
        $placeholders = implode(",", array_fill(0, count($ticketIds), "?"));
        $stmt = $conn->prepare(
            "SELECT 1 FROM ticket_media tm
            JOIN tickets t ON t.ticket_id = tm.ticket_id
            WHERE tm.deleted_at IS NULL AND t.deleted_at IS NULL
                AND t.ticket_id IN ({$placeholders})
                AND tm.path = ?
            LIMIT 1",
        );
        $stmt->execute([...$ticketIds, $path]);
        if ($stmt->fetchColumn() !== false) {
            return true;
        }
    }

    start_session();
    $guestEmail = trim((string) ($_SESSION["guest_lookup_email"] ?? ""));
    if ($guestEmail !== "") {
        $stmt = $conn->prepare(
            "SELECT 1 FROM inbound_requests
            WHERE deleted_at IS NULL AND LOWER(email) = LOWER(?)
                AND ? IN (loa_file, paspor_file, final_letter)
            LIMIT 1",
        );
        $stmt->execute([$guestEmail, $path]);
        if ($stmt->fetchColumn() !== false) {
            return true;
        }

        $stmt = $conn->prepare(
            "SELECT 1 FROM ticket_media tm
            JOIN tickets t ON t.ticket_id = tm.ticket_id
            WHERE tm.deleted_at IS NULL AND t.deleted_at IS NULL
                AND LOWER(t.mail) = LOWER(?)
                AND tm.path = ?
            LIMIT 1",
        );
        $stmt->execute([$guestEmail, $path]);
        if ($stmt->fetchColumn() !== false) {
            return true;
        }
    }

    return false;
}

/**
 * True bila user berhak membaca file upload pada path tertentu.
 */
function can_access_file(string $path, array $user): bool
{
    global $conn;

    if (($user["role"] ?? "") === "admin") {
        return true;
    }

    $userId = (string) $user["user_id"];
    $email = (string) $user["email"];

    $queries = [
        [
            "SELECT 1 FROM paspor_dinas
            WHERE user_id = ? AND ? IN (
                family_card, birth_certificate, latest_school_certificate,
                formal_photo, sk_pns
            )",
            [$userId, $path],
        ],
        [
            "SELECT 1 FROM outbound_requests
            WHERE user_id = ? AND ? IN (loa_file, final_letter)",
            [$userId, $path],
        ],
        [
            "SELECT 1 FROM ticket_media tm
            JOIN tickets t ON t.ticket_id = tm.ticket_id
            WHERE tm.deleted_at IS NULL AND t.deleted_at IS NULL
                AND LOWER(t.mail) = LOWER(?) AND tm.path = ?",
            [$email, $path],
        ],
        [
            "SELECT 1 FROM reports r
            JOIN pdln p ON p.pdln_id = r.pdln_id
            WHERE r.file_path = ? AND p.deleted_at IS NULL
                AND (
                    p.created_by = ?
                    OR EXISTS (
                        SELECT 1 FROM pdln_participants pp
                        WHERE pp.pdln_id = p.pdln_id AND pp.user_id = ?
                    )
                )",
            [$path, $userId, $userId],
        ],
        [
            "SELECT 1 FROM pdln_documents d
            JOIN pdln p ON p.pdln_id = d.pdln_id
            WHERE d.file_path = ? AND p.deleted_at IS NULL
                AND (
                    p.created_by = ?
                    OR EXISTS (
                        SELECT 1 FROM pdln_participants pp
                        WHERE pp.pdln_id = p.pdln_id AND pp.user_id = ?
                    )
                )",
            [$path, $userId, $userId],
        ],
        // Inbound tidak punya kolom pemilik; cukup user login.
        [
            "SELECT 1 FROM inbound_requests
            WHERE ? IN (loa_file, paspor_file, final_letter)",
            [$path],
        ],
    ];

    foreach ($queries as [$sql, $params]) {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        if ($stmt->fetchColumn() !== false) {
            return true;
        }
    }

    return false;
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
    start_session();

    $id = $_SESSION["user_id"] ?? null;
    return is_string($id) && $id !== "" ? $id : null;
}

/**
 * Mulai session dengan cookie aman dan idle timeout 2 jam.
 */
function start_session(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"]),
        "path" => "/",
    ]);
    session_start();

    $timeout = 2 * 60 * 60;
    $last = (int) ($_SESSION["last_activity"] ?? 0);

    if ($last > 0 && time() - $last > $timeout) {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    $_SESSION["last_activity"] = time();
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
        redirect("/login?auth=required");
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
 * Simpan satu file upload dengan whitelist MIME dari fileinfo.
 * $allowedMimes memetakan MIME ke ekstensi, mis.
 * ["application/pdf" => "pdf", "image/png" => "png"].
 * Mengembalikan ["mime", "ext", "path", "absolute"].
 */
function save_upload(
    array $file,
    string $relativeDir,
    int $maxBytes,
    array $allowedMimes,
): array {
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

    $mime = mime_type($tmpName);
    if ($mime === false || !isset($allowedMimes[$mime])) {
        throw new RuntimeException("This file type is not allowed.");
    }

    $relative = trim($relativeDir, "/");
    if (!str_starts_with($relative, "uploads/")) {
        throw new RuntimeException("Invalid upload directory.");
    }

    $dir = UPLOAD_ROOT . "/" . substr($relative, strlen("uploads/"));
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException("Failed to upload file.");
    }

    $fileName = bin2hex(random_bytes(16)) . "." . $allowedMimes[$mime];
    $absolute = $dir . "/" . $fileName;
    if (!move_uploaded_file($tmpName, $absolute)) {
        throw new RuntimeException("Failed to upload file.");
    }

    return [
        "mime" => $mime,
        "ext" => $allowedMimes[$mime],
        "path" => $relative . "/" . $fileName,
        "absolute" => $absolute,
    ];
}

/**
 * Simpan satu file upload PDF ke storage. Mengembalikan path relatif.
 */
function save_pdf_upload(
    array $file,
    string $relativeDir,
    int $maxBytes,
): string {
    return save_upload($file, $relativeDir, $maxBytes, [
        "application/pdf" => "pdf",
    ])["path"];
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
    $class = match (true) {
        in_array($status, ["approved", "done", "waiting_pickup"], true)
            => "approved",
        in_array($status, ["pending", "waiting_submission"], true) => "pending",
        in_array($status, ["verification", "on_progress"], true)
            => "verification",
        $status === "revision" => "revision",
        default => "rejected",
    };

    return '<span class="badge ' .
        e($class) .
        '">' .
        e(ucwords(str_replace("_", " ", $status))) .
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

/**
 * Tampilkan pesan validasi; detail teknis (mis. PDOException) hanya di-log.
 */
function fail_throwable(Throwable $e, string $back = ""): never
{
    if ($e instanceof PDOException) {
        error_log((string) $e);
        fail_page(
            "The request could not be processed. Please try again.",
            $back,
        );
    }

    fail_page($e->getMessage(), $back);
}

// Tolak akses langsung ke file halaman; semua request harus lewat index.php.
if (!defined("SITIO_ENTRY")) {
    abort_http(404);
}
