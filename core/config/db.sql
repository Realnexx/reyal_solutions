-- =========================================================
-- Parish Management System - Proposed Complete Schema
-- MySQL 8+ / MariaDB 10.4+ (InnoDB, utf8mb4)
-- =========================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- =========================================================
-- 0) CORE: users, auth, RBAC, settings, audit
-- =========================================================

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_type ENUM('admin','staff','priest','volunteer','viewer') NOT NULL DEFAULT 'staff',
  email VARCHAR(190) NOT NULL,
  username VARCHAR(64) NULL,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive','suspended','archived') NOT NULL DEFAULT 'active',
  first_name VARCHAR(80) NULL,
  middle_name VARCHAR(80) NULL,
  last_name VARCHAR(80) NULL,
  display_name VARCHAR(160) NULL,
  phone VARCHAR(32) NULL,
  avatar_path VARCHAR(255) NULL,

  last_login_at DATETIME NULL,
  email_verified_at DATETIME NULL,

  require_password_change TINYINT(1) NOT NULL DEFAULT 0,
  two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,

  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_username (username),
  KEY idx_users_status (status),
  KEY idx_users_type (user_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE roles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(80) NOT NULL,
  description VARCHAR(255) NULL,
  is_system TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permissions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  module VARCHAR(80) NOT NULL,           -- e.g. 'members', 'donations', 'events'
  action VARCHAR(80) NOT NULL,           -- e.g. 'view', 'create', 'edit', 'delete', 'approve'
  slug VARCHAR(170) NOT NULL,            -- e.g. 'members.view'
  description VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_permissions_slug (slug),
  KEY idx_permissions_module (module)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE role_permissions (
  role_id BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  granted TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id),
  CONSTRAINT fk_rp_perm FOREIGN KEY (permission_id) REFERENCES permissions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_roles (
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  assigned_by BIGINT UNSIGNED NULL,
  PRIMARY KEY (user_id, role_id),
  KEY idx_user_roles_role (role_id),
  CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id),
  CONSTRAINT fk_ur_assigned_by FOREIGN KEY (assigned_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  ip_address VARCHAR(64) NOT NULL,
  user_agent VARCHAR(255) NULL,
  succeeded TINYINT(1) NOT NULL DEFAULT 0,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_login_attempts_email (email),
  KEY idx_login_attempts_ip (ip_address),
  KEY idx_login_attempts_time (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_resets (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  token_hash VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_password_resets_user (user_id),
  KEY idx_password_resets_expires (expires_at),
  CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_sessions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  session_id VARCHAR(128) NOT NULL,
  ip_address VARCHAR(64) NULL,
  user_agent VARCHAR(255) NULL,
  started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_seen_at DATETIME NULL,
  ended_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_sessions_sid (session_id),
  KEY idx_user_sessions_user (user_id),
  KEY idx_user_sessions_last_seen (last_seen_at),
  CONSTRAINT fk_us_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  actor_user_id BIGINT UNSIGNED NULL,
  action VARCHAR(80) NOT NULL,         -- e.g. 'create','update','delete','approve','login','logout'
  entity_type VARCHAR(80) NULL,        -- e.g. 'member','donation'
  entity_id BIGINT UNSIGNED NULL,
  summary VARCHAR(255) NULL,
  meta JSON NULL,
  ip_address VARCHAR(64) NULL,
  user_agent VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_actor (actor_user_id),
  KEY idx_audit_entity (entity_type, entity_id),
  KEY idx_audit_time (created_at),
  CONSTRAINT fk_audit_actor FOREIGN KEY (actor_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE system_settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(120) NOT NULL,
  `value` TEXT NULL,
  value_json JSON NULL,
  updated_by BIGINT UNSIGNED NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_system_settings_key (`key`),
  CONSTRAINT fk_system_settings_user FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  `key` VARCHAR(120) NOT NULL,
  `value` TEXT NULL,
  value_json JSON NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_settings (user_id, `key`),
  CONSTRAINT fk_user_settings_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE feedback_entries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  category ENUM('suggestion','bug','data','access','other') NOT NULL DEFAULT 'suggestion',
  module VARCHAR(120) NULL,
  message TEXT NOT NULL,
  contact_email VARCHAR(190) NULL,
  priority ENUM('normal','high','urgent') NOT NULL DEFAULT 'normal',
  status ENUM('new','triaged','in_progress','resolved','closed') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_feedback_user (user_id),
  KEY idx_feedback_status (status),
  KEY idx_feedback_created (created_at),
  CONSTRAINT fk_feedback_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 1) PARISHIONERS: members, families, BEC, attachments
-- =========================================================

CREATE TABLE bec_zones (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  code VARCHAR(40) NULL,
  description VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bec_zones_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE families (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  family_name VARCHAR(120) NOT NULL,
  address_line1 VARCHAR(190) NULL,
  address_line2 VARCHAR(190) NULL,
  barangay VARCHAR(120) NULL,
  city VARCHAR(120) NULL,
  province VARCHAR(120) NULL,
  postal_code VARCHAR(20) NULL,
  purok_zone VARCHAR(80) NULL,
  bec_zone_id BIGINT UNSIGNED NULL,
  primary_contact_phone VARCHAR(32) NULL,
  primary_contact_email VARCHAR(190) NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_families_bec (bec_zone_id),
  KEY idx_families_name (family_name),
  CONSTRAINT fk_families_bec FOREIGN KEY (bec_zone_id) REFERENCES bec_zones(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE members (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  member_code VARCHAR(40) NULL,           -- for QR/member ID
  family_id BIGINT UNSIGNED NULL,
  bec_zone_id BIGINT UNSIGNED NULL,

  first_name VARCHAR(80) NOT NULL,
  middle_name VARCHAR(80) NULL,
  last_name VARCHAR(80) NOT NULL,
  suffix VARCHAR(20) NULL,
  sex ENUM('male','female','other') NULL,
  birth_date DATE NULL,
  civil_status ENUM('single','married','widowed','separated') NULL,
  occupation VARCHAR(120) NULL,
  phone VARCHAR(32) NULL,
  email VARCHAR(190) NULL,

  address_line1 VARCHAR(190) NULL,
  address_line2 VARCHAR(190) NULL,
  barangay VARCHAR(120) NULL,
  city VARCHAR(120) NULL,
  province VARCHAR(120) NULL,
  postal_code VARCHAR(20) NULL,

  status ENUM('active','inactive','migrated','deceased') NOT NULL DEFAULT 'active',
  status_changed_at DATETIME NULL,

  photo_path VARCHAR(255) NULL,
  notes TEXT NULL,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,

  PRIMARY KEY (id),
  UNIQUE KEY uq_members_code (member_code),
  KEY idx_members_family (family_id),
  KEY idx_members_bec (bec_zone_id),
  KEY idx_members_name (last_name, first_name),
  KEY idx_members_status (status),
  CONSTRAINT fk_members_family FOREIGN KEY (family_id) REFERENCES families(id),
  CONSTRAINT fk_members_bec FOREIGN KEY (bec_zone_id) REFERENCES bec_zones(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE member_relationships (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  family_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NOT NULL,
  relationship ENUM('head','spouse','child','parent','sibling','relative','other') NOT NULL DEFAULT 'other',
  is_primary_contact TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_family_member (family_id, member_id),
  KEY idx_member_relationships_member (member_id),
  CONSTRAINT fk_mr_family FOREIGN KEY (family_id) REFERENCES families(id),
  CONSTRAINT fk_mr_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE media_assets (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  owner_user_id BIGINT UNSIGNED NULL,
  owner_member_id BIGINT UNSIGNED NULL,
  kind ENUM('image','document','pdf','other') NOT NULL DEFAULT 'other',
  file_path VARCHAR(255) NOT NULL,
  original_name VARCHAR(190) NULL,
  mime_type VARCHAR(120) NULL,
  size_bytes BIGINT UNSIGNED NULL,
  meta JSON NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_media_owner_user (owner_user_id),
  KEY idx_media_owner_member (owner_member_id),
  CONSTRAINT fk_media_owner_user FOREIGN KEY (owner_user_id) REFERENCES users(id),
  CONSTRAINT fk_media_owner_member FOREIGN KEY (owner_member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 2) MINISTRIES & VOLUNTEERS
-- =========================================================

CREATE TABLE ministries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ministries_name (name),
  KEY idx_ministries_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ministry_members (
  ministry_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NOT NULL,
  role_title VARCHAR(120) NULL, -- e.g. coordinator/officer/member
  joined_at DATE NULL,
  left_at DATE NULL,
  PRIMARY KEY (ministry_id, member_id),
  KEY idx_ministry_members_member (member_id),
  CONSTRAINT fk_mm_ministry FOREIGN KEY (ministry_id) REFERENCES ministries(id),
  CONSTRAINT fk_mm_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE volunteers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  member_id BIGINT UNSIGNED NULL,   -- volunteer may map to a parish member
  user_id BIGINT UNSIGNED NULL,     -- or a system account
  status ENUM('pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
  approved_by BIGINT UNSIGNED NULL,
  approved_at DATETIME NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_volunteers_member (member_id),
  UNIQUE KEY uq_volunteers_user (user_id),
  KEY idx_volunteers_status (status),
  CONSTRAINT fk_vol_member FOREIGN KEY (member_id) REFERENCES members(id),
  CONSTRAINT fk_vol_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_vol_approved_by FOREIGN KEY (approved_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE volunteer_skills (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_volunteer_skills_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE volunteer_skill_map (
  volunteer_id BIGINT UNSIGNED NOT NULL,
  skill_id BIGINT UNSIGNED NOT NULL,
  level ENUM('beginner','intermediate','advanced') NULL,
  PRIMARY KEY (volunteer_id, skill_id),
  CONSTRAINT fk_vsm_volunteer FOREIGN KEY (volunteer_id) REFERENCES volunteers(id),
  CONSTRAINT fk_vsm_skill FOREIGN KEY (skill_id) REFERENCES volunteer_skills(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 3) EVENTS, CALENDAR, MASS SCHEDULE
-- =========================================================

CREATE TABLE venues (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  address VARCHAR(255) NULL,
  notes TEXT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_venues_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(190) NOT NULL,
  description TEXT NULL,
  venue_id BIGINT UNSIGNED NULL,
  start_at DATETIME NOT NULL,
  end_at DATETIME NULL,
  status ENUM('draft','scheduled','cancelled','completed') NOT NULL DEFAULT 'scheduled',
  organizer_user_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_events_dates (start_at, end_at),
  KEY idx_events_status (status),
  CONSTRAINT fk_events_venue FOREIGN KEY (venue_id) REFERENCES venues(id),
  CONSTRAINT fk_events_organizer FOREIGN KEY (organizer_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE event_volunteers (
  event_id BIGINT UNSIGNED NOT NULL,
  volunteer_id BIGINT UNSIGNED NOT NULL,
  assignment_role VARCHAR(120) NULL,
  hours_worked DECIMAL(6,2) NULL,
  notes TEXT NULL,
  PRIMARY KEY (event_id, volunteer_id),
  CONSTRAINT fk_ev_event FOREIGN KEY (event_id) REFERENCES events(id),
  CONSTRAINT fk_ev_volunteer FOREIGN KEY (volunteer_id) REFERENCES volunteers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE event_attendance (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  event_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NULL,
  guest_name VARCHAR(190) NULL,
  attended_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_event_attendance_event (event_id),
  KEY idx_event_attendance_member (member_id),
  CONSTRAINT fk_ea_event FOREIGN KEY (event_id) REFERENCES events(id),
  CONSTRAINT fk_ea_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mass_schedules (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(190) NULL,                -- e.g. "Sunday Mass"
  celebrant_user_id BIGINT UNSIGNED NULL, -- priest user
  venue_id BIGINT UNSIGNED NULL,
  start_at DATETIME NOT NULL,
  recurrence_rule VARCHAR(255) NULL,      -- optional RRULE-like string
  status ENUM('scheduled','cancelled') NOT NULL DEFAULT 'scheduled',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mass_start (start_at),
  CONSTRAINT fk_mass_celebrant FOREIGN KEY (celebrant_user_id) REFERENCES users(id),
  CONSTRAINT fk_mass_venue FOREIGN KEY (venue_id) REFERENCES venues(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mass_intentions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  mass_schedule_id BIGINT UNSIGNED NOT NULL,
  intention_text VARCHAR(255) NOT NULL,
  requested_by_member_id BIGINT UNSIGNED NULL,
  stipend_amount DECIMAL(12,2) NULL,
  paid_status ENUM('unpaid','paid','waived') NOT NULL DEFAULT 'unpaid',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_intentions_mass (mass_schedule_id),
  CONSTRAINT fk_intentions_mass FOREIGN KEY (mass_schedule_id) REFERENCES mass_schedules(id),
  CONSTRAINT fk_intentions_member FOREIGN KEY (requested_by_member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 4) SACRAMENTS (Baptism, First Communion, Confirmation, Marriage, Funeral, Blessings)
-- =========================================================

CREATE TABLE sacrament_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,           -- Baptism, etc
  slug VARCHAR(80) NOT NULL,           -- baptism, etc
  active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sacrament_types_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_type_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NULL,           -- main person receiving sacrament
  requested_by_member_id BIGINT UNSIGNED NULL,
  scheduled_at DATETIME NULL,
  venue_id BIGINT UNSIGNED NULL,
  celebrant_user_id BIGINT UNSIGNED NULL,   -- priest/celebrant
  status ENUM('draft','submitted','scheduled','completed','cancelled') NOT NULL DEFAULT 'submitted',
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sr_type (sacrament_type_id),
  KEY idx_sr_status (status),
  KEY idx_sr_sched (scheduled_at),
  CONSTRAINT fk_sr_type FOREIGN KEY (sacrament_type_id) REFERENCES sacrament_types(id),
  CONSTRAINT fk_sr_member FOREIGN KEY (member_id) REFERENCES members(id),
  CONSTRAINT fk_sr_req_by FOREIGN KEY (requested_by_member_id) REFERENCES members(id),
  CONSTRAINT fk_sr_venue FOREIGN KEY (venue_id) REFERENCES venues(id),
  CONSTRAINT fk_sr_celebrant FOREIGN KEY (celebrant_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_sponsors (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  sponsor_name VARCHAR(190) NOT NULL,
  sponsor_member_id BIGINT UNSIGNED NULL,
  role_label VARCHAR(80) NULL, -- godparent/witness/etc
  PRIMARY KEY (id),
  KEY idx_ss_request (sacrament_request_id),
  CONSTRAINT fk_ss_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id),
  CONSTRAINT fk_ss_member FOREIGN KEY (sponsor_member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_requirements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_type_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,          -- e.g. Birth certificate
  is_required TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_req_type (sacrament_type_id),
  CONSTRAINT fk_req_type FOREIGN KEY (sacrament_type_id) REFERENCES sacrament_types(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_request_requirements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  requirement_id BIGINT UNSIGNED NOT NULL,
  status ENUM('missing','submitted','verified','rejected') NOT NULL DEFAULT 'missing',
  media_asset_id BIGINT UNSIGNED NULL,
  notes VARCHAR(255) NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_srr (sacrament_request_id, requirement_id),
  CONSTRAINT fk_srr_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id),
  CONSTRAINT fk_srr_req FOREIGN KEY (requirement_id) REFERENCES sacrament_requirements(id),
  CONSTRAINT fk_srr_media FOREIGN KEY (media_asset_id) REFERENCES media_assets(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_payments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  payment_type ENUM('donation','fee','stipend','other') NOT NULL DEFAULT 'fee',
  paid_at DATETIME NULL,
  status ENUM('unpaid','paid','waived','refunded') NOT NULL DEFAULT 'unpaid',
  reference_no VARCHAR(80) NULL,
  received_by_user_id BIGINT UNSIGNED NULL,
  notes VARCHAR(255) NULL,
  PRIMARY KEY (id),
  KEY idx_sp_request (sacrament_request_id),
  CONSTRAINT fk_sp_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id),
  CONSTRAINT fk_sp_received_by FOREIGN KEY (received_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_certificates (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  certificate_no VARCHAR(80) NOT NULL,
  file_media_id BIGINT UNSIGNED NULL,        -- generated PDF
  issued_at DATETIME NULL,
  issued_by_user_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sc_cert_no (certificate_no),
  KEY idx_sc_request (sacrament_request_id),
  CONSTRAINT fk_sc_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id),
  CONSTRAINT fk_sc_file FOREIGN KEY (file_media_id) REFERENCES media_assets(id),
  CONSTRAINT fk_sc_issued_by FOREIGN KEY (issued_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Type-specific 1:1 detail tables (extend sacrament_requests)
CREATE TABLE sacrament_baptism_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  birth_place VARCHAR(190) NULL,
  father_name VARCHAR(190) NULL,
  mother_name VARCHAR(190) NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_sbd_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_first_communion_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  catechism_class_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_sfcd_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_confirmation_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  confirmation_name VARCHAR(190) NULL,
  catechism_class_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_scd_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_marriage_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  groom_member_id BIGINT UNSIGNED NULL,
  bride_member_id BIGINT UNSIGNED NULL,
  canonical_interview_notes TEXT NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_smd_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id),
  CONSTRAINT fk_smd_groom FOREIGN KEY (groom_member_id) REFERENCES members(id),
  CONSTRAINT fk_smd_bride FOREIGN KEY (bride_member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_funeral_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  deceased_name VARCHAR(190) NULL,
  burial_place VARCHAR(190) NULL,
  burial_date DATE NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_sfd_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sacrament_blessing_details (
  sacrament_request_id BIGINT UNSIGNED NOT NULL,
  blessing_type VARCHAR(120) NULL,     -- home blessing, anointing, etc
  location VARCHAR(190) NULL,
  PRIMARY KEY (sacrament_request_id),
  CONSTRAINT fk_sbl_request FOREIGN KEY (sacrament_request_id) REFERENCES sacrament_requests(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 5) CATECHISM / FORMATION
-- =========================================================

CREATE TABLE catechism_classes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  section VARCHAR(80) NULL,
  schedule_text VARCHAR(190) NULL,
  catechist_user_id BIGINT UNSIGNED NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_cc_catechist FOREIGN KEY (catechist_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE catechism_enrollments (
  catechism_class_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NOT NULL,
  enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (catechism_class_id, member_id),
  CONSTRAINT fk_ce_class FOREIGN KEY (catechism_class_id) REFERENCES catechism_classes(id),
  CONSTRAINT fk_ce_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE catechism_attendance (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  catechism_class_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NOT NULL,
  class_date DATE NOT NULL,
  status ENUM('present','absent','excused') NOT NULL DEFAULT 'present',
  PRIMARY KEY (id),
  UNIQUE KEY uq_ca (catechism_class_id, member_id, class_date),
  CONSTRAINT fk_ca_class FOREIGN KEY (catechism_class_id) REFERENCES catechism_classes(id),
  CONSTRAINT fk_ca_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 6) FINANCIAL: donations, income, expenses, receipts, billing
-- =========================================================

CREATE TABLE donation_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,                 -- tithe, love offering, etc.
  PRIMARY KEY (id),
  UNIQUE KEY uq_donation_types_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE donations (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  donation_type_id BIGINT UNSIGNED NULL,
  donor_member_id BIGINT UNSIGNED NULL,
  donor_name VARCHAR(190) NULL,               -- for non-member donors
  amount DECIMAL(12,2) NULL,                  -- monetary
  in_kind TINYINT(1) NOT NULL DEFAULT 0,
  donated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  received_by_user_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  PRIMARY KEY (id),
  KEY idx_donations_date (donated_at),
  CONSTRAINT fk_don_type FOREIGN KEY (donation_type_id) REFERENCES donation_types(id),
  CONSTRAINT fk_don_member FOREIGN KEY (donor_member_id) REFERENCES members(id),
  CONSTRAINT fk_don_received_by FOREIGN KEY (received_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE donation_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  donation_id BIGINT UNSIGNED NOT NULL,
  item_name VARCHAR(190) NOT NULL,
  quantity DECIMAL(12,2) NOT NULL DEFAULT 1,
  unit VARCHAR(40) NULL,
  estimated_value DECIMAL(12,2) NULL,
  PRIMARY KEY (id),
  KEY idx_di_donation (donation_id),
  CONSTRAINT fk_di_donation FOREIGN KEY (donation_id) REFERENCES donations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE income_categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_income_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE income_entries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id BIGINT UNSIGNED NULL,
  reference_type VARCHAR(80) NULL,      -- e.g. 'donation','mass_intention','sacrament'
  reference_id BIGINT UNSIGNED NULL,
  amount DECIMAL(12,2) NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  received_by_user_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  PRIMARY KEY (id),
  KEY idx_income_received (received_at),
  KEY idx_income_ref (reference_type, reference_id),
  CONSTRAINT fk_income_cat FOREIGN KEY (category_id) REFERENCES income_categories(id),
  CONSTRAINT fk_income_received_by FOREIGN KEY (received_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE expense_categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_expense_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE expense_entries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id BIGINT UNSIGNED NULL,
  amount DECIMAL(12,2) NOT NULL,
  spent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paid_to VARCHAR(190) NULL,
  notes TEXT NULL,
  created_by_user_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (id),
  KEY idx_expense_spent (spent_at),
  CONSTRAINT fk_exp_cat FOREIGN KEY (category_id) REFERENCES expense_categories(id),
  CONSTRAINT fk_exp_created_by FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE receipts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  receipt_no VARCHAR(80) NOT NULL,
  payer_name VARCHAR(190) NULL,
  amount DECIMAL(12,2) NOT NULL,
  issued_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  issued_by_user_id BIGINT UNSIGNED NULL,
  reference_type VARCHAR(80) NULL,
  reference_id BIGINT UNSIGNED NULL,
  file_media_id BIGINT UNSIGNED NULL,      -- PDF
  PRIMARY KEY (id),
  UNIQUE KEY uq_receipts_no (receipt_no),
  KEY idx_receipts_ref (reference_type, reference_id),
  CONSTRAINT fk_receipts_issued_by FOREIGN KEY (issued_by_user_id) REFERENCES users(id),
  CONSTRAINT fk_receipts_file FOREIGN KEY (file_media_id) REFERENCES media_assets(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 7) SUPPLIES / INVENTORY
-- =========================================================

CREATE TABLE supplies (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(190) NOT NULL,
  sku VARCHAR(80) NULL,
  unit VARCHAR(40) NULL,
  current_qty DECIMAL(12,2) NOT NULL DEFAULT 0,
  reorder_level DECIMAL(12,2) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_supplies_name (name),
  UNIQUE KEY uq_supplies_sku (sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE supply_movements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  supply_id BIGINT UNSIGNED NOT NULL,
  movement_type ENUM('in','out','adjust') NOT NULL,
  quantity DECIMAL(12,2) NOT NULL,
  reference_type VARCHAR(80) NULL,
  reference_id BIGINT UNSIGNED NULL,
  notes VARCHAR(255) NULL,
  moved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  moved_by_user_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (id),
  KEY idx_sm_supply (supply_id),
  KEY idx_sm_time (moved_at),
  CONSTRAINT fk_sm_supply FOREIGN KEY (supply_id) REFERENCES supplies(id),
  CONSTRAINT fk_sm_user FOREIGN KEY (moved_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 8) ANNOUNCEMENTS, PRAYER REQUESTS, GALLERY
-- =========================================================

CREATE TABLE announcements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(190) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  published_at DATETIME NULL,
  created_by_user_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ann_status (status),
  KEY idx_ann_published (published_at),
  CONSTRAINT fk_ann_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE prayer_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  requester_member_id BIGINT UNSIGNED NULL,
  requester_name VARCHAR(190) NULL,
  intention TEXT NOT NULL,
  status ENUM('new','in_prayer','completed','archived') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_prayer_status (status),
  CONSTRAINT fk_prayer_member FOREIGN KEY (requester_member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gallery_albums (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(190) NOT NULL,
  description TEXT NULL,
  created_by_user_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_album_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gallery_items (
  album_id BIGINT UNSIGNED NOT NULL,
  media_id BIGINT UNSIGNED NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (album_id, media_id),
  CONSTRAINT fk_gi_album FOREIGN KEY (album_id) REFERENCES gallery_albums(id),
  CONSTRAINT fk_gi_media FOREIGN KEY (media_id) REFERENCES media_assets(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 9) PASTORAL: visits, home blessings
-- =========================================================

CREATE TABLE pastoral_visits (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  member_id BIGINT UNSIGNED NULL,
  family_id BIGINT UNSIGNED NULL,
  scheduled_at DATETIME NULL,
  visited_at DATETIME NULL,
  priest_user_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  status ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pv_sched (scheduled_at),
  CONSTRAINT fk_pv_member FOREIGN KEY (member_id) REFERENCES members(id),
  CONSTRAINT fk_pv_family FOREIGN KEY (family_id) REFERENCES families(id),
  CONSTRAINT fk_pv_priest FOREIGN KEY (priest_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE home_blessings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  family_id BIGINT UNSIGNED NULL,
  address VARCHAR(255) NULL,
  scheduled_at DATETIME NULL,
  blessed_at DATETIME NULL,
  priest_user_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  status ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_hb_family FOREIGN KEY (family_id) REFERENCES families(id),
  CONSTRAINT fk_hb_priest FOREIGN KEY (priest_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 10) CERTIFICATES (generic requests)
-- =========================================================

CREATE TABLE certificate_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,        -- baptismal cert, clearance, etc.
  slug VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_certificate_types_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE certificate_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  certificate_type_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NULL,
  requested_by_member_id BIGINT UNSIGNED NULL,
  status ENUM('submitted','processing','ready','released','cancelled') NOT NULL DEFAULT 'submitted',
  fee_amount DECIMAL(12,2) NULL,
  paid_status ENUM('unpaid','paid','waived') NOT NULL DEFAULT 'unpaid',
  released_at DATETIME NULL,
  file_media_id BIGINT UNSIGNED NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_cert_req_status (status),
  CONSTRAINT fk_cr_type FOREIGN KEY (certificate_type_id) REFERENCES certificate_types(id),
  CONSTRAINT fk_cr_member FOREIGN KEY (member_id) REFERENCES members(id),
  CONSTRAINT fk_cr_requested_by FOREIGN KEY (requested_by_member_id) REFERENCES members(id),
  CONSTRAINT fk_cr_file FOREIGN KEY (file_media_id) REFERENCES media_assets(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 11) OUTREACH: Balay sa Kabos (projects/beneficiaries/distributions)
-- =========================================================

CREATE TABLE outreach_projects (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(190) NOT NULL,
  description TEXT NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  status ENUM('draft','active','completed','archived') NOT NULL DEFAULT 'active',
  created_by_user_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_op_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE outreach_beneficiaries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  project_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NULL,
  full_name VARCHAR(190) NULL,
  address VARCHAR(255) NULL,
  phone VARCHAR(32) NULL,
  notes TEXT NULL,
  PRIMARY KEY (id),
  KEY idx_ob_project (project_id),
  CONSTRAINT fk_ob_project FOREIGN KEY (project_id) REFERENCES outreach_projects(id),
  CONSTRAINT fk_ob_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE outreach_distributions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  project_id BIGINT UNSIGNED NOT NULL,
  beneficiary_id BIGINT UNSIGNED NOT NULL,
  distributed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  notes TEXT NULL,
  PRIMARY KEY (id),
  KEY idx_od_project (project_id),
  CONSTRAINT fk_od_project FOREIGN KEY (project_id) REFERENCES outreach_projects(id),
  CONSTRAINT fk_od_beneficiary FOREIGN KEY (beneficiary_id) REFERENCES outreach_beneficiaries(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE outreach_distribution_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  distribution_id BIGINT UNSIGNED NOT NULL,
  item_name VARCHAR(190) NOT NULL,
  quantity DECIMAL(12,2) NOT NULL DEFAULT 1,
  unit VARCHAR(40) NULL,
  PRIMARY KEY (id),
  KEY idx_odi_distribution (distribution_id),
  CONSTRAINT fk_odi_distribution FOREIGN KEY (distribution_id) REFERENCES outreach_distributions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- DEPARTMENTS TABLE
-- =========================================================

CREATE TABLE departments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  head_user_id BIGINT UNSIGNED NULL,
  employee_count INT NOT NULL DEFAULT 0,
  status ENUM('active', 'inactive', 'pending') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_departments_name (name),
  KEY idx_departments_status (status),
  CONSTRAINT fk_departments_head FOREIGN KEY (head_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  parent_id INT DEFAULT NULL,
  status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
  is_deleted TINYINT(1) DEFAULT 0,
  deleted_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);
