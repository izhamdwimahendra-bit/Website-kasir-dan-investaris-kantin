<?php
include 'config/koneksi.php';
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama      = trim($_POST['nama']);
    $username  = trim($_POST['username']);
    $password  = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Validasi satu per satu
    if ($nama == '' || $username == '' || $password == '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $error = 'Username 3-50 karakter, hanya huruf, angka, dan garis bawah.';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($password != $konfirmasi) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } elseif (hasilSemua(jalankan("SELECT id_user FROM users WHERE username = ?", 's', $username))) {
        $error = 'Username sudah dipakai, coba yang lain.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // Akun baru selalu menjadi 'pegawai' (kasir). Role owner hanya diatur lewat database.
        jalankan("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'pegawai')", 'sss', $nama, $username, $hash);
        header('Location: login.php?daftar=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Kantin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login">
    <div class="login-form">
        <h1 class="judul-besar">Daftar</h1>
        <p class="abu">Buat akun kasir baru untuk mulai melayani transaksi.</p>

        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap" value="<?= e($_POST['nama'] ?? '') ?>">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" value="<?= e($_POST['username'] ?? '') ?>">
            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter">
            <label>Ulangi Kata Sandi</label>
            <input type="password" name="konfirmasi" placeholder="Ulangi kata sandi">
            <br><br>
            <button class="btn btn-gelap btn-full" type="submit">Buat Akun</button>
        </form>
        <p class="abu kecil">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </div>
    <div class="login-gambar"></div>
</div>
</body>
</html>
