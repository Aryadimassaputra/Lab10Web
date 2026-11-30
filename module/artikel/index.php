<h2>Daftar Artikel</h2>
<?php
if (!empty($_SESSION["flash"])) {
    echo '<div class="alert ok">' . e($_SESSION["flash"]) . '</div>';
    unset($_SESSION["flash"]);
}
$db = new Database();
$data = $db->getAll("artikel");
?>
<p><a href="<?= e($baseUrl) ?>/artikel/tambah">Tambah Artikel</a></p>
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php if (!$data): ?>
        <tr><td colspan="6">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($data as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($row["judul"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td><?= e($row["status"]) ?></td>
        <td><?= e($row["tag"]) ?></td>
        <td>
            <a href="<?= e($baseUrl) ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
            <form class="inline" method="post" action="<?= e($baseUrl) ?>/artikel/hapus"
                  onsubmit="return confirm('Hapus artikel ini?');">
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
