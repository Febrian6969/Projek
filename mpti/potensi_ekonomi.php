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
    <title>Potensi Ekonomi - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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

    <section class="pt-24 pb-16 bg-gradient-to-r from-emerald-600 to-emerald-800 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold mb-4">Potensi Ekonomi Desa Pripih</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Pengembangan ekonomi desa melalui UMKM dan koperasi yang berkelanjutan</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://source.unsplash.com/800x400/?economy,business" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-blue-800 mb-6">Pengembangan Ekonomi Desa</h2>

                        <div class="prose prose-lg text-gray-600 leading-relaxed">
                            <p class="mb-4">Desa Pripih memiliki potensi ekonomi yang sangat besar dengan fokus pada pengembangan Usaha Mikro Kecil dan Menengah (UMKM) serta koperasi yang berkelanjutan.</p>

                            <h3 class="text-xl font-semibold text-blue-700 mt-8 mb-4">Potensi Utama:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Pertanian dan perkebunan sebagai sektor utama</li>
                                <li>Industri kerajinan tangan khas desa</li>
                                <li>Pengembangan wisata kuliner</li>
                                <li>Koperasi petani dan nelayan</li>
                                <li>UMKM berbasis produk lokal</li>
                            </ul>

                            <h3 class="text-xl font-semibold text-blue-700 mt-8 mb-4">Program Pengembangan:</h3>
                            <ul class="list-disc list-inside space-y-2 mb-6">
                                <li>Pelatihan kewirausahaan bagi pemuda desa</li>
                                <li>Pembentukan kelompok usaha bersama</li>
                                <li>Pemasaran produk melalui platform digital</li>
                                <li>Akses permodalan melalui koperasi</li>
                                <li>Pengembangan produk unggulan desa</li>
                            </ul>

                            <div class="bg-blue-50 p-6 rounded-lg mt-8">
                                <h4 class="text-lg font-semibold text-blue-800 mb-2">Kontak & Informasi</h4>
                                <p class="text-gray-600">Untuk informasi lebih lanjut tentang potensi ekonomi Desa Pripih, silakan hubungi:</p>
                                <p class="text-blue-700 font-semibold mt-2">Kepala Desa Pripih - <?= $data_umum['nama_kades'] ?? 'Nama Kepala Desa'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-blue-900 text-blue-100 py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm opacity-80">© 2026 Pemerintah Desa Pripih. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
