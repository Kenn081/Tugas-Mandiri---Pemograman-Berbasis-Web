<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Data Satuan</h2>

<a href="<?= site_url('satuan/create') ?>" class="btn btn-success mb-3">
Tambah Satuan
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama Satuan</th>
<th>Aksi</th>
</tr>

<?php $no=1; ?>

<?php foreach($satuan as $s): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($s['nama_satuan']) ?></td>

<td>

<a href="<?= site_url('satuan/edit/'.$s['id']) ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="<?= site_url('satuan/delete/'.$s['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

Hapus

</a>

</td>

</tr>

<?php endforeach ?>

</table>

<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">

Kembali

</a>

</div>

<?= $this->endSection() ?>