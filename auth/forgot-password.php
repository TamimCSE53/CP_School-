<?php
require_once __DIR__ . '/controller.php';
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Forgot Password — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="forgot-heading">
            <a class="auth-back" href="login.php">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Log In
            </a>
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="forgot-heading">Forgot Password</h1>
            <p class="auth-subtitle">Enter your registered email address to receive a reset code.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="forgot-password.php" method="POST" autocomplete="on">
                <div class="auth-field">
                    <label for="forgot-email">Email Address</label>
                    <input id="forgot-email" type="email" name="email" placeholder="Enter email address" required value="<?php echo e($email); ?>">
                </div>
                <button class="auth-submit-btn" type="submit" name="check-email">Continue</button>
            </form>
        </section>
    </main>
</body>
</html>
