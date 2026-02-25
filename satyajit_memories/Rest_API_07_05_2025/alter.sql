-- Table
1. adm_tran_api_import_details
2. adm_tran_api_import_header
3. adm_trn_api_import_validation_ind_status	

ALTER TABLE `users` ADD `personal_email` VARCHAR(256) NULL DEFAULT NULL AFTER `email`;
ALTER TABLE `oauth_clients` ADD `lms_client_code` VARCHAR(255) NULL DEFAULT NULL AFTER `lms_client_id`;
ALTER TABLE `adm_tran_api_import_details` ADD `c85` VARCHAR(256) NULL DEFAULT NULL AFTER `c84`;

ALTER TABLE `adm_tran_academic_struct` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `is_active`;
 
ALTER TABLE `adm_mst_award` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_by`;
 
ALTER TABLE `adm_mst_degree_type` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;

ALTER TABLE `adm_mst_examination_name` ADD `erp_id` VARCHAR(256) NULL DEFAULT NULL AFTER `updated_at`;

ALTER TABLE `adm_mst_routine_categories` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;

ALTER TABLE `adm_tran_venue` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;
 
ALTER TABLE `adm_mst_section` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `adm_mst_question_difficulty` ADD `erp_id` VARCHAR(256) NULL DEFAULT NULL AFTER `updated_by`;

-- 

ALTER TABLE `adm_tran_api_import_details` ADD `c86` VARCHAR(256) NULL DEFAULT NULL AFTER `c85`, ADD `c87` VARCHAR(256) NULL DEFAULT NULL AFTER `c86`, ADD `c88` VARCHAR(256) NULL DEFAULT NULL AFTER `c87`, ADD `c89` VARCHAR(256) NULL DEFAULT NULL AFTER `c88`;