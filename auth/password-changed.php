<?php
require_once __DIR__ . '/controller.php';
if (empty($_SESSION['info'])) {
    header('Location: login.php');
    exit();
}
$basePath = '..';
$isAuthPage = true;
$pageTitle = 'Password Changed — CP School';
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/../includes/head.php'; ?>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="changed-heading">
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="changed-heading">Password Updated</h1>

            <?php require __DIR__ . '/../includes/auth-alerts.php'; ?>

            <form action="login.php" method="POST">
                <button class="auth-submit-btn" type="submit" name="login-now">Log In Now</button>
            </form>
        </section>
    </main>
</body>
</html>
