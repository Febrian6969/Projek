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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potensi Peternakan - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="path/to/logo.png" alt="Logo" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-blue-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="../index.php" class="hover:text-blue-600 transition">Home</a>
                <a href="../index.php#profil" class="hover:text-blue-600 transition">Profil Desa</a>
                <a href="../index.php#infografis" class="hover:text-blue-600 transition">Infografis</a>
                <a href="../admin/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <section class="pt-24 pb-16 bg-gradient-to-r from-emerald-500 via-green-600 to-orange-500 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold mb-4">Potensi Peternakan Desa Pripih</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Pengembangan peternakan modern dan berkelanjutan</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://source.unsplash.com/800x400/?livestock,farm,animals" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-emerald-800 mb-6">Peternakan Unggulan Desa Pripih</h2>

                        <div class="prose prose-lg text-gray-600 leading-relaxed">
                            <p class="mb-4">Desa Pripih memiliki potensi peternakan yang menjanjikan dengan ternak unggulan dan pengolahan hasil peternakan berkualitas.</p>

                            <h3 class="text-xl font-semibold text-emerald-700 mt-8 mb-4">Komoditas Ternak Unggulan:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Sapi potong dan sapi perah berkualitas</li>
                                <li>Kambing etawa dan domba lokal</li>
                                <li>Ayam ras petelur dan pedaging</li>
                                <li>Ikan lele dan nila sistem bioflok</li>
                                <li>Lebah madu produktif</li>
                            </ul>

                            <h3 class="text-xl font-semibold text-emerald-700 mt-8 mb-4">Pengembangan Peternakan:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Penerapan kandang modern dan biogas</li>
                                <li>Produksi pakan ternak lokal berkualitas</li>
                                <li>Pengolahan susu, daging, dan telur</li>
                                <li>Sertifikasi halal dan organik</li>
                                <li>Kemitraan dengan pengusaha peternak</li>
                            </ul>

                            <div class="bg-emerald-50 p-6 rounded-lg mt-8">
                                <h4 class="text-lg font-semibold text-emerald-800 mb-2">Informasi Ternak & Pakan Ternak</h4>
                                <p class="text-gray-600">Untuk informasi penjualan ternak, bibit, dan pakan, silakan hubungi:</p>
                                <p class="text-emerald-700 font-semibold mt-2">Kepala Desa Pripih - <?= $data_umum['nama_kades'] ?? 'Nama Kepala Desa'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-emerald-900 text-emerald-100 py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm opacity-80">© 2026 Pemerintah Desa Pripih. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
