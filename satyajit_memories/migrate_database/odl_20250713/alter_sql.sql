ALTER TABLE `adm_mst_semester_nature` ADD `duration_unit_in_months` FLOAT NULL DEFAULT NULL AFTER `client_id`



INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (22, 'master_setup_highest_education_values', 'Highest Education Values', 'Highest Education Values', ' ', ' ', 'general', 'HighestEducationValuesModel', 'n', 18, 'y', '2025-07-13 15:30:03', NULL);

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (23, 'master_setup_profession', 'Profession', 'Profession', ' ', ' ', 'general', 'ProfessionModel', 'n', 19, 'y', '2025-07-13 15:30:03', NULL);

INSERT INTO `permissions` (`name`, `label_name`, `description`, `guard_name`, `module_id`, `parents_id`, `spacial_case`, `is_last_node`, `ordering`, `created_at`, `updated_at`) VALUES ('master_setup_highest_education_values', 'Highest Education Values', 'Permission to view/add Highest Education Values.', 'web', 1, 76, 'n', 'y', 14, '2028-07-13 15:54:00', NULL);

INSERT INTO `permissions` (`name`, `label_name`, `description`, `guard_name`, `module_id`, `parents_id`, `spacial_case`, `is_last_node`, `ordering`, `created_at`, `updated_at`) VALUES ( 'master_setup_profession', 'Profession', 'Permission to view/add Profession.', 'web', 1, 76, 'n', 'y', 15, '2028-07-13 15:54:00', NULL);