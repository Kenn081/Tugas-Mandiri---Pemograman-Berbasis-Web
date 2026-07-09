<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Tambah Supplier</h2>

<form action="<?= site_url('supplier/store') ?>" method="post">

<div class="mb-3">

<label>Nama Supplier</label>

<input type="text" name="nama_supplier" class="form-control" required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat" class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text" name="telepon" class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control">

</div>

<button class="btn btn-success">Simpan</button>

<a href="<?= site_url('supplier') ?>" class="btn btn-secondary">Batal</a>

</form>

</div>

<?= $this->endSection() ?>