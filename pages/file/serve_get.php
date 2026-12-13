<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";

$user = auth_user();
$path = trim((string) ($_GET["path"] ?? ""));

if ($path === "" || !str_starts_with($path, "uploads/")) {
    abort_http(404);
}

try {
    $absolute = storage_path($path);
} catch (Throwable $e) {
    abort_http(404);
}

$real = false;
$candidates = [
    [UPLOAD_ROOT, $absolute],
    [
        __DIR__ . "/../../uploads",
        __DIR__ . "/../../" . ltrim(str_replace("\\", "/", $path), "/"),
    ],
];

foreach ($candidates as [$baseDir, $targetPath]) {
    $resolvedBase = realpath($baseDir);
    $resolvedFile = realpath($targetPath);

    if (
        $resolvedBase !== false &&
        $resolvedFile !== false &&
        str_starts_with($resolvedFile, $resolvedBase . DIRECTORY_SEPARATOR) &&
        is_file($resolvedFile)
    ) {
        $real = $resolvedFile;
        break;
    }
}

if ($real === false) {
    abort_http(404);
}

if ($user === null) {
    if (!guest_can_access_file($path)) {
        redirect("/login?auth=required");
    }
} elseif (!can_access_file($path, $user)) {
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
