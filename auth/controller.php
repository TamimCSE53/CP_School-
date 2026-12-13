<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

$email = '';
$name = '';
$errors = [];

if (!$con) {
    $errors['db-error'] = 'Database connection unavailable. Please check config/database.php and import database/userform.sql.';
}

$mailFrom = getenv('MAIL_FROM') ?: 'noreply@cpschool.local';
$mailEnabled = strtolower((string) getenv('MAIL_ENABLED')) === 'true';

/**
 * Dispatches an OTP via email when SMTP is enabled, or stores it for inline display.
 */
function dispatch_otp(
    string $email,
    string $subject,
    string $mailBody,
    int $code,
    bool $mailEnabled,
    string $mailFrom,
    string $sentMessage,
    string $fallbackMessage
): void {
    $sent = $mailEnabled ? @mail($email, $subject, $mailBody, "From: $mailFrom") : false;
    $_SESSION['demo_otp'] = $sent ? null : $code;
    $_SESSION['info'] = $sent ? $sentMessage : $fallbackMessage;
}

// Sign Up
if ($con && isset($_POST['signup'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors['fields'] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif ($password !== $cpassword) {
        $errors['password'] = 'Confirm password does not match!';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    if (count($errors) === 0) {
        $stmt = mysqli_prepare($con, 'SELECT id, status FROM usertable WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $existing = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($existing) {
            if ($existing['status'] === 'verified') {
                $errors['email'] = 'An account with this email already exists! Please log in.';
            } else {
                $encpass = password_hash($password, PASSWORD_BCRYPT);
                $code = random_int(100000, 999999);
                $upd = mysqli_prepare($con, 'UPDATE usertable SET name = ?, password = ?, code = ? WHERE id = ?');
                mysqli_stmt_bind_param($upd, 'ssii', $name, $encpass, $code, $existing['id']);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);

                dispatch_otp(
                    $email,
                    'CP School — Email Verification Code',
                    "Your CP School verification code is: $code",
                    $code,
                    $mailEnabled,
                    $mailFrom,
                    "We've sent a verification code to your email - $email",
                    'Enter the verification code shown below to activate your account:'
                );
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $name;
                header('Location: user-otp.php');
                exit();
            }
        }
    }

    if (count($errors) === 0) {
        $encpass = password_hash($password, PASSWORD_BCRYPT);
        $code = random_int(100000, 999999);
        $status = 'notverified';

        $stmt = mysqli_prepare($con, 'INSERT INTO usertable (name, email, password, code, status) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sssis', $name, $email, $encpass, $code, $status);
        $inserted = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($inserted) {
            dispatch_otp(
                $email,
                'CP School — Email Verification Code',
                "Your CP School verification code is: $code",
                $code,
                $mailEnabled,
                $mailFrom,
                "We've sent a verification code to your email - $email",
                'Account created! Enter the verification code shown below:'
            );
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $name;
            header('Location: user-otp.php');
            exit();
        }
        $errors['db-error'] = 'Failed while inserting data into database!';
    }
}

// Verify Email OTP
if ($con && isset($_POST['check'])) {
    $_SESSION['info'] = '';
    $otpCode = (int) ($_POST['otp'] ?? 0);

    $stmt = mysqli_prepare($con, 'SELECT id, name, email FROM usertable WHERE code = ? AND code != 0 LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $otpCode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fetchData = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    if ($fetchData) {
        $zeroCode = 0;
        $verifiedStatus = 'verified';
        $updateStmt = mysqli_prepare($con, 'UPDATE usertable SET code = ?, status = ? WHERE id = ?');
        mysqli_stmt_bind_param($updateStmt, 'isi', $zeroCode, $verifiedStatus, $fetchData['id']);
        $updated = mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);

        if ($updated) {
            session_regenerate_id(true);
            unset($_SESSION['demo_otp'], $_SESSION['info']);
            $_SESSION['name'] = $fetchData['name'];
            $_SESSION['email'] = $fetchData['email'];
            $_SESSION['authenticated'] = true;
            header('Location: ../home.php');
            exit();
        }
        $errors['otp-error'] = 'Failed while updating verification status!';
    } else {
        $errors['otp-error'] = "You've entered an incorrect verification code!";
    }
}

// Log In
if ($con && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($con, 'SELECT id, name, email, password, code, status FROM usertable WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fetch = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    if ($fetch) {
        if (password_verify($password, $fetch['password'])) {
            session_regenerate_id(true);
            $_SESSION['email'] = $fetch['email'];
            $_SESSION['name'] = $fetch['name'];

            if ($fetch['status'] === 'verified') {
                $_SESSION['authenticated'] = true;
                header('Location: ../home.php');
                exit();
            }

            $code = (int) $fetch['code'];
            if ($code === 0) {
                $code = random_int(100000, 999999);
                $upd = mysqli_prepare($con, 'UPDATE usertable SET code = ? WHERE id = ?');
                mysqli_stmt_bind_param($upd, 'ii', $code, $fetch['id']);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }
            $_SESSION['demo_otp'] = $code;
            $_SESSION['info'] = 'Please verify your account using the code shown below:';
            header('Location: user-otp.php');
            exit();
        }
        $errors['email'] = 'Incorrect email or password!';
    } else {
        $errors['email'] = 'No account found with that email. Please sign up first.';
    }
}

// Forgot Password — Send Reset Code
if ($con && isset($_POST['check-email'])) {
    $email = trim($_POST['email'] ?? '');

    $stmt = mysqli_prepare($con, 'SELECT id FROM usertable WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $exists = $res && mysqli_num_rows($res) > 0;
    mysqli_stmt_close($stmt);

    if ($exists) {
        $code = random_int(100000, 999999);
        $updateStmt = mysqli_prepare($con, 'UPDATE usertable SET code = ? WHERE email = ?');
        mysqli_stmt_bind_param($updateStmt, 'is', $code, $email);
        $updated = mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);

        if ($updated) {
            dispatch_otp(
                $email,
                'CP School — Password Reset Code',
                "Your CP School password reset code is: $code",
                $code,
                $mailEnabled,
                $mailFrom,
                "We've sent a password reset OTP to your email - $email",
                'Enter the 6-digit reset code shown below:'
            );
            $_SESSION['email'] = $email;
            header('Location: reset-code.php');
            exit();
        }
        $errors['db-error'] = 'Something went wrong while generating reset code.';
    } else {
        $errors['email'] = 'This email address does not exist!';
    }
}

// Verify Reset OTP
if ($con && isset($_POST['check-reset-otp'])) {
    $_SESSION['info'] = '';
    $otpCode = (int) ($_POST['otp'] ?? 0);

    $stmt = mysqli_prepare($con, 'SELECT email FROM usertable WHERE code = ? AND code != 0 LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $otpCode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fetchData = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    if ($fetchData) {
        unset($_SESSION['demo_otp']);
        $_SESSION['email'] = $fetchData['email'];
        $_SESSION['info'] = 'Please create a new password for your account.';
        header('Location: new-password.php');
        exit();
    }
    $errors['otp-error'] = "You've entered an incorrect code!";
}

// Change Password
if ($con && isset($_POST['change-password'])) {
    $_SESSION['info'] = '';
    $password = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';

    if ($password !== $cpassword) {
        $errors['password'] = 'Confirm password does not match!';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    } else {
        $code = 0;
        $email = $_SESSION['email'] ?? '';
        $encpass = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare($con, 'UPDATE usertable SET code = ?, password = ? WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 'iss', $code, $encpass, $email);
        $updated = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($updated) {
            $_SESSION['info'] = 'Your password has been changed. You can now log in with your new password.';
            header('Location: password-changed.php');
            exit();
        }
        $errors['db-error'] = 'Failed to change your password!';
    }
}

if (isset($_POST['login-now'])) {
    header('Location: login.php');
    exit();
}
