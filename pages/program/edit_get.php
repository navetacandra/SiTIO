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

$row = (new Program())->find($id);

if ($row === false || $row["program_type"] !== $programType) {
    abort_http(404);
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
    <div class="card">
        <div class="title-container">
            <h3 class="title">Edit <?= e(ucfirst($programType)) ?> Program</h3>
        </div>
        <div class="form-input">
            <label for="name">Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input id="name" name="name" type="text" placeholder="Name of the program" value="<?= old(
                    "name",
                    $row["program_name"],
                ) ?>" required>
            </div>
        </div>
        <div class="form-input">
            <label for="study_program_id">Study Program</label>
            <div class="input-group">
                <select id="study_program_id" name="study_program_id">
                    <option value="">Select a study program</option>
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
        <?php if ($isOutbound): ?>
            <div class="input-cols">
                <div class="form-input">
                    <label for="dest_country">Destination Country<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="dest_country" name="dest_country" type="text" placeholder="Destination country" value="<?= old(
                            "dest_country",
                            $row["dest_country"],
                        ) ?>" required>
                    </div>
                </div>
                <div class="form-input">
                    <label for="dest_institution">Destination Institution<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="dest_institution" name="dest_institution" type="text" placeholder="Destination institution" value="<?= old(
                            "dest_institution",
                            $row["dest_institution"],
                        ) ?>" required>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="input-cols">
            <div class="form-input">
                <label for="start_at">Start<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input id="start_at" name="start_at" type="datetime-local" value="<?= old(
                        "start_at",
                        $startAt,
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="end_at">End<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input id="end_at" name="end_at" type="datetime-local" value="<?= old(
                        "end_at",
                        $endAt,
                    ) ?>" required>
                </div>
            </div>
        </div>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update <?= e(
            ucfirst($programType),
        ) ?> Program</button>
        <a href="<?= e(BASE_URL . $prefix) ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
