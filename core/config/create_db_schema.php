<?php
// Script to create the Reyal Solutions database schema

require_once 'database.php';

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "Database " . DB_NAME . " created successfully or already exists.\n";
} else {
    echo "Error creating database: " . $conn->error . "\n";
}

// Select the database
$conn->select_db(DB_NAME);

// SQL schema for Reyal Solutions (simplified version focusing on users and auth)

// Array of SQL statements to create tables
$tables = [
    "-- Users table
    CREATE TABLE IF NOT EXISTS users (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      role_id BIGINT UNSIGNED NULL,  -- Foreign key to roles table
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
      KEY idx_users_role (role_id),
      CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Roles table
    CREATE TABLE IF NOT EXISTS roles (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      name VARCHAR(80) NOT NULL,
      slug VARCHAR(80) NOT NULL,
      description VARCHAR(255) NULL,
      is_system TINYINT(1) NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_roles_slug (slug)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Permissions table
    CREATE TABLE IF NOT EXISTS permissions (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      module VARCHAR(80) NOT NULL,           -- e.g. 'members', 'donations', 'events'
      action VARCHAR(80) NOT NULL,           -- e.g. 'view', 'create', 'edit', 'delete', 'approve'
      slug VARCHAR(170) NOT NULL,            -- e.g. 'members.view'
      description VARCHAR(255) NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_permissions_slug (slug),
      KEY idx_permissions_module (module)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Role permissions table
    CREATE TABLE IF NOT EXISTS role_permissions (
      role_id BIGINT UNSIGNED NOT NULL,
      permission_id BIGINT UNSIGNED NOT NULL,
      granted TINYINT(1) NOT NULL DEFAULT 1,
      PRIMARY KEY (role_id, permission_id),
      CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id),
      CONSTRAINT fk_rp_perm FOREIGN KEY (permission_id) REFERENCES permissions(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- User roles table
    CREATE TABLE IF NOT EXISTS user_roles (
      user_id BIGINT UNSIGNED NOT NULL,
      role_id BIGINT UNSIGNED NOT NULL,
      assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      assigned_by BIGINT UNSIGNED NULL,
      PRIMARY KEY (user_id, role_id),
      KEY idx_user_roles_role (role_id),
      CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id),
      CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id),
      CONSTRAINT fk_ur_assigned_by FOREIGN KEY (assigned_by) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Login attempts table
    CREATE TABLE IF NOT EXISTS login_attempts (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Password resets table
    CREATE TABLE IF NOT EXISTS password_resets (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- User sessions table
    CREATE TABLE IF NOT EXISTS user_sessions (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Audit logs table
    CREATE TABLE IF NOT EXISTS audit_logs (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- System settings table
    CREATE TABLE IF NOT EXISTS system_settings (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      `key` VARCHAR(120) NOT NULL,
      `value` TEXT NULL,
      value_json JSON NULL,
      updated_by BIGINT UNSIGNED NULL,
      updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_system_settings_key (`key`),
      CONSTRAINT fk_system_settings_user FOREIGN KEY (updated_by) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- User settings table
    CREATE TABLE IF NOT EXISTS user_settings (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      user_id BIGINT UNSIGNED NOT NULL,
      `key` VARCHAR(120) NOT NULL,
      `value` TEXT NULL,
      value_json JSON NULL,
      updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_user_settings (user_id, `key`),
      CONSTRAINT fk_user_settings_user FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "-- Feedback entries table
    CREATE TABLE IF NOT EXISTS feedback_entries (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

// Execute each table creation query
foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully or already exists.\n";
    } else {
        echo "Error creating table: " . $conn->error . "\n";
    }
    
    // Clear any remaining results
    while ($conn->next_result()) {
        if ($result = $conn->use_result()) {
            $result->free();
        }
    }
}

// Create default admin user if one doesn't exist
$adminUsername = 'admin';
$adminEmail = 'admin@reyalsolutions.com';
$adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
$adminRole = 'admin';

// Check if admin user already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $adminUsername, $adminEmail);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // Create the admin user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, user_type, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $firstName = 'Admin';
    $lastName = 'User';
    $userType = 'admin';
    $status = 'active';
    $stmt->bind_param("sssssss", $adminUsername, $adminEmail, $adminPassword, $firstName, $lastName, $userType, $status);
    
    if ($stmt->execute()) {
        echo "Default admin user created successfully!\n";
        echo "Username: $adminUsername\n";
        echo "Email: $adminEmail\n";
        echo "Password: admin123\n";
    } else {
        echo "Error creating admin user: " . $conn->error . "\n";
    }
} else {
    echo "Admin user already exists in the database.\n";
}

// Create default roles if they don't exist
$roles = [
    ['name' => 'Administrator', 'slug' => 'admin'],
    ['name' => 'Manager', 'slug' => 'manager'],
    ['name' => 'Staff', 'slug' => 'staff']
];

foreach ($roles as $role) {
    $stmt = $conn->prepare("SELECT id FROM roles WHERE slug = ?");
    $stmt->bind_param("s", $role['slug']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)");
        $description = $role['name'] . ' role';
        $stmt->bind_param("sss", $role['name'], $role['slug'], $description);
        
        if ($stmt->execute()) {
            echo "Role '" . $role['name'] . "' created successfully!\n";
        }
    }
}

$stmt->close();
$conn->close();

echo "\nDatabase setup complete!\n";
?>