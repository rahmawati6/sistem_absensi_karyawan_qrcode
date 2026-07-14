<?php
session_start();
// Check if user is logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Fetch all attendance records
$sql = "SELECT a.*, u.full_name, u.username 
        FROM attendance a 
        JOIN users u ON a.user_id = u.id 
        ORDER BY a.check_in_time DESC";
$result = $conn->query($sql);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <h2 class="fw-bold text-primary">Laporan Data Absensi</h2>
            <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <p class="text-muted">Pantau kehadiran seluruh pegawai secara real-time.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="attendanceTable" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Pegawai</th>
                        <th>Tanggal & Waktu</th>
                        <th>Lokasi Absen</th>
                        <th class="text-center">Koordinat</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        $no = 1;
                        while($row = $result->fetch_assoc()) { 
                            // Format Date
                            $date = date('d F Y', strtotime($row['check_in_time']));
                            $time = date('H:i', strtotime($row['check_in_time']));
                            
                            // Status Badge
                            $status_badge = '<span class="badge bg-success">Hadir</span>';
                            if($row['status'] == 'Telat') {
                                $status_badge = '<span class="badge bg-warning text-dark">Telat</span>';
                            }
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></div>
                            <small class="text-muted">@<?php echo htmlspecialchars($row['username']); ?></small>
                        </td>
                        <td>
                            <div><i class="bi bi-calendar-event me-1 text-primary"></i> <?php echo $date; ?></div>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo $time; ?> WIB</small>
                        </td>
                        <td>
                            <i class="bi bi-building-fill text-secondary me-1"></i> 
                            <?php echo htmlspecialchars($row['location_name']); ?>
                        </td>
                        <td class="text-center">
                            <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="bi bi-geo-alt-fill"></i> Maps
                            </a>
                        </td>
                        <td class="text-center"><?php echo $status_badge; ?></td>
                    </tr>
                    <?php 
                        }
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#attendanceTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json',
            },
            order: [[2, 'desc']] // Sort by Date Time Descending by default
        });
    });
</script>

<style>
    #attendanceTable {
        min-width: 760px;
    }

    @media (max-width: 575.98px) {
        .dataTables_wrapper .row {
            gap: 0.75rem;
        }

        .dataTables_filter,
        .dataTables_length {
            text-align: left !important;
        }
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
