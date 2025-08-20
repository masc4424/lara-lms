INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (25, 'master_setup_groups', 'Group', 'Group', ' ', ' ', 'routine', 'GroupModel', 'n', 20, 'y', '2025-08-18 16:46:03', NULL);


ALTER TABLE `adm_tran_course_student` ADD `group_id` INT NULL DEFAULT NULL AFTER `section_id`;

