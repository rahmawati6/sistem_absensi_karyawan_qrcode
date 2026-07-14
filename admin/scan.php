<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Get All Office Locations from DB
$sql = "SELECT * FROM settings";
$result = $conn->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $locations[] = [
            'name' => $row['office_name'],
            'lat'  => (float) $row['latitude'],
            'lng'  => (float) $row['longitude'],
            'radius' => (int) $row['radius_meters']
        ];
    }
}
$locations_json = json_encode($locations);
$has_locations = count($locations) > 0;
?>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header bg-white border-0 text-center pt-4 pb-0">
                <div class="d-inline-block bg-primary bg-opacity-10 p-3 rounded-circle text-primary mb-2">
                    <i class="bi bi-qr-code-scan d-block" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold text-dark">Scanner Absensi (Admin)</h4>
                <div class="badge bg-light text-dark border px-3 py-2 mt-2">
                    <i class="bi bi-clock me-1"></i> <span id="server-clock" class="fw-mono fs-5">--:--:--</span> WIB
                </div>
                <p class="text-muted small mt-2">Pastikan Admin berada di lokasi posko untuk memvalidasi absensi.</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Status Box -->
                <div id="status-card" class="card border-0 bg-light mb-4">
                    <div class="card-body text-center p-3">
                        <h6 class="text-muted text-uppercase small fw-bold ls-1 mb-2">Status Lokasi Admin</h6>
                        <div id="status-box" class="d-flex align-items-center justify-content-center gap-2 text-muted">
                            <?php if ($has_locations): ?>
                                <i class="spinner-border spinner-border-sm text-secondary"></i> Menunggu GPS...
                            <?php else: ?>
                                <i class="bi bi-exclamation-triangle-fill text-danger"></i> Data lokasi belum tersedia. Jalankan setup atau isi pengaturan.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Scanner Section -->
                <div id="scanner-container" style="display:none;" class="animate-fade-in">
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success text-center mb-3">
                        <i class="bi bi-check-circle-fill me-1"></i> Lokasi Valid! Silahkan scan QR Pegawai.
                    </div>
                    
                    <div class="scanner-box position-relative rounded-3 overflow-hidden shadow-sm">
                        <div id="reader"></div>
                        <div class="scanner-help position-absolute bottom-0 start-0 w-100 p-2 text-center text-white small">
                            Arahkan kamera ke QR Code HP Pegawai
                        </div>
                    </div>

                    <details class="manual-scan mt-3">
                        <summary class="small text-muted">Kamera bermasalah? Input token manual</summary>
                        <div class="mt-3">
                            <label for="manual-token-input" class="form-label small fw-bold">Token dari halaman pegawai</label>
                            <textarea id="manual-token-input" class="form-control token-box" placeholder='Tempel token JSON dari pegawai'></textarea>
                            <button type="button" class="btn btn-primary w-100 mt-2" onclick="submitManualToken()">
                                Proses Token Manual
                            </button>
                        </div>
                    </details>
                </div>
                
                <button class="btn btn-outline-primary w-100 mt-4 py-2 rounded-pill fw-bold hover-scale" onclick="checkLocation()">
                    <i class="bi bi-geo-alt-fill me-1"></i> Refresh Lokasi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Inputs -->
<input type="hidden" id="admin_lat">
<input type="hidden" id="admin_lng">
<input type="hidden" id="valid_location_name">

<style>
    .fw-mono { font-family: 'Courier New', monospace; }
    .ls-1 { letter-spacing: 1px; }
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.02); }
    .animate-fade-in { animation: fadeIn 0.5s ease-in; }
    .scanner-box { background: #1f252b; padding-bottom: 42px; }
    .scanner-help { background: rgba(31, 37, 43, 0.92); z-index: 2; }
    #reader {
        background: #f8f9fc;
        border: 0 !important;
        border-radius: 0 !important;
        overflow: hidden;
        min-height: 240px;
    }
    #reader video {
        display: block;
        width: 100% !important;
        min-height: 240px;
        object-fit: cover;
    }
    #reader button {
        border: 0;
        border-radius: 8px;
        padding: 0.55rem 0.9rem;
        font-family: inherit;
        font-weight: 600;
    }
    .token-box {
        min-height: 96px;
        resize: vertical;
        font-family: Consolas, "Courier New", monospace;
        font-size: 0.8rem;
        word-break: break-all;
    }
    @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
</style>

<script>
    const officeLocations = <?php echo $locations_json; ?>;
    let html5QrcodeScanner;

    function toRad(value) { return value * Math.PI / 180; }
    function calculateDistance(lat1, lon1, lat2, lon2) {
        var R = 6371000; 
        var dLat = toRad(lat2 - lat1);
        var dLon = toRad(lon2 - lon1);
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function checkLocation() {
        if (!officeLocations.length) {
            document.getElementById('status-box').className = "d-flex align-items-center justify-content-center gap-2 text-danger fw-bold";
            document.getElementById('status-box').innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Data lokasi belum tersedia';
            return;
        }

        document.getElementById('status-box').innerHTML = '<i class="spinner-border spinner-border-sm text-secondary"></i> Mencari Lokasi...';
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(successLocation, errorLocation, { enableHighAccuracy: true });
        } else {
            alert("Geolocation error.");
        }
    }

    function successLocation(position) {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;
        
        document.getElementById('admin_lat').value = userLat;
        document.getElementById('admin_lng').value = userLng;

        let isValid = false;
        let validLocName = "";

        for (let i = 0; i < officeLocations.length; i++) {
            let loc = officeLocations[i];
            let dist = calculateDistance(loc.lat, loc.lng, userLat, userLng);
            if (dist <= loc.radius) {
                isValid = true;
                validLocName = loc.name;
                break; 
            }
        }

        const statusBox = document.getElementById('status-box');
        const scannerContainer = document.getElementById('scanner-container');

        if (isValid) {
            document.getElementById('valid_location_name').value = validLocName;
            statusBox.className = "d-flex align-items-center justify-content-center gap-2 text-success fw-bold";
            statusBox.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Terhubung: ' + validLocName;
            scannerContainer.style.display = "block";

            if (!html5QrcodeScanner) {
                html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
                html5QrcodeScanner.render(onScanSuccess, onScanError);
            }
        } else {
            statusBox.className = "d-flex align-items-center justify-content-center gap-2 text-danger fw-bold";
            statusBox.innerHTML = '<i class="bi bi-x-circle-fill"></i> Di Luar Jangkauan';
            scannerContainer.style.display = "none";
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear();
                html5QrcodeScanner = null;
            }
            
            Swal.fire({
                icon: 'warning',
                title: 'Jarak Jauh',
                text: 'Admin harus berada di lokasi pabrik untuk melakukan scanning.'
            });
        }
    }

    function errorLocation() {
        document.getElementById('status-box').innerHTML = 'Gagal GPS';
    }

    function onScanError() {
        // Scanner library calls this often while searching; keep UI quiet.
    }

    function onScanSuccess(decodedText, decodedResult) {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear();
        }
        submitAttendanceToken(decodedText);
    }

    function submitManualToken() {
        const token = document.getElementById('manual-token-input').value.trim();
        if (!token) {
            Swal.fire({
                icon: 'warning',
                title: 'Token Kosong',
                text: 'Tempel token dari halaman pegawai terlebih dahulu.'
            });
            return;
        }

        submitAttendanceToken(token);
    }

    function submitAttendanceToken(token) {
        Swal.fire({
            title: 'Memproses Absensi',
            text: 'Validasi token pegawai...',
            didOpen: () => { Swal.showLoading() }
        });

        const formData = new FormData();
        formData.append('qr_token', token); 
        formData.append('lat', document.getElementById('admin_lat').value);
        formData.append('lng', document.getElementById('admin_lng').value);
        formData.append('location_name', document.getElementById('valid_location_name').value);

        fetch('../api/process_attendance.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `Absensi <b>${data.name}</b> tercatat.<br>Lokasi: ${data.location}`,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => { location.reload(); });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message,
                }).then(() => { location.reload(); });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Server tidak mengembalikan respons absensi yang valid.'
            }).then(() => { location.reload(); });
        });
    }

    checkLocation();

    // Clock
    function updateClock() {
        const now = new Date();
        const options = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
        document.getElementById('server-clock').innerText = new Intl.DateTimeFormat('id-ID', options).format(now);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
