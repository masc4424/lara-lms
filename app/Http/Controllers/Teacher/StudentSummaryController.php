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
use QuestionModel;
use App\ExaminationResultDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherStudentModel;
use App\Models\ActivityLog;

class StudentSummaryController extends Controller
{
  public function checkIndividualPaper(Request $request, $exam_type, $id, $elps_id = null)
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
        $t_s_status = DB::table('adm_tran_examination')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->leftjoin('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->leftjoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id');
  
              //  ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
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
        $examinations = DB::table('adm_tran_assign_exam_teacher_student as tc_al')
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
              'aes.is_excalate',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks"),
              'aes.is_live_streaming_required',    
              'aes.is_photo_verification_required',
              'aes.is_answer_sheet_upload',
              'aes.is_apply_for_reupload_answersheet',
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
              ->addColumn('marks', function($row) {
                return formatNumber($row->marks);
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
              ->addColumn('live_streaming', function($row) {
                $statusClass = $row->is_live_streaming_required == 'y' ? 'bg-label-success' : 'bg-label-danger';
                $statusText = $row->is_live_streaming_required == 'y' ? 'Required' : 'Not Required';
                $inverseStatus = $row->is_live_streaming_required == 'y' ? 'n' : 'y';
                $textColor = $row->is_live_streaming_required == 'y' ? 'text-danger' : 'text-primary';
                
                return '<a href="javascript:void(0);" class="change_live_streaming_status ' . $textColor . '" 
                       data-id="' . $row->assign_exam_student_id . '" 
                       data-action="' . route('teacher.change_live_streaming_status') . '" 
                       data-inverse-status="' . $inverseStatus . '" 
                       style="text-decoration: none;">
                       <span class="badge ' . $statusClass . ' cursor-pointer">' . $statusText . '</span>
                       </a>';
            })
            ->addColumn('photo_verification', function($row) {
                $statusClass = $row->is_photo_verification_required == 'y' ? 'bg-label-success' : 'bg-label-danger';
                $statusText = $row->is_photo_verification_required == 'y' ? 'Required' : 'Not Required';
                $inverseStatus = $row->is_photo_verification_required == 'y' ? 'n' : 'y';
                $textColor = $row->is_photo_verification_required == 'y' ? 'text-danger' : 'text-primary';
                
                return '<a href="javascript:void(0);" class="change_photo_verification_status ' . $textColor . '" 
                       data-id="' . $row->assign_exam_student_id . '" 
                       data-action="' . route('teacher.change_photo_verification_status') . '" 
                       data-inverse-status="' . $inverseStatus . '" 
                       style="text-decoration: none;">
                       <span class="badge ' . $statusClass . ' cursor-pointer">' . $statusText . '</span>
                       </a>';
            })

            ->addColumn('apply_answersheet_upload', function($row) {
              if ($row->is_answer_sheet_upload == 'y' && $row->is_apply_for_reupload_answersheet == 'y') {
                  $action = '<a href="javascript:;" 
                                  data-id="' . $row->assign_exam_student_id . '" 
                                  data-inverse-status="n" 
                                  data-action="' . route("answer_sheet.reupload_answersheet_approve", $row->assign_exam_student_id) . '" 
                                  class="btn btn-primary waves-effect waves-light btn-sm change-reupload-answersheet-approve-status">Approve</a>';
              } else {
                  $action = '-';
              }
              return $action;
            })
              ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end m-0">';
                
                if($row->is_active == 'n')
                {
                    if($row->end_at)
                    {
                        $btn .= '<a class="dropdown-item" href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">Mark Now</a>';
                    }
                    else
                    {
                        $btn .= '<a href="javascript:void(0);" class="dropdown-item text-muted disabled">Mark Now</a>';
                    }
                }
                elseif($row->is_active == 'p')
                {
                    $btn .= '<a class="dropdown-item" href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">Mark Now</a>';
                }
                elseif($row->result_process_status == 'c')
                {
                    $btn .= '<a class="dropdown-item" href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">View Result</a>';
                }
                else
                {
                    $btn .= '<a class="dropdown-item" href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">Check Again</a>';
                }
                
                $btn .= '<div class="dropdown-divider"></div>';
                
                if($row->is_excalate == 'y') {
                    $btn .= '<a href="javascript:void(0);" class="dropdown-item escalate-btn text-warning" 
                           data-student-id="'.$row->assign_exam_student_id.'" 
                           data-student-name="'.$row->name.'"
                           data-is-escalated="y">De Escalate</a>';
                } else {
                    $btn .= '<a href="javascript:void(0);" class="dropdown-item escalate-btn text-danger" 
                           data-student-id="'.$row->assign_exam_student_id.'" 
                           data-student-name="'.$row->name.'"
                           data-is-escalated="n">Escalate</a>';
                }
                
                $btn .= '<div class="dropdown-divider"></div>';
                
                $btn .= '<a href="javascript:void(0);" class="dropdown-item change_photo_verification_status ' . ($row->is_photo_verification_required == 'y' ? 'text-danger' : 'text-primary') . '" 
                       data-id="' . $row->assign_exam_student_id . '" 
                       data-action="' . route('teacher.change_photo_verification_status') . '" 
                       data-inverse-status="' . ($row->is_photo_verification_required == 'y' ? 'n' : 'y') . '">' . 
                       ($row->is_photo_verification_required == 'y' ? 'Photo Verification Not Required' : 'Photo Verification Required') . 
                       '</a>';
                
                $btn .= '<div class="dropdown-divider"></div>';
                
                $btn .= '<a href="javascript:void(0);" class="dropdown-item change_live_streaming_status ' . ($row->is_live_streaming_required == 'y' ? 'text-danger' : 'text-primary') . '" 
                       data-id="' . $row->assign_exam_student_id . '" 
                       data-action="' . route('teacher.change_live_streaming_status') . '" 
                       data-inverse-status="' . ($row->is_live_streaming_required == 'y' ? 'n' : 'y') . '">' . 
                       ($row->is_live_streaming_required == 'y' ? 'Live Streaming Not Required' : 'Live Streaming Required') . 
                       '</a>';
                
                $btn .= '</div>
                </div>';
                
                return $btn;
// ----------------------
              // ->addColumn('action', function($row){
              //   if($row->is_active == 'n')
              //   {
              //     if($row->end_at)
              //     {
              //       $btn = '<a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //       <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
              //       </a>';
              //     }
              //     else
              //     {
              //       $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
              //     }
              //   }
              //   elseif($row->is_active == 'p')
              //   {
              //     $btn = ' <a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //     <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
              //     </a>';
              //   }
              //   elseif($row->result_process_status == 'c')
              //   {
              //     $btn = ' <a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //     <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
              //   </a>';
              //   }
              //   else
              //   {
              //     $btn = ' <a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //       <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
              //     </a>';
              //   }
              //   if($row->is_excalate == 'y') {
              //     $btn .= '<button type="button" class="btn btn-warning btn-sm waves-effect waves-light escalate-btn ms-2 mt-2" 
              //             data-student-id="'.$row->assign_exam_student_id.'" 
              //             data-student-name="'.$row->name.'"
              //             data-is-escalated="y">
              //             De Escalate
              //         </button>';
              //   } else {
              //       $btn .= '<button type="button" class="btn btn-danger btn-sm waves-effect waves-light escalate-btn ms-2 mt-2" 
              //               data-student-id="'.$row->assign_exam_student_id.'" 
              //               data-student-name="'.$row->name.'"
              //               data-is-escalated="n">
              //               Escalate
              //           </button>';
              //   }
              //   $btn .= '<button type="button" 
              //             class="btn btn-sm mt-2 me-2 change_photo_verification_status ' . 
              //             ($row->is_photo_verification_required == 'y' ? 'btn-outline-danger' : 'btn-outline-primary') . '" 
              //             data-id="' . $row->assign_exam_student_id . '" 
              //             data-action="' . route('teacher.change_photo_verification_status') . '" 
              //             data-inverse-status="' . ($row->is_photo_verification_required == 'y' ? 'n' : 'y') . '">
              //             ' . ($row->is_photo_verification_required == 'y' ? 'Photo Verification Not Required' : 'Photo Verification Required') . '
              //         </button>';

              //   $btn .= '<button type="button" 
              //             class="btn btn-sm mt-2 change_live_streaming_status ' . 
              //             ($row->is_live_streaming_required == 'y' ? 'btn-outline-danger' : 'btn-outline-primary') . '" 
              //             data-id="' . $row->assign_exam_student_id . '" 
              //             data-action="' . route('teacher.change_live_streaming_status') . '" 
              //             data-inverse-status="' . ($row->is_live_streaming_required == 'y' ? 'n' : 'y') . '">
              //             ' . ($row->is_live_streaming_required == 'y' ? 'Live Streaming Not Required' : 'Live Streaming Required') . '
              //         </button>';
                  
              //     return $btn;


              // ->addColumn('action', function($row){
              //   $btn = '';
                
              //   // Main action buttons (Mark Now/View Result/Check Again) - outside dropdown
              //   if($row->is_active == 'n')
              //   {
              //       if($row->end_at)
              //       {
              //           $btn = '<a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //           <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
              //           </a>';
              //       }
              //       else
              //       {
              //           $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
              //       }
              //   }
              //   elseif($row->is_active == 'p')
              //   {
              //       $btn = '<a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //       <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
              //       </a>';
              //   }
              //   elseif($row->result_process_status == 'c')
              //   {
              //       $btn = '<a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //       <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
              //       </a>';
              //   }
              //   else
              //   {
              //       $btn = '<a href="'.route('examination.evaluation_marking',$row->assign_exam_student_id).'">
              //       <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
              //       </a>';
              //   }
                
              //   // Kebab menu dropdown - only 3 items
              //   $btn .= ' <div class="d-inline-block">
              //       <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
              //           <i class="text-primary ti ti-dots-vertical"></i>
              //       </a>
              //       <div class="dropdown-menu dropdown-menu-end m-0">';
                
              //   // Escalate/De-escalate option
              //   if($row->is_excalate == 'y') {
              //       $btn .= '<a href="javascript:void(0);" class="dropdown-item escalate-btn text-warning" 
              //              data-student-id="'.$row->assign_exam_student_id.'" 
              //              data-student-name="'.$row->name.'"
              //              data-is-escalated="y">De Escalate</a>';
              //   } else {
              //       $btn .= '<a href="javascript:void(0);" class="dropdown-item escalate-btn text-danger" 
              //              data-student-id="'.$row->assign_exam_student_id.'" 
              //              data-student-name="'.$row->name.'"
              //              data-is-escalated="n">Escalate</a>';
              //   }
                
              //   $btn .= '<div class="dropdown-divider"></div>';
                
              //   // Photo Verification option
              //   $btn .= '<a href="javascript:void(0);" class="dropdown-item change_photo_verification_status ' . ($row->is_photo_verification_required == 'y' ? 'text-danger' : 'text-primary') . '" 
              //          data-id="' . $row->assign_exam_student_id . '" 
              //          data-action="' . route('teacher.change_photo_verification_status') . '" 
              //          data-inverse-status="' . ($row->is_photo_verification_required == 'y' ? 'n' : 'y') . '">' . 
              //          ($row->is_photo_verification_required == 'y' ? 'Photo Verification Not Required' : 'Photo Verification Required') . 
              //          '</a>';
                
              //   $btn .= '<div class="dropdown-divider"></div>';
                
              //   // Live Streaming option
              //   $btn .= '<a href="javascript:void(0);" class="dropdown-item change_live_streaming_status ' . ($row->is_live_streaming_required == 'y' ? 'text-danger' : 'text-primary') . '" 
              //          data-id="' . $row->assign_exam_student_id . '" 
              //          data-action="' . route('teacher.change_live_streaming_status') . '" 
              //          data-inverse-status="' . ($row->is_live_streaming_required == 'y' ? 'n' : 'y') . '">' . 
              //          ($row->is_live_streaming_required == 'y' ? 'Live Streaming Not Required' : 'Live Streaming Required') . 
              //          '</a>';
                
              //   $btn .= '</div>
              //   </div>';
                
              //   return $btn;
              })
              ->rawColumns(['name','is_active','live_streaming','photo_verification','apply_answersheet_upload','action'])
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
      $this->data['exam_details'] = DB::table('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          e.exam_type,
          elps.start_time,
          elps.end_time as end_at,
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
      
      ->leftjoin('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

        $join->on('elps.examination_id', '=', 'aes.examination_id')
 
             ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')

             ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')

             ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');

      })
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
     // ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();



      
      $this->data['sections'] = DB::table('adm_trn_course_user as cu')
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
      $this->data['result_details'] =  DB::table('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data);
      return view(theme_teacher.'.paper_check.individual_paper',$this->data);
    }  

  }

  public function checkBulkPapers(Request $request, $exam_type, $id)
  {
      $this->data['id'] = $id;
      if(!DB::table('adm_tran_examination')->where('examination_id',$id)->exists()) {
        return redirect()->route('admin.index')->withErrors('No examination found from this id');
      }
      $exam_method = DB::table('adm_tran_examination')->where('examination_id',$id)->first('exam_method')->exam_method;
      if($exam_method == 'on')
      {
        $exam_details = DB::table('adm_tran_examination as e')
                          ->selectRaw("
                            e.examination_id,
                            e.name,
                            e.exam_type,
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
                        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                          $join->on('elps.examination_id', '=', 'aes.examination_id')
                  
                               ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                  
                               ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                  
                               ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                  
                        })
                        ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
                          $join->on('aes1.examination_id', '=', 'e.examination_id')
                              ->whereNotNull('aes1.start_time');
                        })
                        ->where('e.exam_type', '=', $exam_type)
                        ->where('aet.teacher_id', '=', Auth::User()->id)
                        ->where('e.client_id', '=', Auth::User()->client_id)
                        ->where('e.examination_id', '=', $id)
                        ->groupBy('e.examination_id')
                        ->first();
        
        $students_given_exam_query = collect(DB::select("SELECT
          u.fname,
          u.lname,
          u.identification_number,
          u.user_img,
          aes.examination_id,
          aes.assign_exam_student_id,
          se.question_id,
          rd.result_details_id,
          rd.weightage AS marks_obtain,
          eq.weightage AS question_weightage
        FROM
          `adm_tran_assign_exam_student` aes
        JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
        JOIN adm_tran_student_examination AS se ON aes.assign_exam_student_id = se.assign_exam_student_id
        JOIN adm_tran_examination_question AS eq ON eq.question_id = se.question_id AND eq.examination_id = aes.examination_id
        LEFT JOIN adm_tran_result_details AS rd ON rd.assign_exam_student_id = se.assign_exam_student_id AND rd.examination_configuration_details_id = se.examination_configuration_details_id AND rd.question_id = se.question_id
        WHERE aes.`examination_id` = $id"));

        $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
          $first = $items->first();
          $data = [
            'student_id' => $first->identification_number,
            'student_name' => $first->fname.' '.$first->lname,
            'student_image' => $first->user_img,
            'total_question_weightage' => $items->sum('question_weightage'),
            'total_marks_obtain' => $items->sum('marks_obtain')
          ];
          foreach ($items->values() as $i => $item) {
            $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
            $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
          }
          return $data;
        })->values();

        $questions = DB::table('adm_tran_examination_question')->where('examination_id', $id)->get();
      }
      //dd($students_given_exam);
      $this->data['exam_details'] = $exam_details;
      $this->data['questions'] = $questions;
      $this->data['students_given_exam'] = $students_given_exam;
      $this->data['sections'] = DB::table('adm_trn_course_user as cu')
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
      $this->data['result_details'] =  DB::table('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();
      return view(theme_teacher.'.paper_check.bulk_papers',$this->data);
  }

  public function checkEditBulkPapers(Request $request, $exam_type, $id)
  {
    $this->data['id'] = $id;
    $exam_method = DB::table('adm_tran_examination')->where('examination_id',$id)->first('exam_method')->exam_method;
    if($exam_method == 'on')
    {
      $exam_details = DB::table('adm_tran_examination as e')
                        ->selectRaw("
                          e.examination_id,
                          e.name,
                          e.exam_type,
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
                      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                        $join->on('elps.examination_id', '=', 'aes.examination_id')
                
                             ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                
                             ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                
                             ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                
                      })
                      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
                        $join->on('aes1.examination_id', '=', 'e.examination_id')
                            ->whereNotNull('aes1.start_time');
                      })
                      ->where('e.exam_type', '=', $exam_type)
                      ->where('aet.teacher_id', '=', Auth::User()->id)
                      ->where('e.client_id', '=', Auth::User()->client_id)
                      ->where('e.examination_id', '=', $id)
                      ->groupBy('e.examination_id')
                      ->first();
      
      $students_given_exam_query = collect(DB::select("SELECT
        u.fname,
        u.lname,
        u.identification_number,
        u.user_img,
        aes.examination_id,
        aes.student_id,
        e.exam_configuration_id,
        aes.assign_exam_student_id,
        se.question_id,
        se.examination_configuration_details_id,
        rd.result_details_id,
        rd.weightage AS marks_obtain,
        eq.weightage AS question_weightage
      FROM `adm_tran_assign_exam_student` AS aes
      JOIN `adm_tran_examination` AS e ON e.examination_id = aes.examination_id
      JOIN `users` AS u ON u.id = aes.student_id AND u.user_type = 's'
      JOIN `adm_tran_student_examination` AS se ON aes.assign_exam_student_id = se.assign_exam_student_id
      JOIN `adm_tran_examination_question` AS eq ON eq.question_id = se.question_id AND eq.examination_id = aes.examination_id
      LEFT JOIN `adm_tran_result_details` AS rd ON rd.assign_exam_student_id = se.assign_exam_student_id AND rd.examination_configuration_details_id = se.examination_configuration_details_id AND rd.question_id = se.question_id
      WHERE aes.`examination_id` = $id"));

      $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
        $first = $items->first();
        $data = [
          'examination_id' => $first->examination_id,
          'exam_configuration_id' => $first->exam_configuration_id,
          'assign_exam_student_id' => $first->assign_exam_student_id,
          'student_id' => $first->student_id,
          'student_unique_id' => $first->identification_number,
          'student_name' => $first->fname.' '.$first->lname,
          'student_image' => $first->user_img,
          'total_question_weightage' => $items->sum('question_weightage'),
          'total_marks_obtain' => $items->sum('marks_obtain')
        ];
        foreach ($items->values() as $i => $item) {
          $data["examination_configuration_details_id_" . $item->question_id] = $item->examination_configuration_details_id;
          $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
          $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
        }
        return $data;
      })->values();

      $questions = DB::table('adm_tran_examination_question as eq')
                     ->join('adm_tran_question as q', 'q.question_id','eq.question_id')
                     ->where('eq.examination_id', $id)->get(['eq.*','q.question_type_id']);
    }
    //dd($students_given_exam);
    $this->data['exam_details'] = $exam_details;
    $this->data['questions'] = $questions;
    $this->data['students_given_exam'] = $students_given_exam;
    $this->data['sections'] = DB::table('adm_trn_course_user as cu')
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
    $this->data['result_details'] =  DB::table('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                          ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                          ->first();
    return view(theme_teacher.'.paper_check.edit_bulk_papers',$this->data);
  }

  public function saveBulkPapers(Request $request, $exam_type, $id)
  {
    $exam_details = DB::table('adm_tran_examination')->where('examination_id',$id)->first();
    if($request->isMethod('post')) {
      DB::beginTransaction();
      try {
        $teacherId = Auth::User()->id;
        if (!empty($request->student_marks)) {
          foreach($request->student_marks as $student_marks)
          {
            foreach($student_marks['questions'] as $question)
            {
              if((int)$question['question_marks']<=0) {
                $answer_status = 'i';
              } else if($question['question_marks']<$question['question_weightage']) {
                $answer_status = 'p';
              } else {
                $answer_status = 'c';
              }
              $insert_inputs = [
                'assign_exam_student_id' => $student_marks['assign_exam_student_id'],
                'examination_id' => $student_marks['examination_id'],
                'exam_configuration_id' => $student_marks['exam_configuration_id'],
                'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                'student_id' => $student_marks['student_id'],
                'question_id' => $question['question_id'],
                'question_type_id' => $question['question_type'],
                'answer_status' => $answer_status,
                'weightage' => $question['question_marks'],
                'created_by' => $teacherId
              ];
              $update_inputs = [
                'weightage' => $question['question_marks'],
                'answer_status' => $answer_status,
                'updated_by' => $teacherId
              ];
              $result_object = DB::table('adm_tran_result_details')->where('assign_exam_student_id',$student_marks['assign_exam_student_id'])->where('question_id',$question['question_id']);
              if($result_object->exists())
              {
                //dd($update_inputs);
                $updateId = $result_object->first()->result_details_id;
                $result_object->update($update_inputs);
                //ActivityLog::create_activity_log('update', 'Result Details', $updateId);
              }
              else
              {
                $insertId = DB::table('adm_tran_result_details')->insertGetId($insert_inputs);
                //ActivityLog::create_activity_log('create', 'Result Details', $insertId); 
              }
            }
            /*update status :  p = Partial Complete, c = Complete*/
            AssignExamTeacherStudentModel::where('assign_exam_student_id',$student_marks['assign_exam_student_id'])->where('examination_id',$student_marks['examination_id'])->update(['paper_checking_status'=>'c']);
          }
        }
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>'Bulk Marks Entry']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> $exam_details->name]));
        return redirect()->route('teacher.checkBulkPapers',[$exam_details->exam_type, $id]);
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }
  }

  public function updateEscalationStatus(Request $request)
  {
      try {
          $assignExamStudentId = $request->assign_exam_student_id;
          $isEscalate = $request->is_excalate; 
          
          // Validate inputs
          if (!$assignExamStudentId || !in_array($isEscalate, ['y', 'n'])) {
              return response()->json([
                  'success' => false,
                  'message' => 'Invalid parameters provided.'
              ]);
          }
          
          // Start database transaction
          DB::beginTransaction();
          
          // Update the escalation status
          $updated = DB::table('adm_tran_assign_exam_student')
              ->where('assign_exam_student_id', $assignExamStudentId)
              ->update([
                  'is_excalate' => $isEscalate, // Fixed typo: was is_excalate
                  'updated_at' => now()
              ]);
          
          if (!$updated) {
              DB::rollBack();
              return response()->json([
                  'success' => false,
                  'message' => 'Failed to update escalation status.'
              ]);
          }
          
          // If de-escalating (is_excalate = 'n'), remove record from activity table
          if ($isEscalate === 'n') {
              $deleted = DB::table('adm_tran_assign_exam_student_activity')
                  ->where('assign_exam_student_id', $assignExamStudentId)
                  ->delete();
              
              // Log for debugging (optional)
              \Log::info("Deleted {$deleted} records from activity table for student ID: {$assignExamStudentId}");
          }
          
          // Commit the transaction
          DB::commit();
          
          $message = $isEscalate === 'y' 
              ? 'Student has been escalated successfully.' 
              : 'Student has been de-escalated successfully.';
              
          return response()->json([
              'success' => true,
              'message' => $message
          ]);
          
      } catch (Exception $e) {
          // Rollback transaction on error
          DB::rollBack();
          
          \Log::error('Escalation update error: ' . $e->getMessage());
          
          return response()->json([
              'success' => false,
              'message' => 'An error occurred while updating escalation status.'
          ]);
      }
  }
  public function change_photo_verification_status(Request $request)
  {

    if ($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'status' => 'required|in:y,n',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {
                $data = AssignExamStudentModel::findOrFail($request->id);
                $data->is_photo_verification_required = $request->status;
                $data->save();

                ActivityLog::create_activity_log('change photo verification status', 'Assign Exam Student', $request->id);

                DB::commit();

                $msgKey = $data->is_photo_verification_required === 'y' ? 'Photo verification required' : 'Photo verification not required';

                return response()->json([
                    'success' => $msgKey
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['error' => 'Something went wrong.']);
            }
        }
    }
  }

  public function change_live_streaming_status(Request $request)
  {
    
    if ($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'status' => 'required|in:y,n',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {
                $data = AssignExamStudentModel::findOrFail($request->id);
                $data->is_live_streaming_required = $request->status;
                $data->save();

                ActivityLog::create_activity_log('change live streaming status', 'Assign Exam Student', $request->id);

                DB::commit();

                $msgKey = $data->is_live_streaming_required === 'y' ? 'Live streaming required' : 'Live streaming not required';

                return response()->json([
                    'success' => $msgKey
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['error' => 'Something went wrong.']);
            }
        }
    }
  }

  public function change_status(Request $request)
  {
    if ($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'id' => 'required',
        'status' => 'required',
      ]);

      if ($validator->fails()) {
        return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
            $data = AssignExamStudentModel::findOrFail($request->id);
            $data->is_apply_for_reupload_answersheet = $request->status;
            $data->is_answer_sheet_upload = 'n';

            $data->save();
            DB::commit();

            $status_change = ['module' => __('adminstaticword.ApproveReanswersheetUpload'), 'title' => $data->term_name];
            return response()->json(['success' => ($data->is_apply_for_reupload_answersheet == 'n') ? trans('flash.ReuploadAnswersheetApproveStatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Server error. Please try again later.']);
        }
      }
    }
  }

}
