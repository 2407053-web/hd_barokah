<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?= $this->include('templates/header') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content">
    <?= $this->include('templates/topbar') ?>

<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4">
        <h4 class="mb-4"><?= esc($title) ?></h4>

        <form action="<?= base_url('master/user/update/'.$user['id_user']) ?>" method="post">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" value="<?= esc($user['username']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password (kosongkan jika tidak diganti)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="super_admin" <?= $user['role'] == 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="<?= base_url('master/user') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
