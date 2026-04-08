<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">


<form action="<?= base_url('transaksi/bahanmasuk/store') ?>" method="post">
<div class="mb-3">
<label class="form-label">Bahan Baku</label>
<select name="id_bahan_baku" class="form-select" required>
    <?php if (!empty($bahan_baku)): ?>
        <option value="" disabled selected>-- Pilih Bahan Baku --</option>
        <?php foreach($bahan_baku as $b): ?>
            <option value="<?= $b['id_bahan_baku'] ?>"><?= esc($b['nama_bahan_baku']) ?></option>
        <?php endforeach; ?>
    <?php else: ?>
        <option value="" disabled selected>Belum ada data bahan baku</option>
    <?php endif; ?>
</select>

</div>
<div class="mb-3">
<label class="form-label">Jumlah</label>
<input type="number" name="jumlah" class="form-control" required>
</div>
<div class="mb-3">
<label for="satuan">Satuan</label>
<select name="satuan" id="satuan">
  <option value="">-- Pilih Satuan --</option>
  <option value="pcs">PCS</option>
  <option value="kg">Kilogram (Kg)</option>
  <option value="gram">Gram (g)</option>
  <option value="liter">Liter (L)</option>
  <option value="ml">Mililiter (ml)</option>
  <option value="box">Box</option>
  <option value="pack">Pack</option>
  <option value="lusin">Lusin</option>
</select>
<label class="form-label">Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="<?= base_url('transaksi/bahanmasuk') ?>" class="btn btn-secondary">Kembali</a>
</form>
