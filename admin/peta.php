<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php'; 

// Fetch Factory Metadata from DB
$factories = [];
$result = $conn->query("SELECT * FROM factories");
if ($result) {
    while($row = $result->fetch_assoc()) {
        $factories[$row['unit_name']] = [
            'image' => $row['image_path'],
            'desc' => $row['description']
        ];
    }
}
$factories_json = json_encode($factories);
?>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Peta Sebaran Pabrik</h4>
    </div>
    <div class="card-body">
        <div id="map"></div>
        <div class="mt-3 legend-wrap">
            <h5>Legenda Kapasitas Produksi:</h5>
            <span class="badge bg-danger">Merah (< 1000 Ton)</span>
            <span class="badge bg-warning text-dark">Kuning (1000 - 2000 Ton)</span>
            <span class="badge bg-success">Hijau (> 2000 Ton)</span>
        </div>
    </div>
</div>

<script>
    // Initialize Map
    var map = L.map('map').setView([-6.3648, 106.9933], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Factory DB Data passed from PHP
    var factoryData = <?php echo $factories_json; ?>;

    function getColor(capacity) {
        return capacity > 2000 ? 'green' :
               capacity >= 1000 ? 'yellow' :
               'red';
    }

    function style(feature) {
        var cap = feature.properties.k_produk || feature.properties.k_product || 0;
        return {
            fillColor: getColor(cap),
            weight: 2,
            opacity: 1,
            color: 'white',
            dashArray: '3',
            fillOpacity: 0.7
        };
    }

    function onEachFeature(feature, layer) {
        var props = feature.properties;
        var name = props.nama_unit || props.nama_unik || "Unknown";
        var cap = props.k_produk || props.k_product || 0;
        
        var imgName = 'default.png'; 
        var desc = '';
        
        if (factoryData[name]) {
            imgName = factoryData[name].image;
            desc = factoryData[name].desc;
        }
        
        var content = `
            <div style="text-align:center; min-width:200px;">
                <h6 class="fw-bold">${name}</h6>
                <div class="mb-2">
                    <img src="../assets/img/${imgName}" alt="${name}" 
                         style="width:100%; height:auto; max-height:150px; object-fit:cover; border-radius:5px; border:1px solid #ddd;">
                </div>
                <p class="mb-1 text-muted small">${desc}</p>
                <div class="badge bg-primary">Kapasitas: ${cap} Ton</div>
            </div>
        `;
        layer.bindPopup(content);
    }

    // Load GeoJSON (Updated Path)
    fetch('../data/geo_gabungan_3.geojson')
        .then(response => response.json())
        .then(data => {
            L.geoJSON(data, {
                style: style,
                onEachFeature: onEachFeature
            }).addTo(map);
            
            var geoJsonLayer = L.geoJSON(data);
            map.fitBounds(geoJsonLayer.getBounds());
        })
        .catch(err => console.error('Error loading GeoJSON:', err));

</script>

<style>
    .legend-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    .legend-wrap h5 {
        width: 100%;
        margin-bottom: 0.25rem;
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
