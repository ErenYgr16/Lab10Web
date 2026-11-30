<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
 http_response_code(405);
 echo '<h2>Metode tidak diizinkan</h2><a href="/lab10_php_oop/kategori/index">Kembali</a>';
 return;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
try {
 $db = new Database();
 $ok = $id && $db->deleteKategori($id);
 $_SESSION["flash"] = $ok
 ? ["tipe" => "sukses", "pesan" => "Kategori berhasil dihapus."]
 : ["tipe" => "gagal", "pesan" => "Kategori gagal dihapus."];
} catch (Throwable $ex) {
 error_log($ex->getMessage());
 $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Terjadi kesalahan saat menghapus."];
}
header("Location: /lab10_php_oop/kategori/index");
exit;
