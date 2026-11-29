<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

$rows = (new OutboundRequest())->all();

page_start("Outbound Requests");
?>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Program</th>
            <th>Academic year</th>
            <th>Semester</th>
            <th>Letter type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($rows === []): ?>
            <tr><td colspan="8">No outbound requests.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row["outbound_request_id"]) ?></td>
                <td><?= e($row["full_name"]) ?></td>
                <td><?= e($row["program_name"]) ?></td>
                <td><?= e($row["academic_year"]) ?></td>
                <td><?= e($row["semester"]) ?></td>
                <td><?= e($row["letter_type"]) ?></td>
                <td><?= e($row["status"]) ?></td>
                <td>
                    <a href="<?= e(
                        BASE_URL .
                            "/outbound/details?id=" .
                            urlencode($row["outbound_request_id"]),
                    ) ?>">Details</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= e(
    BASE_URL . "/outbound/create",
) ?>">Create outbound request</a></p>
<?php page_end(); ?>
