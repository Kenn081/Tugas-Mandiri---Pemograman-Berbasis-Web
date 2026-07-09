<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Data Barang Masuk</h2>

    <div class="mb-3">

        <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
            Dashboard
        </a>

        <a href="<?= site_url('barangmasuk/create') ?>" class="btn btn-success">
            + Tambah Barang Masuk
        </a>

    </div>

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

        <?php if(!empty($masuk)): ?>

            <?php $no=1; ?>

            <?php foreach($masuk as $m): ?>

            <tr>

                <td><?= $no++ ?></td>

                <td><?= date('d-m-Y', strtotime($m['tanggal'])) ?></td>

                <td><?= esc($m['nama_barang']) ?></td>

                <td>

                    <span class="badge bg-success">

                        +<?= esc($m['jumlah']) ?>

                    </span>

                </td>

                <td>

                    <?= esc($m['keterangan']) ?>

                </td>

                <td>

                    <a href="<?= site_url('barangmasuk/edit/'.$m['id']) ?>"
                    class="btn btn-warning btn-sm">
                    Edit
                    </a>


                    <a href="<?= site_url('barangmasuk/delete/'.$m['id']) ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                    Hapus
                    </a>
                    
                </td>

                

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="5" class="text-center">

                    Belum ada data Barang Masuk.

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?= $this->endSection() ?>