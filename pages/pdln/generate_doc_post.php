<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../pdln_docx_generator.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";

$currentUser = require_auth();
$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($method === "POST") {
    $back = BASE_URL . "/pdln/create";
    $data = [
        "activity_type" => trim((string) ($_POST["activity_type"] ?? "")),
        "activity_name" => trim((string) ($_POST["activity_name"] ?? "")),
        "dest_country" => trim((string) ($_POST["dest_country"] ?? "")),
        "dest_city" => trim((string) ($_POST["dest_city"] ?? "")),
        "dest_institution" => trim((string) ($_POST["dest_institution"] ?? "")),
        "start_date" => trim((string) ($_POST["start_date"] ?? "")),
        "end_date" => trim((string) ($_POST["end_date"] ?? "")),
        "follow_up_plan" => trim((string) ($_POST["follow_up_plan"] ?? "")),
    ];

    foreach ($data as $value) {
        if ($value === "") {
            fail_page(
                "Lengkapi seluruh field Activity terlebih dahulu sebelum generate surat PDF.",
                $back,
            );
        }
    }

    if ($data["end_date"] < $data["start_date"]) {
        fail_page("End date cannot be before start date.", $back);
    }

    $participantIds = $_POST["participant_id"] ?? [];
    if (!is_array($participantIds)) {
        $participantIds = [];
    }
    array_unshift($participantIds, (string) $currentUser["user_id"]);
    $participants = pdln_fetch_participants_for_doc(
        $conn,
        array_map("strval", $participantIds),
    );
} else {
    $id = trim((string) ($_GET["id"] ?? ""));
    if ($id === "") {
        fail_page("PDLN ID is required.", BASE_URL . "/pdln");
    }

    $model = new PDLN();
    $row = $model->find($id);
    if ($row === false) {
        abort_http(404);
    }

    if (
        !is_admin() &&
        !$model->hasAccess($id, (string) $currentUser["user_id"])
    ) {
        abort_http(403);
    }

    $data = [
        "activity_type" => (string) $row["activity_type"],
        "activity_name" => (string) $row["activity_name"],
        "dest_country" => (string) $row["dest_country"],
        "dest_city" => (string) $row["dest_city"],
        "dest_institution" => (string) $row["dest_institution"],
        "start_date" => (string) $row["start_date"],
        "end_date" => (string) $row["end_date"],
        "follow_up_plan" => (string) $row["follow_up_plan"],
    ];

    $savedParticipants = (new PDLNParticipant())->all($id);
    $participantIds = [];
    foreach ($savedParticipants as $p) {
        $status = (string) ($p["status"] ?? "accepted");
        if (
            $status === "accepted" ||
            (string) $p["user_id"] === (string) $row["created_by"]
        ) {
            $participantIds[] = (string) $p["user_id"];
        }
    }
    if ($participantIds === []) {
        $participantIds[] = (string) $row["created_by"];
    }

    $participants = pdln_fetch_participants_for_doc($conn, $participantIds);
    $back = BASE_URL . "/pdln/details?id=" . urlencode($id);
}

$allowedTemplates = ["menteri", "sekjen", "dirjen", "all"];
$templateKey = trim(
    (string) ($method === "POST"
        ? $_POST["doc_template"] ?? "sekjen"
        : $_GET["doc_template"] ?? "all"),
);
if (!in_array($templateKey, $allowedTemplates, true)) {
    $templateKey = "all";
}

$pdfPath = "";
try {
    $pdfPath = pdln_generate_pdf_file($data, $participants, $templateKey);
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

$templateSuffix = match ($templateKey) {
    "menteri" => "_Menteri",
    "sekjen" => "_Sekjen",
    "dirjen" => "_Dirjen",
    default => "",
};

$slug = preg_replace("/[^A-Za-z0-9_-]+/", "_", $data["activity_name"]) ?: "PDLN";
$slug = trim($slug, "_");
if (strlen($slug) > 60) {
    $slug = substr($slug, 0, 60);
}
$fileName = "Surat_PDLN" . $templateSuffix . "_" . $slug . ".pdf";

header("Content-Type: application/pdf");
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header("Content-Length: " . (string) filesize($pdfPath));
header("Cache-Control: private, max-age=0, must-revalidate");
readfile($pdfPath);
@unlink($pdfPath);
exit();
