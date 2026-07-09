<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Data Supplier</h2>

<a href="<?= site_url('supplier/create') ?>" class="btn btn-primary mb-3">

Tambah Supplier

</a>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Alamat</th>

<th>Telepon</th>

<th>Email</th>

<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($supplier as $s): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($s['nama_supplier']) ?></td>

<td><?= esc($s['alamat']) ?></td>

<td><?= esc($s['telepon']) ?></td>

<td><?= esc($s['email']) ?></td>

<td>

<a href="<?= site_url('supplier/edit/'.$s['id']) ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a
href="<?= site_url('supplier/delete/'.$s['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus Supplier?')">

Hapus

</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">

Kembali

</a>

</div>

<?= $this->endSection() ?>