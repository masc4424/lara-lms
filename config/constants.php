<?php
if(!defined('NUMTOALPHACAP')) define('NUMTOALPHACAP',  ['1'=>'A','2'=>'B','3'=>'C','4'=>'D','5'=>'E','6'=>'F','7'=>'G','8'=>'H','9'=>'I','10'=>'J','11'=>'K','12'=>'L','13'=>'M','14'=>'N','15'=>'O','16'=>'P','17'=>'Q','18'=>'R','19'=>'S','20'=>'T','21'=>'U','22'=>'V','23'=>'W','24'=>'X','25'=>'Y','26'=>'Z']);
if(!defined('NUMTOALPHASAP')) define('NUMTOALPHASAP',  ['1'=>'a','2'=>'b','3'=>'c','4'=>'d','5'=>'e','6'=>'f','7'=>'g','8'=>'h','9'=>'i','10'=>'j','11'=>'k','12'=>'l','13'=>'m','14'=>'n','15'=>'o','16'=>'p','17'=>'q','18'=>'r','19'=>'s','20'=>'t','21'=>'u','22'=>'v','23'=>'w','24'=>'x','25'=>'y','26'=>'z']);
if(!defined('GENDER')) define('GENDER',['Male'=>'Male','Female'=>'Female']);
if(!defined('USER_TYPE')) define('USER_TYPE',['s'=>'Student','t'=>'Teacher','op'=>'Admin']);
if(!defined('AVAILABILITY')) define('AVAILABILITY',['Permanent'=>'Permanent','Contractual'=>'Contractual','Remuneration'=>'Remuneration']);
if(!defined('restrickted_delete')) define('restrickted_delete','y');
if(!defined('dedublicate_api')) define('dedublicate_api','https://qms-test-milvus.ricesmart.in/');
if(!defined('lebale_color')) define('lebale_color', [
  'a'=>'bg-label-danger',
  'c'=>'bg-label-success',
  'on_going'=>'bg-label-info',
  'na'=>'bg-label-dark',
  'In_com'=>'bg-label-warning',
  'N_start'=>'',
  'N_start_e'=>'bg-label-dark',
  'y'=>'bg-label-success',
  'n'=>'bg-label-danger',
  'com'=>'bg-label-success',
  'p'=>'bg-label-success'
]);
if(!defined('lable')) define('lable', [
  'a'=>'Absent',
  'c'=>'Submitted',
  'on_going'=>'Running',
  'na'=>'Not yet logged in',
  'In_com'=>'In complete',
  'N_start'=>'',
  'N_start_e'=>'Not yet start',
  'y'=>'YES',
  'n'=>'No',
  'com'=>'Completed',
  'p'=>'Present'
]);
if(!defined('PRE_EXAM_AUTOMATION_STATUS')) define('PRE_EXAM_AUTOMATION_STATUS', [
  'p'=>'Pending',
  'c'=>'Completed',
  'f'=>'Failed',
]);
if(!defined('CENTRAL_DOMAIN')) define('CENTRAL_DOMAIN','https://lms.arivoo.in');
if(!defined('CENTRAL_DOMAIN_CODE')) define('CENTRAL_DOMAIN_CODE','LMS-CEN-001');
if(!defined('RELEASE_VERSION')) define('RELEASE_VERSION','1.0.30');
if(!defined('AWS_PATH')) define('AWS_PATH',public_path().'/lms_media');
if(!defined('AWS_PATH_FOLDER')) define('AWS_PATH_FOLDER','student_ans_files');
if(!defined('theme')) define('theme','theme/');
if(!defined('view_admin')) define('view_admin','admin_new');
if(!defined('theme_admin')) define('theme_admin','admin_optimized');
if(!defined('view_teacher')) define('view_teacher','teacher_new');
if(!defined('theme_teacher')) define('theme_teacher','teacher_optimized');
if(!defined('view_student')) define('view_student','student_new');
if(!defined('theme_student')) define('theme_student','student_optimized');
if(!defined('teacher_student_view')) define('teacher_student_view','teacher_student_view');
if(!defined('MAX_FILE_UPLOAD_SIZE')) define('MAX_FILE_UPLOAD_SIZE','300'); //300 MB Now
if(!defined('INSTRUCT_PAGE_AJAX_INTERVAL')) define('INSTRUCT_PAGE_AJAX_INTERVAL','10');

if(!defined('SLANGLANGUAGE')) define('SLANGLANGUAGE',json_encode(array('kill','fight','slap')));



