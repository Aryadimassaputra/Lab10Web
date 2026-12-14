<<<<<<< HEAD
<?php if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Metode tidak diizinkan.'); } $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $db=new Database(); $item=$id?$db->article($id):null; if(!$item) { http_response_code(404); exit('Artikel tidak ditemukan.'); } if((int)$item['user_id']!==(int)Auth::user()['id'] && Auth::user()['role']!=='admin') { http_response_code(403); exit('403 - Anda hanya dapat menghapus artikel sendiri.'); } $db->deleteArticle((int)$id); header('Location: '.url('artikel/index')); exit;
=======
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
>>>>>>> origin/main
