<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";

require_post();

$token = trim((string) ($_POST["token"] ?? ""));
$decision = trim((string) ($_POST["decision"] ?? ""));

if ($token === "") {
    fail_page("Invitation token is required.", BASE_URL . "/login");
}

if (!in_array($decision, ["accepted", "declined"], true)) {
    fail_page(
        "Invalid invitation response.",
        BASE_URL . "/pdln/invite?token=" . urlencode($token),
    );
}

$model = new PDLNParticipant();
$invite = $model->findByToken($token);

if ($invite === false) {
    abort_http(404);
}

$loggedInUser = auth_user();
if (
    $loggedInUser !== null &&
    !is_admin() &&
    (string) $loggedInUser["user_id"] !== (string) $invite["user_id"]
) {
    abort_http(403);
}

if ($invite["invite_status"] === "pending") {
    $model->respondByToken($token, $decision);
}

redirect("/pdln/invite?token=" . urlencode($token));
