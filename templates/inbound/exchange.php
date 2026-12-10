<?php declare(strict_types=1);

/**
 * Template: Izin Belajar - Inbound.pdf (letter_type = exchange)
 *
 * @var array<string, string> $data
 * @var array<string, mixed> $program
 * @var callable $e
 * @var callable $fmtIdDate
 * @var callable $fmtDuration
 */

$applicantName = trim((string) ($data["name"] ?? "")) ?: "-";
$birthLoc = trim((string) ($data["birth_location"] ?? ""));
$birthDateId = $fmtIdDate((string) ($data["birth_date"] ?? ""));
$birthPlaceDate =
    $birthLoc !== "" && $birthDateId !== ""
        ? $birthLoc . ", " . $birthDateId
        : ($birthLoc !== ""
            ? $birthLoc
            : ($birthDateId !== ""
                ? $birthDateId
                : "-"));
$gender = trim((string) ($data["gender"] ?? "")) ?: "-";
$nationality =
    trim((string) ($data["nationality"] ?? "")) ?:
    (trim((string) ($program["dest_country"] ?? "")) ?: "-");
$pasporNum = trim((string) ($data["paspor_num"] ?? "")) ?: "-";
$pasporExp = $fmtIdDate((string) ($data["paspor_exp"] ?? "")) ?: "-";
$residentialAddress = trim((string) ($data["residential_address"] ?? "")) ?: "-";
$destAddress = trim((string) ($data["dest_address"] ?? "")) ?: "-";
$programName = trim((string) ($program["program_name"] ?? "")) ?: "-";
$studyProgram = trim((string) ($program["study_program_name"] ?? "")) ?: "-";
$duration = $fmtDuration(
    (string) ($program["start_at"] ?? ""),
    (string) ($program["end_at"] ?? ""),
);
?>
<div style="margin-bottom: 22px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 96px;">Nomor</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">${nomor_naskah}</td>
            <td style="text-align: right; white-space: nowrap;">${tanggal_naskah}</td>
        </tr>
        <tr>
            <td class="kv-label">Lampiran</td>
            <td class="kv-colon">:</td>
            <td class="kv-value" colspan="2">-</td>
        </tr>
        <tr>
            <td class="kv-label">Hal</td>
            <td class="kv-colon">:</td>
            <td class="kv-value" colspan="2">
                Permohonan Izin Belajar bagi Mahasiswa Asing<br>
                di Politeknik Negeri Jakarta
            </td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 20px;">
    <div>Yth. Direktur Kelembagaan</div>
    <div>Direktorat Jenderal Pendidikan Tinggi</div>
    <div>Kementerian Pendidikan Tinggi, Sains dan Teknologi</div>
    <div>Jakarta</div>
</div>

<p class="para">
    Dengan hormat kami sampaikan permohonan izin belajar peserta didik Warga Negara Asing (WNA) di Politeknik Negeri Jakarta alamat Jl. Prof. Dr. G. A. Siwabessy, Kampus UI Depok.
</p>

<div style="margin-bottom: 16px;">
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 184px;">Nama</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($applicantName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Tempat, Tanggal Lahir</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($birthPlaceDate) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Jenis Kelamin</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($gender) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Kewarganegaraan</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($nationality) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Nomor Paspor</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($pasporNum) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Masa Berlaku Paspor</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($pasporExp) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Alamat di Luar Negeri</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= nl2br($e($residentialAddress)) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Alamat di Indonesia</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= nl2br($e($destAddress)) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Program/Jenjang</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($programName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Program Studi</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studyProgram) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Lama Izin Belajar</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($duration) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Pembiayaan</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Politeknik Negeri Jakarta</td>
        </tr>
    </table>
</div>

<p class="para">
    Sebagai bahan pertimbangan untuk memberikan surat izin belajar tersebut, terlampir dokumen yang bersangkutan. Demikian surat permohonan ini kami ajukan, atas perkenan Bapak kami ucapkan terima kasih.
</p>

<div class="sig-block">
    <div>${jabatan_pengirim},</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
