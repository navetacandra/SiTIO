<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";
require_once __DIR__ . "/../../models/PDLN.php";
require_once __DIR__ . "/../../models/InboundRequest.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";
require_once __DIR__ . "/../../models/Ticket.php";

$pdlnRows = (new PDLN())->all();
$counts = [
    "users" => count((new User())->all()),
    "pdln" => count($pdlnRows),
    "inbound" => count((new InboundRequest())->all()),
    "outbound" => count((new OutboundRequest())->all()),
    "tickets" => count((new Ticket())->all()),
];

$statusCounts = array_fill_keys(PDLN::STATUSES, 0);
$countryCounts = [];

foreach ($pdlnRows as $row) {
    $statusCounts[$row["status"]] = ($statusCounts[$row["status"]] ?? 0) + 1;
    $country = $row["dest_country"];
    $countryCounts[$country] = ($countryCounts[$country] ?? 0) + 1;
}

arsort($countryCounts);
$countryCounts = array_slice($countryCounts, 0, 5, true);
$recent = array_slice($pdlnRows, 0, 5);

$title = "Dashboard";
$active = "dashboard";
require __DIR__ . "/../_layouts/header.php";
?>
<div class="card-list">
        <?php foreach (
            [
                "Users" => ["users", "Registered"],
                "PDLN" => ["pdln", "Activities"],
                "Inbound" => ["inbound", "Requested"],
                "Outbound" => ["outbound", "Requested"],
                "Tickets" => ["tickets", "Requested"],
            ]
            as $label => [$key, $footer]
        ): ?>
            <div class="card">
                <h3 class="card-title"><?= e($label) ?></h3>
                <p class="card-content"><?= e($counts[$key]) ?></p>
                <p class="card-footer"><?= e($footer) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="chart-containers">
        <div class="chart-container card">
            <h3 class="card-title">PDLN by Status</h3>
            <canvas id="status-chart"></canvas>
        </div>
        <div class="chart-container card">
            <h3 class="card-title">Top Destination Countries</h3>
            <canvas id="country-chart"></canvas>
        </div>
    </div>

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

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.1/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('status-chart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(
                array_map("ucfirst", array_keys($statusCounts)),
            ) ?>,
            datasets: [{
                label: 'PDLN',
                data: <?= json_encode(array_values($statusCounts)) ?>,
                backgroundColor: '#059669'
            }]
        },
        options: { plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('country-chart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($countryCounts)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($countryCounts)) ?>,
                backgroundColor: ['#059669', '#facc15', '#06b6d4', '#f79e38', '#e11d48']
            }]
        }
    });
</script>
<?php require __DIR__ . "/../_layouts/footer.php"; ?>
