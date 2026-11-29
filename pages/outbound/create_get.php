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
<form method="post" action="<?= e(
    BASE_URL . "/outbound/create",
) ?>" enctype="multipart/form-data">
    <p>
        <label for="user_id">User</label><br>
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
    </p>
    <p>
        <label for="academic_year">Academic year</label><br>
        <input id="academic_year" name="academic_year" type="text" placeholder="2025/2026" value="<?= old(
            "academic_year",
        ) ?>" required>
    </p>
    <p>
        <label for="semester">Semester</label><br>
        <input id="semester" name="semester" type="text" value="<?= old(
            "semester",
        ) ?>" required>
    </p>
    <p>
        <label for="go_as">Go as</label><br>
        <input id="go_as" name="go_as" type="text" value="<?= old(
            "go_as",
        ) ?>" required>
    </p>
    <p>
        <label for="program_id">Program</label><br>
        <select id="program_id" name="program_id" required>
            <option value="">Select program</option>
            <?php foreach ($programs as $program): ?>
                <option value="<?= e($program["program_id"]) ?>"<?= $program[
    "program_id"
] === $selectedProgram
    ? " selected"
    : "" ?>><?= e($program["program_name"]) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="letter_type">Letter type</label><br>
        <select id="letter_type" name="letter_type" required>
            <?php foreach (OutboundRequest::LETTER_TYPES as $type): ?>
                <option value="<?= e($type) ?>"<?= $type === $selectedLetterType
    ? " selected"
    : "" ?>><?= e(ucfirst(str_replace("_", " ", $type))) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="loa_file">LOA file (PDF, max 2MB)</label><br>
        <input id="loa_file" name="loa_file" type="file" accept="application/pdf" required>
    </p>
    <button type="submit">Save</button>
</form>

<p><a href="<?= e(BASE_URL . "/outbound") ?>">Back</a></p>
<?php page_end(); ?>
