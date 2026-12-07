<h2>Daftar Kategori</h2>
<?php if (Auth::check()): ?><a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a><?php endif; ?>
<?php
try {
 $db = new Database();
 $daftar = $db->getAllKategori();
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal.</p>';
 return;
}
?>
<table>
<?php $login = Auth::check(); ?>
<tr><th>ID</th><th>Nama</th><?php if ($login): ?><th>Aksi</th><?php endif; ?></tr>
<?php if (!$daftar): ?>
<tr><td colspan="3">Belum ada kategori.</td></tr>
<?php endif; ?>
<?php foreach ($daftar as $k): ?>
<tr>
 <td><?= (int)$k["id"] ?></td>
 <td><?= htmlspecialchars($k["nama"], ENT_QUOTES, "UTF-8") ?></td>
 <?php if ($login): ?><td>
 <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$k["id"] ?>">Ubah</a>
 <form method="post" action="/lab10_php_oop/kategori/hapus" class="inline"
 onsubmit="return confirm('Hapus kategori ini?');">
 <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
 <button type="submit">Hapus</button>
 </form>
 </td><?php endif; ?>
</tr>
<?php endforeach; ?>
</table>
