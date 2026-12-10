<?php declare(strict_types=1);

require_once __DIR__ . "/outbound_pdf_generator.php";

/**
 * Generator PDF surat Inbound dari 2 file template terpisah di templates/inbound/:
 * - warranty.php (SP Penjamin - Inbound.pdf)
 * - exchange.php (Izin Belajar - Inbound.pdf)
 */

function inbound_format_id_date(?string $dateStr): string
{
    $dateStr = trim((string) $dateStr);
    if ($dateStr === "") {
        return "";
    }

    $ts = strtotime($dateStr);
    if ($ts === false) {
        return $dateStr;
    }

    $months = [
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember",
    ];

    $day = (int) date("j", $ts);
    $month = $months[(int) date("n", $ts)] ?? date("F", $ts);
    $year = date("Y", $ts);

    return "{$day} {$month} {$year}";
}

function inbound_format_duration(?string $startAt, ?string $endAt): string
{
    $startAt = trim((string) $startAt);
    $endAt = trim((string) $endAt);
    if ($startAt === "" || $endAt === "") {
        return "-";
    }

    try {
        $start = new DateTimeImmutable($startAt);
        $end = new DateTimeImmutable($endAt);
        if ($end < $start) {
            return "-";
        }
        $diff = $start->diff($end);
        $months = $diff->y * 12 + $diff->m;
        if ($months > 0) {
            if ($diff->d >= 15) {
                $months++;
            }
            return $months . " Bulan";
        }
        $days = max(1, (int) $diff->days);
        return $days . " Hari";
    } catch (Throwable) {
        return "-";
    }
}

function inbound_template_meta(string $letterType): array
{
    $map = [
        "warranty" => [
            "file" => __DIR__ . "/templates/inbound/warranty.php",
            "title" => "Surat Pernyataan Penjamin",
            "prefix" => "SP_Penjamin_Inbound",
        ],
        "exchange" => [
            "file" => __DIR__ . "/templates/inbound/exchange.php",
            "title" => "Permohonan Izin Belajar Mahasiswa Asing",
            "prefix" => "Izin_Belajar_Inbound",
        ],
    ];

    if (!isset($map[$letterType])) {
        throw new InvalidArgumentException("Template letter type inbound tidak valid.");
    }

    return $map[$letterType];
}

/**
 * Render HTML surat Inbound sesuai letter_type.
 *
 * @param array<string, string> $data
 * @param array<string, mixed> $program
 */
function inbound_render_letter_html(
    string $letterType,
    array $data,
    array $program,
): string {
    $meta = inbound_template_meta($letterType);
    if (!is_file($meta["file"])) {
        throw new RuntimeException("File template inbound tidak ditemukan.");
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
    $fmtIdDate = static fn(?string $d): string => inbound_format_id_date($d);
    $fmtDuration = static fn(?string $s, ?string $end): string => inbound_format_duration(
        $s,
        $end,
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
 * Generate langsung menjadi file PDF sementara untuk template Inbound.
 *
 * @param array<string, string> $data
 * @param array<string, mixed> $program
 */
function inbound_generate_pdf_file(
    string $letterType,
    array $data,
    array $program,
): string {
    $html = inbound_render_letter_html($letterType, $data, $program);
    return outbound_convert_html_to_pdf($html);
}
