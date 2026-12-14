<<<<<<< HEAD
<?php $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $db=new Database(); $item=$id?$db->article($id):null; if(!$item) { http_response_code(404); echo '<section class="card"><h2>Artikel tidak ditemukan.</h2></section>'; return; } if((int)$item['user_id']!==(int)Auth::user()['id'] && Auth::user()['role']!=='admin') { http_response_code(403); echo '<section class="card"><h2>403 — Anda hanya dapat mengubah artikel sendiri.</h2></section>'; return; } $pesan=''; if($_SERVER['REQUEST_METHOD']==='POST') { $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); if($judul===''||$isi==='') $pesan='Judul dan isi wajib diisi.'; else { $db->updateArticle((int)$id,$judul,$isi); header('Location: '.url('artikel/index')); exit; } } ?><section class="card"><div class="eyebrow">ARTIKEL</div><h1>Ubah Artikel</h1><?php if($pesan): ?><div class="alert"><?= h($pesan) ?></div><?php endif; ?><form method="post" class="form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label for="judul">Judul</label><input id="judul" name="judul" maxlength="200" required value="<?= h($_POST['judul']??$item['judul']) ?>"><label for="isi">Isi artikel</label><textarea id="isi" name="isi" rows="9" required><?= h($_POST['isi']??$item['isi']) ?></textarea><button class="button">Simpan perubahan</button></form></section>
=======
<h2>Ubah Artikel</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $db->getById("artikel", $id);

if (!$artikel) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    echo '<p><a href="' . e($baseUrl) . '/artikel/index">Kembali</a></p>';
    return;
}

$errors = [];
$old = [
    "judul" => $artikel["judul"], "kategori" => $artikel["kategori"],
    "status" => $artikel["status"], "tag" => $artikel["tag"], "isi" => $artikel["isi"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? "");

    if ($old["judul"] === "") $errors["judul"] = "Judul wajib diisi.";
    if ($old["isi"] === "")   $errors["isi"]   = "Isi wajib diisi.";
    if (!in_array($old["kategori"], ["Berita", "Tutorial", "Opini"], true)) $errors["kategori"] = "Kategori tidak valid.";
    if (!in_array($old["status"], ["draft", "publish"], true)) $errors["status"] = "Status tidak valid.";

    if (!$errors) {
        if ($db->update("artikel", $id, $old)) {
            $_SESSION["flash"] = "Artikel berhasil diubah.";
            redirect($baseUrl, "artikel/index");
        }
        $errors["umum"] = "Data gagal diubah.";
    }
}

$form = new Form($baseUrl . "/artikel/ubah?id=" . $id, "Update");
$form->addField("judul", "Judul", "text", [], ["value" => $old["judul"], "required" => true, "error" => $errors["judul"] ?? ""]);
$form->addField("kategori", "Kategori", "select",
    ["Berita" => "Berita", "Tutorial" => "Tutorial", "Opini" => "Opini"],
    ["value" => $old["kategori"], "error" => $errors["kategori"] ?? ""]);
$form->addField("status", "Status", "radio",
    ["draft" => "Draft", "publish" => "Publish"],
    ["value" => $old["status"], "error" => $errors["status"] ?? ""]);
$form->addField("tag", "Tag", "text", [], ["value" => $old["tag"]]);
$form->addField("isi", "Isi", "textarea", [], ["value" => $old["isi"], "required" => true, "error" => $errors["isi"] ?? ""]);

if (!empty($errors["umum"])) echo '<div class="alert error">' . e($errors["umum"]) . '</div>';
$form->displayForm();
?>
<p><a href="<?= e($baseUrl) ?>/artikel/index">Kembali</a></p>
>>>>>>> origin/main
