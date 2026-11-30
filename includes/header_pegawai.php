<?php
// Layout sederhana untuk halaman pegawai (tanpa sidebar). Isi dulu: $judul, $subjudul
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Kantin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="profil-pegawai">
    <div class="kasir-atas">
        <div><h1><?= e($judul) ?></h1><p class="abu"><?= e($subjudul) ?></p></div>
        <a href="kasir.php" class="btn btn-garis">← Kembali ke kasir</a>
    </div>
