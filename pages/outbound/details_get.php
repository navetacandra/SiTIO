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

<<<<<<< HEAD
if (!is_admin()) {
    $currentUser = require_auth();
    if ((string) $row["user_id"] !== (string) $currentUser["user_id"]) {
        abort_http(403);
    }
}

$buildOutboundStepper = static function (array $outbound): array {
    $status = strtolower(trim((string) $outbound["status"]));
    $dateShort = date_display($outbound["start_at"] ?? null);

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
                    "Pengajuan Outbound Anda belum dapat disetujui. Silakan periksa kelengkapan dokumen atau hubungi International Office PNJ.",
                "type" => "error",
            ],
        ];
    }

    if ($status === "approved") {
        $msg =
            $outbound["final_letter"] !== null
                ? "Pengajuan Outbound Anda telah disetujui. Silakan unduh surat resmi pada bagian Final Letter di atas untuk keperluan keberangkatan."
                : "Pengajuan Outbound Anda telah disetujui. Silakan pantau halaman ini untuk mengunduh surat resmi.";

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
                    "Dokumen pengajuan Outbound Anda sedang dalam proses verifikasi oleh tim International Office PNJ.",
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
                "Pengajuan Outbound Anda telah diterima dan sedang menunggu proses verifikasi dokumen oleh International Office PNJ.",
            "type" => "default",
        ],
    ];
};

page_start("Details Outbound");
=======
$user = require_auth();

if (!is_admin() && $row["user_id"] !== $user["user_id"]) {
    abort_http(403);
}

page_start("Outbound Request Details");
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
?>
<div class="title-container">
    <h2 class="title">Details Outbound</h2>
    <p class="subtitle">Programs available for outbound applications</p>
</div>

<div class="card3">
    <div class="title-container">
        <div class="details-title" style="align-items: center;">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h3 class="title" style="margin: 0;">Outbound #<?= e(
                    substr($id, 0, 6),
                ) ?></h3>
                <?= status_badge($row["status"]) ?>
            </div>
            <a href="<?= e(
                BASE_URL . "/outbound/generate-doc?id=" . urlencode($id),
            ) ?>" class="btn-outline-green">Download Surat (PDF)</a>
        </div>
    </div>

    <div class="card-detail">
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">CREATOR</p>
                <p class="content-title">START DATE</p>
                <p class="content-title">GO AS</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;">
                    <?= e($row["full_name"]) ?>
                    <span class="content-body-thin"><?= e(
                        strtoupper((string) ($row["user_role"] ?? "")),
                    ) ?></span>
                </p>
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $row["start_at"] ?? null,
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    ucfirst($row["go_as"]),
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">ACADEMIC YEAR / SEMESTER</p>
                <p class="content-title">END DATE</p>
                <p class="content-title">LETTER TYPE</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["academic_year"] . " / " . $row["semester"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $row["end_at"] ?? null,
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    ucwords(str_replace("_", " ", $row["letter_type"])),
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">PROGRAM</p>
                <p class="content-title">DESTINATION INSTITUTION</p>
                <p class="content-title">LETTER OF ACCEPTANCE</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["program_name"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["dest_institution"] ?? "-",
                ) ?></p>
                <p class="content-body" style="font-weight: 500;">
                    <a class="content-file" href="<?= e(
                        media_url($row["loa_file"]),
                    ) ?>" target="_blank" rel="noopener">
                        <?= file_icon_svg() ?>
                        <span>Acceptance-Letter.pdf</span>
                    </a>
                </p>
            </div>
        </div>
        <div>
            <div class="input-cols">
                <p class="content-title">DESTINATION COUNTRY</p>
                <p class="content-title">STATUS</p>
                <p class="content-title">FINAL LETTER</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["dest_country"] ?? "-",
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    ucfirst($row["status"]),
                ) ?></p>
                <p class="content-body" style="font-weight: 500;">
                    <?php if ($row["final_letter"] !== null): ?>
                        <a class="content-file" href="<?= e(
                            media_url($row["final_letter"]),
                        ) ?>" target="_blank" rel="noopener">
                            <?= file_icon_svg() ?>
                            <span>Final-Letter.pdf</span>
                        </a>
                    <?php else: ?>
                        <span style="font-weight: 400; opacity: 0.4;">Not uploaded</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <?php if (!is_admin()): ?>
        <div style="margin-top: 32px;">
            <?php
            $stepper = $buildOutboundStepper($row);
            $stepperSteps = $stepper["steps"];
            $stepperNote = $stepper["note"];
            require __DIR__ . "/../_layouts/components/progress_stepper.php";
            ?>
        </div>
    <?php else: ?>
        <form id="outbound-status-form" method="post" action="<?= e(
            BASE_URL . "/outbound/status",
        ) ?>" enctype="multipart/form-data" style="margin-top: 30px;">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="input-cols2">
                <div class="card">
                    <div class="title-container">
                        <h3 class="title">Update Status</h3>
                    </div>
                    <p class="label">New Status</p>
                    <div class="status-row">
                        <select id="status" name="status" class="dropbtn" style="width: 100%;" required>
                            <?php foreach (
                                OutboundRequest::STATUSES
                                as $status
                            ): ?>
                                <option value="<?= e($status) ?>"<?= $status ===
$row["status"]
    ? " selected"
    : "" ?>><?= e(ucfirst($status)) ?><?= $status === $row["status"]
    ? " (current)"
    : "" ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="card">
                    <div class="title-container">
                        <h3 class="title">Upload Letter</h3>
                    </div>
                    <p class="label">Final Letter (required on approval)</p>
                    <div class="status-row">
                        <div class="dropbtn" style="width: 100%;">
                            <span id="outbound-letter-label">Upload PDF</span>
                            <input id="final_letter" name="final_letter" type="file" accept="application/pdf">
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <script>
            document.getElementById('final_letter')?.addEventListener('change', (e) => {
                const label = document.getElementById('outbound-letter-label');
                if (label) {
                    label.textContent = e.target.files && e.target.files.length > 0
                        ? e.target.files[0].name
                        : 'Upload PDF';
                }
            });
        </script>
    <?php endif; ?>
</div>

<div class="input-box3">
    <?php if (is_admin()): ?>
        <button type="submit" form="outbound-status-form" class="btn-submit">Submit</button>
    <?php endif; ?>
    <a href="<?= e(BASE_URL . "/outbound") ?>" class="back">Back to Outbound</a>
</div>
<?php page_end(); ?>
