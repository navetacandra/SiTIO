<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$currentUser = auth_user();
$programs = (new Program())->all("inbound");
$selectedProgram = (string) ($_POST["program_id"] ?? "");
$selectedLetterType = (string) ($_POST["letter_type"] ?? "warranty");
if (!in_array($selectedLetterType, InboundRequest::LETTER_TYPES, true)) {
    $selectedLetterType = "warranty";
}
$selectedGender = (string) ($_POST["gender"] ?? "");
$isReadonlyEmail = $currentUser !== null && !is_admin();
$defaultName = $isReadonlyEmail ? (string) $currentUser["full_name"] : "";
$defaultEmail = $isReadonlyEmail ? (string) $currentUser["email"] : "";

$previewProgramsById = [];
foreach ($programs as $pRow) {
    $previewProgramsById[(string) $pRow["program_id"]] = $pRow;
}

$inboundLetterLabels = [
    "warranty" => "SP Penjamin - Surat Pernyataan (Warranty)",
    "exchange" => "Izin Belajar - Permohonan Izin Belajar (Exchange)",
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

page_start("Create Inbound Request");
?>
<div class="title-container">
    <h2 class="title">Create Inbound</h2>
    <p class="subtitle">A new inbound request starts in Pending status.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/inbound/create",
) ?>" enctype="multipart/form-data">
<div class="doc-create-layout">
<div class="doc-create-form-col">
    <div class="card">
        <div class="title-container"><h3 class="title">Applicant</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="name">Full Name<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="name" name="name" placeholder="Full name of the applicant" value="<?= old(
                    "name",
                    $defaultName,
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="email">Email<small class="required-mark">*</small></label>
                <div class="input-group"><input type="email" id="email" name="email" placeholder="Email of the applicant" value="<?= old(
                    "email",
                    $defaultEmail,
                ) ?>"<?= $isReadonlyEmail ? " readonly" : "" ?> required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="birth_date">Birth Date<small class="required-mark">*</small></label>
                <div class="input-group"><input type="date" id="birth_date" name="birth_date" value="<?= old(
                    "birth_date",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="birth_location">Birth Location<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="birth_location" name="birth_location" placeholder="Birth location of the applicant" value="<?= old(
                    "birth_location",
                ) ?>" required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="gender">Gender<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Laki - laki"<?= $selectedGender === "Laki - laki" ? " selected" : "" ?>>Male (Laki - laki)</option>
                        <option value="Perempuan"<?= $selectedGender === "Perempuan" ? " selected" : "" ?>>Female (Perempuan)</option>
                    </select>
                </div>
            </div>
            <div class="form-input">
                <label for="nationality">Nationality<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="nationality" name="nationality" placeholder="Nationality of the applicant (e.g. Malaysia, Japan)" value="<?= old(
                    "nationality",
                ) ?>" required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="residential_address">Residential Address<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="residential_address" name="residential_address" placeholder="Residential address of the applicant" required><?= old(
                    "residential_address",
                ) ?></textarea></div>
            </div>
            <div class="form-input">
                <label for="dest_address">Destination Address<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="dest_address" name="dest_address" placeholder="Destination address in Indonesia" required><?= old(
                    "dest_address",
                ) ?></textarea></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="paspor_num">Passport Number<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="paspor_num" name="paspor_num" placeholder="Passport number of the applicant" value="<?= old(
                    "paspor_num",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="paspor_exp">Passport Expiry Date<small class="required-mark">*</small></label>
                <div class="input-group"><input type="date" id="paspor_exp" name="paspor_exp" value="<?= old(
                    "paspor_exp",
                ) ?>" required></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Program</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="letter_type">Letter Type<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="letter_type" name="letter_type" required>
                        <?php foreach (
                            InboundRequest::LETTER_TYPES
                            as $type
                        ): ?>
                            <option value="<?= e($type) ?>"<?= $type ===
$selectedLetterType
    ? " selected"
    : "" ?>><?= e(ucfirst($type)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-input">
                <label for="program_id">Inbound Program<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="program_id" name="program_id" required>
                        <option value="">Select program</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= e(
                                $program["program_id"],
                            ) ?>"<?= $program["program_id"] === $selectedProgram
    ? " selected"
    : "" ?>><?= e($program["program_name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Documents</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="loa_file">LOA File<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input id="loa_file" name="loa_file" type="file" accept="application/pdf" class="file-upload-input" required>
                    <label for="loa_file" class="label-file">
                        <?= upload_icon_svg() ?>
                        <div><p class="file-label-text">Add File</p><small class="input-hint">PDF (max. 2MB)</small></div>
                    </label>
                </div>
            </div>
            <div class="form-input">
                <label for="paspor_file">Passport File<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input id="paspor_file" name="paspor_file" type="file" accept="application/pdf" class="file-upload-input" required>
                    <label for="paspor_file" class="label-file">
                        <?= upload_icon_svg() ?>
                        <div><p class="file-label-text">Add File</p><small class="input-hint">PDF (max. 2MB)</small></div>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create Inbound</button>
        <a href="<?= e(BASE_URL . "/inbound") ?>" class="back">Cancel</a>
    </div>
</div>

<div class="doc-preview-col">
    <div class="card doc-preview-card">
        <div class="doc-preview-top">
            <div class="title-container">
                <h3 class="title">Live Preview Surat</h3>
                <p class="subtitle2">Pratinjau surat otomatis mengikuti data dan jenis surat yang dipilih</p>
            </div>
        </div>

        <div class="form-input doc-preview-selector">
            <label for="inbound_preview_template">Pilih Dokumen untuk Preview &amp; Generate</label>
            <div class="input-group">
                <select id="inbound_preview_template">
                    <?php foreach (InboundRequest::LETTER_TYPES as $type): ?>
                        <option value="<?= e($type) ?>"<?= $type === $selectedLetterType
    ? " selected"
    : "" ?>><?= e(
    $inboundLetterLabels[$type] ?? ucfirst($type),
) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="doc-preview-viewport">
            <div class="doc-preview-stage" id="inbound_preview_stage">
                <div class="doc-preview-sheet" id="inbound_preview_sheet"></div>
            </div>
        </div>

        <div class="doc-preview-actions">
            <span class="doc-preview-hint">Tersinkron otomatis dengan pilihan Letter Type</span>
            <button type="submit" id="btn_generate_inbound_pdf_preview" class="btn-outline-green" formaction="<?= e(
                BASE_URL . "/inbound/generate-doc",
            ) ?>" formnovalidate>Download PDF</button>
        </div>
    </div>
</div>
</div>
</form>
<script>
    const inboundProgramsById = <?= json_encode($previewProgramsById, $jsonFlags) ?>;
    const inboundLogoUrl = <?= json_encode(BASE_URL . "/templates/pnj_logo.jpg", $jsonFlags) ?>;

    const inboundPreviewStage = document.getElementById('inbound_preview_stage');
    const inboundPreviewSheet = document.getElementById('inbound_preview_sheet');
    const inboundLetterTypeSelect = document.getElementById('letter_type');
    const inboundPreviewSelect = document.getElementById('inbound_preview_template');

    function escHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function nl2brEsc(val) {
        return escHtml(val).replace(/\r?\n/g, '<br>');
    }

    function fmtIdDate(str) {
        const s = String(str || '').trim();
        if (!s) return '';
        const match = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (!match) return s;
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        const y = parseInt(match[1], 10);
        const m = parseInt(match[2], 10) - 1;
        const d = parseInt(match[3], 10);
        if (!months[m]) return s;
        return `${d} ${months[m]} ${y}`;
    }

    function fmtDuration(startStr, endStr) {
        if (!startStr || !endStr) return '-';
        const s = new Date(startStr);
        const e = new Date(endStr);
        if (isNaN(s.getTime()) || isNaN(e.getTime()) || e < s) return '-';
        const diffDays = Math.max(1, Math.round((e - s) / (1000 * 60 * 60 * 24)));
        const months = Math.round(diffDays / 30);
        if (months >= 1) return `${months} Bulan`;
        return `${diffDays} Hari`;
    }

    function inboundKopHtml() {
        return `
            <table class="pv-kop">
                <tr>
                    <td class="pv-kop-logo"><img src="${escHtml(inboundLogoUrl)}" alt="Logo PNJ"></td>
                    <td class="pv-kop-text">
                        <div class="pv-kop-ministry">KEMENTERIAN PENDIDIKAN TINGGI, SAINS</div>
                        <div class="pv-kop-ministry">DAN TEKNOLOGI</div>
                        <div class="pv-kop-pnj">POLITEKNIK NEGERI JAKARTA</div>
                        <div class="pv-kop-addr">Jalan Prof.DR.G.A.Siwabessy, Kampus UI, Depok 16425</div>
                        <div class="pv-kop-addr">Telepon (021) 7270036, Hunting, Fax (021) 7270034</div>
                        <div class="pv-kop-addr">Laman: <span class="pv-kop-link">http://www.pnj.ac.id</span>, Posel: <span class="pv-kop-link">humas@pnj.ac.id</span></div>
                    </td>
                </tr>
            </table>
            <hr class="pv-divider">
        `;
    }

    function scaleInboundPreview() {
        if (!inboundPreviewStage || !inboundPreviewSheet) return;
        const avail = inboundPreviewStage.clientWidth;
        if (avail <= 0) return;
        const scale = Math.min(1, avail / 794);
        inboundPreviewSheet.style.transform = `scale(${scale})`;
        inboundPreviewStage.style.height = `${Math.ceil(inboundPreviewSheet.scrollHeight * scale)}px`;
    }

    function renderInboundPreview() {
        if (!inboundPreviewSheet) return;
        const name = document.getElementById('name')?.value.trim() || '(Nama Peserta)';
        const birthLoc = document.getElementById('birth_location')?.value.trim() || '';
        const birthDate = fmtIdDate(document.getElementById('birth_date')?.value.trim() || '');
        const birthPlaceDate = [birthLoc, birthDate].filter(Boolean).join(', ') || '-';
        const gender = document.getElementById('gender')?.value.trim() || '-';
        const nationalityInput = document.getElementById('nationality')?.value.trim() || '';
        const resAddr = document.getElementById('residential_address')?.value.trim() || '-';
        const destAddr = document.getElementById('dest_address')?.value.trim() || '-';
        const pasporNum = document.getElementById('paspor_num')?.value.trim() || '-';
        const pasporExp = fmtIdDate(document.getElementById('paspor_exp')?.value.trim() || '') || '-';
        const letterType = inboundLetterTypeSelect?.value || 'warranty';
        const programId = document.getElementById('program_id')?.value || '';
        const program = inboundProgramsById[programId] || {};

        const nationality = nationalityInput || program.dest_country || '-';
        const programName = program.program_name || '-';
        const studyProgram = program.study_program_name || '-';
        const duration = fmtDuration(program.start_at, program.end_at);

        let body = '';
        if (letterType === 'warranty') {
            body = `
                <div class="pv-center">
                    <div style="font-weight: 700;">SURAT PERNYATAAN</div>
                    <div>Nomor \${nomor_naskah}</div>
                </div>
                <div style="margin-bottom: 14px;">
                    <div style="margin-bottom: 4px;">Yang bertanda tangan di bawah ini:</div>
                    <table class="pv-kv">
                        <tr><td style="width: 170px;">Nama</td><td style="width: 14px;">:</td><td>Dr. Syamsurizal, S.E., M.M.</td></tr>
                        <tr><td>Tempat, tanggal lahir</td><td>:</td><td>Padang, 10 Oktober 1965</td></tr>
                        <tr><td>Jenis Kelamin</td><td>:</td><td>Laki - laki</td></tr>
                        <tr><td>Kewarganegaraan</td><td>:</td><td>Indonesia</td></tr>
                        <tr><td>NIK</td><td>:</td><td>3175021010650003</td></tr>
                        <tr><td>Alamat di Indonesia</td><td>:</td><td>Jl. Jeruk II No.6 RT.003 RW.008 Kelurahan Rawamangun<br>Kecamatan Pulogadung Jakarta Timur, DKI Jakarta</td></tr>
                    </table>
                </div>
                <div style="margin-bottom: 14px;">
                    <p class="pv-p-left" style="margin-bottom: 4px;">Selaku sponsor yang bertanggung jawab atas biaya pendidikan selama belajar di Politeknik Negeri Jakarta terhadap calon peserta didik WNA:</p>
                    <table class="pv-kv">
                        <tr><td style="width: 220px;">Nama</td><td style="width: 14px;">:</td><td>${escHtml(name)}</td></tr>
                        <tr><td>Tempat dan tanggal lahir</td><td>:</td><td>${escHtml(birthPlaceDate)}</td></tr>
                        <tr><td>Jenis Kelamin</td><td>:</td><td>${escHtml(gender)}</td></tr>
                        <tr><td>Kewarganegaraan</td><td>:</td><td>${escHtml(nationality)}</td></tr>
                        <tr><td>Nomor Paspor</td><td>:</td><td>${escHtml(pasporNum)}</td></tr>
                        <tr><td>Masa Berlaku Paspor</td><td>:</td><td>${escHtml(pasporExp)}</td></tr>
                        <tr><td>Alamat di Luar Negeri</td><td>:</td><td>${nl2brEsc(resAddr)}</td></tr>
                        <tr><td>Alamat di Indonesia</td><td>:</td><td>${nl2brEsc(destAddr)}</td></tr>
                        <tr><td>Perguruan Tinggi (PT) yang dituju</td><td>:</td><td>Politeknik Negeri Jakarta</td></tr>
                        <tr><td>Alamat PTV</td><td>:</td><td>Jl. Prof. Dr. G. A. Siwabessy, Kampus UI, Depok</td></tr>
                        <tr><td>Program / Jenjang</td><td>:</td><td>${escHtml(programName)}</td></tr>
                        <tr><td>Program Studi</td><td>:</td><td>${escHtml(studyProgram)}</td></tr>
                    </table>
                </div>
                <p class="pv-p">Demikian surat pernyataan dari penjamin atau penanggungjawab selama belajar ini saya buat dengan sebenar-benarnya untuk dapat digunakan sebagaimana mestinya.</p>
                <div class="pv-sig">
                    <div>Depok, \${tanggal_naskah}</div>
                    <div>\${jabatan_pengirim},</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        } else {
            body = `
                <table class="pv-kv" style="margin-bottom: 18px;">
                    <tr><td style="width: 96px;">Nomor</td><td style="width: 14px;">:</td><td>\${nomor_naskah}</td><td style="text-align: right; white-space: nowrap;">\${tanggal_naskah}</td></tr>
                    <tr><td>Lampiran</td><td>:</td><td colspan="2">-</td></tr>
                    <tr><td>Hal</td><td>:</td><td colspan="2">Permohonan Izin Belajar bagi Mahasiswa Asing<br>di Politeknik Negeri Jakarta</td></tr>
                </table>
                <div style="margin-bottom: 18px;">
                    <div>Yth. Direktur Kelembagaan</div>
                    <div>Direktorat Jenderal Pendidikan Tinggi</div>
                    <div>Kementerian Pendidikan Tinggi, Sains dan Teknologi</div>
                    <div>Jakarta</div>
                </div>
                <p class="pv-p">Dengan hormat kami sampaikan permohonan izin belajar peserta didik Warga Negara Asing (WNA) di Politeknik Negeri Jakarta alamat Jl. Prof. Dr. G. A. Siwabessy, Kampus UI Depok.</p>
                <table class="pv-kv" style="margin-bottom: 14px;">
                    <tr><td style="width: 184px;">Nama</td><td style="width: 14px;">:</td><td>${escHtml(name)}</td></tr>
                    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>${escHtml(birthPlaceDate)}</td></tr>
                    <tr><td>Jenis Kelamin</td><td>:</td><td>${escHtml(gender)}</td></tr>
                    <tr><td>Kewarganegaraan</td><td>:</td><td>${escHtml(nationality)}</td></tr>
                    <tr><td>Nomor Paspor</td><td>:</td><td>${escHtml(pasporNum)}</td></tr>
                    <tr><td>Masa Berlaku Paspor</td><td>:</td><td>${escHtml(pasporExp)}</td></tr>
                    <tr><td>Alamat di Luar Negeri</td><td>:</td><td>${nl2brEsc(resAddr)}</td></tr>
                    <tr><td>Alamat di Indonesia</td><td>:</td><td>${nl2brEsc(destAddr)}</td></tr>
                    <tr><td>Program/Jenjang</td><td>:</td><td>${escHtml(programName)}</td></tr>
                    <tr><td>Program Studi</td><td>:</td><td>${escHtml(studyProgram)}</td></tr>
                    <tr><td>Lama Izin Belajar</td><td>:</td><td>${escHtml(duration)}</td></tr>
                    <tr><td>Pembiayaan</td><td>:</td><td>Politeknik Negeri Jakarta</td></tr>
                </table>
                <p class="pv-p">Sebagai bahan pertimbangan untuk memberikan surat izin belajar tersebut, terlampir dokumen yang bersangkutan. Demikian surat permohonan ini kami ajukan, atas perkenan Bapak kami ucapkan terima kasih.</p>
                <div class="pv-sig">
                    <div>\${jabatan_pengirim},</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        }

        inboundPreviewSheet.innerHTML = inboundKopHtml() + body;
        requestAnimationFrame(scaleInboundPreview);
    }

    inboundPreviewSelect?.addEventListener('change', () => {
        if (inboundLetterTypeSelect) inboundLetterTypeSelect.value = inboundPreviewSelect.value;
        renderInboundPreview();
    });

    inboundLetterTypeSelect?.addEventListener('change', () => {
        if (inboundPreviewSelect) inboundPreviewSelect.value = inboundLetterTypeSelect.value;
        renderInboundPreview();
    });

    [
        'name',
        'email',
        'birth_date',
        'birth_location',
        'gender',
        'nationality',
        'residential_address',
        'dest_address',
        'paspor_num',
        'paspor_exp',
        'program_id',
    ].forEach((id) => {
        const el = document.getElementById(id);
        el?.addEventListener('input', renderInboundPreview);
        el?.addEventListener('change', renderInboundPreview);
    });

    if (typeof ResizeObserver !== 'undefined' && inboundPreviewStage) {
        new ResizeObserver(scaleInboundPreview).observe(inboundPreviewStage);
    }
    window.addEventListener('resize', scaleInboundPreview);
    renderInboundPreview();

    document.querySelectorAll('.file-upload-input').forEach((input) => {
        input.addEventListener('change', () => {
            const label = document.querySelector(`label[for="${input.id}"] .file-label-text`);
            if (label) {
                label.textContent = input.files && input.files.length > 0 ? input.files[0].name : 'Add File';
            }
        });
    });

    function validateInboundFields(e) {
        const fieldIds = [
            'name',
            'email',
            'birth_date',
            'birth_location',
            'gender',
            'nationality',
            'residential_address',
            'dest_address',
            'paspor_num',
            'paspor_exp',
            'letter_type',
            'program_id',
        ];
        for (const id of fieldIds) {
            const field = document.getElementById(id);
            if (field && !field.checkValidity()) {
                e.preventDefault();
                field.reportValidity();
                return;
            }
        }
    }

    document.getElementById('btn_generate_inbound_pdf_preview')?.addEventListener('click', validateInboundFields);
</script>
<?php page_end(); ?>
