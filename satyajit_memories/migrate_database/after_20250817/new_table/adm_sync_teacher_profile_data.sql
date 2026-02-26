-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 01, 2025 at 08:36 AM
-- Server version: 8.0.40
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rcc-arivooclient-03-08-2025`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_sync_teacher_profile_data`
--

CREATE TABLE `adm_sync_teacher_profile_data` (
  `teacher_profile_data_id` int NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `employer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `designation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `professional_experience_from` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `professional_experience_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `professional_experience_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `university_name` varchar(255) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `specialisation` varchar(255) NOT NULL,
  `academic_qualification_year` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `academic_qualification_location` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `course_code` varchar(255) NOT NULL,
  `programs` varchar(255) NOT NULL,
  `semester` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `php_details_university_name` varchar(255) NOT NULL,
  `php_details_specialisation` varchar(255) NOT NULL,
  `title_of_thesis` varchar(255) NOT NULL,
  `php_details_duration` varchar(255) NOT NULL,
  `postdoc_university_name` varchar(255) NOT NULL,
  `postdoc_position` varchar(255) NOT NULL,
  `postdoc_research_focus_advisor` varchar(255) NOT NULL,
  `postdoc_duration` varchar(255) NOT NULL,
  `publications_type` varchar(255) NOT NULL,
  `publications_title` varchar(255) NOT NULL,
  `publications_author` varchar(255) NOT NULL,
  `publications_name` varchar(255) NOT NULL,
  `publications_from` varchar(255) NOT NULL,
  `publications_to` varchar(255) NOT NULL,
  `awards_and_recognitions_award_type` varchar(255) NOT NULL,
  `awards_and_recognitions_year` varchar(255) NOT NULL,
  `awards_and_recognitions_award_name` varchar(255) NOT NULL,
  `administrative_responsibility_designation` varchar(255) NOT NULL,
  `administrative_responsibility_department` varchar(255) NOT NULL,
  `administrative_responsibility_from` varchar(255) NOT NULL,
  `administrative_responsibility_to` varchar(255) NOT NULL,
  `administrative_responsibility_postion` varchar(255) NOT NULL,
  `skills_and_certification_name` varchar(255) NOT NULL,
  `skills_and_certification_from` varchar(255) NOT NULL,
  `skills_and_certification_to` varchar(255) NOT NULL,
  `skills_and_certification_platform` varchar(255) NOT NULL,
  `skills_and_certification_sponsored_by` varchar(255) NOT NULL,
  `client_id` varchar(255) NOT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_sync_teacher_profile_data`
--
ALTER TABLE `adm_sync_teacher_profile_data`
  ADD PRIMARY KEY (`teacher_profile_data_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_sync_teacher_profile_data`
--
ALTER TABLE `adm_sync_teacher_profile_data`
  MODIFY `teacher_profile_data_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
