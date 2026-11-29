<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/DocumentType.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Document type ID is required.", BASE_URL . "/document-types");
}

$row = (new DocumentType())->find($id);

if ($row === false) {
    http_response_code(404);
    fail_page("Document type not found.", BASE_URL . "/document-types");
}

$isRequiredChecked =
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST"
        ? isset($_POST["is_required"])
        : (bool) $row["is_required"];

page_start("Edit Document Type");
?>
<div class="title-container">
    <h2 class="title">Edit Document Type</h2>
</div>
<form method="post" action="<?= e(BASE_URL . "/document-types/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="card">
        <div class="form-input">
            <label for="name">Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input id="name" name="name" type="text" value="<?= old(
                    "name",
                    $row["document_type_name"],
                ) ?>" required>
            </div>
        </div>
        <div class="form-input">
            <label>Code</label>
            <div class="input-group">
                <input type="text" value="<?= e(
                    $row["document_type_code"],
                ) ?>" readonly>
            </div>
        </div>
        <div class="form-input">
            <label for="is_required">
                <input id="is_required" name="is_required" type="checkbox" value="1"<?= $isRequiredChecked
                    ? " checked"
                    : "" ?>>
                Required
            </label>
        </div>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update</button>
        <a href="<?= e(BASE_URL . "/document-types") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
