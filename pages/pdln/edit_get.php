<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/PDLNDocument.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

$row = (new PDLN())->find($id);

if ($row === false) {
    http_response_code(404);
    fail_page("PDLN not found.", BASE_URL . "/pdln");
}

$participants = (new PDLNParticipant())->all($id);
$documents = (new PDLNDocument())->all($id);
$needPasporChecked =
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST"
        ? isset($_POST["need_paspor_dinas"])
        : (bool) $row["need_paspor_dinas"];

page_start("Edit PDLN");
?>
<form method="post" action="<?= e(BASE_URL . "/pdln/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <p>
        <label for="activity_type">Activity type</label><br>
        <input id="activity_type" name="activity_type" type="text" value="<?= old(
            "activity_type",
            $row["activity_type"],
        ) ?>" required>
    </p>
    <p>
        <label for="activity_name">Activity name</label><br>
        <input id="activity_name" name="activity_name" type="text" value="<?= old(
            "activity_name",
            $row["activity_name"],
        ) ?>" required>
    </p>
    <p>
        <label for="dest_country">Destination country</label><br>
        <input id="dest_country" name="dest_country" type="text" value="<?= old(
            "dest_country",
            $row["dest_country"],
        ) ?>" required>
    </p>
    <p>
        <label for="dest_city">Destination city</label><br>
        <input id="dest_city" name="dest_city" type="text" value="<?= old(
            "dest_city",
            $row["dest_city"],
        ) ?>" required>
    </p>
    <p>
        <label for="dest_institution">Destination institution</label><br>
        <input id="dest_institution" name="dest_institution" type="text" value="<?= old(
            "dest_institution",
            $row["dest_institution"],
        ) ?>" required>
    </p>
    <p>
        <label for="start_date">Start date</label><br>
        <input id="start_date" name="start_date" type="date" value="<?= old(
            "start_date",
            $row["start_date"],
        ) ?>" required>
    </p>
    <p>
        <label for="end_date">End date</label><br>
        <input id="end_date" name="end_date" type="date" value="<?= old(
            "end_date",
            $row["end_date"],
        ) ?>" required>
    </p>
    <p>
        <label for="follow_up_plan">Follow-up plan</label><br>
        <textarea id="follow_up_plan" name="follow_up_plan" rows="4" cols="60" required><?= old(
            "follow_up_plan",
            $row["follow_up_plan"],
        ) ?></textarea>
    </p>
    <p>
        <label for="need_paspor_dinas">
            <input id="need_paspor_dinas" name="need_paspor_dinas" type="checkbox" value="1"<?= $needPasporChecked
                ? " checked"
                : "" ?>>
            Need paspor dinas
        </label>
    </p>
    <button type="submit">Update</button>
</form>

<h2>Participants</h2>
<p>Participants cannot be changed after the first submission.</p>
<table border="1" cellpadding="6">
    <thead>
        <tr><th>Name</th><th>Role</th><th>Position</th></tr>
    </thead>
    <tbody>
        <?php foreach ($participants as $participant): ?>
            <tr>
                <td><?= e($participant["full_name"]) ?></td>
                <td><?= e($participant["role"]) ?></td>
                <td><?= e($participant["position"] ?? "-") ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Documents</h2>
<?php if ($documents === []): ?>
    <p>No documents uploaded.</p>
<?php else: ?>
    <ul>
        <?php foreach ($documents as $document): ?>
            <li>
                <?= e($document["document_type_name"]) ?>:
                <a href="<?= e(
                    media_url($document["file_path"]),
                ) ?>" target="_blank" rel="noopener">Download</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="<?= e(
    BASE_URL . "/pdln/details?id=" . urlencode($id),
) ?>">Back to details</a></p>
<?php page_end(); ?>
