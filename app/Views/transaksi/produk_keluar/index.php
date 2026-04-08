<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">


<div class="container mt-5">
<h2 class="mb-4"><?= esc($title) ?></h2>
<a href="<?= base_url('transaksi/produkkeluar/create') ?>" class="btn btn-primary mb-3">Tambah Produk Keluar</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Produk</th>
<th>Konsumen</th>
<th>Jumlah</th>
<th>Satuan</th>
<th>Tanggal</th>
<th>Harga</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach($produkkeluar as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= esc($p['nama_produk']) ?></td>
<td><?= esc($p['nama_konsumen']) ?></td>
<td><?= esc($p['jumlah']) ?></td>
<td><?= esc($p['satuan']) ?></td>
<td><?= esc($p['tanggal']) ?></td>
<td><?= number_format($p['harga'],0,',','.') ?></td>
<td>
<a href="<?= base_url('transaksi/produkkeluar/edit/'.$p['id_produk_keluar']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('transaksi/produkkeluar/delete/'.$p['id_produk_keluar']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
