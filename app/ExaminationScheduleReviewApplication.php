<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ExaminationScheduleReviewApplication extends Model
{

    protected $table = 'adm_tran_examination_schedule_review_application';
    protected $primaryKey = 'examination_schedule_review_application_id';
    protected $fillable = ['examination_schedule_id','student_id', 'registration_no', 'rejection_reason' , 'is_mig_student', 'client_id', 'is_active', 'is_approved', 'application_status', 'reviewer_lebel_id', 'reviewer_id', 'approved_by', 'ready_for_exam_enrolement','created_by','created_at','updated_by','updated_at']; 
}