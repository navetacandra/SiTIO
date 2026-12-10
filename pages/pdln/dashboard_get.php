<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";

<<<<<<< HEAD
$currentUser = require_auth();
$model = new PDLN();
$rows = is_admin()
    ? $model->all()
    : $model->allByUser((string) $currentUser["user_id"]);
=======
$user = require_auth();
$rows = is_admin()
    ? (new PDLN())->all()
    : (new PDLN())->allForUser($user["user_id"]);
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
$statusCounts = array_fill_keys(PDLN::STATUSES, 0);

foreach ($rows as $row) {
    $statusCounts[$row["status"]] = ($statusCounts[$row["status"]] ?? 0) + 1;
}

page_start("PDLN");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">PDLN Activity</h2>
        <p class="subtitle">Manage outbound study and international activity requests.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/pdln/create",
    ) ?>'">Create PDLN</button>
</div>

<?php if (is_admin()): ?>
    <div class="card-list">
        <?php foreach ($statusCounts as $status => $count): ?>
            <div class="card">
                <h3 class="card-title"><?= e(ucfirst($status)) ?></h3>
                <p class="card-content"><?= e($count) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Activity</th>
                <th>Creator</th>
                <th>Destination</th>
                <th>Start Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="7">No PDLN yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(substr($row["pdln_id"], 0, 6)) ?></td>
                    <td>
                        <?= e($row["activity_name"]) ?>
                        <div style="opacity: .65"><?= e(
                            strtoupper($row["activity_type"]),
                        ) ?></div>
                    </td>
                    <td>
                        <?= e($row["creator_name"]) ?>
                        <div style="opacity: .65"><?= e(
                            strtoupper($row["creator_role"]),
                        ) ?></div>
                    </td>
                    <td><?= e($row["dest_institution"]) ?>,<br><?= e(
    $row["dest_city"] . ", " . $row["dest_country"],
) ?></td>
                    <td><?= date_display($row["start_date"]) ?></td>
                    <td><?= status_badge($row["status"]) ?></td>
                    <td>
                        <button type="button" class="btn-detail" onclick="location.href='<?= e(
                            BASE_URL .
                                "/pdln/details?id=" .
                                urlencode($row["pdln_id"]),
                        ) ?>'">Details</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
