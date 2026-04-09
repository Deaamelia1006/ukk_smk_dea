<?php
echo "<h2>🤖 Test Sistem Denda Otomatis</h2>";

// Simulasi fungsi hitung denda otomatis
function hitung_denda_otomatis($tgl_batas_kembali, $tgl_actual_kembali = null) {
    if (empty($tgl_batas_kembali)) return 0;
    
    $tgl_actual_kembali = $tgl_actual_kembali ?: date('Y-m-d H:i:s');
    $denda_tetap = 50000;
    
    $batas = strtotime($tgl_batas_kembali);
    $actual = strtotime($tgl_actual_kembali);
    
    if ($actual > $batas) {
        // Jika terlambat 1 menit atau lebih, denda tetap 50000
        return $denda_tetap;
    }
    
    return 0;
}

echo "<h3>📅 Test Cases - Denda Otomatis</h3>";

$test_cases = [
    // Test terlambat 1 menit
    ['batas' => '2026-03-07 10:00:00', 'actual' => '2026-03-07 10:01:00', 'expected' => 50000, 'desc' => 'Terlambat 1 menit'],
    
    // Test terlambat 1 jam
    ['batas' => '2026-03-07 09:00:00', 'actual' => '2026-03-07 10:00:00', 'expected' => 50000, 'desc' => 'Terlambat 1 jam'],
    
    // Test terlambat 1 hari
    ['batas' => '2026-03-06 10:00:00', 'actual' => '2026-03-07 10:00:00', 'expected' => 50000, 'desc' => 'Terlambat 1 hari'],
    
    // Test terlambat 5 hari
    ['batas' => '2026-03-02 10:00:00', 'actual' => '2026-03-07 10:00:00', 'expected' => 50000, 'desc' => 'Terlambat 5 hari'],
    
    // Test tepat waktu
    ['batas' => '2026-03-07 10:00:00', 'actual' => '2026-03-07 10:00:00', 'expected' => 0, 'desc' => 'Tepat waktu'],
    
    // Test lebih cepat
    ['batas' => '2026-03-07 10:00:00', 'actual' => '2026-03-07 09:59:59', 'expected' => 0, 'desc' => 'Lebih cepat 1 detik'],
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Test</th><th>Batas Kembali</th><th>Actual</th><th>Denda</th><th>Status</th></tr>";

foreach ($test_cases as $test) {
    $hasil = hitung_denda_otomatis($test['batas'], $test['actual']);
    $status = ($hasil == $test['expected']) ? '✅ BENAR' : '❌ SALAH';
    $denda_display = $hasil > 0 ? 'Rp ' . number_format($hasil, 0, ',', '.') : 'Rp 0';
    
    echo "<tr>";
    echo "<td>{$test['desc']}</td>";
    echo "<td>{$test['batas']}</td>";
    echo "<td>{$test['actual']}</td>";
    echo "<td><strong>{$denda_display}</strong></td>";
    echo "<td>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>⚙️ Cara Kerja Sistem Denda Otomatis</h3>";
echo "<ol>";
echo "<li><strong>Deteksi Otomatis</strong>: Setiap kali admin membuka halaman, sistem otomatis cek peminjaman yang terlambat</li>";
echo "<li><strong>Hitung Denda</strong>: Jika terlambat 1 menit atau lebih, denda = Rp 50.000</li>";
echo "<li><strong>Update Database</strong>: Denda langsung disimpan ke database</li>";
echo "<li><strong>Indikator Visual</strong>: Denda otomatis ditandai dengan icon 🤖 di tabel peminjaman</li>";
echo "<li><strong>Tidak Double Count</strong>: Denda hanya dihitung sekali per peminjaman</li>";
echo "</ol>";

echo "<h3>🔧 Fitur yang Ditambahkan</h3>";
echo "<ul>";
echo "<li>✅ <strong>Denda Otomatis</strong>: Terdeteksi 1 menit setelah batas waktu</li>";
echo "<li>✅ <strong>Real-time Update</strong>: Denda muncul otomatis saat admin refresh halaman</li>";
echo "<li>✅ <strong>Visual Indicator</strong>: Icon robot 🤖 menandai denda otomatis</li>";
echo "<li>✅ <strong>Prevent Double</strong>: Tidak menghitung denda yang sudah ada</li>";
echo "<li>✅ <strong>Dashboard Info</strong>: Menampilkan jumlah denda yang diupdate</li>";
echo "</ul>";

echo "<h3>🧪 Test di Aplikasi</h3>";
echo "<p>Untuk test sistem denda otomatis:</p>";
echo "<ol>";
echo "<li>Buat peminjaman dengan batas kembali di masa lalu</li>";
echo "<li>Status peminjaman harus 'dipinjam'</li>";
echo "<li>Buka halaman <a href='/mumet/admin/peminjaman'>Peminjaman</a></li>";
echo "<li>Denda otomatis Rp 50.000 akan muncul dengan icon 🤖</li>";
echo "</ol>";

echo "<h3>📝 Logika Pembaruan</h3>";
echo "<code>";
echo "// Update denda otomatis setiap kali admin membuka halaman<br>";
echo "\$this->M_peminjaman->update_denda_otomatis();<br><br>";
echo "// Cek peminjaman terlambat yang belum ada dendanya<br>";
echo "if (status = 'dipinjam' AND tgl_kembali < now() AND denda = 0)<br>";
echo "    then denda = 50000";
echo "</code>";
?>
