<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>
<div class="content p-4">
    <?= $this->include('templates/topbar') ?>

    <div class="container-fluid mt-4">
        <h3><?= esc($title) ?></h3>

        <div class="mb-4">
            <h5>Produk Paling Laris: <span class="badge bg-success"><?= esc($produkLaris) ?></span></h5>
        </div>

        <h5>Stok Bahan Baku</h5>
        <table id="tabelBahan" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Bahan</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($bahanBakuStok as $b): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($b['nama']) ?></td>
                        <td><?= esc($b['satuan']) ?></td>
                        <td><?= esc($b['stok']) ?></td>
                        <td>
                            <?php if($b['stok'] < 5): ?>
                                <span class="badge bg-danger">Hampir Habis</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h5 class="mt-5">Stok Produk</h5>
        <table id="tabelProduk" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Total Terjual</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($produkStok as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($p['nama']) ?></td>
                        <td><?= esc($p['satuan']) ?></td>
                        <td><?= esc($p['stok']) ?></td>
                        <td><?= esc($p['totalKeluar']) ?></td>
                        <td>
                            <?php if($p['stok'] < 5): ?>
                                <span class="badge bg-danger">Hampir Habis</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('templates/footer') ?>

<!-- DataTables & Chart -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    $('#tabelBahan, #tabelProduk').DataTable({
        pageLength: 10,
        lengthMenu: [5,10,25,50]
    });
});
</script>
