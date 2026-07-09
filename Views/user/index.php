<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Manajemen User</h2>

<div class="mb-3">

<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">

Dashboard

</a>

<a href="<?= site_url('user/create') ?>" class="btn btn-success">

Tambah User

</a>

</div>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama</th>

<th>Username</th>

<th>Role</th>

<th width="150">Aksi</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($users as $u): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($u['nama']) ?></td>

<td><?= esc($u['username']) ?></td>

<td>

<span class="badge bg-primary">

<?= ucfirst($u['role']) ?>

</span>

</td>

<td>

<a href="<?= site_url('user/edit/'.$u['id']) ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="<?= site_url('user/delete/'.$u['id']) ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user ini?')">

Hapus

</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

</div>

<?= $this->endSection() ?>