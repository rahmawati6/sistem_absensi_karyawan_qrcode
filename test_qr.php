<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin/login.php");
    exit();
}

include __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$secret_key = "RAHASIA_PT_AULIA";
$date = date('Y-m-d');
$employees = [];

$result = $conn->query("SELECT id, full_name, username FROM users WHERE role = 'employee' ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $raw_data = $row['id'] . '|' . $date;
        $signature = hash_hmac('sha256', $raw_data, $secret_key);
        $payload = json_encode([
            'uid' => (int) $row['id'],
            'date' => $date,
            'sig' => $signature
        ]);

        $employees[] = [
            'name' => $row['full_name'],
            'username' => $row['username'],
            'qr_url' => "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($payload),
            'payload' => $payload
        ];
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 text-center mb-4">
        <h2>Halaman Testing QR Code</h2>
        <p class="text-muted">QR Code di bawah ini memakai token absensi valid untuk tanggal <?php echo date('d F Y'); ?>.</p>
    </div>

    <?php foreach ($employees as $emp): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary"><?php echo htmlspecialchars($emp['name']); ?></h5>
                    <p class="card-text text-muted mb-3">@<?php echo htmlspecialchars($emp['username']); ?></p>

                    <div class="border p-2 d-inline-block rounded bg-light">
                        <img src="<?php echo htmlspecialchars($emp['qr_url']); ?>" alt="QR Code <?php echo htmlspecialchars($emp['name']); ?>" class="img-fluid">
                    </div>

                    <details class="mt-3 text-start">
                        <summary class="small text-muted">Lihat payload</summary>
                        <code class="d-block bg-dark text-white p-2 rounded mt-2 small"><?php echo htmlspecialchars($emp['payload']); ?></code>
                    </details>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="text-center mt-4">
    <a href="admin/scan.php" class="btn btn-lg btn-success">Buka Scanner Admin</a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
