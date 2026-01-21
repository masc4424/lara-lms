<?php

namespace App\Http\Controllers\Teacher;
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

use App\CoursePageModel;
use App\Course;
use App\Terms;
use App\ExaminationModel;


class CourseAssignmentController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

//   public function index(Request $request, $id)
//   {
//     $user_id = Auth::id();
//     if ($request->ajax()) {
//        $query = ExaminationModel::from('adm_tran_examination as e')
//         ->leftjoin('adm_tran_assign_exam_student as asgn_exm', 'asgn_exm.examination_id', '=', 'e.examination_id')
//         ->join('adm_tran_course_content as cc', 'e.examination_id', '=', 'cc.media_content')
//         ->join('adm_tran_course_structure_content_session as cscs', 'cc.course_content_id', '=', 'cscs.course_content_id')
//         ->join('adm_tran_course_structure as cs', function($join) use($id) {
//             $join->on('cs.course_structure_id', '=', 'cscs.course_structure_id')
//                 ->where('cs.course_id', '=', $id);
//         })

//          ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
//                 $join->on(function($on) {
//                 $on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
//                 ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
//                 ->orWhereRaw('elps.examination_id = e.examination_id');
//               });								
            
//           })

//         ->where('e.exam_type', '=', 'a')
//       //   ->where(function ($query) use ($user_id) {
//       //     // Apply the condition based on `created_by`
//       //     $query->where('cscs.created_by', $user_id)
//       //           ->orWhere(function ($query) use ($user_id) {
//       //               $query->where('cscs.created_by', '!=', $user_id)
//       //                     ->where('cscs.is_active', 'y');
//       //           });
//       // })
//         ->select(
//             'e.exam_type',
//             'e.examination_id',
//             'elps.start_time',
//             'elps.end_time as end_at',
//             'e.status',
//             'e.result_publish_type',
//             'e.result_process_status',
//             'e.name as exam_name',
//             'cs.course_id',
//             'cs.course_structure_id',
//             'e.duration',
//             'cscs.course_structure_content_session_id',
//             'cc.media_title',
//             'cc.media_content',

//           DB::raw("
//               CASE 
//                   WHEN (elps.start_time IS NULL AND elps.end_time IS NULL) 
//                       THEN 'not_scheduled'
//                   WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND elps.end_time) 
//                       THEN 'yet_to_start'
//                   WHEN (asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND elps.end_time) 
//                       THEN 'resume_exam'
//                   WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NOT NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE)) 
//                       THEN 'yet_to_start'
//                   WHEN (elps.start_time > CURRENT_TIMESTAMP) 
//                       THEN 'upcoming'
//                   WHEN (elps.start_time < CURRENT_TIMESTAMP) 
//                       THEN 'completed'
//                   WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NULL AND elps.end_time < CURRENT_TIMESTAMP) 
//                       THEN 'expired'
//                   WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NOT NULL AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE) < CURRENT_TIMESTAMP) 
//                       THEN 'expired'
//               END as exam_scheduled_status
//           ")
//       )
//     ->groupBy('e.examination_id')
//     ->get(); 
//       return DataTables::of($query)
//         ->addIndexColumn()
//         ->addColumn('action', function($row) {

//           $isScheduled = !empty($row->start_time) && !empty($row->end_at);
//           $disabledClass = $isScheduled ? '' : 'disabled text-muted';
//           $disabledAttr  = $isScheduled ? '' : 'style="pointer-events:none;cursor:not-allowed;"';
//           $tooltip = $isScheduled ? '' : 'title="Exam is not scheduled yet"';

//           $btn = '<div class="d-inline-block">
//                       <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
//                       <div class="dropdown-menu dropdown-menu-end m-0">';
          
//           $btn .= '<a href="' . route("myexams.preprocessing", ["slug" => str_slug($row->media_title), "id" => $row->media_content,'custom_param' => $row->course_structure_content_session_id]) . '" class="dropdown-item">View Assignment</a>
//                    <div class="dropdown-divider"></div>';
      
//           $btn .= '<form class="form-delete" id="form_delete_' . $row->examination_id . '" data-title="' . $row->exam_name . '" action="' . route("course.delete_content", [$row->course_id, $row->course_structure_content_session_id]) . '" method="post">
//                       ' . csrf_field() . '
//                       <button type="submit" class="dropdown-item text-danger">Delete</button>
//                    </form>
//                    <div class="dropdown-divider"></div>';
      
//           // $btn .= '<a href="' . route('teacher.assignments.student_summary', $row->examination_id) . '" class="dropdown-item">View Submissions</a>'; 
//           $btn .= '<a href="'.route('teacher.examination.student_summary', [$row->media_content, $row->course_id]).'"
//                 class="dropdown-item '.$disabledClass.'"
//                 '.$disabledAttr.' '.$tooltip.'>
//                 View Submissions
//             </a>';


//           if (
//               $row->result_process_status != 'c' &&
//               now() > $row->end_at
//           ) {
//               $btn .= '<div class="dropdown-divider"></div>
//                       <a href="javascript:void(0);" 
//                           class="dropdown-item publish-result '.$disabledClass.'" 
//                           '.$disabledAttr.' '.$tooltip.'
//                           data-action="' . route('teacher.assignments.publish_result') . '" 
//                           data-exam-id="' . $row->examination_id . '" 
//                           >
//                           Publish Result
//                       </a>
//                        <div class="dropdown-divider"></div>';
//           }


      
//           $btn .= '<a href="'.route('teacher.reports.examination').'"
//                   class="dropdown-item publish-result'.$disabledClass.'"
//                   '.$disabledAttr.' '.$tooltip.'>
//                   View Result
//               </a>';

      
//           $btn .= '</div></div>';

//           $btn.= '<a href="'.route('teacher.course_contain_exam_setup.edit', [$row->examination_id,$row->course_id,$row->course_structure_id]).'" class="btn btn-sm btn-icon item-edit" ><i class="text-primary ti ti-pencil"></i></a>';
      
//           return $btn;
//       })
      
//         ->rawColumns(['action'])
//         ->make(true);
//     } else {
//       $this->data['row'] = Course::find($id);
//       $this->data['title'] = __('adminstaticword.Assignment');
//       $this->data['custom_js'] = 'course_assignment.js';
//       $this->data['tab_content'] = view(view_teacher.'.course.tabs.assignment', $this->data)->render();
//       return view(view_teacher.'.course.form', $this->data);
//     }
//   }
  
public function index(Request $request, $id)
{
    $user_id = Auth::id();
    if ($request->ajax()) {
        $results = ExaminationModel::from('adm_tran_examination as e')
            ->leftjoin('adm_tran_assign_exam_student as asgn_exm', 'asgn_exm.examination_id', '=', 'e.examination_id')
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
            ->where('e.exam_type', '=', 'a')
            ->selectRaw("
                e.exam_type,
                e.examination_id,
                elps.start_time,
                elps.end_time as end_at,
                elps.due_date,
                e.status,
                e.result_publish_type,
                e.result_process_status,
                e.name as exam_name,
                cs.course_id,
                cs.course_structure_id,
                e.duration,
                cscs.course_structure_content_session_id,
                cc.media_title,
                cc.media_content,
                COUNT(DISTINCT asgn_exm.student_id) AS total_student,
                COUNT(
                    DISTINCT IF(
                        asgn_exm.start_time IS NOT NULL 
                        AND asgn_exm.end_at IS NOT NULL,
                        asgn_exm.student_id,
                        NULL
                    )
                ) AS total_student_give_exam,
                CASE 
                    WHEN (elps.start_time IS NULL AND elps.end_time IS NULL) 
                        THEN 'not_scheduled'
                    WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND elps.end_time) 
                        THEN 'yet_to_start'
                    WHEN (asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND elps.end_time) 
                        THEN 'resume_exam'
                    WHEN (asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND e.grace_time IS NOT NULL AND CURRENT_TIMESTAMP BETWEEN elps.start_time AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE)) 
                        THEN 'yet_to_start'
                    WHEN (elps.start_time > CURRENT_TIMESTAMP) 
                        THEN 'upcoming'
                    WHEN (elps.start_time < CURRENT_TIMESTAMP) 
                        THEN 'completed'
                    WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NULL AND elps.end_time < CURRENT_TIMESTAMP) 
                        THEN 'expired'
                    WHEN (asgn_exm.start_time IS NULL AND e.grace_time IS NOT NULL AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE) < CURRENT_TIMESTAMP) 
                        THEN 'expired'
                END as exam_scheduled_status
            ")
            ->groupBy('e.examination_id');

        $query = ExaminationModel::fromSub($results, 't1')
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

        return DataTables::of($query)
            ->addIndexColumn()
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
            ->addColumn('action', function($row) {
                $isScheduled = !empty($row->start_time) && !empty($row->end_at);
                $disabledClass = $isScheduled ? '' : 'disabled text-muted';
                $disabledAttr  = $isScheduled ? '' : 'style="pointer-events:none;cursor:not-allowed;"';
                $tooltip = $isScheduled ? '' : 'title="Exam is not scheduled yet"';

                $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                
                $btn .= '<a href="' . route("myexams.preprocessing", ["slug" => str_slug($row->media_title), "id" => $row->media_content,'custom_param' => $row->course_structure_content_session_id]) . '" class="dropdown-item">View Assignment</a>
                        <div class="dropdown-divider"></div>';
            
                $btn .= '<form class="form-delete" id="form_delete_' . $row->examination_id . '" data-title="' . $row->exam_name . '" action="' . route("course.delete_content", [$row->course_id, $row->course_structure_content_session_id]) . '" method="post">
                            ' . csrf_field() . '
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                        <div class="dropdown-divider"></div>';
            
                // $btn .= '<a href="'.route('teacher.examination.student_summary', [$row->media_content, $row->course_id]).'"
                //     class="dropdown-item '.$disabledClass.'"
                //     '.$disabledAttr.' '.$tooltip.'>
                //     View Submissions
                // </a>';
                $btn .= '<a href="'.route('teacher.checkIndividualPaper', ['a', $row->media_content]).'" 
                               class="dropdown-item '.$disabledClass.'"
                            '.$disabledAttr.' '.$tooltip.'>
                            View Submissions
                              </a>';

                if (
                    $row->result_process_status != 'c' &&
                    now() > $row->end_at
                ) {
                    $btn .= '<div class="dropdown-divider"></div>
                            <a href="javascript:void(0);" 
                                class="dropdown-item publish-result '.$disabledClass.'" 
                                '.$disabledAttr.' '.$tooltip.'
                                data-action="' . route('teacher.assignments.publish_result') . '" 
                                data-exam-id="' . $row->examination_id . '" 
                                >
                                Publish Result
                            </a>
                            <div class="dropdown-divider"></div>';
                }

                $btn .= '<a href="'.route('teacher.reports.examination').'"
                        class="dropdown-item publish-result'.$disabledClass.'"
                        '.$disabledAttr.' '.$tooltip.'>
                        View Result
                    </a>';

                $btn .= '</div></div>';

                $btn.= '<a href="'.route('teacher.course_contain_exam_setup.edit', [$row->examination_id,$row->course_id,$row->course_structure_id]).'" class="btn btn-sm btn-icon item-edit" ><i class="text-primary ti ti-pencil"></i></a>';
            
                return $btn;
            })
            ->rawColumns(['schedule_exam', 'due_date', 'action'])
            ->make(true);
    } else {
        $this->data['row'] = Course::find($id);
        $this->data['title'] = __('adminstaticword.Assignment');
        $this->data['custom_js'] = 'course_assignment.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.assignment', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data);
    }
}
       
}
