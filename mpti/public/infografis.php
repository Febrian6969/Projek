<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

$query_stats = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
$data_stats = mysqli_fetch_assoc($query_stats) ?: [];

$query_apb = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1");
$data_apb = mysqli_fetch_assoc($query_apb) ?: [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infografis Desa Pripih</title>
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

    <div class="container mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-emerald-800 mb-4">Infografis Desa Pripih</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Visualisasi data statistik dan perkembangan desa terkini</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <!-- Penduduk Chart -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Demografi Penduduk</h2>
                <canvas id="pendudukChart" height="300"></canvas>
                <div class="mt-6 grid grid-cols-2 gap-4 text-center">
                    <div>
                        <div class="text-2xl font-bold text-emerald-600"><?= number_format($data_stats['laki_laki'] ?? 0); ?></div>
                        <div class="text-sm text-gray-600">Laki-laki</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-orange-500"><?= number_format($data_stats['perempuan'] ?? 0); ?></div>
                        <div class="text-sm text-gray-600">Perempuan</div>
                    </div>
                </div>
            </div>

            <!-- Keuangan Chart -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Anggaran Pendapatan Belanja (APB Desa)</h2>
                <canvas id="apbChart" height="300"></canvas>
                <div class="mt-6 text-center">
                    <div class="text-xl font-bold text-emerald-600">Surplus Rp <?= number_format(($data_apb['pendapatan'] ?? 0) - ($data_apb['belanja'] ?? 0), 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>

        <div class="text-center">
                <a href="../index.php" class="bg-emerald-600 text-white px-8 py-4 rounded-lg hover:bg-emerald-700 transition font-bold text-lg">
                <i class="fas fa-home mr-2"></i> Kembali ke Homepage
            </a>
        </div>
    </div>

    <script>
        // Penduduk Doughnut
        new Chart(document.getElementById('pendudukChart'), {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?= $data_stats['laki_laki'] ?? 0; ?>, <?= $data_stats['perempuan'] ?? 0; ?>],
                    backgroundColor: ['#10b981', '#f59e0b']
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });

        // APB Bar
        new Chart(document.getElementById('apbChart'), {
            type: 'bar',
            data: {
                labels: ['Pendapatan', 'Belanja'],
                datasets: [{
                    data: [<?= $data_apb['pendapatan'] ?? 0; ?>, <?= $data_apb['belanja'] ?? 0; ?>],
                    backgroundColor: ['#10b981', '#ef4444']
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    </script>

    <footer class="bg-emerald-900 text-emerald-100 py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p>© 2026 Pemerintah Desa Pripih</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>

