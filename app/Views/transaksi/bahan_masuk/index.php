<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">


<div class="container mt-5">
<h2 class="mb-4"><?= esc($title) ?></h2>
<a href="<?= base_url('transaksi/bahanmasuk/create') ?>" class="btn btn-primary mb-3">Tambah Bahan Masuk</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Bahan Baku</th>
<th>Jumlah</th>
<th>Satuan</th>
<th>Tanggal</th>
<th>Harga</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach($bahanmasuk as $b): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= esc($b['nama_bahan_baku']) ?></td>
<td><?= esc($b['jumlah']) ?></td>
<td><?= esc($b['satuan']) ?></td>
<td><?= esc($b['tanggal']) ?></td>
<td><?= number_format($b['harga'],0,',','.') ?></td>
<td>
<a href="<?= base_url('transaksi/bahanmasuk/edit/'.$b['id_bahan_masuk']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('transaksi/bahanmasuk/delete/'.$b['id_bahan_masuk']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
