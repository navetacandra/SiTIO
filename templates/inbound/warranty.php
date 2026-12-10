<?php declare(strict_types=1);

/**
 * Template: SP Penjamin - Inbound.pdf (letter_type = warranty)
 *
 * @var array<string, string> $data
 * @var array<string, mixed> $program
 * @var callable $e
 * @var callable $fmtIdDate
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
?>
<div class="letter-heading-center" style="margin-bottom: 20px;">
    <div style="font-weight: 700;">SURAT PERNYATAAN</div>
    <div>Nomor ${nomor_naskah}</div>
</div>

<div style="margin-bottom: 14px;">
    <div style="margin-bottom: 4px;">Yang bertanda tangan di bawah ini:</div>
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 170px;">Nama</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Dr. Syamsurizal, S.E., M.M.</td>
        </tr>
        <tr>
            <td class="kv-label">Tempat, tanggal lahir</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Padang, 10 Oktober 1965</td>
        </tr>
        <tr>
            <td class="kv-label">Jenis Kelamin</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Laki - laki</td>
        </tr>
        <tr>
            <td class="kv-label">Kewarganegaraan</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Indonesia</td>
        </tr>
        <tr>
            <td class="kv-label">NIK</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">3175021010650003</td>
        </tr>
        <tr>
            <td class="kv-label">Alamat di Indonesia</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Jl. Jeruk II No.6 RT.003 RW.008 Kelurahan Rawamangun<br>Kecamatan Pulogadung Jakarta Timur, DKI Jakarta</td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 14px;">
    <p class="para-left" style="margin-bottom: 4px;">
        Selaku sponsor yang bertanggung jawab atas biaya pendidikan selama belajar di Politeknik Negeri Jakarta terhadap calon peserta didik WNA:
    </p>
    <table class="kv-table">
        <tr>
            <td class="kv-label" style="width: 224px;">Nama</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($applicantName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Tempat dan tanggal lahir</td>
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
            <td class="kv-label">Perguruan Tinggi (PT) yang dituju</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Politeknik Negeri Jakarta</td>
        </tr>
        <tr>
            <td class="kv-label">Alamat PTV</td>
            <td class="kv-colon">:</td>
            <td class="kv-value">Jl. Prof. Dr. G. A. Siwabessy, Kampus UI, Depok</td>
        </tr>
        <tr>
            <td class="kv-label">Program / Jenjang</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($programName) ?></td>
        </tr>
        <tr>
            <td class="kv-label">Program Studi</td>
            <td class="kv-colon">:</td>
            <td class="kv-value"><?= $e($studyProgram) ?></td>
        </tr>
    </table>
</div>

<p class="para">
    Demikian surat pernyataan dari penjamin atau penanggungjawab selama belajar ini saya buat dengan sebenar-benarnya untuk dapat digunakan sebagaimana mestinya.
</p>

<div class="sig-block" style="margin-top: 22px;">
    <div>Depok, ${tanggal_naskah}</div>
    <div>${jabatan_pengirim},</div>
    <div class="sig-space">${ttd_pengirim}</div>
    <div class="sig-name">
        <div>${nama_pengirim}</div>
        <div>NIP ${nip_pengirim}</div>
    </div>
</div>
