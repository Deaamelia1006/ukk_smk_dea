<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Data Peminjaman</h2>
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php 
        // Cek peminjaman terlambat
        $this->load->model('M_peminjaman');
        $peminjaman_terlambat = $this->M_peminjaman->count_peminjaman_terlambat();
        if ($peminjaman_terlambat > 0): 
        ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 5px solid #dc3545;">
                <i class="fas fa-bell fa-lg mr-2"></i>
                <strong>Peringatan!</strong> Ada <strong><?= $peminjaman_terlambat ?></strong> peminjaman yang sudah lewat batas waktu pengembalian (ditandai dengan baris merah).
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <a href="<?= base_url('admin/tambah_peminjaman') ?>" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal & Jam Pinjam</th>
                            <th>Tanggal & Jam Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($peminjaman)): ?>
                            <?php $no = 1; foreach($peminjaman as $p): 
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
                                <td><?= $p->nama_anggota ?></td>
                                <td><?= $p->judul_buku ?></td>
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
                                    <?php if($p->status_pengembalian == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">
                                            <?= ucfirst($p->status_pengembalian) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($p->denda) && $p->denda > 0): ?>
                                        <span class="text-danger font-weight-bold">
                                            Rp <?= number_format($p->denda, 0, ',', '.') ?>
                                            <?php if (isset($p->denda_otomatis) && $p->denda_otomatis): ?>
                                                <i class="fas fa-robot small" title="Denda otomatis"></i>
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/edit_peminjaman/'.$p->id_peminjaman) ?>" 
                                       class="btn btn-sm btn-warning">
                                       Edit
                                    </a>

                                    <a href="<?= base_url('admin/hapus_peminjaman/'.$p->id_peminjaman) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin hapus data ini?')">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    Data peminjaman belum ada
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
