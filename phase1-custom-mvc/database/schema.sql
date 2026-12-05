-- SENG 494 Phase 1: Library System MySQL Schema
-- Resources: books (main), borrowings (second, FK -> books.id), users (authentication)

CREATE DATABASE IF NOT EXISTS `seng494_library`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `seng494_library`;

DROP TABLE IF EXISTS `borrowings`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;

-- 1. Users table (for session-based authentication)
CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Main resource: Books
CREATE TABLE `books` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `author` VARCHAR(150) NOT NULL,
    `isbn` VARCHAR(30) NOT NULL UNIQUE,
    `published_year` SMALLINT UNSIGNED NOT NULL,
    `copies_available` INT UNSIGNED NOT NULL DEFAULT 1,
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Second resource: Borrowings (with Foreign Key to books)
CREATE TABLE `borrowings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `book_id` INT UNSIGNED NOT NULL,
    `borrower_name` VARCHAR(150) NOT NULL,
    `borrower_email` VARCHAR(150) NOT NULL,
    `borrowed_at` DATE NOT NULL,
    `due_date` DATE NOT NULL,
    `returned_at` DATE NULL,
    `status` ENUM('borrowed', 'returned') NOT NULL DEFAULT 'borrowed',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_borrowings_book_id`
        FOREIGN KEY (`book_id`) REFERENCES `books`(`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Users (password for both accounts is: password)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Library Admin', 'admin@library.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Student Reader', 'user@library.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Seed Books
INSERT INTO `books` (`title`, `author`, `isbn`, `published_year`, `copies_available`, `description`) VALUES
('Clean Code', 'Robert C. Martin', '978-0132350884', 2008, 4, 'A handbook of agile software craftsmanship with practical advice on writing readable, maintainable code.'),
('Design Patterns', 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides', '978-0201633610', 1994, 3, 'Elements of reusable object-oriented software introducing 23 classic design patterns.'),
('The Pragmatic Programmer', 'David Thomas, Andrew Hunt', '978-0135957059', 2019, 5, 'Your journey to mastery in modern software engineering practices and mindset.'),
('Refactoring', 'Martin Fowler', '978-0134757599', 2018, 2, 'Improving the design of existing code through disciplined, small transformations.'),
('PHP & MySQL: Server-side Web Development', 'Jon Duckett', '978-1119149224', 2022, 6, 'Visual guide to building database-driven web applications with PHP and MySQL.');

-- Seed Borrowings
INSERT INTO `borrowings` (`book_id`, `borrower_name`, `borrower_email`, `borrowed_at`, `due_date`, `returned_at`, `status`) VALUES
(1, 'Sara Al-Harbi', 'sara@university.edu', '2026-11-15', '2026-11-29', NULL, 'borrowed'),
(2, 'Omar Al-Zahrani', 'omar@university.edu', '2026-11-01', '2026-11-15', '2026-11-12', 'returned'),
(3, 'Lina Al-Qahtani', 'lina@university.edu', '2026-11-20', '2026-12-04', NULL, 'borrowed');
