<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Ticket.php";

<<<<<<< HEAD
$currentUser = require_auth();
$ticket = new Ticket();
$rows = is_admin()
    ? $ticket->all()
    : $ticket->allByMail((string) $currentUser["email"]);
=======
$user = require_auth();
$ticket = new Ticket();
$rows = is_admin() ? $ticket->all() : $ticket->allForMail($user["email"]);
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239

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
