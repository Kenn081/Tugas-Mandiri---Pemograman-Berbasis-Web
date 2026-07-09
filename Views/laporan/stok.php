<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Laporan Stok Barang</h2>

    <div class="mb-3">

        <a href="<?= site_url('laporan') ?>" class="btn btn-secondary">
            Kembali
        </a>

    </div>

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

    <table class="table table-bordered table-striped table-hover">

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

            <th>Status</th>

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

            <td>
                Rp <?= number_format($b['harga_beli'],0,',','.') ?>
            </td>

            <td>
                Rp <?= number_format($b['harga_jual'],0,',','.') ?>
            </td>

            <td><?= $b['stok'] ?></td>

            <td>

                <?php if($b['stok'] <= $b['stok_minimum']): ?>

                    <span class="badge bg-danger">

                        Stok Minimum

                    </span>

                <?php else: ?>

                    <span class="badge bg-success">

                        Aman

                    </span>

                <?php endif ?>

            </td>

        </tr>

        <?php endforeach ?>

        </tbody>

    </table>

</div>

<?= $this->endSection() ?>