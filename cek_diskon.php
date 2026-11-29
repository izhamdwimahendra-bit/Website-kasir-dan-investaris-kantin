<?php
// Dipanggil kasir.js untuk mengecek kode diskon (hanya hitung, belum menyimpan apa pun)
include 'config/koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'pegawai') {
    echo json_encode(['sukses' => false, 'pesan' => 'Kamu tidak punya akses.']);
    exit;
}

$data  = json_decode(file_get_contents('php://input'), true);
$kode  = $data['kode'] ?? '';
$items = $data['items'] ?? [];

// Subtotal dan jumlah item dihitung dari harga di database
$subtotal = 0;
$jumlahItem = 0;
foreach ($items as $it) {
    $id  = (int)$it['id'];
    $jml = (int)$it['jumlah'];
    $p = ambilSatu("SELECT harga FROM produk WHERE id_barang = $id");
    if ($p && $jml > 0) {
        $subtotal += $p['harga'] * $jml;
        $jumlahItem += $jml;
    }
}

$hasil = hitungDiskon($kode, $subtotal, $jumlahItem);
echo json_encode([
    'sukses' => $hasil['ok'],
    'pesan'  => $hasil['pesan'],
    'diskon' => $hasil['diskon'] ?? 0
]);
