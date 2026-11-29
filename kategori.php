<?php
// Kelola kategori: tambah, ubah, hapus
include 'config/koneksi.php';
cekLogin('owner');

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];

    if ($_POST['aksi'] == 'hapus') {
        jalankan("DELETE FROM kategori WHERE id_kategori = ?", 'i', $id);
        $pesan = 'Kategori dihapus. Barang di dalamnya menjadi tanpa kategori.';
    } else {
        $nama = trim($_POST['nama']);
        $deskripsi = trim($_POST['deskripsi']);
        if ($nama == '') {
            $error = 'Nama kategori wajib diisi.';
        } elseif ($id == 0) {
            jalankan("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)", 'ss', $nama, $deskripsi);
            $pesan = 'Kategori berhasil ditambahkan.';
        } else {
            jalankan("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?", 'ssi', $nama, $deskripsi, $id);
            $pesan = 'Kategori berhasil diubah.';
        }
    }
}

// Kalau ada ?edit=ID, isi form dengan data kategori itu
$edit = null;
if (isset($_GET['edit'])) {
    $edit = ambilSatu("SELECT * FROM kategori WHERE id_kategori = " . (int)$_GET['edit']);
}
$daftar = ambilSemua("SELECT k.*, COUNT(p.id_barang) AS jumlah FROM kategori k LEFT JOIN produk p ON p.id_kategori = k.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori");

$judul = 'Kategori';
$subjudul = 'Kelola kategori barang';
$aktif = 'kategori';
include 'includes/header.php';
?>
<?php if ($pesan): ?><div class="alert alert-ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="grid-2">
    <div class="card">
        <h3>Daftar kategori</h3>
        <?php foreach ($daftar as $k): ?>
            <a class="baris <?= ($edit && $edit['id_kategori'] == $k['id_kategori']) ? 'pilih' : '' ?>" href="kategori.php?edit=<?= $k['id_kategori'] ?>">
                <div class="isi"><b><?= e($k['nama_kategori']) ?></b><small><?= e($k['deskripsi'] ?: 'Tanpa deskripsi') ?></small></div>
                <span><?= $k['jumlah'] ?> barang</span>
            </a>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><p class="kosong">Belum ada kategori.</p><?php endif; ?>
    </div>

    <div class="card">
        <h3><?= $edit ? 'Ubah kategori' : 'Tambah kategori' ?></h3>
        <form method="post">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= $edit ? $edit['id_kategori'] : 0 ?>">
            <label>Nama kategori</label>
            <input type="text" name="nama" value="<?= e($edit['nama_kategori'] ?? '') ?>" placeholder="Contoh: Snack">
            <label>Deskripsi (boleh kosong)</label>
            <input type="text" name="deskripsi" value="<?= e($edit['deskripsi'] ?? '') ?>">
            <br><br>
            <button class="btn btn-gelap btn-full" type="submit">Simpan kategori</button>
        </form>
        <?php if ($edit): ?>
            <br>
            <form method="post" onsubmit="return confirm('Hapus kategori ini?')">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= $edit['id_kategori'] ?>">
                <button class="btn btn-merah btn-full" type="submit">Hapus kategori</button>
            </form>
            <p class="kanan"><a href="kategori.php">Batal, tambah baru</a></p>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
