-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2025 at 10:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_arivoo_pp_1`
--

-- --------------------------------------------------------

--
-- Table structure for table `master_setup_header`
--

CREATE TABLE `master_setup_header` (
  `id` int(11) NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `empty_title` varchar(255) DEFAULT NULL,
  `empty_subtitle` varchar(255) DEFAULT NULL,
  `empty_image` varchar(255) DEFAULT NULL,
  `master_setup_group_code` varchar(255) NOT NULL,
  `model_name` varchar(255) NOT NULL,
  `has_details` enum('y','n') NOT NULL DEFAULT 'n',
  `ordering` int(11) DEFAULT 0,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_setup_header`
--

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'master_setup_examination', 'Examination', 'Define a tag for your examination.\r\n', 'For eg : 1st Term Examination, 2nd Term Examination etc.', '', 'examination', 'ExaminationNameModel', 'n', 1, 'y', '2023-09-08 18:31:41', '2024-08-08 09:29:59'),
(2, 'master_setup_question_difficulty', 'Question Difficulty', 'Define a tag for Question Difficulty.', 'For eg : easy, medium, hard, advanced etc', '', 'examination', 'QuestionDifficultyModel', 'n', 2, 'y', '2023-09-08 18:33:02', '2024-08-08 09:30:00'),
(3, 'master_setup_question_categories', 'Question Categories', 'Define a type for Question Categories.', 'For eg : Application, Evaluation, Analysis etc', '', 'examination', 'QuestionCategoriesModel', 'n', 3, 'y', '2023-09-08 18:34:24', '2024-08-08 09:30:00'),
(4, 'master_setup_gender', 'Gender', 'Define a tag for Gender.', 'For eg : Male, Female, etc.', '', 'general', 'GenderModel', 'n', 4, 'y', '2023-09-08 18:34:24', '2024-08-08 09:30:00'),
(5, 'master_setup_section', 'Section', 'Define a type for Sections.', 'For eg : section A, section B etc', '', 'routine', 'SectionModel', 'n', 5, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(6, 'master_setup_question_type', 'Question Type', 'Define a tag for Question Type.', 'For eg : MCQ, True/False, Subjective etc', '', 'examination', 'QuestionTypeModel', 'n', 6, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(7, 'master_setup_holiday_type', 'Holiday Type', 'Define a tag for Holiday Type.', 'For eg : national, general, festival etc.', '', 'routine', 'HoliDay', 'n', 7, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(8, 'master_setup_degree_type', 'Degree Type', 'Define a tag for Degree Type.', 'For eg : B.Tech, M.Tech, etc.', '', 'course', 'DegreeTypeModel', 'n', 8, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(9, 'master_setup_course_type', 'Course Type', 'Define a tag for Course Type.', 'For eg : Theory, practical etc.', '', 'course', 'CourseTypeModel', 'n', 9, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(10, 'master_setup_award', 'Level of study', 'Define a tag for Level of Study.', 'For eg : Undergraduate, Post Graduate etc.', '', 'course', 'AwardModel', 'n', 10, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(11, 'master_setup_result_formate_header', 'Grading Scheme', 'Define a tag for Result Format Header.', 'For eg : End Term Examination Result Format, etc.', '', 'examination', 'ResultFormateHeaderModel', 'y', 11, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(12, 'master_setup_semester_type', 'Semester Type', 'Define a tag for Semester type.', 'For eg : odd, even etc.â€¨1. Odd semesters -  I, III, V & VII\nEven semesters  - II, IV, VI, VIII', '', 'course', 'SemesterTypeModel', 'n', 13, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(13, 'master_setup_camera', 'Camera', 'Define a tag for Camera.', 'For eg : CAM-001-2024, CAM-002-2024', '', 'general', 'CameraModel', 'n', 14, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(14, 'master_setup_rfid', 'RFID', 'Define a tag for RFID.', '', '', 'general', 'RfidModel', 'n', 15, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(15, 'master_setup_faq', 'FAQs', 'Solve issues by making the right questions.', 'Add your first question now', '', 'general', 'FaqModel', 'y', 16, 'y', '2024-07-08 06:04:24', '2024-08-08 09:30:00'),
(16, 'master_setup_semester_nature', 'Semester Nature', 'Define a tag for Semester Nature.', 'For eg : Semester (6 months), Yearly (12 months), etc.', '', 'course', 'SemesterNatureModel', 'n', 12, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00'),
(17, 'master_setup_po', 'PO (Program Outcomes)', 'Define a tag for PO (Program Outcomes).', '', '', 'course', 'PoModel', 'y', 16, 'y', '2024-07-08 06:04:24', '2024-08-08 09:30:00'),
(18, 'master_setup_routine_categories', 'Routine Categories', 'Define a tag for Routine Category.', '', '', 'routine', 'RoutineCategory', 'n', 8, 'y', '2023-09-09 06:04:24', '2024-08-08 09:30:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `master_setup_header`
--
ALTER TABLE `master_setup_header`
  ADD PRIMARY KEY (`id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `master_setup_header`
--
ALTER TABLE `master_setup_header`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
