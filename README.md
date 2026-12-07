# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular
<<<<<<< HEAD

Nama : (isi nama)
NIM  : (isi NIM)
Kelas: (isi kelas)
Mata Kuliah: Pemrograman Web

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
=======
## 1. Langkah Praktikum

### 2 Class dan Object (`mobil.php`)
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
Membuat class `Mobil` dengan property private (`warna`, `merk`, `harga`), constructor, `gantiWarna()`, dan `tampilkanInfo()`. Dua object (`$mobilA`, `$mobilB`) dibuat untuk membuktikan object bersifat independen.

![Class Mobil](screenshots/01-class-mobil.png)

**Latihan 1** (`mahasiswa.php`): class `Mahasiswa` dengan property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`; tiga object dibuat dan hanya satu yang diubah.

![Latihan 1 Mahasiswa](screenshots/02-latihan1-mahasiswa.png)

<<<<<<< HEAD
### 8.2 Class Form (`class/Form.php`)
=======
### 3 Class Form (`class/Form.php`)
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
Class `Form` menyimpan daftar field dan menampilkan form lewat `displayForm()`. Tipe field: text, textarea, select, radio, checkbox, password, dan date. Seluruh nilai di-escape dengan `htmlspecialchars`.

![Kode class Form](screenshots/03-class-form-kode.png)

<<<<<<< HEAD
### 8.3 Penggunaan Form (`form_input.php`)
=======
### 4 Penggunaan Form (`form_input.php`)
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
![Penggunaan Form](screenshots/04-form-input.png)

**Latihan 2** (`form_latihan2.php`): menambahkan field tanggal lahir (`date`), atribut `required`, nilai default, serta halaman penerima POST yang menampilkan kembali data dengan escaping HTML (termasuk checkbox multi-nilai).

![Latihan 2 Form](screenshots/05-latihan2-form.png)

<<<<<<< HEAD
### 8.4 Class Database dan Koneksi
=======
### 5 Class Database dan Koneksi
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
Class `Database` (MySQLi) memuat konfigurasi dari `config.php`, memakai prepared statement untuk operasi yang menerima input, dan melempar `RuntimeException` bila koneksi gagal.

![Koneksi database berhasil](screenshots/06-koneksi-database.png)

**Latihan 3** (`latihan3_database.php`): membaca, menambah, dan menghapus data `users` dengan pesan berhasil/gagal.

![Latihan 3 Database](screenshots/07-latihan3-database.png)

**Mengapa input tidak boleh langsung digabungkan ke string SQL?**
Input pengguna dapat berisi potongan perintah SQL. Jika digabungkan langsung ke query, potongan tersebut ikut dieksekusi (SQL injection). Pada prepared statement, struktur query dan nilai dikirim terpisah sehingga nilai selalu diperlakukan sebagai data.

<<<<<<< HEAD
### 8.5 Integrasi Form dan Database (`form_user.php`)
![Integrasi Form dan Database](screenshots/08-form-user.png)

### 8.6 Kerangka Aplikasi Modular
=======
### 6 Integrasi Form dan Database (`form_user.php`)
![Integrasi Form dan Database](screenshots/08-form-user.png)

### 7 Kerangka Aplikasi Modular
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
Struktur direktori:

![Struktur direktori](screenshots/09-struktur-direktori.png)

Template bersama (`header.php`, `sidebar.php`, `footer.php`):

![Template](screenshots/10-template.png)

<<<<<<< HEAD
### 8.7 Routing dan URL Rewrite
=======
### 8 Routing dan URL Rewrite
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
`index.php` membaca `PATH_INFO`, memecahnya menjadi modul dan halaman, lalu mencocokkannya dengan whitelist `$routes`. `.htaccess` meneruskan URL yang bukan file/direktori ke `index.php`.

![Kode router](screenshots/11-router-kode.png)

<<<<<<< HEAD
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
=======
### 9 Tugas Integrasi Utama: CRUD
Seluruh operasi CRUD berjalan melalui class `Form` dan `Database`, template bersama, serta routing whitelist.

### 10 Latihan Pengayaan
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
- **A.** `produk.php`: class `Produk` (kode, nama, harga, stok) dengan visibility private dan method `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`.
- **B.** Form artikel (judul, kategori, status, tag, isi) dengan validasi server-side dan data input yang tetap tampil saat terjadi kesalahan.
- **C.** Method artikel pada `Database` (baca, insert, update, delete) dengan prepared statement; diuji dengan tanda kutip dan karakter khusus.
- **D.** Modul kategori (index, tambah, ubah) pada whitelist, menu kategori pada sidebar, dan route tidak valid menghasilkan 404.
<<<<<<< HEAD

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
=======
>>>>>>> 6f7daf6c6a0af9f4d61195bc64058e98e116e554
