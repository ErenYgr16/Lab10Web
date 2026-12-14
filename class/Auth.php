<?php
class Auth
{
 public static function check()
 {
 return isset($_SESSION["user"]);
 }

 public static function user()
 {
 return $_SESSION["user"] ?? null;
 }

 // Token CSRF per session, dipakai oleh endpoint API yang mengubah data
 public static function csrfToken()
 {
 if (empty($_SESSION["csrf_token"])) {
 $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
 }
 return $_SESSION["csrf_token"];
 }

 public static function verifyCsrf($token)
 {
 return is_string($token) && $token !== ""
 && isset($_SESSION["csrf_token"])
 && hash_equals($_SESSION["csrf_token"], $token);
 }

 public static function requireLogin()
 {
 if (!self::check()) {
 $_SESSION["flash"] = ["tipe" => "gagal", "pesan" => "Silakan login terlebih dahulu."];
 header("Location: /lab10_php_oop/auth/login");
 exit;
 }
 }

 public static function requireRole($role)
 {
 self::requireLogin();
 if (($_SESSION["user"]["role"] ?? "") !== $role) {
 http_response_code(403);
 exit("403 - Anda tidak memiliki hak akses.");
 }
 }
}
?>
