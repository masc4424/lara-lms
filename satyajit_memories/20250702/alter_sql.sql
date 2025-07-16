ALTER TABLE `adm_mst_section` CHANGE `description` `description` TINYTEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;




INSERT INTO `adm_mst_section`(
    `client_id`,
    `academic_struct_id`,
    `name`,
    `is_default`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    client_id,
    academic_struct_id,
    name,
    'y' AS is_default,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
FROM
    `adm_tran_academic_struct`
WHERE
    `academic_type_id` = 1 AND `client_id` = 2;



UPDATE `adm_client_settings_value` SET `section_create_method` = 'by_account_name', `updated_at` = NULL WHERE `adm_client_settings_value`.`settings_value_id` = 2;    