<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require __DIR__ . "/config.php";   // menyediakan $config (termasuk base_url)

session_start();
ob_start();   // agar redirect (header Location) di dalam modul tetap bisa dipakai

$baseUrl = $config["base_url"];

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect($baseUrl, $path)
{
    header("Location: " . $baseUrl . "/" . ltrim($path, "/"));
    exit;
}

$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya file di bawah ini yang boleh dipanggil
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
    "barang/index"   => __DIR__ . "/module/barang/index.php",
    "barang/tambah"  => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"    => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"   => __DIR__ . "/module/barang/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<div class='alert error'>Terjadi kesalahan pada server. Periksa koneksi database.</div>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
