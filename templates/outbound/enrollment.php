<?php declare(strict_types=1);

/**
 * Template: STATEMENT OF ENROLLMENT - outbound.pdf
 *
 * @var array<string, mixed> $user
 * @var array<string, mixed> $program
 * @var array<string, string> $data
 * @var callable $e
 * @var callable $fmtEnDate
 */

$studentName = trim((string) ($user["full_name"] ?? "")) ?: "-";
$studentId =
    trim((string) ($user["nim"] ?? "")) ?:
    (trim((string) ($user["nip"] ?? "")) ?: "-");
$birthLoc = trim((string) ($user["birth_location"] ?? ""));
$birthDateHtml = $fmtEnDate((string) ($user["birth_date"] ?? ""));
$birthPlaceDateHtml =
    $birthLoc !== "" && $birthDateHtml !== ""
        ? $e($birthLoc) . ", " . $birthDateHtml
        : ($birthLoc !== ""
            ? $e($birthLoc)
            : ($birthDateHtml !== ""
                ? $birthDateHtml
                : "-"));
$department = trim((string) ($user["department_name"] ?? "")) ?: "-";
$studyProgram =
    trim((string) ($user["study_program_name"] ?? "")) ?:
    (trim((string) ($program["study_program_name"] ?? "")) ?: "-");
$programName =
    trim((string) ($program["program_name"] ?? "")) ?:
    "Applied Bachelor’s Degree Program";
$semester = trim((string) ($data["semester"] ?? "")) ?: "-";
$academicYear = trim((string) ($data["academic_year"] ?? "")) ?: "-";
$admissionDateHtml = $fmtEnDate((string) ($user["admission_date"] ?? "")) ?: "-";
?>
<div class="letter-heading-center">
    <div>STATEMENT OF ENROLLMENT</div>
    <div>Nomor ${nomor_naskah}</div>
</div>

<div style="margin-bottom: 18px;">
    <div style="margin-bottom: 4px;">I, the undersigned:</div>
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 148px;">Name</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Prof. Iwan Susanto, M.T., Ph.D.</td>
        </tr>
        <tr>
            <td class="kv-label">NIP</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">197905042006041002</td>
        </tr>
        <tr>
            <td class="kv-label">Position</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Vice Director of Academic</td>
        </tr>
        <tr>
            <td class="kv-label">Institution</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Politeknik Negeri Jakarta</td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 16px;">
    <div style="margin-bottom: 4px;">Hereby declare that:</div>
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 148px;">Name</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studentName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Student ID Number</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studentId) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Place, Date of Birth</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $birthPlaceDateHtml ?></td>
        </tr>
        <tr>
            <td class="kv-label">Department</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($department) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Study Program</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studyProgram) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Program</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($programName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Semester</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($semester) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Academic Year</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($academicYear) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Date of Admission</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $admissionDateHtml ?></td>
        </tr>
    </table>
</div>

<p class="para-left">is an active student and is currently enrolled at Politeknik Negeri Jakarta.</p>

<div class="sig-block">
    <div>${tanggal_naskah}</div>
    <div>${jabatan_pengirim},</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
