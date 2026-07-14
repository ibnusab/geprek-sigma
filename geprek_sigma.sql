-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 14, 2026 at 11:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `geprek_sigma`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `password`, `created_at`) VALUES
(1, 'admin geprak sigma', 'admin', '123', '2026-07-05 15:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `menu_id`, `harga`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 3000.00, 1, 3000.00),
(2, 2, 1, 3000.00, 3, 9000.00),
(3, 3, 3, 15000.00, 1, 15000.00),
(4, 4, 3, 15000.00, 2, 30000.00),
(5, 4, 2, 12000.00, 2, 24000.00),
(6, 4, 1, 3000.00, 2, 6000.00),
(7, 5, 2, 12000.00, 1, 12000.00),
(8, 5, 3, 15000.00, 1, 15000.00),
(9, 6, 3, 15000.00, 1, 15000.00),
(10, 6, 2, 12000.00, 1, 12000.00),
(11, 6, 1, 3000.00, 2, 6000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`) VALUES
(1, 'Paket', '2026-07-05 13:37:08'),
(2, 'Ayam Geprek', '2026-07-05 13:37:08'),
(3, 'Minuman', '2026-07-05 13:37:08'),
(4, 'Snack', '2026-07-05 13:37:08'),
(5, 'Ayam Bakar', '2026-07-06 18:34:26'),
(6, 'Ayam Penyet', '2026-07-06 18:35:39');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_menu` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `status` enum('Tersedia','Habis') DEFAULT 'Tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `kategori_id`, `nama_menu`, `deskripsi`, `harga`, `foto`, `stok`, `status`, `created_at`) VALUES
(1, 3, 'es teh', 'manis dan segar', 3000.00, 'menu_20260705224200_4773.jpg', 93, 'Tersedia', '2026-07-05 13:51:47'),
(2, 2, 'Ayam Geprek Sigma', 'perpaduan ayam goreng tepung yang renyah, ulekan cabai segar yang pedas, serta tambahan pugasan (topping) premium seperti keju parut atau lelehan mozzarella', 12000.00, 'menu_20260705222659_8552.jpg', 96, 'Tersedia', '2026-07-05 15:26:59'),
(3, 2, 'Ayam Geprek Keju', 'Taburan keju parut di atas ayam geprek.', 15000.00, 'menu_20260705224327_3992.jpg', 95, 'Tersedia', '2026-07-05 15:43:27'),
(4, 2, 'Ayam Geprek Mozzarella', 'sajian ayam goreng tepung krispi khas Indonesia yang digeprek dengan sambal bawang, lalu diberi topping lelehan keju mozzarella di atasnya', 14000.00, 'menu_20260707013820_2698.jpg', 100, 'Tersedia', '2026-07-06 18:38:20'),
(5, 2, 'Ayam Geprek Sambal Matah', 'hidangan populer Indonesia yang memadukan potongan atau suwiran daging ayam dengan sambal matah', 12000.00, 'menu_20260707014032_2702.jpg', 100, 'Tersedia', '2026-07-06 18:40:32'),
(6, 2, 'Ayam Geprek Sambal Ijo', 'lebih pedas dan lezat dengan sambal hijau', 14000.00, 'menu_20260707014320_3466.jpg', 100, 'Tersedia', '2026-07-06 18:43:20'),
(7, 2, 'Ayam Geprek Jumbo', 'dua kali lebih kenyang dua kali lebih pedas dan puas', 20000.00, 'menu_20260707014458_6976.jpg', 100, 'Tersedia', '2026-07-06 18:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `kode_pesanan` varchar(30) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tipe_pesanan` enum('Dine In','Take Away','Delivery') NOT NULL,
  `nomor_meja` varchar(10) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `metode_pembayaran` enum('Cash','QRIS','Transfer') DEFAULT 'Cash',
  `total_harga` decimal(12,2) DEFAULT 0.00,
  `status` enum('Menunggu','Diproses','Selesai','Dibatalkan') DEFAULT 'Menunggu',
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `kode_pesanan`, `nama_pelanggan`, `no_hp`, `alamat`, `tipe_pesanan`, `nomor_meja`, `catatan`, `metode_pembayaran`, `total_harga`, `status`, `tanggal`) VALUES
(1, 'GS202607050001', 'messi', '087654678907', '', 'Take Away', '', 'ss', 'Cash', 5000.00, 'Selesai', '2026-07-05 21:43:01'),
(2, 'GS202607050002', 'neymar', '087654678907', 'krs', 'Delivery', '', 'oke', 'Cash', 11000.00, 'Selesai', '2026-07-05 21:52:02'),
(3, 'GS202607050003', 'sigma', '087654678907', '', 'Take Away', '', 'oke', 'Cash', 17000.00, 'Selesai', '2026-07-05 22:59:53'),
(4, 'GS202607060001', 'Ibnu Sabrian', '089765784532', '', 'Dine In', 'A2', 'pesedin', 'Cash', 62000.00, 'Selesai', '2026-07-06 00:47:11'),
(5, 'GS202607060002', 'Pep Guardiola', '089765784532', '', 'Dine In', 'A4', 'pedesin', 'QRIS', 29000.00, 'Selesai', '2026-07-06 12:25:11'),
(6, 'GS202607060003', 'Neymar', '08765431567', '', 'Dine In', 'O1', 'okee', 'Transfer', 35000.00, 'Selesai', '2026-07-06 17:33:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_menu` (`menu_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menu_kategori` (`kategori_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `fk_menu_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
