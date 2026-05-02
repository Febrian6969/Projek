<?php
include 'koneksi.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup Database - Desa Pripih</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        .btn { background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 10px 5px; }
        .btn:hover { background: #059669; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🛠️ Setup Database Desa Pripih</h1>
        <p>Script ini akan membuat database dan tabel yang diperlukan secara otomatis.</p>";

// Test koneksi
if ($conn) {
    echo "<h2 class='success'>✅ Koneksi Database Berhasil</h2>";

    // Buat database jika belum ada
    $create_db = "CREATE DATABASE IF NOT EXISTS db_desa_pripih";
    if (mysqli_query($conn, $create_db)) {
        echo "<p class='success'>✅ Database 'db_desa_pripih' siap digunakan</p>";
    } else {
        echo "<p class='error'>❌ Gagal membuat database: " . mysqli_error($conn) . "</p>";
    }

    // Pilih database
    if (mysqli_select_db($conn, "db_desa_pripih")) {
        echo "<p class='success'>✅ Database dipilih</p>";

        // Buat tabel-tabel
        $tables = [
            "general_settings" => "CREATE TABLE IF NOT EXISTS general_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama_desa VARCHAR(100) DEFAULT 'Desa Pripih',
                deskripsi_singkat TEXT,
                sambutan_kades TEXT,
                foto_kades VARCHAR(255),
                nama_kades VARCHAR(100),
                gambar_peta VARCHAR(255),
                foto_sotk_pemimpin VARCHAR(255),
                link_google_drive TEXT
            )",

            "stats_penduduk" => "CREATE TABLE IF NOT EXISTS stats_penduduk (
                id INT AUTO_INCREMENT PRIMARY KEY,
                penduduk_total INT DEFAULT 0,
                kepala_keluarga INT DEFAULT 0,
                laki_laki INT DEFAULT 0,
                perempuan INT DEFAULT 0,
                penduduk_sementara INT DEFAULT 0,
                mutasi_penduduk INT DEFAULT 0
            )",

            "apb_desa" => "CREATE TABLE IF NOT EXISTS apb_desa (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tahun INT,
                pendapatan DECIMAL(15,2) DEFAULT 0,
                belanja DECIMAL(15,2) DEFAULT 0
            )",

            "berita" => "CREATE TABLE IF NOT EXISTS berita (
                id INT AUTO_INCREMENT PRIMARY KEY,
                judul VARCHAR(200),
                slug VARCHAR(200),
                konten TEXT,
                gambar VARCHAR(255),
                tanggal DATE
            )",

            "produk_umkm" => "CREATE TABLE IF NOT EXISTS produk_umkm (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama_produk VARCHAR(100),
                harga DECIMAL(10,2),
                gambar VARCHAR(255),
                kontak_penjual VARCHAR(50)
            )",

"galeri" => "CREATE TABLE IF NOT EXISTS galeri (
                id INT AUTO_INCREMENT PRIMARY KEY,
                judul VARCHAR(100),
                gambar VARCHAR(255)
            )",

            "admin_users" => "CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        ];

        $table_count = 0;
        foreach ($tables as $table_name => $sql) {
            if (mysqli_query($conn, $sql)) {
                echo "<p class='success'>✅ Tabel '$table_name' berhasil dibuat</p>";
                $table_count++;
            } else {
                echo "<p class='error'>❌ Gagal membuat tabel '$table_name': " . mysqli_error($conn) . "</p>";
            }
        }

        // Insert data dummy
        $dummy_data = [
            "INSERT INTO general_settings (sambutan_kades, nama_kades, link_google_drive)
             VALUES ('Selamat datang di website resmi Desa Pripih. Kami berkomitmen melayani masyarakat dengan transparan dan akuntabel.', 'Bapak Kades Pripih', 'https://drive.google.com')
             ON DUPLICATE KEY UPDATE id=id",

            "INSERT INTO stats_penduduk (penduduk_total, kepala_keluarga, laki_laki, perempuan, penduduk_sementara, mutasi_penduduk)
             VALUES (2237, 650, 1167, 1070, 45, 12)
             ON DUPLICATE KEY UPDATE id=id",

            "INSERT INTO apb_desa (tahun, pendapatan, belanja)
             VALUES (2026, 1500000000, 1450000000)
             ON DUPLICATE KEY UPDATE id=id",

            "INSERT INTO berita (judul, konten, gambar, tanggal)
             VALUES ('Pembangunan Infrastruktur Desa', 'Desa Pripih terus melakukan pembangunan infrastruktur untuk meningkatkan kualitas hidup masyarakat.', 'berita1.jpg', '2026-01-15')
             ON DUPLICATE KEY UPDATE id=id",

            "INSERT INTO produk_umkm (nama_produk, harga, gambar, kontak_penjual)
             VALUES ('Kerajinan Bambu', 50000, 'produk1.jpg', '6281234567890')
             ON DUPLICATE KEY UPDATE id=id",

"INSERT INTO galeri (judul, gambar)
             VALUES ('Panen Padi', 'galeri1.jpg')
             ON DUPLICATE KEY UPDATE id=id",

            "INSERT INTO admin_users (username, password_hash) VALUES 
             ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') 
             ON DUPLICATE KEY UPDATE id=id // password: admin123"
        ];

        $data_count = 0;
        foreach ($dummy_data as $sql) {
            if (mysqli_query($conn, $sql)) {
                $data_count++;
            }
        }

        echo "<h3>📊 Ringkasan Setup:</h3>";
        echo "<ul>";
echo "<li><strong>Tabel berhasil dibuat:</strong> $table_count/7</li>";
        echo "<li><strong>Data dummy dimasukkan:</strong> $data_count/" . count($dummy_data) . "</li>";
        echo "</ul>";

        if ($table_count == 6) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3 style='margin: 0 0 10px 0;'>🎉 Setup Berhasil!</h3>";
            echo "<p style='margin: 0;'>Database dan tabel telah berhasil dibuat. Sekarang Anda dapat mengakses website.</p>";
            echo "</div>";

            echo "<div style='text-align: center; margin-top: 30px;'>";
            echo "<a href='index.php' class='btn'>🏠 Buka Website</a>";
            echo "<a href='login.php' class='btn'>🔐 Login Admin</a>";
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3 style='margin: 0 0 10px 0;'>❌ Setup Gagal</h3>";
            echo "<p style='margin: 0;'>Ada masalah dalam pembuatan tabel. Silakan periksa konfigurasi database.</p>";
            echo "</div>";
        }

    } else {
        echo "<p class='error'>❌ Gagal memilih database: " . mysqli_error($conn) . "</p>";
    }

} else {
    echo "<h2 class='error'>❌ Koneksi Database Gagal</h2>";
    echo "<p>Silakan periksa konfigurasi database di file koneksi.php</p>";
    echo "<ul>";
    echo "<li>Host: localhost</li>";
    echo "<li>User: root</li>";
    echo "<li>Password: (kosong)</li>";
    echo "<li>Database: db_desa_pripih</li>";
    echo "</ul>";
}

echo "</div></body></html>";

mysqli_close($conn);
?>
