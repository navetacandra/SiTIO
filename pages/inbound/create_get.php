<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$programs = (new Program())->all("inbound");
$selectedProgram = (string) ($_POST["program_id"] ?? "");
$selectedLetterType = (string) ($_POST["letter_type"] ?? "");

page_start("Create Inbound Request");
?>
<div class="title-container">
    <h2 class="title">Create Inbound</h2>
    <p class="subtitle">A new inbound request starts in Pending status.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/inbound/create",
) ?>" enctype="multipart/form-data">
    <div class="card">
        <div class="title-container"><h3 class="title">Applicant</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="name">Full Name<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="name" name="name" value="<?= old(
                    "name",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="email">Email<small class="required-mark">*</small></label>
                <div class="input-group"><input type="email" id="email" name="email" value="<?= old(
                    "email",
                ) ?>" required></div>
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
                <div class="input-group"><input type="text" id="birth_location" name="birth_location" value="<?= old(
                    "birth_location",
                ) ?>" required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="residential_address">Residential Address<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="residential_address" name="residential_address" required><?= old(
                    "residential_address",
                ) ?></textarea></div>
            </div>
            <div class="form-input">
                <label for="dest_address">Destination Address<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="dest_address" name="dest_address" required><?= old(
                    "dest_address",
                ) ?></textarea></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="paspor_num">Passport Number<small class="required-mark">*</small></label>
                <div class="input-group"><input type="text" id="paspor_num" name="paspor_num" value="<?= old(
                    "paspor_num",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="paspor_exp">Passport Expiry<small class="required-mark">*</small></label>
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
                    <input id="loa_file" name="loa_file" type="file" accept="application/pdf" required>
                    <label for="loa_file" class="label-file"><div><p>Add File</p><small class="input-hint">PDF (max. 2MB)</small></div></label>
                </div>
            </div>
            <div class="form-input">
                <label for="paspor_file">Passport File<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input id="paspor_file" name="paspor_file" type="file" accept="application/pdf" required>
                    <label for="paspor_file" class="label-file"><div><p>Add File</p><small class="input-hint">PDF (max. 2MB)</small></div></label>
                </div>
            </div>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create Inbound</button>
        <a href="<?= e(BASE_URL . "/inbound") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
