-- Create database and users table for PHP CRUD
CREATE DATABASE IF NOT EXISTS `php_crud` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `php_crud`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `age` INT DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `salary` DECIMAL(10,2) DEFAULT NULL,
  `join_date` DATE DEFAULT NULL,
  `status` ENUM('Active','Inactive','On Leave') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional sample data
INSERT INTO `users` (name,email,age,phone,address,department,salary,join_date,status) VALUES
('Alice Johnson','alice@example.com',29,'+1 555-0100','123 Maple St','Engineering',75000.00,'2021-03-15','Active'),
('Bob Smith','bob@example.com',35,'+1 555-0111','456 Oak Ave','Sales',65000.00,'2020-06-20','Active'),
('Carol Davis','carol@example.com',28,'+1 555-0122','789 Pine Rd','Marketing',62000.00,'2022-01-10','Active'),
('David Lee','david@example.com',42,'+1 555-0133','321 Elm St','Management',85000.00,'2018-11-05','Active');
