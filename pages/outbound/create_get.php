<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../outbound_pdf_generator.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

$currentUser = require_auth();
$programs = (new Program())->all("outbound");
$users = is_admin()
    ? array_values(
        array_filter(
            (new User())->all(),
            static fn(array $u): bool => (bool) $u["is_active"] &&
                $u["role"] !== "admin",
        ),
    )
    : [];
$selectedProgram = (string) ($_POST["program_id"] ?? "");
$selectedUser = is_admin()
    ? (string) ($_POST["user_id"] ?? "")
    : (string) $currentUser["user_id"];
$selectedLetterType = (string) ($_POST["letter_type"] ?? "enrollment");
if (!in_array($selectedLetterType, OutboundRequest::LETTER_TYPES, true)) {
    $selectedLetterType = "enrollment";
}

$previewUsersById = [];
if (is_admin()) {
    $uStmt = $conn->query(
        "SELECT u.user_id, u.full_name, u.role, u.birth_date, u.birth_location,
            u.admission_date, ul.nim, ul.nip, ul.paspor_num,
            d.department_name, sp.study_program_name
        FROM users u
        LEFT JOIN user_legal ul ON ul.user_id = u.user_id AND ul.deleted_at IS NULL
        LEFT JOIN departments d ON d.department_id = u.department_id AND d.deleted_at IS NULL
        LEFT JOIN study_programs sp ON sp.study_program_id = u.study_program_id AND sp.deleted_at IS NULL
        WHERE u.deleted_at IS NULL AND u.is_active = TRUE AND u.role <> 'admin'",
    );
    foreach ($uStmt->fetchAll() as $uRow) {
        $previewUsersById[(string) $uRow["user_id"]] = $uRow;
    }
} else {
    $uRow = outbound_fetch_user_for_doc($conn, (string) $currentUser["user_id"]);
    if ($uRow !== false) {
        $previewUsersById[(string) $currentUser["user_id"]] = $uRow;
    }
}

$previewProgramsById = [];
foreach ($programs as $pRow) {
    $previewProgramsById[(string) $pRow["program_id"]] = $pRow;
}

$outboundLetterLabels = [
    "enrollment" => "Statement of Enrollment",
    "visa_recommendation" => "Recommendation Letter for Visa Application",
    "passport_recommendation" => "Rekomendasi Pembuatan Paspor",
    "director_recommendation" => "Director Recommendation Letter",
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

page_start("Create Outbound Request");
?>
<div class="title-container">
    <h2 class="title">Create Outbound</h2>
    <p class="subtitle">A new outbound request starts in Pending status.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/outbound/create",
) ?>" enctype="multipart/form-data">
<div class="doc-create-layout">
<div class="doc-create-form-col">
    <div class="card">
        <div class="title-container"><h3 class="title">Applicant</h3></div>
        <div class="form-input">
            <label for="user_id">User<small class="required-mark">*</small></label>
            <div class="input-group">
                <?php if (is_admin()): ?>
                    <select id="user_id" name="user_id" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= e($user["user_id"]) ?>"<?= $user[
    "user_id"
] === $selectedUser
    ? " selected"
    : "" ?>><?= e($user["full_name"] . " (" . $user["role"] . ")") ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input type="hidden" id="user_id" name="user_id" value="<?= e(
                        $currentUser["user_id"],
                    ) ?>">
                    <input type="text" value="<?= e(
                        $currentUser["full_name"] .
                            " (" .
                            $currentUser["role"] .
                            ")",
                    ) ?>" readonly>
                <?php endif; ?>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="academic_year">Academic Year<small class="required-mark">*</small></label>
                <div class="input-group"><input id="academic_year" name="academic_year" type="text" placeholder="Academic year of the applicant (e.g. 2025/2026)" value="<?= old(
                    "academic_year",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="semester">Semester<small class="required-mark">*</small></label>
                <div class="input-group"><input id="semester" name="semester" type="text" placeholder="Semester of the applicant (e.g. 6)" value="<?= old(
                    "semester",
                ) ?>" required></div>
            </div>
        </div>
        <div class="form-input">
            <label for="go_as">Go As<small class="required-mark">*</small></label>
            <div class="input-group"><input id="go_as" name="go_as" type="text" placeholder="Role of the applicant (e.g. Mahasiswa, Dosen)" value="<?= old(
                "go_as",
            ) ?>" required></div>
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Program</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="program_id">Outbound Program<small class="required-mark">*</small></label>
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
            <div class="form-input">
                <label for="letter_type">Letter Type<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="letter_type" name="letter_type" required>
                        <?php foreach (
                            OutboundRequest::LETTER_TYPES
                            as $type
                        ): ?>
                            <option value="<?= e($type) ?>"<?= $type ===
$selectedLetterType
    ? " selected"
    : "" ?>><?= e(ucwords(str_replace("_", " ", $type))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Documents</h3></div>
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
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create Outbound</button>
        <a href="<?= e(BASE_URL . "/outbound") ?>" class="back">Cancel</a>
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
            <label for="outbound_preview_template">Pilih Dokumen untuk Preview &amp; Generate</label>
            <div class="input-group">
                <select id="outbound_preview_template">
                    <?php foreach (OutboundRequest::LETTER_TYPES as $type): ?>
                        <option value="<?= e($type) ?>"<?= $type === $selectedLetterType
    ? " selected"
    : "" ?>><?= e(
    $outboundLetterLabels[$type] ?? ucwords(str_replace("_", " ", $type)),
) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="doc-preview-viewport">
            <div class="doc-preview-stage" id="outbound_preview_stage">
                <div class="doc-preview-sheet" id="outbound_preview_sheet"></div>
            </div>
        </div>

        <div class="doc-preview-actions">
            <span class="doc-preview-hint">Tersinkron otomatis dengan pilihan Letter Type</span>
            <button type="submit" id="btn_generate_outbound_pdf_preview" class="btn-outline-green" formaction="<?= e(
                BASE_URL . "/outbound/generate-doc",
            ) ?>" formnovalidate>Download PDF</button>
        </div>
    </div>
</div>
</div>
</form>
<script>
    const outboundUsersById = <?= json_encode($previewUsersById, $jsonFlags) ?>;
    const outboundProgramsById = <?= json_encode($previewProgramsById, $jsonFlags) ?>;
    const outboundLogoUrl = <?= json_encode(BASE_URL . "/templates/pnj_logo.jpg", $jsonFlags) ?>;

    const outboundPreviewStage = document.getElementById('outbound_preview_stage');
    const outboundPreviewSheet = document.getElementById('outbound_preview_sheet');
    const letterTypeSelect = document.getElementById('letter_type');
    const previewTemplateSelect = document.getElementById('outbound_preview_template');

    function escHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function fmtEnOrdinalDate(str) {
        const s = String(str || '').trim();
        if (!s) return '';
        const match = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (!match) return escHtml(s);
        const months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December',
        ];
        const y = match[1];
        const m = parseInt(match[2], 10) - 1;
        const d = parseInt(match[3], 10);
        if (!months[m]) return escHtml(s);
        const mod100 = d % 100;
        let suffix = 'th';
        if (mod100 < 11 || mod100 > 13) {
            if (d % 10 === 1) suffix = 'st';
            else if (d % 10 === 2) suffix = 'nd';
            else if (d % 10 === 3) suffix = 'rd';
        }
        return `${months[m]} ${d}<sup>${suffix}</sup>, ${y}`;
    }

    function outboundKopHtml() {
        return `
            <table class="pv-kop">
                <tr>
                    <td class="pv-kop-logo"><img src="${escHtml(outboundLogoUrl)}" alt="Logo PNJ"></td>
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

    function scaleOutboundPreview() {
        if (!outboundPreviewStage || !outboundPreviewSheet) return;
        const avail = outboundPreviewStage.clientWidth;
        if (avail <= 0) return;
        const scale = Math.min(1, avail / 794);
        outboundPreviewSheet.style.transform = `scale(${scale})`;
        outboundPreviewStage.style.height = `${Math.ceil(outboundPreviewSheet.scrollHeight * scale)}px`;
    }

    function renderOutboundPreview() {
        if (!outboundPreviewSheet) return;
        const userId = document.getElementById('user_id')?.value || '';
        const programId = document.getElementById('program_id')?.value || '';
        const academicYear = document.getElementById('academic_year')?.value.trim() || '-';
        const semester = document.getElementById('semester')?.value.trim() || '-';
        const goAs = document.getElementById('go_as')?.value.trim() || 'exchange student';
        const letterType = letterTypeSelect?.value || 'enrollment';

        const user = outboundUsersById[userId] || {};
        const program = outboundProgramsById[programId] || {};

        const fullName = user.full_name || '(Nama Mahasiswa)';
        const studentId = user.nim || user.nip || '-';
        const birthLoc = user.birth_location || '';
        const birthDateHtml = fmtEnOrdinalDate(user.birth_date || '');
        const birthPlaceDate = birthLoc && birthDateHtml
            ? `${escHtml(birthLoc)}, ${birthDateHtml}`
            : (birthLoc ? escHtml(birthLoc) : (birthDateHtml || '-'));
        const department = user.department_name || '-';
        const studyProgram = user.study_program_name || program.study_program_name || '-';
        const programName = program.program_name || '(Outbound Program)';
        const admissionDateHtml = fmtEnOrdinalDate(user.admission_date || '') || '-';
        const passportNo = user.paspor_num || '-';
        const destInst = program.dest_institution || '(Host Institution)';
        const destCountry = program.dest_country || '(Country)';
        const destFull = `${destInst}, ${destCountry}`;
        const startDateHtml = fmtEnOrdinalDate(program.start_at || '') || '-';
        const endDateHtml = fmtEnOrdinalDate(program.end_at || '') || '-';

        let body = '';
        if (letterType === 'enrollment') {
            body = `
                <div class="pv-center">
                    <div>STATEMENT OF ENROLLMENT</div>
                    <div>Nomor \${nomor_naskah}</div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="margin-bottom: 4px;">I, the undersigned:</div>
                    <table class="pv-kv">
                        <tr><td style="width: 148px;">Name</td><td style="width: 14px;">:</td><td>Prof. Iwan Susanto, M.T., Ph.D.</td></tr>
                        <tr><td>NIP</td><td>:</td><td>197905042006041002</td></tr>
                        <tr><td>Position</td><td>:</td><td>Vice Director of Academic</td></tr>
                        <tr><td>Institution</td><td>:</td><td>Politeknik Negeri Jakarta</td></tr>
                    </table>
                </div>
                <div style="margin-bottom: 14px;">
                    <div style="margin-bottom: 4px;">Hereby declare that:</div>
                    <table class="pv-kv">
                        <tr><td style="width: 148px;">Name</td><td style="width: 14px;">:</td><td>${escHtml(fullName)}</td></tr>
                        <tr><td>Student ID Number</td><td>:</td><td>${escHtml(studentId)}</td></tr>
                        <tr><td>Place, Date of Birth</td><td>:</td><td>${birthPlaceDate}</td></tr>
                        <tr><td>Department</td><td>:</td><td>${escHtml(department)}</td></tr>
                        <tr><td>Study Program</td><td>:</td><td>${escHtml(studyProgram)}</td></tr>
                        <tr><td>Program</td><td>:</td><td>${escHtml(programName)}</td></tr>
                        <tr><td>Semester</td><td>:</td><td>${escHtml(semester)}</td></tr>
                        <tr><td>Academic Year</td><td>:</td><td>${escHtml(academicYear)}</td></tr>
                        <tr><td>Date of Admission</td><td>:</td><td>${admissionDateHtml}</td></tr>
                    </table>
                </div>
                <p class="pv-p-left">is an active student and is currently enrolled at Politeknik Negeri Jakarta.</p>
                <div class="pv-sig">
                    <div>\${tanggal_naskah}</div>
                    <div>\${jabatan_pengirim},</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        } else if (letterType === 'visa_recommendation') {
            body = `
                <table class="pv-kv" style="margin-bottom: 20px;">
                    <tr><td style="width: 96px;">Ref</td><td style="width: 14px;">:</td><td>\${nomor_naskah}</td></tr>
                    <tr><td>Subject</td><td>:</td><td>Recommendation Letter for Visa Application</td></tr>
                </table>
                <p class="pv-p-left" style="margin-bottom: 18px;">To whom it may concern</p>
                <p class="pv-p">Dear Sir/Madam,<br>Based on the acceptance announcement from ${escHtml(destFull)}, for the ${escHtml(programName)}, we certify that:</p>
                <table class="pv-kv" style="margin-bottom: 14px;">
                    <tr><td style="width: 190px;">Name</td><td style="width: 14px;">:</td><td>${escHtml(fullName)}</td></tr>
                    <tr><td>Field of Study Origin</td><td>:</td><td>${escHtml(studyProgram)}</td></tr>
                    <tr><td>Institution of Study Origin</td><td>:</td><td>Politeknik Negeri Jakarta</td></tr>
                    <tr><td>Passport No</td><td>:</td><td>${escHtml(passportNo)}</td></tr>
                </table>
                <p class="pv-p">Is an active student at Politeknik Negeri Jakarta. He has been officially accepted as an ${escHtml(goAs)} in the ${escHtml(programName)} at ${escHtml(destFull)}. The exchange program will take place for one semester, from ${startDateHtml}, to ${endDateHtml}.</p>
                <p class="pv-p">We acknowledge and guarantee that he will not seek employment or permanent residency in ${escHtml(destCountry)} and will return to Indonesia upon completion of the program. The tuition and dormitory fees for the program are waived by the host university. All other living and personal expenses, including airfare, visa, and health insurance, will be fully covered by his Parents.</p>
                <p class="pv-p-left">This letter has been issued as a reference to support the student’s visa application process.<br>Thank you for your kind attention.</p>
                <div class="pv-sig">
                    <div>\${tanggal_naskah}</div>
                    <div>\${jabatan_pengirim},</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        } else if (letterType === 'passport_recommendation') {
            body = `
                <table class="pv-kv" style="margin-bottom: 18px;">
                    <tr><td style="width: 96px;">Nomor</td><td style="width: 14px;">:</td><td>\${nomor_naskah}</td><td style="text-align: right; white-space: nowrap;">\${tanggal_naskah}</td></tr>
                    <tr><td>Hal</td><td>:</td><td colspan="2">Rekomendasi Pembuatan Paspor<br>Untuk ${escHtml(programName)}</td></tr>
                </table>
                <div style="margin-bottom: 14px;"><div>Yth.</div><div>Kepala Kantor Imigrasi</div><div>Di Tempat</div></div>
                <div style="margin-bottom: 12px;">
                    <div>Dengan hormat,</div>
                    <div style="margin-bottom: 4px;">Melalui surat ini kami memberikan rekomendasi kepada mahasiswa kami:</div>
                    <table class="pv-kv">
                        <tr><td style="width: 122px;">Nama</td><td style="width: 14px;">:</td><td>${escHtml(fullName)}</td></tr>
                        <tr><td>NIM</td><td>:</td><td>${escHtml(studentId)}</td></tr>
                        <tr><td>Program Studi</td><td>:</td><td>${escHtml(studyProgram)}</td></tr>
                        <tr><td>Jurusan</td><td>:</td><td>${escHtml(department)}</td></tr>
                    </table>
                </div>
                <p class="pv-p">Mahasiswa tersebut telah diterima untuk mengikuti ${escHtml(programName)}. Program ini merupakan salah satu implementasi kerja sama Politeknik Negeri Jakarta dengan ${escHtml(destFull)}. Mahasiswa yang telah diterima diharuskan memiliki paspor yang masih berlaku untuk dapat melanjutkan ke proses selanjutnya.</p>
                <p class="pv-p">Oleh karena itu, kami merekomendasikan mahasiswa tersebut untuk diberikan kemudahan dalam proses pengajuan dan penerbitan paspor, guna mendukung kelancaran proses pendidikan yang bersangkutan. Besar harapan kami agar permohonan ini dapat diproses dengan segera, sehingga mahasiswa dapat memenuhi persyaratan untuk mengikuti program tersebut tanpa hambatan.</p>
                <p class="pv-p">Atas perhatian dan kerja sama yang baik dari pihak Kantor Imigrasi, kami ucapkan terima kasih.</p>
                <div class="pv-sig">
                    <div>Depok, \${tanggal_naskah}</div>
                    <div>\${jabatan_pengirim}</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        } else {
            body = `
                <table class="pv-kv" style="margin-bottom: 20px;">
                    <tr><td style="width: 96px;">Ref.</td><td style="width: 14px;">:</td><td>\${nomor_naskah}</td></tr>
                    <tr><td>Subject</td><td>:</td><td>Recommendation Letter</td></tr>
                </table>
                <p class="pv-p-left" style="font-weight: 700; margin-bottom: 14px;">To Whom It May Concern,</p>
                <p class="pv-p">It is with great pleasure that I, Dr. Syamsurizal, S.E., M.M., Director of Politeknik Negeri Jakarta (PNJ), provide this recommendation letter in support of ${escHtml(fullName)}, a student of our ${escHtml(department)} Department at Politeknik Negeri Jakarta, for his application to participate in the ${escHtml(programName)} at ${escHtml(destFull)}.</p>
                <p class="pv-p">During his studies at Politeknik Negeri Jakarta, ${escHtml(fullName)} has demonstrated responsibility, discipline, good communication skills, and a strong willingness to learn. He is also able to work effectively both independently and as part of a team, and has shown adaptability in interacting with people from diverse backgrounds.</p>
                <p class="pv-p">We believe that this ${escHtml(programName)} will provide ${escHtml(fullName)} with valuable practical experience, enhance his professional and cross-cultural skills, and broaden his understanding of international working environments.</p>
                <p class="pv-p">Therefore, I am pleased to recommend ${escHtml(fullName)} for this program. I am confident that he will participate responsibly and represent Politeknik Negeri Jakarta positively throughout the ${escHtml(programName)}.</p>
                <p class="pv-p-left">Should you require any further information, please do not hesitate to contact me.</p>
                <div class="pv-sig">
                    <div>Depok, \${tanggal_naskah}</div>
                    <div>\${jabatan_pengirim}</div>
                    <div class="pv-sig-space">\${ttd_pengirim}</div>
                    <div class="pv-sig-name"><div>\${nama_pengirim}</div><div>NIP \${nip_pengirim}</div></div>
                </div>
            `;
        }

        outboundPreviewSheet.innerHTML = outboundKopHtml() + body;
        requestAnimationFrame(scaleOutboundPreview);
    }

    previewTemplateSelect?.addEventListener('change', () => {
        if (letterTypeSelect) letterTypeSelect.value = previewTemplateSelect.value;
        renderOutboundPreview();
    });

    letterTypeSelect?.addEventListener('change', () => {
        if (previewTemplateSelect) previewTemplateSelect.value = letterTypeSelect.value;
        renderOutboundPreview();
    });

    ['user_id', 'academic_year', 'semester', 'go_as', 'program_id'].forEach((id) => {
        const el = document.getElementById(id);
        el?.addEventListener('input', renderOutboundPreview);
        el?.addEventListener('change', renderOutboundPreview);
    });

    if (typeof ResizeObserver !== 'undefined' && outboundPreviewStage) {
        new ResizeObserver(scaleOutboundPreview).observe(outboundPreviewStage);
    }
    window.addEventListener('resize', scaleOutboundPreview);
    renderOutboundPreview();

    document.querySelectorAll('.file-upload-input').forEach((input) => {
        input.addEventListener('change', () => {
            const label = document.querySelector(`label[for="${input.id}"] .file-label-text`);
            if (label) {
                label.textContent = input.files && input.files.length > 0 ? input.files[0].name : 'Add File';
            }
        });
    });

    function validateOutboundFields(e) {
        const fieldIds = [
            'user_id',
            'academic_year',
            'semester',
            'go_as',
            'program_id',
            'letter_type',
        ];
        for (const id of fieldIds) {
            const field = document.getElementById(id);
            if (field && field.type !== 'hidden' && !field.checkValidity()) {
                e.preventDefault();
                field.reportValidity();
                return;
            }
        }
    }

    document.getElementById('btn_generate_outbound_pdf_preview')?.addEventListener('click', validateOutboundFields);
</script>
<?php page_end(); ?>
