<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStudentCertification extends Model
{
    protected $table = 'adm_mst_ind_course_student_certification';
    protected $primaryKey = 'ind_course_student_certification_id';

    public $timestamps = false; // because custom timestamps used

    protected $fillable = [
        'certificate_header_id',
        'program_student_id',
        'course_student_id',
        'course_id',
        'student_id',
        'is_publish',
        'publish_date',
        'certificate_no',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];
}