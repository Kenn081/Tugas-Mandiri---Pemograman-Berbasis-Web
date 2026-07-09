<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Data Barang Keluar</h2>

    <div class="mb-3">

        <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
            Dashboard
        </a>

        <a href="<?= site_url('barangkeluar/create') ?>" class="btn btn-danger">
            + Tambah Barang Keluar
        </a>

    </div>

    <?php if(session()->getFlashdata('success')): ?>

    <div class="alert alert-success">

    <?= session()->getFlashdata('success') ?>

    </div>

    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>

    <div class="alert alert-danger">

    <?= session()->getFlashdata('error') ?>

    </div>

<?php endif; ?>

    <table class="table table-bordered table-striped table-hover">

        <thead class="table-dark">

            <tr>

                <th width="60">No</th>

                <th>Tanggal</th>

                <th>Nama Barang</th>

                <th width="120">Jumlah</th>

                <th>Keterangan</th>

                <th width="170">Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php if(!empty($keluar)): ?>

            <?php $no=1; ?>

            <?php foreach($keluar as $k): ?>

            <tr>

                <td><?= $no++ ?></td>

                <td><?= date('d-m-Y', strtotime($k['tanggal'])) ?></td>

                <td><?= esc($k['nama_barang']) ?></td>

                <td>

                    <span class="badge bg-danger">

                        -<?= esc($k['jumlah']) ?>

                    </span>

                </td>

                <td><?= esc($k['keterangan']) ?></td>

                <td>

                    <a href="<?= site_url('barangkeluar/edit/'.$k['id']) ?>"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="<?= site_url('barangkeluar/delete/'.$k['id']) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                        Hapus
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="6" class="text-center">

                    Belum ada data Barang Keluar.

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?= $this->endSection() ?>