-- Table
1. adm_tran_api_import_details
2. adm_tran_api_import_header
3. adm_trn_api_import_validation_ind_status	

ALTER TABLE `users` ADD `personal_email` VARCHAR(256) NULL DEFAULT NULL AFTER `email`;
ALTER TABLE `oauth_clients` ADD `lms_client_code` VARCHAR(255) NULL DEFAULT NULL AFTER `lms_client_id`;