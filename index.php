<?php
session_start();
// If already logged in, redirect to respective dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: employee/index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi PT. JAYA ABADI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #224abe;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
            overflow-x: hidden;
            margin: 0;
        }
        html, body { width: 100%; max-width: 100%; }
        *, *::before, *::after { box-sizing: border-box; }
        .container { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 1rem; }
        .text-center { text-align: center; }
        .d-inline-block { display: inline-block; }
        .bg-white { background: #fff; }
        .p-3 { padding: 1rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-5 { margin-bottom: 3rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-5 { margin-top: 3rem; }
        .small { font-size: 0.875rem; }
        .lead { font-size: 1.15rem; }
        .text-muted { color: #6c757d; }
        .text-dark { color: #212529; }
        .text-primary { color: var(--primary-color); }
        .fw-bold { font-weight: 700; }
        .shadow-sm { box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.08); }
        .rounded-circle { border-radius: 50%; }
        .portal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(280px, 360px));
            gap: 1.5rem;
            justify-content: center;
            max-width: 920px;
            margin-left: auto;
            margin-right: auto;
        }
        .portal-grid > * {
            min-width: 0;
            width: 100%;
        }
        .justify-content-center { justify-content: center; }
        .card { background: #fff; box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.08); }
        .h-100 { height: 100%; }
        .p-5 { padding: 2rem; }
        .btn {
            display: inline-block;
            border: 0;
            padding: 0.75rem 1rem;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-dark { background: #212529; color: #fff; }
        .btn-primary { background: var(--primary-color); color: #fff; }
        .w-100 { width: 100%; }
        .rounded-pill { border-radius: 999px; }
        .portal-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s;
            cursor: pointer;
            overflow: hidden;
            width: 100%;
            min-width: 0;
        }
        .portal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.175) !important;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
        }
        .bg-admin { background: linear-gradient(135deg, #1a1c23, #2d3748); color: white; }
        .bg-employee { background: linear-gradient(135deg, #4e73df, #224abe); color: white; }
        @media (max-width: 767.98px) {
            .portal-grid { grid-template-columns: minmax(0, 1fr); }
        }
        h1 {
            font-size: clamp(1.55rem, 5vw, 2.5rem);
            line-height: 1.15;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .portal-card h3 {
            font-size: clamp(1.2rem, 4vw, 1.75rem);
        }
        .portal-card p,
        .portal-card button {
            overflow-wrap: anywhere;
            word-break: break-word;
            max-width: 100%;
        }
        @media (max-width: 575.98px) {
            body { align-items: flex-start; }
            h1 { font-size: 1.5rem; max-width: 100%; }
            .lead { font-size: 0.95rem; max-width: 18rem; margin-left: auto; margin-right: auto; overflow-wrap: anywhere; }
            .portal-card { padding: 1.5rem !important; border-radius: 14px; }
            .portal-card:hover { transform: none; }
            .icon-box { width: 64px; height: 64px; font-size: 2rem; margin-bottom: 1rem; }
            .btn { white-space: normal; }
            .portal-card p { max-width: 18rem; margin-left: auto; margin-right: auto; font-size: 0.95rem; }
            .portal-card .btn { font-size: 0.9rem; padding-left: 0.6rem; padding-right: 0.6rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-5">
            <div class="d-inline-block bg-white p-3 rounded-circle shadow-sm mb-3">
                <i class="bi bi-building-check text-primary" style="font-size: 3rem;"></i>
            </div>
            <h1 class="fw-bold text-dark">PT. JAYA ABADI</h1>
            <p class="text-muted lead">Sistem Absensi & Geolocation Management</p>
        </div>

        <div class="portal-grid">
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 portal-card shadow-sm text-center p-5" onclick="location.href='admin/login.php'">
                    <div class="icon-box bg-admin shadow">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h3 class="fw-bold">PORTAL ADMIN</h3>
                    <p class="text-muted">Kelola data pegawai, peta lokasi, dan laporan kehadiran.</p>
                    <button class="btn btn-dark w-100 rounded-pill mt-3">MASUK SEBAGAI ADMIN</button>
                </div>
            </div>
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 portal-card shadow-sm text-center p-5" onclick="location.href='employee/login.php'">
                    <div class="icon-box bg-employee shadow">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h3 class="fw-bold">PORTAL PEGAWAI</h3>
                    <p class="text-muted">Generate QR Code harian dan cek riwayat absensi pribadi.</p>
                    <button class="btn btn-primary w-100 rounded-pill mt-3">MASUK SEBAGAI PEGAWAI</button>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 text-muted small">
            &copy; <?php echo date('Y'); ?> PT. JAYA ABADI. All rights reserved.
        </div>
    </div>
</body>
</html>
