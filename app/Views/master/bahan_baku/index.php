<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>




<div class="container mt-5">
<h2 class="mb-4"><?= esc($title) ?></h2>
<a href="<?= base_url('master/bahanbaku/create') ?>" class="btn btn-primary mb-3">Tambah Bahan Baku</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr><th>No</th><th>Nama Bahan</th><th>Satuan</th><th>Aksi</th></tr>
</thead>
<tbody>
<?php $no=1; foreach($bahan as $b): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= esc($b['nama_bahan_baku']) ?></td>
<td><?= esc($b['satuan']) ?></td>
<td>
<a href="<?= base_url('master/bahanbaku/edit/'.$b['id_bahan_baku']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('master/bahanbaku/delete/'.$b['id_bahan_baku']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus bahan?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
