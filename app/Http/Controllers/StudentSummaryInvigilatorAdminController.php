<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\common\Utils;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;
use Carbon\Carbon;
use Session;
use QuestionModel;
use App\ExaminationResultDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherStudentModel;
use App\Models\ActivityLog;
use App\ExaminationModel;
use App\Models\ExamSlotModel;
use App\CourseUser;
use App\Models\AssignExamStudentActivity;
use App\Models\SendExamBacklogModel;
use Illuminate\Support\Str;
use App\Models\User;
use App\Helpers\ImageHelper;

class StudentSummaryInvigilatorAdminController extends Controller
{
  public function checkIndividualPaper(Request $request, $exam_type, $id, $slot_invigilator_id)
  {
    $currentDateTime = Carbon::now('Asia/Kolkata');
    $currentDate = Carbon::today('Asia/Kolkata');
 

    // dd($currentDateTime);
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
       
         $examinations = ExaminationModel::from('adm_tran_examination AS e')
         ->join('adm_tran_exam_slot AS es', 'es.exam_slot_id','=','e.exam_slot_id')
         ->join('adm_tran_exam_slot_invigilator AS esi', function($join) use($id, $slot_invigilator_id){

          $join->on('es.exam_slot_id', '=', 'esi.exam_slot_id')
          ->where('esi.exam_slot_invigilator_id',$slot_invigilator_id );
         })
         ->join('adm_tran_exam_slot_invigilator_student AS esis', 'esis.exam_slot_invigilator_id', 'esi.exam_slot_invigilator_id')
         ->join('adm_tran_assign_exam_student AS aes', function($join) use($id, $slot_invigilator_id){
          $join->on('aes.assign_exam_student_id','esis.assign_exam_student_id')
          ->on('e.examination_id', '=', 'aes.examination_id');
         })
         ->join('users AS u', 'u.id','aes.student_id')
         ->leftJoin('adm_tran_examination_lesson_plan_schedule AS elps', 'e.examination_id', '=', 'elps.examination_id')
         ->where('e.examination_id', $id)
         ->select(
            'u.full_name as name',
            'u.email',
            'aes.assign_exam_student_id',
            'aes.is_answer_sheet_upload',
            'aes.all_question_one_file_upload',
            'aes.is_apply_for_reupload_answersheet',
            'e.result_process_status',
            'aes.is_excalate',
            'aes.is_photo_verification_required',
            'aes.is_live_streaming_required',
            'es.exam_end_at as end_time',
            'elps.start_time as schedule_start_time',
            'elps.end_time as schedule_end_time'

           
          )
          ->selectRaw('case 
            when DATE(es.exam_end_at) < "'.$currentDateTime->format('Y-m-d').'" and aes.end_at is null then "e"
            when es.exam_start_at > "'.$currentDateTime->format('Y-m-d H:i:s').'" then "yts"
            when es.exam_start_at is not null and aes.start_time is not null and aes.end_at is not null and aes.all_question_one_file_upload is not null and aes.is_answer_sheet_upload = \'y\' and es.exam_end_at > "'.$currentDateTime->format('Y-m-d H:i:s').'" then "au"
            when es.exam_start_at is not null and aes.start_time is not null and aes.end_at is not null and aes.all_question_one_file_upload is null and aes.is_answer_sheet_upload != \'y\' and es.exam_end_at <= "'.$currentDateTime->format('Y-m-d H:i:s').'" then "anu"
            when es.exam_end_at <= "'.$currentDateTime->format('Y-m-d H:i:s').'" and aes.end_at is not null and aes.all_question_one_file_upload is not null then "c"
            when es.exam_start_at is not null and aes.start_time is not null and aes.end_at is null then "at"
            when es.exam_start_at is not null and aes.start_time is null and aes.end_at is null then "nat"
            else "p" end as is_active')
        ->groupBy('esis.exam_slot_invigilator_student_id');


         if (!empty($status)) {
              $examinations->having('is_active', '=', $status);
          }

         
          $examinations = $examinations->get();
          // dd($examinations);
          return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                return '<div class="d-flex flex-column">
                          <span class="emp_name text-truncate">'.$row->name.'</span>
                          <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                        </div>';
              })
            ->addColumn('is_active', function($row){
                if ($row->is_active == 'yts') {
                    return '<span class="badge bg-label-warning">Yet to start</span>';
                } elseif ($row->is_active == 'r') {
                    return '<span class="badge bg-label-danger">Running</span>';
                }
                 elseif ($row->is_active == 'at') {
                    return '<span class="badge bg-label-success">Attempted</span>';
                } elseif ($row->is_active == 'nat') {
                    return '<span class="badge bg-label-danger">Not Attempted</span>';
                } elseif ($row->is_active == 'ns') {
                    return '<span class="badge bg-label-danger">Not Submitted</span>';
                }
                 elseif ($row->is_active == 'au') {
                    return '<span class="badge bg-label-success">Answersheet Uploaded</span>';
                }
                elseif ($row->is_active == 'anu') {
                    return '<span class="badge bg-label-warning">Answersheet Not Uploaded</span>';
                }
                elseif ($row->is_active == 'c') {
                    return '<span class="badge bg-label-success">Completed</span>';
                }
                elseif ($row->is_active == 'e') {
                    return '<span class="badge bg-label-danger">Expired</span>';
                }
                 else {
                    return '<span class="badge bg-label-info">In Progress</span>';
                } 
            })

          

            ->addColumn('apply_answersheet_upload', function($row) {
              if ($row->is_answer_sheet_upload == 'y' && $row->is_apply_for_reupload_answersheet == 'y') {
                  $action = '<a href="javascript:;" 
                                  data-id="' . $row->assign_exam_student_id . '" 
                                  data-inverse-status="n" 
                                  data-action="' . route("admin_answer_sheet.reupload_answersheet_approve.live", $row->assign_exam_student_id) . '" 
                                  class="btn btn-primary waves-effect waves-light btn-sm change-reupload-answersheet-approve-status">Approve</a>';
              } else {
                  $action = '-';
              }
              return $action;
            })
            ->addColumn('action', function($row) use ($id){
                $isExamEnded = $row->end_time && now() > $row->end_time;
                $disabledClass = $isExamEnded ? 'disabled opacity-50' : '';
                $disabledAttr = $isExamEnded ? 'disabled' : '';
                
                // Check if answer sheet is uploaded
                $isAnswerSheetUploaded = ($row->is_answer_sheet_upload == 'y' && $row->all_question_one_file_upload != NULL);
                    
                $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end m-0 pe-4 w-25">';
                
                    // Answer Sheet Upload - Disabled if already uploaded
                    if ($isAnswerSheetUploaded) {
                        $btn .= '<a class="dropdown-item ps-2 disabled text-muted" style="pointer-events: none; opacity: 0.6;">Answer Sheet Upload</a>';
                    } else {
                        $btn .= '<a class="dropdown-item ps-2" href="'.route('admin.answer_sheet.answersheet_view', $row->assign_exam_student_id).'">Answer Sheet Upload</a>';
                    }
                    
                    // View Answer Sheet - Only if uploaded
                    if ($isAnswerSheetUploaded) {
                      $btn .= '<a class="dropdown-item ps-2" href="'.route('admin.answer_sheet.answersheet_paper', $row->assign_exam_student_id).'" target="_blank">View Answer Sheet</a>';
                      
                      // Reset Upload Button - Only show if answer sheet is uploaded
                      $btn .= '<form method="POST" action="' . route('reset_answer_upload.live', $row->assign_exam_student_id) . '" class="reset-upload-form" style="margin: 0;">
                                  ' . csrf_field() . '
                                  <input type="hidden" name="student_name" value="' . htmlspecialchars($row->name) . '">
                                  <button type="submit" 
                                      class="dropdown-item ps-2" 
                                      style="background: none; border: none; cursor: pointer; text-align: left; width: 100%; color: #d9534f;">
                                      Reset Upload
                                  </button>
                              </form>';
                    }
                    
                    // Send Link Button - Only show if exam has ended and answer sheet not uploaded
                    $examEndTime = $row->schedule_end_time ?? $row->end_time;
                    $currentTime = now();
                    $isExamEnded = $examEndTime && $currentTime->greaterThan($examEndTime);
                    $isAnswerSheetNotUploaded = !$isAnswerSheetUploaded;
                    
                    if ($isExamEnded && $isAnswerSheetNotUploaded) {
                        $btn .= '<button type="button" 
                                    class="dropdown-item ps-2 send-exam-link-btn" 
                                    data-assign-exam-student-id="' . $row->assign_exam_student_id . '" 
                                    data-examination-id="' . $id . '"
                                    data-action="' . route('sendExamLink.live', [$row->assign_exam_student_id, $id]) . '"
                                    style="background: none; border: none; cursor: pointer; text-align: left; width: 100%;">
                                    Send Link
                                </button>';
                    }

                    $btn .= '
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
                      <span class="me-2">Escalate</span>
                      <label class="switch mb-0">
                        <input type="checkbox"
                                  class="switch-input escalate-toggle"
                                  data-student-id="' . $row->assign_exam_student_id . '"
                                  data-student-name="' . $row->name . '"
                                  ' . ($row->is_excalate == 'y' ? 'checked' : '') . '>
                        <span class="switch-toggle-slider">
                          <span class="switch-on"></span>
                          <span class="switch-off"></span>
                        </span>
                      </label>
                    </div>';
                  
                  $btn .= '
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
                      <span class="me-2">Photo Verification</span>
                      <label class="switch mb-0">
                        <input type="checkbox"
                            class="switch-input change_photo_verification_status"
                            data-id="' . $row->assign_exam_student_id . '"
                            data-action="' . route('change_photo_verification_status.live') . '"
                            ' . ($row->is_photo_verification_required == 'y' ? 'checked' : '') . '>
                        <span class="switch-toggle-slider">
                          <span class="switch-on"></span>
                          <span class="switch-off"></span>
                        </span>
                      </label>
                    </div>';
                  
                  $btn .= '
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
                      <span class="me-2">Live Streaming</span>
                      <label class="switch mb-0">
                        <input type="checkbox"
                          class="switch-input change_live_streaming_status"
                          data-id="' . $row->assign_exam_student_id . '"
                          data-action="' . route('change_live_streaming_status.live') . '"
                          ' . ($row->is_live_streaming_required == 'y' ? 'checked' : '') . '>
                        <span class="switch-toggle-slider">
                          <span class="switch-on"></span>
                          <span class="switch-off"></span>
                        </span>
                      </label>
                    </div>';
                    $btn .= '</div>
                    </div>';
                    
                    return $btn;

            })
              ->rawColumns(['name','is_active','apply_answersheet_upload','action'])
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
      $this->data['slot_invigilator_id'] = $slot_invigilator_id;
      $this->data['exam_details'] = ExamSlotModel::from('adm_tran_exam_slot as s')
        ->join('adm_tran_exam_slot_invigilator as si', 'si.exam_slot_id', '=', 's.exam_slot_id')
        ->where('si.exam_slot_invigilator_id', $slot_invigilator_id)
        ->select('s.*')
        ->first();

      $this->data['exam_info'] = ExaminationModel::where('adm_tran_examination.examination_id', $id)
          ->select('adm_tran_examination.examination_id', 'adm_tran_examination.name')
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

      //dd($this->data);
      return view(theme_admin.'.live_exam_admin.individual_paper_live',$this->data);
    }  

  }

  public function checkBulkPapers(Request $request, $exam_type, $id)
  {
    if(!permissionCheck(['teacher_checkBulkPapers','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
      $this->data['id'] = $id;
      if(!ExaminationModel::where('examination_id',$id)->exists()) {
        return redirect()->route('admin.index')->withErrors('No examination found from this id');
      }
      $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
      if($exam_method == 'on')
      {
        $exam_details = ExaminationModel::from('adm_tran_examination as e')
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

        $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
      }
      //dd($students_given_exam);
      $this->data['exam_details'] = $exam_details;
      $this->data['questions'] = $questions;
      $this->data['students_given_exam'] = $students_given_exam;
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
      return view(theme_admin.'.live_exam_admin.bulk_papers_live',$this->data);
  }

  public function checkEditBulkPapers(Request $request, $exam_type, $id)
  {
    $this->data['id'] = $id;
    $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
    if($exam_method == 'on')
    {
      $exam_details = ExaminationModel::from('adm_tran_examination as e')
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

      $questions = ExaminationQuestionModel::from('adm_tran_examination_question as eq')
                     ->join('adm_tran_question as q', 'q.question_id','eq.question_id')
                     ->where('eq.examination_id', $id)->get(['eq.*','q.question_type_id']);
    }
    //dd($students_given_exam);
    $this->data['exam_details'] = $exam_details;
    $this->data['questions'] = $questions;
    $this->data['students_given_exam'] = $students_given_exam;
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
    return view(theme_admin.'.live_exam_admin.edit_bulk_papers_live',$this->data);
  }

  public function saveBulkPapers(Request $request, $exam_type, $id)
  {
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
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
              $result_object = ExaminationResultDetailsModel::where('assign_exam_student_id',$student_marks['assign_exam_student_id'])->where('question_id',$question['question_id']);
              if($result_object->exists())
              {
                //dd($update_inputs);
                $updateId = $result_object->first()->result_details_id;
                $result_object->update($update_inputs);
                //ActivityLog::create_activity_log('update', 'Result Details', $updateId);
              }
              else
              {
                $insertId = ExaminationResultDetailsModel::create($insert_inputs)->result_details_id;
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
        return redirect()->route('checkBulkPapers.live',[$exam_details->exam_type, $id]);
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
          $updated = AssignExamStudentModel::where('assign_exam_student_id', $assignExamStudentId)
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
              $deleted = AssignExamStudentActivity::where('assign_exam_student_id', $assignExamStudentId)
                  ->delete();
              
              // Log for debugging (optional)
              \Log::info("Deleted {$deleted} records from activity table for Learner ID: {$assignExamStudentId}");
          }
          
          // Commit the transaction
          DB::commit();
          
          $message = $isEscalate === 'y' 
              ? 'Learner has been escalated successfully.' 
              : 'Learner has been de-escalated successfully.';
              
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
            $data->all_question_one_file_upload = null;
            $data->annoted_file = null;
            $data->is_upload_one_pdf = 'n';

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

  public function sendExamLink(Request $request, $assign_exam_student_id, $examination_id)
  {
      try {
          // Get student_id from AssignExamStudentModel
          $assignExamStudent = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
          
          if (!$assignExamStudent) {
              return response()->json([
                  'error' => 'Learner assignment not found!'
              ], 404);
          }
          
          $studentId = $assignExamStudent->student_id;
          
          // Generate unique token
          $token = base64_encode(Str::random(40) . time());
          
          // Create link
          $link = route('exam.upload.verify', ['token' => $token]);
          
          // Set token generation and expiration times
          $tokenGeneratedAt = Carbon::now('Asia/Kolkata');
          $tokenExpireAt = Carbon::now('Asia/Kolkata')->addHours(24);
          
          // Check if link already exists for this student and examination
          $existingBacklog = SendExamBacklogModel::where('user_id', $studentId)
              ->where('examination_id', $examination_id)
              ->first();
          
          if ($existingBacklog) {
              // Increment the count
              $newCount = $existingBacklog->send_link_count + 1;
              
              // Update existing record
              $existingBacklog->update([
                  'link' => $link,
                  'token' => $token,
                  'token_generated_at' => $tokenGeneratedAt,
                  'token_expire_at' => $tokenExpireAt,
                  'send_link_count' => $newCount,
                  'is_active' => 'y',
                  'is_submitted_exam' => 'n', // Reset to 'n' when regenerating link
                  'updated_by' => Auth::id(),
                  'updated_at' => now()
              ]);
              
              // Send email
              $emailSent = $existingBacklog->sendExamUploadLinkToUsers();
              
              return response()->json([
                  'success' => $emailSent 
                      ? 'Link regenerated and sent to learner email successfully!' 
                      : 'Link regenerated successfully but email sending failed!',
                  'link' => $link,
                  'count' => $newCount
              ]);
          } else {
              // Create new record with count = 1
              $backlog = SendExamBacklogModel::create([
                  'user_id' => $studentId,
                  'examination_id' => $examination_id,
                  'link' => $link,
                  'token' => $token,
                  'token_generated_at' => $tokenGeneratedAt,
                  'token_expire_at' => $tokenExpireAt,
                  'send_link_count' => 1,
                  'is_active' => 'y',
                  'is_submitted_exam' => 'n', // Default 'n' for new links
                  'created_by' => Auth::id(),
              ]);
              
              // Send email
              $emailSent = $backlog->sendExamUploadLinkToUsers();
              
              return response()->json([
                  'success' => $emailSent 
                      ? 'Link generated and sent to learner email successfully!' 
                      : 'Link generated successfully but email sending failed!',
                  'link' => $link,
                  'count' => 1
              ]);
          }
          
      } catch (\Exception $e) {
          return response()->json([
              'error' => 'Failed to generate link: ' . $e->getMessage()
          ], 500);
      }
  }

  public function verifyExamUpload($token)
  {
      try {
          // Find the exam link by token
          $examLink = SendExamBacklogModel::where('token', $token)
              ->where('is_active', 'y')
              ->first();
          
          if (!$examLink) {
              abort(404, 'Invalid or expired link');
          }
          
          // Check if token has expired
          $currentTime = Carbon::now('Asia/Kolkata');
          
          if ($currentTime->greaterThan($examLink->token_expire_at)) {
              abort(403, 'This link has expired. Please contact your administrator for a new link.');
          }
          
          // Get exam details with slot information
          $examination = ExaminationModel::from('adm_tran_examination as e')
              ->leftJoin('adm_mst_examination_configuration as ec', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
              ->leftJoin('adm_tran_exam_slot as es', 'e.exam_slot_id', '=', 'es.exam_slot_id')
              ->where('e.examination_id', $examLink->examination_id)
              ->select(
                  'e.*',
                  'es.exam_start_at',
                  'es.exam_end_at',
                  'ec.duration'
              )
              ->first();
            // dd($examination);
          
          // Get student details
          $student = User::where('id', $examLink->user_id)
              ->select('id', 'fname', 'mname', 'lname', 'full_name', 'email', 'identification_number')
              ->first();
          
          // dd($student);
          
          // Get existing answer sheet if uploaded
          $assignExamStudent = AssignExamStudentModel::where('student_id', $examLink->user_id)
              ->where('examination_id', $examLink->examination_id)
              ->first();
          
          if (!$examination || !$student) {
              abort(404, 'Exam or learner information not found');
          }
          
          // Pass data to view
          $data = [
              'examination' => $examination,
              'student' => $student,
              'exam_link' => $examLink,
              'assign_exam_student' => $assignExamStudent,
              'token' => $token
          ];
          
          return view(view_admin . '.answer_sheet_upload.upload_answersheet', $data);
          
      } catch (\Exception $e) {
          dd('Exception: ' . $e->getMessage());
      }
  }

  public function submitExamUpload(Request $request)
  {
      $request->validate([
          'token' => 'required',
          'file' => 'required|file|mimes:pdf|max:102400' // PDF only, 100MB max
      ]);
      
      try {
          // Verify token again
          $examLink = SendExamBacklogModel::where('token', $request->token)->first();
          
          if (!$examLink) {
              return response()->json([
                  'success' => false,
                  'message' => 'Invalid or expired token'
              ], 403);
          }
          
          // Check if link is inactive
          if ($examLink->is_active == 'n') {
              return response()->json([
                  'success' => false,
                  'message' => 'The link has been deactivated by admin. Please contact the Administrator to reupload your answersheet.'
              ], 403);
          }
          
          // Check if token has expired
          $currentTime = Carbon::now('Asia/Kolkata');
          if ($currentTime->greaterThan($examLink->token_expire_at)) {
              return response()->json([
                  'success' => false,
                  'message' => 'The exam submission time is over. Please contact the Administrator to re-upload your answersheet.'
              ], 403);
          }
          
          // Check if exam is already submitted
          if ($examLink->is_submitted_exam == 'y') {
              return response()->json([
                  'success' => false,
                  'message' => 'The paper is already submitted. If you want to submit again, please contact the Administrator.'
              ], 403);
          }
          
          // Handle file upload
          if ($request->hasFile('file')) {
              $pdf_file = $request->file('file');
              
              // Get user first
              $user = User::where('id', $examLink->user_id)->first();
              
              if (!$user) {
                  return response()->json([
                      'success' => false,
                      'message' => 'Learner record not found. Please contact the Administrator.'
                  ], 404);
              }
              
              $clientId = $user->client_id;
              
              // ✅ Use ImageHelper::file_upload() which respects S3 configuration
              try {
                  $path = ImageHelper::file_upload($pdf_file, 'student_ans_files');
                  
                  \Log::info('File uploaded successfully', [
                      'filename' => $path,
                      'user_id' => $examLink->user_id,
                      'examination_id' => $examLink->examination_id
                  ]);
              } catch (\Exception $e) {
                \Log::error('Exam upload error: ' . $e->getMessage(), [
                    'token' => $request->token,
                    'user_id' => $examLink->user_id ?? 'unknown',
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Return actual error in development
                $message = config('app.debug') 
                    ? $e->getMessage() 
                    : 'Upload failed. Please try again or contact the Administrator.';
                
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'error' => config('app.debug') ? $e->getTraceAsString() : null
                ], 500);
            }
              
              // Find the assign_exam_student record
              $assignExamStudent = AssignExamStudentModel::where('student_id', $examLink->user_id)
                  ->where('examination_id', $examLink->examination_id)
                  ->first();
              
              if ($assignExamStudent) {
                  // Update existing record
                  $assignExamStudent->update([
                      'all_question_one_file_upload' => $path,
                      'is_upload_one_pdf' => 'y',
                      'is_answer_sheet_upload' => 'y',
                      'client_id' => $clientId,
                      'updated_by' => $examLink->user_id,
                      'updated_at' => now()
                  ]);
              } else {
                  // Create new record
                  $assignExamStudent = AssignExamStudentModel::create([
                      'student_id' => $examLink->user_id,
                      'examination_id' => $examLink->examination_id,
                      'all_question_one_file_upload' => $path,
                      'is_upload_one_pdf' => 'y',
                      'is_answer_sheet_upload' => 'y',
                      'client_id' => $clientId,
                      'created_by' => $examLink->user_id,
                      'updated_by' => $examLink->user_id,
                  ]);
              }
              
              // Update both is_active and is_submitted_exam after successful upload
              $examLink->update([
                  'is_active' => 'n',
                  'is_submitted_exam' => 'y'
              ]);
              
              return response()->json([
                  'success' => true,
                  'message' => 'Answer sheet uploaded successfully!'
              ]);
          }
          
          return response()->json([
              'success' => false,
              'message' => 'No file uploaded'
          ], 400);
          
      } catch (\Exception $e) {
          \Log::error('Exam upload error: ' . $e->getMessage(), [
              'token' => $request->token,
              'user_id' => $examLink->user_id ?? 'unknown',
              'file' => $request->file('file') ? $request->file('file')->getClientOriginalName() : 'no file',
              'trace' => $e->getTraceAsString()
          ]);
          
          return response()->json([
              'success' => false,
              'message' => 'Upload failed. Please try again or contact the Administrator.'
          ], 500);
      }
  }

  public function resetAnswerUpload(Request $request, $assign_exam_student_id)
  {
      try {
          $assignExamStudent = AssignExamStudentModel::find($assign_exam_student_id);
          
          if (!$assignExamStudent) {
              return response()->json(['success' => false, 'message' => 'Learner not found']);
          }
          
          // Delete the uploaded file if exists
          if ($assignExamStudent->all_question_one_file_upload) {
              $filePath = public_path('lms_media/student_ans_files/') . $assignExamStudent->all_question_one_file_upload;
              if (file_exists($filePath)) {
                  unlink($filePath);
              }
          }
          
          // Only reset the file field, nothing else
          $assignExamStudent->all_question_one_file_upload = null;
          $assignExamStudent->is_answer_sheet_upload = 'n';
          $assignExamStudent->is_upload_one_pdf = 'n';
          $assignExamStudent->updated_by = Auth::id();
          $assignExamStudent->updated_at = now();
          $assignExamStudent->save();
          
          return response()->json([
              'success' => true, 
              'message' => 'Answer sheet has been reset successfully. Learner can now re-upload.'
          ]);
          
      } catch (\Exception $e) {
          return response()->json([
              'success' => false, 
              'message' => 'Failed to reset: ' . $e->getMessage()
          ], 500);
      }
  }

}
