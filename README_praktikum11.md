# Praktikum 11 – Autentikasi & Manajemen Sesi PHP

Lanjutan project **Lab10Web** (PHP OOP + framework modular). CRUD, class Form, class Database,
template, dan routing Praktikum 10 tetap dipertahankan.

## Cara menjalankan
1. Letakkan project di `htdocs/Lab10Web` (XAMPP), aktifkan `mod_rewrite`, sesuaikan `RewriteBase` di `.htaccess`.
2. Jalankan `sql/praktikum11.sql` di phpMyAdmin (database project Praktikum 10).
3. Tambahkan 2 method dari `class/Database_tambahan.php` ke `class/Database.php`.
4. Buka `http://localhost/Lab10Web/auth/register`.

## Skema tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT PK AI | |
| nama | VARCHAR | |
| email | VARCHAR UNIQUE | |
| password_hash | VARCHAR(255) | hasil `password_hash()` |
| role | VARCHAR(20) default `user` | `user` / `admin` |

## Daftar route
| Route | Akses |
|---|---|
| artikel/index | publik |
| artikel/tambah, ubah, hapus | login |
| auth/register, auth/login | publik |
| auth/logout | publik |
| dashboard/index, profil/index | login |
| admin/kelola | login + role admin (403 jika bukan) |

## Akun uji
- user biasa: daftar lewat form registrasi
- admin: daftar lewat form, lalu `UPDATE users SET role='admin' WHERE email='admin@example.com';`
  (password tidak dicantumkan di repo)

## Kendala & solusi (isi dengan pengalaman sendiri)
1. *Headers already sent* → `session_start()` dipindah ke baris pertama `index.php`.
2. *Class Auth not found* → tambah `require_once __DIR__ . "/class/Auth.php"` di `index.php`.

## Jawaban Pertanyaan Pemahaman
1. **Autentikasi** = memastikan identitas (siapa kamu); **otorisasi** = menentukan hak akses (boleh apa).
2. Jika database bocor, password asli langsung terbaca; hash satu arah menyulitkan penyalahgunaan.
3. `password_hash()` membuat hash (dengan salt) saat registrasi; `password_verify()` mencocokkan password input dengan hash saat login.
4. `session_start()` memulai/melanjutkan session dan mengirim cookie session ID lewat header HTTP, sehingga harus sebelum output apa pun (kalau tidak: "headers already sent").
5. Mencegah *session fixation*: ID lama (yang mungkin diketahui penyerang) diganti ID baru setelah login.
6. Data identitas non-sensitif: id, nama, email, role. Bukan password/hash.
7. Menu atau JavaScript di sisi klien bisa dilewati; pengguna bisa mengetik URL langsung. Hanya pengecekan server yang andal.
8. Menyembunyikan menu hanya mengubah tampilan; membatasi route benar-benar menolak request di server.
9. Jika bebas memilih, siapa pun bisa mendaftar sebagai admin (privilege escalation). Role diatur server/admin.
10. Browser kirim email+password → server cari akun by email → `password_verify()` → `session_regenerate_id(true)` → isi `$_SESSION['user']` → redirect ke `dashboard/index` → router cek `Auth::requireLogin()` → dashboard tampil.
