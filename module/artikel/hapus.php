<?php
// Hapus hanya lewat POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect($baseUrl, "artikel/index");
}
$id = (int)($_POST["id"] ?? 0);
$db = new Database();
$_SESSION["flash"] = $db->delete("artikel", $id)
    ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
redirect($baseUrl, "artikel/index");
