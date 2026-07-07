-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2026 at 10:45 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sieloves_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `target_type` varchar(50) DEFAULT NULL,
  `target_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `target_type`, `target_id`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-17 09:39:03'),
(2, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-17 09:39:19'),
(3, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-17 09:41:21'),
(4, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-17 10:19:28'),
(5, 1, 'user_created', 'Admin created user: sieloves. Password: sieloves2026. Codes generated.', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 11:34:12'),
(6, 1, 'user_created', 'Admin created user: author1.', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 11:37:50'),
(7, 1, 'user_updated', 'Admin updated profile for user ID 3: author1', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 11:38:17'),
(8, 1, 'user_updated', 'Admin updated profile for user ID 3: author1', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 11:42:39'),
(9, 1, 'user_updated', 'Admin updated profile for user ID 3: author1', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 11:42:46'),
(10, 1, 'role_created', 'Created new role: Ownerdadadd', 'role', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:10:01'),
(11, 1, 'permission_created', 'Created global permission: view_dashboard', 'system', 12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:24:37'),
(12, 1, 'permission_created', 'Created global permission: user_print', 'system', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:25:44'),
(13, 1, 'permission_created', 'Created global permission: logs_delete', 'system', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:27:43'),
(14, 1, 'permission_created', 'Created global permission: logs_print', 'system', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:28:09'),
(15, 1, 'permission_edited', 'Edited global permission ID: 5', 'system', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:30:03'),
(16, 1, 'permission_created', 'Created global permission: stories_view', 'system', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:30:37'),
(17, 1, 'permission_created', 'Created global permission: story_create', 'system', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:30:54'),
(18, 1, 'permission_created', 'Created global permission: draft_view', 'system', 18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:31:13'),
(19, 1, 'permission_created', 'Created global permission: chapters_view', 'system', 19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:31:38'),
(20, 1, 'permission_created', 'Created global permission: role_perm_view', 'system', 20, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:35:46'),
(21, 1, 'permission_edited', 'Edited global permission ID: 20', 'system', 20, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:36:24'),
(22, 1, 'permission_created', 'Created global permission: role_edit', 'system', 21, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:36:53'),
(23, 1, 'permission_created', 'Created global permission: role_delete', 'system', 22, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:37:12'),
(24, 1, 'permission_created', 'Created global permission: permissions_manage', 'system', 23, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:37:37'),
(25, 1, 'permission_created', 'Created global permission: role_add', 'system', 24, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:38:08'),
(26, 1, 'permission_created', 'Created global permission: permissions_add', 'system', 25, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:38:41'),
(27, 1, 'permission_created', 'Created global permission: permissions_edit', 'system', 26, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:38:57'),
(28, 1, 'permission_created', 'Created global permission: permissions_delete', 'system', 27, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:39:30'),
(29, 1, 'permission_created', 'Created global permission: permissions_print', 'system', 28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:40:27'),
(30, 1, 'role_permissions_updated', 'Updated permissions for role ID: 1', 'role', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:46:38'),
(31, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:55:39'),
(32, 1, 'role_permissions_updated', 'Updated permissions for role ID: 4', 'role', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:55:57'),
(33, 1, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:58:17'),
(34, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 12:58:22'),
(35, 1, 'role_permissions_updated', 'Updated permissions for role ID: 4', 'role', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:07:26'),
(36, 1, 'role_permissions_updated', 'Updated permissions for role ID: 4', 'role', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:07:37'),
(37, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:13:24'),
(38, 9999, 'dev_bypass_login', 'Developer successfully bypassed login using Role ID 2', 'system', 9999, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:19:38'),
(39, 9999, 'dev_bypass_login', 'Developer successfully bypassed login using Role ID 2', 'system', 9999, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:25:56'),
(40, 1, 'user_created', 'Admin created user: Alvin.', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:31:25'),
(41, 1, 'permission_created', 'Created global permission: user_reset_pass', 'system', 29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:32:50'),
(42, 1, 'user_password_reset', 'Admin reset password for user ID 3', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:34:00'),
(43, 1, 'user_password_reset', 'Admin reset password for user ID 3', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:36:17'),
(44, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-17 13:37:19'),
(45, 3, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:38:04'),
(46, 3, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:38:10'),
(47, 3, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:40:27'),
(48, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:40:47'),
(49, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:43:40'),
(50, 1, 'user_updated', 'Admin updated profile for user ID 4: Alvin', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 13:53:35'),
(51, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:04:51'),
(52, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:05:56'),
(53, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:11:26'),
(54, 3, 'permission_edited', 'Edited global permission ID: 6', 'system', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:15:16'),
(55, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:15:43'),
(56, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:16:03'),
(57, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:16:35'),
(58, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:17:03'),
(59, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:23:05'),
(60, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:27:47'),
(61, 1, 'permission_created', 'Created global permission: tag_view', 'system', 49, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:31:32'),
(62, 1, 'permission_created', 'Created global permission: tag_edit', 'system', 50, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:32:00'),
(63, 1, 'permission_created', 'Created global permission: tag_delete', 'system', 51, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:32:19'),
(64, 1, 'permission_created', 'Created global permission: tag_print', 'system', 52, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:32:36'),
(65, 1, 'permission_deleted', 'Deleted global permission ID: 8', 'system', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:32:52'),
(66, 1, 'permission_created', 'Created global permission: tag_add', 'system', 53, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:33:14'),
(67, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:34:34'),
(68, 1, 'permission_created', 'Created global permission: type_view', 'system', 54, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:36:17'),
(69, 3, 'tag_updated', 'Updated tag ID 2: Cyberpunk', 'tag', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:37:11'),
(70, 3, 'tag_updated', 'Updated tag ID 2: Cyberpunk', 'tag', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:37:20'),
(71, 3, 'tag_created', 'Created tag: Horror', 'tag', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:37:52'),
(72, 3, 'tag_created', 'Created tag: dadadad', 'tag', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:38:04'),
(73, 3, 'tag_deleted', 'Deleted tag ID: 7', 'tag', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:38:10'),
(74, 3, 'tag_created', 'Created tag: Love Story', 'tag', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:38:22'),
(75, 3, 'tag_created', 'Created tag: dadad', 'tag', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:39:57'),
(76, 3, 'tag_updated', 'Updated tag ID 11: Romance', 'tag', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:40:24'),
(77, 3, 'tag_deleted', 'Deleted tag ID: 11', 'tag', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:41:15'),
(78, 3, 'tag_created', 'Created tag: Drama', 'tag', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:41:35'),
(79, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:42:08'),
(80, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:42:40'),
(81, 1, 'permission_created', 'Created global permission: type_add', 'system', 55, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:45:11'),
(82, 1, 'permission_created', 'Created global permission: type_edit', 'system', 56, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:45:26'),
(83, 1, 'permission_created', 'Created global permission: type_delete', 'system', 57, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:45:45'),
(84, 1, 'permission_created', 'Created global permission: type__print', 'system', 58, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:46:03'),
(85, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:50:37'),
(86, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:50:53'),
(87, 3, 'type_created', 'Created content type: Confession (genre)', 'category', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:55:24'),
(88, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 14:56:27'),
(89, 1, 'permission_deleted', 'Deleted global permission ID: 19', 'system', 19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:04:52'),
(90, 1, 'permission_created', 'Created global permission: chapters_view', 'system', 59, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:05:13'),
(91, 1, 'permission_created', 'Created global permission: chapter_add', 'system', 60, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:05:33'),
(92, 1, 'permission_created', 'Created global permission: chapters_edit', 'system', 61, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:05:52'),
(93, 1, 'permission_created', 'Created global permission: chapters_delete', 'system', 62, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:06:10'),
(94, 1, 'permission_created', 'Created global permission: chapters_print', 'system', 63, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:06:24'),
(95, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-17 15:08:35'),
(96, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 01:48:10'),
(97, 3, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 01:48:56'),
(98, 3, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 01:49:04'),
(99, 3, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 01:49:11'),
(100, 3, 'story_created', 'Created Story ID 1: Echoes of Yesterday', 'story', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 02:47:19'),
(101, 1, 'permission_created', 'Created global permission: story_export', 'system', 64, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 03:19:44'),
(102, 3, 'story_status_updated', 'Updated status of Story ID 1 to published', 'story', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 03:23:22'),
(103, 3, 'story_status_updated', 'Updated status of Story ID 1 to draft', 'story', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 03:28:50'),
(104, 3, 'story_status_updated', 'Updated status of Story ID 1 to published', 'story', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 03:28:56'),
(105, 1, 'role_permissions_updated', 'Updated permissions for role ID: 4', 'role', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 03:45:21'),
(106, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 03:46:09'),
(107, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 03:46:56'),
(108, 1, 'story_created', 'Created Story ID 2: Romansa at Emosyon', 'story', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 03:57:59'),
(109, 1, 'chapter_created', 'Added Chapter 1 to Story 1: The Return', 'chapter', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:07:02'),
(110, 1, 'chapter_updated', 'Updated Chapter ID 1: The Return', 'chapter', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:07:15'),
(111, 1, 'chapter_created', 'Added Chapter 1 to Story 2: Pagbalik sa Nakaraan', 'chapter', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:08:46'),
(112, 1, 'chapter_created', 'Added Chapter 2 to Story 1: Old Flames', 'chapter', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:12:07'),
(113, 1, 'chapter_created', 'Added Chapter 3 to Story 1: Between Then and Now', 'chapter', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:12:25'),
(114, 1, 'chapter_created', 'Added Chapter 4 to Story 1: The Truth Beneath', 'chapter', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:12:41'),
(115, 1, 'chapter_created', 'Added Chapter 5 to Story 1: A Second Chance', 'chapter', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:12:55'),
(116, 1, 'permission_created', 'Created global permission: episode_view', 'system', 65, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:33:28'),
(117, 1, 'permission_created', 'Created global permission: episode_add', 'system', 66, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:33:49'),
(118, 1, 'permission_created', 'Created global permission: episode_edit', 'system', 67, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:34:00'),
(119, 1, 'permission_created', 'Created global permission: episode_delete', 'system', 68, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:34:11'),
(120, 1, 'permission_created', 'Created global permission: episode_manage', 'system', 69, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:34:38'),
(121, 1, 'permission_created', 'Created global permission: episode_print', 'system', 70, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 04:34:52'),
(122, 1, 'episode_created', 'Added Episode 1 to Chapter 1: Back to Where It Hurts', 'episode', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 05:11:44'),
(123, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 05:18:26'),
(124, 3, 'episode_created', 'Added Episode 1 to Chapter 3: Familiar Streets, Unfamiliar Heart', 'episode', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 05:20:11'),
(125, 1, 'story_status_updated', 'Updated status of Story ID 2 to published', 'story', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 05:29:26'),
(126, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-18 05:41:39'),
(127, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 06:06:20'),
(128, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 06:15:58'),
(129, 3, 'episode_created', 'Added Episode 3 to Chapter 1: The Unexpected Encounter', 'episode', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:33:31'),
(130, 3, 'episode_created', 'Added Episode 1 to Chapter 2: Ang sakit', 'episode', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:40:13'),
(131, 3, 'episode_created', 'Added Episode 4 to Chapter 1: modules/episodes.php', 'episode', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:41:24'),
(132, 3, 'episode_deleted', 'Deleted episode ID: 9', 'episode', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:41:34'),
(133, 3, 'episode_created', 'Added Episode 4 to Chapter 1: 📖 Chapter 2: Old Flames  Episode 2.1 – Words Left Unsaid', 'episode', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:47:29'),
(134, 3, 'episode_created', 'Added Episode 1 to Chapter 3: Words Left Unsaid', 'episode', 13, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-18 06:50:25'),
(135, 3, 'episode_deleted', 'Deleted episode ID: 11', 'episode', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 06:50:43'),
(136, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 07:17:18'),
(137, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 07:22:08'),
(138, 1, 'permission_created', 'Created global permission: chapter_create', 'system', 71, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 07:24:17'),
(139, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 07:24:31'),
(140, 3, 'story_updated', 'Updated Story ID 1: Echoes of Yesterday', 'story', 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-18 07:28:34'),
(141, 3, 'chapter_created', 'Added Prologue to Story 1: Before the Silence', 'chapter', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 07:57:16'),
(142, 3, 'story_created', 'Created Story ID 3: Midnight Between Us', 'story', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:12:55'),
(143, 3, 'chapter_created', 'Added Chapter 1 to Story 3: The Return', 'chapter', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:15:28'),
(144, 3, 'chapter_created', 'Added Prologue to Story 3: The Last Day We Were Us', 'chapter', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:16:46'),
(145, 3, 'episode_updated', 'Updated Episode ID 13: Words Left Unsaid', 'episode', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:18:02'),
(146, 3, 'chapter_created', 'Added Chapter 2 to Story 3: Old Flames', 'chapter', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:19:41'),
(147, 3, 'chapter_created', 'Added Chapter 3 to Story 3: Cracks in the Past', 'chapter', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:32:49'),
(148, 3, 'chapter_updated', 'Updated Chapter ID 11: Close Yet Far', 'chapter', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:34:17'),
(149, 3, 'chapter_created', 'Added Chapter 4 to Story 3: Cracks in the Past', 'chapter', 12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:34:59'),
(150, 3, 'chapter_created', 'Added Chapter 5 to Story 3: The Things We Hide', 'chapter', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:36:03'),
(151, 3, 'chapter_created', 'Added Chapter 6 to Story 3: Falling Again', 'chapter', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:36:48'),
(152, 3, 'chapter_created', 'Added Chapter 7 to Story 3: When It Gets Complicated', 'chapter', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:37:25'),
(153, 3, 'chapter_created', 'Added Chapter 8 to Story 3: Breaking Point', 'chapter', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:38:04'),
(154, 3, 'chapter_created', 'Added Chapter 9 to Story 3: Time Apart', 'chapter', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:38:44'),
(155, 3, 'chapter_created', 'Added Chapter 10 to Story 3: Midnight Between Us', 'chapter', 18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:39:17'),
(156, 3, 'chapter_created', 'Added Epilogue to Story 3: Epilogue: After Midnight', 'chapter', 25, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-18 08:51:00'),
(157, 3, 'chapter_created', 'Added Special to Story 3: “What If We Met Sooner?”', 'chapter', 26, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:53:14'),
(158, 3, 'chapter_created', 'Added Special to Story 3: “The Version of Me You Didn’t Know”', 'chapter', 27, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 08:57:22'),
(159, 3, 'story_created', 'Created Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:03:21'),
(160, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:29:35'),
(161, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:31:23'),
(162, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:31:23'),
(163, 3, 'story_updated', 'Updated Story ID 3: Midnight Between Us', 'story', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:32:05'),
(164, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:32:20'),
(165, 1, 'story_updated', 'Updated Story ID 2: Romansa at Emosyon', 'story', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-18 09:33:31'),
(166, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:40:10'),
(167, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:40:38'),
(168, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:43:59'),
(169, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:44:06'),
(170, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:44:22'),
(171, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:44:28'),
(172, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:46:31'),
(173, 3, 'story_updated', 'Updated Story ID 4: The Last Train at Sunset', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:46:37'),
(174, 3, 'story_status_updated', 'Updated status of Story ID 4 to published', 'story', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-18 09:46:41'),
(175, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:44:04'),
(176, 1, 'episode_created', 'Added Episode 1 to Chapter 4: The lovers', 'episode', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:29:31'),
(177, 1, 'user_password_reset', 'Admin reset password for user ID 2', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:36:00'),
(178, 2, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:36:40'),
(179, 1, 'role_permissions_updated', 'Updated permissions for role ID: 2', 'role', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:37:39'),
(180, 2, 'tag_created', 'Created tag: Thrill', 'tag', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:37:59'),
(181, 2, 'story_created', 'Created Story ID 5: 𝗙𝗔𝗟𝗟 𝗜𝗡 𝗟𝗢𝗩𝗘 𝗪𝗜𝗧𝗛 𝗔 𝗛𝗔𝗡𝗗𝗦𝗢𝗠𝗘 𝗚𝗛𝗢𝗦𝗧', 'story', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:40:00'),
(182, 2, 'story_updated', 'Updated Story ID 5: 𝗙𝗔𝗟𝗟 𝗜𝗡 𝗟𝗢𝗩𝗘 𝗪𝗜𝗧𝗛 𝗔 𝗛𝗔𝗡𝗗𝗦𝗢𝗠𝗘 𝗚𝗛𝗢𝗦𝗧', 'story', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:42:02'),
(183, 2, 'chapter_created', 'Added Chapter 1 to Story 5: PROLOGUE', 'chapter', 28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:43:00'),
(184, 2, 'chapter_created', 'Added Chapter 2 to Story 5: PROLOGUE', 'chapter', 29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:43:00'),
(185, 2, 'story_updated', 'Updated Story ID 5: 𝗙all in Love with a Handsome Ghost', 'story', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:45:38'),
(186, 2, 'chapter_updated', 'Updated Chapter ID 28: PROLOGUE', 'chapter', 28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:51:35'),
(187, 2, 'chapter_updated', 'Updated Chapter ID 29: Mga Hunghong ni Claiza', 'chapter', 29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:53:23'),
(188, 2, 'chapter_updated', 'Updated Chapter ID 28: Ang Pagsugod sa Paragators', 'chapter', 28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:54:01'),
(189, 2, 'chapter_created', 'Added Chapter 3 to Story 5: “Ang Unang Pag-atubang ni Claiza”', 'chapter', 30, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:56:51'),
(190, 2, 'chapter_created', 'Added Chapter 4 to Story 5: “Ang Gugma nga Wala Namatay”', 'chapter', 31, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 12:58:53'),
(191, 2, 'chapter_created', 'Added Chapter 5 to Story 5: “Selos nga Naglatid sa Ngitngit”', 'chapter', 32, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:00:15'),
(192, 2, 'chapter_created', 'Added Chapter 6 to Story 5: “Ang Katapusang Panamilit ni Claiza”', 'chapter', 33, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:01:58'),
(193, 2, 'chapter_created', 'Added Chapter 7 to Story 5: “Bag-ong Misteryo”', 'chapter', 34, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:04:46'),
(194, 2, 'chapter_created', 'Added Chapter 8 to Story 5: “Ang Multo nga Nagpakita Kang Zara”', 'chapter', 35, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:06:09'),
(195, 2, 'chapter_created', 'Added Chapter 9 to Story 5: “Ang Dili Pa Masulti nga Gugma”', 'chapter', 36, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:08:14'),
(196, 2, 'chapter_updated', 'Updated Chapter ID 28: Ang Pagsugod sa Paragators', 'chapter', 28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:08:22'),
(197, 2, 'chapter_created', 'Added Chapter 11 to Story 5: “Sa Lamesa sa mga Paragators”', 'chapter', 37, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:24:20'),
(198, 2, 'chapter_created', 'Added Chapter 11 to Story 5: “Ang Gwapong Multo nga Misunod Kang Zara”', 'chapter', 38, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:26:08'),
(199, 2, 'story_updated', 'Updated Story ID 5: 𝗙all in Love with a Handsome Ghost - Season 1', 'story', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:27:03'),
(200, 2, 'story_created', 'Created Story ID 6: Fall in Love with the Handsome Ghost - Season 2', 'story', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:28:45'),
(201, 2, 'chapter_created', 'Added Prologue to Story 6: Test', 'chapter', 39, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:30:02'),
(202, 2, 'chapter_created', 'Added Chapter 1 to Story 6: TEST2', 'chapter', 40, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:30:28'),
(203, 2, 'chapter_created', 'Added Chapter 2 to Story 6: test 3', 'chapter', 41, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 13:40:37'),
(204, 1, 'admin_login_failed', 'Invalid credentials provided during admin login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-21 06:09:59'),
(205, 1, 'admin_login_success', 'Admin successfully authenticated into the portal', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-21 06:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `type` enum('genre','format','vibe') NOT NULL DEFAULT 'genre',
  `description` text DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT NULL,
  `color_theme` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `type`, `description`, `icon_class`, `color_theme`) VALUES
(1, 'Neon Mystery', 'neon-mystery', 'vibe', 'Cyberpunk and tech-noir narratives.', 'fa-microchip', '#00f2ff'),
(2, 'Rhythmic Hearts', 'rhythmic-hearts', 'vibe', 'Soulful poetics.', 'fa-feather-pointed', '#ff2e63'),
(3, 'Stories', 'stories', 'format', 'Epic adventures.', 'fa-book', '#ff2e63'),
(4, 'Poetry', 'poetry', 'format', 'Rhythmic emotions.', 'fa-feather-pointed', '#2e2e2e'),
(5, 'Confession', 'confession', 'genre', NULL, 'fa-heart', '#ff2e63');

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `chapter_number` int(11) NOT NULL,
  `chapter_type` enum('chapter','prologue','epilogue','finale','special') NOT NULL DEFAULT 'chapter',
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `status` enum('draft','published','archived') DEFAULT 'published',
  `view_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `story_id`, `chapter_number`, `chapter_type`, `title`, `slug`, `content`, `status`, `view_count`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'chapter', 'The Return', 'echoes-of-yesterday-ch-1', '', 'published', 4, '2026-04-18 04:07:02', '2026-04-18 13:54:39'),
(2, 2, 1, 'chapter', 'Pagbalik sa Nakaraan', 'romansa-at-emosyon-ch-1', '', 'published', 1, '2026-04-18 04:08:46', '2026-04-18 13:36:08'),
(3, 1, 2, 'chapter', 'Old Flames', 'echoes-of-yesterday-ch-2', '', 'published', 3, '2026-04-18 04:12:07', '2026-04-18 13:51:12'),
(4, 1, 3, 'chapter', 'Between Then and Now', 'echoes-of-yesterday-ch-3', '', 'published', 1, '2026-04-18 04:12:25', '2026-04-18 13:51:04'),
(5, 1, 4, 'chapter', 'The Truth Beneath', 'echoes-of-yesterday-ch-4', '', 'published', 0, '2026-04-18 04:12:41', '2026-04-18 04:12:41'),
(6, 1, 5, 'chapter', 'A Second Chance', 'echoes-of-yesterday-ch-5', '', 'published', 0, '2026-04-18 04:12:55', '2026-04-18 04:12:55'),
(7, 1, 0, 'prologue', 'Before the Silence', 'echoes-of-yesterday-prologue', '<p><br></p><p>There are some endings that don’t feel like endings.</p><p>They feel like pauses.</p><p>Like unfinished sentences left hanging in the air—waiting for someone to come back and complete them.</p><p>Ours was like that.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>I used to believe in forever.</p><p>Not the kind you see in movies. Not perfect, not always happy.</p><p>Just… real.</p><p>The kind where two people choose each other every day, even when it’s hard.</p><p>Even when it hurts.</p><p>And I chose him.</p><p>Lucas.</p><p>I chose him in the quiet moments—</p><p>when we sat side by side doing nothing,</p><p>when his hand found mine without thinking,</p><p>when his voice became the one thing that could calm me down.</p><p>I chose him in the loud moments too—</p><p>in our arguments,</p><p>in our misunderstandings,</p><p>in the times when loving him felt heavier than I expected.</p><p>I chose him…</p><p>Until I didn’t.</p><p>And that’s the part that still haunts me.</p><p>Because it wasn’t that I stopped loving him.</p><p>I just… left anyway.</p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>She didn’t fall out of love.</p><p>That would’ve been easier.</p><p>Cleaner.</p><p>Understandable.</p><p>But Mia?</p><p>She loved me.</p><p>I knew it.</p><p>I felt it in the way she looked at me, like I was something worth holding onto.</p><p>That’s why it didn’t make sense.</p><p>Why she stood in front of me that day—eyes filled with something I couldn’t read—and said the one thing I never expected.</p><p>“I have to go.”</p><p>No explanation.</p><p>No fight.</p><p>Just… distance.</p><p>“Why?” I asked.</p><p>Because I needed something.</p><p>Anything.</p><p>But she just shook her head.</p><p>And smiled.</p><p>That kind of smile that tries to look okay—</p><p>but isn’t.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>I remember that day too clearly.</p><p>The café. The seat by the window. The way the sunlight hit his face like nothing was about to break.</p><p>I wanted to tell him everything.</p><p>I wanted to explain.</p><p>But some truths are too complicated to say out loud.</p><p>Some choices don’t make sense—even to the person making them.</p><p>“Do you even love me?” he asked.</p><p>And that question—</p><p>It shattered me.</p><p>Because the answer was yes.</p><p>It was always yes.</p><p>But love wasn’t enough to make me stay.</p><p>“I’m sorry,” I whispered.</p><p>And I hated myself for how small it sounded.</p><p>How empty.</p><p>How final.</p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>Sorry.</p><p>That’s all she gave me.</p><p>Five letters to replace everything we were.</p><p>Everything we planned.</p><p>Everything I thought was real.</p><p>“Is that it?” I asked.</p><p>I don’t know why I was hoping for more.</p><p>Because I already saw it in her eyes.</p><p>She made up her mind.</p><p>And I wasn’t part of it.</p><p>She didn’t answer.</p><p>She just turned around—</p><p>And walked away.</p><p>Just like that.</p><p>No looking back.</p><p>No hesitation.</p><p>Like leaving me was easy.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>It wasn’t easy.</p><p>That’s the truth I never got to tell him.</p><p>Every step I took away from him felt like I was tearing something apart inside me.</p><p>But I kept walking.</p><p>Because stopping meant choosing him.</p><p>And choosing him meant facing something I wasn’t ready for.</p><p>So I ran.</p><p>From him.</p><p>From us.</p><p>From everything that felt too real.</p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>People say time heals everything.</p><p>They’re wrong.</p><p>Time just teaches you how to live with it.</p><p>The silence.</p><p>The questions.</p><p>The what-ifs.</p><p>I stopped waiting.</p><p>Or at least… I told myself I did.</p><p>I built a life that didn’t include her.</p><p>A routine that kept me busy enough not to think.</p><p>A version of myself that learned how to move forward.</p><p>But there’s one thing they don’t tell you about moving on—</p><p>You can still look back.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>I thought leaving would fix everything.</p><p>That distance would make it easier.</p><p>That time would quiet the noise in my head and the ache in my chest.</p><p>But no matter where I went—</p><p>I carried him with me.</p><p>In the songs I avoided.</p><p>In the places that felt too familiar.</p><p>In the silence that reminded me of him the most.</p><p>And now…</p><p>After all these years—</p><p>I’m going back.</p><p>Not because I’m ready.</p><p>Not because I have answers.</p><p>But because running doesn’t work forever.</p><p>Some stories don’t end just because you leave them behind.</p><p>Some stories—</p><p>Wait.</p><p><br></p><p>And ours?</p><p>Ours is still unfinished.</p>', 'published', 27, '2026-04-18 07:57:16', '2026-04-21 07:35:57'),
(8, 3, 1, 'chapter', 'The Return', 'midnight-between-us-ch-1', '<p><br></p><h3><strong>POV: Alina</strong></h3><p>The bus ride felt longer than I remembered.</p><p>Or maybe it wasn’t the distance—maybe it was the weight of coming back.</p><p>I leaned my head against the window, watching as the city slowly faded into fields, then into familiar roads I once knew by heart. Every turn felt like a memory waiting to happen.</p><p>“I’ll just stay for a while,” I whispered to myself.</p><p>A lie I’ve been telling since I bought the ticket.</p><p>The bus finally slowed down, tires grinding softly as it pulled into the terminal. My chest tightened.</p><p>This was it.</p><p>No more delays. No more excuses.</p><p>I was home.</p><p>“Miss, last stop,” the conductor called out.</p><p>“Yeah… thanks,” I replied, standing up.</p><p>My legs felt heavier than they should as I stepped down from the bus. The moment my feet touched the ground, a strange feeling settled in my chest—like something I buried years ago had just been dug up again.</p><p>I looked around.</p><p>Same old terminal. Same stalls. Same faded signboards. Even the same broken bench near the waiting shed.</p><p>Nothing changed.</p><p>And yet, everything felt different.</p><p>Or maybe I was the one who changed.</p><p>I tightened my grip on my bag and started walking, trying to ignore the way my heart reacted to every familiar detail.</p><p>The street outside the terminal looked smaller now.</p><p>The buildings felt closer.</p><p>The air… heavier.</p><p>I passed by the small bakery on the corner.</p><p>Still there.</p><p>Still smelling like freshly baked bread every morning.</p><p>I remembered stopping there with him—laughing over nothing, sharing something so simple that felt like everything at the time.</p><p>I stopped walking.</p><p>“No,” I muttered under my breath. “Don’t start.”</p><p>But it was too late.</p><p>Because every road here led back to him.</p><p>Ethan.</p><p>Even thinking his name felt dangerous.</p><p>Like touching something that could burn me all over again.</p><p>“I didn’t come back for you,” I whispered.</p><p>But the words felt hollow.</p><p>Because deep down—</p><p>I wasn’t sure that was true.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t expect anything unusual that morning.</p><p>Same routine. Same streets. Same life.</p><p>I grabbed my keys, stepped out of the house, and headed toward the café down the road. It was quiet, like it always was.</p><p>Peaceful.</p><p>Predictable.</p><p>Safe.</p><p>Exactly how I wanted it.</p><p>Or at least… that’s what I convinced myself.</p><p>I passed by the terminal without thinking.</p><p>Until something made me stop.</p><p>I don’t know what it was.</p><p>Instinct, maybe.</p><p>Or something deeper.</p><p>I glanced to the side—</p><p>And saw her.</p><p>Alina.</p><p>Standing there like she never left.</p><p>Like time hadn’t passed.</p><p>Like she didn’t walk away and take a part of me with her.</p><p>My chest tightened instantly.</p><p>No.</p><p>That can’t be—</p><p>But it was.</p><p>She looked the same.</p><p>A little older. A little more distant. But still her.</p><p>Still the girl I never really forgot.</p><p>I looked away immediately, running a hand through my hair.</p><p>“Get a grip,” I muttered.</p><p>She’s back.</p><p>The thought alone felt like something I wasn’t ready for.</p><p>I could walk up to her.</p><p>Say something.</p><p>Anything.</p><p>But I didn’t.</p><p>Instead, I turned around.</p><p>And walked the other way.</p><p>Because some things—</p><p>Some people—</p><p>Are harder to face than they should be.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I didn’t notice him.</p><p>Not yet.</p><p>And maybe that was a good thing.</p><p>Because I wasn’t ready.</p><p>Not for him.</p><p>Not for the memories that came with him.</p><p>I flagged down a tricycle.</p><p>“San Isidro Street,” I said.</p><p>As the tricycle started moving, I couldn’t help but look around.</p><p>The roads felt narrower.</p><p>The houses closer.</p><p>The past louder.</p><p>We passed by the park.</p><p>I looked away immediately.</p><p>Then the school.</p><p>Then—</p><p>The café.</p><p>My breath hitched.</p><p>That café.</p><p>The place where everything ended.</p><p>I stared at it for a second too long.</p><p>“Miss, okay lang?” the driver asked.</p><p>“Y-yeah,” I nodded quickly. “Please go faster.”</p><p>I leaned back, closing my eyes.</p><p>I thought leaving this town would make things easier.</p><p>I thought distance would erase everything.</p><p>But I was wrong.</p><p>Because no matter how far I went…</p><p>I carried it with me.</p><p>I carried him.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I shouldn’t have turned back.</p><p>But I did.</p><p>I found myself walking slower, my thoughts louder than usual.</p><p>Alina.</p><p>Back.</p><p>After all this time.</p><p>Why now?</p><p>Why here again?</p><p>I clenched my jaw, trying to shake it off.</p><p>It doesn’t matter.</p><p>She left.</p><p>That should be enough.</p><p>But it wasn’t.</p><p>Because seeing her again…</p><p>It felt like something unfinished just came back to life.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Miss, nandito na po tayo.”</p><p>I opened my eyes.</p><p>We were in front of my old house.</p><p>Everything looked the same.</p><p>The gate. The walls. The small garden I used to take care of.</p><p>It felt like time stopped here.</p><p>I stepped down, handing the driver my fare.</p><p>“Salamat po,” I said.</p><p>“Welcome po,” he smiled before leaving.</p><p>And just like that—</p><p>I was alone.</p><p>Standing in front of everything I left behind.</p><p>I stared at the gate, my chest tightening again.</p><p>This place held too many memories.</p><p>Too many pieces of a life I thought I already outgrew.</p><p>But standing here now—</p><p>I realized something.</p><p>I didn’t just come back for a fresh start.</p><p>I came back to face the past.</p><p>To confront the things I ran away from.</p><p>And maybe—</p><p>Just maybe—</p><p>I came back for him.</p><p>Even if I wasn’t ready to admit it yet.</p><p>I took a deep breath.</p><p>And slowly pushed the gate open.</p><p><br></p><p>Somewhere in this town…</p><p>A story I tried to end is waiting to continue.</p><p>And I don’t know if I’m ready for what comes next.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 1, '2026-04-18 08:15:28', '2026-04-19 11:53:07'),
(9, 3, 0, 'prologue', 'The Last Day We Were Us', 'midnight-between-us-prologue', '<p><br></p><h3><strong>POV: Alina</strong></h3><p>Some endings don’t happen all at once.</p><p>They happen quietly—</p><p>in the spaces between words,</p><p>in the silence after laughter,</p><p>in the moments when something feels off… but you choose to ignore it.</p><p>That’s how ours began.</p><p>Not with a fight.</p><p>Not with anger.</p><p>But with a feeling I couldn’t explain.</p><p>We were sitting by the window of our favorite café, the late afternoon sun casting soft light across Ethan’s face. He was talking about something—work, I think—but I wasn’t really listening.</p><p>I was watching him.</p><p>Memorizing him.</p><p>Like some part of me already knew this moment wouldn’t last.</p><p>“You’re not paying attention,” he said, a small smile forming on his lips.</p><p>“I am,” I replied, even though I wasn’t.</p><p>He leaned back slightly, studying me. “Then what did I just say?”</p><p>I opened my mouth—</p><p>Then closed it again.</p><p>He laughed softly. “Exactly.”</p><p>That laugh.</p><p>God, I loved that laugh.</p><p>“I’m sorry,” I said, smiling a little.</p><p>“It’s fine,” he shrugged. “You’ve been distracted lately.”</p><p>Distracted.</p><p>That was one way to put it.</p><p>Because how do you explain to someone that your heart feels heavy for no reason?</p><p>That something inside you is shifting, even if everything looks perfectly fine?</p><p>I looked down at my hands.</p><p>I wanted to tell him.</p><p>I really did.</p><p>But the words felt too big.</p><p>Too complicated.</p><p>Too unfair.</p><p>“Ethan…” I started.</p><p>He immediately straightened a little. “Yeah?”</p><p>I hesitated.</p><p>This was it.</p><p>The moment where everything could still go back to normal.</p><p>Or fall apart.</p><p>“I have to leave.”</p><p>The words came out softer than I expected.</p><p>But they landed harder than I imagined.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>At first, I thought I heard her wrong.</p><p>“You what?”</p><p>She didn’t look at me.</p><p>“I have to go,” she repeated.</p><p>Something in my chest tightened.</p><p>“Go where?”</p><p>No answer.</p><p>“Alina.”</p><p>Still nothing.</p><p>That’s when I knew—</p><p>This wasn’t sudden.</p><p>She’s been thinking about this.</p><p>For a while.</p><p>“Why?” I asked, my voice quieter now.</p><p>Because I didn’t need a perfect explanation.</p><p>I just needed something.</p><p>Anything that made sense.</p><p>But she just shook her head.</p><p>“I can’t explain it right now.”</p><p>Right now?</p><p>So there’s a reason.</p><p>She just won’t tell me.</p><p>“Then when?” I pressed.</p><p>Silence.</p><p>That kind of silence that says more than words ever could.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I could feel his eyes on me.</p><p>Waiting.</p><p>Hoping.</p><p>Breaking.</p><p>And I hated myself for it.</p><p>Because I knew what I was doing.</p><p>I knew I was hurting him.</p><p>But staying…</p><p>Staying meant facing something I wasn’t ready for.</p><p>“Do you even love me?” he asked.</p><p>That question—</p><p>It shattered me.</p><p>Because the answer was so simple.</p><p>So clear.</p><p>“Yes,” I whispered.</p><p>Always yes.</p><p>But love wasn’t the problem.</p><p>And that’s what made it worse.</p><p>“I’m sorry,” I added.</p><p>And it sounded so small.</p><p>So empty.</p><p>So wrong.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>Sorry.</p><p>That’s what I get?</p><p>After everything?</p><p>After all the plans?</p><p>All the nights we stayed up talking about a future that now feels like a joke?</p><p>“Is that it?” I asked.</p><p>Because I needed more.</p><p>I deserved more.</p><p>But she didn’t answer.</p><p>She just stood up.</p><p>And for a second—</p><p>Just a second—</p><p>I thought she’d stop.</p><p>That she’d look back.</p><p>That she’d change her mind.</p><p>But she didn’t.</p><p>She walked away.</p><p>Like it was easy.</p><p>Like I was easy to leave.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>It wasn’t easy.</p><p>That’s the truth he never heard.</p><p>Every step away from him felt like I was tearing something apart inside me.</p><p>But I kept walking.</p><p>Because if I stopped—</p><p>I wouldn’t be able to leave at all.</p><p>And leaving was the only thing I knew how to do.</p><p><br></p><p>Some stories don’t end with closure.</p><p>They end with silence.</p><p>With questions left unanswered.</p><p>With feelings left unfinished.</p><p>And sometimes—</p><p>They don’t end at all.</p><p><br></p><p>Because years later…</p><p>I’m going back.</p><p>Not because I have the answers.</p><p>But because I’m tired of running from the questions.</p><p>And maybe—</p><p>Just maybe—</p><p>This time…</p><p>We’ll finally find out how our story ends.</p>', 'published', 2, '2026-04-18 08:16:46', '2026-04-18 13:35:41'),
(10, 3, 2, 'chapter', 'Old Flames', 'midnight-between-us-ch-2', '<p><br></p><h3><strong>POV: Alina</strong></h3><p>I should’ve stayed inside.</p><p>That thought hit me the moment I stepped out of the house the next morning.</p><p>The town felt quieter during the day, but not in a peaceful way. More like everything was watching. Waiting.</p><p>Or maybe it was just me.</p><p>I walked down the street with no real destination, hands tucked into my jacket like that could somehow ground me.</p><p><em>You saw him yesterday,</em> I reminded myself.</p><p><em>That’s it. That’s done.</em></p><p>But it didn’t feel done.</p><p>Not even close.</p><p>I stopped in front of a small convenience store, pretending to check my phone while my mind replayed everything from yesterday.</p><p>His voice.</p><p>His eyes.</p><p>The way he looked at me like I was both familiar… and distant.</p><p>I exhaled slowly.</p><p>“Get it together, Alina.”</p><p>I stepped inside.</p><p>And immediately regretted it.</p><p>Because he was there.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t expect to see her again this soon.</p><p>I was just grabbing water. Nothing special. Same routine.</p><p>Until I looked up—</p><p>And saw her walk in.</p><p>Alina.</p><p>Of all places.</p><p>Of all times.</p><p>I stared for a second too long.</p><p>She hadn’t noticed me yet.</p><p>Or maybe she had… and was pretending not to.</p><p>I considered leaving.</p><p>That would’ve been the easy option.</p><p>But something in me didn’t move.</p><p>Instead—</p><p>I stayed.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I felt it before I saw him.</p><p>That shift in the air.</p><p>That quiet tension that makes your chest tighten for no reason.</p><p>Slowly, I looked up.</p><p>And there he was.</p><p>Again.</p><p>My breath caught.</p><p>This was getting ridiculous.</p><p>“Hey,” he said.</p><p>Simple. Careful.</p><p>Like yesterday never happened.</p><p>“Hey,” I replied.</p><p>And just like that—</p><p>We were back in that space.</p><p>That awkward, fragile distance where nothing feels right.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She looks like she wants to run.</p><p>And honestly?</p><p>I wouldn’t blame her.</p><p>“Didn’t expect to see you here,” I said.</p><p>It sounded stupid the moment it left my mouth.</p><p>“Yeah… same,” she replied.</p><p>Of course.</p><p>What else would she say?</p><p><em>Hey, sorry for leaving you years ago and showing up like nothing happened?</em></p><p>Yeah. No.</p><p>Silence fell between us again.</p><p>God, I hate this.</p><p>We used to talk about everything.</p><p>Now we can’t even get through a normal conversation.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Why does this feel harder than yesterday?</p><p>“You’ve been… around?” I asked.</p><p>I cringed internally.</p><p>What kind of question was that?</p><p>Ethan almost smiled.</p><p>Almost.</p><p>“Yeah. Work, mostly.”</p><p>“Right,” I nodded.</p><p>Work.</p><p>Safe topic.</p><p>Useless topic.</p><p>Silence again.</p><p>But this silence—</p><p>It’s loud.</p><p>Too loud.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She’s fidgeting.</p><p>Same habit.</p><p>Same nervous energy.</p><p>Back then, I would’ve reached out. Grabbed her hand. Teased her about it.</p><p>Now I just stand here.</p><p>Watching.</p><p>“You didn’t stay long yesterday,” she said suddenly.</p><p>There it is.</p><p>I knew it would come up.</p><p>“I had to go,” I replied.</p><p>Neutral.</p><p>Careful.</p><p>True… but not complete.</p><p>Because the real reason?</p><p>I wasn’t ready.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I had to go.”</p><p>That’s it?</p><p>That’s all I get?</p><p>I nodded slowly, even though it didn’t sit right.</p><p>“I wasn’t trying to—” I started.</p><p>Then stopped.</p><p>Because I didn’t even know what I was trying to say.</p><p>Apologize?</p><p>Explain?</p><p>Fix something that broke years ago?</p><p>I looked at him.</p><p>Really looked.</p><p>And I saw it.</p><p>He’s holding back too.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She looks like she’s about to say something important.</p><p>But she doesn’t.</p><p>Just like before.</p><p>“I’m not mad,” I said.</p><p>Her eyes snapped to mine.</p><p>And I meant it.</p><p>I’m not mad anymore.</p><p>That phase passed.</p><p>What replaced it?</p><p>I’m not sure.</p><p>“I just… didn’t expect this,” I added.</p><p>Because how do you prepare for someone who used to be your whole world—</p><p>walking back into your life like this?</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I didn’t plan it either,” I admitted quietly.</p><p>And that was the truth.</p><p>Nothing about this feels planned.</p><p>Nothing feels controlled.</p><p>It just… happened.</p><p>And now we’re here.</p><p>Standing in the middle of a store—</p><p>Talking like strangers.</p><p>Feeling like something more.</p><p>“So… how have you been?” he asked.</p><p>I almost laughed.</p><p>Not because it was funny.</p><p>But because it was so painfully normal.</p><p>“Okay,” I said.</p><p>Lie.</p><p>Half-truth.</p><p>Avoidance.</p><p>Take your pick.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“Okay.”</p><p>That word again.</p><p>People use it when they don’t want to explain things.</p><p>I used it too.</p><p>So I get it.</p><p>Still—</p><p>I wanted to ask more.</p><p>Push more.</p><p>But I didn’t.</p><p>Because I don’t know where we stand.</p><p>And I’m not sure I want to find out like this.</p><p>“I should go,” she said.</p><p>Of course.</p><p>She always leaves first.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I should go.”</p><p>There it is again.</p><p>Running.</p><p>But staying feels harder.</p><p>Ethan didn’t stop me.</p><p>But just as I turned—</p><p>“Mia—”</p><p>He stopped.</p><p>Wrong name.</p><p>Or maybe—</p><p>Right memory.</p><p>My chest tightened.</p><p>“Alina,” he corrected quickly.</p><p>I didn’t turn around.</p><p>But I heard it.</p><p>That hesitation.</p><p>That almost.</p><p>And somehow—</p><p>That hurt more.</p><p>“Take care,” he said.</p><p>Soft.</p><p>Distant.</p><p>Familiar.</p><p>I nodded slightly, even though he couldn’t see it.</p><p>And I walked away.</p><p>Again.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I messed up.</p><p>That name—</p><p>It slipped.</p><p>But it wasn’t random.</p><p>It was memory.</p><p>Habit.</p><p>Something I never fully let go of.</p><p>I watched her leave.</p><p>Same as before.</p><p>Different reason.</p><p>Same feeling.</p><p>Unfinished.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Outside, the air felt heavier.</p><p>I stopped walking for a second, closing my eyes.</p><p>That conversation—</p><p>It didn’t fix anything.</p><p>It didn’t break anything either.</p><p>It just…</p><p>Left everything hanging.</p><p>And maybe that’s worse.</p><p>Because now I know—</p><p>This isn’t just about the past anymore.</p><p>This is happening again.</p><p>Right now.</p><p>And I don’t know if I’m ready for it.</p><p><br></p><p>Some flames don’t die.</p><p>They just wait.</p><p>Quietly.</p><p>Until something—</p><p>Or someone—</p><p>brings them back to life.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:19:41', '2026-04-18 08:19:41'),
(11, 3, 3, 'chapter', 'Close Yet Far', 'midnight-between-us-ch-3', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I started noticing him everywhere.</p><p>Not in a way that felt planned.</p><p>More like… inevitable.</p><p>Like no matter which street I chose, which place I went to, somehow—somehow—Ethan was always there.</p><p>At first, I told myself it was coincidence.</p><p>This town isn’t that big.</p><p>Of course we’d run into each other.</p><p>But after the third time in two days?</p><p>It stopped feeling like coincidence.</p><p>And started feeling like something else.</p><p><br></p><p>It happened again that afternoon.</p><p>I was at the park.</p><p>Not because I wanted to be.</p><p>But because my feet brought me there before I could stop them.</p><p>Same old benches. Same trees. Same quiet breeze that used to feel comforting.</p><p>Now it just felt… heavy.</p><p>I sat down, exhaling slowly as I stared at nothing in particular.</p><p>“You always pick this spot.”</p><p>My heart stopped.</p><p>I didn’t have to look.</p><p>I already knew.</p><p>Ethan.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I saw her first.</p><p>Sitting on that same bench.</p><p><em>Our bench.</em></p><p>Out of all the places she could go—</p><p>She chose that one.</p><p>Or maybe she didn’t choose it.</p><p>Maybe some habits don’t really leave you.</p><p>“You always pick this spot,” I said before I could stop myself.</p><p>She stiffened slightly.</p><p>Then slowly turned.</p><p>“Guess some things don’t change,” she replied.</p><p>Yeah.</p><p>Some things don’t.</p><p>And some things do.</p><p>Too much.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Do you want me to leave?” I asked.</p><p>I don’t know why I said that.</p><p>Maybe I was giving him an out.</p><p>Maybe I was giving myself one.</p><p>Ethan shook his head. “You were here first.”</p><p>So he stayed.</p><p>And suddenly—</p><p>We were sitting next to each other.</p><p>Again.</p><p>Same place.</p><p>Different silence.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>This used to be easy.</p><p>Sitting beside her.</p><p>Talking about nothing.</p><p>Laughing about everything.</p><p>Now I’m hyper-aware of everything.</p><p>The space between us.</p><p>The way she avoids looking at me too long.</p><p>The way I keep noticing things I shouldn’t notice anymore.</p><p>“You’ve been walking around a lot,” I said.</p><p>She let out a small breath. “Yeah… trying to get used to things again.”</p><p>“Does it feel the same?”</p><p>That question slipped out.</p><p>I didn’t plan it.</p><p>But I wanted to know.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Does it feel the same?</p><p>I looked around.</p><p>At the trees.</p><p>The empty swings.</p><p>The path we used to walk together.</p><p>“No,” I said honestly.</p><p>Ethan nodded slightly.</p><p>“Yeah… same.”</p><p>That made me glance at him.</p><p>Same answer.</p><p>Different meaning.</p><p><br></p><p>Silence settled between us again.</p><p>But this time—</p><p>It wasn’t as sharp.</p><p>Still uncomfortable.</p><p>Still unfamiliar.</p><p>But not as suffocating.</p><p>“You still come here?” I asked.</p><p>He shrugged. “Sometimes.”</p><p>Pause.</p><p>“When I need to think.”</p><p>I almost smiled.</p><p>“Still overthinking?” I teased lightly.</p><p>He looked at me.</p><p>Really looked.</p><p>“Still running?” he replied.</p><p>And just like that—</p><p>The moment shifted.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t mean to say that.</p><p>Or maybe I did.</p><p>But it came out sharper than I expected.</p><p>She looked away immediately.</p><p>And I knew—</p><p>I hit something.</p><p>“Sorry,” I muttered.</p><p>She shook her head. “No… you’re not wrong.”</p><p>That surprised me.</p><p>Because I expected her to deny it.</p><p>To deflect.</p><p>To avoid.</p><p>But she didn’t.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I just didn’t know how to stay,” I said quietly.</p><p>The words felt strange coming out.</p><p>Like something I’ve been holding in for too long.</p><p>Ethan didn’t respond right away.</p><p>And I didn’t push him to.</p><p>Because for once—</p><p>I wasn’t running.</p><p>I was… admitting something.</p><p>Even if it was small.</p><p>Even if it was late.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That’s the first real thing she’s said since she came back.</p><p>And I don’t know what to do with it.</p><p>“I didn’t know how to let you go,” I admitted.</p><p>Now it was my turn.</p><p>She looked at me.</p><p>And for a second—</p><p>We weren’t strangers anymore.</p><p>We weren’t distant.</p><p>We weren’t pretending.</p><p>We were just two people—</p><p>Caught in something unfinished.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>That hit harder than anything he said before.</p><p>Because I could hear it.</p><p>The truth.</p><p>The weight.</p><p>The years behind it.</p><p>“I thought you moved on,” I said softly.</p><p>He let out a quiet laugh.</p><p>“Yeah… me too.”</p><p>That hurt.</p><p>But not in a sharp way.</p><p>In a quiet, lingering way.</p><p><br></p><p>A breeze passed between us.</p><p>For a moment—</p><p>It almost felt normal.</p><p>Almost.</p><p>“I saw you at the terminal,” he said suddenly.</p><p>My breath caught.</p><p>“You did?”</p><p>He nodded. “I didn’t come up to you.”</p><p>“Why?”</p><p>He looked away.</p><p>“Didn’t think you’d want me to.”</p><p>I swallowed hard.</p><p>“That’s not true.”</p><p>The words came out before I could stop them.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That’s not true.</p><p>I looked at her.</p><p>And something shifted again.</p><p>Because now—</p><p>I don’t know what’s real anymore.</p><p>“You left, Alina,” I said quietly.</p><p>Not accusing.</p><p>Just… stating.</p><p>She nodded.</p><p>“I know.”</p><p>Silence.</p><p>But this time—</p><p>It felt heavier.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I didn’t leave because I didn’t care,” I said.</p><p>That needed to be said.</p><p>Even if it changes nothing.</p><p>Even if it’s too late.</p><p>Ethan didn’t reply.</p><p>But I saw it.</p><p>In his eyes.</p><p>He heard me.</p><p><br></p><p>We sat there for a while.</p><p>Not talking.</p><p>Not moving.</p><p>Just… existing in the same space.</p><p>Like we used to.</p><p>Like we don’t know how to anymore.</p><p>Finally, I stood up.</p><p>“I should go,” I said.</p><p>But this time—</p><p>It didn’t feel like running.</p><p>It felt like pausing.</p><p>Ethan nodded.</p><p>“Yeah.”</p><p>No stopping.</p><p>No holding back.</p><p>Just understanding.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I watched her walk away.</p><p>Again.</p><p>But this time—</p><p>It felt different.</p><p>Because something changed.</p><p>Not everything.</p><p>Not enough.</p><p>But something.</p><p>And for now—</p><p>That’s enough.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>As I walked away, I realized something.</p><p>We’re not strangers.</p><p>Not really.</p><p>But we’re not the same people we used to be either.</p><p>We’re somewhere in between.</p><p>Close.</p><p>But still far.</p><p>And maybe—</p><p>That’s where we need to be for now.</p><p><br></p><p>Some distances aren’t measured in steps.</p><p>They’re measured in time.</p><p>In silence.</p><p>In everything that was never said.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:32:49', '2026-04-18 08:34:17'),
(12, 3, 4, 'chapter', 'Cracks in the Past', 'midnight-between-us-ch-4', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I didn’t mean to go there.</p><p>But somehow… I did.</p><p>The street looked quieter than I remembered. The houses stood the same, the air still carrying that familiar stillness—but my chest felt heavier with every step.</p><p>I stopped in front of it.</p><p>The house.</p><p>His house.</p><p>I don’t know what I expected.</p><p>Closure?</p><p>Answers?</p><p>Or just the courage to finally face something I’ve been avoiding for years?</p><p>I stared at the gate, fingers tightening around the strap of my bag.</p><p>“Alina?”</p><p>My heart dropped.</p><p>I turned.</p><p>And there he was.</p><p>Ethan.</p><p>Again.</p><p>But this time—</p><p>There was no distance.</p><p>No crowd.</p><p>No excuse to leave unnoticed.</p><p>Just us.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I knew she’d come here eventually.</p><p>I just didn’t think it would be this soon.</p><p>She stood in front of my house like she didn’t belong there.</p><p>Like she was both drawn to it… and afraid of it.</p><p>“Looking for something?” I asked.</p><p>She shook her head slightly. “Not really.”</p><p>A lie.</p><p>I could tell.</p><p>She’s always been bad at hiding things from me.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I didn’t mean to come here,” I said.</p><p>Another lie.</p><p>Ethan raised an eyebrow slightly.</p><p>“Your feet just brought you here?” he asked.</p><p>I let out a small breath.</p><p>“Something like that.”</p><p>Silence.</p><p>But this one—</p><p>It felt different.</p><p>Heavier.</p><p>Like we were standing at the edge of something we couldn’t avoid anymore.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>This place holds too much.</p><p>For both of us.</p><p>And I can see it—</p><p>The way she avoids looking at the house.</p><p>The way she keeps shifting her weight like she might leave any second.</p><p>“You could’ve told me,” I said.</p><p>The words came out before I could stop them.</p><p>She froze.</p><p>And just like that—</p><p>We were here.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“You could’ve told me.”</p><p>I closed my eyes for a second.</p><p>There it is.</p><p>The question behind everything.</p><p>The one I’ve been running from.</p><p>“I didn’t know how,” I said quietly.</p><p>Ethan laughed.</p><p>But there was no humor in it.</p><p>“You didn’t know how… or you didn’t want to?”</p><p>That hit.</p><p>Because I don’t even know the answer myself.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I didn’t know how.”</p><p>That’s what she says.</p><p>Like it’s that simple.</p><p>Like leaving someone doesn’t deserve more than that.</p><p>“You just disappeared, Alina,” I said.</p><p>Not loud.</p><p>Not angry.</p><p>Just… real.</p><p>“No explanation. No warning. Nothing.”</p><p>She looked down.</p><p>And I hated that.</p><p>Because it meant she knew.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I thought it would be easier,” I admitted.</p><p>Ethan shook his head immediately.</p><p>“For who?”</p><p>I didn’t answer.</p><p>Because we both knew.</p><p>“For you,” he said.</p><p>And that hurt.</p><p>Because he wasn’t wrong.</p><p>“I was scared,” I said.</p><p>Finally.</p><p>The truth.</p><p>Or at least part of it.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>Scared.</p><p>That word felt too small.</p><p>Too easy.</p><p>“Of what?” I asked.</p><p>Because I needed to understand.</p><p>I deserved that much.</p><p>She hesitated.</p><p>Then looked at me.</p><p>Really looked.</p><p>“Of losing myself,” she said.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>There it is.</p><p>The thing I never said.</p><p>The thing I never explained.</p><p>“I was choosing you… in everything,” I continued.</p><p>“My plans, my decisions, my future—it all started to revolve around you.”</p><p>Ethan stayed quiet.</p><p>But I could see it—</p><p>He was listening.</p><p>“I didn’t know who I was without that,” I added.</p><p>“And that scared me.”</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t expect that.</p><p>Not this.</p><p>Not her saying something that actually made sense.</p><p>And somehow—</p><p>That made it worse.</p><p>“So you left?” I asked.</p><p>She nodded slowly.</p><p>“Instead of talking to me?”</p><p>Another silence.</p><p>But this one—</p><p>It burned.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I know it was wrong,” I said.</p><p>“I know I hurt you.”</p><p>Ethan let out a breath, running a hand through his hair.</p><p>“Yeah,” he said.</p><p>Just that.</p><p>No yelling.</p><p>No anger.</p><p>Just… acknowledgment.</p><p>And somehow—</p><p>That hurt more.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I waited years for an explanation.</p><p>And now that I have it—</p><p>I don’t know what to do with it.</p><p>Because it doesn’t change what happened.</p><p>It doesn’t erase anything.</p><p>But it makes me understand.</p><p>And that’s dangerous.</p><p>Because understanding makes forgiveness possible.</p><p>And I’m not sure I’m ready for that.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I didn’t stop loving you,” I said.</p><p>The words slipped out before I could stop them.</p><p>Ethan froze.</p><p>I shouldn’t have said that.</p><p>Or maybe—</p><p>I should’ve said it a long time ago.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I didn’t stop loving you.”</p><p>I looked at her.</p><p>And for a second—</p><p>Everything blurred.</p><p>Because that’s the one thing I didn’t want to hear.</p><p>And the one thing I needed to hear.</p><p>“Then why did you make it look so easy?” I asked.</p><p>My voice was quieter now.</p><p>More tired than anything.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“It wasn’t easy,” I said immediately.</p><p>“You just didn’t see the part where I broke too.”</p><p>That was the truth.</p><p>The part he never witnessed.</p><p>The part I never showed.</p><p><br></p><p>Silence fell between us again.</p><p>But this time—</p><p>It wasn’t empty.</p><p>It was full of everything we finally said.</p><p>And everything we still haven’t.</p><p>“I should go,” I said softly.</p><p>But this time—</p><p>It didn’t feel like running.</p><p>It felt like giving space.</p><p>Ethan nodded.</p><p>“Yeah.”</p><p>No stopping.</p><p>No holding.</p><p>Just… understanding.</p><p>For now.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I watched her walk away.</p><p>Again.</p><p>But this time—</p><p>It felt different.</p><p>Because now I know.</p><p>Not everything.</p><p>But enough.</p><p>And somehow—</p><p>That changes everything.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>As I walked away, my chest felt lighter.</p><p>Not because everything was fixed.</p><p>But because something finally cracked open.</p><p>The past isn’t as simple as I made it.</p><p>And neither is he.</p><p>And now—</p><p>There’s no pretending anymore.</p><p><br></p><p>Some truths don’t fix what’s broken.</p><p>But they show you where the cracks began.</p><p>And sometimes—</p><p>That’s where healing starts.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:34:59', '2026-04-18 08:34:59'),
(13, 3, 5, 'chapter', 'The Things We Hide', 'midnight-between-us-ch-5', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I thought telling the truth would make things lighter.</p><p>It didn’t.</p><p>If anything… it made everything heavier.</p><p>Since that day, Ethan and I haven’t really talked properly again. Not like before. Not like yesterday’s silence that still feels louder than words.</p><p>We just… exist in the same space sometimes.</p><p>And that’s worse.</p><p>Because now I know what he knows.</p><p>And he knows what I never said out loud.</p><p>I sat on the edge of my bed, staring at my phone that hadn’t lit up all day.</p><p>No message.</p><p>No call.</p><p>Nothing.</p><p>Not that I expected one.</p><p>But a part of me still checked.</p><p>Still hoped.</p><p>“Stop it, Alina,” I whispered.</p><p>But even my voice sounded tired.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I’ve replayed everything she said.</p><p>Over and over.</p><p>Like if I think hard enough, I’ll find something I missed.</p><p>Something that changes the outcome.</p><p>But there’s nothing new.</p><p>Just the same truth.</p><p>She left because she was scared.</p><p>And I stayed because I didn’t know how to stop wanting her back.</p><p>Simple.</p><p>Stupid.</p><p>Human.</p><p>I stood behind the counter of the café, wiping down an already clean surface just to keep my hands busy.</p><p>“You’re thinking too much again,” my coworker said.</p><p>I scoffed lightly. “That obvious?”</p><p>“Very.”</p><p>I didn’t reply.</p><p>Because yeah.</p><p>I am.</p><p>Always.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I went back to the park that afternoon.</p><p>Not because I wanted to.</p><p>But because my feet already knew the way.</p><p>Like muscle memory.</p><p>Like habit.</p><p>Like something I never fully erased.</p><p>The bench was empty.</p><p>Good.</p><p>I sat down, pulling my jacket tighter around me.</p><p>The wind was colder today.</p><p>Or maybe I just felt colder.</p><p>“You always come here when you’re thinking too much.”</p><p>My breath stopped.</p><p>I didn’t need to look.</p><p>But I did anyway.</p><p>Ethan.</p><p>Standing a few steps away.</p><p>Hands in his pockets.</p><p>Watching me like he wasn’t sure if he should come closer.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I almost didn’t approach.</p><p>I told myself not to.</p><p>But then I saw her sitting there alone.</p><p>Same spot.</p><p>Same expression she gets when she’s lost in her head.</p><p>And I just… walked.</p><p>“You always come here when you’re thinking too much,” I said.</p><p>She looked up slowly.</p><p>“Apparently I never stopped,” she replied.</p><p>A small pause.</p><p>Then—</p><p>“Sit,” she added.</p><p>I hesitated.</p><p>Then did.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We didn’t talk for a while.</p><p>Not immediately.</p><p>Just sat there.</p><p>Same bench.</p><p>Different silence.</p><p>But this time… it wasn’t as suffocating.</p><p>“I didn’t message you,” I said eventually.</p><p>Ethan nodded slightly. “I noticed.”</p><p>That made me glance at him.</p><p>“Not mad?” I asked.</p><p>He shrugged. “Should I be?”</p><p>I looked away.</p><p>“I don’t know.”</p><p>Because I don’t.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She thinks silence means anger.</p><p>It doesn’t.</p><p>Not anymore.</p><p>“I’m not mad,” I said quietly.</p><p>She looked at me again.</p><p>“But I’m not okay either.”</p><p>That part mattered.</p><p>Because it’s the truth she needs to hear.</p><p>Not forgiveness.</p><p>Not hate.</p><p>Just honesty.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I keep thinking about what you said,” I admitted.</p><p>Ethan turned slightly toward me.</p><p>“Which part?”</p><p>“All of it.”</p><p>That earned a small exhale from him.</p><p>“Helpful,” he muttered.</p><p>I almost smiled.</p><p>Almost.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She looks different when she’s honest.</p><p>Less guarded.</p><p>Less distant.</p><p>Still afraid.</p><p>But real.</p><p>“I didn’t say those things to make you feel worse,” I said.</p><p>“I know,” she replied quickly.</p><p>Pause.</p><p>Then—</p><p>“I think I just needed you to understand.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I think I just needed you to understand.”</p><p>That sentence stayed in the air between us.</p><p>Because I did.</p><p>Even if it changes nothing.</p><p>Even if it doesn’t fix anything.</p><p>I just didn’t want him thinking I left because I didn’t care.</p><p>Because that was never it.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I understand,” I said finally.</p><p>And I meant it.</p><p>Maybe not everything.</p><p>But enough.</p><p>She blinked at me.</p><p>Like she wasn’t expecting that answer.</p><p>Honestly?</p><p>Neither was I.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“You do?” I asked quietly.</p><p>He nodded.</p><p>“I think so.”</p><p>A pause.</p><p>Then—</p><p>“But understanding doesn’t erase what happened.”</p><p>I nodded.</p><p>“I know.”</p><p>And that’s the hardest part.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>There’s a line between understanding and acceptance.</p><p>And I’m not sure where I stand yet.</p><p>“Why didn’t you trust me enough to stay and say it?” I asked.</p><p>The question wasn’t sharp.</p><p>Just… honest.</p><p>She looked down.</p><p>And I already knew the answer before she spoke.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Because I was afraid you’d make me stay,” I admitted.</p><p>Ethan went quiet.</p><p>That’s the truth I never said out loud.</p><p>Not even to myself properly.</p><p>“I didn’t trust myself to choose right,” I added.</p><p>“And I didn’t want you to become the reason I stayed without knowing who I was.”</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That hurts in a different way.</p><p>Because I would’ve tried.</p><p>Of course I would’ve.</p><p>But hearing it like that…</p><p>It makes me realize something.</p><p>She wasn’t running from me.</p><p>She was running from herself.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I’m sorry,” I said again.</p><p>Not because I think it fixes anything.</p><p>But because I don’t know what else to say anymore.</p><p>Ethan nodded slowly.</p><p>“I know.”</p><p>Another pause.</p><p>Then—</p><p>“I just wish you told me while you were still here.”</p><p>That hit.</p><p>Because I wish I did too.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>We stayed there a little longer.</p><p>Not fixing anything.</p><p>Not breaking anything further.</p><p>Just… sitting.</p><p>And for the first time since she came back—</p><p>It doesn’t feel like a battlefield.</p><p>Just two people.</p><p>With too many things unsaid.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>As I stood up to leave, I didn’t feel like I was running this time.</p><p>Just… pausing.</p><p>Ethan didn’t stop me.</p><p>But before I walked away—</p><p>“I’m not good at this,” I said.</p><p>He looked up.</p><p>“Me neither,” he replied.</p><p>And somehow—</p><p>That was enough for now.</p><p><br></p><p>Some truths don’t heal instantly.</p><p>They just make space for something new.</p><p>Something uncertain.</p><p>Something unfinished.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:36:03', '2026-04-18 08:36:03');
INSERT INTO `chapters` (`id`, `story_id`, `chapter_number`, `chapter_type`, `title`, `slug`, `content`, `status`, `view_count`, `created_at`, `updated_at`) VALUES
(14, 3, 6, 'chapter', 'Falling Again', 'midnight-between-us-ch-6', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I didn’t mean to see him again so soon.</p><p>But in this town… it feels like avoiding Ethan is harder than finding him.</p><p>This time, it was the bookstore.</p><p>The same one from years ago.</p><p>The same one where we used to waste afternoons pretending we were reading while actually just talking about everything else.</p><p>I almost didn’t go in.</p><p>Almost.</p><p>But I did.</p><p>And of course—</p><p>He was there.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I saw her reflection on the glass before I turned around.</p><p>Alina.</p><p>Again.</p><p>At this point, I’m starting to think the universe has a sense of humor.</p><p>She paused at the entrance like she was deciding whether to stay or leave.</p><p>I already knew she’d stay.</p><p>She always does… eventually.</p><p>“Hey,” I said first.</p><p>Simple.</p><p>Careful.</p><p>She stepped inside.</p><p>“Hey,” she replied.</p><p>And just like that—</p><p>We were back in that space again.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Do you always come here?” I asked.</p><p>Ethan shrugged. “Sometimes.”</p><p>“Sometimes meaning ‘whenever you want to think’?” I teased lightly.</p><p>A small smile tugged at his lips.</p><p>“Something like that.”</p><p>That small moment—</p><p>It shouldn’t have mattered.</p><p>But it did.</p><p>Because it felt… normal.</p><p>And normal with him is dangerous.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She looks different when she’s not running.</p><p>Still guarded.</p><p>But softer.</p><p>Like she’s slowly lowering something she’s been holding up for years.</p><p>“You still like reading?” I asked.</p><p>She nodded. “I never stopped.”</p><p>That surprised me.</p><p>Because I thought a lot of things changed.</p><p>Apparently not everything did.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We ended up in the same aisle.</p><p>Again.</p><p>Of course.</p><p>He reached for a book at the same time I did.</p><p>Our fingers brushed.</p><p>I pulled back instantly.</p><p>So did he.</p><p>Too fast.</p><p>Too aware.</p><p>“Sorry,” he muttered.</p><p>“It’s fine,” I said.</p><p>But it wasn’t just about the book.</p><p>It never is.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That small contact shouldn’t mean anything.</p><p>But it does.</p><p>Because my hand still remembers.</p><p>And that’s the problem.</p><p>I stepped slightly aside, letting her take the book.</p><p>She didn’t look at me.</p><p>Not directly.</p><p>But I can feel it—</p><p>She’s just as aware as I am.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Are you avoiding me or just bad at timing?” I asked suddenly.</p><p>Ethan looked at me.</p><p>That question caught him off guard.</p><p>“I could ask you the same,” he replied.</p><p>Touché.</p><p>I exhaled softly.</p><p>“Fair.”</p><p>Silence.</p><p>But not uncomfortable.</p><p>Just… charged.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>There’s something different today.</p><p>Less distance.</p><p>More tension.</p><p>But not the painful kind.</p><p>The other kind.</p><p>The kind you pretend not to notice.</p><p>“You’re different,” I said without thinking.</p><p>She raised an eyebrow. “Good or bad?”</p><p>I hesitated.</p><p>Then—</p><p>“I don’t know yet.”</p><p>Honest answer.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I don’t know yet.”</p><p>That should’ve hurt.</p><p>But it didn’t.</p><p>Because I don’t know either.</p><p>“I guess I’ll take that,” I said lightly.</p><p>A pause.</p><p>Then—</p><p>“I’m trying,” I added.</p><p>Ethan looked at me like he understood what that meant.</p><p>And maybe he did.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She’s trying.</p><p>That’s new.</p><p>And honestly?</p><p>It changes things.</p><p>Not everything.</p><p>But enough.</p><p>“You don’t have to rush,” I said.</p><p>She looked surprised.</p><p>“I’m not,” she replied.</p><p>But I think we both know—</p><p>We are.</p><p>Just not in the same direction.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We left the bookstore together.</p><p>Not planned.</p><p>Just… happened.</p><p>We walked side by side for a while.</p><p>No touching.</p><p>No distance either.</p><p>Just space.</p><p>Balanced.</p><p>For once.</p><p>“You still come to places like this alone?” I asked.</p><p>Ethan nodded. “Used to.”</p><p>“Used to?”</p><p>He glanced at me.</p><p>“Not anymore.”</p><p>That line lingered longer than it should.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t plan to say that.</p><p>But it came out anyway.</p><p>Because it’s true.</p><p>I used to do everything alone.</p><p>Now?</p><p>I’m not sure I want to.</p><p>We stopped near the corner.</p><p>Where the road splits.</p><p>Typical.</p><p>Of course it ends like this.</p><p>“I should go,” she said.</p><p>Of course she would.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I should go.”</p><p>But this time—</p><p>It doesn’t feel like escape.</p><p>Just timing.</p><p>Ethan nodded.</p><p>“Yeah.”</p><p>Pause.</p><p>Then—</p><p>“Alina…”</p><p>I turned slightly.</p><p>Not fully.</p><p>Just enough.</p><p>And for a second—</p><p>We just looked at each other.</p><p>No words.</p><p>No defenses.</p><p>Just something dangerously close to understanding.</p><p>Then I left.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She didn’t run this time.</p><p>That’s what I noticed.</p><p>She just… walked away.</p><p>Like someone who knows she’ll come back.</p><p>And I think—</p><p>So will I.</p><p><br></p><p>Some things don’t fall apart.</p><p>They fall into place slowly.</p><p>Quietly.</p><p>Dangerously.</p><p>Again.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 1, '2026-04-18 08:36:48', '2026-04-19 11:49:10'),
(15, 3, 7, 'chapter', 'When It Gets Complicated', 'midnight-between-us-ch-7', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I should’ve known peace wouldn’t last.</p><p>Because nothing ever stays simple with Ethan.</p><p>It started small.</p><p>Too small.</p><p>A message.</p><p>A short one.</p><p>“Are you free today?”</p><p>That was it.</p><p>No explanation. No context.</p><p>Just him.</p><p>I stared at my phone longer than I should’ve.</p><p>My first instinct was to ignore it.</p><p>My second instinct was worse—</p><p>Reply.</p><p>I shouldn’t have chosen the second one.</p><p>But I did.</p><p>“Why?”</p><p>Three dots appeared almost immediately.</p><p>Then stopped.</p><p>Then appeared again.</p><p>“Just… need to talk.”</p><p>I sighed.</p><p>Of course.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I shouldn’t have texted her.</p><p>But I did anyway.</p><p>Because after everything that’s been happening between us lately—</p><p>silence feels more dangerous than conversation.</p><p>When she replied with “Why?”, I almost backed out.</p><p>Almost.</p><p>But I didn’t.</p><p>“Just… need to talk,” I sent.</p><p>And waited.</p><p>My thumb hovered over the screen.</p><p>This is stupid.</p><p>This is a bad idea.</p><p>Then—</p><p>“Okay.”</p><p>One word.</p><p>That’s all it took.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We met at the park.</p><p>Again.</p><p>Of course it’s the park.</p><p>Apparently, neither of us knows how to choose new places.</p><p>Ethan was already there when I arrived.</p><p>Standing near the bench.</p><p>Hands in his pockets.</p><p>Like he’d been waiting longer than he admitted.</p><p>“Hey,” I said.</p><p>“Hey,” he replied.</p><p>Silence.</p><p>Then—</p><p>“You’re early,” I added.</p><p>He shrugged. “Could say the same.”</p><p>That earned a small breath from me that almost sounded like a laugh.</p><p>Almost.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She looks tired today.</p><p>Not physically.</p><p>Emotionally.</p><p>Like she’s been holding too many thoughts at once.</p><p>“I didn’t know if you’d come,” I admitted.</p><p>She tilted her head slightly.</p><p>“I almost didn’t.”</p><p>Honest.</p><p>Good.</p><p>At least we’re not pretending today.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“What did you want to talk about?” I asked.</p><p>Ethan didn’t answer right away.</p><p>That already told me enough.</p><p>Something’s coming.</p><p>“I saw you yesterday,” he said finally.</p><p>I blinked.</p><p>That wasn’t what I expected.</p><p>“Where?” I asked.</p><p>“Near the café.”</p><p>Oh.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I saw you with someone,” I added.</p><p>And there it is.</p><p>The real reason I asked her to come.</p><p>Her expression shifted slightly.</p><p>Not angry.</p><p>Not defensive.</p><p>Just… cautious.</p><p>“Who?” she asked.</p><p>I hesitated.</p><p>“I don’t know.”</p><p>That’s the truth.</p><p>But it didn’t feel like it.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I laughed once.</p><p>Short.</p><p>Dry.</p><p>“You called me here for that?” I asked.</p><p>Ethan didn’t flinch.</p><p>“I needed to know.”</p><p>“Know what?”</p><p>If I sound sharper now, it’s because I am.</p><p>Because this—</p><p>this feels like stepping into something I don’t want to deal with.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“Know if I should care,” I said quietly.</p><p>That made her stop.</p><p>Completely.</p><p>And I hated how honest that was.</p><p>Because I don’t want to care.</p><p>But I do.</p><p>Too much.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“You don’t get to ask me that,” I said.</p><p>My voice came out steadier than I felt.</p><p>Ethan nodded slightly.</p><p>“I know.”</p><p>Pause.</p><p>“But I still did.”</p><p>That’s the problem with him.</p><p>He always says things like that.</p><p>Like he knows he’s crossing a line.</p><p>But does it anyway.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She’s right.</p><p>I shouldn’t be asking.</p><p>We’re not together.</p><p>We’re not anything.</p><p>But then why does it feel like something every time I see her?</p><p>“I didn’t like seeing you with someone else,” I admitted.</p><p>There.</p><p>It’s out.</p><p>No taking it back now.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>My breath caught.</p><p>Because I wasn’t expecting that.</p><p>Not from him.</p><p>Not now.</p><p>“You don’t even know who it was,” I said.</p><p>“That doesn’t matter,” he replied.</p><p>Oh.</p><p>That landed harder than I expected.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I saw it.</p><p>The shift in her expression.</p><p>She’s confused.</p><p>Maybe even a little hurt.</p><p>Good job, Ethan.</p><p>Really handling this well.</p><p>But I couldn’t stop it.</p><p>“I don’t like the idea of you moving on,” I said.</p><p>Honest.</p><p>Messy.</p><p>Real.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>There it is.</p><p>The thing neither of us wants to admit out loud.</p><p>We’re not over each other.</p><p>Not really.</p><p>But hearing it—</p><p>feels different.</p><p>More dangerous.</p><p>“Ethan…” I started.</p><p>But stopped.</p><p>Because I don’t know what to say next.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I know it’s not fair,” I said quickly.</p><p>“It’s not.”</p><p>She nodded once.</p><p>Slow.</p><p>Careful.</p><p>“Then why are you doing this?” she asked.</p><p>Good question.</p><p>I wish I knew.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I’m not yours anymore,” I said quietly.</p><p>The words felt heavier than I expected.</p><p>Ethan didn’t respond immediately.</p><p>And that silence—</p><p>hurt.</p><p>Because it confirms it.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I know,” I said finally.</p><p>And I do.</p><p>But knowing doesn’t stop anything.</p><p>Doesn’t stop how I feel.</p><p>Doesn’t stop how she still affects me.</p><p>“I just didn’t think it would still bother me this much,” I added.</p><p>Honest again.</p><p>Too honest.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We stood there for a while.</p><p>Not fighting.</p><p>Not fixing anything.</p><p>Just… unraveling something we can’t fully control.</p><p>“I didn’t move on the way you think I did,” I said softly.</p><p>Ethan looked at me.</p><p>And I regretted saying it immediately.</p><p>Because now—</p><p>he knows.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That line stays.</p><p>Long after she says it.</p><p>Long after she looks away.</p><p>“I don’t either,” I admitted.</p><p>And it’s the first time it doesn’t feel like weakness.</p><p>Just truth.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I think we’re making this harder than it should be,” I said.</p><p>Ethan let out a small laugh.</p><p>“Probably.”</p><p>Pause.</p><p>Then—</p><p>“But I don’t know how to make it easy.”</p><p>That part matters.</p><p>Because neither do I.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She starts walking away first this time.</p><p>Not fast.</p><p>Not slow.</p><p>Just steady.</p><p>And I don’t stop her.</p><p>But I watch.</p><p>Because even when it gets complicated—</p><p>I still can’t look away.</p><p><br></p><p>Some feelings don’t disappear when ignored.</p><p>They grow.</p><p>Quietly.</p><p>Dangerously.</p><p>Until they demand to be felt.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:37:25', '2026-04-18 08:37:25'),
(16, 3, 8, 'chapter', 'Breaking Point', 'midnight-between-us-ch-8', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I should’ve walked away sooner.</p><p>That was my first thought when I saw Ethan standing outside my gate that night.</p><p>Not in the morning. Not in the park. Not in some casual coincidence.</p><p>Night.</p><p>Like he came here knowing this conversation wouldn’t end well.</p><p>“Alina,” he called.</p><p>I froze.</p><p>Because his voice at night always sounds different.</p><p>Heavier.</p><p>More serious.</p><p>“What are you doing here?” I asked, even though I already knew the answer.</p><p>He didn’t move.</p><p>“I need to talk to you,” he said.</p><p>And something in me already knew—</p><p>this time, it’s not small.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I stood there longer than I should’ve before coming here.</p><p>Because I knew.</p><p>Something inside me had been building for days.</p><p>Weeks.</p><p>Maybe longer.</p><p>And ignoring it wasn’t helping anymore.</p><p>“I saw him again,” I said.</p><p>That was how I started.</p><p>No greetings. No soft entry.</p><p>Just truth.</p><p>Her expression changed instantly.</p><p>“…Who?” she asked, but she already knew.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>My stomach dropped.</p><p>Because I knew exactly who he meant.</p><p>“You followed me?” I asked, sharper than intended.</p><p>Ethan shook his head immediately.</p><p>“No. I ran into you both.”</p><p>Both.</p><p>That word hit wrong.</p><p>Because it makes it sound like there’s something to compare.</p><p>Something I don’t want compared.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I don’t like this,” I said.</p><p>And I meant everything in it.</p><p>Not just the guy.</p><p>Not just the situation.</p><p>Everything.</p><p>Her being back.</p><p>Her still affecting me.</p><p>Me still reacting like this.</p><p>“I don’t like how I feel when I see you with someone else,” I added.</p><p>There.</p><p>It’s out.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>My breath caught.</p><p>Because I wasn’t ready for that.</p><p>Not tonight.</p><p>Not like this.</p><p>“Ethan…” I started.</p><p>But he cut me off.</p><p>“No. Let me finish.”</p><p>And I hated how serious he looked.</p><p>Because that meant this wasn’t something I can avoid.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I tried,” I said.</p><p>“I really did.”</p><p>Pause.</p><p>“I tried to move on. I tried to convince myself that what happened between us was just… something in the past.”</p><p>I laughed once.</p><p>But there was no humor in it.</p><p>“But it’s not.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>My hands tightened at my sides.</p><p>Because I already feel where this is going.</p><p>“Ethan, stop,” I said quietly.</p><p>But he didn’t.</p><p>He couldn’t.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I still care about you,” I said.</p><p>Silence.</p><p>Then—</p><p>“I still get affected by you.”</p><p>Another pause.</p><p>“I still don’t know how to look at you and not feel like something in me is pulling me back.”</p><p>I exhaled.</p><p>“And I hate it.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>That last word broke something in me.</p><p>Hate.</p><p>Not toward me.</p><p>But toward what we are.</p><p>Or were.</p><p>Or still are.</p><p>“You think it’s easy for me?” I asked.</p><p>My voice shook slightly.</p><p>Ethan went quiet.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I came back here thinking I could handle it,” I said.</p><p>“I thought I could see you and be okay.”</p><p>I shook my head.</p><p>“But I’m not.”</p><p>That part came out softer.</p><p>More honest.</p><p>More dangerous.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She’s shaking.</p><p>Not visibly.</p><p>But I can tell.</p><p>Because I know her.</p><p>Even after everything.</p><p>“I didn’t come here to hurt you,” I said.</p><p>“I know,” she replied quickly.</p><p>Too quickly.</p><p>“That’s not the problem.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Then what is?</p><p>I almost asked.</p><p>But I didn’t need to.</p><p>Because I already know.</p><p>“We’re stuck,” I said.</p><p>Ethan looked at me.</p><p>And I saw it in his face—</p><p>he knows too.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>Stuck.</p><p>Yeah.</p><p>That’s exactly what this is.</p><p>Not forward.</p><p>Not backward.</p><p>Just… here.</p><p>Between everything.</p><p>“I don’t know how to fix this,” I admitted.</p><p>My voice felt smaller than I wanted it to.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Maybe it can’t be fixed,” I said.</p><p>And that hurt more than I expected.</p><p>Because saying it out loud makes it real.</p><p>Ethan flinched slightly.</p><p>But he didn’t deny it.</p><p>That’s worse.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“If it can’t be fixed,” I said slowly,</p><p>“then what are we doing?”</p><p>That question hangs between us.</p><p>Heavy.</p><p>Unanswered.</p><p>Because I don’t know.</p><p>And I think she doesn’t either.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I don’t know,” I admitted.</p><p>Finally.</p><p>Honestly.</p><p>Completely.</p><p>And that should’ve ended things.</p><p>But it didn’t.</p><p>Because we’re still here.</p><p>Still standing too close.</p><p>Still feeling too much.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I don’t want to lose you again,” I said.</p><p>And I hated how true that is.</p><p>Her eyes softened.</p><p>But she didn’t move closer.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“That’s exactly why I left before,” I whispered.</p><p>Ethan went silent.</p><p>And I saw it—</p><p>realization.</p><p>Pain.</p><p>Understanding.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She’s right.</p><p>And I hate that she’s right.</p><p>Because it means there’s no simple answer.</p><p>No easy fix.</p><p>Just us.</p><p>Broken in different ways.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I need space,” I said finally.</p><p>Ethan nodded slowly.</p><p>Like he already knew this was coming.</p><p>“Okay,” he said.</p><p>One word.</p><p>Heavy.</p><p>Final.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“Okay.”</p><p>But it doesn’t feel okay.</p><p>It feels like standing at the edge of something again.</p><p>Watching her step back.</p><p>Watching myself not stop her.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I turned around first.</p><p>This time, he didn’t call my name.</p><p>And I think that’s what hurts most.</p><p>Not the argument.</p><p>Not the truth.</p><p>But the silence after.</p><p>Because it feels like—</p><p>a breaking point we both finally acknowledged.</p><p><br></p><p>Some endings don’t happen loudly.</p><p>They happen in the moment two people finally admit they don’t know how to hold on anymore.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:38:04', '2026-04-18 08:38:04'),
(17, 3, 9, 'chapter', 'Time Apart', 'midnight-between-us-ch-9', '<p><br></p><h3><strong>POV: Alina</strong></h3><p>Space sounds easy.</p><p>Until you actually live in it.</p><p>The first few days after Ethan and I agreed to step back felt… wrong. Not painful at first. Just empty in a way I couldn’t explain.</p><p>No unexpected messages.</p><p>No accidental meetings.</p><p>No quiet tension in familiar places.</p><p>Just silence.</p><p>And somehow, that was louder than everything else.</p><p>I kept myself busy—walking longer routes, staying inside more, avoiding places that felt too much like him.</p><p>But no matter how far I went…</p><p>My thoughts always went back.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I told myself this was for the best.</p><p>That distance would help clear things.</p><p>That time would fix what we couldn’t.</p><p>But that’s not how it works.</p><p>Because instead of clarity, I just got more questions.</p><p>I found myself walking slower past places we used to go.</p><p>The café.</p><p>The park.</p><p>Even the bookstore.</p><p>Everything still feels like her, even when she’s not there.</p><p>And I hate that I notice it this much.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>One week.</p><p>That’s how long we lasted without seeing each other.</p><p>Not that I was counting.</p><p>I was.</p><p>I stopped at a small roadside stall, pretending to browse snacks I didn’t want.</p><p>Then I saw it.</p><p>Ethan.</p><p>Across the street.</p><p>Talking to someone.</p><p>Laughing slightly.</p><p>And my chest tightened in a way I didn’t expect.</p><p>Not jealousy.</p><p>Not anger.</p><p>Just… awareness.</p><p>He exists without me.</p><p>And I exist without him.</p><p>But it doesn’t feel complete.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I felt her before I saw her.</p><p>That familiar presence.</p><p>That quiet shift in the air.</p><p>I turned slightly—</p><p>And there she was.</p><p>Across the street.</p><p>Just standing.</p><p>Watching.</p><p>Not moving closer.</p><p>Not leaving either.</p><p>And for a second—</p><p>everything paused.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>He saw me.</p><p>I know he did.</p><p>But neither of us moved.</p><p>It felt strange.</p><p>Like we were both waiting for permission to exist in the same moment again.</p><p>Then he nodded slightly.</p><p>Not a greeting.</p><p>Not a rejection.</p><p>Just acknowledgment.</p><p>And I did the same.</p><p>Then I walked away.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>She walked away again.</p><p>But this time—</p><p>it didn’t feel like avoidance.</p><p>It felt like distance we both agreed on.</p><p>Still, it stings.</p><p>Because I realized something.</p><p>Even without talking…</p><p>She still affects me.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Days passed again.</p><p>And I started noticing something worse than silence.</p><p>I started getting used to it.</p><p>That’s the danger of space.</p><p>It teaches you how to live without someone—</p><p>even when part of you doesn’t want to.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I almost messaged her twice.</p><p>Both times, I stopped.</p><p>Not because I didn’t want to.</p><p>But because I didn’t know what I would say.</p><p>“Hi” feels too small.</p><p>“Are you okay” feels too late.</p><p>And “I miss you” feels too honest.</p><p>So I said nothing.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Then came the letter.</p><p>Not mine.</p><p>His.</p><p>I found it tucked into the front door one afternoon.</p><p>No sender name.</p><p>But I already knew.</p><p>My hands shook slightly as I opened it.</p><p><br></p><p><strong>“Alina,”</strong></p><p>I don’t know if this is the right way to do this.</p><p>Honestly, I don’t know what the right way even is anymore.</p><p>Space was your idea. I agreed because I thought it would help.</p><p>And maybe it did—for a while.</p><p>But I think I need to be honest about something.</p><p>I don’t think I’m moving on the way I’m supposed to.</p><p>And I don’t think you are either.</p><p>I keep trying to convince myself that distance will make things clearer.</p><p>But all it’s done is make me realize how much you’re still part of my life—even when you’re not here.</p><p>I’m not asking you to come back.</p><p>I’m not asking you to fix anything.</p><p>I just… needed you to know that I’m still here.</p><p>—Ethan</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I read it twice.</p><p>Then a third time.</p><p>Each time, my chest felt tighter.</p><p>Because this isn’t a confession.</p><p>It’s not a demand.</p><p>It’s just… truth.</p><p>And it breaks the illusion I was starting to build.</p><p>That I was fine.</p><p>That distance was working.</p><p>That I was letting go.</p><p>But I wasn’t.</p><p>Not even close.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I didn’t expect a reply.</p><p>I told myself that before I even wrote it.</p><p>But part of me still waited.</p><p>Still hoped.</p><p>Still checked my phone more than I should.</p><p>And when it stayed silent…</p><p>I told myself that’s okay.</p><p>Because silence is still an answer.</p><p>Just not the one I want.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I stood outside later that night.</p><p>Holding the letter.</p><p>The wind was soft.</p><p>Everything was quiet again.</p><p>But this time—</p><p>it didn’t feel empty.</p><p>It felt full.</p><p>Of everything we didn’t say.</p><p>Everything we still feel.</p><p>Everything we’re avoiding.</p><p>And I finally understood something.</p><p>Space doesn’t end things.</p><p>It just gives you time to realize they never really ended at all.</p><p><br></p><p>Some distance isn’t about separation.</p><p>It’s about perspective.</p><p>And sometimes—</p><p>what you see from afar is exactly what you’ve been avoiding up close.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 0, '2026-04-18 08:38:44', '2026-04-18 08:38:44'),
(18, 3, 10, 'chapter', 'Midnight Between Us', 'midnight-between-us-ch-10', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I didn’t plan to see him tonight.</p><p>But I guess some endings don’t wait for permission.</p><p>The town was quiet, almost asleep, when I found myself walking again—no destination, no reason I could fully explain. Just movement. Just thoughts I couldn’t keep inside anymore.</p><p>And then I saw him.</p><p>Ethan.</p><p>Standing under the dim streetlight near the old bridge.</p><p>Like he was waiting.</p><p>Or maybe… like he already knew I would come.</p><p>My steps slowed.</p><p>My chest tightened.</p><p>And for the first time in a long time—</p><p>I didn’t run.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I wasn’t sure she would come.</p><p>But I hoped.</p><p>That’s the difference I’ve learned about myself lately.</p><p>I don’t expect things anymore.</p><p>I just… hope for them.</p><p>When I saw her approaching, everything inside me shifted.</p><p>Not loud.</p><p>Not dramatic.</p><p>Just real.</p><p>She stopped a few steps away.</p><p>And I almost smiled.</p><p>Almost.</p><p>“You came,” I said.</p><p>She nodded. “I wasn’t planning to.”</p><p>That sounded familiar.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We stood there for a moment without speaking.</p><p>The bridge behind him, the quiet river below, the distant sound of wind passing through trees.</p><p>Everything felt suspended.</p><p>Like the world was holding its breath with us.</p><p>“I got your letter,” I finally said.</p><p>Ethan exhaled slowly. “I figured.”</p><p>Silence.</p><p>Then—</p><p>“I didn’t know if I should come,” I added.</p><p>Honesty felt easier now.</p><p>Less dangerous.</p><p>Or maybe I’ve just stopped pretending.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I didn’t expect you to,” I said.</p><p>And I meant it.</p><p>But I’m glad she did.</p><p>Because there are things you can only say when the silence gets too heavy to carry alone.</p><p>“I don’t know what this is anymore,” I admitted.</p><p>Her eyes met mine.</p><p>And I saw it—</p><p>she doesn’t either.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“Neither do I,” I said softly.</p><p>A pause.</p><p>Then—</p><p>“But I think I stopped lying to myself.”</p><p>Ethan tilted his head slightly.</p><p>That caught his attention.</p><p>I took a breath.</p><p>“I’m not over you,” I said.</p><p>Simple.</p><p>Direct.</p><p>No escaping it now.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>That sentence hits differently when it’s not imagined.</p><p>When it’s said out loud.</p><p>When it’s real.</p><p>“I’m not over you either,” I admitted.</p><p>And just like that—</p><p>everything we’ve been avoiding finally stands between us.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>We didn’t move closer.</p><p>Not immediately.</p><p>But something changed.</p><p>The distance didn’t feel like a wall anymore.</p><p>Just space.</p><p>Temporary.</p><p>“I was scared,” I said.</p><p>“I know,” he replied quietly.</p><p>And for the first time—</p><p>I believed him.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“I kept thinking about what would’ve happened if you stayed,” I said.</p><p>She didn’t interrupt.</p><p>So I continued.</p><p>“But I realized something.”</p><p>I paused.</p><p>Because this part matters.</p><p>“I don’t want a version of my life where you never existed in it.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>My breath caught.</p><p>Because that’s exactly the thing I’ve been afraid of.</p><p>That leaving meant becoming forgettable.</p><p>Replaceable.</p><p>Irrelevant.</p><p>But hearing him say that—</p><p>it changes something.</p><p>“I didn’t leave because I stopped caring,” I said.</p><p>“I left because I didn’t know how to stay without losing myself.”</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>“And now?” I asked.</p><p>That question feels like standing at the edge of something again.</p><p>But different this time.</p><p>Less fear.</p><p>More honesty.</p><p>She looked at me for a long moment.</p><p>“I don’t want to run anymore,” she said.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>That wasn’t a promise.</p><p>Not yet.</p><p>But it was the closest thing I’ve ever given.</p><p>Ethan nodded slowly.</p><p>“Then don’t,” he said.</p><p>Simple.</p><p>But heavy.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>We stood there again.</p><p>But it didn’t feel like breaking.</p><p>It felt like rebuilding something neither of us fully understands yet.</p><p>“I don’t know what happens next,” I said.</p><p>She smiled faintly.</p><p>“Neither do I.”</p><p>A pause.</p><p>Then—</p><p>“Maybe we figure it out.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>The wind passed between us.</p><p>Soft.</p><p>Quiet.</p><p>And for the first time—</p><p>it didn’t feel like distance.</p><p>It felt like beginning.</p><p>Not fixed.</p><p>Not perfect.</p><p>Just… open.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I took a small step forward.</p><p>Not enough to close everything.</p><p>Just enough to change something.</p><p>She didn’t step back.</p><p>That was enough for me.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Midnight feels different when you stop running from it.</p><p>It’s not an ending.</p><p>It’s a space where everything pauses long enough for truth to exist.</p><p>And for the first time—</p><p>I don’t feel like I’m losing him.</p><p>I feel like we’re finally meeting where we should’ve been all along.</p><p><br></p><p>Some stories don’t end when people separate.</p><p>They end when they finally stop pretending they’re strangers.</p><p><br></p><p><strong>The End.</strong></p>', 'published', 0, '2026-04-18 08:39:17', '2026-04-18 08:39:17'),
(25, 3, 9999, 'epilogue', 'Epilogue: After Midnight', 'midnight-between-us-epilogue', '<p><strong> </strong></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Some mornings feel different even when nothing has changed.</p><p>I realized that when I woke up and didn’t immediately reach for my phone out of habit, out of anxiety, out of waiting.</p><p>Instead, I just… lay there.</p><p>Listening to the quiet.</p><p>Peaceful. Not empty.</p><p>It took me a while to understand the difference.</p><p>The world outside was still the same town I left and came back to. The same roads. The same slow mornings. The same people who never really noticed when something important was happening just a few streets away.</p><p>But I was different now.</p><p>Not fixed.</p><p>Not healed.</p><p>Just… honest.</p><p><br></p><p>I found myself walking again that afternoon.</p><p>Not avoiding places.</p><p>Not chasing them either.</p><p>Just walking.</p><p>And without planning it, I ended up near the bridge.</p><p>Our bridge.</p><p>The one where everything didn’t end—but changed.</p><p>Ethan was already there.</p><p>Of course he was.</p><p>Not waiting like before.</p><p>Just… present.</p><p>Like he belonged in the same moment as me now.</p><p>“Hey,” I said as I approached.</p><p>He looked up and smiled slightly.</p><p>“Hey.”</p><p>No hesitation.</p><p>No distance pretending to be something else.</p><p>Just us.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I used to think love was about holding on.</p><p>Then I thought it was about letting go.</p><p>Now I’m not so sure it’s either.</p><p>Maybe it’s just… staying.</p><p>Even when things are unclear.</p><p>Even when it’s uncomfortable.</p><p>Even when you don’t know what comes next.</p><p>Alina sat beside me on the edge of the bridge.</p><p>Not too close.</p><p>Not far either.</p><p>Balanced.</p><p>Different from before.</p><p>Better.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>“I was thinking,” I said softly.</p><p>Ethan glanced at me. “Dangerous.”</p><p>I let out a small breath that almost became a laugh.</p><p>“About us,” I continued.</p><p>That made him quiet.</p><p>Not tense.</p><p>Just attentive.</p><p>“I think I spent so long trying to figure out if I should stay or leave… that I forgot there’s a third option.”</p><p>He tilted his head slightly.</p><p>“What’s that?”</p><p>I looked at him then.</p><p>Really looked.</p><p>And for once, I didn’t feel afraid of the answer.</p><p>“Trying again,” I said.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>Trying again.</p><p>Two words.</p><p>But they land heavier than anything else she’s ever said.</p><p>Not a promise.</p><p>Not a guarantee.</p><p>Just… willingness.</p><p>And that changes everything.</p><p>“You sure?” I asked quietly.</p><p>She nodded.</p><p>“No,” she admitted.</p><p>A pause.</p><p>Then—</p><p>“But I want to try.”</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>The wind moved between us again.</p><p>But this time, it didn’t feel like separation.</p><p>It felt like time passing gently.</p><p>Not rushing us.</p><p>Not pulling us apart.</p><p>Just letting us exist in this in-between space a little longer.</p><p>Ethan didn’t respond right away.</p><p>Then he said—</p><p>“Me too.”</p><p>Simple.</p><p>Real.</p><p>Enough.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>We didn’t fix everything that day.</p><p>We didn’t erase the past.</p><p>We didn’t suddenly become the version of us we once imagined.</p><p>But something shifted.</p><p>Quietly.</p><p>Steadily.</p><p>We started walking again after that.</p><p>Side by side.</p><p>Not perfectly aligned.</p><p>But moving forward.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>As we walked, I realized something I didn’t expect.</p><p>This isn’t the kind of love that arrives all at once.</p><p>It’s the kind that returns.</p><p>Changes.</p><p>Grows quieter, then louder again when you finally listen.</p><p>And maybe—</p><p>that’s what makes it real.</p><p>Not how it starts.</p><p>But how it stays.</p><p><br></p><h3><strong>Final Note</strong></h3><p>Some stories don’t end with closure.</p><p>They end with continuation.</p><p>Not because everything is solved—</p><p>but because the people in it finally choose to keep going.</p><p>Together.</p><p><br></p><p><strong>End.</strong></p>', 'published', 0, '2026-04-18 08:51:00', '2026-04-18 08:51:00'),
(26, 3, 10001, 'special', '“What If We Met Sooner?”', 'midnight-between-us-special-1', '<p><br></p><h3><strong>POV: Alina</strong></h3><p>I’ve always wondered about timing.</p><p>Not in a poetic way.</p><p>In a painfully practical one.</p><p>What if I had met Ethan earlier?</p><p>Before the confusion. Before the running. Before the version of me that thought leaving was the only way to survive something that felt too big to understand.</p><p>It’s a useless question.</p><p>But I still ask it.</p><p>Especially on quiet nights like this.</p><p><br></p><p>I was scrolling through old photos when I found it.</p><p>A faded picture from years ago.</p><p>The town fair.</p><p>People smiling.</p><p>Lights everywhere.</p><p>And in the background—</p><p>him.</p><p>Ethan.</p><p>Except… I didn’t know him yet.</p><p>Not really.</p><p>Just a stranger in the frame of my past.</p><p>My finger hovered over the screen.</p><p>Funny.</p><p>We existed in the same place before we even knew each other.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I don’t usually think about “what ifs.”</p><p>They’re dangerous.</p><p>They don’t change anything.</p><p>They just make the present feel incomplete.</p><p>But tonight, I found myself digging through an old storage box in my room.</p><p>And there it was.</p><p>A ticket stub.</p><p>Town fair. Years ago.</p><p>I remember that night.</p><p>Not because anything special happened.</p><p>But because I almost talked to someone I didn’t know yet.</p><p>Alina.</p><p><br></p><p>I remember standing near the food stalls, watching a girl laugh at something her friend said.</p><p>She looked… familiar in a way I couldn’t explain.</p><p>Like someone I was going to meet eventually.</p><p>I didn’t approach her.</p><p>I walked away.</p><p>I always thought that didn’t matter.</p><p>Until now.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I zoomed in on the photo again.</p><p>There he was.</p><p>Not close enough to matter back then.</p><p>But close enough to have always been there.</p><p>“What if,” I whispered to myself, “we met sooner?”</p><p>Before everything broke.</p><p>Before everything became complicated.</p><p>Before I had to learn how to leave someone I never stopped caring about.</p><p>The thought feels soft.</p><p>But it hurts anyway.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>If I had spoken to her that night…</p><p>Would things have changed?</p><p>Would I have done something differently?</p><p>Or would we still end up here—</p><p>just earlier?</p><p>I lean back in my chair, staring at nothing.</p><p>Because the truth is—</p><p>I don’t think it was about when we met.</p><p>I think it was about who we were when we met.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>Maybe that’s the answer I never wanted.</p><p>Timing isn’t just about moments.</p><p>It’s about readiness.</p><p>And I wasn’t ready.</p><p>Not then.</p><p>Not later.</p><p>Not even when I thought I was.</p><p>But somehow…</p><p>we still found each other.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I close the box slowly.</p><p>And for the first time, I don’t feel regret.</p><p>Just… understanding.</p><p>Because maybe we weren’t supposed to meet sooner.</p><p>Maybe we were supposed to meet exactly the way we did.</p><p>Broken.</p><p>Messy.</p><p>Real.</p><p>So we could still choose each other anyway.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I set the phone down and stare at the ceiling.</p><p>“What if we met sooner?”</p><p>I smile faintly.</p><p>“No,” I correct myself.</p><p>“What if we met when we were ready?”</p><p>That feels better.</p><p>Not perfect.</p><p>But enough.</p><p><br></p><p>Some stories don’t change because of timing.</p><p>They change because the people in them finally do.</p><p><br></p><p><strong>End of Special Chapter 1</strong></p>', 'published', 1, '2026-04-18 08:53:14', '2026-04-19 11:49:04'),
(27, 3, 10002, 'special', '“The Version of Me You Didn’t Know”', 'midnight-between-us-special-2', '<p><br></p><p><br></p><h3><strong>POV: Alina</strong></h3><p>There are versions of me that Ethan will never meet.</p><p>Not because I’m hiding them now…</p><p>But because they existed in moments when he wasn’t there.</p><p>And maybe that’s something I still don’t know how to explain.</p><p>I found an old notebook tonight.</p><p>Worn edges. Ink slightly faded. Pages filled with things I don’t fully recognize as me anymore.</p><p>Dreams I used to write like they were promises.</p><p>Before everything got complicated.</p><p>Before love started feeling like something I had to escape from instead of something I could grow inside of.</p><p><br></p><p>“I want to leave this town someday,” one line reads.</p><p>I pause.</p><p>I did leave.</p><p>But not the way I imagined.</p><p>Not as a victory.</p><p>Not as freedom.</p><p>More like escape.</p><p>And I wonder—</p><p>if Ethan ever knew this version of me… would he have still stayed?</p><p>Or would he have been the one to leave first?</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>People think they know you when they’ve seen your present.</p><p>But they don’t realize how many versions of you exist before that.</p><p>I didn’t know Alina’s past self.</p><p>Not the one with bigger dreams than fears.</p><p>Not the one who wrote herself into a future without hesitation.</p><p>I only knew the version that came back.</p><p>The one carrying silence like it weighed more than words.</p><p>And I used to think that was all she was.</p><p>Until I started noticing things.</p><p>Small things.</p><p>The way she pauses before answering like she’s translating herself.</p><p>The way she looks at places like she’s remembering who she used to be.</p><p>The way she doesn’t fully believe she deserves to stay.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>If Ethan had met me earlier…</p><p>He would’ve met a girl who didn’t second-guess her laughter.</p><p>Who didn’t apologize for taking up space.</p><p>Who believed love was something simple.</p><p>Something safe.</p><p>Something that didn’t require leaving parts of yourself behind.</p><p>But that girl… changed.</p><p>Slowly.</p><p>Quietly.</p><p>Until I didn’t notice it happening.</p><p><br></p><p>I flip another page.</p><p>There’s a list.</p><p>“Things I want to do someday.”</p><p>Some are crossed out.</p><p>Some aren’t.</p><p>But one stands out.</p><p><em>“Be loved without losing myself.”</em></p><p>My chest tightens.</p><p>Because I used to think I failed at that.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>I used to think love meant fitting into someone’s life perfectly.</p><p>Now I think it means learning who they are when they’re not trying to fit.</p><p>And Alina…</p><p>Alina is still learning that.</p><p>Even now.</p><p>Even with me in her life again.</p><p>Maybe especially now.</p><p>Because I’m not just part of her present.</p><p>I’m part of what she had to become different for.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I close the notebook.</p><p>Because reading too much of my past self makes me feel like I’m meeting a stranger I used to be responsible for.</p><p>And I don’t know how to apologize to her.</p><p>Or thank her.</p><p>Or tell her she survived the version of life she was so scared of.</p><p><br></p><p>But then I think—</p><p>maybe Ethan didn’t meet the wrong version of me.</p><p>Maybe he met the version that needed to fall apart to become honest.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>If I could talk to my past self…</p><p>I wouldn’t tell him to stay away from her.</p><p>I wouldn’t tell him to be careful.</p><p>I’d tell him—</p><p>“Pay attention.”</p><p>Because some people don’t enter your life loudly.</p><p>They don’t announce themselves.</p><p>They just… stay.</p><p>Even when they leave.</p><p><br></p><h3><strong>POV: Alina</strong></h3><p>I stand by the window for a while.</p><p>Thinking about all the versions of me Ethan never met.</p><p>And all the versions of him I never understood at first.</p><p>And I realize something quietly.</p><p>We didn’t just meet each other.</p><p>We met each other’s unfinished selves.</p><p>And somehow—</p><p>we’re still choosing to stay in that space.</p><p><br></p><h3><strong>POV: Ethan</strong></h3><p>Maybe love isn’t about finding someone at their best.</p><p>Maybe it’s about not walking away when you realize they’re still becoming.</p><p><br></p><h3><strong>Final Reflection</strong></h3><p>There are people who meet you in your finished form.</p><p>And there are people who meet you while you’re still becoming.</p><p>Only one of those feels like home.</p><p><br></p><p><strong>End of Special Chapter 2</strong></p>', 'published', 0, '2026-04-18 08:57:22', '2026-04-18 08:57:22'),
(28, 5, 0, 'prologue', 'Ang Pagsugod sa Paragators', 'ch-1', '<p>  —PROLOGUE—</p><p>The paragators squad are very popular agi sa ilang buwis buhay nga content sa ilang vlog. Magbarkada na sila since highschool hangtod sa nakahunahuna sila mag investigate ug mga paranormal activities. Let me introduce them first, they are a senior high school students of a very popular university which is the “Maxrell’s University” classmate sab sila sugod highschool maong close kaayo sila. 𝗧𝗵𝗲𝗼 is a nerd boy also known as the top 1 of their class and he is also the class president. 𝗞𝘆𝘇𝗲𝗹 is also known as the clumsy one. 𝗔𝗻𝘁𝗼𝗻𝗲𝘁𝘁𝗲 is the prettiest girl in the whole campus ug ganda ray ambag sa grupo and also known as the “talawan”who had a crush on Theo. 𝗭𝗮𝗿𝗮 is a simple girl who has a vision, it is the ability of seeing someone or something in a dream or trance, or as a supernatural apparition. 𝗖𝘆𝗿𝘂𝘀 is the heartrob of the campus and also known as the “Lutang”. 𝗘𝗿𝘄𝗶𝗻 is the expert about ghost and also known as the babaero one(bisag kinsa ray baye). And last but not the least, 𝗞𝘂𝗿𝘁 known as “Pabigat” ra sa team and siya ang videographer sailang vlog. </p><p>____________WEEKEND______________</p><p>CONDO SCENE(naa silay condo nga ginaabangan ug didto sila magtapok tanan)</p><p>“Oyy guys look at this! She’s pretty right?”—Sulting Erwin sabay pakita sa iyang phone nga naay pic sa babaye nga ga 2piece( fanty ug bra) ra. </p><p>Nilantaw sab ang iyang kauban sa picture kay abi nila’g unsa or kinsa iyang gi mean. </p><p>“Hoy Erwin sayu pa kaayo babaye na dayun imong ginaatupag!”—Kasaba sab ni Cyrus.</p><p>Gidiwalan ra ni Antonette si Erwin, gihapak sab ni Erwin si Tonette ug unlan. </p><p>“Ouch! Pagpuyo daw! Hilabtanon raman kag gi ango²!”—Nasuko nga sulti ni Antonette sabay sipat kang Erwin. </p><p>Nipuyo nalang sab si Erwin ug nag scroll² saiyang phone. </p><p>“Hayst, so boring.. Wala pa tay new client?”—Zara.</p><p>“Yahh, mag gama nalang kaya ta ug laing content sa vlog, I’m scared of Ghost kase... suggestions lang namn.”—Tubag sab ni Antonette while busy ug make up saiyang nawong. </p><p>“Oum gawa nalang tayo viral videos HAHAHA.”—Binuang sab ni Kurt. </p><p>“Puyo oyy gapareha lang mong Erwin!”—Buyag sab ni Kyzel. </p><p>“Tsk! Can you guys shut up‽ diko ka fucos ug edit saba kaymo.”—Saway ni Theo saamoa, siya diay ang tig edit saamong vlog ug permi jd ning init ang iyang ulo. Ambot oy seryoso kayni siya sa kinabuhi maong way uyab.</p><p>Gi palo ra ni Zara si Kurt ug Nihilom nalang sab mih sabay lantaw saiyang giedit hangtod sah ni ring ug kalit ang phone nga for clients purposes only. Gidali-dali sab ug punit ni Cyrus ang selpon para tubagon ang tawag. </p><p>*Tililit *Tililit</p><p>“Hello this is the paragators hotline, how may I help you maam/sir?”—Cyrus.</p><p>Siya jd kasagaran ang mutubag sa phone kay pabida mana siya, Gi loud speaker sab niya ang phone para makadungog mis eestorya sa client.</p><p>“Hello, I’m mrs. Omaque,  can you please come to our house today? It is about my daughter Claiza who died 2months ago pero ang iyang kalag sige ra gihapon ug paramdam saamoa, it seems like naa siyay gusto iparating saamoa.”—Tubag sa pikas linya ug klaro kaayo saiyang tingog ang kahadlok, kabalaka ug kaguol.</p><p>“Kindly send us your location maam ug muanha dayun mih karon dayun.”—Cyrus.</p><p>“Okay thanks..”—Tubag ni Mrs. Omaque and hang up the phone.</p><p>Nagtagad rami sa iyang message ug pila ka minuto ang nilabay nag text na siya ug location, nanghipos na dayun mi’g mga gamit namo nga among gamitonon para sa pag investigate and also sympre mga camera kay mag vlog mn mih. </p><p>ZARA’S POV:</p><p>“Hay sa wakas! Another case to solve!”—Sulti nako, yahh ganahan man gd kayko makatabang sa mga kalag nga wa nakasakag langit kay naa pa silay unfinished business sa earth. </p><p>“Yahhh, another scary moments na naman!”—Sulti pang Antonette, talawan jd kayni siya pagdating sa mga multo².</p><p>Unsa kaha ang unfinished business ni Claiza?</p><p>END OF PROLOGUE</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 12, '2026-04-19 12:43:00', '2026-04-21 08:09:05');
INSERT INTO `chapters` (`id`, `story_id`, `chapter_number`, `chapter_type`, `title`, `slug`, `content`, `status`, `view_count`, `created_at`, `updated_at`) VALUES
(29, 5, 1, 'chapter', 'Mga Hunghong ni Claiza', 'ch-2', '<p>                —CHAPTER 1—</p><p>“Hilom tonette oy talawan kayka.”—Saway pang kyzel, nag-una una dayun siya’g baklay padung sa van ug nisunod sab mis iyaha. </p><p>“tsk.”—Nisipat si Antonette kang Kyzel.</p><p>“Ouch! Ahhh! Sakita oy ywa.”—Napakog si Kyzel sa Van maong perti niyang pamalikas sabay haploy² saiyang ulo. Dangagon jd kaynis Kyzel bisag asa ibutang. </p><p>“HAHAHAHAHAHA Gabaaan! Tagam! Merisi!”—Sungog sab ni Antonettee sabay evil laugh.</p><p>“Pagpuyo ragd mo oy raman mo’g mga elementary, gi b*lbol na biya mo.”—Buyag pang Theo.</p><p>Nagpigil nalang jd kog katawa, gitabunan nako akong baba sabay agik-ik. Grabe jd ni ka kj si theo murag panalagsaon ra kaayo mukatawa. Nanakay nalang mis van kay mularga nami padung sa balay nilang Mrs. Omaque.</p><p>Before daymi nanglarga ga video² pami paras among vlog.</p><p>“Hi guys, this is paragators team so for today’s video pupunta tayo sa bahay nila Mrs. Omaque dahil ang kaniyang anak na namatay 2 months ago ay nagpaparamdam parin daw sakanila, tara na at samahan nyo kaming alamin ang unfinished business ni Claiza.”—Intro pa ni Erwin.</p><p>“Let’s goo!!!”—Dungan namong singgit. </p><p>Nanglarga na dayun mih kay layo² raba sab ang among adtoan, while nagbyahe mih, nakarandam ko’g antok maong natulog sako kadyot.</p><p>___________________________________</p><p>“Brent.. I’m sorry, please.. let me explain”—Pakiluoy pas baye nga dli nako familiar.</p><p>“Wala naka’y kinahanglan eexplain! Klaro kaayo akong nakita claiza! Dli ko buta okay!”—Singhag pas laki saiyaha while ganaog silas hagdan. Blur sab ang nawong sa laki ug dili nako maklaro iyang hitsura. </p><p>“Pero brent Wala ko ga cheat kabalo ka ug unsa tika ka lab, please believe me.”—Pakiluoy sa baye.</p><p>“You know what, I\'m done! We’re done!”—Sultis laki ug naghinay-hinay nag tulo ang luha sa baye.</p><p>“Pero mali imong nakita brent, w-wala ka kakita sa tanang panghitabo.”—Sumpay pas baye samtang gabira-bira sa laki para dli mulakaw.</p><p>“Buhie ko! Leave me alo-”—Giwakli niya ang baye ug Wana niya natiwas ang iyang estorya kay nahulog ang baye sa hagdan nga astang taasa.</p><p>“Claizaaaaa!!!”—Sampit pas laki pagkakita niyang nahulog si Claiza sa hagdan. </p><p>“Zara.. Zara!”—Pukaw pang Kyzel saakoa.</p><p>“H-ha? Unsay nahitabo.”—Lutang nakong tubag samtang gagunit sakong ulo.</p><p>“Naabot nata sa balay nilang Mrs. Omaque”—Dugang pang kyzel.</p><p>Ayha pa nako narealize nga nagdamgo ra diay ko, dli man sab panibago saakoa nga kada naa mih esolve na paranormal activities naa jd time nga magdamgo ko sailaha. </p><p>Nangnaog nami sa Van ug naa sab nitagbo saamoa nga manag-asawa, I think mao nani si Mrs. and Mr. Omaque. </p><p>“Thank you for coming, I’m Mrs. Omaque and this is my husband Mr. Omaque..”—Pailaila pa niya sabay shake hands saamoa.</p><p>“Hello po we are the paragators team, I’m theo, this is Antonette, Kyzel, Zara, cyrus, kurt, and Erwin.”—Pailaila pang Theo sabay tudlo saamoa ug nag wave mis among hands sabay smile.</p><p>“I hope ma solve ninyo ni nga case, I’m willing to pay any amount para matahimik lang ang kalag saakong nag-inusarang anak nga si Claiza.”—Sulting Mrs. Omaque samtang ga pugong² ug hilak, ginahaploy sab ni Mr. Omaque iyang likod. </p><p>“Don’t worry po maaasahan niyo po kami, gagawin namin yung best namin para ma solve ang case nato.”—Cyrus.</p><p>“Pwede po ba namin kayong videohan? Part lang din ng investigation namin as a proof.”—Pananghid pang Theo.</p><p>“Oh yes of course.”—Mr. Omaque.</p><p>Gi set up na ni kurt ang camera, siya diay ang among videographer nga usahay malimot ug on sa camera maong naa nami trust issue saiyaha. Usually pag mag vlog mih magtagalog jd mih kay daghan man mig mga subscribers/followers nga di kasabot ug bisaya. </p><p>“Na on na ang camera kurt?”—Panigurado pang Antonette.</p><p>Niando ra kini ug nagtarong nami’g plastar para nindot lantawon sa video.</p><p>“So nandito na tayo sa bahay nila Mr. And Mrs. Omaque, say hi to our vlog po.”—Cyrus.</p><p>“Hi guys!”—Dungan nga sulti ni Mrs. And Mr. Omaque samtang ga wave sailang hands.</p><p>“Ngayon ay tuturuan nila kami kung saan banda palaging nagpaparamdam si Claiza.”—Zara.</p><p>Pasulod nami sa balay ug samtang naa pamis door, something weird happens, dli na mugana ang camera bisag gicheck man to namo daan ganiha okay raman unta to. </p><p>END OF CHAPTER 1</p><p>To Be Continued...</p>', 'published', 4, '2026-04-19 12:43:00', '2026-04-21 07:48:52'),
(30, 5, 2, 'chapter', '“Ang Unang Pag-atubang ni Claiza”', '𝗙all-in-love-with-a-handsome-ghost-ch-3', '<p>  —CHAPTER 2—</p><p>“Wait, napalong ang go pro, naa moy extra dala?”—Pangutanang kurt while gina try ug on ang camera.</p><p>“Hala full charge mana ganiha ba.”—Antonette.</p><p>“Use this phone nalang.”—Sulting theo while gidunol iyang Iphone.</p><p>Nag start napd mi’g record, expected najd namo ning mga in-aning panghitabo kay ghost² biya among content. </p><p>“Saan po banda madalas nagpaparamdam yung anak nyo?”—Pangutanang Erwin.</p><p>“Dito, dito mismo sa may hagdan.”—Mr. omaque.</p><p>“Madalas kaming nakakarinig ng foot steps jan sa hagdan at nakakarinig din kami ng iyak.”—Mrs. Omaque.</p><p>Giduol dayun nako ang hagdan, mao ni nga hagdan kung asa nahulog si Claiza nga akong nakita saakong damgo. Nakaramdam sab ko’g strong energy sa palibot ug I think naa ra ang kalag ni Claiza aning lugara. </p><p>“Wag kayo mag-alala maam/sir, aalamin namin kung ano ba talaga ang dahilan ng pagpaparamdam ng anak niyo.”—Erwin.</p><p>“Bawal po kayong manatili dito sa loob habang kami ay nag iinvestigate dahil maaari ho kayong mapahamak.”—Kurt.</p><p>“Sa labas nalang po muna kayo dahil baka kayo ang masapian ng multo.”—Zara.</p><p>Gipagawas namo sila, naa saamong rules as a paranormal investigators nga bawal mulantaw ang clients samtang mag investigate mih para iwas aksidente kay delikado ang among buhaton. Naay mga multo nga isog kaayo ug pwede makapanakit maong need jd namo protektahan among clients.</p><p>“Okay guys sisimulan na namin mag investigate, tingnan muna natin yung ghost detector if may ma detect ba tayo.”—Sulting Theo.</p><p>Gipagana namo ang ghost detector, makaramdam ramn sab ko if naay multo sa palibot. Kasagaran sab ako moy duntan sa mga multo kay nakabalo sila nga makita nako sila.</p><p>*Totttt *totttt *totttt</p><p>Sunod² nga tingog sa ghost detector, if ever gani in-ani ang tingog sa ghost detector it means naay nadetect nga ghost sa palibot. Kusog kaayo ang tingog ani nga it means naa rasiya saamong duol. </p><p>“Owemji naa na siya.”—Nanginginig nga sulti ni Antonette. </p><p>Nilingi-lingi ko sa palibot para echeck if naa bay ghost.</p><p>“HUHUHUHUHUHUHUHUHUH”—Hilak nga among nadungog ug naa sab foot steps nga murag gapanaog sa hagdan.</p><p>Gilantaw nako ug asa dapit ang gatingog ug didto nako nakita si Claiza nga nagkadugo ang nawong. Dli na mahitsura iyang nawong, dli pareha saakong nakita sa damgo nga maanyag nga nawong, puno’g dugo iyang lawas ug gahilak sab siya’g dugo. </p><p>“Nasan ka! Magparamdam ka!”—Singgit pang Cyrus.</p><p>“Nandito nasiya, nasa hagdan.”—Hinay nakong sulti.</p><p>“Anong kailangan mo? Hindi ka namin sasaktan.”—Mahinahon nga sulti ni erwin.</p><p>Padayun ra japon sa pag hilak si Claiza, hilak nga naay sagol kalagot nga as in lain kaayo paminawon. Alingogngog kaayo, pahinay-hinay siya’g baktas sa hagdan. </p><p>“Claiza, ikw naba yan?”—Hinay nakong sulti samtang gatutok saiyaha.</p><p>Gadungo rajd siya ug nagsige’g dangoyngoy. </p><p>“Hala basig di siya kasabot ug tagalog.”—Hinay nga hunghong ni Kyzel saakoa. </p><p>Buang man jd nis Kyzel oy, kakataw-onon kayko pero ako rang gipugngan kay wasab ko kabalo sa mind sa multo. Naa man gd mih na encounter sauna nga multo which is masuko siya ug kataw-an like mugara siya. </p><p>Gitutokan ra jd nako siya, gi try nako’g basa iyang hunahuna. Hangtod sa nikalit ra kini’g hunong ug lakaw. Nihinay-hinay siya’g hangad para mulantaw saakoa. Nikusog napd kaau akong heartbeat, sa tinood lang mahadlok jd ko basta tutukan ko ug multo. Basta dili nako makaya iyang energy naay posibilidad nga iya kong masapian, dapat dli jd nimo tutokan ang ghost sa mata kay diha sila makabalo nga makakita ka nila pero in my case, ganahan ko mulantaw sa mata sa ghost kay makita nako ilang kaguol ug kung unsa ilang nabatian.</p><p>Nitutok jd ko sa mata ni claiza, makita saiyang mata kung unsa siya kaguol. Hangtod sa gahinay-hinay siya’g smile saakoa, like evil smile nga murag naay deep meaning.</p><p>“Unsa among matabang saimoha.”—Sulti nako samtang gatutok sa mata sa multo.</p><p>“K-Kinsa i-imong kaestorya Za-zara.”—Nangurog nga pangutana ni Antonette, nigawas nasab iyang katalawan. </p><p>Nikatawa ra ang multo saakoa, alingogngog kaayo nga bahakhak bisag waman untay kataw-anan sakong giestorya. </p><p>END OF CHAPTER 2</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 2, '2026-04-19 12:56:51', '2026-04-19 23:56:27'),
(31, 5, 3, 'chapter', '“Ang Gugma nga Wala Namatay”', '𝗙all-in-love-with-a-handsome-ghost-ch-4', '<p>    —CHAPTER 3—</p><p>“Claiza, andam mih mutabang saimoha.”—Sulti pang Erwin.</p><p>Nahilom si Claiza, mura siya’g nasuko. Sige siya’g lantaw saamoa tanan, ni ninaog siya sa hagdan nga pinaisog kaayo ug dating. Lain kaayo siya’g nilantawan nako, pinabundak kaayo iyang tiil ug nitutok jd siya’g lantaw saakoa, ni atras ko kay nagkaduol na kaysya saakoa pero sa dihang gikalit lang niya’g tuok akong leog. </p><p>Natingala ko nganong iya kong nagunitan nga multo nmn unta siya. Nikatin jd ko as in dina makatugkad akong tiil, gitabang sab kos akong mga kauban samtang si kurt ga video ra gihapon. Si Antonette perti na niyang halog kanang Theo kay nahadlok na siya, theo is her crush also maong para-paraan ang beshy ko. </p><p>“C-claiza, w-wala mih in-intensyon nga  p-pasakitan ka, n-nianhi mih para t-tabangan ka.”—Explain panako samtang ga kanga² kay nagkahugot na iyang paggunit sakong leog.</p><p>Gibira sab ko nilang Cyrus para makabuhi ko pero kusgan gyud kaayos Claiza. Abi siguro niya ug naa mih buhaton nga di maayo, until nahunahunaan nako iyang uyab.</p><p>“S-si B-brent..”—Kanga² nakong ingon kay dinajd ko kaginhawa.</p><p>Nisiga iyang mata, mura siya’g naluyahan, iyang kasuko mura’g napulihan ug kaguol. Ni hinay-hinay siyag buhi saakong leog hangtod sa finally iya najd kong gibuhian. Dagko kaayo ko’g ginhawa kay gihangak kayko. </p><p>“I need to t-talk to him, I need to e-explain.”—Kanga-kanga niyang sulti.</p><p>Then I realized nga murag mao ni iyang unfinished business maong wapasiya kasaka ug langit.</p><p>“Ay’g k-kabalaka claiza, naa mih para t-tabangan ka.”—Sulti pa nako while ga ubo² agis iyang pagtuok saakoa ganiha.</p><p>“Mao jd claiza, we are the paragators team to the rescue!.”—Dugang pang Cyrus with matching isa² sa kamot samtang galantaw sa layo ra nga pwesto nga abi niya’g naa didtos claiza gatindog.</p><p>“Hoy naa ra dire layo ra kaykag panglantaw.”—Sulti pa nakos iyaha.</p><p>“Ay okay sorry.”—Ingon pa niya sabay gibalik niya’g estorya ang gisulti niya ganiha ug mas gikusog pajd niya pero wala ra gihapon siya nakatunong ug asa si Claiza. </p><p>Nilingo-lingo nalang ko, lutang jd kayni siya bisag unsaon. Gilantaw nako balik si Claiza, mura nasiya’g nahimas-himasan, normal na siya nga ghost dili pareha ganiha nga astang isoga.</p><p>“Gusto nako maestorya si brent, daghan kaayo ko’g dapat ipasabot saiyaha.”—Sulti pang Claiza.</p><p>I feel pity for her, grabe kaayo iyang gugma kang brent. Imagine si brent ang dahilan nganong namatay siya pero wala siya gadumot, instead of manimalos mas gipili niya nga ipasabot kang brent nga wala siya ga cheat. That feeling nga bisag patay naka pero wala japon namatay imong gugma saiyaha. </p><p>“Then let’s go find your boyfriend brent.”—Sulti nako sabay tindog.</p><p>“A-asa mo adto?”—Pangutana pang Antonette samtang gahalog ra gihapon siya kang Theo. </p><p>“Dat-ugi nalang ko Tonette naulaw paman ka.”—Reklamo pang Theo. Insultador jd kayni siya.</p><p>“A-ayy so-sorry”—Tubag ni Antonette sabay dali-dali’g buhi kang Theo.</p><p>Gipaphaan ni Theo kung asa nigunit si Antonette.</p><p>“Wow! Grabe nahiya namn ako.”—Antonette.</p><p>“Tara na guys, hanapin natin ang boyfriend ni claiza na si brent para matapos na nya yung unfinished business niya.”—Sulting Erwin samtang galantaw sa camera.</p><p>Ni gawas mih sa balay, then we did some research first about brent to know where he lived and so that we can find him right away. Pila ka oras ang nilabay, nakit-an na namo ang location kung asa siya ga work. Ga work si Brent as a master chief sa isa ka sikat nga restaurant. </p><p>Gadali-dali dayun mi’g adto sa lugar kung asa si brent. Nikuyog sab diay ang mama ug papa ni claiza kay gusto nila ma witness kung paunsa mabuhat ni claiza ang iyang unfinished business. Pila ka oras sab ang among byahe, pag-abot namos lugar amo dayun gi estorya si Brent about sa kung unsa maong tuyo saiyaha. </p><p>Unsa kahay reaction ni brent if mahibal-an niya ang tinood?</p><p>END OF CHAPTER 3</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 1, '2026-04-19 12:58:53', '2026-04-19 23:56:32'),
(32, 5, 5, 'chapter', '“Selos nga Naglatid sa Ngitngit”', '𝗙all-in-love-with-a-handsome-ghost-ch-5', '<p>                 —CHAPTER 5—</p><p>“Theo you want?”—Sulti pang Antonette while gidunol kang Theo ang iyang gibitbit nga pagkaon and of course ga pakyut kyut with matching pitok² sa mata.</p><p>“No thanks.”—Tanggi pd ni Theo while wala gihapon nilantaw kang Antonette.</p><p>Katapad diay nako si kyzel ug Antonette bali ang kaatbang nako si Theo while si Antonette kaatbang niya si Erwin then si Kyzel ug Kurt. Si Cyrus naa sa side sa table which is isa ray makalingkod and naa siya saakong left side. </p><p>“Ahermm! Ahamm!”—Ubo pa nako kay natuk-an kos akong gikaon.</p><p>Gidunolan ko ug tubig ni Cyrus ug Theo like gadungan jd sila’g dunol saakoa. Mura ko’g na shock, galibog ko kung asa akong dawaton. Hangtod sa gatutukay silang duha. Mura ko’g na awkward maong gikuha nalang nako ang duha ang basong tubig nga ilang gidunol ug akong giinom tanan. As in nahurot jd nako ang duha ka basong tubig agi sakong ka shock, like Idk gikulbaan kayko. </p><p>Lain kaayo’g nilantawan si Antonette saakoa, like isog kaysiyag nilantawan. Nawad-an sab ko’g gana mukaon kay nabusog kos tubig nga akong giinom. </p><p>“Erwin you want?”—Offer pa nakong Erwin saakoang food, daghan man sab gd nabilin and sayang pd ilabay. Wala man sab gaorder si Erwin ug food maong I decided to give it to him.</p><p>“Ye-”—Wala natiwas ni Erwin iyang giestorya kay imbes kwaon na niya gisaklaw ni Theo akong gidunol nga plato.</p><p>“I’ll eat this, thanks.”—Sulting Theo sabay hungit nga way arte² bisag wala nako trapohi ang kutsara ug tinidor. </p><p>“Tsk.”—ga Yam-id² ras Antonette.</p><p>I’m speechless, Idk nganong in-ani ang treat ni Theo saakoa. I know nga naibog si Antonette kang Theo and maybe maka make ni siya ug away between us. Antonette can’t blame me if ever naibog si Theo nako or whatever kay diman sab nako sala nga dili siya pansinon ni Theo diba? I know I’m being assuming this time but I know mao na ang naa sa mind ni Antonette. </p><p>ANTONETTE’S POV:</p><p>Omg! Lami najd kaayo kumoton si Zara, dli jd ko musugot nga pati si Theo iyang ilogon saakoa, buhaton nako tanan para dili lang niya makuha si Theo.</p><p>I can’t imagine myself without Theo. I know I’m being selfish but I won’t  let Zara get the man I like. I could even kill someone just to be him if that’s necessary. </p><p>Zara is not even an attractive girl, why he choose zara instead of me? I’m the prettiest girl in the whole campus then he will just avoid me? What the hell Theo. </p><p>I feel jealous everytime Theo treat zara like his special girl. It should be me, he will belong to me or to no one. </p><p>________FAST FORWARD________</p><p>ZARA’S POV:</p><p>After namo mangaon, gitawag na namo ang waiter para magbayad nas among giorder.</p><p>Gihatag na sa waiter ang bill and of course iya² mig bayad saamong giorder. Mukuha na unta ko’g kwarta sakong wallet so that I can pay na but then;</p><p>“I will pay for your order Zara, I’m the one who ate it so I’m gonna pay for that.”—Sulti pang Theo saakoa then gikuha niya iyang kwarta.</p><p>“No theo, it’s okay, ako na.”—Pugong pa nakos iyaha.</p><p>“Ohhh, I forgot my wallet, can you please pay my order theo? Pleasee..”—Singit pa ni Antonette.</p><p>“But I-”—Sulti pa unta ni theo pero wala niya nadayun ug storya kay ni singit ko.</p><p>“I’ll pay for that nalang tonet.”—Sulti nako sabay smile ug ako dayun gibutang sa table ang kwarta. I did that because I know nga mutanggi si Theo and I don’t want to hurt Antonette’s feelings. </p><p>Ni smile rasab ug pugos si Antonette without saying thank you to me but it’s not a big deal namn. Nibayad nasab ang among ubang kauban then naghatag sab mig tip, infairness lami ilang foods labi na tong akong giorder. </p><p>“Oh btw, Brent is working here right?”—Pangutana pa nako before the waiter left. Nakit-an man gd nko si Claiza  maong nakahinomdom ko saamong main reason nganong nanganhi mih. </p><p>“Yes ma’am, he is our master chief.”—Tubag sab sa waiter.</p><p>“Where is he? Can we talk to him for awhile?”—Pangutana nako balik.</p><p> “I’ll tell him ma’am, I’ll be right back.”—Pananghid pas waiter.</p><p>“Thank you.”—Zara.</p><p>Nihawa na ang waiter then nipaduol sab si Claiza saakoa, dako kaayo siya’g smile like excited kaayo siya makakita kang brent. Bilib jd kayko kang claiza kay bisag si brent pa mismo ang nagpatay saiyaha wala jd siya kabati ug kasuko kang brent, siguro love jd kaayo niya si Brent. </p><p>END OF CHAPTER 5</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 0, '2026-04-19 13:00:15', '2026-04-19 13:15:24'),
(33, 5, 6, 'chapter', '“Ang Katapusang Panamilit ni Claiza”', '𝗙all-in-love-with-a-handsome-ghost-ch-6', '<p>  —CHAPTER 6—</p><p>After few minutes, nigawas na ang waiter kauban ang naka pang chief ug suot and I think mao nani si brent. Gitudlo mih sa waiter and gilantaw mi ni brent.</p><p>Gwpo kaayo siya, sakto’g height, puti, saktog lawas as in perfect kaayo. No wonder why claiza loves him so much. Ni duol siya namo with pang professional nga walk with matching smile, omg! Mura’g ni slow motion akong panan-aw while gapadulong siya saamoa pero sympre bawal ma inlove kay kang claiza na.</p><p>“Hi, I’m brent the master chief here. Did you guys enjoy your foods?”—Pangutana pa niya pag-abot niyas among table.</p><p>Perti napd pa kyut² ni Antonette ug muestorya pa unta siya pero akong naunhan. </p><p>“Yes, the foods are yummy but can we talk to you for awhile? I mean in the private place?”—Ask pa nako’g permission.</p><p>“A-ahmm, okay sure no problem.”—Tubag niya.</p><p>I saw claiza nga gahilak galantaw kang brent, siguro emotional lang kaayo siya this time kay nakit-an niyas brent. Basin sab emportante kaayo iyang iingon kang brent. </p><p>Nanggawas mih para mangita ug private place nga wala kaayo tawo para mabuhat namo among mission, lain sab ug dre mih sa daghang tawo maalaan unya mig nabuang.</p><p>Niadto mi dapit sa parking lot dli rasab layo sa restaurant and wla kaayo’y tawo.</p><p>“It’s all about Claiza.”—Sulti pa nako.</p><p>“W-what d-do y-you m-mean?”—Naratol niyang pangutana saakoa, mura siya’g something nahadlok nga di masabot.</p><p>“She is your girlfriend right?”—Dugang pa nako.</p><p>“Y-yah.. a-ahmm, e-ex girlfriend.”—Nangurog niyang ingon.</p><p>“What do you mean ex girlfriend? Did you guys broke up before she died?”—Curious nkong pangutana becoz it is necessary to know his side to clarify the information and it can help us in our investigation. </p><p>“H-how did you k-know about that? W-who a-are you?”—Natingala niyang pangutana samtang ga lingi² sab sa akong mga kauban. </p><p>“We are the paragators team, a paranormal investigators, we are here to solve claiza’s case. She wanted to talk to you.”—Theo.</p><p>“B-but s-she died 2 months a-ago, h-how should I talk to her?”—Brent.</p><p>“Actually, she’s here right now.”—Ingon pa nako sabay lingi kang Claiza nga naa saakong kilid.</p><p>Nilantaw sab si Brent kung asa ko nilingi.</p><p>“W-where is she? I-I can’t see her.”—Sulti niya sabay lingi² sa palibot.</p><p>“Only me can see her, she loves you brent, even though whatever you did to her.”—Zara.</p><p>“I-I ju-just, I d-did it because I love her, I didn\'t-”—Wana natiwas ni brent iyang gustong eestorya, nidungo siya ug nagtulo ang iyang luha.</p><p>“She want to tell you something important.”—Zara.</p><p>Ni ando ra si brent. Wala diay na priso si brent kay na prove sa court nga aksidente ra ang nahitabo like wala kaayo silay evidence sa panghitabo and wala sab witness.</p><p>CLAIZA’S POV:</p><p>I really want to hug him, I want to tell him how much I miss him but I can’t and I can’t even touch him. </p><p>“Please tell him that I love him.”—Sulti pa nakong Zara samtang perting tulo saakong luha.</p><p>“She says that she loves you.”—Sulti ni zara kang brent.</p><p>“I-I love her, b-but.. I-I’m the reason why she died, I-it’s all my faults.”—Tubag ni brent samtang ga kanga-kanga.</p><p>“No love, it’s an accident, don’t blame yourself because I know you didn’t did that on purpose.”—Sulti sab nko samtang ginatry ug hikap iyang nawong para trapohan iyang luha pero mulapos ra akong kamot.</p><p>“She says that, don’t blame yourself because it’s just an accident.”—Zara.</p><p>“L-love, if you can hear me, p-please forgive me for what I’ve done to you, you-you know h-how much I loved you. I-I thought y-you cheated on me until I saw the CCTV footage and I realized that you’re telling the truth the whole time b-but i-it’s too late love, I-I can’t save you anymore.”—Explain pa ni Brent samtang gahilak ug taman. </p><p>“Zara, Ca-can you hug him for me? Please?”—Hangyo nko kang zara.</p><p>“She want to hug you by hugging me, Just pretend that I’m Claiza.”—Zara.</p><p>ZARA’S POV:</p><p>Gihalog ko ni Brent nga way duha², hug nga with feelings. Nibalos nalang sab kog hug saiyaha until I noticed theo nga nilingiw, wala siya nilantaw namo. </p><p>“Love, I won’t forget you, I love you.”—Hunghong ni brent saakoa. </p><p>Mura’g nanimbawot akong balahibo saakong nadungog, kusog kaayo’g buto-buto akong dughan, nibuhi siya sa pagkahalog saakoa then iyang gikissan akong agtang. </p><p>“I love you too love, I hope you\'ll find someone better. I won’t forget you, thank you for the memories we’ve made together.”—Sulti pa ni Claiza.</p><p>“Claiza says that she loves you too and she won’t forget you, she hope that you will find someone better and she’s thankful for the memories you’ve made together. ”—Zara.</p><p>“I will keep those memories until my last breathe.”—Brent.</p><p> “Thank you for everything guys, especially you zara, now I’m ready to leave. Please tell my parents that I love them.”—Sulting Claiza sabay ngisi ug nagkahinay-hinay ug kawala.</p><p>“She says that she loved her parents and now she’s already gone.”—Sulti nako sa guol nga tuno.</p><p>Perting hilak ni brent, paglingi nakos akong kauban gatrapo-trapo sab sila sailang luha while ga hingos-hingos. Perti pd dangoynguy sa parents ni claiza and after everything nibayad na sila saamoa kay na accomplished na namo ang mission which is tabangan si Claiza saiyang unfinished business. </p><p>END OF CHAPTER 6</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 0, '2026-04-19 13:01:58', '2026-04-19 13:15:14'),
(34, 5, 7, 'chapter', '“Bag-ong Misteryo”', '𝗙all-in-love-with-a-handsome-ghost-ch-7', '<p> —CHAPTER 7—</p><p>“Thank you zara and to the paragators team for helping Claiza to do her unfinished business on earth, I won’t forget y\'all, I hope whenever she is right now she’s happy and contented.”—Sulting brent sabay hangad sa langit.</p><p>“Thank you brent for your cooperation, goodluck to your next journey.”—Theo.</p><p>Namakpak akong mga kauban kay sa wakas another mission accomplished nasab, gihalog sab ni Brent ang parents ni Claiza ug gihatagan namo sila ug privacy para mag-estoryahanay. </p><p>“So ayon nanga guys, another mission accomplished! See you in our next vlog, please don’t forget to like, share and subscribe at paki click nadin ang notification bell sa baba para lagi kayong updated sa vlog namin.”—Kyzel.</p><p>“Thanks for watching!”— dungan namong singgit.</p><p>Ang among kita inig naa mih esolve nga case kay among ginatigom kay para incase of emergency naa rami magamit nga kwarta. Depnde ramn sab sa clients kung pila ilang ihatag saamoa kay diman mih mag demand ug price ang importante nakatabang mih sa mga kalag aron makasaka silag langit. </p><p>________FAST FORWARD________</p><p>FINAL EXAMINATION DAY</p><p>THEO’S POV:</p><p>Final exam na namo ug mag college nasab mih puhon, I hope nga ako gihapon ang top 1 saamong class(pwede sab saiyang hart) or kung mahimo sa overall ranking sa tanang senior high. </p><p>Pinaghahandaan ko talaga ang araw nato, manifesting nga mapasar nako tanang exam. For me grades is life but Zara is lifer. </p><p>Nag start na ang examination ug nalipay kaayo ko kay nigawas tanan nakong gi tun-an maong warako galisod ug answer. While nag-answer ko, sige pd kog paniklap ni Zara while smiling. Idk nganong di jd nko mapugngan akong smile everytime I saw her.</p><p>Sige siya’g pangalot saiyang ulo and I think galibog siya kung unsay pilion nga answer(ako nalang unta iyang pilion aron di siya mag lisod). Sige ko’g smile samtang galantaw saiyaha but then nilingi siya nako maong nilingiw ko nga kunyare wako galantaw saiyaha dayun nifucos nalang kos akong test paper.</p><p>Paghuman nako’g answer nipasa na dayun ko saakong test paper para muproceed napd salaing subject.</p><p>ZARA’S POV:</p><p>Wajd ko kaready aning among final exam maong galisod jd kog sabot kay wala ng gawas akong mga gitun-an. </p><p>Namahala nalang ko saakong mga answer kay wajd ko kasabot, hangtod sa paglingi nakos gawas naa koy nakit-an nga lalaki. Klaro kaayo nako nga Gwapohon siya bisag naa rasiyas layo as in makahubo ug fanty, taason, saktog lawas ohhsheytt as in perfect pas tanang perfect, pero mura’g weird iyang nilihukan nga ambot wako kasabot. </p><p>Naka uniform siya and I think Senior High student sab siya but dli siya pareha ug uniform saamoa, dili sab nako familiar iyang uniform kay wala may uniform nga in-ato dre saamoang school ug wasab ko nakakita sukad ug in-ato nga uniform. Basin lang pd naa siyay kaila dre saamoang school. </p><p>Sige siya’g lantaw-lantaw sa palibot nga mura’g something naay gipangita. Gipasagdan nalang sab nako ug ni continue nko sa pag answer kay namasa na ang uban.</p><p>Paglingi nko balik para lantawon sya, wala na siya, wala nay laki nga naas gawas. Siguro nilakaw nato, wala nalang sab nako gi mind ug nitiwas nako sa pag-answer.</p><p>Kinsa kaha tong laki nga nakit-an ni Zara?</p><p>END OF CHAPTER 7</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 0, '2026-04-19 13:04:46', '2026-04-19 13:15:03'),
(35, 5, 9, 'chapter', '“Ang Multo nga Nagpakita Kang Zara”', '𝗙all-in-love-with-a-handsome-ghost-ch-8', '<p>      —CHAPTER 9—</p><p>“Kabalo ko nga nakakita raka saakoa, kabalo ko makadungog raka saakong giestorya.”—Ingon pas multo samtang sige’g sunod-sunod saakoa pero di jd nko siya pansinon kay wako kaila sa multo.</p><p>“Please tabangi ko nga m-”—Wana niya natiwas iyang gustong eestorya kay nabanggaan siya sa isa ka estudyante ug nawala kini.</p><p>Niginhawa ko’g lawom, sa wakas nawala na siya. Nipadayun ko’g lakaw hangtod sa nikalit ra kinig sulpot saakong atubangan maong nakuratan kaayo ko ug nakaiktin ko, napahunong sab kos paglakaw. </p><p>“Nakakita ka nako?”—Pangutana pa niya samtang giduol jd kaayo niya iyang nawong saakong nawong ug nitutok saakong mata.</p><p>Nitutok sab kos iyang mata, wako kalihok rakog na shock. Nitikig rajd ko, katutokanay mih until naabot si Theo.</p><p>“Oy Zara, naa ramn diay ka dre ganiha pa tika gipangita.”—Sulti pa niya pagkakita niya saakoa.</p><p>Nilingi ko saiyaha, mura ko’g nalutang gamay. Then ni smile siya, grabe karon rajd ko nakakita ni Theo nga ni smile kay mostly makit-an nako siya sige ra’g mug-ot. Lami kaayo siya’g smile as in di nako maexplain akong gibati.</p><p>“A-ahhh a-ahmm.. o-ohhh nipalit ko’g snacks.”—Kanga² nakong tubag saiyaha while gipakita ang akong gibitbit nga snacks.</p><p>“Tara sabay nata magsnacks, mupalit sab ko.”—Agda pa niyas akoa.</p><p>“A-aww oh si-sige.”—Nisugot nalang sab ko total waman sab koy kauban ug para makatakas sab kos multo nga sige’g sunod² saakoa. </p><p>Giubanan nako siya pabalik sa canteen kay diramn sab kaayo layo akong naabtan, human niya’g palit nilingkod mih sa bench nga akong gilingkoran ganiha kay waraman sab lain nanglingkod adto. </p><p>Nag-estoryahanay mih while gakaon ug snack, ang gwapo nga multo sab naa ra saamong giliran and gapretend jd ko nga wala nako siya nakit-an. Sige’g siya’g wara² saakong atubangan like magpapansin jd siya’g maayo maong mura ko’g ma distract ug dina kaayo ko kadungog sa gipang estorya ni Theo. </p><p>“Zara? Okay raka?”—Pangutana pa niya saakoa, mura’g nakabantay siguro siya nga weird akong ginalihok.</p><p>“O-ohh o-okay raman.. ga overthink rakos exam.”—Rason pa nako.</p><p>Nipang-it kos akong burger nga gipalit then unexpectedly natuk-an ko. </p><p>“Uhoo, uhooo..”—Ubo-ubo pa nako kay natuk-an ko.</p><p>Gidali-dali dayun ug abre ni Theo ang iyang tubig nga gipalit. Theo is healthy living like he prefer drinking water than softdrinks.</p><p>“Here drink some water.”—Offer pa niyas saakoa. </p><p>Gidawat sab nako then akong giinom kay lain sab ug akong tanggihan basig malain nya siya saakoa.</p><p>“Uho, thanks.”—Sulti pa nakos iyaha.</p><p>“Do you feel better now?”—Pangutana pa niya saakoa.</p><p>“Yes, thanks theo.”—Tubag sab nako then suddenly nitingog ang bell, it means humana ang recess time.</p><p>Nanulod nami balik saamong classroom para mutiwas nasab ug take sa exam. Idk pero mura ko’g nakunsensya sa multo, feel nko need ko niya, siguro naanad rako’g tabang sa mga multo nga mahuman ilang unfinished business but natingala lang ko kay feel nako lahi siya sa uban nga multo nga akong na encounter before. </p><p>While ga take mih ug exam, ang gwpo nga multo naa sab sa gawas galantaw saamoa especially saakoa. It made me think kung nganong ga school uniform man siya? Nganong lahi siya’g uniform saamoa? Kanus ah kaha siya namaty? Nganong dre man siya sa school sige’g pakita ug sige’g pundo? Unsa kaha iyang unfinished business sa earth? </p><p>Tabangan ba kaha ni Zara ang gwapong multo nga mabuhat iyang unfinished business sa earth? Ato kining mahibal-an sa sunod nga panghitabo. </p><p>END OF CHAPTER 9</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 1, '2026-04-19 13:06:09', '2026-04-21 01:14:18'),
(36, 5, 10, 'chapter', '“Ang Dili Pa Masulti nga Gugma”', '𝗙all-in-love-with-a-handsome-ghost-ch-9', '<p> —CHAPTER 10—</p><p>ANTONETTE’S POV:</p><p>Inig human namo’g exam plano nako nga ayaon si Theo ug laag kanang kami ra duha, gusto lang nko econfess akong feelings saiyaha. Okay ra if ereject ko nya atleast akong gi confess akong feelings diba kaysa akong itago. I know weird siya kay baye ko but I doesn’t mean nga wala koy karapatan mo confess coz tanan man naay karapatan maibog.</p><p>Gisabot sab nakos Cyrus nga iyang kuyogon si Zara mag lunch total naibog man sab siya ato, ambot btw nganong si Zara ilang giilogan pwede man unta’g ako. </p><p>________FAST FORWARD________</p><p>AFTER EXAM</p><p>Finally nahuman najd ang exam, mugawas na unta si Theo pero ako siyang giduol.</p><p>“Hi Theo, lunch?”—Agda pa nakong Theo total lunch time namn sab. </p><p>“A-ahmm.. No thanks.”—Tipid niyang tubag sabay mulakaw na unta</p><p>“Libre nako..”—Dugang pa nako.</p><p>“P-pero na-”—Mutubag pa unta siya pero wana nako gipatiwas.</p><p>“Please? I just want to tell you something important, kanang kita ra duha.”—Putol pa nakos iyang estorya.</p><p>“Okay.”—Duha-duha niyang tubag.</p><p>“Yes! ”—Mura’g nilupad akong kalag kay finally nisugot rajd siya balag napugsan ra.</p><p>Nagdungan nasab mi’g gawas sa classroom then nilantaw si Zara saamoa maong nidali-dali ko’g gunit sa bukton ni Theo.</p><p>“Zara kuyog ka?”—Agda pa ni Theo kang Zara.</p><p>Mura’g nibukal akong dugo saakong nadungog, gusto gani nako nga kami ra duha unya mangagda pa siyag lain.</p><p>“Sig-”—Tubag pa unta ni Zara pero wala na nako gipatiwas.</p><p>“Dili sya, uban radw silang Cyrus, diba Zara?”—Putol pa nakos estorya ni Zara, gisigahan nako siya’g mata nga ga mean nga dapat muagree siya saakong giingon. </p><p>“A-ahh O-oo, dungan raming Cyrus.”—Tubag pa niya dayun samtang ni smile, nag fake smile sab ko then nilakaw nami pagawas sa room. </p><p>Gisinyasan sab nakos Cyrus nga duolon si Zara. Niduol sab si Cyrus kang Zara and kami nipadayun nas paglakaw. Giwakli sab ni Theo akong kamot nga nakagunit saiyang bukton. Mura noon ko’g naulaw kay wapa gani ko naka confess iya nakong gina avoid saon nalang kaha pag ako pang iingon akong feelings?</p><p>Ginabully rmn unta nko ni siya sauna kay as in nerd kaayo siya lantawon but then pila ka tuig ang nilabay mura ko’g nahulog saiyaha. I know barkada rami pero sala ba diay nako kung siya jd akong gusto diba? I know desperada kayko this time pero maghulat paba ko nga mapunta nasiya sa lain? Gwapo man sab si Theo dli lang jd siya kabalo mo porma. </p><p>Para saakoa perfect na si Theo, kabalo ko nga cheap siya lantawon pero unsa paman akong pangitaon nga bright mn siya, gwapo kulang rasiyag porma. Ug ako iyang mauyab bag-ohon nako iyang panamit aron attractive na kaysiya lantawon.</p><p>If si Zara iyang mauyab unsa na kahay porma niya? Di kabalo mo porma si Zara tas disab siya kabalo manamit, unsa nalang kaha porma nila. Mura guro sila’g the walking trash ug mag-uban. </p><p>“A-ahm, Theo asa nimo gusto mukaon?”—Tarong² pa nakong pangutana samtang pagawas mih sa campus kay hilom jd kaayo siya. </p><p>“Anywhere.”—Tipid niyang tubag.</p><p>“Okay..”—Sulti pa nako.</p><p>Feel nako mura’g nasuko si Theo kay wala namo gipakuyog si Zara, how should I tell him about my feelings if naa si Zara diba? </p><p>Unsa kahay reaction ni Theo if mo confess na si Antonette? Ereject ba kaha niya or iyang dawaton? </p><p>END OF CHAPTER 10</p><p>To Be Continued..</p><p>WORK OF FICTION</p>', 'published', 1, '2026-04-19 13:08:14', '2026-04-21 01:14:42'),
(37, 5, 4, 'chapter', '“Sa Lamesa sa mga Paragators”', '𝗙all-in-love-with-a-handsome-ghost-ch-11', '<p>Nisulod nami sa restaurant para pangitaon sab si Brent, nanglikod mis table samtang ga masid-masid sa palibot. Dako ang restaurant and sosyalan kaayo, daghan sab kaayo’g mga customers. Hangtod sa naay niduol saamoa nga waiter. Timing sab kaayo ang pagkaabot namo dres restaurant kay lunch time nasab ug murag nakabati nasab ko’g kagutom. </p><p>“Hello maam/sir, what do you want to order?”—Pangutana pas waiter saamoa in professional way. </p><p>“Where’s the menu?”—Lutang nga pangutana ni Cyrus bisag naa ra biya saiyang atubangan ang menu. </p><p>Perti namong katawa with matching dapi² sa lamesa as in katawa nga mura’g wanay ugma. Except kang theo wajd siya nikatawa, Until we noticed nga kami moy ginalantaw sa ubang customer kay asta jd namong sabaa. </p><p>“Aherm! Ahm.. I will order this one and this one. Ikaw Theo what do you want?”—Order pang Antonette while gatudlo sa menu and of course with flirt kang Theo. </p><p>“Nothing, I’m not hungry. Just bring me water please.”—Sulting Theo samtang galantaw ras iyng phone.</p><p>Nag mug-ot ras tonette while galantaw kang Theo, ambot btw aning bayhana kulang nalang lumayon niyas theo. </p><p>“Mine is this one.”—Kyzel.</p><p>“Same as her.”—Kurt.</p><p>“Suhiran lagi kayka, I’ll change my order nalang diko ganahan naay kapareha. I will order this nalng kuya.”—Nasuko nga sulti ni Kyzel sabay sipat kang kurt. Ambot nila oy kuntra jd kayni silang duha. Ni smirk rasab si kurt.</p><p>“I’ll order everything in the menu.”—Hambog nga sulti ni Cyrus.</p><p>“Wow ha naa daykay kwarta? Basig makahugas kag plato ha tarunga lang.”—Insulto pang Erwin.</p><p>“Ay sympre binuang rato, I’ll order everything nga wala sa menu. It’s a prank! Drinks lang kuya.”—Order pa sa lutang nga si cyrus.</p><p>“ Unsa inyong specialty dre kuya?”—Pangutana pa nako waman gd nakabutang sa menu.</p><p>“This one maam.”—Waiter.</p><p>“I’ll order that one kuya, thanks.”—Zara.</p><p>“No need to order, busog nako’g nilantaw sa mga chix dres palibot.”—Nigawas nasab ang kabigaon ni Erwin.</p><p>“Do you have anything to add maam/sir? ”—Pangutana balik sa waiter.</p><p>Ni lingo-lingo rami then nilakaw na si kuya waiter. Naglahi sab diay ug table silang Mrs. And Mr. Omaque kay dinami maigo. Nilantaw-lantaw kos palibot kay wana nako nakit-an si Claiza. Sige jd ko’g lingi² until nikalit rag tungha si Claiza saakong atubangan, mura jd ug kaluparon akong kalag kay nikalit rasiya’g sulpot.</p><p>“May problema ba Zara? ”—Pangutanang Theo saakoa kay napansin niya nga mura ko’g nakuyawan.</p><p>“A-ahh wala..”—Tipid nakong tubag. </p><p>Idk nganong caring kaysiya pagdating saakoa and strict kaysa sa uban, actually mahadlok ko makig talk saiyaha kay serious kaayo siya as in murag gilihi sa lumod kay sig mug-ot. Mura man gd kog maulaw saiyaha kay genius kaayo siya then I really don’t know kung paunsa ko makisabay saiyaha.</p><p>“Ako Theo, I’m not okay.”—Singit pang Antonette saamong pag-estoryahanay with matching hikap² saiyang ulo. </p><p>Wara siya gipansin ni Theo ug nagkunware rasiya nga way nadungog.</p><p>“Shabu pa Tonette.”—Binuang pang Erwin. </p><p>“Hoy kinsa lang moy mura’g nawong ug adik natong duha.”—Pataray nga tubag ni Antonette sabay sipat² kang Erwin. Sila sab ning duha ang kontra kaayo way adlaw nga di mag lalis. </p><p>Perti namong pangatawa pero si Theo walay kibo, ambot lang btw ani niya mao sab ginabully siya sah school agis iyang behavior. Sige siya’g suot ug eyeglasses and magsige rasiya’g pundo sa library basta naa sa school feel gani nako ra’g napugsa rasiya’g uban saamoa. Libro rajd na iyang sig atubangan like mao iyang hilig, dli kaayo siya ganahan makig bonding, inshort introvert siya. </p><p>After 30minutes, naabot na ang among order and nangaon nami kay gutom nasab kaayo. Ambot sab aning uban namong kauban wah guro gigutom kay waman ga order ug foods. Giinom rasab ni Theo ang isa ka baso nga tubig nga iyang gipangayo ganiha ug sympre watoy bayad. Naa sab diay free drinks ug water gihatag saamoa. </p><p>END OF CHAPTER 4</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 1, '2026-04-19 13:24:20', '2026-04-20 02:09:15'),
(38, 5, 8, 'chapter', '“Ang Gwapong Multo nga Misunod Kang Zara”', '𝗙all-in-love-with-a-handsome-ghost-ch-11-1776605168', '<p>Paghuman nako’g answer gipasa dayun nako sabay gawas ko nga ako ra isa kay recess time naman sab. Sige ko’g kubi saakong selpon ug nalingaw kaayo ko maong wanako halos kakita sa akong giagian.</p><p>Sige sab ko’g katawa kay nalingaw kos akong gilantaw nga video until naa koy hapit mabanggaan. </p><p>“Ay hala sorry..”—Pangayo nako’g pasaylo sa tawong hapit nako mabanggan dayun nilihay ko nga wala sab nako gilantaw ang iyang nawong kay busy kos selpon.</p><p>Nipadayun rako’g lakaw until naabot nakos canteen, daghan pakaayong tawo namalit maong nilingkod sakos bench nga dli rasab tanto layo sa canteen which is wala sab laing naglingkod.</p><p>Sige rajd ko’g selpon with matching katawa² kay kataw-anan kaayo akong gilantaw nga video hangtod sa naay kalit nga lalaking nilingkod sa bench maong ni isdog ko padulong sa kinakiliran kay gamay nalang kulang magkatapad nami. </p><p>Nakafeel ko’g something weird nga di masabot pero basig kagutom rani, nilantaw kos canteen ug wana kaayo nipalit maong nitindog ko para muadto and nilingi kos nitapad saakoa ganiha pero wanay tawo galingkod, wala gani ko kabati nga naay nihawa or nilakaw pero gipasagdaan rasab nako kay basig wala lang ko kabantay nga nihawa siya agis kabusy nakos selpon. </p><p>Nilakaw nalang ko padulong sa canteen para mupalit kay murag nakabati nasab kog kagutom. While gapili ko’g pagkaon nga paliton feel nako naay murag gapaingon kay nakadungog kog foot steps, wajd ko nasayup kay naa jd nihunong saakong kilid ug basig mamili sab siya’g pagkaon nga paliton pero wako nilingi kung kinsa to kay busy ko’g pamili kung unsa akong paliton, wara pd nako gi mind kay sympre canteen biya ni daghan jd nag mamalit. Until nakakita nako’g pagkaon nga paliton.</p><p>“Te papalita ko aning burger ug isa nalang pd ka coke mismo.”—Ingon pa nakos tindera.</p><p>Gibalot nas tindera akong gipalit dayun ako ng gihatag ang bayad saiyaha ug iya sab gihatag saakoa ang buger ug coke.</p><p>Before ko ni hawa sa canteen, wah nako tuyoa nga nakalantaw ko sa tawo nga naa saakong kilid, which is gatutok sab siya saakoa. Siya tong laki nga nakit-an nako ganiha ug luspad kaayo siya nga mura’g wanay dugo pero gwapo ramn japon siya as in attractive kaayo siya lantawon bisag dry kaayo iyang lips. Lain kaayo siya’g nilantawan saakoa, idk kung unsay rason basin he is one of our fans rapd kay famous biya mis dres campus. </p><p>Mas na curious jd kaayo ko saiyang gisuot nga uniform kay dli nako to familiar, mangutana na unta kos iyaha pero kalit lang naninggit ang mga babaye saakong duol maong nakuyawan ko ug nilingi ko kung asa sila ni lantaw.</p><p>Paglingi nko tua si Cyrus ga pa pogi points napd, gidubok jd siya’g daghang babaye as in kulang nalang mubala saiyaha. Attractive kaayos Cyrus pero idk waman sab ko nagka interest saiyaha kay sympre barkada rami lain sab ug biga-bigaan nko siya dli biya ko si tonet. </p><p>Nilingi ko balik sa gi pwestohan sa laki ganiha para mangutana unta ko kung asa siya gikan nga school but nawala nasab siya. Ni try ko’g lingi² sa palibot para pangitaon siya pero wah jd nko siya nakit-an.</p><p>Hangtod sa paglingi nakos akong atubangan naa siya, wasab ko nganong naabot rasiyag kalit saakong atubangan nga wala man to siya ganiha.</p><p>“Nakakita ka nako diba?”—Pangutana niya samtang ga wara² saakong mata.</p><p>Ayha pako nakarealize nga multo diay siya, wako katingog as in diko katuo nga multo siya, sayang gwpo raba unta. Nagkunware rako nga wah nako siya nakit-an, gikube nko akong selpon then nihawa kos akong gipundohan ug wasab ko gapahalata nga nakakita ko niya. Sige siya’g sunod-sunod saakoa tas ako kunyare way nadungog. </p><p>Unsa kaha ang kaagi sa multo nga nakit-an ni Zara? </p><p>END OF CHAPTER 8</p><p>To Be Continued...</p><p>WORK OF FICTION</p>', 'published', 0, '2026-04-19 13:26:08', '2026-04-19 13:26:35'),
(39, 6, 0, 'prologue', 'Test', 'fall-in-love-with-the-handsome-ghost-season-2-prologue', '<p><span style=\"color: rgb(8, 8, 9);\">—SYNOPSIS—</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">This story focuses on what happens to the Paragators team after Theo passes away. A few years have passed, and the Paragators team has officially disbanded. Zara disregards her extraordinary ability for the sake of everyone. They try to forget their horrible memories and replace them with new ones. Zara and Luke are happily living and running their business together; they didn’t plan to have children yet because they prioritize their business and cannot spend much time together. Everything changes when they decide to stop vlogging and investigating paranormal activities due to Theo’s death, which is considered an accident.</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">It’s hard for them to forget everything since they have many memories together. Many challenges and trials have passed that tried to break their friendship, but they still overcome them. They didn’t expect this to happen to their team. Instead of continuing their investigating journey, they chose to stop and forget everything. Theo became Zara’s inspiration, and she kept reminding herself that she did nothing wrong. She believes that everything that happened has a reason, and she believes in God’s plan.</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">Unexpectedly, Luke became very busy running their business and prioritizing it over Zara. He became obsessed with their business and even forgot about his wife. He made his wife as his second priority while Zara prioritized him the most. Their marriage became complicated, and their business became a reason for arguments. Will their sweet love be restored, or fate will change it?</span></p><p><span style=\"color: rgb(8, 8, 9);\">________________</span></p>', 'published', 0, '2026-04-19 13:30:02', '2026-04-19 13:30:02'),
(40, 6, 1, 'chapter', 'TEST2', 'fall-in-love-with-the-handsome-ghost-season-2-ch-1', '<p><span style=\"color: rgb(8, 8, 9);\">—SYNOPSIS—</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">This story focuses on what happens to the Paragators team after Theo passes away. A few years have passed, and the Paragators team has officially disbanded. Zara disregards her extraordinary ability for the sake of everyone. They try to forget their horrible memories and replace them with new ones. Zara and Luke are happily living and running their business together; they didn’t plan to have children yet because they prioritize their business and cannot spend much time together. Everything changes when they decide to stop vlogging and investigating paranormal activities due to Theo’s death, which is considered an accident.</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">It’s hard for them to forget everything since they have many memories together. Many challenges and trials have passed that tried to break their friendship, but they still overcome them. They didn’t expect this to happen to their team. Instead of continuing their investigating journey, they chose to stop and forget everything. Theo became Zara’s inspiration, and she kept reminding herself that she did nothing wrong. She believes that everything that happened has a reason, and she believes in God’s plan.</span></p><p><br></p><p><span style=\"color: rgb(8, 8, 9);\">Unexpectedly, Luke became very busy running their business and prioritizing it over Zara. He became obsessed with their business and even forgot about his wife. He made his wife as his second priority while Zara prioritized him the most. Their marriage became complicated, and their business became a reason for arguments. Will their sweet love be restored, or fate will change it?</span></p><p><span style=\"color: rgb(8, 8, 9);\">________________</span></p>', 'published', 0, '2026-04-19 13:30:28', '2026-04-19 13:30:28'),
(41, 6, 2, 'chapter', 'test 3', 'fall-in-love-with-the-handsome-ghost-season-2-ch-2', '<p><span style=\"color: rgb(8, 8, 9);\">his story focuses on what happens to the Paragators team after Theo passes away. A few years have passed, and the Paragators team has officially disbanded. Zara disregards her extraordinary ability for the sake of everyone. They try to forget their horrible memories and replace them with new ones. Zara and Luke are happily living and running their business together; they didn’t plan to have children yet because they prioritize their business and cannot spend much time together. Everything changes when they decide to stop vlogging and investigating paranormal activities due to Theo’s death, which is considered an accident.</span></p>', 'published', 0, '2026-04-19 13:40:37', '2026-04-19 13:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `chapter_bookmarks`
--

CREATE TABLE `chapter_bookmarks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `chapter_id` int(11) DEFAULT NULL,
  `episode_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapter_bookmarks`
--

INSERT INTO `chapter_bookmarks` (`id`, `user_id`, `story_id`, `chapter_id`, `episode_id`, `created_at`) VALUES
(1, 6, 1, 1, 3, '2026-04-21 00:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `chapter_comments`
--

CREATE TABLE `chapter_comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `chapter_id` int(11) DEFAULT NULL,
  `episode_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapter_comments`
--

INSERT INTO `chapter_comments` (`id`, `user_id`, `story_id`, `chapter_id`, `episode_id`, `content`, `created_at`) VALUES
(1, 6, 1, 1, 3, 'Very nice episode', '2026-04-21 00:32:49'),
(2, 6, 1, 1, 3, 'I learned a lot!', '2026-04-21 00:34:16'),
(3, 6, 1, 7, NULL, 'I love it', '2026-04-21 00:57:26');

-- --------------------------------------------------------

--
-- Table structure for table `chapter_likes`
--

CREATE TABLE `chapter_likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `chapter_id` int(11) DEFAULT NULL,
  `episode_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapter_likes`
--

INSERT INTO `chapter_likes` (`id`, `user_id`, `story_id`, `chapter_id`, `episode_id`, `created_at`) VALUES
(1, 6, 1, 1, 3, '2026-04-21 00:27:26'),
(2, 6, 1, 7, NULL, '2026-04-21 00:40:04');

-- --------------------------------------------------------

--
-- Table structure for table `episodes`
--

CREATE TABLE `episodes` (
  `id` int(11) NOT NULL,
  `chapter_id` int(11) NOT NULL,
  `episode_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'published',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `episodes`
--

INSERT INTO `episodes` (`id`, `chapter_id`, `episode_number`, `title`, `slug`, `content`, `status`, `views`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Back to Where It Hurts', 'echoes-of-yesterday-ch-1-ep-1', '\r\n**POV: Mia**\r\n\r\nThe bus came to a slow stop, its tires screeching softly against the pavement.\r\n\r\nFor a moment, I didn’t move.\r\n\r\nI just sat there, staring out the window like if I stayed still long enough, time would rewind and I wouldn’t have to step off.\r\n\r\nBut it didn’t.\r\n\r\nIt never does.\r\n\r\n“I’m really here…” I whispered under my breath.\r\n\r\nAfter all these years… I came back.\r\n\r\n“Miss, last stop na po,” the conductor called out.\r\n\r\nI blinked and nodded. “Yeah… thank you.”\r\n\r\nI stood up, my legs slightly stiff, and slung my bag over my shoulder. Each step toward the door felt heavier than the last.\r\n\r\nAnd then—\r\n\r\nI stepped down.\r\n\r\nThe moment my feet touched the ground, something hit me all at once.\r\n\r\nMemories.\r\n\r\nFeelings.\r\n\r\nRegret.\r\n\r\nI sucked in a breath.\r\n\r\nThe air felt the same, but also not. Warmer. Familiar. Suffocating.\r\n\r\nI looked around.\r\n\r\nThe terminal hadn’t changed. Same old sari-sari store at the corner. Same rusty signboard. Same broken bench we used to sit on when—\r\n\r\nI stopped that thought immediately.\r\n\r\n*Don’t go there.*\r\n\r\nBut it was too late.\r\n\r\nBecause everything here… leads back to him.\r\n\r\nLucas.\r\n\r\nEven his name felt dangerous in my mind, like something I wasn’t supposed to touch anymore.\r\n\r\n“I didn’t come back for you,” I whispered, almost like a reminder.\r\n\r\nBut deep inside, I knew—\r\n\r\nThat wasn’t entirely true.\r\n\r\nI tightened my grip on my bag and started walking away from the terminal, as if distance would help me breathe easier.\r\n\r\nIt didn’t.\r\n\r\nEvery step felt like walking through pieces of my past.\r\n\r\nThe street where we used to walk side by side after school.\r\nThe corner where he once waited for me in the rain.\r\nThe lamp post where he confessed—\r\n\r\n“Stop it,” I muttered softly, shaking my head.\r\n\r\nI flagged down a tricycle.\r\n\r\n“San Isidro Street,” I said as I climbed in.\r\n\r\n“Okay, miss,” the driver replied.\r\n\r\nThe engine started, and we moved.\r\n\r\nI told myself not to look.\r\n\r\nBut I did anyway.\r\n\r\nThe church came into view first.\r\n\r\nMy chest tightened instantly.\r\n\r\nThat’s where I first saw him.\r\n\r\nI could still remember it so clearly—him standing near the entrance, arguing with his friend, his voice loud enough to catch my attention. I remembered thinking how annoying he was.\r\n\r\nAnd somehow… I ended up loving him.\r\n\r\nI looked away quickly.\r\n\r\nThen came the park.\r\n\r\nI swallowed hard.\r\n\r\nThat place held too many memories.\r\n\r\nLaughing until our stomachs hurt.\r\nSharing secrets we promised to keep forever.\r\nDreaming about a future we thought we’d have together.\r\n\r\n“Kuya… can you go faster?” I asked quietly.\r\n\r\n“May hinahabol po ba kayo?” he joked.\r\n\r\nI forced a small smile. “Something like that.”\r\n\r\nOr maybe… I was running away.\r\n\r\nAgain.\r\n\r\nThen—\r\n\r\nWe passed the café.\r\n\r\nMy breath caught in my throat.\r\n\r\nMy eyes locked onto it without permission.\r\n\r\nThat café.\r\n\r\nThat exact spot by the window.\r\n\r\nThat’s where it happened.\r\n\r\nThe last time I saw him.\r\n\r\nThe last time I heard his voice filled with pain instead of warmth.\r\n\r\n“Why are you leaving, Mia?”\r\n\r\nHis voice echoed in my head so clearly it felt like he was right beside me.\r\n\r\nI remembered how I couldn’t even look at him properly.\r\n\r\n“I have to,” I said back then.\r\n\r\n“Do you even love me?” he asked.\r\n\r\nThat question—\r\n\r\nIt broke me.\r\n\r\nBecause the answer was yes.\r\n\r\nIt was always yes.\r\n\r\nBut I still left.\r\n\r\n“I’m sorry,” I whispered back then.\r\n\r\nAnd I walked away.\r\n\r\nI blinked rapidly, pulling myself back to the present.\r\n\r\n“Kuya… bilisan niyo pa po,” I said, my voice barely steady.\r\n\r\nWe sped up.\r\n\r\nI leaned back and closed my eyes, gripping the edge of my seat.\r\n\r\nI thought leaving this town would fix everything.\r\n\r\nI thought distance would erase the pain.\r\n\r\nI thought time would make me forget him.\r\n\r\nBut I was wrong.\r\n\r\nBecause no matter how far I went…\r\n\r\nI never really left.\r\n\r\nNot completely.\r\n\r\n“Miss, nandito na po tayo,” the driver said.\r\n\r\nI opened my eyes.\r\n\r\nWe were in front of my old house.\r\n\r\nEverything felt… smaller.\r\n\r\nQuieter.\r\n\r\nLike it had been waiting.\r\n\r\nI stepped down slowly, handing him the fare. “Thank you.”\r\n\r\n“Welcome po,” he smiled before driving off.\r\n\r\nAnd then it was just me.\r\n\r\nStanding in front of the place I once called home.\r\n\r\nI stared at the gate, my chest tightening again.\r\n\r\nSo many memories lived here too.\r\n\r\nBut this time—\r\n\r\nI didn’t run.\r\n\r\nNot anymore.\r\n\r\nBecause deep down, I knew the truth.\r\n\r\nI didn’t just come back for a fresh start.\r\n\r\nI came back to face everything I left behind.\r\n\r\nEvery mistake.\r\n\r\nEvery memory.\r\n\r\nEvery feeling I tried to bury.\r\n\r\nAnd maybe…\r\n\r\nJust maybe—\r\n\r\nI came back for him.\r\n\r\nLucas.\r\n\r\n---\r\n\r\n**To be continued…**\r\n', 'published', 8, '2026-04-18 05:11:44', '2026-04-21 00:57:43'),
(2, 1, 2, 'Familiar Streets, Unfamiliar Heart', 'echoes-of-yesterday-ch-2-ep-1', '\r\n**POV: Mia**\r\n\r\nMorning came faster than I expected.\r\n\r\nI barely slept.\r\n\r\nMaybe it was the unfamiliar silence of the house… or maybe it was everything I was trying so hard not to think about.\r\n\r\nI stared at the ceiling for a few seconds before finally sitting up. The room looked exactly how I remembered it—same pale walls, same wooden cabinet, same window where sunlight used to wake me up every morning.\r\n\r\nNothing changed.\r\n\r\nExcept me.\r\n\r\nI ran a hand through my hair and let out a quiet breath. “Okay… just breathe,” I muttered.\r\n\r\nI didn’t come back here to hide.\r\n\r\nAt least… that’s what I told myself.\r\n\r\nAfter a quick shower and a simple breakfast, I stepped outside. The air was cooler this morning, carrying that same familiar scent of trees and distant coffee.\r\n\r\nFor a moment, I just stood there.\r\n\r\nThen I started walking.\r\n\r\nNo destination. No plan.\r\n\r\nJust… walking.\r\n\r\nThe streets felt smaller than I remembered. Or maybe I just grew used to bigger ones.\r\n\r\nI passed by neighbors who looked vaguely familiar—some glanced at me, some smiled politely, but no one really stopped me.\r\n\r\nGood.\r\n\r\nI wasn’t ready for conversations yet.\r\n\r\nMy feet carried me somewhere without thinking.\r\n\r\nAnd before I knew it—\r\n\r\nI was standing in front of the old bookstore.\r\n\r\nI froze.\r\n\r\nA small, almost disbelieving laugh escaped my lips.\r\n\r\n“It’s still here…”\r\n\r\nThe paint was slightly faded, the sign a little worn out… but it was still the same place.\r\n\r\nThe same place where—\r\n\r\nI pushed the door open.\r\n\r\nThe small bell chimed softly, just like it used to.\r\n\r\nAnd suddenly, I was hit with it.\r\n\r\nThat feeling.\r\n\r\nWarm. Quiet. Safe.\r\n\r\n“Welcome—” the voice behind the counter paused. “Oh… Mia?”\r\n\r\nI looked up.\r\n\r\n“Mrs. Alvarez…” I smiled faintly.\r\n\r\nShe looked older, of course—but her eyes were still kind.\r\n\r\n“You’re back?” she asked gently.\r\n\r\n“Yeah… just arrived yesterday.”\r\n\r\n“Well, it’s been a long time,” she said, walking closer. “You look… different.”\r\n\r\n“I get that a lot,” I replied, half-joking.\r\n\r\nShe chuckled softly. “Some things don’t change, though.”\r\n\r\nI nodded, glancing around.\r\n\r\nThe same shelves. The same arrangement. Even the same corner where I used to sit and read for hours.\r\n\r\nAnd—\r\n\r\nMy chest tightened.\r\n\r\nThat same table.\r\n\r\nWhere Lucas used to sit across from me, pretending to read while actually just staring.\r\n\r\n“You’re not even reading,” I used to tease him.\r\n\r\n“I am,” he’d reply casually.\r\n\r\n“Then what’s the book about?”\r\n\r\n“…Love?” he’d guess.\r\n\r\nI let out a small breath, pulling myself back to the present.\r\n\r\n“You okay?” Mrs. Alvarez asked.\r\n\r\n“Yeah… just remembering things.”\r\n\r\nShe smiled knowingly. “This place does that.”\r\n\r\nI stayed for a few more minutes, pretending to browse, but my mind wasn’t really there.\r\n\r\nToo many memories.\r\n\r\nToo many *us*.\r\n\r\n“I should go,” I said softly.\r\n\r\n“Come visit again,” she replied.\r\n\r\n“I will.”\r\n\r\nI stepped out, the bell chiming behind me.\r\n\r\nAnd just like that—\r\n\r\nThe warmth faded.\r\n\r\nI continued walking.\r\n\r\nNext stop—\r\n\r\nThe park.\r\n\r\nOf course.\r\n\r\nI don’t even know why I went there.\r\n\r\nMaybe I wanted to prove something to myself.\r\n\r\nOr maybe I just wanted to feel it again.\r\n\r\nThe place looked almost untouched. The same benches. The same trees. Even the same old swing set.\r\n\r\nI walked toward the bench.\r\n\r\n*Our bench.*\r\n\r\nI hesitated.\r\n\r\nThen slowly, I sat down.\r\n\r\nSilence.\r\n\r\nFor a moment, it felt peaceful.\r\n\r\nUntil it wasn’t.\r\n\r\nBecause memories don’t stay quiet.\r\n\r\nThey creep in.\r\n\r\n“You always overthink things,” Lucas once told me here.\r\n\r\n“And you don’t think enough,” I shot back.\r\n\r\nHe laughed. “That’s why we balance each other.”\r\n\r\nBalance.\r\n\r\nI swallowed hard.\r\n\r\nWas that what we had?\r\n\r\nOr was it just something we believed in because it felt right at the time?\r\n\r\nI looked down at my hands.\r\n\r\nThey felt empty.\r\n\r\nStrange.\r\n\r\nI used to sit here beside him, close enough to feel his warmth, close enough to think it would last forever.\r\n\r\nNow—\r\n\r\nThere was nothing.\r\n\r\nSame place.\r\n\r\nDifferent feeling.\r\n\r\n“Familiar streets…” I whispered softly.\r\n\r\n“But an unfamiliar heart.”\r\n\r\nI wasn’t the same girl anymore.\r\n\r\nAnd maybe…\r\n\r\nThat’s why everything felt different.\r\n\r\nI stood up quickly, like staying longer would only make it harder to breathe.\r\n\r\nI needed a distraction.\r\n\r\nSo I walked again.\r\n\r\nPast the small bakery.\r\nPast the old school gate.\r\nPast every place that once meant something.\r\n\r\nEach one the same.\r\n\r\nEach one different.\r\n\r\nUntil I stopped.\r\n\r\nRight in the middle of the street.\r\n\r\nBecause something felt off.\r\n\r\nOr maybe…\r\n\r\nSomething felt too real.\r\n\r\nI turned my head slowly—\r\n\r\nAnd my eyes landed on a figure standing across the road.\r\n\r\nTall.\r\n\r\nFamiliar.\r\n\r\nMy heart skipped.\r\n\r\nNo.\r\n\r\nIt couldn’t be—\r\n\r\nI blinked.\r\n\r\nAnd when I looked again—\r\n\r\nHe was gone.\r\n\r\nI exhaled sharply, pressing a hand against my chest.\r\n\r\n“Get it together, Mia,” I whispered.\r\n\r\nMaybe it was just my mind playing tricks on me.\r\n\r\nMaybe I was just overwhelmed.\r\n\r\nYeah.\r\n\r\nThat had to be it.\r\n\r\nI shook my head and forced my feet to move again.\r\n\r\nBut this time…\r\n\r\nI couldn’t ignore the feeling anymore.\r\n\r\nThat I wasn’t just walking through memories.\r\n\r\nI was walking closer to something I wasn’t ready for.\r\n\r\nBecause sooner or later—\r\n\r\nI know I’ll see him again.\r\n\r\nAnd next time…\r\n\r\nHe won’t disappear.\r\n\r\n---\r\n\r\n**To be continued…**\r\n', 'published', 4, '2026-04-18 05:20:11', '2026-04-21 00:20:06'),
(3, 1, 3, 'The Unexpected Encounter', 'echoes-of-yesterday-ch-1-ep-3', '<p><br></p><p>The café bell chimed softly as I stepped inside.</p><p>And for a second—</p><p>I wished I hadn’t.</p><p>Same warm lights. Same smell of roasted coffee. Same quiet hum of conversations that used to feel comforting.</p><p>Now it just felt like a trap.</p><p>I told myself it was simple. Just coffee. In and out. No thinking. No memories. No him.</p><p>But my body already knew better.</p><p>My eyes avoided the far corner.</p><p>That corner.</p><p>The one we used to sit in.</p><p>The one where everything started to matter… and ended all at once.</p><p>“Table for one?” the staff asked politely.</p><p>I nodded. “Yes, please.”</p><p>I walked toward a seat near the window, my steps slow, careful—like the floor might collapse if I moved wrong.</p><p>I sat down.</p><p>Took a breath.</p><p>In.</p><p>Out.</p><p><em>You’re fine.</em></p><p><em>He’s not here.</em></p><p>That lie lasted exactly three seconds.</p><p>“Excuse me—”</p><p>I froze.</p><p>Because I knew that voice.</p><p>Not in a vague way.</p><p>Not in a maybe-I-imagined-it way.</p><p>In a way that hits your chest before your brain can even react.</p><p>Slowly, I turned.</p><p>And there he was.</p><p>Lucas.</p><p>Standing just a few steps away like time hadn’t passed at all.</p><p>Like I hadn’t shattered everything between us.</p><p>Like I hadn’t left.</p><p>My throat went dry.</p><p>“...Mia?” he said.</p><p>My name on his lips felt illegal.</p><p>“Hi,” I managed.</p><p>That was it.</p><p>Just that.</p><p>One syllable that carried five years of silence.</p><p><br></p><p>He didn’t move closer.</p><p>Neither did I.</p><p>It was like we were both afraid that if we did, something would break again.</p><p>“What are you doing here?” he asked.</p><p>Simple question.</p><p>Impossible answer.</p><p>“I just got back,” I said.</p><p>And suddenly, I hated how small my voice sounded.</p><p>He nodded once.</p><p>Like he already knew that was coming.</p><p>Of course he did.</p><p>Because Lucas always noticed things I thought I could hide.</p><p>Even back then.</p><p>Even now.</p><p><br></p><p><strong>Lucas POV</strong></p><p>I didn’t plan to look up.</p><p>I didn’t plan to notice her walk in.</p><p>I was just here for coffee. Same routine. Same seat. Same nothing.</p><p>Or at least… that’s what I told myself.</p><p>Then the bell rang.</p><p>And everything stopped.</p><p>It’s funny how the brain remembers things the heart never forgot.</p><p>The way she walks.</p><p>The way she pauses like she’s thinking too much.</p><p>The way she breathes before she speaks.</p><p>It was her.</p><p>Mia.</p><p>I should’ve left.</p><p>But I didn’t.</p><p>Instead, I stood up.</p><p>And walked toward her.</p><p>Like an idiot who still hasn’t learned.</p><p>“Hi,” she said.</p><p>Like we were strangers.</p><p>Like we didn’t once know each other better than anyone else in the world.</p><p>“What are you doing here?” I asked.</p><p>My voice came out calmer than I felt.</p><p>She hesitated.</p><p>“I just got back.”</p><p>Of course she did.</p><p>Of course she comes back like this—quiet, sudden, like she never tore something open and left it bleeding behind her.</p><p>I nodded.</p><p>Because what else do you say to someone who left and still managed to come back looking exactly the same?</p><p>And completely different at the same time.</p><p><br></p><p><strong>Mia POV</strong></p><p>“I didn’t expect to see you here,” he said.</p><p>Neither did I.</p><p>But I didn’t say that.</p><p>“I usually come here,” he added.</p><p>That line hit harder than I expected.</p><p>Of course he does.</p><p>Because this place doesn’t just serve coffee.</p><p>It serves memories.</p><p>“Lucas…” I started.</p><p>And immediately regretted it.</p><p>Because his name still feels like something I’m not allowed to say out loud.</p><p>“You don’t have to,” he cut in softly.</p><p>I blinked.</p><p>“You don’t owe me anything,” he added.</p><p>That sentence.</p><p>It should’ve made things easier.</p><p>It didn’t.</p><p>It made my chest tighter.</p><p>Because that’s not what I wanted.</p><p>Not a clean ending.</p><p>Not forgiveness wrapped in distance.</p><p>Just… something real.</p><p>“I should go,” he said suddenly.</p><p>And just like that—</p><p>The moment started disappearing again.</p><p>Like it always does.</p><p>“Wait—”</p><p>It slipped out before I could stop it.</p><p>One word.</p><p>Too late.</p><p>He paused.</p><p>But didn’t turn.</p><p>That hurt more than if he had.</p><p><br></p><p><strong>Lucas POV</strong></p><p>I heard her voice.</p><p>I stopped.</p><p>Not because I wanted to.</p><p>Because I had to.</p><p>But I didn’t turn around.</p><p>Because if I did…</p><p>I don’t trust what I’d do next.</p><p>Stay?</p><p>Leave again?</p><p>Break whatever thin thread is holding both of us together right now?</p><p>So I did the only thing I knew how to do.</p><p>“Take care, Mia,” I said.</p><p>Quiet.</p><p>Final.</p><p>Safe.</p><p>And I walked away.</p><p><br></p><p><strong>Mia POV</strong></p><p>The silence after he left wasn’t empty.</p><p>It was full.</p><p>Full of everything we didn’t say.</p><p>I sat there, staring at the space he used to occupy.</p><p>My hands were shaking.</p><p>Not because I was surprised.</p><p>But because some part of me—</p><p>Some stupid, stubborn part—</p><p>Thought it would feel different this time.</p><p>It didn’t.</p><p>It felt worse.</p><p>Because I saw him.</p><p>And now I know.</p><p>He’s real.</p><p>He’s here.</p><p>And I don’t know if I can keep pretending I’m over him.</p><p>I leaned back, closing my eyes.</p><p>The café was still the same.</p><p>But I wasn’t.</p><p>And neither was he.</p><p>And that’s the problem.</p><p>We didn’t end.</p><p>We just… paused.</p><p>And now that I’m back—</p><p>I think we’re starting again.</p><p>Whether we want to or not.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 16, '2026-04-18 06:33:31', '2026-04-21 00:34:26'),
(7, 2, 1, 'Ang sakit', 'romansa-at-emosyon-ch-1-ep-1', '<p>Test</p>', 'published', 0, '2026-04-18 06:40:13', '2026-04-18 06:40:13'),
(13, 3, 1, 'Words Left Unsaid', 'echoes-of-yesterday-ch-2-ep-1-1776495025', '<p><br></p><h3><strong>POV: Mia</strong></h3><p>I didn’t think I’d see him again this soon.</p><p>But life has a way of forcing things you’re not ready for.</p><p>I stood in front of the small convenience store near the main road, pretending to check my phone while my heart betrayed me with every second that passed.</p><p>And then—</p><p>I saw him.</p><p>Lucas.</p><p>Standing near the drinks aisle like he belonged there… like I didn’t just completely fall apart in front of him yesterday.</p><p>My grip on my phone tightened.</p><p><em>Breathe, Mia.</em></p><p><strong>In.</strong></p><p><strong>Out.</strong></p><p><strong>He noticed me.</strong></p><p><strong>Of course he did.</strong></p><p><strong>Lucas always notices everything.</strong></p><p><strong>A brief pause.</strong></p><p><strong>Then he slowly walked toward me.</strong></p><p><strong>Not rushing. Not avoiding.</strong></p><p><strong>Just… approaching like we were two people who didn’t share a history too heavy to carry.</strong></p><p><strong>“Hey,” he said.</strong></p><p><strong>Simple.</strong></p><p><strong>Careful.</strong></p><p><strong>“Hey,” I replied.</strong></p><p><strong>And just like that—</strong></p><p><strong>Silence swallowed us again.</strong></p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>I didn’t plan this.</p><p>I swear I didn’t.</p><p>I just needed water.</p><p>But then I saw her.</p><p>And suddenly, my simple errand turned into something else entirely.</p><p>She looked… different in daylight.</p><p>More real.</p><p>More unavoidable.</p><p>“Didn’t expect to see you here,” I said.</p><p>That was probably the safest thing I could say.</p><p>She gave a small nod. “Yeah… same.”</p><p>Another pause.</p><p>This is the part I hate.</p><p>The silence that used to feel easy between us now feels like it’s screaming.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>Why is this so hard?</p><p>We used to talk for hours.</p><p>Now I can barely form a sentence.</p><p>“You’ve been… around?” I asked, instantly regretting how stupid that sounded.</p><p>Lucas almost smiled. Almost.</p><p>“Yeah. Work stuff.”</p><p>Right. Of course.</p><p>Of all the things to say, we chose <em>work stuff.</em></p><p><strong>“Right,” I nodded.</strong></p><p><strong>Silence again.</strong></p><p><strong>I hate it.</strong></p><p><strong>Not because it’s empty.</strong></p><p><strong>But because it’s full.</strong></p><p><strong>Full of everything we’re not saying.</strong></p><p><strong>Full of everything we’re pretending didn’t happen.</strong></p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>She’s fidgeting.</p><p>She always did that when she was nervous.</p><p>Back then, I used to grab her hand just to stop it.</p><p>Now I don’t.</p><p>I shouldn’t.</p><p>“You didn’t stay long yesterday,” she suddenly said.</p><p>Ah.</p><p>There it is.</p><p>The topic we’re both avoiding.</p><p>“I had to go,” I replied.</p><p>Simple.</p><p>Controlled.</p><p>Safe.</p><p>But she looked away like that answer wasn’t enough.</p><p>Because it wasn’t.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>Of course he had to go.</p><p>That’s what people say when they don’t want to stay.</p><p>“I wasn’t trying to—” I started.</p><p>Then stopped.</p><p>Because what was I even trying to say?</p><p>Sorry?</p><p>For leaving?</p><p>For coming back?</p><p>For still feeling like this?</p><p>Lucas studied me for a moment.</p><p>Like he was waiting for something.</p><p>A confession.</p><p>A breakdown.</p><p>Anything real.</p><p>But I couldn’t give him that.</p><p>Not yet.</p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>She’s holding back.</p><p>I can see it.</p><p>She always did this too—stop right before the truth comes out.</p><p>“I’m not mad,” I said quietly.</p><p>That made her look up.</p><p>And I meant it.</p><p>Because I stopped being mad a long time ago.</p><p>But that doesn’t mean it doesn’t hurt.</p><p>“I just…” I paused.</p><p>Words stuck.</p><p>That’s the problem with old flames.</p><p>You think you’ve burned them out.</p><p>Until you realize the ashes still remember the fire.</p><p>“I just didn’t expect this,” I finished.</p><p>Honest.</p><p>Maybe too honest.</p><p><br></p><h3><strong>POV: Mia</strong></h3><p>Neither did I.</p><p>I looked at him properly this time.</p><p>Really looked.</p><p>He wasn’t the boy I left behind.</p><p>And I wasn’t the girl who left.</p><p>We’re both… changed.</p><p>But somehow still tied to something unfinished.</p><p>“I didn’t plan to come back like this,” I admitted softly.</p><p>Lucas nodded once.</p><p>“I figured.”</p><p>Another pause.</p><p>But this one felt different.</p><p>Less sharp.</p><p>More… tired.</p><p>Like we’re both exhausted from pretending we’re okay.</p><p><br></p><h3><strong>POV: Lucas</strong></h3><p>I want to ask her why she left.</p><p>I always did.</p><p>But now that she’s here…</p><p>I don’t know if I want the answer anymore.</p><p>Because answers mean closure.</p><p>And I’m not sure I want that.</p><p>Not from her.</p><p>Not yet.</p><p>“So,” I said instead, “how’s life been?”</p><p>Small talk.</p><p>Safe distance.</p><p>Her lips parted slightly, like she wanted to say something real.</p><p>But she didn’t.</p><p>“Okay,” she said.</p><p>Just that.</p><p><em>Okay.</em></p><p><strong>That word says everything and nothing at the same time.</strong></p><p><br></p><h3><strong>POV: Mia</strong></h3><p>I almost told him the truth.</p><p>That life wasn’t okay.</p><p>That leaving didn’t fix anything.</p><p>That I still think about him in places I don’t expect.</p><p>But I didn’t.</p><p>Because I saw it in his eyes too.</p><p>He’s holding something back.</p><p>Something heavy.</p><p>Something I might not be ready to hear.</p><p>“I should go,” I said instead.</p><p>Again.</p><p>Always this.</p><p>Always running.</p><p>Lucas didn’t stop me.</p><p>But his voice followed me anyway.</p><p>“Mia…”</p><p>I froze.</p><p>Just for a second.</p><p>Not turning.</p><p>Not breathing.</p><p>Waiting.</p><p>But he didn’t continue.</p><p>And maybe that was the worst part.</p><p>Because the words left unsaid…</p><p>still stayed.</p><p><br></p><p><strong>To be continued…</strong></p>', 'published', 1, '2026-04-18 06:50:25', '2026-04-18 14:00:23'),
(14, 4, 1, 'The lovers', 'echoes-of-yesterday-ch-3-ep-1', '<p>The lovers</p>', 'published', 0, '2026-04-19 12:29:31', '2026-04-19 12:29:31');

-- --------------------------------------------------------

--
-- Table structure for table `follows`
--

CREATE TABLE `follows` (
  `id` int(11) NOT NULL,
  `follower_id` int(11) NOT NULL,
  `following_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `message_body` text NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_edited` tinyint(1) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `original_body` text DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `recipient_id`, `message_body`, `attachments`, `is_read`, `created_at`, `is_edited`, `updated_at`, `original_body`, `is_deleted`, `deleted_at`) VALUES
(1, 6, 3, 'Hi dude', NULL, 0, '2026-04-21 02:28:55', 0, '2026-04-21 02:28:55', NULL, 0, NULL),
(2, 6, 3, 'Waas', NULL, 0, '2026-04-21 02:29:03', 0, '2026-04-21 02:29:03', NULL, 0, NULL),
(3, 6, 3, 'I love your story', NULL, 0, '2026-04-21 02:34:55', 0, '2026-04-21 02:34:55', NULL, 0, NULL),
(4, 6, 5, 'hi gelen', NULL, 1, '2026-04-21 02:35:16', 0, '2026-04-21 02:35:16', NULL, 0, NULL),
(5, 6, 5, 'love it', NULL, 1, '2026-04-21 02:38:11', 0, '2026-04-21 02:38:11', NULL, 0, NULL),
(6, 5, 6, 'yes', NULL, 1, '2026-04-21 02:38:59', 0, '2026-04-21 02:38:59', NULL, 0, NULL),
(7, 7, 6, 'hello', NULL, 1, '2026-04-21 02:44:03', 0, '2026-04-21 02:44:03', NULL, 0, NULL),
(8, 6, 7, 'Hi mark', NULL, 1, '2026-04-21 02:44:26', 0, '2026-04-21 02:44:26', NULL, 0, NULL),
(9, 7, 6, 'ffd', NULL, 1, '2026-04-21 02:44:38', 0, '2026-04-21 02:44:38', NULL, 0, NULL),
(10, 6, 7, 'hi', NULL, 1, '2026-04-21 02:44:52', 0, '2026-04-21 02:44:52', NULL, 0, NULL),
(11, 7, 6, 'fdfdfdf', NULL, 1, '2026-04-21 02:46:37', 0, '2026-04-21 02:46:37', NULL, 0, NULL),
(12, 6, 7, 'dadadadada', NULL, 1, '2026-04-21 02:47:01', 0, '2026-04-21 02:47:01', NULL, 0, NULL),
(13, 6, 7, 'Test', NULL, 1, '2026-04-21 02:47:22', 0, '2026-04-21 02:47:22', NULL, 0, NULL),
(14, 6, 7, 'cute', NULL, 1, '2026-04-21 02:47:46', 0, '2026-04-21 02:47:46', NULL, 0, NULL),
(15, 6, 7, 'hahahahaha', NULL, 1, '2026-04-21 02:48:34', 0, '2026-04-21 02:48:34', NULL, 0, NULL),
(16, 6, 7, 'hahahahahahahhahaahhahahahahahahahahahahahahhahahahahahahahahahha', NULL, 1, '2026-04-21 02:49:02', 0, '2026-04-21 02:49:02', NULL, 0, NULL),
(17, 6, 7, 'jsjsjsjsjsjsjsjs', NULL, 1, '2026-04-21 02:49:30', 0, '2026-04-21 02:49:30', NULL, 0, NULL),
(18, 6, 7, 'hi', NULL, 0, '2026-04-21 03:34:43', 0, '2026-04-21 03:34:43', NULL, 0, NULL),
(19, 6, 2, 'Hello', NULL, 0, '2026-04-21 03:36:55', 0, '2026-04-21 03:36:55', NULL, 0, NULL),
(20, 6, 3, '', '[{\"url\":\"uploads\\/chat_attachments\\/1776743334_69e6f3a6b3704_1729577881729.jpg\",\"title\":\"1729577881729.jpg\",\"type\":\"image\"},{\"url\":\"uploads\\/chat_attachments\\/1776743334_69e6f3a6b4309_BNSC_02.12.25_AIMON-2561__1_.png\",\"title\":\"BNSC_02.12.25 AIMON-2561 (1).png\",\"type\":\"image\"},{\"url\":\"uploads\\/chat_attachments\\/1776743334_69e6f3a6b4459_1x1-Photoroom.png\",\"title\":\"1x1-Photoroom.png\",\"type\":\"image\"}]', 0, '2026-04-21 03:48:54', 0, '2026-04-21 03:48:54', NULL, 0, NULL),
(21, 6, 3, 'Test 101', '[{\"url\":\"uploads\\/chat_attachments\\/1776743349_69e6f3b56fa7f_1729577881729.jpg\",\"title\":\"1729577881729.jpg\",\"type\":\"image\"},{\"url\":\"uploads\\/chat_attachments\\/1776743349_69e6f3b56fbb6_BNSC_02.12.25_AIMON-2561__1_.png\",\"title\":\"BNSC_02.12.25 AIMON-2561 (1).png\",\"type\":\"image\"}]', 0, '2026-04-21 03:49:09', 0, '2026-04-21 03:49:09', NULL, 0, NULL),
(22, 6, 3, '', '[{\"url\":\"uploads\\/chat_attachments\\/1776743372_69e6f3ccb34fe_SULATAN__DIANA_ILIZABETH_-_CV.docx\",\"title\":\"SULATAN, DIANA ILIZABETH - CV.docx\",\"type\":\"file\"}]', 0, '2026-04-21 03:49:32', 0, '2026-04-21 03:49:32', NULL, 0, NULL),
(23, 6, 3, 'Episode 1', '[{\"url\":\"uploads\\/chat_attachments\\/1776743429_69e6f4055f64b_DSA_Ep_1_by__AudioVerseNetwork__Telegram_.m4a\",\"title\":\"DSA Ep 1 by @AudioVerseNetwork (Telegram).m4a\",\"type\":\"audio\"}]', 0, '2026-04-21 03:50:29', 0, '2026-04-21 03:50:29', NULL, 0, NULL),
(24, 6, 3, 'Episode 2', '[{\"url\":\"uploads\\/chat_attachments\\/1776743690_69e6f50ae5c57_DSA_Ep_2_by__AudioVerseNetwork__Telegram_.m4a\",\"title\":\"DSA Ep 2 by @AudioVerseNetwork (Telegram).m4a\",\"type\":\"audio\"}]', 0, '2026-04-21 03:54:50', 0, '2026-04-21 03:54:50', NULL, 0, NULL),
(25, 6, 3, 'Cute', '[{\"url\":\"uploads\\/chat_attachments\\/1776743783_69e6f56771874_1000085742.mp4\",\"title\":\"1000085742.mp4\",\"type\":\"video\"}]', 0, '2026-04-21 03:56:23', 0, '2026-04-21 03:56:23', NULL, 0, NULL),
(26, 6, 3, '', '[{\"url\":\"uploads\\/chat_attachments\\/1776746733_69e700ed31b27_DSA_Ep_3_by__AudioVerseNetwork__Telegram_.m4a\",\"title\":\"DSA Ep 3 by @AudioVerseNetwork (Telegram).m4a\",\"type\":\"audio\"}]', 0, '2026-04-21 04:45:33', 0, '2026-04-21 04:45:33', NULL, 0, NULL),
(27, 6, 3, '', NULL, 0, '2026-04-21 04:50:46', 0, '2026-04-21 05:43:30', NULL, 1, '2026-04-21 05:43:30'),
(28, 6, 3, '', NULL, 0, '2026-04-21 04:51:41', 0, '2026-04-21 05:43:25', NULL, 1, '2026-04-21 05:43:25'),
(29, 6, 3, '', NULL, 0, '2026-04-21 04:53:33', 0, '2026-04-21 05:43:22', NULL, 1, '2026-04-21 05:43:22'),
(30, 6, 3, '❤️🦋', NULL, 0, '2026-04-21 04:54:43', 0, '2026-04-21 05:22:11', NULL, 1, '2026-04-21 05:22:11'),
(31, 6, 3, '', NULL, 0, '2026-04-21 04:58:27', 0, '2026-04-21 05:43:16', NULL, 1, '2026-04-21 05:43:16'),
(32, 6, 3, '', NULL, 0, '2026-04-21 05:04:22', 0, '2026-04-21 05:42:16', NULL, 1, '2026-04-21 05:42:16'),
(33, 6, 3, '', '[{\"url\":\"uploads\\/chat_attachments\\/1776747899_69e7057b41c07_cv-_muring.docx\",\"title\":\"cv- muring.docx\",\"type\":\"file\",\"duration\":\"\"}]', 0, '2026-04-21 05:04:59', 0, '2026-04-21 05:22:04', NULL, 1, '2026-04-21 05:22:04'),
(34, 6, 3, '', NULL, 0, '2026-04-21 05:05:45', 0, '2026-04-21 05:42:13', NULL, 1, '2026-04-21 05:42:13'),
(35, 6, 3, 'hijhjh', NULL, 0, '2026-04-21 05:06:36', 1, '2026-04-21 05:21:56', NULL, 1, '2026-04-21 05:21:56'),
(36, 6, 3, '', NULL, 0, '2026-04-21 05:10:08', 0, '2026-04-21 05:42:08', NULL, 1, '2026-04-21 05:42:08'),
(37, 6, 3, '', '[{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e25a0_1000085680.jpg\",\"title\":\"1000085680.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e2865_1000085679.jpg\",\"title\":\"1000085679.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e2a9d_1000085678.jpg\",\"title\":\"1000085678.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e2f5c_1000085677.jpg\",\"title\":\"1000085677.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e326f_1000085676.jpg\",\"title\":\"1000085676.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e35a9_1000085674.jpg\",\"title\":\"1000085674.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e3ba6_1000085675.jpg\",\"title\":\"1000085675.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e3d96_1000085673.jpg\",\"title\":\"1000085673.jpg\",\"type\":\"image\",\"duration\":\"\"},{\"url\":\"uploads\\/chat_attachments\\/1776748227_69e706c3e3fc6_1000085672.jpg\",\"title\":\"1000085672.jpg\",\"type\":\"image\",\"duration\":\"\"}]', 0, '2026-04-21 05:10:27', 0, '2026-04-21 05:21:49', NULL, 1, '2026-04-21 05:21:49'),
(38, 6, 3, 'Hi', NULL, 0, '2026-04-21 05:22:24', 0, '2026-04-21 05:22:31', NULL, 1, '2026-04-21 05:22:31'),
(39, 6, 3, 'Hi', NULL, 0, '2026-04-21 05:22:40', 0, '2026-04-21 05:22:44', NULL, 1, '2026-04-21 05:22:44'),
(40, 6, 3, '', NULL, 0, '2026-04-21 05:28:10', 0, '2026-04-21 05:30:00', NULL, 1, '2026-04-21 05:30:00'),
(41, 6, 3, '', NULL, 0, '2026-04-21 05:33:08', 1, '2026-04-21 05:35:02', NULL, 1, '2026-04-21 05:35:02'),
(42, 5, 6, 'Hi paxley', NULL, 0, '2026-04-21 05:36:51', 0, '2026-04-21 05:36:51', NULL, 0, NULL),
(43, 6, 3, '', NULL, 0, '2026-04-21 05:38:24', 0, '2026-04-21 05:40:07', NULL, 1, '2026-04-21 05:40:07'),
(44, 6, 3, 'hello', NULL, 0, '2026-04-21 05:41:20', 0, '2026-04-21 05:41:20', NULL, 0, NULL),
(45, 6, 3, '', NULL, 0, '2026-04-21 05:43:05', 0, '2026-04-21 05:43:08', NULL, 1, '2026-04-21 05:43:08'),
(46, 5, 6, 'gsgsgfss', NULL, 0, '2026-04-21 05:48:10', 0, '2026-04-21 05:48:10', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `message_reactions`
--

CREATE TABLE `message_reactions` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `emoji` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_reactions`
--

INSERT INTO `message_reactions` (`id`, `message_id`, `user_id`, `emoji`, `created_at`) VALUES
(14, 44, 6, '💜', '2026-04-21 05:41:32');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `perm_key` varchar(50) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT 'General'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `perm_key`, `display_name`, `category`) VALUES
(1, 'user_view', 'View User Records', 'User Management'),
(2, 'user_create', 'Register New Users', 'User Management'),
(3, 'user_edit', 'Modify User Profiles', 'User Management'),
(4, 'user_delete', 'Remove User Accounts', 'User Management'),
(5, 'story_view', 'View All Stories', 'Content'),
(6, 'story_moderate', 'Approve/Reject Stories', 'Content'),
(7, 'story_delete', 'Delete Narratives', 'Content'),
(9, 'analytics_view', 'Access Growth Data', 'System'),
(10, 'logs_view', 'Inspect Security Logs', 'System'),
(11, 'role_manage', 'Configure ACL Roles', 'System'),
(12, 'view_dashboard', 'View Dashboard', 'Dashboard'),
(13, 'user_print', 'Print Users', 'User Management'),
(14, 'logs_delete', 'Delete Security Logs', 'System'),
(15, 'logs_print', 'Print Security Logs', 'System'),
(16, 'stories_view', 'View My Stories', 'Content'),
(17, 'story_create', 'Create Story', 'Content'),
(18, 'draft_view', 'View Drafts', 'Content'),
(20, 'role_perm_view', 'View Roles and Permissions', 'Roles and Permissions'),
(21, 'role_edit', 'Edit Role', 'Roles and Permissions'),
(22, 'role_delete', 'Delete Role', 'Roles and Permissions'),
(23, 'permissions_manage', 'Manage Permissions', 'Roles and Permissions'),
(24, 'role_add', 'Add Role', 'Roles and Permissions'),
(25, 'permissions_add', 'Add Permissions', 'Roles and Permissions'),
(26, 'permissions_edit', 'Edit Permissions', 'Roles and Permissions'),
(27, 'permissions_delete', 'Delete Permissions', 'Roles and Permissions'),
(28, 'permissions_print', 'Print Permissions', 'Roles and Permissions'),
(29, 'user_reset_pass', 'Reset Password', 'User Management'),
(49, 'tag_view', 'View Tags/Genre', 'Taxonomy'),
(50, 'tag_edit', 'Edit Tag/Genre', 'Taxonomy'),
(51, 'tag_delete', 'Delete Tag/Genre', 'Taxonomy'),
(52, 'tag_print', 'Print Tag/Genre', 'Taxonomy'),
(53, 'tag_add', 'Add Tag/Genre', 'Taxonomy'),
(54, 'type_view', 'View Content Type', 'Taxonomy'),
(55, 'type_add', 'Add Content Type', 'Taxonomy'),
(56, 'type_edit', 'Edit Content Type', 'Taxonomy'),
(57, 'type_delete', 'Delete Content Type', 'Taxonomy'),
(58, 'type__print', 'Print Content Type', 'Taxonomy'),
(59, 'chapters_view', 'View Chapters', 'Chapter Management'),
(60, 'chapter_add', 'Add Chapter', 'Chapter Management'),
(61, 'chapters_edit', 'Edit Chapter', 'Chapter Management'),
(62, 'chapters_delete', 'Delete Chapter', 'Chapter Management'),
(63, 'chapters_print', 'Print Chapters', 'Chapter Management'),
(64, 'story_export', 'Export Story', 'Content'),
(65, 'episode_view', 'View Episode', 'Episodes Management'),
(66, 'episode_add', 'Add Episode', 'Episodes Management'),
(67, 'episode_edit', 'Edit Episode', 'Episodes Management'),
(68, 'episode_delete', 'Delete Episode', 'Episodes Management'),
(69, 'episode_manage', 'Manage Episode', 'Episodes Management'),
(70, 'episode_print', 'Print Episode', 'Episodes Management'),
(71, 'chapter_create', 'Create Chapter', 'Chapter Management');

-- --------------------------------------------------------

--
-- Table structure for table `reading_history`
--

CREATE TABLE `reading_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `chapter_id` int(11) DEFAULT NULL,
  `episode_id` int(11) DEFAULT NULL,
  `time_spent_seconds` int(11) NOT NULL DEFAULT 0,
  `last_read_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reading_history`
--

INSERT INTO `reading_history` (`id`, `user_id`, `story_id`, `chapter_id`, `episode_id`, `time_spent_seconds`, `last_read_at`) VALUES
(1, 6, 1, 7, NULL, 0, '2026-04-21 00:15:30'),
(2, 6, 1, 7, NULL, 0, '2026-04-21 00:15:46'),
(3, 6, 1, 7, NULL, 0, '2026-04-21 00:19:14'),
(4, 6, 1, 7, NULL, 1, '2026-04-21 00:19:16'),
(5, 6, 1, 1, 1, 20, '2026-04-21 00:57:46'),
(10, 6, 1, 1, 2, 13, '2026-04-21 00:20:47'),
(15, 6, 1, 1, 3, 196, '2026-04-21 00:34:41'),
(51, 6, 1, 7, NULL, 0, '2026-04-21 00:40:00'),
(52, 6, 1, 7, NULL, 7, '2026-04-21 00:40:08'),
(53, 6, 1, 7, NULL, 0, '2026-04-21 00:57:16'),
(54, 6, 1, 7, NULL, 20, '2026-04-21 00:57:36'),
(55, 6, 1, 7, NULL, 1, '2026-04-21 00:57:38'),
(56, 6, 1, 7, NULL, 0, '2026-04-21 00:57:38'),
(57, 6, 1, 7, NULL, 4, '2026-04-21 00:57:43'),
(60, 6, 5, 35, NULL, 0, '2026-04-21 01:14:18'),
(61, 6, 5, 35, NULL, 20, '2026-04-21 01:14:38'),
(62, 6, 5, 35, NULL, 4, '2026-04-21 01:14:42'),
(63, 6, 5, 36, NULL, 0, '2026-04-21 01:14:42'),
(64, 6, 5, 36, NULL, 20, '2026-04-21 01:15:02'),
(65, 6, 5, 36, NULL, 20, '2026-04-21 01:15:22'),
(66, 6, 5, 36, NULL, 16, '2026-04-21 01:15:38'),
(67, 6, 1, 7, NULL, 0, '2026-04-21 01:22:30'),
(68, 6, 1, 7, NULL, 1, '2026-04-21 01:22:32'),
(69, 6, 1, 7, NULL, 0, '2026-04-21 06:10:55'),
(70, 6, 1, 7, NULL, 5, '2026-04-21 06:11:01'),
(71, 6, 1, 7, NULL, 4, '2026-04-21 06:15:23'),
(72, 6, 1, 7, NULL, 4, '2026-04-21 06:50:35'),
(73, 6, 1, 7, NULL, 20, '2026-04-21 07:13:11'),
(74, 6, 1, 7, NULL, 20, '2026-04-21 07:13:31'),
(75, 6, 1, 7, NULL, 20, '2026-04-21 07:13:51'),
(76, 6, 1, 7, NULL, 20, '2026-04-21 07:14:11'),
(77, 6, 1, 7, NULL, 20, '2026-04-21 07:14:31'),
(78, 6, 1, 7, NULL, 20, '2026-04-21 07:14:51'),
(79, 6, 1, 7, NULL, 20, '2026-04-21 07:15:11'),
(80, 6, 1, 7, NULL, 20, '2026-04-21 07:15:31'),
(81, 6, 1, 7, NULL, 20, '2026-04-21 07:15:51'),
(82, 6, 1, 7, NULL, 20, '2026-04-21 07:16:11'),
(83, 6, 1, 7, NULL, 20, '2026-04-21 07:16:31'),
(84, 6, 1, 7, NULL, 20, '2026-04-21 07:16:51'),
(85, 6, 1, 7, NULL, 20, '2026-04-21 07:17:11'),
(86, 6, 1, 7, NULL, 20, '2026-04-21 07:17:31'),
(87, 6, 1, 7, NULL, 20, '2026-04-21 07:17:51'),
(88, 6, 1, 7, NULL, 20, '2026-04-21 07:18:11'),
(89, 6, 1, 7, NULL, 20, '2026-04-21 07:18:31'),
(90, 6, 1, 7, NULL, 20, '2026-04-21 07:18:51'),
(91, 6, 1, 7, NULL, 20, '2026-04-21 07:19:11'),
(92, 6, 1, 7, NULL, 20, '2026-04-21 07:19:31'),
(93, 6, 1, 7, NULL, 20, '2026-04-21 07:19:51'),
(94, 6, 1, 7, NULL, 20, '2026-04-21 07:20:11'),
(95, 6, 1, 7, NULL, 20, '2026-04-21 07:20:31'),
(96, 6, 1, 7, NULL, 20, '2026-04-21 07:20:51'),
(97, 6, 1, 7, NULL, 20, '2026-04-21 07:21:11'),
(98, 6, 1, 7, NULL, 20, '2026-04-21 07:21:31'),
(99, 6, 1, 7, NULL, 20, '2026-04-21 07:21:51'),
(100, 6, 1, 7, NULL, 20, '2026-04-21 07:22:11'),
(101, 6, 1, 7, NULL, 20, '2026-04-21 07:22:31'),
(102, 6, 1, 7, NULL, 20, '2026-04-21 07:22:51'),
(103, 6, 1, 7, NULL, 7, '2026-04-21 07:23:00'),
(104, 6, 1, 7, NULL, 20, '2026-04-21 07:23:26'),
(105, 6, 1, 7, NULL, 20, '2026-04-21 07:23:46'),
(106, 6, 1, 7, NULL, 20, '2026-04-21 07:24:06'),
(107, 6, 1, 7, NULL, 20, '2026-04-21 07:24:26'),
(108, 6, 1, 7, NULL, 20, '2026-04-21 07:24:46'),
(109, 6, 1, 7, NULL, 20, '2026-04-21 07:25:06'),
(110, 6, 1, 7, NULL, 20, '2026-04-21 07:25:26'),
(111, 6, 1, 7, NULL, 20, '2026-04-21 07:25:46'),
(112, 6, 1, 7, NULL, 20, '2026-04-21 07:26:06'),
(113, 6, 1, 7, NULL, 12, '2026-04-21 07:26:18'),
(114, 6, 1, 7, NULL, 2, '2026-04-21 07:35:57'),
(115, 6, 1, 7, NULL, 0, '2026-04-21 07:35:57'),
(116, 6, 1, 7, NULL, 10, '2026-04-21 07:36:08'),
(117, 6, 5, 28, NULL, 0, '2026-04-21 07:46:35'),
(118, 6, 5, 28, NULL, 0, '2026-04-21 07:47:37'),
(119, 6, 5, 28, NULL, 20, '2026-04-21 07:47:57'),
(120, 6, 5, 28, NULL, 20, '2026-04-21 07:48:17'),
(121, 6, 5, 28, NULL, 0, '2026-04-21 07:48:35'),
(122, 6, 5, 28, NULL, 20, '2026-04-21 07:48:37'),
(123, 6, 5, 28, NULL, 17, '2026-04-21 07:48:52'),
(124, 6, 5, 29, NULL, 0, '2026-04-21 07:48:52'),
(125, 6, 5, 28, NULL, 20, '2026-04-21 07:48:57'),
(126, 6, 5, 29, NULL, 20, '2026-04-21 07:49:12'),
(127, 6, 5, 28, NULL, 20, '2026-04-21 07:49:17'),
(128, 6, 5, 29, NULL, 20, '2026-04-21 07:49:32'),
(129, 6, 5, 29, NULL, 20, '2026-04-21 07:49:52'),
(130, 6, 5, 29, NULL, 20, '2026-04-21 07:50:12'),
(131, 6, 5, 29, NULL, 20, '2026-04-21 07:50:32'),
(132, 6, 5, 29, NULL, 20, '2026-04-21 07:50:52'),
(133, 6, 5, 29, NULL, 20, '2026-04-21 07:51:12'),
(134, 6, 5, 29, NULL, 20, '2026-04-21 07:51:32'),
(135, 6, 5, 29, NULL, 20, '2026-04-21 07:51:52'),
(136, 6, 5, 29, NULL, 20, '2026-04-21 07:52:12'),
(137, 6, 5, 29, NULL, 3, '2026-04-21 07:52:48'),
(138, 6, 5, 29, NULL, 12, '2026-04-21 07:52:48'),
(139, 6, 5, 28, NULL, 20, '2026-04-21 07:53:04'),
(140, 6, 5, 28, NULL, 0, '2026-04-21 07:53:10'),
(141, 6, 5, 28, NULL, 18, '2026-04-21 07:53:23'),
(142, 6, 5, 28, NULL, 20, '2026-04-21 07:53:44'),
(143, 6, 5, 28, NULL, 20, '2026-04-21 07:54:04'),
(144, 6, 5, 28, NULL, 20, '2026-04-21 07:54:10'),
(145, 6, 5, 28, NULL, 20, '2026-04-21 07:54:30'),
(146, 6, 5, 28, NULL, 20, '2026-04-21 07:54:50'),
(147, 6, 5, 28, NULL, 20, '2026-04-21 07:55:25'),
(148, 6, 5, 28, NULL, 20, '2026-04-21 07:55:30'),
(149, 6, 5, 28, NULL, 20, '2026-04-21 07:55:50'),
(150, 6, 5, 28, NULL, 16, '2026-04-21 07:56:07'),
(151, 6, 5, 28, NULL, 0, '2026-04-21 07:56:07'),
(152, 6, 5, 28, NULL, 5, '2026-04-21 07:56:12'),
(153, 6, 5, 28, NULL, 0, '2026-04-21 07:56:17'),
(154, 6, 5, 28, NULL, 4, '2026-04-21 07:56:21'),
(155, 6, 5, 28, NULL, 0, '2026-04-21 07:57:13'),
(156, 6, 5, 28, NULL, 20, '2026-04-21 07:57:34'),
(157, 6, 5, 28, NULL, 20, '2026-04-21 07:57:54'),
(158, 6, 5, 28, NULL, 20, '2026-04-21 07:58:14'),
(159, 6, 5, 28, NULL, 20, '2026-04-21 07:58:34'),
(160, 6, 5, 28, NULL, 20, '2026-04-21 07:58:54'),
(161, 6, 5, 28, NULL, 8, '2026-04-21 07:59:02'),
(162, 6, 5, 28, NULL, 3, '2026-04-21 08:08:27'),
(163, 6, 5, 28, NULL, 0, '2026-04-21 08:08:27'),
(164, 6, 5, 28, NULL, 8, '2026-04-21 08:08:35'),
(165, 6, 5, 28, NULL, 0, '2026-04-21 08:09:05'),
(166, 6, 5, 28, NULL, 20, '2026-04-21 08:09:25'),
(167, 6, 5, 28, NULL, 20, '2026-04-21 08:09:45'),
(168, 6, 5, 28, NULL, 20, '2026-04-21 08:10:05'),
(169, 6, 5, 28, NULL, 20, '2026-04-21 08:10:25'),
(170, 6, 5, 28, NULL, 20, '2026-04-21 08:10:45'),
(171, 6, 5, 28, NULL, 20, '2026-04-21 08:11:05'),
(172, 6, 5, 28, NULL, 4, '2026-04-21 08:11:10');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `reporter_id` int(11) NOT NULL,
  `target_type` enum('story','user','comment') NOT NULL,
  `target_id` int(11) NOT NULL,
  `reason` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','under_review','resolved','dismissed') DEFAULT 'pending',
  `moderator_id` int(11) DEFAULT NULL,
  `moderator_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `reporter_id`, `target_type`, `target_id`, `reason`, `details`, `status`, `moderator_id`, `moderator_note`, `created_at`, `updated_at`) VALUES
(1, 1, 'story', 1, 'Inappropriate Content', 'This story contains prohibited themes.', 'pending', NULL, NULL, '2026-04-17 11:19:41', '2026-04-17 11:19:41'),
(2, 1, 'user', 2, 'Spam', 'This user is posting repetitive comments.', 'under_review', NULL, NULL, '2026-04-17 11:19:41', '2026-04-17 11:19:41');

-- --------------------------------------------------------

--
-- Table structure for table `reward_logs`
--

CREATE TABLE `reward_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `amount` int(11) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reward_logs`
--

INSERT INTO `reward_logs` (`id`, `user_id`, `type`, `amount`, `description`, `created_at`) VALUES
(1, 6, 'reward', 1, 'Chrono-Reading Boost (5m session bonus)', '2026-04-21 07:52:12'),
(2, 6, 'reward', 1, 'Chrono-Reading Boost (5m session bonus)', '2026-04-21 07:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `created_at`) VALUES
(1, 'reader', 'Standard user who can read, bookmark and like stories.', '2026-04-17 09:17:00'),
(2, 'creator', 'Author who can publish stories and manage their portfolio.', '2026-04-17 09:17:00'),
(3, 'moderator', 'Admin who can review flagged content and manage tags.', '2026-04-17 09:17:00'),
(4, 'superadmin', 'System administrator with full access to the portal.', '2026-04-17 09:17:00'),
(5, 'Ownerdadadd', 'dad', '2026-04-17 12:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(2, 5),
(2, 9),
(2, 11),
(2, 12),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 18),
(2, 49),
(2, 50),
(2, 51),
(2, 52),
(2, 53),
(2, 54),
(2, 55),
(2, 56),
(2, 57),
(2, 58),
(2, 59),
(2, 61),
(2, 62),
(2, 63),
(2, 64),
(2, 65),
(2, 66),
(2, 67),
(2, 68),
(2, 69),
(2, 70),
(2, 71),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 5),
(4, 6),
(4, 9),
(4, 10),
(4, 11),
(4, 12),
(4, 13),
(4, 14),
(4, 15),
(4, 16),
(4, 18),
(4, 20),
(4, 21),
(4, 22),
(4, 23),
(4, 24),
(4, 25),
(4, 26),
(4, 27),
(4, 28),
(4, 29),
(4, 49),
(4, 50),
(4, 51),
(4, 52),
(4, 53),
(4, 54),
(4, 55),
(4, 56),
(4, 57),
(4, 58),
(4, 59),
(4, 60),
(4, 61),
(4, 62),
(4, 63),
(4, 65),
(4, 66),
(4, 67),
(4, 68),
(4, 69),
(4, 70),
(4, 71);

-- --------------------------------------------------------

--
-- Table structure for table `stories`
--

CREATE TABLE `stories` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `language` varchar(50) NOT NULL,
  `has_chapters` tinyint(1) NOT NULL DEFAULT 1,
  `has_episodes` tinyint(1) NOT NULL DEFAULT 1,
  `slug` varchar(255) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `content_text` longtext NOT NULL,
  `reading_time_mins` int(11) DEFAULT 0,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `total_views` int(11) DEFAULT 0,
  `total_likes` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stories`
--

INSERT INTO `stories` (`id`, `author_id`, `category_id`, `title`, `language`, `has_chapters`, `has_episodes`, `slug`, `cover_image`, `content_text`, `reading_time_mins`, `status`, `total_views`, `total_likes`, `created_at`, `updated_at`) VALUES
(1, 3, 3, 'Echoes of Yesterday', 'English', 1, 1, 'echoes-of-yesterday', 'public/uploads/stories/story_1_69e2f0b74dca3.png', 'After a painful breakup, Mia returns to her quiet hometown hoping to start over. But everything changes when she unexpectedly crosses paths with Lucas—the man she once loved and left behind. As old memories resurface and unresolved feelings begin to stir, both must confront the choices that pulled them apart. Torn between the past and the possibility of a new beginning, Mia and Lucas discover that love doesn’t always fade—it waits, patiently, for the right moment to be heard again.', 5, 'published', 226, 20, '2026-04-18 02:47:19', '2026-04-21 07:36:08'),
(2, 1, 3, 'Romansa at Emosyon', 'Tagalog', 1, 1, 'romansa-at-emosyon', 'public/uploads/stories/story_2_69e3014766a80.jpg', 'Matapos ang masakit na paghihiwalay, nagpasya si Mia na bumalik sa kanyang probinsya upang muling buuin ang sarili. Ngunit hindi niya inaasahan na muli niyang makakasalubong si Lucas—ang lalaking minsan niyang minahal at iniwan. Sa bawat muling pagkikita, unti-unting bumabalik ang mga alaala, tanong, at damdaming matagal nilang itinago. Habang sinusubukan nilang harapin ang nakaraan, mapagtatanto nilang ang pag-ibig ay hindi basta nawawala—ito’y naghihintay lamang ng tamang panahon upang muling marinig. Ngunit sapat ba ang pagkakataon para itama ang dati nilang pagkakamali?', 5, 'published', 34, 5, '2026-04-18 03:57:59', '2026-04-19 12:40:36'),
(3, 3, 3, 'Midnight Between Us', 'English', 1, 0, 'midnight-between-us', 'public/uploads/stories/story_3_69e33d07b1844.png', 'When Alina returns to her hometown after years of chasing dreams in the city, she expects nothing but quiet nights and familiar faces. But everything changes when she crosses paths with Ethan—the boy she once loved and the man she never truly forgot.\r\n\r\nAs secrets unravel and past wounds reopen, both must face the truth behind their broken past. In a story where timing was always wrong, will love finally find its moment—or will midnight remain the only place where they almost existed?', 5, 'published', 45, 2, '2026-04-18 08:12:55', '2026-04-20 08:38:07'),
(4, 3, 3, 'The Last Train at Sunset', 'English', 0, 0, 'the-last-train-at-sunset', 'public/uploads/stories/story_4_69e348d9b6568.png', 'POV: Elara\r\n\r\nThe last train always arrives when you’re thinking about the past.\r\n\r\nI learned that by accident.\r\n\r\nI wasn’t supposed to be here—standing on an empty platform, suitcase beside me, watching the sky turn orange like it was bleeding goodbye.\r\n\r\nBut I came anyway.\r\n\r\nBecause leaving is easier when you don’t say goodbye properly.\r\n\r\nOr so I thought.\r\n\r\nThe wind brushed my hair as I stared down the tracks.\r\n\r\nEmpty.\r\n\r\nStill.\r\n\r\nWaiting.\r\n\r\nJust like me.\r\n\r\nI checked my ticket again.\r\n\r\nLast stop: anywhere but here.\r\n\r\nI smiled bitterly.\r\n\r\nAnywhere but here.\r\n\r\nAnd yet… here I was.\r\n\r\nPOV: Adrian\r\n\r\nI saw her before she saw me.\r\n\r\nThat’s how it always was.\r\n\r\nElara had this way of existing like she didn’t notice the world paying attention to her.\r\n\r\nEven now.\r\n\r\nEven after everything.\r\n\r\nI stopped a few meters away.\r\n\r\nWatching.\r\n\r\nWaiting.\r\n\r\nDebating.\r\n\r\nI told myself I shouldn’t go closer.\r\n\r\nBut I did anyway.\r\n\r\n“Running again?” I asked.\r\n\r\nShe froze.\r\n\r\nOf course she did.\r\n\r\nBecause she always pretends she doesn’t hear me at first.\r\n\r\nThen slowly—\r\n\r\nshe turns.\r\n\r\nPOV: Elara\r\n\r\nAdrian.\r\n\r\nOf all people.\r\n\r\nOf all moments.\r\n\r\n“Why are you here?” I asked immediately.\r\n\r\nHe shrugged.\r\n\r\n“Same reason you are, I guess.”\r\n\r\nI scoffed lightly.\r\n\r\n“No. You don’t have a ticket.”\r\n\r\nThat was supposed to end the conversation.\r\n\r\nIt didn’t.\r\n\r\nPOV: Adrian\r\n\r\nShe still looks like someone trying not to fall apart.\r\n\r\nBut now I know better.\r\n\r\nShe’s not breaking.\r\n\r\nShe’s just… leaving things behind too fast.\r\n\r\n“I saw your message,” I said quietly.\r\n\r\nHer expression shifted.\r\n\r\nThat was the real reason I came.\r\n\r\nNot the train.\r\n\r\nNot coincidence.\r\n\r\nHer.\r\n\r\nPOV: Elara\r\n\r\nI looked away.\r\n\r\nOf course he did.\r\n\r\nI shouldn’t have sent it.\r\n\r\nI’m leaving tonight.\r\n\r\nThat’s all it said.\r\n\r\nNo explanation.\r\n\r\nNo goodbye.\r\n\r\nJust escape.\r\n\r\n“I didn’t expect you to come,” I admitted.\r\n\r\nHe nodded.\r\n\r\n“Neither did I.”\r\n\r\nSilence.\r\n\r\nThe kind that doesn’t feel empty.\r\n\r\nJust heavy.\r\n\r\nPOV: Adrian\r\n\r\n“You don’t have to leave,” I said.\r\n\r\nSimple.\r\n\r\nBut not simple at all.\r\n\r\nShe laughed softly.\r\n\r\n“No one leaves because they want to,” she said.\r\n\r\n“That’s not true,” I replied.\r\n\r\nShe finally looked at me properly.\r\n\r\nAnd for a second—\r\n\r\nI saw it.\r\n\r\nFear.\r\n\r\nTiredness.\r\n\r\nHope she doesn’t want to admit exists.\r\n\r\nPOV: Elara\r\n\r\nHe doesn’t understand.\r\n\r\nOr maybe he does.\r\n\r\nThat’s the problem.\r\n\r\n“I can’t stay here and keep pretending I’m okay,” I said.\r\n\r\nAdrian stepped closer.\r\n\r\n“Then don’t pretend,” he replied.\r\n\r\nMy chest tightened.\r\n\r\nToo simple.\r\n\r\nToo dangerous.\r\n\r\nPOV: Adrian\r\n\r\nShe’s close enough now that I can see everything she’s trying not to show.\r\n\r\n“I know you’re tired,” I said.\r\n\r\n“And I know staying feels like drowning.”\r\n\r\nA pause.\r\n\r\n“But leaving doesn’t always mean breathing.”\r\n\r\nPOV: Elara\r\n\r\nThat hits too close.\r\n\r\nBecause he’s right.\r\n\r\nAnd I hate that he’s right.\r\n\r\nThe train horn echoes faintly in the distance.\r\n\r\nMy time is running out.\r\n\r\n“I don’t know what I’m doing anymore,” I admitted.\r\n\r\nMy voice cracked slightly.\r\n\r\nAnd I hated that too.\r\n\r\nPOV: Adrian\r\n\r\nThat’s the first honest thing she’s said all night.\r\n\r\nI take a breath.\r\n\r\n“Then don’t do it alone,” I said.\r\n\r\nShe looks at me.\r\n\r\nLike she’s trying to decide if I’m real or just another reason to stay stuck.\r\n\r\nPOV: Elara\r\n\r\nThe train is closer now.\r\n\r\nI can hear it.\r\n\r\nFeel it.\r\n\r\nTime feels unfair when it moves like this.\r\n\r\n“I’m scared,” I whispered.\r\n\r\nAdrian didn’t hesitate.\r\n\r\n“Good,” he said.\r\n\r\nThat surprised me.\r\n\r\nPOV: Adrian\r\n\r\n“Being scared means you still care about what happens next,” I added.\r\n\r\nShe looks away.\r\n\r\nBut she doesn’t leave.\r\n\r\nNot yet.\r\n\r\nThat matters.\r\n\r\nPOV: Elara\r\n\r\nThe train arrives.\r\n\r\nLights glowing.\r\n\r\nWind stronger now.\r\n\r\nEverything is deciding for me.\r\n\r\nI grip my suitcase tighter.\r\n\r\n“I don’t know if I should stay or go,” I said.\r\n\r\nMy voice barely above the noise.\r\n\r\nAdrian steps closer.\r\n\r\n“Then don’t choose right now,” he said.\r\n\r\nPOV: Adrian\r\n\r\n“Just don’t leave like you’re trying to disappear,” I added.\r\n\r\nThat makes her stop.\r\n\r\nReally stop.\r\n\r\nBecause that’s exactly what she was doing.\r\n\r\nPOV: Elara\r\n\r\nThe doors open.\r\n\r\nI don’t move.\r\n\r\nMy heart is louder than the train.\r\n\r\nAnd for the first time…\r\n\r\nI don’t feel like I’m running.\r\n\r\nI feel like I’m deciding.\r\n\r\nSlowly.\r\n\r\nScarily.\r\n\r\nHonestly.\r\n\r\nPOV: Adrian\r\n\r\nI don’t touch her.\r\n\r\nI don’t stop her.\r\n\r\nI just stay.\r\n\r\nBecause sometimes presence is the only thing you can offer someone standing between leaving and staying.\r\n\r\nPOV: Elara\r\n\r\nThe train waits.\r\n\r\nSo do I.\r\n\r\nThen—\r\n\r\nI step back.\r\n\r\nNot forward.\r\n\r\nBack.\r\n\r\nAway from the doors.\r\n\r\nAway from the escape I thought I needed.\r\n\r\nAdrian exhales softly.\r\n\r\nLike he’s been holding his breath longer than I have.\r\n\r\nPOV: Adrian\r\n\r\n“You’re staying?” I ask quietly.\r\n\r\nShe nods.\r\n\r\nOnce.\r\n\r\nStill unsure.\r\n\r\nBut present.\r\n\r\nAnd that’s enough.\r\n\r\nPOV: Elara\r\n\r\n“I think…” I say slowly.\r\n\r\n“I don’t want to disappear anymore.”\r\n\r\nAdrian doesn’t smile.\r\n\r\nNot yet.\r\n\r\nHe just nods.\r\n\r\nLike he understands that this isn’t the ending.\r\n\r\nIt’s the beginning of something quieter.\r\n\r\nSomething real.\r\n\r\nThe train leaves without me.\r\n\r\nAnd for the first time…\r\n\r\nI don’t feel like I lost something.\r\n\r\nI feel like I chose something.\r\n\r\nFinal Reflection\r\n\r\nSome people don’t come into your life to change your direction.\r\n\r\nThey come to remind you that you’re allowed to stop running.\r\n\r\nEven if it’s only for a moment.\r\n\r\nEven if it’s only for yourself.\r\n\r\nEnd of Story.', 3, 'published', 9, 2, '2026-04-18 09:03:21', '2026-04-19 12:40:47'),
(5, 2, 3, '𝗙all in Love with a Handsome Ghost - Season 1', 'Bisaya', 1, 0, '𝗙all-in-love-with-a-handsome-ghost', 'public/uploads/stories/story_5_69e4cd204e85f.jpg', 'This story is all about the girl who accidentally fall in love with a handsome ghost he met in paranormal investigation. Naay magbarkada nga paranormal investigators, magtagad ra sila’g client/s nga mutawag sailaha para epa investigate ang lugar nga paminaw nila naay paranormal activities nga nahitabo then the clients will pay them if ma solve na ang case ug mao sab kini ang econtent nila sa ilang vlog. Muadto sila’g mga creepy places para tabangan ang mga kalag nga mabuhat ilang unfinished business para makasaka sa langit, sila ang famous paranormal investigators ug vloggers known as “The paragators”.', 5, 'published', 19, 0, '2026-04-19 12:40:00', '2026-04-21 08:11:10'),
(6, 2, 3, 'Fall in Love with the Handsome Ghost - Season 2', 'Bisaya', 1, 0, 'fall-in-love-with-the-handsome-ghost-season-2', 'public/uploads/stories/story_6_69e4d88d03755.jpg', '—SYNOPSIS—\r\n\r\nThis story focuses on what happens to the Paragators team after Theo passes away. A few years have passed, and the Paragators team has officially disbanded. Zara disregards her extraordinary ability for the sake of everyone. They try to forget their horrible memories and replace them with new ones. Zara and Luke are happily living and running their business together; they didn’t plan to have children yet because they prioritize their business and cannot spend much time together. Everything changes when they decide to stop vlogging and investigating paranormal activities due to Theo’s death, which is considered an accident.\r\n\r\nIt’s hard for them to forget everything since they have many memories together. Many challenges and trials have passed that tried to break their friendship, but they still overcome them. They didn’t expect this to happen to their team. Instead of continuing their investigating journey, they chose to stop and forget everything. Theo became Zara’s inspiration, and she kept reminding herself that she did nothing wrong. She believes that everything that happened has a reason, and she believes in God’s plan.\r\n\r\nUnexpectedly, Luke became very busy running their business and prioritizing it over Zara. He became obsessed with their business and even forgot about his wife. He made his wife as his second priority while Zara prioritized him the most. Their marriage became complicated, and their business became a reason for arguments. Will their sweet love be restored, or fate will change it?\r\n________________', 5, 'published', 2, 0, '2026-04-19 13:28:45', '2026-04-20 05:18:04');

-- --------------------------------------------------------

--
-- Table structure for table `story_gallery`
--

CREATE TABLE `story_gallery` (
  `id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_cover` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `story_gallery`
--

INSERT INTO `story_gallery` (`id`, `story_id`, `image_path`, `is_cover`, `created_at`) VALUES
(2, 1, 'public/uploads/stories/story_1_69e2f0b74dca3.png', 0, '2026-04-18 02:47:19'),
(3, 1, 'public/uploads/stories/story_1_69e2f0b74f022.jpg', 0, '2026-04-18 02:47:19'),
(4, 1, 'public/uploads/stories/story_1_69e2f0b7507cd.png', 0, '2026-04-18 02:47:19'),
(5, 1, 'public/uploads/stories/story_1_69e2f0b7519d5.gif', 0, '2026-04-18 02:47:19'),
(6, 1, 'public/uploads/stories/story_1_69e2f0b752c29.gif', 0, '2026-04-18 02:47:19'),
(7, 1, 'public/uploads/stories/story_1_69e2f0b7582be.gif', 0, '2026-04-18 02:47:19'),
(8, 1, 'public/uploads/stories/story_1_69e2f0b75db98.png', 0, '2026-04-18 02:47:19'),
(9, 1, 'public/uploads/stories/story_1_69e2f0b75ef20.jpg', 0, '2026-04-18 02:47:19'),
(10, 1, 'public/uploads/stories/story_1_69e2f0b760234.jpg', 0, '2026-04-18 02:47:19'),
(12, 2, 'public/uploads/stories/story_2_69e3014766a80.jpg', 1, '2026-04-18 03:57:59'),
(13, 2, 'public/uploads/stories/story_2_69e301476840e.jpg', 0, '2026-04-18 03:57:59'),
(14, 2, 'public/uploads/stories/story_2_69e3014769522.jpg', 0, '2026-04-18 03:57:59'),
(15, 3, 'public/uploads/stories/story_3_69e33d07b1844.png', 1, '2026-04-18 08:12:55'),
(16, 4, 'public/uploads/stories/story_4_69e348d9b6568.png', 1, '2026-04-18 09:03:21'),
(17, 5, 'public/uploads/stories/story_5_69e4cd204e85f.jpg', 1, '2026-04-19 12:40:00'),
(18, 6, 'public/uploads/stories/story_6_69e4d88d03755.jpg', 1, '2026-04-19 13:28:45');

-- --------------------------------------------------------

--
-- Table structure for table `story_likes`
--

CREATE TABLE `story_likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `story_tags`
--

CREATE TABLE `story_tags` (
  `id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `story_tags`
--

INSERT INTO `story_tags` (`id`, `story_id`, `tag_id`, `created_at`) VALUES
(1, 1, 3, '2026-04-18 02:47:19'),
(2, 2, 3, '2026-04-18 03:57:59'),
(3, 3, 13, '2026-04-18 08:12:55'),
(4, 3, 3, '2026-04-18 08:12:55'),
(5, 4, 13, '2026-04-18 09:03:21'),
(6, 4, 8, '2026-04-18 09:03:21'),
(7, 4, 3, '2026-04-18 09:03:21'),
(8, 5, 6, '2026-04-19 12:40:00'),
(9, 5, 8, '2026-04-19 12:40:00'),
(10, 5, 14, '2026-04-19 12:40:00'),
(11, 6, 6, '2026-04-19 13:28:45'),
(12, 6, 8, '2026-04-19 13:28:45');

-- --------------------------------------------------------

--
-- Table structure for table `suggestions`
--

CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('Feature','Bug','Vibe','Other') NOT NULL DEFAULT 'Feature',
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','reviewed','implemented','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suggestions`
--

INSERT INTO `suggestions` (`id`, `user_id`, `type`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 6, 'Feature', 'cutest', 'dasdadad', 'pending', '2026-04-21 02:09:42');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Mystery', 'mystery', '2026-04-17 11:15:21'),
(2, 'Cyberpunk', 'cyberpunk', '2026-04-17 11:15:21'),
(3, 'Romance', 'romance', '2026-04-17 11:15:21'),
(4, 'Poetry', 'poetry', '2026-04-17 11:15:21'),
(5, 'Sci-Fi', 'sci-fi', '2026-04-17 11:15:21'),
(6, 'Horror', 'horror', '2026-04-17 14:37:52'),
(8, 'Love Story', 'love-story', '2026-04-17 14:38:22'),
(13, 'Drama', 'drama', '2026-04-17 14:41:35'),
(14, 'Thrill', 'thrill', '2026-04-19 12:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `typing_activities`
--

CREATE TABLE `typing_activities` (
  `user_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `typing_activities`
--

INSERT INTO `typing_activities` (`user_id`, `recipient_id`, `last_activity`) VALUES
(6, 5, '2026-04-21 02:38:09'),
(7, 6, '2026-04-21 02:46:36'),
(6, 7, '2026-04-21 03:34:42'),
(6, 2, '2026-04-21 03:36:54'),
(6, 3, '2026-04-21 05:41:21'),
(5, 6, '2026-04-21 05:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `fname` varchar(100) DEFAULT NULL,
  `mname` varchar(100) DEFAULT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `ext_name` varchar(20) DEFAULT NULL,
  `rewards_balance` int(11) DEFAULT 20,
  `login_streak` int(11) DEFAULT 0,
  `last_reward_date` date DEFAULT NULL,
  `unrewarded_seconds` int(11) DEFAULT 0,
  `birthday` date DEFAULT NULL,
  `gender` enum('Male','Female','Other','Prefer not to say') DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `unique_code` varchar(50) DEFAULT NULL,
  `referral_code` varchar(50) DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `preferences` longtext DEFAULT NULL,
  `status` enum('active','suspended','banned') DEFAULT 'active',
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `lockout_until` timestamp NULL DEFAULT NULL,
  `lockout_count` int(11) NOT NULL DEFAULT 0,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `is_active`, `is_deleted`, `fname`, `mname`, `lname`, `ext_name`, `rewards_balance`, `login_streak`, `last_reward_date`, `unrewarded_seconds`, `birthday`, `gender`, `username`, `email`, `password_hash`, `unique_code`, `referral_code`, `avatar_url`, `bio`, `preferences`, `status`, `failed_attempts`, `lockout_until`, `lockout_count`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 0, 'System', NULL, 'Admin', NULL, 20, 0, NULL, 0, NULL, NULL, 'superadmin', 'admin@sieloves.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SA-000001', NULL, NULL, NULL, NULL, 'active', 0, NULL, 0, '2026-04-21 06:10:07', '2026-04-17 09:18:51', '2026-04-21 06:10:07'),
(2, 2, 1, 0, 'sie', 'Carla', 'Loves', '', 20, 0, NULL, 0, NULL, NULL, 'sieloves', 'sieloves@gmail.com', '$2y$10$vECBjPZCpwvuLjXwAwpsAu/zzT5C/juCQ6vJjuLDVFI03UpBG93WK', 'U-745B862B', 'REF-42E3F6', NULL, NULL, NULL, 'active', 0, NULL, 0, '2026-04-19 12:36:40', '2026-04-17 11:34:12', '2026-04-19 12:36:40'),
(3, 2, 1, 0, 'author', 'Carla', '1', '', 20, 0, NULL, 0, NULL, NULL, 'author1', 'author@gmail.com', '$2y$10$MhIWKtOhBzP0I1H/M9bSIu5l6eBkWlC8QOLolEqJ62bIJvadj7e0.', 'U-145C4D86', 'REF-685974', NULL, NULL, NULL, 'active', 0, NULL, 0, '2026-04-18 01:49:11', '2026-04-17 11:37:50', '2026-04-18 01:49:11'),
(4, 2, 1, 0, 'Alvin', 'Roa', 'Real', '', 20, 0, NULL, 0, NULL, NULL, 'Alvin', 'alvin1001golosino@gmail.com', '$2y$10$jV/XYbwlWYjV7NVLIgBmb.04Kua.cP5KxOAtP3sd9.3dnIbPMF.pi', 'U-81699F3C', 'REF-80C172', NULL, NULL, NULL, 'active', 0, NULL, 0, NULL, '2026-04-17 13:31:25', '2026-04-17 13:53:35'),
(5, 1, 1, 0, 'Angelen', 'M', 'Hausa', '', 20, 0, NULL, 0, NULL, NULL, 'Angelen', 'maricon@gmail.com', '$2y$10$hyg7SFHyKjfGNXU7FnL6Ae7RXj3lv4r/PurO6MtxfbZUwdCBY.SM6', 'U-70C2650D', NULL, 'public/assets/avatars/avatar_5_1776675771.jpg', 'hi', '{\"interests\":[\"CONFESSION\",\"STORIES\"],\"notifications\":{\"new_chapters\":true,\"new_followers\":true,\"comment_replies\":true,\"trending_stories\":true},\"phone\":\"09090909097\"}', 'active', 0, NULL, 0, NULL, '2026-04-20 08:55:12', '2026-04-21 02:37:23'),
(6, 1, 1, 0, 'Gusion', 'May', 'Paxley', '', 32, 1, '2026-04-21', 198, '2003-09-18', 'Male', 'Gusion', 'marsicon@gmail.com', '$2y$10$hyg7SFHyKjfGNXU7FnL6Ae7RXj3lv4r/PurO6MtxfbZUwdCBY.SM6', 'U-E1A7E037', 'REF-ADB0FD', 'public/assets/avatars/avatar_6_1776759336.jpg', 'hi guys', '{\"interests\":[\"Romance\",\"Thriller\",\"Horror\",\"Sci-Fi\",\"Fantasy\",\"Comedy\"],\"notifications\":[\"updates\",\"community\"],\"phone\":\"09090909097\"}', 'active', 0, NULL, 0, NULL, '2026-04-20 09:22:33', '2026-04-21 08:32:13'),
(7, 1, 0, 0, 'mark', 'm', 'GOLOSINO', '', 20, 0, NULL, 0, '1956-01-21', 'Female', 'mark', 'programmingcode443@gmail.com', '$2y$10$sIahM4vrN7qUxhPUCV7SwefXhDOxV4.AtaMazG3gI8WfspEUpFohO', 'U-540463FC', 'REF-40912D', NULL, 'fdfdfd', '{\"interests\":[\"CONFESSION\"],\"notifications\":{\"new_chapters\":true,\"new_followers\":true,\"comment_replies\":true,\"trending_stories\":true},\"phone\":\"09091131232\"}', 'active', 0, NULL, 0, NULL, '2026-04-21 02:41:36', '2026-04-21 03:59:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_follows`
--

CREATE TABLE `user_follows` (
  `id` int(11) NOT NULL,
  `follower_id` int(11) NOT NULL,
  `following_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_follows`
--

INSERT INTO `user_follows` (`id`, `follower_id`, `following_id`, `created_at`) VALUES
(12, 6, 3, '2026-04-21 01:16:30'),
(13, 6, 2, '2026-04-21 01:16:32'),
(14, 6, 1, '2026-04-21 01:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `user_library`
--

CREATE TABLE `user_library` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `story_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_library`
--

INSERT INTO `user_library` (`id`, `user_id`, `story_id`, `created_at`) VALUES
(4, 6, 5, '2026-04-20 09:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_login_attempts`
--

CREATE TABLE `user_login_attempts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_login_attempts`
--

INSERT INTO `user_login_attempts` (`id`, `user_id`, `ip_address`, `user_agent`, `success`, `attempted_at`) VALUES
(1, NULL, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 09:26:29'),
(2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 09:26:59'),
(3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 09:34:12'),
(4, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 09:37:58'),
(5, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 09:38:23'),
(6, NULL, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 09:38:35'),
(7, 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 09:39:03'),
(8, 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 1, '2026-04-17 09:39:19'),
(9, 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 1, '2026-04-17 09:41:21'),
(10, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '2026-04-17 10:19:28'),
(11, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 12:55:28'),
(12, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-17 12:55:39'),
(13, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 12:58:17'),
(14, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-17 12:58:22'),
(15, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:14:09'),
(16, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:14:15'),
(17, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:14:41'),
(18, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:14:54'),
(19, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:15:10'),
(20, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:15:12'),
(21, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:15:34'),
(22, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:25:51'),
(23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:28:19'),
(24, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:29:23'),
(25, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:29:27'),
(26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:30:53'),
(27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:31:48'),
(28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:34:15'),
(29, NULL, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 13:35:06'),
(30, NULL, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 13:35:45'),
(31, NULL, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 0, '2026-04-17 13:36:37'),
(32, 1, '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 1, '2026-04-17 13:37:19'),
(33, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-17 13:38:04'),
(34, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-17 13:38:10'),
(35, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-17 13:40:27'),
(36, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '2026-04-18 01:48:10'),
(37, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 01:48:56'),
(38, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 01:49:04'),
(39, 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-18 01:49:11'),
(40, 1, '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', 1, '2026-04-18 05:41:39'),
(41, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-19 11:44:04'),
(42, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-19 12:36:40'),
(43, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 0, '2026-04-21 06:09:59'),
(44, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 1, '2026-04-21 06:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_payment_methods`
--

CREATE TABLE `user_payment_methods` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `provider` varchar(50) NOT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(20) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_payment_methods`
--

INSERT INTO `user_payment_methods` (`id`, `user_id`, `provider`, `account_name`, `account_number`, `is_primary`, `created_at`) VALUES
(3, 7, 'Visa', NULL, '4242', 1, '2026-04-21 06:17:30'),
(4, 2, 'Visa', NULL, '4242', 1, '2026-04-21 06:17:30'),
(5, 3, 'Visa', NULL, '4242', 1, '2026-04-21 06:17:30'),
(6, 4, 'Visa', NULL, '4242', 1, '2026-04-21 06:17:30'),
(7, 1, 'Visa', NULL, '4242', 1, '2026-04-21 06:17:30'),
(10, 6, 'GCash', 'Alvin Golosino', '9367613275', 1, '2026-04-21 07:04:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `target_type` (`target_type`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_user_story` (`user_id`,`story_id`),
  ADD KEY `fk_bookmark_story` (`story_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_slug` (`slug`);

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_chapter_slug` (`slug`),
  ADD UNIQUE KEY `idx_story_chapter` (`story_id`,`chapter_number`);

--
-- Indexes for table `chapter_bookmarks`
--
ALTER TABLE `chapter_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_bookmark` (`user_id`,`story_id`,`chapter_id`,`episode_id`),
  ADD KEY `fk_bkm_story` (`story_id`);

--
-- Indexes for table `chapter_comments`
--
ALTER TABLE `chapter_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_chapscmnt_user` (`user_id`),
  ADD KEY `fk_chapscmnt_story` (`story_id`);

--
-- Indexes for table `chapter_likes`
--
ALTER TABLE `chapter_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_like` (`user_id`,`story_id`,`chapter_id`,`episode_id`),
  ADD KEY `fk_chapslike_story` (`story_id`);

--
-- Indexes for table `episodes`
--
ALTER TABLE `episodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `chapter_id` (`chapter_id`);

--
-- Indexes for table `follows`
--
ALTER TABLE `follows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_follower_following` (`follower_id`,`following_id`),
  ADD KEY `fk_following` (`following_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_msg_sender` (`sender_id`),
  ADD KEY `fk_msg_recipient` (`recipient_id`);

--
-- Indexes for table `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reaction` (`message_id`,`user_id`,`emoji`),
  ADD UNIQUE KEY `unique_user_reaction` (`message_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perm_key` (`perm_key`);

--
-- Indexes for table `reading_history`
--
ALTER TABLE `reading_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_segment` (`user_id`,`story_id`,`chapter_id`,`episode_id`),
  ADD KEY `fk_reading_story` (`story_id`),
  ADD KEY `fk_reading_chapter` (`chapter_id`),
  ADD KEY `fk_reading_episode` (`episode_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_report_reporter` (`reporter_id`),
  ADD KEY `fk_report_moderator` (`moderator_id`);

--
-- Indexes for table `reward_logs`
--
ALTER TABLE `reward_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_role_name` (`role_name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_perm` (`permission_id`);

--
-- Indexes for table `stories`
--
ALTER TABLE `stories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_story_slug` (`slug`),
  ADD KEY `fk_story_author` (`author_id`),
  ADD KEY `fk_story_category` (`category_id`);

--
-- Indexes for table `story_gallery`
--
ALTER TABLE `story_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `story_id` (`story_id`);

--
-- Indexes for table `story_likes`
--
ALTER TABLE `story_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_like_user_story` (`user_id`,`story_id`),
  ADD KEY `fk_like_story` (`story_id`);

--
-- Indexes for table `story_tags`
--
ALTER TABLE `story_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_story_tag` (`story_id`,`tag_id`),
  ADD KEY `fk_story_tag` (`tag_id`);

--
-- Indexes for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_suggestion_user` (`user_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_tag_slug` (`slug`);

--
-- Indexes for table `typing_activities`
--
ALTER TABLE `typing_activities`
  ADD PRIMARY KEY (`user_id`,`recipient_id`),
  ADD KEY `idx_activity_time` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_username` (`username`),
  ADD UNIQUE KEY `idx_email` (`email`),
  ADD UNIQUE KEY `idx_unique_code` (`unique_code`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- Indexes for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_follow` (`follower_id`,`following_id`),
  ADD KEY `following_id` (`following_id`);

--
-- Indexes for table `user_library`
--
ALTER TABLE `user_library`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`story_id`);

--
-- Indexes for table `user_login_attempts`
--
ALTER TABLE `user_login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_login_attempt_user` (`user_id`);

--
-- Indexes for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT for table `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `chapter_bookmarks`
--
ALTER TABLE `chapter_bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chapter_comments`
--
ALTER TABLE `chapter_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chapter_likes`
--
ALTER TABLE `chapter_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `episodes`
--
ALTER TABLE `episodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `follows`
--
ALTER TABLE `follows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `message_reactions`
--
ALTER TABLE `message_reactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `reading_history`
--
ALTER TABLE `reading_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reward_logs`
--
ALTER TABLE `reward_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stories`
--
ALTER TABLE `stories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `story_gallery`
--
ALTER TABLE `story_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `story_likes`
--
ALTER TABLE `story_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `story_tags`
--
ALTER TABLE `story_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `suggestions`
--
ALTER TABLE `suggestions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_follows`
--
ALTER TABLE `user_follows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_library`
--
ALTER TABLE `user_library`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_login_attempts`
--
ALTER TABLE `user_login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD CONSTRAINT `fk_bookmark_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bookmark_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chapters`
--
ALTER TABLE `chapters`
  ADD CONSTRAINT `fk_chapter_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chapter_bookmarks`
--
ALTER TABLE `chapter_bookmarks`
  ADD CONSTRAINT `fk_bkm_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bkm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chapter_comments`
--
ALTER TABLE `chapter_comments`
  ADD CONSTRAINT `fk_chapscmnt_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_chapscmnt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chapter_likes`
--
ALTER TABLE `chapter_likes`
  ADD CONSTRAINT `fk_chapslike_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_chapslike_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `episodes`
--
ALTER TABLE `episodes`
  ADD CONSTRAINT `episodes_ibfk_1` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `follows`
--
ALTER TABLE `follows`
  ADD CONSTRAINT `fk_follower` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_following` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_recipient` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD CONSTRAINT `message_reactions_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_reactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reading_history`
--
ALTER TABLE `reading_history`
  ADD CONSTRAINT `fk_reading_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reading_episode` FOREIGN KEY (`episode_id`) REFERENCES `episodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reading_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reading_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_report_moderator` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_report_reporter` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reward_logs`
--
ALTER TABLE `reward_logs`
  ADD CONSTRAINT `reward_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stories`
--
ALTER TABLE `stories`
  ADD CONSTRAINT `fk_story_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_story_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `story_gallery`
--
ALTER TABLE `story_gallery`
  ADD CONSTRAINT `story_gallery_ibfk_1` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `story_likes`
--
ALTER TABLE `story_likes`
  ADD CONSTRAINT `fk_like_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `story_tags`
--
ALTER TABLE `story_tags`
  ADD CONSTRAINT `fk_story_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tag_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD CONSTRAINT `fk_suggestion_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD CONSTRAINT `user_follows_ibfk_1` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_follows_ibfk_2` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_login_attempts`
--
ALTER TABLE `user_login_attempts`
  ADD CONSTRAINT `fk_login_attempt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD CONSTRAINT `user_payment_methods_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
