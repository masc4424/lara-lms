<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleProgramReviewModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_program_or_semester_review';

  protected $primaryKey = 'examination_schedule_program_or_semester_review_id';

	protected $fillable = ['examination_schedule_review_id','program_id','client_id','is_active','created_by','created_at', 'updated_at', 'updated_by'];
  
}