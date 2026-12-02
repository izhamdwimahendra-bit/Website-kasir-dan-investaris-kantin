<div align="center">

# 🍜 Kantin POS

### Sistem Kasir dan Inventaris Kantin Sekolah

Kasir melayani transaksi lebih cepat, owner memantau stok dan penjualan lebih akurat.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

**[🌐 Coba Demo Online](https://website-inventaris-kantin.free.nf/login.php)**

</div>

---

## 📑 Daftar Isi

- [Demo dan Akun Login](#-demo-dan-akun-login)
- [Latar Belakang](#-latar-belakang)
- [Fitur](#-fitur)
- [Alur Transaksi](#-alur-transaksi)
- [Teknologi](#-teknologi)
- [Struktur Folder](#-struktur-folder)
- [Cara Menjalankan](#-cara-menjalankan)
- [Database](#-database)
- [Keamanan](#-keamanan)
- [Tampilan](#-tampilan)
- [Troubleshooting](#-troubleshooting)
- [Pembuat](#-pembuat)

---

## 🌐 Demo dan Akun Login

**👉 https://website-inventaris-kantin.free.nf/login.php**

Gunakan akun demo berikut untuk mencoba semua fitur:

| Role | Username | Password | Bisa mengakses |
|---|---|---|---|
| 👑 **Owner** | `Mahend` | `owner123` | Dashboard, Barang, Kategori, Diskon, Riwayat Transaksi, Profil |
| 🧾 **Kasir** | `Izham` | `kasir123` | Halaman Kasir (transaksi), Profil |

> ⚠️ Akun di atas **khusus untuk demo**. Jangan memasukkan data penting, dan jangan pakai password yang sama untuk akun lain.
> Mau akun sendiri? Klik **Daftar** di halaman login. Akun baru otomatis menjadi **kasir**.

**Kode diskon yang bisa dicoba di halaman kasir:**

| Kode | Potongan | Syarat |
|---|---|---|
| `HEMAT10` | 10% (maks. Rp 10.000) | Belanja minimal Rp 20.000 |
| `POTONG5K` | Rp 5.000 | Belanja minimal Rp 30.000 |
| `RAME3` | Rp 3.000 | Beli minimal 3 item |
| `LIBUR20` | 20% | Sudah berakhir, untuk mencoba pesan error |

> Hosting gratis kadang lambat atau sempat tidak bisa dibuka. Kalau begitu, coba lagi beberapa saat kemudian.

---

## 💡 Latar Belakang

Banyak kantin sekolah masih mencatat penjualan dan stok secara manual. Akibatnya stok sering selisih, hitungan total dan kembalian lambat atau salah, dan rekap penjualan sulit dibuat.

**Kantin POS** menyelesaikannya dengan sistem berbasis web:
- **Kasir** memilih barang, memakai voucher, dan mencetak struk dalam beberapa klik.
- **Owner** mengelola barang, stok, dan diskon, serta memantau laporan penjualan kapan saja.

---

## ✨ Fitur

### 👤 Semua pengguna
| Fitur | Keterangan |
|---|---|
| Login dan logout | Autentikasi dengan kata sandi ter-hash |
| Register | Akun baru otomatis berperan kasir |
| Profil | Ganti foto profil, ubah nama dan username, ubah kata sandi |
| Pembatasan akses | Setiap role hanya bisa membuka halaman miliknya |

### 🧾 Kasir
| Fitur | Keterangan |
|---|---|
| Katalog barang | Foto, harga, stok, dan filter per kategori |
| Keranjang | Tambah, kurangi, dan hapus barang (dibatasi stok) |
| Voucher diskon | Ketik kode, sistem mengecek syarat dan menghitung potongan |
| Pembayaran | Subtotal, diskon, total, dan kembalian dihitung otomatis |
| Stok otomatis | Stok berkurang setelah transaksi berhasil |
| Struk | Nota yang bisa langsung dicetak |

### 👑 Owner
| Fitur | Keterangan |
|---|---|
| Dashboard | Pendapatan hari ini dan total, jumlah transaksi, stok, grafik penjualan, barang terlaris, peringatan stok menipis |
| Barang | Tambah, lihat, ubah, hapus, kelola stok, dan upload foto |
| Kategori | Tambah, ubah, hapus |
| Diskon | Kode voucher persen atau nominal, minimal belanja, minimal item, diskon maksimal, masa berlaku, status |
| Riwayat transaksi | Rekap per hari, detail pesanan, pencarian kode atau tanggal, lihat struk |

---

## 🔄 Alur Transaksi

```mermaid
flowchart LR
    A[Login kasir] --> B[Pilih barang]
    B --> C[Keranjang]
    C --> D{Ada voucher?}
    D -- Ya --> E[Server cek kode dan syarat]
    D -- Tidak --> F[Isi uang bayar]
    E --> F
    F --> G[Proses pembayaran]
    G --> H[Simpan transaksi dan kurangi stok]
    H --> I[Cetak struk]
```

---

## 🛠️ Teknologi

| Bagian | Yang dipakai |
|---|---|
| Frontend | HTML, CSS, JavaScript (tanpa framework) |
| Backend | PHP native dengan `mysqli` dan prepared statement |
| Database | MySQL / MariaDB |
| Server lokal | XAMPP |
| Komunikasi kasir | `fetch` (AJAX) dengan data JSON |

---

## 📁 Struktur Folder

```
kantin/
├── config/
│   └── koneksi.php            # koneksi database, session, fungsi bantu
├── includes/                  # potongan layout (header dan footer)
├── assets/
│   ├── css/style.css          # seluruh tampilan
│   ├── js/kasir.js            # logika halaman kasir
│   └── img/                   # opsional: login.jpg untuk gambar halaman login
├── uploads/                   # foto barang dan foto profil
│
├── index.php                  # pengarah halaman sesuai role
├── login.php  register.php  logout.php
│
├── kasir.php                  # halaman kasir
├── cek_diskon.php             # cek kode diskon (AJAX)
├── proses_transaksi.php       # simpan transaksi (AJAX)
├── struk.php                  # nota cetak
│
├── dashboard.php  barang.php  kategori.php  diskon.php  riwayat.php   # halaman owner
├── profil.php                 # profil (owner dan kasir)
│
├── db_kantin.sql              # database lengkap
├── update_diskon.sql          # tambahan untuk database lama: fitur diskon
├── update_profil.sql          # tambahan untuk database lama: foto profil
└── akun_demo.sql              # akun owner_demo dan kasir_demo
```

---

## 🚀 Cara Menjalankan

> ⚠️ Project ini memakai **PHP dan MySQL**, jadi **tidak bisa berjalan di GitHub Pages**. Jalankan lewat XAMPP atau hosting yang mendukung PHP + MySQL.

### Opsi 1: Lokal dengan XAMPP

1. Download project (**Code → Download ZIP**) lalu ekstrak.
2. Salin foldernya ke `C:\xampp\htdocs\` dan pastikan namanya **`kantin`**.
3. Buka XAMPP, lalu **Start** *Apache* dan *MySQL*.
4. Buka `http://localhost/phpmyadmin`, lalu:
   - Buat database baru bernama **`db_kantin`**.
   - Buka tab **Import** dan pilih **`db_kantin.sql`**.
   - *(Opsional)* Import **`akun_demo.sql`** untuk mendapatkan akun demo.
5. Buka **http://localhost/kantin/** di browser.

Kalau username atau password MySQL berbeda dari bawaan XAMPP, ubah di `config/koneksi.php`:

```php
$koneksi = mysqli_connect('localhost', 'root', '', 'db_kantin');
```

### Opsi 2: Hosting PHP + MySQL

1. Buat database MySQL di panel hosting, lalu import `db_kantin.sql` (dan `akun_demo.sql` untuk akun demo).
2. Upload semua file ke folder website (`htdocs` atau `public_html`).
3. Ubah `config/koneksi.php` sesuai **host, nama database, username, dan password** dari hosting.
4. Pastikan folder `uploads/` bisa ditulis supaya upload foto berfungsi.

### Sudah punya database lama?

Jangan import ulang. Jalankan file berikut di tab **SQL** phpMyAdmin, sekali saja dan berurutan:

1. `update_diskon.sql` → menambah fitur kode diskon
2. `update_profil.sql` → menambah kolom foto profil
3. `akun_demo.sql` → menambah akun demo *(opsional)*

### Menjadikan sebuah akun sebagai Owner

Halaman Register hanya membuat akun kasir, supaya tidak ada yang bisa mendaftar sebagai owner. Untuk membuat owner, ubah role lewat phpMyAdmin:

```sql
UPDATE users SET role = 'owner' WHERE username = 'namauser';
```

---

## 🗄️ Database

Nama database: **`db_kantin`**

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna: nama, username, hash password, role, foto |
| `kategori` | Kategori barang |
| `produk` | Data barang: harga, stok, foto, kategori |
| `diskon` | Kode voucher dan syarat pemakaiannya |
| `transaksi` | Satu baris per struk: kasir, tanggal, diskon, total, bayar, kembalian |
| `transaksi_detail` | Isi tiap struk: barang, jumlah, harga satuan |

```mermaid
erDiagram
    KATEGORI ||--o{ PRODUK : memiliki
    USERS ||--o{ TRANSAKSI : melayani
    DISKON |o--o{ TRANSAKSI : dipakai
    TRANSAKSI ||--|{ TRANSAKSI_DETAIL : berisi
    PRODUK ||--o{ TRANSAKSI_DETAIL : terjual
```

---

## 🔒 Keamanan

| Ancaman | Penangkal |
|---|---|
| SQL Injection | Prepared statement di semua query yang memakai input user |
| XSS | Output diamankan dengan `htmlspecialchars` |
| Kata sandi bocor | Disimpan dengan `password_hash`, tidak pernah dalam bentuk asli |
| Akses sembarangan | Pengecekan login dan role di setiap halaman |
| Manipulasi harga atau diskon | Harga, stok, dan diskon dihitung ulang di server |
| Stok bentrok antar kasir | Database transaction dan `FOR UPDATE` |
| Upload berbahaya | Validasi format, ukuran maksimal 2 MB, dan isi file gambar |

---

## 🖼️ Tampilan

Taruh screenshot di folder `docs/` lalu sesuaikan nama file di bawah ini.

| Login | Kasir |
|---|---|
| ![Login](assets/img/Login.png) | ![Kasir](assets/img/Kasir.png) |

| Dashboard Owner | Barang |
|---|---|
| ![Dashboard](assets/img/Dashboard.png) | ![Barang](assets/img/Barang.png) |

| Riwayat Transaksi | Diskon |
|---|---|
| ![Riwayat](assets/img/Riwayat.png) | ![Diskon](assets/img/Diskon.png) |

---

## 🧰 Troubleshooting

| Masalah | Penyebab dan solusi |
|---|---|
| **Page not found** di GitHub Pages | GitHub Pages tidak menjalankan PHP. Pakai XAMPP atau hosting PHP. |
| **Koneksi database gagal** | Cek username, password, dan nama database di `config/koneksi.php`. Pastikan MySQL sudah *Start*. |
| Tabel atau kolom tidak ditemukan (`diskon`, `foto`) | Database belum diperbarui. Jalankan `update_diskon.sql` dan `update_profil.sql`. |
| Foto barang atau profil tidak tampil | Folder `uploads/` kosong atau tidak bisa ditulis. Salin foto ke folder itu dan cek permission-nya. |
| Gambar di halaman login berupa gradasi biru | Normal. Taruh foto di `assets/img/login.jpg` kalau ingin memakai gambar. |
| Tidak bisa login sebagai owner | Akun baru dari Register berperan kasir. Ubah role lewat phpMyAdmin atau pakai `akun_demo.sql`. |

---

## 👨‍💻 Pembuat

Dibuat oleh **Izham Dwi Mahendra** dari kelas XI PPLG 2 sebagai project Sistem Kasir dan Inventaris Kantin Sekolah.
