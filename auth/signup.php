<?php require_once __DIR__ . '/controller.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — CP School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="signup-heading">
            <a class="auth-back" href="../index.html">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Home
            </a>
            <div class="auth-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <h1 id="signup-heading">Create Account</h1>
            <p class="auth-subtitle">Start learning algorithms and data structures today.</p>

            <?php if (count($errors) > 0): ?>
                <div class="auth-alert auth-alert--error" role="alert">
                    <?php foreach ($errors as $showerror): ?>
                        <p><?php echo htmlspecialchars($showerror, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="signup.php" method="POST" autocomplete="on">
                <div class="auth-field">
                    <label for="signup-name">Full Name</label>
                    <input id="signup-name" type="text" name="name" placeholder="Full Name" required value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="auth-field">
                    <label for="signup-email">Email Address</label>
                    <input id="signup-email" type="email" name="email" placeholder="you@example.com" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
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
