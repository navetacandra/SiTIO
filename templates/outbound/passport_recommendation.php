<?php declare(strict_types=1);

/**
 * Template: Rekomendasi Pembuatan Paspor.pdf
 *
 * @var array<string, mixed> $user
 * @var array<string, mixed> $program
 * @var array<string, string> $data
 * @var callable $e
 */

$studentName = trim((string) ($user["full_name"] ?? "")) ?: "-";
$nim =
    trim((string) ($user["nim"] ?? "")) ?:
    (trim((string) ($user["nip"] ?? "")) ?: "-");
$studyProgram =
    trim((string) ($user["study_program_name"] ?? "")) ?:
    (trim((string) ($program["study_program_name"] ?? "")) ?: "-");
$department = trim((string) ($user["department_name"] ?? "")) ?: "-";
$programName = trim((string) ($program["program_name"] ?? "")) ?: "Program Outbound";
$destInstitution = trim((string) ($program["dest_institution"] ?? "")) ?: "-";
$destCountry = trim((string) ($program["dest_country"] ?? "")) ?: "-";
$destFull = trim($destInstitution . ", " . $destCountry, ", ");
?>
<div style="margin-bottom: 18px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 96px;">Nomor</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">${nomor_naskah}</td>
            <td style="text-align: right; white-space: nowrap;">${tanggal_naskah}</td>
        </tr>
        <tr>
            <td class="kv-label">Hal</td>
            <td class="kv-colon">:</td>
            <td class="kv-value" colspan="2">
                Rekomendasi Pembuatan Paspor<br>
                Untuk <?= $e($programName) ?>
            </td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 16px;">
    <div>Yth.</div>
    <div>Kepala Kantor Imigrasi</div>
    <div>Di Tempat</div>
</div>

<div style="margin-bottom: 14px;">
    <div>Dengan hormat,</div>
    <div style="margin-bottom: 4px;">Melalui surat ini kami memberikan rekomendasi kepada mahasiswa kami:</div>
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 122px;">Nama</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studentName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">NIM</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($nim) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Program Studi</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studyProgram) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Jurusan</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($department) ?></td>
        </tr>
    </table>
</div>

<p class="para">
    Mahasiswa tersebut telah diterima untuk mengikuti <?= $e($programName) ?>. Program ini merupakan salah satu implementasi kerja sama Politeknik Negeri Jakarta dengan <?= $e($destFull) ?>. Mahasiswa yang telah diterima diharuskan memiliki paspor yang masih berlaku untuk dapat melanjutkan ke proses selanjutnya.
</p>

<p class="para">
    Oleh karena itu, kami merekomendasikan mahasiswa tersebut untuk diberikan kemudahan dalam proses pengajuan dan penerbitan paspor, guna mendukung kelancaran proses pendidikan yang bersangkutan. Besar harapan kami agar permohonan ini dapat diproses dengan segera, sehingga mahasiswa dapat memenuhi persyaratan untuk mengikuti program tersebut tanpa hambatan.
</p>

<p class="para">
    Atas perhatian dan kerja sama yang baik dari pihak Kantor Imigrasi, kami ucapkan terima kasih.
</p>

<div class="sig-block">
    <div>Depok, ${tanggal_naskah}</div>
    <div>${jabatan_pengirim}</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
