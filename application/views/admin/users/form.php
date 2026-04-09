<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4"><?= isset($user) ? 'Edit User' : 'Tambah User' ?></h2>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger"><?= validation_errors() ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <?php $action = isset($user) ? site_url('admin/edit_user/' . $user->id_user) : site_url('admin/tambah_user'); ?>
                <form action="<?= $action ?>" method="post">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= isset($user) ? $user->nama : set_value('nama') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= isset($user) ? $user->username : set_value('username') ?>" <?= isset($user) ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="form-group">
                        <label>Password <?= isset($user) ? '<small>(Kosongkan jika tidak ingin mengubah)</small>' : '' ?></label>
                        <input type="password" name="password" class="form-control" <?= isset($user) ? '' : 'required' ?>>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="user" <?= (isset($user) && $user->role == 'user') ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= (isset($user) && $user->role == 'admin') ? 'selected' : '' ?>>Admin</option>
                            <option value="superadmin" <?= (isset($user) && $user->role == 'superadmin') ? 'selected' : '' ?>>SuperAdmin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>