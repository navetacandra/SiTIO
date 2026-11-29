<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$rows = (new InboundRequest())->all();

page_start("Inbound Requests");
?>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Program</th>
            <th>Letter type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($rows === []): ?>
            <tr><td colspan="7">No inbound requests.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row["inbound_request_id"]) ?></td>
                <td><?= e($row["name"]) ?></td>
                <td><?= e($row["email"]) ?></td>
                <td><?= e($row["program_name"]) ?></td>
                <td><?= e($row["letter_type"]) ?></td>
                <td><?= e($row["status"]) ?></td>
                <td>
                    <a href="<?= e(
                        BASE_URL .
                            "/inbound/details?id=" .
                            urlencode($row["inbound_request_id"]),
                    ) ?>">Details</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= e(
    BASE_URL . "/inbound/create",
) ?>">Create inbound request</a></p>
<?php page_end(); ?>
