-- ANIMLAB Database Schema
-- Run this script to manually set up the database and registrations table.

CREATE DATABASE IF NOT EXISTS `animlab` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `animlab`;

CREATE TABLE IF NOT EXISTS `registrations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `parent_name` VARCHAR(100) NOT NULL,
    `whatsapp_number` VARCHAR(25) NOT NULL,
    `child_firstname` VARCHAR(100) NOT NULL,
    `child_age` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
