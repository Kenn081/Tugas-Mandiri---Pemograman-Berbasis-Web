<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Tambah Barang</h2>

    <form action="<?= site_url('barang/store') ?>" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-select">
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>">
                        <?= esc($k['nama_kategori']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <select name="satuan_id" class="form-select">
                <?php foreach($satuan as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= esc($s['nama_satuan']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Supplier</label>
            <select name="supplier_id" class="form-select">
                <?php foreach($supplier as $sp): ?>
                    <option value="<?= $sp['id'] ?>">
                        <?= esc($sp['nama_supplier']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" class="form-control" value="5">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="<?= site_url('barang') ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?= $this->endSection() ?>