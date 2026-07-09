<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Kategori</h2>

<form action="<?= site_url('kategori/update/'.$kategori['id']) ?>" method="post">

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
value="<?= esc($kategori['nama_kategori']) ?>"
required>

</div>

<button class="btn btn-primary">

Update

</button>

<a href="<?= site_url('kategori') ?>" class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>