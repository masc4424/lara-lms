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
            'adm_mst_examination_lesson_plan.exam_type' => 'q',
            'e.created_by' => Auth::user()->id
        ])
        ->select('e.name','e.examination_id','adm_mst_examination_lesson_plan.examination_lesson_plan_id','adm_mst_examination_lesson_plan.validity_type','adm_mst_examination_lesson_plan.validity','adm_mst_examination_lesson_plan.status', DB::raw('COUNT(eq.examination_question_id) as total_questions'))
        ->groupBy('e.examination_id');
        $result = $query->get();

        //dd($result);
        return $result;
        
	}

    public static function getAssesment($lesson_plan_id, $mst_course_id = null){
        $client_id = Auth::user()->client_id;
		$query = ExamLessonPlan::join('adm_tran_examination as e','adm_mst_examination_lesson_plan.examination_id','e.examination_id');
        $query = $query->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', 'ecd.examination_configuration_id');
        $query = $query->leftjoin('adm_tran_examination_question as eq', 'e.examination_id', 'eq.examination_id');
		$query = $query->where(
        [
            'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id, 
            'adm_mst_examination_lesson_plan.client_id' => $client_id,
            'adm_mst_examination_lesson_plan.exam_type' => 'a',
            'e.is_examination_paper_generate' => 'on',
            'e.created_by' => Auth::user()->id
        ])
        ->select('e.name','e.examination_id','adm_mst_examination_lesson_plan.examination_lesson_plan_id','adm_mst_examination_lesson_plan.validity_type','adm_mst_examination_lesson_plan.validity', DB::raw('COUNT(eq.examination_question_id) as total_questions'), DB::raw('ROUND(ecd.total_marks) as total_marks'))
        ->groupBy('e.examination_id');
        $result = $query->get();

        //dd($result);
        return $result;
        
	}

    public static function getroutinePopQuiz($lesson_plan_id, $routine_id){
        $client_id = Auth::user()->client_id;
		$query = ExamLessonPlan::join('adm_tran_examination as e','adm_mst_examination_lesson_plan.examination_id','e.examination_id');
        $query = $query->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpcs.lesson_plan_id', 'adm_mst_examination_lesson_plan.lesson_plan_id');
        $query = $query->join('adm_mst_routine_lesson_plan_session as rlps', 'rlps.teacher_lesson_plan_course_session_id', 'tlpcs.teacher_lesson_plan_course_session_id');

        $query = $query->leftjoin('adm_tran_examination_question as eq', 'e.examination_id', 'eq.examination_id');
        $query = $query -> leftjoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_lesson_plan_id', 'adm_mst_examination_lesson_plan.examination_lesson_plan_id');
		$query = $query->where(
        [
            'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id, 
            'rlps.routine_id' => $routine_id,
            'adm_mst_examination_lesson_plan.client_id' => $client_id,
            'adm_mst_examination_lesson_plan.exam_type' => 'q',
            'e.created_by' => Auth::user()->id
        ])
        ->select('e.name',
        'e.examination_id',
        'adm_mst_examination_lesson_plan.examination_lesson_plan_id',
        'adm_mst_examination_lesson_plan.validity_type',
        'adm_mst_examination_lesson_plan.validity',
        'adm_mst_examination_lesson_plan.status', 
        'elps.start_time', 
        'elps.end_time',
        DB::raw('COUNT(eq.examination_question_id) as total_questions'
        ))
        ->groupBy('e.examination_id');
        $result = $query->get();

        // dd($result);
        return $result;
        
	}

    public static function getroutineAssesment($lesson_plan_id, $routine_id){
        $client_id = Auth::user()->client_id;
		$query = ExamLessonPlan::join('adm_tran_examination as e','adm_mst_examination_lesson_plan.examination_id','e.examination_id');
        $query = $query->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpcs.lesson_plan_id', 'adm_mst_examination_lesson_plan.lesson_plan_id');
        $query = $query->join('adm_mst_routine_lesson_plan_session as rlps', 'rlps.teacher_lesson_plan_course_session_id', 'tlpcs.teacher_lesson_plan_course_session_id');
        $query = $query->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', 'ecd.examination_configuration_id');
        $query = $query->leftjoin('adm_tran_examination_question as eq', 'e.examination_id', 'eq.examination_id');
        $query = $query -> leftjoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_lesson_plan_id', 'adm_mst_examination_lesson_plan.examination_lesson_plan_id');

		$query = $query->where(
        [
            'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id,
            'rlps.routine_id' => $routine_id, 
            'adm_mst_examination_lesson_plan.client_id' => $client_id,
            'adm_mst_examination_lesson_plan.exam_type' => 'a',
            'e.is_examination_paper_generate' => 'on',
            'e.created_by' => Auth::user()->id
        ])
        ->select('e.name','e.examination_id',
            'adm_mst_examination_lesson_plan.validity_type',
            'adm_mst_examination_lesson_plan.validity', 
            'elps.start_time', 
            'elps.end_time',
            DB::raw('COUNT(eq.examination_question_id) as total_questions'), 
            DB::raw('ROUND(ecd.total_marks) as total_marks'))
        ->groupBy('e.examination_id');
        
        $result = $query->get();

        //dd($result);
        return $result;
        
	}
    
}
