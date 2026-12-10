<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/PDLNDocument.php";

$currentUser = require_auth();
$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

$model = new PDLN();
$row = $model->find($id);

if ($row === false) {
    abort_http(404);
}

<<<<<<< HEAD
if (
    !is_admin() &&
    !$model->hasAccess($id, (string) $currentUser["user_id"])
) {
=======
$user = require_auth();

if (!is_admin() && !(new PDLN())->isInvolved($id, $user["user_id"])) {
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
    abort_http(403);
}

$participants = (new PDLNParticipant())->all($id);
$documents = (new PDLNDocument())->all($id);

page_start("Edit PDLN");
?>
<div class="title-container">
    <h2 class="title">Edit PDLN</h2>
    <p class="subtitle">Participants cannot be changed after the first submission.</p>
</div>

<form method="post" action="<?= e(BASE_URL . "/pdln/edit") ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="card">
        <div class="title-container"><h3 class="title">Activity</h3></div>
        <div class="form-input">
            <label for="activity_name">Activity Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input type="text" id="activity_name" name="activity_name" placeholder="Name of activity" value="<?= old(
                    "activity_name",
                    $row["activity_name"],
                ) ?>" required>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="activity_type">Activity Type<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="activity_type" name="activity_type" placeholder="Type of activity (e.g. International Conference)" value="<?= old(
                        "activity_type",
                        $row["activity_type"],
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_country">Destination Country<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_country" name="dest_country" placeholder="Country where activities take place" value="<?= old(
                        "dest_country",
                        $row["dest_country"],
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="dest_city">Destination City<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_city" name="dest_city" placeholder="City where activities take place" value="<?= old(
                        "dest_city",
                        $row["dest_city"],
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_institution">Destination Institution<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_institution" name="dest_institution" placeholder="Institution where activities take place or which invites" value="<?= old(
                        "dest_institution",
                        $row["dest_institution"],
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="start_date">Start Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="start_date" name="start_date" value="<?= old(
                        "start_date",
                        $row["start_date"],
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="end_date">End Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="end_date" name="end_date" value="<?= old(
                        "end_date",
                        $row["end_date"],
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="form-input">
            <label for="follow_up_plan">Follow Up Plan<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea id="follow_up_plan" name="follow_up_plan" placeholder="Follow up plan after this activity" required><?= old(
                    "follow_up_plan",
                    $row["follow_up_plan"],
                ) ?></textarea>
            </div>
        </div>
        <?php if (is_admin()): ?>
            <div class="form-input">
                <label for="need_paspor_dinas" class="form-checkbox">
                    <input id="need_paspor_dinas" name="need_paspor_dinas" type="checkbox" value="1"<?= (bool) $row[
                        "need_paspor_dinas"
                    ]
                        ? " checked"
                        : "" ?>>
                    <span>Need Paspor Dinas</span>
                </label>
            </div>
        <?php else: ?>
            <div class="form-input">
                <label for="need_paspor_dinas_ro">Need Paspor Dinas</label>
                <div class="input-group">
                    <input id="need_paspor_dinas_ro" type="text" value="<?= $row[
                        "need_paspor_dinas"
                    ]
                        ? "Yes"
                        : "No" ?>" readonly>
                </div>
                <small class="input-hint">Only administrators can change this.</small>
            </div>
        <?php endif; ?>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update PDLN</button>
        <a href="<?= e(
            BASE_URL . "/pdln/details?id=" . urlencode($id),
        ) ?>" class="back">Cancel</a>
    </div>
</form>

<div class="card">
    <h3 class="card-title">Participants</h3>
    <div class="table-container" style="margin-top: 20px;">
        <table>
            <thead><tr><th>Name</th><th>Role</th><th>Position</th><th>Passport</th></tr></thead>
            <tbody>
                <?php if ($participants === []): ?>
                    <tr><td colspan="4">No participants.</td></tr>
                <?php endif; ?>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?= e($participant["full_name"]) ?></td>
                        <td><?= e(ucfirst((string) $participant["role"])) ?></td>
                        <td><?= e($participant["position"] ?? "-") ?></td>
                        <td><?= e($participant["paspor_num"] ?? "-") ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Documents</h3>
    <div class="table-container" style="margin-top: 20px;">
        <table>
            <tbody>
                <?php if ($documents === []): ?>
                    <tr><td><p class="content-body-thin">No documents uploaded.</p></td></tr>
                <?php endif; ?>
                <?php foreach ($documents as $document): ?>
                    <tr>
                        <td>
                            <p class="content-title-title"><?= e(
                                $document["document_type_name"],
                            ) ?></p>
                            <a class="content-file" href="<?= e(
                                media_url($document["file_path"]),
                            ) ?>" target="_blank" rel="noopener">
                                <?= file_icon_svg() ?>
                                <span>Download</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php page_end(); ?>
