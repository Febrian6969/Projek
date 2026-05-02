<?php
include 'database/koneksi.php';

// Ambil data penduduk
$query_stats = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
$data = mysqli_fetch_assoc($query_stats);

// Ambil data umum desa untuk link Google Drive
$query_settings = mysqli_query($conn, "SELECT link_google_drive FROM general_settings LIMIT 1");
$settings = mysqli_fetch_assoc($query_settings);

$total_gender = (int)($data['laki_laki'] ?? 0) + (int)($data['perempuan'] ?? 0);
$rasio_laki = $total_gender > 0 ? (int)($data['laki_laki'] ?? 0) / $total_gender : 0;
$rasio_perempuan = $total_gender > 0 ? (int)($data['perempuan'] ?? 0) / $total_gender : 0;

$kategori_umur = [
    'Anak-anak' => (int)($data['anak_anak'] ?? 0),
    'Remaja' => (int)($data['remaja'] ?? 0),
    'Lansia' => (int)($data['lansia'] ?? 0)
];

$umur_laki = [];
$umur_perempuan = [];
foreach ($kategori_umur as $jumlah) {
    $umur_laki[] = (int)round($jumlah * $rasio_laki);
    $umur_perempuan[] = max(0, $jumlah - end($umur_laki));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk Desa Pripih</title>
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
                <img src="Logo Desa.jpeg" alt="Logo Desa Pripih" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-emerald-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-emerald-600 transition">Home</a>
                <a href="#profil" class="hover:text-emerald-600 transition">Profil Desa</a>
                <a href="#infografis" class="hover:text-emerald-600 transition">Infografis</a>
                <a href="#listing" class="hover:text-emerald-600 transition">Listing</a>
                <a href="#idm" class="hover:text-emerald-600 transition">IDM</a>
                <a href="#berita" class="hover:text-emerald-600 transition">Berita</a>
                <a href="#ppid" class="hover:text-emerald-600 transition">PPID</a>
                <a href="admin/login.php" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="pt-24 pb-12 bg-gradient-to-r from-emerald-600 to-emerald-800 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold mb-4">Data Penduduk Desa Pripih</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Informasi demografi dan statistik penduduk secara real-time</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16">
        <div class="container mx-auto px-6">

            <!-- Statistik Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-emerald-600 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data['penduduk_total'] ?? 0); ?></h4>
                        <span class="text-sm opacity-80">Total Penduduk</span>
                    </div>
                    <i class="fas fa-users text-4xl opacity-20"></i>
                </div>
                <div class="bg-emerald-500 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data['laki_laki'] ?? 0); ?></h4>
                        <span class="text-sm opacity-80">Laki-laki</span>
                    </div>
                    <i class="fas fa-male text-4xl opacity-20"></i>
                </div>
                <div class="bg-emerald-500 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data['perempuan'] ?? 0); ?></h4>
                        <span class="text-sm opacity-80">Perempuan</span>
                    </div>
                    <i class="fas fa-female text-4xl opacity-20"></i>
                </div>
            </div>

            <!-- Statistik Detail -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= number_format($data['kepala_keluarga'] ?? 0); ?></span>
                    <span class="text-xs">Kepala Keluarga</span>
                </div>
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= number_format($data['penduduk_sementara'] ?? 0); ?></span>
                    <span class="text-xs">Penduduk Sementara</span>
                </div>
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= number_format($data['mutasi_penduduk'] ?? 0); ?></span>
                    <span class="text-xs">Mutasi Penduduk</span>
                </div>
            </div>

            <!-- Chart Container -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Komposisi Penduduk</h2>
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="md:w-1/2 flex justify-center">
                        <div class="w-full max-w-sm h-72">
                            <canvas id="pendudukChart"></canvas>
                        </div>
                    </div>
                    <div class="md:w-1/2 space-y-4">
                        <div class="flex items-center gap-4 p-4 bg-blue-50 rounded-lg">
                            <div class="w-4 h-4 bg-blue-500 rounded"></div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Laki-laki</h4>
                                <p class="text-2xl font-bold text-blue-600"><?= number_format($data['laki_laki'] ?? 0); ?> orang</p>
                                <p class="text-sm text-gray-600">
                                    <?php
                                    $total = ($data['laki_laki'] ?? 0) + ($data['perempuan'] ?? 0);
                                    $persen = $total > 0 ? round((($data['laki_laki'] ?? 0) / $total) * 100, 1) : 0;
                                    echo $persen . '% dari total penduduk';
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-pink-50 rounded-lg">
                            <div class="w-4 h-4 bg-pink-500 rounded"></div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Perempuan</h4>
                                <p class="text-2xl font-bold text-pink-600"><?= number_format($data['perempuan'] ?? 0); ?> orang</p>
                                <p class="text-sm text-gray-600">
                                    <?php
                                    $persen = $total > 0 ? round((($data['perempuan'] ?? 0) / $total) * 100, 1) : 0;
                                    echo $persen . '% dari total penduduk';
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-2 text-center">Kategori Umur per Gender</h2>
                <p class="text-sm text-gray-500 text-center mb-6">Diagram batang berdasarkan kategori umur dan rasio gender penduduk</p>
                <div class="w-full max-w-3xl h-80 mx-auto">
                    <canvas id="umurGenderChart"></canvas>
                </div>
            </div>

            <!-- Dokumentasi Penduduk -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Dokumentasi Penduduk</h2>
                <div class="text-center">
                    <p class="text-gray-600 mb-6">
                        Untuk informasi lebih detail dan dokumentasi lengkap penduduk Desa Pripih,
                        silakan akses folder Google Drive berikut:
                    </p>
                    <a href="https://drive.google.com/drive/folders/1-EZlrbV2tVSLWwm12G2V5AkXbJUivFLx"
                       target="_blank"
                       class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition transform hover:scale-105 shadow-lg">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/1/12/Google_Drive_icon_%282020%29.svg" class="w-8 h-8">
                        <div class="text-left">
                            <div>Buka Dokumentasi</div>
                            <div class="text-sm opacity-90">Google Drive</div>
                        </div>
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                    <p class="text-sm text-gray-500 mt-4">
                        <i class="fas fa-info-circle mr-1"></i>
                        Folder ini berisi data lengkap penduduk, KK, dan dokumentasi terkait
                    </p>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Informasi Tambahan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-emerald-600 pl-4">Data Demografi</h3>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex justify-between">
                                <span>Rasio Jenis Kelamin:</span>
                                <span class="font-semibold">
                                    <?php
                                    $laki = $data['laki_laki'] ?? 0;
                                    $perempuan = $data['perempuan'] ?? 0;
                                    if ($perempuan > 0) {
                                        $rasio = round($laki / $perempuan, 2);
                                        echo $rasio . ' : 1';
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </span>
                            </li>
                            <li class="flex justify-between">
                                <span>Rata-rata KK:</span>
                                <span class="font-semibold">
                                    <?php
                                    $kk = $data['kepala_keluarga'] ?? 0;
                                    $total = $data['penduduk_total'] ?? 0;
                                    if ($kk > 0) {
                                        $rata = round($total / $kk, 1);
                                        echo $rata . ' orang/KK';
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </span>
                            </li>
                            <li class="flex justify-between">
                                <span>Penduduk Sementara:</span>
                                <span class="font-semibold"><?= number_format($data['penduduk_sementara'] ?? 0); ?> orang</span>
                            </li>
                        </ul>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-emerald-600 pl-4">Status Mutasi</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-emerald-600"><?= number_format($data['mutasi_penduduk'] ?? 0); ?></p>
                                <p class="text-sm text-gray-600">Penduduk dengan mutasi</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    Data mutasi penduduk dalam periode terakhir
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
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
                    <img src="Logo Desa.jpeg" alt="Logo Desa Pripih" class="w-12 h-12 grayscale brightness-200">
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
                    <li><i class="fas fa-envelope mr-2"></i> admin@desapripih.go.id</li>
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
        // Chart.js untuk diagram pie penduduk
        const ctx = document.getElementById('pendudukChart').getContext('2d');
        const pendudukChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?= $data['laki_laki'] ?? 0; ?>, <?= $data['perempuan'] ?? 0; ?>],
                    backgroundColor: ['#3b82f6', '#ec4899'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                                return context.label + ': ' + context.parsed.toLocaleString('id-ID') + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        const umurGenderCtx = document.getElementById('umurGenderChart').getContext('2d');
        new Chart(umurGenderCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($kategori_umur)); ?>,
                datasets: [
                    {
                        label: 'Laki-laki',
                        data: <?= json_encode($umur_laki); ?>,
                        backgroundColor: '#3b82f6',
                        borderRadius: 6
                    },
                    {
                        label: 'Perempuan',
                        data: <?= json_encode($umur_perempuan); ?>,
                        backgroundColor: '#ec4899',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y.toLocaleString('id-ID') + ' orang';
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
