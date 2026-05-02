<?php
include 'database/koneksi.php';

// Ambil semua data APB Desa dari semua tahun
$query_apb_all = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC");

// Ambil semua pengeluaran dari semua tahun
$query_pengeluaran_all = mysqli_query($conn, "
    SELECT pd.*, apb.tahun as tahun_apb
    FROM pengeluaran_desa pd
    LEFT JOIN apb_desa apb ON pd.tahun = apb.tahun
    ORDER BY pd.tahun DESC, pd.tanggal DESC
");

// Hitung statistik per tahun
$stats_per_tahun = [];
$query_stats = mysqli_query($conn, "
    SELECT
        apb.tahun,
        apb.pendapatan,
        apb.belanja,
        COALESCE(SUM(pd.nominal), 0) as total_pengeluaran,
        (apb.pendapatan - COALESCE(SUM(pd.nominal), 0)) as sisa_dana
    FROM apb_desa apb
    LEFT JOIN pengeluaran_desa pd ON apb.tahun = pd.tahun
    GROUP BY apb.tahun, apb.pendapatan, apb.belanja
    ORDER BY apb.tahun DESC
");

while($stat = mysqli_fetch_assoc($query_stats)) {
    $stats_per_tahun[$stat['tahun']] = $stat;
}

// Hitung total keseluruhan
$query_total_keseluruhan = mysqli_query($conn, "
    SELECT
        (SELECT COALESCE(SUM(pendapatan), 0) FROM apb_desa) as total_pendapatan,
        (SELECT COALESCE(SUM(nominal), 0) FROM pengeluaran_desa) as total_pengeluaran
");
$total_keseluruhan = mysqli_fetch_assoc($query_total_keseluruhan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Keuangan Desa - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
<img src="Logo Desa.jpeg" alt="Logo" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-emerald-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-emerald-600 transition">Home</a>
                <a href="index.php#profil" class="hover:text-emerald-600 transition">Profil Desa</a>
                <a href="index.php#infografis" class="hover:text-emerald-600 transition">Infografis</a>
                <a href="index.php#listing" class="hover:text-emerald-600 transition">Listing</a>
                <a href="public/idm.php" class="hover:text-emerald-600 transition">IDM</a>
                <a href="index.php#berita" class="hover:text-emerald-600 transition">Berita</a>
                <a href="public/ppid.php" class="hover:text-emerald-600 transition">PPID</a>
                <a href="admin/login.php" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="pt-24 pb-12 bg-gradient-to-r from-emerald-600 to-emerald-800 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold mb-4">Detail Keuangan Desa Pripih</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Transparansi pengelolaan keuangan desa dari tahun ke tahun</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16">
        <div class="container mx-auto px-6">

            <!-- Ringkasan Keseluruhan -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Ringkasan Keseluruhan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-6 bg-emerald-50 rounded-lg">
                        <i class="fas fa-coins text-4xl text-emerald-600 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-800">Total Pendapatan</h3>
                        <p class="text-3xl font-bold text-emerald-600">Rp <?= number_format($total_keseluruhan['total_pendapatan'] ?? 0, 0, ',', '.'); ?></p>
                    </div>
                    <div class="text-center p-6 bg-red-50 rounded-lg">
                        <i class="fas fa-money-bill-wave text-4xl text-red-600 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-800">Total Pengeluaran</h3>
                        <p class="text-3xl font-bold text-red-600">Rp <?= number_format($total_keseluruhan['total_pengeluaran'] ?? 0, 0, ',', '.'); ?></p>
                    </div>
                    <div class="text-center p-6 bg-blue-50 rounded-lg">
                        <i class="fas fa-balance-scale text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-800">Sisa Dana</h3>
                        <p class="text-3xl font-bold text-blue-600">Rp <?= number_format(($total_keseluruhan['total_pendapatan'] ?? 0) - ($total_keseluruhan['total_pengeluaran'] ?? 0), 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Chart Container -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Grafik Keuangan Per Tahun</h2>
                <canvas id="keuanganChart" width="400" height="200"></canvas>
            </div>

            <!-- Detail Per Tahun -->
            <div class="space-y-8">
                <?php foreach($stats_per_tahun as $tahun => $stat): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-emerald-600 text-white p-6">
                        <h3 class="text-2xl font-bold">Tahun <?= $tahun ?></h3>
                        <p class="text-emerald-100">Anggaran Pendapatan dan Belanja Desa</p>
                    </div>

                    <div class="p-6">
                        <!-- Statistik Tahun Ini -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                            <div class="text-center p-4 bg-emerald-50 rounded-lg">
                                <h4 class="text-sm font-semibold text-gray-600">Pendapatan</h4>
                                <p class="text-2xl font-bold text-emerald-600">Rp <?= number_format($stat['pendapatan'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="text-center p-4 bg-red-50 rounded-lg">
                                <h4 class="text-sm font-semibold text-gray-600">Pengeluaran</h4>
                                <p class="text-2xl font-bold text-red-600">Rp <?= number_format($stat['total_pengeluaran'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="text-center p-4 bg-blue-50 rounded-lg">
                                <h4 class="text-sm font-semibold text-gray-600">Sisa Dana</h4>
                                <p class="text-2xl font-bold text-blue-600">Rp <?= number_format($stat['sisa_dana'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="text-center p-4 <?= $stat['sisa_dana'] >= 0 ? 'bg-green-50' : 'bg-red-50'; ?> rounded-lg">
                                <h4 class="text-sm font-semibold text-gray-600">Status</h4>
                                <p class="text-lg font-bold <?= $stat['sisa_dana'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?= $stat['sisa_dana'] >= 0 ? 'Surplus' : 'Defisit'; ?>
                                </p>
                            </div>
                        </div>

                        <!-- Daftar Pengeluaran -->
                        <div class="border-t pt-6">
                            <h4 class="text-xl font-bold text-gray-800 mb-4">Detail Pengeluaran Tahun <?= $tahun ?></h4>

                            <?php
                            // Ambil pengeluaran untuk tahun ini
                            $query_pengeluaran_tahun = mysqli_query($conn, "SELECT * FROM pengeluaran_desa WHERE tahun = $tahun ORDER BY tanggal DESC");
                            ?>

                            <?php if(mysqli_num_rows($query_pengeluaran_tahun) > 0): ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full table-auto border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50">
                                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Tanggal</th>
                                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Keterangan</th>
                                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 border-b">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($pengeluaran = mysqli_fetch_assoc($query_pengeluaran_tahun)): ?>
                                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                                    <td class="px-4 py-3 text-sm text-gray-600">
                                                        <?= date('d F Y', strtotime($pengeluaran['tanggal'])); ?>
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-gray-800">
                                                        <?= htmlspecialchars($pengeluaran['keterangan']); ?>
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-right font-semibold text-red-600">
                                                        Rp <?= number_format($pengeluaran['nominal'], 0, ',', '.'); ?>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-gray-100 font-bold">
                                                <td colspan="2" class="px-4 py-3 text-right border-t">Total Pengeluaran:</td>
                                                <td class="px-4 py-3 text-right text-red-600 border-t">
                                                    Rp <?= number_format($stat['total_pengeluaran'], 0, ',', '.'); ?>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                                    <i class="fas fa-receipt text-4xl mb-2"></i>
                                    <p>Belum ada pengeluaran tercatat untuk tahun <?= $tahun ?>.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-12">
                <a href="index.php" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-emerald-900 text-emerald-100 py-12">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
<img src="Logo Desa.jpeg" alt="Logo" class="w-12 h-12 grayscale brightness-200">
                    <div>
                        <h4 class="font-bold text-white text-lg">Pemerintah Desa Pripih</h4>
                        <p class="text-xs opacity-70">Kecamatan ... Kabupaten Kulon Progo</p>
                    </div>
                </div>
                <p class="text-sm opacity-80 leading-relaxed">Website resmi Pemerintah Desa Pripih sebagai media komunikasi dan transparansi publik.</p>
            </div>

            <div>
                <h5 class="text-white font-bold mb-4">Hubungi Kami</h5>
                <ul class="space-y-3 text-sm opacity-80">
                    <li><i class="fas fa-phone mr-2"></i> 0812-xxxx-xxxx</li>
                    <li><i class="fas fa-envelope mr-2"></i> admin@desaprih.go.id</li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Jl. Raya Pripih No. 1</li>
                </ul>
            </div>

            <div>
                <h5 class="text-white font-bold mb-4">Jelajahi</h5>
                <ul class="space-y-2 text-sm opacity-80">
                    <li><a href="https://kemendagri.go.id" class="hover:text-white">Website Kemendagri</a></li>
                    <li><a href="https://kulonprogokab.go.id" class="hover:text-white">Kabupaten Kulon Progo</a></li>
                    <li><a href="#" class="hover:text-white">Cek DPT Online</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center text-xs opacity-50 mt-12 pt-8 border-t border-emerald-800">
            © 2026 Pemerintah Desa Pripih. All rights reserved.
        </div>
    </footer>

    <script>
        // Chart.js untuk grafik keuangan
        const ctx = document.getElementById('keuanganChart').getContext('2d');
        const keuanganChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($stats_per_tahun)); ?>,
                datasets: [{
                    label: 'Pendapatan',
                    data: <?= json_encode(array_column($stats_per_tahun, 'pendapatan')); ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 1
                }, {
                    label: 'Pengeluaran',
                    data: <?= json_encode(array_column($stats_per_tahun, 'total_pengeluaran')); ?>,
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderColor: 'rgba(239, 68, 68, 1)',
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
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
