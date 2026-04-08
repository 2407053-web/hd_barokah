<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">


<form action="<?= base_url('transaksi/produkjadi/store') ?>" method="post">
<div class="mb-3">
<label class="form-label">Produk</label>
<select name="id_produk" class="form-select" required>
<?php foreach($produk as $pr): ?>
<option value="<?= $pr['id_produk'] ?>"><?= esc($pr['nama_produk']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Jumlah</label>
<input type="number" name="jumlah" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Satuan</label>
<input type="text" name="satuan" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="<?= base_url('transaksi/produkjadi') ?>" class="btn btn-secondary">Kembali</a>
</form>
