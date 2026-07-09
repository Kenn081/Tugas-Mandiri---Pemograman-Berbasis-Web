<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Satuan</h2>

<form action="<?= site_url('satuan/update/'.$satuan['id']) ?>" method="post">

<div class="mb-3">

<label>Nama Satuan</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= esc($satuan['nama_satuan']) ?>"
required>

</div>

<button class="btn btn-primary">

Update

</button>

<a href="<?= site_url('satuan') ?>" class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>