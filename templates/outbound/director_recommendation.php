<?php declare(strict_types=1);

/**
 * Template: Director Recommendation Letter.pdf
 *
 * @var array<string, mixed> $user
 * @var array<string, mixed> $program
 * @var array<string, string> $data
 * @var callable $e
 */

$studentName = trim((string) ($user["full_name"] ?? "")) ?: "-";
$department = trim((string) ($user["department_name"] ?? "")) ?: "-";
$programName = trim((string) ($program["program_name"] ?? "")) ?: "International Program";
$destInstitution = trim((string) ($program["dest_institution"] ?? "")) ?: "-";
$destCountry = trim((string) ($program["dest_country"] ?? "")) ?: "-";
$destFull = trim($destInstitution . ", " . $destCountry, ", ");
$goAs = trim((string) ($data["go_as"] ?? "")) ?: "program";
?>
<div style="margin-bottom: 24px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 96px;">Ref.</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">${nomor_naskah}</td>
        </tr>
        <tr>
            <td class="kv-label">Subject</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Recommendation Letter</td>
        </tr>
    </table>
</div>

<p class="para-left" style="font-weight: 700; margin-bottom: 16px;">To Whom It May Concern,</p>

<p class="para">
    It is with great pleasure that I, Dr. Syamsurizal, S.E., M.M., Director of Politeknik Negeri Jakarta (PNJ), provide this recommendation letter in support of <?= $e($studentName) ?>, a student of our <?= $e($department) ?> Department at Politeknik Negeri Jakarta, for his application to participate in the <?= $e($programName) ?> at <?= $e($destFull) ?>.
</p>

<p class="para">
    During his studies at Politeknik Negeri Jakarta, <?= $e($studentName) ?> has demonstrated responsibility, discipline, good communication skills, and a strong willingness to learn. He is also able to work effectively both independently and as part of a team, and has shown adaptability in interacting with people from diverse backgrounds.
</p>

<p class="para">
    We believe that this <?= $e($programName) ?> will provide <?= $e($studentName) ?> with valuable practical experience, enhance his professional and cross-cultural skills, and broaden his understanding of international working environments.
</p>

<p class="para">
    Therefore, I am pleased to recommend <?= $e($studentName) ?> for this program. I am confident that he will participate responsibly and represent Politeknik Negeri Jakarta positively throughout the <?= $e($programName) ?>.
</p>

<p class="para-left">Should you require any further information, please do not hesitate to contact me.</p>

<div class="sig-block">
    <div>Depok, ${tanggal_naskah}</div>
    <div>${jabatan_pengirim}</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
