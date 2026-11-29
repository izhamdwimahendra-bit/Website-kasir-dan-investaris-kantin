-- Jalankan sekali di phpMyAdmin (tab SQL) pada database db_kantin yang SUDAH ada.
-- Isinya: menambah kolom foto profil di tabel users. Data lain tidak berubah.

ALTER TABLE `users` ADD COLUMN `foto` varchar(255) DEFAULT NULL AFTER `role`;
