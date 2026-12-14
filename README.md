<<<<<<< HEAD
# Lab10Web — Praktikum 10, 11, dan 12 (Integrasi REST API, JSON, & Fetch)

Aplikasi web modular berbasis PHP OOP + MySQLi dengan autentikasi sesi dan integrasi REST API (JSON + Fetch/AJAX).

## Struktur Direktori
- `api/artikel.php` — Endpoint REST API (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) dengan respons JSON murni.
- `assets/js/artikel-api.js` — Script Fetch API untuk membaca, menambah, mengubah, dan menghapus artikel tanpa reload halaman.
- `module/artikel/api-demo.php` — Halaman demo frontend pemanggil API (route `artikel/api-demo`).
- `module/artikel/` — Modul CRUD artikel Praktikum 10–11.
- `module/auth/` & `module/dashboard/` — Modul registrasi, login, logout, dan dashboard terproteksi.
- `class/` — `Database.php` (prepared statement & enkapsulasi koneksi), `Form.php`, `Auth.php`.
- `template/` — `header.php`, `sidebar.php`, `footer.php`.
- `database.sql` — Skema database `praktikum11` (`users` & `articles`).

## Cara Menjalankan Aplikasi
1. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`, buat/impor file `database.sql` (membuat database `praktikum11`, tabel `users` dan `articles`).
3. Sesuaikan kredensial database pada `config.php` jika diperlukan (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
4. Buka aplikasi di browser:
   - Aplikasi utama: `http://localhost/Lab10Web-Praktikum11/Lab10Web/index.php`
   - Halaman Demo API (Fetch): `http://localhost/Lab10Web-Praktikum11/Lab10Web/index.php?route=artikel/api-demo`
   - Endpoint API langsung: `http://localhost/Lab10Web-Praktikum11/Lab10Web/api/artikel.php`
5. Untuk menguji `POST`, `PUT`, `PATCH`, dan `DELETE`, silakan **Registrasi** lalu **Login** terlebih dahulu melalui menu `Login`.

## Dokumentasi Endpoint API
Base endpoint: `/api/artikel.php`

| Method | URL | Autentikasi & CSRF | Request Body (JSON) | Status Sukses |
|---|---|---|---|---|
| `GET` | `/api/artikel.php` | Tidak | - | `200 OK` |
| `GET` | `/api/artikel.php?id=1` | Tidak | - | `200 OK` / `404 Not Found` |
| `POST` | `/api/artikel.php` | Login + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | `201 Created` |
| `PUT` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | `200 OK` |
| `PATCH` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | `{"judul":"..."}` atau `{"isi":"..."}` | `200 OK` |
| `DELETE` | `/api/artikel.php?id=1` | Login + Pemilik/Admin + `X-CSRF-Token` | - | `200 OK` |

### Autentikasi & Keamanan
- **Session Cookie**: Endpoint tulis (`POST`, `PUT`, `PATCH`, `DELETE`) memeriksa `$_SESSION['user']`. Jika belum login, API mengembalikan `401 Unauthorized` dalam format JSON (bukan redirect HTML).
- **Otorisasi**: Untuk `PUT`, `PATCH`, dan `DELETE`, hanya pemilik artikel (`user_id` cocok) atau pengguna dengan `role = 'admin'` yang diizinkan; selainnya mengembalikan `403 Forbidden`.
- **Perlindungan CSRF**: Request tulis wajib menyertakan header `X-CSRF-Token` yang cocok dengan `$_SESSION['csrf']`.
- **SQL Injection & XSS**: Semua query menggunakan MySQLi *prepared statement*, dan frontend merender teks menggunakan `textContent` agar karakter HTML tidak dieksekusi sebagai skrip.

### Format Respons JSON
- **Sukses (`GET`)**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "judul": "Belajar API",
        "isi": "REST API menggunakan JSON dan HTTP method.",
        "user_id": 1,
        "penulis": "Budi",
        "created_at": "2026-12-14 13:00:00",
        "updated_at": "2026-12-14 13:00:00"
      }
    ]
  }
  ```
- **Sukses (`POST`)**:
  ```json
  {
    "success": true,
    "message": "Artikel berhasil ditambahkan",
    "id": 2
  }
  ```
- **Gagal (`400` / `401` / `403` / `404` / `405` / `500`)**:
  ```json
  {
    "success": false,
    "message": "Pesan error"
  }
  ```
=======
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
>>>>>>> origin/main
