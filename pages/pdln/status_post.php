<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";

require_post();

$id = trim((string) ($_POST["id"] ?? ""));
$status = trim((string) ($_POST["status"] ?? ""));
$spSetneg = trim((string) ($_POST["sp_setneg"] ?? ""));
$back = BASE_URL . "/pdln/details?id=" . urlencode($id);

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

try {
    (new PDLN())->setStatus($id, $status, $spSetneg === "" ? null : $spSetneg);
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

redirect("/pdln/details?id=" . urlencode($id));
