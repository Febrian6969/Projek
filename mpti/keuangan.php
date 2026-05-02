<?php
session_start();
include 'database/koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin/login.php");
    exit();
}

$message = '';

// Proses tambah pengeluaran
if (isset($_POST['tambah_pengeluaran'])) {
    $tahun = (int)$_POST['tahun_pengeluaran'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $nominal = (float)str_replace(['Rp', '.', ','], '', $_POST['nominal']);

    $query = "INSERT INTO pengeluaran_desa (tahun, keterangan, nominal, tanggal) VALUES (?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isd", $tahun, $keterangan, $nominal);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Pengeluaran berhasil ditambahkan!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing statement: " . mysqli_error($conn);
    }
}

// Proses hapus pengeluaran
if (isset($_GET['hapus_pengeluaran'])) {
    $id = (int)$_GET['hapus_pengeluaran'];
$stmt = mysqli_prepare($conn, "DELETE FROM pengeluaran_desa WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Pengeluaran berhasil dihapus!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing delete statement.";
    }
    header("Location: keuangan.php");
    exit();
}

// Proses update data keuangan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_apb'])) {
    $tahun = (int)$_POST['tahun'];
    $pendapatan = (float)str_replace(['Rp', '.', ','], '', $_POST['pendapatan']);

$stmt = mysqli_prepare($conn, "UPDATE apb_desa SET tahun = ?, pendapatan = ? WHERE id = 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "id", $tahun, $pendapatan);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Data keuangan berhasil diperbarui!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing update statement.";
    }
}

// Ambil data keuangan
$query_apb = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1");
$data = mysqli_fetch_assoc($query_apb);

// Hitung total pengeluaran berdasarkan tahun
$tahun_sekarang = $data['tahun'] ?? date('Y');
$query_total_pengeluaran = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran_desa WHERE tahun = $tahun_sekarang");
$total_pengeluaran = mysqli_fetch_assoc($query_total_pengeluaran)['total'] ?? 0;

// Update belanja otomatis berdasarkan pengeluaran
$belanja_baru = $total_pengeluaran;
$query_update_belanja = "UPDATE apb_desa SET belanja = $belanja_baru WHERE tahun = $tahun_sekarang";
mysqli_query($conn, $query_update_belanja);

// Hitung sisa dana tahun lalu untuk tahun ini
$tahun_lalu = $tahun_sekarang - 1;
$query_sisa_tahun_lalu = mysqli_query($conn, "
    SELECT (pendapatan - belanja) as sisa
    FROM apb_desa
    WHERE tahun = $tahun_lalu
");
$sisa_tahun_lalu = mysqli_fetch_assoc($query_sisa_tahun_lalu)['sisa'] ?? 0;

// Ambil daftar pengeluaran
$query_pengeluaran = mysqli_query($conn, "SELECT * FROM pengeluaran_desa WHERE tahun = $tahun_sekarang ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuangan Desa - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-50">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-emerald-800 text-white">
            <div class="p-6 border-b border-emerald-700">
                <div class="flex items-center gap-3">
                    <img src="Logo Desa.jpeg" alt="Logo Desa Pripih" class="w-10 h-10 object-contain">
                    <div>
                        <h2 class="font-bold text-lg">Admin Panel</h2>
                        <p class="text-sm opacity-75">Desa Pripih</p>
                    </div>
                </div>
            </div>

            <nav class="p-4">
                <ul class="space-y-2">
                    <li><a href="admin/dashboard.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li><a href="admin/pengaturan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-cog"></i><span>Pengaturan Umum</span></a></li>
                    <li><a href="admin/penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-users"></i><span>Data Penduduk</span></a></li>
                    <li><a href="keuangan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-money-bill-wave"></i><span>Keuangan Desa</span></a></li>
                    <li><a href="admin/berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-newspaper"></i><span>Berita</span></a></li>
                    <li><a href="admin/produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-shopping-bag"></i><span>Produk UMKM</span></a></li>
                    <li><a href="admin/galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-images"></i><span>Galeri</span></a></li>
                    <li><a href="admin/task.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-tasks"></i><span>Manajemen Tugas</span></a></li>
                    <li><a href="admin/struktur.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-sitemap"></i><span>Struktur Organisasi</span></a></li>
                </ul>
            </nav>

            <div class="absolute bottom-0 w-64 p-4 border-t border-emerald-700">
                <a href="admin/dashboard.php?logout=1" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-red-300 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Keuangan Desa</h1>
                    <p class="text-sm text-gray-600">Kelola APB Desa (Anggaran Pendapatan dan Belanja)</p>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- APB Desa Form -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">APB Desa Tahun <?php echo $tahun_sekarang; ?></h2>
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="update_apb" value="1">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pendapatan (Rp)</label>
                                <input type="text" name="pendapatan" value="<?php echo number_format($data['pendapatan'] ?? 0, 0, ',', '.'); ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dana Tambahan Tahun Lalu (Rp)</label>
                                <input type="text" value="<?php echo number_format($sisa_tahun_lalu, 0, ',', '.'); ?>" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Ringkasan Keuangan Tahun <?php echo $tahun_sekarang; ?></h3>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Total Dana</p>
                                    <p class="text-xl font-bold text-emerald-600">Rp <?php echo number_format(($data['pendapatan'] ?? 0) + $sisa_tahun_lalu, 0, ',', '.'); ?></p>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Pengeluaran</p>
                                    <p class="text-xl font-bold text-red-600">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></p>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Sisa Dana</p>
                                    <p class="text-xl font-bold text-blue-600">Rp <?php echo number_format((($data['pendapatan'] ?? 0) + $sisa_tahun_lalu) - $total_pengeluaran, 0, ',', '.'); ?></p>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Status</p>
                                    <p class="text-sm font-bold <?php echo ((($data['pendapatan'] ?? 0) + $sisa_tahun_lalu) - $total_pengeluaran >= 0) ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?php echo ((($data['pendapatan'] ?? 0) + $sisa_tahun_lalu) - $total_pengeluaran >= 0) ? ' Surplus' : 'Defisit'; ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-save mr-2"></i>Update Pendapatan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Tambah Pengeluaran -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Tambah Pengeluaran</h2>
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="tahun_pengeluaran" value="<?php echo $tahun_sekarang; ?>">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Pengeluaran</label>
                                <input type="text" name="keterangan" required placeholder="Contoh: Pembelian ATK, Perbaikan Jalan, dll"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nominal (Rp)</label>
                                <input type="text" name="nominal" required placeholder="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" name="tambah_pengeluaran" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-plus mr-2"></i>Tambah Pengeluaran
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Daftar Pengeluaran -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Pengeluaran Tahun <?php echo $tahun_sekarang; ?></h2>

                    <?php if(mysqli_num_rows($query_pengeluaran) > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Keterangan</th>
                                        <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600">Nominal</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold text-gray-600">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($pengeluaran = mysqli_fetch_assoc($query_pengeluaran)): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo date('d/m/Y', strtotime($pengeluaran['tanggal'])); ?></td>
                                            <td class="px-4 py-2 text-sm text-gray-800"><?php echo $pengeluaran['keterangan']; ?></td>
                                            <td class="px-4 py-2 text-sm text-right font-semibold text-red-600">Rp <?php echo number_format($pengeluaran['nominal'], 0, ',', '.'); ?></td>
                                            <td class="px-4 py-2 text-center">
                                                <a href="?hapus_pengeluaran=<?php echo $pengeluaran['id']; ?>" onclick="return confirm('Yakin hapus pengeluaran ini?')" class="text-red-600 hover:text-red-800">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-100 font-bold">
                                        <td colspan="2" class="px-4 py-2 text-right">Total Pengeluaran:</td>
                                        <td class="px-4 py-2 text-right text-red-600">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-receipt text-4xl mb-2"></i>
                            <p>Belum ada pengeluaran tercatat untuk tahun ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

</body>
</html>
