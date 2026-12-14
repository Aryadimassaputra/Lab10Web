<<<<<<< HEAD
<aside class="sidebar">
    <div class="side-title">Navigasi</div>
    <nav>
        <?php if (Auth::check()): ?>
            <a href="<?= h(url('dashboard/index')) ?>">Dashboard</a>
            <a href="<?= h(url('artikel/index')) ?>">Daftar Artikel</a>
            <a href="<?= h(url('artikel/tambah')) ?>">Tambah Artikel</a>
            <a href="<?= h(url('artikel/api-demo')) ?>">Demo API (Fetch)</a>
            <a href="<?= h(url('auth/logout')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= h(url('auth/login')) ?>">Login</a>
            <a href="<?= h(url('auth/register')) ?>">Registrasi</a>
            <a href="<?= h(url('artikel/api-demo')) ?>">Demo API (Fetch)</a>
        <?php endif; ?>
    </nav>
</aside>
<div class="content">
=======
<nav>
    <h4>Artikel</h4>
    <a href="<?= e($baseUrl) ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= e($baseUrl) ?>/artikel/tambah">Tambah Artikel</a>
    <h4>Data Barang</h4>
    <a href="<?= e($baseUrl) ?>/barang/index">Daftar Barang</a>
    <a href="<?= e($baseUrl) ?>/barang/tambah">Tambah Barang</a>
</nav>
>>>>>>> origin/main
