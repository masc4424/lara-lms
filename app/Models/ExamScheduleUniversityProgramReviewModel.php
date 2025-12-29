<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleUniversityProgramReviewModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_university_program_review';

  protected $primaryKey = 'examination_schedule_university_program_review_id';

	protected $fillable = ['examination_schedule_review_id','university_program_id','client_id','erp_id','is_active','created_by','created_at', 'updated_at', 'updated_by'];
  
}