ALTER TABLE adm_mst_courses
ADD COLUMN created_by INT(11) AFTER updated_at,
ADD COLUMN updated_by INT(11) NULL AFTER created_by;

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_add_option`, `has_edit_option`, `has_delete_option`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES
(29,	'master_setup_authority',	'Authority',	'Authority',	' ',	' ',	'general',	'AuthorityModel',	'n',	'n',	'n',	'n',	23,	'y',	'2025-11-11 23:16:03',	NULL);

ALTER TABLE `adm_client_settings_value` ADD `organization_code` VARCHAR(60) NULL DEFAULT NULL AFTER `over_all_result_process_method`;

ALTER TABLE `users` ADD `identification_number_of` VARCHAR(255) NULL DEFAULT NULL AFTER `identification_number`;