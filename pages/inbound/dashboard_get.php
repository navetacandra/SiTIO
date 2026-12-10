<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$currentUser = require_auth();
$model = new InboundRequest();
$rows = is_admin()
    ? $model->all()
    : $model->allByEmail((string) $currentUser["email"]);

page_start("Inbound Requests");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Inbound Activity</h2>
        <p class="subtitle">Manage incoming guest and program applications.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/inbound/create",
    ) ?>'">Create Inbound</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Program</th>
                <th>Letter Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="6">No inbound requests.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(substr($row["inbound_request_id"], 0, 6)) ?></td>
                    <td><?= e($row["name"]) ?></td>
                    <td><?= e($row["program_name"]) ?></td>
                    <td><?= e(ucfirst($row["letter_type"])) ?></td>
                    <td><?= status_badge($row["status"]) ?></td>
                    <td>
                        <button type="button" class="btn-detail" onclick="location.href='<?= e(
                            BASE_URL .
                                "/inbound/details?id=" .
                                urlencode($row["inbound_request_id"]),
                        ) ?>'">Details</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
