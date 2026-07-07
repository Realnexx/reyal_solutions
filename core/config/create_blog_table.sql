-- Blog posts table
-- Mirrors the design of the pages table for consistency with the existing architecture.

CREATE TABLE IF NOT EXISTS `blog_posts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `excerpt` TEXT DEFAULT NULL,
    `content` LONGTEXT DEFAULT NULL,
    `category` VARCHAR(100) DEFAULT 'General',
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `status` ENUM('published','draft','scheduled','archived') NOT NULL DEFAULT 'draft',
    `tags` VARCHAR(255) DEFAULT NULL,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT DEFAULT NULL,
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `comments_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `is_deleted` TINYINT(1) NOT NULL DEFAULT 0,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_blog_slug` (`slug`),
    KEY `idx_blog_status` (`status`),
    KEY `idx_blog_user_id` (`user_id`),
    KEY `idx_blog_category` (`category`),
    KEY `idx_blog_published_at` (`published_at`),
    KEY `idx_blog_is_deleted` (`is_deleted`),
    CONSTRAINT `fk_blog_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data (assumes users 1-4 exist, mirroring the original static demo)
INSERT IGNORE INTO `blog_posts` (`title`, `slug`, `excerpt`, `content`, `category`, `user_id`, `status`, `tags`, `meta_title`, `meta_description`, `views_count`, `comments_count`, `published_at`) VALUES
('The Future of Web Development', 'the-future-of-web-development', 'Exploring the latest trends and technologies that will shape the future of web development in 2025 and beyond.', 'Web development continues to evolve at a rapid pace, with new technologies and frameworks emerging regularly. In 2025, we can expect to see several key trends that will shape the future of the industry.', 'Technology', 1, 'published', 'web development, technology, trends, 2025', 'The Future of Web Development - 2025 Trends', 'Explore the latest trends and technologies that will shape the future of web development in 2025 and beyond.', 1240, 24, '2025-01-15 10:00:00'),
('Top 10 Design Trends for 2025', 'top-10-design-trends-for-2025', 'A roundup of the top design trends that will dominate 2025.', 'Design trends shift quickly. Here are the top 10 design trends to watch in 2025, from bold typography to immersive 3D experiences.', 'Design', 2, 'published', 'design, trends, ui, ux', 'Top 10 Design Trends for 2025', 'A roundup of the top design trends that will dominate 2025.', 890, 18, '2025-01-10 09:30:00'),
('Digital Marketing Strategies', 'digital-marketing-strategies', 'Effective digital marketing strategies for growing your brand.', 'A guide to building effective digital marketing strategies that drive results across channels.', 'Marketing', 3, 'draft', 'marketing, digital, strategy', 'Digital Marketing Strategies', 'Effective digital marketing strategies for growing your brand.', 0, 0, '2025-01-08 14:00:00'),
('Business Growth Hacks', 'business-growth-hacks', 'Practical growth hacks for scaling your business.', 'Actionable growth hacks you can apply to scale your business quickly and sustainably.', 'Business', 1, 'published', 'business, growth, startups', 'Business Growth Hacks', 'Practical growth hacks for scaling your business.', 650, 12, '2025-01-05 11:15:00'),
('AI in Modern Applications', 'ai-in-modern-applications', 'How AI is transforming modern software applications.', 'Artificial intelligence is reshaping how applications are built and experienced.', 'Technology', 4, 'scheduled', 'ai, machine learning, applications', 'AI in Modern Applications', 'How AI is transforming modern software applications.', 0, 0, '2025-02-01 08:00:00'),
('User Experience Best Practices', 'user-experience-best-practices', 'Best practices for designing great user experiences.', 'A collection of UX best practices every product team should follow.', 'Design', 2, 'published', 'ux, design, best practices', 'User Experience Best Practices', 'Best practices for designing great user experiences.', 1230, 28, '2024-12-20 13:45:00'),
('Social Media Marketing Tips', 'social-media-marketing-tips', 'Tips to elevate your social media marketing.', 'Boost engagement with these proven social media marketing tips.', 'Marketing', 3, 'published', 'social media, marketing, tips', 'Social Media Marketing Tips', 'Tips to elevate your social media marketing.', 980, 15, '2024-12-15 16:20:00'),
('Startup Funding Strategies', 'startup-funding-strategies', 'Strategies for raising capital for your startup.', 'A practical overview of startup funding options and how to approach them.', 'Business', 4, 'archived', 'startup, funding, vc', 'Startup Funding Strategies', 'Strategies for raising capital for your startup.', 450, 8, '2024-12-10 10:30:00');
