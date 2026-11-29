<?php
include 'config/koneksi.php';
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == '' || $password == '') {
        $error = 'Username dan kata sandi wajib diisi.';
    } else {
        $user = hasilSemua(jalankan("SELECT * FROM users WHERE username = ?", 's', $username));
        // password_verify membandingkan password dengan hash di database
        if ($user && password_verify($password, $user[0]['password'])) {
            unset($user[0]['password']);          // jangan simpan password di session
            $_SESSION['user'] = $user[0];
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau kata sandi salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Kantin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login">
    <div class="login-form">
        <h1 class="judul-besar">Login</h1>
        <p class="abu">Masuk ke sistem kasir kantin untuk mengelola transaksi, stok, dan laporan harian.</p>

        <?php if (isset($_GET['daftar'])): ?><div class="alert alert-ok">Akun berhasil dibuat. Silakan login.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="post">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" value="<?= e($_POST['username'] ?? '') ?>">
            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi">
            <p class="kanan"><a href="#" onclick="alert('Silakan hubungi owner untuk mengatur ulang kata sandi.'); return false;">Lupa kata sandi?</a></p>
            <button class="btn btn-gelap btn-full" type="submit">Masuk</button>
        </form>
        <p class="abu kecil">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
    <div class="login-gambar"></div>
</div>
</body>
</html>
