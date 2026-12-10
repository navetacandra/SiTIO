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
    abort_http(404);
}

$isRequiredChecked =
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST"
        ? isset($_POST["is_required"])
        : (bool) $row["is_required"];

page_start("Edit Document Type");
?>
<form method="post" action="<?= e(BASE_URL . "/document-types/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="card">
        <div class="title-container">
            <h3 class="title">Edit Document Type</h3>
        </div>
        <div class="form-input">
            <label for="name">Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input id="name" name="name" type="text" placeholder="Name of the document" value="<?= old(
                    "name",
                    $row["document_type_name"],
                ) ?>" required>
            </div>
        </div>
        <div class="form-input">
            <label for="code">Code</label>
            <div class="input-group">
                <input id="code" type="text" value="<?= e(
                    $row["document_type_code"],
                ) ?>" readonly>
            </div>
        </div>
        <div class="form-input">
            <label for="is_required" class="form-checkbox">
                <input id="is_required" name="is_required" type="checkbox" value="1"<?= $isRequiredChecked
                    ? " checked"
                    : "" ?>>
                <span>Required</span>
            </label>
        </div>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update Document Type</button>
        <a href="<?= e(BASE_URL . "/document-types") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
