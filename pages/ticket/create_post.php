<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Ticket.php";
require_once __DIR__ . "/../../models/TicketMedia.php";

require_post();
$currentUser = auth_user();

$mail =
    $currentUser === null || is_admin()
        ? trim((string) ($_POST["mail"] ?? ""))
        : (string) $currentUser["email"];
$question = trim((string) ($_POST["question"] ?? ""));
$answer = is_admin() ? trim((string) ($_POST["answer"] ?? "")) : "";
$attachment = $_FILES["attachment"] ?? null;

$backUrl = BASE_URL . "/tickets/create";

if ($mail === "") {
    fail_page("Mail is required.", $backUrl);
}

if (filter_var($mail, FILTER_VALIDATE_EMAIL) === false) {
    fail_page("Email format is invalid.", $backUrl);
}

if ($question === "") {
    fail_page("Question is required.", $backUrl);
}

$ticket = new Ticket();

try {
    $ticketId = $ticket->create(
        $mail,
        $question,
        $answer === "" ? null : $answer,
    );
} catch (Throwable $e) {
    fail_throwable($e, $backUrl);
}

$detailUrl = BASE_URL . "/tickets/details?id=" . urlencode($ticketId);

if (
    is_array($attachment) &&
    (int) ($attachment["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
) {
    try {
        $upload = save_upload($attachment, "uploads/tickets", 2 * 1024 * 1024, [
            "application/pdf" => "pdf",
            "image/jpeg" => "jpg",
            "image/png" => "png",
        ]);
    } catch (Throwable $e) {
        $ticket->delete($ticketId);
        fail_throwable($e, $backUrl);
    }

    try {
        (new TicketMedia())->create(
            $ticketId,
            str_starts_with($upload["mime"], "image/") ? "image" : "pdf",
            $upload["path"],
        );
    } catch (Throwable $e) {
        @unlink($upload["absolute"]);
        $ticket->delete($ticketId);
        fail_throwable($e, $backUrl);
    }
}

if ($currentUser === null) {
    guest_remember_id("guest_ticket_ids", $ticketId);
}

redirect("/tickets");
