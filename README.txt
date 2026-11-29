CARA MENJALANKAN (XAMPP)
1. Salin folder "kantin" ke C:\xampp\htdocs\
2. Start Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin:
   - Database BELUM ada  : buat database "db_kantin" lalu Import file db_kantin.sql
   - Database SUDAH ada  : buka database db_kantin -> tab SQL -> jalankan isi update_diskon.sql
                           (kalau belum), lalu update_profil.sql (untuk fitur foto profil)
4. Salin foto produk lama (barang_xxx.jpg) ke folder uploads/ (opsional).
5. Buka http://localhost/kantin/

AKUN
- Owner : akun "Mahend" (password sesuai yang kamu buat sebelumnya)
- Kasir : daftar lewat halaman Daftar (otomatis jadi pegawai)
- Menjadikan akun sebagai owner: ubah kolom role di tabel users lewat phpMyAdmin.

KODE DISKON CONTOH (kasir bisa langsung coba)
- HEMAT10  : 10% (maks Rp 10.000), belanja min. Rp 20.000
- POTONG5K : potongan Rp 5.000, belanja min. Rp 30.000
- RAME3    : potongan Rp 3.000, beli min. 3 item
- LIBUR20  : sudah berakhir (untuk mencoba pesan error)
Owner bisa menambah/mengubah kode di menu "Diskon".

OPSIONAL: taruh foto di assets/img/login.jpg untuk gambar di halaman login.
Kalau password/username MySQL berbeda, ubah di config/koneksi.php.
