<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Auth;
use DB;

class RapaScheduleExamTime extends Model
{
  protected $table = 'adm_tran_rapa_schedule_details_exam_time';
  protected $primaryKey = 'rapa_schedule_details_exam_time_id';

  protected $fillable = [
    'ra_pa_schedule_details_id',
    'client_id',
    'is_active',
    'created_by',
    'created_at',
    'updated_by',
    'updated_at',
    'start_on',
    'end_at',
];
  
}
