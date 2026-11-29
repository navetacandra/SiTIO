<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

$programs = (new Program())->all("outbound");
$users = (new User())->all();
$selectedProgram = (string) ($_POST["program_id"] ?? "");
$selectedUser = (string) ($_POST["user_id"] ?? "");
$selectedLetterType = (string) ($_POST["letter_type"] ?? "");

page_start("Create Outbound Request");
?>
<div class="title-container">
    <h2 class="title">Create Outbound</h2>
    <p class="subtitle">A new outbound request starts in Pending status.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/outbound/create",
) ?>" enctype="multipart/form-data">
    <div class="card">
        <div class="title-container"><h3 class="title">Applicant</h3></div>
        <div class="form-input">
            <label for="user_id">User<small class="required-mark">*</small></label>
            <div class="input-group">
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
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="academic_year">Academic Year<small class="required-mark">*</small></label>
                <div class="input-group"><input id="academic_year" name="academic_year" type="text" placeholder="2025/2026" value="<?= old(
                    "academic_year",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="semester">Semester<small class="required-mark">*</small></label>
                <div class="input-group"><input id="semester" name="semester" type="text" value="<?= old(
                    "semester",
                ) ?>" required></div>
            </div>
        </div>
        <div class="form-input">
            <label for="go_as">Go As<small class="required-mark">*</small></label>
            <div class="input-group"><input id="go_as" name="go_as" type="text" placeholder="e.g. Mahasiswa, Dosen" value="<?= old(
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
    : "" ?>><?= e(ucfirst(str_replace("_", " ", $type))) ?></option>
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
                <input id="loa_file" name="loa_file" type="file" accept="application/pdf" required>
                <label for="loa_file" class="label-file"><div><p>Add File</p><small class="input-hint">PDF (max. 2MB)</small></div></label>
            </div>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create Outbound</button>
        <a href="<?= e(BASE_URL . "/outbound") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
