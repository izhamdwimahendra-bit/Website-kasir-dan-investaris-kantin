<?php
// Bagian ATAS layout untuk halaman owner (sidebar + judul halaman).
// Sebelum include, isi dulu: $judul, $subjudul, $aktif
$u = $_SESSION['user'];
$menu = [
    'dashboard' => ['Dashboard', 'dashboard.php', 'home'],
    'barang'    => ['Barang', 'barang.php', 'box'],
    'kategori'  => ['Kategori', 'kategori.php', 'tag'],
    'diskon'    => ['Diskon', 'diskon.php', 'ticket'],
    'riwayat'   => ['Riwayat Transaksi', 'riwayat.php', 'receipt'],
    'profil'    => ['Profil', 'profil.php', 'user'],
];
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
<div class="app">
    <aside class="sidebar">
        <div class="logo">Kantin<small>SMKN 1 Depok</small></div>
        <nav>
            <?php foreach ($menu as $kode => $m): ?>
                <a href="<?= $m[1] ?>" class="<?= $aktif == $kode ? 'aktif' : '' ?>"><?= ikon($m[2]) ?> <?= $m[0] ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-user">
            <?= avatar($u) ?>
            <div><b><?= e($u['nama']) ?></b><small>Owner</small></div>
            <a href="logout.php" title="Keluar" class="keluar"><?= ikon('logout') ?></a>
        </div>
    </aside>
    <main class="konten">
        <div class="topbar">
            <div><h1><?= e($judul) ?></h1><p class="abu"><?= e($subjudul) ?></p></div>
            <a class="user-chip" href="profil.php" title="Profil saya"><?= avatar($u) ?><div><b><?= e($u['nama']) ?></b><small>Owner</small></div></a>
        </div>
