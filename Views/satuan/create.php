<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Tambah Satuan</h2>

<form action="<?= site_url('satuan/store') ?>" method="post">

<div class="mb-3">

<label>Nama Satuan</label>

<input
type="text"
name="nama_satuan"
class="form-control"
required>

</div>

<button class="btn btn-success">

Simpan

</button>

<a href="<?= site_url('satuan') ?>" class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>