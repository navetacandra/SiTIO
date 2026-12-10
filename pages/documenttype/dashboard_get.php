<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/DocumentType.php";

$rows = (new DocumentType())->all();

page_start("Document Types");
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
                    BASE_URL . "/document-types/delete",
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
        <h2 class="title">Document Types</h2>
        <p class="subtitle">Documents required by PDLN submissions.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/document-types/create",
    ) ?>'">Create Document Type</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr><th>Name</th><th>Code</th><th>Required</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="4">No document types.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row["document_type_name"]) ?></td>
                    <td><?= e($row["document_type_code"]) ?></td>
                    <td><?= $row["is_required"]
                        ? '<span class="badge mandatory">Mandatory</span>'
                        : '<span class="badge verification">Optional</span>' ?></td>
                    <td>
                        <button type="button" class="btn-edit" onclick="location.href='<?= e(
                            BASE_URL .
                                "/document-types/edit?id=" .
                                urlencode($row["document_type_id"]),
                        ) ?>'">Edit</button>
                        <button type="button" class="btn-delete" onclick="showDelete('<?= e(
                            $row["document_type_id"],
                        ) ?>')">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
