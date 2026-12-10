<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";

$user = require_auth();
$path = trim((string) ($_GET["path"] ?? ""));

if ($path === "" || !str_starts_with($path, "uploads/")) {
    abort_http(404);
}

try {
    $absolute = storage_path($path);
} catch (Throwable $e) {
    abort_http(404);
}

$real = realpath($absolute);
$root = realpath(UPLOAD_ROOT);

if (
    $real === false ||
    $root === false ||
    !str_starts_with($real, $root . DIRECTORY_SEPARATOR) ||
    !is_file($real)
) {
    abort_http(404);
}

if (!can_access_file($path, $user)) {
    abort_http(403);
}

header("Content-Type: " . (mime_type($real) ?: "application/octet-stream"));
header("Content-Length: " . (string) filesize($real));
header("X-Content-Type-Options: nosniff");
header(
    'Content-Disposition: inline; filename="' .
        addcslashes(basename($real), "\"\\") .
        '"',
);
readfile($real);
exit();
