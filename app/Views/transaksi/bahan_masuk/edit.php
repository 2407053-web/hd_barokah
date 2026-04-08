<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('transaksi/bahanmasuk/update/'.$bahanmasuk['id_bahan_masuk']) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Bahan Baku</label>
                <select name="id_bahan_baku" class="form-select" required>
                    <?php if (!empty($bahan_baku)): ?>
                        <option value="" disabled>-- Pilih Bahan Baku --</option>
                        <?php foreach($bahan_baku as $b): ?>
                            <option value="<?= $b['id_bahan_baku'] ?>" <?= $bahanmasuk['id_bahan_baku']==$b['id_bahan_baku']?'selected':'' ?>>
                                <?= esc($b['nama_bahan_baku']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled selected>Belum ada data bahan baku</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="<?= esc($bahanmasuk['jumlah']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" value="<?= esc($bahanmasuk['satuan']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= esc($bahanmasuk['tanggal']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" value="<?= esc($bahanmasuk['harga']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('transaksi/bahanmasuk') ?>" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

<?= $this->include('templates/footer') ?>
