<?php
session_start();
include '../database/koneksi.php';

/** @var mysqli $conn */
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$allowed_statuses = ['Pending', 'In Progress', 'Completed'];

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    status ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$message = $_GET['success'] ?? $_GET['error'] ?? '';
$message_type = isset($_GET['error']) ? 'error' : 'success';
$filter_date = $_GET['tanggal'] ?? '';
$edit_task = null;

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $edit_task = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

if ($filter_date !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE DATE(created_at) = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "s", $filter_date);
    mysqli_stmt_execute($stmt);
    $query_tasks = mysqli_stmt_get_result($stmt);
} else {
    $query_tasks = mysqli_query($conn, "SELECT * FROM tasks ORDER BY created_at DESC");
}

$status_classes = [
    'Pending' => 'bg-yellow-100 text-yellow-800',
    'In Progress' => 'bg-blue-100 text-blue-800',
    'Completed' => 'bg-emerald-100 text-emerald-800'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <div class="w-64 bg-emerald-800 text-white">
            <div class="p-6 border-b border-emerald-700">
                <div class="flex items-center gap-3">
                    <img src="../Logo Desa.jpeg" alt="Logo" class="w-10 h-10">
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
                    <li><a href="galeri.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-images"></i><span>Galeri</span></a></li>
                    <li><a href="task.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-700 transition"><i class="fas fa-tasks"></i><span>Manajemen Tugas</span></a></li>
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

        <div class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Manajemen Tugas</h1>
                    <p class="text-sm text-gray-600">Catat dan pantau aktivitas kerja perangkat desa</p>
                </div>
            </header>

            <main class="p-6">
                <?php if ($message): ?>
                    <div class="<?php echo $message_type === 'error' ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700'; ?> border px-4 py-3 rounded mb-6">
                        <?php echo e($message); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><?php echo $edit_task ? 'Edit Tugas' : 'Tambah Tugas Baru'; ?></h3>
                    <form method="POST" action="process_task.php" class="space-y-4">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="id" value="<?php echo e($edit_task['id'] ?? ''); ?>">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                            <div class="lg:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Tugas</label>
                                <input type="text" name="title" value="<?php echo e($edit_task['title'] ?? ''); ?>" maxlength="150" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <?php foreach ($allowed_statuses as $status): ?>
                                        <option value="<?php echo e($status); ?>" <?php echo (($edit_task['status'] ?? 'Pending') === $status) ? 'selected' : ''; ?>><?php echo e($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"><?php echo e($edit_task['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <?php if ($edit_task): ?>
                                <a href="task.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</a>
                            <?php endif; ?>
                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-save mr-2"></i>Simpan Tugas
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Tugas</h3>
                        <form method="GET" class="flex items-center gap-2">
                            <input type="date" name="tanggal" value="<?php echo e($filter_date); ?>" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition"><i class="fas fa-filter mr-2"></i>Filter</button>
                            <a href="task.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Reset</a>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tugas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if ($query_tasks && mysqli_num_rows($query_tasks) > 0): ?>
                                    <?php while ($task = mysqli_fetch_assoc($query_tasks)): ?>
                                        <tr>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo e($task['title']); ?></div>
                                                <div class="text-sm text-gray-500 max-w-xl"><?php echo e($task['description']); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $status_classes[$task['status']] ?? 'bg-gray-100 text-gray-800'; ?>"><?php echo e($task['status']); ?></span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('d/m/Y H:i', strtotime($task['created_at'])); ?></td>
                                            <td class="px-6 py-4 text-sm font-medium">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a href="task.php?edit=<?php echo (int)$task['id']; ?>" class="text-indigo-600 hover:text-indigo-900"><i class="fas fa-edit"></i> Edit</a>
                                                    <form method="POST" action="process_task.php" class="inline">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="id" value="<?php echo (int)$task['id']; ?>">
                                                        <select name="status" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded px-2 py-1">
                                                            <?php foreach ($allowed_statuses as $status): ?>
                                                                <option value="<?php echo e($status); ?>" <?php echo $task['status'] === $status ? 'selected' : ''; ?>><?php echo e($status); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </form>
                                                    <form method="POST" action="process_task.php" class="inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo (int)$task['id']; ?>">
                                                        <button type="submit" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i> Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada tugas yang dicatat.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
