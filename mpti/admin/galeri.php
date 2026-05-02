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

// Proses upload foto
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['gambar'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $target_dir = "../uploads/galeri/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $imageFileType = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
    $new_filename = time() . '_' . uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;

    // Cek apakah file adalah gambar
    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if($check !== false) {
        // Cek ukuran file (max 5MB)
        if ($_FILES["gambar"]["size"] > 5000000) {
            $message = "Maaf, file terlalu besar. Maksimal 5MB.";
        } else {
            // Hanya izinkan format JPG, JPEG, PNG
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                $message = "Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.";
            } else {
                // Upload file
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    // Simpan ke database
                    $query = "INSERT INTO galeri (judul, gambar) VALUES ('$judul', '$new_filename')";
                    if (mysqli_query($conn, $query)) {
                        $message = "Foto berhasil diupload!";
                    } else {
                        $message = "Error: " . mysqli_error($conn);
                    }
                } else {
                    $message = "Maaf, terjadi kesalahan saat upload file.";
                }
            }
        }
    } else {
        $message = "File bukan gambar yang valid.";
    }
}

// Proses hapus foto
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    // Ambil nama file dari database
    $query = "SELECT gambar FROM galeri WHERE id = $id";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $foto = mysqli_fetch_assoc($result);
        $file_path = "../uploads/galeri/" . $foto['gambar'];

        // Hapus file dari folder
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Hapus dari database
        $query = "DELETE FROM galeri WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $message = "Foto berhasil dihapus!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Ambil data galeri
$query_galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Desa - Desa Pripih</title>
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
                    <li><a href="penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-users"></i><span>Data Penduduk</span></a></li>
                    <li><a href="../keuangan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-money-bill-wave"></i><span>Keuangan Desa</span></a></li>
                    <li><a href="berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-newspaper"></i><span>Berita</span></a></li>
                    <li><a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-shopping-bag"></i><span>Produk UMKM</span></a></li>
                    <li><a href="galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-images"></i><span>Galeri</span></a></li>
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
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Galeri Desa</h1>
                        <p class="text-sm text-gray-600">Kelola foto-foto dokumentasi desa</p>
                    </div>
                    <button onclick="showUploadForm()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-plus mr-2"></i>Upload Foto
                    </button>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Form Upload Foto -->
                <div id="uploadForm" class="bg-white rounded-xl shadow-lg p-6 mb-6 hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Upload Foto Baru</h3>
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Foto</label>
                            <input type="text" name="judul" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto</label>
                            <input type="file" name="gambar" accept="image/*" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, JPEG. Maksimal 5MB.</p>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="hideForm()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">Upload</button>
                        </div>
                    </form>
                </div>

                <!-- Galeri Foto -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Koleksi Foto</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <?php while($foto = mysqli_fetch_assoc($query_galeri)): ?>
                        <div class="relative group">
                            <img src="../uploads/galeri/<?php echo $foto['gambar']; ?>" alt="<?php echo $foto['judul']; ?>"
                                 class="w-full h-48 object-cover rounded-lg shadow-md">
                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                                <div class="text-center text-white">
                                    <p class="text-sm font-medium mb-2"><?php echo $foto['judul']; ?></p>
                                    <a href="?hapus=<?php echo $foto['id']; ?>" onclick="return confirm('Yakin ingin menghapus foto ini?')"
                                       class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700 transition">
                                        <i class="fas fa-trash mr-1"></i>Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>

                    <?php if(mysqli_num_rows($query_galeri) == 0): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Belum ada foto di galeri</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <script>
        function showUploadForm() {
            document.getElementById('uploadForm').classList.remove('hidden');
        }

        function hideForm() {
            document.getElementById('uploadForm').classList.add('hidden');
        }
    </script>

</body>
</html>
