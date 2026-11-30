<?php
class Database
{
 protected $conn;

 public function __construct()
 {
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

 public function insertUser($nama, $email)
 {
 $stmt = $this->conn->prepare(
 "INSERT INTO users (nama, email) VALUES (?, ?)"
 );
 $stmt->bind_param("ss", $nama, $email);
 return $stmt->execute();
 }

 public function deleteUser($id)
 {
 $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
 $stmt->bind_param("i", $id);
 return $stmt->execute();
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
