<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ExaminationScheduleReviewApplicantCourse extends Model
{

    protected $table = 'adm_tran_examination_schedule_review_applicnt_course';
    protected $primaryKey = 'examination_schedule_review_applicnt_course_id';
    protected $fillable = ['examination_schedule_review_application_id','mst_courses_id', 'university_program_id', 'program_id', 'client_id', 'erp_id', 'is_active', 'reviewer_lebel_id', 'reviewer_id', 'ready_for_exam_enrolement','created_by','created_at','updated_by','updated_at']; 
}