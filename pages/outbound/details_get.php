<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Outbound request ID is required.", BASE_URL . "/outbound");
}

$row = (new OutboundRequest())->find($id);

if ($row === false) {
    abort_http(404);
}

$user = require_auth();

if (!is_admin() && $row["user_id"] !== $user["user_id"]) {
    abort_http(403);
}

page_start("Outbound Request Details");
?>
<div class="card3">
    <div class="title-container">
        <h3 class="title details-title">
            <span><?= e($row["full_name"]) ?></span>
            <?= status_badge($row["status"]) ?>
        </h3>
        <p class="subtitle2">ID : #<?= e(substr($id, 0, 6)) ?> &middot; <?= e(
     $row["program_name"],
 ) ?></p>
    </div>
    <div class="card-detail">
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">ACADEMIC YEAR</p>
                <p class="content-title">SEMESTER</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["academic_year"]) ?></p>
                <p class="content-body"><?= e($row["semester"]) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">GO AS</p>
                <p class="content-title">LETTER TYPE</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["go_as"]) ?></p>
                <p class="content-body"><?= e(
                    ucfirst(str_replace("_", " ", $row["letter_type"])),
                ) ?></p>
            </div>
        </div>
        <div>
            <div class="input-cols">
                <p class="content-title">LOA</p>
                <p class="content-title">FINAL LETTER</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><a href="<?= e(
                    media_url($row["loa_file"]),
                ) ?>" target="_blank" rel="noopener">Download</a></p>
                <p class="content-body"><?php if (
                    $row["final_letter"] !== null
                ): ?><a href="<?= e(
    media_url($row["final_letter"]),
) ?>" target="_blank" rel="noopener">Download</a><?php else: ?>Not uploaded<?php endif; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="title-container">
        <h3 class="title details-title"><span>Update Status</span></h3>
    </div>
    <?php if (is_admin()): ?>
    <form method="post" action="<?= e(
        BASE_URL . "/outbound/status",
    ) ?>" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <div class="input-cols">
            <div class="form-input">
                <label for="status">New Status</label>
                <div class="input-group">
                    <select id="status" name="status" required>
                        <?php foreach (OutboundRequest::STATUSES as $status): ?>
                            <option value="<?= e($status) ?>"<?= $status ===
$row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-input">
                <label for="final_letter">Final Letter (required on approval)</label>
                <div class="input-group">
                    <input id="final_letter" name="final_letter" type="file" accept="application/pdf">
                    <label for="final_letter" class="label-file"><div><p>Add File</p><small class="input-hint">PDF (max. 2MB)</small></div></label>
                </div>
            </div>
        </div>
        <div class="input-box2" style="margin-top: 2px;">
            <button type="submit" class="btn-submit">Apply</button>
        </div>
    </form>
    <?php else: ?>
        <p class="content-body-thin">Only administrators can update the status.</p>
    <?php endif; ?>
</div>

<a href="<?= e(BASE_URL . "/outbound") ?>" class="back">Back to Outbound</a>
<?php page_end(); ?>
