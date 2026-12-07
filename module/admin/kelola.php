<?php
// Pemeriksaan role juga dilakukan di router; dipanggil lagi di sini sebagai lapisan kedua.
Auth::requireRole("admin");

try {
 $db = new Database();
 $daftar = $db->getAllUsersWithRole();
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal.</p>';
 return;
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<table>
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
<?php foreach ($daftar as $u): ?>
<tr>
 <td><?= (int)$u["id"] ?></td>
 <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
 <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
 <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
</tr>
<?php endforeach; ?>
</table>
<p><em>Role diatur lewat phpMyAdmin, bukan lewat form registrasi.</em></p>
