<?php
require_once __DIR__ . '/controller.php';
$email = $_SESSION['email'] ?? '';
if ($email === '') {
    header('Location: login.php');
    exit();
}
$demoOtp = $_SESSION['demo_otp'] ?? fetch_pending_otp($con, $email, $mailEnabled);
$otpLabel = 'Reset Code';
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Reset Code Verification — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="reset-otp-heading">
            <a class="auth-back" href="login.php">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Log In
            </a>
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="reset-otp-heading">Code Verification</h1>
            <p class="auth-subtitle">Enter the 6-digit password reset code.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="reset-code.php" method="POST" autocomplete="off">
                <div class="auth-field">
                    <label for="reset-otp">Reset Code</label>
                    <input id="reset-otp" type="number" name="otp" placeholder="Enter code" required>
                </div>
                <button class="auth-submit-btn" type="submit" name="check-reset-otp">Verify Code</button>
            </form>
        </section>
    </main>
</body>
</html>
