<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Mengambil Data dari Database dengan error handling
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data_umum      = $query_settings ? mysqli_fetch_assoc($query_settings) : [];

$query_stats    = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
$data_stats     = $query_stats ? mysqli_fetch_assoc($query_stats) : [];

$query_apb      = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1");
$data_apb       = $query_apb ? mysqli_fetch_assoc($query_apb) : [];

$query_berita   = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
$query_produk   = mysqli_query($conn, "SELECT * FROM produk_umkm ORDER BY id DESC LIMIT 4");
$query_galeri   = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC LIMIT 6");

// Function to format currency

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Pripih - Website Resmi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
<img src="../Logo Desa.jpeg" alt="Logo" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-blue-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="#home" class="hover:text-blue-600 transition">Home</a>
                <a href="#profil" class="hover:text-blue-600 transition">Profil Desa</a>
                <a href="#infografis" class="hover:text-blue-600 transition">Infografis</a>
                <a href="#listing" class="hover:text-blue-600 transition">Listing</a>
                <a href="#idm" class="hover:text-blue-600 transition">IDM</a>
                <a href="#berita" class="hover:text-blue-600 transition">Berita</a>
                <a href="#ppid" class="hover:text-blue-600 transition">PPID</a>
                <a href="../admin/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <section id="home" class="relative h-screen w-full">
        <div class="absolute inset-0 bg-[url('uploads/desa.jpg')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 container mx-auto px-6 h-full flex flex-col justify-center items-center text-center text-white">
            <h2 class="text-5xl font-bold mb-4">Selamat Datang di Desa Pripih</h2>
            <p class="text-xl opacity-90 max-w-2xl">Mewujudkan desa yang mandiri, asri, dan sejahtera melalui gotong royong dan inovasi digital.</p>
        </div>
    </section>

    <section class="py-16 -mt-20 relative z-20">
        <div class="container mx-auto px-6">
            <div class="bg-white rounded-xl shadow-xl p-8">
                <div class="text-center mb-10">
                    <h3 class="text-2xl font-bold text-emerald-800 uppercase tracking-wide">Mengenal Desa</h3>
                    <p class="text-gray-500 mt-2">Eksplorasi informasi seputar pemerintahan, data, dan potensi desa.</p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <a href="struktur_lengkap.php" class="group flex flex-col items-center p-6 border rounded-lg hover:border-emerald-500 hover:shadow-lg transition" target="_self">
                        <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl mb-4 group-hover:bg-emerald-600 group-hover:text-white transition">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <span class="font-semibold text-gray-700">Profil Desa</span>
                    </a>
<a href="infografis.php" class="group flex flex-col items-center p-6 border rounded-lg hover:border-emerald-500 hover:shadow-lg transition" target="_self">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span class="font-semibold text-gray-700">Infografis</span>
                    </a>
<a href="idm.php" class="group flex flex-col items-center p-6 border rounded-lg hover:border-emerald-500 hover:shadow-lg transition" target="_self">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 text-2xl mb-4 group-hover:bg-yellow-600 group-hover:text-white transition">
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="font-semibold text-gray-700">IDM</span>
                    </a>
<a href="ppid.php" class="group flex flex-col items-center p-6 border rounded-lg hover:border-emerald-500 hover:shadow-lg transition" target="_self">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 text-2xl mb-4 group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <span class="font-semibold text-gray-700">PPID</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

<section id="profil" class="py-16 bg-white">
        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2">
                <h3 class="text-3xl font-bold text-emerald-800 mb-2">Sambutan Kepala Desa Pripih</h3>
                <h4 class="text-xl font-semibold text-gray-700 mb-6 uppercase"><?= $data_umum['nama_kades']; ?></h4>
                <div class="prose text-gray-600 leading-relaxed text-justify">
                    <p><?= nl2br($data_umum['sambutan_kades']); ?></p>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <div class="relative w-80 h-80">
                    <img src="../kepaladesa.jpeg" alt="Kepala Desa" class="w-full h-full object-cover rounded-full border-8 border-gray-100 shadow-2xl">

                    <div class="absolute bottom-0 right-0 bg-emerald-600 text-white p-3 rounded-full shadow-lg">
                        <i class="fas fa-quote-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 bg-gray-50">
        <div class="container mx-auto px-6">
            <h3 class="text-2xl font-bold text-center text-emerald-800 mb-8">Peta Wilayah Desa</h3>
            <div class="w-full h-96 bg-gray-200 rounded-xl overflow-hidden shadow-md relative group cursor-pointer">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.902!2d110.123456!3d-7.789012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNDcnMjQuNCJTIDExMMKwMDcnMjQuMyJF!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all duration-300 flex items-center justify-center">
                    <a href="https://maps.app.goo.gl/G29xE7PLK25wPPPp9"
                       target="_blank"
                       class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl opacity-0 group-hover:opacity-100">
                        <i class="fas fa-external-link-alt mr-2"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-map-marker-alt mr-1 text-emerald-600"></i>
                    Klik peta untuk melihat lokasi Desa Pripih di Google Maps
                </p>
            </div>
        </div>
    </section>

<section id="idm" class="py-16 bg-white">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-between items-end mb-8">
                <div class="text-left">
                    <h3 class="text-2xl font-bold text-emerald-800">SOTK</h3>
                    <p class="text-gray-500">Struktur Organisasi dan Tata Kerja</p>
                </div>
                <a href="struktur_lengkap.php" class="text-sm font-bold text-emerald-600 hover:underline"><i class="fas fa-sitemap mr-1"></i> LIHAT STRUKTUR LENGKAP</a>
            </div>
            
            <div class="bg-emerald-50 p-8 rounded-xl border border-emerald-100 inline-block">
                 <img src="../kepaladesa.jpeg" alt="Pemimpin" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover border-4 border-white shadow-md">

                 <h4 class="font-bold text-lg"><?= $data_umum['nama_kades']; ?></h4>
                 <p class="text-emerald-600 text-sm">Kepala Desa</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="text-2xl font-bold text-emerald-800">Administrasi Penduduk</h3>
                    <p class="text-gray-500">Data demografi terbaru desa secara real-time.</p>
                </div>
                <a href="penduduk_public.php" class="inline-flex items-center text-sm font-bold text-gray-600 hover:text-emerald-600 border px-4 py-2 rounded-lg bg-white shadow-sm hover:shadow-md transition">
                    <i class="fas fa-users mr-2"></i> LIHAT DETAIL PENDUDUK
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-emerald-600 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data_stats['penduduk_total']); ?></h4>
                        <span class="text-sm opacity-80">Penduduk</span>
                    </div>
                    <i class="fas fa-users text-4xl opacity-20"></i>
                </div>
                <div class="bg-emerald-500 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data_stats['laki_laki']); ?></h4>
                        <span class="text-sm opacity-80">Laki-laki</span>
                    </div>
                    <i class="fas fa-male text-4xl opacity-20"></i>
                </div>
                <div class="bg-emerald-500 text-white p-6 rounded-lg flex justify-between items-center">
                    <div>
                        <h4 class="text-4xl font-bold"><?= number_format($data_stats['perempuan']); ?></h4>
                        <span class="text-sm opacity-80">Perempuan</span>
                    </div>
                    <i class="fas fa-female text-4xl opacity-20"></i>
                </div>
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= $data_stats['kepala_keluarga']; ?></span>
                    <span class="text-xs">Kepala Keluarga</span>
                </div>
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= $data_stats['penduduk_sementara']; ?></span>
                    <span class="text-xs">Penduduk Sementara</span>
                </div>
                <div class="bg-emerald-700 text-white p-4 rounded-lg text-center">
                    <span class="block text-2xl font-bold"><?= $data_stats['mutasi_penduduk']; ?></span>
                    <span class="text-xs">Mutasi Penduduk</span>
                </div>
            </div>
        </div>
    </section>

<section id="infografis" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h3 class="text-2xl font-bold text-emerald-800 mb-8">Diagram Statistik & Dana Desa</h3>

            <div class="flex flex-col md:flex-row gap-8 items-center bg-gray-50 p-8 rounded-xl shadow-inner">
                <div class="md:w-1/2 flex justify-center">
                    <canvas id="danaChart" width="300" height="300"></canvas>
                </div>

                <div class="md:w-1/2 w-full">
                    <?php
                    // Hitung total pengeluaran tahun ini
                    $tahun_sekarang = date('Y');
                    $query_total_pengeluaran = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran_desa WHERE tahun = $tahun_sekarang");
                    $total_pengeluaran = mysqli_fetch_assoc($query_total_pengeluaran)['total'] ?? 0;

                    // Hitung sisa dana tahun lalu
                    $tahun_lalu = $tahun_sekarang - 1;
                    $query_sisa_lalu = mysqli_query($conn, "
                        SELECT (pendapatan - belanja) as sisa
                        FROM apb_desa
                        WHERE tahun = $tahun_lalu
                    ");
                    $sisa_tahun_lalu = mysqli_fetch_assoc($query_sisa_lalu)['sisa'] ?? 0;

                    $total_dana = $data_apb['pendapatan'] + $sisa_tahun_lalu;
                    $sisa_dana = $total_dana - $total_pengeluaran;
                    ?>

                    <div class="mb-4 border-b pb-4">
                        <span class="text-gray-500 text-sm">Total Dana Tersedia</span>
                        <h4 class="text-3xl font-bold text-emerald-700"><?= formatRupiah($total_dana); ?></h4>
                        <p class="text-xs text-gray-500">Termasuk sisa tahun lalu: <?= formatRupiah($sisa_tahun_lalu); ?></p>
                    </div>
                    <div class="mb-4 border-b pb-4">
                        <span class="text-gray-500 text-sm">Total Pengeluaran</span>
                        <h4 class="text-3xl font-bold text-red-600"><?= formatRupiah($total_pengeluaran); ?></h4>
                        <p class="text-xs text-gray-500">Berdasarkan detail pengeluaran</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-gray-500 text-sm">Sisa Dana</span>
                        <h4 class="text-3xl font-bold <?php echo ($sisa_dana >= 0) ? 'text-blue-600' : 'text-red-600'; ?>">
                            <?= formatRupiah($sisa_dana); ?>
                        </h4>
                        <p class="text-xs <?php echo ($sisa_dana >= 0) ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo ($sisa_dana >= 0) ? 'Surplus' : 'Defisit'; ?>
                        </p>
                    </div>
                    <a href="../keuangan_public.php" class="inline-flex items-center text-sm font-bold text-gray-600 hover:text-emerald-600 border px-4 py-2 rounded-lg bg-white shadow-sm hover:shadow-md transition">
                        <i class="fas fa-file-invoice-dollar mr-2"></i> LIHAT DETAIL KEUANGAN
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        const ctx = document.getElementById('danaChart').getContext('2d');
        const danaChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Pendapatan', 'Belanja'],
                datasets: [{
                    data: [<?= $data_apb['pendapatan']; ?>, <?= $data_apb['belanja']; ?>],
                    backgroundColor: ['#047857', '#dc2626'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>

    <section id="berita" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-emerald-800">Berita Desa</h3>
<a href="berita.php" class="text-sm font-bold text-gray-500 hover:text-emerald-600"><i class="fas fa-newspaper mr-1"></i> LIHAT BERITA LAINNYA</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php while($berita = mysqli_fetch_assoc($query_berita)): ?>
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
                    <div class="h-48 overflow-hidden">
                        <img src="uploads/berita/<?= $berita['gambar']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6">
                        <span class="text-xs text-emerald-600 font-bold mb-2 block"><?= $berita['tanggal']; ?></span>
                        <h4 class="text-lg font-bold mb-2 leading-tight group-hover:text-emerald-600"><?= $berita['judul']; ?></h4>
                        <p class="text-gray-500 text-sm line-clamp-3"><?= substr($berita['konten'], 0, 100); ?>...</p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-emerald-800">POTENSI DESA</h3>
                    <p class="text-sm text-gray-500">Ekonomi, Kesenian, Pertanian, Peternakan, Kelestarian Lingkungan</p>
                </div>
                <a href="#" class="text-xs uppercase font-bold border-b border-black">Lihat Potensi Lainnya</a>
            </div>

            <div class="relative w-full h-[400px] rounded-2xl overflow-hidden shadow-2xl group">
                <img src="https://source.unsplash.com/1200x600/?waterfall,nature" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-black/80 to-transparent text-white">
                    <h4 class="text-3xl font-bold mb-2">CURUG SAWER</h4>
                    <p class="text-sm max-w-xl mb-4">Objek wisata air terjun yang menyuguhkan pemandangan alam menakjubkan. Pesona air jernih dan udara sejuk.</p>
                    <a href="#" class="inline-block px-4 py-2 bg-white text-emerald-900 rounded font-bold text-xs hover:bg-emerald-100"><i class="fas fa-eye mr-2"></i> LIHAT WISATA</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h3 class="text-2xl font-bold text-emerald-800 mb-8">Bidang Potensi Desa</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <a href="potensi_ekonomi.php" class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer">
                    <div class="h-48 overflow-hidden">
                        <img src="https://source.unsplash.com/400x300/?economy,business" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-emerald-800 mb-2 group-hover:text-emerald-600">Ekonomi</h4>
                        <p class="text-gray-600 text-sm">Pengembangan ekonomi desa melalui UMKM dan koperasi yang berkelanjutan.</p>
                        <div class="mt-4 text-emerald-600 text-sm font-semibold opacity-0 group-hover:opacity-100 transition">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail
                        </div>
                    </div>
                </a>

                <a href="potensi_kesenian.php" class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer">
                    <div class="h-48 overflow-hidden">
                        <img src="https://source.unsplash.com/400x300/?arts,traditional,culture" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-emerald-800 mb-2 group-hover:text-emerald-600">Kesenian</h4>
                        <p class="text-gray-600 text-sm">Kekayaan seni tradisional dan budaya desa.</p>
                        <div class="mt-4 text-emerald-600 text-sm font-semibold opacity-0 group-hover:opacity-100 transition">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail
                        </div>
                    </div>
                </a>

                <a href="potensi_pertanian.php" class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer">
                    <div class="h-48 overflow-hidden">
                        <img src="https://source.unsplash.com/400x300/?agriculture,farm" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-emerald-800 mb-2 group-hover:text-emerald-600">Pertanian</h4>
                        <p class="text-gray-600 text-sm">Sektor pertanian sebagai tulang punggung ekonomi desa.</p>
                        <div class="mt-4 text-emerald-600 text-sm font-semibold opacity-0 group-hover:opacity-100 transition">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail
                        </div>
                    </div>
                </a>

                <a href="potensi_kreatif.php" class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer">
                    <div class="h-48 overflow-hidden">
                        <img src="https://source.unsplash.com/400x300/?creative,art" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-emerald-800 mb-2 group-hover:text-emerald-600">Industri Kreatif</h4>
                        <p class="text-gray-600 text-sm">Pengembangan seni dan kerajinan tangan khas desa.</p>
                        <div class="mt-4 text-emerald-600 text-sm font-semibold opacity-0 group-hover:opacity-100 transition">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail
                        </div>
                    </div>
                </a>

                <a href="potensi_lingkungan.php" class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition md:col-span-2 lg:col-span-1 group cursor-pointer">
                    <div class="h-48 overflow-hidden">
                        <img src="https://source.unsplash.com/400x300/?environment,forest" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-emerald-800 mb-2 group-hover:text-emerald-600">Kelestarian Lingkungan</h4>
                        <p class="text-gray-600 text-sm">Upaya pelestarian alam dan lingkungan hidup desa.</p>
                        <div class="mt-4 text-emerald-600 text-sm font-semibold opacity-0 group-hover:opacity-100 transition">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

<section id="listing" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h3 class="text-2xl font-bold text-emerald-800 mb-8 border-l-4 border-emerald-600 pl-4">BELI DARI DESA</h3>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php if(mysqli_num_rows($query_produk) > 0): ?>
                    <?php while($produk = mysqli_fetch_assoc($query_produk)): ?>
                    <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
                        <div class="h-40 bg-gray-200 rounded mb-4 overflow-hidden">
                            <img src="uploads/produk/<?= $produk['gambar']; ?>" class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-gray-800"><?= $produk['nama_produk']; ?></h4>
                        <p class="text-emerald-600 font-bold"><?= formatRupiah($produk['harga']); ?></p>
                        <a href="https://wa.me/<?= $produk['kontak_penjual']; ?>" class="mt-3 block text-center bg-emerald-100 text-emerald-700 py-2 rounded text-sm hover:bg-emerald-200">Beli Sekarang</a>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-4 text-center py-8 bg-gray-100 rounded text-gray-400">
                        <i class="fas fa-shopping-basket text-4xl mb-2"></i>
                        <p>Belum ada produk desa yang dipasarkan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-emerald-800">GALERI DESA</h3>
                <a href="https://drive.google.com/drive/folders/1-EZlrbV2tVSLWwm12G2V5AkXbJUivFLx" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-gray-100 rounded hover:bg-emerald-100 transition text-sm font-semibold">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/12/Google_Drive_icon_%282020%29.svg" class="w-5 h-5">
                    Lihat Dokumen Penduduk
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                 <?php while($foto = mysqli_fetch_assoc($query_galeri)): ?>
                    <div class="relative group h-48 overflow-hidden rounded">
                        <img src="uploads/galeri/<?= $foto['gambar']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                            <span class="text-white text-xs font-bold"><?= $foto['judul']; ?></span>
                        </div>
                    </div>
                 <?php endwhile; ?>
            </div>
        </div>
    </section>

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

</body>
</html>
