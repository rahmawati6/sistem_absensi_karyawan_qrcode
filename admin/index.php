<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<div class="row justify-content-center mb-5 mt-5">
    <div class="col-lg-10 text-center">
        <h1 class="display-3 fw-bold mb-3" style="background: linear-gradient(120deg, var(--primary-color), #224abe); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Admin Dashboard</h1>
        <p class="lead text-secondary mb-4 mx-auto" style="max-width: 700px;">
            Sistem Manajemen Absensi & Geolocation PT Aulia Rahmawati.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap dashboard-actions">
            <a href="scan.php" class="btn btn-primary btn-lg shadow-lg px-5 py-3 rounded-pill hover-scale">
                <i class="bi bi-qr-code-scan me-2"></i>Scan Pegawai
            </a>
            <a href="peta.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill hover-scale">
                <i class="bi bi-map me-2"></i>Lihat Peta
            </a>
        </div>
    </div>
</div>

<style>
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: translateY(-3px); }
    @media (max-width: 575.98px) {
        .dashboard-actions .btn {
            width: 100%;
            padding: 0.85rem 1rem !important;
        }
        .hero-card:hover {
            transform: none;
        }
    }
</style>

<!-- Features Grid -->
<div class="row g-4 justify-content-center">
    <!-- Card Scan -->
    <div class="col-md-4">
        <div class="card h-100 hero-card border-0">
            <div class="card-body text-center p-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="bi bi-qr-code"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Scanner Absensi</h3>
                    <p class="text-muted mb-4">Gunakan kamera untuk memindai QR Code dinamis milik pegawai.</p>
                </div>
                <a href="scan.php" class="btn btn-primary w-100 rounded-pill">Buka Scanner <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Card MAP -->
    <div class="col-md-4">
        <div class="card h-100 hero-card border-0">
            <div class="card-body text-center p-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="bi bi-map"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Peta Pabrik</h3>
                    <p class="text-muted mb-4">Visualisasi interaktif sebaran lokasi pabrik beserta data kapasitas produksinya.</p>
                </div>
                <a href="peta.php" class="btn btn-success w-100 rounded-pill" style="background: linear-gradient(135deg, #1cc88a, #13855c); border:none;">Lihat Peta <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Card Settings -->
    <div class="col-md-4">
        <div class="card h-100 hero-card border-0">
            <div class="card-body text-center p-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Pengaturan</h3>
                    <p class="text-muted mb-4">Kelola titik koordinat kantor pusat dan cabang untuk validasi sistem.</p>
                </div>
                <a href="settings.php" class="btn btn-warning text-white w-100 rounded-pill" style="background: linear-gradient(135deg, #f6c23e, #dda20a); border:none;">Konfigurasi <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
