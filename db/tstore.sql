-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 07:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `jenis_berita` varchar(20) NOT NULL,
  `judul_berita` varchar(255) NOT NULL,
  `slug_berita` varchar(255) NOT NULL,
  `keywords` text NOT NULL,
  `status_berita` varchar(20) NOT NULL,
  `keterangan` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_post` datetime NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gambar`
--

CREATE TABLE `gambar` (
  `id_gambar` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `judul_gambar` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gambar`
--

INSERT INTO `gambar` (`id_gambar`, `id_produk`, `judul_gambar`, `gambar`, `tanggal_update`) VALUES
(1, 1, 'gambar 2', '6-resep-minuman-dari-lidah-buaya-sehat-dan-menyegarkan.jpg', '2022-12-09 02:26:42'),
(2, 2, 'gambar depan', 'h525.png', '2023-01-26 00:51:18');

-- --------------------------------------------------------

--
-- Table structure for table `header_transaksi`
--

CREATE TABLE `header_transaksi` (
  `id_header_transaksi` int(11) NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `alamat` varchar(300) DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `jumlah_transaksi` int(11) NOT NULL,
  `status_bayar` varchar(20) NOT NULL,
  `jumlah_bayar` int(11) DEFAULT NULL,
  `rekening_pembayaran` varchar(255) DEFAULT NULL,
  `rekening_pelanggan` varchar(255) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `id_rekening` int(11) DEFAULT NULL,
  `tanggal_bayar` varchar(255) DEFAULT NULL,
  `nama_bank` varchar(255) DEFAULT NULL,
  `tanggal_post` datetime NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `header_transaksi`
--

INSERT INTO `header_transaksi` (`id_header_transaksi`, `kode_transaksi`, `id_pelanggan`, `nama_pelanggan`, `email`, `telepon`, `alamat`, `id_user`, `tanggal_transaksi`, `jumlah_transaksi`, `status_bayar`, `jumlah_bayar`, `rekening_pembayaran`, `rekening_pelanggan`, `bukti_bayar`, `id_rekening`, `tanggal_bayar`, `nama_bank`, `tanggal_post`, `tanggal_update`) VALUES
(1, '26012023LG3DOP5E', 1, 'Andi Rommy Rizky Risyandi', 'andirommy5@gmail.com', '089516842246', 'Jl.Rawasari No.41 Singkawang Tengah', 0, '2023-01-26 00:00:00', 3600000, 'Belum', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-01-26 02:14:55', '2023-01-26 01:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `slug_kategori` varchar(255) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `urutan` int(11) DEFAULT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `slug_kategori`, `nama_kategori`, `urutan`, `tanggal_update`) VALUES
(1, 'baju', 'Baju', 1, '2022-12-09 01:59:30'),
(2, 'elektronik', 'Elektronik', 2, '2023-01-26 00:46:55'),
(3, 'spare-part', 'Spare Part', 3, '2023-01-26 00:47:16'),
(4, 'peralatan-dapur', 'Peralatan Dapur', 4, '2023-01-26 00:47:33'),
(5, 'jasa', 'Jasa', 5, '2026-12-06 06:40:21'),
(6, 'makanan', 'Makanan', 6, '2026-12-06 06:41:03'),
(7, 'minuman', 'Minuman', 7, '2026-12-06 06:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `konfigurasi`
--

CREATE TABLE `konfigurasi` (
  `id_konfigurasi` int(11) NOT NULL,
  `namaweb` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `metatext` text DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `alamat` varchar(300) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `rekening_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_update` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konfigurasi`
--

INSERT INTO `konfigurasi` (`id_konfigurasi`, `namaweb`, `tagline`, `email`, `website`, `keywords`, `metatext`, `telepon`, `alamat`, `facebook`, `instagram`, `deskripsi`, `logo`, `icon`, `rekening_pembayaran`, `tanggal_update`) VALUES
(1, 'T-Store Singkawang', '#tstoresingkawang', 'andirommy5@gmail.com', 't-storesingkawang.com', 'tstore singkawang', 'tstore', '089516842246', 'Jl.Condong', 'T-Store Singkawang', 'T-Store Singkawang', 'selamat datang di toko T-Store Singkawang', 'Logo_T-Store_dengan_Swoosh_Dinamis.png', 'Logo_T-Store_dengan_Swoosh_Dinamis1.png', '2025164981', '2026-12-06 06:34:22');

-- --------------------------------------------------------

--
-- Table structure for table `order_discounts`
--

CREATE TABLE `order_discounts` (
  `id_order_diskon` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga_asli` int(11) NOT NULL,
  `harga_diskon` int(11) NOT NULL,
  `nilai_diskon` int(11) NOT NULL,
  `jenis_diskon` enum('produk','voucher') NOT NULL,
  `id_diskon_sumber` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_voucher_details`
--

CREATE TABLE `order_voucher_details` (
  `id_order_voucher` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_voucher` int(11) NOT NULL,
  `kode_voucher` varchar(50) NOT NULL,
  `nilai_potongan` int(11) NOT NULL,
  `jenis_voucher` enum('diskon_persentase','diskon_nominal','gratis_ongkir') NOT NULL,
  `subsidi_ongkir` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `status_pelanggan` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(64) NOT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `alamat` varchar(300) DEFAULT NULL,
  `tanggal_daftar` datetime NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `id_user`, `status_pelanggan`, `nama_pelanggan`, `email`, `password`, `telepon`, `alamat`, `tanggal_daftar`, `tanggal_update`) VALUES
(1, 0, 'Pending', 'Andi Rommy Rizky Risyandi', 'andirommy5@gmail.com', '$2y$10$91YvX5X1Rk0jaw8KpL7n4u/MD34hlYr3DAgmMO9QlMiHdBNzsvJ.i', '089516842246', 'Jl.Rawasari No.41 Singkawang Tengah', '2022-12-09 02:47:49', '2026-12-05 05:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `product_discounts`
--

CREATE TABLE `product_discounts` (
  `id_diskon` int(11) NOT NULL,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_discounts`
--

INSERT INTO `product_discounts` (`id_diskon`, `id_user`, `id_toko`, `id_produk`, `nama_promo`, `jenis_diskon`, `nilai_diskon`, `tanggal_mulai`, `tanggal_berakhir`, `kuota_produk`, `status_promo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, 'Diskon 30%', 'nominal', 30000, '2026-12-06 00:00:00', '2026-12-07 23:59:59', NULL, 'aktif', '2026-12-06 08:31:02', '2026-12-13 06:00:55'),
(2, 3, 1, 3, 'Diskon 20%', 'persentase', 20, '2026-12-09 00:00:00', '2026-12-29 23:59:59', NULL, 'aktif', '2026-12-13 06:51:01', '2026-12-13 06:01:01');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_toko` int(11) DEFAULT NULL,
  `id_kategori` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `slug_produk` varchar(255) NOT NULL,
  `keterangan` text NOT NULL,
  `keywords` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `berat` float DEFAULT NULL,
  `ukuran` varchar(255) DEFAULT NULL,
  `status_produk` varchar(20) NOT NULL,
  `tanggal_post` datetime NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_user`, `id_toko`, `id_kategori`, `kode_produk`, `nama_produk`, `slug_produk`, `keterangan`, `keywords`, `harga`, `stok`, `gambar`, `berat`, `ukuran`, `status_produk`, `tanggal_post`, `tanggal_update`) VALUES
(1, 1, NULL, 1, 'M12355', 'Baju', 'baju-m12355', '<p>asjdhasdahkdhasdjahsjdkahsd</p>\r\n', 'baju', 100000, 100, 'asus-rog-phone-5-product-shot-of-the-rear-of-the-device-at-an-angle-scaled-eaac7342d1b85a16fd17940e6ec39bf8_600x400.jpg', 100, 'M', 'Publish', '2022-12-09 03:22:46', '2022-12-09 02:22:46'),
(2, 1, NULL, 2, 'xcdkr12345', 'PC Portable', 'pc-portable-xcdkr12345', '<ul>\r\n	<li>OS: Windows 10.</li>\r\n	<li>CPU: Intel&reg; Core&trade; i7-9700K atau lebih baik.</li>\r\n	<li>RAM: 16GB memori sistem.</li>\r\n	<li>Kartu grafis: NVIDIA GeForce RTX 2070, NVIDIA GeForce RTX 2060 Super atau NVIDIA GeForce GTX 1080 Ti.</li>\r\n	<li>Penyimpanan: Setidaknya 20 GB ruang tersedia; SSD diperlukan.</li>\r\n</ul>\r\n', 'PC Portable', 7500000, 70, '811cYF4jgNL__AC_SL1500_.jpg', 15, '120 x 120 cm', 'Publish', '2023-01-26 01:50:50', '2023-01-26 00:50:50'),
(3, 1, NULL, 2, 'Ld3345', 'Monitor LED', 'monitor-led-ld3345', '<ul>\r\n	<li>Resolusi : 1920 x 1080.</li>\r\n	<li>Refresh Rate : 75Hz.</li>\r\n	<li>Response Time : 5 ms.</li>\r\n	<li>Panel : IPS.</li>\r\n	<li>Backlight : WLED.</li>\r\n	<li>Aspect Ratio : 16:9.</li>\r\n	<li>Brightness (typical) : 250 cd/m&sup2;</li>\r\n	<li>Contrast (dynamic) : 20M:1</li>\r\n</ul>\r\n', 'Monitor LED AOC', 3500000, 90, '81apXlwHNgL__AC_SY355_.jpg', 10, '24 Inch', 'Publish', '2023-01-26 01:54:16', '2023-01-26 00:54:16'),
(4, 1, 1, 2, '8784654', 'Jasa Servis PC', 'jasa-servis-pc-8784654', 'Jasa Servis PC Paket Komplit', 'servis-pc', 100000, 100, 'servislaptop2.jpeg', 1, '1', 'Publish', '2026-12-06 06:30:02', '2026-12-06 05:30:21');

-- --------------------------------------------------------

--
-- Table structure for table `rekening`
--

CREATE TABLE `rekening` (
  `id_rekening` int(11) NOT NULL,
  `nama_bank` varchar(255) NOT NULL,
  `nomor_rekening` varchar(20) NOT NULL,
  `nama_pemilik` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_post` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekening`
--

INSERT INTO `rekening` (`id_rekening`, `nama_bank`, `nomor_rekening`, `nama_pemilik`, `gambar`, `tanggal_post`) VALUES
(1, 'Kalbar', '45516565789', 'Andi Rommy Rizky Risyandi', NULL, '2023-01-26 00:47:50');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id_review` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `rating` int(1) NOT NULL,
  `ulasan` text NOT NULL,
  `status_review` varchar(20) NOT NULL DEFAULT 'Pending',
  `tanggal_review` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id_review`, `id_produk`, `id_pelanggan`, `rating`, `ulasan`, `status_review`, `tanggal_review`) VALUES
(1, 1, 1, 5, 'Barang Bagus', 'Approve', '2026-12-05 06:57:32'),
(2, 3, 1, 4, 'Bgus', 'Approve', '2026-12-05 06:58:50');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_promotions`
--

CREATE TABLE `shipping_promotions` (
  `id_promo_ongkir` int(11) NOT NULL,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping_promotions`
--

INSERT INTO `shipping_promotions` (`id_promo_ongkir`, `id_user`, `id_toko`, `nama_promo`, `tipe_promo`, `minimum_pembelian`, `maksimum_subsidi`, `tanggal_mulai`, `tanggal_berakhir`, `kuota_penggunaan`, `status_promo`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Gratis Ongkir', 'platform', 2, 150000, '2026-12-13 00:00:00', '2026-12-31 23:59:59', 1, 'aktif', '2026-12-13 07:51:12', '2026-12-13 06:51:12');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id_slider` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slider` varchar(255) NOT NULL,
  `tanggal_post` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id_slider`, `judul`, `slider`, `tanggal_post`) VALUES
(4, 'Slider 2', 'Spanduk_Promosi_T-Store_Ceria1.png', '0000-00-00 00:00:00'),
(5, 'Slider 1', 'Koleksi_Banner_Promo_T-Store_Ceria-1.png', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `store_followers`
--

CREATE TABLE `store_followers` (
  `id_follow` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_toko` int(11) NOT NULL,
  `tanggal_follow` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `toko`
--

CREATE TABLE `toko` (
  `id_toko` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `slug_toko` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto_toko` varchar(255) DEFAULT NULL,
  `logo_toko` varchar(255) DEFAULT NULL,
  `tanggal_daftar` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `toko`
--

INSERT INTO `toko` (`id_toko`, `id_pelanggan`, `nama_toko`, `slug_toko`, `deskripsi`, `foto_toko`, `logo_toko`, `tanggal_daftar`) VALUES
(1, 1, 'Ar3 Code', 'ar3-code', 'Servis PC dan Jasa Pembuatan Web', 'AR3_Code_Mock_Up.png', 'Logo_Jasa_Website_SERVIS_PC_23.png', '2026-12-05 10:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `toko_foto`
--

CREATE TABLE `toko_foto` (
  `id_toko_foto` int(11) NOT NULL,
  `id_toko` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `tanggal_post` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `toko_foto`
--

INSERT INTO `toko_foto` (`id_toko_foto`, `id_toko`, `nama_file`, `tanggal_post`) VALUES
(1, 1, 'AR3_Code_Mock_Up1.png', '2026-12-06 06:07:51'),
(2, 1, 'AR3_Code_Mock_Up2.png', '2026-12-06 06:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_pelanggan`, `kode_transaksi`, `id_produk`, `harga`, `jumlah`, `total_harga`, `tanggal_transaksi`, `tanggal_update`) VALUES
(1, 0, 1, '26012023LG3DOP5E', 1, 100000, 1, 100000, '2023-01-26 00:00:00', '2023-01-26 01:14:55'),
(2, 0, 1, '26012023LG3DOP5E', 3, 3500000, 1, 3500000, '2023-01-26 00:00:00', '2023-01-26 01:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(32) NOT NULL,
  `password` varchar(64) NOT NULL,
  `akses_level` varchar(20) NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `username`, `password`, `akses_level`, `tanggal_update`) VALUES
(1, 'Admin', 'risyandirommy@gmail.com', 'risyandirommy', '$2y$10$FfcBIX6q./9v6VwbdJuHC.7WMUaGlDV9zbDHe/RQrRMvSDs0beuCq', 'Admin', '2026-12-05 05:19:01'),
(3, 'Admin2', 'admin2@gmail.com', 'admin2', '$2y$10$bpDoKw/OZYFZdTgPrl/tKutWB/Bk/y4Dem6Ayut4qpR.JEXQux6H.', 'Admin', '2026-12-12 05:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id_voucher` int(11) NOT NULL,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id_voucher`, `kode_voucher`, `nama_voucher`, `deskripsi`, `id_user`, `id_toko`, `jenis_voucher`, `nilai_diskon`, `minimum_pembelian`, `maksimum_potongan`, `tanggal_mulai`, `tanggal_berakhir`, `kuota_keseluruhan`, `batas_per_akun`, `status_voucher`, `created_at`, `updated_at`) VALUES
(1, 'HEMAT 12', 'Hemat 12000', 'Hemat 12 ribu', 3, NULL, 'diskon_persentase', 12000, 2, 5, '2026-12-16 00:00:00', '2026-12-31 23:59:59', 100, 1, 'aktif', '2026-12-13 07:50:31', '2026-12-13 06:50:31');

-- --------------------------------------------------------

--
-- Table structure for table `voucher_usages`
--

CREATE TABLE `voucher_usages` (
  `id_usage` int(11) NOT NULL,
  `id_voucher` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `kode_transaksi` varchar(255) DEFAULT NULL,
  `nilai_potongan` int(11) NOT NULL DEFAULT 0,
  `tanggal_pakai` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id_wishlist` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `tanggal_tambah` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id_wishlist`, `id_pelanggan`, `id_produk`, `tanggal_tambah`) VALUES
(1, 1, 1, '2026-12-05 07:07:49'),
(3, 1, 4, '2026-12-06 06:56:23'),
(4, 1, 2, '2026-12-06 07:37:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `gambar`
--
ALTER TABLE `gambar`
  ADD PRIMARY KEY (`id_gambar`);

--
-- Indexes for table `header_transaksi`
--
ALTER TABLE `header_transaksi`
  ADD PRIMARY KEY (`id_header_transaksi`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `konfigurasi`
--
ALTER TABLE `konfigurasi`
  ADD PRIMARY KEY (`id_konfigurasi`);

--
-- Indexes for table `order_discounts`
--
ALTER TABLE `order_discounts`
  ADD PRIMARY KEY (`id_order_diskon`),
  ADD KEY `fk_order_diskon_transaksi` (`id_transaksi`),
  ADD KEY `fk_order_diskon_produk` (`id_produk`);

--
-- Indexes for table `order_voucher_details`
--
ALTER TABLE `order_voucher_details`
  ADD PRIMARY KEY (`id_order_voucher`),
  ADD KEY `fk_order_voucher_transaksi` (`id_transaksi`),
  ADD KEY `fk_order_voucher_voucher` (`id_voucher`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD PRIMARY KEY (`id_diskon`),
  ADD KEY `fk_diskon_user` (`id_user`),
  ADD KEY `fk_diskon_toko` (`id_toko`),
  ADD KEY `fk_diskon_produk` (`id_produk`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD KEY `id_toko` (`id_toko`);

--
-- Indexes for table `rekening`
--
ALTER TABLE `rekening`
  ADD PRIMARY KEY (`id_rekening`),
  ADD UNIQUE KEY `nomor_rekening` (`nomor_rekening`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id_review`),
  ADD KEY `fk_review_produk` (`id_produk`),
  ADD KEY `fk_review_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `shipping_promotions`
--
ALTER TABLE `shipping_promotions`
  ADD PRIMARY KEY (`id_promo_ongkir`),
  ADD KEY `fk_shipping_user` (`id_user`),
  ADD KEY `fk_shipping_toko` (`id_toko`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id_slider`);

--
-- Indexes for table `store_followers`
--
ALTER TABLE `store_followers`
  ADD PRIMARY KEY (`id_follow`),
  ADD UNIQUE KEY `uk_follow` (`id_pelanggan`,`id_toko`),
  ADD KEY `fk_follow_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_follow_toko` (`id_toko`);

--
-- Indexes for table `toko`
--
ALTER TABLE `toko`
  ADD PRIMARY KEY (`id_toko`),
  ADD UNIQUE KEY `slug_toko` (`slug_toko`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `toko_foto`
--
ALTER TABLE `toko_foto`
  ADD PRIMARY KEY (`id_toko_foto`),
  ADD KEY `id_toko` (`id_toko`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id_voucher`),
  ADD UNIQUE KEY `uk_kode_voucher` (`kode_voucher`),
  ADD KEY `fk_voucher_user` (`id_user`),
  ADD KEY `fk_voucher_toko` (`id_toko`);

--
-- Indexes for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD PRIMARY KEY (`id_usage`),
  ADD KEY `fk_usage_voucher` (`id_voucher`),
  ADD KEY `fk_usage_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id_wishlist`),
  ADD KEY `fk_wishlist_produk` (`id_produk`),
  ADD KEY `fk_wishlist_pelanggan` (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gambar`
--
ALTER TABLE `gambar`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `header_transaksi`
--
ALTER TABLE `header_transaksi`
  MODIFY `id_header_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `konfigurasi`
--
ALTER TABLE `konfigurasi`
  MODIFY `id_konfigurasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_discounts`
--
ALTER TABLE `order_discounts`
  MODIFY `id_order_diskon` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_voucher_details`
--
ALTER TABLE `order_voucher_details`
  MODIFY `id_order_voucher` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_discounts`
--
ALTER TABLE `product_discounts`
  MODIFY `id_diskon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rekening`
--
ALTER TABLE `rekening`
  MODIFY `id_rekening` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id_review` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shipping_promotions`
--
ALTER TABLE `shipping_promotions`
  MODIFY `id_promo_ongkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id_slider` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `store_followers`
--
ALTER TABLE `store_followers`
  MODIFY `id_follow` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `toko`
--
ALTER TABLE `toko`
  MODIFY `id_toko` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `toko_foto`
--
ALTER TABLE `toko_foto`
  MODIFY `id_toko_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id_voucher` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  MODIFY `id_usage` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id_wishlist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_discounts`
--
ALTER TABLE `order_discounts`
  ADD CONSTRAINT `fk_order_diskon_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_diskon_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;

--
-- Constraints for table `order_voucher_details`
--
ALTER TABLE `order_voucher_details`
  ADD CONSTRAINT `fk_order_voucher_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_voucher_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `vouchers` (`id_voucher`) ON DELETE CASCADE;

--
-- Constraints for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD CONSTRAINT `fk_diskon_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_diskon_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_diskon_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `shipping_promotions`
--
ALTER TABLE `shipping_promotions`
  ADD CONSTRAINT `fk_shipping_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_shipping_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `store_followers`
--
ALTER TABLE `store_followers`
  ADD CONSTRAINT `fk_follow_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_follow_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE CASCADE;

--
-- Constraints for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD CONSTRAINT `fk_voucher_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_voucher_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD CONSTRAINT `fk_usage_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usage_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `vouchers` (`id_voucher`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
