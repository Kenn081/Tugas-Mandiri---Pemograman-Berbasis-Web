<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Laporan Barang Masuk</h2>

<form method="post">

<div class="row">

<div class="col-md-4">

<input type="date"
name="tanggal_awal"
class="form-control">

</div>

<div class="col-md-4">

<input type="date"
name="tanggal_akhir"
class="form-control">

</div>

<div class="col-md-4">

<button class="btn btn-primary">

Filter

</button>

<a href="<?= site_url('laporan/barang-masuk') ?>"
class="btn btn-secondary">

Reset

</a>

</div>

</div>

</form>

<br>

<div class="mb-3">

<a href="<?= site_url('laporan/stok/pdf') ?>"
class="btn btn-danger">

Cetak PDF

</a>

<a href="<?= site_url('laporan/stok/excel') ?>"
class="btn btn-success">

Export Excel

</a>

</div>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Barang</th>

<th>Jumlah</th>

<th>Keterangan</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($keluar as $k): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= date('d-m-Y',strtotime($k['tanggal'])) ?></td>

<td><?= esc($k['nama_barang']) ?></td>

<td><?= $k['jumlah'] ?></td>

<td><?= esc($k['keterangan']) ?></td>

</tr>

<?php endforeach ?>

</tbody>

</table>

</div>

<?= $this->endSection() ?>