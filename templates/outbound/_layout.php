<?php declare(strict_types=1);

/**
 * Shared A4 PNJ official letterhead layout for Outbound PDF templates.
 * Matches the exact kop surat, typography, margins, and signature placement
 * of the 4 official PNJ outbound letter templates.
 *
 * Expected variables:
 * @var string $docTitle
 * @var string $logoDataUri
 * @var string $bodyHtml
 */
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($docTitle, ENT_QUOTES, "UTF-8") ?></title>
<style>
@page {
    size: A4 portrait;
    margin: 0;
}
* {
    box-sizing: border-box;
}
html, body {
    margin: 0;
    padding: 0;
    background: #ffffff;
    color: #000000;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.page {
    width: 210mm;
    min-height: 297mm;
    padding: 15mm 24mm 20mm 24mm;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 10.5pt;
    line-height: 1.42;
    color: #000000;
}
.kop-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 8px;
}
.kop-logo-cell {
    width: 96px;
    vertical-align: middle;
    text-align: center;
    padding-right: 10px;
}
.kop-logo-cell img {
    width: 86px;
    height: auto;
    display: block;
    margin: 0 auto;
}
.kop-text-cell {
    vertical-align: middle;
    text-align: center;
    font-family: "Times New Roman", Times, serif;
    line-height: 1.22;
}
.kop-ministry {
    font-size: 14pt;
    font-weight: 400;
    letter-spacing: 0.1px;
}
.kop-pnj {
    font-size: 14.5pt;
    font-weight: 700;
    letter-spacing: 0.2px;
    margin-top: 1px;
}
.kop-address {
    font-size: 10.5pt;
    font-weight: 400;
    margin-top: 2px;
}
.kop-links a {
    color: #0563c1;
    text-decoration: underline;
}
.kop-divider {
    border: none;
    border-top: 2.2px solid #000000;
    margin: 6px 0 18px 0;
}
.letter-heading-center {
    text-align: center;
    margin-bottom: 24px;
    line-height: 1.4;
}
.kv-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}
.kv-table td {
    padding: 1.5px 0;
    vertical-align: top;
}
.kv-label {
    white-space: nowrap;
    padding-right: 10px !important;
}
.kv-colon {
    width: 16px;
    text-align: left;
}
.kv-value {
    width: auto;
}
.para {
    margin: 0 0 13px 0;
    text-align: justify;
}
.para-left {
    margin: 0 0 13px 0;
    text-align: left;
}
.sig-block {
    margin-top: 28px;
    margin-left: 54%;
    line-height: 1.42;
}
.sig-space {
    height: 44px;
    display: flex;
    align-items: center;
    padding-left: 28px;
}
.sig-name {
    margin-top: 18px;
}
sup {
    font-size: 0.7em;
    line-height: 0;
}
</style>
</head>
<body>
<div class="page">
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <?php if ($logoDataUri !== ""): ?>
                    <img src="<?= $logoDataUri ?>" alt="Logo PNJ">
                <?php endif; ?>
            </td>
            <td class="kop-text-cell">
                <div class="kop-ministry">KEMENTERIAN PENDIDIKAN TINGGI, SAINS</div>
                <div class="kop-ministry">DAN TEKNOLOGI</div>
                <div class="kop-pnj">POLITEKNIK NEGERI JAKARTA</div>
                <div class="kop-address">Jalan Prof.DR.G.A.Siwabessy, Kampus UI, Depok 16425</div>
                <div class="kop-address">Telepon (021) 7270036, Hunting, Fax (021) 7270034</div>
                <div class="kop-address kop-links">Laman: <a href="http://www.pnj.ac.id">http://www.pnj.ac.id</a>, Posel: <a href="mailto:humas@pnj.ac.id">humas@pnj.ac.id</a></div>
            </td>
        </tr>
    </table>
    <hr class="kop-divider">
    <?= $bodyHtml ?>
</div>
</body>
</html>
