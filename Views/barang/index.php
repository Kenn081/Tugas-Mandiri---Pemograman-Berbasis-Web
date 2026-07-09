<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">





<div class="container mt-4">

<h2>Data Barang</h2>

<div class="mb-3">

<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
Dashboard
</a>

<a href="<?= site_url('barang/create') ?>" class="btn btn-success">
Tambah Barang
</a>

</div>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama Barang</th>

<th>Kategori</th>

<th>Satuan</th>

<th>Supplier</th>

<th>Harga Beli</th>

<th>Harga Jual</th>

<th>Stok</th>

<th>Foto</th>

<th width="140">Aksi</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($barang as $b): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($b['kode_barang']) ?></td>

<td><?= esc($b['nama_barang']) ?></td>

<td><?= esc($b['nama_kategori']) ?></td>

<td><?= esc($b['nama_satuan']) ?></td>

<td><?= esc($b['nama_supplier']) ?></td>

<td>Rp <?= number_format($b['harga_beli'],0,',','.') ?></td>

<td>Rp <?= number_format($b['harga_jual'],0,',','.') ?></td>

<td>

<?php if($b['stok']<=5): ?>

<span class="badge bg-danger">

<?= $b['stok'] ?>

</span>

<?php else: ?>

<span class="badge bg-success">

<?= $b['stok'] ?>

</span>

<?php endif; ?>

</td>

<td>

<?php if(!empty($b['foto'])): ?>

<img
src="<?= base_url('uploads/'.$b['foto']) ?>"
width="60">

<?php else: ?>

-

<?php endif ?>

</td>

<td>

<a
href="<?= site_url('barang/edit/'.$b['id']) ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="<?= site_url('barang/delete/'.$b['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus barang?')">

Hapus

</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

</div>

<?= $this->endSection() ?>