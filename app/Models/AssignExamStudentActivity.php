<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class AssignExamStudentActivity extends Model
{


	protected $table = 'adm_tran_assign_exam_student_activity';
	protected $primaryKey = 'assign_exam_student_activity_id';

  protected $fillable = [
        'assign_exam_student_id',
        'is_active',
    ];

	
}