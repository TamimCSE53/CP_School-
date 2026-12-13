<?php
/**
 * Authentication guard for protected CP School pages.
 * Requires $basePath to be defined ('.' for root, '..' for pages/).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

$basePath = $basePath ?? '.';
$email = $_SESSION['email'] ?? '';
$authenticated = !empty($_SESSION['authenticated']);

if ($email === '' || !$authenticated || !$con) {
    header('Location: ' . asset_url('auth/login.php', $basePath));
    exit();
}

$stmt = mysqli_prepare($con, 'SELECT name, status, code FROM usertable WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$fetchInfo = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$fetchInfo) {
    header('Location: ' . asset_url('auth/login.php', $basePath));
    exit();
}

if ($fetchInfo['status'] !== 'verified') {
    header('Location: ' . asset_url('auth/user-otp.php', $basePath));
    exit();
}

if ((int) $fetchInfo['code'] !== 0) {
    header('Location: ' . asset_url('auth/reset-code.php', $basePath));
    exit();
}

$userName = e($fetchInfo['name']);
$_SESSION['name'] = $fetchInfo['name'];
