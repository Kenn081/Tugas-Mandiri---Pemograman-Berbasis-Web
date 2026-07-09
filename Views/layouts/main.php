<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= $title ?? 'Stock Gudang' ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

html,
body{
    height:100%;
    margin:0;
    background:#f4f6f9;
}

.list-group-item{
    border:none;
    margin-bottom:5px;
    transition:.3s;
}

.list-group-item.active{
    background:#0d6efd;
    color:#fff;
}

.list-group-item:hover{
    background:#e9ecef;
}

.card{
    border:none;
    border-radius:15px;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

/* PERBAIKAN */
.sidebar{
    background:#212529;
    min-height:calc(100vh - 56px);
    padding:15px;
}

.content{
    min-height:calc(100vh - 56px);
    padding:25px;
}

footer{
    margin-top:0 !important;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <span class="navbar-brand">
            📦 Stock Gudang
        </span>

        <div>
            <span class="text-white me-3">
                <?= session('nama') ?>
                (<?= ucfirst(session('role')) ?>)
            </span>

            <a href="<?= site_url('logout') ?>" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container-fluid p-0">

    <div class="row g-0">

        <div class="col-md-2 sidebar">

            <?= view('layouts/sidebar') ?>

        </div>

        <div class="col-md-10 content">

            <?= $this->renderSection('content') ?>

        </div>

    </div>

</div>

<footer class="text-center py-3 border-top bg-white">
    © <?= date('Y') ?> Stock Gudang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?= $this->renderSection('script') ?>

</body>
</html>