<?php declare(strict_types=1);

/**
 * Bangun base URL absolut (http://localhost/SiTIO) untuk link di dalam email.
 */
function sitio_app_url(string $path = ""): string
{
    $https =
        (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ||
        (int) ($_SERVER["SERVER_PORT"] ?? 80) === 443;
    $scheme = $https ? "https" : "http";
    $host = (string) ($_SERVER["HTTP_HOST"] ?? "localhost");
    $base = defined("BASE_URL") ? BASE_URL : "/SiTIO";

    return $scheme . "://" . $host . rtrim($base, "/") . "/" . ltrim($path, "/");
}

function sitio_mail_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $path = __DIR__ . "/mail_config.php";
    $loaded = is_file($path) ? require $path : [];
    return $config = is_array($loaded) ? $loaded : [];
}

/**
 * Kirim email HTML lewat SMTP (pure PHP, tanpa library tambahan).
 * Jika SMTP belum diisi, simpan preview HTML di uploads/mail_previews/.
 *
 * @return array{sent: bool, mode: string, preview_path: ?string, error: ?string}
 */
function sitio_send_mail(
    string $toEmail,
    string $toName,
    string $subject,
    string $htmlBody,
): array {
    $cfg = sitio_mail_config();
    $host = trim((string) ($cfg["host"] ?? ""));
    $port = (int) ($cfg["port"] ?? 587);
    $encryption = strtolower(trim((string) ($cfg["encryption"] ?? "tls")));
    $username = trim((string) ($cfg["username"] ?? ""));
    $password = (string) ($cfg["password"] ?? "");
    $fromEmail = trim((string) ($cfg["from_email"] ?? "noreply@sitio.pnj.ac.id"));
    $fromName = trim((string) ($cfg["from_name"] ?? "SiTIO PNJ"));

    $previewPath = sitio_save_mail_preview($toEmail, $subject, $htmlBody);

    if ($host === "") {
        return [
            "sent" => false,
            "mode" => "preview_only",
            "preview_path" => $previewPath,
            "error" => null,
        ];
    }

    try {
        sitio_smtp_send(
            $host,
            $port,
            $encryption,
            $username,
            $password,
            $fromEmail,
            $fromName,
            $toEmail,
            $toName,
            $subject,
            $htmlBody,
        );

        return [
            "sent" => true,
            "mode" => "smtp",
            "preview_path" => $previewPath,
            "error" => null,
        ];
    } catch (Throwable $e) {
        error_log("[SiTIO Mail] Failed sending to {$toEmail}: " . $e->getMessage());
        return [
            "sent" => false,
            "mode" => "smtp_error",
            "preview_path" => $previewPath,
            "error" => $e->getMessage(),
        ];
    }
}

function sitio_save_mail_preview(
    string $toEmail,
    string $subject,
    string $htmlBody,
): ?string {
    $dir = __DIR__ . "/uploads/mail_previews";
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return null;
    }

    $safeEmail = preg_replace("/[^a-zA-Z0-9._-]+/", "_", $toEmail) ?: "user";
    $fileName = date("Ymd_His") . "_" . $safeEmail . "_" . bin2hex(random_bytes(3)) . ".html";
    $fullPath = $dir . "/" . $fileName;

    $wrapper =
        "<!-- To: " .
        htmlspecialchars($toEmail, ENT_QUOTES, "UTF-8") .
        " | Subject: " .
        htmlspecialchars($subject, ENT_QUOTES, "UTF-8") .
        " -->\n" .
        $htmlBody;

    if (@file_put_contents($fullPath, $wrapper) === false) {
        return null;
    }

    return "uploads/mail_previews/" . $fileName;
}

function sitio_smtp_send(
    string $host,
    int $port,
    string $encryption,
    string $username,
    string $password,
    string $fromEmail,
    string $fromName,
    string $toEmail,
    string $toName,
    string $subject,
    string $htmlBody,
): void {
    $remote = ($encryption === "ssl" ? "ssl://" : "tcp://") . $host . ":" . $port;
    $context = stream_context_create([
        "ssl" => [
            "verify_peer" => true,
            "verify_peer_name" => true,
            "allow_self_signed" => false,
        ],
    ]);

    $socket = @stream_socket_client(
        $remote,
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT,
        $context,
    );

    if (!is_resource($socket)) {
        throw new RuntimeException("SMTP connect failed: {$errstr} ({$errno})");
    }

    stream_set_timeout($socket, 15);

    $read = static function () use ($socket): string {
        $response = "";
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) < 4 || $line[3] === " ") {
                break;
            }
        }
        return $response;
    };

    $expect = static function (array $codes) use ($read): string {
        $resp = $read();
        $code = (int) substr($resp, 0, 3);
        if (!in_array($code, $codes, true)) {
            throw new RuntimeException("SMTP error: " . trim($resp));
        }
        return $resp;
    };

    $cmd = static function (string $command, array $codes) use (
        $socket,
        $expect,
    ): string {
        fwrite($socket, $command . "\r\n");
        return $expect($codes);
    };

    try {
        $expect([220]);
        $ehloHost = gethostname() ?: "localhost";
        $cmd("EHLO {$ehloHost}", [250]);

        if ($encryption === "tls") {
            $cmd("STARTTLS", [220]);
            if (
                !stream_socket_enable_crypto(
                    $socket,
                    true,
                    STREAM_CRYPTO_METHOD_TLS_CLIENT,
                )
            ) {
                throw new RuntimeException("Failed to enable TLS encryption.");
            }
            $cmd("EHLO {$ehloHost}", [250]);
        }

        if ($username !== "") {
            $cmd("AUTH LOGIN", [334]);
            $cmd(base64_encode($username), [334]);
            $cmd(base64_encode($password), [235]);
        }

        $cmd("MAIL FROM:<{$fromEmail}>", [250]);
        $cmd("RCPT TO:<{$toEmail}>", [250, 251]);
        $cmd("DATA", [354]);

        $encodedSubject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
        $encodedFrom = "=?UTF-8?B?" . base64_encode($fromName) . "?=";
        $encodedTo = "=?UTF-8?B?" . base64_encode($toName) . "?=";

        $headers = [
            "Date: " . date("r"),
            "From: {$encodedFrom} <{$fromEmail}>",
            "To: {$encodedTo} <{$toEmail}>",
            "Subject: {$encodedSubject}",
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
            "Content-Transfer-Encoding: base64",
        ];

        $body = chunk_split(base64_encode($htmlBody));
        $payload = implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.";

        fwrite($socket, $payload . "\r\n");
        $expect([250]);
        $cmd("QUIT", [221, 250]);
    } finally {
        fclose($socket);
    }
}

/**
 * Kirim email undangan PDLN ke peserta yang baru di-invite.
 */
function send_pdln_invite_email(array $invite, array $pdln, array $creator): array
{
    $inviteeName = (string) ($invite["full_name"] ?? "Peserta");
    $inviteeEmail = (string) ($invite["email"] ?? "");
    $token = (string) ($invite["invite_token"] ?? "");
    $activityName = (string) ($pdln["activity_name"] ?? "PDLN");
    $destination = trim(
        ($pdln["dest_institution"] ?? "") .
            ", " .
            ($pdln["dest_city"] ?? "") .
            ", " .
            ($pdln["dest_country"] ?? ""),
        ", ",
    );
    $startDate = (string) ($pdln["start_date"] ?? "-");
    $endDate = (string) ($pdln["end_date"] ?? "-");
    $creatorName = (string) ($creator["full_name"] ?? "Pengaju PDLN");

    $inviteUrl = sitio_app_url("pdln/invite?token=" . urlencode($token));

    $e = static fn(string $v): string => htmlspecialchars(
        $v,
        ENT_QUOTES,
        "UTF-8",
    );

    $subject = "[SiTIO PNJ] Undangan Tim PDLN: {$activityName}";

    $html =
        '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>' .
        $e($subject) .
        "</title></head>" .
        '<body style="margin:0;padding:24px;background:#f0f0f0;font-family:Inter,Arial,sans-serif;color:#111827;">' .
        '<div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:10px;border:1px solid #e1e1e1;overflow:hidden;">' .
        '<div style="background:#064e3b;color:#ffffff;padding:20px 24px;">' .
        '<div style="font-size:18px;font-weight:700;">SiTIO PNJ</div>' .
        '<div style="font-size:12px;opacity:0.85;margin-top:2px;">Sistem Terpusat International Office</div>' .
        "</div>" .
        '<div style="padding:24px;">' .
        '<h2 style="margin:0 0 12px;font-size:18px;color:#064e3b;">Undangan Bergabung ke Tim PDLN</h2>' .
        '<p style="margin:0 0 16px;font-size:14px;line-height:1.6;">Halo <strong>' .
        $e($inviteeName) .
        "</strong>,<br>" .
        "<strong>" .
        $e($creatorName) .
        "</strong> mengundang Anda untuk bergabung sebagai peserta pada pengajuan PDLN berikut:</p>" .
        '<div style="background:#f4f4f4;border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:13px;line-height:1.7;">' .
        "<div><strong>Kegiatan:</strong> " .
        $e($activityName) .
        "</div>" .
        "<div><strong>Tujuan:</strong> " .
        $e($destination) .
        "</div>" .
        "<div><strong>Tanggal:</strong> " .
        $e($startDate) .
        " s/d " .
        $e($endDate) .
        "</div>" .
        "</div>" .
        '<p style="margin:0 0 20px;font-size:14px;line-height:1.6;">Anda baru akan tercatat resmi di dalam tim setelah menyetujui (ACC) undangan ini melalui tombol di bawah:</p>' .
        '<div style="margin-bottom:20px;">' .
        '<a href="' .
        $e($inviteUrl) .
        '" style="display:inline-block;background:#059669;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:600;font-size:14px;">Buka &amp; Konfirmasi Undangan</a>' .
        "</div>" .
        '<p style="margin:0;font-size:12px;color:#64748b;word-break:break-all;">Atau salin tautan ini ke browser Anda:<br><a href="' .
        $e($inviteUrl) .
        '" style="color:#064e3b;">' .
        $e($inviteUrl) .
        "</a></p>" .
        "</div></div></body></html>";

    return sitio_send_mail($inviteeEmail, $inviteeName, $subject, $html);
}
