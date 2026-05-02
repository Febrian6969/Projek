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

// Proses upload
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['gambar'])) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . "desa.jpg";
    $imageFileType = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));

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
                    $message = "Foto desa berhasil diupload!";
                } else {
                    $message = "Maaf, terjadi kesalahan saat upload file.";
                }
            }
        }
    } else {
        $message = "File bukan gambar yang valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Desa - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Upload Foto Desa
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Upload foto untuk background halaman utama
                </p>
            </div>

            <?php if($message): ?>
                <div class="bg-<?php echo strpos($message, 'berhasil') !== false ? 'green' : 'red'; ?>-100 border border-<?php echo strpos($message, 'berhasil') !== false ? 'green' : 'red'; ?>-400 text-<?php echo strpos($message, 'berhasil') !== false ? 'green' : 'red'; ?>-700 px-4 py-3 rounded">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form class="mt-8 space-y-6" action="" method="POST" enctype="multipart/form-data">
                <div class="rounded-md shadow-sm -space-y-px">
                    <div class="mb-4">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Foto Desa
                        </label>
                        <input type="file" name="gambar" id="gambar" accept="image/*" required
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <p class="mt-1 text-xs text-gray-500">
                            Format: JPG, PNG, JPEG. Maksimal 5MB.
                        </p>
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-upload text-emerald-500 group-hover:text-emerald-400"></i>
                        </span>
                        Upload Foto
                    </button>
                </div>
            </form>

            <div class="text-center">
                <a href="dashboard.php" class="text-emerald-600 hover:text-emerald-500 text-sm">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                </a>
            </div>

            <?php if(file_exists('../uploads/desa.jpg')): ?>
                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Preview Foto Saat Ini:</h3>
                    <img src="../uploads/desa.jpg" alt="Foto Desa" class="w-full h-48 object-cover rounded-lg shadow-md">
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
