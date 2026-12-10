<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PasporDinas.php";

require_post();

$id = trim((string) ($_POST["id"] ?? ""));
$status = trim((string) ($_POST["status"] ?? ""));

if ($id === "") {
    fail_page("Paspor Dinas ID is required.", BASE_URL . "/paspor-dinas");
}

$back = BASE_URL . "/paspor-dinas/details?id=" . urlencode($id);

try {
    (new PasporDinas())->setStatus($id, $status);
} catch (Throwable $e) {
    fail_throwable($e, $back);
}

redirect("/paspor-dinas/details?id=" . urlencode($id));
