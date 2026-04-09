<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">Buku Segera Hadir</h2>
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
                                <span class="badge badge-info">Segera Hadir</span>
                                <?php if (!empty($b->pdf_url)): ?>
                                    <a href="<?= base_url('user/baca/' . $b->id_buku) ?>" class="btn btn-outline-primary btn-sm ml-2">Baca Digital</a>
                                <?php endif; ?>
                                <a href="<?= base_url('user/detail/' . $b->id_buku) ?>" class="btn btn-outline-secondary btn-sm ml-2">Detail</a>
                                <?php 
                                $sub = isset($subscriptions[$b->id_buku]) ? $subscriptions[$b->id_buku] : false; ?>
                                <?php if ($sub): ?>
                                    <a href="<?= base_url('user/unsubscribe/' . $b->id_buku) ?>" class="btn btn-outline-danger btn-sm ml-2">Batalkan Pengingat</a>
                                <?php else: ?>
                                    <a href="<?= base_url('user/subscribe/' . $b->id_buku) ?>" class="btn btn-outline-success btn-sm ml-2">Ingatkan Saat Tersedia</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada buku yang ditandai sebagai segera hadir.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
