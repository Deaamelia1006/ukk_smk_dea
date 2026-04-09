<div class="content-wrapper">
    <div class="container-fluid">
        <h1 class="mb-4">Selamat Datang, <?= $this->session->userdata('nama') ?>!</h1>
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= $total_buku ?></h3>
                        <p class="mb-0">Total Buku Tersedia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= $total_pinjaman ?></h3>
                        <p class="mb-0">Total Peminjaman Saya</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Peminjaman Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($peminjaman_aktif)): ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($peminjaman_aktif, 0, 5) as $p): ?>
                            <tr>
                                <td><?= $p->judul_buku ?></td>
                                <td><?= $p->tanggal_pinjam ?></td>
                                <td><?= $p->tanggal_kembali ?: '-' ?></td>
                                <td>
                                    <?php if ($p->status_pengembalian == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php elseif ($p->status_pengembalian == 'dipinjam'): ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= ucfirst($p->status_pengembalian) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="<?= base_url('user/peminjaman') ?>" class="btn btn-primary">Lihat Semua</a>
                <?php else: ?>
                    <p class="text-muted">Belum ada peminjaman. <a href="<?= base_url('user/ajukan_peminjaman') ?>">Ajukan peminjaman sekarang</a></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Rekomendasi Buku</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (!empty($rekomendasi)): foreach ($rekomendasi as $r): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title"><?= $r->judul ?></h6>
                                    <p class="mb-2">
                                        <small class="text-muted"><?= $r->pengarang ?> · <?= $r->penerbit ?></small>
                                    </p>
                                    <?php if (!empty($r->avg_rating)): ?>
                                        <span class="text-warning">
                                            <i class="fas fa-star"></i> <?= round($r->avg_rating,1) ?> (<?= $r->total_ulasan ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada rating</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-white">
                                    <a href="<?= base_url('user/ajukan_peminjaman?buku='.$r->id_buku) ?>" class="btn btn-sm btn-primary">Pinjam</a>
                                    <a href="<?= base_url('user/detail/'.$r->id_buku) ?>" class="btn btn-sm btn-outline-secondary">Lihat detail</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="col-12"><p class="text-muted">Belum ada rekomendasi.</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
