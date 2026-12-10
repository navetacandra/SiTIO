<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";
require_once __DIR__ . "/../../models/Department.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("User ID is required.", BASE_URL . "/users");
}

$row = (new User())->find($id);

if ($row === false) {
    abort_http(404);
}

$legal = (new UserLegal())->find($id);
$department =
    $row["department_id"] !== null
        ? (new Department())->find((string) $row["department_id"])
        : false;
$studyProgram =
    $row["study_program_id"] !== null
        ? (new StudyProgram())->find((string) $row["study_program_id"])
        : false;

$legalFields = ["nik", "nim", "nip", "paspor_num", "ktp", "paspor"];
$completedSteps = 0;
foreach ($legalFields as $field) {
    if ($legal !== false && trim((string) ($legal[$field] ?? "")) !== "") {
        $completedSteps++;
    }
}
$totalSteps = count($legalFields);
$progressPercent = (int) round(($completedSteps / $totalSteps) * 100);

$active = "users";
page_start("User Details");
?>
<div class="card3" style="padding: 1.5rem 2rem;">
    <div class="title-container" style="margin-bottom: 1.25rem;">
        <h3 class="title details-title">
            <span><?= e($row["full_name"]) ?></span>
            <?= $row["is_active"]
                ? '<span class="badge approved">Active</span>'
                : '<span class="badge rejected">Inactive</span>' ?>
        </h3>
        <p class="subtitle2">ID : #<?= e(substr($id, 0, 6)) ?> &middot; <?= e(
     strtoupper((string) $row["role"]),
 ) ?></p>
    </div>

    <div class="card-detail" style="padding: 1.5rem; gap: 1.25rem;">
        <div class="input-cols">
            <div>
                <p class="content-title">EMAIL</p>
                <p class="content-body" style="font-weight: 500; word-break: break-word;"><?= e(
                    $row["email"],
                ) ?></p>
            </div>
            <div>
                <p class="content-title">PHONE</p>
                <p class="content-body" style="font-weight: 500"><?= e(
                    $row["phone"],
                ) ?></p>
            </div>
            <div>
                <p class="content-title">BIRTHDATE</p>
                <p class="content-body" style="font-weight: 500"><?= e(
                    date_display($row["birth_date"]) .
                        " · " .
                        ucfirst((string) $row["birth_location"]),
                ) ?></p>
            </div>
        </div>

        <?php if ($row["role"] === "struktural"): ?>
            <div class="input-cols">
                <div>
                    <p class="content-title">ROLE</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        ucfirst((string) $row["role"]),
                    ) ?></p>
                </div>
                <div style="grid-column: span 2;">
                    <p class="content-title">POSITION</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        $row["position"] ?? "-",
                    ) ?></p>
                </div>
            </div>
        <?php elseif ($row["role"] === "dosen"): ?>
            <div class="input-cols">
                <div>
                    <p class="content-title">ROLE</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        ucfirst((string) $row["role"]),
                    ) ?></p>
                </div>
                <div style="grid-column: span 2;">
                    <p class="content-title">DEPARTMENT</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        $department !== false
                            ? $department["department_name"]
                            : "-",
                    ) ?></p>
                </div>
            </div>
        <?php elseif ($row["role"] === "mahasiswa"): ?>
            <div class="input-cols">
                <div>
                    <p class="content-title">DEPARTMENT</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        $department !== false
                            ? $department["department_name"]
                            : "-",
                    ) ?></p>
                </div>
                <div>
                    <p class="content-title">STUDY PROGRAM</p>
                    <p class="content-body" style="font-weight: 500"><?= e(
                        $studyProgram !== false
                            ? $studyProgram["study_program_name"]
                            : "-",
                    ) ?></p>
                </div>
                <div>
                    <p class="content-title">ADMISSION DATE</p>
                    <p class="content-body" style="font-weight: 500"><?= date_display(
                        $row["admission_date"],
                    ) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div>
            <p class="content-title">ADDRESS</p>
            <p class="content-body" style="font-weight: 500"><?= e(
                $row["address"],
            ) ?></p>
        </div>
    </div>
</div>

<div class="card" style="padding: 1.5rem 2rem;">
    <div class="title-container" style="margin-bottom: 1rem;">
        <h3 class="title">User Legal</h3>
        <p class="subtitle2">Identity and passport information used for international activity administration and official letters.</p>
    </div>

    <div style="margin-bottom: 1.5rem;">
        <p class="subtitle" style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 500; color: rgb(54, 54, 54); padding-bottom: 6px;">
            <span><?= e($completedSteps) ?> of <?= e(
     $totalSteps,
 ) ?> legal fields complete</span>
            <span><?= e($progressPercent) ?>%</span>
        </p>
        <div class="profile-progress-track">
            <div class="profile-progress-bar" style="width: <?= e(
                $progressPercent,
            ) ?>%;"></div>
        </div>
    </div>

    <form method="post" action="<?= e(
        BASE_URL . "/users/legal",
    ) ?>" style="gap: 0.75rem;">
        <input type="hidden" name="user_id" value="<?= e($id) ?>">
        <div class="input-cols">
            <div class="form-input" style="margin-bottom: 0;">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" maxlength="16" placeholder="16-digit NIK" value="<?= old(
                    "nik",
                    $legal === false ? null : $legal["nik"],
                ) ?>"></div>
                <small class="input-hint">16 digits, optional.</small>
            </div>
            <div class="form-input" style="margin-bottom: 0;">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" maxlength="32" placeholder="Student ID number" value="<?= old(
                    "nim",
                    $legal === false ? null : $legal["nim"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input" style="margin-bottom: 0;">
                <label for="nip">NIP</label>
                <div class="input-group"><input id="nip" name="nip" type="text" maxlength="32" placeholder="Employee ID number" value="<?= old(
                    "nip",
                    $legal === false ? null : $legal["nip"],
                ) ?>"></div>
            </div>
            <div class="form-input" style="margin-bottom: 0;">
                <label for="paspor_num">Passport Number</label>
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" maxlength="32" placeholder="Passport number" value="<?= old(
                    "paspor_num",
                    $legal === false ? null : $legal["paspor_num"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input" style="margin-bottom: 0;">
                <label for="ktp">KTP</label>
                <div class="input-group"><input id="ktp" name="ktp" type="text" placeholder="KTP reference or file path" value="<?= old(
                    "ktp",
                    $legal === false ? null : $legal["ktp"],
                ) ?>"></div>
            </div>
            <div class="form-input" style="margin-bottom: 0;">
                <label for="paspor">Passport</label>
                <div class="input-group"><input id="paspor" name="paspor" type="text" placeholder="Passport reference or file path" value="<?= old(
                    "paspor",
                    $legal === false ? null : $legal["paspor"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-box3" style="margin-top: 0.75rem;">
            <button type="submit" class="btn-submit">Save Legal Data</button>
        </div>
    </form>
</div>

<div class="between back-row">
    <a href="<?= e(
        BASE_URL . "/users/edit?id=" . urlencode($id),
    ) ?>" class="back">Edit User</a>
    <a href="<?= e(BASE_URL . "/users") ?>" class="back">Back to Users</a>
</div>
<?php page_end(); ?>
