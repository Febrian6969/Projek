<?php
// Script untuk import database
include 'koneksi.php';

// Hanya ambil bagian baru untuk struktur_organisasi (skip existing tables)
$sql = "-- Tabel Struktur Organisasi dan Tata Kerja
CREATE TABLE IF NOT EXISTS struktur_organisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan VARCHAR(100) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255),
    urutan INT DEFAULT 0,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data struktur organisasi (ignore if exists)
INSERT IGNORE INTO struktur_organisasi (jabatan, nama, deskripsi, urutan) VALUES
('Kepala Desa', 'Bapak Kades', 'Pimpinan Tertinggi Pemerintah Desa Pripih, bertanggung jawab atas seluruh kegiatan pemerintahan dan pembangunan desa.', 1),
('Sekretaris Desa', 'Ibu Sekdes', 'Membantu Kepala Desa dalam administrasi dan koordinasi seluruh program desa.', 2),
('Kaur Pemerintahan', 'Bapak Kaur Pemerintahan', 'Mengelola urusan pemerintahan, kependudukan, dan pencatatan sipil.', 3),
('Kaur Keuangan', 'Ibu Kaur Keuangan', 'Mengelola anggaran dan keuangan desa sesuai APB Desa.', 4),
('Kaur Perencanaan', 'Bapak Kaur Perencanaan', 'Menyusun rencana pembangunan desa tahunan dan jangka panjang.', 5);";

$queries = array_filter(array_map('trim', explode(';', $sql)));

$success = 0;
$errors = 0;

foreach ($queries as $query) {
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            $success++;
        } else {
            $errors++;
            echo "Error executing query: " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "<div style='font-family: Arial, sans-serif; padding: 20px;'>";
echo "<h2>Database Import Results</h2>";
echo "<p>Queries executed successfully: <strong>$success</strong></p>";
echo "<p>Errors: <strong>$errors</strong></p>";

if ($errors == 0) {
    echo "<p style='color: green;'><strong>✅ Database imported successfully!</strong></p>";
    echo "<p><a href='index.php'>Go to Website</a> | <a href='login.php'>Go to Admin Login</a></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Some errors occurred during import.</strong></p>";
}

echo "</div>";

// Tutup koneksi
mysqli_close($conn);
?>
