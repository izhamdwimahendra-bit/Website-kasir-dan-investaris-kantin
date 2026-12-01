# 🍜 Kantin POS — Sistem Kasir dan Inventaris Kantin Sekolah

Aplikasi web kasir (Point of Sale) untuk kantin sekolah. Kasir bisa melayani transaksi dengan cepat, dan owner bisa mengelola barang, stok, kode diskon, serta memantau penjualan.

Dibuat dengan **HTML, CSS, JavaScript, PHP (native)**, dan **MySQL**.

🔗 **Demo online:** [website-inventaris-kantin.free.nf](https://website-inventaris-kantin.free.nf/login.php)

> ⚠️ **Penting:** project ini memakai PHP dan MySQL, jadi **tidak bisa berjalan di GitHub Pages**. Jalankan lewat XAMPP (lokal) atau hosting yang mendukung PHP + MySQL. Lihat bagian [Cara Menjalankan](#-cara-menjalankan).

---

## 🌐 Demo Online

Website sudah di-hosting dan bisa dicoba langsung:

**👉 https://website-inventaris-kantin.free.nf/login.php**

- Belum punya akun? Klik **Daftar** di halaman login untuk membuat akun kasir.
- Hosting gratis kadang lambat atau sempat tidak bisa dibuka. Kalau begitu, coba lagi beberapa saat kemudian.

---

## ✨ Fitur

### 👤 Semua pengguna
- Login, logout, dan **register** (akun baru otomatis berperan *pegawai*)
- **Profil**: ganti foto profil, ubah nama dan username, ubah kata sandi
- Pembatasan akses halaman berdasarkan role (owner dan pegawai)

### 🧾 Kasir (role: pegawai)
- Daftar barang dengan foto, stok, dan harga, bisa difilter per kategori
- Keranjang belanja: tambah, kurangi, dan hapus barang (dibatasi stok)
- **Voucher diskon**: kasir mengetik kode, sistem langsung mengecek syarat dan menghitung potongan
- Hitung subtotal, diskon, total, dan kembalian otomatis
- Stok berkurang otomatis setelah transaksi berhasil
- Cetak struk / nota

### 📊 Owner
- **Dashboard**: pendapatan hari ini dan total, jumlah transaksi, total stok, grafik penjualan, barang terlaris, dan peringatan stok menipis
- **Barang**: tambah, lihat, ubah, hapus, kelola stok, dan upload foto
- **Kategori**: tambah, ubah, hapus
- **Diskon**: kelola kode voucher (persen atau nominal, minimal belanja, minimal item, diskon maksimal, masa berlaku, status aktif/nonaktif)
- **Riwayat transaksi**: rekap per hari, detail pesanan, pencarian berdasarkan kode atau tanggal, dan lihat struk

---

## 🛠️ Teknologi

| Bagian | Yang dipakai |
|---|---|
| Frontend | HTML, CSS, JavaScript (tanpa framework) |
| Backend | PHP native (`mysqli`, prepared statement) |
| Database | MySQL / MariaDB |
| Server lokal | XAMPP |

---

## 📁 Struktur Folder

```
kantin/
├── config/
│   └── koneksi.php          # koneksi database, session, dan fungsi bantu
├── includes/                # potongan layout (header/footer)
├── assets/
│   ├── css/style.css        # seluruh tampilan
│   ├── js/kasir.js          # logika halaman kasir
│   └── img/                 # (opsional) login.jpg untuk gambar halaman login
├── uploads/                 # foto barang dan foto profil
├── login.php  register.php  logout.php  index.php
├── kasir.php  cek_diskon.php  proses_transaksi.php  struk.php
├── dashboard.php  barang.php  kategori.php  diskon.php  riwayat.php
├── profil.php
├── db_kantin.sql            # database lengkap
├── update_diskon.sql        # tambahan untuk database lama (fitur diskon)
└── update_profil.sql        # tambahan untuk database lama (foto profil)
```

---

## 🚀 Cara Menjalankan

### Opsi 1: Lokal dengan XAMPP (disarankan)

1. Download project ini (**Code → Download ZIP**), lalu ekstrak.
2. Salin foldernya ke `C:\xampp\htdocs\` dan pastikan namanya `kantin`.
3. Buka XAMPP, lalu **Start** *Apache* dan *MySQL*.
4. Buka `http://localhost/phpmyadmin`:
   - Buat database baru bernama **`db_kantin`**.
   - Pilih database tersebut, buka tab **Import**, lalu pilih file **`db_kantin.sql`**.
5. Buka **http://localhost/kantin/** di browser.

> Kalau username atau password MySQL kamu berbeda dari bawaan XAMPP, ubah di `config/koneksi.php`:
> ```php
> $koneksi = mysqli_connect('localhost', 'root', '', 'db_kantin');
> ```

### Opsi 2: Hosting PHP + MySQL

1. Buat database MySQL di panel hosting, lalu import `db_kantin.sql`.
2. Upload semua file ke folder website (biasanya `htdocs` atau `public_html`).
3. Ubah `config/koneksi.php` sesuai host, nama database, username, dan password dari hosting.
4. Pastikan folder `uploads/` bisa ditulis supaya upload foto berfungsi.

### Sudah punya database lama?

Jangan import ulang. Jalankan file berikut di tab **SQL** phpMyAdmin (sekali saja, urut):

1. `update_diskon.sql` → menambah fitur kode diskon
2. `update_profil.sql` → menambah kolom foto profil

---

## 🔐 Akun dan Role

| Role | Cara mendapatkan akun |
|---|---|
| **Pegawai (kasir)** | Daftar lewat halaman **Register** |
| **Owner** | Daftar dulu, lalu ubah kolom `role` di tabel `users` menjadi `owner` lewat phpMyAdmin |

```sql
UPDATE users SET role = 'owner' WHERE username = 'namauser';
```

Halaman register sengaja hanya membuat akun pegawai supaya tidak ada yang bisa mendaftar sebagai owner.

---

## 🎟️ Kode Diskon Contoh

| Kode | Potongan | Syarat |
|---|---|---|
| `HEMAT10` | 10% (maks. Rp 10.000) | Belanja minimal Rp 20.000 |
| `POTONG5K` | Rp 5.000 | Belanja minimal Rp 30.000 |
| `RAME3` | Rp 3.000 | Beli minimal 3 item |
| `LIBUR20` | 20% | Sudah berakhir (contoh kode kedaluwarsa) |

Owner bisa menambah dan mengubah kode di menu **Diskon**.

---

## 🗄️ Database `db_kantin`

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna (nama, username, hash password, role, foto) |
| `kategori` | Kategori barang |
| `produk` | Data barang: harga, stok, foto, kategori |
| `diskon` | Kode voucher dan syarat pemakaiannya |
| `transaksi` | Satu baris per struk: kasir, tanggal, diskon, total, bayar, kembalian |
| `transaksi_detail` | Isi tiap struk: barang, jumlah, harga satuan |

Relasi utama: `kategori → produk`, `users → transaksi`, `diskon → transaksi`, `transaksi → transaksi_detail ← produk`.

---

## 🔒 Keamanan

- Query memakai **prepared statement** (mencegah SQL Injection)
- Output diamankan dengan `htmlspecialchars` (mencegah XSS)
- Kata sandi disimpan dengan **`password_hash`**, tidak pernah dalam bentuk asli
- Harga, stok, dan diskon **dihitung ulang di server** saat transaksi, sehingga tidak bisa dimanipulasi dari browser
- Transaksi memakai **database transaction**: semua data tersimpan atau dibatalkan semua
- Upload foto divalidasi (format, ukuran maksimal 2 MB, dan isi file)

---

## 🖼️ Tampilan

Tambahkan screenshot di sini, misalnya dengan menaruh gambar di folder `docs/` lalu menautkannya:

```md
![Halaman Login](docs/login.png)
![Halaman Kasir](docs/kasir.png)
![Dashboard Owner](docs/dashboard.png)
```

---

## 👨‍💻 Pembuat

Dibuat oleh **Izham Dwi Mahendra** sebagai project Sistem Kasir dan Inventaris Kantin Sekolah.
