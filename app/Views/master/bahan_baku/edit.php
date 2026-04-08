<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>


<form action="<?= base_url('master/bahanbaku/update/'.$bahan['id_bahan_baku']) ?>" method="post">
<div class="mb-3">
<label class="form-label">Nama Bahan</label>
<input type="text" name="nama_bahan_baku" class="form-control" value="<?= esc($bahan['nama_bahan_baku']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Satuan</label>
<input type="text" name="satuan" class="form-control" value="<?= esc($bahan['satuan']) ?>" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
<a href="<?= base_url('master/bahanbaku') ?>" class="btn btn-secondary">Kembali</a>
</form>
