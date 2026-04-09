<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3"><?= $buku ? $buku->judul : 'Detail Buku' ?></h2>
        <?php if ($buku): ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <p><strong>Pengarang:</strong> <?= $buku->pengarang ?></p>
                            <p><strong>Penerbit:</strong> <?= $buku->penerbit ?></p>
                            <p><strong>Tahun:</strong> <?= $buku->tahun_terbit ?></p>
                            <?php if (!empty($meta->isbn)): ?>
                                <p><strong>ISBN:</strong> <?= $meta->isbn ?></p>
                            <?php endif; ?>
                            <?php if (!empty($buku->deskripsi)): ?>
                                <div class="mt-3">
                                    <p><strong>Deskripsi:</strong></p>
                                    <p class="text-muted"><?= nl2br(htmlspecialchars($buku->deskripsi)) ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($meta->pdf_url)): ?>
                                <a class="btn btn-primary btn-sm" href="<?= base_url('user/baca/'.$buku->id_buku) ?>">Baca Versi Digital</a>
                            <?php endif; ?>
                            <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('user/ajukan_peminjaman?buku='.$buku->id_buku) ?>">Pinjam Buku</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">Ulasan</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <?php if (!empty($avg->avg_rating)): ?>
                                    <span class="text-warning"><i class="fas fa-star"></i> <?= round($avg->avg_rating,1) ?> (<?= $avg->count ?>)</span>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada rating</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($ulasan)): ?>
                                <?php foreach ($ulasan as $u): ?>
                                    <div class="mb-3">
                                        <div>
                                            <strong><?= $u->nama ?: 'Anonim' ?></strong>
                                            <span class="text-warning ml-2"><i class="fas fa-star"></i> <?= (int)$u->rating ?></span>
                                        </div>
                                        <?php if (!empty($u->komentar)): ?>
                                            <div><?= htmlspecialchars($u->komentar, ENT_QUOTES, 'UTF-8') ?></div>
                                        <?php endif; ?>
                                        <small class="text-muted"><?= $u->created_at ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Belum ada ulasan.</p>
                            <?php endif; ?>
                            <hr>
                            <form action="<?= base_url('user/rating/'.$buku->id_buku) ?>" method="post">
                                <div class="form-row align-items-center">
                                    <div class="col-auto">
                                        <select name="rating" class="form-control form-control-sm" required>
                                            <option value="">Rating</option>
                                            <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <input type="text" name="komentar" class="form-control form-control-sm" placeholder="Komentar singkat (opsional)">
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-success" type="submit">Kirim Ulasan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Informasi</div>
                        <div class="card-body">
                            <p>Stok: <?= $buku->stok > 0 ? $buku->stok.' tersedia' : 'Habis' ?></p>
                            <?php if (!empty($meta->segera_hadir)): ?>
                                <p><span class="badge badge-info">Segera Hadir</span></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Buku tidak ditemukan.</div>
        <?php endif; ?>
    </div>
</div>
