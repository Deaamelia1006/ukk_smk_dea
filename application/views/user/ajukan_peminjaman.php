<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Ajukan Peminjaman</h2>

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
                <form method="post" action="<?= base_url('user/ajukan_peminjaman') ?>">
                    <div class="mb-3">
                        <label class="form-label">Pilih Buku</label>
                        <select name="id_buku" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach ($buku as $b): ?>
                                <?php 
                                $selected = '';
                                if (isset($_GET['buku']) && $_GET['buku'] == $b->id_buku) {
                                    $selected = 'selected';
                                }
                                ?>
                                <option value="<?= $b->id_buku ?>" <?= $selected ?> <?= $b->stok <= 0 ? 'disabled' : '' ?>>
                                    <?= $b->judul ?> - <?= $b->pengarang ?> 
                                    <?= $b->stok <= 0 ? '(Stok Habis)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Hanya buku dengan stok tersedia yang bisa dipinjam</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Pinjam</label>
                                <input type="time" name="jam_pinjam" class="form-control" value="<?= date('H:i') ?>" required>
                                <small class="form-text text-muted">Waktu peminjaman buku</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Kembali (Opsional)</label>
                                <input type="date" name="tanggal_kembali" class="form-control">
                                <small class="form-text text-muted">Kosongkan jika belum ditentukan</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Kembali (Opsional)</label>
                                <input type="time" name="jam_kembali" class="form-control">
                                <small class="form-text text-muted">Waktu pengembalian buku</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
                    <a href="<?= base_url('user/peminjaman') ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
