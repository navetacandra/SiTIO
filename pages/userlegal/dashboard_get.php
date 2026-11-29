<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/UserLegal.php";

$rows = (new UserLegal())->all();

page_start("User Legal");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">User Legal</h2>
        <p class="subtitle">Complete legal data required for PDLN participants.</p>
    </div>
</div>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>NIK</th>
                <th>NIM</th>
                <th>NIP</th>
                <th>Passport Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="6">No user legal data.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(substr($row["user_id"], 0, 6)) ?></td>
                    <td><?= e($row["nik"] ?? "-") ?></td>
                    <td><?= e($row["nim"] ?? "-") ?></td>
                    <td><?= e($row["nip"] ?? "-") ?></td>
                    <td><?= e($row["paspor_num"] ?? "-") ?></td>
                    <td>
                        <button type="button" class="yellow" onclick="location.href='<?= e(
                            BASE_URL .
                                "/user-legal/edit?user_id=" .
                                urlencode($row["user_id"]),
                        ) ?>'">Edit</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
