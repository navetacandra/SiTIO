<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PasporDinas.php";

$user = require_auth();
$model = new PasporDinas();
$rows = is_admin() ? $model->all() : $model->allForUser($user["user_id"]);

page_start("Paspor Dinas");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Paspor Dinas</h2>
        <p class="subtitle">Submission and progress of official passport requests.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/paspor-dinas/create",
    ) ?>'">Create Paspor Dinas</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Activity</th>
                <th>Jenis Pengajuan</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="4">No Paspor Dinas yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>
                        <?= e($row["activity_name"]) ?>
                        <div style="opacity: .65"><?= e(
                            $row["full_name"],
                        ) ?></div>
                    </td>
                    <td><?= e(
                        $row["type"] === "exit_permit"
                            ? "Exit Permit"
                            : "Pembuatan",
                    ) ?></td>
                    <td><?= status_badge($row["status"]) ?></td>
                    <td>
                        <button type="button" class="gray" onclick="location.href='<?= e(
                            BASE_URL .
                                "/paspor-dinas/details?id=" .
                                urlencode($row["paspor_dinas_id"]),
                        ) ?>'">Details</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
