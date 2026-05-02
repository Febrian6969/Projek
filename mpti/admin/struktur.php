<?php
session_start();
include '../database/koneksi.php';

/** @var mysqli $conn */
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$message = '';
$edit_id = null;
$edit_data = null;

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $urutan = (int)$_POST['urutan'];
    $active = isset($_POST['active']) ? 1 : 0;
    
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['foto']['name']);
        $target_path = '../uploads/struktur/' . $file_name;
        if (!is_dir('../uploads/struktur')) mkdir('../uploads/struktur', 0777, true);
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)) {
            $foto = 'struktur/' . $file_name;
        }
    }
    
    if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
        // Update
        $edit_id = (int)$_POST['edit_id'];
        $query = "UPDATE struktur_organisasi SET jabatan='$jabatan', nama='$nama', deskripsi='$deskripsi', urutan=$urutan, active=$active";
        if ($foto) $query .= ", foto='$foto'";
        $query .= " WHERE id = $edit_id";
        if (mysqli_query($conn, $query)) {
            $message = "Data berhasil diupdate!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        // Insert
        $query = "INSERT INTO struktur_organisasi (jabatan, nama, deskripsi, foto, urutan, active) VALUES ('$jabatan', '$nama', '$deskripsi', '$foto', $urutan, $active)";
        if (mysqli_query($conn, $query)) {
            $message = "Data baru berhasil ditambahkan!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Proses delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM struktur_organisasi WHERE id = $delete_id");
    header("Location: struktur.php");
    exit();
}

// Edit mode - load data
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE id = $edit_id");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

// Load all data
$result = mysqli_query($conn, "SELECT * FROM struktur_organisasi ORDER BY urutan ASC, id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - Admin Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">

    <div class="flex h-screen">
        <!-- Sidebar (copied from dashboard.php) -->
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
                    <li><a href="struktur.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-sitemap"></i><span>Struktur Organisasi</span></a></li>
                    <li><a href="penduduk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-users"></i><span>Data Penduduk</span></a></li>
                    <li><a href="../keuangan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-money-bill-wave"></i><span>Keuangan Desa</span></a></li>
                    <li><a href="berita.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-newspaper"></i><span>Berita</span></a></li>
                    <li><a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-shopping-bag"></i><span>Produk UMKM</span></a></li>
                    <li><a href="galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-images"></i><span>Galeri</span></a></li>
                    <li><a href="task.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-tasks"></i><span>Manajemen Tugas</span></a></li>
                </ul>
            </nav>

            <div class="absolute bottom-0 w-64 p-4 border-t border-emerald-700">
                <a href="dashboard.php?logout=1" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-red-300 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Struktur Organisasi</h1>
                    <p class="text-sm text-gray-600">Kelola data struktur organisasi dan tata kerja desa</p>
                </div>
            </header>

            <main class="p-6">
                <?php if($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Add/Edit Form -->
                <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-6"><?php echo $edit_id ? 'Edit' : 'Tambah'; ?> Struktur Organisasi</h2>
                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="edit_id" value="<?php echo $edit_id ?? ''; ?>">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                                <input type="text" name="jabatan" value="<?php echo $edit_data['jabatan'] ?? ''; ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                <input type="text" name="nama" value="<?php echo $edit_data['nama'] ?? ''; ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil (angka kecil di atas)</label>
                            <input type="number" name="urutan" value="<?php echo $edit_data['urutan'] ?? 0; ?>" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-500"><?php echo $edit_data['deskripsi'] ?? ''; ?></textarea>
                        </div>

                        <div>
Foto (<?php echo (!empty($edit_data) && $edit_data['foto']) ? 'Ganti foto' : 'Upload foto'; ?>)
                            <input type="file" name="foto" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            <?php if (!empty($edit_data) && $edit_data['foto']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($edit_data['foto']); ?>" alt="Current" class="mt-2 w-24 h-24 object-cover rounded">
                            <?php endif; ?>

                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="active" id="active" <?php echo ($edit_data['active'] ?? 1) ? 'checked' : ''; ?> class="rounded border-gray-300">
                            <label for="active" class="ml-2 text-sm text-gray-700">Tampilkan di publik</label>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-save mr-2"></i><?php echo $edit_id ? 'Update' : 'Tambah'; ?>
                            </button>
                            <?php if ($edit_id): ?>
                                <a href="struktur.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Data List -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Struktur Organisasi</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase">Urutan</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['jabatan']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $row['urutan']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $row['active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                            <?php echo $row['active'] ? 'Aktif' : 'Nonaktif'; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="?edit=<?php echo $row['id']; ?>" class="text-emerald-600 hover:text-emerald-900"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?')" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></a>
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

</body>
</html>
