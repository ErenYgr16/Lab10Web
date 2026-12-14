<?php
// session_start() harus paling awal, sebelum template menghasilkan output.
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
ob_start(); // agar redirect (header Location) tetap bisa dipakai setelah template dimuat

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
 "artikel/index" => __DIR__ . "/module/artikel/index.php",
 "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
 "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
 "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
 "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
 "kategori/index" => __DIR__ . "/module/kategori/index.php",
 "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
 "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",
 "kategori/hapus" => __DIR__ . "/module/kategori/hapus.php",
 "auth/register" => __DIR__ . "/module/auth/register.php",
 "auth/login" => __DIR__ . "/module/auth/login.php",
 "auth/logout" => __DIR__ . "/module/auth/logout.php",
 "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
 "profil/index" => __DIR__ . "/module/profil/index.php",
 "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

// Route yang mengubah data atau menampilkan data pribadi wajib login.
$protectedRoutes = [
 "dashboard/index",
 "profil/index",
 "artikel/tambah",
 "artikel/ubah",
 "artikel/hapus",
 "kategori/tambah",
 "kategori/ubah",
 "kategori/hapus",
 "admin/kelola"
];

// Route yang hanya boleh dibuka role tertentu.
$adminRoutes = ["admin/kelola"];

if (in_array($routeKey, $protectedRoutes, true)) {
 Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
 Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
 require $routes[$routeKey];
} else {
 http_response_code(404);
 echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
?>
