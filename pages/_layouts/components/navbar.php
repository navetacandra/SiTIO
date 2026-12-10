<?php
$navUser = auth_user();
$navName = $navUser !== null ? (string) $navUser["full_name"] : "User";
$navInitial = strtoupper(substr(trim($navName), 0, 1) ?: "U");
?>
<nav>
    <label for="aside-toggler">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="burger-menu">
            <path d="M4 5h16"></path>
            <path d="M4 12h16"></path>
            <path d="M4 19h16"></path>
        </svg>
    </label>
    <div class="user-info">
        <?php if ($navUser !== null): ?>
            <label for="user-action">
                <div class="initial"><?= e($navInitial) ?></div>
                <p><?= e($navName) ?></p>
            </label>
            <div class="user-action">
                <input type="checkbox" id="user-action" style="display: none;">
                <a href="<?= e(BASE_URL . "/profile") ?>">Profile</a>
                <form method="post" action="<?= e(BASE_URL . "/logout") ?>">
                    <button type="submit" class="logout-link">Logout</button>
                </form>
            </div>
        <?php else: ?>
            <div class="table-actions">
                <a href="<?= e(BASE_URL . "/register") ?>" class="back">Register</a>
                <a href="<?= e(BASE_URL . "/login") ?>" class="btn-submit2" style="display: inline-flex; align-items: center; text-decoration: none; height: 36px;">Login</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
