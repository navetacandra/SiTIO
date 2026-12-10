<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Department.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

$role = trim((string) ($_GET["role"] ?? ""));
$roles = ["struktural", "dosen", "mahasiswa"];

if (!in_array($role, $roles, true)) {
    $roleDescriptions = [
        "struktural" => "Structural officials and institutional leadership.",
        "dosen" => "Faculty members and lecturers affiliated with a department.",
        "mahasiswa" => "Active students enrolled in a study program.",
    ];
    page_start("Create User");
    ?>
    <div class="title-container">
        <h2 class="title">Create User</h2>
        <p class="subtitle">Choose the role of the new user.</p>
    </div>
    <div class="card-list">
        <?php foreach ($roles as $option): ?>
            <div class="card" style="padding: 1.5rem; gap: 0.75rem;">
                <h3 class="card-title"><?= e(ucfirst($option)) ?></h3>
                <p class="content-body-thin" style="font-size: 0.875rem; font-weight: 400;"><?= e(
                    $roleDescriptions[$option],
                ) ?></p>
                <div style="margin-top: 0.5rem;">
                    <button type="button" class="btn-submit" onclick="location.href='<?= e(
                        BASE_URL . "/users/create?role=" . urlencode($option),
                    ) ?>'">Create <?= e(ucfirst($option)) ?></button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="back-row">
        <a href="<?= e(BASE_URL . "/users") ?>" class="back">Back to Users</a>
    </div>
    <?php
    page_end();
    exit();
}

$departments = [];
$studyPrograms = [];

if ($role === "dosen" || $role === "mahasiswa") {
    $departments = (new Department())->all();
}

if ($role === "mahasiswa") {
    $studyPrograms = (new StudyProgram())->all();
}

$selectedDepartment = (string) ($_POST["department_id"] ?? "");
$selectedStudyProgram = (string) ($_POST["study_program_id"] ?? "");

page_start("Create " . ucfirst($role) . " User");
?>
<form method="post" action="<?= e(BASE_URL . "/users/create") ?>">
    <input type="hidden" name="role" value="<?= e($role) ?>">
    <div class="card">
        <div class="title-container">
            <h3 class="title">Create <?= e(ucfirst($role)) ?> User</h3>
        </div>
        <div class="form-input">
            <label for="full_name">Full Name<small class="required-mark">*</small></label>
            <div class="input-group"><input id="full_name" name="full_name" type="text" placeholder="Full name" value="<?= old(
                "full_name",
            ) ?>" required></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="email">Email<small class="required-mark">*</small></label>
                <div class="input-group"><input id="email" name="email" type="email" placeholder="user@pnj.ac.id" value="<?= old(
                    "email",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="phone">Phone<small class="required-mark">*</small></label>
                <div class="input-group"><input id="phone" name="phone" type="text" placeholder="08xxxxxxxxxx" value="<?= old(
                    "phone",
                ) ?>" required></div>
            </div>
        </div>
        <div class="form-input">
            <label for="password">Password<small class="required-mark">*</small></label>
            <div class="input-group"><input id="password" name="password" type="password" minlength="8" placeholder="Enter password (min. 8 characters)" autocomplete="new-password" required></div>
        </div>
        <div class="form-input">
            <label for="address">Address<small class="required-mark">*</small></label>
            <div class="input-group"><textarea id="address" name="address" placeholder="Residential address" required><?= old(
                "address",
            ) ?></textarea></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="birth_date">Birth Date<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_date" name="birth_date" type="date" value="<?= old(
                    "birth_date",
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="birth_location">Birth Location<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_location" name="birth_location" type="text" placeholder="City of birth" value="<?= old(
                    "birth_location",
                ) ?>" required></div>
            </div>
        </div>
        <?php if ($role === "struktural"): ?>
            <div class="form-input">
                <label for="position">Position<small class="required-mark">*</small></label>
                <div class="input-group"><input id="position" name="position" type="text" placeholder="Structural position" value="<?= old(
                    "position",
                ) ?>" required></div>
            </div>
        <?php endif; ?>
        <?php if ($role === "dosen"): ?>
            <div class="form-input">
                <label for="department_id">Department<small class="required-mark">*</small></label>
                <div class="input-group">
                    <select id="department_id" name="department_id" required>
                        <option value="">Select department</option>
                        <?php foreach ($departments as $row): ?>
                            <option value="<?= e(
                                $row["department_id"],
                            ) ?>"<?= $row["department_id"] ===
$selectedDepartment
    ? " selected"
    : "" ?>><?= e($row["department_name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($role === "mahasiswa"): ?>
            <div class="input-cols">
                <div class="form-input">
                    <label for="department_id">Department<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <select id="department_id" name="department_id" required>
                            <option value="">Select department</option>
                            <?php foreach ($departments as $row): ?>
                                <option value="<?= e(
                                    $row["department_id"],
                                ) ?>"<?= $row["department_id"] ===
$selectedDepartment
    ? " selected"
    : "" ?>><?= e($row["department_name"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-input">
                    <label for="study_program_id">Study Program<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <select id="study_program_id" name="study_program_id" required>
                            <option value="">Select study program</option>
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
                ) ?>" required></div>
            </div>
        <?php endif; ?>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Create User</button>
        <a href="<?= e(BASE_URL . "/users") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
