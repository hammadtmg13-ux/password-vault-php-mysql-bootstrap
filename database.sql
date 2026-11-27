-- SecureVault - Simple Password Vault
-- Database schema and sample data
-- Import: mysql -u root -p securevault_db < database.sql
-- NOTE: The sample passwords below are fake demo values only.
-- They are not real passwords. Replace them with your own.

CREATE DATABASE IF NOT EXISTS securevault_db;
USE securevault_db;

CREATE TABLE IF NOT EXISTS passwords (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site VARCHAR(150) NOT NULL,
    username VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'Other',
    notes TEXT,
    is_favourite TINYINT(1) NOT NULL DEFAULT 0,
    strength VARCHAR(20) NOT NULL DEFAULT 'Weak',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO passwords (site, username, password, category, notes, is_favourite, strength, created_at) VALUES
('GitHub', 'hammad.dev', 'DemoPass#GitHub2026!', 'Work', 'Main coding account', 1, 'Strong', NOW() - INTERVAL 1 DAY),
('Gmail', 'hammadtmg13@gmail.com', 'DemoPass#Gmail2026!', 'Email', 'Primary email', 1, 'Strong', NOW() - INTERVAL 2 DAY),
('LinkedIn', 'hammad-khan-web-developer', 'DemoPass#LinkedIn2026!', 'Work', 'Professional profile', 1, 'Strong', NOW() - INTERVAL 3 DAY),
('Facebook', 'hammad.khan', 'demo123', 'Social', 'Weak password, change it', 0, 'Weak', NOW() - INTERVAL 5 DAY),
('Netflix', 'hammad.khan', 'demo456', 'Social', 'Shared family plan', 0, 'Weak', NOW() - INTERVAL 6 DAY),
('Amazon', 'hammadtmg13@gmail.com', 'DemoPass#Amazon2026!', 'Shopping', 'Orders and Prime', 0, 'Good', NOW() - INTERVAL 7 DAY),
('JazzCash', '03443842618', 'DemoPass#Jazz2026!', 'Banking', 'Mobile wallet', 0, 'Good', NOW() - INTERVAL 9 DAY),
('Upwork', 'hammad.dev', 'DemoPass#Upwork2026!', 'Work', 'Freelance profile', 0, 'Strong', NOW() - INTERVAL 12 DAY);
