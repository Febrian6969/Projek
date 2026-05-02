-- Tabel untuk Pengaturan Umum (Profil Desa, Sambutan Kades, Peta, Struktur)
CREATE TABLE general_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_desa VARCHAR(100) DEFAULT 'Desa Pripih',
    deskripsi_singkat TEXT,
    sambutan_kades TEXT,
    foto_kades VARCHAR(255), -- Path file foto
    nama_kades VARCHAR(100),
    gambar_peta VARCHAR(255),
    foto_sotk_pemimpin VARCHAR(255), -- Foto ketua organisasi
    link_google_drive TEXT -- Link galeri lengkap
);

-- Tabel Statistik Penduduk
CREATE TABLE stats_penduduk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penduduk_total INT DEFAULT 0,
    kepala_keluarga INT DEFAULT 0,
    laki_laki INT DEFAULT 0,
    perempuan INT DEFAULT 0,
    penduduk_sementara INT DEFAULT 0,
    mutasi_penduduk INT DEFAULT 0
);

-- Tabel APB Desa (Keuangan)
CREATE TABLE apb_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun INT,
    pendapatan DECIMAL(15,2) DEFAULT 0,
    belanja DECIMAL(15,2) DEFAULT 0,
    sisa_tahun_lalu DECIMAL(15,2) DEFAULT 0 -- Dana tambahan dari tahun sebelumnya
);

-- Tabel Detail Pengeluaran Desa
CREATE TABLE pengeluaran_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun INT,
    keterangan VARCHAR(255),
    nominal DECIMAL(15,2),
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Berita
CREATE TABLE berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200),
    slug VARCHAR(200),
    konten TEXT,
    gambar VARCHAR(255),
    tanggal DATE
);

-- Tabel Produk UMKM (Beli dari Desa)
CREATE TABLE produk_umkm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    harga DECIMAL(10,2),
    gambar VARCHAR(255),
    kontak_penjual VARCHAR(50)
);

-- Tabel Galeri Foto
CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    gambar VARCHAR(255)
);

-- Tabel Admin Users untuk autentikasi aman
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data Dummy (Contoh Awal)
INSERT INTO general_settings (sambutan_kades, nama_kades, link_google_drive) 
VALUES ('Selamat datang di website resmi Desa Pripih. Kami berkomitmen melayani masyarakat.', 'Bapak Kades', 'https://drive.google.com');

INSERT INTO stats_penduduk (penduduk_total, laki_laki, perempuan) VALUES (2237, 1167, 1070);
INSERT INTO apb_desa (tahun, pendapatan, belanja) VALUES (2026, 1500000000, 1450000000);

-- Default admin user (password: admin123)
INSERT INTO admin_users (username, password_hash) VALUES ('admin', '$2y$10$wE.vQqOyXuSdcr.dx1LfP.n.PjowVfT70heW5CIQLbygqRgkv9vUi');

-- Tabel Struktur Organisasi dan Tata Kerja
CREATE TABLE struktur_organisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan VARCHAR(100) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255),
    urutan INT DEFAULT 0,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data struktur organisasi
INSERT INTO struktur_organisasi (jabatan, nama, deskripsi, urutan) VALUES
('Kepala Desa', 'Bapak Kades', 'Pimpinan Tertinggi Pemerintah Desa Pripih, bertanggung jawab atas seluruh kegiatan pemerintahan dan pembangunan desa.', 1),
('Sekretaris Desa', 'Ibu Sekdes', 'Membantu Kepala Desa dalam administrasi dan koordinasi seluruh program desa.', 2),
('Kaur Pemerintahan', 'Bapak Kaur Pemerintahan', 'Mengelola urusan pemerintahan, kependudukan, dan pencatatan sipil.', 3),
('Kaur Keuangan', 'Ibu Kaur Keuangan', 'Mengelola anggaran dan keuangan desa sesuai APB Desa.', 4),
('Kaur Perencanaan', 'Bapak Kaur Perencanaan', 'Menyusun rencana pembangunan desa tahunan dan jangka panjang.', 5);
