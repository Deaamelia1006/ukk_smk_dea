<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Status Sistem</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Server</h5>
                        <p class="mb-1"><strong>Host:</strong> <?= $host ?></p>
                        <p class="mb-1"><strong>Software:</strong> <?= $server ?></p>
                        <p class="mb-1"><strong>PHP:</strong> <?= $php_version ?></p>
                        <p class="mb-0"><strong>CI:</strong> <?= $ci_version ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">URL</h5>
                        <p class="mb-1"><strong>Base URL:</strong> <code><?= $base_url ?></code></p>
                        <p class="mb-0"><strong>Index Page:</strong> <code><?= $index_page ?: '(kosong)' ?></code></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Database</h5>
                        <p class="mb-2">
                            <strong>Koneksi:</strong>
                            <?php if ($db_ok): ?>
                                <span class="badge bg-success">OK</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Gagal</span>
                            <?php endif; ?>
                        </p>
                        <p class="mb-1"><strong>Tabel terdeteksi:</strong></p>
                        <ul class="mb-0">
                            <li>Buku: <?= $has_buku ? 'ada' : 'tidak' ?></li>
                            <li>Users: <?= $has_users ? 'ada' : 'tidak' ?></li>
                            <li>Peminjaman: <?= $has_peminjaman ? 'ada' : 'tidak' ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <p class="mb-0 text-muted">
                    Tips: Mod Rewrite: 
                    <?php if ($mod_rewrite === null): ?>
                        tidak dapat dideteksi (bukan Apache atau fungsi tidak tersedia).
                    <?php else: ?>
                        <?= $mod_rewrite ? 'aktif' : 'tidak aktif' ?>.
                    <?php endif; ?>
                    Saat ini index_page: <code><?= $index_page ?: '(kosong)' ?></code>. 
                    Jika tidak aktif, gunakan index_page "index.php". Jika aktif, kosongkan agar URL cantik.
                </p>
            </div>
        </div>
    </div>
    </div>
