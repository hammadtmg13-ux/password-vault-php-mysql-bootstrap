<?php
// SecureVault - Database Configuration
// Update these values with your own MySQL credentials.

define('DB_HOST', 'localhost');
define('DB_NAME', 'securevault_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    $pdo = null;
}

// The six categories used across the vault.
$CATEGORIES = ['Social', 'Work', 'Banking', 'Shopping', 'Email', 'Other'];

// Sample data used when the database is not available.
function securevault_sample_passwords() {
    return [
        ['id' => 1, 'site' => 'GitHub', 'username' => 'hammad.dev', 'password' => 'DemoPass#GitHub2026!', 'category' => 'Work', 'notes' => 'Main coding account', 'is_favourite' => 1, 'strength' => 'Strong', 'created_at' => 'Nov 26, 2026'],
        ['id' => 2, 'site' => 'Gmail', 'username' => 'hammadtmg13@gmail.com', 'password' => 'DemoPass#Gmail2026!', 'category' => 'Email', 'notes' => 'Primary email', 'is_favourite' => 1, 'strength' => 'Strong', 'created_at' => 'Nov 25, 2026'],
        ['id' => 3, 'site' => 'LinkedIn', 'username' => 'hammad-khan-web-developer', 'password' => 'DemoPass#LinkedIn2026!', 'category' => 'Work', 'notes' => 'Professional profile', 'is_favourite' => 1, 'strength' => 'Strong', 'created_at' => 'Nov 24, 2026'],
        ['id' => 4, 'site' => 'Facebook', 'username' => 'hammad.khan', 'password' => 'demo123', 'category' => 'Social', 'notes' => 'Weak password, change it', 'is_favourite' => 0, 'strength' => 'Weak', 'created_at' => 'Nov 22, 2026'],
        ['id' => 5, 'site' => 'Netflix', 'username' => 'hammad.khan', 'password' => 'demo456', 'category' => 'Social', 'notes' => 'Shared family plan', 'is_favourite' => 0, 'strength' => 'Weak', 'created_at' => 'Nov 21, 2026'],
        ['id' => 6, 'site' => 'Amazon', 'username' => 'hammadtmg13@gmail.com', 'password' => 'DemoPass#Amazon2026!', 'category' => 'Shopping', 'notes' => 'Orders and Prime', 'is_favourite' => 0, 'strength' => 'Good', 'created_at' => 'Nov 20, 2026'],
        ['id' => 7, 'site' => 'JazzCash', 'username' => '03443842618', 'password' => 'DemoPass#Jazz2026!', 'category' => 'Banking', 'notes' => 'Mobile wallet', 'is_favourite' => 0, 'strength' => 'Good', 'created_at' => 'Nov 18, 2026'],
        ['id' => 8, 'site' => 'Upwork', 'username' => 'hammad.dev', 'password' => 'DemoPass#Upwork2026!', 'category' => 'Work', 'notes' => 'Freelance profile', 'is_favourite' => 0, 'strength' => 'Strong', 'created_at' => 'Nov 15, 2026'],
    ];
}

// Fetch all passwords from the database, or fall back to sample data.
function securevault_all_passwords($pdo) {
    if ($pdo) {
        try {
            return $pdo->query("SELECT * FROM passwords ORDER BY is_favourite DESC, created_at DESC")->fetchAll();
        } catch (PDOException $e) {
            // fall through to sample data
        }
    }
    return securevault_sample_passwords();
}

// Work out a strength label for a password.
function securevault_strength($password) {
    $score = 0;
    $len = strlen($password);
    if ($len >= 8) $score++;
    if ($len >= 12) $score++;
    if ($len >= 16) $score++;
    if (preg_match('/[a-z]/', $password) && preg_match('/[A-Z]/', $password)) $score++;
    if (preg_match('/[0-9]/', $password)) $score++;
    if (preg_match('/[^a-zA-Z0-9]/', $password)) $score++;
    if ($score <= 2) return 'Weak';
    if ($score === 3) return 'Fair';
    if ($score <= 5) return 'Good';
    return 'Strong';
}
