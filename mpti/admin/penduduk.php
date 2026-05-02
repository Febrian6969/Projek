<?php
session_start();
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $conn ?? null;
if (!isset($conn) || !($conn instanceof \mysqli)) {
    die("Koneksi database tidak tersedia.");
}
/** @var \mysqli $conn */

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function ensureColumn($conn, $table, $column, $definition)
{
    $table_safe = mysqli_real_escape_string($conn, $table);
    $column_safe = mysqli_real_escape_string($conn, $column);
    $result = mysqli_query($conn, "SHOW COLUMNS FROM `$table_safe` LIKE '$column_safe'");

    if ($result && mysqli_num_rows($result) === 0) {
        mysqli_query($conn, "ALTER TABLE `$table_safe` ADD `$column_safe` $definition");
    }
}

ensureColumn($conn, 'stats_penduduk', 'anak_anak', 'INT DEFAULT 0');
ensureColumn($conn, 'stats_penduduk', 'remaja', 'INT DEFAULT 0');
ensureColumn($conn, 'stats_penduduk', 'lansia', 'INT DEFAULT 0');

// Proses update data penduduk
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $penduduk_total = max(0, (int)($_POST['penduduk_total'] ?? 0));
    $kepala_keluarga = max(0, (int)($_POST['kepala_keluarga'] ?? 0));
    $laki_laki = max(0, (int)($_POST['laki_laki'] ?? 0));
    $perempuan = max(0, (int)($_POST['perempuan'] ?? 0));
    $penduduk_sementara = max(0, (int)($_POST['penduduk_sementara'] ?? 0));
    $mutasi_penduduk = max(0, (int)($_POST['mutasi_penduduk'] ?? 0));
    $anak_anak = max(0, (int)($_POST['anak_anak'] ?? 0));
    $remaja = max(0, (int)($_POST['remaja'] ?? 0));
    $lansia = max(0, (int)($_POST['lansia'] ?? 0));

    $stmt = mysqli_prepare($conn, "UPDATE stats_penduduk SET penduduk_total = ?, kepala_keluarga = ?, laki_laki = ?, perempuan = ?, penduduk_sementara = ?, mutasi_penduduk = ?, anak_anak = ?, remaja = ?, lansia = ? WHERE id = 1");

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iiiiiiiii", $penduduk_total, $kepala_keluarga, $laki_laki, $perempuan, $penduduk_sementara, $mutasi_penduduk, $anak_anak, $remaja, $lansia);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Data penduduk berhasil diperbarui!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing statement: " . mysqli_error($conn);
    }
}

// Ambil data penduduk
$query_stats = mysqli_query($conn, "SELECT * FROM stats_penduduk LIMIT 1");
if (!$query_stats) {
    $message = "Error loading data: " . mysqli_error($conn);
    $data = [];
} else {
    $data = mysqli_fetch_assoc($query_stats) ?: [];
}

$total_penduduk = (int)($data['penduduk_total'] ?? 0);
$rasio_anak = $total_penduduk > 0 ? round(((int)($data['anak_anak'] ?? 0) / $total_penduduk) * 100, 1) : 0;
$rasio_remaja = $total_penduduk > 0 ? round(((int)($data['remaja'] ?? 0) / $total_penduduk) * 100, 1) : 0;
$rasio_lansia = $total_penduduk > 0 ? round(((int)($data['lansia'] ?? 0) / $total_penduduk) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-emerald-800 text-white">
            <div class="p-6 border-b border-emerald-700">
                <div class="flex items-center gap-3">
                    <img src="../Logo Desa.jpeg" alt="Logo Desa Pripih" class="w-10 h-10 object-contain">
                    <div>
                        <h2 class="font-bold text-lg">Admin Panel</h2>
                        <p class="text-sm opacity-75">Desa Pripih</p>
                    </div>
                </div>
            </div>

            <nav class="p-4">
                <ul class="space-y-2">
                    <li><a href="dashboard.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li><a href="pengaturan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-cog"></i><span>Pengaturan Umum</span></a></li>
                    <li><a href="penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-users"></i><span>Data Penduduk</span></a></li>
                    <li><a href="../keuangan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-money-bill-wave"></i><span>Keuangan Desa</span></a></li>
                    <li><a href="berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-newspaper"></i><span>Berita</span></a></li>
                    <li><a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-shopping-bag"></i><span>Produk UMKM</span></a></li>
                    <li><a href="galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-images"></i><span>Galeri</span></a></li>
                    <li><a href="task.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-tasks"></i><span>Manajemen Tugas</span></a></li>
                    <li><a href="struktur.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-sitemap"></i><span>Struktur Organisasi</span></a></li>
                </ul>
            </nav>

            <div class="absolute bottom-0 w-64 p-4 border-t border-emerald-700">
                <a href="dashboard.php?logout=1" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-red-300 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Data Penduduk</h1>
                    <p class="text-sm text-gray-600">Kelola statistik penduduk desa</p>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo e($message); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <form method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Penduduk</label>
                                <input type="number" name="penduduk_total" value="<?php echo e($data['penduduk_total'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kepala Keluarga</label>
                                <input type="number" name="kepala_keluarga" value="<?php echo e($data['kepala_keluarga'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Laki-laki</label>
                                <input type="number" name="laki_laki" value="<?php echo e($data['laki_laki'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Perempuan</label>
                                <input type="number" name="perempuan" value="<?php echo e($data['perempuan'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Penduduk Sementara</label>
                                <input type="number" name="penduduk_sementara" value="<?php echo e($data['penduduk_sementara'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mutasi Penduduk</label>
                                <input type="number" name="mutasi_penduduk" value="<?php echo e($data['mutasi_penduduk'] ?? 0); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-4">Kategori Umur Penduduk</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Anak-anak</label>
                                    <input type="number" name="anak_anak" value="<?php echo e($data['anak_anak'] ?? 0); ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Remaja</label>
                                    <input type="number" name="remaja" value="<?php echo e($data['remaja'] ?? 0); ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Lansia</label>
                                    <input type="number" name="lansia" value="<?php echo e($data['lansia'] ?? 0); ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                                <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-4">
                                    <p class="text-sm text-gray-600">Rasio Anak-anak</p>
                                    <p class="text-2xl font-bold text-emerald-700"><?php echo e($rasio_anak); ?>%</p>
                                </div>
                                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                                    <p class="text-sm text-gray-600">Rasio Remaja</p>
                                    <p class="text-2xl font-bold text-blue-700"><?php echo e($rasio_remaja); ?>%</p>
                                </div>
                                <div class="bg-amber-50 border border-amber-100 rounded-lg p-4">
                                    <p class="text-sm text-gray-600">Rasio Lansia</p>
                                    <p class="text-2xl font-bold text-amber-700"><?php echo e($rasio_lansia); ?>%</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-save mr-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

</body>
</html>
