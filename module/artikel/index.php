<<<<<<< HEAD
<?php try { $items=(new Database())->allArticles(); } catch(Throwable $e) { error_log($e->getMessage()); $items=[]; $dbError=true; } ?><div class="page-head"><div><div class="eyebrow">KONTEN</div><h1>Daftar Artikel</h1><p class="muted">Contoh CRUD modular yang dilindungi autentikasi.</p></div><a class="button" href="<?= h(url('artikel/tambah')) ?>">+ Artikel baru</a></div><?php if(!empty($dbError)): ?><div class="alert">Belum dapat membaca artikel. Pastikan SQL sudah diimpor.</div><?php elseif(!$items): ?><section class="card empty"><h2>Belum ada artikel</h2><p class="muted">Buat artikel pertama Anda.</p></section><?php else: ?><div class="article-list"><?php foreach($items as $a): ?><article class="card article"><div class="eyebrow">OLEH <?= h($a['penulis']) ?> · <?= h($a['created_at']) ?></div><h2><?= h($a['judul']) ?></h2><p><?= nl2br(h(mb_strimwidth($a['isi'],0,260,'…'))) ?></p><?php if((int)$a['user_id']===(int)Auth::user()['id'] || Auth::user()['role']==='admin'): ?><div class="actions"><a href="<?= h(url('artikel/ubah?id='.(int)$a['id'])) ?>">Ubah</a><form method="post" action="<?= h(url('artikel/hapus?id='.(int)$a['id'])) ?>" onsubmit="return confirm('Hapus artikel ini?')"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><button class="link danger" type="submit">Hapus</button></form></div><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?>
=======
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
>>>>>>> origin/main
