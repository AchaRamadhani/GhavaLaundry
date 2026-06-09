CREATE DATABASE IF NOT EXISTS `ghava_laundry_acha`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ghava_laundry_acha`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `admin_username_unique` (`username`),
  UNIQUE KEY `admin_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `paket_laundry` (
  `id_paket` varchar(50) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga_per_kg` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_paket`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi` (
  `no_nota` varchar(20) NOT NULL,
  `id_pelanggan` varchar(50) NOT NULL,
  `id_admin` varchar(50) NOT NULL,
  `tanggal_masuk` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL,
  `status_cucian` enum('Antrean','Diproses','Dicuci','Dikeringkan','Disetrika','Selesai','Diambil') NOT NULL DEFAULT 'Antrean',
  `total_harga` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`no_nota`),
  KEY `transaksi_id_pelanggan_foreign` (`id_pelanggan`),
  KEY `transaksi_id_admin_foreign` (`id_admin`),
  CONSTRAINT `transaksi_id_admin_foreign` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id_detail` varchar(50) NOT NULL,
  `no_nota` varchar(20) NOT NULL,
  `id_paket` varchar(50) NOT NULL,
  `berat` double NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_detail`),
  KEY `detail_transaksi_no_nota_foreign` (`no_nota`),
  KEY `detail_transaksi_id_paket_foreign` (`id_paket`),
  CONSTRAINT `detail_transaksi_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_laundry` (`id_paket`) ON DELETE CASCADE,
  CONSTRAINT `detail_transaksi_no_nota_foreign` FOREIGN KEY (`no_nota`) REFERENCES `transaksi` (`no_nota`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`, `email`) VALUES
('ADM001', 'admin', 'admin123', 'Admin Ghava Laundry', 'admin@ghavalaundry.local');

INSERT IGNORE INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_telp`) VALUES
('PLG001', 'Andi Khairunnisa', '081234567890'),
('PLG002', 'Nur Aisyah', '082345678901');

INSERT IGNORE INTO `paket_laundry` (`id_paket`, `nama_paket`, `harga_per_kg`) VALUES
('PKT001', 'Cuci Kering', 7000.00),
('PKT002', 'Cuci Setrika', 10000.00),
('PKT003', 'Express', 15000.00);
