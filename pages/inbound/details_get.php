<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../inbound_pdf_generator.php";
require_once __DIR__ . "/../../models/InboundRequest.php";
require_once __DIR__ . "/../../models/Program.php";

$currentUser = auth_user();
$id = trim((string) ($_GET["id"] ?? ""));

if ($id === "") {
    fail_page("Inbound request ID is required.", BASE_URL . "/inbound");
}

$row = (new InboundRequest())->find($id);

if ($row === false) {
    abort_http(404);
}

if ($currentUser === null) {
    start_session();
    $guestEmail = trim((string) ($_SESSION["guest_lookup_email"] ?? ""));
    $guestAllowed =
        guest_has_id("guest_inbound_ids", $id) ||
        ($guestEmail !== "" &&
            strcasecmp((string) $row["email"], $guestEmail) === 0);
    if (!$guestAllowed) {
        redirect("/login?auth=required");
    }
} elseif (
    !is_admin() &&
    strtolower((string) $row["email"]) !==
        strtolower((string) $currentUser["email"])
) {
    abort_http(403);
}

$program = (new Program())->find((string) $row["program_id"]) ?: [];
$duration = inbound_format_duration(
    (string) ($program["start_at"] ?? ""),
    (string) ($program["end_at"] ?? ""),
);

$buildInboundStepper = static function (array $inbound, array $prog): array {
    $status = strtolower(trim((string) $inbound["status"]));
    $dateShort = date_display($prog["start_at"] ?? null);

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
                    "Pengajuan Inbound Anda belum dapat disetujui. Silakan periksa kelengkapan dokumen atau hubungi International Office PNJ.",
                "type" => "error",
            ],
        ];
    }

    if ($status === "approved") {
        $msg =
            $inbound["final_letter"] !== null
                ? "Pengajuan Inbound Anda telah disetujui. Silakan unduh surat resmi pada bagian Final Letter di atas."
                : "Pengajuan Inbound Anda telah disetujui. Silakan pantau halaman ini untuk mengunduh surat resmi.";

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
                    "Dokumen pengajuan Inbound Anda sedang dalam proses verifikasi oleh tim International Office PNJ.",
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
                "Pengajuan Inbound Anda telah diterima dan sedang menunggu proses verifikasi dokumen oleh International Office PNJ.",
            "type" => "default",
        ],
    ];
};

page_start("Details Inbound");
?>
<div class="title-container">
    <h2 class="title">Details Inbound</h2>
    <p class="subtitle">Programs available for inbound applications</p>
</div>

<div class="card3">
    <div class="title-container">
        <div class="details-title" style="align-items: center;">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h3 class="title" style="margin: 0;">Inbound #<?= e(
                    substr($id, 0, 6),
                ) ?></h3>
                <?= status_badge($row["status"]) ?>
            </div>
            <a href="<?= e(
                BASE_URL . "/inbound/generate-doc?id=" . urlencode($id),
            ) ?>" class="btn-outline-green">Download Surat (PDF)</a>
        </div>
    </div>

    <div class="card-detail">
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">CREATOR</p>
                <p class="content-title">LETTER OF ACCEPTANCE</p>
                <p class="content-title">PASSPORT FILE</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["name"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;">
                    <a class="content-file" href="<?= e(
                        media_url($row["loa_file"]),
                    ) ?>" target="_blank" rel="noopener">
                        <?= file_icon_svg() ?>
                        <span>Acceptance-Letter.pdf</span>
                    </a>
                </p>
                <p class="content-body" style="font-weight: 500;">
                    <a class="content-file" href="<?= e(
                        media_url($row["paspor_file"]),
                    ) ?>" target="_blank" rel="noopener">
                        <?= file_icon_svg() ?>
                        <span>Passport.pdf</span>
                    </a>
                </p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">BIRTHDATE</p>
                <p class="content-title">PASSPORT NUMBER</p>
                <p class="content-title">PASSPORT EXPIRY</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $row["birth_date"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["paspor_num"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $row["paspor_exp"],
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">BIRTH LOCATION</p>
                <p class="content-title">GENDER</p>
                <p class="content-title">NATIONALITY</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["birth_location"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["gender"] ?? "-",
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["nationality"] ?? "-",
                ) ?></p>
            </div>
        </div>
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">EMAIL</p>
                <p class="content-title" style="grid-column: span 2;">FINAL LETTER</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["email"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500; grid-column: span 2;">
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
        <div>
            <div class="input-cols">
                <p class="content-title">RESIDENTIAL ADDRESS</p>
                <p class="content-title" style="grid-column: span 2;">DESTINATION ADDRESS</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["residential_address"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500; grid-column: span 2;"><?= e(
                    $row["dest_address"],
                ) ?></p>
            </div>
        </div>
    </div>

    <div class="card-detail" style="margin-top: 20px;">
        <div style="padding-bottom: 1.5%;">
            <div class="input-cols">
                <p class="content-title">LETTER TYPE</p>
                <p class="content-title">INBOUND PROGRAM</p>
                <p class="content-title">STUDY PROGRAM</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= e(
                    ucfirst($row["letter_type"]),
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $row["program_name"],
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $program["study_program_name"] ?? "-",
                ) ?></p>
            </div>
        </div>
        <div>
            <div class="input-cols">
                <p class="content-title">START DATE</p>
                <p class="content-title">END DATE</p>
                <p class="content-title">DURATION</p>
            </div>
            <div class="input-cols">
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $program["start_at"] ?? null,
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= date_display(
                    $program["end_at"] ?? null,
                ) ?></p>
                <p class="content-body" style="font-weight: 500;"><?= e(
                    $duration,
                ) ?></p>
            </div>
        </div>
    </div>

    <?php if (!is_admin()): ?>
        <div style="margin-top: 32px;">
            <?php
            $stepper = $buildInboundStepper($row, $program);
            $stepperSteps = $stepper["steps"];
            $stepperNote = $stepper["note"];
            require __DIR__ . "/../_layouts/components/progress_stepper.php";
            ?>
        </div>
    <?php else: ?>
        <form id="inbound-status-form" method="post" action="<?= e(
            BASE_URL . "/inbound/status",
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
                                InboundRequest::STATUSES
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
                            <span id="inbound-letter-label">Upload PDF</span>
                            <input id="final_letter" name="final_letter" type="file" accept="application/pdf">
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <script>
            document.getElementById('final_letter')?.addEventListener('change', (e) => {
                const label = document.getElementById('inbound-letter-label');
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
        <button type="submit" form="inbound-status-form" class="btn-submit">Submit</button>
    <?php endif; ?>
    <a href="<?= e(BASE_URL . "/inbound") ?>" class="back">Back to Inbound</a>
</div>
<?php page_end(); ?>
