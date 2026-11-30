# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web. Project ini menerapkan konsep OOP (class, object, visibility),
class library (`Form`, `Database`), serta kerangka aplikasi modular dengan front controller,
routing whitelist, template bersama, dan URL rewrite (`.htaccess`).

## Kebutuhan Perangkat
- PHP 7.4+ dan Apache (XAMPP/Laragon) dengan `mod_rewrite` aktif
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Import `database.sql` lewat phpMyAdmin (membuat database `latihan_oop` beserta tabel).
4. Pastikan `AllowOverride All` aktif agar `.htaccess` terbaca.

## Konfigurasi Database
Edit `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    "base_url" => "/lab10_php_oop"
];
```
Jika nama folder berbeda, ubah juga `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php            (front controller + router)
├── database.sql
├── mobil.php            (class & object)
├── mahasiswa.php        (Latihan 1)
├── produk.php           (Pengayaan A)
├── form_input.php       (Latihan 2) + terima_post.php
├── test_db.php          (Latihan 3)
├── user_input.php       (integrasi Form + Database)
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   ├── artikel/  index, tambah, ubah, hapus
│   └── barang/   index, tambah, ubah, hapus   (CRUD dari praktikum sebelumnya)
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Daftar Route
| URL | File |
|---|---|
| `/lab10_php_oop/artikel/index` | module/artikel/index.php |
| `/lab10_php_oop/artikel/tambah` | module/artikel/tambah.php |
| `/lab10_php_oop/artikel/ubah?id=1` | module/artikel/ubah.php |
| `/lab10_php_oop/artikel/hapus` (POST) | module/artikel/hapus.php |
| `/lab10_php_oop/barang/index` | module/barang/index.php |
| `/lab10_php_oop/barang/tambah` | module/barang/tambah.php |
| `/lab10_php_oop/barang/ubah?id=1` | module/barang/ubah.php |
| `/lab10_php_oop/barang/hapus` (POST) | module/barang/hapus.php |
| route lain | 404 |

## Langkah Pengujian
1. `http://localhost/lab10_php_oop/mobil.php` - tampil info dua object Mobil.
2. `mahasiswa.php`, `produk.php` - buktikan object independen.
3. `form_input.php` - uji semua tipe input (text, password, date, radio, select, checkbox, textarea).
4. `test_db.php` - harus tampil "Koneksi database berhasil."
5. `user_input.php` - tambah user, coba input dengan tanda kutip (`O'Brien`) dan email tidak valid.
6. `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1` - uji CRUD artikel.
7. `/barang/index` - uji CRUD data barang (tambah, ubah, hapus).
8. `/admin/rahasia` - harus tampil 404.

## Screenshot
Tambahkan screenshot hasil di folder `screenshot/` lalu tampilkan di sini:
- class Mobil, class Form, penggunaan Form, koneksi Database
- struktur direktori, template, routing, hasil pengujian CRUD

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| (isi dengan kendala yang kamu alami) | (solusi yang dilakukan) |
