<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = $_POST['id'] ?? [];
    $names = $_POST['office_name'] ?? [];
    $latitudes = $_POST['latitude'] ?? [];
    $longitudes = $_POST['longitude'] ?? [];
    $radii = $_POST['radius'] ?? [];

    $stmt = $conn->prepare("UPDATE settings SET office_name = ?, latitude = ?, longitude = ?, radius_meters = ? WHERE id = ?");
    $saved = 0;

    foreach ($ids as $index => $id) {
        $office_name = trim($names[$index] ?? '');
        $latitude = $latitudes[$index] ?? '';
        $longitude = $longitudes[$index] ?? '';
        $radius = $radii[$index] ?? '';
        $id = (int) $id;

        if ($id <= 0 || $office_name === '' || !is_numeric($latitude) || !is_numeric($longitude) || !is_numeric($radius)) {
            continue;
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;
        $radius = max(1, (int) $radius);

        $stmt->bind_param("sddii", $office_name, $latitude, $longitude, $radius, $id);
        if ($stmt->execute()) {
            $saved++;
        }
    }

    if ($saved > 0) {
        $message = "<div class='alert alert-success'>Pengaturan lokasi berhasil disimpan.</div>";
    } else {
        $message = "<div class='alert alert-warning'>Tidak ada data lokasi yang diperbarui. Periksa input koordinat dan radius.</div>";
    }
}

$result = $conn->query("SELECT * FROM settings ORDER BY id ASC");
$settings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $settings[] = $row;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Pengaturan Lokasi Absensi</h4>
            </div>
            <div class="card-body">
                <?php echo $message; ?>

                <?php if (empty($settings)): ?>
                    <div class="alert alert-danger">
                        Data lokasi belum tersedia. Jalankan <strong>install/setup.php</strong> untuk membuat data awal.
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="table-responsive">
                            <table class="table align-middle settings-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Lokasi</th>
                                        <th style="width: 18%;">Latitude</th>
                                        <th style="width: 18%;">Longitude</th>
                                        <th style="width: 15%;">Radius (m)</th>
                                        <th style="width: 12%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($settings as $index => $row): ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="id[]" value="<?php echo (int) $row['id']; ?>">
                                                <input type="text" name="office_name[]" class="form-control" value="<?php echo htmlspecialchars($row['office_name']); ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="latitude[]" id="lat-<?php echo $index; ?>" class="form-control" value="<?php echo htmlspecialchars($row['latitude']); ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="longitude[]" id="lng-<?php echo $index; ?>" class="form-control" value="<?php echo htmlspecialchars($row['longitude']); ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" min="1" name="radius[]" class="form-control" value="<?php echo htmlspecialchars($row['radius_meters']); ?>" required>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="getLocation(<?php echo $index; ?>)">
                                                    <i class="bi bi-geo-alt-fill"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-text mb-3">
                            Tombol lokasi akan mengisi koordinat pada baris yang dipilih memakai GPS perangkat admin.
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Semua Lokasi</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function getLocation(index) {
    if (!navigator.geolocation) {
        alert("Browser tidak mendukung geolocation.");
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            document.getElementById("lat-" + index).value = position.coords.latitude;
            document.getElementById("lng-" + index).value = position.coords.longitude;
        },
        function(error) {
            alert("Gagal mengambil lokasi: " + error.message);
        },
        { enableHighAccuracy: true }
    );
}
</script>

<style>
    .settings-table {
        min-width: 860px;
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
