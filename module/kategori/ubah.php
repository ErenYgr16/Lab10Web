<?php
try {
 $db = new Database();
 $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
 $kategori = $id ? $db->getKategori($id) : null;
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal.</p>';
 return;
}

if (!$kategori) {
 http_response_code(404);
 echo '<h2>Kategori tidak ditemukan</h2><a href="/lab10_php_oop/kategori/index">Kembali</a>';
 return;
}

$errors = [];
$nama = $kategori["nama"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $nama = trim((string)($_POST["nama"] ?? ""));
 if ($nama === "") {
 $errors[] = "Nama kategori wajib diisi.";
 } elseif (mb_strlen($nama) > 100) {
 $errors[] = "Nama kategori maksimal 100 karakter.";
 } else {
 try {
 if ($db->updateKategori($id, $nama)) {
 $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Kategori berhasil diubah."];
 header("Location: /lab10_php_oop/kategori/index");
 exit;
 }
 $errors[] = "Kategori gagal diubah.";
 } catch (Throwable $ex) {
 error_log($ex->getMessage());
 $errors[] = "Kategori gagal diubah (mungkin nama sudah ada).";
 }
 }
}

$form = new Form("", "Perbarui Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues(["nama" => $nama]);
?>
<h2>Ubah Kategori</h2>
<?php if ($errors): ?>
<div class="alert gagal"><?php foreach ($errors as $er) echo htmlspecialchars($er, ENT_QUOTES, "UTF-8") . "<br>"; ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="/lab10_php_oop/kategori/index">Batal</a></p>
