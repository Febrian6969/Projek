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

// Proses tambah/edit berita
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $konten = mysqli_real_escape_string($conn, $_POST['konten']);
    $tanggal = $_POST['tanggal'];

    // Handle upload gambar
    $upload_dir = '../uploads/berita/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $file_name = time() . '_' . basename($_FILES['gambar']['name']);
    $file_path = $upload_dir . $file_name;
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif'];

    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    if (in_array($file_extension, $image_extensions) && $_FILES['gambar']['size'] <= 2*1024*1024) {
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $file_path)) {
            $gambar = $file_name;
        } else {
            $message = "Gagal upload gambar!";
            $gambar = '';
        }
    } else {
        $message = "File gambar tidak valid atau terlalu besar (max 2MB)!";
        $gambar = '';
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update berita
        $id = (int)$_POST['id'];
        $stmt = mysqli_prepare($conn, "UPDATE berita SET judul = ?, konten = ?, tanggal = ?, gambar = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $judul, $konten, $tanggal, $gambar, $id);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if ($result) {
            $message = "Berita berhasil diperbarui!";
        } else {
            $message = "Error updating berita.";
        }
    } else {
        // Tambah berita baru
        $stmt = mysqli_prepare($conn, "INSERT INTO berita (judul, konten, tanggal, gambar) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $judul, $konten, $tanggal, $gambar);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if ($result) {
            $message = "Berita berhasil ditambahkan dengan foto!";
        } else {
            $message = "Error adding berita.";
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = "Harap pilih foto berita!";
}

// Proses hapus berita
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
$stmt = mysqli_prepare($conn, "DELETE FROM berita WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Berita berhasil dihapus!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing delete statement.";
    }
}

// Ambil data berita
$query_berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Desa - Desa Pripih</title>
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
                    <li><a href="berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-newspaper"></i><span>Berita</span></a></li>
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
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Berita Desa</h1>
                        <p class="text-sm text-gray-600">Kelola berita dan informasi desa</p>
                    </div>
                    <button onclick="showAddForm()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Berita
                    </button>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Form Tambah/Edit Berita -->
                <div id="beritaForm" class="bg-white rounded-xl shadow-lg p-6 mb-6 hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4" id="formTitle">Tambah Berita Baru</h3>
<form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="id" id="beritaId">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Berita</label>
                            <input type="text" name="judul" id="judul" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
<div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konten Berita</label>
                            <textarea name="konten" id="konten" rows="8" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Berita (JPG/PNG, max 2MB)</label>
                            <input type="file" name="gambar" id="gambar" accept="image/*" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <p class="text-xs text-gray-500 mt-1">Foto akan diupload otomatis ke uploads/berita/</p>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="hideForm()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">Simpan Berita</button>
                        </div>
                    </form>
                </div>

                <!-- Daftar Berita -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Berita</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Konten</th>
<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php while($berita = mysqli_fetch_assoc($query_berita)): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo $berita['judul']; ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('d/m/Y', strtotime($berita['tanggal'])); ?>
                                    </td>
<td class="px-6 py-4 text-sm text-gray-500">
                                        <div class="max-w-xs truncate"><?php echo substr($berita['konten'], 0, 100); ?>...</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($berita['gambar']): ?>
                                            <img src="../uploads/berita/<?php echo $berita['gambar']; ?>" alt="Gambar berita" class="w-16 h-16 object-cover rounded">
                                        <?php else: ?>
                                            <span class="text-gray-400 text-sm">No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editBerita(<?php echo $berita['id']; ?>, '<?php echo addslashes($berita['judul']); ?>', '<?php echo addslashes($berita['konten']); ?>', '<?php echo $berita['tanggal']; ?>')" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?hapus=<?php echo $berita['id']; ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('beritaForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Tambah Berita Baru';
            document.getElementById('beritaId').value = '';
            document.getElementById('judul').value = '';
            document.getElementById('tanggal').value = new Date().toISOString().split('T')[0];
            document.getElementById('konten').value = '';
        }

        function hideForm() {
            document.getElementById('beritaForm').classList.add('hidden');
        }

        function editBerita(id, judul, konten, tanggal) {
            document.getElementById('beritaForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Edit Berita';
            document.getElementById('beritaId').value = id;
            document.getElementById('judul').value = judul;
            document.getElementById('tanggal').value = tanggal;
            document.getElementById('konten').value = konten;
        }
    </script>

</body>
</html>
