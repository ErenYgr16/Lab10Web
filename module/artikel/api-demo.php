<?php
$apiUrl = "/lab10_php_oop/api/artikel.php";
$login = Auth::check() ? "1" : "0";

$kategori = [];
try {
 $db = new Database();
 foreach ($db->getAllKategori() as $k) {
 $kategori[$k["id"]] = $k["nama"];
 }
} catch (Throwable $ex) {
 error_log($ex->getMessage());
}
?>
<section id="api-demo"
 data-api-url="<?= htmlspecialchars($apiUrl, ENT_QUOTES, "UTF-8") ?>"
 data-csrf="<?= htmlspecialchars(Auth::csrfToken(), ENT_QUOTES, "UTF-8") ?>"
 data-login="<?= $login ?>">

<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
 Data akan dimuat...
</div>
<noscript><p>JavaScript diperlukan untuk memuat data dari API.</p></noscript>

<h3 id="judul-form">Tambah Artikel (tanpa reload)</h3>
<?php if ($login === "0"): ?>
<p><em>Anda belum login. Pengiriman akan ditolak server dengan status 401.
<a href="/lab10_php_oop/auth/login">Login</a></em></p>
<?php endif; ?>
<form id="form-artikel">
 <label for="judul">Judul</label><br>
 <input type="text" id="judul" maxlength="200" required><br>
 <label for="isi">Isi</label><br>
 <textarea id="isi" rows="4" required></textarea><br>
 <label for="kategori">Kategori</label><br>
 <select id="kategori">
 <option value="">- Tanpa kategori -</option>
 <?php foreach ($kategori as $kid => $knama): ?>
 <option value="<?= (int)$kid ?>"><?= htmlspecialchars($knama, ENT_QUOTES, "UTF-8") ?></option>
 <?php endforeach; ?>
 </select><br>
 <label for="status">Status</label><br>
 <select id="status">
 <option value="draft">Draft</option>
 <option value="publish">Publish</option>
 </select><br><br>
 <button type="submit" id="tombol-simpan">Simpan Artikel</button>
 <button type="button" id="batal-ubah" hidden>Batal ubah</button>
</form>
<p id="pesan-api" aria-live="polite"></p>
</section>
<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
