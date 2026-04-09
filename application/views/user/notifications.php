<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">Notifikasi</h2>
        <div class="d-flex mb-2">
            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('user/mark_all_read') ?>">Tandai semua dibaca</a>
        </div>
        <div class="list-group">
            <?php if (!empty($items)): ?>
                <?php foreach ($items as $n): ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between">
                        <div>
                            <span><?= htmlspecialchars($n->message, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if (!empty($n->link)): ?>
                                <a class="ml-2" href="<?= $n->link ?>">Buka</a>
                            <?php endif; ?>
                            <div><small class="text-muted"><?= $n->created_at ?></small></div>
                        </div>
                        <div>
                            <?php if (!$n->is_read): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?= base_url('user/read_notification/'.$n->id) ?>">Tandai Dibaca</a>
                            <?php else: ?>
                                <span class="badge badge-light">Sudah dibaca</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">Belum ada notifikasi.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
