<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use App\CourseStudentModel;
use App\Models\StudentCertification;
use App\CoursePageModel;
use App\Course;
use App\Terms;
use App\ExaminationModel;
use Carbon\Carbon;

class CourseQuizzesController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request, $id)
  {
    $current_datetime = date('Y-m-d H:i:s');

    if ($request->ajax()) {

    $query = ExaminationModel::from('adm_tran_examination as e')
    ->join('adm_tran_assign_exam_student as asgn_exm', 'asgn_exm.examination_id', '=', 'e.examination_id')
    ->join('adm_tran_course_content as cc', 'e.examination_id', '=', 'cc.media_content')
    ->join('adm_tran_course_structure_content_session as cscs', 'cc.course_content_id', '=', 'cscs.course_content_id')
    ->join('adm_tran_course_structure as cs', function($join) use($id) {
        $join->on('cs.course_structure_id', '=', 'cscs.course_structure_id')
             ->where('cs.course_id', '=', $id);
    })

    ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
          $join->on(function($on) {
          $on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
          ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
          ->orWhereRaw('elps.examination_id = e.examination_id');
        });								
      
    })
    ->where('e.exam_type', '=', 'q')
    ->where('cscs.is_active', '=', 'y')
    ->select(
        'e.exam_type',
        'e.examination_id',
        'elps.start_time',
        'elps.end_time as end_at',
        'e.name as exam_name',
        'cs.course_id',
        'cs.course_structure_id',
        'e.duration',
        'cscs.course_structure_content_session_id',
        'cc.media_title',
        'cc.media_content',

        /*DB::raw("
            CASE WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
		WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL e.grace_time MINUTE)) THEN 'yet_to_start' 
				WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
				WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
				WHEN(asgn_exm.start_time IS NULL AND e.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
				WHEN(asgn_exm.start_time IS NULL AND e.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL e.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
		END AS exam_scheduled_status
        ")*/
      
      DB::raw("CASE

        /* 1. COMPLETED — if ANY attempt finished */
        WHEN MAX(asgn_exm.end_at) IS NOT NULL
            THEN 'completed'

        /* 2. RESUME */
        WHEN (
            MAX(asgn_exm.start_time) IS NOT NULL
            AND MAX(asgn_exm.end_at) IS NULL
            AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time
        ) THEN 'resume_exam'

        /* 3. YET TO START */
        WHEN (
            MAX(asgn_exm.start_time) IS NULL
            AND MAX(asgn_exm.end_at) IS NULL
            AND e.grace_time IS NULL
            AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time
        ) THEN 'yet_to_start'

        /* 4. UPCOMING */
        WHEN elps.start_time > '".$current_datetime."'
            THEN 'upcoming'

        /* 5. EXPIRED (NO GRACE) */
        WHEN (
            MAX(asgn_exm.start_time) IS NULL
            AND e.grace_time IS NULL
            AND elps.end_time < '".$current_datetime."'
        ) THEN 'expired'

        /* 6. EXPIRED (WITH GRACE) */
        WHEN (
            MAX(asgn_exm.start_time) IS NULL
            AND e.grace_time IS NOT NULL
            AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE)
                < '".$current_datetime."'
        ) THEN 'expired'

    END AS exam_scheduled_status")



    )
    ->groupBy('e.examination_id')
    ->get();    
    //dd($query);
      return DataTables::of($query)
        ->addIndexColumn()
        ->addColumn('action', function($row){
          // Check if the exam status is 'yet_to_start' or 'resume_exam'
          $endAt = Carbon::parse($row->end_at);
          $now   = Carbon::now();
          if (in_array($row->exam_scheduled_status, ['yet_to_start', 'resume_exam'])) {
              $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                        
              $btn .= '<a href="'.Route("myexams.preprocessing",["slug" => str_slug($row->media_title),"id" => $row->media_content,'custom_param' => $row->course_structure_content_session_id]).'" class="dropdown-item">Start Quiz</a>
                          </div>
                      </div>';
              return $btn;
          }
          else if($row->exam_scheduled_status == "completed" && $endAt->greaterThanOrEqualTo($now)){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                        
              $btn .= '<a href="'.Route("myexams.reattempt_exam",["slug" => str_slug($row->media_title),"id" => $row->media_content,'custom_param' => $row->course_structure_content_session_id]).'" class="dropdown-item">Re-attempt Quiz</a>
                          </div>
                      </div>';
              return $btn;
          }
  
          return '';
      })
        ->rawColumns(['action'])
        ->make(true);
    } else {
      $courseStudent = CourseStudentModel::where('course_id', $id)->where('user_id', Auth::User()->id)->first();
      $this->data['certificate'] = null;

      if ($courseStudent) {
        $certificate = StudentCertification::where('course_student_id', $courseStudent->course_student_id)->where('is_publish', 'y')->first();
        if ($certificate) {
          $this->data['certificate'] = $certificate;
        }
      }
       $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

      $per_formance = DB::select('call test_student_course_performance_course_without_quiz(' . $id . ',' . $userId . ')');
      $this->data['course_completion_percentage'] = round($per_formance[0]->total_read_performance_percentage ?? 0);

      $this->data['row'] = Course::find($id);
      $this->data['id'] = $id;
      $this->data['title'] = __('adminstaticword.Quizzes');
      $this->data['custom_js'] = 'course_quizzes.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.quizzes', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }
  
       
}
