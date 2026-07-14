<?php
header('Content-Type: application/json');
include __DIR__ . '/../includes/db.php';

function json_response($payload) {
    echo json_encode($payload);
    exit;
}

// Check Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid Request']);
}

// 1. Get Params
$token_json = $_POST['qr_token'] ?? ''; // Contains {uid, date, sig}
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;
$location_name = trim($_POST['location_name'] ?? 'Unknown Location');

if (empty($token_json)) {
    json_response(['status' => 'error', 'message' => 'Token QR Kosong']);
}

if (!is_numeric($lat) || !is_numeric($lng)) {
    json_response(['status' => 'error', 'message' => 'Koordinat admin tidak valid']);
}

// 2. Decode Token
$data = json_decode($token_json, true);
if (!$data || !isset($data['uid']) || !isset($data['date']) || !isset($data['sig'])) {
    json_response(['status' => 'error', 'message' => 'Format QR Tidak Valid / Bukan QR Absensi']);
}

// 3. Verify Signature (Security Check)
$secret_key = "RAHASIA_PT_AULIA"; // Matches Employee logic
$raw_data = $data['uid'] . '|' . $data['date'];
$expected_sig = hash_hmac('sha256', $raw_data, $secret_key);

if (!hash_equals($expected_sig, $data['sig'])) {
    json_response(['status' => 'error', 'message' => 'QR Code Palsu / Tidak Valid']);
}

// 4. Verify Date (Must be TODAY)
if ($data['date'] !== date('Y-m-d')) {
    json_response(['status' => 'error', 'message' => 'QR Code Kadaluarsa. Minta pegawai refresh halaman.']);
}

$user_id = (int) $data['uid'];

// 5. Check User Existence
$stmt = $conn->prepare("SELECT id, full_name, role FROM users WHERE id = ? AND role = 'employee'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    json_response(['status' => 'error', 'message' => 'Pegawai tidak ditemukan']);
}
$user = $result->fetch_assoc();

// 6. Check Duplicate
$today = date('Y-m-d');
$stmt_check = $conn->prepare("SELECT id FROM attendance WHERE user_id = ? AND DATE(check_in_time) = ?");
$stmt_check->bind_param("is", $user_id, $today);
$stmt_check->execute();

if ($stmt_check->get_result()->num_rows > 0) {
    json_response(['status' => 'error', 'message' => $user['full_name'] . ' sudah absen hari ini!']);
}

// 7. Record Attendance
$lat = (float) $lat;
$lng = (float) $lng;
$stmt_insert = $conn->prepare("INSERT INTO attendance (user_id, latitude, longitude, status, location_name) VALUES (?, ?, ?, 'Hadir', ?)");
$stmt_insert->bind_param("idds", $user_id, $lat, $lng, $location_name);

if ($stmt_insert->execute()) {
    json_response([
        'status' => 'success',
        'name' => $user['full_name'],
        'role' => $user['role'],
        'location' => $location_name
    ]);
} else {
    json_response(['status' => 'error', 'message' => 'DB Error: ' . $conn->error]);
}
?>
