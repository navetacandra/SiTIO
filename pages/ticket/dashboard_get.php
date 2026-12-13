<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Ticket.php";

$currentUser = auth_user();
$ticket = new Ticket();
$guestEmail = "";

if ($currentUser !== null) {
    $rows = is_admin()
        ? $ticket->all()
        : $ticket->allByMail((string) $currentUser["email"]);
} else {
    start_session();
    if (isset($_GET["email"])) {
        $guestEmail = trim((string) $_GET["email"]);
        $_SESSION["guest_lookup_email"] = $guestEmail;
    } else {
        $guestEmail = trim((string) ($_SESSION["guest_lookup_email"] ?? ""));
    }

    $rowsById = [];
    foreach (guest_ids("guest_ticket_ids") as $gid) {
        $found = $ticket->find($gid);
        if ($found !== false) {
            $rowsById[$gid] = $found;
        }
    }
    if (
        $guestEmail !== "" &&
        filter_var($guestEmail, FILTER_VALIDATE_EMAIL) !== false
    ) {
        foreach ($ticket->allByMail($guestEmail) as $found) {
            $rowsById[(string) $found["ticket_id"]] = $found;
        }
    }
    $rows = array_values($rowsById);
}

$title = "Tickets";
$active = "tickets";
require __DIR__ . "/../_layouts/header.php";
?>

<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Support Tickets</h2>
        <p class="subtitle">Manage tickets for support and enquiries</p>
    </div>
    <button type="button" class="btn-create" onclick="window.location.href='<?= e(
        BASE_URL . "/tickets/create",
    ) ?>'">Create Tickets</button>
</div>

<?php if ($currentUser === null): ?>
    <form method="get" action="<?= e(BASE_URL . "/tickets") ?>" class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div class="between" style="gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div class="form-input" style="flex: 1; min-width: 240px; margin-bottom: 0;">
                <label for="guest_email">Check Your Support Tickets by Email</label>
                <div class="input-group">
                    <input type="email" id="guest_email" name="email" placeholder="Enter the email used when submitting your ticket" value="<?= e(
                        $guestEmail,
                    ) ?>">
                </div>
            </div>
            <button type="submit" class="btn-submit2" style="height: 44px;">Check Tickets</button>
        </div>
    </form>
<?php endif; ?>

<div class="table-container" style="width: 100%">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr>
                    <td colspan="5">No tickets.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <?php $answered =
                    trim((string) ($row["answer"] ?? "")) !== ""; ?>
                <?php
                $ticketId = (string) $row["ticket_id"];
                $detailUrl =
                    BASE_URL . "/tickets/details?id=" . urlencode($ticketId);
                $markDoneUrl = $detailUrl . "&focus=answer";
                ?>
                <tr>
                    <td>#<?= e(substr($ticketId, 0, 8)) ?></td>
                    <td><?= e($row["question"]) ?></td>
                    <td><?= e($row["mail"]) ?></td>
                    <td>
                        <span class="badge <?= $answered
                            ? "approved"
                            : "pending" ?>"><?= $answered
    ? "Done"
    : "Pending" ?></span>
                    </td>
                    <td>
                        <button type="button" class="btn-detail" onclick="window.location.href='<?= e(
                            $detailUrl,
                        ) ?>'">Details</button>
                        <?php if (!$answered && is_admin()): ?>
                            <button type="button" class="btn-markdone" onclick="window.location.href='<?= e(
                                $markDoneUrl,
                            ) ?>'">Mark Done</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . "/../_layouts/footer.php"; ?>
