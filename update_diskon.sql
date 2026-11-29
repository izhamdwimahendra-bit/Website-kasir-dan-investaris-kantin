-- Jalankan file ini di phpMyAdmin (tab SQL) pada database db_kantin yang SUDAH ada.
-- Isinya: membuat tabel diskon, menambah 2 kolom di tabel transaksi, dan 4 kode contoh.

CREATE TABLE `diskon` (
  `id_diskon` int(11) NOT NULL AUTO_INCREMENT,
  `kode_diskon` varchar(30) NOT NULL,
  `nama_diskon` varchar(100) NOT NULL,
  `tipe` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_item` int(11) NOT NULL DEFAULT 0,
  `maks_diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_berakhir` date DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id_diskon`),
  UNIQUE KEY `kode_diskon` (`kode_diskon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `transaksi`
  ADD COLUMN `id_diskon` int(11) DEFAULT NULL AFTER `tanggal_transaksi`,
  ADD COLUMN `kode_diskon` varchar(30) DEFAULT NULL AFTER `id_diskon`,
  ADD KEY `fk_transaksi_diskon` (`id_diskon`),
  ADD CONSTRAINT `fk_transaksi_diskon` FOREIGN KEY (`id_diskon`) REFERENCES `diskon` (`id_diskon`) ON DELETE SET NULL ON UPDATE CASCADE;

INSERT INTO `diskon` (`kode_diskon`, `nama_diskon`, `tipe`, `nilai`, `min_belanja`, `min_item`, `maks_diskon`, `tanggal_mulai`, `tanggal_berakhir`, `status`) VALUES
('HEMAT10', 'Diskon 10% untuk belanja minimal Rp 20.000', 'persen', 10.00, 20000.00, 0, 10000.00, '2026-11-01', '2026-12-31', 'aktif'),
('POTONG5K', 'Potongan Rp 5.000 untuk belanja minimal Rp 30.000', 'nominal', 5000.00, 30000.00, 0, 0.00, NULL, NULL, 'aktif'),
('RAME3', 'Potongan Rp 3.000 untuk pembelian minimal 3 item', 'nominal', 3000.00, 0.00, 3, 0.00, NULL, NULL, 'aktif'),
('LIBUR20', 'Diskon 20% (sudah berakhir, contoh kode kedaluwarsa)', 'persen', 20.00, 0.00, 0, 15000.00, '2026-10-01', '2026-10-31', 'aktif');
