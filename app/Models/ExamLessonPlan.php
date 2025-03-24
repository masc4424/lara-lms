<?php

namespace App\Models;
use Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use DB;

class ExamLessonPlan extends Model
{
    protected $table = 'adm_mst_examination_lesson_plan';
    protected $primaryKey = 'examination_lesson_plan_id';
    
	public static function getPopQuiz($lesson_plan_id, $mst_course_id = null){
        $client_id = Auth::user()->client_id;
		$query = ExamLessonPlan::join('adm_tran_examination as e','adm_mst_examination_lesson_plan.examination_id','e.examination_id');
        $query = $query->leftjoin('adm_tran_examination_question as eq', 'e.examination_id', 'eq.examination_id');
		$query = $query->where(
        [
            'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id, 
            'adm_mst_examination_lesson_plan.client_id' => $client_id,
            'adm_mst_examination_lesson_plan.exam_type' => 'q'
        ])
        ->select('e.name','e.examination_id','e.pop_quiz_status','e.pop_quiz_duration',DB::raw('COUNT(eq.examination_question_id) as total_questions'))
        ->groupBy('e.examination_id');
        $result = $query->get();

        //dd($result);
        return $result;
        
	}
    
}
