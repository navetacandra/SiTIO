<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/DocumentType.php";

$rows = (new DocumentType())->all();

page_start("Document Types");
?>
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
                    <td><?= $row["is_required"] ? "Yes" : "No" ?></td>
                    <td>
                        <button type="button" class="yellow" onclick="location.href='<?= e(
                            BASE_URL .
                                "/document-types/edit?id=" .
                                urlencode($row["document_type_id"]),
                        ) ?>'">Edit</button>
                        <form method="post" action="<?= e(
                            BASE_URL . "/document-types/delete",
                        ) ?>" style="display:inline">
                            <input type="hidden" name="id" value="<?= e(
                                $row["document_type_id"],
                            ) ?>">
                            <button type="submit" class="red">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
