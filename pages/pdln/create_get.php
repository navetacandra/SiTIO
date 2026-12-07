<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/DocumentType.php";

$documentTypes = (new DocumentType())->all();

page_start("Create PDLN");
?>
<div class="title-container">
    <h2 class="title">Create PDLN</h2>
    <p class="subtitle">A new PDLN starts in Pending status and includes you as a participant.</p>
</div>

<form method="post" action="<?= e(
    BASE_URL . "/pdln/create",
) ?>" enctype="multipart/form-data">
    <div class="card">
        <div class="title-container"><h3 class="title">Activity</h3></div>
        <div class="form-input">
            <label for="activity_name">Activity Name<small class="required-mark">*</small></label>
            <div class="input-group">
                <input type="text" id="activity_name" name="activity_name" placeholder="Name of activity" value="<?= old(
                    "activity_name",
                ) ?>" required>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="activity_type">Activity Type<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="activity_type" name="activity_type" placeholder="Type of activity" value="<?= old(
                        "activity_type",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_country">Destination Country<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_country" name="dest_country" value="<?= old(
                        "dest_country",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="dest_city">Destination City<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_city" name="dest_city" value="<?= old(
                        "dest_city",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="dest_institution">Destination Institution<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="text" id="dest_institution" name="dest_institution" value="<?= old(
                        "dest_institution",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="input-cols">
            <div class="form-input">
                <label for="start_date">Start Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="start_date" name="start_date" value="<?= old(
                        "start_date",
                    ) ?>" required>
                </div>
            </div>
            <div class="form-input">
                <label for="end_date">End Date<small class="required-mark">*</small></label>
                <div class="input-group">
                    <input type="date" id="end_date" name="end_date" value="<?= old(
                        "end_date",
                    ) ?>" required>
                </div>
            </div>
        </div>
        <div class="form-input">
            <label for="follow_up_plan">Follow Up Plan<small class="required-mark">*</small></label>
            <div class="input-group">
                <textarea id="follow_up_plan" name="follow_up_plan" placeholder="Follow up plan after this activity" required><?= old(
                    "follow_up_plan",
                ) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="between">
            <div class="title-container">
                <h3 class="title">Participants</h3>
                <p class="subtitle">You are added automatically as a participant.</p>
            </div>
            <button type="button" class="btn-create" id="participant_open">Add Participant</button>
        </div>
        <div id="participant_list" class="card2"></div>
    </div>

    <dialog id="participant_modal" style="width: min(560px, 92vw); border: none; border-radius: 16px; padding: 24px;">
        <div class="between">
            <div class="title-container">
                <h3 class="title">Add Participant</h3>
                <p class="subtitle">Search by name or email.</p>
            </div>
            <button type="button" class="red" id="participant_close">CLOSE</button>
        </div>
        <div class="form-input">
            <label for="participant_search">Search User</label>
            <div class="input-group">
                <input id="participant_search" type="text" placeholder="Filter by name, email" autocomplete="off">
            </div>
        </div>
        <div id="participant_results" class="card2" style="display: none;"></div>
    </dialog>

    <div class="card">
        <div class="title-container"><h3 class="title">Documents</h3></div>
        <div class="input-flex">
            <?php foreach ($documentTypes as $documentType): ?>
                <?php
                $documentId = $documentType["document_type_id"];
                $documentLabel =
                    $documentType["document_type_name"] .
                    ($documentType["is_required"] ? " *" : "");
                $fieldId = "document_" . $documentId;
                ?>
                <div class="form-input">
                    <label for="<?= e($fieldId) ?>"><?= e(
    $documentLabel,
) ?></label>
                    <div class="input-group">
                        <input type="file" id="<?= e($fieldId) ?>" name="<?= e(
    $fieldId,
) ?>" accept="application/pdf" <?= $documentType["is_required"]
    ? "required"
    : "" ?>>
                        <label for="<?= e($fieldId) ?>" class="label-file">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v12"></path>
                                <path d="m17 8-5-5-5 5"></path>
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            </svg>
                            <div>
                                <p>Add File</p>
                                <small class="input-hint">PDF (max. 2MB)</small>
                            </div>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if ($documentTypes === []): ?>
                <p>No document types defined yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="input-box3">
        <button type="submit" class="btn-submit">Create PDLN</button>
        <a href="<?= e(BASE_URL . "/pdln") ?>" class="back">Cancel</a>
    </div>
</form>

<script>
    const participantSearch = document.getElementById('participant_search');
    const participantResults = document.getElementById('participant_results');
    const participantList = document.getElementById('participant_list');
    const participantModal = document.getElementById('participant_modal');
    const selectedParticipants = new Map();
    let participantTimer;

    document.getElementById('participant_open').addEventListener('click', () => {
        participantModal.showModal();
        participantSearch.focus();
    });

    document.getElementById('participant_close').addEventListener('click', () => {
        participantModal.close();
    });

    function renderParticipants() {
        participantList.innerHTML = '';
        participantList.style.display = selectedParticipants.size ? 'block' : 'none';
        selectedParticipants.forEach((user) => {
            const row = document.createElement('div');
            row.className = 'between';
            row.style.padding = '10px 12px';
            row.style.borderBottom = '1px solid var(--light-gray)';

            const label = document.createElement('span');
            label.innerHTML = '';
            label.textContent = user.full_name + ' — ' + user.role +
                (user.position ? ' (' + user.position + ')' : '');

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'red';
            remove.textContent = 'REMOVE';
            remove.addEventListener('click', () => {
                selectedParticipants.delete(user.user_id);
                renderParticipants();
            });

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'participant_id[]';
            hidden.value = user.user_id;

            row.append(label, remove, hidden);
            participantList.append(row);
        });
    }

    function addParticipant(user) {
        if (!selectedParticipants.has(user.user_id)) {
            selectedParticipants.set(user.user_id, user);
            renderParticipants();
        }
        participantResults.innerHTML = '';
        participantResults.style.display = 'none';
        participantSearch.value = '';
        participantModal.close();
    }

    participantSearch.addEventListener('input', () => {
        clearTimeout(participantTimer);
        const query = participantSearch.value.trim();
        if (query === '') {
            participantResults.innerHTML = '';
            participantResults.style.display = 'none';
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
            participantResults.style.display = users.length ? 'block' : 'none';

            users.forEach((user) => {
                if (selectedParticipants.has(user.user_id)) {
                    return;
                }
                const row = document.createElement('div');
                row.className = 'between';
                row.style.padding = '10px 12px';

                const label = document.createElement('span');
                label.textContent = user.full_name + ' — ' + user.role +
                    (user.position ? ' (' + user.position + ')' : '');

                const add = document.createElement('button');
                add.type = 'button';
                add.className = 'yellow';
                add.textContent = 'ADD';
                add.addEventListener('click', () => addParticipant(user));

                row.append(label, add);
                participantResults.append(row);
            });
        }, 300);
    });
</script>
<?php page_end(); ?>
