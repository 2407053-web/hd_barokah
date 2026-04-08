<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>



<form action="<?= base_url('master/produk/update/'.$produk['id_produk']) ?>" method="post">
<div class="mb-3">
<label class="form-label">Nama Produk</label>
<input type="text" name="nama_produk" class="form-control" value="<?= esc($produk['nama_produk']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Kategori</label>
<select name="id_kategori" class="form-select" required>
<?php foreach($kategori as $k): ?>
<option value="<?= $k['id_kategori'] ?>" <?= $produk['id_kategori']==$k['id_kategori']?'selected':'' ?>><?= esc($k['nama_kategori']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Satuan</label>
<input type="text" name="satuan" class="form-control" value="<?= esc($produk['satuan']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Jumlah</label>
<input type="number" name="jumlah" class="form-control" value="<?= esc($produk['jumlah']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Harga</label>
<input type="number" name="harga" class="form-control" value="<?= esc($produk['harga']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Tanggal</label>
<input type="date" name="tanggal" class="form-control" value="<?= esc($produk['tanggal']) ?>" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
<a href="<?= base_url('master/produk') ?>" class="btn btn-secondary">Kembali</a>
</form>
