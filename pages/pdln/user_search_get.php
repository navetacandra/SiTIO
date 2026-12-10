<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";

$currentUser = require_auth();
header("Content-Type: application/json");

$query = trim((string) ($_GET["q"] ?? ""));
$rows = (new User())->search($query, 50, (string) $currentUser["user_id"]);
echo json_encode($rows, JSON_THROW_ON_ERROR);
