<?php
// Struk / nota transaksi yang bisa dicetak
include 'config/koneksi.php';
cekLogin();
$id = (int)($_GET['id'] ?? 0);

$t = ambilSatu("SELECT t.*, u.nama AS kasir FROM transaksi t JOIN users u ON u.id_user = t.id_user WHERE t.id_transaksi = $id");
// Pegawai hanya boleh melihat struk miliknya sendiri
if (!$t || ($_SESSION['user']['role'] == 'pegawai' && $t['id_user'] != $_SESSION['user']['id_user'])) {
    die('Struk tidak ditemukan.');
}
$items = ambilSemua("SELECT d.*, p.nama_barang FROM transaksi_detail d JOIN produk p ON p.id_barang = d.id_barang WHERE d.id_transaksi = $id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk <?= e($t['kode_transaksi']) ?></title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 13px; width: 300px; margin: 20px auto; color: #000; }
        h2, p.tengah { text-align: center; }
        .baris { display: flex; justify-content: space-between; margin: 3px 0; }
        hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
        button { width: 100%; padding: 10px; margin-top: 16px; cursor: pointer; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <h2>KANTIN</h2>
    <p class="tengah">SMK Negeri 1 Depok</p>
    <hr>
    <div><?= e($t['kode_transaksi']) ?></div>
    <div><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?> · Kasir: <?= e($t['kasir']) ?></div>
    <hr>
    <?php foreach ($items as $i): ?>
        <div><?= e($i['nama_barang']) ?></div>
        <div class="baris"><span><?= $i['jumlah'] ?> x <?= number_format($i['harga_satuan'], 0, ',', '.') ?></span><span><?= number_format($i['subtotal_item'], 0, ',', '.') ?></span></div>
    <?php endforeach; ?>
    <hr>
    <div class="baris"><span>Subtotal</span><span><?= rupiah($t['subtotal']) ?></span></div>
    <div class="baris"><span>Diskon<?= $t['kode_diskon'] ? ' (' . e($t['kode_diskon']) . ')' : '' ?></span><span><?= rupiah($t['diskon']) ?></span></div>
    <div class="baris"><b>Total</b><b><?= rupiah($t['total']) ?></b></div>
    <div class="baris"><span>Bayar</span><span><?= rupiah($t['jumlah_bayar']) ?></span></div>
    <div class="baris"><span>Kembalian</span><span><?= rupiah($t['kembalian']) ?></span></div>
    <hr>
    <p class="tengah">Terima kasih!</p>
    <button onclick="window.print()">Cetak</button>
</body>
</html>
