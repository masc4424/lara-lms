<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AssignExamTeacherStudentMarksModel extends Model
{
	use HasTranslations;

    protected $table = 'adm_tran_assign_exam_teacher_student_marks';
    protected $primaryKey = 'assign_exam_teacher_student_marks_id';

    protected $fillable = [
        
    ];

    public $translatable = ['course_title', 'short_detail', 'detail', 'requirement']; 




}
