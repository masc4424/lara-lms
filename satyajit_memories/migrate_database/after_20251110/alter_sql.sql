ALTER TABLE adm_mst_courses
ADD COLUMN created_by INT(11) AFTER updated_at,
ADD COLUMN updated_by INT(11) NULL AFTER created_by;