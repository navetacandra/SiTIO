<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Outbound request ID is required.", BASE_URL . "/outbound");
}

$row = (new OutboundRequest())->find($id);

if ($row === false) {
    http_response_code(404);
    fail_page("Outbound request not found.", BASE_URL . "/outbound");
}

page_start("Outbound Request Details");
?>
<table border="1" cellpadding="6">
    <tr><th>ID</th><td><?= e($row["outbound_request_id"]) ?></td></tr>
    <tr><th>Status</th><td><?= e($row["status"]) ?></td></tr>
    <tr><th>User</th><td><?= e($row["full_name"]) ?></td></tr>
    <tr><th>Program</th><td><?= e($row["program_name"]) ?></td></tr>
    <tr><th>Academic year</th><td><?= e($row["academic_year"]) ?></td></tr>
    <tr><th>Semester</th><td><?= e($row["semester"]) ?></td></tr>
    <tr><th>Go as</th><td><?= e($row["go_as"]) ?></td></tr>
    <tr><th>Letter type</th><td><?= e($row["letter_type"]) ?></td></tr>
    <tr><th>LOA</th><td><a href="<?= e(
        media_url($row["loa_file"]),
    ) ?>" target="_blank" rel="noopener">Download</a></td></tr>
    <tr><th>Final letter</th><td><?php if (
        $row["final_letter"] !== null
    ): ?><a href="<?= e(
    media_url($row["final_letter"]),
) ?>" target="_blank" rel="noopener">Download</a><?php else: ?>-<?php endif; ?></td></tr>
</table>

<h2>Update Status</h2>
<form method="post" action="<?= e(
    BASE_URL . "/outbound/status",
) ?>" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <p>
        <label for="status">New status</label><br>
        <select id="status" name="status" required>
            <?php foreach (OutboundRequest::STATUSES as $status): ?>
                <option value="<?= e($status) ?>"<?= $status === $row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="final_letter">Final letter (PDF, max 2MB, required when approving)</label><br>
        <input id="final_letter" name="final_letter" type="file" accept="application/pdf">
    </p>
    <button type="submit">Apply</button>
</form>

<p><a href="<?= e(BASE_URL . "/outbound") ?>">Back to Outbound</a></p>
<?php page_end(); ?>
