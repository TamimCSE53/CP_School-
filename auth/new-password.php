<?php
require_once __DIR__ . '/controller.php';
$email = $_SESSION['email'] ?? '';
if ($email === '') {
    header('Location: login.php');
    exit();
}
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Create New Password — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="newpass-heading">
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="newpass-heading">New Password</h1>
            <p class="auth-subtitle">Choose a strong new password for your account.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="new-password.php" method="POST" autocomplete="off">
                <div class="auth-field">
                    <label for="new-password">New Password</label>
                    <input id="new-password" type="password" name="password" placeholder="Create new password" minlength="6" required>
                </div>
                <div class="auth-field">
                    <label for="confirm-password">Confirm Password</label>
                    <input id="confirm-password" type="password" name="cpassword" placeholder="Confirm your password" minlength="6" required>
                </div>
                <button class="auth-submit-btn" type="submit" name="change-password">Update Password</button>
            </form>
        </section>
    </main>
</body>
</html>
