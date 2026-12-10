<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Department.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

if (auth_user() !== null) {
    redirect("/dashboard");
}

$roles = ["mahasiswa", "dosen", "struktural"];
$role = $registerRole ?? trim((string) ($_GET["role"] ?? ""));
$cssHref =
    BASE_URL . "/style.css?v=" . filemtime(__DIR__ . "/../../style.css");

if (!in_array($role, $roles, true)): ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="navetacandra,dhaniwira,malikfadillah,rizkacahya,kesyarizqia">
    <link rel="stylesheet" href="<?= e($cssHref) ?>">
    <link rel="icon" type="image/png" href="<?= e(BASE_URL . "/logo.png") ?>">
    <title>Register - SiTIO PNJ</title>
</head>
<body>
    <main class="role-wrapper">
        <a href="<?= e(BASE_URL . "/login") ?>" class="role-brand" style="text-decoration: none;">
            <img src="<?= e(BASE_URL . "/logo.png") ?>" alt="SiTIO PNJ">
            <div class="brand-info">
                <span class="brand-title">SiTIO PNJ</span>
                <span class="brand-subtitle">Sistem Terpusat International Office</span>
            </div>
        </a>
        <div class="role-container">
            <h1 class="role-heading">Choose Your Role</h1>
            <div class="role-grid">
                <a href="<?= e(BASE_URL . "/register/mahasiswa") ?>" class="role-card">
                    <div class="role-icon" style="color: var(--green);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path>
                            <path d="M22 10v6"></path>
                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                        </svg>
                    </div>
                    <h2 class="role-title">Mahasiswa</h2>
                    <p class="role-desc">Register as an active Politeknik Negeri Jakarta student to submit outbound, inbound, or PDLN requests.</p>
                </a>
                <a href="<?= e(BASE_URL . "/register/dosen") ?>" class="role-card">
                    <div class="role-icon" style="color: var(--green);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h2 class="role-title">Dosen</h2>
                    <p class="role-desc">Register as a faculty member or lecturer affiliated with a department at PNJ.</p>
                </a>
                <a href="<?= e(BASE_URL . "/register/struktural") ?>" class="role-card">
                    <div class="role-icon" style="color: var(--green);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 21v-3a2 2 0 0 0-4 0v3"></path>
                            <path d="M18 12h.01"></path>
                            <path d="M18 16h.01"></path>
                            <path d="M22 7a1 1 0 0 0-1-1h-2a2 2 0 0 1-1.143-.359L13.143 2.36a2 2 0 0 0-2.286-.001L6.143 5.64A2 2 0 0 1 5 6H3a1 1 0 0 0-1 1v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2z"></path>
                            <path d="M6 12h.01"></path>
                            <path d="M6 16h.01"></path>
                            <circle cx="12" cy="10" r="2"></circle>
                        </svg>
                    </div>
                    <h2 class="role-title">Struktural</h2>
                    <p class="role-desc">Register as a structural official or institutional staff member at PNJ.</p>
                </a>
            </div>
            <p class="signup" style="margin-top: 2.5rem;">
                Already have an account? <a href="<?= e(BASE_URL . "/login") ?>">Sign In</a>
            </p>
        </div>
    </main>
</body>
</html>
<?php exit(); endif;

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
$roleLabel = ucfirst($role);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="navetacandra,dhaniwira,malikfadillah,rizkacahya,kesyarizqia">
    <link rel="stylesheet" href="<?= e($cssHref) ?>">
    <link rel="icon" type="image/png" href="<?= e(BASE_URL . "/logo.png") ?>">
    <title>Registrasi <?= e($roleLabel) ?> - SiTIO PNJ</title>
</head>
<body>
    <main class="registrasi-wrapper">
        <a href="<?= e(BASE_URL . "/login") ?>" class="registrasi-brand" style="text-decoration: none;">
            <img src="<?= e(BASE_URL . "/logo.png") ?>" alt="SiTIO PNJ">
            <div class="brand-info">
                <span class="brand-title">SiTIO PNJ</span>
                <span class="brand-subtitle">Sistem Terpusat International Office</span>
            </div>
        </a>

        <div class="registrasi-card">
            <h1 class="register-title">Registrasi <?= e($roleLabel) ?></h1>

            <form method="post" action="<?= e(BASE_URL . "/register/" . $role) ?>">
                <input type="hidden" name="role" value="<?= e($role) ?>">

                <div class="form-input">
                    <label for="full_name">Full Name<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input type="text" placeholder="Full name of the applicant" id="full_name" name="full_name" value="<?= old("full_name") ?>" required>
                    </div>
                </div>

                <div class="input-cols">
                    <div class="form-input">
                        <label for="nik">NIK<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="text" inputmode="numeric" maxlength="16" placeholder="Nomor Induk Kependudukan" id="nik" name="nik" value="<?= old("nik") ?>" required>
                        </div>
                        <small class="input-hint">16 digits NIK.</small>
                    </div>
                    <div class="form-input">
                        <label for="phone">Phone<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="tel" placeholder="Ex. 085232******" id="phone" name="phone" value="<?= old("phone") ?>" required>
                        </div>
                    </div>
                    <div class="form-input">
                        <label for="email">Email<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="email" placeholder="john@example.com" id="email" name="email" value="<?= old("email") ?>" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="form-input">
                        <label for="password">Password<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="password" minlength="8" placeholder="Enter your password (min. 8 characters)" id="password" name="password" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="form-input">
                        <label for="birth_location">Birthplace<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="text" placeholder="Enter your birthplace" id="birth_location" name="birth_location" value="<?= old("birth_location") ?>" required>
                        </div>
                    </div>
                    <div class="form-input">
                        <label for="birth_date">Birthdate<small class="required-mark">*</small></label>
                        <div class="input-group">
                            <input type="date" id="birth_date" name="birth_date" value="<?= old("birth_date") ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-input">
                    <label for="address">Address<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <textarea placeholder="Enter your address" id="address" name="address" required><?= old("address") ?></textarea>
                    </div>
                </div>

                <?php if ($role === "struktural"): ?>
                    <div class="input-cols">
                        <div class="form-input">
                            <label for="nip">NIP<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input type="text" inputmode="numeric" maxlength="32" placeholder="Nomor Induk Pegawai" id="nip" name="nip" value="<?= old("nip") ?>" required>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="position">Position<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input type="text" placeholder="Position of the applicant" id="position" name="position" value="<?= old("position") ?>" required>
                            </div>
                        </div>
                    </div>
                <?php elseif ($role === "dosen"): ?>
                    <div class="input-cols">
                        <div class="form-input">
                            <label for="nip">NIP<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input type="text" inputmode="numeric" maxlength="32" placeholder="Nomor Induk Pegawai" id="nip" name="nip" value="<?= old("nip") ?>" required>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="department_id">Major / Department<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <select id="department_id" name="department_id" required>
                                    <option value="">Select department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= e($dept["department_id"]) ?>"<?= $dept["department_id"] === $selectedDepartment ? " selected" : "" ?>><?= e($dept["department_name"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="input-cols">
                        <div class="form-input">
                            <label for="nim">NIM<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input type="text" inputmode="numeric" maxlength="32" placeholder="Nomor Induk Mahasiswa" id="nim" name="nim" value="<?= old("nim") ?>" required>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="admission_date">Admission Date<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input type="date" id="admission_date" name="admission_date" value="<?= old("admission_date") ?>" required>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="department_id">Major / Department<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <select id="department_id" name="department_id" required>
                                    <option value="">Select department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= e($dept["department_id"]) ?>"<?= $dept["department_id"] === $selectedDepartment ? " selected" : "" ?>><?= e($dept["department_name"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="study_program_id">Study Program<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <select id="study_program_id" name="study_program_id" required>
                                    <option value="">Select study program</option>
                                    <?php foreach ($studyPrograms as $sp): ?>
                                        <option value="<?= e(
                                            $sp["study_program_id"],
                                        ) ?>" data-department-id="<?= e(
    $sp["department_id"] ?? "",
) ?>"<?= $sp["study_program_id"] === $selectedStudyProgram
    ? " selected"
    : "" ?>><?= e($sp["study_program_name"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="input-box3">
                    <button type="submit" class="btn-registrasi">Register</button>
                    <a href="<?= e(BASE_URL . "/register") ?>" class="back">Change Role</a>
                    <a href="<?= e(BASE_URL . "/login") ?>" class="back" style="margin-left: auto;">Sign In</a>
                </div>
            </form>
        </div>
    </main>

    <?php if ($role === "mahasiswa"): ?>
    <script>
        const departmentSelect = document.getElementById('department_id');
        const studyProgramSelect = document.getElementById('study_program_id');
        const allStudyProgramOptions = Array.from(studyProgramSelect.querySelectorAll('option[data-department-id]'));

        function syncStudyPrograms() {
            const deptId = departmentSelect.value;
            const currentValue = studyProgramSelect.value;

            allStudyProgramOptions.forEach((opt) => {
                const visible = deptId === '' || opt.dataset.departmentId === deptId;
                opt.hidden = !visible;
                opt.disabled = !visible;
            });

            if (currentValue !== '') {
                const selectedOpt = studyProgramSelect.querySelector(`option[value="${CSS.escape(currentValue)}"]`);
                if (selectedOpt && selectedOpt.disabled) {
                    studyProgramSelect.value = '';
                }
            }
        }

        departmentSelect?.addEventListener('change', syncStudyPrograms);
        syncStudyPrograms();
    </script>
    <?php endif; ?>
</body>
</html>
