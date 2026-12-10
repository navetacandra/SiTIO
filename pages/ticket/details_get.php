<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Ticket.php";
require_once __DIR__ . "/../../models/TicketMedia.php";

$currentUser = require_auth();
$id = trim((string) ($_GET["id"] ?? ""));
$focusAnswer = ($_GET["focus"] ?? "") === "answer";

if ($id === "") {
    fail_page("Ticket ID is required.", BASE_URL . "/tickets");
}

$ticket = new Ticket();
$row = $ticket->find($id);

if ($row === false) {
    abort_http(404);
}

<<<<<<< HEAD
if (
    !is_admin() &&
    strtolower((string) $row["mail"]) !==
        strtolower((string) $currentUser["email"])
=======
$user = require_auth();

if (
    !is_admin() &&
    strcasecmp((string) $row["mail"], (string) $user["email"]) !== 0
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
) {
    abort_http(403);
}

$media = new TicketMedia();
$attachments = $media->all($id);
$answered = trim((string) ($row["answer"] ?? "")) !== "";
$detailUrl = BASE_URL . "/tickets/details?id=" . urlencode($id);

$title = "Ticket Details";
$active = "tickets";
require __DIR__ . "/../_layouts/header.php";
?>

<div class="card4">
    <div class="title-container">
        <h3 class="title details-title">
            <span>Tiket #<?= e(
                substr((string) $row["ticket_id"], 0, 8),
            ) ?></span>
            <span class="badge <?= $answered
                ? "approved"
                : "pending" ?>"><?= $answered ? "Done" : "Pending" ?></span>
        </h3>
        <p class="subtitle2"><?= e($row["mail"]) ?></p>
    </div>

    <div class="card-detail">
        <div style="padding-bottom: 1%">
            <div class="input-cols">
                <p class="content-question-title">QUESTION</p>
            </div>
            <div class="input-cols">
                <p class="content-question-body"><?= e($row["question"]) ?></p>
            </div>
        </div>
    </div>

    <div class="card-detail-answer <?= $answered
        ? ""
        : "pending" ?>" style="margin-top: 1.5%;">
        <div style="padding-bottom: 1%">
            <div class="input-cols">
                <p class="content-answer-title">ANSWER</p>
            </div>
            <div class="input-cols">
                <?php if ($answered): ?>
                    <p class="content-answer-body"><?= e($row["answer"]) ?></p>
                <?php else: ?>
                    <p class="content-answer-body">Not answered yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card4" style="margin-top: 2%;">
    <div class="title-container">
        <h3 class="title details-title">
            <span>Attachments</span>
        </h3>
    </div>
    <?php if ($attachments === []): ?>
        <div class="content-body-thin">No Media Attached</div>
    <?php else: ?>
        <div style="display: flex; flex-wrap: wrap; gap: 16px; margin-top: 16px; align-items: center;">
            <?php foreach ($attachments as $attachment): ?>
<<<<<<< HEAD
                <?php $path = (string) $attachment["path"]; ?>
                <p>
                    <a class="content-file" href="<?= e(
                        media_url($path),
                    ) ?>" target="_blank" rel="noopener">
                        <?= file_icon_svg() ?>
                        <span><?= e(basename($path)) ?></span>
                    </a>
                    <span class="badge <?= $attachment["type"] === "pdf"
                        ? "mandatory"
                        : "verification" ?>" style="margin-left: 8px;"><?= e(
    $attachment["type"],
) ?></span>
                </p>
=======
                <?php
                $path = (string) $attachment["path"];
                $url = media_url($path);
                ?>
                <?php if ($attachment["type"] === "image"): ?>
                    <a href="<?= e(
                        $url,
                    ) ?>" target="_blank" rel="noopener" title="<?= e(
    basename($path),
) ?>">
                        <img src="<?= e($url) ?>" alt="<?= e(
    basename($path),
) ?>" style="width: 200px; height: 140px; object-fit: cover; border-radius: 8px; border: 1px solid var(--light-gray);">
                    </a>
                <?php else: ?>
                    <a href="<?= e(
                        $url,
                    ) ?>" target="_blank" rel="noopener" class="btn-detail">Open Document</a>
                <?php endif; ?>
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php if (!$answered && is_admin()): ?>
<form method="post" action="<?= e(BASE_URL . "/tickets/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <div class="card4" style="margin-bottom: 40px; margin-top: 2%;">
        <div class="title-container">
            <h3 class="title">Update Answer</h3>
        </div>
        <div class="form-input">
            <label for="answer">Answer<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea placeholder id="answer" name="answer" required <?= $focusAnswer
                    ? "autofocus"
                    : "" ?>><?= e((string) $row["answer"]) ?></textarea>
            </div>
        </div>
        <div class="input-box3">
            <button type="submit" class="btn-submit">Save Answer</button>
            <a href="<?= e($detailUrl) ?>" class="back">Cancel</a>
        </div>
    </div>
</form>
<?php endif; ?>

<div class="back-row">
    <a href="<?= e(BASE_URL . "/tickets") ?>" class="back">Back to Tickets</a>
</div>

<?php require __DIR__ . "/../_layouts/footer.php"; ?>
