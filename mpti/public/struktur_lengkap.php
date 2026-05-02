<?php
require_once __DIR__ . '/../database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

// Mengambil data pengaturan
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data_umum = mysqli_fetch_assoc($query_settings) ?: [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="org-chart.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="../Logo Desa.jpeg" alt="Logo" class="h-10 w-10 object-contain rounded" onerror="this.style.display='none'">
                <div>
                    <h1 class="font-bold text-lg text-emerald-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="../index.php" class="hover:text-emerald-600 transition">Home</a>
                <a href="../index.php#profil" class="hover:text-emerald-600 transition">Profil Desa</a>
                <a href="../index.php#infografis" class="hover:text-emerald-600 transition">Infografis</a>
                <a href="../index.php#listing" class="hover:text-emerald-600 transition">Listing</a>
                <a href="idm.php" class="hover:text-emerald-600 transition">IDM</a>
                <a href="../index.php#berita" class="hover:text-emerald-600 transition">Berita</a>
                <a href="ppid.php" class="hover:text-emerald-600 transition">PPID</a>
                <a href="../admin/login.php" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
            <button class="md:hidden p-2 text-emerald-600" onclick="document.querySelector('.md\\:flex').classList.toggle('hidden')">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </nav>

    <section class="pt-24 pb-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-emerald-800 mb-6 bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">Bagan Struktur Organisasi</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">Hierarki lengkap Pemerintah Desa Pripih - Pimpinan, Staf, dan Tata Kerja yang terstruktur.</p>
            </div>

            <!-- Optional static diagram -->
            <?php if(!empty($data_umum['foto_sotk_pemimpin'])): ?>
            <div class="mb-12 text-center">
                <img src="../uploads/<?php echo htmlspecialchars($data_umum['foto_sotk_pemimpin']); ?>" alt="Diagram" class="max-w-4xl mx-auto rounded-2xl shadow-2xl">
                <p class="text-sm text-gray-500 mt-4">Diagram SOTK (opsional dari pengaturan)</p>
            </div>
            <?php endif; ?>

            <!-- Bagan Utama -->
            <div class="bg-gradient-to-br from-emerald-50 via-white to-green-50 rounded-3xl shadow-2xl p-8 md:p-12 mb-16 org-chart">
                <div class="text-center mb-10">
                    <h3 class="text-3xl md:text-4xl font-bold text-emerald-900 mb-4">Struktur Organisasi Lengkap</h3>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Data real-time dari database | Hover untuk interaksi</p>
                </div>

                <?php
                $struktur_query = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE active = 1 ORDER BY urutan ASC, id ASC");
                $struktur_data = [];
                while($row = mysqli_fetch_assoc($struktur_query)) {
                    $struktur_data[] = $row;
                }
                $count = count($struktur_data);
                ?>

                <?php if ($count > 0 || !empty($data_umum['nama_kades'])): ?>
                <div class="org-tree">
                    <!-- ROOT: Kepala Desa -->
                    <div class="tree-level">
                        <div class="tree-branch">
                            <div class="org-node root-node" title="Pimpinan Tertinggi">
                                <?php if (!empty($data_umum['foto_kades'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($data_umum['foto_kades']); ?>" alt="Kepala Desa" class="foto">
                                <?php endif; ?>
                                <div class="jabatan">Kepala Desa Pripih</div>
                                <div class="nama"><?php echo htmlspecialchars($data_umum['nama_kades'] ?? 'Kepala Desa'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- LEVEL 1: Jabatan Utama (max 4) -->
                    <?php if ($count > 0): ?>
                    <div class="tree-level">
                        <?php for ($i = 0; $i < min(4, $count); $i++): 
                            $node = $struktur_data[$i];
                        ?>
                        <div class="tree-branch">
                            <div class="org-node" title="<?php echo htmlspecialchars($node['deskripsi']); ?>">
                                <?php if ($node['foto']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($node['foto']); ?>" alt="<?php echo htmlspecialchars($node['jabatan']); ?>" class="foto">
                                <?php endif; ?>
                                <div class="jabatan"><?php echo htmlspecialchars($node['jabatan']); ?></div>
                                <div class="nama"><?php echo htmlspecialchars($node['nama']); ?></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>

                    <!-- LEVEL 2: Staf (sisa data) -->
                    <?php if ($count > 4): ?>
                    <div class="tree-level">
                        <?php for ($i = 4; $i < $count; $i++): 
                            $node = $struktur_data[$i];
                        ?>
                        <div class="tree-branch">
                            <div class="org-node" title="<?php echo htmlspecialchars($node['deskripsi']); ?>">
                                <?php if ($node['foto']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($node['foto']); ?>" alt="<?php echo htmlspecialchars($node['jabatan']); ?>" class="foto">
                                <?php endif; ?>
                                <div class="jabatan"><?php echo htmlspecialchars($node['jabatan']); ?></div>
                                <div class="nama"><?php echo htmlspecialchars($node['nama']); ?></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="empty-org">
                    <i class="fas fa-sitemap text-6xl md:text-8xl"></i>
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-600 mt-6 mb-3">Struktur Belum Tersedia</h3>
                    <p class="text-lg text-gray-500 mb-8">Tambahkan data melalui <a href="../admin/struktur.php" class="text-emerald-600 font-bold hover:underline">Admin Struktur</a></p>
                    <div class="text-sm text-gray-400">Data diurutkan berdasarkan field <code>urutan</code></div>
                </div>
                <?php endif; ?>
            </div>

            <!-- TUGAS & FUNGSI -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl p-8 shadow-xl">
                    <h4 class="text-2xl font-bold mb-6 flex items-center">
                        <i class="fas fa-users-cog mr-3 text-emerald-200"></i>Tugas Pokok
                    </h4>
                    <ul class="space-y-3 text-emerald-100">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-emerald-300"></i>Melaksanakan pemerintahan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-emerald-300"></i>Menyelenggarakan pembangunan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-emerald-300"></i>Membina kemasyarakatan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-emerald-300"></i>Melaksanakan pemberdayaan masyarakat</li>
                    </ul>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-8 shadow-xl">
                    <h4 class="text-2xl font-bold mb-6 flex items-center">
                        <i class="fas fa-balance-scale mr-3 text-blue-200"></i>Fungsi
                    </h4>
                    <ul class="space-y-3 text-blue-100">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-300"></i>Penyelenggara pemerintahan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-300"></i>Penyelenggara pembangunan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-300"></i>Pembina kemasyarakatan desa</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-300"></i>Pemberdaya masyarakat desa</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-emerald-900 text-emerald-100 py-12">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="../Logo Desa.jpeg" class="w-12 h-12 grayscale brightness-200 rounded" onerror="this.style.display='none'">
                    <div>
                        <h4 class="font-bold text-white text-lg">Pemerintah Desa Pripih</h4>
                        <p class="text-xs opacity-70">Kec. Lendah, Kab. Kulon Progo</p>
                    </div>
                </div>
                <p class="text-sm opacity-80 leading-relaxed">Website resmi untuk informasi struktur organisasi dan tata kerja desa.</p>
            </div>
            <div>
                <h5 class="text-white font-bold mb-6">Kontak</h5>
                <ul class="space-y-2 text-sm">
                    <li><i class="fas fa-phone mr-3 text-emerald-400"></i>(0278) 123456</li>
                    <li><i class="fas fa-envelope mr-3 text-emerald-400"></i>info@desapripih.go.id</li>
                    <li><i class="fas fa-map-marker-alt mr-3 text-emerald-400"></i>Jl. Raya Pripih No. 123</li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-bold mb-6">Tautan</h5>
                <ul class="space-y-2 text-sm">
                    <li><a href="https://kemendagri.go.id" class="hover:text-white transition">Kemendagri</a></li>
                    <li><a href="https://kulonprogokab.go.id" class="hover:text-white transition">Pemkab KLG</a></li>
                    <li><a href="../admin/struktur.php" class="hover:text-white transition">Kelola Struktur</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-emerald-800 mt-12 pt-8 text-center text-xs opacity-75">
            © 2024 Pemerintah Desa Pripih. All rights reserved.
        </div>
    </footer>

    <script>
        function showDetail(id) {
            alert('Jabatan ID: ' + id + '\n\\nDetail lengkap dikelola via Admin > Struktur Organisasi');
        }
    </script>

</body>
</html>
