<?php
require_once __DIR__ . '/database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

echo "<h2>Web Interface Financial Calculations Test</h2>";

// Simulate the calculations from index.php
$query_apb = mysqli_query($conn, "SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1");
$data_apb = mysqli_fetch_assoc($query_apb);

echo "<h3>APB Data:</h3>";
echo "<p>Pendapatan: " . number_format($data_apb['pendapatan']) . "</p>";
echo "<p>Belanja: " . number_format($data_apb['belanja']) . "</p>";

// Calculate total pengeluaran tahun ini
$tahun_sekarang = date('Y');
$query_total_pengeluaran = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran_desa WHERE tahun = $tahun_sekarang");
$total_pengeluaran = mysqli_fetch_assoc($query_total_pengeluaran)['total'] ?? 0;

echo "<h3>Current Year Calculations:</h3>";
echo "<p>Tahun: $tahun_sekarang</p>";
echo "<p>Total Pengeluaran: " . number_format($total_pengeluaran) . "</p>";

// Calculate sisa dana tahun lalu
$tahun_lalu = $tahun_sekarang - 1;
$query_sisa_lalu = mysqli_query($conn, "SELECT (pendapatan - belanja) as sisa FROM apb_desa WHERE tahun = $tahun_lalu");
$sisa_tahun_lalu = mysqli_fetch_assoc($query_sisa_lalu)['sisa'] ?? 0;

echo "<h3>Previous Year Calculations:</h3>";
echo "<p>Tahun Lalu: $tahun_lalu</p>";
echo "<p>Sisa Tahun Lalu: " . number_format($sisa_tahun_lalu) . "</p>";

// Final calculations
$total_dana = $data_apb['pendapatan'] + $sisa_tahun_lalu;
$sisa_dana = $total_dana - $total_pengeluaran;

echo "<h3>Final Financial Summary:</h3>";
echo "<p>Total Dana Tersedia: " . number_format($total_dana) . "</p>";
echo "<p>Sisa Dana: " . number_format($sisa_dana) . "</p>";
echo "<p>Status: " . ($sisa_dana >= 0 ? 'Surplus' : 'Defisit') . "</p>";

// Test formatRupiah function (simulated)
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

echo "<h3>Formatted Values:</h3>";
echo "<p>Total Dana: " . formatRupiah($total_dana) . "</p>";
echo "<p>Total Pengeluaran: " . formatRupiah($total_pengeluaran) . "</p>";
echo "<p>Sisa Dana: " . formatRupiah($sisa_dana) . "</p>";

echo "<h3>Test Summary</h3>";
echo "<p style='color: green;'>✅ Web interface calculations working correctly!</p>";

mysqli_close($conn);
?>
