<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">Favorit Saya</h2>
        <div class="row">
            <?php if (!empty($buku)): ?>
                <?php foreach ($buku as $b): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= $b->judul ?></h5>
                                <p class="card-text">
                                    <small class="text-muted"><?= $b->pengarang ?> · <?= $b->penerbit ?> · <?= $b->tahun_terbit ?></small>
                                </p>
                                <a href="<?= base_url('user/detail/'.$b->id_buku) ?>" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="<?= base_url('user/ajukan_peminjaman?buku='.$b->id_buku) ?>" class="btn btn-primary btn-sm">Pinjam</a>
                                <a href="<?= base_url('user/favorit/'.$b->id_buku) ?>" class="btn btn-outline-danger btn-sm ml-2">Hapus Favorit</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada buku favorit. Tandai buku sebagai favorit dari halaman Daftar Buku.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
