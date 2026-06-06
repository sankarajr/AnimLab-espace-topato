<?php
/**
 * Database Connection & Initialization
 * Automatically creates the database and table if they do not exist.
 */

$host = '127.0.0.1';
$db   = 'animlab';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = null;
$db_error = null;

try {
    // Connect to MySQL server
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Select the database
    $pdo->exec("USE `$db`");
    
    // Create registrations table if not exists
    $tableSql = "CREATE TABLE IF NOT EXISTS `registrations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `parent_name` VARCHAR(100) NOT NULL,
        `whatsapp_number` VARCHAR(25) NOT NULL,
        `child_firstname` VARCHAR(100) NOT NULL,
        `child_age` INT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($tableSql);
    
} catch (\PDOException $e) {
    $db_error = $e->getMessage();
}
?>
