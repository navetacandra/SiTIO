<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";

require_post();

$userId = trim((string) ($_POST["user_id"] ?? ""));

if ($userId === "") {
    fail_page("User ID is required.", BASE_URL . "/users");
}

$user = (new User())->find($userId);

if ($user === false) {
    abort_http(404);
}

$nullable = static function (string $key): ?string {
    $value = trim((string) ($_POST[$key] ?? ""));
    return $value === "" ? null : $value;
};

$userLegal = new UserLegal();
$back = BASE_URL . "/users/details?id=" . urlencode($userId);

try {
    $userLegal->update(
        $userId,
        $nullable("nik"),
        $nullable("nim"),
        $nullable("nip"),
        $nullable("paspor_num"),
        $nullable("ktp"),
        $nullable("paspor"),
    );
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

redirect("/users/details?id=" . urlencode($userId));
