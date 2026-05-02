<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPID Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-emerald-800 mb-4">PeLayanan Publik Informasi Desa (PPID)</h1>
            <p class="text-gray-600 text-xl mb-8">Transparansi informasi pemerintahan desa untuk masyarakat</p>
            <div class="bg-emerald-50 border-4 border-emerald-200 rounded-2xl p-8">
                <i class="fas fa-info-circle text-5xl text-emerald-600 mb-6 block mx-auto"></i>
                <h2 class="text-2xl font-bold text-emerald-800 mb-4">Jam Layanan PPID</h2>
                <div class="grid md:grid-cols-2 gap-6 text-center">
                    <div class="p-4 bg-white rounded-lg shadow">
                        <div class="text-3xl font-bold text-emerald-600">Senin - Kamis</div>
                        <div class="text-lg text-gray-700">08.00 - 15.00 WIB</div>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow">
                        <div class="text-3xl font-bold text-emerald-600">Jumat</div>
                        <div class="text-lg text-gray-700">08.00 - 11.00 WIB</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">📋 Informasi yang Tersedia</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-emerald-500 mt-1 mr-3"></i>
                        APB Desa & Realisasi Anggaran
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-emerald-500 mt-1 mr-3"></i>
                        Data Statistik Penduduk
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-emerald-500 mt-1 mr-3"></i>
                        Dokumen Peraturan Desa
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-emerald-500 mt-1 mr-3"></i>
                        Laporan Pembangunan
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-emerald-500 mt-1 mr-3"></i>
                        Berita & Kegiatan Desa
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">💬 Ajukan Permintaan Informasi</h3>
                <form action="#" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. HP / WhatsApp</label>
                        <input type="tel" name="hp" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Informasi yang Dibutuhkan</label>
                        <textarea name="informasi" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 resize-vertical"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 text-white py-3 px-6 rounded-lg hover:bg-emerald-700 font-semibold transition">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Permintaan
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-12 rounded-3xl text-center shadow-2xl">
            <i class="fas fa-phone text-5xl mb-6 block mx-auto"></i>
            <h2 class="text-3xl font-bold mb-4">Hubungi PPID Desa Pripih</h2>
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div>
                    <div class="text-2xl font-bold">0812-3456-7890</div>
                    <div class="text-emerald-100">WhatsApp PPID</div>
                </div>
                <div>
                    <div class="text-2xl font-bold">ppid@desapripih.go.id</div>
                    <div class="text-emerald-100">Email Resmi</div>
                </div>
                <div>
                    <div class="text-2xl font-bold">Kantor Desa Pripih</div>
                    <div class="text-emerald-100">Senin-Jumat 08.00-15.00</div>
                </div>
            </div>
        </div>

        <div class="text-center mt-16">
            <a href="../index.php" class="bg-emerald-600 text-white px-10 py-4 rounded-xl hover:bg-emerald-700 transition font-bold text-xl shadow-lg">
                <i class="fas fa-home mr-3"></i> Kembali ke Homepage
            </a>
        </div>
    </div>

    <footer class="bg-emerald-900 text-emerald-100 py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p>© 2026 Pemerintah Desa Pripih - PPID Desa Transparan</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>

