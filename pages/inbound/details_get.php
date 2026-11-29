<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Inbound request ID is required.", BASE_URL . "/inbound");
}

$row = (new InboundRequest())->find($id);

if ($row === false) {
    http_response_code(404);
    fail_page("Inbound request not found.", BASE_URL . "/inbound");
}

page_start("Inbound Request Details");
?>
<table border="1" cellpadding="6">
    <tr><th>ID</th><td><?= e($row["inbound_request_id"]) ?></td></tr>
    <tr><th>Status</th><td><?= e($row["status"]) ?></td></tr>
    <tr><th>Name</th><td><?= e($row["name"]) ?></td></tr>
    <tr><th>Email</th><td><?= e($row["email"]) ?></td></tr>
    <tr><th>Birth</th><td><?= e(
        $row["birth_location"] . ", " . $row["birth_date"],
    ) ?></td></tr>
    <tr><th>Residential address</th><td><?= e(
        $row["residential_address"],
    ) ?></td></tr>
    <tr><th>Destination address</th><td><?= e($row["dest_address"]) ?></td></tr>
    <tr><th>Passport</th><td><?= e(
        $row["paspor_num"] . " (exp. " . $row["paspor_exp"] . ")",
    ) ?></td></tr>
    <tr><th>Letter type</th><td><?= e($row["letter_type"]) ?></td></tr>
    <tr><th>Program</th><td><?= e($row["program_name"]) ?></td></tr>
    <tr><th>LOA</th><td><a href="<?= e(
        media_url($row["loa_file"]),
    ) ?>" target="_blank" rel="noopener">Download</a></td></tr>
    <tr><th>Passport file</th><td><a href="<?= e(
        media_url($row["paspor_file"]),
    ) ?>" target="_blank" rel="noopener">Download</a></td></tr>
    <tr><th>Final letter</th><td><?php if (
        $row["final_letter"] !== null
    ): ?><a href="<?= e(
    media_url($row["final_letter"]),
) ?>" target="_blank" rel="noopener">Download</a><?php else: ?>-<?php endif; ?></td></tr>
</table>

<h2>Update Status</h2>
<form method="post" action="<?= e(
    BASE_URL . "/inbound/status",
) ?>" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <p>
        <label for="status">New status</label><br>
        <select id="status" name="status" required>
            <?php foreach (InboundRequest::STATUSES as $status): ?>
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

<p><a href="<?= e(BASE_URL . "/inbound") ?>">Back to Inbound</a></p>
<?php page_end(); ?>
