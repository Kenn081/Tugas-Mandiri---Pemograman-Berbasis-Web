<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Menu Laporan</h2>

<div class="list-group">

<a href="<?= site_url('laporan/stok') ?>" class="list-group-item list-group-item-action">

Laporan Stok Barang

</a>

<a href="<?= site_url('laporan/barang-masuk') ?>" class="list-group-item list-group-item-action">

Laporan Barang Masuk

</a>

<a href="<?= site_url('laporan/barang-keluar') ?>" class="list-group-item list-group-item-action">

Laporan Barang Keluar

</a>

</div>

<br>

<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">

Kembali

</a>

</div>

<?= $this->endSection() ?>