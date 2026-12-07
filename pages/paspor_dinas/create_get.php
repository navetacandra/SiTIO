<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PasporDinas.php";

$user = require_auth();
$pdlns = (new PasporDinas())->eligiblePdlns($user["user_id"]);

$fileFields = [
    "family_card" => "Kartu Keluarga",
    "birth_certificate" => "Akta Kelahiran",
    "latest_school_certificate" => "Ijazah Terakhir",
    "formal_photo" => "Foto Formal",
    "sk_pns" => "SK PNS",
];

page_start("Create Paspor Dinas");
?>
<div class="title-container">
    <h2 class="title">Create Paspor Dinas</h2>
    <p class="subtitle">Only PDLN activities you joined and have not submitted yet are shown.</p>
</div>

<?php if ($pdlns === []): ?>
    <div class="card">
        <p class="content-body">No PDLN is available for a Paspor Dinas submission.</p>
        <p class="content-body-thin">You must be a PDLN participant and must not have submitted a Paspor Dinas for that activity.</p>
        <div class="input-box3">
            <a href="<?= e(
                BASE_URL . "/paspor-dinas",
            ) ?>" class="back">Back to Paspor Dinas</a>
        </div>
    </div>
<?php else: ?>
<form method="post" action="<?= e(
    BASE_URL . "/paspor-dinas/create",
) ?>" enctype="multipart/form-data">
    <div class="card">
        <div class="input-cols">
            <div class="form-input">
                <label for="pdln_id">Activity<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="pdln_id" name="pdln_id" required>
                        <option value="" disabled selected>Select PDLN</option>
                        <?php foreach ($pdlns as $pdln): ?>
                            <option value="<?= e(
                                $pdln["pdln_id"],
                            ) ?>"<?= ($_POST["pdln_id"] ?? "") ===
$pdln["pdln_id"]
    ? " selected"
    : "" ?>><?= e(
    $pdln["activity_name"] .
        " — " .
        $pdln["dest_country"] .
        " (" .
        date_display($pdln["start_date"]) .
        ")",
) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-input">
                <label for="type">Jenis Pengajuan<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="type" name="type" required>
                        <option value="create"<?= ($_POST["type"] ?? "") ===
                        "create"
                            ? " selected"
                            : "" ?>>Pembuatan</option>
                        <option value="exit_permit"<?= ($_POST["type"] ??
                            "") ===
                        "exit_permit"
                            ? " selected"
                            : "" ?>>Exit Permit</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card" id="paspor_files">
        <div class="title-container">
            <h3 class="title">Documents</h3>
            <p class="subtitle">PDF, JPG, or PNG (max. 5MB each). Not required for Exit Permit.</p>
        </div>
        <div class="input-flex">
            <?php foreach ($fileFields as $field => $label): ?>
                <div class="form-input">
                    <label for="<?= e($field) ?>"><?= e(
    $label,
) ?><small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input type="file" id="<?= e($field) ?>" name="<?= e(
    $field,
) ?>" accept="application/pdf,image/jpeg,image/png" required>
                        <label for="<?= e($field) ?>" class="label-file">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v12"></path>
                                <path d="m17 8-5-5-5 5"></path>
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            </svg>
                            <div>
                                <p>Add File</p>
                                <small class="input-hint">PDF, JPG, or PNG (max. 5MB)</small>
                            </div>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create Paspor Dinas</button>
        <a href="<?= e(BASE_URL . "/paspor-dinas") ?>" class="back">Cancel</a>
    </div>
</form>

<script>
    const typeSelect = document.getElementById('type');
    const fileCard = document.getElementById('paspor_files');
    const fileInputs = fileCard.querySelectorAll('input[type="file"]');

    function syncFiles() {
        const isExitPermit = typeSelect.value === 'exit_permit';
        fileCard.style.display = isExitPermit ? 'none' : '';
        fileInputs.forEach((input) => {
            input.required = !isExitPermit;
            input.disabled = isExitPermit;
        });
    }

    typeSelect.addEventListener('change', syncFiles);
    syncFiles();
</script>
<?php endif; ?>
<?php page_end(); ?>
