<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

require_post();

if (auth_user() !== null) {
    redirect("/dashboard");
}

$role = $registerRole ?? trim((string) ($_POST["role"] ?? ""));
$fullName = trim((string) ($_POST["full_name"] ?? ""));
$nik = trim((string) ($_POST["nik"] ?? ""));
$email = trim((string) ($_POST["email"] ?? ""));
$phone = trim((string) ($_POST["phone"] ?? ""));
$password = (string) ($_POST["password"] ?? "");
$address = trim((string) ($_POST["address"] ?? ""));
$birthDate = trim((string) ($_POST["birth_date"] ?? ""));
$birthLocation = trim((string) ($_POST["birth_location"] ?? ""));

if (!in_array($role, ["struktural", "dosen", "mahasiswa"], true)) {
    fail_page("Role is invalid.", BASE_URL . "/register");
}

$back = BASE_URL . "/register/" . $role;

if ($nik === "" || strlen($nik) > 16) {
    fail_page("NIK is required and must be at most 16 characters.", $back);
}

$nim = null;
$nip = null;
$position = null;
$departmentId = null;
$studyProgramId = null;
$admissionDate = null;

if ($role === "struktural") {
    $nip = trim((string) ($_POST["nip"] ?? ""));
    $position = trim((string) ($_POST["position"] ?? ""));

    if ($nip === "" || strlen($nip) > 32) {
        fail_page("NIP is required and must be at most 32 characters.", $back);
    }

    if ($position === "") {
        fail_page("Position is required.", $back);
    }
} elseif ($role === "dosen") {
    $nip = trim((string) ($_POST["nip"] ?? ""));
    $departmentId = trim((string) ($_POST["department_id"] ?? ""));

    if ($nip === "" || strlen($nip) > 32) {
        fail_page("NIP is required and must be at most 32 characters.", $back);
    }

    if ($departmentId === "") {
        fail_page("Department is required.", $back);
    }
} else {
    $nim = trim((string) ($_POST["nim"] ?? ""));
    $departmentId = trim((string) ($_POST["department_id"] ?? ""));
    $studyProgramId = trim((string) ($_POST["study_program_id"] ?? ""));
    $admissionDate = trim((string) ($_POST["admission_date"] ?? ""));

    if ($nim === "" || strlen($nim) > 32) {
        fail_page("NIM is required and must be at most 32 characters.", $back);
    }

    if ($departmentId === "") {
        fail_page("Department is required.", $back);
    }

    if ($studyProgramId === "") {
        fail_page("Study program is required.", $back);
    }

    if ($admissionDate === "") {
        fail_page("Admission date is required.", $back);
    }

    $studyProgram = (new StudyProgram())->find($studyProgramId);
    if (
        $studyProgram === false ||
        $studyProgram["department_id"] !== $departmentId
    ) {
        fail_page("Study program does not belong to the selected department.", $back);
    }
}

$user = new User();
$userLegal = new UserLegal();

try {
    if ($role === "struktural") {
        $userId = $user->createStruktural(
            $fullName,
            $email,
            $phone,
            $password,
            $position,
            $address,
            $birthDate,
            $birthLocation,
        );
    } elseif ($role === "dosen") {
        $userId = $user->createDosen(
            $fullName,
            $email,
            $phone,
            $password,
            $departmentId,
            $address,
            $birthDate,
            $birthLocation,
        );
    } else {
        $userId = $user->createMahasiswa(
            $fullName,
            $email,
            $phone,
            $password,
            $departmentId,
            $studyProgramId,
            $admissionDate,
            $address,
            $birthDate,
            $birthLocation,
        );
    }

    $userLegal->update($userId, $nik, $nim, $nip, null, null, null);
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

redirect("/login?registered=1");
