<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">
        <div class="alert alert-info shadow-sm">
            <h4>Selamat Datang, <?= esc($username) ?>!</h4>
            <p>Anda login sebagai <strong><?= esc($role) ?></strong>.</p>
        </div>

        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <i class="fa fa-users fa-2x text-primary mb-2"></i>
                        <h6>Pengguna</h6>
                        <h5 class="fw-bold"><?= $total_user ?></h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <i class="fa fa-boxes fa-2x text-success mb-2"></i>
                        <h6>Bahan Baku</h6>
                        <h5 class="fw-bold"><?= $total_bahan ?></h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <i class="fa fa-cube fa-2x text-warning mb-2"></i>
                        <h6>Produk</h6>
                        <h5 class="fw-bold"><?= $total_produk ?></h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <i class="fa fa-user-tie fa-2x text-danger mb-2"></i>
                        <h6>Konsumen</h6>
                        <h5 class="fw-bold"><?= $total_konsumen ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
