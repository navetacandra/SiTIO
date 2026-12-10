<?php declare(strict_types=1);

/**
 * Generate file .docx Surat Permohonan PDLN menggunakan template asli
 * di templates/pdln_letter_template.docx tanpa mengubah struktur, kop surat,
 * layout, tabel, margin, maupun formatting dokumen aslinya.
 */

const PDLN_DOCX_W_NS = "http://schemas.openxmlformats.org/wordprocessingml/2006/main";
const PDLN_DOCX_XML_NS = "http://www.w3.org/XML/1998/namespace";

function pdln_format_date_id(?string $dateStr): string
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

/**
 * Ambil data lengkap peserta (nama, role, jabatan, NIM/NIP, jurusan, prodi)
 * dari database berdasarkan daftar user_id (mempertahankan urutan).
 *
 * @param list<string> $userIds
 * @return list<array<string, mixed>>
 */
function pdln_fetch_participants_for_doc(PDO $conn, array $userIds): array
{
    $userIds = array_values(
        array_unique(array_filter(array_map("trim", $userIds))),
    );
    if ($userIds === []) {
        return [];
    }

    $placeholders = implode(", ", array_fill(0, count($userIds), "?"));
    $stmt = $conn->prepare(
        "SELECT u.user_id, u.full_name, u.role, u.position,
            ul.nim, ul.nip,
            d.department_name,
            sp.study_program_name
        FROM users u
        LEFT JOIN user_legal ul
            ON ul.user_id = u.user_id AND ul.deleted_at IS NULL
        LEFT JOIN departments d
            ON d.department_id = u.department_id AND d.deleted_at IS NULL
        LEFT JOIN study_programs sp
            ON sp.study_program_id = u.study_program_id AND sp.deleted_at IS NULL
        WHERE u.user_id IN ({$placeholders}) AND u.deleted_at IS NULL",
    );
    $stmt->execute($userIds);

    $byId = [];
    foreach ($stmt->fetchAll() as $row) {
        $byId[(string) $row["user_id"]] = $row;
    }

    $ordered = [];
    foreach ($userIds as $id) {
        if (isset($byId[$id])) {
            $ordered[] = $byId[$id];
        }
    }

    return $ordered;
}

/**
 * Ganti teks lintas <w:t> di dalam satu paragraf <w:p> sambil mempertahankan
 * seluruh <w:rPr>, <w:tab/>, <w:pPr>, dan struktur XML aslinya.
 *
 * @param array<string, string> $replacements
 */
function pdln_docx_replace_in_paragraph(
    DOMXPath $xp,
    DOMElement $p,
    array $replacements,
): void {
    foreach ($replacements as $search => $replace) {
        if ($search === "") {
            continue;
        }

        while (true) {
            $tNodes = [];
            foreach ($xp->query(".//w:t", $p) as $node) {
                if ($node instanceof DOMElement) {
                    $tNodes[] = $node;
                }
            }
            if ($tNodes === []) {
                break;
            }

            $fullText = "";
            $spans = [];
            foreach ($tNodes as $tNode) {
                $val = $tNode->textContent;
                $len = mb_strlen($val, "UTF-8");
                $start = mb_strlen($fullText, "UTF-8");
                $fullText .= $val;
                $spans[] = [
                    "node" => $tNode,
                    "start" => $start,
                    "end" => $start + $len,
                    "text" => $val,
                ];
            }

            $pos = mb_strpos($fullText, $search, 0, "UTF-8");
            if ($pos === false) {
                break;
            }

            $matchStart = $pos;
            $matchEnd = $pos + mb_strlen($search, "UTF-8");
            $inserted = false;

            foreach ($spans as $span) {
                if ($span["end"] <= $matchStart || $span["start"] >= $matchEnd) {
                    continue;
                }

                $localStart = max(0, $matchStart - $span["start"]);
                $localEnd = min(
                    mb_strlen($span["text"], "UTF-8"),
                    $matchEnd - $span["start"],
                );

                $prefix = mb_substr($span["text"], 0, $localStart, "UTF-8");
                $suffix = mb_substr($span["text"], $localEnd, null, "UTF-8");

                $newVal = !$inserted
                    ? $prefix . $replace . $suffix
                    : $prefix . $suffix;
                $inserted = true;

                $span["node"]->nodeValue = "";
                $span["node"]->appendChild(
                    $span["node"]->ownerDocument->createTextNode($newVal),
                );
                $span["node"]->setAttributeNS(
                    PDLN_DOCX_XML_NS,
                    "xml:space",
                    "preserve",
                );
            }

            // Hindari infinite loop bila $replace mengandung $search
            if (mb_strpos($replace, $search, 0, "UTF-8") !== false) {
                break;
            }
        }
    }
}

/**
 * Isi sel tabel dengan daftar baris teks menggunakan cloning paragraf template
 * pertama di sel tersebut agar font, ukuran, warna, dan spasi 100% sama.
 *
 * @param list<string> $lines
 */
function pdln_docx_set_cell_lines(
    DOMDocument $dom,
    DOMXPath $xp,
    DOMElement $tc,
    array $lines,
): void {
    $paragraphs = [];
    foreach ($xp->query("./w:p", $tc) as $p) {
        if ($p instanceof DOMElement) {
            $paragraphs[] = $p;
        }
    }

    if ($paragraphs === []) {
        return;
    }

    /** @var DOMElement $templateP */
    $templateP = $paragraphs[0]->cloneNode(true);
    $templateRPrNode = $xp->query("./w:r/w:rPr", $templateP)->item(0);
    $templateRPr =
        $templateRPrNode !== null ? $templateRPrNode->cloneNode(true) : null;

    // Bersihkan semua run/proofErr di paragraf template, sisakan <w:pPr>
    for ($i = $templateP->childNodes->length - 1; $i >= 0; $i--) {
        $child = $templateP->childNodes->item($i);
        if (
            $child instanceof DOMElement &&
            $child->localName !== "pPr"
        ) {
            $templateP->removeChild($child);
        }
    }

    // Hapus semua paragraf lama di sel
    foreach ($paragraphs as $oldP) {
        $tc->removeChild($oldP);
    }

    if ($lines === []) {
        $lines = [""];
    }

    foreach ($lines as $line) {
        /** @var DOMElement $newP */
        $newP = $templateP->cloneNode(true);
        $r = $dom->createElementNS(PDLN_DOCX_W_NS, "w:r");
        if ($templateRPr !== null) {
            $r->appendChild($templateRPr->cloneNode(true));
        }
        $t = $dom->createElementNS(PDLN_DOCX_W_NS, "w:t");
        $t->setAttributeNS(PDLN_DOCX_XML_NS, "xml:space", "preserve");
        $t->appendChild($dom->createTextNode($line));
        $r->appendChild($t);
        $newP->appendChild($r);
        $tc->appendChild($newP);
    }
}

/**
 * Isi tabel peserta di surat dengan data peserta asli sambil mempertahankan
 * header row, lebar kolom, border, dan gaya font dari row template.
 *
 * @param list<array<string, mixed>> $participants
 */
function pdln_docx_populate_participant_table(
    DOMDocument $dom,
    DOMXPath $xp,
    DOMElement $tbl,
    array $participants,
): void {
    if ($participants === []) {
        return;
    }

    $rows = [];
    foreach ($xp->query("./w:tr", $tbl) as $tr) {
        if ($tr instanceof DOMElement) {
            $rows[] = $tr;
        }
    }

    if (count($rows) < 2) {
        return;
    }

    // Ambil row terakhir sebagai template agar style border bawah & font persis sama
    /** @var DOMElement $templateRow */
    $templateRow = $rows[count($rows) - 1]->cloneNode(true);

    // Hapus semua data row lama (sisakan header row index 0)
    for ($i = 1; $i < count($rows); $i++) {
        $tbl->removeChild($rows[$i]);
    }

    foreach ($participants as $idx => $person) {
        /** @var DOMElement $newRow */
        $newRow = $templateRow->cloneNode(true);
        $cells = [];
        foreach ($xp->query("./w:tc", $newRow) as $tc) {
            if ($tc instanceof DOMElement) {
                $cells[] = $tc;
            }
        }

        if (count($cells) < 3) {
            continue;
        }

        $name = trim((string) ($person["full_name"] ?? ""));
        $role = strtolower(trim((string) ($person["role"] ?? "")));
        $position = trim((string) ($person["position"] ?? ""));
        $nim = trim((string) ($person["nim"] ?? ""));
        $nip = trim((string) ($person["nip"] ?? ""));
        $dept = trim((string) ($person["department_name"] ?? ""));
        $prodi = trim((string) ($person["study_program_name"] ?? ""));

        $col1Lines = [$name !== "" ? $name : "(nama + gelar)"];
        if ($role === "mahasiswa" && $nim !== "") {
            $col1Lines[] = "NIM " . $nim;
        } elseif ($nip !== "") {
            $col1Lines[] = "NIP " . $nip;
        } elseif ($nim !== "") {
            $col1Lines[] = "NIM " . $nim;
        } else {
            $col1Lines[] = "NIP ….";
        }

        $col2Lines = [];
        if ($role === "struktural") {
            $col2Lines[] = $position !== "" ? $position : "Struktural";
        } elseif ($role === "dosen") {
            $col2Lines[] =
                $dept !== "" ? "Dosen Jurusan " . $dept : "Dosen";
        } elseif ($role === "mahasiswa") {
            $col2Lines[] =
                $dept !== "" ? "Mahasiswa Jurusan " . $dept : "Mahasiswa";
        } else {
            $col2Lines[] = $role !== "" ? ucfirst($role) : "Pegawai";
        }

        if ($prodi !== "") {
            $col2Lines[] = $prodi;
        }
        $col2Lines[] = "Politeknik Negeri Jakarta";

        pdln_docx_set_cell_lines($dom, $xp, $cells[0], [(string) ($idx + 1)]);
        pdln_docx_set_cell_lines($dom, $xp, $cells[1], $col1Lines);
        pdln_docx_set_cell_lines($dom, $xp, $cells[2], $col2Lines);

        $tbl->appendChild($newRow);
    }
}

/**
 * Filter child nodes <w:body> di templates/pdln_letter_template.docx untuk hanya
 * mempertahankan 1 surat yang dipilih ('menteri' | 'sekjen' | 'dirjen'), atau 'all'.
 * Tetap mempertahankan <w:sectPr> dokumen agar margin & ukuran halaman 100% utuh.
 */
function pdln_docx_filter_template_section(
    DOMElement $body,
    string $templateKey,
): void {
    $indexMap = [
        "menteri" => 0,
        "sekjen" => 1,
        "dirjen" => 2,
    ];

    if (!isset($indexMap[$templateKey])) {
        return; // "all" -> biarkan ketiga surat utuh
    }

    $targetIdx = $indexMap[$templateKey];

    /** @var list<DOMElement> $children */
    $children = [];
    foreach ($body->childNodes as $node) {
        if ($node instanceof DOMElement) {
            $children[] = $node;
        }
    }

    // Setiap surat dimulai tepat 1 paragraf sebelum kop surat <w:sdt>
    $sdtPositions = [];
    foreach ($children as $i => $el) {
        if ($el->localName === "sdt") {
            $sdtPositions[] = $i;
        }
    }

    if (count($sdtPositions) < 3) {
        return;
    }

    // Batas start-end (inklusif) tiap surat di dalam $children (tidak termasuk final sectPr)
    $lastContentIdx = count($children) - 1;
    while (
        $lastContentIdx >= 0 &&
        $children[$lastContentIdx]->localName === "sectPr"
    ) {
        $lastContentIdx--;
    }

    $starts = [
        0,
        max(0, $sdtPositions[1] - 1),
        max(0, $sdtPositions[2] - 1),
    ];
    $ends = [
        $starts[1] - 1,
        $starts[2] - 1,
        $lastContentIdx,
    ];

    $keepStart = $starts[$targetIdx];
    $keepEnd = $ends[$targetIdx];

    // Buang trailing page-break / sectPr kosong di akhir surat 1 atau surat 2 agar tidak menghasilkan halaman kosong ekstra
    $xp = new DOMXPath($body->ownerDocument);
    $xp->registerNamespace("w", PDLN_DOCX_W_NS);
    while ($keepEnd > $keepStart) {
        $el = $children[$keepEnd];
        if ($el->localName !== "p") {
            break;
        }
        $txt = trim($el->textContent);
        $hasBreak = $xp->query('.//w:br[@w:type="page"]', $el)->length > 0;
        $hasInnerSect = $xp->query('./w:pPr/w:sectPr', $el)->length > 0;
        if ($txt === "" && ($hasBreak || $hasInnerSect || $keepEnd > $sdtPositions[$targetIdx] + 2)) {
            if ($txt === "" && ($hasBreak || $hasInnerSect)) {
                $keepEnd--;
                continue;
            }
            if ($txt === "") {
                $keepEnd--;
                continue;
            }
        }
        break;
    }

    foreach ($children as $i => $el) {
        if ($el->localName === "sectPr") {
            continue;
        }
        if ($i < $keepStart || $i > $keepEnd) {
            $body->removeChild($el);
        }
    }
}

/**
 * Bangun file .docx sementara dari template asli dan kembalikan path file-nya.
 *
 * @param array{
 *     activity_name: string,
 *     activity_type?: string,
 *     dest_country: string,
 *     dest_city: string,
 *     dest_institution: string,
 *     start_date: string,
 *     end_date: string,
 *     follow_up_plan: string
 * } $data
 * @param list<array<string, mixed>> $participants
 */
function pdln_generate_docx_file(
    array $data,
    array $participants,
    string $templateKey = "all",
): string {
    $templatePath = __DIR__ . "/templates/pdln_letter_template.docx";
    if (!is_file($templatePath)) {
        throw new RuntimeException("Template DOCX PDLN tidak ditemukan.");
    }

    $tmpPath =
        rtrim(sys_get_temp_dir(), "\\/") .
        DIRECTORY_SEPARATOR .
        "pdln_doc_" .
        bin2hex(random_bytes(8)) .
        ".docx";

    if (!copy($templatePath, $tmpPath)) {
        @unlink($tmpPath);
        throw new RuntimeException("Gagal menyalin template DOCX.");
    }

    $zip = new ZipArchive();
    if ($zip->open($tmpPath) !== true) {
        @unlink($tmpPath);
        throw new RuntimeException("Gagal membuka arsip DOCX.");
    }

    $xml = $zip->getFromName("word/document.xml");
    if ($xml === false) {
        $zip->close();
        @unlink($tmpPath);
        throw new RuntimeException("word/document.xml tidak ditemukan di template.");
    }

    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = true;
    if (!$dom->loadXML($xml)) {
        $zip->close();
        @unlink($tmpPath);
        throw new RuntimeException("Gagal memproses XML dokumen.");
    }

    $xp = new DOMXPath($dom);
    $xp->registerNamespace("w", PDLN_DOCX_W_NS);

    $activityName = trim((string) ($data["activity_name"] ?? ""));
    $destInstitution = trim((string) ($data["dest_institution"] ?? ""));
    $destCity = trim((string) ($data["dest_city"] ?? ""));
    $destCountry = trim((string) ($data["dest_country"] ?? ""));
    $startDateId = pdln_format_date_id((string) ($data["start_date"] ?? ""));
    $endDateId = pdln_format_date_id((string) ($data["end_date"] ?? ""));
    $followUpPlan = trim((string) ($data["follow_up_plan"] ?? ""));
    $letterDateId = pdln_format_date_id(date("Y-m-d"));

    $cityCountry = trim(
        $destCity . ($destCity !== "" && $destCountry !== "" ? ", " : "") . $destCountry,
    );

    $departments = [];
    foreach ($participants as $p) {
        $dept = trim((string) ($p["department_name"] ?? ""));
        if ($dept !== "" && !in_array($dept, $departments, true)) {
            $departments[] = $dept;
        }
    }

    $replacements = [
        "(tanggal surat)" => $letterDateId,
    ];

    if ($destInstitution !== "") {
        $replacements["(nama institusi pengundang/tujuan)"] = $destInstitution;
    }
    if ($activityName !== "") {
        $replacements["(nama kegiatan)"] = $activityName;
    }
    if ($startDateId !== "") {
        $replacements["(tanggal awal kegiatan)"] = $startDateId;
    }
    if ($endDateId !== "") {
        $replacements["(tanggal akhir kegiatan)"] = $endDateId;
    }
    if ($cityCountry !== "") {
        $replacements["(nama kota, negara)"] = $cityCountry;
    }
    if ($followUpPlan !== "") {
        $replacements["Rencana Tindak Lanjut : …"] =
            "Rencana Tindak Lanjut : " . $followUpPlan;
    }
    if ($departments !== []) {
        $replacements["Ketua Jurusan …"] =
            "Ketua Jurusan " . implode(", ", $departments);
    }

    // 1. Filter surat yang dipilih ('menteri' | 'sekjen' | 'dirjen' | 'all') lalu isi placeholder
    $body = $xp->query("/w:document/w:body")->item(0);
    if ($body instanceof DOMElement) {
        pdln_docx_filter_template_section($body, $templateKey);
        foreach ($body->childNodes as $child) {
            if (!($child instanceof DOMElement)) {
                continue;
            }
            if ($child->localName === "p") {
                pdln_docx_replace_in_paragraph($xp, $child, $replacements);
            } elseif ($child->localName === "tbl") {
                pdln_docx_populate_participant_table(
                    $dom,
                    $xp,
                    $child,
                    $participants,
                );
            }
        }
    }

    $updatedXml = $dom->saveXML();
    if ($updatedXml === false) {
        $zip->close();
        @unlink($tmpPath);
        throw new RuntimeException("Gagal menyimpan XML dokumen.");
    }

    $zip->addFromString("word/document.xml", $updatedXml);
    $zip->close();

    return $tmpPath;
}

/**
 * Konversi file .docx hasil generate menjadi .pdf menggunakan Microsoft Word COM
 * (atau LibreOffice bila tersedia), sehingga 100% mempertahankan struktur asli.
 */
function pdln_convert_docx_to_pdf(string $docxPath): string
{
    $outDir = rtrim(sys_get_temp_dir(), "\\/");
    $baseName = pathinfo($docxPath, PATHINFO_FILENAME);
    $pdfPath = $outDir . DIRECTORY_SEPARATOR . $baseName . ".pdf";

    // 1. Coba LibreOffice bila terpasang
    $sofficeCandidates = [
        "C:\\Program Files\\LibreOffice\\program\\soffice.exe",
        "C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe",
        "/usr/bin/soffice",
        "/usr/local/bin/soffice",
    ];
    foreach ($sofficeCandidates as $soffice) {
        if (is_file($soffice)) {
            $cmd =
                escapeshellarg($soffice) .
                " --headless --convert-to pdf --outdir " .
                escapeshellarg($outDir) .
                " " .
                escapeshellarg($docxPath) .
                " 2>&1";
            exec($cmd, $out, $code);
            if ($code === 0 && is_file($pdfPath) && filesize($pdfPath) > 0) {
                return $pdfPath;
            }
        }
    }

    // 2. Windows Microsoft Word COM melalui PowerShell script
    $psScript = __DIR__ . DIRECTORY_SEPARATOR . "templates" . DIRECTORY_SEPARATOR . "docx_to_pdf.ps1";
    if (PHP_OS_FAMILY === "Windows" && is_file($psScript)) {
        $psExe = "C:\\Windows\\System32\\WindowsPowerShell\\v1.0\\powershell.exe";
        if (!is_file($psExe)) {
            $psExe = "powershell.exe";
        }
        $cmd =
            escapeshellarg($psExe) .
            " -NoProfile -NonInteractive -ExecutionPolicy Bypass -File " .
            escapeshellarg($psScript) .
            " -InputPath " .
            escapeshellarg($docxPath) .
            " -OutputPath " .
            escapeshellarg($pdfPath) .
            " 2>&1";
        $output = [];
        $exitCode = 1;
        exec($cmd, $output, $exitCode);

        if ($exitCode === 0 && is_file($pdfPath) && filesize($pdfPath) > 0) {
            return $pdfPath;
        }

        $detail = trim(implode("\n", $output));
        throw new RuntimeException(
            "Gagal mengonversi dokumen ke PDF" .
                ($detail !== "" ? ": {$detail}" : "."),
        );
    }

    throw new RuntimeException(
        "Tidak ditemukan konverter DOCX ke PDF (Microsoft Word / LibreOffice).",
    );
}

/**
 * Generate langsung menjadi file PDF sementara (file DOCX sementara otomatis dihapus).
 *
 * @param array<string, mixed> $data
 * @param list<array<string, mixed>> $participants
 */
function pdln_generate_pdf_file(
    array $data,
    array $participants,
    string $templateKey = "all",
): string {
    $docxPath = pdln_generate_docx_file($data, $participants, $templateKey);
    try {
        return pdln_convert_docx_to_pdf($docxPath);
    } finally {
        @unlink($docxPath);
    }
}
