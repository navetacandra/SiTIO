<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";

require_post();
$currentUser = require_auth();

$id = trim((string) ($_POST["id"] ?? ""));
$fullName = trim((string) ($_POST["full_name"] ?? ""));
$email = trim((string) ($_POST["email"] ?? ""));
$phone = trim((string) ($_POST["phone"] ?? ""));
$address = trim((string) ($_POST["address"] ?? ""));
$birthDate = trim((string) ($_POST["birth_date"] ?? ""));
$birthLocation = trim((string) ($_POST["birth_location"] ?? ""));
$isActive = isset($_POST["is_active"]);
$password = trim((string) ($_POST["password"] ?? ""));
$back = BASE_URL . "/users/edit?id=" . urlencode($id);

if ($id === "") {
    fail_page("User ID is required.", BASE_URL . "/users");
}

$user = new User();
$row = $user->find($id);

if ($row === false) {
    abort_http(404);
}

if ($id === (string) $currentUser["user_id"] && !$isActive) {
    fail_page("You cannot deactivate your own account.", $back);
}

$position = null;
$departmentId = null;
$studyProgramId = null;
$admissionDate = null;

if ($row["role"] === "struktural") {
    $position = trim((string) ($_POST["position"] ?? ""));

    if ($position === "") {
        fail_page("Position is required.", $back);
    }
} elseif ($row["role"] === "dosen") {
    $departmentId = trim((string) ($_POST["department_id"] ?? ""));

    if ($departmentId === "") {
        fail_page("Department is required.", $back);
    }
} elseif ($row["role"] === "mahasiswa") {
    $departmentId = trim((string) ($_POST["department_id"] ?? ""));
    $studyProgramId = trim((string) ($_POST["study_program_id"] ?? ""));
    $admissionDate = trim((string) ($_POST["admission_date"] ?? ""));

    if ($departmentId === "") {
        fail_page("Department is required.", $back);
    }

    if ($studyProgramId === "") {
        fail_page("Study program is required.", $back);
    }

    if ($admissionDate === "") {
        fail_page("Admission date is required.", $back);
    }
}

$nullable = static function (string $key): ?string {
    $value = trim((string) ($_POST[$key] ?? ""));
    return $value === "" ? null : $value;
};

try {
    $user->update(
        $id,
        $fullName,
        $email,
        $phone,
        $address,
        $birthDate,
        $birthLocation,
        $position,
        $departmentId,
        $studyProgramId,
        $admissionDate,
        $isActive,
        $password === "" ? null : $password,
    );

<<<<<<< HEAD
    if (
        array_key_exists("nik", $_POST) ||
        array_key_exists("nim", $_POST) ||
        array_key_exists("nip", $_POST) ||
        array_key_exists("paspor_num", $_POST) ||
        array_key_exists("ktp", $_POST) ||
        array_key_exists("paspor", $_POST)
    ) {
        (new UserLegal())->update(
            $id,
            $nullable("nik"),
            $nullable("nim"),
            $nullable("nip"),
            $nullable("paspor_num"),
            $nullable("ktp"),
            $nullable("paspor"),
        );
    }
=======
    $nullable = static function (string $key): ?string {
        $value = trim((string) ($_POST[$key] ?? ""));
        return $value === "" ? null : $value;
    };

    (new UserLegal())->update(
        $id,
        $nullable("nik"),
        $nullable("nim"),
        $nullable("nip"),
        $nullable("paspor_num"),
        $nullable("ktp"),
        $nullable("paspor"),
    );
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
} catch (Throwable $e) {
    fail_throwable($e, $back);
}

redirect("/users/details?id=" . urlencode($id));
