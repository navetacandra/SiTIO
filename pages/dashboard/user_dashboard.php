<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";

$currentUser = auth_user();
$userId = $currentUser !== null ? (string) $currentUser["user_id"] : "";
$userEmail = $currentUser !== null ? (string) $currentUser["email"] : "";

$formatDateId = static function (?string $value, bool $short = false): string {
    if ($value === null || $value === "") {
        return "-";
    }

    $time = strtotime($value);
    if ($time === false) {
        return $value;
    }

    $months = $short
        ? [
            1 => "Jan",
            "Feb",
            "Mar",
            "Apr",
            "Mei",
            "Jun",
            "Jul",
            "Agu",
            "Sep",
            "Okt",
            "Nov",
            "Des",
        ]
        : [
            1 => "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember",
        ];

    $day = date("d", $time);
    $month = $months[(int) date("n", $time)] ?? date("M", $time);
    $yearNum = date("Y", $time);

    return "{$day} {$month} {$yearNum}";
};

$buildStepper = static function (
    string $type,
    string $status,
    string $dateShort,
    ?string $meta = null,
): array {
    $status = strtolower(trim($status));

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
                    "Pengajuan Anda belum dapat disetujui. Silakan periksa detail dokumen atau hubungi International Office PNJ.",
                "type" => "error",
            ],
        ];
    }

    if ($status === "revision") {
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
                    "title" => "Revisi",
                    "date" => "-",
                    "status" => "warning",
                ],
                [
                    "title" => "Selesai",
                    "date" => "-",
                    "status" => "pending",
                ],
            ],
            "note" => [
                "title" => "Catatan Revisi:",
                "message" =>
                    "Pengajuan memerlukan perbaikan dokumen. Silakan buka detail dokumen untuk melengkapi berkas yang diminta.",
                "type" => "warning",
            ],
        ];
    }

    if ($status === "done") {
        $msg =
            $meta !== null && $meta !== ""
                ? "Pengajuan PDLN (SP Setneg: {$meta}) dan laporan kegiatan Anda telah selesai diproses."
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
        if ($type === "pdln") {
            $msg =
                $meta !== null && $meta !== ""
                    ? "Pengajuan Anda telah disetujui (SP Setneg: {$meta}). Silakan unggah laporan kegiatan melalui halaman detail dokumen."
                    : "Pengajuan Anda telah disetujui. Silakan unggah laporan kegiatan melalui halaman detail dokumen.";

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

        $msg =
            $meta !== null && $meta !== ""
                ? "Pengajuan Anda telah disetujui. Silakan cetak dokumen resmi melalui halaman detail dokumen untuk keperluan keberangkatan."
                : "Pengajuan Anda telah disetujui. Silakan pantau halaman detail dokumen untuk mengunduh surat resmi.";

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
                    "Dokumen pengajuan Anda sedang dalam proses verifikasi oleh tim International Office PNJ.",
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
                "Pengajuan Anda telah diterima dan sedang menunggu proses verifikasi dokumen oleh International Office PNJ.",
            "type" => "default",
        ],
    ];
};

$applications = [];

if ($currentUser !== null) {
    // 1. User's Outbound Requests
    $outboundStmt = $conn->prepare(
        "SELECT o.outbound_request_id, o.go_as, o.status, o.final_letter,
            u.full_name AS creator_name, p.program_name, p.dest_country, p.start_at
        FROM outbound_requests o
        JOIN users u ON u.user_id = o.user_id
        JOIN programs p ON p.program_id = o.program_id
        WHERE o.deleted_at IS NULL AND o.user_id = ?
        ORDER BY p.start_at DESC",
    );
    $outboundStmt->execute([$userId]);
    foreach ($outboundStmt->fetchAll() as $row) {
        $dateRaw = (string) ($row["start_at"] ?? "");
        $dateShort = $formatDateId($dateRaw, true);
        $applications[] = [
            "sort_ts" => strtotime($dateRaw) ?: 0,
            "title" => "Outbound Submission - " . (string) $row["program_name"],
            "short_id" => "#" . substr((string) $row["outbound_request_id"], 0, 6),
            "details_url" =>
                BASE_URL .
                "/outbound/details?id=" .
                urlencode((string) $row["outbound_request_id"]),
            "creator" => (string) $row["creator_name"],
            "go_as" => ucfirst((string) $row["go_as"]),
            "destination" => (string) ($row["dest_country"] ?: "-"),
            "date_full" => $formatDateId($dateRaw, false),
            "stepper" => $buildStepper(
                "outbound",
                (string) $row["status"],
                $dateShort,
                $row["final_letter"] !== null ? (string) $row["final_letter"] : null,
            ),
        ];
    }

    // 2. User's PDLN Submissions (creator or participant)
    $pdlnStmt = $conn->prepare(
        "SELECT DISTINCT p.pdln_id, p.activity_name, p.dest_country, p.start_date,
            p.status, p.sp_setneg, u.full_name AS creator_name,
            u.role AS creator_role
        FROM pdln p
        JOIN users u ON u.user_id = p.created_by
        LEFT JOIN pdln_participants pp
            ON pp.pdln_id = p.pdln_id AND pp.status = 'accepted'
        WHERE p.deleted_at IS NULL AND (p.created_by = ? OR pp.user_id = ?)
        ORDER BY p.start_date DESC",
    );
    $pdlnStmt->execute([$userId, $userId]);
    foreach ($pdlnStmt->fetchAll() as $row) {
        $dateRaw = (string) ($row["start_date"] ?? "");
        $dateShort = $formatDateId($dateRaw, true);
        $applications[] = [
            "sort_ts" => strtotime($dateRaw) ?: 0,
            "title" => "PDLN Submission - " . (string) $row["activity_name"],
            "short_id" => "#" . substr((string) $row["pdln_id"], 0, 6),
            "details_url" =>
                BASE_URL . "/pdln/details?id=" . urlencode((string) $row["pdln_id"]),
            "creator" => (string) $row["creator_name"],
            "go_as" => ucfirst((string) $row["creator_role"]),
            "destination" => (string) ($row["dest_country"] ?: "-"),
            "date_full" => $formatDateId($dateRaw, false),
            "stepper" => $buildStepper(
                "pdln",
                (string) $row["status"],
                $dateShort,
                $row["sp_setneg"] !== null ? (string) $row["sp_setneg"] : null,
            ),
        ];
    }

    // 3. User's Inbound Requests (matched by user's email)
    $inboundStmt = $conn->prepare(
        "SELECT i.inbound_request_id, i.name AS creator_name, i.letter_type,
            i.dest_address, i.status, i.final_letter, p.program_name,
            p.dest_country, p.start_at
        FROM inbound_requests i
        JOIN programs p ON p.program_id = i.program_id
        WHERE i.deleted_at IS NULL AND LOWER(i.email) = LOWER(?)
        ORDER BY p.start_at DESC",
    );
    $inboundStmt->execute([$userEmail]);
    $inboundAppRows = $inboundStmt->fetchAll();
} else {
    $guestInboundIds = guest_ids("guest_inbound_ids");
    if ($guestInboundIds !== []) {
        $placeholders = implode(
            ",",
            array_fill(0, count($guestInboundIds), "?"),
        );
        $inboundStmt = $conn->prepare(
            "SELECT i.inbound_request_id, i.name AS creator_name, i.letter_type,
                i.dest_address, i.status, i.final_letter, p.program_name,
                p.dest_country, p.start_at
            FROM inbound_requests i
            JOIN programs p ON p.program_id = i.program_id
            WHERE i.deleted_at IS NULL
                AND i.inbound_request_id IN ({$placeholders})
            ORDER BY p.start_at DESC",
        );
        $inboundStmt->execute($guestInboundIds);
        $inboundAppRows = $inboundStmt->fetchAll();
    } else {
        $inboundAppRows = [];
    }
}

foreach ($inboundAppRows as $row) {
    $dateRaw = (string) ($row["start_at"] ?? "");
    $dateShort = $formatDateId($dateRaw, true);
    $destination =
        trim((string) ($row["dest_country"] ?? "")) !== ""
            ? (string) $row["dest_country"]
            : (trim((string) ($row["dest_address"] ?? "")) !== ""
                ? (string) $row["dest_address"]
                : "Politeknik Negeri Jakarta");
    $applications[] = [
        "sort_ts" => strtotime($dateRaw) ?: 0,
        "title" => "Inbound Submission - " . (string) $row["program_name"],
        "short_id" => "#" . substr((string) $row["inbound_request_id"], 0, 6),
        "details_url" =>
            BASE_URL .
            "/inbound/details?id=" .
            urlencode((string) $row["inbound_request_id"]),
        "creator" => (string) $row["creator_name"],
        "go_as" => "Inbound (" . ucfirst((string) $row["letter_type"]) . ")",
        "destination" => $destination,
        "date_full" => $formatDateId($dateRaw, false),
        "stepper" => $buildStepper(
            "inbound",
            (string) $row["status"],
            $dateShort,
            $row["final_letter"] !== null ? (string) $row["final_letter"] : null,
        ),
    ];
}

usort(
    $applications,
    static fn(array $a, array $b): int => $b["sort_ts"] <=> $a["sort_ts"],
);

$applicationCount = count($applications);
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$title = "Dashboard";
$active = "dashboard";
require __DIR__ . "/../_layouts/header.php";
?>
<div class="title-container">
    <h2 class="title" style="font-size: 1.4rem;">International Activities Overview</h2>
</div>

<div class="dashboard-left">
    <div class="card-dashboard-list">
        <div class="card-dashboard">
            <img class="card-watermark" src="<?= e(
                BASE_URL . "/docs.svg",
            ) ?>" alt="" width="60">
            <div style="margin-left: 10%;">
                <h3 class="card-title"><img src="<?= e(
                    BASE_URL . "/docs.svg",
                ) ?>" alt="Total PDLN" width="12" style="transform: translateY(2px);"><span style="margin-left: 5%;">Total PDLN</span></h3>
                <p class="card-content" style="margin-left: 9%;"><?= e(
                    $counts["pdln"],
                ) ?></p>
                <p class="card-footer" style="margin-left: 9%;">Activities</p>
            </div>
        </div>
        <div class="card-dashboard" style="transform: translateY(11px);">
            <img class="card-watermark" src="<?= e(
                BASE_URL . "/pesawat-turun.svg",
            ) ?>" alt="" width="150" style="transform: translateX(49px) translateY(-12px);">
            <div style="margin-left: 4%; transform: translateY(-11px);">
                <h3 class="card-title"><img src="<?= e(
                    BASE_URL . "/pesawat-turun.svg",
                ) ?>" alt="Total Inbound" width="40" style="transform: translateY(7px);"><span style="margin-left: 0%;">Total Inbound</span></h3>
                <p class="card-content" style="margin-left: 15%;"><?= e(
                    $counts["inbound"],
                ) ?></p>
                <p class="card-footer" style="margin-left: 15%;">Requests</p>
            </div>
        </div>
        <div class="card-dashboard" style="transform: translateY(21px);">
            <img class="card-watermark" src="<?= e(
                BASE_URL . "/pesawat-naik.svg",
            ) ?>" alt="" width="150" style="transform: translateX(49px) translateY(-15px);">
            <div style="margin-left: 4%; transform: translateY(-21px);">
                <h3 class="card-title"><img src="<?= e(
                    BASE_URL . "/pesawat-naik.svg",
                ) ?>" alt="Total Outbound" width="48" style="transform: translateY(13px);"><span style="margin-left: -3%;">Total Outbound</span></h3>
                <p class="card-content" style="margin-left: 15%;"><?= e(
                    $counts["outbound"],
                ) ?></p>
                <p class="card-footer" style="margin-left: 15%;">Requests</p>
            </div>
        </div>

        <div class="chart-containers">
            <div class="chart-container card">
                <h3 class="card-title">Activity Trend This Year</h3>
                <div id="activity-trend-legend" class="chart-legend"></div>
                <canvas id="activity-trend"></canvas>
            </div>
        </div>
    </div>

    <div class="dashboard-right">
        <div class="chart-container card">
            <h3 class="card-title">Top Visited Countries</h3>
            <div class="top-destination-chart">
                <canvas id="top-destination"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="applications-header">
    <h2 style="font-size: 1.4rem; color: var(--green); margin: 0;">My Applications</h2>
    <div class="slider-controls">
        <button type="button" class="slider-btn" id="slide-prev" aria-label="Previous Application"<?= $applicationCount <=
        1
            ? " disabled"
            : "" ?>>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <span class="slider-counter" id="slide-counter"><?= $applicationCount >
        0
            ? "1 / " . e($applicationCount)
            : "0 / 0" ?></span>
        <button type="button" class="slider-btn" id="slide-next" aria-label="Next Application"<?= $applicationCount <=
        1
            ? " disabled"
            : "" ?>>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>
    </div>
</div>

<div class="applications-carousel-wrapper">
    <div class="applications-carousel" id="applications-carousel">
        <?php if ($applicationCount === 0): ?>
            <div class="carousel-item">
                <div class="card3 applications-empty" style="width: 100%; box-sizing: border-box;">
                    <?php if ($currentUser === null): ?>
                        <h3 class="title" style="color: var(--green);">Akses Tamu</h3>
                        <p>Tanpa akun, Anda dapat langsung mengakses menu <strong>Inbound</strong> dan <strong>Tickets</strong>. Untuk mengakses PDLN, Outbound, atau Paspor Dinas, silakan login terlebih dahulu.</p>
                        <div class="applications-empty-actions">
                            <a href="<?= e(
                                BASE_URL . "/inbound/create",
                            ) ?>" class="btn-outline-green">Ajukan Inbound</a>
                            <a href="<?= e(
                                BASE_URL . "/tickets/create",
                            ) ?>" class="btn-outline-green">Buat Ticket</a>
                            <a href="<?= e(
                                BASE_URL . "/login",
                            ) ?>" class="btn-submit2" style="display: inline-flex; align-items: center; text-decoration: none;">Login</a>
                        </div>
                    <?php else: ?>
                        <h3 class="title" style="color: var(--green);">Belum Ada Pengajuan</h3>
                        <p>Anda belum memiliki pengajuan PDLN, Outbound, maupun Inbound. Mulai buat pengajuan baru melalui tombol di bawah ini.</p>
                        <div class="applications-empty-actions">
                            <a href="<?= e(
                                BASE_URL . "/pdln/create",
                            ) ?>" class="btn-outline-green">Ajukan PDLN</a>
                            <a href="<?= e(
                                BASE_URL . "/outbound/create",
                            ) ?>" class="btn-outline-green">Ajukan Outbound</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($applications as $app): ?>
                <div class="carousel-item">
                    <div class="card3" style="padding: 2.5%; width: 100%; box-sizing: border-box;">
                        <div class="title-container">
                            <h3 class="title details-title">
                                <span><?= e($app["title"]) ?></span>
                                <a href="<?= e(
                                    $app["details_url"],
                                ) ?>" class="btn-outline-green">Document Details</a>
                            </h3>
                            <p class="subtitle2">ID : <?= e(
                                $app["short_id"],
                            ) ?></p>
                        </div>
                        <div class="card-detail">
                            <div style="padding-bottom: 1.5%">
                                <div class="input-cols">
                                    <p class="content-title">CREATOR</p>
                                    <p class="content-title">Go As</p>
                                </div>
                                <div class="input-cols">
                                    <p class="content-body" style="font-weight: 500; padding-top: 1.1%;"><?= e(
                                        $app["creator"],
                                    ) ?></p>
                                    <p class="content-body" style="font-weight: 500; padding-top: 1.1%;"><?= e(
                                        $app["go_as"],
                                    ) ?></p>
                                </div>
                            </div>
                            <div style="padding-bottom: 1.5%">
                                <div class="input-cols">
                                    <p class="content-title">DESTINATION</p>
                                    <p class="content-title">SUBMISSION DATE</p>
                                </div>
                                <div>
                                    <div class="input-cols">
                                        <p class="content-body" style="font-weight: 500; padding-top: 1.1%;"><?= e(
                                            $app["destination"],
                                        ) ?></p>
                                        <p class="content-body" style="font-weight: 500; padding-top: 1.1%;"><?= e(
                                            $app["date_full"],
                                        ) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        $stepperSteps = $app["stepper"]["steps"];
                        $stepperNote = $app["stepper"]["note"];
                        require __DIR__ .
                            "/../_layouts/components/progress_stepper.php";
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php if ($applicationCount > 0): ?>
    <div class="slider-dots" id="slider-dots">
        <?php for ($i = 0; $i < $applicationCount; $i++): ?>
            <button type="button" class="dot<?= $i === 0
                ? " active"
                : "" ?>" data-index="<?= e(
    $i,
) ?>" aria-label="Go to slide <?= e($i + 1) ?>"></button>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<script
    src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.1/chart.umd.min.js"
    integrity="sha512-vMRyUfXe50uUhhDC+fk6UYBA/1VPj+I7Jn+wK0A3+wSVeUgT9OCz/xoF2M8KFvrmUOlb4Anv0FQUw8NafuzYPw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
></script>
<script>
    const lineChartCanvas = document.querySelector("#activity-trend");
    const barChartCanvas = document.querySelector("#top-destination");

    if (lineChartCanvas && barChartCanvas) {
        const lineChartCtx = lineChartCanvas.getContext("2d");
        const barChartCtx = barChartCanvas.getContext("2d");

        const activityTrendChart = new Chart(lineChartCtx, {
            type: "line",
            data: {
                labels: <?= json_encode($monthLabels, $jsonFlags) ?>,
                datasets: [
                    {
                        label: "PDLN",
                        data: <?= json_encode(
                            array_values($trend["PDLN"]),
                            $jsonFlags,
                        ) ?>,
                        fill: false,
                        borderColor: "#973A93DD",
                        tension: 0.3,
                        pointRadius: 5,
                    },
                    {
                        label: "Outbound",
                        data: <?= json_encode(
                            array_values($trend["Outbound"]),
                            $jsonFlags,
                        ) ?>,
                        fill: false,
                        borderColor: "#1BC0C4DD",
                        tension: 0.3,
                        pointRadius: 5,
                    },
                    {
                        label: "Inbound",
                        data: <?= json_encode(
                            array_values($trend["Inbound"]),
                            $jsonFlags,
                        ) ?>,
                        fill: false,
                        borderColor: "#E68FC2DD",
                        tension: 0.3,
                        pointRadius: 5,
                    },
                ],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: "#dfe6ea",
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });

        const activityTrendLegend = document.querySelector("#activity-trend-legend");
        if (activityTrendLegend) {
            activityTrendChart.data.datasets.forEach((dataset, index) => {
                const button = document.createElement("button");
                button.type = "button";
                button.className = "chart-legend-item";
                button.setAttribute("aria-pressed", "true");

                const dot = document.createElement("span");
                dot.className = "chart-legend-dot";
                dot.style.backgroundColor = dataset.borderColor;

                const label = document.createElement("span");
                label.textContent = dataset.label;

                button.append(dot, label);
                button.addEventListener("click", () => {
                    const visible = activityTrendChart.isDatasetVisible(index);
                    activityTrendChart.setDatasetVisibility(index, !visible);
                    activityTrendChart.update();
                    button.setAttribute("aria-pressed", String(!visible));
                    button.classList.toggle("is-hidden", visible);
                });
                activityTrendLegend.append(button);
            });
        }

        new Chart(barChartCtx, {
            type: "bar",
            data: {
                labels: <?= json_encode($countryLabels, $jsonFlags) ?>,
                datasets: [
                    {
                        data: <?= json_encode($countryTotals, $jsonFlags) ?>,
                        barThickness: 50,
                        categoryPercentage: 0.8,
                        barPercentage: 0.7,
                        backgroundColor: ["#3468FF", "#FFCC00", "#FF383C", "#00C8B3", "#00C0E8"],
                        borderWidth: 0,
                        borderRadius: 3,
                        borderSkipped: false,
                    },
                ],
            },
            options: {
                indexAxis: "y",
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                    },
                    y: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });
    }

    const carousel = document.querySelector("#applications-carousel");
    const prevBtn = document.querySelector("#slide-prev");
    const nextBtn = document.querySelector("#slide-next");
    const dots = document.querySelectorAll(".slider-dots .dot");
    const counterEl = document.querySelector("#slide-counter");
    const totalItems = <?= (int) $applicationCount ?>;
    let activeIndex = 0;

    function updateSlider(index) {
        if (totalItems <= 0) {
            return;
        }
        if (index < 0) index = 0;
        if (index >= totalItems) index = totalItems - 1;
        activeIndex = index;

        carousel.style.transform = `translateX(-${activeIndex * 100}%)`;

        if (counterEl) {
            counterEl.textContent = `${activeIndex + 1} / ${totalItems}`;
        }

        dots.forEach((dot, idx) => {
            dot.classList.toggle("active", idx === activeIndex);
        });

        if (prevBtn) prevBtn.disabled = activeIndex === 0;
        if (nextBtn) nextBtn.disabled = activeIndex === totalItems - 1;
    }

    if (prevBtn && nextBtn && carousel && totalItems > 0) {
        prevBtn.addEventListener("click", () => updateSlider(activeIndex - 1));
        nextBtn.addEventListener("click", () => updateSlider(activeIndex + 1));

        dots.forEach((dot) => {
            dot.addEventListener("click", (e) => {
                const idx = parseInt(
                    e.currentTarget.getAttribute("data-index") || "0",
                    10,
                );
                updateSlider(idx);
            });
        });

        updateSlider(0);
    }
</script>
<?php require __DIR__ . "/../_layouts/footer.php"; ?>
