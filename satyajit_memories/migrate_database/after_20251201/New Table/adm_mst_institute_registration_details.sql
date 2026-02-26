-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_mst_institute_registration_details`;
CREATE TABLE `adm_mst_institute_registration_details` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `institute_name` varchar(255) NOT NULL,
  `institute_address` varchar(255) NOT NULL DEFAULT '',
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(50) DEFAULT 'India',
  `pincode` varchar(10) DEFAULT NULL,
  `year_of_establishment` varchar(10) DEFAULT NULL,
  `institute_type` varchar(100) DEFAULT NULL,
  `autonomous_status` varchar(50) DEFAULT NULL,
  `year_autonomous` varchar(50) DEFAULT NULL,
  `naac_grade` varchar(10) DEFAULT NULL,
  `nirf_ranking` varchar(50) DEFAULT NULL,
  `spoc_name` varchar(100) DEFAULT NULL,
  `spoc_email` varchar(150) DEFAULT NULL,
  `spoc_mobile` varchar(20) DEFAULT NULL,
  `college_intake_total` varchar(50) DEFAULT NULL,
  `circuit_branches_intake` varchar(50) DEFAULT NULL,
  `list_circuit_branches` varchar(255) DEFAULT NULL,
  `faculties_embedded_courses` varchar(50) DEFAULT NULL,
  `coe_willing` varchar(50) DEFAULT NULL,
  `coe_mode` varchar(255) DEFAULT NULL,
  `coe_professional_staff` varchar(50) DEFAULT NULL,
  `fdp_faculties` varchar(50) DEFAULT NULL,
  `bootcamp_faculties_willing` varchar(50) DEFAULT NULL,
  `min_students_committed` varchar(50) DEFAULT NULL,
  `dedicated_lab_embedded` varchar(50) DEFAULT NULL,
  `total_pc_laptops` varchar(50) DEFAULT NULL,
  `cpu_processor` varchar(100) DEFAULT NULL,
  `ram_memory` varchar(50) DEFAULT NULL,
  `os` varchar(100) DEFAULT NULL,
  `storage` varchar(100) DEFAULT NULL,
  `raspberry_pi_kit_available` varchar(50) DEFAULT NULL,
  `pi_kit_qty` varchar(50) DEFAULT NULL,
  `pi_kit_type` varchar(100) DEFAULT NULL,
  `micro_sd_card` varchar(50) DEFAULT NULL,
  `hdmi_cables` varchar(50) DEFAULT NULL,
  `usb_keyboard_mouse` varchar(50) DEFAULT NULL,
  `usb_ttl_converter` varchar(50) DEFAULT NULL,
  `power_supply` varchar(50) DEFAULT NULL,
  `usb_card_reader` varchar(50) DEFAULT NULL,
  `ethernet_cables` varchar(50) DEFAULT NULL,
  `other_boards` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 2025-12-12 10:46:31
