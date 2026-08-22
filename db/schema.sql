-- Database Schema for Blog Application
-- Target: MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS `blog_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `blog_db`;

-- Table structure for table `user`
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `blogPost`
CREATE TABLE IF NOT EXISTS `blogPost` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: Insert sample administrator and author users for testing
-- (Passwords are hashed for security; default password is 'password123')
-- Admin: admin / admin@example.com (password: password123)
-- User: author1 / author1@example.com (password: password123)
INSERT INTO `user` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$8.ICQHCyCPzS.xygPO4cfuHsHZb6Kuxynn8/uUHOU1.7gY.UhSIXa', 'admin')
ON DUPLICATE KEY UPDATE `id`=`id`;

INSERT INTO `user` (`id`, `username`, `email`, `password`, `role`) VALUES
(2, 'author1', 'author1@example.com', '$2y$10$8.ICQHCyCPzS.xygPO4cfuHsHZb6Kuxynn8/uUHOU1.7gY.UhSIXa', 'user')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Insert a sample blog post by author1
INSERT INTO `blogPost` (`user_id`, `title`, `content`) VALUES
(2, 'Getting Started with Markdown in Our Blog', 'Welcome to the blog application!\n\nThis platform supports full **Markdown** formatting. Here are some examples of what you can write:\n\n### Formatting Examples\n\n1. **Bold text** and *italic text*\n2. Unordered lists:\n   - Simple items\n   - Clean styling\n3. Links: [Google](https://google.com)\n\n### Code Blocks\n\n```php\n// You can highlight code snippets!\necho "Hello, World!";\n```\n\nFeel free to register a new account, create your own posts, edit them, or delete them.')
ON DUPLICATE KEY UPDATE `id`=`id`;
