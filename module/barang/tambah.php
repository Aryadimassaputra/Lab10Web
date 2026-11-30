<h2>Tambah Barang</h2>
<?php
$errors = [];
$old = ["nama" => "", "kategori" => "Makanan", "harga_beli" => "", "harga_jual" => "", "stok" => ""];
$kategori = ["Makanan" => "Makanan", "Minuman" => "Minuman", "Snack" => "Snack"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? "");

    if ($old["nama"] === "") $errors["nama"] = "Nama wajib diisi.";
    if (!isset($kategori[$old["kategori"]])) $errors["kategori"] = "Kategori tidak valid.";
    foreach (["harga_beli", "harga_jual", "stok"] as $f) {
        if (!ctype_digit($old[$f])) $errors[$f] = "Harus berupa angka bulat >= 0.";
    }

    if (!$errors) {
        $data = $old;
        foreach (["harga_beli", "harga_jual", "stok"] as $f) $data[$f] = (int)$old[$f];
        $db = new Database();
        if ($db->insert("data_barang", $data)) {
            $_SESSION["flash"] = "Barang berhasil ditambahkan.";
            redirect($baseUrl, "barang/index");
        }
        $errors["umum"] = "Data gagal disimpan.";
    }
}

$form = new Form("", "Simpan");
$form->addField("nama", "Nama Barang", "text", [], ["value" => $old["nama"], "required" => true, "error" => $errors["nama"] ?? ""]);
$form->addField("kategori", "Kategori", "select", $kategori, ["value" => $old["kategori"], "error" => $errors["kategori"] ?? ""]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $old["harga_beli"], "required" => true, "error" => $errors["harga_beli"] ?? ""]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $old["harga_jual"], "required" => true, "error" => $errors["harga_jual"] ?? ""]);
$form->addField("stok", "Stok", "number", [], ["value" => $old["stok"], "required" => true, "error" => $errors["stok"] ?? ""]);

if (!empty($errors["umum"])) echo '<div class="alert error">' . e($errors["umum"]) . '</div>';
$form->displayForm();
?>
<p><a href="<?= e($baseUrl) ?>/barang/index">Kembali</a></p>
