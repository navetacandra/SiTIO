<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../pdln_docx_generator.php";
require_once __DIR__ . "/../../models/DocumentType.php";
require_once __DIR__ . "/../../models/User.php";

$currentUser = require_auth();
$userModel = new User();
$documentTypes = (new DocumentType())->all();
$initialUsers = $userModel->search("", 50, (string) $currentUser["user_id"]);
$currentUserDetails =
    pdln_fetch_participants_for_doc($conn, [(string) $currentUser["user_id"]])[0] ??
    [];
$selectedDocTemplate = (string) ($_POST["doc_template"] ?? "sekjen");
$postedParticipants = is_array($_POST["participant_id"] ?? null)
    ? array_values(
        array_unique(
            array_filter(array_map("strval", $_POST["participant_id"])),
        ),
    )
    : [];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

page_start("Create PDLN");
?>
<div class="title-container">
    <h2 class="title">Create PDLN</h2>
    <p class="subtitle">A new PDLN starts in Pending status and includes you as a participant.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/pdln/create",
) ?>" enctype="multipart/form-data">
<div class="doc-create-layout">
<div class="doc-create-form-col">
    <div class="card">
        <div class="title-container"><h3 class="title">Activity</h3></div>
        <div class="form-input">
            <label for="activity_name">Activity Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input type="text" id="activity_name" name="activity_name" placeholder="Name of activity" value="<?= old(
                    "activity_name",
                ) ?>" required>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="activity_type">Activity Type<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="activity_type" name="activity_type" placeholder="Type of activity (e.g. International Conference)" value="<?= old(
                        "activity_type",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_country">Destination Country<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_country" name="dest_country" placeholder="Country where activities take place" value="<?= old(
                        "dest_country",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="dest_city">Destination City<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_city" name="dest_city" placeholder="City where activities take place" value="<?= old(
                        "dest_city",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_institution">Destination Institution<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_institution" name="dest_institution" placeholder="Institution where activities take place or which invites" value="<?= old(
                        "dest_institution",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="start_date">Start Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="start_date" name="start_date" value="<?= old(
                        "start_date",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="end_date">End Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="end_date" name="end_date" value="<?= old(
                        "end_date",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="form-input">
            <label for="follow_up_plan">Follow Up Plan<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea id="follow_up_plan" name="follow_up_plan" placeholder="Follow up plan after this activity" required><?= old(
                    "follow_up_plan",
                ) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card">
<<<<<<< HEAD
        <div class="between participant-header">
            <div class="title-container" style="margin-bottom: 0;">
                <h3 class="title">Participants</h3>
                <p class="subtitle2">You are always included automatically &middot; <span id="participant_count">1 selected</span></p>
            </div>
            <div class="form-input participant-filter">
                <div class="input-group">
                    <input id="participant_search" type="text" placeholder="Filter by name, email" autocomplete="off">
                </div>
            </div>
        </div>

        <div id="participant_chips" class="participant-chips" hidden></div>
        <div id="participant_hidden_inputs"></div>

        <div class="card2 participant-list">
            <label class="participant-row is-creator">
                <span class="participant-row-left">
                    <input type="checkbox" class="participant-checkbox" checked disabled>
                    <span class="participant-row-text">
                        <span class="participant-name"><?= e(
                            $currentUser["full_name"],
                        ) ?></span>
                        <span class="participant-meta"><?= e(
                            strtoupper((string) $currentUser["role"]) .
                                " - " .
                                (string) $currentUser["email"],
                        ) ?></span>
                    </span>
                </span>
                <span class="badge approved">You</span>
            </label>
            <div id="participant_directory_list"></div>
        </div>
    </div>
=======
        <div class="between">
            <div class="title-container">
                <h3 class="title">Participants</h3>
                <p class="subtitle">You are added automatically as a participant.</p>
            </div>
            <button type="button" class="btn-create" id="participant_open">Add Participant</button>
        </div>
        <div id="participant_list" class="card2"></div>
    </div>

    <dialog id="participant_modal" style="width: min(560px, 92vw); border: none; border-radius: 16px; padding: 24px;">
        <div class="between">
            <div class="title-container">
                <h3 class="title">Add Participant</h3>
                <p class="subtitle">Search by name or email.</p>
            </div>
            <button type="button" class="red" id="participant_close">CLOSE</button>
        </div>
        <div class="form-input">
            <label for="participant_search">Search User</label>
            <div class="input-group">
                <input id="participant_search" type="text" placeholder="Filter by name, email" autocomplete="off">
            </div>
        </div>
        <div id="participant_results" class="card2" style="display: none;"></div>
    </dialog>
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239

    <div class="card">
        <div class="title-container"><h3 class="title">Documents</h3></div>
        <div class="input-flex">
            <?php foreach ($documentTypes as $documentType): ?>
                <?php
                $documentId = $documentType["document_type_id"];
                $fieldId = "document_" . $documentId;
                ?>
                <div class="form-input">
                    <label for="<?= e($fieldId) ?>"><?= e(
    $documentType["document_type_name"],
) ?><?php if ($documentType["is_required"]): ?><small class="required-mark">*</small><?php endif; ?></label>
                    <div class="input-group">
                        <input type="file" id="<?= e($fieldId) ?>" name="<?= e(
    $fieldId,
) ?>" accept="application/pdf" class="pdln-doc-input" <?= $documentType[
    "is_required"
]
    ? "required"
    : "" ?>>
                        <label for="<?= e($fieldId) ?>" class="label-file">
                            <?= upload_icon_svg() ?>
                            <div>
                                <p class="file-label-text">Add File</p>
                                <small class="input-hint">PDF (max. 2MB)</small>
                            </div>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if ($documentTypes === []): ?>
                <p>No document types defined yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create PDLN</button>
        <a href="<?= e(BASE_URL . "/pdln") ?>" class="back">Cancel</a>
    </div>
</div>

<div class="doc-preview-col">
    <div class="card doc-preview-card">
        <div class="doc-preview-top">
            <div class="title-container">
                <h3 class="title">Live Preview Surat</h3>
                <p class="subtitle2">Pratinjau surat otomatis mengikuti data yang diisi</p>
            </div>
        </div>

        <div class="form-input doc-preview-selector">
            <label for="doc_template">Pilih Dokumen untuk Preview &amp; Generate</label>
            <div class="input-group">
                <select id="doc_template" name="doc_template">
                    <option value="sekjen"<?= $selectedDocTemplate === "sekjen"
                        ? " selected"
                        : "" ?>>Surat ke Sekretaris Jenderal (Dosen / Mahasiswa)</option>
                    <option value="dirjen"<?= $selectedDocTemplate === "dirjen"
                        ? " selected"
                        : "" ?>>Surat ke Dirjen Pendidikan Tinggi (Dosen / Mahasiswa)</option>
                    <option value="menteri"<?= $selectedDocTemplate === "menteri"
                        ? " selected"
                        : "" ?>>Surat ke Menteri Kemdiktisaintek (Direktur / Struktural)</option>
                    <option value="all"<?= $selectedDocTemplate === "all"
                        ? " selected"
                        : "" ?>>Semua Format Surat (3 Surat Gabungan)</option>
                </select>
            </div>
        </div>

        <div class="doc-preview-viewport">
            <div class="doc-preview-stage" id="pdln_preview_stage">
                <div class="doc-preview-sheet is-times" id="pdln_preview_sheet"></div>
            </div>
        </div>

        <div class="doc-preview-actions">
            <span class="doc-preview-hint">Format hasil: PDF sesuai template resmi PNJ</span>
            <button type="submit" id="btn_generate_pdf_preview" class="btn-outline-green" formaction="<?= e(
                BASE_URL . "/pdln/generate-doc",
            ) ?>" formnovalidate>Download PDF</button>
        </div>
    </div>
</div>
</div>
</form>

<script>
    const currentUser = <?= json_encode(
        [
            "user_id" => (string) $currentUser["user_id"],
            "full_name" => (string) $currentUser["full_name"],
            "email" => (string) $currentUser["email"],
            "role" => (string) $currentUser["role"],
            "position" => (string) ($currentUserDetails["position"] ?? ""),
            "nim" => (string) ($currentUserDetails["nim"] ?? ""),
            "nip" => (string) ($currentUserDetails["nip"] ?? ""),
            "department_name" => (string) ($currentUserDetails["department_name"] ?? ""),
            "study_program_name" => (string) ($currentUserDetails["study_program_name"] ?? ""),
        ],
        $jsonFlags,
    ) ?>;
    const initialUsers = <?= json_encode($initialUsers, $jsonFlags) ?>;
    const postedParticipantIds = new Set(<?= json_encode(
        $postedParticipants,
        $jsonFlags,
    ) ?>);

    const participantSearch = document.getElementById('participant_search');
<<<<<<< HEAD
    const participantDirectoryList = document.getElementById('participant_directory_list');
    const participantChips = document.getElementById('participant_chips');
    const participantHiddenInputs = document.getElementById('participant_hidden_inputs');
    const participantCount = document.getElementById('participant_count');

=======
    const participantResults = document.getElementById('participant_results');
    const participantList = document.getElementById('participant_list');
    const participantModal = document.getElementById('participant_modal');
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
    const selectedParticipants = new Map();
    let visibleUsers = initialUsers.slice();
    let participantTimer;
    let searchController = null;

<<<<<<< HEAD
    initialUsers.forEach((user) => {
        if (postedParticipantIds.has(String(user.user_id))) {
            selectedParticipants.set(String(user.user_id), user);
        }
    });
=======
    document.getElementById('participant_open').addEventListener('click', () => {
        participantModal.showModal();
        participantSearch.focus();
    });

    document.getElementById('participant_close').addEventListener('click', () => {
        participantModal.close();
    });

    function renderParticipants() {
        participantList.innerHTML = '';
        participantList.style.display = selectedParticipants.size ? 'block' : 'none';
        selectedParticipants.forEach((user) => {
            const row = document.createElement('div');
            row.className = 'between';
            row.style.padding = '10px 12px';
            row.style.borderBottom = '1px solid var(--light-gray)';
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239

    function formatMeta(user) {
        const parts = [String(user.role || '').toUpperCase()];
        if (user.email) parts.push(user.email);
        else if (user.position) parts.push(user.position);
        return parts.join(' - ');
    }

    function updateSummaryAndHiddenInputs() {
        const total = 1 + selectedParticipants.size;
        participantCount.textContent = `${total} selected`;

        participantHiddenInputs.innerHTML = '';
        participantChips.innerHTML = '';
        participantChips.hidden = selectedParticipants.size === 0;

        selectedParticipants.forEach((user, userId) => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'participant_id[]';
            hidden.value = userId;
            participantHiddenInputs.append(hidden);

            const chip = document.createElement('span');
            chip.className = 'badge approved participant-chip';

            const label = document.createElement('span');
            label.textContent = user.full_name;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'participant-chip-remove';
            removeBtn.setAttribute('aria-label', `Remove ${user.full_name}`);
            removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', () => {
                selectedParticipants.delete(userId);
                updateSummaryAndHiddenInputs();
                renderDirectory();
            });

            chip.append(label, removeBtn);
            participantChips.append(chip);
        });
    }

    function toggleParticipant(user) {
        const userId = String(user.user_id);
        if (selectedParticipants.has(userId)) {
            selectedParticipants.delete(userId);
        } else {
            selectedParticipants.set(userId, user);
        }
<<<<<<< HEAD
        updateSummaryAndHiddenInputs();
        renderDirectory();
=======
        participantResults.innerHTML = '';
        participantResults.style.display = 'none';
        participantSearch.value = '';
        participantModal.close();
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
    }

    function renderDirectory(emptyMessage = 'No other active SiTIO accounts found.') {
        participantDirectoryList.innerHTML = '';

        if (!visibleUsers.length) {
            const empty = document.createElement('div');
            empty.className = 'participant-empty';
            empty.textContent = emptyMessage;
            participantDirectoryList.append(empty);
            return;
        }

        visibleUsers.forEach((user) => {
            const userId = String(user.user_id);
            const isSelected = selectedParticipants.has(userId);

            const row = document.createElement('label');
            row.className = `participant-row${isSelected ? ' is-selected' : ''}`;

            const left = document.createElement('span');
            left.className = 'participant-row-left';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'participant-checkbox';
            checkbox.checked = isSelected;
            checkbox.addEventListener('change', () => toggleParticipant(user));

            const textWrap = document.createElement('span');
            textWrap.className = 'participant-row-text';

            const name = document.createElement('span');
            name.className = 'participant-name';
            name.textContent = user.full_name;

            const meta = document.createElement('span');
            meta.className = 'participant-meta';
            meta.textContent = formatMeta(user);

            textWrap.append(name, meta);
            left.append(checkbox, textWrap);
            row.append(left);

            if (isSelected) {
                const badge = document.createElement('span');
                badge.className = 'badge approved';
                badge.textContent = 'Invited';
                row.append(badge);
            }

            participantDirectoryList.append(row);
        });
    }

    participantSearch.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const query = participantSearch.value.trim().toLowerCase();
        if (!query) return;
        const exact = visibleUsers.find((u) => String(u.email || '').toLowerCase() === query);
        const target = exact || (visibleUsers.length === 1 ? visibleUsers[0] : null);
        if (target) {
            toggleParticipant(target);
        }
    });

    participantSearch.addEventListener('input', () => {
        clearTimeout(participantTimer);
        const query = participantSearch.value.trim();

        if (query === '') {
            if (searchController) searchController.abort();
            visibleUsers = initialUsers.slice();
            renderDirectory();
            return;
        }

        participantTimer = setTimeout(async () => {
            if (searchController) searchController.abort();
            searchController = new AbortController();

            try {
                const response = await fetch(
                    '<?= e(
                        BASE_URL,
                    ) ?>/pdln/user-search?q=' + encodeURIComponent(query),
                    { signal: searchController.signal },
                );
                if (!response.ok) return;
                const users = await response.json();
                visibleUsers = Array.isArray(users) ? users : [];
                renderDirectory(`No SiTIO accounts matching "${query}".`);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    renderDirectory('Failed to search SiTIO accounts.');
                }
            }
        }, 200);
    });

    updateSummaryAndHiddenInputs();
    renderDirectory();

    const pdlnPreviewStage = document.getElementById('pdln_preview_stage');
    const pdlnPreviewSheet = document.getElementById('pdln_preview_sheet');
    const docTemplateSelect = document.getElementById('doc_template');
    const pnjLogoUrl = <?= json_encode(BASE_URL . "/templates/pnj_logo.jpg", $jsonFlags) ?>;

    function escHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatIdDate(str) {
        const s = String(str || '').trim();
        if (!s) return '';
        const parts = s.split('-');
        if (parts.length !== 3) return s;
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        const y = parseInt(parts[0], 10);
        const m = parseInt(parts[1], 10) - 1;
        const d = parseInt(parts[2], 10);
        if (isNaN(y) || isNaN(m) || isNaN(d) || !months[m]) return s;
        return `${d} ${months[m]} ${y}`;
    }

    function todayIdDate() {
        const now = new Date();
        const y = now.getFullYear();
        const m = String(now.getMonth() + 1).padStart(2, '0');
        const d = String(now.getDate()).padStart(2, '0');
        return formatIdDate(`${y}-${m}-${d}`);
    }

    function buildPdlnKopHtml() {
        return `
            <table class="pv-kop">
                <tr>
                    <td class="pv-kop-logo"><img src="${escHtml(pnjLogoUrl)}" alt="Logo PNJ"></td>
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

    function buildPdlnSingleLetter(variant, vals, people) {
        const recipients = {
            menteri: [
                'Yth.',
                'Menteri Pendidikan Tinggi, Sains, dan Teknologi',
                'c.q. Sekretaris Jenderal',
                'Kementerian Pendidikan Tinggi, Sains dan Teknologi',
                'Jalan Jenderal Sudirman, Senayan, Jakarta 10110',
            ],
            sekjen: [
                'Yth.',
                'Sekretaris Jenderal',
                'u.p Kepala Biro Perencanaan dan Kerja Sama',
                'Kementerian Pendidikan Tinggi, Sains dan Teknologi',
                'Jalan Jenderal Sudirman, Senayan, Jakarta 10110',
            ],
            dirjen: [
                'Yth.',
                'Direktur Jenderal Pendidikan Tinggi',
                'u.p Sekretaris Direktorat Jenderal Pendidikan Tinggi',
                'Kementerian Pendidikan Tinggi, Sains dan Teknologi',
                'Jalan Jenderal Sudirman, Senayan, Jakarta 10110',
            ],
        };

        const inst = vals.dest_institution
            ? escHtml(vals.dest_institution)
            : '<span class="pv-placeholder">(nama institusi pengundang/tujuan)</span>';
        const actName = vals.activity_name
            ? escHtml(vals.activity_name)
            : '<span class="pv-placeholder">(nama kegiatan)</span>';
        const startId = vals.start_date
            ? escHtml(formatIdDate(vals.start_date))
            : '<span class="pv-placeholder">(tanggal awal kegiatan)</span>';
        const endId = vals.end_date
            ? escHtml(formatIdDate(vals.end_date))
            : '<span class="pv-placeholder">(tanggal akhir kegiatan)</span>';
        const cityCountry = vals.dest_city || vals.dest_country
            ? escHtml([vals.dest_city, vals.dest_country].filter(Boolean).join(', '))
            : '<span class="pv-placeholder">(nama kota, negara)</span>';
        const followUp = vals.follow_up_plan
            ? escHtml(vals.follow_up_plan)
            : '<span class="pv-placeholder">…</span>';

        const depts = [];
        const rowsHtml = people.map((p, idx) => {
            const role = String(p.role || '').toLowerCase();
            const dept = String(p.department_name || '').trim();
            const prodi = String(p.study_program_name || '').trim();
            if (dept && !depts.includes(dept)) depts.push(dept);

            let idLine = 'NIP ….';
            if (role === 'mahasiswa' && p.nim) idLine = `NIM ${p.nim}`;
            else if (p.nip) idLine = `NIP ${p.nip}`;
            else if (p.nim) idLine = `NIM ${p.nim}`;

            let roleLine = role ? role.charAt(0).toUpperCase() + role.slice(1) : 'Pegawai';
            if (role === 'struktural') roleLine = p.position || 'Struktural';
            else if (role === 'dosen') roleLine = dept ? `Dosen Jurusan ${dept}` : 'Dosen';
            else if (role === 'mahasiswa') roleLine = dept ? `Mahasiswa Jurusan ${dept}` : 'Mahasiswa';

            const col2Lines = [roleLine];
            if (prodi) col2Lines.push(prodi);
            col2Lines.push('Politeknik Negeri Jakarta');

            return `
                <tr>
                    <td style="width: 42px; text-align: center;">${idx + 1}</td>
                    <td>${escHtml(p.full_name)}<br>${escHtml(idLine)}</td>
                    <td>${col2Lines.map(escHtml).join('<br>')}</td>
                </tr>
            `;
        }).join('');

        const tembusanHtml = variant === 'menteri'
            ? '<div>Wakil Direktur I, II dan IV</div><div>Kepala Bagian Keuangan dan Umum</div><div>Politeknik Negeri Jakarta</div>'
            : `<div>Wakil Direktur I, II, III dan IV</div><div>Ketua Jurusan ${depts.length ? escHtml(depts.join(', ')) : '…'}</div><div>Kepala Bagian Keuangan dan Umum</div><div>Politeknik Negeri Jakarta</div>`;

        return `
            ${buildPdlnKopHtml()}
            <table class="pv-kv" style="margin-bottom: 16px;">
                <tr>
                    <td style="width: 72px;">Nomor</td>
                    <td style="width: 14px;">:</td>
                    <td>(nomor direktur)</td>
                    <td style="text-align: right; white-space: nowrap;">${escHtml(todayIdDate())}</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>:</td>
                    <td colspan="2">Persetujuan Penugasan Ke Luar Negeri<br>dari Sekretariat Negara</td>
                </tr>
            </table>

            <div style="margin-bottom: 16px;">
                ${recipients[variant].map((line) => `<div>${escHtml(line)}</div>`).join('')}
            </div>

            <p class="pv-p">
                Menindak lanjuti undangan dari ${inst} dalam acara ${actName}, dengan hormat kami mengajukan permohonan untuk dibuatkan Surat Persetujuan Penugasan Ke Luar Negeri atas nama:
            </p>

            <table class="pv-tbl">
                <thead>
                    <tr>
                        <th style="width: 42px;">No</th>
                        <th>Nama, NIP, Pangkat dan Golongan</th>
                        <th>Jabatan, Unit Kerja</th>
                    </tr>
                </thead>
                <tbody>${rowsHtml}</tbody>
            </table>

            <p class="pv-p">
                Akan melaksanakan tugas menghadiri kegiatan ${actName} pada tanggal ${startId} s.d. ${endId} di ${cityCountry}. Adapun (sumber pembiayaan).
            </p>

            <p class="pv-p-left" style="margin-bottom: 6px;">Adapun urgensi dan rencana tindak lanjut dari kegiatan tersebut adalah :</p>
            <p class="pv-p-left" style="margin-bottom: 6px;">Urgensi pelaksanaan tugas : …</p>
            <p class="pv-p">Rencana Tindak Lanjut : ${followUp}</p>

            <p class="pv-p">
                Demikian surat ini dibuat, selanjutnya kami menunggu konfirmasi dan tindak lanjutnya. Atas perhatian dan kerja samanya, diucapkan terima kasih.
            </p>

            <div class="pv-sig">
                <div>Direktur,</div>
                <div class="pv-sig-space"></div>
                <div class="pv-sig-name">
                    <div>Dr. Syamsurizal, S.E., M.M.</div>
                    <div>NIP 196510101991031007</div>
                </div>
            </div>

            <div style="margin-top: 14px; font-size: 13px;">
                <div>Tembusan :</div>
                ${tembusanHtml}
            </div>
        `;
    }

    function scalePdlnPreview() {
        if (!pdlnPreviewStage || !pdlnPreviewSheet) return;
        const avail = pdlnPreviewStage.clientWidth;
        if (avail <= 0) return;
        const scale = Math.min(1, avail / 794);
        pdlnPreviewSheet.style.transform = `scale(${scale})`;
        pdlnPreviewStage.style.height = `${Math.ceil(pdlnPreviewSheet.scrollHeight * scale)}px`;
    }

    function renderPdlnPreview() {
        if (!pdlnPreviewSheet) return;
        const vals = {
            activity_name: document.getElementById('activity_name')?.value.trim() || '',
            activity_type: document.getElementById('activity_type')?.value.trim() || '',
            dest_country: document.getElementById('dest_country')?.value.trim() || '',
            dest_city: document.getElementById('dest_city')?.value.trim() || '',
            dest_institution: document.getElementById('dest_institution')?.value.trim() || '',
            start_date: document.getElementById('start_date')?.value.trim() || '',
            end_date: document.getElementById('end_date')?.value.trim() || '',
            follow_up_plan: document.getElementById('follow_up_plan')?.value.trim() || '',
        };
        const people = [currentUser, ...Array.from(selectedParticipants.values())];
        const selected = docTemplateSelect?.value || 'sekjen';
        const keys = selected === 'all' ? ['menteri', 'sekjen', 'dirjen'] : [selected];

        pdlnPreviewSheet.innerHTML = keys
            .map((k) => buildPdlnSingleLetter(k, vals, people))
            .join('<hr class="pv-letter-sep">');
        requestAnimationFrame(scalePdlnPreview);
    }

    const origUpdateSummary = updateSummaryAndHiddenInputs;
    updateSummaryAndHiddenInputs = function () {
        origUpdateSummary();
        renderPdlnPreview();
    };

    [
        'activity_name',
        'activity_type',
        'dest_country',
        'dest_city',
        'dest_institution',
        'start_date',
        'end_date',
        'follow_up_plan',
    ].forEach((id) => {
        const el = document.getElementById(id);
        el?.addEventListener('input', renderPdlnPreview);
        el?.addEventListener('change', renderPdlnPreview);
    });

    docTemplateSelect?.addEventListener('change', renderPdlnPreview);
    if (typeof ResizeObserver !== 'undefined' && pdlnPreviewStage) {
        new ResizeObserver(scalePdlnPreview).observe(pdlnPreviewStage);
    }
    window.addEventListener('resize', scalePdlnPreview);
    renderPdlnPreview();

    document.querySelectorAll('.pdln-doc-input').forEach((input) => {
        input.addEventListener('change', () => {
            const label = document.querySelector(`label[for="${input.id}"] .file-label-text`);
            if (label) {
                label.textContent = input.files && input.files.length > 0 ? input.files[0].name : 'Add File';
            }
        });
    });

    function validatePdlnActivityFields(e) {
        const activityFieldIds = [
            'activity_name',
            'activity_type',
            'dest_country',
            'dest_city',
            'dest_institution',
            'start_date',
            'end_date',
            'follow_up_plan',
        ];
        for (const id of activityFieldIds) {
            const field = document.getElementById(id);
            if (field && !field.checkValidity()) {
                e.preventDefault();
                field.reportValidity();
                return;
            }
        }
    }

    document.getElementById('btn_generate_pdf_preview')?.addEventListener('click', validatePdlnActivityFields);
</script>
<?php page_end(); ?>
