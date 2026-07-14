<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'db_absensi_aulia';

date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');

if ($conn->query("CREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
    echo "Database created/checked successfully<br>";
} else {
    die("Error creating database: " . htmlspecialchars($conn->error));
}

$conn->select_db($db);

$queries = [
    "CREATE TABLE IF NOT EXISTS settings (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        office_name VARCHAR(100) NOT NULL,
        latitude DECIMAL(10, 8) NOT NULL,
        longitude DECIMAL(11, 8) NOT NULL,
        radius_meters INT(11) DEFAULT 100
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'employee') DEFAULT 'employee',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS attendance (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        check_in_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        latitude DECIMAL(10, 8),
        longitude DECIMAL(11, 8),
        status VARCHAR(20) DEFAULT 'Hadir',
        location_name VARCHAR(100),
        INDEX (user_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS factories (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        unit_name VARCHAR(100) NOT NULL UNIQUE,
        image_path VARCHAR(255) NOT NULL,
        description TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($queries as $sql) {
    if (!$conn->query($sql)) {
        die("Error setup table: " . htmlspecialchars($conn->error));
    }
}
echo "Tables created/checked successfully<br>";

$locations = [
    [1, 'Pabrik 1 (Unit Utama)', -6.3650, 106.9934, 100],
    [2, 'Pabrik 2 (Unit Susu)', -6.3647, 106.9934, 100],
    [3, 'Pabrik 3 (Gudang)', -6.3648, 106.9931, 100],
];
$stmt = $conn->prepare("INSERT IGNORE INTO settings (id, office_name, latitude, longitude, radius_meters) VALUES (?, ?, ?, ?, ?)");
foreach ($locations as $loc) {
    $stmt->bind_param("isddi", $loc[0], $loc[1], $loc[2], $loc[3], $loc[4]);
    $stmt->execute();
}
echo "Default locations inserted/checked<br>";

$users = [
    ['admin', 'admin', 'Administrator', 'admin'],
    ['karyawan1', '12345', 'Budi Santoso', 'employee'],
    ['karyawan2', '12345', 'Siti Aminah', 'employee'],
    ['karyawan3', '12345', 'Ahmad Rizki', 'employee'],
];
$stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
foreach ($users as $u) {
    $hash = password_hash($u[1], PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $u[0], $hash, $u[2], $u[3]);
    $stmt->execute();
}
echo "Default users inserted/checked<br>";

// Upgrade old default plaintext passwords without overwriting custom passwords.
$stmt_find = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
foreach ($users as $u) {
    $stmt_find->bind_param("s", $u[0]);
    $stmt_find->execute();
    $result = $stmt_find->get_result();
    if ($row = $result->fetch_assoc()) {
        if (hash_equals($row['password'], $u[1])) {
            $hash = password_hash($u[1], PASSWORD_DEFAULT);
            $stmt_update->bind_param("si", $hash, $row['id']);
            $stmt_update->execute();
        }
    }
}
echo "Default user passwords migrated/checked<br>";

$factories = [
    ['pabrik_1', 'pabrikcalle.jpg', 'Unit Produksi Utama'],
    ['pabrik_2', 'pabrikdairy.jpg', 'Unit Pengolahan Susu'],
    ['pabrik_3', 'pabrikdelfi.jpg', 'Gudang Logistik'],
];
$stmt = $conn->prepare("INSERT IGNORE INTO factories (unit_name, image_path, description) VALUES (?, ?, ?)");
foreach ($factories as $fac) {
    $stmt->bind_param("sss", $fac[0], $fac[1], $fac[2]);
    $stmt->execute();
}
echo "Factory data inserted/checked<br>";

$conn->close();
echo "<hr>Setup completed. <a href='../index.php'>Go to Home</a>";
?>
