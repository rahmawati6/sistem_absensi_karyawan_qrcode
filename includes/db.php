<?php
$host = 'localhost';
$user = 'root'; // Default Laragon/XAMPP user
$pass = '';     // Default Laragon/XAMPP password
$db   = 'db_absensi_aulia';

// Set Global Timezone to Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    die("Koneksi database gagal. Jalankan install/setup.php terlebih dahulu. Detail: " . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');
$conn->query("SET time_zone = '+07:00'");
?>
