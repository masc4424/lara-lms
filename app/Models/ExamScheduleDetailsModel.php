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
        'mst_courses_id',
        'shedule_nature_id',
        'is_modified_schedule_details',
        'modified_schedule_details_id',
        'examination_schedule_details_dec',
        'examination_schedule_details_pdf',
        'is_result_process',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

  public static function getScheduleDetailsCourseBySchedule($schedule_id){
      $schedule_details = ExamScheduleDetailsModel::join('adm_mst_courses as mc','mc.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id')->where('adm_tran_examination_schedule_details.examination_schedule_id', $schedule_id)->where('adm_tran_examination_schedule_details.is_active','y');
        $schedule_details = $schedule_details->select('mc.title','adm_tran_examination_schedule_details.examination_schedule_details_id')->get()
        ->map(function ($item) {
            $title = json_decode($item->title, true);
            $item->title = $title['en'] ?? $item->title;
            return $item;
        });
        return $schedule_details;
  }
  


}