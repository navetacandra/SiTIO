<?php declare(strict_types=1);

/**
 * Konfigurasi SMTP untuk mengirim email undangan PDLN.
 *
 * Contoh untuk Gmail (gunakan App Password dari Google Account -> Security):
 *   "host"       => "smtp.gmail.com",
 *   "port"       => 587,
 *   "encryption" => "tls",
 *   "username"   => "emailkamu@gmail.com",
 *   "password"   => "xxxx xxxx xxxx xxxx",
 *   "from_email" => "emailkamu@gmail.com",
 *   "from_name"  => "SiTIO PNJ",
 *
 * Jika "host" dibiarkan kosong, sistem akan menyimpan preview email HTML
 * di folder uploads/mail_previews/ agar kamu tetap bisa mengetes link ACC di localhost.
 */
return [
    "host" => (string) (getenv("SITIO_SMTP_HOST") ?: ""),
    "port" => (int) (getenv("SITIO_SMTP_PORT") ?: 587),
    "encryption" => (string) (getenv("SITIO_SMTP_ENCRYPTION") ?: "tls"), // "tls", "ssl", atau "none"
    "username" => (string) (getenv("SITIO_SMTP_USER") ?: ""),
    "password" => (string) (getenv("SITIO_SMTP_PASS") ?: ""),
    "from_email" => (string) (getenv("SITIO_SMTP_FROM") ?: "noreply@sitio.pnj.ac.id"),
    "from_name" => (string) (getenv("SITIO_SMTP_FROM_NAME") ?: "SiTIO PNJ"),
];
