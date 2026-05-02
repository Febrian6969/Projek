<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Ambil semua berita
$query_berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">
    <!-- Navigasi sederhana -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <a href="../index.php" class="text-emerald-600 font-bold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Homepage
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-emerald-800 mb-4">Arsip Berita Desa Pripih</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Informasi terkini kegiatan dan pembangunan di Desa Pripih</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (mysqli_num_rows($query_berita) > 0): ?>
                <?php while ($berita = mysqli_fetch_assoc($query_berita)): ?>
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition group">
                    <div class="h-64 overflow-hidden">
                        <?php if ($berita['gambar']): ?>
                            <img src="../uploads/berita/<?= $berita['gambar']; ?>" alt="<?= $berita['judul']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-emerald-600 text-sm font-semibold mb-3">
                            <i class="fas fa-calendar mr-1"></i>
                            <?= date('d M Y', strtotime($berita['tanggal'])); ?>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-emerald-600 transition">
                            <?= $berita['judul']; ?>
                        </h2>
                        <p class="text-gray-600 text-sm line-clamp-4 mb-4 leading-relaxed">
                            <?= strip_tags(substr($berita['konten'], 0, 150)); ?>...
                        </p>
<a href="berita-detail.php?id=<?= $berita['id']; ?>" class="inline-flex items-center text-emerald-600 font-semibold hover:text-emerald-700">
                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-500 mb-2">Belum Ada Berita</h3>
                    <p class="text-gray-400">Berita akan segera di-update. Pantau terus ya!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-emerald-900 text-emerald-100 py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2026 Pemerintah Desa Pripih. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>

