<!-- Sidebar -->
<div id="sidebar" class="sidebar bg-dark text-white p-3 position-fixed vh-100">
    <h4 class="mb-4 text-center"><br>CV HD Barokah</h4>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="<?= base_url('dashboard') ?>" class="nav-link text-white">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li><hr class="bg-secondary"></li>
        <li class="fw-bold text-uppercase small text-secondary mb-2">Master Data</li>
        <li><a href="<?= base_url('master/user') ?>" class="nav-link text-white"><i class="fa fa-users me-2"></i> Pengguna</a></li>
        <li><a href="<?= base_url('master/kategori') ?>" class="nav-link text-white"><i class="fa fa-tags me-2"></i> Kategori</a></li>
        <li><a href="<?= base_url('master/bahanbaku') ?>" class="nav-link text-white"><i class="fa fa-boxes me-2"></i> Bahan Baku</a></li>
        <li><a href="<?= base_url('master/produk') ?>" class="nav-link text-white"><i class="fa fa-cube me-2"></i> Produk</a></li>
        <li><a href="<?= base_url('master/konsumen') ?>" class="nav-link text-white"><i class="fa fa-user-tie me-2"></i> Konsumen</a></li>
        <li><hr class="bg-secondary"></li>
        <li class="fw-bold text-uppercase small text-secondary mb-2">Transaksi</li>
        <li><a href="<?= base_url('transaksi/bahanmasuk') ?>" class="nav-link text-white"><i class="fa fa-truck-loading me-2"></i> Bahan Masuk</a></li>
        <li><a href="<?= base_url('transaksi/produkjadi') ?>" class="nav-link text-white"><i class="fa fa-industry me-2"></i> Produk Jadi</a></li>
        <li><a href="<?= base_url('transaksi/produkkeluar') ?>" class="nav-link text-white"><i class="fa fa-dolly me-2"></i> Produk Keluar</a></li>
        <li><hr class="bg-secondary"></li>
        <li class="fw-bold text-uppercase small text-secondary mb-2">Laporan</li>
        <li><a href="<?= base_url('laporan') ?>" class="nav-link text-white"><i class="fa fa-file-alt me-2"></i> Laporan</a></li>
    </ul>
</div>

<!-- Toggle Button -->
<button id="sidebarToggle" class="btn btn-dark position-fixed" style="top: 10px; left: 10px; z-index: 999;">
    <i class="fa fa-bars"></i>
</button>

<!-- Content -->
<div id="content" style="margin-left:250px; transition: margin-left 0.3s;">
    <!-- Konten halaman di sini -->
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const toggleBtn = document.getElementById('sidebarToggle');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        if(sidebar.classList.contains('collapsed')) {
            sidebar.style.width = '0';
            content.style.marginLeft = '0';
        } else {
            sidebar.style.width = '250px';
            content.style.marginLeft = '250px';
        }
    });
</script>

<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        overflow-x: hidden;
        transition: width 0.3s;
    }
</style>
