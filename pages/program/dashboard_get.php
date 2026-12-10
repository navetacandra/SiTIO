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
$rows = (new Program())->all($programType);

page_start(ucfirst($programType) . " Programs");
?>
<script>
    function showDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: 'var(--red)',
            html: `
                <form method="POST" action="<?= e(
                    BASE_URL . $prefix . "/delete",
                ) ?>" id="delete-form" style="display: none;">
                    <input type="hidden" name="id" value="${id}">
                </form>
            `,
            preConfirm: () => {
                sessionStorage.setItem('deleteSuccess', 'true');
                document.querySelector('#delete-form').submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (sessionStorage.getItem('deleteSuccess') === 'true') {
            sessionStorage.removeItem('deleteSuccess');

            Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            }).fire({
                icon: 'success',
                title: 'Deleted successfully'
            });
        }
    });
</script>

<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title"><?= e(ucfirst($programType)) ?> Programs</h2>
        <p class="subtitle">Manage <?= e($programType) ?> programs.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . $prefix . "/create",
    ) ?>'">Create <?= e(ucfirst($programType)) ?> Program</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Study Program</th>
                <?php if ($isOutbound): ?><th>Destination</th><?php endif; ?>
                <th>Start</th>
                <th>End</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="<?= $isOutbound
                    ? 6
                    : 5 ?>">No programs.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row["program_name"]) ?></td>
                    <td><?= e($row["study_program_name"] ?? "-") ?></td>
                    <?php if ($isOutbound): ?>
                        <td><?= e(
                            ($row["dest_institution"] ?? "-") .
                                ", " .
                                ($row["dest_country"] ?? "-"),
                        ) ?></td>
                    <?php endif; ?>
                    <td><?= date_display($row["start_at"]) ?></td>
                    <td><?= date_display($row["end_at"]) ?></td>
                    <td>
                        <button type="button" class="btn-edit" onclick="location.href='<?= e(
                            BASE_URL .
                                $prefix .
                                "/edit?id=" .
                                urlencode($row["program_id"]),
                        ) ?>'">Edit</button>
                        <button type="button" class="btn-delete" onclick="showDelete('<?= e(
                            $row["program_id"],
                        ) ?>')">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
