<?php declare(strict_types=1);

/**
 * Generator PDF surat Outbound dari 4 file template terpisah di templates/outbound/:
 * - enrollment.php                (STATEMENT OF ENROLLMENT)
 * - visa_recommendation.php       (Recommendation Letter for Visa Application)
 * - passport_recommendation.php   (Rekomendasi Pembuatan Paspor)
 * - director_recommendation.php   (Director Recommendation Letter)
 */

function outbound_format_en_ordinal_date(?string $dateStr): string
{
    $dateStr = trim((string) $dateStr);
    if ($dateStr === "") {
        return "";
    }

    $ts = strtotime($dateStr);
    if ($ts === false) {
        return htmlspecialchars($dateStr, ENT_QUOTES, "UTF-8");
    }

    $month = date("F", $ts);
    $day = (int) date("j", $ts);
    $year = date("Y", $ts);

    $mod100 = $day % 100;
    if ($mod100 >= 11 && $mod100 <= 13) {
        $suffix = "th";
    } else {
        $suffix = match ($day % 10) {
            1 => "st",
            2 => "nd",
            3 => "rd",
            default => "th",
        };
    }

    return htmlspecialchars($month . " " . $day, ENT_QUOTES, "UTF-8") .
        "<sup>" .
        $suffix .
        "</sup>, " .
        htmlspecialchars($year, ENT_QUOTES, "UTF-8");
}

/**
 * Ambil data lengkap user (identitas, legal NIM/NIP/Paspor, jurusan, prodi).
 */
function outbound_fetch_user_for_doc(PDO $conn, string $userId): array|false
{
    $stmt = $conn->prepare(
        "SELECT u.user_id, u.full_name, u.email, u.role, u.position,
            u.birth_date, u.birth_location, u.admission_date,
            ul.nim, ul.nip, ul.paspor_num,
            d.department_name,
            sp.study_program_name
        FROM users u
        LEFT JOIN user_legal ul
            ON ul.user_id = u.user_id AND ul.deleted_at IS NULL
        LEFT JOIN departments d
            ON d.department_id = u.department_id AND d.deleted_at IS NULL
        LEFT JOIN study_programs sp
            ON sp.study_program_id = u.study_program_id AND sp.deleted_at IS NULL
        WHERE u.user_id = ? AND u.deleted_at IS NULL
        LIMIT 1",
    );
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function outbound_template_meta(string $letterType): array
{
    $map = [
        "enrollment" => [
            "file" => __DIR__ . "/templates/outbound/enrollment.php",
            "title" => "Statement of Enrollment",
            "prefix" => "Statement_of_Enrollment",
        ],
        "visa_recommendation" => [
            "file" => __DIR__ . "/templates/outbound/visa_recommendation.php",
            "title" => "Recommendation Letter for Visa Application",
            "prefix" => "Visa_Recommendation_Letter",
        ],
        "passport_recommendation" => [
            "file" => __DIR__ . "/templates/outbound/passport_recommendation.php",
            "title" => "Rekomendasi Pembuatan Paspor",
            "prefix" => "Rekomendasi_Pembuatan_Paspor",
        ],
        "director_recommendation" => [
            "file" => __DIR__ . "/templates/outbound/director_recommendation.php",
            "title" => "Director Recommendation Letter",
            "prefix" => "Director_Recommendation_Letter",
        ],
    ];

    if (!isset($map[$letterType])) {
        throw new InvalidArgumentException("Template letter type tidak valid.");
    }

    return $map[$letterType];
}

/**
 * Render HTML surat Outbound sesuai letter_type.
 *
 * @param array<string, mixed> $user
 * @param array<string, mixed> $program
 * @param array<string, string> $data
 */
function outbound_render_letter_html(
    string $letterType,
    array $user,
    array $program,
    array $data,
): string {
    $meta = outbound_template_meta($letterType);
    if (!is_file($meta["file"])) {
        throw new RuntimeException("File template outbound tidak ditemukan.");
    }

    $logoPath = __DIR__ . "/templates/pnj_logo.jpg";
    $logoDataUri = "";
    if (is_file($logoPath)) {
        $raw = file_get_contents($logoPath);
        if ($raw !== false) {
            $logoDataUri = "data:image/jpeg;base64," . base64_encode($raw);
        }
    }

    $e = static fn(mixed $v): string => htmlspecialchars(
        (string) $v,
        ENT_QUOTES,
        "UTF-8",
    );
    $fmtEnDate = static fn(?string $d): string => outbound_format_en_ordinal_date(
        $d,
    );

    ob_start();
    require $meta["file"];
    $bodyHtml = (string) ob_get_clean();

    $docTitle = $meta["title"];

    ob_start();
    require __DIR__ . "/templates/outbound/_layout.php";
    return (string) ob_get_clean();
}

/**
 * Konversi HTML surat Outbound ke file PDF sementara menggunakan headless Chrome/Edge.
 */
function outbound_convert_html_to_pdf(string $html): string
{
    $tmpDir = rtrim(sys_get_temp_dir(), "\\/");
    $base = "outbound_doc_" . bin2hex(random_bytes(8));
    $htmlPath = $tmpDir . DIRECTORY_SEPARATOR . $base . ".html";
    $pdfPath = $tmpDir . DIRECTORY_SEPARATOR . $base . ".pdf";
    $profileDir = $tmpDir . DIRECTORY_SEPARATOR . $base . "_profile";

    if (file_put_contents($htmlPath, $html) === false) {
        throw new RuntimeException("Gagal menulis file HTML sementara.");
    }

    $browsers = [
        "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
        "C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe",
        "C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe",
        "C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe",
        "/usr/bin/google-chrome",
        "/usr/bin/chromium",
        "/usr/bin/chromium-browser",
    ];

    $browserExe = null;
    foreach ($browsers as $candidate) {
        if (is_file($candidate)) {
            $browserExe = $candidate;
            break;
        }
    }

    try {
        if ($browserExe === null) {
            throw new RuntimeException(
                "Tidak ditemukan browser headless (Chrome/Edge) untuk konversi PDF.",
            );
        }

        $fileUrl =
            "file:///" . str_replace("\\", "/", ltrim($htmlPath, "/"));

        $cmd =
            escapeshellarg($browserExe) .
            " --headless=new --disable-gpu --no-sandbox --disable-crash-reporter" .
            " --no-first-run --no-default-browser-check" .
            " --user-data-dir=" .
            escapeshellarg($profileDir) .
            " --no-pdf-header-footer" .
            " --print-to-pdf=" .
            escapeshellarg($pdfPath) .
            " " .
            escapeshellarg($fileUrl) .
            " 2>&1";

        $output = [];
        $code = 1;
        exec($cmd, $output, $code);

        if (!is_file($pdfPath) || filesize($pdfPath) === 0) {
            $detail = trim(implode("\n", $output));
            throw new RuntimeException(
                "Gagal mengonversi surat outbound ke PDF" .
                    ($detail !== "" ? ": {$detail}" : "."),
            );
        }

        return $pdfPath;
    } finally {
        @unlink($htmlPath);
        if (is_dir($profileDir)) {
            outbound_rmdir_recursive($profileDir);
        }
    }
}

function outbound_rmdir_recursive(string $dir): void
{
    $items = @scandir($dir);
    if (!is_array($items)) {
        return;
    }
    foreach ($items as $item) {
        if ($item === "." || $item === "..") {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path) && !is_link($path)) {
            outbound_rmdir_recursive($path);
        } else {
            @unlink($path);
        }
    }
    @rmdir($dir);
}

/**
 * Generate langsung menjadi file PDF sementara untuk template Outbound.
 *
 * @param array<string, mixed> $user
 * @param array<string, mixed> $program
 * @param array<string, string> $data
 */
function outbound_generate_pdf_file(
    string $letterType,
    array $user,
    array $program,
    array $data,
): string {
    $html = outbound_render_letter_html($letterType, $user, $program, $data);
    return outbound_convert_html_to_pdf($html);
}
