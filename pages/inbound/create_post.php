<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

require_post();
$currentUser = auth_user();

$back = BASE_URL . "/inbound/create";
$data = [
    "email" =>
        $currentUser === null || is_admin()
            ? trim((string) ($_POST["email"] ?? ""))
            : (string) $currentUser["email"],
    "name" => trim((string) ($_POST["name"] ?? "")),
    "birth_date" => trim((string) ($_POST["birth_date"] ?? "")),
    "birth_location" => trim((string) ($_POST["birth_location"] ?? "")),
    "gender" => trim((string) ($_POST["gender"] ?? "")),
    "nationality" => trim((string) ($_POST["nationality"] ?? "")),
    "residential_address" => trim(
        (string) ($_POST["residential_address"] ?? ""),
    ),
    "dest_address" => trim((string) ($_POST["dest_address"] ?? "")),
    "paspor_num" => trim((string) ($_POST["paspor_num"] ?? "")),
    "paspor_exp" => trim((string) ($_POST["paspor_exp"] ?? "")),
    "letter_type" => trim((string) ($_POST["letter_type"] ?? "")),
    "program_id" => trim((string) ($_POST["program_id"] ?? "")),
];

foreach ($data as $value) {
    if ($value === "") {
        fail_page("All inbound request fields are required.", $back);
    }
}

if (filter_var($data["email"], FILTER_VALIDATE_EMAIL) === false) {
    fail_page("Email format is invalid.", $back);
}

if (!in_array($data["gender"], InboundRequest::GENDERS, true)) {
    fail_page("Gender is invalid.", $back);
}

if (!in_array($data["letter_type"], InboundRequest::LETTER_TYPES, true)) {
    fail_page("Letter type is invalid.", $back);
}

$program = (new Program())->find($data["program_id"]);

if ($program === false || $program["program_type"] !== "inbound") {
    fail_page("Program is invalid.", $back);
}

$files = [];
$savedFiles = [];

try {
    foreach (["loa_file", "paspor_file"] as $field) {
        $file = $_FILES[$field] ?? null;

        if (
            !is_array($file) ||
            (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            throw new RuntimeException("LOA and passport files are required.");
        }

        $files[$field] = save_pdf_upload(
            $file,
            "uploads/inbound",
            2 * 1024 * 1024,
        );
        $savedFiles[] = $files[$field];
    }

    $inboundId = (new InboundRequest())->create($data + $files);
    if ($currentUser === null) {
        guest_remember_id("guest_inbound_ids", $inboundId);
    }
} catch (Throwable $e) {
    foreach ($savedFiles as $path) {
        @unlink(storage_path($path));
    }
    fail_throwable($e, $back);
}

redirect("/inbound");
