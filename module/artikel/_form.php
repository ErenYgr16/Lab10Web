<?php
// Helper bersama modul artikel (bukan route; tidak ada di whitelist).
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];
const ARTIKEL_TAG = ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Web" => "Web"];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function petaKategori(Database $db)
{
 $peta = [];
 foreach ($db->getAllKategori() as $k) {
 $peta[$k["id"]] = $k["nama"];
 }
 return $peta;
}

function buatFormArtikel(array $kategori, $submit, array $values)
{
 $form = new Form("", $submit);
 $form->addField("judul", "Judul", "text", [], ["required" => true]);
 $form->addField("kategori_id", "Kategori", "select",
 ["" => "- Pilih kategori -"] + $kategori, ["required" => true]);
 $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true]);
 $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
 $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
 $form->setValues($values);
 return $form;
}

function ambilInputArtikel()
{
 return [
 "judul" => trim((string)($_POST["judul"] ?? "")),
 "kategori_id" => (string)($_POST["kategori_id"] ?? ""),
 "status" => (string)($_POST["status"] ?? ""),
 "tag" => array_values(array_filter((array)($_POST["tag"] ?? []), "is_string")),
 "isi" => trim((string)($_POST["isi"] ?? "")),
 ];
}

function validasiArtikel(array $in, array $kategori)
{
 $errors = [];
 if ($in["judul"] === "") $errors[] = "Judul wajib diisi.";
 elseif (mb_strlen($in["judul"]) > 200) $errors[] = "Judul maksimal 200 karakter.";
 if (!array_key_exists($in["kategori_id"], $kategori)) $errors[] = "Kategori wajib dipilih.";
 if (!array_key_exists($in["status"], ARTIKEL_STATUS)) $errors[] = "Status wajib dipilih.";
 foreach ($in["tag"] as $t) {
 if (!array_key_exists($t, ARTIKEL_TAG)) { $errors[] = "Tag tidak valid."; break; }
 }
 if ($in["isi"] === "") $errors[] = "Isi artikel wajib diisi.";
 return $errors;
}

function tampilkanErrors(array $errors)
{
 if (!$errors) return;
 echo '<div class="alert gagal"><ul>';
 foreach ($errors as $err) echo '<li>' . e($err) . '</li>';
 echo '</ul></div>';
}
