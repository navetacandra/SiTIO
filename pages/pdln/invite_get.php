<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/PDLNParticipant.php";

$token = trim((string) ($_GET["token"] ?? ""));
$invite = $token !== "" ? (new PDLNParticipant())->findByToken($token) : false;
$loggedInUser = auth_user();
$wrongAccount =
    $invite !== false &&
    $loggedInUser !== null &&
    !is_admin() &&
    (string) $loggedInUser["user_id"] !== (string) $invite["user_id"];

$destination =
    $invite !== false
        ? trim(
            ($invite["dest_institution"] ?? "") .
                ", " .
                ($invite["dest_city"] ?? "") .
                ", " .
                ($invite["dest_country"] ?? ""),
            ", ",
        )
        : "";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Undangan Tim PDLN - SiTIO PNJ</title>
    <link rel="stylesheet" href="<?= e(BASE_URL . "/style.css") ?>">
    <link rel="icon" type="image/png" href="<?= e(BASE_URL . "/logo.png") ?>">
</head>
<body style="background: var(--bg); min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="width: 100%; max-width: 640px;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <img src="<?= e(BASE_URL . "/logo.png") ?>" alt="SiTIO PNJ" style="width: 44px; height: 44px;">
            <div>
                <div style="font-size: 1.25rem; font-weight: 800; color: var(--green);">SiTIO PNJ</div>
                <div style="font-size: 0.75rem; color: var(--gray);">Sistem Terpusat International Office</div>
            </div>
        </div>

        <div class="card3" style="background: var(--white); box-shadow: var(--shadow); padding: 1.75rem 2rem;">
            <?php if ($invite === false): ?>
                <div class="title-container">
                    <h2 class="title">Undangan Tidak Ditemukan</h2>
                    <p class="subtitle2">Tautan undangan tidak valid atau pengajuan PDLN sudah dihapus.</p>
                </div>
                <div class="input-box3">
                    <a href="<?= e(BASE_URL . "/login") ?>" class="btn-submit" style="text-decoration: none;">Ke Halaman Login</a>
                </div>
            <?php else: ?>
                <?php
                $status = (string) $invite["invite_status"];
                $badgeClass =
                    $status === "accepted"
                        ? "approved"
                        : ($status === "declined"
                            ? "rejected"
                            : "revision");
                $badgeLabel =
                    $status === "accepted"
                        ? "Accepted"
                        : ($status === "declined"
                            ? "Declined"
                            : "Waiting ACC");
                ?>
                <div class="title-container">
                    <div class="details-title">
                        <h2 class="title" style="margin: 0;">Undangan Tim PDLN</h2>
                        <span class="badge <?= e($badgeClass) ?>"><?= e(
    $badgeLabel,
) ?></span>
                    </div>
                    <p class="subtitle2">
                        Diundang oleh <strong><?= e(
                            $invite["creator_name"],
                        ) ?></strong> untuk akun <strong><?= e(
     $invite["invitee_name"],
 ) ?></strong> (<?= e($invite["invitee_email"]) ?>)
                    </p>
                </div>

                <div class="card-detail" style="width: 100%; padding: 1.25rem 1.5rem;">
                    <div style="padding-bottom: 1rem;">
                        <p class="content-title">ACTIVITY NAME</p>
                        <p class="content-body" style="font-weight: 600;"><?= e(
                            $invite["activity_name"],
                        ) ?></p>
                    </div>
                    <div style="padding-bottom: 1rem;">
                        <p class="content-title">DESTINATION</p>
                        <p class="content-body" style="font-weight: 500;"><?= e(
                            $destination,
                        ) ?></p>
                    </div>
                    <div class="input-cols" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
                        <div>
                            <p class="content-title">START DATE</p>
                            <p class="content-body" style="font-weight: 500;"><?= date_display(
                                $invite["start_date"],
                            ) ?></p>
                        </div>
                        <div>
                            <p class="content-title">END DATE</p>
                            <p class="content-body" style="font-weight: 500;"><?= date_display(
                                $invite["end_date"],
                            ) ?></p>
                        </div>
                    </div>
                </div>

                <?php if ($status === "pending"): ?>
                    <?php if ($wrongAccount): ?>
                        <p style="margin-top: 1rem; font-size: 0.875rem; color: var(--red);">
                            Anda sedang login sebagai <strong><?= e(
                                $loggedInUser["email"],
                            ) ?></strong>, sedangkan undangan ini ditujukan untuk <strong><?= e(
     $invite["invitee_email"],
 ) ?></strong>. Silakan logout terlebih dahulu atau login dengan akun yang sesuai.
                        </p>
                    <?php else: ?>
                        <p style="margin-top: 1rem; font-size: 0.875rem; color: var(--gray);">
                            Dengan menekan <strong>Accept &amp; Join Team</strong>, Anda resmi masuk ke tim PDLN ini dan dapat melihat detailnya di akun SiTIO Anda.
                        </p>
                        <form method="post" action="<?= e(
                            BASE_URL . "/pdln/invite",
                        ) ?>" class="input-box3">
                            <input type="hidden" name="token" value="<?= e(
                                $token,
                            ) ?>">
                            <button type="submit" name="decision" value="accepted" class="btn-submit">Accept &amp; Join Team</button>
                            <button type="submit" name="decision" value="declined" class="btn-delete" style="padding: 13px 16px; border-radius: 8px;">Decline</button>
                        </form>
                    <?php endif; ?>
                <?php elseif ($status === "accepted"): ?>
                    <p style="margin-top: 1rem; font-size: 0.875rem; color: var(--green); font-weight: 500;">
                        Anda sudah menyetujui (ACC) undangan ini dan resmi tergabung di dalam tim PDLN.
                    </p>
                    <div class="input-box3">
                        <a href="<?= e(
                            BASE_URL .
                                "/pdln/details?id=" .
                                urlencode((string) $invite["pdln_id"]),
                        ) ?>" class="btn-submit" style="text-decoration: none;">Lihat Detail PDLN</a>
                        <a href="<?= e(BASE_URL . "/dashboard") ?>" class="back">Ke Dashboard</a>
                    </div>
                <?php else: ?>
                    <p style="margin-top: 1rem; font-size: 0.875rem; color: var(--red); font-weight: 500;">
                        Anda telah menolak undangan tim PDLN ini.
                    </p>
                    <div class="input-box3">
                        <a href="<?= e(BASE_URL . "/dashboard") ?>" class="back">Ke Dashboard</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
