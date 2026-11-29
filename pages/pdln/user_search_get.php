<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";

header("Content-Type: application/json");

$query = trim((string) ($_GET["q"] ?? ""));

if ($query === "") {
    echo "[]";
    exit();
}

$rows = (new User())->search($query);
echo json_encode($rows, JSON_THROW_ON_ERROR);
