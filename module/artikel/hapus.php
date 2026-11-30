<?php
// Hapus hanya lewat POST (bukan GET).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
 http_response_code(405);
 echo '<h2>Metode tidak diizinkan</h2><a href="/lab10_php_oop/artikel/index">Kembali</a>';
 return;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
try {
 $db = new Database();
 $ok = $id && $db->deleteArtikel($id);
 $_SESSION["flash"] = $ok
 ? ["tipe" => "sukses", "pesan" => "Artikel berhasil dihapus."]
 : ["tipe" => "gagal", "pesan" => "Artikel gagal dihapus."];
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Terjadi kesalahan saat menghapus."];
}
header("Location: /lab10_php_oop/artikel/index");
exit;
