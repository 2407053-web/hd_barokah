<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">


<form action="<?= base_url('transaksi/produkkeluar/update/'.$produkkeluar['id_produk_keluar']) ?>" method="post">
<div class="mb-3">
<label class="form-label">Produk</label>
<select name="id_produk" class="form-select" required>
<?php foreach($produk as $pr): ?>
<option value="<?= $pr['id_produk'] ?>" <?= $produkkeluar['id_produk']==$pr['id_produk']?'selected':'' ?>><?= esc($pr['nama_produk']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Konsumen</label>
<select name="id_konsumen" class="form-select" required>
<?php foreach($konsumen as $k): ?>
<option value="<?= $k['id_konsumen'] ?>" <?= $produkkeluar['id_konsumen']==$k['id_konsumen']?'selected':'' ?>><?= esc($k['nama_konsumen']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Jumlah</label>
<input type="number" name="jumlah" class="form-control" value="<?= esc($produkkeluar['jumlah']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Satuan</label>
<input type="text" name="satuan" class="form-control" value="<?= esc($produkkeluar['satuan']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Tanggal</label>
<input type="date" name="tanggal" class="form-control" value="<?= esc($produkkeluar['tanggal']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Harga</label>
<input type="number" name="harga" class="form-control" value="<?= esc($produkkeluar['harga']) ?>" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
<a href="<?= base_url('transaksi/produkkeluar') ?>" class="btn btn-secondary">Kembali</a>
</form>
