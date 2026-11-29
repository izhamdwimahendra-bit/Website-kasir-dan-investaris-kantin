<?php
// Halaman kasir (role: pegawai)
include 'config/koneksi.php';
cekLogin('pegawai');
$u = $_SESSION['user'];

$kategori = ambilSemua("SELECT * FROM kategori ORDER BY nama_kategori");
$produk = ambilSemua("SELECT * FROM produk ORDER BY nama_barang");
// Tambahkan alamat foto ke tiap produk supaya bisa dipakai JavaScript
foreach ($produk as $i => $p) {
    $produk[$i]['foto_url'] = fotoUrl($p['foto']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kasir - Kantin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="kasir">
    <section>
        <div class="kasir-atas">
            <div><h1>Kantin</h1><p class="abu">SMK Negeri 1 Depok · Transaksi</p></div>
            <a class="user-chip" href="profil.php" title="Profil saya"><?= avatar($u) ?><div><b><?= e($u['nama']) ?></b><small>Pegawai</small></div></a>
        </div>

        <div class="tab" id="tab-kategori">
            <button class="aktif" onclick="pilihKategori(0, this)">Semua</button>
            <?php foreach ($kategori as $k): ?>
                <button onclick="pilihKategori(<?= $k['id_kategori'] ?>, this)"><?= e($k['nama_kategori']) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="grid-produk" id="daftar-produk"></div>
    </section>

    <aside class="panel-kanan">
        <!-- Kartu 1: keranjang -->
        <div class="card">
            <h3>Keranjang <span class="badge" id="jumlah-item">0 item</span></h3>
            <div id="isi-keranjang"></div>
            <hr class="garis">
            <div class="rincian"><span class="abu">Subtotal</span><span id="subtotal">Rp 0</span></div>
            <div class="rincian"><span class="abu">Diskon</span><span id="diskon-tampil">- Rp 0</span></div>
            <div class="rincian total"><span>Total</span><span id="total-keranjang">Rp 0</span></div>
        </div>

        <!-- Kartu 2: detail pembayaran -->
        <div class="card">
            <h3>Detail pembayaran <span class="badge">Konfirmasi</span></h3>
            <div class="rincian"><span class="abu">No. transaksi</span><span>Dibuat otomatis</span></div>
            <div class="rincian"><span class="abu">Kasir</span><span><?= e($u['nama']) ?></span></div>
            <div class="rincian"><span class="abu">Metode</span><span>Tunai</span></div>
            <hr class="garis">
            <div id="ringkasan-item"></div>

            <label>Masukkan voucher diskon</label>
            <div class="voucher">
                <input type="text" id="kode-diskon" placeholder="Masukkan jika ada">
                <button class="btn btn-garis" onclick="pakaiDiskon()">Pakai</button>
                <button class="btn btn-merah" onclick="hapusDiskon()">Hapus</button>
            </div>
            <p class="pesan-diskon" id="pesan-diskon"></p>

            <label>Jumlah bayar (Rp)</label>
            <input type="number" id="bayar" min="0" placeholder="0" oninput="hitung()">

            <div class="rincian total"><span>Total</span><span id="total">Rp 0</span></div>
            <div class="rincian"><span class="abu">Kembalian</span><span id="kembalian">Rp 0</span></div>
            <br>
            <button class="btn btn-gelap btn-full" onclick="prosesBayar()">Proses Pembayaran</button>
            <br><br>
            <a href="logout.php" class="btn btn-biru btn-full" onclick="return confirm('Selesaikan shift kerja dan keluar?')">Selesaikan Shift Kerja</a>
        </div>
    </aside>
</div>

<!-- Pop-up setelah transaksi berhasil -->
<div class="modal" id="modal-sukses">
    <div class="modal-isi">
        <h3>Transaksi berhasil ✓</h3>
        <p class="abu" id="info-sukses"></p>
        <a class="btn btn-biru btn-full" id="link-struk" target="_blank">Cetak Struk</a>
        <button class="btn btn-garis btn-full" onclick="tutupModal()">Transaksi Baru</button>
    </div>
</div>

<script>
    // Data produk dari database dikirim ke JavaScript
    let produk = <?= json_encode($produk) ?>;
</script>
<script src="assets/js/kasir.js"></script>
</body>
</html>
