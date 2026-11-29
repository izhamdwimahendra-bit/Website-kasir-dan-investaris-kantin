<?php
// Dashboard owner: ringkasan penjualan dan stok
include 'config/koneksi.php';
cekLogin('owner');

$hariIni = ambilSatu("SELECT COALESCE(SUM(total),0) AS total, COUNT(*) AS jumlah FROM transaksi WHERE DATE(tanggal_transaksi) = '" . date('Y-m-d') . "'");
$semua   = ambilSatu("SELECT COALESCE(SUM(total),0) AS total, COUNT(*) AS jumlah FROM transaksi");
$stok    = ambilSatu("SELECT COALESCE(SUM(stok),0) AS total FROM produk");

// Data grafik: 7 hari terakhir yang ada transaksinya
$grafik = array_reverse(ambilSemua("SELECT DATE(tanggal_transaksi) AS tgl, SUM(total) AS total FROM transaksi GROUP BY DATE(tanggal_transaksi) ORDER BY tgl DESC LIMIT 7"));
$maks = 1;
foreach ($grafik as $g) { if ($g['total'] > $maks) $maks = $g['total']; }

$terbaru  = ambilSemua("SELECT t.*, u.nama FROM transaksi t JOIN users u ON u.id_user = t.id_user ORDER BY t.tanggal_transaksi DESC LIMIT 5");
$produk   = ambilSemua("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON k.id_kategori = p.id_kategori ORDER BY p.stok ASC");
$terlaris = ambilSemua("SELECT p.nama_barang, SUM(d.jumlah) AS terjual FROM transaksi_detail d JOIN produk p ON p.id_barang = d.id_barang GROUP BY p.id_barang ORDER BY terjual DESC LIMIT 5");

$judul = 'Dashboard';
$subjudul = date('d/m/Y');
$aktif = 'dashboard';
include 'includes/header.php';
?>
<div class="grid-stat">
    <div class="card stat"><div class="judul">Pendapatan Hari Ini</div><div class="nilai"><?= rupiah($hariIni['total']) ?></div><div class="abu kecil" style="margin:0"><?= $hariIni['jumlah'] ? $hariIni['jumlah'] . ' transaksi hari ini' : 'Belum ada transaksi hari ini' ?></div></div>
    <div class="card stat"><div class="judul">Pendapatan Total</div><div class="nilai"><?= rupiah($semua['total']) ?></div><div class="abu kecil" style="margin:0">Dari semua transaksi</div></div>
    <div class="card stat"><div class="judul">Stok Barang</div><div class="nilai"><?= $stok['total'] ?></div><div class="abu kecil" style="margin:0">Total semua barang</div></div>
    <div class="card stat"><div class="judul">Jumlah Transaksi</div><div class="nilai"><?= $semua['jumlah'] ?></div><div class="abu kecil" style="margin:0">Transaksi tercatat</div></div>
</div>

<div class="grid-2">
    <div>
        <div class="card" style="margin-bottom:20px">
            <h3>Laporan penjualan (7 hari transaksi terakhir)</h3>
            <?php if (!$grafik): ?>
                <p class="kosong">Belum ada data penjualan.</p>
            <?php else: ?>
                <div class="grafik">
                    <?php foreach ($grafik as $g): ?>
                        <div class="kolom">
                            <div class="batang" style="height: <?= round($g['total'] / $maks * 100) ?>%" title="<?= rupiah($g['total']) ?>"></div>
                            <?= rupiah($g['total']) ?><br><?= date('d/m', strtotime($g['tgl'])) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Transaksi terbaru</h3>
            <?php foreach ($terbaru as $t): ?>
                <div class="baris">
                    <div><b><?= e($t['kode_transaksi']) ?></b><small><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?> · <?= e($t['nama']) ?></small></div>
                    <b><?= rupiah($t['total']) ?></b>
                </div>
            <?php endforeach; ?>
            <?php if (!$terbaru): ?><p class="kosong">Belum ada transaksi.</p><?php endif; ?>
            <a href="riwayat.php">Lihat semua riwayat</a>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:20px">
            <h3>Stok barang</h3>
            <?php foreach ($produk as $p): ?>
                <div class="baris">
                    <div class="thumb"><?= e(substr($p['nama_barang'], 0, 1)) ?></div>
                    <div class="isi"><b><?= e($p['nama_barang']) ?></b><small><?= e($p['nama_kategori'] ?? 'Tanpa kategori') ?></small></div>
                    <div class="kanan-teks"><b><?= rupiah($p['harga']) ?></b><small class="<?= $p['stok'] <= 10 ? 'rendah' : '' ?>">Stok <?= $p['stok'] ?><?= $p['stok'] <= 10 ? ' (menipis)' : '' ?></small></div>
                </div>
            <?php endforeach; ?>
            <?php if (!$produk): ?><p class="kosong">Belum ada barang.</p><?php endif; ?>
        </div>

        <div class="card">
            <h3>Barang terlaris</h3>
            <?php foreach ($terlaris as $t): ?>
                <div class="baris"><b><?= e($t['nama_barang']) ?></b><span><?= $t['terjual'] ?> terjual</span></div>
            <?php endforeach; ?>
            <?php if (!$terlaris): ?><p class="kosong">Belum ada penjualan.</p><?php endif; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
