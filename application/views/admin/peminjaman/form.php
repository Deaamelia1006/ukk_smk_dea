<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4"><?= isset($peminjaman) ? 'Edit Peminjaman' : 'Tambah Peminjaman' ?></h2>

        <?php if(validation_errors()): ?>
            <div class="alert alert-danger"><?= validation_errors() ?></div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= isset($peminjaman) ? base_url('admin/edit_peminjaman/'.$peminjaman->id_pinjam) : base_url('admin/tambah_peminjaman') ?>">

                    <div class="mb-3">
                        <label class="form-label">Peminjam</label>
                        <select name="id_user" class="form-control" required>
                            <option value="">-- Pilih Peminjam --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u->id_user ?>" <?= (isset($peminjaman) && $peminjaman->id_user == $u->id_user) ? 'selected' : '' ?>>
                                    <?= $u->nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Buku</label>
                        <select name="id_buku" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach ($buku as $b): ?>
                                <option value="<?= $b->id_buku ?>" <?= (isset($peminjaman) && $peminjaman->id_buku == $b->id_buku) ? 'selected' : '' ?> <?= (!isset($peminjaman) && $b->stok <= 0) ? 'disabled' : '' ?>>
                                    <?= $b->judul ?> 
                                    <?php if ($b->stok <= 0): ?>
                                        (Stok Habis)
                                    <?php else: ?>
                                        (Stok: <?= $b->stok ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Buku dengan stok habis tidak bisa dipinjamkan</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="<?= isset($peminjaman) ? $peminjaman->tgl_pinjam : date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Pinjam</label>
                                <input type="time" name="jam_pinjam" class="form-control" value="<?= isset($peminjaman) ? ($peminjaman->jam_pinjam ? date('H:i', strtotime($peminjaman->jam_pinjam)) : date('H:i')) : date('H:i') ?>" required>
                                <small class="form-text text-muted">Waktu peminjaman buku</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" class="form-control" value="<?= isset($peminjaman) ? $peminjaman->tgl_kembali : '' ?>">
                                <small class="form-text text-muted">Batas kembali (jika belum dikembalikan) / Tanggal actual pengembalian (saat ubah status ke Dikembalikan)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Kembali</label>
                                <input type="time" name="jam_kembali" class="form-control" value="<?= isset($peminjaman) && $peminjaman->jam_kembali ? date('H:i', strtotime($peminjaman->jam_kembali)) : '' ?>">
                                <small class="form-text text-muted">Waktu pengembalian buku</small>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($peminjaman)): ?>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="diajukan" <?= ($peminjaman->status == 'diajukan') ? 'selected' : '' ?>>Diajukan</option>
                            <option value="dipinjam" <?= ($peminjaman->status == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                            <option value="dikembalikan" <?= ($peminjaman->status == 'dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
                        </select>
                    </div>
                    <?php 
                    $denda_per_hari = $this->config->item('denda_per_hari');
                    if ($denda_per_hari): ?>
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle"></i> <strong>Aturan denda:</strong> Keterlambatan pengembalian dikenakan <strong>denda tetap Rp <?= number_format($denda_per_hari, 0, ',', '.') ?></strong>. Denda diberikan otomatis saat status diubah ke &quot;Dikembalikan&quot; jika terlambat dari tanggal batas kembali.
                    </div>
                    <?php endif; ?>
                    <?php if (isset($peminjaman) && $peminjaman->status == 'dikembalikan' && !empty($peminjaman->denda) && $peminjaman->denda > 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-money-bill-wave"></i> <strong>Denda keterlambatan:</strong> Rp <?= number_format($peminjaman->denda, 0, ',', '.') ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
