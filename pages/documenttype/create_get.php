<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";

$isRequiredChecked = isset($_POST["is_required"]);

page_start("Create Document Type");
?>
<form method="post" action="<?= e(BASE_URL . "/document-types/create") ?>">
    <div class="card">
        <div class="title-container">
            <h3 class="title">Create Document Type</h3>
        </div>
        <div class="form-input">
            <label for="name">Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input id="name" name="name" type="text" placeholder="Name of the document" value="<?= old(
                    "name",
                ) ?>" required>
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
        <button type="submit" class="btn-submit">Create Document Type</button>
        <a href="<?= e(BASE_URL . "/document-types") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
