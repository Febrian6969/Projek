<?php
$host = "localhost";
$user = "root"; // Sesuaikan user database (biasanya root)
$pass = "";     // Sesuaikan password (biasanya kosong di XAMPP)
$db   = "db_desa_pripih";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error() . ". Silakan periksa konfigurasi database Anda.");
}

// Set charset untuk menghindari masalah encoding
if (!mysqli_set_charset($conn, "utf8mb4")) {
    error_log("Error loading character set utf8mb4: " . mysqli_error($conn));
}

// Fungsi bantu untuk format Rupiah
function formatRupiah($angka){
    return "Rp " . number_format($angka,2,',','.');
}
?>
