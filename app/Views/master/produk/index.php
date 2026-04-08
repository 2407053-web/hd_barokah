<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>



<div class="container mt-5">
<h2 class="mb-4"><?= esc($title) ?></h2>
<a href="<?= base_url('master/produk/create') ?>" class="btn btn-primary mb-3">Tambah Produk</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Kategori</th>
<th>Satuan</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach($produk as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= esc($p['nama_produk']) ?></td>
<td><?= esc($p['nama_kategori']) ?></td>
<td><?= esc($p['satuan']) ?></td>
<td><?= esc($p['jumlah']) ?></td>
<td><?= number_format($p['harga'],0,',','.') ?></td>
<td><?= esc($p['tanggal']) ?></td>
<td>
<a href="<?= base_url('master/produk/edit/'.$p['id_produk']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('master/produk/delete/'.$p['id_produk']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

    <?= $this->include('templates/footer') ?>
</div>