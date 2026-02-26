<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;

class ActiveCourseStudentGrade extends Model
{
    protected $table = 'adm_tran_course_student_grade';
    protected $primaryKey = 'course_student_grade_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'mst_course_id',
        'student_id',
        'actual_get_score',
        'credit_score',
        'name',
        'data_origin',
        'is_cencle_result',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];

    



}
