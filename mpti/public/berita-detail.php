<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM berita WHERE id = $id";
$result = mysqli_query($conn, $query);
$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    header('Location: berita.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($berita['judul']); ?> - Berita Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <a href="berita.php" class="text-emerald-600 font-bold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Arsip Berita
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-16 max-w-4xl">
        <?php if ($berita['gambar']): ?>
        <img src="../uploads/berita/<?= $berita['gambar']; ?>" alt="<?= htmlspecialchars($berita['judul']); ?>" class="w-full h-96 object-cover rounded-xl shadow-2xl mb-8">
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="flex items-center text-emerald-600 text-sm font-semibold mb-4">
                <i class="fas fa-calendar mr-2"></i>
                <?= date('d F Y', strtotime($berita['tanggal'])); ?>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-6"><?= htmlspecialchars($berita['judul']); ?></h1>
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                <?= nl2br(htmlspecialchars($berita['konten'])); ?>
            </div>
        </div>

        <div class="mt-12 flex gap-4">
            <a href="berita.php" class="bg-emerald-600 text-white px-8 py-3 rounded-lg hover:bg-emerald-700 transition font-semibold flex items-center">
                <i class="fas fa-newspaper mr-2"></i> Lihat Semua Berita
            </a>
            <a href="../index.php" class="border border-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-50 transition font-semibold flex items-center">
                <i class="fas fa-home mr-2"></i> Kembali ke Homepage
            </a>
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

