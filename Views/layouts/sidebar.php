<?php

$uri = service('uri');

$segment = $uri->getSegment(1);

?>

<div class="list-group">

<a href="<?= site_url('dashboard') ?>"
class="list-group-item list-group-item-action <?= $segment == 'dashboard' ? 'active' : '' ?>">
🏠 Dashboard
</a>

<?php if(session('role')!='viewer'): ?>

<a href="<?= site_url('barang') ?>"
class="list-group-item list-group-item-action
<?= $segment=='barang'?'active':'' ?>">

📦 Barang

</a>

<a href="<?= site_url('barangmasuk') ?>"
class="list-group-item list-group-item-action
<?= $segment=='barangmasuk'?'active':'' ?>">

⬇ Barang Masuk

</a>

<a href="<?= site_url('barangkeluar') ?>"
class="list-group-item list-group-item-action
<?= $segment=='barangkeluar'?'active':'' ?>">

⬆ Barang Keluar

</a>

<?php endif; ?>

<?php if(session('role')=='admin'): ?>

<a href="<?= site_url('kategori') ?>"
class="list-group-item list-group-item-action
<?= $segment=='kategori'?'active':'' ?>">

📂 Kategori

</a>

<a href="<?= site_url('satuan') ?>"
class="list-group-item list-group-item-action
<?= $segment=='satuan'?'active':'' ?>">

📏 Satuan

</a>

<a href="<?= site_url('supplier') ?>"
class="list-group-item list-group-item-action
<?= $segment=='supplier'?'active':'' ?>">

🚚 Supplier

</a>

<a href="<?= site_url('user') ?>"
class="list-group-item list-group-item-action
<?= $segment=='user'?'active':'' ?>">

👤 User

</a>

<?php endif; ?>

<a href="<?= site_url('laporan') ?>"
class="list-group-item list-group-item-action
<?= $segment=='laporan'?'active':'' ?>">

📄 Laporan

</a>

</div>