-- =========================================
-- STUDENT MANAGEMENT SYSTEM - DATABASE
-- =========================================
-- Created: 2025-12-14
-- Database: student_mgmt
-- Purpose: Professional Student Management System
-- =========================================

CREATE DATABASE IF NOT EXISTS `student_mgmt` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `student_mgmt`;

-- Disable foreign key checks during import
SET FOREIGN_KEY_CHECKS = 0;

-- =========================================
-- TABLE: DEPARTMENTS
-- =========================================
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL UNIQUE,
  `code` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =========================================
-- TABLE: COURSES
-- =========================================
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `description` VARCHAR(255),
  `department_id` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =========================================
-- TABLE: STUDENTS
-- =========================================
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` VARCHAR(50) UNIQUE,
  `first_name` VARCHAR(100) NOT NULL,
  `middle_name` VARCHAR(100),
  `last_name` VARCHAR(100) NOT NULL,
  `suffix` VARCHAR(20),
  `course_id` INT(11),
  `year_level` VARCHAR(50),
  `phone` VARCHAR(50),
  `address` VARCHAR(255),
  `enrollment_status` VARCHAR(50) DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =========================================
-- TABLE: CURRICULUMS (SUBJECTS)
-- =========================================
DROP TABLE IF EXISTS `curriculums`;
CREATE TABLE `curriculums` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `course_id` INT(11),
  `year_level` VARCHAR(50),
  `semester` VARCHAR(50),
  `description` VARCHAR(255),
  `status` VARCHAR(50) DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- =========================================
-- SAMPLE DATA - DEPARTMENTS
-- =========================================
INSERT INTO `departments` (`name`, `code`) VALUES ('College of Engineering', 'COE');
INSERT INTO `departments` (`name`, `code`) VALUES ('College of Science', 'COS');
INSERT INTO `departments` (`name`, `code`) VALUES ('College of Business', 'COB');

-- =========================================
-- SAMPLE DATA - COURSES
-- =========================================
INSERT INTO `courses` (`code`, `description`, `department_id`) VALUES ('BSIT', 'Bachelor of Science in Information Technology', 1);
INSERT INTO `courses` (`code`, `description`, `department_id`) VALUES ('BSCS', 'Bachelor of Science in Computer Science', 1);
INSERT INTO `courses` (`code`, `description`, `department_id`) VALUES ('BSIS', 'Bachelor of Science in Information Systems', 2);

-- =========================================
-- SAMPLE DATA - STUDENTS
-- =========================================
INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSIT-2025-001', 'Juan', 'Santos', 'Dela Cruz', 1, '1st Year', '09171234567', '123 Manila Street, Manila', 'Active');

INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSCS-2025-001', 'Maria', 'Garcia', 'Clara', 2, '2nd Year', '09181234567', '456 Quezon Avenue, Quezon City', 'Active');

INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSIS-2025-001', 'Pedro', 'Lopez', 'Penduko', 3, '3rd Year', '09191234567', '789 Makati Road, Makati', 'Active');

INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `suffix`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSIT-2025-002', 'Jose', 'Reyes', 'Rizal', 'Jr.', 1, '4th Year', '09991234567', '321 Pasig Lane, Pasig', 'Graduated');

INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSIT-2024-001', 'Anna', 'Marie', 'Santos', 1, '2nd Year', '09211234567', '654 Taguig Plaza, Taguig', 'Active');

INSERT INTO `students` (`student_id`, `first_name`, `middle_name`, `last_name`, `course_id`, `year_level`, `phone`, `address`, `enrollment_status`) 
VALUES ('BSCS-2024-001', 'Carlos', 'Miguel', 'Torres', 2, '3rd Year', '09221234567', '987 Cebu Street, Cebu City', 'Active');

-- =========================================
-- SAMPLE DATA - CURRICULUMS
-- =========================================
INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Programming 1', 1, '1st Year', '1st Sem', 'Introduction to Programming with Java', 'Active');

INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Programming 2', 1, '1st Year', '2nd Sem', 'Advanced Programming Concepts', 'Active');

INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Web Development', 1, '2nd Year', '1st Sem', 'Web Development with PHP and MySQL', 'Active');

INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Database Management', 1, '2nd Year', '2nd Sem', 'Database Design and SQL Fundamentals', 'Active');

INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Data Structures', 2, '1st Year', '2nd Sem', 'Arrays, Lists, Trees and Graphs', 'Active');

INSERT INTO `curriculums` (`name`, `course_id`, `year_level`, `semester`, `description`, `status`) 
VALUES ('Algorithms', 2, '2nd Year', '1st Sem', 'Algorithm Design and Analysis', 'Active');

-- =========================================
-- END OF DATABASE SETUP
-- =========================================
