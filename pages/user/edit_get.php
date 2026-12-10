<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Department.php";
require_once __DIR__ . "/../../models/StudyProgram.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/UserLegal.php";

$currentUser = require_auth();
$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("User ID is required.", BASE_URL . "/users");
}

$row = (new User())->find($id);

if ($row === false) {
    abort_http(404);
}

$legal = (new UserLegal())->find($id);

$departments = [];
$studyPrograms = [];

if ($row["role"] === "dosen" || $row["role"] === "mahasiswa") {
    $departments = (new Department())->all();
}

if ($row["role"] === "mahasiswa") {
    $studyPrograms = (new StudyProgram())->all();
}

$selectedDepartment =
    (string) ($_POST["department_id"] ?? $row["department_id"]);
$selectedStudyProgram =
    (string) ($_POST["study_program_id"] ?? $row["study_program_id"]);
$isSelf = (string) $currentUser["user_id"] === $id;
$isActiveChecked = $isSelf
    ? true
    : (($_SERVER["REQUEST_METHOD"] ?? "") === "POST"
        ? isset($_POST["is_active"])
        : (bool) $row["is_active"]);

page_start("Edit User");
?>
<form method="post" action="<?= e(BASE_URL . "/users/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="card">
        <div class="title-container">
            <h3 class="title">Edit User</h3>
            <p class="subtitle2"><?= e(ucfirst($row["role"])) ?></p>
        </div>
        <div class="form-input">
            <label for="full_name">Full Name<small class="required-mark">*</small></label>
            <div class="input-group"><input id="full_name" name="full_name" type="text" placeholder="Full name" value="<?= old(
                "full_name",
                $row["full_name"],
            ) ?>" required></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="email">Email<small class="required-mark">*</small></label>
                <div class="input-group"><input id="email" name="email" type="email" placeholder="user@pnj.ac.id" value="<?= old(
                    "email",
                    $row["email"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="phone">Phone<small class="required-mark">*</small></label>
                <div class="input-group"><input id="phone" name="phone" type="text" placeholder="08xxxxxxxxxx" value="<?= old(
                    "phone",
                    $row["phone"],
                ) ?>" required></div>
            </div>
        </div>
        <div class="form-input">
            <label for="address">Address<small class="required-mark">*</small></label>
            <div class="input-group"><textarea id="address" name="address" placeholder="Residential address" required><?= old(
                "address",
                $row["address"],
            ) ?></textarea></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="birth_date">Birth Date<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_date" name="birth_date" type="date" value="<?= old(
                    "birth_date",
                    $row["birth_date"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="birth_location">Birth Location<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_location" name="birth_location" type="text" placeholder="City of birth" value="<?= old(
                    "birth_location",
                    $row["birth_location"],
                ) ?>" required></div>
            </div>
        </div>
        <?php if ($row["role"] === "struktural"): ?>
            <div class="form-input">
                <label for="position">Position<small class="required-mark">*</small></label>
                <div class="input-group"><input id="position" name="position" type="text" placeholder="Structural position" value="<?= old(
                    "position",
                    $row["position"],
                ) ?>" required></div>
            </div>
        <?php endif; ?>
        <?php if ($row["role"] === "dosen"): ?>
            <div class="form-input">
                <label for="department_id">Department<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="department_id" name="department_id" required>
                        <?php foreach ($departments as $departmentRow): ?>
                            <option value="<?= e(
                                $departmentRow["department_id"],
                            ) ?>"<?= $departmentRow["department_id"] ===
$selectedDepartment
    ? " selected"
    : "" ?>><?= e($departmentRow["department_name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($row["role"] === "mahasiswa"): ?>
            <div class="input-cols">
                <div class="form-input">
                    <label for="department_id">Department<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <select id="department_id" name="department_id" required>
                            <?php foreach ($departments as $departmentRow): ?>
                                <option value="<?= e(
                                    $departmentRow["department_id"],
                                ) ?>"<?= $departmentRow["department_id"] ===
$selectedDepartment
    ? " selected"
    : "" ?>><?= e($departmentRow["department_name"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-input">
                    <label for="study_program_id">Study Program<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <select id="study_program_id" name="study_program_id" required>
                            <?php foreach ($studyPrograms as $programRow): ?>
                                <option value="<?= e(
                                    $programRow["study_program_id"],
                                ) ?>"<?= $programRow["study_program_id"] ===
$selectedStudyProgram
    ? " selected"
    : "" ?>><?= e(
    $programRow["department_name"] . " - " . $programRow["study_program_name"],
) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-input">
                <label for="admission_date">Admission Date<small class="required-mark">*</small></label>
                <div class="input-group"><input id="admission_date" name="admission_date" type="date" value="<?= old(
                    "admission_date",
                    $row["admission_date"],
                ) ?>" required></div>
            </div>
        <?php endif; ?>
        <div class="form-input">
            <?php if ($isSelf): ?>
                <input type="hidden" name="is_active" value="1">
                <label for="is_active" class="form-checkbox">
                    <input id="is_active" type="checkbox" value="1" checked disabled>
                    <span>Active</span>
                </label>
                <small class="input-hint">You cannot deactivate your own account.</small>
            <?php else: ?>
                <label for="is_active" class="form-checkbox">
                    <input id="is_active" name="is_active" type="checkbox" value="1"<?= $isActiveChecked
                        ? " checked"
                        : "" ?>>
                    <span>Active</span>
                </label>
            <?php endif; ?>
        </div>
        <div class="form-input">
            <label for="password">New Password</label>
            <div class="input-group"><input id="password" name="password" type="password" minlength="8" placeholder="Enter new password (min. 8 characters)" autocomplete="new-password"></div>
            <small class="input-hint">Leave empty to keep the current password. Minimum 8 characters if changed.</small>
        </div>
    </div>

    <div class="card">
<<<<<<< HEAD
        <div class="title-container">
            <h3 class="title">User Legal</h3>
            <p class="subtitle2">Identity and passport information used for international activity administration and official letters.</p>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" placeholder="16-digit NIK" value="<?= old(
                    "nik",
                    $legal === false ? null : $legal["nik"],
                ) ?>"></div>
                <small class="input-hint">16 digits, optional.</small>
            </div>
            <div class="form-input">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" placeholder="Student ID number" value="<?= old(
=======
        <div class="title-container"><h3 class="title">Legal Data</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" value="<?= old(
                    "nik",
                    $legal === false ? null : $legal["nik"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" value="<?= old(
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                    "nim",
                    $legal === false ? null : $legal["nim"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nip">NIP</label>
<<<<<<< HEAD
                <div class="input-group"><input id="nip" name="nip" type="text" placeholder="Employee ID number" value="<?= old(
=======
                <div class="input-group"><input id="nip" name="nip" type="text" value="<?= old(
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                    "nip",
                    $legal === false ? null : $legal["nip"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="paspor_num">Passport Number</label>
<<<<<<< HEAD
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" placeholder="Passport number" value="<?= old(
=======
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" value="<?= old(
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                    "paspor_num",
                    $legal === false ? null : $legal["paspor_num"],
                ) ?>"></div>
            </div>
        </div>
        <div class="form-input">
            <label for="ktp">KTP</label>
<<<<<<< HEAD
            <div class="input-group"><input id="ktp" name="ktp" type="text" placeholder="KTP reference or file path" value="<?= old(
=======
            <div class="input-group"><input id="ktp" name="ktp" type="text" value="<?= old(
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                "ktp",
                $legal === false ? null : $legal["ktp"],
            ) ?>"></div>
        </div>
        <div class="form-input">
            <label for="paspor">Passport</label>
<<<<<<< HEAD
            <div class="input-group"><input id="paspor" name="paspor" type="text" placeholder="Passport reference or file path" value="<?= old(
=======
            <div class="input-group"><input id="paspor" name="paspor" type="text" value="<?= old(
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                "paspor",
                $legal === false ? null : $legal["paspor"],
            ) ?>"></div>
        </div>
    </div>
<<<<<<< HEAD

=======
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update User</button>
        <a href="<?= e(
            BASE_URL . "/users/details?id=" . urlencode($id),
        ) ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
