-- Reyal Solutions Database Backup
-- Generated: 2026-03-10 05:48:46
-- ----------------------------------------

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `affiliate_links`;
CREATE TABLE `affiliate_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `affiliate_link` text NOT NULL,
  `clicks` int(11) DEFAULT 0,
  `conversion_rate` decimal(5,2) DEFAULT 0.00,
  `commission_earned` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','expired') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_id` (`platform_id`),
  CONSTRAINT `affiliate_links_ibfk_1` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `actor_user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_actor` (`actor_user_id`),
  KEY `idx_audit_entity` (`entity_type`,`entity_id`),
  KEY `idx_audit_time` (`created_at`),
  CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_logs` VALUES ('2', '1', 'update', 'users', '25', 'Updated user: Leaving', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:44:21');
INSERT INTO `audit_logs` VALUES ('3', '1', 'update', 'users', '25', 'Updated user: Leaving', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:44:48');
INSERT INTO `audit_logs` VALUES ('4', '1', 'delete', 'users', '19', 'Deleted user ID: 19', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:45:11');
INSERT INTO `audit_logs` VALUES ('5', '1', 'update', 'users', '25', 'Updated user: Leavin (Changed: username, role)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:47:18');
INSERT INTO `audit_logs` VALUES ('6', '1', 'update', 'users', '25', 'Updated user: Leaving (Changed: username to \"Leaving\", role ID to \"6\")', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:48:42');
INSERT INTO `audit_logs` VALUES ('7', '1', 'delete', 'users', '27', 'Deleted user: Cute Cutest (@cute)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:49:07');
INSERT INTO `audit_logs` VALUES ('8', '1', 'update_password', 'users', '28', 'Changed password for user ID: 28', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 10:49:25');
INSERT INTO `audit_logs` VALUES ('10', '1', 'delete', 'audit_logs', '0', 'Bulk deleted 1 audit logs', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 11:00:11');
INSERT INTO `audit_logs` VALUES ('11', '1', 'delete', 'audit_logs', '0', 'Bulk deleted 1 audit logs', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 11:00:17');
INSERT INTO `audit_logs` VALUES ('12', '1', 'export', 'audit_logs', '0', 'Exported audit logs to CSV', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-09 11:01:50');
INSERT INTO `audit_logs` VALUES ('13', '1', 'update', 'users', '25', 'Updated user: Leaving (Changed: department ID to \"8\")', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:31:32');
INSERT INTO `audit_logs` VALUES ('14', '1', 'update_password', 'users', '25', 'Changed password for user: Alvin Golosino (@Leaving)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:33:01');
INSERT INTO `audit_logs` VALUES ('15', '1', 'update', 'users', '25', 'Updated user: Leaving (Changed: department from \"IT Tech\" to \"CJE Department\")', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:41:10');
INSERT INTO `audit_logs` VALUES ('16', '1', 'update_password', 'users', '25', 'Changed password for user: Alvin Golosino (@Leaving)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:41:20');
INSERT INTO `audit_logs` VALUES ('17', '1', 'update', 'roles', '1', 'Updated role: Administrator (Changed: description)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:44:01');
INSERT INTO `audit_logs` VALUES ('18', '1', 'create', 'roles', '15', 'Created role: dadadada', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:44:13');
INSERT INTO `audit_logs` VALUES ('19', '1', 'delete', 'roles', '15', 'Deleted role: dadadada', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:44:18');
INSERT INTO `audit_logs` VALUES ('20', '1', 'update_permissions', 'roles', '1', 'Updated permissions for role: Administrator', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:44:43');
INSERT INTO `audit_logs` VALUES ('21', '1', 'update_permissions', 'roles', '6', 'Updated permissions for role: Cashier', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:47:43');
INSERT INTO `audit_logs` VALUES ('22', '1', 'update', 'departments', '7', 'Updated department: CJE Department (Changed: employee count from \"21\" to \"20\")', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:49:59');
INSERT INTO `audit_logs` VALUES ('23', '1', 'delete', 'departments', '12', 'Deleted department: d', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:50:03');
INSERT INTO `audit_logs` VALUES ('24', '1', 'create', 'departments', '13', 'Created department: yesily', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:50:23');
INSERT INTO `audit_logs` VALUES ('25', '1', 'restore', 'departments', '12', 'Restored department: d', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 11:50:42');
INSERT INTO `audit_logs` VALUES ('26', '1', 'update', 'system_settings', '0', 'Updated general settings: timezone from \'EST\' to \'PST\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:00:51');
INSERT INTO `audit_logs` VALUES ('27', '1', 'update', 'system_settings', '0', 'Updated general settings: currency from \'USD\' to \'GBP\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:02:06');
INSERT INTO `audit_logs` VALUES ('28', '1', 'update', 'system_settings', '0', 'Updated general settings: currency from \'GBP\' to \'CAD\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:02:27');
INSERT INTO `audit_logs` VALUES ('29', '1', 'update', 'system_settings', '0', 'Updated general settings: maintenance mode from \'1\' to \'0\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:02:53');
INSERT INTO `audit_logs` VALUES ('30', '1', 'update', 'system_settings', '0', 'Updated general settings: currency from \'CAD\' to \'PHP\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:07:40');
INSERT INTO `audit_logs` VALUES ('31', '1', 'update', 'system_settings', '0', 'Updated general settings: site logo updated to assets/images/logos/logo_1773116188.jpg, site favicon updated to assets/images/logos/favicon_1773116188.png', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:16:28');
INSERT INTO `audit_logs` VALUES ('32', '1', 'update', 'system_settings', '0', 'Updated general settings: site logo updated to assets/images/logos/logo_1773116301.png', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:18:21');
INSERT INTO `audit_logs` VALUES ('33', '1', 'update', 'system_settings', '0', 'Updated general settings: site logo updated to assets/images/logos/logo_1773116354.jpg', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:19:14');
INSERT INTO `audit_logs` VALUES ('34', '1', 'update', 'system_settings', '0', 'Updated company settings: company website from \'\' to \'reyalsolutions.com\', company address from \'123 Business Street, Suite 100\nNew York, NY 10001\' to \'Purok 3 Union, Ubay, Bohol\', company city from \'New York\' to \'Ubay\', company state from \'NY\' to \'Bohol\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:25:15');
INSERT INTO `audit_logs` VALUES ('35', '1', 'update', 'system_settings', '0', 'Updated general settings: site favicon updated to assets/images/logos/favicon_1773116944.jpg', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:29:04');
INSERT INTO `audit_logs` VALUES ('36', '1', 'update', 'system_settings', '0', 'Updated general settings: site favicon updated to assets/images/logos/favicon_1773116952.png', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:29:12');
INSERT INTO `audit_logs` VALUES ('37', '1', 'update', 'system_settings', '0', 'Updated email settings: smtp host from \'\' to \'smtp.gmail.com\', smtp port from \'\' to \'587\', smtp username from \'\' to \'admin\', smtp password changed, email from from \'\' to \'alvin2003golosino@gmail.com\', email from name from \'\' to \'alvin2003golosino@gmail.co', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:29:38');
INSERT INTO `audit_logs` VALUES ('38', '1', 'update', 'system_settings', '0', 'Updated security settings: password min length from \'\' to \'5\', max login attempts from \'\' to \'5\', lockout duration from \'\' to \'30\', session timeout from \'\' to \'60\', two factor auth from \'\' to \'0\', force https from \'\' to \'0\', login captcha from \'\' to \'0\', ', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:29:57');
INSERT INTO `audit_logs` VALUES ('39', '1', 'update', 'system_settings', '0', 'Updated security settings: password min length from \'5\' to \'10\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:32:15');
INSERT INTO `audit_logs` VALUES ('40', '1', 'update', 'system_settings', '0', 'Updated payment settings: default payment method from \'\' to \'gcash\', payment sandbox from \'\' to \'1\', enable stripe from \'\' to \'0\', stripe secret key changed, enable paypal from \'\' to \'0\', paypal email from \'\' to \'alvin2003golosino@gmail.com\', enable bank ', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:39:48');
INSERT INTO `audit_logs` VALUES ('41', '1', 'update', 'system_settings', '0', 'Updated notification settings: email new order disabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:40:14');
INSERT INTO `audit_logs` VALUES ('42', '1', 'update', 'system_settings', '0', 'Updated company settings: company phone from \'+1 (555) 123-4567\' to \'09367613275\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:48:09');
INSERT INTO `audit_logs` VALUES ('43', '1', 'update', 'system_settings', '0', 'Updated integration settings: enable google analytics from \'\' to \'0\', enable facebook pixel from \'\' to \'0\', enable recaptcha from \'\' to \'0\', recaptcha site key from \'\' to \'admin\', recaptcha secret key changed, enable google maps from \'\' to \'0\', enable pus', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:48:15');
INSERT INTO `audit_logs` VALUES ('44', '1', 'backup', 'system', '0', 'Manual database backup created: backup_2026-03-10_054820.sql (74.8 KB)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:48:20');

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive','pending') DEFAULT 'active',
  `is_deleted` tinyint(1) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` VALUES ('1', 'dsds', 'dsds', NULL, 'active', '1', '2026-01-07 14:50:20', '2026-01-07 14:32:59', '2026-01-07 14:50:20');
INSERT INTO `categories` VALUES ('2', 'IT 101', 'loading', NULL, 'active', '1', '2026-01-07 15:00:57', '2026-01-07 14:50:16', '2026-01-07 15:00:57');
INSERT INTO `categories` VALUES ('3', 'Wael', 'dddddd', NULL, 'active', '0', NULL, '2026-01-07 15:57:04', '2026-03-09 08:21:06');

DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(120) NOT NULL,
  `contact_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `address_line1` varchar(190) DEFAULT NULL,
  `address_line2` varchar(190) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `state` varchar(120) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(120) DEFAULT NULL,
  `status` enum('active','trial','premium','enterprise','inactive') NOT NULL DEFAULT 'active',
  `industry` varchar(120) DEFAULT NULL,
  `plan_type` varchar(80) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_clients_email` (`email`),
  KEY `idx_clients_status` (`status`),
  KEY `idx_clients_company` (`company_name`),
  KEY `idx_clients_industry` (`industry`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `commissions`;
CREATE TABLE `commissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(50) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sale_amount` decimal(10,2) NOT NULL,
  `commission_amount` decimal(10,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `status` enum('pending','approved','paid','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `date_earned` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_id` (`platform_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `commissions_ibfk_1` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`),
  CONSTRAINT `commissions_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `creators`;
CREATE TABLE `creators` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `assigned_links` int(11) DEFAULT 0,
  `total_earnings` decimal(10,2) DEFAULT 0.00,
  `payout_share` decimal(5,2) NOT NULL,
  `performance` enum('low','average','good','high','excellent') DEFAULT 'average',
  `status` enum('active','paused') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_id` (`platform_id`),
  CONSTRAINT `creators_ibfk_1` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `head_user_id` bigint(20) unsigned DEFAULT NULL,
  `employee_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  `deleted_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_departments_name` (`name`),
  KEY `idx_departments_status` (`status`),
  KEY `fk_departments_head` (`head_user_id`),
  CONSTRAINT `fk_departments_head` FOREIGN KEY (`head_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `departments` VALUES ('7', 'CJE Department', 'Criminology', '1', '20', 'active', '2026-01-03 11:51:00', '2026-03-10 11:49:59', '0', '2026-03-10 11:49:59.198709');
INSERT INTO `departments` VALUES ('8', 'IT Tech', 'IT', '1', '10', 'active', '2026-01-03 11:52:53', '2026-01-07 13:05:18', '0', '2026-01-07 13:05:18.976061');
INSERT INTO `departments` VALUES ('9', 'COT', 'COT', '1', '20', 'active', '2026-01-03 12:22:33', '2026-01-03 12:23:38', '0', '2026-01-03 12:23:38.547789');
INSERT INTO `departments` VALUES ('11', 'SPACE DEPARTMENT', 'SPACE AGENCY', '1', '25', 'active', '2026-01-05 12:07:05', '2026-01-05 12:07:35', '0', '2026-01-05 12:07:35.989674');
INSERT INTO `departments` VALUES ('12', 'd', 'd', '1', '3', 'active', '2026-01-07 10:38:40', '2026-03-10 11:50:42', '0', '2026-03-10 11:50:42.468317');
INSERT INTO `departments` VALUES ('13', 'yesily', 'dada', '25', '20', 'active', '2026-03-10 11:50:23', '2026-03-10 11:50:23', '0', '2026-03-10 11:50:23.379460');

DROP TABLE IF EXISTS `feedback_entries`;
CREATE TABLE `feedback_entries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `category` enum('suggestion','bug','data','access','other') NOT NULL DEFAULT 'suggestion',
  `module` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `contact_email` varchar(190) DEFAULT NULL,
  `priority` enum('normal','high','urgent') NOT NULL DEFAULT 'normal',
  `status` enum('new','triaged','in_progress','resolved','closed') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_feedback_user` (`user_id`),
  KEY `idx_feedback_status` (`status`),
  KEY `idx_feedback_created` (`created_at`),
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE `invoice_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) unsigned NOT NULL,
  `item_description` text NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_invoice_items_invoice` (`invoice_id`),
  CONSTRAINT `fk_invoice_items_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `invoice_statuses`;
CREATE TABLE `invoice_statuses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `color_code` varchar(7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_invoice_statuses_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `invoice_statuses` VALUES ('1', 'Draft', '#95a5a6', '0', '2026-01-02 10:42:13');
INSERT INTO `invoice_statuses` VALUES ('2', 'Sent', '#3498db', '0', '2026-01-02 10:42:13');
INSERT INTO `invoice_statuses` VALUES ('3', 'Paid', '#2ecc71', '1', '2026-01-02 10:42:13');
INSERT INTO `invoice_statuses` VALUES ('4', 'Overdue', '#e74c3c', '0', '2026-01-02 10:42:13');
INSERT INTO `invoice_statuses` VALUES ('5', 'Cancelled', '#95a5a6', '0', '2026-01-02 10:42:13');

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) NOT NULL,
  `client_id` bigint(20) unsigned NOT NULL,
  `project_id` bigint(20) unsigned DEFAULT NULL,
  `status_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(3) NOT NULL DEFAULT 'USD',
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `created_by_user_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_invoices_number` (`invoice_number`),
  KEY `idx_invoices_client` (`client_id`),
  KEY `idx_invoices_project` (`project_id`),
  KEY `idx_invoices_status` (`status_id`),
  KEY `idx_invoices_issue_date` (`issue_date`),
  KEY `idx_invoices_due_date` (`due_date`),
  KEY `idx_invoices_created_by` (`created_by_user_id`),
  CONSTRAINT `fk_invoices_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_invoices_created_by` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_invoices_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `fk_invoices_status` FOREIGN KEY (`status_id`) REFERENCES `invoice_statuses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `lead_sources`;
CREATE TABLE `lead_sources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lead_sources_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lead_sources` VALUES ('1', 'Website', 'Lead came from company website', '2026-01-02 10:42:13');
INSERT INTO `lead_sources` VALUES ('2', 'Social Media', 'Lead came from social media', '2026-01-02 10:42:13');
INSERT INTO `lead_sources` VALUES ('3', 'Email', 'Lead came from email campaign', '2026-01-02 10:42:13');
INSERT INTO `lead_sources` VALUES ('4', 'Referral', 'Lead came from referral', '2026-01-02 10:42:13');
INSERT INTO `lead_sources` VALUES ('5', 'Cold Call', 'Lead came from cold calling', '2026-01-02 10:42:13');

DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned DEFAULT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `company` varchar(120) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `address_line1` varchar(190) DEFAULT NULL,
  `address_line2` varchar(190) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `state` varchar(120) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(120) DEFAULT NULL,
  `status` enum('new','contacted','qualified','unqualified','converted','closed') NOT NULL DEFAULT 'new',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `source_id` bigint(20) unsigned DEFAULT NULL,
  `assigned_to_user_id` bigint(20) unsigned DEFAULT NULL,
  `converted_at` datetime DEFAULT NULL,
  `converted_to_client_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leads_status` (`status`),
  KEY `idx_leads_priority` (`priority`),
  KEY `idx_leads_source` (`source_id`),
  KEY `idx_leads_assigned` (`assigned_to_user_id`),
  KEY `idx_leads_company` (`company`),
  KEY `fk_leads_client` (`client_id`),
  KEY `fk_leads_converted_client` (`converted_to_client_id`),
  CONSTRAINT `fk_leads_assigned_to` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_leads_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_leads_converted_client` FOREIGN KEY (`converted_to_client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_leads_source` FOREIGN KEY (`source_id`) REFERENCES `lead_sources` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE `login_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `ip_address` varchar(64) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `succeeded` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_email` (`email`),
  KEY `idx_login_attempts_ip` (`ip_address`),
  KEY `idx_login_attempts_time` (`attempted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `login_attempts` VALUES ('1', 'admin', '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', '1', '2026-01-02 12:28:25');
INSERT INTO `login_attempts` VALUES ('2', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '0', '2026-01-02 12:28:48');
INSERT INTO `login_attempts` VALUES ('3', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '0', '2026-01-02 12:28:52');
INSERT INTO `login_attempts` VALUES ('4', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '0', '2026-01-02 12:28:54');
INSERT INTO `login_attempts` VALUES ('5', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '1', '2026-01-02 12:43:59');
INSERT INTO `login_attempts` VALUES ('6', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '1', '2026-01-03 08:48:08');
INSERT INTO `login_attempts` VALUES ('7', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '1', '2026-01-03 08:57:46');
INSERT INTO `login_attempts` VALUES ('8', 'admin', '::1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', '1', '2026-01-03 09:43:39');
INSERT INTO `login_attempts` VALUES ('9', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '0', '2026-01-03 09:46:36');
INSERT INTO `login_attempts` VALUES ('10', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '1', '2026-01-03 09:46:41');
INSERT INTO `login_attempts` VALUES ('11', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '1', '2026-01-03 12:23:08');
INSERT INTO `login_attempts` VALUES ('12', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '1', '2026-01-05 12:00:40');
INSERT INTO `login_attempts` VALUES ('13', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '1', '2026-01-06 08:05:59');
INSERT INTO `login_attempts` VALUES ('14', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '1', '2026-01-07 08:17:19');
INSERT INTO `login_attempts` VALUES ('15', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '1', '2026-01-07 09:43:02');
INSERT INTO `login_attempts` VALUES ('16', 'admin', '10.20.2.100', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', '1', '2026-01-07 16:17:35');
INSERT INTO `login_attempts` VALUES ('17', 'admin@admin.com', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1 Edg/145.0.0.0', '0', '2026-03-09 08:15:00');
INSERT INTO `login_attempts` VALUES ('18', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '1', '2026-03-09 08:15:22');
INSERT INTO `login_attempts` VALUES ('19', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '1', '2026-03-09 08:29:09');
INSERT INTO `login_attempts` VALUES ('20', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '1', '2026-03-10 11:28:39');

DROP TABLE IF EXISTS `media_files`;
CREATE TABLE `media_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `file_size` bigint(20) unsigned DEFAULT NULL,
  `file_type` enum('image','document','video','audio','other') NOT NULL DEFAULT 'other',
  `uploaded_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_media_files_type` (`file_type`),
  KEY `idx_media_files_entity` (`entity_type`,`entity_id`),
  KEY `idx_media_files_uploaded_by` (`uploaded_by_user_id`),
  CONSTRAINT `fk_media_uploaded_by` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sender_user_id` bigint(20) unsigned NOT NULL,
  `recipient_user_id` bigint(20) unsigned NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `parent_message_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_messages_sender` (`sender_user_id`),
  KEY `idx_messages_recipient` (`recipient_user_id`),
  KEY `idx_messages_read_status` (`is_read`),
  KEY `idx_messages_parent` (`parent_message_id`),
  CONSTRAINT `fk_messages_parent` FOREIGN KEY (`parent_message_id`) REFERENCES `messages` (`id`),
  CONSTRAINT `fk_messages_recipient` FOREIGN KEY (`recipient_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `action_url` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`),
  KEY `idx_notifications_read_status` (`is_read`),
  KEY `idx_notifications_type` (`type`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `pages`;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive','pending') DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_is_deleted` (`is_deleted`),
  CONSTRAINT `pages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pages` VALUES ('1', 'Products', 'List of products available for affiliate links', '1', '2026-01-07 09:59:11', '0', 'active', '2026-01-07 12:23:40', NULL);
INSERT INTO `pages` VALUES ('2', 'Dashboard', 'To display all the matrix of the system', '1', '2026-01-07 09:59:11', '0', 'active', '2026-01-07 12:22:08', NULL);
INSERT INTO `pages` VALUES ('7', 'Commissions', 'Commissions available', '1', '2026-01-07 10:21:59', '0', 'active', '2026-01-07 12:24:27', NULL);
INSERT INTO `pages` VALUES ('8', 'Affiliate Link', 'Affiliate page display', '1', '2026-01-07 10:42:01', '0', 'active', '2026-03-09 08:20:26', NULL);
INSERT INTO `pages` VALUES ('9', 'settings', 'dadada', '1', '2026-01-07 10:43:22', '0', 'active', '2026-01-07 11:00:07', NULL);
INSERT INTO `pages` VALUES ('10', 'Platforms', 'To display all the platforms available', '1', '2026-01-07 10:47:31', '0', 'active', '2026-01-07 12:22:38', NULL);
INSERT INTO `pages` VALUES ('11', 'Creators', 'Display all the creators', '1', '2026-01-07 11:00:36', '0', 'active', '2026-01-07 12:24:08', NULL);
INSERT INTO `pages` VALUES ('14', 'Payouts', 'For payouts', '1', '2026-01-07 12:37:10', '0', 'active', '2026-01-07 12:46:57', NULL);
INSERT INTO `pages` VALUES ('15', 'Reports &amp; Analytics', 'Reports and Analytics', '1', '2026-01-07 12:47:18', '1', 'active', '2026-01-07 12:53:23', '2026-01-07 12:53:23');

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_password_resets_user` (`user_id`),
  KEY `idx_password_resets_expires` (`expires_at`),
  CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','check','credit_card','bank_transfer','paypal','other') NOT NULL,
  `payment_date` date NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by_user_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_payments_invoice` (`invoice_id`),
  KEY `idx_payments_date` (`payment_date`),
  KEY `idx_payments_method` (`payment_method`),
  KEY `fk_payments_recorded_by` (`recorded_by_user_id`),
  CONSTRAINT `fk_payments_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  CONSTRAINT `fk_payments_recorded_by` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `payouts`;
CREATE TABLE `payouts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `payout_batch_id` varchar(50) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `period_covered` varchar(100) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('bank','paypal','check') NOT NULL,
  `status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `payout_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_id` (`platform_id`),
  CONSTRAINT `payouts_ibfk_1` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(80) NOT NULL,
  `action` varchar(80) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_slug` (`slug`),
  KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` VALUES ('1', 'projects', 'view', 'projects.view', 'View projects', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('2', 'projects', 'create', 'projects.create', 'Create projects', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('3', 'projects', 'edit', 'projects.edit', 'Edit projects', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('4', 'projects', 'delete', 'projects.delete', 'Delete projects', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('5', 'clients', 'view', 'clients.view', 'View clients', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('6', 'clients', 'create', 'clients.create', 'Create clients', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('7', 'clients', 'edit', 'clients.edit', 'Edit clients', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('8', 'clients', 'delete', 'clients.delete', 'Delete clients', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('9', 'invoices', 'view', 'invoices.view', 'View invoices', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('10', 'invoices', 'create', 'invoices.create', 'Create invoices', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('11', 'invoices', 'edit', 'invoices.edit', 'Edit invoices', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('12', 'invoices', 'delete', 'invoices.delete', 'Delete invoices', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('13', 'leads', 'view', 'leads.view', 'View leads', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('14', 'leads', 'create', 'leads.create', 'Create leads', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('15', 'leads', 'edit', 'leads.edit', 'Edit leads', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('16', 'leads', 'delete', 'leads.delete', 'Delete leads', '2026-01-02 10:42:13');
INSERT INTO `permissions` VALUES ('17', 'Products', 'view', 'products.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('18', 'Products', 'create', 'products.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('19', 'Products', 'edit', 'products.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('20', 'Products', 'delete', 'products.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('21', 'Dashboard', 'view', 'dashboard.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('22', 'Dashboard', 'create', 'dashboard.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('23', 'Dashboard', 'edit', 'dashboard.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('24', 'Dashboard', 'delete', 'dashboard.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('25', 'Commissions', 'view', 'commissions.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('26', 'Commissions', 'create', 'commissions.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('27', 'Commissions', 'edit', 'commissions.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('28', 'Commissions', 'delete', 'commissions.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('29', 'Affiliate Link', 'view', 'affiliate-link.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('30', 'Affiliate Link', 'create', 'affiliate-link.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('31', 'Affiliate Link', 'edit', 'affiliate-link.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('32', 'Affiliate Link', 'delete', 'affiliate-link.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('33', 'settings', 'view', 'settings.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('34', 'settings', 'create', 'settings.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('35', 'settings', 'edit', 'settings.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('36', 'settings', 'delete', 'settings.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('37', 'Platforms', 'view', 'platforms.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('38', 'Platforms', 'create', 'platforms.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('39', 'Platforms', 'edit', 'platforms.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('40', 'Platforms', 'delete', 'platforms.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('41', 'Creators', 'view', 'creators.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('42', 'Creators', 'create', 'creators.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('43', 'Creators', 'edit', 'creators.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('44', 'Creators', 'delete', 'creators.delete', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('45', 'Payouts', 'view', 'payouts.view', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('46', 'Payouts', 'create', 'payouts.create', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('47', 'Payouts', 'edit', 'payouts.edit', NULL, '2026-03-09 08:44:14');
INSERT INTO `permissions` VALUES ('48', 'Payouts', 'delete', 'payouts.delete', NULL, '2026-03-09 08:44:14');

DROP TABLE IF EXISTS `plan_inclusions`;
CREATE TABLE `plan_inclusions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `plan_id` int(11) NOT NULL,
  `inclusion` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(4) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plan_id` (`plan_id`),
  CONSTRAINT `plan_inclusions_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `plan_inclusions` VALUES ('1', '1', 'dir', '2026-01-06 14:31:07', '2026-01-06 14:40:25', '1', '2026-01-06 14:40:25');
INSERT INTO `plan_inclusions` VALUES ('2', '1', 'fill', '2026-01-06 14:31:07', '2026-01-06 14:40:25', '1', '2026-01-06 14:40:25');
INSERT INTO `plan_inclusions` VALUES ('3', '1', 'dir', '2026-01-06 14:40:25', '2026-01-06 14:40:25', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('4', '1', 'fill', '2026-01-06 14:40:25', '2026-01-06 14:40:25', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('5', '1', 'cute', '2026-01-06 14:40:25', '2026-01-06 14:40:25', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('6', '2', 'Unlimited pages', '2026-01-07 12:12:07', '2026-01-07 12:12:07', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('7', '2', 'Free hosting', '2026-01-07 12:12:07', '2026-01-07 12:12:07', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('8', '2', 'Free tutor', '2026-01-07 12:12:07', '2026-01-07 12:12:07', '0', NULL);
INSERT INTO `plan_inclusions` VALUES ('9', '3', 'Free hosting', '2026-01-07 13:02:44', '2026-01-07 13:04:48', '1', '2026-01-07 13:04:48');
INSERT INTO `plan_inclusions` VALUES ('10', '3', 'Free hosting', '2026-01-07 13:04:48', '2026-01-07 13:04:48', '0', NULL);

DROP TABLE IF EXISTS `platforms`;
CREATE TABLE `platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` enum('connected','manual') NOT NULL DEFAULT 'manual',
  `commission_rate` decimal(5,2) NOT NULL,
  `rules_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `platforms` VALUES ('1', 'Tiktok', 'manual', '1.00', 'tiktok.com', '2026-01-06 13:06:31', '2026-03-09 08:19:40', '0');
INSERT INTO `platforms` VALUES ('2', 'Shoppe', 'manual', '1.00', 'shoppee.ph', '2026-01-06 13:39:40', '2026-03-09 08:19:27', '0');
INSERT INTO `platforms` VALUES ('3', 'Lazada', 'manual', '1.00', 'Lazada.com', '2026-01-07 16:18:24', '2026-03-09 08:19:17', '0');
INSERT INTO `platforms` VALUES ('4', 'Amazon', 'manual', '2.00', 'Amazon.com', '2026-03-09 08:18:56', '2026-03-09 08:19:09', '0');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `total_orders` int(11) DEFAULT 0,
  `total_commission` decimal(10,2) DEFAULT 0.00,
  `performance` enum('low','average','good','high','excellent') DEFAULT 'average',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_id` (`platform_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `project_tasks`;
CREATE TABLE `project_tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) unsigned NOT NULL,
  `title` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to_user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('todo','in_progress','completed','on_hold','cancelled') NOT NULL DEFAULT 'todo',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `estimated_hours` decimal(10,2) DEFAULT NULL,
  `actual_hours` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_project_tasks_status` (`status`),
  KEY `idx_project_tasks_project` (`project_id`),
  KEY `idx_project_tasks_assigned` (`assigned_to_user_id`),
  KEY `idx_project_tasks_priority` (`priority`),
  KEY `idx_project_tasks_due_date` (`due_date`),
  CONSTRAINT `fk_tasks_assigned_to` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `client_id` bigint(20) unsigned NOT NULL,
  `service_id` bigint(20) unsigned DEFAULT NULL,
  `assigned_manager_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('active','completed','on hold','cancelled','pending') NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `estimated_hours` decimal(10,2) DEFAULT NULL,
  `actual_hours` decimal(10,2) DEFAULT NULL,
  `progress_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `budget` decimal(12,2) DEFAULT NULL,
  `actual_cost` decimal(12,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_projects_status` (`status`),
  KEY `idx_projects_client` (`client_id`),
  KEY `idx_projects_service` (`service_id`),
  KEY `idx_projects_manager` (`assigned_manager_id`),
  KEY `idx_projects_priority` (`priority`),
  CONSTRAINT `fk_projects_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_projects_manager` FOREIGN KEY (`assigned_manager_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_projects_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `report_type` enum('commission','performance','platform','creator') NOT NULL,
  `date_range` varchar(50) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `generated_by` int(11) NOT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `role_id` bigint(20) unsigned NOT NULL,
  `page_id` bigint(20) unsigned NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT 0,
  `can_create` tinyint(1) NOT NULL DEFAULT 0,
  `can_edit` tinyint(1) NOT NULL DEFAULT 0,
  `can_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`role_id`,`page_id`),
  KEY `fk_rp_page_new` (`page_id`),
  CONSTRAINT `fk_rp_page_new` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rp_role_new` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_permissions` VALUES ('1', '1', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '2', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '7', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '8', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '9', '1', '0', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '10', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '11', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('1', '14', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '1', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '2', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '7', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '8', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '9', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '10', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '11', '1', '1', '1', '1');
INSERT INTO `role_permissions` VALUES ('6', '14', '1', '1', '1', '1');

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` VALUES ('1', 'Administrator', 'administrator', 'Full system access', '1', '2026-01-02 10:42:13', '2026-03-10 11:44:01');
INSERT INTO `roles` VALUES ('2', 'Manager', 'manager', 'Manager level access', '1', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `roles` VALUES ('3', 'Staff', 'staff', 'Staff level access', '1', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `roles` VALUES ('4', 'Sales Clerk', 'sales-clerk', 'dfdsfsdggfgf', '0', '2026-01-07 09:00:15', '2026-03-09 08:36:43');
INSERT INTO `roles` VALUES ('6', 'Cashier', 'ashier', 'To cash', '0', '2026-01-07 09:01:41', '2026-01-07 09:02:56');

DROP TABLE IF EXISTS `service_categories`;
CREATE TABLE `service_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_categories_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `service_categories` VALUES ('1', 'Web Development', 'Web development services', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `service_categories` VALUES ('2', 'Mobile Apps', 'Mobile application development', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `service_categories` VALUES ('3', 'Design', 'UI/UX design services', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `service_categories` VALUES ('4', 'Consulting', 'Business consulting services', '2026-01-02 10:42:13', '2026-01-02 10:42:13');

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `pricing_type` enum('fixed','hourly','package') NOT NULL DEFAULT 'fixed',
  `price` decimal(12,2) DEFAULT NULL,
  `min_price` decimal(12,2) DEFAULT NULL,
  `max_price` decimal(12,2) DEFAULT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `duration_text` varchar(120) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_services_status` (`status`),
  KEY `idx_services_category` (`category_id`),
  CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `subscription_plans`;
CREATE TABLE `subscription_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(4) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `subscription_plans` VALUES ('1', 'Basic Plan', '500.00', 'Basic Planning', '2026-01-06 14:31:07', '2026-01-07 12:12:34', '0', NULL);
INSERT INTO `subscription_plans` VALUES ('2', 'Pro Plan', '10000.00', 'All features available', '2026-01-07 12:12:07', '2026-01-07 12:12:07', '0', NULL);
INSERT INTO `subscription_plans` VALUES ('3', 'Mid Plan', '5000.00', 'dadadada', '2026-01-07 13:02:43', '2026-01-07 13:04:48', '0', NULL);

DROP TABLE IF EXISTS `subscriptions`;
CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','pending','cancelled','expired') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(4) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plan_id` (`plan_id`),
  KEY `fk_subscriptions_user` (`user_id`),
  CONSTRAINT `fk_subscriptions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `subscriptions` VALUES ('1', 'James Doe', '1', '2026-01-06', '2026-01-31', 'pending', '2026-01-06 15:48:30', '2026-01-06 16:35:20', '0', NULL, NULL);
INSERT INTO `subscriptions` VALUES ('3', 'System Administrator', '1', '2026-01-06', '2026-01-31', 'cancelled', '2026-01-06 15:57:31', '2026-01-07 12:14:15', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('5', 'Cristine Muring', '1', '2026-01-06', '2026-01-21', 'active', '2026-01-06 16:05:09', '2026-01-06 16:05:33', '0', NULL, NULL);
INSERT INTO `subscriptions` VALUES ('6', 'System Administrator', '1', '2026-01-07', '2026-01-21', 'pending', '2026-01-07 08:28:51', '2026-01-07 08:42:57', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('7', 'System Administrator', '1', '2026-01-07', '2026-01-31', 'active', '2026-01-07 08:45:16', '2026-03-09 08:23:31', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('8', 'System Administrator', '1', '2026-03-09', '2026-03-24', 'active', '2026-03-09 08:22:55', '2026-03-09 08:22:55', '0', NULL, '1');

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(120) NOT NULL,
  `value` text DEFAULT NULL,
  `value_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value_json`)),
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_system_settings_key` (`key`),
  KEY `fk_system_settings_user` (`updated_by`),
  CONSTRAINT `fk_system_settings_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `system_settings` VALUES ('1', 'site_name', 'Reyal Solutions', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('2', 'site_description', 'Professional solutions for your business needs', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('3', 'timezone', 'PST', NULL, '1', '2026-03-10 12:00:51');
INSERT INTO `system_settings` VALUES ('4', 'date_format', 'm/d/Y', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('5', 'currency', 'PHP', NULL, '1', '2026-03-10 12:07:40');
INSERT INTO `system_settings` VALUES ('6', 'maintenance_mode', '0', NULL, '1', '2026-03-10 12:02:53');
INSERT INTO `system_settings` VALUES ('7', 'registration_enabled', '1', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('8', 'company_name', 'Reyal Solutions Inc.', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('9', 'company_email', 'info@reyalsolutions.com', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('10', 'company_phone', '09367613275', NULL, '1', '2026-03-10 12:48:09');
INSERT INTO `system_settings` VALUES ('11', 'tax_id', 'TAX-123456789', NULL, '1', '2026-03-10 11:59:26');
INSERT INTO `system_settings` VALUES ('12', 'company_address', 'Purok 3 Union, Ubay, Bohol', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('13', 'company_city', 'Ubay', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('14', 'company_state', 'Bohol', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('15', 'company_country', 'PH', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('16', 'site_logo', 'assets/images/logos/logo_1773116354.jpg', NULL, '1', '2026-03-10 12:19:14');
INSERT INTO `system_settings` VALUES ('17', 'site_favicon', 'assets/images/logos/favicon_1773116952.png', NULL, '1', '2026-03-10 12:29:12');
INSERT INTO `system_settings` VALUES ('18', 'company_website', 'reyalsolutions.com', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('19', 'company_zip', '6315', NULL, '1', '2026-03-10 12:25:15');
INSERT INTO `system_settings` VALUES ('20', 'smtp_host', 'smtp.gmail.com', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('21', 'smtp_port', '587', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('22', 'smtp_username', 'admin', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('23', 'smtp_password', 'admin123', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('24', 'email_from', 'alvin2003golosino@gmail.com', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('25', 'email_from_name', 'alvin2003golosino@gmail.com', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('26', 'smtp_encryption', 'ssl', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('27', 'smtp_auth', '1', NULL, '1', '2026-03-10 12:29:38');
INSERT INTO `system_settings` VALUES ('28', 'password_min_length', '10', NULL, '1', '2026-03-10 12:32:15');
INSERT INTO `system_settings` VALUES ('29', 'max_login_attempts', '5', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('30', 'lockout_duration', '30', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('31', 'session_timeout', '60', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('32', 'two_factor_auth', '0', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('33', 'force_https', '0', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('34', 'login_captcha', '0', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('35', 'password_history', '0', NULL, '1', '2026-03-10 12:29:57');
INSERT INTO `system_settings` VALUES ('36', 'default_payment_method', 'gcash', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('37', 'payment_sandbox', '1', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('38', 'enable_stripe', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('39', 'stripe_secret_key', 'admin123', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('40', 'enable_paypal', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('41', 'paypal_email', 'alvin2003golosino@gmail.com', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('42', 'enable_bank', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('43', 'bank_account_name', 'admin', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('44', 'enable_gcash', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('45', 'gcash_number', '09367613275', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('46', 'gcash_name', 'Alvin Golosino', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('47', 'enable_paymaya', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('48', 'paymaya_number', '09367613275', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('49', 'enable_shopeepay', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('50', 'enable_grabpay', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('51', 'enable_coinsph', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('52', 'enable_otc', '0', NULL, '1', '2026-03-10 12:39:48');
INSERT INTO `system_settings` VALUES ('53', 'notif_email_new_order', '0', NULL, '1', '2026-03-10 12:40:14');
INSERT INTO `system_settings` VALUES ('54', 'enable_google_analytics', '0', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('55', 'enable_facebook_pixel', '0', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('56', 'enable_recaptcha', '0', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('57', 'recaptcha_site_key', 'admin', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('58', 'recaptcha_secret_key', 'admin123', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('59', 'enable_google_maps', '0', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('60', 'enable_pusher', '0', NULL, '1', '2026-03-10 12:48:15');
INSERT INTO `system_settings` VALUES ('61', 'pusher_cluster', 'ap1', NULL, '1', '2026-03-10 12:48:15');

DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `idx_user_roles_role` (`role_id`),
  KEY `fk_ur_assigned_by` (`assigned_by`),
  CONSTRAINT `fk_ur_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_ur_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `fk_ur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `user_sessions`;
CREATE TABLE `user_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime DEFAULT NULL,
  `ended_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_sessions_sid` (`session_id`),
  KEY `idx_user_sessions_user` (`user_id`),
  KEY `idx_user_sessions_last_seen` (`last_seen_at`),
  CONSTRAINT `fk_us_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `user_settings`;
CREATE TABLE `user_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `key` varchar(120) NOT NULL,
  `value` text DEFAULT NULL,
  `value_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value_json`)),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_settings` (`user_id`,`key`),
  CONSTRAINT `fk_user_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_type` enum('admin','manager','staff','client') NOT NULL DEFAULT 'staff',
  `role_id` bigint(20) unsigned DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `username` varchar(64) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive','suspended','archived') NOT NULL DEFAULT 'active',
  `first_name` varchar(80) DEFAULT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `last_name` varchar(80) DEFAULT NULL,
  `display_name` varchar(160) DEFAULT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `require_password_change` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_username` (`username`),
  KEY `idx_users_status` (`status`),
  KEY `idx_users_type` (`user_type`),
  KEY `idx_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` VALUES ('1', 'admin', '1', NULL, 'admin@reyalsolutions.com', 'admin', '$2y$10$j9/E6zbbDsr3qFMLmH/XBuRJ6TQoLwqPuStZDMVMslivuJcSxiRna', 'active', 'System', 'Cute', 'Administrator', NULL, '', NULL, '2026-03-10 11:28:39', NULL, '0', '0', '2026-01-02 10:42:12', '2026-03-10 11:28:39', NULL);
INSERT INTO `users` VALUES ('2', 'staff', '6', NULL, 'sdsdsds', 'admin@admin.com', '$2y$10$L2tKe8h72NpWgeqQ/DupmexHAJfz07WEvA.sfLgvJ89k7VGF3vu8O', 'archived', 'sdsd', NULL, 'sdsdsd', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 09:16:45', '2026-03-09 09:21:59', '2026-03-09 09:21:59');
INSERT INTO `users` VALUES ('13', 'admin', '1', NULL, 'browsertest_1773019806@test.com', 'browsertest17730198067', '$2y$10$tWHPyvW2jxvZvtOV5u8SoOmhVXi/HflfU20hDbrSzFne2rmWGswAa', 'archived', 'BrowserTestFirst', '', 'BrowserTestLast', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 09:30:06', '2026-03-09 09:50:12', '2026-03-09 09:50:12');
INSERT INTO `users` VALUES ('19', 'admin', '1', NULL, 'test1773021427@example.com', 'testuser1773021427', '$2y$10$1Rl43jNJbiwH3RUxW67z3ekVAqWPIamnrYwjQ7zdGPW3Iv4NgqR5u', 'archived', 'Test', '', 'User', NULL, '123456789', NULL, NULL, NULL, '0', '0', '2026-03-09 09:57:07', '2026-03-09 10:45:11', '2026-03-09 10:45:11');
INSERT INTO `users` VALUES ('20', 'admin', '1', NULL, 'test1773021465@example.com', 'testuser1773021465', '$2y$10$k/OY6yvJniM5/HRX1rVNhu0maERzIFfWuuag3Sk.D9O22KEuTsKFi', 'archived', 'Test', '', 'User', NULL, '123456789', NULL, NULL, NULL, '0', '0', '2026-03-09 09:57:45', '2026-03-09 10:24:25', '2026-03-09 10:24:25');
INSERT INTO `users` VALUES ('22', 'admin', '1', '9', 'dadadada@gmail.com', 'admis@admin.com', '$2y$10$e3fvy6vyfAPdgv96yt0PceWjtO9PWDduU9TD79mFqMq1Wj9NNy6By', 'archived', 'ddd', 'ddd', 'dddd', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:06:59', '2026-03-09 10:24:20', '2026-03-09 10:24:20');
INSERT INTO `users` VALUES ('25', 'admin', '6', '7', 'alvin.golosino@bnsc.edu.ph', 'Leaving', '$2y$10$xEdeqM9lB.vxM4ASh2uDAeSr7qeU/uRcXrpKtJ28n/30lc19PFyJK', 'active', 'Alvin', 'Real', 'Golosino', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:11:58', '2026-03-10 11:41:20', NULL);
INSERT INTO `users` VALUES ('26', 'admin', '1', '9', 'alvin.golfsino@dbnsc.edu.ph', 'adsmin@admin.com', '$2y$10$pqi7s5TkC867z0FlUBS.Z.7xw60ssyMho2TGJX/XngW8diko/nkoC', 'active', 'Alvin', 'Real', 'Golosino', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:23:16', '2026-03-09 10:23:16', NULL);
INSERT INTO `users` VALUES ('27', 'admin', '6', '8', 'cute@gmail.com', 'cute', '$2y$10$28HsdWx/QIlv6QLCO1d5ae8Rh5SbCG7Crhkr9N/ci8UW.WVajC4Hq', 'archived', 'Cute', 'Cuter', 'Cutest', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:24:04', '2026-03-09 10:49:07', '2026-03-09 10:49:07');
INSERT INTO `users` VALUES ('28', 'admin', '2', '9', 'admin@admin.com', 'admiss@admin.com', '$2y$10$TuEKytbC9nNMuYQPCtMYzOMvH7RmHYSHLir.F65HRPsmnx/014WUe', 'active', 'Germinio', '', 'Vallente', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:39:21', '2026-03-09 10:49:25', NULL);

SET FOREIGN_KEY_CHECKS=1;
