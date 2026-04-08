<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

    <div class="container mt-4">
        <h2 class="mb-4 fw-bold"><?= esc($title) ?></h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="mb-3 text-end">
            <a href="<?= base_url('master/user/create') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah User</a>
        </div>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($u['username']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= esc($u['role']) ?></span></td>
                        <td>
                            <a href="<?= base_url('master/user/edit/'.$u['id_user']) ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('master/user/delete/'.$u['id_user']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?= $this->include('templates/footer') ?>
</div>
