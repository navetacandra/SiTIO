<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/Report.php";

require_post();
$currentUser = require_auth();

$id = trim((string) ($_POST["id"] ?? ""));
$back = BASE_URL . "/pdln/details?id=" . urlencode($id);

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

$model = new PDLN();
$row = $model->find($id);

if ($row === false) {
    fail_page("PDLN not found.", BASE_URL . "/pdln");
}

<<<<<<< HEAD
if (
    !is_admin() &&
    !$model->hasAccess($id, (string) $currentUser["user_id"])
) {
=======
$user = require_auth();

if (!is_admin() && !(new PDLN())->isInvolved($id, $user["user_id"])) {
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
    abort_http(403);
}

if ((new Report())->findByPdln($id) !== false) {
    fail_page("This PDLN already has a report.", $back);
}

if ($row["status"] !== "approved") {
    fail_page("Report can only be added to an approved PDLN.", $back);
}

$followUp = trim((string) ($_POST["follow_up"] ?? ""));
$recommendation = trim((string) ($_POST["recommendation"] ?? ""));
$costUsage = trim((string) ($_POST["cost_usage"] ?? ""));

if ($followUp === "" || $recommendation === "" || $costUsage === "") {
    fail_page("All report fields are required.", $back);
}

if (!is_numeric($costUsage) || (float) $costUsage < 0) {
    fail_page("Cost usage must be a positive number.", $back);
}

$file = $_FILES["report_file"] ?? null;

if (
    !is_array($file) ||
    (int) ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
) {
    fail_page("Report file is required.", $back);
}

$path = "";
try {
    $path = save_pdf_upload($file, "uploads/reports", 10 * 1024 * 1024);
    (new Report())->create($id, $followUp, $recommendation, $costUsage, $path);
} catch (Throwable $e) {
    if ($path !== "") {
        @unlink(storage_path($path));
    }
    fail_throwable($e, $back);
}

redirect("/pdln/details?id=" . urlencode($id));
