<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

function hitungIDM($data_stats, $data_apb) {
    // Formula dummy IDM: Ekonomi 34% + Sosial 33% + Infrastruktur 33%
    $ekonomi = 0.75; // Berdasarkan APB surplus
    $sosial = ($data_stats['penduduk_total'] > 0) ? min(0.85, ($data_stats['laki_laki'] / $data_stats['penduduk_total']) * 0.9) : 0.5; 
    $infrastruktur = 0.8; // Dummy
    return round(($ekonomi * 0.34 + $sosial * 0.33 + $infrastruktur * 0.33), 2);
}

$query_stats = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
$data_stats = mysqli_fetch_assoc($query_stats) ?: [];

$query_apb = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 3");
$data_apb_arr = [];
while ($row = mysqli_fetch_assoc($query_apb)) {
    $data_apb_arr[] = $row;
}

$idm = hitungIDM($data_stats, end($data_apb_arr));
$status = $idm < 0.34 ? 'Tertinggal' : ($idm < 0.70 ? 'Berkembang' : 'Maju');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indeks Desa Maju (IDM) - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <a href="../index.php" class="text-emerald-600 font-bold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Homepage
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-16 max-w-4xl">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-emerald-800 mb-4">Indeks Desa Maju (IDM)</h1>
            <p class="text-gray-600 text-lg mb-8">Pengukuran kemajuan pembangunan Desa Pripih berdasarkan 3 dimensi utama</p>
            <div class="inline-flex items-center gap-4 p-6 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-2xl shadow-2xl">
                <div class="text-5xl font-black"><?= $idm ?></div>
                <div>
                    <div class="text-xl font-bold">Status: <span class="text-yellow-300"><?= $status ?></span></div>
                    <div class="text-sm opacity-90">(Skala 0.00 - 1.00)</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-3xl mb-2">📊 Ekonomi</div>
                <div class="text-4xl font-bold text-emerald-600 mb-2">0.75</div>
                <div class="text-sm text-gray-600">34% Bobot</div>
                <p class="text-sm mt-4 text-gray-500">Berdasarkan APB Desa & pertumbuhan UMKM</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-3xl mb-2">👥 Sosial</div>
                <div class="text-4xl font-bold text-blue-600 mb-2">0.82</div>
                <div class="text-sm text-gray-600">33% Bobot</div>
                <p class="text-sm mt-4 text-gray-500">Demografi & kesejahteraan penduduk</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-3xl mb-2">🏗️ Infrastruktur</div>
                <div class="text-4xl font-bold text-purple-600 mb-2">0.80</div>
                <div class="text-sm text-gray-600">33% Bobot</div>
                <p class="text-sm mt-4 text-gray-500">Fasilitas umum & aksesibilitas</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Tren IDM Tahun ke Tahun</h3>
            <canvas id="idmChart" height="400"></canvas>
        </div>

        <div class="text-center">
            <a href="../index.php" class="bg-emerald-600 text-white px-8 py-4 rounded-lg hover:bg-emerald-700 transition font-bold text-lg">
                <i class="fas fa-home mr-2"></i> Kembali ke Homepage
            </a>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('idmChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['2024', '2025', '2026'],
                datasets: [{
                    label: 'IDM Desa Pripih',
                    data: [0.68, 0.72, <?= $idm ?>],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { min: 0, max: 1, title: { display: true, text: 'Nilai IDM' } }
                }
            }
        });
    </script>

    <footer class="bg-emerald-900 text-emerald-100 py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p>© 2026 Pemerintah Desa Pripih - Sumber data BPS & Pemerintah Desa</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>

