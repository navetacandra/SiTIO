<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/Program.php";
require_once __DIR__ . "/../../models/InboundRequest.php";

$programs = (new Program())->all("inbound");
$selectedProgram = (string) ($_POST["program_id"] ?? "");
$selectedLetterType = (string) ($_POST["letter_type"] ?? "");

page_start("Create Inbound Request");
?>
<form method="post" action="<?= e(
    BASE_URL . "/inbound/create",
) ?>" enctype="multipart/form-data">
    <p>
        <label for="email">Email</label><br>
        <input id="email" name="email" type="email" value="<?= old(
            "email",
        ) ?>" required>
    </p>
    <p>
        <label for="name">Name</label><br>
        <input id="name" name="name" type="text" value="<?= old(
            "name",
        ) ?>" required>
    </p>
    <p>
        <label for="birth_date">Birth date</label><br>
        <input id="birth_date" name="birth_date" type="date" value="<?= old(
            "birth_date",
        ) ?>" required>
    </p>
    <p>
        <label for="birth_location">Birth location</label><br>
        <input id="birth_location" name="birth_location" type="text" value="<?= old(
            "birth_location",
        ) ?>" required>
    </p>
    <p>
        <label for="residential_address">Residential address</label><br>
        <textarea id="residential_address" name="residential_address" rows="3" cols="60" required><?= old(
            "residential_address",
        ) ?></textarea>
    </p>
    <p>
        <label for="dest_address">Destination address</label><br>
        <textarea id="dest_address" name="dest_address" rows="3" cols="60" required><?= old(
            "dest_address",
        ) ?></textarea>
    </p>
    <p>
        <label for="paspor_num">Passport number</label><br>
        <input id="paspor_num" name="paspor_num" type="text" value="<?= old(
            "paspor_num",
        ) ?>" required>
    </p>
    <p>
        <label for="paspor_exp">Passport expiry</label><br>
        <input id="paspor_exp" name="paspor_exp" type="date" value="<?= old(
            "paspor_exp",
        ) ?>" required>
    </p>
    <p>
        <label for="letter_type">Letter type</label><br>
        <select id="letter_type" name="letter_type" required>
            <?php foreach (InboundRequest::LETTER_TYPES as $type): ?>
                <option value="<?= e($type) ?>"<?= $type === $selectedLetterType
    ? " selected"
    : "" ?>><?= e(ucfirst($type)) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="program_id">Program</label><br>
        <select id="program_id" name="program_id" required>
            <option value="">Select program</option>
            <?php foreach ($programs as $program): ?>
                <option value="<?= e($program["program_id"]) ?>"<?= $program[
    "program_id"
] === $selectedProgram
    ? " selected"
    : "" ?>><?= e($program["program_name"]) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="loa_file">LOA file (PDF, max 2MB)</label><br>
        <input id="loa_file" name="loa_file" type="file" accept="application/pdf" required>
    </p>
    <p>
        <label for="paspor_file">Passport file (PDF, max 2MB)</label><br>
        <input id="paspor_file" name="paspor_file" type="file" accept="application/pdf" required>
    </p>
    <button type="submit">Save</button>
</form>

<p><a href="<?= e(BASE_URL . "/inbound") ?>">Back</a></p>
<?php page_end(); ?>
