<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Data Kategori</h2>

<a href="<?= site_url('kategori/create') ?>" class="btn btn-primary mb-3">

Tambah Kategori

</a>

<table class="table table-bordered">

<thead>

<tr>

<th width="60">No</th>

<th>Nama Kategori</th>

<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($kategori as $k): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($k['nama_kategori']) ?></td>

<td>

<a href="<?= site_url('kategori/edit/'.$k['id']) ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a
href="<?= site_url('kategori/delete/'.$k['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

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