<?php
// Riwayat transaksi: rekap per hari + detail setiap transaksi
include 'config/koneksi.php';
cekLogin('owner');

$q = trim($_GET['q'] ?? '');

// Ringkasan di bagian atas
$semua = ambilSatu("SELECT COALESCE(SUM(total),0) AS total, COUNT(*) AS jumlah FROM transaksi");
$harian = ambilSemua("SELECT DATE(tanggal_transaksi) AS tgl, COUNT(*) AS jumlah, SUM(total) AS total FROM transaksi GROUP BY DATE(tanggal_transaksi) ORDER BY tgl DESC");
$tertinggi = null;
foreach ($harian as $h) { if (!$tertinggi || $h['total'] > $tertinggi['total']) $tertinggi = $h; }

// Hari yang dipilih (default: hari terbaru)
$tgl = $_GET['tgl'] ?? ($harian[0]['tgl'] ?? date('Y-m-d'));

// Kalau ada pencarian: cari berdasarkan kode atau tanggal (dd/mm/yyyy). Kalau tidak: tampilkan transaksi di hari terpilih.
if ($q != '') {
    $cari = '%' . $q . '%';
    $transaksi = hasilSemua(jalankan("SELECT t.*, u.nama FROM transaksi t JOIN users u ON u.id_user = t.id_user
        WHERE t.kode_transaksi LIKE ? OR DATE_FORMAT(t.tanggal_transaksi, '%d/%m/%Y') LIKE ? ORDER BY t.tanggal_transaksi DESC", 'ss', $cari, $cari));
    $judulList = 'Hasil pencarian "' . $q . '"';
} else {
    $transaksi = hasilSemua(jalankan("SELECT t.*, u.nama FROM transaksi t JOIN users u ON u.id_user = t.id_user
        WHERE DATE(t.tanggal_transaksi) = ? ORDER BY t.tanggal_transaksi DESC", 's', $tgl));
    $judulList = 'Transaksi tanggal ' . date('d/m/Y', strtotime($tgl));
}

$judul = 'Riwayat Transaksi';
$subjudul = 'Ringkasan harian dan detail pesanan';
$aktif = 'riwayat';
include 'includes/header.php';
?>
<form class="cari" method="get" style="margin-bottom:20px">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari kode transaksi atau tanggal (dd/mm/yyyy)">
    <button class="btn btn-biru" type="submit">Cari</button>
</form>

<div class="grid-stat">
    <div class="card stat"><div class="judul">Total pendapatan</div><div class="nilai"><?= rupiah($semua['total']) ?></div><div class="abu kecil" style="margin:0">Pendapatan akumulatif</div></div>
    <div class="card stat"><div class="judul">Total pesanan</div><div class="nilai"><?= $semua['jumlah'] ?></div><div class="abu kecil" style="margin:0">Pesanan tercatat</div></div>
    <div class="card stat"><div class="judul">Pendapatan terbaru</div><div class="nilai"><?= rupiah($harian[0]['total'] ?? 0) ?></div><div class="abu kecil" style="margin:0"><?= $harian ? date('d/m/Y', strtotime($harian[0]['tgl'])) : '-' ?></div></div>
    <div class="card stat"><div class="judul">Hari tertinggi</div><div class="nilai"><?= $tertinggi ? date('d/m/Y', strtotime($tertinggi['tgl'])) : '-' ?></div><div class="abu kecil" style="margin:0"><?= $tertinggi ? $tertinggi['jumlah'] . ' pesanan · ' . rupiah($tertinggi['total']) : '' ?></div></div>
</div>

<div class="grid-2" style="grid-template-columns: 1fr 1.6fr">
    <div class="card">
        <h3>Rincian harian</h3>
        <?php foreach ($harian as $h): ?>
            <a class="baris <?= ($q == '' && $h['tgl'] == $tgl) ? 'pilih' : '' ?>" href="riwayat.php?tgl=<?= $h['tgl'] ?>">
                <div><b><?= date('d/m/Y', strtotime($h['tgl'])) ?></b><small><?= $h['tgl'] == $tertinggi['tgl'] ? 'Hari tertinggi' : 'Terekam' ?></small></div>
                <div class="kanan-teks"><b><?= $h['jumlah'] ?> pesanan</b><small><?= rupiah($h['total']) ?></small></div>
            </a>
        <?php endforeach; ?>
        <?php if (!$harian): ?><p class="kosong">Belum ada transaksi.</p><?php endif; ?>
    </div>

    <div class="card">
        <h3><?= e($judulList) ?></h3>
        <?php foreach ($transaksi as $t):
            $items = ambilSemua("SELECT d.*, p.nama_barang FROM transaksi_detail d JOIN produk p ON p.id_barang = d.id_barang WHERE d.id_transaksi = " . (int)$t['id_transaksi']);
        ?>
            <details>
                <summary>
                    <div><b><?= e($t['kode_transaksi']) ?></b><br><small class="abu"><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?> WIB · Kasir: <?= e($t['nama']) ?></small></div>
                    <div class="kanan-teks"><b><?= rupiah($t['total']) ?></b><br><span class="badge">Lunas</span></div>
                </summary>
                <table>
                    <tr><th>Produk</th><th>Qty</th><th>Harga</th><th class="r">Subtotal</th></tr>
                    <?php foreach ($items as $i): ?>
                        <tr><td><?= e($i['nama_barang']) ?></td><td><?= $i['jumlah'] ?></td><td><?= rupiah($i['harga_satuan']) ?></td><td class="r"><?= rupiah($i['subtotal_item']) ?></td></tr>
                    <?php endforeach; ?>
                </table>
                <div class="rincian"><span class="abu">Diskon<?= $t['kode_diskon'] ? ' (' . e($t['kode_diskon']) . ')' : '' ?></span><span><?= rupiah($t['diskon']) ?></span></div>
                <div class="rincian"><span class="abu">Bayar / Kembalian</span><span><?= rupiah($t['jumlah_bayar']) ?> / <?= rupiah($t['kembalian']) ?></span></div>
                <a href="struk.php?id=<?= $t['id_transaksi'] ?>" target="_blank">Lihat struk</a>
            </details>
        <?php endforeach; ?>
        <?php if (!$transaksi): ?><p class="kosong">Tidak ada transaksi.</p><?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
