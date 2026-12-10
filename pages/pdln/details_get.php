<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../mail.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";
require_once __DIR__ . "/../../models/PDLNDocument.php";
require_once __DIR__ . "/../../models/DocumentType.php";
require_once __DIR__ . "/../../models/Report.php";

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
$documentTypes = (new DocumentType())->all();
$uploadedByType = [];
foreach ($documents as $doc) {
    $uploadedByType[$doc["document_type_id"]] = $doc;
}
$report = (new Report())->findByPdln($id);
$nextStatuses = PDLN::TRANSITIONS[$row["status"]] ?? [];

$buildPdlnStepper = static function (array $pdln): array {
    $status = strtolower(trim((string) $pdln["status"]));
    $dateShort = date_display($pdln["start_date"] ?? null);
    $spSetneg = trim((string) ($pdln["sp_setneg"] ?? ""));

    if ($status === "rejected") {
        return [
            "steps" => [
                [
                    "title" => "Baru Diajukan",
                    "date" => $dateShort,
                    "status" => "completed",
                ],
                [
                    "title" => "Verifikasi Dokumen",
                    "date" => "-",
                    "status" => "completed",
                ],
                [
                    "title" => "Ditolak",
                    "date" => "-",
                    "status" => "error",
                ],
                [
                    "title" => "Selesai",
                    "date" => "-",
                    "status" => "pending",
                ],
            ],
            "note" => [
                "title" => "Alasan Penolakan:",
                "message" =>
                    "Pengajuan PDLN Anda belum dapat disetujui. Silakan periksa detail dokumen atau hubungi International Office PNJ.",
                "type" => "error",
            ],
        ];
    }

    if ($status === "done") {
        $msg =
            $spSetneg !== ""
                ? "Pengajuan PDLN (SP Setneg: {$spSetneg}) dan laporan kegiatan Anda telah selesai diproses."
                : "Pengajuan PDLN dan laporan kegiatan Anda telah selesai diproses.";

        return [
            "steps" => [
                [
                    "title" => "Baru Diajukan",
                    "date" => $dateShort,
                    "status" => "completed",
                ],
                [
                    "title" => "Verifikasi Dokumen",
                    "date" => "-",
                    "status" => "completed",
                ],
                [
                    "title" => "Disetujui",
                    "date" => "-",
                    "status" => "completed",
                ],
                [
                    "title" => "Selesai",
                    "date" => "-",
                    "status" => "completed",
                ],
            ],
            "note" => [
                "title" => "Catatan Admin:",
                "message" => $msg,
                "type" => "default",
            ],
        ];
    }

    if ($status === "approved") {
        $msg =
            $spSetneg !== ""
                ? "Pengajuan Anda telah disetujui (SP Setneg: {$spSetneg}). Silakan unggah laporan kegiatan di bawah setelah kegiatan selesai."
                : "Pengajuan Anda telah disetujui. Silakan unggah laporan kegiatan di bawah setelah kegiatan selesai.";

        return [
            "steps" => [
                [
                    "title" => "Baru Diajukan",
                    "date" => $dateShort,
                    "status" => "completed",
                ],
                [
                    "title" => "Verifikasi Dokumen",
                    "date" => "-",
                    "status" => "completed",
                ],
                [
                    "title" => "Disetujui",
                    "date" => "-",
                    "status" => "completed",
                ],
                [
                    "title" => "Selesai",
                    "date" => "Menunggu laporan",
                    "status" => "active",
                ],
            ],
            "note" => [
                "title" => "Catatan Admin:",
                "message" => $msg,
                "type" => "default",
            ],
        ];
    }

    if ($status === "verification") {
        return [
            "steps" => [
                [
                    "title" => "Baru Diajukan",
                    "date" => $dateShort,
                    "status" => "completed",
                ],
                [
                    "title" => "Verifikasi Dokumen",
                    "date" => "Sedang diproses",
                    "status" => "active",
                ],
                [
                    "title" => "Disetujui",
                    "date" => "-",
                    "status" => "pending",
                ],
                [
                    "title" => "Selesai",
                    "date" => "-",
                    "status" => "pending",
                ],
            ],
            "note" => [
                "title" => "Catatan Admin:",
                "message" =>
                    "Dokumen pengajuan PDLN Anda sedang dalam proses verifikasi oleh tim International Office PNJ.",
                "type" => "default",
            ],
        ];
    }

    return [
        "steps" => [
            [
                "title" => "Baru Diajukan",
                "date" => $dateShort,
                "status" => "completed",
            ],
            [
                "title" => "Verifikasi Dokumen",
                "date" => "-",
                "status" => "pending",
            ],
            [
                "title" => "Disetujui",
                "date" => "-",
                "status" => "pending",
            ],
            [
                "title" => "Selesai",
                "date" => "-",
                "status" => "pending",
            ],
        ],
        "note" => [
            "title" => "Catatan Admin:",
            "message" =>
                "Pengajuan PDLN Anda telah diterima dan sedang menunggu proses verifikasi dokumen oleh International Office PNJ.",
            "type" => "default",
        ],
    ];
};

page_start("PDLN Details");
?>
<?php if (!is_admin()): ?>
    <div class="card3">
        <div class="title-container">
            <div class="details-title" style="align-items: center;">
                <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                    <h3 class="title" style="margin: 0;">PDLN #<?= e(
                        substr($id, 0, 6),
                    ) ?></h3>
                    <?= status_badge($row["status"]) ?>
                </div>
                <div style="display: inline-flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <a href="<?= e(
                        BASE_URL . "/pdln/generate-doc?id=" . urlencode($id),
                    ) ?>" class="btn-outline-green">Download Surat (PDF)</a>
                    <?php if (!$isDone): ?>
                        <a href="<?= e(
                            BASE_URL . "/pdln/edit?id=" . urlencode($id),
                        ) ?>" class="btn-edit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                <path d="m15 5 4 4"></path>
                            </svg>
                            Edit PDLN
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card-detail">
            <div style="padding-bottom: 1.5%;">
                <div class="input-cols">
                    <p class="content-title">CREATOR</p>
                    <p class="content-title">DESTINATION INSTITUTION</p>
                    <p class="content-title">NEED PASPOR DINAS</p>
                </div>
                <div class="input-cols">
                    <p class="content-body" style="font-weight: 500;">
                        <?= e($row["creator_name"]) ?>
                        <span class="content-body-thin"><?= e(
                            strtoupper($row["creator_role"]),
                        ) ?></span>
                    </p>
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["dest_institution"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500;"><?= $row[
                        "need_paspor_dinas"
                    ]
                        ? "Yes"
                        : "No" ?></p>
                </div>
            </div>
            <div style="padding-bottom: 1.5%;">
                <div class="input-cols">
                    <p class="content-title">ACTIVITY NAME</p>
                    <p class="content-title">DESTINATION CITY</p>
                    <p class="content-title">SP SETNEG</p>
                </div>
                <div class="input-cols">
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["activity_name"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["dest_city"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["sp_setneg"] ?? "-",
                    ) ?></p>
                </div>
            </div>
            <div style="padding-bottom: 1.5%;">
                <div class="input-cols">
                    <p class="content-title">ACTIVITY TYPE</p>
                    <p class="content-title">START DATE</p>
                    <p class="content-title">END DATE</p>
                </div>
                <div class="input-cols">
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["activity_type"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500;"><?= date_display(
                        $row["start_date"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500;"><?= date_display(
                        $row["end_date"],
                    ) ?></p>
                </div>
            </div>
            <div>
                <div class="input-cols">
                    <p class="content-title">DESTINATION COUNTRY</p>
                    <p class="content-title" style="grid-column: span 2;">FOLLOW-UP PLAN</p>
                </div>
                <div class="input-cols">
                    <p class="content-body" style="font-weight: 500;"><?= e(
                        $row["dest_country"],
                    ) ?></p>
                    <p class="content-body" style="font-weight: 500; grid-column: span 2;"><?= e(
                        $row["follow_up_plan"],
                    ) ?></p>
                </div>
            </div>
        </div>

        <div class="input-cols2" style="margin-top: 24px; align-items: start;">
            <div class="card-detail" style="width: 100%; box-sizing: border-box; padding: 22px 26px;">
                <div class="content-title" style="margin-bottom: 10px;">PARTICIPANTS</div>
                <?php if ($participants === []): ?>
                    <p class="content-body-thin" style="opacity: 0.5;">No participants.</p>
                <?php else: ?>
                    <?php foreach ($participants as $pIdx => $participant): ?>
                        <?php
                        $pStatus = (string) ($participant["status"] ?? "accepted");
                        $isCreatorRow =
                            (string) $participant["user_id"] ===
                            (string) $row["created_by"];
                        $pBadgeClass = $isCreatorRow || $pStatus === "accepted"
                            ? "approved"
                            : ($pStatus === "declined"
                                ? "rejected"
                                : "revision");
                        $pBadgeLabel = $isCreatorRow
                            ? "Creator"
                            : ($pStatus === "accepted"
                                ? "Accepted"
                                : ($pStatus === "declined"
                                    ? "Declined"
                                    : "Waiting ACC"));
                        ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 8px 0;<?= $pIdx > 0
                            ? " border-top: 1px solid var(--light-gray);"
                            : "" ?>">
                            <div style="min-width: 0;">
                                <div class="content-body" style="font-weight: 600; padding-top: 0;"><?= e(
                                    $participant["full_name"],
                                ) ?></div>
                                <div class="content-body-thin" style="font-size: 0.78rem; padding-top: 2px;"><?= e(
                                    strtoupper((string) $participant["role"]) .
                                        " - " .
                                        ($participant["email"] ?? "-"),
                                ) ?></div>
                            </div>
                            <div style="display: inline-flex; align-items: center; gap: 8px; flex-shrink: 0;">
                                <span class="badge <?= e($pBadgeClass) ?>"><?= e(
    $pBadgeLabel,
) ?></span>
                                <?php if (
                                    $pStatus === "pending" &&
                                    !empty($participant["invite_token"]) &&
                                    (string) $currentUser["user_id"] ===
                                        (string) $row["created_by"]
                                ): ?>
                                    <button type="button" class="btn-detail" style="padding: 5px 10px; font-size: 0.75rem;" onclick="navigator.clipboard?.writeText(<?= e(
                                        json_encode(
                                            sitio_app_url(
                                                "pdln/invite?token=" .
                                                    urlencode(
                                                        (string) $participant[
                                                            "invite_token"
                                                        ],
                                                    ),
                                            ),
                                        ),
                                    ) ?>); this.textContent='Copied';">Copy Link</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="card-detail" style="width: 100%; box-sizing: border-box; padding: 22px 26px;">
                <div class="content-title" style="margin-bottom: 10px;">DOCUMENTS</div>
                <?php if ($documentTypes === []): ?>
                    <p class="content-body-thin" style="opacity: 0.5;">No documents defined.</p>
                <?php else: ?>
                    <div class="input-cols2" style="gap: 14px 20px;">
                        <?php foreach ($documentTypes as $docType): ?>
                            <?php $uploaded =
                                $uploadedByType[$docType["document_type_id"]] ??
                                null; ?>
                            <div style="min-width: 0;">
                                <div class="content-title" style="font-size: 12.5px;"><?= e(
                                    strtoupper($docType["document_type_name"]),
                                ) ?></div>
                                <?php if ($uploaded !== null): ?>
                                    <a class="content-file" style="font-size: 13px; word-break: break-word;" href="<?= e(
                                        media_url($uploaded["file_path"]),
                                    ) ?>" target="_blank" rel="noopener">
                                        <?= file_icon_svg() ?>
                                        <span><?= e(
                                            $docType["document_type_name"] . ".pdf",
                                        ) ?></span>
                                    </a>
                                <?php else: ?>
                                    <p class="content-body-thin" style="font-size: 13px; opacity: 0.4;">Not uploaded</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-top: 36px;">
            <?php
            $stepper = $buildPdlnStepper($row);
            $stepperSteps = $stepper["steps"];
            $stepperNote = $stepper["note"];
            require __DIR__ . "/../_layouts/components/progress_stepper.php";
            ?>
        </div>
    </div>

    <?php if ($report !== false || $row["status"] === "approved"): ?>
        <div class="card" style="margin-top: 24px; margin-bottom: 40px;">
            <div class="title-container" style="margin-bottom: 0.5rem;">
                <h3 class="title">Report</h3>
            </div>
            <?php if ($report !== false): ?>
                <div class="card-detail" style="margin-top: 12px;">
                    <div style="padding-bottom: 1.5%">
                        <div class="input-cols">
                            <p class="content-title">FOLLOW-UP</p>
                            <p class="content-title">RECOMMENDATION</p>
                        </div>
                        <div class="input-cols">
                            <p class="content-body"><?= e(
                                $report["follow_up"],
                            ) ?></p>
                            <p class="content-body"><?= e(
                                $report["recommendation"],
                            ) ?></p>
                        </div>
                    </div>
                    <div>
                        <div class="input-cols">
                            <p class="content-title">COST REALIZATION</p>
                            <p class="content-title">REPORT FILE</p>
                        </div>
                        <div class="input-cols">
                            <p class="content-body"><?= e(
                                $report["cost_usage"],
                            ) ?></p>
                            <p class="content-body">
                                <a class="content-file" href="<?= e(
                                    media_url($report["file_path"]),
                                ) ?>" target="_blank" rel="noopener">
                                    <?= file_icon_svg() ?>
                                    <span>Download</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <form method="post" action="<?= e(
                    BASE_URL . "/pdln/report",
                ) ?>" enctype="multipart/form-data" style="margin-top: 12px;">
                    <input type="hidden" name="id" value="<?= e($id) ?>">
                    <div class="form-input">
                        <label for="follow_up">Follow-up<small class="required-mark">*</small></label>
                        <div class="input-group"><textarea id="follow_up" name="follow_up" placeholder="Follow-up after activity" required></textarea></div>
                    </div>
                    <div class="form-input">
                        <label for="recommendation">Impact Recommendation<small class="required-mark">*</small></label>
                        <div class="input-group"><textarea id="recommendation" name="recommendation" placeholder="Impact and recommendations" required></textarea></div>
                    </div>
                    <div class="input-cols">
                        <div class="form-input">
                            <label for="cost_usage">Cost Realization<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input id="cost_usage" name="cost_usage" type="number" step="0.01" min="0" placeholder="0" required>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="report_file">Report File<small class="required-mark">*</small></label>
                            <div class="input-group">
                                <input id="report_file" name="report_file" type="file" accept="application/pdf" required>
                                <label for="report_file" style="cursor: pointer; display: inline-flex; align-items: center; opacity: 1;">
                                    <span class="choosefile">Choose File</span>
                                    <span id="report-file-name" class="content-title" style="margin-left: 10px">No File Chosen</span>
                                </label>
                                <small class="input-hint">PDF (max. 10MB)</small>
                            </div>
                        </div>
                    </div>
                    <div class="input-box2" style="margin-top: 2px;">
                        <button type="submit" class="btn-submit">Submit</button>
                    </div>
                </form>
                <script>
                    document.getElementById('report_file')?.addEventListener('change', (e) => {
                        const nameEl = document.getElementById('report-file-name');
                        if (nameEl) {
                            nameEl.textContent = e.target.files && e.target.files.length > 0
                                ? e.target.files[0].name
                                : 'No File Chosen';
                        }
                    });
                </script>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="back-row">
        <a href="<?= e(BASE_URL . "/pdln") ?>" class="back">Back to PDLN</a>
    </div>
<?php else: ?>
<div class="card" style="padding: 1.5rem 2rem;">
    <div class="title-container">
        <h3 class="title details-title">
            <span><?= e($row["activity_name"]) ?></span>
            <?= status_badge($row["status"]) ?>
        </h3>
        <p class="subtitle2">ID : #<?= e(substr($id, 0, 6)) ?></p>
    </div>
    <div style="padding-bottom: 1%">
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
    <div style="padding-bottom: 1%">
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
    <div style="padding-bottom: 1%">
        <div class="input-cols">
            <p class="content-title">START DATE</p>
            <p class="content-title">END DATE</p>
        </div>
        <div class="input-cols">
            <p class="content-body"><?= date_display($row["start_date"]) ?></p>
            <p class="content-body"><?= date_display($row["end_date"]) ?></p>
        </div>
    </div>
    <div style="padding-bottom: 1%">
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

<?php if ($nextStatuses !== [] && is_admin()): ?>
    <div class="card">
        <div class="title-container">
            <h3 class="title details-title"><span>Update Status</span></h3>
        </div>
        <form method="post" action="<?= e(BASE_URL . "/pdln/status") ?>">
            <input type="hidden" name="id" value="<?= e($id) ?>">
<<<<<<< HEAD
            <div class="input-flex-cols">
                <div class="label">New Status</div>
                <div class="label">SP SETNEG (on approval)</div>
                <div class="label"></div>
                <div>
                    <select id="status" name="status" class="dropbtn" required>
                        <?php foreach (PDLN::EDITABLE_STATUSES as $status): ?>
                            <option value="<?= e($status) ?>"<?= $status ===
=======
            <div class="input-cols">
                <div class="form-input">
                    <label for="status">New Status</label>
                    <div class="input-group">
                        <select id="status" name="status" required>
                            <?php foreach ($nextStatuses as $status): ?>
                                <option value="<?= e($status) ?>"<?= $status ===
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
$row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?><?= $status === $row["status"]
    ? " (current)"
    : "" ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-box2">
                    <div class="form-input">
                        <div class="input-group">
                            <input id="SP_SETNEG" name="sp_setneg" type="text" placeholder="SP SETNEG number" value="<?= e(
                                $row["sp_setneg"] ?? "",
                            ) ?>">
                        </div>
                    </div>
                </div>
                <div class="input-box2" style="margin-top: 0;">
                    <button type="submit" class="btn-submit2">Apply</button>
                </div>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="card">
    <h3 class="card-title">Participants</h3>
    <div class="table-container" style="margin-top: 20px;">
        <table>
            <thead><tr><th>Name</th><th>Role</th><th>Position</th><th>Passport</th><th>Status</th></tr></thead>
            <tbody>
                <?php if ($participants === []): ?>
                    <tr><td colspan="5">No participants.</td></tr>
                <?php endif; ?>
                <?php foreach ($participants as $participant): ?>
                    <?php
                    $pStatus = (string) ($participant["status"] ?? "accepted");
                    $isCreatorRow =
                        (string) $participant["user_id"] ===
                        (string) $row["created_by"];
                    $pBadgeClass = $isCreatorRow || $pStatus === "accepted"
                        ? "approved"
                        : ($pStatus === "declined"
                            ? "rejected"
                            : "revision");
                    $pBadgeLabel = $isCreatorRow
                        ? "Creator"
                        : ($pStatus === "accepted"
                            ? "Accepted"
                            : ($pStatus === "declined"
                                ? "Declined"
                                : "Waiting ACC"));
                    ?>
                    <tr>
                        <td><?= e($participant["full_name"]) ?></td>
                        <td><?= e(ucfirst((string) $participant["role"])) ?></td>
                        <td><?= e($participant["position"] ?? "-") ?></td>
                        <td><?= e($participant["paspor_num"] ?? "-") ?></td>
                        <td>
                            <span class="badge <?= e($pBadgeClass) ?>"><?= e(
    $pBadgeLabel,
) ?></span>
                            <?php if (
                                $pStatus === "pending" &&
                                !empty($participant["invite_token"])
                            ): ?>
                                <button type="button" class="btn-detail" style="margin-left: 6px; padding: 4px 8px; font-size: 0.72rem;" onclick="navigator.clipboard?.writeText(<?= e(
                                    json_encode(
                                        sitio_app_url(
                                            "pdln/invite?token=" .
                                                urlencode(
                                                    (string) $participant[
                                                        "invite_token"
                                                    ],
                                                ),
                                        ),
                                    ),
                                ) ?>); this.textContent='Copied';">Copy Link</button>
                            <?php endif; ?>
                        </td>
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
                <?php if ($documentTypes === [] && $documents === []): ?>
                    <tr><td><p class="content-body-thin">No documents defined.</p></td></tr>
                <?php else: ?>
                    <?php foreach ($documentTypes as $docType): ?>
                        <?php $uploaded =
                            $uploadedByType[$docType["document_type_id"]] ??
                            null; ?>
                        <tr>
                            <td>
                                <p class="content-title-title">
                                    <?= e($docType["document_type_name"]) ?>
                                    <?php if ($docType["is_required"]): ?>
                                        <span class="badge mandatory" style="margin-left: 12px;">Mandatory</span>
                                    <?php endif; ?>
                                </p>
                                <p class="content-title">Max 2048 KB</p>
                                <?php if ($uploaded !== null): ?>
                                    <a class="content-file" href="<?= e(
                                        media_url($uploaded["file_path"]),
                                    ) ?>" target="_blank" rel="noopener">
                                        <?= file_icon_svg() ?>
                                        <span>Download</span>
                                    </a>
                                <?php else: ?>
                                    <p class="content-body-thin" style="opacity: 0.4">Not uploaded</p>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom: 40px;">
    <div class="title-container" style="margin-bottom: 0.5rem;">
        <h3 class="title">Report</h3>
    </div>
    <?php if ($report !== false): ?>
        <div class="card-detail" style="margin-top: 12px;">
            <div style="padding-bottom: 1.5%">
                <div class="input-cols">
                    <p class="content-title">FOLLOW-UP</p>
                    <p class="content-title">RECOMMENDATION</p>
                </div>
                <div class="input-cols">
                    <p class="content-body"><?= e($report["follow_up"]) ?></p>
                    <p class="content-body"><?= e(
                        $report["recommendation"],
                    ) ?></p>
                </div>
            </div>
            <div>
                <div class="input-cols">
                    <p class="content-title">COST REALIZATION</p>
                    <p class="content-title">REPORT FILE</p>
                </div>
                <div class="input-cols">
                    <p class="content-body"><?= e($report["cost_usage"]) ?></p>
                    <p class="content-body">
                        <a class="content-file" href="<?= e(
                            media_url($report["file_path"]),
                        ) ?>" target="_blank" rel="noopener">
                            <?= file_icon_svg() ?>
                            <span>Download</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    <?php elseif ($row["status"] === "approved"): ?>
        <form method="post" action="<?= e(
            BASE_URL . "/pdln/report",
        ) ?>" enctype="multipart/form-data" style="margin-top: 12px;">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="form-input">
                <label for="follow_up">Follow-up<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="follow_up" name="follow_up" placeholder="Follow-up after activity" required></textarea></div>
            </div>
            <div class="form-input">
                <label for="recommendation">Impact Recommendation<small class="required-mark">*</small></label>
                <div class="input-group"><textarea id="recommendation" name="recommendation" placeholder="Impact and recommendations" required></textarea></div>
            </div>
            <div class="input-cols">
                <div class="form-input">
                    <label for="cost_usage">Cost Realization<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="cost_usage" name="cost_usage" type="number" step="0.01" min="0" placeholder="0" required>
                    </div>
                </div>
                <div class="form-input">
                    <label for="report_file">Report File<small class="required-mark">*</small></label>
                    <div class="input-group">
                        <input id="report_file" name="report_file" type="file" accept="application/pdf" required>
                        <label for="report_file" style="cursor: pointer; display: inline-flex; align-items: center; opacity: 1;">
                            <span class="choosefile">Choose File</span>
                            <span id="report-file-name" class="content-title" style="margin-left: 10px">No File Chosen</span>
                        </label>
                        <small class="input-hint">PDF (max. 10MB)</small>
                    </div>
                </div>
            </div>
            <div class="input-box2" style="margin-top: 2px;">
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
        <script>
            document.getElementById('report_file')?.addEventListener('change', (e) => {
                const nameEl = document.getElementById('report-file-name');
                if (nameEl) {
                    nameEl.textContent = e.target.files && e.target.files.length > 0
                        ? e.target.files[0].name
                        : 'No File Chosen';
                }
            });
        </script>
    <?php else: ?>
        <p class="content-body-thin">Report form is available after the PDLN is approved.</p>
    <?php endif; ?>
</div>

<div class="between">
    <div style="display: inline-flex; align-items: center; gap: 1rem;">
        <a href="<?= e(
            BASE_URL . "/pdln/generate-doc?id=" . urlencode($id),
        ) ?>" class="btn-outline-green">Download Surat (PDF)</a>
        <a href="<?= e(
            BASE_URL . "/pdln/edit?id=" . urlencode($id),
        ) ?>" class="back">Edit PDLN</a>
    </div>
    <a href="<?= e(BASE_URL . "/pdln") ?>" class="back">Back to PDLN</a>
</div>
<?php endif; ?>
<?php page_end(); ?>
