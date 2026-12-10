<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

<<<<<<< HEAD
$currentUser = require_auth();
$model = new OutboundRequest();
$rows = is_admin()
    ? $model->all()
    : $model->allByUser((string) $currentUser["user_id"]);
=======
$user = require_auth();
$rows = is_admin()
    ? (new OutboundRequest())->all()
    : (new OutboundRequest())->allForUser($user["user_id"]);
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239

page_start("Outbound Requests");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Outbound Activity</h2>
        <p class="subtitle">Manage outgoing student and lecturer applications.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/outbound/create",
    ) ?>'">Create Outbound</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Program</th>
                <th>Academic Year</th>
                <th>Semester</th>
                <th>Letter Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="8">No outbound requests.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(
                        substr($row["outbound_request_id"], 0, 6),
                    ) ?></td>
                    <td><?= e($row["full_name"]) ?></td>
                    <td><?= e($row["program_name"]) ?></td>
                    <td><?= e($row["academic_year"]) ?></td>
                    <td><?= e($row["semester"]) ?></td>
                    <td><?= e(
                        ucwords(str_replace("_", " ", $row["letter_type"])),
                    ) ?></td>
                    <td><?= status_badge($row["status"]) ?></td>
                    <td>
                        <button type="button" class="btn-detail" onclick="location.href='<?= e(
                            BASE_URL .
                                "/outbound/details?id=" .
                                urlencode($row["outbound_request_id"]),
                        ) ?>'">Details</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
