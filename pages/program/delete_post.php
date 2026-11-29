<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";

require_post();

$programType = $programType ?? null;

if (!in_array($programType, ["inbound", "outbound"], true)) {
    fail_page("Program type is invalid.", BASE_URL . "/inbound-programs");
}

$prefix = "/" . $programType . "-programs";
$id = trim((string) ($_POST["id"] ?? ""));

if ($id === "") {
    fail_page("Program ID is required.", BASE_URL . $prefix);
}

$program = new Program();

try {
    $program->delete($id);
} catch (Throwable $e) {
    fail_page($e->getMessage(), BASE_URL . $prefix);
}

redirect($prefix);
