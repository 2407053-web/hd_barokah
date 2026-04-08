<div class="topbar d-flex justify-content-between align-items-center">
    <div>
        <h5 class="m-0"><?= esc($title ?? 'Dashboard') ?></h5>
    </div>
    <div>
        <span class="text-muted me-3">👤 <?= session('username') ?></span>
        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm">
    <i class="fa fa-sign-out-alt"></i> Logout
</a>

    </div>
</div>
