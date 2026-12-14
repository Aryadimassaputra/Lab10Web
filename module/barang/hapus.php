<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect($baseUrl, "barang/index");
}
$id = (int)($_POST["id"] ?? 0);
$db = new Database();
$_SESSION["flash"] = $db->delete("data_barang", $id)
    ? "Barang berhasil dihapus." : "Barang gagal dihapus.";
redirect($baseUrl, "barang/index");
