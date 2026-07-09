<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Tambah Barang Masuk</h2>

    <form action="<?= site_url('barangmasuk/store') ?>" method="post">

        <div class="mb-3">
            <label>Barang</label>

            <select name="barang_id" class="form-control" required>

                <?php foreach($barang as $b): ?>

                    <option value="<?= $b['id'] ?>">
                        <?= $b['nama_barang'] ?>
                    </option>

                <?php endforeach ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>

            <input
                type="date"
                name="tanggal"
                class="form-control"
                value="<?= date('Y-m-d') ?>"
                required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>

            <input
                type="number"
                name="jumlah"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>

            <textarea
                name="keterangan"
                class="form-control"
                rows="3"></textarea>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="<?= site_url('barangmasuk') ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?= $this->endSection() ?>