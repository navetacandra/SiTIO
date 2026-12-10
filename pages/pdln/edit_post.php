<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";

require_post();
$currentUser = require_auth();

$id = trim((string) ($_POST["id"] ?? ""));
$back = BASE_URL . "/pdln/edit?id=" . urlencode($id);

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

$model = new PDLN();
$current = $model->find($id);

if ($current === false) {
    abort_http(404);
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

$data = [
    "activity_type" => trim((string) ($_POST["activity_type"] ?? "")),
    "activity_name" => trim((string) ($_POST["activity_name"] ?? "")),
    "dest_country" => trim((string) ($_POST["dest_country"] ?? "")),
    "dest_city" => trim((string) ($_POST["dest_city"] ?? "")),
    "dest_institution" => trim((string) ($_POST["dest_institution"] ?? "")),
    "start_date" => trim((string) ($_POST["start_date"] ?? "")),
    "end_date" => trim((string) ($_POST["end_date"] ?? "")),
    "follow_up_plan" => trim((string) ($_POST["follow_up_plan"] ?? "")),
    "need_paspor_dinas" => is_admin()
        ? isset($_POST["need_paspor_dinas"])
        : (bool) $current["need_paspor_dinas"],
];

foreach ($data as $key => $value) {
    if ($key !== "need_paspor_dinas" && $value === "") {
        fail_page("All PDLN fields are required.", $back);
    }
}

if ($data["end_date"] < $data["start_date"]) {
    fail_page("End date cannot be before start date.", $back);
}

try {
    (new PDLN())->update($id, $data);
} catch (Throwable $e) {
    fail_throwable($e, $back);
}

redirect("/pdln/details?id=" . urlencode($id));
