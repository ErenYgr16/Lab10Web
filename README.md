# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular
## 1. Langkah Praktikum

### 2 Class dan Object (`mobil.php`)
Membuat class `Mobil` dengan property private (`warna`, `merk`, `harga`), constructor, `gantiWarna()`, dan `tampilkanInfo()`. Dua object (`$mobilA`, `$mobilB`) dibuat untuk membuktikan object bersifat independen.

![Class Mobil](screenshots/01-class-mobil.png)

**Latihan 1** (`mahasiswa.php`): class `Mahasiswa` dengan property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`; tiga object dibuat dan hanya satu yang diubah.

![Latihan 1 Mahasiswa](screenshots/02-latihan1-mahasiswa.png)

### 3 Class Form (`class/Form.php`)
Class `Form` menyimpan daftar field dan menampilkan form lewat `displayForm()`. Tipe field: text, textarea, select, radio, checkbox, password, dan date. Seluruh nilai di-escape dengan `htmlspecialchars`.

![Kode class Form](screenshots/03-class-form-kode.png)

### 4 Penggunaan Form (`form_input.php`)
![Penggunaan Form](screenshots/04-form-input.png)

**Latihan 2** (`form_latihan2.php`): menambahkan field tanggal lahir (`date`), atribut `required`, nilai default, serta halaman penerima POST yang menampilkan kembali data dengan escaping HTML (termasuk checkbox multi-nilai).

![Latihan 2 Form](screenshots/05-latihan2-form.png)

### 5 Class Database dan Koneksi
Class `Database` (MySQLi) memuat konfigurasi dari `config.php`, memakai prepared statement untuk operasi yang menerima input, dan melempar `RuntimeException` bila koneksi gagal.

![Koneksi database berhasil](screenshots/06-koneksi-database.png)

**Latihan 3** (`latihan3_database.php`): membaca, menambah, dan menghapus data `users` dengan pesan berhasil/gagal.

![Latihan 3 Database](screenshots/07-latihan3-database.png)

**Mengapa input tidak boleh langsung digabungkan ke string SQL?**
Input pengguna dapat berisi potongan perintah SQL. Jika digabungkan langsung ke query, potongan tersebut ikut dieksekusi (SQL injection). Pada prepared statement, struktur query dan nilai dikirim terpisah sehingga nilai selalu diperlakukan sebagai data.

### 6 Integrasi Form dan Database (`form_user.php`)
![Integrasi Form dan Database](screenshots/08-form-user.png)

### 7 Kerangka Aplikasi Modular
Struktur direktori:

![Struktur direktori](screenshots/09-struktur-direktori.png)

Template bersama (`header.php`, `sidebar.php`, `footer.php`):

![Template](screenshots/10-template.png)

### 8 Routing dan URL Rewrite
`index.php` membaca `PATH_INFO`, memecahnya menjadi modul dan halaman, lalu mencocokkannya dengan whitelist `$routes`. `.htaccess` meneruskan URL yang bukan file/direktori ke `index.php`.

![Kode router](screenshots/11-router-kode.png)

Pengujian routing:

| Pengujian | Hasil yang diharapkan | Screenshot |
|---|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel tampil | ![](screenshots/12-route-artikel-index.png) |
| `/lab10_php_oop/artikel/tambah` | Form tambah tampil | ![](screenshots/13-route-artikel-tambah.png) |
| `/lab10_php_oop/artikel/ubah?id=1` | Form ubah terisi data | ![](screenshots/14-route-artikel-ubah.png) |
| `/lab10_php_oop/admin/rahasia` | Pesan 404 | ![](screenshots/15-route-404.png) |

### 9 Tugas Integrasi Utama: CRUD
Seluruh operasi CRUD berjalan melalui class `Form` dan `Database`, template bersama, serta routing whitelist.

| Operasi | Screenshot |
|---|---|
| Create (tambah artikel) | ![](screenshots/16-crud-create.png) |
| Read (daftar artikel) | ![](screenshots/17-crud-read.png) |
| Update (ubah artikel) | ![](screenshots/18-crud-update.png) |
| Delete (hapus artikel) | ![](screenshots/19-crud-delete.png) |
| Validasi gagal (data input tetap) | ![](screenshots/20-crud-validasi.png) |
| Modul kategori | ![](screenshots/21-kategori.png) |

### 10 Latihan Pengayaan
- **A.** `produk.php`: class `Produk` (kode, nama, harga, stok) dengan visibility private dan method `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`.
- **B.** Form artikel (judul, kategori, status, tag, isi) dengan validasi server-side dan data input yang tetap tampil saat terjadi kesalahan.
- **C.** Method artikel pada `Database` (baca, insert, update, delete) dengan prepared statement; diuji dengan tanda kutip dan karakter khusus.
- **D.** Modul kategori (index, tambah, ubah) pada whitelist, menu kategori pada sidebar, dan route tidak valid menghasilkan 404.

## 11. Kendala dan Solusi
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
