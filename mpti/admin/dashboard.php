<?php
session_start();
include '../database/koneksi.php';

/** @var mysqli $conn */
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Proses logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Mengambil data untuk dashboard
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data_umum = mysqli_fetch_assoc($query_settings) ?: [];

$query_stats = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
$data_stats = mysqli_fetch_assoc($query_stats) ?: [];

$query_apb = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1");
$data_apb = mysqli_fetch_assoc($query_apb) ?: [];

$query_berita_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita");
$berita_count = mysqli_fetch_assoc($query_berita_count)['total'];

$query_produk_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk_umkm");
$produk_count = mysqli_fetch_assoc($query_produk_count)['total'];

$query_galeri_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri");
$galeri_count = mysqli_fetch_assoc($query_galeri_count)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">

    <!-- Sidebar -->
    <div class="flex h-screen">
        <div class="w-64 bg-emerald-800 text-white">
            <div class="p-6 border-b border-emerald-700">
                <div class="flex items-center gap-3">
<img src="../Logo Desa.jpeg" alt="Logo" class="w-10 h-10">
                    <div>
                        <h2 class="font-bold text-lg">Admin Panel</h2>
                        <p class="text-sm opacity-75">Desa Pripih</p>
                    </div>
                </div>
            </div>

            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="dashboard.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="pengaturan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan Umum</span>
                        </a>
                    </li>
                    <li>
                        <a href="penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-users"></i>
                            <span>Data Penduduk</span>
                        </a>
                    </li>
                    <li>
                        <a href="../keuangan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Keuangan Desa</span>
                        </a>
                    </li>
                    <li>
                        <a href="berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-newspaper"></i>
                            <span>Berita</span>
                        </a>
                    </li>
                    <li>
                        <a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-shopping-bag"></i>
                            <span>Produk UMKM</span>
                        </a>
                    </li>
                    <li>
                        <a href="galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-images"></i>
                            <span>Galeri</span>
                        </a>
                    </li>
                    <li>
                        <a href="task.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-tasks"></i>
                            <span>Manajemen Tugas</span>
                        </a>
                    </li>
                    <li>
                        <a href="struktur.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-sitemap"></i>
                            <span>Struktur Organisasi</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="absolute bottom-0 w-64 p-4 border-t border-emerald-700">
                <a href="?logout=1" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-red-300 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4 flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-600">Selamat datang, <?php echo $_SESSION['admin_username']; ?></span>
                        <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center text-white">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-emerald-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo number_format($data_stats['penduduk_total'] ?? 0); ?></h3>
                                <p class="text-sm text-gray-600">Total Penduduk</p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo $berita_count; ?></h3>
                                <p class="text-sm text-gray-600">Total Berita</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                <i class="fas fa-newspaper text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo $produk_count; ?></h3>
                                <p class="text-sm text-gray-600">Produk UMKM</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600">
                                <i class="fas fa-shopping-bag text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo $galeri_count; ?></h3>
                                <p class="text-sm text-gray-600">Foto Galeri</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                                <i class="fas fa-images text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts and Content -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Population Chart -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Demografi Penduduk</h3>
                        <canvas id="populationChart" width="400" height="300"></canvas>
                    </div>

                    <!-- Financial Chart -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">APB Desa <?php echo $data_apb['tahun'] ?? date('Y'); ?></h3>
                        <canvas id="financeChart" width="400" height="300"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="pengaturan.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-cog text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Kelola Pengaturan</span>
                        </a>
                        <a href="penduduk.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-users text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Data Penduduk</span>
                        </a>
                        <a href="../keuangan.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-money-bill-wave text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Keuangan Desa</span>
                        </a>
                        <a href="upload.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-images text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Upload Foto Desa</span>
                        </a>
                        <a href="berita.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-newspaper text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Berita Desa</span>
                        </a>
                        <a href="produk.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-shopping-bag text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Produk UMKM</span>
                        </a>
                        <a href="galeri.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-images text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Galeri Foto</span>
                        </a>
                        <a href="task.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                            <i class="fas fa-tasks text-2xl text-gray-400 mb-2"></i>
                            <span class="text-sm font-medium text-gray-600">Manajemen Tugas</span>
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Population Chart
        const populationCtx = document.getElementById('populationChart').getContext('2d');
        const populationChart = new Chart(populationCtx, {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?php echo $data_stats['laki_laki'] ?? 0; ?>, <?php echo $data_stats['perempuan'] ?? 0; ?>],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Finance Chart
        const financeCtx = document.getElementById('financeChart').getContext('2d');
        const financeChart = new Chart(financeCtx, {
            type: 'bar',
            data: {
                labels: ['Pendapatan', 'Belanja'],
                datasets: [{
                    label: 'Rupiah',
                    data: [<?php echo $data_apb['pendapatan'] ?? 0; ?>, <?php echo $data_apb['belanja'] ?? 0; ?>],
                    backgroundColor: ['#10b981', '#ef4444'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });


    </script>

</body>
</html>
