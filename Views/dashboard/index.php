<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

<div class="row">

    <!-- ===================== KOLOM KIRI ===================== -->

    <div class="col-lg-3">

        <div class="card bg-primary text-white shadow mb-3">
            <div class="card-body">
                <h6>Total Barang</h6>
                <h2><?= $totalBarang ?></h2>
            </div>
        </div>

        <div class="card bg-success text-white shadow mb-3">
            <div class="card-body">
                <h6>Barang Masuk</h6>
                <h2><?= $totalMasuk ?></h2>
            </div>
        </div>

        <div class="card bg-warning shadow mb-3">
            <div class="card-body">
                <h6>Barang Keluar</h6>
                <h2><?= $totalKeluar ?></h2>
            </div>
        </div>

        <div class="card bg-danger text-white shadow">
            <div class="card-body">
                <h6>Total Stok</h6>
                <h2><?= $totalStok ?></h2>
            </div>
        </div>

    </div>

    <!-- ===================== KOLOM KANAN ===================== -->

    <div class="col-lg-9">

        <div class="row">

            <!-- Grafik Batang -->

            <div class="col-lg-7 mb-3">

                <div class="card shadow h-100">

                    <div class="card-header fw-bold">
                        Grafik Barang Masuk & Barang Keluar
                    </div>

                    <div class="card-body">

                        <canvas id="grafikBarang" height="320"></canvas>

                    </div>

                </div>

            </div>

            <!-- Pie Chart -->

            <div class="col-lg-5 mb-3">

                <div class="card shadow h-100">

                    <div class="card-header fw-bold">
                        Diagram Stok Berdasarkan Kategori
                    </div>

                    <div class="card-body">

                        <canvas id="pieKategori" height="320"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ===================== STOK MINIMUM ===================== -->

<div class="row mt-3">

<div class="col-12">

<div class="card border-danger shadow">

<div class="card-header bg-danger text-white">

⚠ Barang dengan Stok Minimum

</div>

<div class="card-body">

<?php if(empty($stokMinimum)): ?>

<div class="alert alert-success">

Semua stok barang masih aman.

</div>

<?php else: ?>

<table class="table table-bordered">

<thead>

<tr>

<th>Kode</th>
<th>Nama Barang</th>
<th>Stok</th>
<th>Minimum</th>

</tr>

</thead>

<tbody>

<?php foreach($stokMinimum as $b): ?>

<tr>

<td><?= esc($b['kode_barang']) ?></td>

<td><?= esc($b['nama_barang']) ?></td>

<td>

<span class="badge bg-danger">

<?= $b['stok'] ?>

</span>

</td>

<td><?= $b['stok_minimum'] ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>

</div>

</div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikBarang');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $bulan ?>,
        datasets: [
            {
                label: 'Barang Masuk',
                data: <?= $masuk ?>,
                backgroundColor: 'green'
            },
            {
                label: 'Barang Keluar',
                data: <?= $keluar ?>,
                backgroundColor: 'red'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});
</script>
<script>

const pie = document.getElementById('pieKategori');

new Chart(pie, {
    type: 'pie',
    data: {
        labels: <?= $labelKategori ?>,
        datasets: [{
            data: <?= $stokKategori ?>,
            backgroundColor: [
                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545',
                '#17a2b8',
                '#6f42c1',
                '#fd7e14'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

</script>
<?= $this->endSection() ?>

<?= $this->section('script') ?>

<?= $this->endSection() ?>