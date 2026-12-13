<?php
session_start();
if (!empty($_SESSION['authenticated']) && !empty($_SESSION['email'])) {
    header('Location: home.php');
    exit();
}
header('Location: auth/login.php');
exit();
