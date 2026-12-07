<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PasporDinas.php";

require_post();

$user = require_auth();
$userId = $user["user_id"];
$back = BASE_URL . "/paspor-dinas/create";
$pdlnId = trim((string) ($_POST["pdln_id"] ?? ""));
$type = trim((string) ($_POST["type"] ?? ""));

if (!in_array($type, PasporDinas::TYPES, true)) {
    fail_page("Type is invalid.", $back);
}

$model = new PasporDinas();
$eligible = array_column($model->eligiblePdlns($userId), "pdln_id");

if (!in_array($pdlnId, $eligible, true)) {
    fail_page(
        "PDLN is invalid, already submitted, or you are not a participant.",
        $back,
    );
}

$data = [
    "pdln_id" => $pdlnId,
    "user_id" => $userId,
    "type" => $type,
];
$savedFiles = [];

try {
    if ($type === "create") {
        foreach (
            [
                "family_card",
                "birth_certificate",
                "latest_school_certificate",
                "formal_photo",
                "sk_pns",
            ]
            as $field
        ) {
            $file = $_FILES[$field] ?? null;

            if (
                !is_array($file) ||
                (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) ===
                    UPLOAD_ERR_NO_FILE
            ) {
                throw new RuntimeException("All documents are required.");
            }

            $upload = save_upload(
                $file,
                "uploads/paspor-dinas",
                5 * 1024 * 1024,
                [
                    "application/pdf" => "pdf",
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                ],
            );
            $savedFiles[] = $upload["absolute"];
            $data[$field] = $upload["path"];
        }
    }

    $id = $model->create($data);
} catch (Throwable $e) {
    foreach ($savedFiles as $path) {
        @unlink($path);
    }
    fail_throwable($e, $back);
}

redirect("/paspor-dinas/details?id=" . urlencode($id));
