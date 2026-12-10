<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/InboundRequest.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";
require_once __DIR__ . "/../../models/Ticket.php";

<<<<<<< HEAD
$isAdmin = is_admin();
$pdlnRows = (new PDLN())->all();
$counts = [
    "users" => $isAdmin ? count((new User())->all()) : 0,
    "pdln" => count($pdlnRows),
    "inbound" => count((new InboundRequest())->all()),
    "outbound" => count((new OutboundRequest())->all()),
    "tickets" => $isAdmin ? count((new Ticket())->all()) : 0,
];
$recent = $isAdmin ? array_slice($pdlnRows, 0, 5) : [];
=======
$user = require_auth();
$pdlnRows = is_admin()
    ? (new PDLN())->all()
    : (new PDLN())->allForUser($user["user_id"]);
$outboundRows = is_admin()
    ? (new OutboundRequest())->all()
    : (new OutboundRequest())->allForUser($user["user_id"]);
$ticketRows = is_admin()
    ? (new Ticket())->all()
    : (new Ticket())->allForMail($user["email"]);

$counts = [
    "pdln" => count($pdlnRows),
    "inbound" => count((new InboundRequest())->all()),
    "outbound" => count($outboundRows),
    "tickets" => count($ticketRows),
];

if (is_admin()) {
    $counts["users"] = count((new User())->all());
}

$recent = array_slice($pdlnRows, 0, 5);
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239

$year = (int) date("Y");
$monthLabels = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "May",
    "Jun",
    "Jul",
    "Aug",
    "Sep",
    "Oct",
    "Nov",
    "Dec",
];
$trend = [
    "PDLN" => array_fill(0, 12, 0),
    "Outbound" => array_fill(0, 12, 0),
    "Inbound" => array_fill(0, 12, 0),
];

$monthlyQueries = [
    "PDLN" => "SELECT EXTRACT(MONTH FROM start_date)::int AS month,
        COUNT(*) AS total
        FROM pdln
        WHERE deleted_at IS NULL AND EXTRACT(YEAR FROM start_date) = ?
        GROUP BY 1",
    "Outbound" => "SELECT EXTRACT(MONTH FROM p.start_at)::int AS month,
        COUNT(*) AS total
        FROM outbound_requests o
        JOIN programs p ON p.program_id = o.program_id
        WHERE o.deleted_at IS NULL AND EXTRACT(YEAR FROM p.start_at) = ?
        GROUP BY 1",
    "Inbound" => "SELECT EXTRACT(MONTH FROM p.start_at)::int AS month,
        COUNT(*) AS total
        FROM inbound_requests i
        JOIN programs p ON p.program_id = i.program_id
        WHERE i.deleted_at IS NULL AND EXTRACT(YEAR FROM p.start_at) = ?
        GROUP BY 1",
];

foreach ($monthlyQueries as $key => $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->execute([$year]);

    foreach ($stmt->fetchAll() as $row) {
        $trend[$key][((int) $row["month"]) - 1] = (int) $row["total"];
    }
}

$countryRows = $conn
    ->query(
        "SELECT dest_country, COUNT(*) AS total
        FROM pdln
        WHERE deleted_at IS NULL
        GROUP BY dest_country
        ORDER BY total DESC, dest_country
        LIMIT 5",
    )
    ->fetchAll();
$countryLabels = array_column($countryRows, "dest_country");
$countryTotals = array_map("intval", array_column($countryRows, "total"));

if (!$isAdmin) {
    require __DIR__ . "/user_dashboard.php";
    return;
}

$title = "Dashboard";
$active = "dashboard";
require __DIR__ . "/../_layouts/header.php";
?>
<div class="card-list">
    <?php
    $cards = [
        "PDLN" => ["pdln", "Activities"],
        "Inbound" => ["inbound", "Requested"],
        "Outbound" => ["outbound", "Requested"],
        "Tickets" => ["tickets", "Requested"],
    ];

    if (is_admin()) {
        $cards = ["Users" => ["users", "Registered"]] + $cards;
    }
    ?>
    <?php foreach ($cards as $label => [$key, $footer]): ?>
        <div class="card">
            <h3 class="card-title"><?= e($label) ?></h3>
            <p class="card-content"><?= e($counts[$key]) ?></p>
            <p class="card-footer"><?= e($footer) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php if (is_admin()): ?>
<div class="chart-containers">
    <div class="chart-container card">
        <h3 class="card-title">Activity Trend This Year</h3>
        <canvas id="activity-trend"></canvas>
    </div>
    <div class="chart-container card">
        <h3 class="card-title">Top Visited Countries</h3>
        <canvas id="top-destination"></canvas>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <h3 class="card-title">Recent PDLN</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Activity</th>
                    <th>Creator</th>
                    <th>Destination</th>
                    <th>Start Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recent === []): ?>
                    <tr><td colspan="7">No PDLN yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($recent as $row): ?>
                    <tr>
                        <td>#<?= e(substr($row["pdln_id"], 0, 6)) ?></td>
                        <td><?= e($row["activity_name"]) ?></td>
                        <td><?= e($row["creator_name"]) ?></td>
                        <td><?= e($row["dest_country"]) ?></td>
                        <td><?= date_display($row["start_date"]) ?></td>
                        <td><?= status_badge($row["status"]) ?></td>
                        <td>
                            <button type="button" class="btn-detail" onclick="location.href='<?= e(
                                BASE_URL .
                                    "/pdln/details?id=" .
                                    urlencode($row["pdln_id"]),
                            ) ?>'">Details</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script
    src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.1/chart.umd.min.js"
    integrity="sha512-vMRyUfXe50uUhhDC+fk6UYBA/1VPj+I7Jn+wK0A3+wSVeUgT9OCz/xoF2M8KFvrmUOlb4Anv0FQUw8NafuzYPw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
></script>
<script>
    const activityTrend = document.getElementById('activity-trend');
    const topDestination = document.getElementById('top-destination');

    if (activityTrend && topDestination) {
        new Chart(activityTrend.getContext('2d'), {
            type: 'line',
            data: {
                labels: <?= json_encode($monthLabels) ?>,
                datasets: [
                    {
                        label: 'PDLN',
                        data: <?= json_encode(array_values($trend["PDLN"])) ?>,
                        fill: false,
                        borderColor: '#973A93DD',
                        tension: 0.3,
                        pointRadius: 5
                    },
                    {
                        label: 'Outbound',
                        data: <?= json_encode(
                            array_values($trend["Outbound"]),
                        ) ?>,
                        fill: false,
                        borderColor: '#1BC0C4DD',
                        tension: 0.3,
                        pointRadius: 5
                    },
                    {
                        label: 'Inbound',
                        data: <?= json_encode(
                            array_values($trend["Inbound"]),
                        ) ?>,
                        fill: false,
                        borderColor: '#E68FC2DD',
                        tension: 0.3,
                        pointRadius: 5
                    }
                ]
            },
            options: { maintainAspectRatio: false }
        });

        new Chart(topDestination.getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($countryLabels) ?>,
                datasets: [
                    {
                        label: 'Activities',
                        data: <?= json_encode($countryTotals) ?>,
                        barThickness: 35,
                        categoryPercentage: 0.8,
                        barPercentage: 0.7,
                        backgroundColor: ['#3468FF', '#FFCC00', '#FF383C', '#00C8B3', '#00C0E8'],
                        borderWidth: 0
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                scales: { y: { grid: { display: false } } }
            }
        });
    }
</script>
<?php require __DIR__ . "/../_layouts/footer.php"; ?>
