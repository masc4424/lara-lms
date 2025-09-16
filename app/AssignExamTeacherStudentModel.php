<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AssignExamTeacherStudentModel extends Model
{
	use HasTranslations;

    protected $table = 'adm_tran_assign_exam_teacher_student';
    protected $primaryKey = 'assign_exam_teacher_student_id ';

     protected $fillable = [
        'examination_id',
        'assign_exam_teacher__id',
        'assign_exam_student_id',
        'paper_checking_status',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
    ];

    public $translatable = ['course_title', 'short_detail', 'detail', 'requirement']; 




}
