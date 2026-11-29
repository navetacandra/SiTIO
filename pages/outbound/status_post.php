<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

require_post();

$id = trim((string) ($_POST["id"] ?? ""));
$status = trim((string) ($_POST["status"] ?? ""));
$back = BASE_URL . "/outbound/details?id=" . urlencode($id);

if ($id === "") {
    fail_page("Outbound request ID is required.", BASE_URL . "/outbound");
}

$model = new OutboundRequest();
$row = $model->find($id);

if ($row === false) {
    fail_page("Outbound request not found.", BASE_URL . "/outbound");
}

if (!in_array($status, OutboundRequest::STATUSES, true)) {
    fail_page("Status is invalid.", $back);
}

$finalLetter = null;
$file = $_FILES["final_letter"] ?? null;
$hasUpload =
    is_array($file) &&
    (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

if ($status === "approved" && $row["final_letter"] === null && !$hasUpload) {
    fail_page("Final letter is required when approving.", $back);
}

try {
    if ($hasUpload) {
        $finalLetter = save_pdf_upload(
            $file,
            "uploads/outbound",
            2 * 1024 * 1024,
        );
    }

    $model->setStatus($id, $status, $finalLetter);
} catch (Throwable $e) {
    if ($finalLetter !== null) {
        @unlink(dirname(__DIR__, 2) . "/" . $finalLetter);
    }
    fail_page($e->getMessage(), $back);
}

redirect("/outbound/details?id=" . urlencode($id));
