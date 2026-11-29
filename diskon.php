<?php
// Kelola kode diskon (owner): tambah, ubah, hapus
include 'config/koneksi.php';
cekLogin('owner');

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];

    if ($_POST['aksi'] == 'hapus') {
        // Riwayat transaksi tetap aman: kode diskonnya sudah disalin ke tabel transaksi
        jalankan("DELETE FROM diskon WHERE id_diskon = ?", 'i', $id);
        $pesan = 'Kode diskon berhasil dihapus.';
    } else {
        $kode  = strtoupper(trim($_POST['kode_diskon']));
        $nama  = trim($_POST['nama_diskon']);
        $tipe  = $_POST['tipe'];
        $nilai = $_POST['nilai'];
        $minBelanja = $_POST['min_belanja'] === '' ? 0 : $_POST['min_belanja'];
        $minItem    = $_POST['min_item'] === '' ? 0 : $_POST['min_item'];
        $maks       = $_POST['maks_diskon'] === '' ? 0 : $_POST['maks_diskon'];
        $mulai    = $_POST['tanggal_mulai'] ?: null;       // kosong = tanpa batas
        $berakhir = $_POST['tanggal_berakhir'] ?: null;
        $status   = $_POST['status'];

        // Validasi
        if (!preg_match('/^[A-Z0-9]{3,30}$/', $kode)) {
            $error = 'Kode diskon 3-30 karakter, hanya huruf dan angka (tanpa spasi).';
        } elseif ($nama == '') {
            $error = 'Nama diskon wajib diisi.';
        } elseif (!in_array($tipe, ['persen', 'nominal'])) {
            $error = 'Jenis diskon tidak valid.';
        } elseif (!is_numeric($nilai) || $nilai <= 0) {
            $error = 'Nilai diskon harus lebih dari 0.';
        } elseif ($tipe == 'persen' && $nilai > 100) {
            $error = 'Diskon persen maksimal 100.';
        } elseif (!is_numeric($minBelanja) || $minBelanja < 0 || !is_numeric($maks) || $maks < 0) {
            $error = 'Minimal belanja dan diskon maksimal tidak boleh negatif.';
        } elseif (!ctype_digit((string)$minItem)) {
            $error = 'Minimal item harus berupa angka 0 atau lebih.';
        } elseif ($mulai && $berakhir && $berakhir < $mulai) {
            $error = 'Tanggal berakhir tidak boleh sebelum tanggal mulai.';
        } elseif (!in_array($status, ['aktif', 'nonaktif'])) {
            $error = 'Status tidak valid.';
        } elseif (hasilSemua(jalankan("SELECT id_diskon FROM diskon WHERE kode_diskon = ? AND id_diskon <> ?", 'si', $kode, $id))) {
            $error = 'Kode diskon sudah dipakai, gunakan kode lain.';
        }

        if (!$error) {
            if ($id == 0) {
                jalankan("INSERT INTO diskon (kode_diskon, nama_diskon, tipe, nilai, min_belanja, min_item, maks_diskon, tanggal_mulai, tanggal_berakhir, status)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", 'sssddidsss',
                          $kode, $nama, $tipe, $nilai, $minBelanja, $minItem, $maks, $mulai, $berakhir, $status);
                $pesan = 'Kode diskon berhasil ditambahkan.';
            } else {
                jalankan("UPDATE diskon SET kode_diskon = ?, nama_diskon = ?, tipe = ?, nilai = ?, min_belanja = ?, min_item = ?, maks_diskon = ?,
                          tanggal_mulai = ?, tanggal_berakhir = ?, status = ? WHERE id_diskon = ?", 'sssddidsssi',
                          $kode, $nama, $tipe, $nilai, $minBelanja, $minItem, $maks, $mulai, $berakhir, $status, $id);
                $pesan = 'Kode diskon berhasil diubah.';
            }
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = ambilSatu("SELECT * FROM diskon WHERE id_diskon = " . (int)$_GET['edit']);
}
// Nama kolom input sama dengan nama kolom database, jadi kalau validasi gagal, isian user tetap terjaga
$isi = $error ? $_POST : ($edit ?: []);

$daftar = ambilSemua("SELECT * FROM diskon ORDER BY id_diskon DESC");

// Status yang tampil di daftar (memperhitungkan tanggal)
function statusDiskon($d) {
    $hariIni = date('Y-m-d');
    if ($d['status'] != 'aktif') return ['Nonaktif', 'badge-abu'];
    if ($d['tanggal_berakhir'] && $hariIni > $d['tanggal_berakhir']) return ['Kedaluwarsa', 'badge-merah'];
    if ($d['tanggal_mulai'] && $hariIni < $d['tanggal_mulai']) return ['Belum mulai', 'badge-abu'];
    return ['Aktif', ''];
}

$judul = 'Diskon';
$subjudul = 'Kelola kode voucher dan syarat pemakaiannya';
$aktif = 'diskon';
include 'includes/header.php';
?>
<?php if ($pesan): ?><div class="alert alert-ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="grid-2" style="grid-template-columns: 1.3fr 1fr">
    <div class="card">
        <h3>Daftar kode diskon</h3>
        <?php foreach ($daftar as $d): list($teksStatus, $kelasStatus) = statusDiskon($d);
            $nilaiTeks = $d['tipe'] == 'persen' ? (float)$d['nilai'] . '%' . ($d['maks_diskon'] > 0 ? ' (maks ' . rupiah($d['maks_diskon']) . ')' : '') : rupiah($d['nilai']);
            $syarat = [];
            if ($d['min_belanja'] > 0) $syarat[] = 'min. belanja ' . rupiah($d['min_belanja']);
            if ($d['min_item'] > 0) $syarat[] = 'min. ' . $d['min_item'] . ' item';
            $masa = ($d['tanggal_mulai'] || $d['tanggal_berakhir'])
                ? ($d['tanggal_mulai'] ? date('d/m/Y', strtotime($d['tanggal_mulai'])) : '...') . ' s/d ' . ($d['tanggal_berakhir'] ? date('d/m/Y', strtotime($d['tanggal_berakhir'])) : '...')
                : 'Tanpa batas waktu';
        ?>
            <a class="baris <?= ($edit && $edit['id_diskon'] == $d['id_diskon']) ? 'pilih' : '' ?>" href="diskon.php?edit=<?= $d['id_diskon'] ?>">
                <div class="isi">
                    <b><?= e($d['kode_diskon']) ?></b> <span class="badge <?= $kelasStatus ?>"><?= $teksStatus ?></span>
                    <small><?= e($d['nama_diskon']) ?></small>
                    <small>Potongan <?= $nilaiTeks ?> · <?= $syarat ? implode(', ', $syarat) : 'tanpa syarat pesanan' ?> · <?= $masa ?></small>
                </div>
            </a>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><p class="kosong">Belum ada kode diskon.</p><?php endif; ?>
    </div>

    <div class="card">
        <h3><?= $edit ? 'Ubah kode diskon' : 'Tambah kode diskon' ?></h3>
        <form method="post">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= $edit ? $edit['id_diskon'] : 0 ?>">

            <label>Kode diskon (yang diketik kasir)</label>
            <input type="text" name="kode_diskon" value="<?= e($isi['kode_diskon'] ?? '') ?>" placeholder="Contoh: HEMAT10" style="text-transform:uppercase">
            <label>Nama / keterangan</label>
            <input type="text" name="nama_diskon" value="<?= e($isi['nama_diskon'] ?? '') ?>" placeholder="Contoh: Diskon 10% belanja min. Rp 20.000">

            <div class="form-2">
                <div>
                    <label>Jenis potongan</label>
                    <select name="tipe">
                        <option value="persen" <?= ($isi['tipe'] ?? '') == 'persen' ? 'selected' : '' ?>>Persen (%)</option>
                        <option value="nominal" <?= ($isi['tipe'] ?? '') == 'nominal' ? 'selected' : '' ?>>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label>Nilai potongan</label>
                    <input type="number" name="nilai" step="any" min="0" value="<?= e($isi['nilai'] ?? '') ?>" placeholder="10 atau 5000">
                </div>
                <div>
                    <label>Minimal belanja (Rp)</label>
                    <input type="number" name="min_belanja" min="0" value="<?= e($isi['min_belanja'] ?? '') ?>" placeholder="0 = tanpa syarat">
                </div>
                <div>
                    <label>Minimal jumlah item</label>
                    <input type="number" name="min_item" min="0" value="<?= e($isi['min_item'] ?? '') ?>" placeholder="0 = tanpa syarat">
                </div>
                <div>
                    <label>Diskon maksimal (Rp)</label>
                    <input type="number" name="maks_diskon" min="0" value="<?= e($isi['maks_diskon'] ?? '') ?>" placeholder="0 = tanpa batas">
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif" <?= ($isi['status'] ?? '') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= ($isi['status'] ?? '') == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label>Berlaku mulai</label>
                    <input type="date" name="tanggal_mulai" value="<?= e($isi['tanggal_mulai'] ?? '') ?>">
                </div>
                <div>
                    <label>Berlaku sampai</label>
                    <input type="date" name="tanggal_berakhir" value="<?= e($isi['tanggal_berakhir'] ?? '') ?>">
                </div>
            </div>
            <p class="abu kecil" style="margin-top:10px">Diskon maksimal hanya berlaku untuk jenis persen. Tanggal boleh dikosongkan.</p>
            <br>
            <button class="btn btn-gelap btn-full" type="submit">Simpan kode diskon</button>
        </form>
        <?php if ($edit): ?>
            <br>
            <form method="post" onsubmit="return confirm('Hapus kode diskon ini?')">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= $edit['id_diskon'] ?>">
                <button class="btn btn-merah btn-full" type="submit">Hapus kode diskon</button>
            </form>
            <p class="kanan"><a href="diskon.php">Batal, tambah baru</a></p>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
