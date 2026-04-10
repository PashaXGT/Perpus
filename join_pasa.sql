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
-- Database: `join_pasa`
--

-- --------------------------------------------------------

--
-- Table structure for table `city_pasa`
--

CREATE TABLE `city_pasa` (
  `id` int NOT NULL,
  `city_name` varchar(128) DEFAULT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longtitude` decimal(9,6) DEFAULT NULL,
  `country_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `city_pasa`
--

INSERT INTO `city_pasa` (`id`, `city_name`, `latitude`, `longtitude`, `country_id`) VALUES
(1, 'Bandung', '1.300000', '8.200000', 2),
(2, 'Kualalumpur', '7.400000', '3.400000', 1),
(3, 'Roma', '9.300000', '7.200000', 1),
(4, 'Tokyo', '6.700000', '6.800000', 5),
(5, 'Istanbul', '5.200000', '5.600000', 4);

-- --------------------------------------------------------

--
-- Table structure for table `country_pasa`
--

CREATE TABLE `country_pasa` (
  `id` int NOT NULL,
  `country_name` varchar(128) DEFAULT NULL,
  `country_name_eng` varchar(128) DEFAULT NULL,
  `country_code` varchar(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `country_pasa`
--

INSERT INTO `country_pasa` (`id`, `country_name`, `country_name_eng`, `country_code`) VALUES
(1, 'Indonesia', 'Indonesian', '12324'),
(2, 'Malaysia', 'Malaysian', '22341'),
(3, 'Italy', 'Italian', '33213'),
(4, 'Jepang', 'Japan', '44351'),
(5, 'Turki', 'Turkie', '52553');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `city_pasa`
--
ALTER TABLE `city_pasa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_city_country` (`country_id`);

--
-- Indexes for table `country_pasa`
--
ALTER TABLE `country_pasa`
  ADD PRIMARY KEY (`id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `city_pasa`
--
ALTER TABLE `city_pasa`
  ADD CONSTRAINT `fk_city_country` FOREIGN KEY (`country_id`) REFERENCES `country_pasa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
