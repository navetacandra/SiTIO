<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";

require_post();

$id = trim((string) ($_POST["id"] ?? ""));

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

try {
    (new PDLN())->delete($id);
} catch (Throwable $e) {
    fail_page($e->getMessage(), BASE_URL . "/pdln");
}

redirect("/pdln");
