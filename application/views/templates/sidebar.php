<nav class="sidebar p-3">
    <h4 class="text-center mb-4">Perpustakaan</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="<?= site_url('admin') ?>" class="<?= $this->uri->segment(2) == '' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= site_url('admin/buku') ?>" class="<?= $this->uri->segment(2) == 'buku' ? 'active' : '' ?>">
                <i class="fas fa-book mr-2"></i> Data Buku
            </a>
        </li>
        <li>
            <a href="<?= site_url('admin/peminjaman') ?>" class="<?= $this->uri->segment(2) == 'peminjaman' ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt mr-2"></i> Peminjaman
                <?php
                // Load model untuk cek peminjaman terlambat (aman jika tabel belum ada)
                $terlambat = 0;
                if ($this->db->table_exists('peminjaman')) {
                    $this->load->model('M_peminjaman');
                    $terlambat = $this->M_peminjaman->count_peminjaman_terlambat();
                }
                if ($terlambat > 0):
                ?>
                    <span class="badge badge-danger badge-pill ml-2" style="background: #dc3545; border-radius: 10px; padding: 2px 8px; font-size: 11px; animation: pulse 2s infinite;">
                        <?= $terlambat ?>
                    </span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="<?= site_url('admin/laporan') ?>" class="<?= $this->uri->segment(2) == 'laporan' ? 'active' : '' ?>">
                <i class="fas fa-file-alt mr-2"></i> Laporan
            </a>
        </li>
        <li>
            <a href="<?= site_url('admin/users') ?>" class="<?= $this->uri->segment(2) == 'users' ? 'active' : '' ?>">
                <i class="fas fa-users mr-2"></i> Users
            </a>
        </li>
        <li>
            <a href="<?= site_url('admin/status') ?>" class="<?= $this->uri->segment(2) == 'status' ? 'active' : '' ?>">
                <i class="fas fa-cogs mr-2"></i> Status Sistem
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
