INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (25, 'master_setup_groups', 'Group', 'Group', ' ', ' ', 'routine', 'GroupModel', 'n', 20, 'y', '2025-08-18 16:46:03', NULL);


ALTER TABLE `adm_tran_course_student` ADD `group_id` INT NULL DEFAULT NULL AFTER `section_id`;


INSERT INTO `permissions` (`id`, `name`, `label_name`, `description`, `guard_name`, `module_id`, `parents_id`, `spacial_case`, `is_last_node`, `ordering`, `created_at`, `updated_at`) VALUES (771, 'master_setup_groups', 'Group', 'Permission to view/add Group.', 'web', 1, 76, 'n', 'y', 16, '2028-07-13 15:54:00', NULL);

