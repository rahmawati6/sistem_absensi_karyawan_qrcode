<?php
session_start();
include __DIR__ . '/../includes/db.php';

// If already logged in as employee, skip to dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] == 'employee') {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id, username, password, full_name, role FROM users WHERE username = ? AND role = 'employee'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $password_valid = password_verify($password, $row['password']) || hash_equals($row['password'], $password);

        if ($password_valid) {
            if (hash_equals($row['password'], $password)) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->bind_param("si", $new_hash, $row['id']);
                $update->execute();
            }

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role'];

            header("Location: index.php");
            exit();
        }
    }

    $error = "Username/Password salah atau Anda bukan Pegawai!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pegawai Login - PT Aulia Rahmawati</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #4e73df; --secondary-color: #224abe; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Poppins', sans-serif; overflow-x: hidden;
            padding: 1.25rem;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; padding: 3rem 2.5rem;
            width: 320px; max-width: 100%;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .brand-logo {
            width: 70px; height: 70px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem; font-size: 2rem; color: white;
        }
        .form-control {
            background: #f8f9fc; border: 1px solid #e3e6f0;
            padding: 0.8rem 1rem; border-radius: 10px;
            display: block; width: 100%; box-sizing: border-box;
        }
        .form-control:focus { background: white; border-color: var(--primary-color); box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.1); }
        .btn-login {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); border: none; width: 100%;
            padding: 0.8rem; border-radius: 10px; font-weight: 600; margin-top: 1rem; color: white;
        }
        .text-start { text-align: left; }
        .d-block { display: block; }
        .text-muted { color: #6c757d !important; }
        label { display: block; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-4 { margin-top: 1.5rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .small { font-size: 0.875rem; }
        @media (max-width: 575.98px) {
            body { align-items: flex-start; justify-content: flex-start; }
            .login-card { padding: 2rem 1.25rem; border-radius: 14px; max-width: 100%; }
            .brand-logo { width: 58px; height: 58px; font-size: 1.65rem; }
        }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <div class="brand-logo"><i class="bi bi-person-badge-fill"></i></div>
        <h3 class="fw-bold mb-1 text-dark">Pegawai Portal</h3>
        <p class="text-muted mb-4">Silahkan masuk untuk akses fitur pegawai</p>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-0 text-danger small py-2"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="small mb-1 text-dark">Username Pegawai</label>
                <input type="text" name="username" class="form-control" placeholder="karyawan1" required autofocus>
            </div>
            <div class="mb-4 text-start">
                <label class="small mb-1 text-dark">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-login">MASUK SEKARANG <i class="bi bi-arrow-right-short"></i></button>
        </form>
        <a href="../index.php" class="d-block mt-4 text-muted small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Portal</a>
    </div>
</body>
</html>
