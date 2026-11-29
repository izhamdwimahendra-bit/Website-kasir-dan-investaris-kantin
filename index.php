<?php
// Pintu masuk: arahkan user sesuai role-nya
include 'config/koneksi.php';
cekLogin();
if ($_SESSION['user']['role'] == 'owner') {
    header('Location: dashboard.php');
} else {
    header('Location: kasir.php');
}
