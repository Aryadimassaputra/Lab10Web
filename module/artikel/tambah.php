<<<<<<< HEAD
<?php $pesan=''; if($_SERVER['REQUEST_METHOD']==='POST') { $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); if($judul===''||$isi==='') $pesan='Judul dan isi wajib diisi.'; else { try { (new Database())->createArticle($judul,$isi,(int)Auth::user()['id']); header('Location: '.url('artikel/index')); exit; } catch(Throwable $e) { error_log($e->getMessage()); $pesan='Artikel gagal disimpan.'; } } } ?><section class="card"><div class="eyebrow">ARTIKEL</div><h1>Tambah Artikel</h1><?php if($pesan): ?><div class="alert"><?= h($pesan) ?></div><?php endif; ?><form method="post" class="form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label for="judul">Judul</label><input id="judul" name="judul" maxlength="200" required value="<?= h($_POST['judul']??'') ?>"><label for="isi">Isi artikel</label><textarea id="isi" name="isi" rows="9" required><?= h($_POST['isi']??'') ?></textarea><button class="button">Simpan artikel</button></form></section>
=======
<h2>Tambah Artikel</h2>
<?php
$errors = [];
$old = ["judul" => "", "kategori" => "Berita", "status" => "draft", "tag" => "", "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? "");

    if ($old["judul"] === "") $errors["judul"] = "Judul wajib diisi.";
    if ($old["isi"] === "")   $errors["isi"]   = "Isi wajib diisi.";
    if (!in_array($old["kategori"], ["Berita", "Tutorial", "Opini"], true)) $errors["kategori"] = "Kategori tidak valid.";
    if (!in_array($old["status"], ["draft", "publish"], true)) $errors["status"] = "Status tidak valid.";

    if (!$errors) {
        $db = new Database();
        if ($db->insert("artikel", $old)) {
            $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
            redirect($baseUrl, "artikel/index");
        }
        $errors["umum"] = "Data gagal disimpan.";
    }
}

$form = new Form("", "Simpan");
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
