<?php
if (Auth::check()) {
 header("Location: /lab10_php_oop/dashboard/index");
 exit;
}

$pesan = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $nama = trim($_POST["nama"] ?? "");
 $email = trim($_POST["email"] ?? "");
 $password = $_POST["password"] ?? "";
 $konfirmasi = $_POST["konfirmasi"] ?? "";

 if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $pesan = "Nama dan email yang valid wajib diisi.";
 } elseif (strlen($password) < 8) {
 $pesan = "Password minimal 8 karakter.";
 } elseif ($password !== $konfirmasi) {
 $pesan = "Konfirmasi password tidak sama.";
 } else {
 try {
 $db = new Database();
 if ($db->findUserByEmail($email)) {
 $pesan = "Email sudah terdaftar.";
 } else {
 $hash = password_hash($password, PASSWORD_DEFAULT);
 $pesan = $db->registerUser($nama, $email, $hash)
 ? "Registrasi berhasil. Silakan login."
 : "Registrasi gagal.";
 if ($pesan === "Registrasi berhasil. Silakan login.") {
 $nama = "";
 $email = "";
 }
 }
 } catch (mysqli_sql_exception $e) {
 error_log($e->getMessage());
 // 1062 = duplicate entry (email unik)
 $pesan = ($e->getCode() === 1062)
 ? "Email sudah terdaftar."
 : "Terjadi kesalahan pada proses registrasi.";
 } catch (Throwable $e) {
 error_log($e->getMessage());
 $pesan = "Terjadi kesalahan pada proses registrasi.";
 }
 }
}
?>
<h2>Registrasi Pengguna</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post">
 <label>Nama</label><br>
 <input type="text" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required><br>
 <label>Email</label><br>
 <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required><br>
 <label>Password</label><br>
 <input type="password" name="password" minlength="8" required><br>
 <label>Konfirmasi Password</label><br>
 <input type="password" name="konfirmasi" minlength="8" required><br><br>
 <button type="submit">Daftar</button>
</form>
<p><a href="/lab10_php_oop/auth/login">Sudah punya akun? Login</a></p>
