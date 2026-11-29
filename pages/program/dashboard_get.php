<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";

$programType = $programType ?? null;

if (!in_array($programType, ["inbound", "outbound"], true)) {
    fail_page("Program type is invalid.", BASE_URL . "/inbound-programs");
}

$isOutbound = $programType === "outbound";
$prefix = "/" . $programType . "-programs";
$program = new Program();
$rows = $program->all($programType);

page_start(ucfirst($programType) . " Programs");
?>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Study program</th>
            <?php if ($isOutbound): ?>
                <th>Destination</th>
            <?php endif; ?>
            <th>Start</th>
            <th>End</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($rows === []): ?>
            <tr>
                <td colspan="<?= $isOutbound ? 7 : 6 ?>">No programs.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row["program_id"]) ?></td>
                <td><?= e($row["program_name"]) ?></td>
                <td><?= e($row["study_program_name"] ?? "-") ?></td>
                <?php if ($isOutbound): ?>
                    <td><?= e(
                        ($row["dest_institution"] ?? "-") .
                            ", " .
                            ($row["dest_country"] ?? "-"),
                    ) ?></td>
                <?php endif; ?>
                <td><?= e($row["start_at"]) ?></td>
                <td><?= e($row["end_at"]) ?></td>
                <td>
                    <a href="<?= e(
                        BASE_URL .
                            $prefix .
                            "/edit?id=" .
                            urlencode($row["program_id"]),
                    ) ?>">Edit</a>
                    <form method="post" action="<?= e(
                        BASE_URL . $prefix . "/delete",
                    ) ?>">
                        <input type="hidden" name="id" value="<?= e(
                            $row["program_id"],
                        ) ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= e(BASE_URL . $prefix . "/create") ?>">Create <?= e(
    $programType,
) ?> program</a></p>
<?php page_end(); ?>
