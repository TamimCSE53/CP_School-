<?php
require_once __DIR__ . '/controller.php';
$email = $_SESSION['email'] ?? '';
if ($email === '') {
    header('Location: login.php');
    exit();
}
$demoOtp = $_SESSION['demo_otp'] ?? fetch_pending_otp($con, $email, $mailEnabled);
$otpLabel = 'Verification Code';
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Code Verification — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="otp-heading">
            <a class="auth-back" href="login.php">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Log In
            </a>
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="otp-heading">Code Verification</h1>
            <p class="auth-subtitle">Enter the 6-digit verification code to activate your account.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="user-otp.php" method="POST" autocomplete="off">
                <div class="auth-field">
                    <label for="otp-code">Verification Code</label>
                    <input id="otp-code" type="number" name="otp" placeholder="Enter verification code" required>
                </div>
                <button class="auth-submit-btn" type="submit" name="check">Verify Code</button>
            </form>
        </section>
    </main>
</body>
</html>
