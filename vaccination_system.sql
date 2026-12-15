-- VaxiCare — Vaccination Management System
-- Clean demo schema + seed data. Import this file in phpMyAdmin, or run:
--   mysql -u root -p < vaccination_system.sql
-- All people, hospitals, phone numbers and emails below are fictional demo
-- data. Every demo account uses the password: Demo1234!
-- (stored only as a bcrypt hash).

CREATE DATABASE IF NOT EXISTS `vaccination_system`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vaccination_system`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `vaccination_records`;
DROP TABLE IF EXISTS `appointments`;
DROP TABLE IF EXISTS `hospital_vaccines`;
DROP TABLE IF EXISTS `vaccines`;
DROP TABLE IF EXISTS `children`;
DROP TABLE IF EXISTS `hospitals`;
DROP TABLE IF EXISTS `parents`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `feedback`;
DROP TABLE IF EXISTS `contact`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin',
  `full_name` varchar(100) NOT NULL DEFAULT '',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `parents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_no` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'parent',
  `address` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `hospitals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `hospital_name` varchar(100) NOT NULL,
  `address` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('hospital') NOT NULL DEFAULT 'hospital',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `hospitals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `children` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `medical_conditions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `children_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `vaccines` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `vaccines_detail` varchar(255) DEFAULT NULL,
  `vaccines_qty` int NOT NULL DEFAULT 0,
  `hospital_id` int DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  PRIMARY KEY (`id`),
  KEY `hospital_id` (`hospital_id`),
  CONSTRAINT `vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `hospital_vaccines` (
  `id` int NOT NULL AUTO_INCREMENT,
  `hospital_id` int DEFAULT NULL,
  `vaccine_id` int DEFAULT NULL,
  `quantity` int DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `hospital_id` (`hospital_id`),
  KEY `vaccine_id` (`vaccine_id`),
  CONSTRAINT `hospital_vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  CONSTRAINT `hospital_vaccines_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(225) NOT NULL DEFAULT '',
  `parent_name` varchar(100) NOT NULL,
  `child_id` int DEFAULT NULL,
  `hospital_id` int DEFAULT NULL,
  `vaccine_id` int DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `child_id` (`child_id`),
  KEY `hospital_id` (`hospital_id`),
  KEY `vaccine_id` (`vaccine_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`),
  CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`),
  CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `vaccination_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `child_id` int DEFAULT NULL,
  `vaccine_id` int DEFAULT NULL,
  `hospital_id` int DEFAULT NULL,
  `appointment_id` int DEFAULT NULL,
  `vaccination_date` date NOT NULL,
  `next_due_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `child_id` (`child_id`),
  KEY `vaccine_id` (`vaccine_id`),
  KEY `hospital_id` (`hospital_id`),
  KEY `appointment_id` (`appointment_id`),
  CONSTRAINT `vaccination_records_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`),
  CONSTRAINT `vaccination_records_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`),
  CONSTRAINT `vaccination_records_ibfk_3` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  CONSTRAINT `vaccination_records_ibfk_4` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `subject` varchar(225) NOT NULL,
  `message` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `feedback` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(80) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_feedback` varchar(580) NOT NULL,
  `user_exp` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------------
-- Demo seed data (fictional). Password for every account: Demo1234!
-- ---------------------------------------------------------------------------
SET @demo_hash = '$2y$10$ENmBIR7ONdVRDRAuahnAfeDuZbtKSWCL3FcSYyeEv9H8F8pXraAlm';

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `full_name`, `phone`, `status`) VALUES
(1, 'vaxicare-admin', @demo_hash, 'admin@demo.local', 'admin', 'VaxiCare Administrator', '0300-0000001', 'active');

INSERT INTO `parents` (`id`, `name`, `email`, `password`, `phone_no`, `role`, `address`) VALUES
(1, 'Demo Parent', 'parent@demo.local', @demo_hash, '0300-0000002', 'parent', 'Demo Street, Karachi'),
(2, 'Ayesha Khan (Demo)', 'ayesha@demo.local', @demo_hash, '0300-0000003', 'parent', 'Demo Avenue, Karachi');

INSERT INTO `hospitals` (`id`, `hospital_name`, `address`, `phone`, `email`, `password`, `role`, `status`) VALUES
(1, 'City Care Hospital', 'Shahrah-e-Faisal, Karachi', '021-00000001', 'hospital@demo.local', @demo_hash, 'hospital', 'active'),
(2, 'Sunrise Children Hospital', 'Clifton, Karachi', '021-00000002', 'sunrise@demo.local', @demo_hash, 'hospital', 'active'),
(3, 'Northgate Medical Centre', 'North Nazimabad, Karachi', '021-00000003', 'northgate@demo.local', @demo_hash, 'hospital', 'active'),
(4, 'Harbour Health Clinic', 'Korangi Road, Karachi', '021-00000004', 'harbour@demo.local', @demo_hash, 'hospital', 'inactive');

INSERT INTO `children` (`id`, `parent_id`, `first_name`, `last_name`, `dob`, `gender`, `blood_group`, `medical_conditions`) VALUES
(1, 1, 'Ali', 'Demo', '2021-03-14', 'male', 'O+', ''),
(2, 1, 'Fatima', 'Demo', '2023-08-02', 'female', 'A+', ''),
(3, 2, 'Hassan', 'Khan', '2022-01-25', 'male', 'B+', 'Mild asthma (demo note)');

INSERT INTO `vaccines` (`id`, `name`, `vaccines_detail`, `vaccines_qty`, `hospital_id`, `status`) VALUES
(1, 'Polio Vaccine', 'Protects against poliomyelitis.', 120, 1, 'available'),
(2, 'MMR Vaccine', 'Measles, mumps and rubella protection.', 85, 1, 'available'),
(3, 'BCG Vaccine', 'Tuberculosis prevention, usually given at birth.', 64, 1, 'available'),
(4, 'Hepatitis B Vaccine', 'Prevention of hepatitis B infection.', 40, 2, 'available'),
(5, 'DPT Vaccine', 'Diphtheria, pertussis and tetanus protection.', 95, 2, 'available'),
(6, 'Rotavirus Vaccine', 'Prevention of severe diarrhoea in infants.', 0, 2, 'unavailable'),
(7, 'Influenza Vaccine', 'Seasonal flu protection.', 150, 3, 'available'),
(8, 'Typhoid Vaccine', 'Protection against typhoid fever.', 55, 3, 'available'),
(9, 'COVID-19 Vaccine', 'Protection against COVID-19.', 200, 3, 'available'),
(10, 'HPV Vaccine', 'Human papillomavirus protection.', 0, 1, 'unavailable');

-- Dates are relative to import day so the demo always shows one completed,
-- one approved (upcoming) and one pending appointment for the demo parent.
INSERT INTO `appointments`
  (`id`, `name`, `parent_name`, `child_id`, `hospital_id`, `vaccine_id`, `email`, `appointment_date`, `appointment_time`, `status`, `parent_id`) VALUES
(1, '', 'Demo Parent', 1, 1, 1, 'parent@demo.local', DATE_SUB(CURDATE(), INTERVAL 21 DAY), '10:30:00', 'completed', 1),
(2, '', 'Demo Parent', 2, 1, 2, 'parent@demo.local', DATE_ADD(CURDATE(), INTERVAL 4 DAY), '11:00:00', 'approved', 1),
(3, '', 'Demo Parent', 1, 2, 5, 'parent@demo.local', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '09:30:00', 'pending', 1),
(4, '', 'Ayesha Khan (Demo)', 3, 3, 7, 'ayesha@demo.local', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '12:00:00', 'pending', 2);

INSERT INTO `vaccination_records` (`child_id`, `vaccine_id`, `hospital_id`, `appointment_id`, `vaccination_date`, `next_due_date`, `notes`) VALUES
(1, 1, 1, 1, DATE_SUB(CURDATE(), INTERVAL 21 DAY), DATE_ADD(CURDATE(), INTERVAL 160 DAY), 'Demo completed record.');

INSERT INTO `feedback` (`user_name`, `user_email`, `user_feedback`, `user_exp`) VALUES
('Demo Parent', 'parent@demo.local', 'Booking was simple and I could see exactly which vaccines were in stock before choosing a hospital.', '5'),
('Ayesha Khan (Demo)', 'ayesha@demo.local', 'Appointment status updates made it easy to know when the hospital approved our visit.', '5'),
('Demo Visitor', 'visitor@demo.local', 'Clear hospital search and a helpful assistant for availability questions.', '4');

INSERT INTO `contact` (`name`, `email`, `subject`, `message`) VALUES
('Demo Visitor', 'visitor@demo.local', 'Question about booking', 'Demo contact message stored by the contact form.');
