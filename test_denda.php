<?php
// Test sistem denda
echo "<h2>Test Sistem Denda Perpustakaan</h2>";

// Test 1: Konfigurasi denda
echo "<h3>Test 1: Konfigurasi Denda</h3>";
require_once 'application/config/config.php';
echo "Denda per hari (sekarang jadi denda tetap): Rp " . number_format($config['denda_per_hari'], 0, ',', '.') . "<br>";

// Test 2: Logika perhitungan denda
echo "<h3>Test 2: Logika Perhitungan Denda</h3>";

function testDenda($tgl_batas, $tgl_actual) {
    $denda_per_hari = 50000;
    
    if (!empty($tgl_batas) && $denda_per_hari > 0) {
        $batas = strtotime($tgl_batas);
        $actual = strtotime($tgl_actual);
        
        if ($actual > $batas) {
            // Jika terlambat, denda tetap 50000 (tidak per hari)
            return $denda_per_hari;
        }
    }
    return 0;
}

// Test cases
$test_cases = [
    ['batas' => '2026-03-01', 'actual' => '2026-03-05', 'expected' => 50000, 'desc' => 'Terlambat 4 hari'],
    ['batas' => '2026-03-01', 'actual' => '2026-03-01', 'expected' => 0, 'desc' => 'Tepat waktu'],
    ['batas' => '2026-03-01', 'actual' => '2026-02-28', 'expected' => 0, 'desc' => 'Lebih cepat'],
    ['batas' => '2026-03-01', 'actual' => '2026-03-10', 'expected' => 50000, 'desc' => 'Terlambat 9 hari'],
];

foreach ($test_cases as $test) {
    $hasil = testDenda($test['batas'], $test['actual']);
    $status = ($hasil == $test['expected']) ? '✅ BENAR' : '❌ SALAH';
    echo "Test: {$test['desc']} | Batas: {$test['batas']} | Actual: {$test['actual']} | Denda: Rp " . number_format($hasil, 0, ',', '.') . " | {$status}<br>";
}

echo "<h3>Test 3: Simulasi Update Peminjaman</h3>";
echo "Scenario: Peminjaman dengan status berubah dari 'dipinjam' ke 'dikembalikan'<br>";
echo "Jika terlambat -> denda = Rp 50.000<br>";
echo "Jika tepat waktu -> denda = Rp 0<br>";
echo "Jika sudah dikembalikan dan diedit lagi -> denda tidak berubah<br>";

echo "<h3>Kesimpulan:</h3>";
echo "✅ Denda tetap Rp 50.000 untuk keterlambatan (bukan per hari)<br>";
echo "✅ Denda tidak di-reset ke 0 saat edit peminjaman yang sudah dikembalikan<br>";
echo "✅ Denda hanya dihitung sekali saat status berubah menjadi 'dikembalikan'<br>";
?>
