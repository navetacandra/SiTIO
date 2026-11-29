<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/PDLNDocument.php";
require_once __DIR__ . "/../../models/Report.php";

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
$report = (new Report())->findByPdln($id);
$isDone = $row["status"] === "done";

page_start("PDLN Details");
?>
<table border="1" cellpadding="6">
    <tr><th>ID</th><td><?= e($row["pdln_id"]) ?></td></tr>
    <tr><th>Status</th><td><?= e($row["status"]) ?></td></tr>
    <tr><th>Activity type</th><td><?= e($row["activity_type"]) ?></td></tr>
    <tr><th>Activity name</th><td><?= e($row["activity_name"]) ?></td></tr>
    <tr><th>Destination</th><td><?= e(
        $row["dest_institution"] .
            ", " .
            $row["dest_city"] .
            ", " .
            $row["dest_country"],
    ) ?></td></tr>
    <tr><th>Start date</th><td><?= e($row["start_date"]) ?></td></tr>
    <tr><th>End date</th><td><?= e($row["end_date"]) ?></td></tr>
    <tr><th>Follow-up plan</th><td><?= e($row["follow_up_plan"]) ?></td></tr>
    <tr><th>SP Setneg</th><td><?= e($row["sp_setneg"] ?? "-") ?></td></tr>
    <tr><th>Created by</th><td><?= e($row["creator_name"]) ?></td></tr>
    <tr><th>Need paspor dinas</th><td><?= $row["need_paspor_dinas"]
        ? "Yes"
        : "No" ?></td></tr>
</table>

<?php if (!$isDone): ?>
    <h2>Update Status</h2>
    <form method="post" action="<?= e(BASE_URL . "/pdln/status") ?>">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <p>
            <label for="status">New status</label><br>
            <select id="status" name="status" required>
                <?php foreach (PDLN::EDITABLE_STATUSES as $status): ?>
                    <option value="<?= e($status) ?>"<?= $status ===
$row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="sp_setneg">SP Setneg (required when approved)</label><br>
            <input id="sp_setneg" name="sp_setneg" type="text" value="<?= e(
                $row["sp_setneg"] ?? "",
            ) ?>">
        </p>
        <button type="submit">Apply</button>
    </form>
<?php endif; ?>

<h2>Participants</h2>
<table border="1" cellpadding="6">
    <thead>
        <tr><th>Name</th><th>Role</th><th>Position</th></tr>
    </thead>
    <tbody>
        <?php if ($participants === []): ?>
            <tr><td colspan="3">No participants.</td></tr>
        <?php endif; ?>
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

<h2>Report</h2>
<?php if ($report !== false): ?>
    <table border="1" cellpadding="6">
        <tr><th>Follow-up</th><td><?= e($report["follow_up"]) ?></td></tr>
        <tr><th>Recommendation</th><td><?= e(
            $report["recommendation"],
        ) ?></td></tr>
        <tr><th>Cost usage</th><td><?= e($report["cost_usage"]) ?></td></tr>
        <tr><th>File</th><td><a href="<?= e(
            media_url($report["file_path"]),
        ) ?>" target="_blank" rel="noopener">Download</a></td></tr>
    </table>
<?php elseif ($row["status"] === "approved"): ?>
    <form method="post" action="<?= e(
        BASE_URL . "/pdln/report",
    ) ?>" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <p>
            <label for="follow_up">Follow-up</label><br>
            <textarea id="follow_up" name="follow_up" rows="3" cols="60" required></textarea>
        </p>
        <p>
            <label for="recommendation">Recommendation</label><br>
            <textarea id="recommendation" name="recommendation" rows="3" cols="60" required></textarea>
        </p>
        <p>
            <label for="cost_usage">Cost usage</label><br>
            <input id="cost_usage" name="cost_usage" type="number" step="0.01" min="0" required>
        </p>
        <p>
            <label for="report_file">Report file (PDF, max 10MB)</label><br>
            <input id="report_file" name="report_file" type="file" accept="application/pdf" required>
        </p>
        <button type="submit">Submit report</button>
    </form>
<?php else: ?>
    <p>Report form is available after the PDLN is approved.</p>
<?php endif; ?>

<p>
    <a href="<?= e(BASE_URL . "/pdln/edit?id=" . urlencode($id)) ?>">Edit</a>
    <a href="<?= e(BASE_URL . "/pdln") ?>">Back to PDLN</a>
</p>
<?php page_end(); ?>
