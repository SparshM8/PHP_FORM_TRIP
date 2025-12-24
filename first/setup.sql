-- SQL setup script for the project (creates database and `trip` table)

CREATE DATABASE IF NOT EXISTS `php_practice` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `php_practice`;

CREATE TABLE IF NOT EXISTS `trip` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(100) NOT NULL,
  `Age` INT NULL,
  `Gender` VARCHAR(32) NULL,
  `Email` VARCHAR(255) NOT NULL,
  `Phone` VARCHAR(32) NULL,
  `Other` TEXT NULL,
  `DT` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: to enforce unique emails, uncomment the next line
-- ALTER TABLE `trip` ADD UNIQUE (`Email`);
