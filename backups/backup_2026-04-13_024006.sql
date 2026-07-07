-- Reyal Solutions Database Backup
-- Generated: 2026-04-13 02:40:06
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
) ENGINE=InnoDB AUTO_INCREMENT=146 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
INSERT INTO `audit_logs` VALUES ('45', '1', 'backup', 'system', '0', 'Manual database backup created: backup_2026-03-10_054846.sql (75.1 KB)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:48:46');
INSERT INTO `audit_logs` VALUES ('46', '1', 'system', 'security', '0', 'Ran a full security scan', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:53:51');
INSERT INTO `audit_logs` VALUES ('47', '1', 'update', 'system_settings', '0', 'Updated advanced security settings: password expiry from \'\' to \'90\', account lockout from \'\' to \'1\', password complexity from \'\' to \'1\', allowed ip ranges from \'\' to \'192.168.1.0/24\r\n10.0.0.0/8\', blocked countries from \'\' to \'CN,RU,KP,IR\', enable hsts fro', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:54:00');
INSERT INTO `audit_logs` VALUES ('48', '1', 'update', 'system_settings', '0', 'Updated advanced security settings: blocked countries from \'CN,RU,KP,IR\' to \'CN,RU,KP,IR,SY,CU\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:54:16');
INSERT INTO `audit_logs` VALUES ('49', '1', 'update', 'system_settings', '0', 'Updated advanced security settings: blocked countries from \'CN,RU,KP,IR,SY,CU\' to \'CN,CU,IR,KP,RU,SY,YE\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 12:58:08');
INSERT INTO `audit_logs` VALUES ('50', '1', 'update', 'system_settings', '0', 'Updated advanced security settings: password min length from \'10\' to \'6\'', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:02:19');
INSERT INTO `audit_logs` VALUES ('51', '1', 'update', 'security', '1', 'User changed their own personal password via Security page', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:02:33');
INSERT INTO `audit_logs` VALUES ('52', '1', 'create', 'integration', '1', 'Added new integration: admin (facebook)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:08:39');
INSERT INTO `audit_logs` VALUES ('53', '1', 'update', 'integration', '1', 'Toggled integration status to disabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:08:43');
INSERT INTO `audit_logs` VALUES ('54', '1', 'update', 'integration', '1', 'Toggled integration status to enabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:08:45');
INSERT INTO `audit_logs` VALUES ('55', '1', 'update', 'integration', '1', 'Updated integration: admin', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:08:56');
INSERT INTO `audit_logs` VALUES ('56', '1', 'create', 'integration', '2', 'Added new integration: admin (payment)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:09:22');
INSERT INTO `audit_logs` VALUES ('57', '1', 'update', 'integration', '2', 'Toggled integration status to disabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:26:05');
INSERT INTO `audit_logs` VALUES ('58', '1', 'update', 'integration', '2', 'Toggled integration status to enabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:26:06');
INSERT INTO `audit_logs` VALUES ('59', '1', 'create', 'integration', '4', 'Added new integration: admin (crm)', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:28:10');
INSERT INTO `audit_logs` VALUES ('60', '1', 'update', 'integration', '4', 'Toggled integration status to disabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:28:15');
INSERT INTO `audit_logs` VALUES ('61', '1', 'update', 'integration', '4', 'Toggled integration status to enabled', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:28:15');
INSERT INTO `audit_logs` VALUES ('62', '1', 'update', 'users', '25', 'Updated user: Leaving (Changed: role from \"Cashier\" to \"Manager\")', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:28:39');
INSERT INTO `audit_logs` VALUES ('63', '1', 'update_permissions', 'roles', '1', 'Updated permissions for role: Administrator', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:28:54');
INSERT INTO `audit_logs` VALUES ('64', '1', 'delete', 'system', '0', 'Bulk deleted 1 database backups', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 13:45:50');
INSERT INTO `audit_logs` VALUES ('65', '1', 'create', 'tech_stack', '1', 'Added tech: PHP', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 14:21:15');
INSERT INTO `audit_logs` VALUES ('66', '1', 'create', 'tech_stack', '2', 'Added tech: Bootstrap CSS', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 14:39:20');
INSERT INTO `audit_logs` VALUES ('67', '1', 'create', 'team_members', '1', 'Added team member: Alvin Real Golosino', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:51:24');
INSERT INTO `audit_logs` VALUES ('68', '1', 'create', 'team_members', '2', 'Added team member: Joven Bagtasos Gultiano', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:51:57');
INSERT INTO `audit_logs` VALUES ('69', '1', 'update', 'system_settings', '0', 'Updated company vision', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:52:14');
INSERT INTO `audit_logs` VALUES ('70', '1', 'update', 'system_settings', '0', 'Updated company mission', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:52:18');
INSERT INTO `audit_logs` VALUES ('71', '1', 'create', 'core_values', '1', 'Added core value: Innovation', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:52:30');
INSERT INTO `audit_logs` VALUES ('72', '1', 'create', 'success_stories', '1', 'Added story: fsfsf', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 15:56:09');
INSERT INTO `audit_logs` VALUES ('73', '1', 'update', 'services', '1', 'Updated service: Test Service JSON', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:17:23');
INSERT INTO `audit_logs` VALUES ('74', '1', 'update', 'services', '1', 'Updated service: Test Service JSON', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:26:42');
INSERT INTO `audit_logs` VALUES ('75', '1', 'update', 'services', '1', 'Updated service: Test Service JSON', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:27:52');
INSERT INTO `audit_logs` VALUES ('76', '1', 'create', 'services', '2', 'Added service: gdgdg', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:28:16');
INSERT INTO `audit_logs` VALUES ('77', '1', 'update', 'services', '2', 'Updated service: gdgdg', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:28:26');
INSERT INTO `audit_logs` VALUES ('78', '1', 'delete', 'services', '2', 'Deleted service: gdgdg', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-10 16:29:46');
INSERT INTO `audit_logs` VALUES ('79', '1', 'update', 'services', '1', 'Updated service: Test Service JSON', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 07:48:55');
INSERT INTO `audit_logs` VALUES ('80', '1', 'create', 'services', '3', 'Added service: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 10:21:31');
INSERT INTO `audit_logs` VALUES ('81', '1', 'create', 'projects', '1', 'Created project: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 10:41:50');
INSERT INTO `audit_logs` VALUES ('82', '1', 'update', 'projects', '1', 'Updated project: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 10:43:09');
INSERT INTO `audit_logs` VALUES ('83', '1', 'create', 'projects', '2', 'Created project: Evaluation Management System', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 10:49:18');
INSERT INTO `audit_logs` VALUES ('84', '1', 'create', 'categories', '4', 'Created new category: Test Category Audit 1773198251', '[]', '127.0.0.1', 'Unknown', '2026-03-11 11:04:11');
INSERT INTO `audit_logs` VALUES ('85', '1', 'update', 'categories', '4', 'Updated category: Test Category Audit 1773198251', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:05:32');
INSERT INTO `audit_logs` VALUES ('86', '1', 'update', 'services', '3', 'Updated service: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:40:13');
INSERT INTO `audit_logs` VALUES ('87', '1', 'update', 'services', '1', 'Updated service: Web &amp; Mobile Apps', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:40:33');
INSERT INTO `audit_logs` VALUES ('88', '1', 'create', 'services', '4', 'Added service: Hardware and Software', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:41:18');
INSERT INTO `audit_logs` VALUES ('89', '1', 'update', 'services', '1', 'Updated service: Web and Mobile Apps', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:41:37');
INSERT INTO `audit_logs` VALUES ('90', '1', 'create', 'services', '5', 'Added service: Hosting &amp; Deployment', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:42:08');
INSERT INTO `audit_logs` VALUES ('91', '1', 'create', 'services', '6', 'Added service: Tutoring Sessions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:42:38');
INSERT INTO `audit_logs` VALUES ('92', '1', 'create', 'services', '7', 'Added service: IT Consulting', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:43:03');
INSERT INTO `audit_logs` VALUES ('93', '1', 'create', 'services', '8', 'Added service: Cloud Solutions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:44:01');
INSERT INTO `audit_logs` VALUES ('94', '1', 'create', 'services', '9', 'Added service: AI Integration', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:44:29');
INSERT INTO `audit_logs` VALUES ('95', '1', 'create', 'services', '10', 'Added service: Cyber Security', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:44:51');
INSERT INTO `audit_logs` VALUES ('96', '1', 'update', 'services', '10', 'Updated service: Cyber Securitysss', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:55:14');
INSERT INTO `audit_logs` VALUES ('97', '1', 'update', 'services', '10', 'Updated service: Cyber Security', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 11:55:34');
INSERT INTO `audit_logs` VALUES ('98', '1', 'create', 'projects', '3', 'Created project: Evaluation Management Systemd', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:19:32');
INSERT INTO `audit_logs` VALUES ('99', '1', 'create', 'services', '11', 'Added service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:26:29');
INSERT INTO `audit_logs` VALUES ('100', '1', 'update', 'services', '5', 'Updated service: Hosting and Deployment', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:29:59');
INSERT INTO `audit_logs` VALUES ('101', '1', 'delete', 'services', '12', 'Deleted service: Test Service JSON', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:30:10');
INSERT INTO `audit_logs` VALUES ('102', '1', 'update', 'services', '11', 'Updated service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:30:18');
INSERT INTO `audit_logs` VALUES ('103', '1', 'create', 'services', '13', 'Added service: Contracting', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 12:56:13');
INSERT INTO `audit_logs` VALUES ('104', '1', 'update', 'projects', '3', 'Updated project: Evaluation Management Systemd', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:22:12');
INSERT INTO `audit_logs` VALUES ('105', '1', 'create', 'projects', '4', 'Created project: IT CLUB MANAGEMENT SYSTEM', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:23:29');
INSERT INTO `audit_logs` VALUES ('106', '1', 'update', 'projects', '3', 'Updated project: Evaluation Management Systemd', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:25:12');
INSERT INTO `audit_logs` VALUES ('107', '1', 'update', 'projects', '2', 'Updated project: Evaluation Management System', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:25:27');
INSERT INTO `audit_logs` VALUES ('108', '1', 'update', 'projects', '1', 'Updated project: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:25:41');
INSERT INTO `audit_logs` VALUES ('109', '1', 'create', 'tech_stack', '3', 'Added tech: JS', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:30:46');
INSERT INTO `audit_logs` VALUES ('110', '1', 'update', 'tech_stack', '3', 'Updated tech: JQUERY', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:30:55');
INSERT INTO `audit_logs` VALUES ('111', '1', 'create', 'tech_stack', '4', 'Added tech: AJAX', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:31:09');
INSERT INTO `audit_logs` VALUES ('112', '1', 'create', 'tech_stack', '5', 'Added tech: MYSQL', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:31:27');
INSERT INTO `audit_logs` VALUES ('113', '1', 'create', 'tech_stack', '6', 'Added tech: VISUAL STUDIO', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:31:50');
INSERT INTO `audit_logs` VALUES ('114', '1', 'create', 'success_stories', '2', 'Added story: Mobile App Success', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:42:40');
INSERT INTO `audit_logs` VALUES ('115', '1', 'create', 'success_stories', '3', 'Added story: Website Performance Boost', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:49:20');
INSERT INTO `audit_logs` VALUES ('116', '1', 'update', 'success_stories', '1', 'Updated story: Automation That Changed Our Workflow', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:50:05');
INSERT INTO `audit_logs` VALUES ('117', '1', 'update', 'success_stories', '2', 'Updated story: Mobile App Success', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:50:47');
INSERT INTO `audit_logs` VALUES ('118', '1', 'create', 'success_stories', '4', 'Added story: A Seamless User Experience', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:51:44');
INSERT INTO `audit_logs` VALUES ('119', '1', 'create', 'success_stories', '5', 'Added story: School System Innovation', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 13:53:12');
INSERT INTO `audit_logs` VALUES ('120', '1', 'update', 'services', '11', 'Updated service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:03:42');
INSERT INTO `audit_logs` VALUES ('121', '1', 'update', 'services', '10', 'Updated service: Cyber Security', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:04:28');
INSERT INTO `audit_logs` VALUES ('122', '1', 'update', 'services', '11', 'Updated service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:06:03');
INSERT INTO `audit_logs` VALUES ('123', '1', 'update', 'services', '11', 'Updated service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:06:33');
INSERT INTO `audit_logs` VALUES ('124', '1', 'update', 'services', '10', 'Updated service: Cyber Security', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:08:19');
INSERT INTO `audit_logs` VALUES ('125', '1', 'update', 'services', '11', 'Updated service: Math Tutoring', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:13:40');
INSERT INTO `audit_logs` VALUES ('126', '1', 'update', 'services', '9', 'Updated service: AI Integration', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:15:24');
INSERT INTO `audit_logs` VALUES ('127', '1', 'update', 'services', '8', 'Updated service: Cloud Solutions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:16:30');
INSERT INTO `audit_logs` VALUES ('128', '1', 'update', 'services', '7', 'Updated service: IT Consulting', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:17:37');
INSERT INTO `audit_logs` VALUES ('129', '1', 'update', 'services', '6', 'Updated service: Tutoring Sessions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:18:50');
INSERT INTO `audit_logs` VALUES ('130', '1', 'update', 'services', '5', 'Updated service: Hosting and Deployment', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:19:54');
INSERT INTO `audit_logs` VALUES ('131', '1', 'update', 'services', '6', 'Updated service: Tutoring Sessions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:20:18');
INSERT INTO `audit_logs` VALUES ('132', '1', 'update', 'services', '7', 'Updated service: IT Consulting', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:21:32');
INSERT INTO `audit_logs` VALUES ('133', '1', 'update', 'services', '9', 'Updated service: AI Integration', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:21:44');
INSERT INTO `audit_logs` VALUES ('134', '1', 'update', 'services', '8', 'Updated service: Cloud Solutions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:21:58');
INSERT INTO `audit_logs` VALUES ('135', '1', 'update', 'services', '6', 'Updated service: Tutoring Sessions', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:22:16');
INSERT INTO `audit_logs` VALUES ('136', '1', 'update', 'services', '4', 'Updated service: Hardware and Software', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:29:06');
INSERT INTO `audit_logs` VALUES ('137', '1', 'update', 'services', '3', 'Updated service: Software Development', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:30:43');
INSERT INTO `audit_logs` VALUES ('138', '1', 'delete', 'services', '13', 'Deleted service: Contracting', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 14:31:08');
INSERT INTO `audit_logs` VALUES ('139', '1', 'create', 'roles', '16', 'Created role: customer', '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-11 16:58:07');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` VALUES ('1', 'dsds', 'dsds', NULL, 'active', '1', '2026-01-07 14:50:20', '2026-01-07 14:32:59', '2026-01-07 14:50:20');
INSERT INTO `categories` VALUES ('2', 'IT 101', 'loading', NULL, 'active', '1', '2026-01-07 15:00:57', '2026-01-07 14:50:16', '2026-01-07 15:00:57');
INSERT INTO `categories` VALUES ('3', 'Wael', 'sasasasdsdsdsds', NULL, 'active', '0', NULL, '2026-01-07 15:57:04', '2026-04-13 08:30:41');
INSERT INTO `categories` VALUES ('4', 'Test Category Audit 1773198251', 'Testing audit log', NULL, 'active', '0', NULL, '2026-03-11 11:04:11', '2026-03-11 11:05:32');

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` VALUES ('1', 'ABC Enterprises', 'Jason Derulo', 'jason@gmail.com', '090909090909', 'dada', 'dadad', 'Ubay', 'Bohol', '6315', 'Philippines', 'active', 'IT Industry', 'Basic Plan', '2026-03-03', '2026-03-31', 'dadada', '2026-03-11 10:20:13', '2026-03-11 10:20:13', NULL);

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


DROP TABLE IF EXISTS `core_values`;
CREATE TABLE `core_values` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'ti-bulb',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `core_values` VALUES ('1', 'Innovation', 'Innovative', 'ti-bulb', '2026-03-10 15:52:30');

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


DROP TABLE IF EXISTS `integrations`;
CREATE TABLE `integrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL COMMENT 'google, facebook, payment, email, etc.',
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `api_key` text DEFAULT NULL,
  `api_secret` text DEFAULT NULL,
  `status` enum('connected','disconnected','pending') DEFAULT 'disconnected',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrations` VALUES ('1', 'facebook', 'admin', 'Facebook group', 'admin123', '', 'connected', '1', '2026-03-10 13:08:39', '2026-04-13 08:38:50');
INSERT INTO `integrations` VALUES ('2', 'payment', 'admin', 'adadadad', 'admin123', '', 'connected', '1', '2026-03-10 13:09:22', '2026-03-10 13:26:06');
INSERT INTO `integrations` VALUES ('4', 'crm', 'admin', '', 'admin123', '', 'connected', '1', '2026-03-10 13:28:10', '2026-03-10 13:28:15');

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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
INSERT INTO `login_attempts` VALUES ('21', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '0', '2026-03-10 13:17:28');
INSERT INTO `login_attempts` VALUES ('22', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '1', '2026-03-10 13:17:33');
INSERT INTO `login_attempts` VALUES ('23', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '0', '2026-03-11 07:48:27');
INSERT INTO `login_attempts` VALUES ('24', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '1', '2026-03-11 07:48:30');
INSERT INTO `login_attempts` VALUES ('25', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '0', '2026-03-11 10:28:33');
INSERT INTO `login_attempts` VALUES ('26', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '0', '2026-03-11 10:28:56');
INSERT INTO `login_attempts` VALUES ('27', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '0', '2026-03-11 12:26:30');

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
INSERT INTO `pages` VALUES ('9', 'Settings', 'dadada', '1', '2026-01-07 10:43:22', '0', 'active', '2026-03-10 13:32:19', NULL);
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


DROP TABLE IF EXISTS `project_tech_stack`;
CREATE TABLE `project_tech_stack` (
  `project_id` bigint(20) unsigned NOT NULL,
  `tech_id` int(11) NOT NULL,
  PRIMARY KEY (`project_id`,`tech_id`),
  KEY `fk_pts_tech` (`tech_id`),
  CONSTRAINT `fk_pts_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pts_tech` FOREIGN KEY (`tech_id`) REFERENCES `tech_stack` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `project_tech_stack` VALUES ('3', '1');
INSERT INTO `project_tech_stack` VALUES ('3', '2');
INSERT INTO `project_tech_stack` VALUES ('4', '1');
INSERT INTO `project_tech_stack` VALUES ('4', '2');
INSERT INTO `project_tech_stack` VALUES ('5', '1');
INSERT INTO `project_tech_stack` VALUES ('5', '4');
INSERT INTO `project_tech_stack` VALUES ('5', '6');

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` VALUES ('1', 'Software Development', 'dadadad', 'assets/images/projects/1773206741_1000082660.jpg', NULL, '1', '3', '25', 'completed', 'medium', '2026-03-02', '2026-03-19', NULL, NULL, '100.00', '20000.00', NULL, 'adada', '2026-03-11 10:41:50', '2026-03-11 13:25:41', NULL);
INSERT INTO `projects` VALUES ('2', 'Evaluation Management System', 'dadddddddddd', 'assets/images/projects/1773206727_MIS.png', NULL, '1', '3', '25', 'completed', 'high', '2026-03-01', '2026-03-28', NULL, NULL, '100.00', '20000.00', NULL, 'daddddddddda', '2026-03-11 10:49:18', '2026-03-11 13:25:27', NULL);
INSERT INTO `projects` VALUES ('3', 'Evaluation Management Systemd', 'dadad', 'assets/images/projects/1773206531_los-Photoroom (1).png', NULL, '1', '3', '25', 'active', 'medium', '2026-03-01', '2026-03-28', NULL, NULL, '25.00', '20000.00', NULL, 'adadad', '2026-03-11 12:19:31', '2026-03-11 13:25:12', NULL);
INSERT INTO `projects` VALUES ('4', 'IT CLUB MANAGEMENT SYSTEM', 'Club management', 'assets/images/projects/1773206609_cot (1).png', NULL, '1', '3', '25', 'on hold', 'medium', '2026-03-01', '2026-03-27', NULL, NULL, '15.00', '20000.00', NULL, 'dadadada', '2026-03-11 13:23:29', '2026-03-11 13:23:29', NULL);
INSERT INTO `projects` VALUES ('5', 'POS Management System', 'POS', 'assets/images/projects/1776040488_reyes.jpg', NULL, '1', '3', '25', 'active', 'high', '2026-04-13', '2026-04-17', NULL, NULL, '48.00', '100.00', NULL, '', '2026-04-13 08:34:48', '2026-04-13 08:34:48', NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` VALUES ('1', 'Administrator', 'administrator', 'Full system access', '1', '2026-01-02 10:42:13', '2026-04-13 08:31:08');
INSERT INTO `roles` VALUES ('2', 'Manager', 'manager', 'Manager level access', '1', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `roles` VALUES ('3', 'Staff', 'staff', 'Staff level access', '1', '2026-01-02 10:42:13', '2026-01-02 10:42:13');
INSERT INTO `roles` VALUES ('4', 'Sales Clerk', 'sales-clerk', 'dfdsfsdggfgf', '0', '2026-01-07 09:00:15', '2026-03-09 08:36:43');
INSERT INTO `roles` VALUES ('6', 'Cashier', 'ashier', 'To cash', '0', '2026-01-07 09:01:41', '2026-01-07 09:02:56');
INSERT INTO `roles` VALUES ('16', 'customer', 'customer', 'Customer', '0', '2026-03-11 16:58:07', '2026-03-11 16:58:07');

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
  `icon` varchar(100) DEFAULT NULL,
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
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_services_status` (`status`),
  KEY `idx_services_category` (`category_id`),
  CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` VALUES ('1', 'Web and Mobile Apps', 'fas fa-mobile-screen', 'Stunning, high-performance applications that deliver seamless user experiences across all devices.', NULL, 'active', 'fixed', '1000.50', NULL, NULL, NULL, NULL, '[\"Feature 1\",\"Feature 21231\"]', '2026-03-10 16:16:21', '2026-03-11 11:49:49', 'assets/images/services/1773130643_los-Photoroom (1).png', 'Mobile Apps', '1 week');
INSERT INTO `services` VALUES ('3', 'Software Development', 'fas fa-code', 'Software Development delivers custom applications and programs designed to meet specific business or user needs, enhancing efficiency, automation, and overall digital experience.', NULL, 'active', 'package', '80000.00', NULL, NULL, NULL, NULL, '[\"Custom Applications\",\"Web & Mobile Development\",\"System Integration\",\"Performance Optimization\",\"Quality Assurance\",\"User-Friendly Design\",\"Maintenance & Support\",\"Security & Compliance\"]', '2026-03-11 10:21:31', '2026-03-11 14:30:43', 'assets/images/services/1773195691_los-Photoroom (1).png', 'Web Development', '5 weeks');
INSERT INTO `services` VALUES ('4', 'Hardware and Software', 'fas fa-screwdriver-wrench', 'Hardware and Software services provide the essential tools, devices, and applications needed to run, maintain, and optimize computer systems and IT infrastructure.', NULL, 'active', 'fixed', '15000.00', NULL, NULL, NULL, NULL, '[\"Hardware Provisioning\",\"Software Installation\",\"System Maintenance\",\"Troubleshooting Support\",\"Upgrades & Expansion\",\"Security Implementation\",\"Integration Services\",\"Technical Assistance\"]', '2026-03-11 11:41:18', '2026-03-11 14:29:06', 'assets/images/services/1773200478_cot (1).png', 'Consulting', '3 weeks');
INSERT INTO `services` VALUES ('5', 'Hosting and Deployment', 'fas fa-server', 'Hosting and Deployment provide reliable platforms to launch, manage, and maintain websites or applications online, ensuring accessibility, performance, and security.', NULL, 'active', 'fixed', '50000.00', NULL, NULL, NULL, NULL, '[\"Website Hosting\",\"Application Deployment\",\"Server Management\",\"Scalability\",\"Security Measures\",\"Backup & Recovery\",\"Performance Optimization\",\"Monitoring & Support\"]', '2026-03-11 11:42:08', '2026-03-11 14:19:54', 'assets/images/services/1773200528_cot (1).png', 'Consulting', '1 week');
INSERT INTO `services` VALUES ('6', 'Tutoring Sessions', 'fas fa-chalkboard-user', 'Tutoring Sessions provide personalized learning support to help students better understand lessons, improve academic performance, and build confidence through guided instruction.', NULL, 'active', 'fixed', '20000.00', NULL, NULL, NULL, NULL, '[\"Personalized Guidance\",\"Subject Support\",\"Interactive Learning\",\"Homework Help\",\"Concept Reinforcement\",\"Exam Preparation\",\"Flexible Scheduling\",\"Progress Monitoring\"]', '2026-03-11 11:42:38', '2026-03-11 14:22:16', 'assets/images/services/1773200558_cot (1).png', 'Consulting', '2 weeks');
INSERT INTO `services` VALUES ('7', 'IT Consulting', 'fas fa-lightbulb', 'IT Consulting provides expert guidance to help organizations plan, implement, and optimize technology solutions that improve efficiency, security, and business performance.', NULL, 'active', 'fixed', '25000.00', NULL, NULL, NULL, NULL, '[\"Technology Strategy\",\"System Evaluation\",\"Infrastructure Planning\",\"Security Guidance\",\"Digital Transformation\",\"Process Optimization\",\"Project Support\",\"Ongoing Consultation\"]', '2026-03-11 11:43:03', '2026-03-11 14:21:32', 'assets/images/services/1773200583_cot (1).png', 'Consulting', '4 weeks');
INSERT INTO `services` VALUES ('8', 'Cloud Solutions', 'fas fa-cloud', 'Cloud Solutions provide secure and scalable online infrastructure for storing data, running applications, and accessing services from anywhere through the internet.', NULL, 'active', 'fixed', '30000.00', NULL, NULL, NULL, NULL, '[\"Cloud Storage\",\"Scalability\",\"Remote Access\",\"Data Backup\",\"High Availability\",\"Security Protection\",\"Cost Efficiency\",\"Easy Integration\"]', '2026-03-11 11:44:01', '2026-03-11 14:21:58', 'assets/images/services/1773200641_cot (1).png', 'Design', '3 weeks');
INSERT INTO `services` VALUES ('9', 'AI Integration', 'fas fa-brain', 'AI Integration enables systems and applications to use artificial intelligence to automate tasks, analyze data, and enhance decision-making for improved efficiency and innovation.', NULL, 'active', 'fixed', '30000.00', NULL, NULL, NULL, NULL, '[\"Task Automation\",\"Smart Data Analysis\",\"Predictive Capabilities\",\"Natural Language Processing\",\"Personalized Experiences\",\"Workflow Optimization\",\"Scalable Integration\",\"Real-Time Insights\"]', '2026-03-11 11:44:29', '2026-03-11 14:21:44', 'assets/images/services/1773200669_cot (1).png', 'Design', '4 weeks');
INSERT INTO `services` VALUES ('10', 'Cyber Security', 'fas fa-shield-halved', 'Cyber Security focuses on protecting systems, networks, and data from digital threats, unauthorized access, and cyber-attacks by implementing secure practices and technologies.', NULL, 'active', 'package', '15000.00', NULL, NULL, NULL, NULL, '[\"Threat Protection\",\"Data Security\",\"Network Security\",\"Risk Assessment\",\"Security Monitoring\",\"User Awareness\",\"Incident Response\",\"System Updates\"]', '2026-03-11 11:44:51', '2026-03-11 14:08:19', 'assets/images/services/1773200691_cot (1).png', 'Marketing', '5 weeks');
INSERT INTO `services` VALUES ('11', 'Math Tutoring', 'fas fa-calculator', 'Math Tutoring helps students understand mathematical concepts, improve problem-solving skills, and build confidence in solving equations and numerical problems through clear explanations and guided practice.', NULL, 'active', 'fixed', '5000.00', NULL, NULL, NULL, NULL, '[\"1. Personalized Learning\",\"2. Step-by-Step Problem Solving\",\"3. Concept Clarification\",\"4. Practice Exercises\",\"5. Homework Assistance\",\"6. Exam Preparation\",\"7. Progress Tracking\",\"8. Interactive Learning\"]', '2026-03-11 12:26:29', '2026-03-11 14:13:40', 'assets/images/services/1773209620_authenticators-google-one-time-password-fetch.png', 'Consulting', '1 week');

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `subscriptions` VALUES ('1', 'James Doe', '1', '2026-01-06', '2026-01-31', 'pending', '2026-01-06 15:48:30', '2026-01-06 16:35:20', '0', NULL, NULL);
INSERT INTO `subscriptions` VALUES ('3', 'System Administrator', '1', '2026-01-06', '2026-01-31', 'cancelled', '2026-01-06 15:57:31', '2026-01-07 12:14:15', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('5', 'Cristine Muring', '1', '2026-01-06', '2026-01-21', 'active', '2026-01-06 16:05:09', '2026-01-06 16:05:33', '0', NULL, NULL);
INSERT INTO `subscriptions` VALUES ('6', 'System Administrator', '1', '2026-01-07', '2026-01-21', 'pending', '2026-01-07 08:28:51', '2026-01-07 08:42:57', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('7', 'System Administrator', '1', '2026-01-07', '2026-01-31', 'active', '2026-01-07 08:45:16', '2026-03-09 08:23:31', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('8', 'System Administrator', '1', '2026-03-09', '2026-03-24', 'active', '2026-03-09 08:22:55', '2026-03-09 08:22:55', '0', NULL, '1');
INSERT INTO `subscriptions` VALUES ('9', 'Alvin Golosino', '1', '2026-03-10', '2026-03-18', 'active', '2026-03-10 13:29:38', '2026-03-10 13:29:38', '0', NULL, '1');

DROP TABLE IF EXISTS `success_stories`;
CREATE TABLE `success_stories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `author_position` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `story_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `success_stories` VALUES ('1', 'Automation That Changed Our Workflow', 'A smart system that improved efficiency and reduced manual work.', 'The custom system automated many of our daily processes, saving our team several hours of manual work every day. Reports are generated instantly and the entire workflow has become smoother and more reliable.', 'Technology', 'Michael Tan', 'Operations Manager', 'assets/images/stories/1773129369_cot (1).png', '2026-03-11', '2026-03-10 15:56:09', '2026-03-11 13:50:05');
INSERT INTO `success_stories` VALUES ('2', 'Mobile App Success', 'A powerful mobile solution that quickly gained thousands of users.', 'The mobile app they built for us received 10,000 downloads in the first week. The UI is silky smooth and the performance is flawless.\"', 'FinTech', 'David Chen', 'Product Manager', 'assets/images/stories/1773207760_los-Photoroom (1).png', '2026-03-11', '2026-03-11 13:42:40', '2026-03-11 13:50:47');
INSERT INTO `success_stories` VALUES ('3', 'Website Performance Boost', 'A modern website redesign that boosted engagement and user experience.', 'After launching the new website, our online traffic increased significantly, and users found it much easier to navigate our services. The design is modern, responsive, and loads incredibly fast on both desktop and mobile devices.', 'E-Commerce', 'Angela Cruz', 'Digital Marketing Manager', 'assets/images/stories/1773208160_cot (1).png', '2026-03-11', '2026-03-11 13:49:20', '2026-03-11 13:49:20');
INSERT INTO `success_stories` VALUES ('4', 'A Seamless User Experience', 'An intuitive interface that improved customer satisfaction.', 'The platform redesign gave our customers a much better experience. Everything feels fast, responsive, and easy to use. Since the launch, we’ve received positive feedback from users who appreciate the modern and simple design.', 'FinTech', 'Sofia Delgado', 'Product Manager', 'assets/images/stories/1773208304_cot (1).png', '2026-03-11', '2026-03-11 13:51:44', '2026-03-11 13:51:44');
INSERT INTO `success_stories` VALUES ('5', 'School System Innovation', 'A digital solution that simplified academic management.', 'The system transformed how we manage student records, grades, and announcements. Teachers and students now access everything in one place, making academic processes faster and more organized.', 'Education', 'Maria Santos', 'School Administrator', 'assets/images/stories/1773208392_cot (1).png', '2026-03-11', '2026-03-11 13:53:12', '2026-03-11 13:53:12');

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
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
INSERT INTO `system_settings` VALUES ('28', 'password_min_length', '6', NULL, '1', '2026-03-10 13:02:19');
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
INSERT INTO `system_settings` VALUES ('62', 'password_expiry', '90', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('63', 'account_lockout', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('64', 'password_complexity', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('65', 'allowed_ip_ranges', '192.168.1.0/24\r\n10.0.0.0/8', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('66', 'blocked_countries', 'CN,CU,IR,KP,RU,SY,YE', NULL, '1', '2026-03-10 12:58:08');
INSERT INTO `system_settings` VALUES ('67', 'enable_hsts', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('68', 'enable_csp', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('69', 'enable_xss', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('70', 'enable_frame_options', '1', NULL, '1', '2026-03-10 12:54:00');
INSERT INTO `system_settings` VALUES ('71', 'company_vision', 'To be the leading provider of innovative digital solutions.', NULL, '1', '2026-03-10 15:52:14');
INSERT INTO `system_settings` VALUES ('72', 'company_mission', 'Empowering businesses through cutting-edge technology and creative excellence.', NULL, '1', '2026-03-10 15:52:18');

DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `category` enum('founder','creative') DEFAULT 'creative',
  `photo` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `social` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `team_members` VALUES ('1', 'Alvin Real Golosino', 'CEO', 'founder', 'assets/images/team/1773129084_cot (1).png', '', '', '2026-03-10 15:51:24', '2026-03-10 15:51:24');
INSERT INTO `team_members` VALUES ('2', 'Joven Bagtasos Gultiano', 'IT Technician', 'creative', 'assets/images/team/1773129117_los-Photoroom (1).png', '', '', '2026-03-10 15:51:57', '2026-03-10 15:51:57');

DROP TABLE IF EXISTS `tech_stack`;
CREATE TABLE `tech_stack` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `icon` varchar(100) DEFAULT 'ti-cpu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tech_stack` VALUES ('1', 'PHP', 'Backend', 'fab fa-php', '2026-03-10 14:21:15', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('2', 'Bootstrap CSS', 'Frontend', 'fab fa-bootstrap', '2026-03-10 14:39:20', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('3', 'JQUERY', 'Frontend', 'fab fa-node-js', '2026-03-11 13:30:46', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('4', 'AJAX', 'Frontend', 'fab fa-js', '2026-03-11 13:31:09', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('5', 'MYSQL', 'Database', 'fas fa-database', '2026-03-11 13:31:27', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('6', 'VISUAL STUDIO', 'Tools', 'fas fa-code', '2026-03-11 13:31:50', '2026-03-11 13:34:31');
INSERT INTO `tech_stack` VALUES ('7', 'SweetAlert', 'Frontend', 'fab fa-css3-alt', '2026-04-13 08:35:45', '2026-04-13 08:35:45');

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
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` VALUES ('1', 'admin', '1', NULL, 'admin@reyalsolutions.com', 'admin', '$2y$10$LP1FiSRYxP0t4KiqBWjlbeoYZW3vDm/6BelLGV0/GcTc71qBhrzmS', 'active', 'System', 'Cute', 'Administrator', NULL, '', NULL, '2026-03-11 07:48:30', NULL, '0', '0', '2026-01-02 10:42:12', '2026-03-11 07:48:30', NULL);
INSERT INTO `users` VALUES ('2', 'staff', '6', NULL, 'sdsdsds', 'admin@admin.com', '$2y$10$L2tKe8h72NpWgeqQ/DupmexHAJfz07WEvA.sfLgvJ89k7VGF3vu8O', 'archived', 'sdsd', NULL, 'sdsdsd', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 09:16:45', '2026-03-09 09:21:59', '2026-03-09 09:21:59');
INSERT INTO `users` VALUES ('13', 'admin', '1', NULL, 'browsertest_1773019806@test.com', 'browsertest17730198067', '$2y$10$tWHPyvW2jxvZvtOV5u8SoOmhVXi/HflfU20hDbrSzFne2rmWGswAa', 'archived', 'BrowserTestFirst', '', 'BrowserTestLast', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 09:30:06', '2026-03-09 09:50:12', '2026-03-09 09:50:12');
INSERT INTO `users` VALUES ('19', 'admin', '1', NULL, 'test1773021427@example.com', 'testuser1773021427', '$2y$10$1Rl43jNJbiwH3RUxW67z3ekVAqWPIamnrYwjQ7zdGPW3Iv4NgqR5u', 'archived', 'Test', '', 'User', NULL, '123456789', NULL, NULL, NULL, '0', '0', '2026-03-09 09:57:07', '2026-03-09 10:45:11', '2026-03-09 10:45:11');
INSERT INTO `users` VALUES ('20', 'admin', '1', NULL, 'test1773021465@example.com', 'testuser1773021465', '$2y$10$k/OY6yvJniM5/HRX1rVNhu0maERzIFfWuuag3Sk.D9O22KEuTsKFi', 'archived', 'Test', '', 'User', NULL, '123456789', NULL, NULL, NULL, '0', '0', '2026-03-09 09:57:45', '2026-03-09 10:24:25', '2026-03-09 10:24:25');
INSERT INTO `users` VALUES ('22', 'admin', '1', '9', 'dadadada@gmail.com', 'admis@admin.com', '$2y$10$e3fvy6vyfAPdgv96yt0PceWjtO9PWDduU9TD79mFqMq1Wj9NNy6By', 'archived', 'ddd', 'ddd', 'dddd', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:06:59', '2026-03-09 10:24:20', '2026-03-09 10:24:20');
INSERT INTO `users` VALUES ('25', 'admin', '2', '7', 'alvin.golosino@bnsc.edu.ph', 'Leaving', '$2y$10$xEdeqM9lB.vxM4ASh2uDAeSr7qeU/uRcXrpKtJ28n/30lc19PFyJK', 'active', 'Alvin', 'Real', 'Golosino', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:11:58', '2026-03-10 13:28:38', NULL);
INSERT INTO `users` VALUES ('26', 'admin', '1', '9', 'alvin.golfsino@dbnsc.edu.ph', 'adsmin@admin.com', '$2y$10$pqi7s5TkC867z0FlUBS.Z.7xw60ssyMho2TGJX/XngW8diko/nkoC', 'active', 'Alvin', 'Real', 'Golosino', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:23:16', '2026-03-09 10:23:16', NULL);
INSERT INTO `users` VALUES ('27', 'admin', '6', '8', 'cute@gmail.com', 'cute', '$2y$10$28HsdWx/QIlv6QLCO1d5ae8Rh5SbCG7Crhkr9N/ci8UW.WVajC4Hq', 'archived', 'Cute', 'Cuter', 'Cutest', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:24:04', '2026-03-09 10:49:07', '2026-03-09 10:49:07');
INSERT INTO `users` VALUES ('28', 'admin', '2', '9', 'admin@admin.com', 'admiss@admin.com', '$2y$10$TuEKytbC9nNMuYQPCtMYzOMvH7RmHYSHLir.F65HRPsmnx/014WUe', 'active', 'Germinio', '', 'Vallente', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-09 10:39:21', '2026-03-09 10:49:25', NULL);
INSERT INTO `users` VALUES ('30', 'client', '16', NULL, 'alvin100golosino@gmail.com', 'Jera', '$2y$10$YWcwqnoUqQ.71CStaHTLeu56GaC2Mt4ewkyHpjy9gsJbzytlT6t3G', 'active', 'Jera', 'Golosino', 'Padillo', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-11 17:18:03', '2026-03-11 17:18:03', NULL);
INSERT INTO `users` VALUES ('31', 'client', '16', NULL, 'alvin100sgolosino@gmail.com', 'muring', '$2y$10$WwKWUHPK4aymp9A2D7zJse3amGsrl.O.YZw6z1UPhHtyB5Cnzs9A2', 'active', 'Cristine', 'Real', 'Muring', NULL, '', NULL, NULL, NULL, '0', '0', '2026-03-11 17:23:35', '2026-03-11 17:23:35', NULL);

SET FOREIGN_KEY_CHECKS=1;
