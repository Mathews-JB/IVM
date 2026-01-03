-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 12:41 AM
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
-- Database: `ivm_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_headquarters` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `company_id`, `name`, `location`, `phone`, `is_headquarters`, `created_at`) VALUES
(1, 1, 'Maxim HQ', 'Lusaka Central', '+260773465435', 1, '2025-12-04 01:00:31'),
(2, 1, 'Maxim Mining Site - Kitwe', 'Kitwe, Copperbelt', '+260773465435', 0, '2025-12-04 01:00:31'),
(3, 2, 'Milo Techs Main Office', 'Lusaka', NULL, 1, '2025-12-04 01:00:31'),
(4, 3, 'Mukurich Warehouse', 'Lusaka Industrial Area', NULL, 1, '2025-12-04 01:00:31'),
(6, 3, 'Maxim Mining Site - Kitwe', 'SUDAN', '+260773465434', 0, '2025-12-06 19:07:00'),
(7, 2, 'COPPERBELT', 'COAPALA', '+260773465435', 0, '2025-12-10 13:41:39');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `company_id`, `name`, `description`, `parent_id`, `created_at`) VALUES
(1, 1, 'Mining Equipment', 'Heavy machinery and mining tools', NULL, '2025-12-04 01:00:31'),
(2, 1, 'Construction Materials', 'Building and construction supplies', NULL, '2025-12-04 01:00:31'),
(3, 2, 'Computer Hardware', 'Laptops, desktops, and peripherals', NULL, '2025-12-04 01:00:31'),
(4, 2, 'Software Licenses', 'Software and licensing', NULL, '2025-12-04 01:00:31'),
(5, 3, 'Office Supplies', 'General office supplies', NULL, '2025-12-04 01:00:31'),
(6, 3, 'Printing Materials', 'Printing and branding materials', NULL, '2025-12-04 01:00:31');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `description`, `email`, `phone`, `address`, `logo_url`, `created_at`) VALUES
(1, 'Maxim Operations', 'Mining, Construction, Engineering', 'member@gmail.com', '+260773465435', 'John Laign', NULL, '2025-12-04 00:59:43'),
(2, 'Milo Techs', 'ICT, Consultancy, Technical Services', NULL, NULL, NULL, NULL, '2025-12-04 00:59:43'),
(3, 'Mukurich', 'General Supply, Printing, Branding', NULL, NULL, NULL, NULL, '2025-12-04 00:59:43');

-- --------------------------------------------------------

--
-- Table structure for table `currency_rates`
--

CREATE TABLE `currency_rates` (
  `id` int(11) NOT NULL,
  `currency_code` varchar(3) NOT NULL,
  `currency_name` varchar(100) DEFAULT NULL,
  `rate_to_zmw` decimal(15,6) NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `currency_rates`
--

INSERT INTO `currency_rates` (`id`, `currency_code`, `currency_name`, `rate_to_zmw`, `last_updated`) VALUES
(1, 'ZMW', 'Zambian Kwacha', 1.000000, '2025-12-08 13:24:17'),
(2, 'USD', 'US Dollar', 23.090000, '2025-12-08 13:24:16'),
(3, 'EUR', 'Euro', 26.880093, '2025-12-08 13:24:17'),
(4, 'GBP', 'British Pound', 30.786667, '2025-12-08 13:24:17'),
(5, 'ZAR', 'South African Rand', 1.363046, '2025-12-08 13:24:17'),
(6, 'CNY', 'Chinese Yuan', 3.261299, '2025-12-08 13:24:16'),
(8, 'AED', NULL, 6.291553, '2025-12-08 13:24:16'),
(9, 'AFN', NULL, 0.351019, '2025-12-08 13:24:16'),
(10, 'ALL', NULL, 0.278293, '2025-12-08 13:24:16'),
(11, 'AMD', NULL, 0.060526, '2025-12-08 13:24:16'),
(12, 'ANG', NULL, 12.899441, '2025-12-08 13:24:16'),
(13, 'AOA', NULL, 0.025122, '2025-12-08 13:24:16'),
(14, 'ARS', NULL, 0.016051, '2025-12-08 13:24:16'),
(15, 'AUD', NULL, 15.291391, '2025-12-08 13:24:16'),
(16, 'AWG', NULL, 12.899441, '2025-12-08 13:24:16'),
(17, 'AZN', NULL, 13.582353, '2025-12-08 13:24:16'),
(18, 'BAM', NULL, 13.744048, '2025-12-08 13:24:16'),
(19, 'BBD', NULL, 11.545000, '2025-12-08 13:24:16'),
(20, 'BDT', NULL, 0.188767, '2025-12-08 13:24:16'),
(21, 'BGN', NULL, 13.744048, '2025-12-08 13:24:16'),
(22, 'BHD', NULL, 61.409574, '2025-12-08 13:24:16'),
(23, 'BIF', NULL, 0.007783, '2025-12-08 13:24:16'),
(24, 'BMD', NULL, 23.090000, '2025-12-08 13:24:16'),
(25, 'BND', NULL, 17.761538, '2025-12-08 13:24:16'),
(26, 'BOB', NULL, 3.331890, '2025-12-08 13:24:16'),
(27, 'BRL', NULL, 4.340226, '2025-12-08 13:24:16'),
(28, 'BSD', NULL, 23.090000, '2025-12-08 13:24:16'),
(29, 'BTN', NULL, 0.256385, '2025-12-08 13:24:16'),
(30, 'BWP', NULL, 1.684172, '2025-12-08 13:24:16'),
(31, 'BYN', NULL, 7.989619, '2025-12-08 13:24:16'),
(32, 'BZD', NULL, 11.545000, '2025-12-08 13:24:16'),
(33, 'CAD', NULL, 16.731884, '2025-12-08 13:24:16'),
(34, 'CDF', NULL, 0.010152, '2025-12-08 13:24:16'),
(35, 'CHF', NULL, 28.683230, '2025-12-08 13:24:16'),
(36, 'CLF', NULL, 990.987124, '2025-12-08 13:24:16'),
(37, 'CLP', NULL, 0.025081, '2025-12-08 13:24:16'),
(38, 'CNH', NULL, 3.265912, '2025-12-08 13:24:16'),
(40, 'COP', NULL, 0.006062, '2025-12-08 13:24:16'),
(41, 'CRC', NULL, 0.047078, '2025-12-08 13:24:16'),
(42, 'CUP', NULL, 0.962083, '2025-12-08 13:24:16'),
(43, 'CVE', NULL, 0.243823, '2025-12-08 13:24:16'),
(44, 'CZK', NULL, 1.110630, '2025-12-08 13:24:16'),
(45, 'DJF', NULL, 0.129923, '2025-12-08 13:24:16'),
(46, 'DKK', NULL, 3.602184, '2025-12-08 13:24:16'),
(47, 'DOP', NULL, 0.361516, '2025-12-08 13:24:16'),
(48, 'DZD', NULL, 0.177465, '2025-12-08 13:24:17'),
(49, 'EGP', NULL, 0.485594, '2025-12-08 13:24:17'),
(50, 'ERN', NULL, 1.539333, '2025-12-08 13:24:17'),
(51, 'ETB', NULL, 0.150237, '2025-12-08 13:24:17'),
(53, 'FJD', NULL, 10.216814, '2025-12-08 13:24:17'),
(54, 'FKP', NULL, 30.786667, '2025-12-08 13:24:17'),
(55, 'FOK', NULL, 3.602184, '2025-12-08 13:24:17'),
(57, 'GEL', NULL, 8.551852, '2025-12-08 13:24:17'),
(58, 'GGP', NULL, 30.786667, '2025-12-08 13:24:17'),
(59, 'GHS', NULL, 2.009574, '2025-12-08 13:24:17'),
(60, 'GIP', NULL, 30.786667, '2025-12-08 13:24:17'),
(61, 'GMD', NULL, 0.311228, '2025-12-08 13:24:17'),
(62, 'GNF', NULL, 0.002647, '2025-12-08 13:24:17'),
(63, 'GTQ', NULL, 3.010430, '2025-12-08 13:24:17'),
(64, 'GYD', NULL, 0.110368, '2025-12-08 13:24:17'),
(65, 'HKD', NULL, 2.967866, '2025-12-08 13:24:17'),
(66, 'HNL', NULL, 0.875948, '2025-12-08 13:24:17'),
(67, 'HRK', NULL, 3.568779, '2025-12-08 13:24:17'),
(68, 'HTG', NULL, 0.176489, '2025-12-08 13:24:17'),
(69, 'HUF', NULL, 0.070424, '2025-12-08 13:24:17'),
(70, 'IDR', NULL, 0.001385, '2025-12-08 13:24:17'),
(71, 'ILS', NULL, 7.148607, '2025-12-08 13:24:17'),
(72, 'IMP', NULL, 30.786667, '2025-12-08 13:24:17'),
(73, 'INR', NULL, 0.256385, '2025-12-08 13:24:17'),
(74, 'IQD', NULL, 0.017603, '2025-12-08 13:24:17'),
(75, 'IRR', NULL, 0.000535, '2025-12-08 13:24:17'),
(76, 'ISK', NULL, 0.180503, '2025-12-08 13:24:17'),
(77, 'JEP', NULL, 30.786667, '2025-12-08 13:24:17'),
(78, 'JMD', NULL, 0.143854, '2025-12-08 13:24:17'),
(79, 'JOD', NULL, 32.566996, '2025-12-08 13:24:17'),
(80, 'JPY', NULL, 0.148690, '2025-12-08 13:24:17'),
(81, 'KES', NULL, 0.178467, '2025-12-08 13:24:17'),
(82, 'KGS', NULL, 0.264067, '2025-12-08 13:24:17'),
(83, 'KHR', NULL, 0.005743, '2025-12-08 13:24:17'),
(84, 'KID', NULL, 15.291391, '2025-12-08 13:24:17'),
(85, 'KMF', NULL, 0.054647, '2025-12-08 13:24:17'),
(86, 'KRW', NULL, 0.015679, '2025-12-08 13:24:17'),
(87, 'KWD', NULL, 75.211726, '2025-12-08 13:24:17'),
(88, 'KYD', NULL, 27.719088, '2025-12-08 13:24:17'),
(89, 'KZT', NULL, 0.045658, '2025-12-08 13:24:17'),
(90, 'LAK', NULL, 0.001060, '2025-12-08 13:24:17'),
(91, 'LBP', NULL, 0.000258, '2025-12-08 13:24:17'),
(92, 'LKR', NULL, 0.074914, '2025-12-08 13:24:17'),
(93, 'LRD', NULL, 0.130452, '2025-12-08 13:24:17'),
(94, 'LSL', NULL, 1.363046, '2025-12-08 13:24:17'),
(95, 'LYD', NULL, 4.244485, '2025-12-08 13:24:17'),
(96, 'MAD', NULL, 2.501625, '2025-12-08 13:24:17'),
(97, 'MDL', NULL, 1.358235, '2025-12-08 13:24:17'),
(98, 'MGA', NULL, 0.005149, '2025-12-08 13:24:17'),
(99, 'MKD', NULL, 0.436484, '2025-12-08 13:24:17'),
(100, 'MMK', NULL, 0.010975, '2025-12-08 13:24:17'),
(101, 'MNT', NULL, 0.006565, '2025-12-08 13:24:17'),
(102, 'MOP', NULL, 2.879052, '2025-12-08 13:24:17'),
(103, 'MRU', NULL, 0.578697, '2025-12-08 13:24:17'),
(104, 'MUR', NULL, 0.501085, '2025-12-08 13:24:17'),
(105, 'MVR', NULL, 1.495466, '2025-12-08 13:24:17'),
(106, 'MWK', NULL, 0.013281, '2025-12-08 13:24:17'),
(107, 'MXN', NULL, 1.270077, '2025-12-08 13:24:17'),
(108, 'MYR', NULL, 5.618005, '2025-12-08 13:24:17'),
(109, 'MZN', NULL, 0.363107, '2025-12-08 13:24:17'),
(110, 'NAD', NULL, 1.363046, '2025-12-08 13:24:17'),
(111, 'NGN', NULL, 0.015918, '2025-12-08 13:24:17'),
(112, 'NIO', NULL, 0.626935, '2025-12-08 13:24:17'),
(113, 'NOK', NULL, 2.283877, '2025-12-08 13:24:17'),
(114, 'NPR', NULL, 0.160247, '2025-12-08 13:24:17'),
(115, 'NZD', NULL, 13.346821, '2025-12-08 13:24:17'),
(116, 'OMR', NULL, 60.130208, '2025-12-08 13:24:17'),
(117, 'PAB', NULL, 23.090000, '2025-12-08 13:24:17'),
(118, 'PEN', NULL, 6.851632, '2025-12-08 13:24:17'),
(119, 'PGK', NULL, 5.407494, '2025-12-08 13:24:17'),
(120, 'PHP', NULL, 0.391422, '2025-12-08 13:24:17'),
(121, 'PKR', NULL, 0.082136, '2025-12-08 13:24:17'),
(122, 'PLN', NULL, 6.360882, '2025-12-08 13:24:17'),
(123, 'PYG', NULL, 0.003320, '2025-12-08 13:24:17'),
(124, 'QAR', NULL, 6.343407, '2025-12-08 13:24:17'),
(125, 'RON', NULL, 5.283753, '2025-12-08 13:24:17'),
(126, 'RSD', NULL, 0.228977, '2025-12-08 13:24:17'),
(127, 'RUB', NULL, 0.301751, '2025-12-08 13:24:17'),
(128, 'RWF', NULL, 0.015853, '2025-12-08 13:24:17'),
(129, 'SAR', NULL, 6.157333, '2025-12-08 13:24:17'),
(130, 'SBD', NULL, 2.812424, '2025-12-08 13:24:17'),
(131, 'SCR', NULL, 1.648108, '2025-12-08 13:24:17'),
(132, 'SDG', NULL, 0.050354, '2025-12-08 13:24:17'),
(133, 'SEK', NULL, 2.456383, '2025-12-08 13:24:17'),
(134, 'SGD', NULL, 17.761538, '2025-12-08 13:24:17'),
(135, 'SHP', NULL, 30.786667, '2025-12-08 13:24:17'),
(136, 'SLE', NULL, 1.005662, '2025-12-08 13:24:17'),
(137, 'SLL', NULL, 0.001006, '2025-12-08 13:24:17'),
(138, 'SOS', NULL, 0.040490, '2025-12-08 13:24:17'),
(139, 'SRD', NULL, 0.598342, '2025-12-08 13:24:17'),
(140, 'SSP', NULL, 0.004938, '2025-12-08 13:24:17'),
(141, 'STN', NULL, 1.097433, '2025-12-08 13:24:17'),
(142, 'SYP', NULL, 0.002096, '2025-12-08 13:24:17'),
(143, 'SZL', NULL, 1.363046, '2025-12-08 13:24:17'),
(144, 'THB', NULL, 0.724279, '2025-12-08 13:24:17'),
(145, 'TJS', NULL, 2.493521, '2025-12-08 13:24:17'),
(146, 'TMT', NULL, 6.597143, '2025-12-08 13:24:17'),
(147, 'TND', NULL, 7.853741, '2025-12-08 13:24:17'),
(148, 'TOP', NULL, 9.580913, '2025-12-08 13:24:17'),
(149, 'TRY', NULL, 0.542528, '2025-12-08 13:24:17'),
(150, 'TTD', NULL, 3.405605, '2025-12-08 13:24:17'),
(151, 'TVD', NULL, 15.291391, '2025-12-08 13:24:17'),
(152, 'TWD', NULL, 0.738407, '2025-12-08 13:24:17'),
(153, 'TZS', NULL, 0.009553, '2025-12-08 13:24:17'),
(154, 'UAH', NULL, 0.547676, '2025-12-08 13:24:17'),
(155, 'UGX', NULL, 0.006522, '2025-12-08 13:24:17'),
(156, 'UYU', NULL, 0.588580, '2025-12-08 13:24:17'),
(157, 'UZS', NULL, 0.001901, '2025-12-08 13:24:17'),
(158, 'VES', NULL, 0.089520, '2025-12-08 13:24:17'),
(159, 'VND', NULL, 0.000879, '2025-12-08 13:24:17'),
(160, 'VUV', NULL, 0.189293, '2025-12-08 13:24:17'),
(161, 'WST', NULL, 8.365942, '2025-12-08 13:24:17'),
(162, 'XAF', NULL, 0.040985, '2025-12-08 13:24:17'),
(163, 'XCD', NULL, 8.551852, '2025-12-08 13:24:17'),
(164, 'XCG', NULL, 12.899441, '2025-12-08 13:24:17'),
(165, 'XDR', NULL, 31.586867, '2025-12-08 13:24:17'),
(166, 'XOF', NULL, 0.040985, '2025-12-08 13:24:17'),
(167, 'XPF', NULL, 0.225290, '2025-12-08 13:24:17'),
(168, 'YER', NULL, 0.096797, '2025-12-08 13:24:17'),
(171, 'ZWG', NULL, 0.883321, '2025-12-08 13:24:17'),
(172, 'ZWL', NULL, 0.883321, '2025-12-08 13:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `branch_id`, `quantity`, `last_updated`) VALUES
(6, 4, 3, 12, '2025-12-07 19:16:37'),
(37, 24, 1, 0, '2025-12-08 19:51:32'),
(38, 24, 2, 0, '2025-12-08 19:51:32'),
(39, 24, 3, 0, '2025-12-08 19:51:32'),
(40, 24, 4, 0, '2025-12-08 19:51:32'),
(41, 24, 6, 0, '2025-12-08 19:51:32'),
(59, 24, 7, 0, '2025-12-10 19:07:57'),
(66, 29, 1, 0, '2025-12-10 22:37:15'),
(67, 29, 2, 0, '2025-12-10 22:37:15'),
(68, 29, 3, 0, '2025-12-10 22:37:15'),
(69, 29, 7, 0, '2025-12-10 22:37:15'),
(70, 29, 4, 0, '2025-12-10 22:37:15'),
(71, 29, 6, 0, '2025-12-10 22:37:15'),
(72, 30, 1, 0, '2025-12-10 23:00:11'),
(73, 30, 2, 0, '2025-12-10 23:00:11'),
(74, 30, 3, 0, '2025-12-10 23:00:11'),
(75, 30, 7, 0, '2025-12-10 23:00:11'),
(76, 30, 4, 0, '2025-12-10 23:00:11'),
(77, 30, 6, 0, '2025-12-10 23:00:11');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `link`, `created_at`, `read_at`) VALUES
(1, 1, 'Welcome to IVM!', 'Your account has been created successfully. Start managing your inventory now.', 'success', 0, '/dashboard', '2025-12-04 04:21:50', NULL),
(2, 1, 'Low Stock Alert', '5 products are running low on stock. Please reorder soon.', 'warning', 0, '/inventory/stock', '2025-12-04 04:21:50', NULL),
(3, 1, 'New Feature', 'Sales and Purchase Orders are now available! Check them out.', 'info', 0, '/sales', '2025-12-04 04:21:50', NULL),
(4, 9, 'New Sales Order', 'Sales order #SO-20251207-0027 has been created successfully.', 'success', 1, '/sales', '2025-12-07 18:17:20', '2025-12-08 10:44:24'),
(5, 9, 'New Sales Order', 'Sales order #SO-20251207-2559 has been created successfully.', 'success', 1, '/sales', '2025-12-07 19:16:37', '2025-12-08 10:32:38'),
(6, 9, 'Low Stock Alert', '1 product(s) are running low on stock. Please reorder soon.', 'warning', 1, '/inventory/stock', '2025-12-08 10:05:16', '2025-12-08 10:32:31'),
(7, 11, 'Low Stock Alert', '3 product(s) are running low on stock. Please reorder soon.', 'warning', 1, '/inventory/stock', '2025-12-10 12:29:41', '2025-12-10 12:31:10'),
(8, 9, 'Low Stock Alert', '3 product(s) are running low on stock. Please reorder soon.', 'warning', 0, '/inventory/stock', '2025-12-10 12:54:48', NULL),
(9, 12, 'Low Stock Alert', '3 product(s) are running low on stock. Please reorder soon.', 'warning', 0, '/inventory/stock', '2025-12-10 12:55:44', NULL),
(10, 13, 'New Sales Order', 'Sales order #SO-20251210-1636 has been created successfully.', 'success', 0, '/sales', '2025-12-10 18:39:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `type` enum('stock','service','asset') NOT NULL DEFAULT 'stock',
  `unit` varchar(20) DEFAULT 'pcs',
  `price` decimal(10,2) DEFAULT 0.00,
  `reorder_level` int(11) DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Product status: 1=Active, 0=Inactive',
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `company_id`, `category_id`, `name`, `sku`, `barcode`, `description`, `type`, `unit`, `price`, `reorder_level`, `is_active`, `image_url`, `created_at`) VALUES
(4, 2, 3, 'Dell Latitude Laptop', 'MILO-LAP-001', NULL, 'Dell Latitude 5420 Business Laptop', 'stock', 'pcs', 0.00, 5, 1, NULL, '2025-12-04 01:00:31'),
(24, 2, NULL, 'WEB', 'MIL-WEB-001', NULL, '', 'service', 'pcs', 10000.00, 10, 0, NULL, '2025-12-08 19:51:32'),
(29, 2, NULL, 'JB', 'MIL-JB-001', NULL, '', 'asset', 'pcs', 0.00, 1234, 1, NULL, '2025-12-10 22:37:15'),
(30, 2, NULL, 'JB', 'MIL-JB-002', NULL, '', 'asset', 'pcs', 2000.00, 10, 1, NULL, '2025-12-10 23:00:11');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `purchase_number` varchar(50) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `purchase_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','received','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_email` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','received','cancelled') DEFAULT 'pending',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `received_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `order_number`, `branch_id`, `supplier_name`, `supplier_phone`, `supplier_email`, `total_amount`, `status`, `created_by`, `created_at`, `received_at`, `updated_at`) VALUES
(1, 'PO-2024-001', 1, 'ABC Suppliers Ltd', '+260977987654', NULL, 2500.00, 'received', 1, '2025-12-04 10:43:03', NULL, '2025-12-04 10:43:03'),
(2, 'PO-2024-002', 1, 'XYZ Trading Co', '+260966876543', NULL, 3200.00, 'pending', 1, '2025-12-04 10:43:03', NULL, '2025-12-04 10:43:03'),
(3, 'PO-2024-003', 1, 'Global Imports', '+260955765432', NULL, 1800.00, 'received', 1, '2025-12-04 10:43:03', NULL, '2025-12-04 10:43:03');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `sale_number` varchar(50) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','card','mobile_money','bank_transfer') NOT NULL DEFAULT 'cash',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_method` varchar(50) DEFAULT 'cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_orders`
--

INSERT INTO `sales_orders` (`id`, `order_number`, `branch_id`, `customer_name`, `customer_phone`, `customer_email`, `total_amount`, `status`, `created_by`, `created_at`, `updated_at`, `payment_method`) VALUES
(1, 'SO-2024-001', 1, 'John Doe', '+260977123456', NULL, 500.00, 'completed', 1, '2025-12-04 10:43:03', '2025-12-04 10:43:03', 'cash'),
(2, 'SO-2024-002', 1, 'Jane Smith', '+260966234567', NULL, 750.00, 'pending', 1, '2025-12-04 10:43:03', '2025-12-04 10:43:03', 'cash'),
(3, 'SO-2024-003', 1, 'Mike Johnson', '+260955345678', NULL, 1200.00, 'completed', 1, '2025-12-04 10:43:03', '2025-12-04 10:43:03', 'cash'),
(4, 'SO-20251207-9004', 3, 'hericon', '0773465434', 'm@gmail.com', 0.00, 'pending', 9, '2025-12-07 17:59:36', '2025-12-07 17:59:36', 'cash'),
(5, 'SO-20251207-0027', 3, 'MATHEWS MBANDA', '0773465434', 'm@gmail.com', 10000.00, 'pending', 9, '2025-12-07 18:17:20', '2025-12-07 18:17:20', 'cash'),
(6, 'SO-20251207-2559', 3, 'MATHEWS MBA', '0773465434', 'm@gmail.com', 10001.00, 'completed', 9, '2025-12-07 19:16:37', '2025-12-07 19:16:37', 'cash'),
(7, 'SO-20251210-1636', 7, 'MATHEWS', '0773465434', 'm@gmail.com', 10000.00, 'completed', 13, '2025-12-10 18:39:13', '2025-12-10 18:39:13', 'bank_transfer');

-- --------------------------------------------------------

--
-- Table structure for table `sales_order_items`
--

CREATE TABLE `sales_order_items` (
  `id` int(11) NOT NULL,
  `sales_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_order_items`
--

INSERT INTO `sales_order_items` (`id`, `sales_order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 5, 4, 2, 5000.00, 10000.00),
(2, 6, 4, 1, 10001.00, 10001.00),
(3, 7, 24, 1, 10000.00, 10000.00);

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'company_name', 'IVM System', '2025-12-04 01:00:02'),
(2, 'currency', 'ZMW', '2025-12-04 01:00:02'),
(3, 'tax_rate', '16', '2025-12-04 01:00:02'),
(4, 'receipt_footer', 'Thank you for your business!', '2025-12-04 01:00:02'),
(5, 'low_stock_alert', '1', '2025-12-04 01:00:02'),
(6, 'allow_registration', '1', '2025-12-04 08:11:38'),
(7, 'system_name', 'IVM System', '2025-12-04 08:11:24'),
(8, 'currency_symbol', 'k', '2025-12-04 08:11:38'),
(10, 'email_notifications', '1', '2025-12-04 08:11:43'),
(11, 'low_stock_alerts', '1', '2025-12-04 08:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfers`
--

CREATE TABLE `stock_transfers` (
  `id` int(11) NOT NULL,
  `transfer_number` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `from_branch_id` int(11) NOT NULL,
  `to_branch_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  `transfer_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('purchase','sale','transfer_in','transfer_out','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `product_id`, `branch_id`, `user_id`, `type`, `quantity`, `reference`, `notes`, `created_at`) VALUES
(4, 4, 3, 3, 'purchase', 20, 'PO-2024-003', 'New laptop stock', '2025-12-04 01:00:31'),
(5, 4, 3, 3, 'sale', -5, 'INV-2024-002', 'Corporate client order', '2025-12-04 01:00:31'),
(6, 4, 3, 9, 'sale', -2, 'SO-20251207-0027', NULL, '2025-12-07 18:17:20'),
(7, 4, 3, 9, 'sale', -1, 'SO-20251207-2559', NULL, '2025-12-07 19:16:37'),
(8, 24, 7, 13, 'sale', -1, 'SO-20251210-1636', NULL, '2025-12-10 18:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `role` enum('super_admin','admin','manager','staff') NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive/Deleted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `branch_id`, `username`, `email`, `phone`, `password`, `full_name`, `profile_picture`, `role`, `is_active`, `created_at`, `last_login`) VALUES
(1, 1, 'admin', NULL, NULL, '$2y$10$q/HSG0HkNVrvYjy1Zmc8e.mv0hhTqWuVupmBZwLY89OBtuQ8zcSEK', 'System Administrator', NULL, 'super_admin', 0, '2025-12-04 01:00:31', NULL),
(9, 3, 'Jordan', NULL, NULL, '$2y$10$cpUEDIo1pZni7N4D7p9RoORUK07PS2BDeQ5nSup3WWS41WNxeox9e', 'JL', 'uploads/profiles/user_9_1765200438.jpg', 'staff', 0, '2025-12-06 16:28:43', '2025-12-08 19:50:05'),
(11, NULL, 'Faith', NULL, NULL, '$2y$10$y0kuYCAvoo8Kc8besaeAb.VGH5yjsdWySyNlsjTbkLO8vCiCr7zSC', 'Faith Banda', 'uploads/profiles/user_11_1765369831.jpg', 'super_admin', 1, '2025-12-10 12:29:33', '2025-12-10 12:33:29'),
(12, 3, 'Milotech', NULL, NULL, '$2y$10$OqAH5aGTieF2Fj.QlpSxS.igkmieV0XUxl6U/YRTboMpyMIlNSqRO', 'MR Mbewe', 'uploads/profiles/user_12_1765371402.jpg', 'staff', 1, '2025-12-10 12:54:13', '2025-12-10 12:55:44'),
(13, 7, 'Judas', NULL, NULL, '$2y$10$uYil2ZjXz6WObQ4aMH5xIOCc/e2ftrR.vFeW3p5g/7zGMlUk/EWOu', 'Judas Scarriot', NULL, 'staff', 1, '2025-12-10 13:43:32', '2025-12-10 13:44:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currency_rates`
--
ALTER TABLE `currency_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `currency_code` (`currency_code`),
  ADD KEY `idx_currency_code` (`currency_code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_branch` (`product_id`,`branch_id`),
  ADD KEY `fk_inv_branch` (`branch_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode` (`barcode`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_number` (`purchase_number`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_order_id` (`purchase_order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sale_number` (`sale_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_order_id` (`sales_order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transfer_number` (`transfer_number`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `from_branch_id` (`from_branch_id`),
  ADD KEY `to_branch_id` (`to_branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `currency_rates`
--
ALTER TABLE `currency_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1009;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `branches`
--
ALTER TABLE `branches`
  ADD CONSTRAINT `fk_branch_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_category_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_inv_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_inv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_product_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `fk_purchase_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_purchase_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_purchase_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `fk_pitem_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pitem_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `purchase_orders_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `purchase_order_items_ibfk_1` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sale_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sale_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sale_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD CONSTRAINT `sales_orders_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `sales_orders_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD CONSTRAINT `sales_order_items_ibfk_1` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `fk_sitem_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sitem_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD CONSTRAINT `fk_transfer_from` FOREIGN KEY (`from_branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transfer_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transfer_to` FOREIGN KEY (`to_branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transfer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_trans_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_trans_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
