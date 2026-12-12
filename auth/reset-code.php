<?php
require_once __DIR__ . '/controller.php';
$email = $_SESSION['email'] ?? '';
if ($email === '') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Code Verification — CP School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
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
            <p class="auth-subtitle">Enter the password reset code sent to your email.</p>

            <?php if (!empty($_SESSION['info'])): ?>
                <div class="auth-alert auth-alert--success" role="status">
                    <p><?php echo htmlspecialchars($_SESSION['info'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            <?php endif; ?>

            <?php if (count($errors) > 0): ?>
                <div class="auth-alert auth-alert--error" role="alert">
                    <?php foreach ($errors as $showerror): ?>
                        <p><?php echo htmlspecialchars($showerror, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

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
