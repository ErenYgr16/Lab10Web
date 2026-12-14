# Lab10Web - Praktikum 10, 11, dan 12: PHP OOP, Autentikasi, dan Integrasi API

## 1. Deskripsi Project
Project ini merupakan hasil Praktikum 10 yang membahas PHP OOP: class, object, class library (`Form` dan `Database`), serta kerangka aplikasi modular dengan front controller, routing whitelist, template bersama, dan URL rewrite melalui `.htaccess`. Aplikasi CRUD yang dibuat adalah **Artikel** dan **Kategori**.

## 2. Tujuan Praktikum
1. Memahami konsep class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new`.
3. Membuat class library Form dan Database.
4. Menghasilkan field text, password, textarea, select, radio, dan checkbox melalui class Form.
5. Mengelola koneksi dan operasi database melalui class Database.
6. Menyusun aplikasi dengan direktori class, module, template, dan konfigurasi.
7. Menerapkan front controller, routing, halaman 404, dan URL rewrite.

## 3. Kebutuhan Perangkat
| Perangkat | Keterangan |
|---|---|
| PHP | 8.x (ekstensi `mysqli` dan `mbstring` aktif) |
| Web server | Apache dengan `mod_rewrite` (XAMPP/Laragon) |
| Database | MySQL/MariaDB |
| Editor | Visual Studio Code |
| Browser | Chrome/Firefox/Edge |

## 4. Instalasi dan Konfigurasi Database
1. Salin folder `lab10_php_oop` ke docroot web server (mis. `C:\xampp\htdocs\`). **Nama folder harus `lab10_php_oop`** karena `RewriteBase` dan tautan menu memakai nama tersebut.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, pilih tab **Import**, lalu import `lab10_php_oop/database.sql`. Berkas ini membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`.
4. Sesuaikan `lab10_php_oop/config.php` bila kredensial berbeda:
   ```php
   $config = [
       "host" => "localhost",
       "username" => "root",
       "password" => "",
       "db_name" => "latihan_oop"
   ];
   ```
5. Pastikan `mod_rewrite` aktif dan `AllowOverride All` diizinkan pada konfigurasi Apache.
6. Buka `http://localhost/lab10_php_oop/`.

## 5. Struktur Folder
```
Lab10Web/
├── README.md
├── screenshots/                 # bukti screenshot praktikum
└── lab10_php_oop/
    ├── .htaccess                # aturan URL rewrite
    ├── config.php               # konfigurasi koneksi database
    ├── index.php                # front controller / router
    ├── database.sql             # skema database
    ├── class/
    │   ├── Form.php             # class library Form
    │   └── Database.php         # class library Database
    ├── module/
    │   ├── artikel/             # index, tambah, ubah, hapus (+ _form.php helper)
    │   └── kategori/            # index, tambah, ubah, hapus
    ├── template/                # header.php, sidebar.php, footer.php
    ├── assets/style.css
    └── file latihan:
        mobil.php, mahasiswa.php, produk.php,
        form_input.php, form_latihan2.php,
        tes_koneksi.php, latihan3_database.php, form_user.php
```

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama aplikasi dan pengelola routing |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang dapat digunakan kembali |
| `module/` | Halaman/fitur per modul |
| `template/` | Komponen layout bersama |
| `.htaccess` | Aturan URL rewrite pada Apache |

## 6. Daftar Route
| Route | File | Keterangan |
|---|---|---|
| `/artikel/index` | `module/artikel/index.php` | Daftar artikel (default) |
| `/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel |
| `/artikel/ubah?id=N` | `module/artikel/ubah.php` | Form ubah artikel |
| `/artikel/hapus` | `module/artikel/hapus.php` | Hapus artikel (hanya POST) |
| `/kategori/index` | `module/kategori/index.php` | Daftar kategori |
| `/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori |
| `/kategori/ubah?id=N` | `module/kategori/ubah.php` | Form ubah kategori |
| `/kategori/hapus` | `module/kategori/hapus.php` | Hapus kategori (hanya POST) |

Route yang tidak terdaftar pada whitelist menghasilkan **HTTP 404**.

## 7. Alur Kerja Aplikasi
```
Browser -> Apache + .htaccess -> index.php (router)
        -> memuat class library -> memilih route
        -> template/header.php -> module/... (memakai Form & Database)
        -> template/footer.php -> response HTML
```

## 8. Langkah Praktikum

### 8.1 Class dan Object (`mobil.php`)
Membuat class `Mobil` dengan property private (`warna`, `merk`, `harga`), constructor, `gantiWarna()`, dan `tampilkanInfo()`. Dua object (`$mobilA`, `$mobilB`) dibuat untuk membuktikan object bersifat independen.

![Class Mobil](screenshots/01-class-mobil.png)

**Latihan 1** (`mahasiswa.php`): class `Mahasiswa` dengan property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`; tiga object dibuat dan hanya satu yang diubah.

![Latihan 1 Mahasiswa](screenshots/02-latihan1-mahasiswa.png)

### 8.2 Class Form (`class/Form.php`)
Class `Form` menyimpan daftar field dan menampilkan form lewat `displayForm()`. Tipe field: text, textarea, select, radio, checkbox, password, dan date. Seluruh nilai di-escape dengan `htmlspecialchars`.

![Kode class Form](screenshots/03-class-form-kode.png)

### 8.3 Penggunaan Form (`form_input.php`)
![Penggunaan Form](screenshots/04-form-input.png)

**Latihan 2** (`form_latihan2.php`): menambahkan field tanggal lahir (`date`), atribut `required`, nilai default, serta halaman penerima POST yang menampilkan kembali data dengan escaping HTML (termasuk checkbox multi-nilai).

![Latihan 2 Form](screenshots/05-latihan2-form.png)

### 8.4 Class Database dan Koneksi
Class `Database` (MySQLi) memuat konfigurasi dari `config.php`, memakai prepared statement untuk operasi yang menerima input, dan melempar `RuntimeException` bila koneksi gagal.

![Koneksi database berhasil](screenshots/06-koneksi-database.png)

**Latihan 3** (`latihan3_database.php`): membaca, menambah, dan menghapus data `users` dengan pesan berhasil/gagal.

![Latihan 3 Database](screenshots/07-latihan3-database.png)

**Mengapa input tidak boleh langsung digabungkan ke string SQL?**
Input pengguna dapat berisi potongan perintah SQL. Jika digabungkan langsung ke query, potongan tersebut ikut dieksekusi (SQL injection). Pada prepared statement, struktur query dan nilai dikirim terpisah sehingga nilai selalu diperlakukan sebagai data.

### 8.5 Integrasi Form dan Database (`form_user.php`)
![Integrasi Form dan Database](screenshots/08-form-user.png)

### 8.6 Kerangka Aplikasi Modular
Struktur direktori:

![Struktur direktori](screenshots/09-struktur-direktori.png)

Template bersama (`header.php`, `sidebar.php`, `footer.php`):

![Template](screenshots/10-template.png)

### 8.7 Routing dan URL Rewrite
`index.php` membaca `PATH_INFO`, memecahnya menjadi modul dan halaman, lalu mencocokkannya dengan whitelist `$routes`. `.htaccess` meneruskan URL yang bukan file/direktori ke `index.php`.

![Kode router](screenshots/11-router-kode.png)

Pengujian routing:

| Pengujian | Hasil yang diharapkan | Screenshot |
|---|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel tampil | ![](screenshots/12-route-artikel-index.png) |
| `/lab10_php_oop/artikel/tambah` | Form tambah tampil | ![](screenshots/13-route-artikel-tambah.png) |
| `/lab10_php_oop/artikel/ubah?id=1` | Form ubah terisi data | ![](screenshots/14-route-artikel-ubah.png) |
| `/lab10_php_oop/admin/rahasia` | Pesan 404 | ![](screenshots/15-route-404.png) |

### 8.8 Tugas Integrasi Utama: CRUD
Seluruh operasi CRUD berjalan melalui class `Form` dan `Database`, template bersama, serta routing whitelist.

| Operasi | Screenshot |
|---|---|
| Create (tambah artikel) | ![](screenshots/16-crud-create.png) |
| Read (daftar artikel) | ![](screenshots/17-crud-read.png) |
| Update (ubah artikel) | ![](screenshots/18-crud-update.png) |
| Delete (hapus artikel) | ![](screenshots/19-crud-delete.png) |
| Validasi gagal (data input tetap) | ![](screenshots/20-crud-validasi.png) |
| Modul kategori | ![](screenshots/21-kategori.png) |

### 8.9 Latihan Pengayaan
- **A.** `produk.php`: class `Produk` (kode, nama, harga, stok) dengan visibility private dan method `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`.
- **B.** Form artikel (judul, kategori, status, tag, isi) dengan validasi server-side dan data input yang tetap tampil saat terjadi kesalahan.
- **C.** Method artikel pada `Database` (baca, insert, update, delete) dengan prepared statement; diuji dengan tanda kutip dan karakter khusus.
- **D.** Modul kategori (index, tambah, ubah) pada whitelist, menu kategori pada sidebar, dan route tidak valid menghasilkan 404.

## 9. Kendala dan Solusi
| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | (isi kendala yang Anda temui) | | |
| 2 | | | |

Contoh kendala yang umum:

| Gejala | Penyebab | Solusi |
|---|---|---|
| `Class not found` | File class belum dimuat/path salah | Periksa `require_once` dan gunakan `__DIR__` |
| 404 dari Apache pada URL `/artikel/index` | `mod_rewrite`/`AllowOverride`/`RewriteBase` belum sesuai | Aktifkan `mod_rewrite`, set `AllowOverride All`, sesuaikan `RewriteBase` |
| Koneksi database gagal | `config.php` salah atau MySQL mati | Periksa kredensial dan service MySQL |
| CSS tidak tampil | Path aset salah | Gunakan path absolut `/lab10_php_oop/assets/style.css` |

## 10. Kesimpulan
(Tuliskan kesimpulan singkat: manfaat OOP dan class library, peran front controller dan whitelist routing, serta pentingnya prepared statement.)


---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Praktikum 11 melanjutkan **project yang sama** dengan Praktikum 10 (folder `lab10_php_oop`). Seluruh CRUD, class `Form`, class `Database`, template, dan routing whitelist dipertahankan. Yang ditambahkan: registrasi, login, logout, session, halaman terproteksi, profil, dan pembatasan role.

Pengerjaan dilakukan pada branch terpisah:
```bash
git checkout -b praktikum-11
git add .
git commit -m "Praktikum 11: autentikasi dan manajemen sesi"
git push origin praktikum-11
```

## 11.1 Perubahan pada Project
| File | Status | Keterangan |
|---|---|---|
| `class/Auth.php` | Baru | `check()`, `user()`, `requireLogin()`, `requireRole()` |
| `class/Database.php` | Diperluas | `findUserByEmail()`, `registerUser()`, `getAllUsersWithRole()` |
| `index.php` | Diperbarui | `session_start()` paling awal, muat `Auth.php`, route auth, `$protectedRoutes`, `$adminRoutes` |
| `module/auth/register.php` | Baru | Registrasi dengan validasi dan `password_hash()` |
| `module/auth/login.php` | Baru | Login dengan `password_verify()` dan `session_regenerate_id(true)` |
| `module/auth/logout.php` | Baru | Menghapus data session dan cookie session |
| `module/dashboard/index.php` | Baru | Dashboard terproteksi |
| `module/profil/index.php` | Baru | Profil dari data session (latihan 4) |
| `module/admin/kelola.php` | Baru | Route khusus role admin (latihan 5) |
| `template/sidebar.php` | Diperbarui | Menu berbeda untuk pengguna login dan tamu |
| `module/artikel/index.php`, `module/kategori/index.php` | Diperbarui | Tombol tambah/ubah/hapus hanya tampil bila login |
| `database.sql`, `migrasi_praktikum11.sql` | Diperbarui/Baru | Skema `users` baru dan migrasi database lama |

Catatan: `insertUser()` dari Praktikum 10 tetap dipertahankan agar `form_user.php` dan `latihan3_database.php` masih berjalan. Karena `password_hash` kini wajib terisi, method tersebut menyimpan hash acak yang tidak dapat dipakai login. Akun yang bisa login dibuat melalui `registerUser()` (halaman Registrasi).

## 11.2 Konfigurasi Database dan Skema `users`
**Instalasi baru:** import `database.sql`.

**Database Praktikum 10 yang sudah ada:** jalankan `migrasi_praktikum11.sql` di phpMyAdmin (tab SQL). Berkas ini menambah kolom secara bertahap (`password_hash` nullable, isi/hapus akun lama, lalu `NOT NULL`). Akun lama tidak punya password sehingga dihapus atau didaftarkan ulang; password tidak pernah diisi dengan teks biasa.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | |
| `nama` | VARCHAR(100), NOT NULL | |
| `email` | VARCHAR(120), NOT NULL, **UNIQUE** | |
| `password_hash` | VARCHAR(255), NOT NULL | Hasil `password_hash()` |
| `role` | VARCHAR(20), NOT NULL, default `user` | `user` atau `admin` |

## 11.3 Daftar Route Tambahan
| Route | Akses | File |
|---|---|---|
| `/auth/register` | Publik (tamu) | `module/auth/register.php` |
| `/auth/login` | Publik (tamu) | `module/auth/login.php` |
| `/auth/logout` | Publik | `module/auth/logout.php` |
| `/dashboard/index` | **Login** | `module/dashboard/index.php` |
| `/profil/index` | **Login** | `module/profil/index.php` |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | **Login** | `module/artikel/*.php` |
| `/kategori/tambah`, `/kategori/ubah`, `/kategori/hapus` | **Login** | `module/kategori/*.php` |
| `/admin/kelola` | **Login + role admin** (403 bila bukan admin) | `module/admin/kelola.php` |
| `/artikel/index`, `/kategori/index` | Publik | |

Route lain tetap menghasilkan HTTP 404 (router memakai whitelist).

## 11.4 Akun Uji (tanpa password asli)
Password tidak ditulis di repository. Buat akun uji lewat halaman registrasi (`/lab10_php_oop/auth/register`) dengan password sendiri minimal 8 karakter.

| Email | Role | Cara membuat |
|---|---|---|
| `user@example.com` | user | Daftar lewat form Registrasi |
| `admin@example.com` | admin | Daftar lewat form, lalu jalankan SQL di bawah |

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```
Form registrasi publik tidak menyediakan pilihan role; `registerUser()` selalu mengisi `user`.

## 11.5 Langkah Menjalankan
1. Pastikan project Praktikum 10 berjalan (Apache, MySQL, `mod_rewrite`).
2. Import `database.sql` (baru) atau `migrasi_praktikum11.sql` (database lama).
3. Pastikan `config.php` sesuai dan folder bernama `lab10_php_oop`. Jika nama folder berbeda, ganti `/lab10_php_oop` pada `.htaccess` (`RewriteBase`), `class/Auth.php`, `module/auth/*.php`, dan `template/sidebar.php`.
4. Buka `http://localhost/lab10_php_oop/auth/register`.

## 11.6 Pengujian
| No | Skenario | Hasil yang diharapkan | Hasil uji | Screenshot |
|---|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | Sesuai | ![](screenshots/p11-02-registrasi-form.png) |
| 2 | Data kosong / email tidak valid | Ditolak: "Nama dan email yang valid wajib diisi." | Sesuai | ![](screenshots/p11-03-validasi-registrasi.png) |
| 3 | Password kurang dari 8 karakter | Ditolak: "Password minimal 8 karakter." | Sesuai | ![](screenshots/p11-03-validasi-registrasi.png) |
| 4 | Email sudah digunakan | "Email sudah terdaftar." | Sesuai | ![](screenshots/p11-04-email-duplikat.png) |
| 5 | Registrasi valid | Data tersimpan; password berupa hash | Sesuai | ![](screenshots/p11-05-registrasi-berhasil.png) ![](screenshots/p11-06-hash-password.png) |
| 6 | Login password salah | Ditolak dengan pesan umum | Sesuai | ![](screenshots/p11-07-login-gagal.png) |
| 7 | Login benar | Session dibuat, dashboard terbuka | Sesuai | ![](screenshots/p11-08-login-dashboard.png) |
| 8 | Dashboard tanpa login | Dialihkan ke halaman login | Sesuai | ![](screenshots/p11-09-akses-tanpa-login.png) |
| 9 | Refresh dashboard | Status login tetap aktif | Sesuai | ![](screenshots/p11-10-refresh-dashboard.png) |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak | Sesuai | ![](screenshots/p11-11-logout.png) |
| 11 | Route tak terdaftar | 404 | Sesuai | ![](screenshots/p11-12-route-404.png) |
| 12 | Role `user` membuka `/admin/kelola` | 403 | Sesuai | ![](screenshots/p11-13-role-403.png) |
| 13 | Role `admin` membuka `/admin/kelola` | Daftar pengguna tampil | Sesuai | ![](screenshots/p11-14-admin-kelola.png) |

Tambahan: struktur direktori ![](screenshots/p11-01-struktur-direktori.png), sidebar tamu ![](screenshots/p11-15-sidebar-tamu.png), sidebar login ![](screenshots/p11-16-sidebar-login.png), dan halaman profil ![](screenshots/p11-17-profil.png).

## 11.7 Catatan Keamanan yang Diterapkan
- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Seluruh query menerima input lewat prepared statement.
- `session_start()` dipanggil paling awal di `index.php`; cookie session memakai `HttpOnly` dan `SameSite=Lax`.
- `session_regenerate_id(true)` dipanggil setelah login berhasil.
- Pesan login gagal bersifat umum (tidak membocorkan email yang terdaftar).
- Password dan hash tidak disimpan di session.
- Pemeriksaan login dan role dilakukan di router (sisi server), bukan hanya dengan menyembunyikan menu.
- Seluruh data pengguna di-escape dengan `htmlspecialchars()`.
- Logout memakai link GET sesuai latihan dasar; aplikasi produksi sebaiknya memakai POST dengan token CSRF.

## 11.8 Kendala dan Solusi
(Contoh di bawah dapat diganti dengan kendala yang Anda alami.)

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `Headers already sent` saat redirect setelah login | `header("Location: ...")` dipanggil setelah template menghasilkan HTML | Pertahankan `ob_start()` dan `session_start()` di awal `index.php` |
| 2 | Form user Praktikum 10 gagal menyimpan setelah tabel diubah | Kolom `password_hash` NOT NULL tanpa nilai default | `insertUser()` menyimpan hash acak; akun yang bisa login dibuat via `registerUser()` |
| 3 | 404 pada `/Lab10Web/auth/login` | Nama folder berbeda dengan URL pada modul | Ganti `/Lab10Web` dengan `/lab10_php_oop` di seluruh redirect dan tautan |
| 4 | Akun lama tidak bisa login | Akun dari Praktikum 10 tidak memiliki password | Hapus akun lama atau daftarkan ulang lewat halaman Registrasi |


---

# Praktikum 12: Integrasi API dan Web Dinamis

Melanjutkan project yang sama (`lab10_php_oop`). CRUD (Praktikum 10) dan autentikasi (Praktikum 11) tetap dipertahankan. Ditambahkan REST API untuk resource **artikel**, halaman yang mengambil/mengirim data dengan **Fetch (AJAX)** tanpa reload, dan perlindungan endpoint tulis (login + CSRF). Laporan lengkap: [`LAPORAN_Praktikum12.md`](LAPORAN_Praktikum12.md).

```bash
git checkout -b praktikum-12
git add . && git commit -m "Praktikum 12: REST API, JSON, dan Fetch/AJAX"
git push origin praktikum-12
```

## 12.1 Perubahan pada Project
| File | Status | Keterangan |
|---|---|---|
| `api/artikel.php` | Baru | Endpoint REST (GET, POST, PUT, PATCH, DELETE) yang mengirim JSON murni |
| `assets/js/artikel-api.js` | Baru | Fetch: memuat daftar, kirim form, ubah, ubah status, hapus |
| `module/artikel/api-demo.php` | Baru | Halaman pemanggil API (route `artikel/api-demo`) |
| `class/Database.php` | Diperluas | `getAllArticles()`, `getArticle()`, `createArticle()`, `deleteArticle()` (properti `$conn` tetap protected) |
| `class/Auth.php` | Diperluas | `csrfToken()` dan `verifyCsrf()` |
| `index.php` | Diperbarui | Route `artikel/api-demo` ditambahkan ke whitelist |
| `module/auth/login.php` | Diperbarui | Token CSRF dibuat ulang setelah login |
| `template/sidebar.php`, `assets/style.css` | Diperbarui | Menu "Demo API" dan gaya tampilan |

## 12.2 Dokumentasi Endpoint
Base URL: `http://localhost/lab10_php_oop/api/artikel.php`. Semua respons berupa JSON (`Content-Type: application/json; charset=utf-8`).

| Method | URL | Akses | Sukses | Kemungkinan galat |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Publik | 200 daftar artikel | 500 |
| GET | `/api/artikel.php?id=N` | Publik | 200 satu artikel | 400 ID tidak valid, 404, 500 |
| POST | `/api/artikel.php` | Login + CSRF | 201 + header `Location` | 400, 401, 403, 500 |
| PUT | `/api/artikel.php?id=N` | Login + CSRF | 200 (ganti seluruh resource) | 400, 401, 403, 404, 500 |
| PATCH | `/api/artikel.php?id=N` | Login + CSRF | 200 (ubah sebagian) | 400, 401, 403, 404, 500 |
| DELETE | `/api/artikel.php?id=N` | Login + CSRF | 200 | 400, 401, 403, 404, 500 |
| lainnya | | | | 405 + header `Allow` |

**Request body (POST/PUT/PATCH)**, `Content-Type: application/json`:

| Field | Tipe | Wajib | Aturan |
|---|---|---|---|
| `judul` | string | POST/PUT | tidak kosong, maksimal 200 karakter |
| `isi` | string | POST/PUT | tidak kosong |
| `kategori_id` | integer atau null | Tidak | harus ada di tabel `kategori` |
| `status` | string | Tidak | `draft` (default) atau `publish` |
| `tag` | array string | Tidak | subset dari `PHP`, `OOP`, `MySQL`, `Web` |

Header untuk request tulis: `X-CSRF-Token: <token>` (diambil dari atribut `data-csrf` halaman `artikel/api-demo`) dan cookie session hasil login.

**Contoh GET** (200):
```json
{"success":true,"count":1,"data":[{"id":1,"judul":"Belajar API","isi":"Isi artikel pertama","kategori_id":1,"kategori":"Teknologi","status":"publish","tag":["PHP","Web"],"created_at":"2026-12-14 05:45:34"}]}
```
**Contoh POST** (201), body `{"judul":"Belajar API","isi":"Isi artikel pertama","kategori_id":1,"status":"publish","tag":["PHP","Web"]}`:
```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":1,"data":{"id":1,"judul":"Belajar API", "...":"..."}}
```
**Contoh galat**:
```json
{"success":false,"message":"Judul dan isi wajib diisi","errors":["Judul dan isi wajib diisi"]}   // 400
{"success":false,"message":"Silakan login terlebih dahulu"}                                        // 401
{"success":false,"message":"Token CSRF tidak valid"}                                               // 403
{"success":false,"message":"Artikel tidak ditemukan"}                                              // 404
{"success":false,"message":"Method tidak diizinkan"}                                               // 405
{"success":false,"message":"Terjadi kesalahan pada server"}                                        // 500
```

## 12.3 Autentikasi dan Keamanan API
- **Autentikasi:** method tulis memerlukan session login (Praktikum 11). Tanpa login endpoint membalas **401 JSON**, bukan redirect HTML.
- **CSRF:** request tulis wajib menyertakan header `X-CSRF-Token` yang cocok dengan token di session (`hash_equals`), selain cookie session `HttpOnly` dan `SameSite=Lax`. Token salah/hilang menghasilkan 403.
- **Validasi server:** tipe data, panjang, daftar nilai yang diizinkan, dan keberadaan kategori diperiksa di server.
- **Prepared statement** pada semua query; ID divalidasi dengan `FILTER_VALIDATE_INT`.
- **Error handling:** exception dicatat lewat `error_log()`, client hanya menerima pesan umum (500). `display_errors` dimatikan di endpoint agar JSON tidak rusak.
- **Output aman:** `JSON_HEX_TAG` pada `json_encode`; di frontend data ditampilkan dengan `textContent`, bukan `innerHTML`.
- Respons tidak memuat `password_hash` atau data sensitif.

## 12.4 Cara Menjalankan
1. Pastikan Praktikum 10 dan 11 berjalan (database `latihan_oop`, tabel `artikel`, `kategori`, `users`).
2. Buka `http://localhost/lab10_php_oop/api/artikel.php` untuk melihat JSON.
3. Buka `http://localhost/lab10_php_oop/artikel/api-demo` (menu **Demo API**). Login terlebih dahulu untuk menambah, mengubah, atau menghapus artikel.
4. Jika nama folder project berbeda, ubah `$apiUrl` di `module/artikel/api-demo.php` dan prefix `/lab10_php_oop` pada `.htaccess`, `Auth.php`, dan modul lain.

## 12.5 Pengujian


| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | GET endpoint artikel | 200 dan JSON daftar artikel | Sesuai |
| 2 | GET saat tabel kosong | `data` berupa array kosong | Sesuai |
| 3 | POST tanpa judul/isi | 400 dan pesan validasi | Sesuai |
| 4 | POST tanpa login | 401 JSON, bukan redirect | Sesuai |
| 5 | POST valid setelah login | 201 dan data tersimpan | Sesuai |
| 6 | Method tidak didukung | 405 | Sesuai |
| 7 | Database tidak tersedia | 500 dengan pesan umum | Sesuai |
| 8 | Fetch gagal jaringan | Pesan error tampil di halaman | Sesuai |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | Sesuai |
| + | CSRF hilang/salah | 403 | Sesuai |
| + | PUT, PATCH, DELETE, ID tidak valid/tidak ada | 200/400/404 | Sesuai |
| + | CRUD dan login Praktikum 10-11 | Tetap berjalan | Sesuai |


## 12.6 Kendala dan Debugging


| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `$db->conn` tidak dapat diakses dari endpoint | Properti `$conn` bersifat protected | Tambah method publik pada `Database` (`getAllArticles()`, `createArticle()`, dll) agar enkapsulasi tetap terjaga |
| 2 | POST tanpa login justru mengembalikan halaman HTML login | `Auth::requireLogin()` melakukan redirect | Endpoint memakai `Auth::check()` dan membalas JSON 401 |
| 3 | `Unexpected token '<' ... is not valid JSON` di Console | Respons berupa HTML (404/error PHP), prefix URL salah | Periksa URL di tab Network; nilai `$apiUrl` harus sesuai nama folder |
| 4 | 403 "Token CSRF tidak valid" | Token tidak dikirim atau dibuat sebelum login | Muat ulang halaman `api-demo` setelah login agar mendapat token baru |
