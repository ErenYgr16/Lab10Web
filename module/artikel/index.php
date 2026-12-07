<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a><?php endif; ?>
<?php
try {
 $db = new Database();
 $daftar = $db->getAllArtikel();
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal. Pastikan database sudah dibuat (database.sql).</p>';
 return;
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<table>
<?php $login = Auth::check(); ?>
<tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><?php if ($login): ?><th>Aksi</th><?php endif; ?></tr>
<?php if (!$daftar): ?>
<tr><td colspan="6">Belum ada artikel.</td></tr>
<?php endif; ?>
<?php foreach ($daftar as $a): ?>
<tr>
 <td><?= (int)$a["id"] ?></td>
 <td><?= h($a["judul"]) ?></td>
 <td><?= h($a["kategori"] ?? "-") ?></td>
 <td><?= h($a["status"]) ?></td>
 <td><?= h($a["tag"]) ?></td>
 <?php if ($login): ?><td>
 <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
 <form method="post" action="/lab10_php_oop/artikel/hapus" class="inline"
 onsubmit="return confirm('Hapus artikel ini?');">
 <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
 <button type="submit">Hapus</button>
 </form>
 </td><?php endif; ?>
</tr>
<?php endforeach; ?>
</table>
