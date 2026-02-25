-- Adminer 4.8.1 MySQL 8.0.43-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_mst_media_type`;
CREATE TABLE `adm_mst_media_type` (
  `media_type_id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `ordering` tinyint(1) NOT NULL,
  `special_case` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  PRIMARY KEY (`media_type_id`),
  KEY `special_case` (`special_case`),
  KEY `ordering` (`ordering`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `adm_mst_media_type` (`media_type_id`, `code`, `name`, `icon`, `is_active`, `ordering`, `special_case`) VALUES
(1,	'document',	'Document',	'file-plus',	'y',	1,	'n'),
(2,	'page',	'Page',	'file-text',	'y',	2,	'n'),
(3,	'audio',	'Audio',	'volume-2',	'y',	3,	'n'),
(4,	'video',	'Video',	'video',	'y',	4,	'n'),
(5,	'link',	'Web URL',	'link',	'y',	5,	'n'),
(6,	'quiz',	'Quiz',	'ti ti-clipboard-list',	'y',	6,	'y'),
(7,	'assignment',	'Assignment',	'ti ti-writing',	'y',	7,	'y'),
(8,	'poll',	'Poll/Survey',	'ti ti-antenna-bars-4',	'y',	8,	'y'),
(9,	'scorm',	'Scorm File',	'file-zip',	'y',	9,	'n'),
(10,	'survey',	'Survey',	'ti ti-clipboard-data',	'y',	10,	'y');

-- 2025-09-17 06:47:23
