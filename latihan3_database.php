<?php
require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$pesan = "";
try {
 $db = new Database();

 if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $aksi = $_POST["aksi"] ?? "";
 if ($aksi === "insert") {
 $nama = trim($_POST["nama"] ?? "");
 $email = trim($_POST["email"] ?? "");
 if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $pesan = "Gagal: nama wajib diisi dan email harus valid.";
 } else {
 try {
 $pesan = $db->insertUser($nama, $email)
 ? "Berhasil: data user ditambahkan." : "Gagal: data tidak tersimpan.";
 } catch (mysqli_sql_exception $ex) {
 error_log($ex->getMessage());
 $pesan = ($ex->getCode() === 1062)
 ? "Gagal: email sudah terdaftar."
 : "Gagal: struktur tabel users tidak sesuai (periksa database.sql).";
 }
 }
 } elseif ($aksi === "delete") {
 $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
 $pesan = ($id && $db->deleteUser($id))
 ? "Berhasil: data user dihapus." : "Gagal: data tidak dapat dihapus.";
 }
 }

 $users = $db->getAllUsers();
} catch (Throwable $e) {
 error_log($e->getMessage());
 $pesan = "Terjadi kesalahan: pastikan database dan tabel users sudah dibuat (lihat database.sql).";
 $users = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Database</title></head>
<body>
<h2>Latihan 3 - Class Database</h2>
<?php if ($pesan): ?><p><strong><?= e($pesan) ?></strong></p><?php endif; ?>

<h3>Tambah User</h3>
<form method="post">
 <input type="hidden" name="aksi" value="insert">
 Nama: <input type="text" name="nama" required>
 Email: <input type="text" name="email" required>
 <button type="submit">Simpan</button>
</form>
<p><em>Coba nama <code>O'Brien</code> atau <code>x'); DROP TABLE users;--</code>: tersimpan sebagai teks biasa karena memakai prepared statement.</em></p>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
 <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
 <?php foreach ($users as $u): ?>
 <tr>
 <td><?= (int)$u["id"] ?></td>
 <td><?= e($u["nama"]) ?></td>
 <td><?= e($u["email"]) ?></td>
 <td>
 <form method="post" style="display:inline" onsubmit="return confirm('Hapus?');">
 <input type="hidden" name="aksi" value="delete">
 <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
 <button type="submit">Hapus</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
</table>

<h3>Mengapa input tidak boleh langsung digabungkan ke string SQL?</h3>
<p>Input pengguna dapat berisi potongan perintah SQL. Jika digabungkan langsung ke query, potongan itu ikut dieksekusi sebagai perintah (SQL injection). Pada prepared statement, struktur query dikirim terpisah dari nilai (placeholder <code>?</code>), sehingga nilai selalu diperlakukan sebagai data.</p>
</body>
</html>
