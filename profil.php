<?php
// Halaman profil (owner & pegawai): foto profil, informasi akun, ubah kata sandi
include 'config/koneksi.php';
cekLogin();

$id = (int)$_SESSION['user']['id_user'];
$pesan = '';
$error = '';
$aksi = '';

function ambilUser($id) {
    return hasilSemua(jalankan("SELECT * FROM users WHERE id_user = ?", 'i', $id))[0];
}

// Hapus file foto profil lama dari folder uploads (hanya file yang namanya diawali "profil_")
function hapusFotoLama($foto) {
    if ($foto && strpos($foto, 'profil_') === 0 && file_exists('uploads/' . $foto)) {
        unlink('uploads/' . $foto);
    }
}

$u = ambilUser($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];

    // ----- 1. Ganti foto profil -----
    if ($aksi == 'foto') {
        if (empty($_FILES['foto']['name'])) {
            $error = 'Pilih foto dulu.';
        } else {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $error = 'Foto harus berformat JPG, PNG, atau WEBP.';
            } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 2 MB.';
            } elseif (!getimagesize($_FILES['foto']['tmp_name'])) {
                $error = 'File yang dipilih bukan gambar yang valid.';
            } else {
                $nama = 'profil_' . $id . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama);
                hapusFotoLama($u['foto']);
                jalankan("UPDATE users SET foto = ? WHERE id_user = ?", 'si', $nama, $id);
                $pesan = 'Foto profil berhasil diperbarui.';
            }
        }

    // ----- 2. Hapus foto profil -----
    } elseif ($aksi == 'hapus_foto') {
        hapusFotoLama($u['foto']);
        jalankan("UPDATE users SET foto = NULL WHERE id_user = ?", 'i', $id);
        $pesan = 'Foto profil dihapus.';

    // ----- 3. Ubah informasi akun -----
    } elseif ($aksi == 'info') {
        $nama = trim($_POST['nama']);
        $username = trim($_POST['username']);

        if ($nama == '' || $username == '') {
            $error = 'Nama dan username wajib diisi.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
            $error = 'Username 3-50 karakter, hanya huruf, angka, dan garis bawah.';
        } elseif (hasilSemua(jalankan("SELECT id_user FROM users WHERE username = ? AND id_user <> ?", 'si', $username, $id))) {
            $error = 'Username sudah dipakai orang lain.';
        } else {
            jalankan("UPDATE users SET nama = ?, username = ? WHERE id_user = ?", 'ssi', $nama, $username, $id);
            $pesan = 'Informasi akun berhasil diperbarui.';
        }

    // ----- 4. Ubah kata sandi -----
    } elseif ($aksi == 'sandi') {
        $lama = $_POST['sandi_lama'];
        $baru = $_POST['sandi_baru'];
        $konfirmasi = $_POST['konfirmasi'];

        if ($lama == '' || $baru == '' || $konfirmasi == '') {
            $error = 'Semua kolom kata sandi wajib diisi.';
        } elseif (!password_verify($lama, $u['password'])) {
            $error = 'Kata sandi lama salah.';
        } elseif (strlen($baru) < 6) {
            $error = 'Kata sandi baru minimal 6 karakter.';
        } elseif ($baru != $konfirmasi) {
            $error = 'Konfirmasi kata sandi baru tidak sama.';
        } elseif ($baru == $lama) {
            $error = 'Kata sandi baru harus berbeda dari yang lama.';
        } else {
            jalankan("UPDATE users SET password = ? WHERE id_user = ?", 'si', password_hash($baru, PASSWORD_DEFAULT), $id);
            $pesan = 'Kata sandi berhasil diubah.';
        }
    }
}

// Muat ulang data user dari database, lalu perbarui session (supaya nama/foto di menu ikut berubah)
$u = ambilUser($id);
unset($u['password']);
$_SESSION['user'] = $u;

// Kalau validasi info gagal, tampilkan lagi isian yang tadi diketik
$isiNama = ($error && $aksi == 'info') ? $_POST['nama'] : $u['nama'];
$isiUsername = ($error && $aksi == 'info') ? $_POST['username'] : $u['username'];
$labelRole = $u['role'] == 'owner' ? 'Owner' : 'Pegawai';

$judul = 'Profil';
$subjudul = 'Kelola foto, informasi akun, dan kata sandi';
if ($u['role'] == 'owner') {
    $aktif = 'profil';
    include 'includes/header.php';
} else {
    include 'includes/header_pegawai.php';
}
?>
<?php if ($pesan): ?><div class="alert alert-ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="grid-2" style="grid-template-columns: 1fr 1.5fr">
    <div class="card profil-kartu">
        <?= avatar($u, 'avatar-besar') ?>
        <h3><?= e($u['nama']) ?></h3>
        <p class="abu">@<?= e($u['username']) ?> · <?= $labelRole ?></p>
        <hr class="garis">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="foto">
            <label>Ganti foto profil (JPG/PNG/WEBP, maks 2 MB)</label>
            <input type="file" name="foto" accept="image/*">
            <br><br>
            <button class="btn btn-gelap btn-full" type="submit">Simpan foto</button>
        </form>
        <?php if (fotoUrl($u['foto'])): ?>
            <form method="post" onsubmit="return confirm('Hapus foto profil?')" style="margin-top:10px">
                <input type="hidden" name="aksi" value="hapus_foto">
                <button class="btn btn-merah btn-full" type="submit">Hapus foto</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="kolom-profil">
        <div class="card">
            <h3>Informasi akun</h3>
            <form method="post">
                <input type="hidden" name="aksi" value="info">
                <label>Nama lengkap</label>
                <input type="text" name="nama" value="<?= e($isiNama) ?>">
                <label>Username</label>
                <input type="text" name="username" value="<?= e($isiUsername) ?>">
                <label>Peran</label>
                <input type="text" value="<?= $labelRole ?>" disabled>
                <br><br>
                <button class="btn btn-gelap btn-full" type="submit">Simpan informasi</button>
            </form>
        </div>

        <div class="card">
            <h3>Ubah kata sandi</h3>
            <form method="post">
                <input type="hidden" name="aksi" value="sandi">
                <label>Kata sandi lama</label>
                <input type="password" name="sandi_lama" placeholder="Masukkan kata sandi lama">
                <label>Kata sandi baru</label>
                <input type="password" name="sandi_baru" placeholder="Minimal 6 karakter">
                <label>Ulangi kata sandi baru</label>
                <input type="password" name="konfirmasi" placeholder="Ulangi kata sandi baru">
                <br><br>
                <button class="btn btn-gelap btn-full" type="submit">Ubah kata sandi</button>
            </form>
        </div>
    </div>
</div>
<?php
if ($u['role'] == 'owner') {
    include 'includes/footer.php';
} else {
    include 'includes/footer_pegawai.php';
}
?>
