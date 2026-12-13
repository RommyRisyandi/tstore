-- Migration: Fitur Follow Toko, Diskon Produk, Voucher, Gratis Ongkir
-- Database: tstore

-- --------------------------------------------------------
-- Table: store_followers
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `store_followers` (
  `id_follow` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `id_toko` int(11) NOT NULL,
  `tanggal_follow` datetime NOT NULL,
  PRIMARY KEY (`id_follow`),
  UNIQUE KEY `uk_follow` (`id_pelanggan`,`id_toko`),
  KEY `fk_follow_pelanggan` (`id_pelanggan`),
  KEY `fk_follow_toko` (`id_toko`),
  CONSTRAINT `fk_follow_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  CONSTRAINT `fk_follow_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: product_discounts
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `product_discounts` (
  `id_diskon` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_toko` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_promo` varchar(255) NOT NULL,
  `jenis_diskon` enum('persentase','nominal') NOT NULL,
  `nilai_diskon` int(11) NOT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_berakhir` datetime NOT NULL,
  `kuota_produk` int(11) DEFAULT NULL,
  `status_promo` enum('aktif','terjadwal','berakhir','dinonaktifkan') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_diskon`),
  KEY `fk_diskon_user` (`id_user`),
  KEY `fk_diskon_toko` (`id_toko`),
  KEY `fk_diskon_produk` (`id_produk`),
  CONSTRAINT `fk_diskon_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `fk_diskon_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE CASCADE,
  CONSTRAINT `fk_diskon_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: vouchers
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id_voucher` int(11) NOT NULL AUTO_INCREMENT,
  `kode_voucher` varchar(50) NOT NULL,
  `nama_voucher` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_toko` int(11) DEFAULT NULL,
  `jenis_voucher` enum('diskon_persentase','diskon_nominal','gratis_ongkir') NOT NULL,
  `nilai_diskon` int(11) DEFAULT NULL,
  `minimum_pembelian` int(11) DEFAULT 0,
  `maksimum_potongan` int(11) DEFAULT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_berakhir` datetime NOT NULL,
  `kuota_keseluruhan` int(11) DEFAULT NULL,
  `batas_per_akun` int(11) DEFAULT 1,
  `status_voucher` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_voucher`),
  UNIQUE KEY `uk_kode_voucher` (`kode_voucher`),
  KEY `fk_voucher_user` (`id_user`),
  KEY `fk_voucher_toko` (`id_toko`),
  CONSTRAINT `fk_voucher_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  CONSTRAINT `fk_voucher_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: voucher_usages
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `voucher_usages` (
  `id_usage` int(11) NOT NULL AUTO_INCREMENT,
  `id_voucher` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `kode_transaksi` varchar(255) DEFAULT NULL,
  `nilai_potongan` int(11) NOT NULL DEFAULT 0,
  `tanggal_pakai` datetime NOT NULL,
  PRIMARY KEY (`id_usage`),
  KEY `fk_usage_voucher` (`id_voucher`),
  KEY `fk_usage_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_usage_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `vouchers` (`id_voucher`) ON DELETE CASCADE,
  CONSTRAINT `fk_usage_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: shipping_promotions
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `shipping_promotions` (
  `id_promo_ongkir` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_toko` int(11) DEFAULT NULL,
  `nama_promo` varchar(255) NOT NULL,
  `tipe_promo` enum('seller','platform') NOT NULL,
  `minimum_pembelian` int(11) DEFAULT 0,
  `maksimum_subsidi` int(11) NOT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_berakhir` datetime NOT NULL,
  `kuota_penggunaan` int(11) DEFAULT NULL,
  `status_promo` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_promo_ongkir`),
  KEY `fk_shipping_user` (`id_user`),
  KEY `fk_shipping_toko` (`id_toko`),
  CONSTRAINT `fk_shipping_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  CONSTRAINT `fk_shipping_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: order_discounts
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_discounts` (
  `id_order_diskon` int(11) NOT NULL AUTO_INCREMENT,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga_asli` int(11) NOT NULL,
  `harga_diskon` int(11) NOT NULL,
  `nilai_diskon` int(11) NOT NULL,
  `jenis_diskon` enum('produk','voucher') NOT NULL,
  `id_diskon_sumber` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id_order_diskon`),
  KEY `fk_order_diskon_transaksi` (`id_transaksi`),
  KEY `fk_order_diskon_produk` (`id_produk`),
  CONSTRAINT `fk_order_diskon_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_diskon_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: order_voucher_details
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_voucher_details` (
  `id_order_voucher` int(11) NOT NULL AUTO_INCREMENT,
  `id_transaksi` int(11) NOT NULL,
  `id_voucher` int(11) NOT NULL,
  `kode_voucher` varchar(50) NOT NULL,
  `nilai_potongan` int(11) NOT NULL,
  `jenis_voucher` enum('diskon_persentase','diskon_nominal','gratis_ongkir') NOT NULL,
  `subsidi_ongkir` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id_order_voucher`),
  KEY `fk_order_voucher_transaksi` (`id_transaksi`),
  KEY `fk_order_voucher_voucher` (`id_voucher`),
  CONSTRAINT `fk_order_voucher_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_voucher_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `vouchers` (`id_voucher`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
