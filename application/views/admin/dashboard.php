<div class="content-wrapper">
    <div class="container-fluid">
        <h1 class="mb-4">Dashboard Admin</h1>
        
        <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alertTerlambat" style="animation: shake 0.5s, pulse 2s infinite; border-left: 5px solid #dc3545;">
                <i class="fas fa-bell fa-lg mr-2" style="animation: ring 2s infinite;"></i> 
                <strong style="font-size: 1.1em;">🚨 PERINGATAN PENTING!</strong><br>
                Ada <strong style="font-size: 1.2em; color: #721c24;"><?= $peminjaman_terlambat ?></strong> peminjaman yang sudah <strong>LEWAT BATAS WAKTU</strong> pengembalian! 
                <a href="<?= base_url('admin/peminjaman') ?>" class="alert-link font-weight-bold">👉 Lihat Detail & Tindak Lanjuti</a>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="document.getElementById('alertTerlambat').style.display='none'">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <script>
                // Play sound notification (optional)
                function playNotificationSound() {
                    try {
                        // Create audio context for beep sound
                        var audioContext = new (window.AudioContext || window.webkitAudioContext)();
                        var oscillator = audioContext.createOscillator();
                        var gainNode = audioContext.createGain();
                        
                        oscillator.connect(gainNode);
                        gainNode.connect(audioContext.destination);
                        
                        oscillator.frequency.value = 800; // Frequency in hertz
                        oscillator.type = 'sine';
                        
                        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                        
                        oscillator.start(audioContext.currentTime);
                        oscillator.stop(audioContext.currentTime + 0.5);
                    } catch(e) {
                        // Browser doesn't support Web Audio API, skip sound
                    }
                }
                
                // Play sound when page loads if there are overdue loans
                window.addEventListener('load', function() {
                    playNotificationSound();
                    // Repeat sound every 30 seconds if alert is still visible
                    setInterval(function() {
                        if (document.getElementById('alertTerlambat') && document.getElementById('alertTerlambat').style.display !== 'none') {
                            playNotificationSound();
                        }
                    }, 30000);
                });
            </script>
            <style>
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
                @keyframes pulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.7; }
                }
                @keyframes ring {
                    0%, 100% { transform: rotate(0deg); }
                    10%, 30% { transform: rotate(-10deg); }
                    20%, 40% { transform: rotate(10deg); }
                    50% { transform: rotate(0deg); }
                }
            </style>
        <?php endif; ?>
        
        <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-danger shadow-lg" style="border-width: 3px !important; animation: pulse 2s infinite;">
                    <div class="card-body bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-exclamation-triangle fa-3x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="mb-1"><i class="fas fa-bell mr-2"></i> Peminjaman Terlambat</h4>
                                <p class="mb-0">Total: <strong style="font-size: 1.5em;"><?= $peminjaman_terlambat ?></strong> buku belum dikembalikan sesuai jadwal</p>
                                <small>Segera tindak lanjuti untuk mencegah kehilangan buku!</small>
                            </div>
                            <div>
                                <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-light btn-lg">
                                    <i class="fas fa-arrow-right mr-2"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= isset($total_buku) ? (int) $total_buku : 0 ?></h3>
                        <p>Total Buku</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= isset($total_peminjaman) ? (int) $total_peminjaman : 0 ?></h3>
                        <p>Peminjaman</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h3><?= isset($total_user) ? (int) $total_user : 0 ?></h3>
                        <p>User Terdaftar</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h3><?= isset($peminjaman_aktif) ? (int) $peminjaman_aktif : 0 ?></h3>
                        <p>Sedang Dipinjam</p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-clock mr-2"></i>Pengingat: Peminjaman yang Perlu Tindak Lanjut</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">Ada <strong class="text-danger"><?= $peminjaman_terlambat ?></strong> peminjaman yang sudah melewati batas waktu pengembalian.</p>
                        <p class="text-muted mb-3">Segera hubungi peminjam untuk mengingatkan pengembalian buku agar tidak terjadi kehilangan.</p>
                        <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-warning">
                            <i class="fas fa-list mr-2"></i>Lihat Daftar Peminjaman Terlambat
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
