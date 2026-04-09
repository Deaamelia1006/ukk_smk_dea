<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Data Buku</h2>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <a href="<?= site_url('admin/tambah_buku') ?>" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
        <a href="<?= site_url('admin/scan_buku') ?>" class="btn btn-outline-info mb-3 ml-2">
            <i class="fas fa-barcode"></i> Scan ISBN/Barcode
        </a>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($buku as $b): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $b->judul ?></td>
                                <td><?= $b->pengarang ?></td>
                                <td><?= $b->penerbit ?></td>
                                <td><?= $b->tahun_terbit ?></td>
                                <td><?= $b->stok ?></td>
                                <td>
                                    <a href="<?= site_url('admin/edit_buku/' . $b->id_buku) ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="<?= site_url('admin/hapus_buku/' . $b->id_buku) ?>" method="post" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>