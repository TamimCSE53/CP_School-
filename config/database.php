<?php
/**
 * Database connection configuration.
 * Reads environment variables for cloud hosting with XAMPP local defaults.
 */

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') ?: 'userform';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);

mysqli_report(MYSQLI_REPORT_OFF);
$con = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($con) {
    mysqli_set_charset($con, 'utf8mb4');
}
