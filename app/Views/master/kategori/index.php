<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>


    
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4"><?= esc($title) ?></h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="mb-3 text-end">
        <a href="<?= base_url('master/kategori/create') ?>" class="btn btn-primary">Tambah Kategori</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($kategori as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($k['nama_kategori']) ?></td>
                <td>
                    <a href="<?= base_url('master/kategori/edit/'.$k['id_kategori']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= base_url('master/kategori/delete/'.$k['id_kategori']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
