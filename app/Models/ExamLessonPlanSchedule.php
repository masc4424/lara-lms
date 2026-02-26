<?php

namespace App\Models;
use Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use DB;

class ExamLessonPlanSchedule extends Model
{
    protected $table = 'adm_tran_examination_lesson_plan_schedule';
    protected $primaryKey = 'examination_lesson_plan_schedule_id';
    
}
