<?php
session_start();

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin/settings.php");
    exit();
}

header("Location: index.php");
exit();
?>
