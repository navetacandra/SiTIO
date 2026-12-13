<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$currentUser = auth_user();
$model = new InboundRequest();
$guestEmail = "";

if ($currentUser !== null) {
    $rows = is_admin()
        ? $model->all()
        : $model->allByEmail((string) $currentUser["email"]);
} else {
    start_session();
    if (isset($_GET["email"])) {
        $guestEmail = trim((string) $_GET["email"]);
        $_SESSION["guest_lookup_email"] = $guestEmail;
    } else {
        $guestEmail = trim((string) ($_SESSION["guest_lookup_email"] ?? ""));
    }

    $rowsById = [];
    foreach (guest_ids("guest_inbound_ids") as $gid) {
        $found = $model->find($gid);
        if ($found !== false) {
            $rowsById[$gid] = $found;
        }
    }
    if (
        $guestEmail !== "" &&
        filter_var($guestEmail, FILTER_VALIDATE_EMAIL) !== false
    ) {
        foreach ($model->allByEmail($guestEmail) as $found) {
            $rowsById[(string) $found["inbound_request_id"]] = $found;
        }
    }
    $rows = array_values($rowsById);
}

page_start("Inbound Requests");
?>
<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Inbound Activity</h2>
        <p class="subtitle">Manage incoming guest and program applications.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/inbound/create",
    ) ?>'">Create Inbound</button>
</div>

<?php if ($currentUser === null): ?>
    <form method="get" action="<?= e(BASE_URL . "/inbound") ?>" class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div class="between" style="gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div class="form-input" style="flex: 1; min-width: 240px; margin-bottom: 0;">
                <label for="guest_email">Track Your Inbound Submission by Email</label>
                <div class="input-group">
                    <input type="email" id="guest_email" name="email" placeholder="Enter the email used when creating your inbound request" value="<?= e(
                        $guestEmail,
                    ) ?>">
                </div>
            </div>
            <button type="submit" class="btn-submit2" style="height: 44px;">Check Status</button>
        </div>
    </form>
<?php endif; ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Program</th>
                <th>Letter Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="6">No inbound requests.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(substr($row["inbound_request_id"], 0, 6)) ?></td>
                    <td><?= e($row["name"]) ?></td>
                    <td><?= e($row["program_name"]) ?></td>
                    <td><?= e(ucfirst($row["letter_type"])) ?></td>
                    <td><?= status_badge($row["status"]) ?></td>
                    <td>
                        <button type="button" class="btn-detail" onclick="location.href='<?= e(
                            BASE_URL .
                                "/inbound/details?id=" .
                                urlencode($row["inbound_request_id"]),
                        ) ?>'">Details</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
