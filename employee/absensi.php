<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM attendance WHERE user_id = ? ORDER BY check_in_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="row justify-content-center mt-5">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-white p-4 border-0">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold text-primary mb-1">Riwayat Absensi</h2>
                        <p class="text-muted mb-0">Daftar kehadiran Anda di PT Aulia Rahmawati</p>
                    </div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 history-table">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3 border-0">Tanggal & Waktu</th>
                                <th class="px-4 py-3 border-0">Lokasi / Unit</th>
                                <th class="px-4 py-3 border-0">Status</th>
                                <th class="px-4 py-3 border-0 text-end">Koordinat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="px-4 py-3 border-0">
                                            <div class="fw-bold text-dark"><?php echo date('d F Y', strtotime($row['check_in_time'])); ?></div>
                                            <small class="text-muted"><?php echo date('H:i:s', strtotime($row['check_in_time'])); ?> WIB</small>
                                        </td>
                                        <td class="px-4 py-3 border-0">
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill font-weight-normal">
                                                <i class="bi bi-geo-alt-fill me-1"></i> <?php echo htmlspecialchars($row['location_name']); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 border-0">
                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 border-0 text-end text-muted font-monospace small">
                                            <?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-clipboard-x display-4 d-block mb-3 opacity-50"></i>
                                            Belum ada riwayat absensi.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white p-4 border-0">
                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark small mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Halaman ini digunakan sebagai bukti kehadiran jika terjadi kesalahan sistem pada dashboard admin.
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .history-table {
        min-width: 680px;
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
