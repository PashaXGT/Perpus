-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 29, 2026 at 07:33 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL,
  `id_user` int NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `id_user`, `nis`, `nama`, `kelas`, `alamat`, `no_hp`) VALUES
(10, 1, 'NIS001', 'Budi Sumanto', 'XRPL1', 'JL.MERDEKA NO.1', '0811221'),
(11, 2, 'NIS002', 'Ena Suhena', 'XRPL2', 'JL.MERDEKA NO.2', '0811222'),
(12, 3, 'NIS003', 'dodo widodo', 'XRPL3', 'JL.MERDEKA NO.3', '0811223'),
(13, 4, 'NIS004', 'Pasha', 'XRPL4', 'Istanbul', '0811224'),
(14, 5, 'NIS005', 'Dapin', 'XRPL5', 'Cintapada', '0811225'),
(16, 10, 'NIS006', 'Yudin Saputra', 'XRPL5', 'Mars JL BINTANG 7', '0811226');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `pengarang` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `stok` int DEFAULT '0',
  `cover` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `isbn`, `judul`, `pengarang`, `penerbit`, `tahun`, `stok`, `cover`) VALUES
(1, '978001', 'Pemrogaman Web Dasar', 'Ahmad Abdul ', 'Kmenbyud', 2021, 11, '697971f2484b4.jpg'),
(2, '978002', 'How Basic Data dan Database Mysql', 'Bambang Hartono', 'Bambang', 2022, 10, '6979704c8e8b5.jpg'),
(3, '978003', 'Algoritma Dan Struktur Data', 'Rinaldi Muniro', 'Informatika', 2025, 11, '69796e4ca6005.webp'),
(4, '978004', 'Manifulasi Islam', 'Gus Gufron', 'Agamaist', 2025, 11, '6971834be1633.jpg'),
(6, '978005', 'Indonesia Emas', 'Panji Budiman', 'Pravoro Tieren', 2026, 10, '6979716598ce8.jpg'),
(7, '978006', 'Matematika Dasar', 'Bu Yani ', 'Pak Dodit', 2021, 10, '697970edc5085.jpg'),
(8, '978007', 'How Plant Oil Palm (sawit)', 'Bahlul', 'Prabboro', 2025, 9, '697973958e4a9.jpg'),
(9, '978008', 'Seporsi Mie Ayam Sebelum Mati', 'Pasha Ungu', 'Sutanto', 2026, 10, '697973d092853.jpg');

--
-- Triggers `buku`
--
DELIMITER $$
CREATE TRIGGER `trg_cegah_hapus_buku` BEFORE DELETE ON `buku` FOR EACH ROW BEGIN
DECLARE jumlah_pinjam INT;


SELECT COUNT(*) INTO jumlah_pinjam
FROM detail_peminjaman dp
JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
WHERE dp.id_buku = OLD.id_buku
AND p.status = 'dipinjam';


IF jumlah_pinjam > 0 THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Buku tidak bisa dihapus karena masih dipinjam';
END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_detal` int NOT NULL,
  `id_peminjaman` int NOT NULL,
  `id_buku` int NOT NULL,
  `jumlah` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id_detal`, `id_peminjaman`, `id_buku`, `jumlah`) VALUES
(1, 1, 7, 1),
(2, 2, 1, 1),
(3, 3, 3, 1),
(4, 4, 1, 1),
(5, 5, 4, 1),
(6, 6, 2, 1),
(7, 7, 6, 1),
(8, 8, 4, 1),
(9, 9, 4, 1),
(10, 10, 2, 1),
(11, 10, 6, 1),
(12, 10, 8, 1),
(13, 11, 7, 1),
(14, 11, 8, 1),
(15, 11, 9, 1);

--
-- Triggers `detail_peminjaman`
--
DELIMITER $$
CREATE TRIGGER `trg_kurangi_stok` BEFORE INSERT ON `detail_peminjaman` FOR EACH ROW BEGIN
DECLARE stok_tersedia INT;


-- Ambil stok buku
SELECT stok INTO stok_tersedia
FROM buku
WHERE id_buku = NEW.id_buku;


-- Cek apakah stok cukup
IF stok_tersedia < NEW.jumlah THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Stok buku tidak mencukupi untuk peminjaman';
ELSE
-- Kurangi stok
UPDATE buku
SET stok = stok - NEW.jumlah
WHERE id_buku = NEW.id_buku;
END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `id_anggota` int NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `batas_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','request_pinjam','request_kembali') DEFAULT 'request_pinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_anggota`, `tanggal_pinjam`, `batas_kembali`, `status`) VALUES
(1, 11, '2026-01-26', '2026-02-02', 'dikembalikan'),
(2, 11, '2026-01-27', '2026-02-03', 'dikembalikan'),
(3, 10, '2026-01-27', '2026-02-03', 'dikembalikan'),
(4, 11, '2026-01-27', '2026-02-03', 'dikembalikan'),
(5, 12, '2026-01-27', '2026-02-03', 'dikembalikan'),
(6, 14, '2026-01-27', '2026-02-03', 'dikembalikan'),
(7, 14, '2026-01-27', '2026-02-03', 'dikembalikan'),
(8, 13, '2026-01-27', '2026-02-03', 'dikembalikan'),
(9, 12, '2026-01-29', '2026-02-05', 'dikembalikan'),
(10, 13, '2026-01-29', '2026-02-05', 'dipinjam'),
(11, 16, '2026-01-29', '2026-02-05', 'dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL,
  `id_peminjaman` int NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `denda` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id_pengembalian`, `id_peminjaman`, `tanggal_kembali`, `denda`) VALUES
(1, 1, '2026-02-27', '0.00'),
(2, 2, '2026-01-27', '0.00'),
(3, 3, '2026-01-27', '0.00'),
(4, 4, '2026-01-27', '0.00'),
(5, 5, '2026-01-27', '0.00'),
(6, 6, '2026-01-27', '0.00'),
(7, 7, '2026-01-28', '0.00'),
(8, 8, '2026-01-28', '0.00'),
(9, 9, '2026-01-29', '0.00');

--
-- Triggers `pengembalian`
--
DELIMITER $$
CREATE TRIGGER `trg_hitung_denda` BEFORE INSERT ON `pengembalian` FOR EACH ROW BEGIN
DECLARE terlambat INT;
DECLARE batas DATE;


SELECT batas_kembali INTO batas
FROM peminjaman
WHERE id_peminjaman = NEW.id_peminjaman;


SET terlambat = DATEDIFF(NEW.tanggal_kembali, batas);


IF terlambat > 0 THEN
SET NEW.denda = terlambat * 1000;
ELSE
SET NEW.denda = 0;
END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_tambah_stok` AFTER INSERT ON `pengembalian` FOR EACH ROW BEGIN
DECLARE done INT DEFAULT 0;
DECLARE v_id_buku INT;
DECLARE v_jumlah INT;


-- Cursor untuk ambil semua buku dari transaksi peminjaman
DECLARE cur_buku CURSOR FOR
SELECT id_buku, jumlah
FROM detail_peminjaman
WHERE id_peminjaman = NEW.id_peminjaman;


DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;


OPEN cur_buku;


read_loop: LOOP
FETCH cur_buku INTO v_id_buku, v_jumlah;
IF done = 1 THEN
LEAVE read_loop;
END IF;


-- Tambah stok buku
UPDATE buku
SET stok = stok + v_jumlah
WHERE id_buku = v_id_buku;
END LOOP;


CLOSE cur_buku;


-- Update status peminjaman
UPDATE peminjaman
SET status = 'dikembalikan'
WHERE id_peminjaman = NEW.id_peminjaman;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin1', 'admin123', 'admin', '2026-01-20 02:10:15'),
(2, 'admin2', 'admin123', 'admin', '2026-01-20 02:10:15'),
(3, 'siswa1', 'siswa123', 'siswa', '2026-01-20 02:10:15'),
(4, 'siswa2', 'siswa123', 'siswa', '2026-01-20 02:10:15'),
(5, 'siswa3', 'siswa123\r\n', 'siswa', '2026-01-27 01:35:45'),
(10, 'siswa4', 'siswa123', 'siswa', '2026-01-28 02:40:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id_detal`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id_detal` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `anggota_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`),
  ADD CONSTRAINT `detail_peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
