-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 20, 2025 at 02:41 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ql_thietbi`
--

-- --------------------------------------------------------

--
-- Table structure for table `repair_history`
--

DROP TABLE IF EXISTS `repair_history`;
CREATE TABLE IF NOT EXISTS `repair_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `device_id` int NOT NULL,
  `nguoisua` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngaysua` date DEFAULT NULL,
  `chiphi` int DEFAULT '0',
  `mota` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `device_id` (`device_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`name`, `value`) VALUES
('sidebar', '0'),
('show_nguoisua', '1'),
('system_name', 'Quản lý Thiết bị'),
('admin_name', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `thietbi`
--

DROP TABLE IF EXISTS `thietbi`;
CREATE TABLE IF NOT EXISTS `thietbi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten` varchar(255) NOT NULL,
  `loai` varchar(255) NOT NULL,
  `soluong` int NOT NULL DEFAULT '1',
  `tinhtrang` varchar(50) NOT NULL DEFAULT 'Tốt',
  `nguoisua` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `thietbi`
--

INSERT INTO `thietbi` (`id`, `ten`, `loai`, `soluong`, `tinhtrang`, `nguoisua`) VALUES
(1, 'máy tính', 'điện tử', 1, 'Tốt', NULL),
(2, 'laptop', 'điện tử', 1, 'Tốt', NULL),
(3, 'acer nitro 5', 'laptop', 1, 'Đang sửa', 'tuân');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','staff') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(6, 'admin', '123456', 'admin'),
(7, 'tuan', '1', 'staff'),
(8, 'tuan1', '1', 'staff');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
