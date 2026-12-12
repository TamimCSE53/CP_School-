<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$email = '';
$name = '';
$errors = [];

if (!$con) {
    $errors['db-error'] = 'Database connection unavailable. Please import database/userform.sql and check config/database.php.';
}

$mailFrom = getenv('MAIL_FROM') ?: 'noreply@cpschool.local';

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
        $stmt = mysqli_prepare($con, 'SELECT id FROM usertable WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_num_rows($res) > 0) {
            $errors['email'] = 'An account with this email already exists!';
        }
        mysqli_stmt_close($stmt);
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
            $subject = 'CP School — Email Verification Code';
            $message = "Your CP School verification code is: $code";
            $headers = "From: $mailFrom";
            if (@mail($email, $subject, $message, $headers)) {
                $_SESSION['info'] = "We've sent a verification code to your email - $email";
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $name;
                header('Location: user-otp.php');
                exit();
            } else {
                $errors['otp-error'] = 'Account created, but email delivery failed. Check PHP mail/SMTP settings in docs/xampp-mail-setup.txt.';
            }
        } else {
            $errors['db-error'] = 'Failed while inserting data into database!';
        }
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

    if ($res && mysqli_num_rows($res) > 0) {
        $fetchData = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        $zeroCode = 0;
        $verifiedStatus = 'verified';
        $updateStmt = mysqli_prepare($con, 'UPDATE usertable SET code = ?, status = ? WHERE id = ?');
        mysqli_stmt_bind_param($updateStmt, 'isi', $zeroCode, $verifiedStatus, $fetchData['id']);
        $updated = mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);

        if ($updated) {
            session_regenerate_id(true);
            $_SESSION['name'] = $fetchData['name'];
            $_SESSION['email'] = $fetchData['email'];
            $_SESSION['authenticated'] = true;
            header('Location: ../home.php');
            exit();
        } else {
            $errors['otp-error'] = 'Failed while updating verification status!';
        }
    } else {
        mysqli_stmt_close($stmt);
        $errors['otp-error'] = "You've entered an incorrect verification code!";
    }
}

// Log In
if ($con && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($con, 'SELECT id, name, email, password, status FROM usertable WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res && mysqli_num_rows($res) > 0) {
        $fetch = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (password_verify($password, $fetch['password'])) {
            session_regenerate_id(true);
            $_SESSION['email'] = $fetch['email'];
            $_SESSION['name'] = $fetch['name'];

            if ($fetch['status'] === 'verified') {
                $_SESSION['authenticated'] = true;
                header('Location: ../home.php');
                exit();
            } else {
                $_SESSION['info'] = "Please verify your email address before logging in - {$fetch['email']}";
                header('Location: user-otp.php');
                exit();
            }
        } else {
            $errors['email'] = 'Incorrect email or password!';
        }
    } else {
        mysqli_stmt_close($stmt);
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

    if ($res && mysqli_num_rows($res) > 0) {
        mysqli_stmt_close($stmt);
        $code = random_int(100000, 999999);

        $updateStmt = mysqli_prepare($con, 'UPDATE usertable SET code = ? WHERE email = ?');
        mysqli_stmt_bind_param($updateStmt, 'is', $code, $email);
        $updated = mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);

        if ($updated) {
            $subject = 'CP School — Password Reset Code';
            $message = "Your CP School password reset code is: $code";
            $headers = "From: $mailFrom";
            if (@mail($email, $subject, $message, $headers)) {
                $_SESSION['info'] = "We've sent a password reset OTP to your email - $email";
                $_SESSION['email'] = $email;
                header('Location: reset-code.php');
                exit();
            } else {
                $errors['otp-error'] = 'Failed while sending reset code. Verify SMTP configuration.';
            }
        } else {
            $errors['db-error'] = 'Something went wrong while generating reset code.';
        }
    } else {
        mysqli_stmt_close($stmt);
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

    if ($res && mysqli_num_rows($res) > 0) {
        $fetchData = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        $_SESSION['email'] = $fetchData['email'];
        $_SESSION['info'] = 'Please create a new password for your account.';
        header('Location: new-password.php');
        exit();
    } else {
        mysqli_stmt_close($stmt);
        $errors['otp-error'] = "You've entered an incorrect code!";
    }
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
        } else {
            $errors['db-error'] = 'Failed to change your password!';
        }
    }
}

if (isset($_POST['login-now'])) {
    header('Location: login.php');
    exit();
}
