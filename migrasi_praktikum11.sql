-- Migrasi untuk database latihan_oop dari Praktikum 10 yang SUDAH ada.
-- Jalankan di phpMyAdmin (tab SQL) pada database latihan_oop.
USE latihan_oop;

-- 1. Tambahkan kolom. password_hash dibuat nullable dahulu agar tidak gagal
--    jika tabel sudah berisi baris.
ALTER TABLE users
 ADD COLUMN password_hash VARCHAR(255) NULL,
 ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. Akun lama dari Praktikum 10 tidak memiliki password sehingga tidak dapat
--    login. Hapus akun uji lama (atau daftarkan ulang lewat halaman Registrasi).
--    Jangan mengisi password_hash dengan password teks biasa.
DELETE FROM users WHERE password_hash IS NULL;

-- 3. Setelah tidak ada baris tanpa hash, ubah menjadi NOT NULL.
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4. Pastikan email unik (abaikan error jika indeks sudah ada).
-- ALTER TABLE users ADD UNIQUE (email);

-- Menjadikan sebuah akun sebagai admin (akun sudah mendaftar lewat form):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
