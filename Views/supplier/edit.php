<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Supplier</h2>

<form action="<?= site_url('supplier/update/'.$supplier['id']) ?>" method="post">

<div class="mb-3">

<label>Nama Supplier</label>

<input type="text" name="nama_supplier" class="form-control"
value="<?= esc($supplier['nama_supplier']) ?>" required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat" class="form-control"><?= esc($supplier['alamat']) ?></textarea>

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text" name="telepon" class="form-control"
value="<?= esc($supplier['telepon']) ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control"
value="<?= esc($supplier['email']) ?>">

</div>

<button class="btn btn-primary">Update</button>

<a href="<?= site_url('supplier') ?>" class="btn btn-secondary">Batal</a>

</form>

</div>

<?= $this->endSection() ?>