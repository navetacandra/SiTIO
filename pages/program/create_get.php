<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

$programType = $programType ?? null;

if (!in_array($programType, ["inbound", "outbound"], true)) {
    fail_page("Program type is invalid.", BASE_URL . "/inbound-programs");
}

$isOutbound = $programType === "outbound";
$prefix = "/" . $programType . "-programs";
$studyPrograms = (new StudyProgram())->all();
$selectedStudyProgram = (string) ($_POST["study_program_id"] ?? "");

page_start("Create " . ucfirst($programType) . " Program");
?>
<form method="post" action="<?= e(BASE_URL . $prefix . "/create") ?>">
    <p>
        <label for="name">Name</label><br>
        <input id="name" name="name" type="text" value="<?= old(
            "name",
        ) ?>" required>
    </p>
    <p>
        <label for="study_program_id">Study program</label><br>
        <select id="study_program_id" name="study_program_id">
            <option value="">-</option>
            <?php foreach ($studyPrograms as $row): ?>
                <option value="<?= e($row["study_program_id"]) ?>"<?= $row[
    "study_program_id"
] === $selectedStudyProgram
    ? " selected"
    : "" ?>><?= e(
    $row["department_name"] . " - " . $row["study_program_name"],
) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <?php if ($isOutbound): ?>
        <p>
            <label for="dest_country">Destination country</label><br>
            <input id="dest_country" name="dest_country" type="text" value="<?= old(
                "dest_country",
            ) ?>" required>
        </p>
        <p>
            <label for="dest_institution">Destination institution</label><br>
            <input id="dest_institution" name="dest_institution" type="text" value="<?= old(
                "dest_institution",
            ) ?>" required>
        </p>
    <?php endif; ?>
    <p>
        <label for="start_at">Start</label><br>
        <input id="start_at" name="start_at" type="datetime-local" value="<?= old(
            "start_at",
        ) ?>" required>
    </p>
    <p>
        <label for="end_at">End</label><br>
        <input id="end_at" name="end_at" type="datetime-local" value="<?= old(
            "end_at",
        ) ?>" required>
    </p>
    <button type="submit">Save</button>
</form>

<p><a href="<?= e(BASE_URL . $prefix) ?>">Back</a></p>
<?php page_end(); ?>
