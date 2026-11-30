<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";

require_post();

$user = require_auth();
$back = BASE_URL . "/profile";

$nullable = static function (string $key): ?string {
    $value = trim((string) ($_POST[$key] ?? ""));
    return $value === "" ? null : $value;
};

try {
    (new User())->update(
        $user["user_id"],
        trim((string) ($_POST["full_name"] ?? "")),
        $user["email"],
        trim((string) ($_POST["phone"] ?? "")),
        trim((string) ($_POST["address"] ?? "")),
        trim((string) ($_POST["birth_date"] ?? "")),
        trim((string) ($_POST["birth_location"] ?? "")),
        $user["position"],
        $user["department_id"],
        $user["study_program_id"],
        $user["admission_date"],
        true,
        trim((string) ($_POST["password"] ?? "")) === ""
            ? null
            : (string) $_POST["password"],
    );

    (new UserLegal())->update(
        $user["user_id"],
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

redirect("/profile");
