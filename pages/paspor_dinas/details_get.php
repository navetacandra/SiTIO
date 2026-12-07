<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PasporDinas.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Paspor Dinas ID is required.", BASE_URL . "/paspor-dinas");
}

$row = (new PasporDinas())->find($id);

if ($row === false) {
    abort_http(404);
}

$user = require_auth();

if (!is_admin() && $row["user_id"] !== $user["user_id"]) {
    abort_http(403);
}

$nextStatuses = PasporDinas::TRANSITIONS[$row["status"]] ?? [];

$fileFields = [
    "family_card" => "Kartu Keluarga",
    "birth_certificate" => "Akta Kelahiran",
    "latest_school_certificate" => "Ijazah Terakhir",
    "formal_photo" => "Foto Formal",
    "sk_pns" => "SK PNS",
];

page_start("Paspor Dinas Details");
?>
<div class="card3">
    <div class="title-container">
        <h3 class="title details-title">
            <span><?= e($row["activity_name"]) ?></span>
            <?= status_badge($row["status"]) ?>
        </h3>
        <p class="subtitle2">ID : #<?= e(substr($id, 0, 6)) ?></p>
    </div>
    <div class="card-detail">
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">CREATOR</p>
                <p class="content-title">SUBMISSION TYPE</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["full_name"]) ?></p>
                <p class="content-body"><?= e(
                    $row["type"] === "exit_permit"
                        ? "Exit Permit"
                        : "Pembuatan",
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">SUBMITTED AT</p>
                <p class="content-title">UPDATED AT</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= date_display(
                    $row["created_at"],
                ) ?></p>
                <p class="content-body"><?= date_display(
                    $row["updated_at"],
                ) ?></p>
            </div>
        </div>
        <div>
            <div class="input-cols">
                <p class="content-title">DOCUMENTS</p>
            </div>
            <div class="input-cols">
                <?php if ($row["type"] === "exit_permit"): ?>
                    <p class="content-body-thin">No documents are stored for Exit Permit.</p>
                <?php else: ?>
                    <?php foreach ($fileFields as $field => $label): ?>
                        <p class="content-body">
                            <?= e($label) ?>:
                            <?php if ($row[$field] !== null): ?>
                                <a href="<?= e(
                                    media_url($row[$field]),
                                ) ?>" target="_blank" rel="noopener">Download</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="title-container">
        <h3 class="title details-title"><span>Update Status</span></h3>
    </div>
    <?php if (is_admin() && $nextStatuses !== []): ?>
        <form method="post" action="<?= e(
            BASE_URL . "/paspor-dinas/status",
        ) ?>">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="form-input">
                <label for="status">New Status</label>
                <div class="input-group">
                    <select id="status" name="status" required>
                        <?php foreach ($nextStatuses as $status): ?>
                            <option value="<?= e($status) ?>"><?= e(
    ucwords(str_replace("_", " ", $status)),
) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="input-box2" style="margin-top: 2px;">
                <button type="submit" class="btn-submit">Apply</button>
            </div>
        </form>
    <?php elseif (is_admin()): ?>
        <p class="content-body-thin">This submission has reached a final status.</p>
    <?php else: ?>
        <p class="content-body-thin">Only administrators can update the status.</p>
    <?php endif; ?>
</div>

<a href="<?= e(
    BASE_URL . "/paspor-dinas",
) ?>" class="back">Back to Paspor Dinas</a>
<?php page_end(); ?>
