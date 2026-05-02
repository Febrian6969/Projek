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

function redirectTask($type, $message)
{
    header("Location: task.php?$type=" . urlencode($message));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: task.php");
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'Pending';

    if ($title === '') {
        redirectTask('error', 'Judul tugas wajib diisi.');
    }

    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'Pending';
    }

    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $title, $description, $status, $id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirectTask($success ? 'success' : 'error', $success ? 'Tugas berhasil diperbarui.' : 'Gagal memperbarui tugas.');
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $title, $description, $status);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    redirectTask($success ? 'success' : 'error', $success ? 'Tugas berhasil ditambahkan.' : 'Gagal menambahkan tugas.');
}

if ($action === 'update_status') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'Pending';

    if ($id <= 0 || !in_array($status, $allowed_statuses, true)) {
        redirectTask('error', 'Data status tidak valid.');
    }

    $stmt = mysqli_prepare($conn, "UPDATE tasks SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    redirectTask($success ? 'success' : 'error', $success ? 'Status tugas berhasil diperbarui.' : 'Gagal memperbarui status tugas.');
}

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        redirectTask('error', 'Data tugas tidak valid.');
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    redirectTask($success ? 'success' : 'error', $success ? 'Tugas berhasil dihapus.' : 'Gagal menghapus tugas.');
}

redirectTask('error', 'Aksi tidak dikenali.');
?>
