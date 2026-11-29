<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";
require_once __DIR__ . "/../../database.php";
require_once __DIR__ . "/../../models/User.php";

$rows = (new User())->all();

page_start("Users");
?>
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
                    <td><?= e($row["role"]) ?></td>
                    <td><?= $row["is_active"]
                        ? '<div class="badge approved">Active</div>'
                        : '<div class="badge rejected">Inactive</div>' ?></td>
                    <td>
                        <button type="button" class="yellow" onclick="location.href='<?= e(
                            BASE_URL .
                                "/users/edit?id=" .
                                urlencode($row["user_id"]),
                        ) ?>'">Edit</button>
                        <button type="button" class="gray" onclick="location.href='<?= e(
                            BASE_URL .
                                "/user-legal/edit?user_id=" .
                                urlencode($row["user_id"]),
                        ) ?>'">Legal</button>
                        <form method="post" action="<?= e(
                            BASE_URL . "/users/delete",
                        ) ?>" style="display:inline">
                            <input type="hidden" name="id" value="<?= e(
                                $row["user_id"],
                            ) ?>">
                            <button type="submit" class="red">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
