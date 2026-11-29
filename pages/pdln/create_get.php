<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/DocumentType.php";

$documentTypes = (new DocumentType())->all();
$needPasporChecked =
    ($_SERVER["REQUEST_METHOD"] ?? "") !== "POST" ||
    isset($_POST["need_paspor_dinas"]);

page_start("Create PDLN");
?>
<form method="post" action="<?= e(
    BASE_URL . "/pdln/create",
) ?>" enctype="multipart/form-data">
    <p>
        <label for="activity_type">Activity type</label><br>
        <input id="activity_type" name="activity_type" type="text" value="<?= old(
            "activity_type",
        ) ?>" required>
    </p>
    <p>
        <label for="activity_name">Activity name</label><br>
        <input id="activity_name" name="activity_name" type="text" value="<?= old(
            "activity_name",
        ) ?>" required>
    </p>
    <p>
        <label for="dest_country">Destination country</label><br>
        <input id="dest_country" name="dest_country" type="text" value="<?= old(
            "dest_country",
        ) ?>" required>
    </p>
    <p>
        <label for="dest_city">Destination city</label><br>
        <input id="dest_city" name="dest_city" type="text" value="<?= old(
            "dest_city",
        ) ?>" required>
    </p>
    <p>
        <label for="dest_institution">Destination institution</label><br>
        <input id="dest_institution" name="dest_institution" type="text" value="<?= old(
            "dest_institution",
        ) ?>" required>
    </p>
    <p>
        <label for="start_date">Start date</label><br>
        <input id="start_date" name="start_date" type="date" value="<?= old(
            "start_date",
        ) ?>" required>
    </p>
    <p>
        <label for="end_date">End date</label><br>
        <input id="end_date" name="end_date" type="date" value="<?= old(
            "end_date",
        ) ?>" required>
    </p>
    <p>
        <label for="follow_up_plan">Follow-up plan</label><br>
        <textarea id="follow_up_plan" name="follow_up_plan" rows="4" cols="60" required><?= old(
            "follow_up_plan",
        ) ?></textarea>
    </p>
    <p>
        <label for="need_paspor_dinas">
            <input id="need_paspor_dinas" name="need_paspor_dinas" type="checkbox" value="1"<?= $needPasporChecked
                ? " checked"
                : "" ?>>
            Need paspor dinas
        </label>
    </p>

    <fieldset>
        <legend>Participants</legend>
        <p>
            <label for="participant_search">Search user (name or email)</label><br>
            <input id="participant_search" type="text" autocomplete="off">
        </p>
        <div id="participant_results"></div>
        <div id="participant_list"></div>
    </fieldset>

    <fieldset>
        <legend>Documents (PDF, max 2MB each)</legend>
        <?php foreach ($documentTypes as $documentType): ?>
            <?php
            $documentId = $documentType["document_type_id"];
            $documentLabel =
                $documentType["document_type_name"] .
                ($documentType["is_required"] ? " *" : "");
            ?>
            <p>
                <label for="document_<?= e($documentId) ?>"><?= e(
    $documentLabel,
) ?></label><br>
                <input
                    id="document_<?= e($documentId) ?>"
                    name="document_<?= e($documentId) ?>"
                    type="file"
                    accept="application/pdf"
                    <?= $documentType["is_required"] ? "required" : "" ?>>
            </p>
        <?php endforeach; ?>
        <?php if ($documentTypes === []): ?>
            <p>No document types defined yet.</p>
        <?php endif; ?>
    </fieldset>

    <button type="submit">Save</button>
</form>

<script>
    const participantSearch = document.getElementById('participant_search');
    const participantResults = document.getElementById('participant_results');
    const participantList = document.getElementById('participant_list');
    const selectedParticipants = new Map();
    let participantTimer;

    function renderParticipants() {
        participantList.innerHTML = '';
        selectedParticipants.forEach((user) => {
            const row = document.createElement('div');
            const label = document.createElement('span');
            label.textContent = user.full_name + ' — ' + user.role +
                (user.position ? ' (' + user.position + ')' : '');

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = 'REMOVE';
            remove.addEventListener('click', () => {
                selectedParticipants.delete(user.user_id);
                renderParticipants();
            });

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'participant_id[]';
            hidden.value = user.user_id;

            row.append(label, ' ', remove, hidden);
            participantList.append(row);
        });
    }

    function addParticipant(user) {
        if (!selectedParticipants.has(user.user_id)) {
            selectedParticipants.set(user.user_id, user);
            renderParticipants();
        }
        participantResults.innerHTML = '';
        participantSearch.value = '';
    }

    participantSearch.addEventListener('input', () => {
        clearTimeout(participantTimer);
        const query = participantSearch.value.trim();
        if (query === '') {
            participantResults.innerHTML = '';
            return;
        }

        participantTimer = setTimeout(async () => {
            const response = await fetch(
                '<?= e(
                    BASE_URL,
                ) ?>/pdln/user-search?q=' + encodeURIComponent(query),
            );
            const users = await response.json();
            participantResults.innerHTML = '';

            users.forEach((user) => {
                if (selectedParticipants.has(user.user_id)) {
                    return;
                }
                const row = document.createElement('div');
                const label = document.createElement('span');
                label.textContent = user.full_name + ' — ' + user.role +
                    (user.position ? ' (' + user.position + ')' : '');

                const add = document.createElement('button');
                add.type = 'button';
                add.textContent = 'ADD';
                add.addEventListener('click', () => addParticipant(user));

                row.append(label, ' ', add);
                participantResults.append(row);
            });
        }, 300);
    });
</script>

<p><a href="<?= e(BASE_URL . "/pdln") ?>">Back</a></p>
<?php page_end(); ?>
