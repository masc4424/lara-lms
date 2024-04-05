<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleModel extends Model
{
  protected $table = 'adm_tran_examination_schedule';

  public static function getScheduleList(){
    $result = ExamScheduleModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get(['schedule_title','examination_schedule_id']);
    return $result;
  }


}