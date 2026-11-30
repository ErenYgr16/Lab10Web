<?php
$errors = [];
$nama = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $nama = trim((string)($_POST["nama"] ?? ""));
 if ($nama === "") {
 $errors[] = "Nama kategori wajib diisi.";
 } elseif (mb_strlen($nama) > 100) {
 $errors[] = "Nama kategori maksimal 100 karakter.";
 } else {
 try {
 $db = new Database();
 if ($db->insertKategori($nama)) {
 $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Kategori berhasil ditambahkan."];
 header("Location: /lab10_php_oop/kategori/index");
 exit;
 }
 $errors[] = "Kategori gagal disimpan.";
 } catch (Throwable $ex) {
 error_log($ex->getMessage());
 $errors[] = "Kategori gagal disimpan (mungkin nama sudah ada).";
 }
 }
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues(["nama" => $nama]);
?>
<h2>Tambah Kategori</h2>
<?php if ($errors): ?>
<div class="alert gagal"><?php foreach ($errors as $er) echo htmlspecialchars($er, ENT_QUOTES, "UTF-8") . "<br>"; ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
