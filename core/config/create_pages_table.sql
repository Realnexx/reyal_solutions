CREATE TABLE IF NOT EXISTS pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    user_id BIGINT UNSIGNED,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    INDEX idx_is_deleted (is_deleted)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data with user_id values (assuming user IDs exist)
INSERT IGNORE INTO pages (name, description, user_id, status) VALUES
('Home Page', 'Main landing page for the website', 1, 'active'),
('About Us', 'Company information page', 2, 'active'),
('Services', 'List of services provided', 3, 'active'),
('Contact', 'Contact information and form', 1, 'active'),
('Privacy Policy', 'Privacy policy information', 2, 'inactive'),
('Terms of Service', 'Terms and conditions', 3, 'active');