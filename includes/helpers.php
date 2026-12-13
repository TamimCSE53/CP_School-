<?php
/**
 * Shared utility helpers for CP School.
 */

/**
 * Escapes text safely for HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Builds a relative URL from the current page base path.
 */
function asset_url(string $path, string $basePath = '.'): string
{
    $prefix = $basePath === '.' ? '' : rtrim($basePath, '/') . '/';
    return $prefix . ltrim($path, '/');
}

/**
 * Looks up a pending OTP code for demo/non-SMTP environments.
 */
function fetch_pending_otp(?mysqli $con, string $email, bool $mailEnabled): ?int
{
    if ($mailEnabled || !$con || $email === '') {
        return null;
    }

    $stmt = mysqli_prepare($con, 'SELECT code FROM usertable WHERE email = ? AND code != 0 LIMIT 1');
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    return $row ? (int) $row['code'] : null;
}
