<?php
require_once __DIR__ . '/_form.php';

try {
 $db = new Database();
 $kategori = petaKategori($db);
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal.</p>';
 return;
}

$errors = [];
$input = ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => [], "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $input = ambilInputArtikel();
 $errors = validasiArtikel($input, $kategori);
 if (!$errors) {
 try {
 $ok = $db->insertArtikel($input["judul"], (int)$input["kategori_id"],
 $input["status"], implode(",", $input["tag"]), $input["isi"]);
 if ($ok) {
 $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Artikel berhasil ditambahkan."];
 header("Location: /lab10_php_oop/artikel/index");
 exit;
 }
 $errors[] = "Artikel gagal disimpan.";
 } catch (Throwable $ex) {
 error_log($ex->getMessage());
 $errors[] = "Terjadi kesalahan saat menyimpan artikel.";
 }
 }
}
?>
<h2>Tambah Artikel</h2>
<?php tampilkanErrors($errors); ?>
<?php buatFormArtikel($kategori, "Simpan Artikel", $input)->displayForm(); ?>
