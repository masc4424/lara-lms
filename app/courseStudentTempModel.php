<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;

class courseStudentTempModel extends Model
{
  protected $table = 'adm_tran_course_student_temp';
  protected $primaryKey = 'course_student_id ';
  protected $fillable = [ 'course_id', 'section_id', 'user_id', 'term_id', 'client_id', 'is_active', 'created_by' ];

}
