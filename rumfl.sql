-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 03:41 PM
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
-- Database: `rumfl`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`) VALUES
(6, 'AMD'),
(2, 'ASUS'),
(49, 'Be Quiet!'),
(50, 'Cooler Master'),
(7, 'Corsair'),
(51, 'EVGA'),
(8, 'G.Skill'),
(4, 'Gigabyte'),
(5, 'Intel'),
(52, 'Kingston'),
(3, 'MSI'),
(53, 'Noctua'),
(1, 'NZXT'),
(54, 'Samsung');

-- --------------------------------------------------------

--
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `card_number` varchar(20) NOT NULL,
  `cvv` varchar(4) NOT NULL,
  `expiration_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(28, 'Cases'),
(29, 'Coolers'),
(30, 'Fans'),
(2, 'Graphics Cards'),
(1, 'Monitors'),
(4, 'Motherboards'),
(31, 'Power Supplies'),
(3, 'Processors'),
(5, 'RAM'),
(32, 'SSD'),
(6, 'Storage');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_method` enum('card','cash') NOT NULL,
  `card_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

CREATE TABLE `prices` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `valid_from` date NOT NULL,
  `valid_to` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`id`, `product_id`, `price`, `valid_from`, `valid_to`, `created_at`, `updated_at`) VALUES
(1, 1, 89.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(2, 2, 499.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(3, 3, 599.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(4, 4, 329.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(5, 5, 419.00, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(6, 6, 449.00, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(7, 7, 249.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(8, 8, 189.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(9, 9, 109.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(10, 10, 169.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(11, 11, 119.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(12, 73, 39.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(13, 74, 89.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(14, 75, 139.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(15, 76, 99.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(16, 77, 189.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(17, 78, 99.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(18, 79, 279.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(19, 80, 229.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(20, 81, 319.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(21, 82, 59.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(22, 83, 199.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(23, 84, 119.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(24, 85, 169.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(25, 86, 94.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(26, 87, 289.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(27, 88, 269.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(28, 89, 189.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(29, 90, 69.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(30, 91, 29.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(31, 92, 19.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(32, 93, 129.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(33, 94, 149.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(34, 95, 159.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(35, 96, 1299.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(36, 97, 139.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(37, 98, 129.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(38, 99, 159.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(39, 100, 589.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(40, 101, 169.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(41, 102, 109.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(42, 103, 45.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(43, 104, 59.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(44, 105, 179.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(45, 106, 299.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(46, 107, 109.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(47, 108, 89.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(48, 109, 229.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(49, 110, 289.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(50, 111, 699.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(51, 112, 199.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(52, 113, 159.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(53, 114, 129.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(54, 115, 199.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(55, 116, 179.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(56, 117, 109.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(57, 118, 34.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59'),
(58, 119, 229.99, '2025-12-15', NULL, '2025-12-15 00:10:59', '2025-12-15 00:10:59');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand_id`, `category_id`, `model`, `description`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 'NZXT H510 Flow Case', 1, 4, 'CA-H52FB-01', NULL, 50, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(2, 'ASUS ROG Swift PG259QN Monitor', 2, 1, 'PG259QN', NULL, 25, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(3, 'MSI GeForce RTX 4070 GAMING X', 3, 2, 'RTX 4070 GAMING X', NULL, 15, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(4, 'Gigabyte GeForce RTX 4060 Windforce OC', 4, 2, 'GV-N4060WF2OC-8GD', NULL, 20, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(5, 'Intel Core i7-13700K', 5, 3, 'BX8071513700K', NULL, 30, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(6, 'AMD Ryzen 7 7800X3D', 6, 3, '100-100000910WOF', NULL, 18, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(7, 'ASUS ROG STRIX B650E-F Motherboard', 2, 4, '90MB1BN0-M0EAY0', NULL, 12, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(8, 'MSI MAG B660 TOMAHAWK WIFI DDR4', 3, 4, '7D41-001R', NULL, 20, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(9, 'Corsair Vengeance RGB Pro 32GB DDR4 3600MHz', 7, 5, 'CMW32GX4M2D3600C18', NULL, 40, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(10, 'G.Skill Trident Z5 RGB 32GB DDR5 6000MHz', 8, 5, 'F5-6000J3636F16GX2-TZ5RK', NULL, 25, '2025-12-14 13:34:28', '2025-12-14 13:34:28'),
(11, 'Samsung 980 Pro 1TB NVMe SSD', 54, 6, 'MZ-V8P1T0B/AM', NULL, 35, '2025-12-14 13:34:28', '2025-12-17 11:53:14'),
(73, 'Cooler Master Hyper 212 Black Edition', 50, 29, 'RR-212S-20PK-R2', 'Popularni CPU hladnjak sa crnim završetkom.', 30, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(74, 'Noctua NH-D15 Chromax Black', 53, 29, 'NH-D15 CH.BK', 'Visokoperformansni CPU hladnjak sa dva ventilatora.', 20, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(75, 'Corsair RM850x Power Supply', 7, 31, 'CP-9020200-NA', '850W Gold napajanje sa modularnim kablovima.', 15, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(76, 'Be Quiet! Pure Base 500DX', 49, 28, 'BGW37', 'Mid-tower kućište sa ARGB osvetljenjem i odličnim hlađenjem.', 25, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(77, 'Samsung 970 EVO Plus 2TB NVMe', 54, 32, 'MZ-V7S2T0B/AM', 'Brzi SSD sa odličnim performansama i kapacitetom.', 40, '2025-12-14 14:00:37', '2025-12-17 11:53:51'),
(78, 'Kingston Fury Beast 16GB DDR5', 52, 5, 'KF560C40BBK2-16', 'Modul visokih performansi za nove platforme.', 50, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(79, 'EVGA GeForce RTX 3060 XC Gaming', 51, 2, '12G-P5-3657-KR', 'Mainstream grafička karta sa solidnim performansama.', 18, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(80, 'ASUS TUF Gaming Z790-Plus WiFi', 2, 4, '90MB1DJ0-M0EAY0', 'Matica za Intel platforme sa robusnim dizajnom.', 10, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(81, 'Intel Core i5-13600KF', 5, 3, 'BX8071513600KF', 'Procesor 13. generacije sa odličnim odnosom cene i performansi.', 28, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(82, 'G.Skill Ripjaws V 16GB DDR4', 8, 5, 'F4-3200C16D-16GVKB', 'Pouzdani RAM za svakodnevno korišćenje.', 35, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(83, 'NZXT Kraken Z63 RGB', 1, 29, 'RL-KRZ63-R1', 'All-in-one vodeno hlađenje sa ekranom.', 12, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(84, 'MSI MPG A850GF PSU', 3, 31, '306-7ZP0B11-CE0', 'Modularno napajanje sa 80 Plus Gold sertifikatom.', 22, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(85, 'Samsung 990 Pro 1TB', 54, 32, 'MZ-V9P1T0BW', 'Ultra-brzi PCIe 4.0 NVMe SSD.', 30, '2025-12-14 14:00:37', '2025-12-17 11:53:36'),
(86, 'Corsair 4000D Airflow Case', 7, 28, 'CC-9011200-WW', 'Kućište sa visokim protokom vazduha i modernim dizajnom.', 27, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(87, 'ASUS ROG Thor 1000W Platinum', 2, 31, 'ROG-THOR-1000P2-GAMING', 'Premium napajanje sa OLED ekranom.', 8, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(88, 'AMD Ryzen 5 7600X', 6, 3, '100-100000593WOF', 'Šestojezgarni procesor sa odličnim gaming performansama.', 19, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(89, 'Gigabyte B650 AORUS Elite AX', 4, 4, 'B650-AORUS-AX', 'Matica sa PCIe 5.0 i DDR5 podrškom.', 14, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(90, 'Kingston NV2 1TB SSD', 52, 32, 'SNV2S/1000G', 'Pristupačan i brz NVMe SSD.', 50, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(91, 'Noctua NF-A12x25 PWM Fan', 53, 30, 'NF-A12x25 PWM', 'Tihi i efikasni ventilator za kućište ili hladnjak.', 40, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(92, 'Cooler Master SickleFlow 120 ARGB', 50, 30, 'MFX-B2DN-183PA-R1', 'ARGB ventilator sa dobrim protokom vazduha.', 45, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(93, 'Be Quiet! Straight Power 11 750W', 49, 31, 'BN281', 'Napajanje visokih performansi i niske buke.', 17, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(94, 'G.Skill Flare X5 DDR5 32GB', 8, 5, 'F5-6000J3238F16GX2-FX5', 'RAM dizajniran za AMD platforme.', 23, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(95, 'Corsair iCUE H100i Elite Capellix', 7, 29, 'CW-9060048-WW', 'Vodeno hlađenje sa RGB osvetljenjem.', 16, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(96, 'Gigabyte GeForce RTX 4080 GAMING OC', 4, 2, 'GV-N4080GAMING OC-16GD', 'High-end grafička karta sa odličnim performansama.', 5, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(97, 'EVGA SuperNOVA 850 G5 PSU', 51, 31, '220-G5-0850-X1', 'Modularno 850W napajanje sa Gold efikasnošću.', 20, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(98, 'NZXT H7 Flow Case', 1, 28, 'CM-H71FB-01', 'Prostrano kućište sa dobrim protokom vazduha.', 10, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(99, 'Samsung 870 QVO 2TB SSD', NULL, 6, 'MZ-77Q2T0B', 'SATA SSD velikog kapaciteta.', 30, '2025-12-14 14:00:37', '2025-12-16 18:36:09'),
(100, 'Intel Core i9-13900K', 5, 3, 'BX8071513900K', 'Vrhunski procesor za zahtevne korisnike.', 7, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(101, 'ASUS TUF Gaming B660-PLUS WiFi', 2, 4, '90MB18V0-M0EAY0', 'Matica srednje klase sa dobrim mogućnostima.', 13, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(102, 'Cooler Master MasterBox TD500', 50, 28, 'MBTD500-KGNN-S00', 'Geometrijski dizajnirano kućište sa staklom.', 18, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(103, 'G.Skill Aegis DDR4 16GB', 8, 5, 'F4-3200C16S-16GIS', 'Osnovni RAM modul dobre brzine.', 30, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(104, 'Be Quiet! Shadow Rock 3', 49, 29, 'BK004', 'Tiho hlađenje sa odličnom disipacijom toplote.', 12, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(105, 'Kingston Fury Renegade DDR5 32GB', 52, 5, 'KF560C32RSK2-32', 'RAM visokih performansi za entuzijaste.', 21, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(106, 'ASUS ROG Ryujin II 360', 2, 29, 'ROG-RYUJIN-II-360', 'Vodeno hlađenje sa ekranom i RGB-om.', 9, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(107, 'EVGA CLC 240 Liquid Cooler', 51, 29, '400-HY-CL24-V1', 'AIO vodeno hlađenje za procesore.', 11, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(108, 'Corsair LL120 RGB Fan Triple Pack', 7, 30, 'CO-9050072-WW', 'Ventilatori sa jakim RGB efektima.', 25, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(109, 'MSI MPG B650 Carbon WiFi', 3, 4, '7D75-001R', 'Matica za AMD Ryzen 7000 seriju.', 15, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(110, 'NZXT N7 Z790 Motherboard', 1, 4, 'N7-Z79XT-B1', 'Intel matična ploča sa minimalističkim dizajnom.', 6, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(111, 'AMD Ryzen 9 7950X3D', 6, 3, '100-100000908WOF', 'Gaming orijentisan CPU sa velikim cache-om.', 3, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(112, 'Samsung T7 Shield 2TB External', NULL, 6, 'MU-PE2T0S/WW', 'Prenosivi SSD otporan na udarce i vlagu.', 10, '2025-12-14 14:00:37', '2025-12-16 18:36:09'),
(113, 'Cooler Master V850 SFX Gold', 50, 31, 'MPY-850V-SFHAGV', 'SFX napajanje za kompaktna kućišta.', 8, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(114, 'G.Skill Trident Z RGB DDR4 32GB', 8, 5, 'F4-3600C18D-32GTZR', 'Popularan RAM među gejmerima.', 30, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(115, 'Corsair MP600 PRO LPX 2TB SSD', 7, 32, 'CSSD-F2000GBMP600PLP', 'Brzi NVMe SSD za PS5 i PC.', 20, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(116, 'ASUS ProArt B550-Creator', 2, 4, '90MB17V0-M0EAY0', 'Matica za kreatore sadržaja.', 12, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(117, 'Intel Core i3-13100F', 5, 3, 'BX8071513100F', 'Povoljan procesor za osnovne korisnike.', 22, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(118, 'Be Quiet! Silent Wings 4', 49, 30, 'BQ-SW4-120-PWM', 'Ventilator za najtiše sisteme.', 14, '2025-12-14 14:00:37', '2025-12-14 14:00:37'),
(119, 'Kingston XS2000 Portable SSD 2TB', 52, 6, 'SXS2000/2000G', 'Prenosivi SSD sa USB 3.2 Gen 2x2.', 10, '2025-12-14 14:00:37', '2025-12-14 14:00:37');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_specifications`
--

CREATE TABLE `product_specifications` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `specification_id` int(11) NOT NULL,
  `value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_specifications`
--

INSERT INTO `product_specifications` (`id`, `product_id`, `specification_id`, `value`) VALUES
(1, 3, 1, '12'),
(2, 3, 2, '1920'),
(3, 3, 3, '2475'),
(4, 3, 4, '5888'),
(5, 4, 1, '8'),
(6, 4, 2, '1830'),
(7, 4, 3, '2460'),
(8, 4, 4, '3072'),
(9, 5, 5, '16'),
(10, 5, 6, '24'),
(11, 5, 7, '3.4'),
(12, 5, 8, '5.4'),
(13, 5, 9, '125'),
(14, 6, 5, '8'),
(15, 6, 6, '16'),
(16, 6, 7, '4.2'),
(17, 6, 8, '5.0'),
(18, 6, 9, '120'),
(19, 9, 10, '32'),
(20, 9, 11, 'DDR4'),
(21, 9, 12, '3600'),
(22, 10, 10, '32'),
(23, 10, 11, 'DDR5'),
(24, 10, 12, '6000'),
(25, 11, 13, '1000'),
(26, 11, 14, 'PCIe 4.0 NVMe'),
(27, 11, 15, '7000'),
(28, 11, 16, '5000'),
(29, 77, 13, '2000'),
(30, 77, 14, 'PCIe 3.0 NVMe'),
(31, 77, 15, '3500'),
(32, 77, 16, '3300');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` decimal(2,1) DEFAULT NULL CHECK (`rating` >= 0 and `rating` <= 5),
  `review_text` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(2, 'admin'),
(1, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `specifications`
--

CREATE TABLE `specifications` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL,
  `unit` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specifications`
--

INSERT INTO `specifications` (`id`, `name`, `category_id`, `unit`) VALUES
(1, 'GPU Memory Size', 2, 'GB'),
(2, 'Base Clock', 2, 'MHz'),
(3, 'Boost Clock', 2, 'MHz'),
(4, 'CUDA Cores', 2, NULL),
(5, 'Number of Cores', 3, NULL),
(6, 'Threads', 3, NULL),
(7, 'Base Clock', 3, 'GHz'),
(8, 'Boost Clock', 3, 'GHz'),
(9, 'TDP', 3, 'W'),
(10, 'Memory Size', 5, 'GB'),
(11, 'Memory Type', 5, NULL),
(12, 'Speed', 5, 'MHz'),
(13, 'Capacity', 32, 'GB'),
(14, 'Interface', 32, NULL),
(15, 'Read Speed', 32, 'MB/s'),
(16, 'Write Speed', 32, 'MB/s');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `registered_at` datetime DEFAULT current_timestamp(),
  `role_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `city`, `phone`, `address`, `registered_at`, `role_id`) VALUES
(1, 'Veljko', 'Veljkovic', 'veljkovic734@gmail.com', '709dc62243ae50afb4df129d05c8184cc7616fb4', 'Beograd', '0653100404', 'Bruska 2', '2025-12-14 00:25:50', 2),
(2, 'Stasa', 'Veljkovic', 'stasa@gmail.com', 'Stasav1234!', 'Beograd', '0653100404', 'Bruska 2', '2025-12-14 12:22:46', 1),
(5, 'Dusan', 'Djokic', 'dusan@gmail.com', 'b6d36e95a71a4cda783bf3e972edab53ed214c99', 'Beograd', '0653100404', 'Krunska 2', '2025-12-15 16:14:18', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `card_id` (`card_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `specification_id` (`specification_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `specifications`
--
ALTER TABLE `specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prices`
--
ALTER TABLE `prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `specifications`
--
ALTER TABLE `specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cards`
--
ALTER TABLE `cards`
  ADD CONSTRAINT `cards_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`card_id`) REFERENCES `cards` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `prices`
--
ALTER TABLE `prices`
  ADD CONSTRAINT `prices_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD CONSTRAINT `product_specifications_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `product_specifications_ibfk_2` FOREIGN KEY (`specification_id`) REFERENCES `specifications` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `specifications`
--
ALTER TABLE `specifications`
  ADD CONSTRAINT `specifications_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
