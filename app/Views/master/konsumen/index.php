<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>



<div class="container mt-5">
<h2 class="mb-4"><?= esc($title) ?></h2>
<a href="<?= base_url('master/konsumen/create') ?>" class="btn btn-primary mb-3">Tambah Konsumen</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr><th>No</th><th>Nama</th><th>Alamat</th><th>No HP</th><th>Aksi</th></tr>
</thead>
<tbody>
<?php $no=1; foreach($konsumen as $k): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= esc($k['nama_konsumen']) ?></td>
<td><?= esc($k['alamat']) ?></td>
<td><?= esc($k['no_hp']) ?></td>
<td>
<a href="<?= base_url('master/konsumen/edit/'.$k['id_konsumen']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('master/konsumen/delete/'.$k['id_konsumen']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus konsumen?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
