<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="/lab10_php_oop/assets/style.css">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
<div class="alert <?= htmlspecialchars($_SESSION["flash"]["tipe"], ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($_SESSION["flash"]["pesan"], ENT_QUOTES, "UTF-8") ?></div>
<?php unset($_SESSION["flash"]); endif; ?>
