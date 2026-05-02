<?php
session_start();
include '../database/koneksi.php';

/** @var mysqli $conn */
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Proses update pengaturan
$message = '';

// Ambil data pengaturan saat ini
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data = mysqli_fetch_assoc($query_settings);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_desa = mysqli_real_escape_string($conn, $_POST['nama_desa']);
    $deskripsi_singkat = mysqli_real_escape_string($conn, $_POST['deskripsi_singkat']);
    $sambutan_kades = mysqli_real_escape_string($conn, $_POST['sambutan_kades']);
    $nama_kades = mysqli_real_escape_string($conn, $_POST['nama_kades']);
    $link_google_drive = mysqli_real_escape_string($conn, $_POST['link_google_drive']);

    // Handle foto kades upload
    $foto_kades = $data['foto_kades'] ?? '';
    if (isset($_FILES['foto_kades']) && $_FILES['foto_kades']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['foto_kades']['name']);
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true);
        }
        $target_path = '../uploads/' . $file_name;
        if (move_uploaded_file($_FILES['foto_kades']['tmp_name'], $target_path)) {
            $foto_kades = $file_name;
        }
    }

    // Handle gambar peta upload
    $gambar_peta = $data['gambar_peta'] ?? '';
    if (isset($_FILES['gambar_peta']) && $_FILES['gambar_peta']['error'] == 0) {
        $file_name = time() . '_peta_' . basename($_FILES['gambar_peta']['name']);
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true);
        }
        $target_path = '../uploads/' . $file_name;
        if (move_uploaded_file($_FILES['gambar_peta']['tmp_name'], $target_path)) {
            $gambar_peta = $file_name;
        }
    }

    // Handle foto SOTK upload
    $foto_sotk_pemimpin = $data['foto_sotk_pemimpin'] ?? '';
    if (isset($_FILES['foto_sotk_pemimpin']) && $_FILES['foto_sotk_pemimpin']['error'] == 0) {
        $file_name = time() . '_sotk_' . basename($_FILES['foto_sotk_pemimpin']['name']);
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true);
        }
        $target_path = '../uploads/' . $file_name;
        if (move_uploaded_file($_FILES['foto_sotk_pemimpin']['tmp_name'], $target_path)) {
            $foto_sotk_pemimpin = $file_name;
        }
    }

    $query = "UPDATE general_settings SET
              nama_desa = '$nama_desa',
              deskripsi_singkat = '$deskripsi_singkat',
              sambutan_kades = '$sambutan_kades',
              nama_kades = '$nama_kades',
              foto_kades = '$foto_kades',
              gambar_peta = '$gambar_peta',
              foto_sotk_pemimpin = '$foto_sotk_pemimpin',
              link_google_drive = '$link_google_drive'
              WHERE id = 1";

    if (mysqli_query($conn, $query)) {
        $message = "Pengaturan berhasil diperbarui!";
        // Refresh data after update
        $query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
        $data = mysqli_fetch_assoc($query_settings);
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Umum - Desa Pripih</title>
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
                    <li><a href="pengaturan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-cog"></i><span>Pengaturan Umum</span></a></li>
                    <li><a href="penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-users"></i><span>Data Penduduk</span></a></li>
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
                    <h1 class="text-2xl font-bold text-gray-800">Pengaturan Umum</h1>
                    <p class="text-sm text-gray-600">Kelola informasi dasar desa</p>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Desa</label>
                                <input type="text" name="nama_desa" value="<?php echo $data['nama_desa'] ?? ''; ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kepala Desa</label>
                                <input type="text" name="nama_kades" value="<?php echo $data['nama_kades'] ?? ''; ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Singkat</label>
                            <textarea name="deskripsi_singkat" rows="3" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"><?php echo $data['deskripsi_singkat'] ?? ''; ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sambutan Kepala Desa</label>
                            <textarea name="sambutan_kades" rows="5" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"><?php echo $data['sambutan_kades'] ?? ''; ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Link Google Drive</label>
                            <input type="url" name="link_google_drive" value="<?php echo $data['link_google_drive'] ?? ''; ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kepala Desa</label>
                                <input type="file" name="foto_kades" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Peta</label>
                                <input type="file" name="gambar_peta" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto SOTK</label>
                                <input type="file" name="foto_sotk_pemimpin" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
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
