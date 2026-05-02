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

function ensureProdukColumn($conn, $column, $definition)
{
    $column_safe = mysqli_real_escape_string($conn, $column);
    $result = mysqli_query($conn, "SHOW COLUMNS FROM produk_umkm LIKE '$column_safe'");

    if ($result && mysqli_num_rows($result) === 0) {
        mysqli_query($conn, "ALTER TABLE produk_umkm ADD `$column_safe` $definition");
    }
}

ensureProdukColumn($conn, 'deskripsi', 'TEXT AFTER gambar');

// Proses tambah/edit produk
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
$harga = (float)str_replace(['Rp', '.', ','], '', $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kontak_penjual = mysqli_real_escape_string($conn, $_POST['kontak_penjual']);

    // Handle upload gambar
    $upload_dir = '../uploads/produk/';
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
        // Update produk
        $id = (int)$_POST['id'];
        $query = "UPDATE produk_umkm SET nama_produk = '$nama_produk', harga = $harga, kontak_penjual = '$kontak_penjual', gambar = '$gambar', deskripsi = '$deskripsi' WHERE id = $id";
        $message = "Produk berhasil diperbarui dengan deskripsi!";
    } else {
        // Tambah produk baru
    $query = "INSERT INTO produk_umkm (nama_produk, harga, kontak_penjual, gambar, deskripsi) VALUES ('$nama_produk', $harga, '$kontak_penjual', '$gambar', '$deskripsi')";

    $message = "Produk berhasil ditambahkan dengan foto dan deskripsi!";
    }

    if (!mysqli_query($conn, $query)) {
        $message = "Error DB: " . mysqli_error($conn);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = "Harap pilih foto produk!";
}

// Proses hapus produk
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM produk_umkm WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        $message = "Produk berhasil dihapus!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Ambil data produk
$query_produk = mysqli_query($conn, "SELECT * FROM produk_umkm ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk UMKM - Desa Pripih</title>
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
                    <li><a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-shopping-bag"></i><span>Produk UMKM</span></a></li>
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
                        <h1 class="text-2xl font-bold text-gray-800">Produk UMKM</h1>
                        <p class="text-sm text-gray-600">Kelola produk-produk unggulan desa</p>
                    </div>
                    <button onclick="showAddForm()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Produk
                    </button>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Form Tambah/Edit Produk -->
                <div id="produkForm" class="bg-white rounded-xl shadow-lg p-6 mb-6 hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4" id="formTitle">Tambah Produk Baru</h3>
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="id" id="produkId">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                                <input type="text" name="nama_produk" id="nama_produk" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                                <input type="text" name="harga" id="harga" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk</label>
                                <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-vertical"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kontak Penjual</label>
                                <input type="text" name="kontak_penjual" id="kontak_penjual" placeholder="Contoh: 081234567890" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Produk</label>
                                <input type="file" name="gambar" id="gambar" accept="image/*" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 2MB.</p>
                            </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="hideForm()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">Simpan</button>
                        </div>
                    </form>
                </div>

                <!-- Daftar Produk -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Produk UMKM</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php while($produk = mysqli_fetch_assoc($query_produk)): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo $produk['nama_produk']; ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $produk['kontak_penjual']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
<button onclick="editProduk(<?php echo $produk['id']; ?>, '<?php echo addslashes($produk['nama_produk']); ?>', '<?php echo $produk['harga']; ?>', '<?php echo addslashes($produk['kontak_penjual']); ?>', '<?php echo addslashes($produk['deskripsi']); ?>')" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?hapus=<?php echo $produk['id']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="text-red-600 hover:text-red-900">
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
            document.getElementById('produkForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Tambah Produk Baru';
            document.getElementById('produkId').value = '';
            document.getElementById('nama_produk').value = '';
            document.getElementById('harga').value = '';
            document.getElementById('kontak_penjual').value = '';
        }

        function hideForm() {
            document.getElementById('produkForm').classList.add('hidden');
        }

        function editProduk(id, nama, harga, kontak, deskripsi) {
            document.getElementById('produkForm').classList.remove('hidden');
            document.getElementById('formTitle').textContent = 'Edit Produk';
            document.getElementById('produkId').value = id;
            document.getElementById('nama_produk').value = nama;
            document.getElementById('harga').value = harga;
            document.getElementById('kontak_penjual').value = kontak;
            document.getElementById('deskripsi').value = deskripsi || '';
        }
    </script>

</body>
</html>
