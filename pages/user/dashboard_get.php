<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";

$currentUser = require_auth();
$rows = (new User())->all();

page_start("Users");
?>
<script>
    function showDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: 'var(--red)',
            html: `
                <form method="POST" action="<?= e(
                    BASE_URL . "/users/delete",
                ) ?>" id="delete-form" style="display: none;">
                    <input type="hidden" name="id" value="${id}">
                </form>
            `,
            preConfirm: () => {
                sessionStorage.setItem('deleteSuccess', 'true');
                document.querySelector('#delete-form').submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (sessionStorage.getItem('deleteSuccess') === 'true') {
            sessionStorage.removeItem('deleteSuccess');

            Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            }).fire({
                icon: 'success',
                title: 'Deleted successfully'
            });
        }
    });
</script>

<div class="between pdln-header">
    <div class="title-container">
        <h2 class="title">Users</h2>
        <p class="subtitle">Registered users of SiTIO.</p>
    </div>
    <button type="button" class="btn-create" onclick="location.href='<?= e(
        BASE_URL . "/users/create",
    ) ?>'">Create User</button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="7">No users.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>#<?= e(substr($row["user_id"], 0, 6)) ?></td>
                    <td><?= e($row["full_name"]) ?></td>
                    <td><?= e($row["email"]) ?></td>
                    <td><?= e($row["phone"]) ?></td>
                    <td><?= e(ucfirst($row["role"])) ?></td>
                    <td><?= $row["is_active"]
<<<<<<< HEAD
                        ? '<span class="badge approved">Active</span>'
                        : '<span class="badge rejected">Inactive</span>' ?></td>
                    <td style="white-space: nowrap;">
                        <div class="table-actions">
                            <button type="button" class="btn-detail" onclick="location.href='<?= e(
                                BASE_URL .
                                    "/users/details?id=" .
                                    urlencode($row["user_id"]),
                            ) ?>'">Details</button>
                            <button type="button" class="btn-edit" onclick="location.href='<?= e(
                                BASE_URL .
                                    "/users/edit?id=" .
                                    urlencode($row["user_id"]),
                            ) ?>'">Edit</button>
                            <?php if (
                                (string) $row["user_id"] !==
                                (string) $currentUser["user_id"]
                            ): ?>
                                <button type="button" class="btn-delete" onclick="showDelete('<?= e(
                                    $row["user_id"],
                                ) ?>')">Delete</button>
                            <?php endif; ?>
                        </div>
=======
                        ? '<div class="badge approved">Active</div>'
                        : '<div class="badge rejected">Inactive</div>' ?></td>
                    <td>
                        <button type="button" class="yellow" onclick="location.href='<?= e(
                            BASE_URL .
                                "/users/edit?id=" .
                                urlencode($row["user_id"]),
                        ) ?>'">Edit</button>
                        <form method="post" action="<?= e(
                            BASE_URL . "/users/delete",
                        ) ?>" style="display:inline">
                            <input type="hidden" name="id" value="<?= e(
                                $row["user_id"],
                            ) ?>">
                            <button type="submit" class="red">Delete</button>
                        </form>
>>>>>>> 251c2ffdbb3d71c76f1dfbc3f5cdfe9f16514239
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
