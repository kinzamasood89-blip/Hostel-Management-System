-- Hostel Management System Pure-PHP SQL Backup
-- Generated: 2026-12-12 18:04:50
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`) VALUES ('3', 'accounts');
INSERT INTO `roles` (`id`, `name`) VALUES ('1', 'admin');
INSERT INTO `roles` (`id`, `name`) VALUES ('4', 'security');
INSERT INTO `roles` (`id`, `name`) VALUES ('5', 'student');
INSERT INTO `roles` (`id`, `name`) VALUES ('2', 'warden');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_role_id` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('1', 'admin', 'admin@uoc.edu.pk', '$2y$10$ywpgKYYnRJdc5tPrb3SGZeAGdV51hhSDE6qPw6Tup89lDeNuWzIPK', '1', 'Muhammad Tariq', '03001112201', '1', '2026-12-12 22:03:00', '2026-11-29 13:57:38');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('2', 'warden', 'warden@uoc.edu.pk', '$2y$10$MXrwmrHMjQfMF.o5GmdEH.fNPSPZTeTnRaa9vhJJDYsiHBRa52RfC', '2', 'Bilal Umer', '03001112202', '1', '2026-11-29 14:05:46', '2026-11-29 13:57:38');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('3', 'accounts', 'accounts@uoc.edu.pk', '$2y$10$WOrgPJlcBEbkriKtZlLJFeokChZmPNttKMsuXIoo7N1q3z2VoPzai', '3', 'Sanaullah Khan', '03001112203', '1', NULL, '2026-11-29 13:57:39');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('4', 'security', 'security@uoc.edu.pk', '$2y$10$8.w2a3vDQsvHqZhlDhqRyuwigXQ8lRdwjGbY8UUtBs8PrzAIlTZMy', '4', 'Imran Ali', '03001112204', '1', NULL, '2026-11-29 13:57:39');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('5', 'student1', 'student1@uoc.edu.pk', '$2y$10$O64/OIJgZrzsuBY7nnZTXOt3nEjOIGscf1AkajCy5hSprTRVVomxS', '5', 'Kinza Masood', '03110001001', '1', '2026-12-12 12:56:40', '2026-11-29 13:57:39');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('6', 'student2', 'student2@uoc.edu.pk', '$2y$10$NBFQOdqQpWUtHTEIV2TFruAoGPFJiUGSBIWFEuGe/IotjZHshqS4u', '5', 'Ayesha Touqeer', '03110001002', '1', '2026-12-12 12:31:27', '2026-11-29 13:57:39');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('7', 'student3', 'student3@uoc.edu.pk', '$2y$10$RSzxM4mkjxQGsSKN0SZQo.uvQW7OgporoaLLjURgA/9XmudxcfChW', '5', 'Asma Shahid', '03110001003', '1', NULL, '2026-11-29 13:57:39');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('8', 'student4', 'student4@uoc.edu.pk', '$2y$10$R/iuFdH.s1STMxjKJTFtAuA1DCiZJ1jSYhsMWjQputtyjp/m/P72K', '5', 'Noorulain Fatima', '03110001004', '1', NULL, '2026-11-29 13:57:40');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('9', 'student5', 'student5@uoc.edu.pk', '$2y$10$x5Bc7p0A61MKfJfsW2.TT.n.1T6DoLwvsUh.GEm9AJctrWfJRYUBi', '5', 'Tayyiba Ali', '03110001005', '1', '2026-12-12 12:38:24', '2026-11-29 13:57:40');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `full_name`, `phone`, `is_active`, `last_login`, `created_at`) VALUES ('10', 'student6', 'student@gmail.com', '$2y$10$ZoeFor2op63yVJadGGq7tezWEJESCWdyNk62lniVU9qWhn/v3xvTq', '5', 'Areeba', '03945372836', '1', NULL, '2026-12-12 12:37:48');

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `roll_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guardian_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guardian_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Active','Inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `roll_no` (`roll_no`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx_students_user_id` (`user_id`),
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('1', '5', '22-CS-101', 'Kinza Masood', 'BS Computer Science', '03110001001', 'Masood Ahmed', '03001230001', 'Chakwal City', 'Active', '2026-11-29 13:57:39');
INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('2', '6', '22-CS-102', 'Ayesha Touqeer', 'BS Computer Science', '03110001002', 'Touqeer Hussain', '03001230002', 'chakwal', 'Active', '2026-11-29 13:57:39');
INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('3', '7', '22-CS-103', 'Asma Shahid', 'BS Computer Science', '03110001003', 'Shahid Mahmood', '03001230003', 'Rawalpindi', 'Active', '2026-11-29 13:57:39');
INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('4', '8', '22-CS-104', 'Noorulain Fatima', 'BS Software Eng.', '03110001004', 'Zafar Iqbal', '03001230004', 'Jhelum', 'Active', '2026-11-29 13:57:40');
INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('5', '9', '22-CS-105', 'Tayyiba Ali', 'BS Software Eng.', '03110001005', 'Ali Raza', '03001230005', 'Attock', 'Active', '2026-11-29 13:57:40');
INSERT INTO `students` (`id`, `user_id`, `roll_no`, `name`, `program`, `phone`, `guardian_name`, `guardian_phone`, `address`, `status`, `created_at`) VALUES ('11', '10', '22-IT-192', 'Areeba', 'cs', '03945372836', 'ali', '03001230002', 'student6', 'Active', '2026-12-12 12:37:48');

DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `staff_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `staff_code` (`staff_code`),
  KEY `idx_staff_user_id` (`user_id`),
  CONSTRAINT `fk_staff_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `staff` (`id`, `user_id`, `staff_code`, `designation`) VALUES ('1', '1', 'ADM-001', 'Hostel Administrator');
INSERT INTO `staff` (`id`, `user_id`, `staff_code`, `designation`) VALUES ('2', '2', 'WRD-001', 'Hostel Warden');
INSERT INTO `staff` (`id`, `user_id`, `staff_code`, `designation`) VALUES ('3', '3', 'ACC-001', 'Accounts Officer');
INSERT INTO `staff` (`id`, `user_id`, `staff_code`, `designation`) VALUES ('4', '4', 'SEC-001', 'Gate Supervisor');

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `room_no` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int(11) NOT NULL,
  `occupied_beds` int(11) NOT NULL DEFAULT 0,
  `status` enum('Available','Occupied','Maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_no` (`room_no`),
  KEY `idx_rooms_status` (`status`),
  CONSTRAINT `chk_rooms_beds` CHECK (`occupied_beds` >= 0 and `occupied_beds` <= `capacity`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('1', 'A-101', '1', '1', 'Occupied', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('2', 'A-102', '2', '1', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('3', 'A-103', '2', '0', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('4', 'B-201', '3', '1', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('5', 'B-202', '3', '0', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('6', 'C-301', '4', '0', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('7', 'C-302', '4', '0', 'Available', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('8', 'M-101', '2', '0', 'Maintenance', '2026-11-29 13:57:40');
INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `occupied_beds`, `status`, `created_at`) VALUES ('9', '6', '4', '1', 'Available', '2026-12-12 12:41:59');

DROP TABLE IF EXISTS `room_applications`;
CREATE TABLE `room_applications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `preferred_room_id` int(10) unsigned DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed_by` int(10) unsigned DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_room_apps_student_id` (`student_id`),
  KEY `idx_room_apps_preferred_room_id` (`preferred_room_id`),
  KEY `idx_room_apps_processed_by` (`processed_by`),
  CONSTRAINT `fk_room_apps_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_room_apps_room` FOREIGN KEY (`preferred_room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_room_apps_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `room_applications` (`id`, `student_id`, `preferred_room_id`, `status`, `remarks`, `created_at`, `processed_by`, `processed_at`) VALUES ('1', '4', '3', 'Pending', 'Prefer quiet study room on 1st floor', '2026-11-29 13:57:40', NULL, NULL);

DROP TABLE IF EXISTS `room_allocations`;
CREATE TABLE `room_allocations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `room_id` int(10) unsigned NOT NULL,
  `allocated_by` int(10) unsigned NOT NULL,
  `allocated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `vacated_at` datetime DEFAULT NULL,
  `status` enum('Active','Vacated') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `active_flag` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_active` (`student_id`,`active_flag`),
  KEY `idx_alloc_student_id` (`student_id`),
  KEY `idx_alloc_room_id` (`room_id`),
  KEY `idx_alloc_allocated_by` (`allocated_by`),
  CONSTRAINT `fk_alloc_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_alloc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_alloc_user` FOREIGN KEY (`allocated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `room_allocations` (`id`, `student_id`, `room_id`, `allocated_by`, `allocated_at`, `vacated_at`, `status`, `active_flag`) VALUES ('1', '1', '1', '2', '2026-11-29 13:57:40', NULL, 'Active', '1');
INSERT INTO `room_allocations` (`id`, `student_id`, `room_id`, `allocated_by`, `allocated_at`, `vacated_at`, `status`, `active_flag`) VALUES ('2', '2', '2', '2', '2026-11-29 13:57:40', NULL, 'Active', '1');
INSERT INTO `room_allocations` (`id`, `student_id`, `room_id`, `allocated_by`, `allocated_at`, `vacated_at`, `status`, `active_flag`) VALUES ('3', '3', '4', '2', '2026-11-29 13:57:40', NULL, 'Active', '1');
INSERT INTO `room_allocations` (`id`, `student_id`, `room_id`, `allocated_by`, `allocated_at`, `vacated_at`, `status`, `active_flag`) VALUES ('5', '5', '9', '1', '2026-12-12 12:44:37', NULL, 'Active', '1');

DROP TABLE IF EXISTS `fees`;
CREATE TABLE `fees` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `fee_title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Unpaid','Partial','Paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Unpaid',
  `due_date` date NOT NULL,
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_fees_student_id` (`student_id`),
  KEY `idx_fees_status` (`status`),
  CONSTRAINT `fk_fees_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fees` (`id`, `student_id`, `fee_title`, `total_amount`, `amount_paid`, `status`, `due_date`, `payment_date`, `created_at`) VALUES ('1', '1', 'Fall 2026 Hostel Fee', '25000.00', '25000.00', 'Paid', '2026-12-09', '2026-11-29', '2026-11-29 13:57:40');
INSERT INTO `fees` (`id`, `student_id`, `fee_title`, `total_amount`, `amount_paid`, `status`, `due_date`, `payment_date`, `created_at`) VALUES ('2', '2', 'Fall 2026 Hostel Fee', '18000.00', '10000.00', 'Partial', '2026-12-04', '2026-11-29', '2026-11-29 13:57:40');
INSERT INTO `fees` (`id`, `student_id`, `fee_title`, `total_amount`, `amount_paid`, `status`, `due_date`, `payment_date`, `created_at`) VALUES ('3', '3', 'Fall 2026 Hostel Fee', '14000.00', '0.00', 'Unpaid', '2026-11-27', NULL, '2026-11-29 13:57:40');
INSERT INTO `fees` (`id`, `student_id`, `fee_title`, `total_amount`, `amount_paid`, `status`, `due_date`, `payment_date`, `created_at`) VALUES ('4', '4', 'Fall 2026 Hostel Fee', '15000.00', '0.00', 'Unpaid', '2026-12-19', NULL, '2026-11-29 13:57:40');

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fee_id` int(10) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('Cash','Bank Transfer','Online (Sandbox)') COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid_on` datetime NOT NULL,
  `received_by` int(10) unsigned DEFAULT NULL,
  `receipt_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_no` (`receipt_no`),
  KEY `idx_payments_fee_id` (`fee_id`),
  KEY `idx_payments_received_by` (`received_by`),
  CONSTRAINT `fk_payments_fee` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payments` (`id`, `fee_id`, `amount`, `method`, `paid_on`, `received_by`, `receipt_no`) VALUES ('1', '1', '25000.00', 'Bank Transfer', '2026-11-29 09:57:40', '3', 'RCP-20261129-171C05');
INSERT INTO `payments` (`id`, `fee_id`, `amount`, `method`, `paid_on`, `received_by`, `receipt_no`) VALUES ('2', '2', '10000.00', 'Cash', '2026-11-29 09:57:40', '3', 'RCP-20261129-A78E35');

DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `att_date` date NOT NULL,
  `status` enum('Present','Absent','Leave') COLLATE utf8mb4_unicode_ci NOT NULL,
  `marked_by` int(10) unsigned NOT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_date` (`student_id`,`att_date`),
  KEY `idx_att_student_id` (`student_id`),
  KEY `idx_att_marked_by` (`marked_by`),
  KEY `idx_att_date` (`att_date`),
  CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_att_user` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('1', '1', '2026-11-23', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('2', '2', '2026-11-23', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('3', '3', '2026-11-23', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('4', '4', '2026-11-23', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('5', '5', '2026-11-23', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('11', '1', '2026-11-24', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('12', '2', '2026-11-24', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('13', '3', '2026-11-24', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('14', '4', '2026-11-24', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('15', '5', '2026-11-24', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('21', '1', '2026-11-25', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('22', '2', '2026-11-25', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('23', '3', '2026-11-25', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('24', '4', '2026-11-25', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('25', '5', '2026-11-25', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('31', '1', '2026-11-26', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('32', '2', '2026-11-26', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('33', '3', '2026-11-26', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('34', '4', '2026-11-26', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('35', '5', '2026-11-26', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('41', '1', '2026-11-27', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('42', '2', '2026-11-27', 'Absent', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('43', '3', '2026-11-27', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('44', '4', '2026-11-27', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('45', '5', '2026-11-27', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('51', '1', '2026-11-28', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('52', '2', '2026-11-28', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('53', '3', '2026-11-28', 'Leave', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('54', '4', '2026-11-28', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('55', '5', '2026-11-28', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('61', '1', '2026-11-29', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('62', '2', '2026-11-29', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('63', '3', '2026-11-29', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('64', '4', '2026-11-29', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('65', '5', '2026-11-29', 'Present', '2', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('71', '1', '2026-12-12', 'Absent', '1', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('72', '2', '2026-12-12', 'Present', '1', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('73', '3', '2026-12-12', 'Leave', '1', 'sick');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('74', '4', '2026-12-12', 'Present', '1', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('75', '5', '2026-12-12', 'Present', '1', '');
INSERT INTO `attendance` (`id`, `student_id`, `att_date`, `status`, `marked_by`, `remarks`) VALUES ('76', '11', '2026-12-12', 'Present', '1', '');

DROP TABLE IF EXISTS `movements`;
CREATE TABLE `movements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `direction` enum('IN','OUT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `logged_at` datetime NOT NULL,
  `logged_by` int(10) unsigned NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_movements_student_id` (`student_id`),
  KEY `idx_movements_logged_by` (`logged_by`),
  CONSTRAINT `fk_movements_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_movements_user` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `movements` (`id`, `student_id`, `direction`, `logged_at`, `logged_by`, `note`) VALUES ('1', '1', 'OUT', '2026-11-29 13:57:40', '4', 'Going to main campus library');
INSERT INTO `movements` (`id`, `student_id`, `direction`, `logged_at`, `logged_by`, `note`) VALUES ('2', '1', 'IN', '2026-11-29 13:57:40', '4', 'Returned to hostel');
INSERT INTO `movements` (`id`, `student_id`, `direction`, `logged_at`, `logged_by`, `note`) VALUES ('3', '3', 'OUT', '2026-11-29 13:57:40', '4', 'City market');
INSERT INTO `movements` (`id`, `student_id`, `direction`, `logged_at`, `logged_by`, `note`) VALUES ('4', '2', 'OUT', '2026-12-12 12:59:52', '1', 'kanaf');
INSERT INTO `movements` (`id`, `student_id`, `direction`, `logged_at`, `logged_by`, `note`) VALUES ('5', '2', 'IN', '2026-12-12 13:00:26', '1', '');

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE `complaints` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `category` enum('Hostel Services','Room','Facilities','Other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Pending','In Progress','Resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `remarks` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_complaints_student_id` (`student_id`),
  KEY `idx_complaints_updated_by` (`updated_by`),
  KEY `idx_complaints_status` (`status`),
  CONSTRAINT `fk_complaints_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_complaints_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `complaints` (`id`, `student_id`, `category`, `subject`, `description`, `status`, `remarks`, `created_at`, `updated_at`, `updated_by`) VALUES ('1', '1', 'Room', 'Ceiling fan noise', 'Fan in A-101 makes loud humming noise at high speed.', 'Resolved', 'Electrician replaced capacitor and oiled bearing.', '2026-11-29 13:57:40', '2026-11-29 13:57:40', '2');
INSERT INTO `complaints` (`id`, `student_id`, `category`, `subject`, `description`, `status`, `remarks`, `created_at`, `updated_at`, `updated_by`) VALUES ('2', '2', 'Facilities', 'Slow Wi-Fi in Block A', 'Wi-Fi drops frequently in the evening.', 'In Progress', 'IT technician inspecting Block A router.', '2026-11-29 13:57:40', '2026-11-29 13:57:40', '2');
INSERT INTO `complaints` (`id`, `student_id`, `category`, `subject`, `description`, `status`, `remarks`, `created_at`, `updated_at`, `updated_by`) VALUES ('3', '3', 'Hostel Services', 'Mess dinner timing', 'Requesting dinner service extension until 9:30 PM.', 'Pending', NULL, '2026-11-29 13:57:40', '2026-11-29 13:57:40', NULL);
INSERT INTO `complaints` (`id`, `student_id`, `category`, `subject`, `description`, `status`, `remarks`, `created_at`, `updated_at`, `updated_by`) VALUES ('4', '4', 'Other', 'Laundry token machine', 'Token dispenser near ground floor needs refill.', 'Pending', NULL, '2026-11-29 13:57:40', '2026-11-29 13:57:40', NULL);
INSERT INTO `complaints` (`id`, `student_id`, `category`, `subject`, `description`, `status`, `remarks`, `created_at`, `updated_at`, `updated_by`) VALUES ('5', '1', 'Room', 'hfjdfjksd', 'chdgkf', 'Pending', NULL, '2026-12-12 12:56:54', '2026-12-12 12:56:54', NULL);

DROP TABLE IF EXISTS `visitors`;
CREATE TABLE `visitors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visitor_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visit_date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `registered_by` int(10) unsigned NOT NULL,
  `status` enum('Expected','Checked In','Checked Out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Expected',
  PRIMARY KEY (`id`),
  KEY `idx_visitors_student_id` (`student_id`),
  KEY `idx_visitors_registered_by` (`registered_by`),
  CONSTRAINT `fk_visitors_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_visitors_user` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `visitors` (`id`, `visitor_name`, `visitor_phone`, `student_id`, `purpose`, `visit_date`, `time_in`, `time_out`, `registered_by`, `status`) VALUES ('1', 'Masood Ahmed', '03001230001', '1', 'Family visit', '2026-11-29', NULL, NULL, '5', 'Expected');
INSERT INTO `visitors` (`id`, `visitor_name`, `visitor_phone`, `student_id`, `purpose`, `visit_date`, `time_in`, `time_out`, `registered_by`, `status`) VALUES ('2', 'Hussain Ali', '03005551234', '2', 'Delivering books', '2026-11-29', '10:30:00', NULL, '4', 'Checked In');
INSERT INTO `visitors` (`id`, `visitor_name`, `visitor_phone`, `student_id`, `purpose`, `visit_date`, `time_in`, `time_out`, `registered_by`, `status`) VALUES ('3', 'Tariq Mahmood', '03005559876', '3', 'Guardian meeting', '2026-11-28', '14:00:00', '15:15:00', '4', 'Checked Out');
INSERT INTO `visitors` (`id`, `visitor_name`, `visitor_phone`, `student_id`, `purpose`, `visit_date`, `time_in`, `time_out`, `registered_by`, `status`) VALUES ('4', 'Zafar Iqbal', '03001230004', '4', 'Semester luggage pickup', '2026-11-30', NULL, NULL, '8', 'Expected');
INSERT INTO `visitors` (`id`, `visitor_name`, `visitor_phone`, `student_id`, `purpose`, `visit_date`, `time_in`, `time_out`, `registered_by`, `status`) VALUES ('5', 'Masood', '03424334323', '1', 'to meet', '2026-12-12', '08:57:45', NULL, '1', 'Checked In');

DROP TABLE IF EXISTS `facilities`;
CREATE TABLE `facilities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Working','Under Maintenance','Out of Order') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Working',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('1', 'Block A Wi-Fi Router', 'High-speed dual-band access point on 1st floor', 'Under Maintenance');
INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('2', 'Ground Floor Water Cooler', 'Filtered chilled drinking water dispenser', 'Working');
INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('3', 'Standby Power Generator', '50kVA diesel backup generator', 'Working');
INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('4', 'Hostel Mess Hall AC', 'Central air cooling unit in dining hall', 'Working');
INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('5', 'Common Room Smart TV', '55-inch LED TV in student lounge', 'Out of Order');
INSERT INTO `facilities` (`id`, `name`, `description`, `status`) VALUES ('6', 'AC', '.....', 'Working');

DROP TABLE IF EXISTS `maintenance_records`;
CREATE TABLE `maintenance_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `facility_id` int(10) unsigned NOT NULL,
  `issue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Open','In Progress','Done') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `reported_on` date NOT NULL,
  `resolved_on` date DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_maint_facility_id` (`facility_id`),
  KEY `idx_maint_updated_by` (`updated_by`),
  CONSTRAINT `fk_maint_facility` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_maint_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `maintenance_records` (`id`, `facility_id`, `issue`, `status`, `reported_on`, `resolved_on`, `updated_by`) VALUES ('1', '1', 'Intermittent packet loss during peak hours', 'In Progress', '2026-11-27', NULL, '2');
INSERT INTO `maintenance_records` (`id`, `facility_id`, `issue`, `status`, `reported_on`, `resolved_on`, `updated_by`) VALUES ('2', '5', 'HDMI board failure', 'Open', '2026-11-28', NULL, '2');

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notif_user_id` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('1', '5', 'Room A-101 has been allocated to Kinza Masood.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('2', '6', 'Room A-102 has been allocated to Ayesha Touqeer.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('3', '7', 'Room B-201 has been allocated to Asma Shahid.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('4', '5', 'Payment of PKR 25,000.00 received for \"Fall 2026 Hostel Fee\" (Receipt: RCP-20261129-171C05, Status: Paid).', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('5', '6', 'Payment of PKR 10,000.00 received for \"Fall 2026 Hostel Fee\" (Receipt: RCP-20261129-A78E35, Status: Partial).', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('6', '5', 'Complaint #1 (\"Ceiling fan noise\") status updated to Resolved.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('7', '6', 'Complaint #2 (\"Slow Wi-Fi in Block A\") status updated to In Progress.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('8', '5', 'Welcome to the University of Chakwal Hostel Portal.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('9', '6', 'Welcome to the University of Chakwal Hostel Portal.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('10', '7', 'Welcome to the University of Chakwal Hostel Portal.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('11', '8', 'Welcome to the University of Chakwal Hostel Portal.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('12', '9', 'Welcome to the University of Chakwal Hostel Portal.', '0', '2026-11-29 13:57:40');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES ('13', '9', 'Room 6 has been allocated to Tayyiba Ali.', '0', '2026-12-12 12:44:37');

DROP TABLE IF EXISTS `reports_log`;
CREATE TABLE `reports_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `report_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `generated_by` int(10) unsigned NOT NULL,
  `generated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_reports_generated_by` (`generated_by`),
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reports_log` (`id`, `report_type`, `generated_by`, `generated_at`) VALUES ('1', 'students_csv', '1', '2026-12-12 22:04:31');

SET FOREIGN_KEY_CHECKS=1;
