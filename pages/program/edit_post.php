<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";

require_post();

$programType = $programType ?? null;

if (!in_array($programType, ["inbound", "outbound"], true)) {
    fail_page("Program type is invalid.", BASE_URL . "/inbound-programs");
}

$isOutbound = $programType === "outbound";
$prefix = "/" . $programType . "-programs";
$id = trim((string) ($_POST["id"] ?? ""));
$back = BASE_URL . $prefix . "/edit?id=" . urlencode($id);

$name = trim((string) ($_POST["name"] ?? ""));
$studyProgramId = trim((string) ($_POST["study_program_id"] ?? ""));
$destCountry = trim((string) ($_POST["dest_country"] ?? ""));
$destInstitution = trim((string) ($_POST["dest_institution"] ?? ""));
$startAt = trim((string) ($_POST["start_at"] ?? ""));
$endAt = trim((string) ($_POST["end_at"] ?? ""));

if ($id === "") {
    fail_page("Program ID is required.", BASE_URL . $prefix);
}

if ($name === "" || $startAt === "" || $endAt === "") {
    fail_page("Name, start, and end are required.", $back);
}

$startTs = strtotime($startAt);
$endTs = strtotime($endAt);

if ($startTs === false || $endTs === false) {
    fail_page("Start and end dates must be valid.", $back);
}

if ($endTs < $startTs) {
    fail_page("End date cannot be before start date.", $back);
}

if ($isOutbound && ($destCountry === "" || $destInstitution === "")) {
    fail_page("Destination country and institution are required.", $back);
}

$program = new Program();

try {
    $program->update(
        $id,
        $programType,
        $name,
        $startAt,
        $endAt,
        $studyProgramId === "" ? null : $studyProgramId,
        $isOutbound ? $destCountry : null,
        $isOutbound ? $destInstitution : null,
    );
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

redirect($prefix);
