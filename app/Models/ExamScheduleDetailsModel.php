<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleDetailsModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_details';
  protected $primaryKey = 'examination_schedule_details_id';
  protected $fillable = [
    'examination_schedule_id',
    'courses_id',
    'shedule_nature_id',
    'is_modified_schedule_details',
    'created_by',
    'client_id'
];

  public static function getScheduleDetailsCourseBySchedule($schedule_id){
      $schedule_details = ExamScheduleDetailsModel::join('courses as c','c.id','adm_tran_examination_schedule_details.courses_id')->where('adm_tran_examination_schedule_details.examination_schedule_id', $schedule_id)->where('adm_tran_examination_schedule_details.is_active','y');
        $schedule_details = $schedule_details->select('c.title','adm_tran_examination_schedule_details.examination_schedule_details_id')->get();
        return $schedule_details;
  }
  


}