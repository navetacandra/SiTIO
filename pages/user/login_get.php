<?php declare(strict_types=1);

require_once __DIR__ . "/../_helpers.php";

if (auth_user() !== null) {
    redirect("/dashboard");
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In - SiTIO PNJ</title>
    <link rel="stylesheet" href="<?= e(
        BASE_URL . "/style.css?v=" . filemtime(__DIR__ . "/../../style.css"),
    ) ?>">
    <link rel="icon" type="image/png" href="<?= e(BASE_URL . "/logo.png") ?>">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <div class="login-brand">
                <img src="<?= e(BASE_URL . "/logo.png") ?>" alt="logo pnj">
                <div class="brand-info">
                    <span class="brand-title">SiTIO PNJ</span>
                    <span class="brand-subtitle">Sistem Terpusat International Office</span>
                </div>
            </div>
            <div class="login-form-container">
                <h1>Sign In</h1>
                <?php if (($_GET["registered"] ?? "") === "1"): ?>
                    <p style="margin-bottom: 1.25rem; padding: 0.75rem 1rem; border-radius: 0.5rem; background: color-mix(in srgb, var(--light-green) 12%, transparent); border: 1px solid var(--light-green); color: var(--green); font-size: 0.82rem; font-weight: 500;">
                        Registration successful. Please wait for administrator activation before signing in.
                    </p>
                <?php elseif (($_GET["auth"] ?? "") === "required"): ?>
                    <p style="margin-bottom: 1.25rem; padding: 0.75rem 1rem; border-radius: 0.5rem; background: color-mix(in srgb, var(--orange) 12%, transparent); border: 1px solid var(--orange); color: var(--green); font-size: 0.82rem; font-weight: 500;">
                        Please sign in first to access that menu. Guests can access Inbound and Tickets without an account.
                    </p>
                <?php endif; ?>
                <form id="loginForm" method="post" action="<?= e(
                    BASE_URL . "/login",
                ) ?>">
                    <div class="login-input-group">
                        <input type="text" id="identifierInput" name="identifier" placeholder="Email or phone" autocomplete="username" required>
                    </div>
                    <div class="login-input-group">
                        <input type="password" id="passwordInput" name="password" placeholder="Password" autocomplete="current-password" required>
                    </div>
                    <label class="show-password">
                        <input type="checkbox" id="togglePassword">
                        <span>Show Password</span>
                    </label>
                    <button type="submit" class="btn-login">
                        <span>Login</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                    </button>
                </form>
                <p class="signup">
                    Don't have an account? <a href="<?= e(
                        BASE_URL . "/register",
                    ) ?>">Sign Up here</a>
                </p>
            </div>
        </div>
        <div class="login-right">
            <img src="<?= e(
                BASE_URL . "/nengok.svg",
            ) ?>" alt="Mahasiswa PNJ" class="peeking-illustration">
        </div>
    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        togglePassword?.addEventListener('change', () => {
            passwordInput.type = togglePassword.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
