<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>



<form action="<?= base_url('master/konsumen/update/'.$konsumen['id_konsumen']) ?>" method="post">
<div class="mb-3">
<label class="form-label">Nama Konsumen</label>
<input type="text" name="nama_konsumen" class="form-control" value="<?= esc($konsumen['nama_konsumen']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Alamat</label>
<input type="text" name="alamat" class="form-control" value="<?= esc($konsumen['alamat']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">No HP</label>
<input type="text" name="no_hp" class="form-control" value="<?= esc($konsumen['no_hp']) ?>" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
<a href="<?= base_url('master/konsumen') ?>" class="btn btn-secondary">Kembali</a>
</form>
