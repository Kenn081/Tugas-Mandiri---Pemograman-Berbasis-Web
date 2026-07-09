<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Tambah User</h2>

    <form action="<?= site_url('user/store') ?>" method="post">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>

            <select name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="viewer">Viewer</option>
            </select>

        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="<?= site_url('user') ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?= $this->endSection() ?>