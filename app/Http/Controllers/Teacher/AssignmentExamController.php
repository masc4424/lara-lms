<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\common\Utils;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;
use Session;
use App\ExaminationResultDetailsModel;
use App\Models\ActivityLog;
use App\ExaminationModel;
use App\CourseUser;
use App\AssignExamTeacherStudentModel;
use App\ClientSettingsValueModel;
use App\Terms;
class AssignmentExamController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

// public function index(Request $request)
//   {
    
//     if ($request->ajax()) {
//       $results = ExaminationModel::from('adm_tran_examination as e')
//         ->selectRaw("
//           e.examination_id,
//           e.name,
//           elps.start_time,
//           elps.end_time as end_at,
//           elps.due_date,
//           e.status,
//           e.result_publish_type,
//           e.result_process_status,
//           ec.total_marks,
//           c.title,
//           COUNT(DISTINCT aes.student_id) AS total_student,
//           COUNT(
//               DISTINCT IF(
//                 aes.start_time IS NOT NULL 
//                 AND aes.end_at IS NOT NULL,
//                 aes.student_id,
//                 NULL
//               )
//             ) AS total_student_give_exam

//           -- COUNT(DISTINCT aes1.student_id) AS total_student_give_exam,
//           -- SUM(IF(q.question_type_id = 6, 1, 0)) AS des_question
//       ")
//       ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
//       ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
//       ->join('courses as c', 'c.id', '=', 'ecd.course_id')
//       ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
//       ->join('users', 'users.id', '=', 'aet.teacher_id')
//       ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
      
//       /*->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
//         $join->on('elps.examination_id', '=', 'aes.examination_id')
//             ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
//             ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
//             ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
//         })*/

//       ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
//           $join->on(function($on) {
//           $on->whereRaw('elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id')
//           ->orWhereRaw('elps.course_structure_content_session_id = aes.course_structure_content_session_id')
//           ->orWhereRaw('elps.examination_id = e.examination_id')
//           ->orWhereRaw('elps.course_survey_header_id = aes.course_survey_header_id');
//         });				
        
//       })
//       /*->leftJoin('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
//       ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
//           $join->on('aes1.examination_id', '=', 'e.examination_id')
//               ->whereNotNull('aes1.start_time');
//       })
//       ->leftJoin('adm_tran_question as q', function ($join) {
//           $join->on('q.question_id', '=', 'eq.question_id')
//               ->where('q.question_type_id', '=', 6);
//       })*/
      
//       ->where('e.exam_type', '=', 'a')
//       ->where('aet.teacher_id', '=', Auth::User()->id)
//       ->where('e.client_id', '=', Auth::User()->client_id);

//       if($request->exam_name)
//       {
//         $results = $results->where('e.name','like','%'.$request->exam_name.'%')
//         ->whereNotNull('e.name');
//       }

//       // if($request->status){
//       //   if($request->status == 'c') {

//       //     $results = $results->where('e.result_process_status','c');
//       //   } elseif($request->status == 'p') {
//       //     $results = $results->where('e.result_process_status','p');
//       //   } else {
//       //     $results = $results->where('e.result_process_status','i');
//       //   }
//       // }

//       if($request->status){
//         if($request->status == 'on') {

//           $results = $results->where('e.status','on');
//         } else {
//           $results = $results->where('e.status','off');
//         }
//       }

//       if($request->sort_by){
//         if($request->sort_by == 'date_asc') {
//           $results = $results->orderBy('elps.start_time', 'asc');
//         } else if($request->sort_by == 'date_desc') {
//           $results = $results->orderBy('elps.start_time', 'desc');
//         } else {
//           $results = $results->orderBy('elps.start_time', 'desc');
//         }
//       }

//       $results = $results->groupBy('e.examination_id');

//       // $examinations = ExaminationModel::fromSub($results, 't1')
//       //   ->leftJoin('adm_tran_assign_exam_teacher_student as aets', 'aets.examination_id', '=', 't1.examination_id')
//       //   ->selectRaw('
//       //       t1.*,
//       //       SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish
//       //   ')
//       //   ->groupBy('t1.examination_id')
//       //   ->get();

//       $examinations = ExaminationModel::fromSub($results, 't1')
//         ->leftJoin(
//             'adm_tran_assign_exam_teacher_student as aets',
//             'aets.examination_id',
//             '=',
//             't1.examination_id'
//         )
//         ->selectRaw('
//             t1.*,

//             COUNT(DISTINCT aets.assign_exam_student_id) 
//                 AS total_student_assigned_for_review,

//             COUNT(DISTINCT CASE 
//                 WHEN aets.paper_checking_status = "c" 
//                 THEN aets.assign_exam_student_id 
//             END) 
//                 AS total_student_result_publish
//         ')
//         ->groupBy('t1.examination_id')
//         ->get();


//       //  dd($examinations);

//        $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
//             ->first();

//         $isDueDateEnabledForAssignment = ($clientSettings && $clientSettings->due_date_enable_for_assignment === 'y');
//         $isDueDateEnabledForQuiz = ($clientSettings && $clientSettings->due_date_enable_for_quiz === 'y');

//       return DataTables::of($examinations)
//               ->addIndexColumn()
//               ->addColumn('examination_name', function($row){
//                 return '<div class="d-flex flex-column">
//                           <span class="fw-medium">'.$row->name.'</span>
//                           <small class="text-muted">'.$row->title.'</small>
//                         </div>';
//               })
//               ->addColumn('schedule_exam', function($row){
//                 $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
//                 if($row->total_student) {
//                   $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('course_contain_exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
//                 }
//                 return $btn;
//               })
//               ->addColumn('due_date', function ($row) {

//                   $dueDate = $row->due_date ?? $row->end_at;

//                   if (!$dueDate) {
//                       return '-';
//                   }

//                   $due = \Carbon\Carbon::parse($dueDate);
//                   $today = now()->startOfDay();
//                   $dueDay = $due->copy()->startOfDay();

//                   if ($today->gt($dueDay)) {

//                       $daysPast = $dueDay->diffInDays($today);

//                       return '<span class="fw-medium">'
//                           . $daysPast . ' day' . ($daysPast > 1 ? 's' : '') . ' past due'
//                           . '</span>';
//                   }

//                   return $due->format('d-M-Y') . ' at ' . $due->format('h:i A');
//               })


//               ->addColumn('submitted', function ($row) {
//                   return $row->total_student_give_exam ?? 0;
//               })
//               ->addColumn('not_submitted', function ($row) {
//                   return max(0, ($row->total_student ?? 0) - ($row->total_student_give_exam ?? 0));
//               })
//               ->addColumn('reviewed', function ($row) {
//                   return $row->total_student_result_publish ?? 0;
//               })
//               ->addColumn('pending_review', function ($row) {
//                   return max(0, ($row->total_student_assigned_for_review ?? 0) - ($row->total_student_result_publish ?? 0));
//               })

         
//               ->addColumn('result_status', function($row){
//                 if($row->result_process_status == 'c') {
//                   return '<span class="badge bg-label-success">Published</span>';
//                 }
//                 else if($row->result_process_status == 'p') {
//                   return '<span class="badge bg-label-warning">In Progress</span>';
//                 }
//                 else {
//                   return '<span class="badge bg-label-danger">Unpublished</span>';
//                 }
//               })
//               // ->addColumn('action', function($row){
//               // 	$btn = '<div class="d-inline-block">
//               //               <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
//               //               <div class="dropdown-menu dropdown-menu-end m-0">';
//               //                   if($row->result_process_status != 'c' && now() > $row->end_at && $row->total_student_give_exam > 0) {
//               //                     $btn .= '<a href="'.route('teacher.checkIndividualPaper',['a',$row->examination_id]).'" class="dropdown-item">View Submissions</a>';
//               //                   }
//               //                   if ($row->result_process_status != 'c' && now() > $row->end_at && $row->total_student_give_exam > 0 && $row->total_student_result_publish == $row->total_student_give_exam) {
                                  
//               //                     $btn .= '<div class="dropdown-divider"></div>
//               //                             <a href="javascript:void(0);" class="dropdown-item publish-result" 
//               //                                 data-action="'.route('teacher.assignments.publish_result').'" 
//               //                                 data-exam-id="'.$row->examination_id.'" 
//               //                                 data-total-student-give-exam="'.$row->total_student_give_exam.'" 
//               //                                 data-total-student-result-publish="'.$row->total_student_result_publish.'">
//               //                                 Publish Result
//               //                             </a>';
//               //                   }
//               //       $btn .= '</div>
//               //             </div>';
//               //   return $btn;
//               // })
//               ->addColumn('action', function($row){
//                   $btn = '<div class="d-inline-block">
//                               <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
//                                   <i class="text-primary ti ti-dots-vertical"></i>
//                               </a>
//                               <div class="dropdown-menu dropdown-menu-end m-0">';

//                   // Conditions
//                   $examEnded = now() > $row->end_at;
//                   $resultPublished = $row->result_process_status == 'c';
//                   $examStarted = $row->start_time && now()->gte($row->start_time);

//                   if ($examStarted) {
//                       $btn .= '<a href="'.route('teacher.checkIndividualPaper', ['a', $row->examination_id]).'" 
//                                 class="dropdown-item">
//                                   View Submissions
//                               </a>';
//                   } else {
//                       $btn .= '<button class="dropdown-item disabled" type="button">
//                                   View Submissions
//                               </button>';
//                   }

//                   // View Submissions logic
//                   // if (!$resultPublished && $examEnded) {
//                   // $btn .= '<a href="'.route('teacher.checkIndividualPaper', ['a', $row->examination_id]).'" class="dropdown-item">View Submissions</a>';
//                   // } else {
//                   //     $btn .= '<button class="dropdown-item" disabled>View Submissions</button>';
//                   // }

//                   $btn .= '</div></div>';
//                   return $btn;
//               })
//               ->rawColumns(['examination_name','schedule_exam','result_status','action','due_date'])
//               ->make(true);
//     } else {
//       $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
//       $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
//       $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
//       $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
//       return view(theme_teacher.'.assignments.index', $this->data);
//     }
//   }


  public function index(Request $request)
  {
    
    if ($request->ajax()) {
      $results = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time as end_at,
          elps.due_date,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(
              DISTINCT IF(
                aes.start_time IS NOT NULL 
                AND aes.end_at IS NOT NULL,
                aes.student_id,
                NULL
              )
            ) AS total_student_give_exam
        ")
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('courses as c', 'c.id', '=', 'ecd.course_id')
        ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
        ->join('users', 'users.id', '=', 'aet.teacher_id')
        ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
        
        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
            $join->on(function($on) {
            $on->whereRaw('elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id')
            ->orWhereRaw('elps.course_structure_content_session_id = aes.course_structure_content_session_id')
            ->orWhereRaw('elps.examination_id = e.examination_id')
            ->orWhereRaw('elps.course_survey_header_id = aes.course_survey_header_id');
          });				
          
        })
        
        ->where('e.exam_type', '=', 'a')
        ->where('aet.teacher_id', '=', Auth::User()->id)
        ->where('e.client_id', '=', Auth::User()->client_id);

      // Filter by section - need to join with adm_trn_course_user
      if($request->section_id)
      {
        $results = $results->join('adm_trn_course_user as cs', function($join) use ($request) {
          $join->on('cs.course_id', '=', 'ecd.course_id')
              ->where('cs.section_id', '=', $request->section_id)
              ->where('cs.user_id', '=', Auth::User()->id)
              ->where('cs.client_id', '=', Auth::User()->client_id);
        });
      }

      // Filter by course
      if($request->course_id)
      {
        $results = $results->where('ecd.course_id', '=', $request->course_id);
      }

      // Filter by exam name
      if($request->exam_name)
      {
        $results = $results->where('e.name','like','%'.$request->exam_name.'%')
        ->whereNotNull('e.name');
      }

      // Filter by status
      if($request->status){
        if($request->status == 'on') {
          $results = $results->where('e.status','on');
        } else {
          $results = $results->where('e.status','off');
        }
      }

      // Sort by
      if($request->sort_by){
        if($request->sort_by == 'date_asc') {
          $results = $results->orderBy('elps.start_time', 'asc');
        } else if($request->sort_by == 'date_desc') {
          $results = $results->orderBy('elps.start_time', 'desc');
        } else {
          $results = $results->orderBy('elps.start_time', 'desc');
        }
      }

      $results = $results->groupBy('e.examination_id');

      $examinations = ExaminationModel::fromSub($results, 't1')
        ->leftJoin(
            'adm_tran_assign_exam_teacher_student as aets',
            'aets.examination_id',
            '=',
            't1.examination_id'
        )
        ->selectRaw('
            t1.*,

            COUNT(DISTINCT aets.assign_exam_student_id) 
                AS total_student_assigned_for_review,

            COUNT(DISTINCT CASE 
                WHEN aets.paper_checking_status = "c" 
                THEN aets.assign_exam_student_id 
            END) 
                AS total_student_result_publish
        ')
        ->groupBy('t1.examination_id')
        ->get();

      $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
            ->first();

        $isDueDateEnabledForAssignment = ($clientSettings && $clientSettings->due_date_enable_for_assignment === 'y');
        $isDueDateEnabledForQuiz = ($clientSettings && $clientSettings->due_date_enable_for_quiz === 'y');

      return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('examination_name', function($row){
                return '<div class="d-flex flex-column">
                          <span class="fw-medium">'.$row->name.'</span>
                          <small class="text-muted">'.$row->title.'</small>
                        </div>';
              })
              ->addColumn('schedule_exam', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                if($row->total_student) {
                  $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('course_contain_exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              ->addColumn('due_date', function ($row) {

                  $dueDate = $row->due_date ?? $row->end_at;

                  if (!$dueDate) {
                      return '-';
                  }

                  $due = \Carbon\Carbon::parse($dueDate);
                  $today = now()->startOfDay();
                  $dueDay = $due->copy()->startOfDay();

                  if ($today->gt($dueDay)) {

                      $daysPast = $dueDay->diffInDays($today);

                      return '<span class="fw-medium">'
                          . $daysPast . ' day' . ($daysPast > 1 ? 's' : '') . ' past due'
                          . '</span>';
                  }

                  return $due->format('d-M-Y') . ' at ' . $due->format('h:i A');
              })
              ->addColumn('submitted', function ($row) {
                  return $row->total_student_give_exam ?? 0;
              })
              ->addColumn('not_submitted', function ($row) {
                  return max(0, ($row->total_student ?? 0) - ($row->total_student_give_exam ?? 0));
              })
              ->addColumn('reviewed', function ($row) {
                  return $row->total_student_result_publish ?? 0;
              })
              ->addColumn('pending_review', function ($row) {
                  return max(0, ($row->total_student_assigned_for_review ?? 0) - ($row->total_student_result_publish ?? 0));
              })
              ->addColumn('result_status', function($row){
                if($row->result_process_status == 'c') {
                  return '<span class="badge bg-label-success">Published</span>';
                }
                else if($row->result_process_status == 'p') {
                  return '<span class="badge bg-label-warning">In Progress</span>';
                }
                else {
                  return '<span class="badge bg-label-danger">Unpublished</span>';
                }
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                  <i class="text-primary ti ti-dots-vertical"></i>
                              </a>
                              <div class="dropdown-menu dropdown-menu-end m-0">';

                  // Conditions
                  $examEnded = now() > $row->end_at;
                  $resultPublished = $row->result_process_status == 'c';
                  $examStarted = $row->start_time && now()->gte($row->start_time);

                  if ($examStarted) {
                      $btn .= '<a href="'.route('teacher.checkIndividualPaper', ['a', $row->examination_id]).'" 
                                class="dropdown-item">
                                  View Submissions
                              </a>';
                  } else {
                      $btn .= '<button class="dropdown-item disabled" type="button">
                                  View Submissions
                              </button>';
                  }

                  $btn .= '</div></div>';
                  return $btn;
              })
              ->rawColumns(['examination_name','schedule_exam','result_status','action','due_date'])
              ->make(true);
    } else {
      // $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      // $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      // $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
       if(isset($request->term_id)) {
        $this->data['term_id'] = $request->term_id;
      } else {
        // Get first term as default
        $firstTerm = $this->data['terms']->first();
        $this->data['term_id'] = $firstTerm ? $firstTerm->term_id : NULL;
      }
      
      // Get courses for selected term
      if($this->data['term_id']) {
        $this->data['courses'] = \DB::table('adm_trn_course_user as cu')
          ->join('courses as c', 'c.id', '=', 'cu.course_id')
          ->where('cu.user_id', Auth::User()->id)
          ->where('cu.client_id', Auth::User()->client_id)
          ->where('cu.term_id', $this->data['term_id'])
          ->select('c.id', 'c.title')
          ->distinct()
          ->get();
        
        // Set default course_id (first course or from request)
        if(isset($request->course_id)) {
          $this->data['course_id'] = $request->course_id;
        } else {
          $firstCourse = $this->data['courses']->first();
          $this->data['course_id'] = $firstCourse ? $firstCourse->id : NULL;
        }
        
       
      } else {
        $this->data['courses'] = collect();

        $this->data['course_id'] = NULL;
      }
      
      $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
      
      return view(theme_teacher.'.assignments.index', $this->data);
    }
  }
  public function studentSummary(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
              ->addColumn('is_active', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                  }
                  else
                  {
                    $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = '<span class="badge bg-label-success">In Progress</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-success">Marked</span>';
                } 
                return $btn;
              })
              ->addColumn('action', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>';
                  }
                  else
                  {
                    $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
                </a>';
                }
                else
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>';
                }
                  
                  return $btn;
              })
              ->rawColumns(['name','is_active','action'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')

      ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
          $join->on('elps.examination_id', '=', 'aet.examination_id')
              ->orOn('elps.course_structure_content_session_id', '=', 'aet.course_structure_content_session_id')
              ->orOn('elps.routine_lesson_plan_session_id', '=', 'aet.routine_lesson_plan_session_id');
      })

      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.student_exam_list',$this->data);
    }  

  }

  public function studentSummarylist(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
              ->addColumn('is_active', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                  }
                  else
                  {
                    $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = '<span class="badge bg-label-success">In Progress</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-success">Marked</span>';
                } 
                return $btn;
              })
              ->addColumn('action', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>';
                  }
                  else
                  {
                    $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
                </a>';
                }
                else
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>';
                }
                  
                  return $btn;
              })
              ->rawColumns(['name','is_active','action'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.student_exam',$this->data);
    }  

  }

  public function editstudentSummarylist(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
              ->addColumn('is_active', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                  }
                  else
                  {
                    $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = '<span class="badge bg-label-success">In Progress</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-success">Marked</span>';
                } 
                return $btn;
              })
              ->addColumn('action', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>';
                  }
                  else
                  {
                    $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
                </a>';
                }
                else
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>';
                }
                  
                  return $btn;
              })
              ->rawColumns(['name','is_active','action'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.edit_student_exam',$this->data);
    }  

  }

  public function edit_studentSummary(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
              ->addColumn('is_active', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                  }
                  else
                  {
                    $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = '<span class="badge bg-label-success">In Progress</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-success">Marked</span>';
                } 
                return $btn;
              })
              ->addColumn('action', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>';
                  }
                  else
                  {
                    $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
                </a>';
                }
                else
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>';
                }
                  
                  return $btn;
              })
              ->rawColumns(['name','is_active','action'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.edit_student_exam_list',$this->data);
    }  

  }


  
  public function studentSummaryForceOnline(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
              ->addColumn('is_active', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                  }
                  else
                  {
                    $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = '<span class="badge bg-label-success">In Progress</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-success">Marked</span>';
                } 
                return $btn;
              })
              ->addColumn('action', function($row){
                if($row->is_active == 'n')
                {
                  if($row->end_at)
                  {
                    $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>';
                  }
                  else
                  {
                    $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
                  }
                }
                elseif($row->is_active == 'p')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
                </a>';
                }
                else
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>';
                }
                  
                  return $btn;
              })
              ->rawColumns(['name','is_active','action'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                                      ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.section_id','sec.name'])
                                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.student_exam',$this->data);
    }  

  }

  public function publishResult(Request $request)
  {
    DB::beginTransaction();
    try {
       $examination_id = $request->examination_id;
       $examination_details = ExaminationModel::where('examination_id',$examination_id)->first();
         /*$update_inputs = [
          'result_process_status' => 'c',
          'updated_by' => Auth::User()->id
        ];
        DB::table('adm_tran_examination')->where('examination_id',$examination_id)->update($update_inputs);*/
        // For result process //
        ExaminationResultDetailsModel::prepare_exam_result($examination_id);
        
        ActivityLog::create_activity_log('publish result', 'Examination Result Details', $examination_id);
        DB::commit();
        if($request->ajax()) 
        {
          return \Response::json(['status' => 'true', 'success'=> 'Result Published', 'success_details'=> 'Result Published for '.$examination_details->name]);
        }
        else
        {
          Session::flash('success','Result Published');
          Session::flash('success_details','Result Published for '.$examination_details->name);
          return back();
          //return redirect()->route('teacher.assignments');
        }
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  }

  public function question_view(Request $request)
  {
    $formHtml = view(theme_teacher.'.assignments.question_view')->render();
		return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.assignments.question_view')]);
  }
}
