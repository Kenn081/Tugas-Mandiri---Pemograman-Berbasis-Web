<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Tambah Kategori</h2>

<form action="<?= site_url('kategori/store') ?>" method="post">

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
required>

</div>

<button class="btn btn-success">

Simpan

</button>

<a href="<?= site_url('kategori') ?>" class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>