<?php require_once __DIR__ . '/controller.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In — CP School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="login-heading">
            <a class="auth-back" href="../index.html">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Home
            </a>
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="login-heading">Welcome Back</h1>
            <p class="auth-subtitle">Sign in with your email and password.</p>

            <?php if (count($errors) > 0): ?>
                <div class="auth-alert auth-alert--error" role="alert">
                    <?php foreach ($errors as $showerror): ?>
                        <p><?php echo htmlspecialchars($showerror, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" autocomplete="on">
                <div class="auth-field">
                    <label for="login-email">Email Address</label>
                    <input id="login-email" type="email" name="email" placeholder="you@example.com" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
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
