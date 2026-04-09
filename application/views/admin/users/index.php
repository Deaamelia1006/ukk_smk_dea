<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4">Data User</h2>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <a href="<?= site_url('admin/tambah_user') ?>" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah User
        </a>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($users as $u): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $u->nama ?></td>
                                <td><?= $u->username ?></td>
                                <td>
                                    <span class="badge badge-<?= $u->role == 'admin' ? 'danger' : 'info' ?>">
                                        <?= ucfirst($u->role) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= site_url('admin/edit_user/' . $u->id_user) ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="<?= site_url('admin/hapus_user/' . $u->id_user) ?>" method="post" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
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