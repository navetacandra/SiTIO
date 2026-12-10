<?php declare(strict_types=1);

/**
 * Template: Recommendation Letter for Visa Application - outbound.pdf
 *
 * @var array<string, mixed> $user
 * @var array<string, mixed> $program
 * @var array<string, string> $data
 * @var callable $e
 * @var callable $fmtEnDate
 */

$studentName = trim((string) ($user["full_name"] ?? "")) ?: "-";
$fieldOfStudy =
    trim((string) ($user["study_program_name"] ?? "")) ?:
    (trim((string) ($program["study_program_name"] ?? "")) ?:
    (trim((string) ($user["department_name"] ?? "")) ?: "-"));
$passportNo = trim((string) ($user["paspor_num"] ?? "")) ?: "-";
$programName = trim((string) ($program["program_name"] ?? "")) ?: "Outbound Program";
$destInstitution = trim((string) ($program["dest_institution"] ?? "")) ?: "-";
$destCountry = trim((string) ($program["dest_country"] ?? "")) ?: "-";
$destFull = trim($destInstitution . ", " . $destCountry, ", ");
$goAs = trim((string) ($data["go_as"] ?? "")) ?: "exchange student";
$startDateHtml = $fmtEnDate((string) ($program["start_at"] ?? "")) ?: "-";
$endDateHtml = $fmtEnDate((string) ($program["end_at"] ?? "")) ?: "-";
?>
<div style="margin-bottom: 24px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 96px;">Ref</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">${nomor_naskah}</td>
        </tr>
        <tr>
            <td class="kv-label">Subject</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Recommendation Letter for Visa Application</td>
        </tr>
    </table>
</div>

<p class="para-left" style="margin-bottom: 22px;">To whom it may concern</p>

<p class="para" style="margin-bottom: 14px;">
    Dear Sir/Madam,<br>
    Based on the acceptance announcement from <?= $e($destFull) ?>, for the <?= $e($programName) ?>, we certify that:
</p>

<div style="margin-bottom: 16px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 196px;">Name</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studentName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Field of Study Origin</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($fieldOfStudy) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Institution of Study Origin</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Politeknik Negeri Jakarta</td>
        </tr>
        <tr>
            <td class="kv-label">Passport No</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($passportNo) ?></td>
        </tr>
    </table>
</div>

<p class="para">
    Is an active student at Politeknik Negeri Jakarta. He has been officially accepted as an <?= $e($goAs) ?> in the <?= $e($programName) ?> at <?= $e($destFull) ?>. The exchange program will take place for one semester, from <?= $startDateHtml ?>, to <?= $endDateHtml ?>.
</p>

<p class="para">
    We acknowledge and guarantee that he will not seek employment or permanent residency in <?= $e($destCountry) ?> and will return to Indonesia upon completion of the program. The tuition and dormitory fees for the program are waived by the host university. All other living and personal expenses, including airfare, visa, and health insurance, will be fully covered by his Parents.
</p>

<p class="para-left">
    This letter has been issued as a reference to support the student’s visa application process.<br>
    Thank you for your kind attention.
</p>

<div class="sig-block">
    <div>${tanggal_naskah}</div>
    <div>${jabatan_pengirim},</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
