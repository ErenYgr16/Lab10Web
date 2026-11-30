<?php
require_once __DIR__ . '/class/Form.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$form = new Form("", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
 "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true, "default" => "L"]);
$form->addField("agama", "Agama", "select", [
 "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
 "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
 "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], [
 "required" => true, "default" => "Cikarang, Jawa Barat"
]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Form</title></head>
<body>
<h2>Latihan 2 - Pengembangan Form</h2>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
 <h3>Data yang diterima</h3>
 <ul>
 <li>Nama: <?= e($_POST["nama"] ?? "") ?></li>
 <li>Tanggal lahir: <?= e($_POST["tanggal_lahir"] ?? "") ?></li>
 <li>Jenis kelamin: <?= e($_POST["jenis_kelamin"] ?? "") ?></li>
 <li>Agama: <?= e($_POST["agama"] ?? "") ?></li>
 <li>Hobi: <?= e(implode(", ", (array)($_POST["hobi"] ?? []))) ?></li>
 <li>Alamat: <?= e($_POST["alamat"] ?? "") ?></li>
 </ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
</body>
</html>
