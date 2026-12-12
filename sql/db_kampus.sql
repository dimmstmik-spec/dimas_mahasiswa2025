-- Database: db_kampus
-- Project: dimas_mahasiswa2025 (BAB 7 - Implementasi Penghapusan Data & Konfirmasi Pengguna)

CREATE DATABASE IF NOT EXISTS `db_kampus`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_kampus`;

CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id_mhs` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nim` VARCHAR(20) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `prodi` VARCHAR(100) NOT NULL,
  `angkatan` YEAR NOT NULL,
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Aktif, 0 = Soft Deleted (Arsip)',
  `deleted_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mhs`),
  UNIQUE KEY `uk_mahasiswa_nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal untuk pengujian CRUD & Penghapusan Data
INSERT INTO `mahasiswa` (`nim`, `nama`, `prodi`, `angkatan`, `status_aktif`, `deleted_at`) VALUES
('202501001', 'Dimas Pratama', 'Teknik Informatika', 2025, 1, NULL),
('202501002', 'Siti Nurhaliza', 'Sistem Informasi', 2025, 1, NULL),
('202501003', 'Budi Santoso', 'Teknik Informatika', 2024, 1, NULL),
('202501004', 'Ayu Lestari', 'Manajemen Informatika', 2025, 1, NULL),
('202501005', 'Rizky Ramadhan', 'Sistem Informasi', 2023, 1, NULL),
('202501006', 'Nadia Putri', 'Teknik Informatika', 2024, 0, '2025-01-15 10:30:00')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);
