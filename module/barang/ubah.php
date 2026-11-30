<h2>Ubah Barang</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$barang = $db->getById("data_barang", $id);

if (!$barang) {
    http_response_code(404);
    echo "<p>Barang tidak ditemukan.</p>";
    echo '<p><a href="' . e($baseUrl) . '/barang/index">Kembali</a></p>';
    return;
}

$errors = [];
$kategori = ["Makanan" => "Makanan", "Minuman" => "Minuman", "Snack" => "Snack"];
$old = [
    "nama" => $barang["nama"], "kategori" => $barang["kategori"],
    "harga_beli" => $barang["harga_beli"], "harga_jual" => $barang["harga_jual"],
    "stok" => $barang["stok"]
];
// kategori lama yang tidak ada di daftar tetap ditampilkan agar tidak hilang
if (!isset($kategori[$old["kategori"]])) $kategori[$old["kategori"]] = $old["kategori"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? "");

    if ($old["nama"] === "") $errors["nama"] = "Nama wajib diisi.";
    if (!isset($kategori[$old["kategori"]])) $errors["kategori"] = "Kategori tidak valid.";
    foreach (["harga_beli", "harga_jual", "stok"] as $f) {
        if (!ctype_digit((string)$old[$f])) $errors[$f] = "Harus berupa angka bulat >= 0.";
    }

    if (!$errors) {
        $data = $old;
        foreach (["harga_beli", "harga_jual", "stok"] as $f) $data[$f] = (int)$old[$f];
        if ($db->update("data_barang", $id, $data)) {
            $_SESSION["flash"] = "Barang berhasil diubah.";
            redirect($baseUrl, "barang/index");
        }
        $errors["umum"] = "Data gagal diubah.";
    }
}

$form = new Form($baseUrl . "/barang/ubah?id=" . $id, "Update");
$form->addField("nama", "Nama Barang", "text", [], ["value" => $old["nama"], "required" => true, "error" => $errors["nama"] ?? ""]);
$form->addField("kategori", "Kategori", "select", $kategori, ["value" => $old["kategori"], "error" => $errors["kategori"] ?? ""]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $old["harga_beli"], "required" => true, "error" => $errors["harga_beli"] ?? ""]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $old["harga_jual"], "required" => true, "error" => $errors["harga_jual"] ?? ""]);
$form->addField("stok", "Stok", "number", [], ["value" => $old["stok"], "required" => true, "error" => $errors["stok"] ?? ""]);

if (!empty($errors["umum"])) echo '<div class="alert error">' . e($errors["umum"]) . '</div>';
$form->displayForm();
?>
<p><a href="<?= e($baseUrl) ?>/barang/index">Kembali</a></p>
