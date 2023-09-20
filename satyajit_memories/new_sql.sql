/*Auto Increment column in select sql*/
SELECT ROW_NUMBER() OVER (ORDER BY id) as Serial,id FROM `courses` WHERE is_active = 'y';