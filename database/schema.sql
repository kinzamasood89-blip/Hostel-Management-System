-- Hostel Management System Database Schema (MySQL 8+, InnoDB, utf8mb4)
CREATE DATABASE IF NOT EXISTS `hostel_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hostel_db`;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id` INT UNSIGNED NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_users_role_id` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `students` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL UNIQUE,
  `roll_no` VARCHAR(40) NOT NULL UNIQUE,
  `name` VARCHAR(120) NOT NULL,
  `program` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `guardian_name` VARCHAR(120) NOT NULL,
  `guardian_phone` VARCHAR(30) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `status` ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_students_user_id` (`user_id`),
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `staff` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL UNIQUE,
  `staff_code` VARCHAR(40) NOT NULL UNIQUE,
  `designation` VARCHAR(100) NOT NULL,
  INDEX `idx_staff_user_id` (`user_id`),
  CONSTRAINT `fk_staff_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rooms` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `room_no` VARCHAR(30) NOT NULL UNIQUE,
  `capacity` INT NOT NULL,
  `occupied_beds` INT NOT NULL DEFAULT 0,
  `status` ENUM('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_rooms_status` (`status`),
  CONSTRAINT `chk_rooms_beds` CHECK (`occupied_beds` >= 0 AND `occupied_beds` <= `capacity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `room_applications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `preferred_room_id` INT UNSIGNED NULL,
  `status` ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `remarks` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_by` INT UNSIGNED NULL,
  `processed_at` DATETIME NULL,
  INDEX `idx_room_apps_student_id` (`student_id`),
  INDEX `idx_room_apps_preferred_room_id` (`preferred_room_id`),
  INDEX `idx_room_apps_processed_by` (`processed_by`),
  CONSTRAINT `fk_room_apps_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_room_apps_room` FOREIGN KEY (`preferred_room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_room_apps_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `room_allocations` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `room_id` INT UNSIGNED NOT NULL,
  `allocated_by` INT UNSIGNED NOT NULL,
  `allocated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `vacated_at` DATETIME NULL,
  `status` ENUM('Active','Vacated') NOT NULL DEFAULT 'Active',
  `active_flag` TINYINT NULL,
  UNIQUE KEY `uq_student_active` (`student_id`, `active_flag`),
  INDEX `idx_alloc_student_id` (`student_id`),
  INDEX `idx_alloc_room_id` (`room_id`),
  INDEX `idx_alloc_allocated_by` (`allocated_by`),
  CONSTRAINT `fk_alloc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_alloc_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_alloc_user` FOREIGN KEY (`allocated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `fees` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `fee_title` VARCHAR(150) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  `due_date` DATE NOT NULL,
  `payment_date` DATE NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_fees_student_id` (`student_id`),
  INDEX `idx_fees_status` (`status`),
  CONSTRAINT `fk_fees_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `fee_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `method` ENUM('Cash','Bank Transfer','Online (Sandbox)') NOT NULL,
  `paid_on` DATETIME NOT NULL,
  `received_by` INT UNSIGNED NULL,
  `receipt_no` VARCHAR(50) NOT NULL UNIQUE,
  INDEX `idx_payments_fee_id` (`fee_id`),
  INDEX `idx_payments_received_by` (`received_by`),
  CONSTRAINT `fk_payments_fee` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `att_date` DATE NOT NULL,
  `status` ENUM('Present','Absent','Leave') NOT NULL,
  `marked_by` INT UNSIGNED NOT NULL,
  `remarks` VARCHAR(255) NULL,
  UNIQUE KEY `uq_student_date` (`student_id`, `att_date`),
  INDEX `idx_att_student_id` (`student_id`),
  INDEX `idx_att_marked_by` (`marked_by`),
  INDEX `idx_att_date` (`att_date`),
  CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_att_user` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `movements` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `direction` ENUM('IN','OUT') NOT NULL,
  `logged_at` DATETIME NOT NULL,
  `logged_by` INT UNSIGNED NOT NULL,
  `note` VARCHAR(255) NULL,
  INDEX `idx_movements_student_id` (`student_id`),
  INDEX `idx_movements_logged_by` (`logged_by`),
  CONSTRAINT `fk_movements_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_movements_user` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `complaints` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `category` ENUM('Hostel Services','Room','Facilities','Other') NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
  `remarks` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` INT UNSIGNED NULL,
  INDEX `idx_complaints_student_id` (`student_id`),
  INDEX `idx_complaints_updated_by` (`updated_by`),
  INDEX `idx_complaints_status` (`status`),
  CONSTRAINT `fk_complaints_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_complaints_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `visitors` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `visitor_name` VARCHAR(120) NOT NULL,
  `visitor_phone` VARCHAR(30) NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `purpose` VARCHAR(255) NOT NULL,
  `visit_date` DATE NOT NULL,
  `time_in` TIME NULL,
  `time_out` TIME NULL,
  `registered_by` INT UNSIGNED NOT NULL,
  `status` ENUM('Expected','Checked In','Checked Out') NOT NULL DEFAULT 'Expected',
  INDEX `idx_visitors_student_id` (`student_id`),
  INDEX `idx_visitors_registered_by` (`registered_by`),
  CONSTRAINT `fk_visitors_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_visitors_user` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `facilities` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `status` ENUM('Working','Under Maintenance','Out of Order') NOT NULL DEFAULT 'Working'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `maintenance_records` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `facility_id` INT UNSIGNED NOT NULL,
  `issue` VARCHAR(255) NOT NULL,
  `status` ENUM('Open','In Progress','Done') NOT NULL DEFAULT 'Open',
  `reported_on` DATE NOT NULL,
  `resolved_on` DATE NULL,
  `updated_by` INT UNSIGNED NULL,
  INDEX `idx_maint_facility_id` (`facility_id`),
  INDEX `idx_maint_updated_by` (`updated_by`),
  CONSTRAINT `fk_maint_facility` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_maint_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_notif_user_id` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reports_log` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `report_type` VARCHAR(80) NOT NULL,
  `generated_by` INT UNSIGNED NOT NULL,
  `generated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_reports_generated_by` (`generated_by`),
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
