<?php
include 'database/koneksi.php';

// Mengambil Data dari Database dengan error handling
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data_umum      = $query_settings ? mysqli_fetch_assoc($query_settings) : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potensi Kesenian - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="Logo Desa.jpeg" alt="Logo Desa Pripih" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-blue-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-blue-600 transition">Home</a>
                <a href="index.php#profil" class="hover:text-blue-600 transition">Profil Desa</a>
                <a href="index.php#infografis" class="hover:text-blue-600 transition">Infografis</a>
                <a href="admin/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <section class="pt-24 pb-16 bg-gradient-to-r from-purple-500 via-purple-600 to-violet-600 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold mb-4">Potensi Kesenian Desa Pripih</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Kekayaan seni tradisional dan pertunjukan budaya autentik</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://source.unsplash.com/800x400/?arts,traditional,culture" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-purple-800 mb-6">Kesenian Tradisional Desa Pripih</h2>

                        <div class="prose prose-lg text-gray-600 leading-relaxed">
                            <p class="mb-4">Desa Pripih memiliki potensi kesenian yang kaya dengan berbagai seni tradisional dan pertunjukan budaya autentik.</p>

                            <h3 class="text-xl font-semibold text-purple-700 mt-8 mb-4">Kesenian Unggulan:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Tari Kecak - Tarian sakral dengan iringan suara</li>
                                <li>Gamelan Gendang - Musik tradisional khas desa</li>
                                <li>Wayang Kulit - Pertunjukan epik cerita Mahabharata</li>
                                <li>Seni Ukir Kayu - Kerajinan seni halus</li>
                                <li>Karawitan - Paduan suara gamelan tradisional</li>
                            </ul>

                            <h3 class="text-xl font-semibold text-purple-700 mt-8 mb-4">Aktivitas & Pelestarian:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Workshop seni untuk pemuda desa</li>
                                <li>Pertunjukan rutin di balai desa</li>
                                <li>Pelatihan oleh seniman senior</li>
                                <li>Festival kesenian tahunan</li>
                                <li>Dokumentasi dan arsip digital</li>
                            </ul>

                            <div class="bg-purple-50 p-6 rounded-lg mt-8">
                                <h4 class="text-lg font-semibold text-purple-800 mb-2">Informasi Workshop & Pertunjukan</h4>
                                <p class="text-gray-600">Untuk informasi jadwal workshop dan pertunjukan kesenian, silakan hubungi:</p>
                                <p class="text-purple-700 font-semibold mt-2">Kepala Desa Pripih - <?= $data_umum['nama_kades'] ?? 'Nama Kepala Desa'; ?></p>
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
