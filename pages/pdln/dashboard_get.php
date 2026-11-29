<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";

$rows = (new PDLN())->all();

page_start("PDLN");
?>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>Activity</th>
            <th>Destination</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
            <th>Created by</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($rows === []): ?>
            <tr><td colspan="8">No PDLN.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row["pdln_id"]) ?></td>
                <td><?= e($row["activity_name"]) ?></td>
                <td><?= e(
                    $row["dest_institution"] .
                        ", " .
                        $row["dest_city"] .
                        ", " .
                        $row["dest_country"],
                ) ?></td>
                <td><?= e($row["start_date"]) ?></td>
                <td><?= e($row["end_date"]) ?></td>
                <td><?= e($row["status"]) ?></td>
                <td><?= e($row["creator_name"]) ?></td>
                <td>
                    <a href="<?= e(
                        BASE_URL .
                            "/pdln/details?id=" .
                            urlencode($row["pdln_id"]),
                    ) ?>">Details</a>
                    <a href="<?= e(
                        BASE_URL .
                            "/pdln/edit?id=" .
                            urlencode($row["pdln_id"]),
                    ) ?>">Edit</a>
                    <form method="post" action="<?= e(
                        BASE_URL . "/pdln/delete",
                    ) ?>">
                        <input type="hidden" name="id" value="<?= e(
                            $row["pdln_id"],
                        ) ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= e(BASE_URL . "/pdln/create") ?>">Create PDLN</a></p>
<?php page_end(); ?>
