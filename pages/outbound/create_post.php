<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

require_post();
$currentUser = require_auth();

$back = BASE_URL . "/outbound/create";
$data = [
    "user_id" => is_admin()
        ? trim((string) ($_POST["user_id"] ?? ""))
        : (string) $currentUser["user_id"],
    "academic_year" => trim((string) ($_POST["academic_year"] ?? "")),
    "semester" => trim((string) ($_POST["semester"] ?? "")),
    "go_as" => trim((string) ($_POST["go_as"] ?? "")),
    "program_id" => trim((string) ($_POST["program_id"] ?? "")),
    "letter_type" => trim((string) ($_POST["letter_type"] ?? "")),
];

foreach ($data as $value) {
    if ($value === "") {
        fail_page("All outbound request fields are required.", $back);
    }
}

if (!in_array($data["letter_type"], OutboundRequest::LETTER_TYPES, true)) {
    fail_page("Letter type is invalid.", $back);
}

$targetUser = (new User())->find($data["user_id"]);

if (
    $targetUser === false ||
    !$targetUser["is_active"] ||
    (is_admin() && $targetUser["role"] === "admin")
) {
    fail_page("Selected user must be an active non-admin account.", $back);
}

$program = (new Program())->find($data["program_id"]);

if ($program === false || $program["program_type"] !== "outbound") {
    fail_page("Program is invalid.", $back);
}

$file = $_FILES["loa_file"] ?? null;

if (
    !is_array($file) ||
    (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
) {
    fail_page("LOA file is required.", $back);
}

$path = "";
try {
    $path = save_pdf_upload($file, "uploads/outbound", 2 * 1024 * 1024);
    (new OutboundRequest())->create($data + ["loa_file" => $path]);
} catch (Throwable $e) {
    if ($path !== "") {
        @unlink(dirname(__DIR__, 2) . "/" . $path);
    }
    fail_page($e->getMessage(), $back);
}

redirect("/outbound");
