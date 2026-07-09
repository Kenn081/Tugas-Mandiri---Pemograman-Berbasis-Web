<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Tambah Barang Keluar</h2>

    <?php if(session()->getFlashdata('error')): ?>

    <div class="alert alert-danger">

    <?= session()->getFlashdata('error') ?>

    </div>

    <?php endif; ?>

    <form action="<?= site_url('barangkeluar/store') ?>" method="post">

        <div class="mb-3">
            <label>Barang</label>

            <select name="barang_id" class="form-select" required>

                <option value="">-- Pilih Barang --</option>

                <?php foreach($barang as $b): ?>

                <option value="<?= $b['id'] ?>">
                    <?= esc($b['nama_barang']) ?> (Stok : <?= $b['stok'] ?>)
                </option>

                <?php endforeach; ?>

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

            <label>Jumlah Keluar</label>

            <input
                type="number"
                name="jumlah"
                class="form-control"
                min="1"
                required>

        </div>

        <div class="mb-3">

            <label>Keterangan</label>

            <textarea
                name="keterangan"
                class="form-control"
                rows="3"
                placeholder="Contoh: Penjualan, Pemakaian, Retur"></textarea>

        </div>

        <button type="submit" class="btn btn-danger">
            Simpan
        </button>

        <a href="<?= site_url('barangkeluar') ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?= $this->endSection() ?>