<nav class="sidebar p-3">
    <h4 class="text-center mb-4">Perpustakaan</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="<?= site_url('user') ?>" class="<?= ($this->uri->segment(1) == 'user' && ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index')) ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= site_url('user/buku') ?>" class="<?= $this->uri->segment(2) == 'buku' ? 'active' : '' ?>">
                <i class="fas fa-book mr-2"></i> Daftar Buku
            </a>
        </li>
        <li>
            <a href="<?= site_url('user/daftar_favorit') ?>" class="<?= $this->uri->segment(2) == 'daftar_favorit' ? 'active' : '' ?>">
                <i class="fas fa-heart mr-2"></i> Favorit Saya
            </a>
        </li>
        <li>
            <a href="<?= site_url('user/segera') ?>" class="<?= $this->uri->segment(2) == 'segera' ? 'active' : '' ?>">
                <i class="fas fa-clock mr-2"></i> Segera Hadir
            </a>
        </li>
        <li>
            <a href="<?= site_url('user/peminjaman') ?>" class="<?= ($this->uri->segment(2) == 'peminjaman' || $this->uri->segment(2) == 'ajukan_peminjaman') ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt mr-2"></i> Peminjaman Saya
            </a>
        </li>
        <li>
            <?php $unread = $this->M_notification->count_unread($this->session->userdata('id_user')); ?>
            <a href="<?= site_url('user/notifications') ?>" class="<?= $this->uri->segment(2) == 'notifications' ? 'active' : '' ?>">
                <i class="fas fa-bell mr-2"></i> Notifikasi
                <?php if ($unread > 0): ?>
                    <span class="badge badge-danger ml-2"><?= $unread ?></span>
                <?php endif; ?>
            </a>
        </li>
        <hr class="bg-secondary">
        <li>
            <a href="<?= site_url('auth/logout') ?>">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>
<div class="w-100">
