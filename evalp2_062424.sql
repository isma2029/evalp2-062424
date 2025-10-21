-- Base de datos y tabla para el login
CREATE DATABASE IF NOT EXISTS `evalp2_062424` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `evalp2_062424`;

-- Tabla de usuarios (simple)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario por defecto: admin / 1234
INSERT INTO `users` (`username`, `password`) VALUES
('admin', '1234')
ON DUPLICATE KEY UPDATE `password` = VALUES(`password`);
