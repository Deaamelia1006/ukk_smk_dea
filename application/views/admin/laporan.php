<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Laporan</h2>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= $total_buku ?></h3>
                        <p class="mb-0">Total Buku</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= $total_user ?></h3>
                        <p class="mb-0">Total User/Anggota</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h3><?= $total_peminjaman ?></h3>
                        <p class="mb-0">Total Peminjaman</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Buku Paling Sering Dibaca</h6>
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr><th>#</th><th>Judul</th><th>Dibaca</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_books)): $i=1; foreach ($top_books as $tb): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $tb->judul ?></td>
                                        <td><?= $tb->total ?></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="3" class="text-muted">Belum ada data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>User Paling Aktif</h6>
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr><th>#</th><th>Nama</th><th>Aktivitas</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_users)): $j=1; foreach ($top_users as $tu): ?>
                                    <tr>
                                        <td><?= $j++ ?></td>
                                        <td><?= $tu->nama ?></td>
                                        <td><?= $tu->total ?></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="3" class="text-muted">Belum ada data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($peminjaman)): ?>
                            <?php $no = 1; foreach ($peminjaman as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $p->nama_anggota ?></td>
                                <td><?= $p->judul_buku ?></td>
                                <td><?= $p->tanggal_pinjam ?></td>
                                <td><?= $p->tanggal_kembali ?></td>
                                <td>
                                    <?php if ($p->status_pengembalian == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php elseif ($p->status_pengembalian == 'dipinjam'): ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= ucfirst($p->status_pengembalian) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data peminjaman</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
