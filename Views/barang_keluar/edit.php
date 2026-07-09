<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Barang Keluar</h2>

<?php if(session()->getFlashdata('error')): ?>
<div class="alert alert-danger">
    <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<form action="<?= site_url('barangkeluar/update/'.$keluar['id']) ?>" method="post">

<div class="mb-3">
<label>Barang</label>

<select name="barang_id" class="form-select">

<?php foreach($barang as $b): ?>

<option value="<?= $b['id'] ?>"
<?= $keluar['barang_id']==$b['id']?'selected':'' ?>>

<?= esc($b['nama_barang']) ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">
<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control"
value="<?= $keluar['tanggal'] ?>">
</div>

<div class="mb-3">
<label>Jumlah</label>

<input type="number"
name="jumlah"
class="form-control"
value="<?= $keluar['jumlah'] ?>">
</div>

<div class="mb-3">
<label>Keterangan</label>

<textarea name="keterangan"
class="form-control"><?= esc($keluar['keterangan']) ?></textarea>

</div>

<button class="btn btn-primary">
Update
</button>

<a href="<?= site_url('barangkeluar') ?>"
class="btn btn-secondary">
Batal
</a>

</form>

</div>

<?= $this->endSection() ?>