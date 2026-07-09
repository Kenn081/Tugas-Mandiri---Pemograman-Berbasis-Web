<!DOCTYPE html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

<h2>Edit Barang</h2>

<form action="<?= site_url('barang/update/'.$barang['id']) ?>" method="post" enctype="multipart/form-data">

<div class="mb-3">
<label>Kode Barang</label>
<input type="text" name="kode_barang" class="form-control"
value="<?= esc($barang['kode_barang']) ?>">
</div>

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control"
value="<?= esc($barang['nama_barang']) ?>">
</div>

<div class="mb-3">
<label>Kategori</label>

<select name="kategori_id" class="form-select">

<?php foreach($kategori as $k): ?>

<option value="<?= $k['id'] ?>"
<?= $barang['kategori_id']==$k['id']?'selected':'' ?>>

<?= esc($k['nama_kategori']) ?>

</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">
<label>Satuan</label>

<select name="satuan_id" class="form-select">

<?php foreach($satuan as $s): ?>

<option value="<?= $s['id'] ?>"
<?= $barang['satuan_id']==$s['id']?'selected':'' ?>>

<?= esc($s['nama_satuan']) ?>

</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">
<label>Supplier</label>

<select name="supplier_id" class="form-select">

<?php foreach($supplier as $sp): ?>

<option value="<?= $sp['id'] ?>"
<?= $barang['supplier_id']==$sp['id']?'selected':'' ?>>

<?= esc($sp['nama_supplier']) ?>

</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control"
value="<?= $barang['stok'] ?>">
</div>

<div class="mb-3">
<label>Stok Minimum</label>
<input type="number" name="stok_minimum" class="form-control"
value="<?= $barang['stok_minimum'] ?>">
</div>

<div class="mb-3">
<label>Harga Beli</label>
<input type="number" name="harga_beli" class="form-control"
value="<?= $barang['harga_beli'] ?>">
</div>

<div class="mb-3">
<label>Harga Jual</label>
<input type="number" name="harga_jual" class="form-control"
value="<?= $barang['harga_jual'] ?>">
</div>

<div class="mb-3">

<label>Foto Lama</label><br>

<?php if(!empty($barang['foto'])): ?>

<img src="<?= base_url('uploads/'.$barang['foto']) ?>" width="120">

<?php else: ?>

Tidak ada foto

<?php endif ?>

</div>

<div class="mb-3">

<label>Ganti Foto</label>

<input type="file" name="foto" class="form-control">

</div>

<button class="btn btn-primary">
Update
</button>

<a href="<?= site_url('barang') ?>" class="btn btn-secondary">
Batal
</a>

</form>

</div>

<?= $this->endSection() ?>