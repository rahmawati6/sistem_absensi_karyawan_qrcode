-- phpMyAdmin SQL Dump
-- Database: `db_absensi_aulia`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `db_absensi_aulia`
--
CREATE DATABASE IF NOT EXISTS `db_absensi_aulia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_absensi_aulia`;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `office_name` varchar(100) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `radius_meters` int(11) DEFAULT 100,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT IGNORE INTO `settings` (`id`, `office_name`, `latitude`, `longitude`, `radius_meters`) VALUES
(1, 'Pabrik 1 (Unit Utama)', -6.36500000, 106.99340000, 100),
(2, 'Pabrik 2 (Unit Susu)', -6.36470000, 106.99340000, 100),
(3, 'Pabrik 3 (Gudang)', -6.36480000, 106.99310000, 100);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','employee') DEFAULT 'employee',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT IGNORE INTO `users` (`username`, `password`, `full_name`, `role`) VALUES
('admin', '$2y$10$O.yrvh1yrCVXn7fAgaemDeuDABpW3EhRt7yk251O0v8hGCX1Tp.2G', 'Administrator', 'admin'),
('karyawan1', '$2y$10$5KGUm4fhqBtiMrAb0.I6huoDFXOHSlGYiHuD97yKpJFNbQSUAMxZu', 'Budi Santoso', 'employee'),
('karyawan2', '$2y$10$5KGUm4fhqBtiMrAb0.I6huoDFXOHSlGYiHuD97yKpJFNbQSUAMxZu', 'Siti Aminah', 'employee'),
('karyawan3', '$2y$10$5KGUm4fhqBtiMrAb0.I6huoDFXOHSlGYiHuD97yKpJFNbQSUAMxZu', 'Ahmad Rizki', 'employee');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `check_in_time` timestamp DEFAULT current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Hadir',
  `location_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `factories`
--

CREATE TABLE IF NOT EXISTS `factories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_name` varchar(100) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unit_name` (`unit_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `factories`
--

INSERT IGNORE INTO `factories` (`unit_name`, `image_path`, `description`) VALUES
('pabrik_1', 'pabrikcalle.jpg', 'Unit Produksi Utama'),
('pabrik_2', 'pabrikdairy.jpg', 'Unit Pengolahan Susu'),
('pabrik_3', 'pabrikdelfi.jpg', 'Gudang Logistik');

COMMIT;
