<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Faq.php";

$summarizeStatuses = static function (PDO $conn, string $table): array {
    $stmt = $conn->query(
        "SELECT status, COUNT(*) AS total
        FROM {$table}
        WHERE deleted_at IS NULL
        GROUP BY status",
    );

    $counts = [
        "approved" => 0,
        "pending" => 0,
        "rejected" => 0,
        "total" => 0,
    ];

    foreach ($stmt->fetchAll() as $row) {
        $status = (string) $row["status"];
        $n = (int) $row["total"];
        $counts["total"] += $n;

        if ($status === "approved" || $status === "done") {
            $counts["approved"] += $n;
        } elseif ($status === "pending" || $status === "verification") {
            $counts["pending"] += $n;
        } else {
            $counts["rejected"] += $n;
        }
    }

    return $counts;
};

$pdlnStats = $summarizeStatuses($conn, "pdln");
$inboundStats = $summarizeStatuses($conn, "inbound_requests");
$outboundStats = $summarizeStatuses($conn, "outbound_requests");

$countryRows = $conn
    ->query(
        "SELECT dest_country, COUNT(*) AS total
        FROM (
            SELECT dest_country
            FROM pdln
            WHERE deleted_at IS NULL
                AND dest_country IS NOT NULL
                AND TRIM(dest_country) <> ''
            UNION ALL
            SELECT p.dest_country
            FROM outbound_requests o
            JOIN programs p ON p.program_id = o.program_id
            WHERE o.deleted_at IS NULL
                AND p.deleted_at IS NULL
                AND p.dest_country IS NOT NULL
                AND TRIM(p.dest_country) <> ''
        ) visited
        GROUP BY dest_country
        ORDER BY total DESC, dest_country ASC
        LIMIT 6",
    )
    ->fetchAll();

$countryLabels = array_column($countryRows, "dest_country");
$countryTotals = array_map("intval", array_column($countryRows, "total"));

$faqs = (new Faq())->all();
$isLoggedIn = auth_user() !== null;
$cssHref =
    BASE_URL . "/style.css?v=" . filemtime(__DIR__ . "/../../style.css");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="navetacandra,dhaniwira,malikfadillah,rizkacahya,kesyarizqia">
    <link rel="stylesheet" href="<?= e($cssHref) ?>">
    <link rel="icon" type="image/png" href="<?= e(BASE_URL . "/logo.png") ?>">
    <title>Landing Page - SiTIO PNJ</title>
</head>
<body>
    <main class="landing-page">
        <section class="hero-section">
            <nav class="lp-navbar">
                <div class="lp-brand">
                    <img src="<?= e(BASE_URL . "/logo.png") ?>" alt="Logo SiTIO PNJ" class="lp-logo">
                    <div class="lp-brand-text">
                        <span class="lp-brand-title">SiTIO PNJ</span>
                        <span class="lp-brand-sub">Sistem Terpusat International Office</span>
                    </div>
                </div>

                <div class="lp-nav-menu">
                    <a href="<?= e(BASE_URL . "/") ?>" class="lp-nav-link">Home</a>
                    <a href="#about" class="lp-nav-link">Chart</a>
                    <a href="#faq" class="lp-nav-link">FAQ</a>
                    <a href="<?= e(BASE_URL . "/inbound") ?>" class="lp-nav-link">Inbound</a>
                    <a href="<?= e(BASE_URL . "/tickets/create") ?>" class="lp-nav-link">Tickets</a>
                </div>

                <?php if ($isLoggedIn): ?>
                    <a href="<?= e(BASE_URL . "/dashboard") ?>" class="lp-nav-link lp-dashboard-link">Dashboard</a>
                <?php else: ?>
                    <a href="<?= e(BASE_URL . "/login") ?>" class="lp-nav-link lp-dashboard-link">Login</a>
                <?php endif; ?>
            </nav>

            <div class="hero-content">
                <h2 class="judulkecil">Welcome To!</h2>
                <h1 class="judul">SiTIO PNJ</h1>
                <p class="kecil">Connecting Knowledge, Inspiring the World</p>
            </div>

            <a href="#about" class="scroll-down-hint" aria-label="Scroll to About">
                <span class="scroll-text">Scroll Down</span>
                <svg class="scroll-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M19 12l-7 7-7-7"></path>
                </svg>
            </a>
        </section>

        <section id="about" class="about-section">
            <div class="about-container">
                <div class="lp-stats-header">
                    <h2 class="lp-section-title">International Activities Overview</h2>
                </div>

                <div class="lp-counter-grid">
                    <div class="lp-counter-item">
                        <div class="lp-counter-number-wrap">
                            <span class="lp-counter-number" data-target="<?= e($pdlnStats["total"]) ?>">0</span>
                            <span class="lp-counter-plus">+</span>
                        </div>
                        <p class="lp-counter-label">Total PDLN</p>
                    </div>

                    <div class="lp-counter-item">
                        <div class="lp-counter-number-wrap">
                            <span class="lp-counter-number" data-target="<?= e($inboundStats["total"]) ?>">0</span>
                            <span class="lp-counter-plus">+</span>
                        </div>
                        <p class="lp-counter-label">Total Inbound</p>
                    </div>

                    <div class="lp-counter-item">
                        <div class="lp-counter-number-wrap">
                            <span class="lp-counter-number" data-target="<?= e($outboundStats["total"]) ?>">0</span>
                            <span class="lp-counter-plus">+</span>
                        </div>
                        <p class="lp-counter-label">Total Outbound</p>
                    </div>
                </div>

                <div class="lp-doughnut-grid">
                    <div class="card lp-chart-card">
                        <h3 class="card-title">PDLN Status</h3>
                        <div class="lp-doughnut-wrap">
                            <canvas id="lp-pdln-status"></canvas>
                        </div>
                    </div>

                    <div class="card lp-chart-card">
                        <h3 class="card-title">Inbound Status</h3>
                        <div class="lp-doughnut-wrap">
                            <canvas id="lp-inbound-status"></canvas>
                        </div>
                    </div>

                    <div class="card lp-chart-card">
                        <h3 class="card-title">Outbound Status</h3>
                        <div class="lp-doughnut-wrap">
                            <canvas id="lp-outbound-status"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card lp-chart-card">
                    <h3 class="card-title">Top Visited Countries</h3>
                    <?php if ($countryLabels === []): ?>
                        <p class="content-body-thin">No destination data recorded yet.</p>
                    <?php else: ?>
                        <div class="lp-bar-wrap">
                            <canvas id="lp-top-destination"></canvas>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="faq" class="faq-section">
            <div class="faq-container">
                <h2 class="faq-section-title">Frequently Asked Question</h2>
                <?php if ($faqs === []): ?>
                    <p class="content-body-thin">No FAQs available yet.</p>
                <?php else: ?>
                    <div class="faq-grid">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <details class="faq-card"<?= $index < 3 ? " open" : "" ?>>
                                <summary class="faq-header">
                                    <div class="faq-question-wrap">
                                        <span class="faq-badge">Q</span>
                                        <h3 class="faq-question"><?= e($faq["question"]) ?></h3>
                                    </div>
                                    <span class="faq-arrow">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M7 10l5 5 5-5z"></path>
                                        </svg>
                                    </span>
                                </summary>
                                <div class="faq-body">
                                    <p><?= nl2br(e($faq["answer"])) ?></p>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <footer class="lp-footer">
            <div class="footer-container">
                <div class="footer-map-col">
                    <div class="footer-map-wrap">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126885.72584834236!2d106.68441191640625!3d-6.370885199999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ec1cabb59bdf%3A0x28b4f84e4677f329!2sJakarta%20State%20Polytechnic!5e0!3m2!1sen!2sid!4v1795335626578!5m2!1sen!2sid"
                            class="footer-iframe"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"
                        ></iframe>
                    </div>
                    <div class="footer-address">
                        <img class="footer-pin" src="<?= e(BASE_URL . "/location-pin.svg") ?>" alt="Location" width="20" height="20">
                        <p class="footer-address-text">
                            <strong>Jakarta State Polytechnic</strong><br>
                            Jl. Prof. DR. G.A. Siwabessy, Kukusan, Kecamatan Beji, Kota Depok, Jawa Barat 16425, Indonesia
                        </p>
                    </div>
                </div>

                <div class="footer-links-grid">
                    <div class="footer-col">
                        <h3 class="footer-col-title">Quick Link</h3>
                        <div class="quick-links-grid">
                            <a href="<?= e(BASE_URL . "/inbound") ?>" class="footer-link">Inbound</a>
                            <a href="<?= e(BASE_URL . "/tickets") ?>" class="footer-link">Ticket</a>
                            <a href="<?= e(BASE_URL . "/outbound") ?>" class="footer-link">Outbound</a>
                            <a href="<?= e(BASE_URL . "/pdln") ?>" class="footer-link">PDLN</a>
                        </div>
                    </div>

                    <div class="footer-col">
                        <h3 class="footer-col-title">Support</h3>
                        <div class="support-icons-grid">
                            <a href="https://www.instagram.com/politekniknegerijakarta/" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Instagram">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                            </a>

                            <a href="https://www.facebook.com/PoliteknikNegeriJakartaOfficial" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Facebook">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                            </a>

                            <a href="https://www.linkedin.com/school/politeknik-negeri-jakarta/home/" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="LinkedIn">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2zM4 6a2 2 0 1 1-2-2 2 2 0 0 1 2 2z"></path>
                                </svg>
                            </a>

                            <a href="mailto:akademik@pnj.ac.id" class="social-btn" aria-label="Email">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </a>

                            <a href="https://www.youtube.com/@PNJTVOfficial" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="YouTube">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.43zM9.75 15.02l-.01-6.54 5.75 3.27z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="footer-col">
                        <h3 class="footer-col-title">Contact</h3>
                        <div class="contact-list">
                            <a href="tel:0217270036" class="contact-item">
                                <svg class="contact-icon" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.02l-2.2 2.19z"></path>
                                </svg>
                                <span class="contact-text">021-7270036</span>
                            </a>
                            <a href="mailto:akademik@pnj.ac.id" class="contact-item">
                                <svg class="contact-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                                <span class="contact-text">akademik@pnj.ac.id</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.1/chart.umd.min.js"
        integrity="sha512-vMRyUfXe50uUhhDC+fk6UYBA/1VPj+I7Jn+wK0A3+wSVeUgT9OCz/xoF2M8KFvrmUOlb4Anv0FQUw8NafuzYPw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    ></script>
    <script>
        const body = document.body;
        const scrollUp = "scroll-up";
        const scrollDown = "scroll-down";
        let lastScroll = 0;

        window.addEventListener("scroll", () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll <= 0) {
                body.classList.remove(scrollUp);
                body.classList.remove(scrollDown);
                return;
            }

            if (currentScroll > lastScroll && !body.classList.contains(scrollDown)) {
                body.classList.remove(scrollUp);
                body.classList.add(scrollDown);
            } else if (
                currentScroll < lastScroll &&
                body.classList.contains(scrollDown)
            ) {
                body.classList.remove(scrollDown);
                body.classList.add(scrollUp);
            }
            lastScroll = currentScroll;
        });

        const statusLabels = ["Approved", "Pending", "Rejected"];
        const statusColors = ["#3468FF", "#facc15", "#e11d48"];

        function createStatusDoughnut(selector, dataValues) {
            const canvas = document.querySelector(selector);
            if (!canvas) return;

            const ctx = canvas.getContext("2d");
            new Chart(ctx, {
                type: "doughnut",
                data: {
                    labels: statusLabels,
                    datasets: [
                        {
                            data: dataValues,
                            backgroundColor: statusColors,
                            borderWidth: 2,
                            borderColor: "#ffffff",
                            hoverOffset: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: "65%",
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: {
                                usePointStyle: true,
                                pointStyle: "circle",
                                padding: 14,
                                font: {
                                    family: "Inter, sans-serif",
                                    size: 12,
                                },
                            },
                        },
                    },
                },
            });
        }

        createStatusDoughnut("#lp-pdln-status", <?= json_encode([
            $pdlnStats["approved"],
            $pdlnStats["pending"],
            $pdlnStats["rejected"],
        ]) ?>);
        createStatusDoughnut("#lp-inbound-status", <?= json_encode([
            $inboundStats["approved"],
            $inboundStats["pending"],
            $inboundStats["rejected"],
        ]) ?>);
        createStatusDoughnut("#lp-outbound-status", <?= json_encode([
            $outboundStats["approved"],
            $outboundStats["pending"],
            $outboundStats["rejected"],
        ]) ?>);

        const barChartCanvas = document.querySelector("#lp-top-destination");
        if (barChartCanvas) {
            const barChartCtx = barChartCanvas.getContext("2d");
            new Chart(barChartCtx, {
                type: "bar",
                data: {
                    labels: <?= json_encode($countryLabels) ?>,
                    datasets: [
                        {
                            data: <?= json_encode($countryTotals) ?>,
                            barThickness: 44,
                            categoryPercentage: 0.8,
                            barPercentage: 0.7,
                            backgroundColor: [
                                "#3468FF",
                                "#FFCC00",
                                "#FF383C",
                                "#00C8B3",
                                "#00C0E8",
                                "#059669",
                            ],
                            borderWidth: 0,
                            borderRadius: 3,
                            borderSkipped: false,
                        },
                    ],
                },
                options: {
                    indexAxis: "y",
                    responsive: true,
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

        const counters = document.querySelectorAll(".lp-counter-number");
        let counterAnimated = false;

        function animateCounters() {
            counters.forEach((counter) => {
                const target = Number(counter.getAttribute("data-target")) || 0;
                const duration = 1500;
                const startTime = performance.now();

                function updateNumber(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const easeOut = 1 - Math.pow(1 - progress, 3);
                    const currentVal = Math.floor(easeOut * target);

                    counter.textContent = currentVal.toLocaleString("en-US");

                    if (progress < 1) {
                        requestAnimationFrame(updateNumber);
                    } else {
                        counter.textContent = target.toLocaleString("en-US");
                    }
                }

                requestAnimationFrame(updateNumber);
            });
        }

        const counterSection = document.querySelector(".lp-counter-grid");
        if (counterSection) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && !counterAnimated) {
                            counterAnimated = true;
                            animateCounters();
                        }
                    });
                },
                { threshold: 0.3 },
            );
            observer.observe(counterSection);
        }
    </script>
</body>
</html>
