-- Praktikum 11: tabel users (jalankan pada DB project Praktikum 10)
-- Jika tabel users belum berisi data:
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user',
  ADD UNIQUE KEY uq_users_email (email);

-- Jika tabel sudah berisi data, pakai migrasi bertahap:
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL,
--   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- (isi hash akun lama via script PHP password_hash, lalu:)
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Pengayaan role: jadikan akun uji sebagai admin (setelah registrasi lewat form)
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
