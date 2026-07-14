<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../includes/header.php';

// Generate Dynamic QR Token
// Token format: UserID|Date|Signature
$secret_key = "RAHASIA_PT_AULIA"; // In production, store in env
$date = date('Y-m-d');
$user_id = $_SESSION['user_id'];
$raw_data = $user_id . '|' . $date;
$signature = hash_hmac('sha256', $raw_data, $secret_key);
$token_payload = json_encode([
    'uid' => $user_id,
    'date' => $date,
    'sig' => $signature
]);

// Encode for URL
$qr_data = urlencode($token_payload);
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . $qr_data;
?>

<div class="row justify-content-center mt-5">
    <div class="col-lg-6 col-md-8 text-center">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <h2 class="fw-bold text-primary mb-1">Halo, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                <p class="text-muted mb-4">Kartu Identitas Digital Harian</p>

                <div class="mb-4 position-relative d-inline-block">
                    <div class="p-3 border rounded bg-white shadow-sm">
                        <img src="<?php echo $qr_url; ?>" alt="QR Code Absensi" class="img-fluid qr-image">
                    </div>
                </div>

                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    QR Code ini hanya berlaku untuk tanggal: <br>
                    <strong><?php echo date('d F Y'); ?></strong>
                </div>

                <p class="small text-muted mt-3">
                    Tunjukkan QR Code ini kepada Admin / Petugas di Posko Absensi.
                </p>

                <details class="manual-token mt-4 text-start">
                    <summary class="small text-muted">QR tidak muncul? Tampilkan token manual</summary>
                    <label for="manual-token" class="small text-muted d-block mt-3 mb-1">Token absensi hari ini</label>
                    <textarea id="manual-token" class="form-control token-box" readonly><?php echo htmlspecialchars($token_payload); ?></textarea>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2 w-100" onclick="copyToken()">Salin Token</button>
                </details>
            </div>
        </div>
    </div>
</div>

<style>
    .qr-image {
        width: min(250px, 68vw);
        max-width: 100%;
        aspect-ratio: 1;
    }
    .token-box {
        min-height: 96px;
        resize: vertical;
        font-family: Consolas, "Courier New", monospace;
        font-size: 0.8rem;
        word-break: break-all;
    }
</style>

<script>
function copyToken() {
    const field = document.getElementById('manual-token');
    field.select();
    field.setSelectionRange(0, field.value.length);

    if (navigator.clipboard) {
        navigator.clipboard.writeText(field.value);
    } else {
        document.execCommand('copy');
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
