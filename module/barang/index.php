<h2>Data Barang</h2>
<?php
if (!empty($_SESSION["flash"])) {
    echo '<div class="alert ok">' . e($_SESSION["flash"]) . '</div>';
    unset($_SESSION["flash"]);
}
$db = new Database();
$data = $db->getAll("data_barang");
?>
<p><a href="<?= e($baseUrl) ?>/barang/tambah">Tambah Barang</a></p>
<table>
    <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
    <?php if (!$data): ?>
        <tr><td colspan="7">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($data as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($row["nama"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td>Rp <?= number_format((int)$row["harga_beli"], 0, ',', '.') ?></td>
        <td>Rp <?= number_format((int)$row["harga_jual"], 0, ',', '.') ?></td>
        <td><?= (int)$row["stok"] ?></td>
        <td>
            <a href="<?= e($baseUrl) ?>/barang/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
            <form class="inline" method="post" action="<?= e($baseUrl) ?>/barang/hapus"
                  onsubmit="return confirm('Hapus barang ini?');">
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
