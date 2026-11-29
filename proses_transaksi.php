<?php
// Menerima data keranjang dari kasir.js, lalu menyimpan transaksi ke database
include 'config/koneksi.php';
header('Content-Type: application/json');

function balas($sukses, $pesan = '', $tambahan = []) {
    echo json_encode(array_merge(['sukses' => $sukses, 'pesan' => $pesan], $tambahan));
    exit;
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'pegawai') {
    balas(false, 'Kamu tidak punya akses.');
}

$data  = json_decode(file_get_contents('php://input'), true);
$items = $data['items'] ?? [];
$kodeDiskon = trim($data['kode'] ?? '');
$bayar = (float)($data['bayar'] ?? 0);

if (count($items) == 0) balas(false, 'Keranjang masih kosong.');

mysqli_begin_transaction($koneksi);   // semua query di bawah berhasil semua, atau batal semua
try {
    $subtotal = 0;
    $jumlahItem = 0;
    $detail = [];

    foreach ($items as $it) {
        $id  = (int)$it['id'];
        $jml = (int)$it['jumlah'];
        if ($jml < 1) throw new Exception('Jumlah barang tidak valid.');

        // Harga diambil dari database (bukan dari browser) supaya tidak bisa dimanipulasi
        $p = ambilSatu("SELECT * FROM produk WHERE id_barang = $id FOR UPDATE");
        if (!$p) throw new Exception('Barang tidak ditemukan.');
        if ($p['stok'] < $jml) throw new Exception('Stok ' . $p['nama_barang'] . ' tidak cukup (sisa ' . $p['stok'] . ').');

        $subItem = $p['harga'] * $jml;
        $subtotal += $subItem;
        $jumlahItem += $jml;
        $detail[] = ['id' => $id, 'jumlah' => $jml, 'harga' => $p['harga'], 'sub' => $subItem];
    }

    // Diskon: cek ulang kode di server (syarat, masa berlaku, dll)
    $diskon = 0;
    $idDiskon = null;
    $kodeSimpan = null;
    if ($kodeDiskon != '') {
        $hasil = hitungDiskon($kodeDiskon, $subtotal, $jumlahItem);
        if (!$hasil['ok']) throw new Exception($hasil['pesan']);
        $diskon = $hasil['diskon'];
        $idDiskon = $hasil['data']['id_diskon'];
        $kodeSimpan = $hasil['data']['kode_diskon'];
    }

    $total = $subtotal - $diskon;
    if ($bayar < $total) throw new Exception('Jumlah bayar kurang dari total.');
    $kembalian = $bayar - $total;

    $kode = 'KT-' . date('YmdHis') . rand(100, 999);
    $tanggal = date('Y-m-d H:i:s');
    $idUser = (int)$_SESSION['user']['id_user'];

    jalankan("INSERT INTO transaksi (id_user, kode_transaksi, tanggal_transaksi, id_diskon, kode_diskon, subtotal, diskon, total, jumlah_bayar, kembalian)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", 'issisddddd',
              $idUser, $kode, $tanggal, $idDiskon, $kodeSimpan, $subtotal, $diskon, $total, $bayar, $kembalian);
    $idTransaksi = mysqli_insert_id($koneksi);

    foreach ($detail as $d) {
        jalankan("INSERT INTO transaksi_detail (id_transaksi, id_barang, jumlah, harga_satuan, subtotal_item) VALUES (?, ?, ?, ?, ?)",
                 'iiidd', $idTransaksi, $d['id'], $d['jumlah'], $d['harga'], $d['sub']);
        jalankan("UPDATE produk SET stok = stok - ? WHERE id_barang = ?", 'ii', $d['jumlah'], $d['id']);
    }

    mysqli_commit($koneksi);
    balas(true, 'OK', ['id' => $idTransaksi, 'kode' => $kode]);
} catch (Exception $ex) {
    mysqli_rollback($koneksi);
    balas(false, $ex->getMessage());
}
