<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../inbound_pdf_generator.php";
require_once __DIR__ . "/../../models/InboundRequest.php";
require_once __DIR__ . "/../../models/Program.php";

$currentUser = auth_user();
$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($method === "POST") {
    $back = BASE_URL . "/inbound/create";
    $data = [
        "email" =>
            $currentUser === null || is_admin()
                ? trim((string) ($_POST["email"] ?? ""))
                : (string) $currentUser["email"],
        "name" => trim((string) ($_POST["name"] ?? "")),
        "birth_date" => trim((string) ($_POST["birth_date"] ?? "")),
        "birth_location" => trim((string) ($_POST["birth_location"] ?? "")),
        "gender" => trim((string) ($_POST["gender"] ?? "")),
        "nationality" => trim((string) ($_POST["nationality"] ?? "")),
        "residential_address" => trim(
            (string) ($_POST["residential_address"] ?? ""),
        ),
        "dest_address" => trim((string) ($_POST["dest_address"] ?? "")),
        "paspor_num" => trim((string) ($_POST["paspor_num"] ?? "")),
        "paspor_exp" => trim((string) ($_POST["paspor_exp"] ?? "")),
        "letter_type" => trim((string) ($_POST["letter_type"] ?? "")),
        "program_id" => trim((string) ($_POST["program_id"] ?? "")),
    ];

    foreach ($data as $value) {
        if ($value === "") {
            fail_page(
                "Lengkapi seluruh field Applicant dan Program sebelum generate surat PDF.",
                $back,
            );
        }
    }

    if (!in_array($data["gender"], InboundRequest::GENDERS, true)) {
        fail_page("Gender is invalid.", $back);
    }

    if (!in_array($data["letter_type"], InboundRequest::LETTER_TYPES, true)) {
        fail_page("Letter type is invalid.", $back);
    }

    $program = (new Program())->find($data["program_id"]);
    if ($program === false || $program["program_type"] !== "inbound") {
        fail_page("Program is invalid.", $back);
    }
} else {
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

    $back = BASE_URL . "/inbound/details?id=" . urlencode($id);
    $program = (new Program())->find((string) $row["program_id"]);
    if ($program === false) {
        fail_page("Program not found.", $back);
    }

    $data = [
        "email" => (string) $row["email"],
        "name" => (string) $row["name"],
        "birth_date" => (string) $row["birth_date"],
        "birth_location" => (string) $row["birth_location"],
        "gender" => (string) ($row["gender"] ?? ""),
        "nationality" => (string) ($row["nationality"] ?? ""),
        "residential_address" => (string) $row["residential_address"],
        "dest_address" => (string) $row["dest_address"],
        "paspor_num" => (string) $row["paspor_num"],
        "paspor_exp" => (string) $row["paspor_exp"],
        "letter_type" => (string) $row["letter_type"],
        "program_id" => (string) $row["program_id"],
    ];
}

$pdfPath = "";
try {
    $pdfPath = inbound_generate_pdf_file($data["letter_type"], $data, $program);
    $meta = inbound_template_meta($data["letter_type"]);
} catch (Throwable $e) {
    fail_page($e->getMessage(), $back);
}

$nameSlug = preg_replace("/[^A-Za-z0-9_-]+/", "_", $data["name"]) ?: "Inbound";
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
