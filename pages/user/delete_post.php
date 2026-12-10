<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";

require_post();
$currentUser = require_auth();

$id = trim((string) ($_POST["id"] ?? ""));

if ($id === "") {
    fail_page("User ID is required.", BASE_URL . "/users");
}

if ($id === (string) $currentUser["user_id"]) {
    fail_page("You cannot delete your own account.", BASE_URL . "/users");
}

$user = new User();

try {
    $user->delete($id);
} catch (Throwable $e) {
    fail_page($e->getMessage(), BASE_URL . "/users");
}

redirect("/users");
