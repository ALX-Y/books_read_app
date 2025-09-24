

CREATE DATABASE IF NOT EXISTS `task_manager`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `task_manager`;


DROP TABLE IF EXISTS `books_read`;
CREATE TABLE `books_read` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `rating` INT NULL,
  `status` ENUM('не выполнена','выполнена') NOT NULL DEFAULT 'не выполнена',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_status_created_at` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `books_read` (`title`, `author`, `description`, `rating`, `status`) VALUES
('Три товарища', 'Эрих Мария Ремарк', 'Роман о дружбе и надежде.', 5, 'выполнена'),
('Мастер и Маргарита', 'Михаил Булгаков', 'Классика русской литературы.', 5, 'не выполнена');


