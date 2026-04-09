<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Peminjaman Saya</h2>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <a href="<?= base_url('user/ajukan_peminjaman') ?>" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Ajukan Peminjaman Baru
        </a>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tanggal & Jam Pinjam</th>
                            <th>Tanggal & Jam Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($peminjaman)): ?>
                            <?php $no = 1; foreach ($peminjaman as $p): 
                                // Cek apakah peminjaman sudah lewat batas waktu
                                $is_overdue = false;
                                if ($p->status_pengembalian == 'dipinjam' && $p->tanggal_kembali) {
                                    $tgl_kembali = strtotime($p->tanggal_kembali);
                                    $tgl_sekarang = strtotime(date('Y-m-d'));
                                    if ($tgl_sekarang > $tgl_kembali) {
                                        $is_overdue = true;
                                    }
                                }
                            ?>
                            <tr class="<?= $is_overdue ? 'table-danger' : '' ?>">
                                <td><?= $no++ ?></td>
                                <td><?= $p->judul_buku ?></td>
                                <td><?= $p->pengarang ?></td>
                                <td><?= $p->penerbit ?></td>
                                <td>
                                    <?= $p->tanggal_pinjam ?>
                                    <?php if ($p->jam_pinjam): ?>
                                        <br><small class="text-muted"><?= date('H:i', strtotime($p->jam_pinjam)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($p->tanggal_kembali): ?>
                                        <?= $p->tanggal_kembali ?>
                                        <?php if ($p->jam_kembali): ?>
                                            <br><small class="text-muted"><?= date('H:i', strtotime($p->jam_kembali)) ?></small>
                                        <?php endif; ?>
                                        <?php if ($is_overdue): ?>
                                            <br><span class="badge bg-danger">Terlambat!</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($p->status_pengembalian == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php elseif ($p->status_pengembalian == 'dipinjam'): ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= ucfirst($p->status_pengembalian) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($p->denda) && $p->denda > 0): ?>
                                        <span class="text-danger font-weight-bold">Rp <?= number_format($p->denda, 0, ',', '.') ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada peminjaman. <a href="<?= base_url('user/ajukan_peminjaman') ?>">Ajukan peminjaman sekarang</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
