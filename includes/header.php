<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_subdir = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/employee/') !== false);
$root_path = $is_subdir ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi PT Aulia Rahmawati</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --dark-bg: #1a1c23;
            --light-bg: #f3f4f6;
            --card-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --card-hover-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: #2d3748;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            margin: 0;
        }

        html, body {
            width: 100%;
            max-width: 100%;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        .container {
            width: min(1140px, calc(100% - 2rem));
            margin-left: auto;
            margin-right: auto;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-left: -0.75rem;
            margin-right: -0.75rem;
        }

        .row > [class*="col"] {
            width: 100%;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            min-width: 0;
        }

        .g-4 {
            row-gap: 1.5rem;
        }

        .justify-content-center { justify-content: center; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .d-flex { display: flex; }
        .flex-wrap { flex-wrap: wrap; }
        .flex-column { flex-direction: column; }
        .flex-grow-1 { flex-grow: 1; }
        .flex-shrink-0 { flex-shrink: 0; }
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 1rem; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .mx-auto { margin-left: auto; margin-right: auto; }
        .ms-auto { margin-left: auto; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 3rem; }
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-5 { margin-bottom: 3rem; }
        .me-1 { margin-right: 0.25rem; }
        .me-2 { margin-right: 0.5rem; }
        .ms-1 { margin-left: 0.25rem; }
        .p-0 { padding: 0 !important; }
        .p-2 { padding: 0.5rem; }
        .p-3 { padding: 1rem; }
        .p-4 { padding: 1.5rem; }
        .p-5 { padding: 3rem; }
        .px-3 { padding-left: 1rem; padding-right: 1rem; }
        .px-4 { padding-left: 1.5rem; padding-right: 1.5rem; }
        .px-5 { padding-left: 3rem; padding-right: 3rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
        .w-100 { width: 100%; }
        .h-100 { height: 100%; }
        .small { font-size: 0.875rem; }
        .lead { font-size: 1.15rem; }
        .display-3 { font-size: 3.5rem; line-height: 1.1; }
        .text-muted { color: #6c757d; }
        .text-primary { color: var(--primary-color); }
        .text-secondary { color: var(--secondary-color); }
        .text-success { color: var(--success-color); }
        .text-danger { color: var(--danger-color); }
        .text-warning { color: var(--warning-color); }
        .text-info { color: var(--info-color); }
        .text-white { color: #fff; }
        .bg-white { background: #fff; }
        .bg-light { background: #f8f9fc; }
        .bg-dark { background: #1f252b; }
        .rounded { border-radius: 8px; }
        .rounded-3 { border-radius: 12px; }
        .rounded-4 { border-radius: 14px; }
        .rounded-circle { border-radius: 50%; }
        .rounded-pill { border-radius: 999px; }
        .shadow { box-shadow: var(--card-shadow); }
        .shadow-sm { box-shadow: var(--card-shadow); }
        .shadow-lg { box-shadow: var(--card-hover-shadow); }
        .border-0 { border: 0 !important; }
        .overflow-hidden { overflow: hidden; }

        @media (min-width: 768px) {
            .col-md-4 { width: 33.333333%; }
            .col-md-5 { width: 41.666667%; }
            .col-md-6 { width: 50%; }
            .col-md-8 { width: 66.666667%; }
            .col-md-12 { width: 100%; }
        }

        @media (min-width: 992px) {
            .col-lg-4 { width: 33.333333%; }
            .col-lg-6 { width: 50%; }
            .col-lg-10 { width: 83.333333%; }
            .col-lg-11 { width: 91.666667%; }
        }

        /* Navbar Modernization */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), #224abe) !important;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.5rem;
            white-space: normal;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.2s;
            margin: 0 5px;
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
            color: #fff !important;
        }

        /* Card Modernization */
        .card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .card:hover {
            box-shadow: var(--card-hover-shadow);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.5rem;
            font-weight: 600;
        }

        .hero-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            white-space: normal;
            overflow-wrap: anywhere;
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), #224abe);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #224abe, var(--primary-color));
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        /* Map & Specifics */
        #map { 
            height: 500px; 
            width: 100%; 
            border-radius: 15px; 
            z-index: 1;
        }
        
        #reader { 
            width: 100%; 
            border-radius: 10px; 
            overflow: hidden; 
        }

        /* Utilities */
        .fw-bold { font-weight: 700 !important; }
        .text-small { font-size: 0.85rem; }

        @media (max-width: 991.98px) {
            .navbar {
                padding: 0.75rem 0;
            }

            .navbar-brand {
                font-size: 1.1rem;
                max-width: calc(100vw - 96px);
                line-height: 1.25;
            }

            .navbar-nav {
                align-items: stretch !important;
                gap: 0.35rem;
                padding-top: 0.75rem;
            }

            .nav-link {
                margin: 0;
                padding: 0.65rem 0.75rem;
                border-radius: 10px;
            }

            .nav-link:hover {
                transform: none;
                background: rgba(255,255,255,0.1);
            }

            .nav-link.btn {
                margin-left: 0 !important;
                text-align: center;
            }

            .container {
                max-width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            body {
                font-size: 0.95rem;
            }

            .navbar {
                margin-bottom: 1.5rem !important;
            }

            .card {
                border-radius: 12px;
            }

            .card-header,
            .card-body,
            .card-footer {
                padding: 1rem !important;
            }

            .btn {
                width: 100%;
            }

            h1, .display-3 {
                font-size: 2rem !important;
                line-height: 1.15;
            }

            h2 {
                font-size: 1.45rem;
            }

            h3, h4 {
                font-size: 1.2rem;
            }

            #map {
                height: 360px;
                border-radius: 12px;
            }

            .table-responsive {
                margin: 0 -0.25rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-building-check me-2"></i>PT Aulia Rahmawati
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['role'])): ?>
                        <?php 
                            $dashboard_link = ($_SESSION['role'] === 'admin') ? $root_path . 'admin/index.php' : $root_path . 'employee/index.php';
                        ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $dashboard_link; ?>"><i class="bi bi-house-door me-1"></i> Dashboard</a></li>
                        
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo $root_path; ?>admin/absensi.php"><i class="bi bi-file-earmark-text me-1"></i> Laporan</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo $root_path; ?>admin/peta.php"><i class="bi bi-map me-1"></i> Peta</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo $root_path; ?>admin/settings.php"><i class="bi bi-gear-fill me-1"></i> Pengaturan</a></li>
                        <?php elseif ($_SESSION['role'] === 'employee'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo $root_path; ?>employee/absensi.php"><i class="bi bi-calendar-check me-1"></i> Riwayat Absensi</a></li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link btn btn-danger text-white ms-lg-3 px-4 py-2 shadow-sm rounded-pill" href="<?php echo $root_path; ?>logout.php">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container flex-grow-1">

