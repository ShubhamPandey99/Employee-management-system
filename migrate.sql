-- Migration: Add new columns to users table
-- Run this if you have existing data you want to keep

USE `php_crud`;

-- Add missing columns to users table
ALTER TABLE `users` 
ADD COLUMN `department` VARCHAR(100) DEFAULT NULL AFTER `address`,
ADD COLUMN `salary` DECIMAL(10,2) DEFAULT NULL AFTER `department`,
ADD COLUMN `join_date` DATE DEFAULT NULL AFTER `salary`,
ADD COLUMN `status` ENUM('Active','Inactive','On Leave') DEFAULT 'Active' AFTER `join_date`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Done! Your table now has all the new columns.