<?php
/**
 * Database Configuration and Connection
 * 
 * This file handles the connection to the MySQL database using PHP Data Objects (PDO).
 * PDO is preferred for its security (prepared statements to prevent SQL Injection).
 */

// Database configuration settings (Default: Local development)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blog_db');

/* 
 * NOTE FOR HOSTING ONLINE (InfinityFree / 000webhost etc.):
 * When hosting online, replace the above constants with your hosting provider's credentials.
 * For example:
 * define('DB_HOST', 'sql300.infinityfree.com');
 * define('DB_USER', 'if0_3xxxxxx');
 * define('DB_PASS', 'your_hosting_password');
 * define('DB_NAME', 'if0_3xxxxxx_blog_db');
 */

try {
    // Create PDO connection with options:
    // - ERRMODE_EXCEPTION: throws exceptions on database errors for debugging
    // - DEFAULT_FETCH_MODE: fetches rows as associative arrays
    // - EMULATE_PREPARES: disabled to use native prepared statements for security
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // If the database connection fails, terminate and display the error message.
    // In production, you would log this error and show a generic message.
    die("Database Connection Failed: " . $e->getMessage());
}
