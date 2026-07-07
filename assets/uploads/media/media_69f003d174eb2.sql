-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql208.byetcluster.com
-- Generation Time: Apr 21, 2026 at 09:09 PM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41718637_lguubay`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `document_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `document_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 5, 1, 'CREATE_SEND', 'Document created and sent. Tracking: LTR-202604-0001', '::1', '2026-04-16 00:39:24'),
(2, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:40:13'),
(3, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:40:26'),
(4, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:40:30'),
(5, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:40:41'),
(6, 4, 1, 'RECEIVE', 'Received with proof photo: LTR-202604-0001', '::1', '2026-04-16 00:42:09'),
(7, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:42:58'),
(8, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:43:06'),
(9, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:43:27'),
(10, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:43:36'),
(11, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:43:46'),
(12, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:43:54'),
(13, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:44:28'),
(14, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:44:33'),
(15, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:47:35'),
(16, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:47:46'),
(17, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:47:59'),
(18, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:48:05'),
(19, 4, 1, 'FORWARD', 'Forwarded to office #10', '::1', '2026-04-16 00:49:17'),
(20, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:50:43'),
(21, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:51:02'),
(22, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:51:21'),
(23, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:51:27'),
(24, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:52:45'),
(25, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:52:52'),
(26, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:56:09'),
(27, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:56:14'),
(28, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:56:19'),
(29, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:56:31'),
(30, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 00:57:05'),
(31, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 00:57:10'),
(32, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:01:28'),
(33, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:01:37'),
(34, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:04:57'),
(35, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:05:06'),
(36, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:06:49'),
(37, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:06:55'),
(38, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:22:56'),
(39, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:23:03'),
(40, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:23:19'),
(41, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:23:41'),
(42, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:23:43'),
(43, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:24:17'),
(44, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:24:31'),
(45, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:24:37'),
(46, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 01:24:47'),
(47, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 01:24:51'),
(48, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 02:42:23'),
(49, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 02:42:34'),
(50, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 03:04:20'),
(51, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 03:04:49'),
(52, 5, 2, 'CREATE_SEND', 'Document created and sent. Tracking: LTR-202604-0002', '::1', '2026-04-16 03:05:22'),
(53, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 03:05:25'),
(54, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 03:05:30'),
(55, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 03:09:25'),
(56, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 03:09:30'),
(57, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 03:09:44'),
(58, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 03:09:49'),
(59, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 03:12:11'),
(60, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 03:12:17'),
(61, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:37:36'),
(62, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:37:49'),
(63, 5, 2, 'CANCEL', 'Cancelled by originating office [HRMO]. Reason: dafawfawfawfaw', '::1', '2026-04-16 05:38:00'),
(64, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:43:27'),
(65, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:43:33'),
(66, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:44:48'),
(67, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:44:53'),
(68, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:55:21'),
(69, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:55:42'),
(70, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:56:29'),
(71, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:56:34'),
(72, 3, 1, 'RECEIVE', 'Received with proof photo: LTR-202604-0001', '::1', '2026-04-16 05:57:57'),
(73, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 05:59:08'),
(74, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 05:59:12'),
(75, 5, 3, 'CREATE_SEND', 'Document created and sent. Tracking: CERT-202604-0001', '::1', '2026-04-16 06:01:47'),
(76, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:01:56'),
(77, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:02:02'),
(78, 2, 3, 'RECEIVE', 'Received with proof photo: CERT-202604-0001', '::1', '2026-04-16 06:03:06'),
(79, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:04:06'),
(80, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:04:11'),
(81, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:07:16'),
(82, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:07:31'),
(83, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:08:01'),
(84, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:08:30'),
(85, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:12:07'),
(86, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:12:19'),
(87, 5, 4, 'CREATE_SEND', 'Document created and sent. Tracking: LTR-202604-0002', '::1', '2026-04-16 06:12:55'),
(88, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:13:16'),
(89, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:13:22'),
(90, 2, 4, 'RECEIVE', 'Received with proof photo: LTR-202604-0002', '::1', '2026-04-16 06:14:01'),
(91, 2, 4, 'FORWARD', 'Forwarded to office #10', '::1', '2026-04-16 06:14:45'),
(92, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:15:00'),
(93, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:15:05'),
(94, 3, 4, 'RECEIVE', 'Received with proof photo: LTR-202604-0002', '::1', '2026-04-16 06:15:25'),
(95, 3, 4, 'COMPLETE', 'Document marked as completed', '::1', '2026-04-16 06:15:38'),
(96, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:16:36'),
(97, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:17:19'),
(98, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:18:06'),
(99, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:18:10'),
(100, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:23:36'),
(101, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:23:55'),
(102, 2, 3, 'COMPLETE', 'Document marked as completed', '::1', '2026-04-16 06:24:34'),
(103, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:24:36'),
(104, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:24:41'),
(105, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:27:21'),
(106, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 06:27:26'),
(107, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 06:34:58'),
(108, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 07:23:43'),
(109, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 07:26:08'),
(110, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 07:26:22'),
(111, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 07:26:39'),
(112, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 07:26:44'),
(113, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 07:27:32'),
(114, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 07:28:52'),
(115, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 07:33:50'),
(116, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 07:36:13'),
(117, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 07:46:51'),
(118, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 08:05:48'),
(119, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 08:06:01'),
(120, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 08:37:02'),
(121, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 08:37:55'),
(122, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 08:38:00'),
(123, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 08:41:36'),
(124, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 08:49:17'),
(125, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 08:50:13'),
(126, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 08:50:36'),
(127, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:23:43'),
(128, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:24:03'),
(129, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:24:27'),
(130, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:24:34'),
(131, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:25:13'),
(132, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:25:18'),
(133, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:25:27'),
(134, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:25:35'),
(135, 4, 5, 'CREATE_SEND', 'Document created and sent. Tracking: RPT-202604-0003', '::1', '2026-04-16 09:27:12'),
(136, 4, 5, 'CANCEL', 'Cancelled by originating office [MACCO]. Reason: fafawfawfawf', '::1', '2026-04-16 09:27:23'),
(137, 4, 6, 'CREATE_SEND', 'Document created and sent. Tracking: REQ-202604-0004', '::1', '2026-04-16 09:27:56'),
(138, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:28:00'),
(139, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:28:08'),
(140, 3, 6, 'RECEIVE', 'Received with proof photo: REQ-202604-0004', '::1', '2026-04-16 09:28:27'),
(141, 3, 6, 'FORWARD', 'Forwarded to office #13', '::1', '2026-04-16 09:28:52'),
(142, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:28:59'),
(143, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:29:03'),
(144, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-16 09:29:35'),
(145, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-16 09:29:41'),
(146, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-19 23:41:26'),
(147, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-19 23:43:06'),
(148, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-19 23:43:14'),
(149, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-19 23:44:38'),
(150, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-19 23:44:44'),
(151, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-19 23:45:01'),
(152, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-19 23:45:06'),
(153, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:49:13'),
(154, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:49:24'),
(155, 4, 7, 'CREATE_SEND', 'Document created and sent. Tracking: RES-202604-0005', '::1', '2026-04-20 02:49:57'),
(156, 4, 7, 'EDIT_FORWARD', 'Edited forward destination to office #2', '::1', '2026-04-20 02:50:52'),
(157, 4, 7, 'EDIT_FORWARD', 'Edited forward destination to office #3', '::1', '2026-04-20 02:51:08'),
(158, 4, 7, 'EDIT_FORWARD', 'Edited forward destination to office #2', '::1', '2026-04-20 02:51:47'),
(159, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:51:55'),
(160, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:52:01'),
(161, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:52:18'),
(162, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:52:25'),
(163, 4, 7, 'EDIT_FORWARD', 'Edited forward destination to office #10', '::1', '2026-04-20 02:53:09'),
(164, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:53:19'),
(165, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:53:26'),
(166, 3, 7, 'RECEIVE', 'Received with proof photo: RES-202604-0005', '::1', '2026-04-20 02:54:04'),
(167, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:54:16'),
(168, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:54:21'),
(169, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:56:26'),
(170, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:56:43'),
(171, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 02:59:01'),
(172, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 02:59:20'),
(173, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:00:31'),
(174, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:00:40'),
(175, 5, 8, 'CREATE_SEND', 'Document created and sent. Tracking: PRM-202604-0006', '::1', '2026-04-20 03:02:34'),
(176, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:10:58'),
(177, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:11:09'),
(178, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:11:15'),
(179, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:11:22'),
(180, 3, 8, 'RECEIVE', 'Received with proof photo: PRM-202604-0006', '::1', '2026-04-20 03:12:20'),
(181, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:12:29'),
(182, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:12:33'),
(183, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:13:07'),
(184, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:13:12'),
(185, 3, 8, 'FORWARD', 'Forwarded to office #1', '::1', '2026-04-20 03:13:55'),
(186, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:14:26'),
(187, 2, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:14:36'),
(188, 2, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 03:16:15'),
(189, 3, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 03:16:21'),
(190, 3, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 05:01:26'),
(191, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 05:01:35'),
(192, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 06:05:28'),
(193, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 06:12:23'),
(194, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 06:12:34'),
(195, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 06:13:09'),
(196, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 06:13:28'),
(197, 4, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 06:28:28'),
(198, 4, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 06:28:47'),
(199, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 06:29:39'),
(200, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 06:31:11'),
(201, 5, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 07:28:31'),
(202, 5, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 07:30:05'),
(203, 1, NULL, 'LOGIN', 'User logged in', '::1', '2026-04-20 07:30:14'),
(204, 1, NULL, 'LOGOUT', 'User logged out', '::1', '2026-04-20 08:02:22'),
(205, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '::1', '2026-04-20 08:02:48'),
(206, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '::1', '2026-04-20 08:02:51'),
(207, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '::1', '2026-04-20 08:03:19'),
(208, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '::1', '2026-04-20 08:06:08'),
(209, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-20 08:06:15'),
(210, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-20 08:21:42'),
(211, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '::1', '2026-04-20 08:21:49'),
(212, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '::1', '2026-04-20 08:22:38'),
(213, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-20 08:22:46'),
(214, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-20 08:25:27'),
(215, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '::1', '2026-04-20 08:25:46'),
(216, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '::1', '2026-04-20 08:50:51'),
(217, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-20 08:51:01'),
(218, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-20 09:16:37'),
(219, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '::1', '2026-04-20 09:27:05'),
(220, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '127.0.0.1', '2026-04-20 12:28:40'),
(221, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '127.0.0.1', '2026-04-20 12:30:27'),
(222, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '127.0.0.1', '2026-04-20 12:30:38'),
(223, 5, NULL, 'ADD_DOC_TYPE', 'Quick-added document type: Leave (LVE)', '127.0.0.1', '2026-04-20 12:38:55'),
(224, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '127.0.0.1', '2026-04-20 12:39:16'),
(225, 4, NULL, 'LOGIN', 'Maria Elena L. Amodia (MACCO) logged in', '127.0.0.1', '2026-04-20 12:39:40'),
(226, 4, NULL, 'ADD_DOC_TYPE', 'Quick-added document type: Baka_Kinilo (BAKI)', '127.0.0.1', '2026-04-20 12:40:43'),
(227, 4, NULL, 'LOGOUT', 'Maria Elena L. Amodia (MACCO) logged out', '127.0.0.1', '2026-04-20 12:40:55'),
(228, 2, NULL, 'LOGIN', 'Violeta Reyes (OMYO) logged in', '127.0.0.1', '2026-04-20 12:41:12'),
(229, 2, NULL, 'LOGOUT', 'Violeta Reyes (OMYO) logged out', '127.0.0.1', '2026-04-20 12:41:55'),
(230, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '127.0.0.1', '2026-04-20 12:42:05'),
(231, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '127.0.0.1', '2026-04-20 12:59:21'),
(232, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '127.0.0.1', '2026-04-20 12:59:36'),
(233, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '127.0.0.1', '2026-04-20 13:00:36'),
(234, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 02:02:59'),
(235, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '::1', '2026-04-21 02:04:23'),
(236, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '::1', '2026-04-21 02:05:25'),
(237, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '::1', '2026-04-21 02:06:24'),
(238, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '::1', '2026-04-21 03:06:47'),
(239, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 03:07:06'),
(240, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 03:07:45'),
(241, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 03:10:34'),
(242, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 03:13:27'),
(243, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 03:14:32'),
(244, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 03:17:42'),
(245, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 03:21:48'),
(246, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 03:21:55'),
(247, 4, NULL, 'LOGIN', 'Maria Elena L. Amodia (MACCO) logged in', '::1', '2026-04-21 03:22:01'),
(248, 4, NULL, 'LOGOUT', 'Maria Elena L. Amodia (MACCO) logged out', '::1', '2026-04-21 03:22:05'),
(249, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 03:22:22'),
(250, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 03:36:38'),
(251, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 06:10:00'),
(252, 5, 8, 'CANCEL', 'Cancelled by originating office [HRMO]. Reason: locking req', '::1', '2026-04-21 06:11:34'),
(253, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 06:20:25'),
(254, 4, NULL, 'LOGIN', 'Maria Elena L. Amodia (MACCO) logged in', '::1', '2026-04-21 06:20:33'),
(255, 4, 7, 'CANCEL', 'Cancelled by originating office [MACCO]. Reason: fafawfawf', '::1', '2026-04-21 06:22:00'),
(256, 4, NULL, 'LOGOUT', 'Maria Elena L. Amodia (MACCO) logged out', '::1', '2026-04-21 06:23:06'),
(257, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '::1', '2026-04-21 06:23:15'),
(258, 6, 6, 'RECEIVE', 'Received with proof photo: REQ-202604-0004', '::1', '2026-04-21 06:24:00'),
(259, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '::1', '2026-04-21 08:32:55'),
(260, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '::1', '2026-04-21 08:33:08'),
(261, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '::1', '2026-04-21 08:33:37'),
(262, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 08:34:10'),
(263, 5, 9, 'CREATE_SEND', 'Document created and sent. Tracking: MEMO-202604-0007', '::1', '2026-04-21 08:35:02'),
(264, 5, NULL, 'ADD_DOC_TYPE', 'Quick-added document type: RESCHEDULE (RSDL)', '::1', '2026-04-21 08:35:44'),
(265, 5, 10, 'CREATE_SEND', 'Document created and sent. Tracking: RSDL-202604-0008', '::1', '2026-04-21 08:36:30'),
(266, 5, 10, 'EDIT_FORWARD', 'Edited forward destination to office #1', '::1', '2026-04-21 08:36:57'),
(267, 5, 10, 'CANCEL', 'Cancelled by originating office [HRMO]. Reason: sorry', '::1', '2026-04-21 08:37:16'),
(268, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 08:37:34'),
(269, 4, NULL, 'LOGIN', 'Maria Elena L. Amodia (MACCO) logged in', '::1', '2026-04-21 08:37:40'),
(270, 4, 9, 'RECEIVE', 'Received with proof photo: MEMO-202604-0007', '::1', '2026-04-21 08:37:54'),
(271, 4, 9, 'FORWARD', 'Forwarded to office #10', '::1', '2026-04-21 08:38:14'),
(272, 4, NULL, 'LOGOUT', 'Maria Elena L. Amodia (MACCO) logged out', '::1', '2026-04-21 08:38:28'),
(273, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '::1', '2026-04-21 08:38:33'),
(274, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '::1', '2026-04-21 08:38:42'),
(275, 3, NULL, 'LOGIN', 'Elizabeth Pabalan (MTO) logged in', '::1', '2026-04-21 08:38:48'),
(276, 3, 9, 'RECEIVE', 'Received with proof photo: MEMO-202604-0007', '::1', '2026-04-21 08:39:04'),
(277, 3, 9, 'COMPLETE', 'Document marked as completed', '::1', '2026-04-21 08:39:17'),
(278, 3, NULL, 'LOGOUT', 'Elizabeth Pabalan (MTO) logged out', '::1', '2026-04-21 08:39:30'),
(279, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '180.191.230.65', '2026-04-21 23:37:41'),
(280, 5, NULL, 'LOGIN', 'Joy Ajoc (HRMO) logged in', '122.54.133.183', '2026-04-21 23:41:52'),
(281, 4, NULL, 'LOGIN', 'Maria Elena L. Amodia (MACCO) logged in', '122.54.133.183', '2026-04-21 23:43:05'),
(282, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '180.191.230.65', '2026-04-21 23:43:59'),
(283, 5, 11, 'CREATE_SEND', 'Document created and sent. Tracking: MEMO-202604-0009', '122.54.133.183', '2026-04-21 23:45:28'),
(284, 4, 11, 'RECEIVE', 'Received with proof photo: MEMO-202604-0009', '122.54.133.183', '2026-04-21 23:46:13'),
(285, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '180.191.230.65', '2026-04-21 23:46:36'),
(286, 5, NULL, 'LOGOUT', 'Joy Ajoc (HRMO) logged out', '122.54.133.183', '2026-04-21 23:58:48'),
(287, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '122.54.133.183', '2026-04-22 00:05:45'),
(288, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '122.54.133.183', '2026-04-22 00:06:26'),
(289, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '180.191.230.65', '2026-04-22 01:04:38'),
(290, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '180.191.230.65', '2026-04-22 01:05:09'),
(291, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '122.54.133.183', '2026-04-22 01:07:48'),
(292, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '180.191.230.65', '2026-04-22 01:08:35'),
(293, 1, NULL, 'LOGOUT', 'Mendez Company (OMYO) logged out', '122.54.133.183', '2026-04-22 01:08:41'),
(294, 1, NULL, 'LOGIN', 'Mendez Company (OMYO) logged in', '180.191.230.65', '2026-04-22 01:08:43'),
(295, 6, NULL, 'LOGIN', 'John Marlo Mendez (HRMO) logged in', '122.54.133.183', '2026-04-22 01:09:01'),
(296, 6, NULL, 'LOGOUT', 'John Marlo Mendez (HRMO) logged out', '122.54.133.183', '2026-04-22 01:09:37');

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `tracking_number` varchar(50) NOT NULL,
  `document_type_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `from_office_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `priority` enum('normal','urgent','confidential') DEFAULT 'normal',
  `status` enum('draft','sent','received','forwarded','completed','returned','cancelled') DEFAULT 'draft',
  `cancelled_by` int(11) DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_sent` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `tracking_number`, `document_type_id`, `subject`, `description`, `from_office_id`, `sender_id`, `priority`, `status`, `cancelled_by`, `cancelled_at`, `cancel_reason`, `date_created`, `date_sent`) VALUES
(3, 'CERT-202604-0001', 5, 'Increase', 'Mr. Jeffrey Tubo', 13, 5, 'confidential', 'completed', NULL, NULL, NULL, '2026-04-16 06:01:47', '2026-04-16 06:01:47'),
(4, 'LTR-202604-0002', 2, 'Promotion', 'Ms. Kit kit Paredes', 13, 5, 'urgent', 'completed', NULL, NULL, NULL, '2026-04-16 06:12:55', '2026-04-16 06:12:55'),
(5, 'RPT-202604-0003', 6, 'leave', 'ako', 11, 4, 'confidential', 'cancelled', 4, '2026-04-16 09:27:23', 'fafawfawfawf', '2026-04-16 09:27:12', '2026-04-16 09:27:12'),
(6, 'REQ-202604-0004', 7, 'PR', 'Computer', 11, 4, 'urgent', 'received', NULL, NULL, NULL, '2026-04-16 09:27:55', '2026-04-16 09:27:55'),
(7, 'RES-202604-0005', 3, 'CHANGES', 'ok', 11, 4, 'urgent', 'cancelled', 4, '2026-04-21 06:22:00', 'fafawfawf', '2026-04-20 02:49:57', '2026-04-20 02:49:57'),
(8, 'PRM-202604-0006', 10, 'MUTTDA', 'Tricycle', 13, 5, 'urgent', 'cancelled', 5, '2026-04-21 06:11:34', 'locking req', '2026-04-20 03:02:34', '2026-04-20 03:02:34'),
(9, 'MEMO-202604-0007', 1, 'holiday', 'FIESTA', 13, 5, 'confidential', 'completed', NULL, NULL, NULL, '2026-04-21 08:35:02', '2026-04-21 08:35:02'),
(10, 'RSDL-202604-0008', 14, 'SCHEDULE', 'MAO LAGI', 13, 5, 'confidential', 'cancelled', 5, '2026-04-21 08:37:16', 'sorry', '2026-04-21 08:36:30', '2026-04-21 08:36:30'),
(11, 'MEMO-202604-0009', 1, 'DONE', 'System', 13, 5, 'normal', 'received', NULL, NULL, NULL, '2026-04-21 23:45:28', '2026-04-21 23:45:28');

-- --------------------------------------------------------

--
-- Table structure for table `document_types`
--

CREATE TABLE `document_types` (
  `id` int(11) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `prefix` varchar(10) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document_types`
--

INSERT INTO `document_types` (`id`, `type_name`, `prefix`, `description`) VALUES
(1, 'Memorandum', 'MEMO', 'Internal office memoranda'),
(2, 'Letter', 'LTR', 'Official letters'),
(3, 'Resolution', 'RES', 'Sangguniang Bayan resolutions'),
(4, 'Ordinance', 'ORD', 'Municipal ordinances'),
(5, 'Certificate', 'CERT', 'Official certificates'),
(6, 'Report', 'RPT', 'Official reports'),
(7, 'Request', 'REQ', 'Official requests'),
(8, 'Endorsement', 'END', 'Document endorsements'),
(9, 'Notice', 'NOT', 'Official notices'),
(10, 'Permit', 'PRM', 'Municipal permits'),
(12, 'Leave', 'LVE', 'form'),
(13, 'Baka_Kinilo', 'BAKI', 'lima kilo'),
(14, 'RESCHEDULE', 'RSDL', 'fiesta');

-- --------------------------------------------------------

--
-- Table structure for table `offices`
--

CREATE TABLE `offices` (
  `id` int(11) NOT NULL,
  `office_code` varchar(20) NOT NULL,
  `office_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offices`
--

INSERT INTO `offices` (`id`, `office_code`, `office_name`, `description`, `created_at`) VALUES
(1, 'OMYO', 'Office of the Mayor', 'Office of the Local Chief Executive', '2026-04-16 00:36:35'),
(2, 'OVMO', 'Office of the Vice Mayor', 'Office of the Vice Mayor', '2026-04-16 00:36:35'),
(3, 'OSBO', 'Sangguniang Bayan Office', 'Legislative Council', '2026-04-16 00:36:35'),
(4, 'CADM', 'Civil Registrar Office', 'Vital records and civil registration', '2026-04-16 00:36:35'),
(5, 'MENRO', 'Municipal Environment & Natural Resources', 'Environmental management', '2026-04-16 00:36:35'),
(6, 'MSWD', 'Municipal Social Welfare & Development', 'Social welfare services', '2026-04-16 00:36:35'),
(7, 'MHO', 'Municipal Health Office', 'Public health services', '2026-04-16 00:36:35'),
(8, 'MASSO', 'Municipal Agriculture Office', 'Agricultural services', '2026-04-16 00:36:35'),
(9, 'MPDO', 'Municipal Planning & Development', 'Planning and development office', '2026-04-16 00:36:35'),
(10, 'MTO', 'Municipal Treasurer Office', 'Financial management', '2026-04-16 00:36:35'),
(11, 'MACCO', 'Municipal Accountant\'s Office', 'Accounting and auditing', '2026-04-16 00:36:35'),
(12, 'MASSO2', 'Municipal Assessor Office', 'Property assessment', '2026-04-16 00:36:35'),
(13, 'HRMO', 'Human Resource Management Office', 'Personnel management', '2026-04-16 00:36:35'),
(14, 'DILG', 'DILG Office', 'Department of Interior and Local Government', '2026-04-16 00:36:35'),
(15, 'COMELEC', 'COMELEC Office', 'Commission on Elections', '2026-04-16 00:36:35');

-- --------------------------------------------------------

--
-- Table structure for table `transmittals`
--

CREATE TABLE `transmittals` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `from_office_id` int(11) NOT NULL,
  `from_user_id` int(11) NOT NULL,
  `to_office_id` int(11) NOT NULL,
  `to_user_id` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `proof_photo` varchar(500) DEFAULT NULL,
  `action_taken` varchar(150) DEFAULT NULL,
  `status` enum('pending','received','forwarded','completed','returned','cancelled') DEFAULT 'pending',
  `date_sent` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_received` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transmittals`
--

INSERT INTO `transmittals` (`id`, `document_id`, `from_office_id`, `from_user_id`, `to_office_id`, `to_user_id`, `remarks`, `proof_photo`, `action_taken`, `status`, `date_sent`, `date_received`) VALUES
(4, 3, 13, 5, 1, NULL, 'appr', 'uploads/proofs/proof_1776319386_9a8e7a9e.jpg', 'Completed', 'completed', '2026-04-16 06:01:47', '2026-04-16 06:24:34'),
(5, 4, 13, 5, 1, NULL, 'payroll maker', 'uploads/proofs/proof_1776320041_f8db5e91.jpg', 'cash purpose', 'forwarded', '2026-04-16 06:12:55', '2026-04-16 06:14:01'),
(6, 4, 1, 2, 10, NULL, 'approved', 'uploads/proofs/proof_1776320125_75302b53.jpeg', 'Completed', 'completed', '2026-04-16 06:14:45', '2026-04-16 06:15:38'),
(7, 5, 11, 4, 3, NULL, 'HR', NULL, NULL, 'cancelled', '2026-04-16 09:27:12', NULL),
(8, 6, 11, 4, 10, NULL, 'afaf', 'uploads/proofs/proof_1776331707_7c1a295b.jpeg', 'cash purpose', 'forwarded', '2026-04-16 09:27:55', '2026-04-16 09:28:27'),
(9, 6, 10, 3, 13, NULL, 'afaf', 'uploads/proofs/proof_1776752640_03a76b22.jpeg', 'cash purpose', 'received', '2026-04-16 09:28:52', '2026-04-21 06:24:00'),
(10, 7, 11, 4, 10, NULL, 'approved', 'uploads/proofs/proof_1776653644_8b0b6936.jpeg', 'Forwarded', 'cancelled', '2026-04-20 02:49:57', '2026-04-20 02:54:04'),
(11, 8, 13, 5, 10, NULL, 'for approval', 'uploads/proofs/proof_1776654739_b94a3335.jpeg', 'for approved', 'forwarded', '2026-04-20 03:02:34', '2026-04-20 03:12:19'),
(12, 8, 10, 3, 1, NULL, 'for approval', NULL, 'for approved', 'cancelled', '2026-04-20 03:13:55', NULL),
(13, 9, 13, 5, 11, NULL, 'ayaw kalimot', 'uploads/proofs/proof_1776760674_b4de0a5f.jpg', 'ok', 'forwarded', '2026-04-21 08:35:02', '2026-04-21 08:37:54'),
(14, 10, 13, 5, 1, NULL, 'approved', NULL, 'review', 'cancelled', '2026-04-21 08:36:30', NULL),
(15, 9, 11, 4, 10, NULL, 'docu', 'uploads/proofs/proof_1776760744_b3524658.png', 'Completed', 'completed', '2026-04-21 08:38:13', '2026-04-21 08:39:17'),
(16, 11, 13, 5, 11, NULL, 'HR', 'uploads/proofs/proof_1776815173_a1998a77.jpeg', NULL, 'received', '2026-04-21 23:45:28', '2026-04-21 23:46:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `office_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `office_id`, `username`, `password`, `full_name`, `position`, `email`, `role`, `status`, `created_at`) VALUES
(1, 1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mendez Company', 'IT Administrator', 'admin@lgu.gov.ph', 'admin', 'active', '2026-04-16 00:36:36'),
(2, 1, 'mayor_office', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Violeta Reyes', 'Municipal Mayor', 'mayor@lgu.gov.ph', 'staff', 'active', '2026-04-16 00:36:36'),
(3, 10, 'treasurer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Elizabeth Pabalan', 'Municipal Treasurer', 'treasurer@lgu.gov.ph', 'staff', 'active', '2026-04-16 00:36:36'),
(4, 11, 'accountant', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maria Elena L. Amodia', 'Municipal Accountant', 'accountant@lgu.gov.ph', 'staff', 'active', '2026-04-16 00:36:36'),
(5, 13, 'hrmo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Joy Ajoc', 'HRMO Head', 'hrmo@lgu.gov.ph', 'staff', 'active', '2026-04-16 00:36:36'),
(6, 13, 'john', '$2y$10$xMZquqprbHdHZFmW7iZRYes1pIZAden0rZF/8qJTVD6TL8m6H7ENm', 'John Marlo Mendez', 'IT / KO', 'johnmarlo1401@gmail.com', 'admin', 'active', '2026-04-20 12:44:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_number` (`tracking_number`),
  ADD KEY `document_type_id` (`document_type_id`),
  ADD KEY `from_office_id` (`from_office_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `document_types`
--
ALTER TABLE `document_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `office_code` (`office_code`);

--
-- Indexes for table `transmittals`
--
ALTER TABLE `transmittals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `from_office_id` (`from_office_id`),
  ADD KEY `from_user_id` (`from_user_id`),
  ADD KEY `to_office_id` (`to_office_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `office_id` (`office_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=297;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `document_types`
--
ALTER TABLE `document_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `offices`
--
ALTER TABLE `offices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transmittals`
--
ALTER TABLE `transmittals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `attachments_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`),
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`from_office_id`) REFERENCES `offices` (`id`),
  ADD CONSTRAINT `documents_ibfk_3` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transmittals`
--
ALTER TABLE `transmittals`
  ADD CONSTRAINT `transmittals_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `transmittals_ibfk_2` FOREIGN KEY (`from_office_id`) REFERENCES `offices` (`id`),
  ADD CONSTRAINT `transmittals_ibfk_3` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transmittals_ibfk_4` FOREIGN KEY (`to_office_id`) REFERENCES `offices` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
