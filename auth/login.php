<?php
require_once __DIR__ . '/controller.php';
if (!empty($_SESSION['authenticated']) && !empty($_SESSION['email'])) {
    header('Location: ../home.php');
    exit();
}
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Log In — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="login-heading">
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="login-heading">Welcome Back</h1>
            <p class="auth-subtitle">Sign in with your email and password.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="login.php" method="POST" autocomplete="on">
                <div class="auth-field">
                    <label for="login-email">Email Address</label>
                    <input id="login-email" type="email" name="email" placeholder="you@example.com" required value="<?php echo e($email); ?>">
                </div>
                <div class="auth-field">
                    <label for="login-password">Password</label>
                    <input id="login-password" type="password" name="password" placeholder="Enter password" required>
                </div>
                <div class="auth-options">
                    <a href="forgot-password.php">Forgot password?</a>
                </div>
                <button class="auth-submit-btn" type="submit" name="login">Log In</button>
            </form>

            <p class="auth-switch">
                Not yet a member? <a href="signup.php">Sign up now</a>
            </p>
        </section>
    </main>
</body>
</html>
