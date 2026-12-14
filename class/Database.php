<?php
class Database
{
 protected $conn;

 public function __construct()
 {
 // Error MySQLi dilempar sebagai exception (berlaku di semua versi PHP)
 mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 require __DIR__ . '/../config.php';
 $this->conn = new mysqli(
 $config["host"], $config["username"],
 $config["password"], $config["db_name"]
 );
 if ($this->conn->connect_error) {
 error_log($this->conn->connect_error);
 throw new RuntimeException("Koneksi database gagal.");
 }
 $this->conn->set_charset("utf8mb4");
 }

 public function query($sql)
 {
 return $this->conn->query($sql);
 }

 public function getAllUsers()
 {
 $result = $this->conn->query("SELECT id, nama, email FROM users");
 return $result->fetch_all(MYSQLI_ASSOC);
 }

 // Dipakai latihan Praktikum 10 (tanpa password). Sejak Praktikum 11 kolom
 // password_hash wajib terisi, sehingga akun dibuat dengan hash acak yang
 // tidak dapat dipakai login. Untuk akun yang dapat login gunakan registerUser().
 public function insertUser($nama, $email)
 {
 $hashAcak = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
 $role = "user";
 $stmt = $this->conn->prepare(
 "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
 );
 $stmt->bind_param("ssss", $nama, $email, $hashAcak, $role);
 return $stmt->execute();
 }

 public function deleteUser($id)
 {
 $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
 $stmt->bind_param("i", $id);
 return $stmt->execute();
 }

 // ---------- Autentikasi (Praktikum 11) ----------
 public function findUserByEmail($email)
 {
 $stmt = $this->conn->prepare(
 "SELECT id, nama, email, password_hash, role
 FROM users WHERE email = ? LIMIT 1"
 );
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result = $stmt->get_result();
 return $result->fetch_assoc() ?: null;
 }

 public function registerUser($nama, $email, $passwordHash)
 {
 $role = "user";
 $stmt = $this->conn->prepare(
 "INSERT INTO users (nama, email, password_hash, role)
 VALUES (?, ?, ?, ?)"
 );
 $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
 return $stmt->execute();
 }

 // Daftar pengguna beserta role (tanpa password_hash) untuk halaman admin
 public function getAllUsersWithRole()
 {
 $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
 return $result->fetch_all(MYSQLI_ASSOC);
 }

 // ---------- API (Praktikum 12) ----------
 // $conn bersifat protected, sehingga endpoint memakai method publik berikut.
 public function getAllArticles()
 {
 $result = $this->conn->query(
 "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
 a.status, a.tag, a.created_at
 FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
 ORDER BY a.id DESC"
 );
 return $result->fetch_all(MYSQLI_ASSOC);
 }

 public function getArticle($id)
 {
 $stmt = $this->conn->prepare(
 "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
 a.status, a.tag, a.created_at
 FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
 WHERE a.id = ?"
 );
 $stmt->bind_param("i", $id);
 $stmt->execute();
 return $stmt->get_result()->fetch_assoc() ?: null;
 }

 // Mengembalikan ID baris baru (insert_id)
 public function createArticle($judul, $isi, $kategoriId, $status, $tag)
 {
 $stmt = $this->conn->prepare(
 "INSERT INTO artikel (judul, isi, kategori_id, status, tag) VALUES (?, ?, ?, ?, ?)"
 );
 $stmt->bind_param("ssiss", $judul, $isi, $kategoriId, $status, $tag);
 $stmt->execute();
 return $stmt->insert_id;
 }

 // Mengembalikan jumlah baris yang terhapus (affected_rows)
 public function deleteArticle($id)
 {
 $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 return $stmt->affected_rows;
 }

 // ---------- Kategori (Pengayaan D) ----------
 public function getAllKategori()
 {
 $result = $this->conn->query("SELECT id, nama FROM kategori ORDER BY nama");
 return $result->fetch_all(MYSQLI_ASSOC);
 }

 public function getKategori($id)
 {
 $stmt = $this->conn->prepare("SELECT id, nama FROM kategori WHERE id = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 return $stmt->get_result()->fetch_assoc();
 }

 public function insertKategori($nama)
 {
 $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
 $stmt->bind_param("s", $nama);
 return $stmt->execute();
 }

 public function updateKategori($id, $nama)
 {
 $stmt = $this->conn->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
 $stmt->bind_param("si", $nama, $id);
 return $stmt->execute();
 }

 public function deleteKategori($id)
 {
 $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
 $stmt->bind_param("i", $id);
 return $stmt->execute();
 }

 // ---------- Artikel (Tugas Integrasi & Pengayaan C) ----------
 public function getAllArtikel()
 {
 $result = $this->conn->query(
 "SELECT a.id, a.judul, a.status, a.tag, a.isi, k.nama AS kategori
 FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
 ORDER BY a.id DESC"
 );
 return $result->fetch_all(MYSQLI_ASSOC);
 }

 public function getArtikel($id)
 {
 $stmt = $this->conn->prepare(
 "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?"
 );
 $stmt->bind_param("i", $id);
 $stmt->execute();
 return $stmt->get_result()->fetch_assoc();
 }

 public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
 {
 $stmt = $this->conn->prepare(
 "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
 );
 $stmt->bind_param("sisss", $judul, $kategoriId, $status, $tag, $isi);
 return $stmt->execute();
 }

 public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
 {
 $stmt = $this->conn->prepare(
 "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?"
 );
 $stmt->bind_param("sisssi", $judul, $kategoriId, $status, $tag, $isi, $id);
 return $stmt->execute();
 }

 public function deleteArtikel($id)
 {
 $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
 $stmt->bind_param("i", $id);
 return $stmt->execute();
 }

 public function close()
 {
 $this->conn->close();
 }
}
?>
