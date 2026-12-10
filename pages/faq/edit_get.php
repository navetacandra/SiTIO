<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Faq.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("FAQ ID is required.", BASE_URL . "/faqs");
}

$faq = new Faq();
$row = $faq->find($id);

if ($row === false) {
    abort_http(404);
}

$title = "Edit FAQ";
$active = "faqs";
require __DIR__ . "/../_layouts/header.php";
?>

<form method="post" action="<?= e(BASE_URL . "/faqs/edit") ?>">
    <div class="card">
        <div class="title-container">
            <h3 class="title">Edit FAQ</h3>
        </div>
        <div class="form-input">
            <label for="question">Question<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea placeholder="Enter the question" id="question" name="question" required><?= old(
                    "question",
                    $row["question"],
                ) ?></textarea>
            </div>
        </div>
        <div class="form-input">
            <label for="answer">Answer<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea placeholder="Enter the answer" id="answer" name="answer" rows="6" required><?= old(
                    "answer",
                    $row["answer"],
                ) ?></textarea>
            </div>
        </div>
    </div>
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update FAQ</button>
        <a href="<?= e(BASE_URL . "/faqs") ?>" class="back">Cancel</a>
    </div>
</form>

<?php require __DIR__ . "/../_layouts/footer.php"; ?>
