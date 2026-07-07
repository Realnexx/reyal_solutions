-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 07:02 AM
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
-- Database: `parish`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(190) NOT NULL,
  `body` text NOT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bec_zones`
--

CREATE TABLE `bec_zones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `code` varchar(40) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `catechism_attendance`
--

CREATE TABLE `catechism_attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `catechism_class_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `class_date` date NOT NULL,
  `status` enum('present','absent','excused') NOT NULL DEFAULT 'present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `catechism_classes`
--

CREATE TABLE `catechism_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `section` varchar(80) DEFAULT NULL,
  `schedule_text` varchar(190) DEFAULT NULL,
  `catechist_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `catechism_enrollments`
--

CREATE TABLE `catechism_enrollments` (
  `catechism_class_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_requests`
--

CREATE TABLE `certificate_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `certificate_type_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requested_by_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('submitted','processing','ready','released','cancelled') NOT NULL DEFAULT 'submitted',
  `fee_amount` decimal(12,2) DEFAULT NULL,
  `paid_status` enum('unpaid','paid','waived') NOT NULL DEFAULT 'unpaid',
  `released_at` datetime DEFAULT NULL,
  `file_media_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_types`
--

CREATE TABLE `certificate_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `donor_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `donor_name` varchar(190) DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `in_kind` tinyint(1) NOT NULL DEFAULT 0,
  `donated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `received_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donation_items`
--

CREATE TABLE `donation_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(190) NOT NULL,
  `quantity` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(40) DEFAULT NULL,
  `estimated_value` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donation_types`
--

CREATE TABLE `donation_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `venue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime DEFAULT NULL,
  `status` enum('draft','scheduled','cancelled','completed') NOT NULL DEFAULT 'scheduled',
  `organizer_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_attendance`
--

CREATE TABLE `event_attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guest_name` varchar(190) DEFAULT NULL,
  `attended_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_volunteers`
--

CREATE TABLE `event_volunteers` (
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `volunteer_id` bigint(20) UNSIGNED NOT NULL,
  `assignment_role` varchar(120) DEFAULT NULL,
  `hours_worked` decimal(6,2) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_entries`
--

CREATE TABLE `expense_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `spent_at` datetime NOT NULL DEFAULT current_timestamp(),
  `paid_to` varchar(190) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by_user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `families`
--

CREATE TABLE `families` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `family_name` varchar(120) NOT NULL,
  `address_line1` varchar(190) DEFAULT NULL,
  `address_line2` varchar(190) DEFAULT NULL,
  `barangay` varchar(120) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `province` varchar(120) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `purok_zone` varchar(80) DEFAULT NULL,
  `bec_zone_id` bigint(20) UNSIGNED DEFAULT NULL,
  `primary_contact_phone` varchar(32) DEFAULT NULL,
  `primary_contact_email` varchar(190) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_entries`
--

CREATE TABLE `feedback_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` enum('suggestion','bug','data','access','other') NOT NULL DEFAULT 'suggestion',
  `module` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `contact_email` varchar(190) DEFAULT NULL,
  `priority` enum('normal','high','urgent') NOT NULL DEFAULT 'normal',
  `status` enum('new','triaged','in_progress','resolved','closed') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery_albums`
--

CREATE TABLE `gallery_albums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `album_id` bigint(20) UNSIGNED NOT NULL,
  `media_id` bigint(20) UNSIGNED NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home_blessings`
--

CREATE TABLE `home_blessings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `family_id` bigint(20) UNSIGNED DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `blessed_at` datetime DEFAULT NULL,
  `priest_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income_categories`
--

CREATE TABLE `income_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income_entries`
--

CREATE TABLE `income_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_type` varchar(80) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `received_at` datetime NOT NULL DEFAULT current_timestamp(),
  `received_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `ip_address` varchar(64) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `succeeded` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mass_intentions`
--

CREATE TABLE `mass_intentions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mass_schedule_id` bigint(20) UNSIGNED NOT NULL,
  `intention_text` varchar(255) NOT NULL,
  `requested_by_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stipend_amount` decimal(12,2) DEFAULT NULL,
  `paid_status` enum('unpaid','paid','waived') NOT NULL DEFAULT 'unpaid',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mass_schedules`
--

CREATE TABLE `mass_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(190) DEFAULT NULL,
  `celebrant_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `venue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `start_at` datetime NOT NULL,
  `recurrence_rule` varchar(255) DEFAULT NULL,
  `status` enum('scheduled','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_assets`
--

CREATE TABLE `media_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `owner_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kind` enum('image','document','pdf','other') NOT NULL DEFAULT 'other',
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(190) DEFAULT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `size_bytes` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_code` varchar(40) DEFAULT NULL,
  `family_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bec_zone_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(80) NOT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `last_name` varchar(80) NOT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `sex` enum('male','female','other') DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `civil_status` enum('single','married','widowed','separated') DEFAULT NULL,
  `occupation` varchar(120) DEFAULT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `address_line1` varchar(190) DEFAULT NULL,
  `address_line2` varchar(190) DEFAULT NULL,
  `barangay` varchar(120) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `province` varchar(120) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive','migrated','deceased') NOT NULL DEFAULT 'active',
  `status_changed_at` datetime DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `member_relationships`
--

CREATE TABLE `member_relationships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `family_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `relationship` enum('head','spouse','child','parent','sibling','relative','other') NOT NULL DEFAULT 'other',
  `is_primary_contact` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ministries`
--

CREATE TABLE `ministries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ministry_members`
--

CREATE TABLE `ministry_members` (
  `ministry_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `role_title` varchar(120) DEFAULT NULL,
  `joined_at` date DEFAULT NULL,
  `left_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outreach_beneficiaries`
--

CREATE TABLE `outreach_beneficiaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(190) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outreach_distributions`
--

CREATE TABLE `outreach_distributions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `beneficiary_id` bigint(20) UNSIGNED NOT NULL,
  `distributed_at` datetime NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outreach_distribution_items`
--

CREATE TABLE `outreach_distribution_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `distribution_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(190) NOT NULL,
  `quantity` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outreach_projects`
--

CREATE TABLE `outreach_projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('draft','active','completed','archived') NOT NULL DEFAULT 'active',
  `created_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pastoral_visits`
--

CREATE TABLE `pastoral_visits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `family_id` bigint(20) UNSIGNED DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `visited_at` datetime DEFAULT NULL,
  `priest_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module` varchar(80) NOT NULL,
  `action` varchar(80) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prayer_requests`
--

CREATE TABLE `prayer_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requester_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requester_name` varchar(190) DEFAULT NULL,
  `intention` text NOT NULL,
  `status` enum('new','in_prayer','completed','archived') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receipt_no` varchar(80) NOT NULL,
  `payer_name` varchar(190) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `issued_at` datetime NOT NULL DEFAULT current_timestamp(),
  `issued_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_type` varchar(80) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_media_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `granted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_baptism_details`
--

CREATE TABLE `sacrament_baptism_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `birth_place` varchar(190) DEFAULT NULL,
  `father_name` varchar(190) DEFAULT NULL,
  `mother_name` varchar(190) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_blessing_details`
--

CREATE TABLE `sacrament_blessing_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `blessing_type` varchar(120) DEFAULT NULL,
  `location` varchar(190) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_certificates`
--

CREATE TABLE `sacrament_certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `certificate_no` varchar(80) NOT NULL,
  `file_media_id` bigint(20) UNSIGNED DEFAULT NULL,
  `issued_at` datetime DEFAULT NULL,
  `issued_by_user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_confirmation_details`
--

CREATE TABLE `sacrament_confirmation_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `confirmation_name` varchar(190) DEFAULT NULL,
  `catechism_class_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_first_communion_details`
--

CREATE TABLE `sacrament_first_communion_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `catechism_class_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_funeral_details`
--

CREATE TABLE `sacrament_funeral_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `deceased_name` varchar(190) DEFAULT NULL,
  `burial_place` varchar(190) DEFAULT NULL,
  `burial_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_marriage_details`
--

CREATE TABLE `sacrament_marriage_details` (
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `groom_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bride_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `canonical_interview_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_payments`
--

CREATE TABLE `sacrament_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_type` enum('donation','fee','stipend','other') NOT NULL DEFAULT 'fee',
  `paid_at` datetime DEFAULT NULL,
  `status` enum('unpaid','paid','waived','refunded') NOT NULL DEFAULT 'unpaid',
  `reference_no` varchar(80) DEFAULT NULL,
  `received_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_requests`
--

CREATE TABLE `sacrament_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_type_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requested_by_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `venue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `celebrant_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('draft','submitted','scheduled','completed','cancelled') NOT NULL DEFAULT 'submitted',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_request_requirements`
--

CREATE TABLE `sacrament_request_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `requirement_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('missing','submitted','verified','rejected') NOT NULL DEFAULT 'missing',
  `media_asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_requirements`
--

CREATE TABLE `sacrament_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_sponsors`
--

CREATE TABLE `sacrament_sponsors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_request_id` bigint(20) UNSIGNED NOT NULL,
  `sponsor_name` varchar(190) NOT NULL,
  `sponsor_member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `role_label` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_types`
--

CREATE TABLE `sacrament_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplies`
--

CREATE TABLE `supplies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `sku` varchar(80) DEFAULT NULL,
  `unit` varchar(40) DEFAULT NULL,
  `current_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reorder_level` decimal(12,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supply_movements`
--

CREATE TABLE `supply_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supply_id` bigint(20) UNSIGNED NOT NULL,
  `movement_type` enum('in','out','adjust') NOT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `reference_type` varchar(80) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `moved_at` datetime NOT NULL DEFAULT current_timestamp(),
  `moved_by_user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(120) NOT NULL,
  `value` text DEFAULT NULL,
  `value_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value_json`)),
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` enum('admin','staff','priest','volunteer','viewer') NOT NULL DEFAULT 'staff',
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
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime DEFAULT NULL,
  `ended_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_settings`
--

CREATE TABLE `user_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(120) NOT NULL,
  `value` text DEFAULT NULL,
  `value_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value_json`)),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_skills`
--

CREATE TABLE `volunteer_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_skill_map`
--

CREATE TABLE `volunteer_skill_map` (
  `volunteer_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `level` enum('beginner','intermediate','advanced') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ann_status` (`status`),
  ADD KEY `idx_ann_published` (`published_at`),
  ADD KEY `fk_ann_user` (`created_by_user_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_actor` (`actor_user_id`),
  ADD KEY `idx_audit_entity` (`entity_type`,`entity_id`),
  ADD KEY `idx_audit_time` (`created_at`);

--
-- Indexes for table `bec_zones`
--
ALTER TABLE `bec_zones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bec_zones_name` (`name`);

--
-- Indexes for table `catechism_attendance`
--
ALTER TABLE `catechism_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ca` (`catechism_class_id`,`member_id`,`class_date`),
  ADD KEY `fk_ca_member` (`member_id`);

--
-- Indexes for table `catechism_classes`
--
ALTER TABLE `catechism_classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cc_catechist` (`catechist_user_id`);

--
-- Indexes for table `catechism_enrollments`
--
ALTER TABLE `catechism_enrollments`
  ADD PRIMARY KEY (`catechism_class_id`,`member_id`),
  ADD KEY `fk_ce_member` (`member_id`);

--
-- Indexes for table `certificate_requests`
--
ALTER TABLE `certificate_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cert_req_status` (`status`),
  ADD KEY `fk_cr_type` (`certificate_type_id`),
  ADD KEY `fk_cr_member` (`member_id`),
  ADD KEY `fk_cr_requested_by` (`requested_by_member_id`),
  ADD KEY `fk_cr_file` (`file_media_id`);

--
-- Indexes for table `certificate_types`
--
ALTER TABLE `certificate_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_certificate_types_slug` (`slug`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_donations_date` (`donated_at`),
  ADD KEY `fk_don_type` (`donation_type_id`),
  ADD KEY `fk_don_member` (`donor_member_id`),
  ADD KEY `fk_don_received_by` (`received_by_user_id`);

--
-- Indexes for table `donation_items`
--
ALTER TABLE `donation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_di_donation` (`donation_id`);

--
-- Indexes for table `donation_types`
--
ALTER TABLE `donation_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_donation_types_name` (`name`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_events_dates` (`start_at`,`end_at`),
  ADD KEY `idx_events_status` (`status`),
  ADD KEY `fk_events_venue` (`venue_id`),
  ADD KEY `fk_events_organizer` (`organizer_user_id`);

--
-- Indexes for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_attendance_event` (`event_id`),
  ADD KEY `idx_event_attendance_member` (`member_id`);

--
-- Indexes for table `event_volunteers`
--
ALTER TABLE `event_volunteers`
  ADD PRIMARY KEY (`event_id`,`volunteer_id`),
  ADD KEY `fk_ev_volunteer` (`volunteer_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_expense_categories_name` (`name`);

--
-- Indexes for table `expense_entries`
--
ALTER TABLE `expense_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_expense_spent` (`spent_at`),
  ADD KEY `fk_exp_cat` (`category_id`),
  ADD KEY `fk_exp_created_by` (`created_by_user_id`);

--
-- Indexes for table `families`
--
ALTER TABLE `families`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_families_bec` (`bec_zone_id`),
  ADD KEY `idx_families_name` (`family_name`);

--
-- Indexes for table `feedback_entries`
--
ALTER TABLE `feedback_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_feedback_user` (`user_id`),
  ADD KEY `idx_feedback_status` (`status`),
  ADD KEY `idx_feedback_created` (`created_at`);

--
-- Indexes for table `gallery_albums`
--
ALTER TABLE `gallery_albums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_album_user` (`created_by_user_id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`album_id`,`media_id`),
  ADD KEY `fk_gi_media` (`media_id`);

--
-- Indexes for table `home_blessings`
--
ALTER TABLE `home_blessings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hb_family` (`family_id`),
  ADD KEY `fk_hb_priest` (`priest_user_id`);

--
-- Indexes for table `income_categories`
--
ALTER TABLE `income_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_income_categories_name` (`name`);

--
-- Indexes for table `income_entries`
--
ALTER TABLE `income_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_income_received` (`received_at`),
  ADD KEY `idx_income_ref` (`reference_type`,`reference_id`),
  ADD KEY `fk_income_cat` (`category_id`),
  ADD KEY `fk_income_received_by` (`received_by_user_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_attempts_email` (`email`),
  ADD KEY `idx_login_attempts_ip` (`ip_address`),
  ADD KEY `idx_login_attempts_time` (`attempted_at`);

--
-- Indexes for table `mass_intentions`
--
ALTER TABLE `mass_intentions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_intentions_mass` (`mass_schedule_id`),
  ADD KEY `fk_intentions_member` (`requested_by_member_id`);

--
-- Indexes for table `mass_schedules`
--
ALTER TABLE `mass_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mass_start` (`start_at`),
  ADD KEY `fk_mass_celebrant` (`celebrant_user_id`),
  ADD KEY `fk_mass_venue` (`venue_id`);

--
-- Indexes for table `media_assets`
--
ALTER TABLE `media_assets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_media_owner_user` (`owner_user_id`),
  ADD KEY `idx_media_owner_member` (`owner_member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_members_code` (`member_code`),
  ADD KEY `idx_members_family` (`family_id`),
  ADD KEY `idx_members_bec` (`bec_zone_id`),
  ADD KEY `idx_members_name` (`last_name`,`first_name`),
  ADD KEY `idx_members_status` (`status`);

--
-- Indexes for table `member_relationships`
--
ALTER TABLE `member_relationships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_family_member` (`family_id`,`member_id`),
  ADD KEY `idx_member_relationships_member` (`member_id`);

--
-- Indexes for table `ministries`
--
ALTER TABLE `ministries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ministries_name` (`name`),
  ADD KEY `idx_ministries_status` (`status`);

--
-- Indexes for table `ministry_members`
--
ALTER TABLE `ministry_members`
  ADD PRIMARY KEY (`ministry_id`,`member_id`),
  ADD KEY `idx_ministry_members_member` (`member_id`);

--
-- Indexes for table `outreach_beneficiaries`
--
ALTER TABLE `outreach_beneficiaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ob_project` (`project_id`),
  ADD KEY `fk_ob_member` (`member_id`);

--
-- Indexes for table `outreach_distributions`
--
ALTER TABLE `outreach_distributions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_od_project` (`project_id`),
  ADD KEY `fk_od_beneficiary` (`beneficiary_id`);

--
-- Indexes for table `outreach_distribution_items`
--
ALTER TABLE `outreach_distribution_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_odi_distribution` (`distribution_id`);

--
-- Indexes for table `outreach_projects`
--
ALTER TABLE `outreach_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_op_user` (`created_by_user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_password_resets_user` (`user_id`),
  ADD KEY `idx_password_resets_expires` (`expires_at`);

--
-- Indexes for table `pastoral_visits`
--
ALTER TABLE `pastoral_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pv_sched` (`scheduled_at`),
  ADD KEY `fk_pv_member` (`member_id`),
  ADD KEY `fk_pv_family` (`family_id`),
  ADD KEY `fk_pv_priest` (`priest_user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_permissions_slug` (`slug`),
  ADD KEY `idx_permissions_module` (`module`);

--
-- Indexes for table `prayer_requests`
--
ALTER TABLE `prayer_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_prayer_status` (`status`),
  ADD KEY `fk_prayer_member` (`requester_member_id`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_receipts_no` (`receipt_no`),
  ADD KEY `idx_receipts_ref` (`reference_type`,`reference_id`),
  ADD KEY `fk_receipts_issued_by` (`issued_by_user_id`),
  ADD KEY `fk_receipts_file` (`file_media_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_slug` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_perm` (`permission_id`);

--
-- Indexes for table `sacrament_baptism_details`
--
ALTER TABLE `sacrament_baptism_details`
  ADD PRIMARY KEY (`sacrament_request_id`);

--
-- Indexes for table `sacrament_blessing_details`
--
ALTER TABLE `sacrament_blessing_details`
  ADD PRIMARY KEY (`sacrament_request_id`);

--
-- Indexes for table `sacrament_certificates`
--
ALTER TABLE `sacrament_certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sc_cert_no` (`certificate_no`),
  ADD KEY `idx_sc_request` (`sacrament_request_id`),
  ADD KEY `fk_sc_file` (`file_media_id`),
  ADD KEY `fk_sc_issued_by` (`issued_by_user_id`);

--
-- Indexes for table `sacrament_confirmation_details`
--
ALTER TABLE `sacrament_confirmation_details`
  ADD PRIMARY KEY (`sacrament_request_id`);

--
-- Indexes for table `sacrament_first_communion_details`
--
ALTER TABLE `sacrament_first_communion_details`
  ADD PRIMARY KEY (`sacrament_request_id`);

--
-- Indexes for table `sacrament_funeral_details`
--
ALTER TABLE `sacrament_funeral_details`
  ADD PRIMARY KEY (`sacrament_request_id`);

--
-- Indexes for table `sacrament_marriage_details`
--
ALTER TABLE `sacrament_marriage_details`
  ADD PRIMARY KEY (`sacrament_request_id`),
  ADD KEY `fk_smd_groom` (`groom_member_id`),
  ADD KEY `fk_smd_bride` (`bride_member_id`);

--
-- Indexes for table `sacrament_payments`
--
ALTER TABLE `sacrament_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sp_request` (`sacrament_request_id`),
  ADD KEY `fk_sp_received_by` (`received_by_user_id`);

--
-- Indexes for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sr_type` (`sacrament_type_id`),
  ADD KEY `idx_sr_status` (`status`),
  ADD KEY `idx_sr_sched` (`scheduled_at`),
  ADD KEY `fk_sr_member` (`member_id`),
  ADD KEY `fk_sr_req_by` (`requested_by_member_id`),
  ADD KEY `fk_sr_venue` (`venue_id`),
  ADD KEY `fk_sr_celebrant` (`celebrant_user_id`);

--
-- Indexes for table `sacrament_request_requirements`
--
ALTER TABLE `sacrament_request_requirements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_srr` (`sacrament_request_id`,`requirement_id`),
  ADD KEY `fk_srr_req` (`requirement_id`),
  ADD KEY `fk_srr_media` (`media_asset_id`);

--
-- Indexes for table `sacrament_requirements`
--
ALTER TABLE `sacrament_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_req_type` (`sacrament_type_id`);

--
-- Indexes for table `sacrament_sponsors`
--
ALTER TABLE `sacrament_sponsors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ss_request` (`sacrament_request_id`),
  ADD KEY `fk_ss_member` (`sponsor_member_id`);

--
-- Indexes for table `sacrament_types`
--
ALTER TABLE `sacrament_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sacrament_types_slug` (`slug`);

--
-- Indexes for table `supplies`
--
ALTER TABLE `supplies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_supplies_name` (`name`),
  ADD UNIQUE KEY `uq_supplies_sku` (`sku`);

--
-- Indexes for table `supply_movements`
--
ALTER TABLE `supply_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sm_supply` (`supply_id`),
  ADD KEY `idx_sm_time` (`moved_at`),
  ADD KEY `fk_sm_user` (`moved_by_user_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_system_settings_key` (`key`),
  ADD KEY `fk_system_settings_user` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD KEY `idx_users_status` (`status`),
  ADD KEY `idx_users_type` (`user_type`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `idx_user_roles_role` (`role_id`),
  ADD KEY `fk_ur_assigned_by` (`assigned_by`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_sessions_sid` (`session_id`),
  ADD KEY `idx_user_sessions_user` (`user_id`),
  ADD KEY `idx_user_sessions_last_seen` (`last_seen_at`);

--
-- Indexes for table `user_settings`
--
ALTER TABLE `user_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_settings` (`user_id`,`key`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_venues_name` (`name`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_volunteers_member` (`member_id`),
  ADD UNIQUE KEY `uq_volunteers_user` (`user_id`),
  ADD KEY `idx_volunteers_status` (`status`),
  ADD KEY `fk_vol_approved_by` (`approved_by`);

--
-- Indexes for table `volunteer_skills`
--
ALTER TABLE `volunteer_skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_volunteer_skills_name` (`name`);

--
-- Indexes for table `volunteer_skill_map`
--
ALTER TABLE `volunteer_skill_map`
  ADD PRIMARY KEY (`volunteer_id`,`skill_id`),
  ADD KEY `fk_vsm_skill` (`skill_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bec_zones`
--
ALTER TABLE `bec_zones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `catechism_attendance`
--
ALTER TABLE `catechism_attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `catechism_classes`
--
ALTER TABLE `catechism_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificate_requests`
--
ALTER TABLE `certificate_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificate_types`
--
ALTER TABLE `certificate_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donation_items`
--
ALTER TABLE `donation_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donation_types`
--
ALTER TABLE `donation_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_attendance`
--
ALTER TABLE `event_attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_entries`
--
ALTER TABLE `expense_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `families`
--
ALTER TABLE `families`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback_entries`
--
ALTER TABLE `feedback_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery_albums`
--
ALTER TABLE `gallery_albums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_blessings`
--
ALTER TABLE `home_blessings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `income_categories`
--
ALTER TABLE `income_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `income_entries`
--
ALTER TABLE `income_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mass_intentions`
--
ALTER TABLE `mass_intentions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mass_schedules`
--
ALTER TABLE `mass_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_assets`
--
ALTER TABLE `media_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `member_relationships`
--
ALTER TABLE `member_relationships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ministries`
--
ALTER TABLE `ministries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outreach_beneficiaries`
--
ALTER TABLE `outreach_beneficiaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outreach_distributions`
--
ALTER TABLE `outreach_distributions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outreach_distribution_items`
--
ALTER TABLE `outreach_distribution_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outreach_projects`
--
ALTER TABLE `outreach_projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pastoral_visits`
--
ALTER TABLE `pastoral_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prayer_requests`
--
ALTER TABLE `prayer_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_certificates`
--
ALTER TABLE `sacrament_certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_payments`
--
ALTER TABLE `sacrament_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_request_requirements`
--
ALTER TABLE `sacrament_request_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_requirements`
--
ALTER TABLE `sacrament_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_sponsors`
--
ALTER TABLE `sacrament_sponsors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sacrament_types`
--
ALTER TABLE `sacrament_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplies`
--
ALTER TABLE `supplies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supply_movements`
--
ALTER TABLE `supply_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_settings`
--
ALTER TABLE `user_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteer_skills`
--
ALTER TABLE `volunteer_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_ann_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `catechism_attendance`
--
ALTER TABLE `catechism_attendance`
  ADD CONSTRAINT `fk_ca_class` FOREIGN KEY (`catechism_class_id`) REFERENCES `catechism_classes` (`id`),
  ADD CONSTRAINT `fk_ca_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `catechism_classes`
--
ALTER TABLE `catechism_classes`
  ADD CONSTRAINT `fk_cc_catechist` FOREIGN KEY (`catechist_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `catechism_enrollments`
--
ALTER TABLE `catechism_enrollments`
  ADD CONSTRAINT `fk_ce_class` FOREIGN KEY (`catechism_class_id`) REFERENCES `catechism_classes` (`id`),
  ADD CONSTRAINT `fk_ce_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `certificate_requests`
--
ALTER TABLE `certificate_requests`
  ADD CONSTRAINT `fk_cr_file` FOREIGN KEY (`file_media_id`) REFERENCES `media_assets` (`id`),
  ADD CONSTRAINT `fk_cr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_cr_requested_by` FOREIGN KEY (`requested_by_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_cr_type` FOREIGN KEY (`certificate_type_id`) REFERENCES `certificate_types` (`id`);

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `fk_don_member` FOREIGN KEY (`donor_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_don_received_by` FOREIGN KEY (`received_by_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_don_type` FOREIGN KEY (`donation_type_id`) REFERENCES `donation_types` (`id`);

--
-- Constraints for table `donation_items`
--
ALTER TABLE `donation_items`
  ADD CONSTRAINT `fk_di_donation` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_organizer` FOREIGN KEY (`organizer_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_events_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`);

--
-- Constraints for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD CONSTRAINT `fk_ea_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `fk_ea_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `event_volunteers`
--
ALTER TABLE `event_volunteers`
  ADD CONSTRAINT `fk_ev_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `fk_ev_volunteer` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`);

--
-- Constraints for table `expense_entries`
--
ALTER TABLE `expense_entries`
  ADD CONSTRAINT `fk_exp_cat` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`),
  ADD CONSTRAINT `fk_exp_created_by` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `families`
--
ALTER TABLE `families`
  ADD CONSTRAINT `fk_families_bec` FOREIGN KEY (`bec_zone_id`) REFERENCES `bec_zones` (`id`);

--
-- Constraints for table `feedback_entries`
--
ALTER TABLE `feedback_entries`
  ADD CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `gallery_albums`
--
ALTER TABLE `gallery_albums`
  ADD CONSTRAINT `fk_album_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD CONSTRAINT `fk_gi_album` FOREIGN KEY (`album_id`) REFERENCES `gallery_albums` (`id`),
  ADD CONSTRAINT `fk_gi_media` FOREIGN KEY (`media_id`) REFERENCES `media_assets` (`id`);

--
-- Constraints for table `home_blessings`
--
ALTER TABLE `home_blessings`
  ADD CONSTRAINT `fk_hb_family` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`),
  ADD CONSTRAINT `fk_hb_priest` FOREIGN KEY (`priest_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `income_entries`
--
ALTER TABLE `income_entries`
  ADD CONSTRAINT `fk_income_cat` FOREIGN KEY (`category_id`) REFERENCES `income_categories` (`id`),
  ADD CONSTRAINT `fk_income_received_by` FOREIGN KEY (`received_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `mass_intentions`
--
ALTER TABLE `mass_intentions`
  ADD CONSTRAINT `fk_intentions_mass` FOREIGN KEY (`mass_schedule_id`) REFERENCES `mass_schedules` (`id`),
  ADD CONSTRAINT `fk_intentions_member` FOREIGN KEY (`requested_by_member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `mass_schedules`
--
ALTER TABLE `mass_schedules`
  ADD CONSTRAINT `fk_mass_celebrant` FOREIGN KEY (`celebrant_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_mass_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`);

--
-- Constraints for table `media_assets`
--
ALTER TABLE `media_assets`
  ADD CONSTRAINT `fk_media_owner_member` FOREIGN KEY (`owner_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_media_owner_user` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `fk_members_bec` FOREIGN KEY (`bec_zone_id`) REFERENCES `bec_zones` (`id`),
  ADD CONSTRAINT `fk_members_family` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`);

--
-- Constraints for table `member_relationships`
--
ALTER TABLE `member_relationships`
  ADD CONSTRAINT `fk_mr_family` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`),
  ADD CONSTRAINT `fk_mr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `ministry_members`
--
ALTER TABLE `ministry_members`
  ADD CONSTRAINT `fk_mm_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_mm_ministry` FOREIGN KEY (`ministry_id`) REFERENCES `ministries` (`id`);

--
-- Constraints for table `outreach_beneficiaries`
--
ALTER TABLE `outreach_beneficiaries`
  ADD CONSTRAINT `fk_ob_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_ob_project` FOREIGN KEY (`project_id`) REFERENCES `outreach_projects` (`id`);

--
-- Constraints for table `outreach_distributions`
--
ALTER TABLE `outreach_distributions`
  ADD CONSTRAINT `fk_od_beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `outreach_beneficiaries` (`id`),
  ADD CONSTRAINT `fk_od_project` FOREIGN KEY (`project_id`) REFERENCES `outreach_projects` (`id`);

--
-- Constraints for table `outreach_distribution_items`
--
ALTER TABLE `outreach_distribution_items`
  ADD CONSTRAINT `fk_odi_distribution` FOREIGN KEY (`distribution_id`) REFERENCES `outreach_distributions` (`id`);

--
-- Constraints for table `outreach_projects`
--
ALTER TABLE `outreach_projects`
  ADD CONSTRAINT `fk_op_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pastoral_visits`
--
ALTER TABLE `pastoral_visits`
  ADD CONSTRAINT `fk_pv_family` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`),
  ADD CONSTRAINT `fk_pv_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_pv_priest` FOREIGN KEY (`priest_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `prayer_requests`
--
ALTER TABLE `prayer_requests`
  ADD CONSTRAINT `fk_prayer_member` FOREIGN KEY (`requester_member_id`) REFERENCES `members` (`id`);

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `fk_receipts_file` FOREIGN KEY (`file_media_id`) REFERENCES `media_assets` (`id`),
  ADD CONSTRAINT `fk_receipts_issued_by` FOREIGN KEY (`issued_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `sacrament_baptism_details`
--
ALTER TABLE `sacrament_baptism_details`
  ADD CONSTRAINT `fk_sbd_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_blessing_details`
--
ALTER TABLE `sacrament_blessing_details`
  ADD CONSTRAINT `fk_sbl_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_certificates`
--
ALTER TABLE `sacrament_certificates`
  ADD CONSTRAINT `fk_sc_file` FOREIGN KEY (`file_media_id`) REFERENCES `media_assets` (`id`),
  ADD CONSTRAINT `fk_sc_issued_by` FOREIGN KEY (`issued_by_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_sc_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_confirmation_details`
--
ALTER TABLE `sacrament_confirmation_details`
  ADD CONSTRAINT `fk_scd_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_first_communion_details`
--
ALTER TABLE `sacrament_first_communion_details`
  ADD CONSTRAINT `fk_sfcd_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_funeral_details`
--
ALTER TABLE `sacrament_funeral_details`
  ADD CONSTRAINT `fk_sfd_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_marriage_details`
--
ALTER TABLE `sacrament_marriage_details`
  ADD CONSTRAINT `fk_smd_bride` FOREIGN KEY (`bride_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_smd_groom` FOREIGN KEY (`groom_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_smd_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_payments`
--
ALTER TABLE `sacrament_payments`
  ADD CONSTRAINT `fk_sp_received_by` FOREIGN KEY (`received_by_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_sp_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_requests`
--
ALTER TABLE `sacrament_requests`
  ADD CONSTRAINT `fk_sr_celebrant` FOREIGN KEY (`celebrant_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_sr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_sr_req_by` FOREIGN KEY (`requested_by_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_sr_type` FOREIGN KEY (`sacrament_type_id`) REFERENCES `sacrament_types` (`id`),
  ADD CONSTRAINT `fk_sr_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`);

--
-- Constraints for table `sacrament_request_requirements`
--
ALTER TABLE `sacrament_request_requirements`
  ADD CONSTRAINT `fk_srr_media` FOREIGN KEY (`media_asset_id`) REFERENCES `media_assets` (`id`),
  ADD CONSTRAINT `fk_srr_req` FOREIGN KEY (`requirement_id`) REFERENCES `sacrament_requirements` (`id`),
  ADD CONSTRAINT `fk_srr_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `sacrament_requirements`
--
ALTER TABLE `sacrament_requirements`
  ADD CONSTRAINT `fk_req_type` FOREIGN KEY (`sacrament_type_id`) REFERENCES `sacrament_types` (`id`);

--
-- Constraints for table `sacrament_sponsors`
--
ALTER TABLE `sacrament_sponsors`
  ADD CONSTRAINT `fk_ss_member` FOREIGN KEY (`sponsor_member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_ss_request` FOREIGN KEY (`sacrament_request_id`) REFERENCES `sacrament_requests` (`id`);

--
-- Constraints for table `supply_movements`
--
ALTER TABLE `supply_movements`
  ADD CONSTRAINT `fk_sm_supply` FOREIGN KEY (`supply_id`) REFERENCES `supplies` (`id`),
  ADD CONSTRAINT `fk_sm_user` FOREIGN KEY (`moved_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `fk_system_settings_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `fk_ur_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_ur_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `fk_ur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `fk_us_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_settings`
--
ALTER TABLE `user_settings`
  ADD CONSTRAINT `fk_user_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD CONSTRAINT `fk_vol_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_vol_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `fk_vol_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `volunteer_skill_map`
--
ALTER TABLE `volunteer_skill_map`
  ADD CONSTRAINT `fk_vsm_skill` FOREIGN KEY (`skill_id`) REFERENCES `volunteer_skills` (`id`),
  ADD CONSTRAINT `fk_vsm_volunteer` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
