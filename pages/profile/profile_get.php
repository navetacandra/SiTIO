<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/UserLegal.php";

$user = require_auth();
$legal = (new UserLegal())->find($user["user_id"]);

page_start("Profile");
?>
<div class="title-container">
    <h2 class="title"><?= e($user["full_name"]) ?></h2>
    <p class="subtitle"><?= e(
        $user["email"] . " · " . strtoupper($user["role"]),
    ) ?></p>
</div>

<form method="post" action="<?= e(BASE_URL . "/profile") ?>">
    <div class="card">
        <div class="title-container"><h3 class="title">Personal Details</h3></div>
        <div class="form-input">
            <label for="full_name">Full Name<small class="required-mark">*</small></label>
            <div class="input-group"><input id="full_name" name="full_name" type="text" value="<?= old(
                "full_name",
                $user["full_name"],
            ) ?>" required></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="phone">Phone<small class="required-mark">*</small></label>
                <div class="input-group"><input id="phone" name="phone" type="text" value="<?= old(
                    "phone",
                    $user["phone"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label for="birth_date">Birth Date<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_date" name="birth_date" type="date" value="<?= old(
                    "birth_date",
                    $user["birth_date"],
                ) ?>" required></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="birth_location">Birth Location<small class="required-mark">*</small></label>
                <div class="input-group"><input id="birth_location" name="birth_location" type="text" value="<?= old(
                    "birth_location",
                    $user["birth_location"],
                ) ?>" required></div>
            </div>
            <div class="form-input">
                <label>Email</label>
                <div class="input-group"><input type="text" value="<?= e(
                    $user["email"],
                ) ?>" readonly></div>
            </div>
        </div>
        <div class="form-input">
            <label for="address">Address<small class="required-mark">*</small></label>
            <div class="input-group"><textarea id="address" name="address" required><?= old(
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
            <div class="input-group"><input id="password" name="password" type="password" autocomplete="new-password"></div>
            <small class="input-hint">Leave empty to keep the current password.</small>
        </div>
    </div>

    <div class="card">
        <div class="title-container"><h3 class="title">Legal Data</h3></div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" value="<?= old(
                    "nik",
                    $legal === false ? null : $legal["nik"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" value="<?= old(
                    "nim",
                    $legal === false ? null : $legal["nim"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nip">NIP</label>
                <div class="input-group"><input id="nip" name="nip" type="text" value="<?= old(
                    "nip",
                    $legal === false ? null : $legal["nip"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="paspor_num">Passport Number</label>
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" value="<?= old(
                    "paspor_num",
                    $legal === false ? null : $legal["paspor_num"],
                ) ?>"></div>
            </div>
        </div>
        <div class="form-input">
            <label for="ktp">KTP</label>
            <div class="input-group"><input id="ktp" name="ktp" type="text" value="<?= old(
                "ktp",
                $legal === false ? null : $legal["ktp"],
            ) ?>"></div>
        </div>
        <div class="form-input">
            <label for="paspor">Passport</label>
            <div class="input-group"><input id="paspor" name="paspor" type="text" value="<?= old(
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