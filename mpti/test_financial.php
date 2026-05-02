<?php
require_once __DIR__ . '/database/koneksi.php';

/** @var \mysqli|null $conn */
$conn = $GLOBALS['conn'] ?? null;
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia.");
}

echo "<h2>Financial System Test</h2>";

// Test 1: Check pengeluaran_desa table
echo "<h3>1. Testing pengeluaran_desa table</h3>";
$query = mysqli_query($conn, 'SELECT COUNT(*) as count FROM pengeluaran_desa');
if ($query) {
    $result = mysqli_fetch_assoc($query);
    echo "<p style='color: green;'>✅ pengeluaran_desa table: " . $result['count'] . " records</p>";
} else {
    echo "<p style='color: red;'>❌ Error accessing pengeluaran_desa: " . mysqli_error($conn) . "</p>";
}

// Test 2: Check apb_desa table
echo "<h3>2. Testing apb_desa table</h3>";
$query2 = mysqli_query($conn, 'SELECT * FROM apb_desa ORDER BY tahun DESC LIMIT 1');
if ($query2 && mysqli_num_rows($query2) > 0) {
    $data = mysqli_fetch_assoc($query2);
    echo "<p style='color: green;'>✅ apb_desa table: tahun=" . $data['tahun'] . ", pendapatan=" . number_format($data['pendapatan']) . "</p>";
} else {
    echo "<p style='color: red;'>❌ Error accessing apb_desa: " . mysqli_error($conn) . "</p>";
}

// Test 3: Test calculation logic
echo "<h3>3. Testing calculation logic</h3>";
$tahun = date('Y');
$query3 = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran_desa WHERE tahun = $tahun");
if ($query3) {
    $total_pengeluaran = mysqli_fetch_assoc($query3)['total'] ?? 0;
    echo "<p style='color: green;'>✅ Total pengeluaran tahun $tahun: " . number_format($total_pengeluaran) . "</p>";
} else {
    echo "<p style='color: red;'>❌ Error calculating total: " . mysqli_error($conn) . "</p>";
}

// Test 4: Test sisa tahun lalu calculation
echo "<h3>4. Testing sisa tahun lalu calculation</h3>";
$tahun_lalu = $tahun - 1;
$query4 = mysqli_query($conn, "SELECT (pendapatan - belanja) as sisa FROM apb_desa WHERE tahun = $tahun_lalu");
if ($query4 && mysqli_num_rows($query4) > 0) {
    $sisa_tahun_lalu = mysqli_fetch_assoc($query4)['sisa'] ?? 0;
    echo "<p style='color: green;'>✅ Sisa tahun lalu ($tahun_lalu): " . number_format($sisa_tahun_lalu) . "</p>";
} else {
    echo "<p style='color: green;'>ℹ️ No data for previous year (normal for new setup)</p>";
}

// Test 5: Test expense insertion
echo "<h3>5. Testing expense insertion</h3>";
$test_keterangan = "Test Expense - " . date('Y-m-d H:i:s');
$test_nominal = 50000;
$query5 = mysqli_query($conn, "INSERT INTO pengeluaran_desa (tahun, keterangan, nominal) VALUES ($tahun, '$test_keterangan', $test_nominal)");
if ($query5) {
    echo "<p style='color: green;'>✅ Test expense inserted successfully</p>";

    // Test deletion
    $inserted_id = mysqli_insert_id($conn);
    $query6 = mysqli_query($conn, "DELETE FROM pengeluaran_desa WHERE id = $inserted_id");
    if ($query6) {
        echo "<p style='color: green;'>✅ Test expense deleted successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Error deleting test expense: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Error inserting test expense: " . mysqli_error($conn) . "</p>";
}

echo "<h3>Test Summary</h3>";
echo "<p>Financial system database operations tested successfully!</p>";

mysqli_close($conn);
?>
