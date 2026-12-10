<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/UserLegal.php";

$user = require_auth();
$legal = (new UserLegal())->find($user["user_id"]);

page_start("Profile");
?>
<?php
$legalFields = ["nik", "nim", "nip", "paspor_num", "ktp", "paspor"];
$completedSteps = 0;
foreach ($legalFields as $field) {
    if ($legal !== false && trim((string) ($legal[$field] ?? "")) !== "") {
        $completedSteps++;
    }
}
$totalSteps = count($legalFields);
$progressPercent = (int) round(($completedSteps / $totalSteps) * 100);
?>
<div class="card" style="padding: 1.25rem 1.75rem 1.5rem;">
    <div class="title-container" style="margin-bottom: 1rem;">
        <h3 class="title"><?= e($user["full_name"]) ?></h3>
        <p class="subtitle2"><?= e(
            $user["email"] . " - " . strtoupper($user["role"]),
        ) ?></p>
    </div>
    <p class="subtitle" style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 500; color: rgb(54, 54, 54); padding-bottom: 6px;">
        <span><?= e($completedSteps) ?> of <?= e(
     $totalSteps,
 ) ?> legal fields complete</span>
        <span><?= e($progressPercent) ?>%</span>
    </p>
    <div class="profile-progress-track">
        <div class="profile-progress-bar" style="width: <?= e(
            $progressPercent,
        ) ?>%;"></div>
    </div>
</div>

<form method="post" action="<?= e(BASE_URL . "/profile") ?>">
    <div class="card">
        <div class="title-container"><h3 class="title">Personal Details</h3></div>
        <div class="form-input">
            <label for="full_name">Full Name<small class="required-mark">*</small></label>
            <div class="input-group"><input id="full_name" name="full_name" type="text" placeholder="Your full name" value="<?= old(
                "full_name",
                $user["full_name"],
            ) ?>" required></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="phone">Phone<small class="required-mark">*</small></label>
                <div class="input-group"><input id="phone" name="phone" type="text" placeholder="Phone number" value="<?= old(
                    "phone",
                    $user["phone"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="birth_date">Birthdate<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_date" name="birth_date" type="date" value="<?= old(
                    "birth_date",
                    $user["birth_date"],
                ) ?>" required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="birth_location">Birth Location<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_location" name="birth_location" type="text" placeholder="City of birth" value="<?= old(
                    "birth_location",
                    $user["birth_location"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="email">Email</label>
                <div class="input-group"><input id="email" type="text" value="<?= e(
                    $user["email"],
                ) ?>" readonly></div>
            </div>
        </div>
        <div class="form-input">
            <label for="address">Address<small class="required-mark">*</small></label>
            <div class="input-group"><textarea id="address" name="address" placeholder="Residential address" required><?= old(
                "address",
                $user["address"],
            ) ?></textarea></div>
        </div>
        <div class="form-input">
            <label for="current_password">Current Password</label>
            <div class="input-group"><input id="current_password" name="current_password" type="password" autocomplete="current-password"></div>
            <small class="input-hint">Required only when changing the password.</small>
        </div>
        <div class="form-input">
            <label for="password">New Password</label>
<<<<<<< HEAD
            <div class="input-group"><input id="password" name="password" type="password" minlength="8" placeholder="Enter new password (min. 8 characters)" autocomplete="new-password"></div>
            <small class="input-hint">Leave empty to keep the current password. Minimum 8 characters if changed.</small>
=======
            <div class="input-group"><input id="password" name="password" type="password" autocomplete="new-password"></div>
            <small class="input-hint">Leave empty to keep the current password.</small>
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Legal Data</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" placeholder="16-digit NIK" value="<?= old(
                    "nik",
                    $legal === false ? null : $legal["nik"],
                ) ?>"></div>
                <small class="input-hint">16 digits, optional.</small>
            </div>
            <div class="form-input">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" placeholder="Student ID number" value="<?= old(
                    "nim",
                    $legal === false ? null : $legal["nim"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nip">NIP</label>
                <div class="input-group"><input id="nip" name="nip" type="text" placeholder="Employee ID number" value="<?= old(
                    "nip",
                    $legal === false ? null : $legal["nip"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="paspor_num">Passport Number</label>
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" placeholder="Passport number" value="<?= old(
                    "paspor_num",
                    $legal === false ? null : $legal["paspor_num"],
                ) ?>"></div>
            </div>
        </div>
        <div class="form-input">
            <label for="ktp">KTP</label>
            <div class="input-group"><input id="ktp" name="ktp" type="text" placeholder="KTP reference or file path" value="<?= old(
                "ktp",
                $legal === false ? null : $legal["ktp"],
            ) ?>"></div>
        </div>
        <div class="form-input">
            <label for="paspor">Passport</label>
            <div class="input-group"><input id="paspor" name="paspor" type="text" placeholder="Passport reference or file path" value="<?= old(
                "paspor",
                $legal === false ? null : $legal["paspor"],
            ) ?>"></div>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Save Profile</button>
        <a href="<?= e(BASE_URL . "/dashboard") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>

<!-- test aaaaaa in -->