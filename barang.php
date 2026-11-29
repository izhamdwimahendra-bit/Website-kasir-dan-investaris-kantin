<?php
// Kelola barang: tambah, ubah (termasuk stok), hapus, upload foto
include 'config/koneksi.php';
cekLogin('owner');

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];

    if ($_POST['aksi'] == 'hapus') {
        try {
            jalankan("DELETE FROM produk WHERE id_barang = ?", 'i', $id);
            $pesan = 'Barang berhasil dihapus.';
        } catch (mysqli_sql_exception $ex) {
            // Gagal karena barang sudah tercatat di transaksi
            $error = 'Barang tidak bisa dihapus karena sudah ada di riwayat transaksi. Ubah stoknya menjadi 0 saja.';
        }
    } else {
        $nama     = trim($_POST['nama']);
        $kategori = $_POST['kategori'] === '' ? null : (int)$_POST['kategori'];
        $harga    = $_POST['harga'];
        $stok     = $_POST['stok'];
        $foto     = $_POST['foto_lama'];

        // Validasi
        if ($nama == '') {
            $error = 'Nama barang wajib diisi.';
        } elseif (!is_numeric($harga) || $harga <= 0) {
            $error = 'Harga harus berupa angka lebih dari 0.';
        } elseif (!ctype_digit((string)$stok)) {
            $error = 'Stok harus berupa angka 0 atau lebih.';
        }

        // Upload foto (kalau ada)
        if (!$error && !empty($_FILES['foto']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $error = 'Foto harus berformat JPG, PNG, atau WEBP.';
            } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 2 MB.';
            } else {
                $foto = 'barang_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
            }
        }

        if (!$error) {
            if ($id == 0) {
                jalankan("INSERT INTO produk (id_kategori, nama_barang, harga, stok, foto) VALUES (?, ?, ?, ?, ?)",
                         'isdis', $kategori, $nama, $harga, $stok, $foto);
                $pesan = 'Barang berhasil ditambahkan.';
            } else {
                jalankan("UPDATE produk SET id_kategori = ?, nama_barang = ?, harga = ?, stok = ?, foto = ? WHERE id_barang = ?",
                         'isdisi', $kategori, $nama, $harga, $stok, $foto, $id);
                $pesan = 'Barang berhasil diubah.';
            }
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = ambilSatu("SELECT * FROM produk WHERE id_barang = " . (int)$_GET['edit']);
}
$kategori = ambilSemua("SELECT k.*, COUNT(p.id_barang) AS jumlah FROM kategori k LEFT JOIN produk p ON p.id_kategori = k.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori");
$filter = (int)($_GET['kategori'] ?? 0);   // 0 = semua
$where = $filter ? "WHERE p.id_kategori = $filter" : '';
$produk = ambilSemua("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON k.id_kategori = p.id_kategori $where ORDER BY p.nama_barang");
$totalProduk = ambilSatu("SELECT COUNT(*) AS n FROM produk")['n'];

$judul = 'Barang';
$subjudul = 'Kelola data barang dan stok';
$aktif = 'barang';
include 'includes/header.php';
?>
<?php if ($pesan): ?><div class="alert alert-ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="tab">
    <a href="barang.php" class="<?= $filter == 0 ? 'aktif' : '' ?>">Semua (<?= $totalProduk ?>)</a>
    <?php foreach ($kategori as $k): ?>
        <a href="barang.php?kategori=<?= $k['id_kategori'] ?>" class="<?= $filter == $k['id_kategori'] ? 'aktif' : '' ?>"><?= e($k['nama_kategori']) ?> (<?= $k['jumlah'] ?>)</a>
    <?php endforeach; ?>
    <a href="kategori.php">+ Kelola kategori</a>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Daftar produk</h3>
        <?php foreach ($produk as $p): $url = fotoUrl($p['foto']); ?>
            <a class="baris <?= ($edit && $edit['id_barang'] == $p['id_barang']) ? 'pilih' : '' ?>" href="barang.php?edit=<?= $p['id_barang'] ?>&kategori=<?= $filter ?>">
                <?php if ($url): ?><img class="thumb" src="<?= e($url) ?>" alt=""><?php else: ?><div class="thumb"><?= e(substr($p['nama_barang'], 0, 1)) ?></div><?php endif; ?>
                <div class="isi"><b><?= e($p['nama_barang']) ?></b><small><?= e($p['nama_kategori'] ?? 'Tanpa kategori') ?> · Stok <?= $p['stok'] ?></small></div>
                <b><?= rupiah($p['harga']) ?></b>
            </a>
        <?php endforeach; ?>
        <?php if (!$produk): ?><p class="kosong">Belum ada barang di kategori ini.</p><?php endif; ?>
    </div>

    <div class="card">
        <h3><?= $edit ? 'Ubah barang' : 'Tambah barang' ?></h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= $edit ? $edit['id_barang'] : 0 ?>">
            <input type="hidden" name="foto_lama" value="<?= e($edit['foto'] ?? '') ?>">

            <label>Nama barang</label>
            <input type="text" name="nama" value="<?= e($edit['nama_barang'] ?? '') ?>" placeholder="Contoh: Nasi Goreng">
            <label>Kategori</label>
            <select name="kategori">
                <option value="">- Tanpa kategori -</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= ($edit && $edit['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="1" value="<?= $edit ? (int)$edit['harga'] : '' ?>">
            <label>Stok</label>
            <input type="number" name="stok" min="0" value="<?= $edit ? $edit['stok'] : 0 ?>">
            <label>Foto (JPG/PNG, maks 2 MB)</label>
            <input type="file" name="foto" accept="image/*">
            <br><br>
            <button class="btn btn-gelap btn-full" type="submit">Simpan barang</button>
        </form>
        <?php if ($edit): ?>
            <br>
            <form method="post" onsubmit="return confirm('Hapus barang ini?')">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= $edit['id_barang'] ?>">
                <button class="btn btn-merah btn-full" type="submit">Hapus barang</button>
            </form>
            <p class="kanan"><a href="barang.php">Batal, tambah baru</a></p>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
