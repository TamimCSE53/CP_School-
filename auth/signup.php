<?php
require_once __DIR__ . '/controller.php';
if (!empty($_SESSION['authenticated']) && !empty($_SESSION['email'])) {
    header('Location: ../home.php');
    exit();
}
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Sign Up — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="signup-heading">
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="signup-heading">Create Account</h1>
            <p class="auth-subtitle">Start learning algorithms and data structures today.</p>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="signup.php" method="POST" autocomplete="on">
                <div class="auth-field">
                    <label for="signup-name">Full Name</label>
                    <input id="signup-name" type="text" name="name" placeholder="Full Name" required value="<?php echo e($name); ?>">
                </div>
                <div class="auth-field">
                    <label for="signup-email">Email Address</label>
                    <input id="signup-email" type="email" name="email" placeholder="you@example.com" required value="<?php echo e($email); ?>">
                </div>
                <div class="auth-field">
                    <label for="signup-password">Password</label>
                    <input id="signup-password" type="password" name="password" placeholder="At least 6 characters" minlength="6" required>
                </div>
                <div class="auth-field">
                    <label for="signup-cpassword">Confirm Password</label>
                    <input id="signup-cpassword" type="password" name="cpassword" placeholder="Confirm password" minlength="6" required>
                </div>
                <button class="auth-submit-btn" type="submit" name="signup">Sign Up</button>
            </form>

            <p class="auth-switch">
                Already a member? <a href="login.php">Log in here</a>
            </p>
        </section>
    </main>
</body>
</html>
