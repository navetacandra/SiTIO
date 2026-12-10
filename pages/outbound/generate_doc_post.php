<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../outbound_pdf_generator.php";
require_once __DIR__ . "/../../models/OutboundRequest.php";
require_once __DIR__ . "/../../models/Program.php";

$currentUser = require_auth();
$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($method === "POST") {
    $back = BASE_URL . "/outbound/create";
    $userId = is_admin()
        ? trim((string) ($_POST["user_id"] ?? ""))
        : (string) $currentUser["user_id"];
    $data = [
        "academic_year" => trim((string) ($_POST["academic_year"] ?? "")),
        "semester" => trim((string) ($_POST["semester"] ?? "")),
        "go_as" => trim((string) ($_POST["go_as"] ?? "")),
        "program_id" => trim((string) ($_POST["program_id"] ?? "")),
        "letter_type" => trim((string) ($_POST["letter_type"] ?? "")),
    ];

    if ($userId === "") {
        fail_page("Pilih user terlebih dahulu.", $back);
    }

    foreach ($data as $value) {
        if ($value === "") {
            fail_page(
                "Lengkapi seluruh field Applicant dan Program sebelum generate surat PDF.",
                $back,
            );
        }
    }

    if (!in_array($data["letter_type"], OutboundRequest::LETTER_TYPES, true)) {
        fail_page("Letter type is invalid.", $back);
    }

    $user = outbound_fetch_user_for_doc($conn, $userId);
    if ($user === false) {
        fail_page("User is invalid.", $back);
    }

    $program = (new Program())->find($data["program_id"]);
    if ($program === false || $program["program_type"] !== "outbound") {
        fail_page("Program is invalid.", $back);
    }
} else {
    $id = trim((string) ($_GET["id"] ?? ""));
    if ($id === "") {
        fail_page("Outbound request ID is required.", BASE_URL . "/outbound");
    }

    $row = (new OutboundRequest())->find($id);
    if ($row === false) {
        abort_http(404);
    }

    if (
        !is_admin() &&
        (string) $row["user_id"] !== (string) $currentUser["user_id"]
    ) {
        abort_http(403);
    }

    $back = BASE_URL . "/outbound/details?id=" . urlencode($id);
    $user = outbound_fetch_user_for_doc($conn, (string) $row["user_id"]);
    if ($user === false) {
        fail_page("User not found.", $back);
    }

    $program = (new Program())->find((string) $row["program_id"]);
    if ($program === false) {
        fail_page("Program not found.", $back);
    }

    $data = [
        "academic_year" => (string) $row["academic_year"],
        "semester" => (string) $row["semester"],
        "go_as" => (string) $row["go_as"],
        "program_id" => (string) $row["program_id"],
        "letter_type" => (string) $row["letter_type"],
    ];
}

$pdfPath = "";
try {
    $pdfPath = outbound_generate_pdf_file(
        $data["letter_type"],
        $user,
        $program,
        $data,
    );
    $meta = outbound_template_meta($data["letter_type"]);
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

$nameSlug =
    preg_replace("/[^A-Za-z0-9_-]+/", "_", (string) $user["full_name"]) ?:
    "Outbound";
$nameSlug = trim($nameSlug, "_");
if (strlen($nameSlug) > 40) {
    $nameSlug = substr($nameSlug, 0, 40);
}
$fileName = $meta["prefix"] . "_" . $nameSlug . ".pdf";

header("Content-Type: application/pdf");
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header("Content-Length: " . (string) filesize($pdfPath));
header("Cache-Control: private, max-age=0, must-revalidate");
readfile($pdfPath);
@unlink($pdfPath);
exit();
