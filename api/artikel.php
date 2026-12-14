<?php
// REST API resource "artikel" (Praktikum 12).
//   GET    api/artikel.php            -> daftar artikel
//   GET    api/artikel.php?id=5       -> satu artikel
//   POST   api/artikel.php            -> buat artikel       (login + CSRF)
//   PUT    api/artikel.php?id=5       -> ganti artikel      (login + CSRF)
//   PATCH  api/artikel.php?id=5       -> ubah sebagian      (login + CSRF)
//   DELETE api/artikel.php?id=5       -> hapus artikel      (login + CSRF)
ini_set('display_errors', '0'); // error PHP tidak boleh merusak JSON / bocor ke client

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const API_ALLOWED_METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
const API_STATUS = ['draft', 'publish'];
const API_TAG = ['PHP', 'OOP', 'MySQL', 'Web'];

function jsonResponse($code, array $payload)
{
 $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
 if ($json === false) {
 $code = 500;
 $json = '{"success":false,"message":"Terjadi kesalahan pada server"}';
 }
 http_response_code($code);
 echo $json;
 exit;
}

function fail($code, $message, array $errors = [])
{
 $payload = ['success' => false, 'message' => $message];
 if ($errors) {
 $payload['errors'] = $errors;
 }
 jsonResponse($code, $payload);
}

function formatArticle(array $row)
{
 return [
 'id' => (int) $row['id'],
 'judul' => $row['judul'],
 'isi' => $row['isi'],
 'kategori_id' => $row['kategori_id'] === null ? null : (int) $row['kategori_id'],
 'kategori' => $row['kategori'],
 'status' => $row['status'],
 'tag' => $row['tag'] === '' ? [] : explode(',', $row['tag']),
 'created_at' => $row['created_at'],
 ];
}

function requireId()
{
 $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
 if ($id === false || $id < 1) {
 fail(400, 'ID tidak valid');
 }
 return $id;
}

function readJsonBody()
{
 $input = json_decode(file_get_contents('php://input'), true);
 if (!is_array($input)) {
 fail(400, 'Body request harus berupa JSON yang valid');
 }
 return $input;
}

// Menggabungkan input ke data dasar, lalu memvalidasi. Mengembalikan [data, daftar error].
function buildArticleData(Database $db, array $input, array $base)
{
 $data = $base;
 $errors = [];

 foreach (['judul', 'isi'] as $field) {
 if (array_key_exists($field, $input)) {
 if (is_string($input[$field])) {
 $data[$field] = trim($input[$field]);
 } else {
 $errors[] = "Field $field harus berupa teks";
 }
 }
 }

 if (array_key_exists('kategori_id', $input)) {
 $v = $input['kategori_id'];
 if ($v === null || $v === '') {
 $data['kategori_id'] = null;
 } else {
 $i = is_bool($v) ? false : filter_var($v, FILTER_VALIDATE_INT);
 if ($i === false || $i < 1) {
 $errors[] = 'kategori_id tidak valid';
 } else {
 $data['kategori_id'] = $i;
 }
 }
 }

 if (array_key_exists('status', $input)) {
 if (is_string($input['status']) && in_array($input['status'], API_STATUS, true)) {
 $data['status'] = $input['status'];
 } else {
 $errors[] = 'status harus draft atau publish';
 }
 }

 if (array_key_exists('tag', $input)) {
 $valid = is_array($input['tag']);
 if ($valid) {
 foreach ($input['tag'] as $t) {
 if (!is_string($t) || !in_array($t, API_TAG, true)) {
 $valid = false;
 break;
 }
 }
 }
 if ($valid) {
 $data['tag'] = array_values(array_unique($input['tag']));
 } else {
 $errors[] = 'tag harus berupa array dari: ' . implode(', ', API_TAG);
 }
 }

 $required = [];
 if ($data['judul'] === '' || $data['isi'] === '') {
 $required[] = 'Judul dan isi wajib diisi';
 }
 if (mb_strlen($data['judul']) > 200) {
 $errors[] = 'Judul maksimal 200 karakter';
 }
 if (strlen($data['isi']) > 60000) {
 $errors[] = 'Isi terlalu panjang';
 }
 if ($data['kategori_id'] !== null && !$db->getKategori($data['kategori_id'])) {
 $errors[] = 'Kategori tidak ditemukan';
 }

 return [$data, array_merge($required, $errors)];
}

$defaults = [
 'judul' => '', 'isi' => '', 'kategori_id' => null, 'status' => 'draft', 'tag' => [],
];

// ---------- 1. Method ----------
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, API_ALLOWED_METHODS, true)) {
 header('Allow: ' . implode(', ', API_ALLOWED_METHODS));
 fail(405, 'Method tidak diizinkan');
}

// ---------- 2. Autentikasi, CSRF, ID, dan body ----------
$id = null;
$input = [];

if ($method === 'GET') {
 if (isset($_GET['id'])) {
 $id = requireId();
 }
} else {
 session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
 if (session_status() !== PHP_SESSION_ACTIVE) {
 session_start();
 }
 if (!Auth::check()) {
 fail(401, 'Silakan login terlebih dahulu');
 }
 if (!Auth::verifyCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
 fail(403, 'Token CSRF tidak valid');
 }
 if ($method !== 'POST') {
 $id = requireId();
 }
 if ($method !== 'DELETE') {
 $input = readJsonBody();
 }
}

// ---------- 3. Proses ----------
try {
 $db = new Database();

 switch ($method) {
 case 'GET':
 if ($id !== null) {
 $row = $db->getArticle($id);
 if (!$row) {
 fail(404, 'Artikel tidak ditemukan');
 }
 jsonResponse(200, ['success' => true, 'data' => formatArticle($row)]);
 }
 $data = array_map('formatArticle', $db->getAllArticles());
 jsonResponse(200, ['success' => true, 'count' => count($data), 'data' => $data]);
 break;

 case 'POST':
 [$data, $errors] = buildArticleData($db, $input, $defaults);
 if ($errors) {
 fail(400, $errors[0], $errors);
 }
 $newId = $db->createArticle(
 $data['judul'], $data['isi'], $data['kategori_id'],
 $data['status'], implode(',', $data['tag'])
 );
 header('Location: ' . $_SERVER['SCRIPT_NAME'] . '?id=' . $newId);
 jsonResponse(201, [
 'success' => true,
 'message' => 'Artikel berhasil ditambahkan',
 'id' => $newId,
 'data' => formatArticle($db->getArticle($newId)),
 ]);
 break;

 case 'PUT':
 case 'PATCH':
 $current = $db->getArticle($id);
 if (!$current) {
 fail(404, 'Artikel tidak ditemukan');
 }
 // PUT mengganti seluruh resource (field yang tidak dikirim kembali ke default);
 // PATCH hanya mengubah field yang dikirim.
 $base = ($method === 'PUT') ? $defaults : formatArticle($current);
 [$data, $errors] = buildArticleData($db, $input, $base);
 if ($errors) {
 fail(400, $errors[0], $errors);
 }
 $db->updateArtikel(
 $id, $data['judul'], $data['kategori_id'], $data['status'],
 implode(',', $data['tag']), $data['isi']
 );
 jsonResponse(200, [
 'success' => true,
 'message' => 'Artikel berhasil diperbarui',
 'data' => formatArticle($db->getArticle($id)),
 ]);
 break;

 case 'DELETE':
 if ($db->deleteArticle($id) < 1) {
 fail(404, 'Artikel tidak ditemukan');
 }
 jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
 break;
 }
} catch (Throwable $e) {
 error_log($e->getMessage());
 fail(500, 'Terjadi kesalahan pada server'); // detail exception tidak dikirim ke client
}
