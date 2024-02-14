RENAME TABLE `arivoo`.`adm_tran_program_course` TO `arivoo`.`adm_tran_program_course_20231213`;

ALTER TABLE roles CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;


=======================Have no auto_increment key ===================


SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'first_ph_arivoo'
AND table_name NOT IN (
    SELECT table_name
    FROM information_schema.columns
    WHERE column_key = 'PRI' AND extra = 'auto_increment'
);



=================Have no primary key ==========================

SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'first_ph_arivoo'
AND table_name NOT IN (
    SELECT table_name
    FROM information_schema.key_column_usage
    WHERE constraint_schema = 'your_database_name'
    AND constraint_name = 'PRIMARY'
);


============================replace=============

update
 
 
    `adm_tran_question_option` as qo
    JOIN  adm_tran_question as q ON qo.question_id = q.question_id
    set qo.option_value = REPLACE
    (
    REPLACE
        (qo.option_value, '<p>', ''),
        '</p>',
        ''
)
WHERE
    q.question_type_label_id = 124;



