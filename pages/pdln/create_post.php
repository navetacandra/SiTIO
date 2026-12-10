<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../mail.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/DocumentType.php";

require_post();

$back = BASE_URL . "/pdln/create";
$creator = current_user_id();

if ($creator === null) {
    fail_page("Please log in to create a PDLN.", $back);
}

$data = [
    "activity_type" => trim((string) ($_POST["activity_type"] ?? "")),
    "activity_name" => trim((string) ($_POST["activity_name"] ?? "")),
    "dest_country" => trim((string) ($_POST["dest_country"] ?? "")),
    "dest_city" => trim((string) ($_POST["dest_city"] ?? "")),
    "dest_institution" => trim((string) ($_POST["dest_institution"] ?? "")),
    "start_date" => trim((string) ($_POST["start_date"] ?? "")),
    "end_date" => trim((string) ($_POST["end_date"] ?? "")),
    "follow_up_plan" => trim((string) ($_POST["follow_up_plan"] ?? "")),
    "created_by" => $creator,
    "need_paspor_dinas" => true,
];

foreach ($data as $key => $value) {
    if ($key !== "need_paspor_dinas" && $value === "") {
        fail_page("All PDLN fields are required.", $back);
    }
}

if ($data["end_date"] < $data["start_date"]) {
    fail_page("End date cannot be before start date.", $back);
}

$participantIds = $_POST["participant_id"] ?? [];

if (!is_array($participantIds)) {
    $participantIds = [];
}

$participantIds[] = $creator;
$participantIds = array_values(
    array_unique(array_filter(array_map("strval", $participantIds))),
);

if ($participantIds === []) {
    fail_page("At least one participant is required.", $back);
}

$documentTypes = (new DocumentType())->all();
$documents = [];
$savedFiles = [];
$pdlnId = "";

foreach ($documentTypes as $documentType) {
    $field = "document_" . $documentType["document_type_id"];
    $file = $_FILES[$field] ?? null;
    $missing =
        !is_array($file) ||
        (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE;

    if ($missing && $documentType["is_required"]) {
        fail_page("{$documentType["document_type_name"]} is required.", $back);
    }
}

try {
    foreach ($documentTypes as $documentType) {
        $field = "document_" . $documentType["document_type_id"];
        $file = $_FILES[$field] ?? null;

        if (
            !is_array($file) ||
            (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            continue;
        }

        $path = save_pdf_upload($file, "uploads/pdln", 2 * 1024 * 1024);
        $savedFiles[] = $path;
        $documents[] = [
            "document_type_id" => $documentType["document_type_id"],
            "file_path" => $path,
        ];
    }

    $pdlnId = (new PDLN())->create(
        $data,
        array_map("strval", $participantIds),
        $documents,
    );
} catch (Throwable $e) {
    foreach ($savedFiles as $path) {
        @unlink(dirname(__DIR__, 2) . "/" . $path);
    }
    fail_page($e->getMessage(), $back);
}

$creatorUser = auth_user() ?? ["full_name" => "Pengaju PDLN"];
$pendingInvites = (new PDLNParticipant())->pendingInvitations($pdlnId);
foreach ($pendingInvites as $invite) {
    send_pdln_invite_email($invite, $data, $creatorUser);
}

redirect("/pdln/details?id=" . urlencode($pdlnId));
