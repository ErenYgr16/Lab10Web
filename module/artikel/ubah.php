<?php
require_once __DIR__ . '/_form.php';

try {
 $db = new Database();
 $kategori = petaKategori($db);
 $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
 $artikel = $id ? $db->getArtikel($id) : null;
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 echo '<p>Koneksi database gagal.</p>';
 return;
}

if (!$artikel) {
 http_response_code(404);
 echo '<h2>Artikel tidak ditemukan</h2><a href="/lab10_php_oop/artikel/index">Kembali</a>';
 return;
}

$errors = [];
$input = [
 "judul" => $artikel["judul"],
 "kategori_id" => (string)$artikel["kategori_id"],
 "status" => $artikel["status"],
 "tag" => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
 "isi" => $artikel["isi"],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $input = ambilInputArtikel();
 $errors = validasiArtikel($input, $kategori);
 if (!$errors) {
 try {
 $ok = $db->updateArtikel($id, $input["judul"], (int)$input["kategori_id"],
 $input["status"], implode(",", $input["tag"]), $input["isi"]);
 if ($ok) {
 $_SESSION["flash"] = ["tipe" => "sukses", "pesan" => "Artikel berhasil diubah."];
 header("Location: /lab10_php_oop/artikel/index");
 exit;
 }
 $errors[] = "Artikel gagal diubah.";
 } catch (Throwable $ex) {
 error_log($ex->getMessage());
 $errors[] = "Terjadi kesalahan saat mengubah artikel.";
 }
 }
}
?>
<h2>Ubah Artikel</h2>
<?php tampilkanErrors($errors); ?>
<?php buatFormArtikel($kategori, "Perbarui Artikel", $input)->displayForm(); ?>
<p><a href="/lab10_php_oop/artikel/index">Batal</a></p>
