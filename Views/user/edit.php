<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit User</h2>

<form action="<?= site_url('user/update/'.$user['id']) ?>" method="post">

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= esc($user['nama']) ?>"
required>

</div>

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
value="<?= esc($user['username']) ?>"
required>

</div>

<div class="mb-3">

<label>Password Baru</label>

<input
type="password"
name="password"
class="form-control">

<small class="text-muted">
Kosongkan jika password tidak ingin diubah.
</small>

</div>

<div class="mb-3">

<label>Role</label>

<select
name="role"
class="form-control">

<option value="admin"
<?= $user['role']=='admin'?'selected':'' ?>>

Admin

</option>

<option value="petugas"
<?= $user['role']=='petugas'?'selected':'' ?>>

Petugas

</option>

<option value="viewer"
<?= $user['role']=='viewer'?'selected':'' ?>>

Viewer

</option>

</select>

</div>

<button class="btn btn-primary">

Update

</button>

<a
href="<?= site_url('user') ?>"
class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>