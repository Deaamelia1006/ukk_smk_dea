<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">Daftar Buku</h2>
        <form class="mb-4" method="get" action="<?= base_url('user/buku') ?>">
            <div class="input-group">
                <input id="search-q" type="text" name="q" value="<?= $this->input->get('q') ?>" class="form-control" placeholder="Cari judul, pengarang, atau penerbit...">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                </div>
            </div>
        </form>
        <?php if (!empty($recent_q) || !empty($trending)): ?>
            <div class="mb-3">
                <?php if (!empty($recent_q)): ?>
                    <div class="mb-1"><small class="text-muted">Riwayat pencarian:</small></div>
                    <?php foreach ($recent_q as $rq): ?>
                        <a class="badge badge-light border" href="<?= base_url('user/buku?q=' . urlencode($rq)) ?>"><?= htmlspecialchars($rq, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php if (!empty($trending)): ?>
                    <div class="mt-2 mb-1"><small class="text-muted">Populer:</small></div>
                    <?php foreach ($trending as $tr): ?>
                        <a class="badge badge-light border" href="<?= base_url('user/buku?q=' . urlencode($tr->query)) ?>"><?= htmlspecialchars($tr->query, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (!empty($buku)): ?>
                <?php foreach ($buku as $b): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= $b->judul ?></h5>
                                <p class="card-text">
                                    <strong>Pengarang:</strong> <?= $b->pengarang ?><br>
                                    <strong>Penerbit:</strong> <?= $b->penerbit ?><br>
                                    <strong>Tahun:</strong> <?= $b->tahun_terbit ?><br>
                                    <strong>Stok:</strong>
                                    <?php if ($b->stok > 0): ?>
                                        <span class="badge bg-success"><?= $b->stok ?> Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Stok Habis</span>
                                        <?php if (isset($b->segera_hadir) && $b->segera_hadir): ?>
                                            <span class="badge badge-info ml-1">Segera Hadir</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </p>
                                <div class="mb-2">
                                    <?php
                                    $this->load->model('M_rating');
                                    $avg = $this->M_rating->avg_for_book($b->id_buku);
                                    $rounded = $avg->avg_rating ? round($avg->avg_rating, 1) : null;
                                    ?>
                                    <?php if ($rounded): ?>
                                        <span class="text-warning">
                                            <i class="fas fa-star"></i> <?= $rounded ?> (<?= $avg->count ?> ulasan)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada rating</span>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-2">
                                    <?php $meta = isset($meta_map[$b->id_buku]) ? $meta_map[$b->id_buku] : null; ?>
                                    <?php if ($meta && !empty($meta->pdf_url)): ?>
                                        <a href="<?= base_url('user/baca/' . $b->id_buku) ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-tablet-alt"></i> Baca Versi Digital
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary btn-sm" disabled>Belum ada versi digital</button>
                                    <?php endif; ?>
                                    <?php if ($meta && $meta->segera_hadir): ?>
                                        <span class="badge badge-info ml-1">Segera Hadir</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($b->stok > 0): ?>
                                    <a href="<?= base_url('user/ajukan_peminjaman?buku=' . $b->id_buku) ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-book"></i> Pinjam Buku
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled title="Stok habis, silakan menunggu stok tersedia lagi">
                                        <i class="fas fa-exclamation-triangle"></i> Stok Habis
                                    </button>
                                    <small class="d-block text-muted mt-1">Silakan menunggu stok tersedia lagi</small>
                                <?php endif; ?>

                                <?php $fav = isset($favorited[$b->id_buku]); ?>
                                <a href="<?= base_url('user/favorit/' . $b->id_buku) ?>" class="btn btn-outline-<?= $fav ? 'danger' : 'secondary' ?> btn-sm ml-2">
                                    <i class="fas fa-heart"></i> <?= $fav ? 'Hapus Favorit' : 'Favoritkan' ?>
                                </a>
                                <a href="<?= base_url('user/detail/' . $b->id_buku) ?>" class="btn btn-outline-secondary btn-sm ml-2">
                                    Lihat Detail
                                </a>

                                <form action="<?= base_url('user/rating/' . $b->id_buku) ?>" method="post" class="mt-2">
                                    <div class="form-row align-items-center">
                                        <div class="col-auto">
                                            <select name="rating" class="form-control form-control-sm" required>
                                                <option value="">Rating</option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <input type="text" name="komentar" class="form-control form-control-sm" placeholder="Komentar singkat (opsional)">
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-sm btn-success" type="submit">Kirim</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada buku tersedia.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
    const input = document.getElementById('search-q');
    const dropdown = document.createElement('div');
    dropdown.style.position = 'absolute';
    dropdown.style.background = '#fff';
    dropdown.style.border = '1px solid #dee2e6';
    dropdown.style.zIndex = 1000;
    dropdown.style.minWidth = '240px';
    dropdown.style.display = 'none';
    input.parentElement.appendChild(dropdown);
    let lastTerm = '';
    input.addEventListener('input', async function() {
        const term = input.value.trim();
        if (term.length < 2) {
            dropdown.style.display = 'none';
            return;
        }
        if (term === lastTerm) return;
        lastTerm = term;
        try {
            const res = await fetch('<?= base_url('user/search_suggest') ?>?term=' + encodeURIComponent(term));
            const list = await res.json();
            dropdown.innerHTML = '';
            list.forEach(item => {
                const a = document.createElement('a');
                a.href = '<?= base_url('user/detail/') ?>' + item.id_buku;
                a.textContent = item.text;
                a.style.display = 'block';
                a.style.padding = '6px 10px';
                a.className = 'text-dark';
                dropdown.appendChild(a);
            });
            dropdown.style.display = list.length ? 'block' : 'none';
        } catch (e) {
            dropdown.style.display = 'none';
        }
    });
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target) && e.target !== input) dropdown.style.display = 'none';
    });
</script>
