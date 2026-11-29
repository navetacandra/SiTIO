<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/StudyProgram.php";

$programType = $programType ?? null;

if (!in_array($programType, ["inbound", "outbound"], true)) {
    fail_page("Program type is invalid.", BASE_URL . "/inbound-programs");
}

$isOutbound = $programType === "outbound";
$prefix = "/" . $programType . "-programs";
$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Program ID is required.", BASE_URL . $prefix);
}

$program = new Program();
$row = $program->find($id);

if ($row === false || $row["program_type"] !== $programType) {
    http_response_code(404);
    fail_page("Program not found.", BASE_URL . $prefix);
}

$studyPrograms = (new StudyProgram())->all();
$selectedStudyProgram =
    (string) ($_POST["study_program_id"] ?? $row["study_program_id"]);
$startAt = date("Y-m-d\TH:i", strtotime($row["start_at"]));
$endAt = date("Y-m-d\TH:i", strtotime($row["end_at"]));

page_start("Edit " . ucfirst($programType) . " Program");
?>
<form method="post" action="<?= e(BASE_URL . $prefix . "/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <p>
        <label for="name">Name</label><br>
        <input id="name" name="name" type="text" value="<?= old(
            "name",
            $row["program_name"],
        ) ?>" required>
    </p>
    <p>
        <label for="study_program_id">Study program</label><br>
        <select id="study_program_id" name="study_program_id">
            <option value="">-</option>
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
    </p>
    <?php if ($isOutbound): ?>
        <p>
            <label for="dest_country">Destination country</label><br>
            <input id="dest_country" name="dest_country" type="text" value="<?= old(
                "dest_country",
                $row["dest_country"],
            ) ?>" required>
        </p>
        <p>
            <label for="dest_institution">Destination institution</label><br>
            <input id="dest_institution" name="dest_institution" type="text" value="<?= old(
                "dest_institution",
                $row["dest_institution"],
            ) ?>" required>
        </p>
    <?php endif; ?>
    <p>
        <label for="start_at">Start</label><br>
        <input id="start_at" name="start_at" type="datetime-local" value="<?= old(
            "start_at",
            $startAt,
        ) ?>" required>
    </p>
    <p>
        <label for="end_at">End</label><br>
        <input id="end_at" name="end_at" type="datetime-local" value="<?= old(
            "end_at",
            $endAt,
        ) ?>" required>
    </p>
    <button type="submit">Update</button>
</form>

<p><a href="<?= e(BASE_URL . $prefix) ?>">Back</a></p>
<?php page_end(); ?>
