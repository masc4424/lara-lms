<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Auth;
use DB;

class RapaScheduleExamTime extends Model
{
  use HasTranslations;
  protected $table = 'adm_tran_rapa_schedule_details_exam_time';
  protected $primaryKey = 'rapa_schedule_details_exam_time_id';
  
}
