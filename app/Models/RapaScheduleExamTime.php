<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleExamTime extends Model
{
  protected $table = 'adm_tran_rapa_schedule_details_exam_time';
  protected $primaryKey = 'rapa_schedule_details_exam_time_id';
  
}
