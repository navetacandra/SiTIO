<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/PDLNDocument.php";
require_once __DIR__ . "/../../models/Report.php";

$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("PDLN ID is required.", BASE_URL . "/pdln");
}

$row = (new PDLN())->find($id);

if ($row === false) {
    http_response_code(404);
    fail_page("PDLN not found.", BASE_URL . "/pdln");
}

$participants = (new PDLNParticipant())->all($id);
$documents = (new PDLNDocument())->all($id);
$report = (new Report())->findByPdln($id);
$isDone = $row["status"] === "done";

page_start("PDLN Details");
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
                <p class="content-title">DESTINATION</p>
                <p class="content-title">CREATOR</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e(
                    $row["dest_institution"] .
                        ", " .
                        $row["dest_city"] .
                        ", " .
                        $row["dest_country"],
                ) ?></p>
                <p class="content-body"><?= e($row["creator_name"]) ?>
                    <span class="content-body-thin"><?= e(
                        strtoupper($row["creator_role"]),
                    ) ?></span>
                </p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">ACTIVITY TYPE</p>
                <p class="content-title">NEED PASPOR DINAS</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["activity_type"]) ?></p>
                <p class="content-body"><?= $row["need_paspor_dinas"]
                    ? "Yes"
                    : "No" ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">START DATE</p>
                <p class="content-title">END DATE</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= date_display(
                    $row["start_date"],
                ) ?></p>
                <p class="content-body"><?= date_display(
                    $row["end_date"],
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%">
            <div class="input-cols">
                <p class="content-title">FOLLOW-UP PLAN</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["follow_up_plan"]) ?></p>
            </div>
        </div>
        <div>
            <div class="input-cols">
                <p class="content-title">SP SETNEG</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($row["sp_setneg"] ?? "-") ?></p>
            </div>
        </div>
    </div>
</div>

<?php if (!$isDone): ?>
    <div class="card">
        <div class="title-container">
            <h3 class="title details-title"><span>Update Status</span></h3>
        </div>
        <form method="post" action="<?= e(BASE_URL . "/pdln/status") ?>">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="input-cols">
                <div class="form-input">
                    <label for="status">New Status</label>
                    <div class="input-group">
                        <select id="status" name="status" required>
                            <?php foreach (
                                PDLN::EDITABLE_STATUSES
                                as $status
                            ): ?>
                                <option value="<?= e($status) ?>"<?= $status ===
$row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-input">
                    <label for="sp_setneg">SP SETNEG (on approval)</label>
                    <div class="input-group">
                        <input id="sp_setneg" name="sp_setneg" type="text" value="<?= e(
                            $row["sp_setneg"] ?? "",
                        ) ?>">
                    </div>
                </div>
            </div>
            <div class="input-box2">
                <button type="submit" class="btn-submit">Apply</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="card">
    <h3 class="card-title">Participants</h3>
    <div class="table-container" style="margin-top: 20px;">
        <table>
            <thead><tr><th>Name</th><th>Role</th><th>Position</th></tr></thead>
            <tbody>
                <?php if ($participants === []): ?>
                    <tr><td colspan="3">No participants.</td></tr>
                <?php endif; ?>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?= e($participant["full_name"]) ?></td>
                        <td><?= e($participant["role"]) ?></td>
                        <td><?= e($participant["position"] ?? "-") ?></td>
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
                    <tr><td>No documents uploaded.</td></tr>
                <?php endif; ?>
                <?php foreach ($documents as $document): ?>
                    <tr>
                        <td>
                            <p class="content-title-title"><?= e(
                                $document["document_type_name"],
                            ) ?></p>
                            <a href="<?= e(
                                media_url($document["file_path"]),
                            ) ?>" target="_blank" rel="noopener">Download</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom: 40px;">
    <h3 class="card-title">Report</h3>
    <?php if ($report !== false): ?>
        <div class="card-detail" style="margin-top: 20px;">
            <div class="input-cols">
                <p class="content-title">FOLLOW-UP</p>
                <p class="content-title">RECOMMENDATION</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($report["follow_up"]) ?></p>
                <p class="content-body"><?= e($report["recommendation"]) ?></p>
            </div>
            <div class="input-cols">
                <p class="content-title">COST USAGE</p>
                <p class="content-title">FILE</p>
            </div>
            <div class="input-cols">
                <p class="content-body"><?= e($report["cost_usage"]) ?></p>
                <p class="content-body"><a href="<?= e(
                    media_url($report["file_path"]),
                ) ?>" target="_blank" rel="noopener">Download</a></p>
            </div>
        </div>
    <?php elseif ($row["status"] === "approved"): ?>
        <form method="post" action="<?= e(
            BASE_URL . "/pdln/report",
        ) ?>" enctype="multipart/form-data" style="margin-top: 20px;">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="form-input">
                <label for="follow_up">Follow-up<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="follow_up" name="follow_up" required></textarea></div>
            </div>
            <div class="form-input">
                <label for="recommendation">Impact Recommendation<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="recommendation" name="recommendation" required></textarea></div>
            </div>
            <div class="input-cols">
                <div class="form-input">
                    <label for="cost_usage">Cost Realization<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="cost_usage" name="cost_usage" type="number" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="form-input">
                    <label for="report_file">Report File<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="report_file" name="report_file" type="file" accept="application/pdf" required>
                        <label for="report_file" class="label-file">
                            <div>
                                <p>Add File</p>
                                <small class="input-hint">PDF (max. 10MB)</small>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <div class="input-box2" style="margin-top: 2px;">
                <button type="submit" class="btn-submit">Submit Report</button>
            </div>
        </form>
    <?php else: ?>
        <p class="content-body-thin">Report form is available after the PDLN is approved.</p>
    <?php endif; ?>
</div>

<div class="between">
    <a href="<?= e(
        BASE_URL . "/pdln/edit?id=" . urlencode($id),
    ) ?>" class="back">Edit PDLN</a>
    <a href="<?= e(BASE_URL . "/pdln") ?>" class="back">Back to PDLN</a>
</div>
<?php page_end(); ?>
