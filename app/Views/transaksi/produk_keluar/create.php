<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">

        <form action="<?= base_url('transaksi/produkkeluar/store') ?>" method="post">

            <div class="mb-3">
                <label class="form-label">Produk</label>
                <select name="id_produk" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Produk --</option>
                    <?php if(!empty($produk)): ?>
                        <?php foreach($produk as $pr): ?>
                            <option value="<?= $pr['id_produk'] ?>"><?= esc($pr['nama_produk']) ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Data produk kosong</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Konsumen</label>
                <select name="id_konsumen" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Konsumen --</option>
                    <?php if(!empty($konsumen)): ?>
                        <?php foreach($konsumen as $k): ?>
                            <option value="<?= $k['id_konsumen'] ?>"><?= esc($k['nama_konsumen']) ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Data konsumen kosong</option>
                    <?php endif; ?>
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
            <a href="<?= base_url('transaksi/produkkeluar') ?>" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>
