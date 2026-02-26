<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleDetailsReviewModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_details_review';
  protected $primaryKey = 'examination_schedule_details_review_id';
  protected $fillable = [
        'examination_schedule_review_id',
        'mst_courses_id',
        'is_result_process',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

  public static function getReviewScheduleDetailsCourseByReviewSchedule($schedule_id){
      $schedule_details = ExamScheduleDetailsReviewModel::join('adm_mst_courses as mc','mc.mst_courses_id','adm_tran_examination_schedule_details_review.mst_courses_id')->where('adm_tran_examination_schedule_details_review.examination_schedule_review_id', $schedule_id)->where('adm_tran_examination_schedule_details_review.is_active','y');
        $schedule_details = $schedule_details->select('mc.title','adm_tran_examination_schedule_details_review.examination_schedule_details_review_id')->get()
        ->map(function ($item) {
            $title = json_decode($item->title, true);
            $item->title = $title['en'] ?? $item->title;
            return $item;
        });
        return $schedule_details;
  }
  


}