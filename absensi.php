<?php
session_start();

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin/scan.php");
    exit();
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'employee') {
    header("Location: employee/index.php");
    exit();
}

header("Location: index.php");
exit();
?>
