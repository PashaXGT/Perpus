-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 05, 2026 at 05:41 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data_pasa`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_pasa`
--

CREATE TABLE `barang_pasa` (
  `bar_id` int NOT NULL,
  `bar_nama` varchar(255) NOT NULL,
  `bar_stock` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang_pasa`
--

INSERT INTO `barang_pasa` (`bar_id`, `bar_nama`, `bar_stock`) VALUES
(1, 'aqua', 66),
(2, 'total', 96),
(3, 'aquades', 69);

-- --------------------------------------------------------

--
-- Table structure for table `log_siswa`
--

CREATE TABLE `log_siswa` (
  `id_log` int NOT NULL,
  `nis` int DEFAULT NULL,
  `alamat_lama` varchar(100) DEFAULT NULL,
  `alamat_baru` varchar(100) DEFAULT NULL,
  `waktu` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_siswa`
--

INSERT INTO `log_siswa` (`id_log`, `nis`, `alamat_lama`, `alamat_baru`, `waktu`) VALUES
(1, 21400200, 'bandung', 'majalengka', '2026-02-05');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_pasa`
--

CREATE TABLE `pembelian_pasa` (
  `pem_id` int NOT NULL,
  `bar_id` int DEFAULT NULL,
  `pem_jumlah` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Triggers `pembelian_pasa`
--
DELIMITER $$
CREATE TRIGGER `tambahstokbarang` AFTER INSERT ON `pembelian_pasa` FOR EACH ROW begin update barang_pasa
set bar_stock=bar_stock + new.pem_jumlah where bar_id = new.bar_id;
end
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `siswa_pasa`
--

CREATE TABLE `siswa_pasa` (
  `nis` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa_pasa`
--

INSERT INTO `siswa_pasa` (`nis`, `nama`, `alamat`) VALUES
(21400200, 'faqih', 'majalengka'),
(21400201, 'ina', 'jakarta'),
(21400202, 'anto', 'semarang'),
(21400203, 'dani', 'padang'),
(21400204, 'jaka', 'bandung'),
(21400205, 'nara', 'bandung'),
(21400206, 'senta', 'semarang');

--
-- Triggers `siswa_pasa`
--
DELIMITER $$
CREATE TRIGGER `update_alamat_siswa` BEFORE UPDATE ON `siswa_pasa` FOR EACH ROW begin
insert into log_siswa
set nis = old.nis,
alamat_lama = old.alamat,
alamat_baru = new.alamat,
waktu = now();
end
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_pasa`
--
ALTER TABLE `barang_pasa`
  ADD PRIMARY KEY (`bar_id`);

--
-- Indexes for table `log_siswa`
--
ALTER TABLE `log_siswa`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `pembelian_pasa`
--
ALTER TABLE `pembelian_pasa`
  ADD PRIMARY KEY (`pem_id`);

--
-- Indexes for table `siswa_pasa`
--
ALTER TABLE `siswa_pasa`
  ADD PRIMARY KEY (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `log_siswa`
--
ALTER TABLE `log_siswa`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
