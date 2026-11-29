<?php
// File ini di-include di SEMUA halaman: koneksi database, session, dan fungsi bantu.
session_start();
date_default_timezone_set('Asia/Jakarta');

$koneksi = mysqli_connect('localhost', 'root', '', 'db_kantin');
if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($koneksi, 'utf8mb4');

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Contoh: 10000 -> Rp 10.000
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Cek apakah user sudah login. Kalau $role diisi, user harus punya role itu.
function cekLogin($role = null) {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if ($role && $_SESSION['user']['role'] != $role) {
        header('Location: index.php');
        exit;
    }
}

// Query tanpa input user -> hasilnya semua baris
function ambilSemua($sql) {
    global $koneksi;
    return mysqli_fetch_all(mysqli_query($koneksi, $sql), MYSQLI_ASSOC);
}

// Query tanpa input user -> hasilnya satu baris
function ambilSatu($sql) {
    global $koneksi;
    return mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
}

// Query dengan input user (prepared statement supaya aman dari SQL injection)
// Contoh: jalankan("SELECT * FROM users WHERE username=?", 's', $username)
function jalankan($sql, $tipe = '', ...$param) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Mengambil semua baris dari hasil jalankan()
function hasilSemua($stmt) {
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Alamat foto produk, kosong kalau fotonya tidak ada
function fotoUrl($foto) {
    if ($foto && file_exists(__DIR__ . '/../uploads/' . $foto)) {
        return 'uploads/' . $foto;
    }
    return '';
}

// Huruf awal nama untuk avatar. Contoh: "Izham Dwi" -> "ID"
function inisial($nama) {
    $kata = explode(' ', trim($nama));
    $hasil = strtoupper(substr($kata[0], 0, 1));
    if (count($kata) > 1) $hasil .= strtoupper(substr($kata[1], 0, 1));
    return $hasil;
}

// Ikon SVG sederhana untuk menu
function ikon($nama) {
    $path = [
        'home'    => '<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        'box'     => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'tag'     => '<path d="M3 3h8l10 10-8 8L3 11z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'receipt' => '<path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
        'ticket'  => '<path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z"/><path d="M13 6v12"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'logout'  => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
    ];
    return '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $path[$nama] . '</svg>';
}

// Mengecek kode diskon: apakah ada, aktif, masih berlaku, dan syarat pesanannya terpenuhi.
// Mengembalikan: ['ok' => true/false, 'pesan' => '...', 'diskon' => nominal rupiah, 'data' => baris diskon]
function hitungDiskon($kode, $subtotal, $jumlahItem) {
    $kode = strtoupper(trim($kode));
    $hasil = hasilSemua(jalankan("SELECT * FROM diskon WHERE kode_diskon = ?", 's', $kode));
    if (!$hasil) {
        return ['ok' => false, 'pesan' => 'Kode diskon tidak ditemukan.'];
    }
    $d = $hasil[0];
    $hariIni = date('Y-m-d');

    if ($d['status'] != 'aktif') {
        return ['ok' => false, 'pesan' => 'Kode diskon sedang tidak aktif.'];
    }
    if ($d['tanggal_mulai'] && $hariIni < $d['tanggal_mulai']) {
        return ['ok' => false, 'pesan' => 'Kode diskon belum bisa dipakai (mulai ' . date('d/m/Y', strtotime($d['tanggal_mulai'])) . ').'];
    }
    if ($d['tanggal_berakhir'] && $hariIni > $d['tanggal_berakhir']) {
        return ['ok' => false, 'pesan' => 'Kode diskon sudah berakhir.'];
    }
    // Syarat pesanan
    if ($subtotal < $d['min_belanja']) {
        return ['ok' => false, 'pesan' => 'Belanja minimal ' . rupiah($d['min_belanja']) . ' untuk memakai kode ini.'];
    }
    if ($jumlahItem < $d['min_item']) {
        return ['ok' => false, 'pesan' => 'Beli minimal ' . $d['min_item'] . ' item untuk memakai kode ini.'];
    }

    // Hitung nominal diskon
    if ($d['tipe'] == 'persen') {
        $nominal = $subtotal * $d['nilai'] / 100;
        if ($d['maks_diskon'] > 0 && $nominal > $d['maks_diskon']) {
            $nominal = $d['maks_diskon'];    // dibatasi diskon maksimal
        }
    } else {
        $nominal = $d['nilai'];
    }
    if ($nominal > $subtotal) $nominal = $subtotal;
    $nominal = round($nominal);

    return ['ok' => true, 'pesan' => 'Kode ' . $d['kode_diskon'] . ' dipakai, hemat ' . rupiah($nominal) . '.', 'diskon' => $nominal, 'data' => $d];
}

// Avatar user: foto profil kalau ada, kalau tidak ada tampil huruf awal nama
function avatar($user, $kelas = '') {
    $url = fotoUrl($user['foto'] ?? '');
    if ($url) {
        return '<img class="avatar ' . $kelas . '" src="' . e($url) . '" alt="Foto profil">';
    }
    return '<span class="avatar ' . $kelas . '">' . e(inisial($user['nama'])) . '</span>';
}
