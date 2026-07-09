<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Barang Masuk</h2>

<form action="<?= site_url('barangmasuk/update/'.$barangmasuk['id']) ?>" method="post">

<div class="mb-3">

<label>Barang</label>

<select name="barang_id" class="form-control">

<?php foreach($barang as $b): ?>

<option value="<?= $b['id'] ?>"
<?= $barangmasuk['barang_id']==$b['id']?'selected':'' ?>>

<?= $b['nama_barang'] ?>

</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $barangmasuk['tanggal'] ?>">

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $barangmasuk['jumlah'] ?>">

</div>

<div class="mb-3">

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"><?= $barangmasuk['keterangan'] ?></textarea>

</div>

<button class="btn btn-primary">

Update

</button>

<a href="<?= site_url('barangmasuk') ?>" class="btn btn-secondary">

Batal

</a>

</form>

</div>

<?= $this->endSection() ?>