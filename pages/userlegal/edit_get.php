<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/UserLegal.php";

$userId = trim((string) ($_GET["user_id"] ?? ""));

if ($userId === "") {
    fail_page("User ID is required.", BASE_URL . "/user-legal");
}

$row = (new UserLegal())->find($userId);

if ($row === false) {
    http_response_code(404);
    fail_page("User legal data not found.", BASE_URL . "/user-legal");
}

page_start("Edit User Legal");
?>
<div class="title-container">
    <h2 class="title">Edit User Legal</h2>
    <p class="subtitle">All fields are required before this user can join a PDLN.</p>
</div>
<form method="post" action="<?= e(BASE_URL . "/user-legal/edit") ?>">
    <input type="hidden" name="user_id" value="<?= e($userId) ?>">
    <div class="card">
        <div class="form-input">
            <label>User ID</label>
            <div class="input-group"><input type="text" value="<?= e(
                $row["user_id"],
            ) ?>" readonly></div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nik">NIK</label>
                <div class="input-group"><input id="nik" name="nik" type="text" value="<?= old(
                    "nik",
                    $row["nik"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="nim">NIM</label>
                <div class="input-group"><input id="nim" name="nim" type="text" value="<?= old(
                    "nim",
                    $row["nim"],
                ) ?>"></div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="nip">NIP</label>
                <div class="input-group"><input id="nip" name="nip" type="text" value="<?= old(
                    "nip",
                    $row["nip"],
                ) ?>"></div>
            </div>
            <div class="form-input">
                <label for="paspor_num">Passport Number</label>
                <div class="input-group"><input id="paspor_num" name="paspor_num" type="text" value="<?= old(
                    "paspor_num",
                    $row["paspor_num"],
                ) ?>"></div>
            </div>
        </div>
        <div class="form-input">
            <label for="ktp">KTP</label>
            <div class="input-group"><input id="ktp" name="ktp" type="text" value="<?= old(
                "ktp",
                $row["ktp"],
            ) ?>"></div>
        </div>
        <div class="form-input">
            <label for="paspor">Passport</label>
            <div class="input-group"><input id="paspor" name="paspor" type="text" value="<?= old(
                "paspor",
                $row["paspor"],
            ) ?>"></div>
        </div>
    </div>
    <div class="input-box3">
        <button type="submit" class="btn-submit">Update</button>
        <a href="<?= e(BASE_URL . "/user-legal") ?>" class="back">Cancel</a>
    </div>
</form>
<?php page_end(); ?>
