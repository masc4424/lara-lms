<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;

use App\Helpers\Http;
use Laravel\Passport\Client;

use Session;
use DB;
use Auth;
use Avatar;
use Carbon\Carbon;

use App\ExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
use App\StudentExaminationOptionModel;
use App\StudentExaminationMatchingOptionModel;
use App\Helpers\ImageHelper;
use App\StudentExaminationFinalModel;
use App\StudentExaminationOptionFinalModel;
use App\StudentExaminationMatchingOptionFinalModel;
use App\Models\IndGradeBook;
use App\CourseStudentPerformanceModel;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;
use App\CourseStructureContentSessionModel;
use App\Models\ExaminationLessonPlanSchedule;
use App\ExaminationConfigurationModel;
use App\Models\AssignExamStudentActivity;
class OnlineExaminationController extends Controller
{
  protected $route_exam;

  public function pre_processing_exam(Request $request,$slug,$id,$custom_param = null)
  {
    $this->route_exam = url()->previous();
    $current_datetime = date('Y-m-d H:i:s');
    $student_id = Auth::user()->id;
    $client_id = Auth::user()->client_id;
    $examination_id = $id;
    //$exam_lesson_plan_id = $custom_param;
    //dd($routine_id);
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
    if(Auth::user()->user_type == 's')
    {
      $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type,$custom_param)->first();
    }
    else
    {
      if(permissionCheck(['exam_setup','All Permission']))
      {
        $this->reinitialize_exam($client_id, $student_id, $examination_id);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type,$custom_param)->first();
      } 
    }
    if(!isset($current_exam)) {
      return redirect()->to($this->route_exam)->withErrors(trans('flash.NoPermission'));
    } else if(Auth::user()->user_type == 's' && $current_exam->require_attendance_in_centre=='y' && $current_exam->attendence_status_in_centre != 'p') {
      return redirect()->to($this->route_exam)->withErrors(trans('flash.AttendanceRequired'));
    }
    if(Auth::user()->user_type == 's' && $current_exam->course_structure_content_session_id && $exam_details->exam_type != 'a' && $exam_details->exam_type != 'q') {
    // if(Auth::user()->user_type == 's' && $current_exam->course_structure_content_session_id ) {
      $course_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                     ->join('adm_tran_course_structure as cs','cs.course_structure_id','cscs.course_structure_id')
                     ->where('cscs.course_structure_content_session_id',$current_exam->course_structure_content_session_id)
                     ->first('cs.course_id')->course_id;
      CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $current_exam->course_structure_content_session_id);
    }
    
    $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
    $duration_in_minutes = (int)($current_exam->duration_pending/60);    

    if($duration_in_minutes<=0 && Auth::user()->user_type != 's') {
      $duration_in_minutes = 60;
    }
    //dd($current_exam);
    $duration_in_seconds = (int)($current_exam->duration_pending%60);
    $duration_in_seconds = ($duration_in_seconds<10) ? '0'.$duration_in_seconds : $duration_in_seconds;
    Session::put('exam_session', [
      'assign_exam_student_id' => $current_exam->assign_exam_student_id,
      'examination_id' => $current_exam->examination_id,
      'exam_instruction' => $current_exam->instruction, 
      'exam_name' => $current_exam->name,
      'exam_type' => $current_exam->exam_type, 
      'total_questions' => $total_questions, 
      'duration' => $duration_in_minutes.':'.$duration_in_seconds, 
      'is_paused' => $current_exam->is_paused, 
      'time_elapsed' => $current_exam->time_elapsed,
      'route_exam'   => $this->route_exam,
      'require_attendance_in_centre' => $current_exam->require_attendance_in_centre,
      'is_proctoring_exam' => $current_exam->is_proctoring_exam,
      'has_manual_submit' => $current_exam->has_manual_submit,
      'max_answer_sheet_upload_time' => $current_exam->max_answer_sheet_upload_time,
      'custom_param' => $custom_param
    ]);
    return redirect()->route('myexams.instruction');
  }

  public function instruction(Request $request)
  {
    $client_id = Auth::user()->client_id;
    $exam_screen_name = ClientSettingsValueModel::where('client_id', $client_id)
      ->value('exam_screen_name');

    $student_id = Auth::user()->id;
    $exam_session = Session::get('exam_session');
    $this->route_exam = $exam_session['route_exam'];
    if(empty($exam_session)) 
    {
      return redirect()->to($this->route_exam);
    }
    $exam_id = $exam_session['examination_id'];
    $custom_param = $exam_session['custom_param'];
    $exam_info = ExaminationModel::join('adm_tran_assign_exam_student as aes', 'aes.examination_id','adm_tran_examination.examination_id')
                  
                  /*->leftjoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($exam_lesson_plan_id){
											$join->on('elps.routine_lesson_plan_session_id','aes.routine_lesson_plan_session_id')
											->where('elps.examination_lesson_plan_id',$exam_lesson_plan_id);
									})*/

                  ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($custom_param, $exam_id) {
                    
                    $join->on(function($on) {
                    $on->whereRaw('elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id')
                    ->orWhereRaw('elps.examination_id = adm_tran_examination.examination_id');
                    })
                    ->where(function($where) use($custom_param, $exam_id) {
                    $where->where('elps.examination_lesson_plan_id', $custom_param)
                    ->orWhere('elps.examination_id', $exam_id);
                    });
									})							

									->leftjoin('adm_mst_examination_lesson_plan as elp', function($join) use($exam_id) {
										$join->on('elp.examination_lesson_plan_id','elps.examination_lesson_plan_id')
										->where('elp.examination_id', $exam_id);
									})
                  ->where('aes.student_id', $student_id)
                  ->where('adm_tran_examination.examination_id', $exam_session['examination_id'])
                  ->select(
                    'adm_tran_examination.examination_id',
                    'adm_tran_examination.examination_name_id',
                    'adm_tran_examination.exam_configuration_id',
                    'adm_tran_examination.exam_type',
                    'adm_tran_examination.exam_method',
                    'adm_tran_examination.require_attendance_in_centre',
                    'adm_tran_examination.name',
                    'adm_tran_examination.set_name_id',
                    //'adm_tran_examination.start_time',
                    'adm_tran_examination.have_grace_time',
                    'adm_tran_examination.grace_time',
                    //'adm_tran_examination.end_at',
                    'adm_tran_examination.is_fixed_end_time',
                    //'adm_tran_examination.duration',
                    'adm_tran_examination.is_end_time_alert',
                    'adm_tran_examination.endtimealert_duration',
                    'adm_tran_examination.is_publish',
                    'adm_tran_examination.is_examination_paper_generate',
                    'adm_tran_examination.examination_step_complete',
                    'adm_tran_examination.schedule_id',
                    'adm_tran_examination.remark',
                    'adm_tran_examination.instruction',
                    'adm_tran_examination.question_paper_uploaded_file',
                    'adm_tran_examination.result_publish_type',
                    'adm_tran_examination.result_process_status',
                    'adm_tran_examination.publish_time',
                    'adm_tran_examination.client_id',
                    'adm_tran_examination.status',
                    'adm_tran_examination.off_line_examination_paper_status',
                    'adm_tran_examination.approver_id',
                    'adm_tran_examination.approver_status',
                    'adm_tran_examination.sms_gate_data_approve_status',
                    'adm_tran_examination.is_active',
                    'adm_tran_examination.is_scheduled_selective_exam_paper',
                    'adm_tran_examination.is_proctoring_exam',
                    'adm_tran_examination.has_manual_submit',
                    'adm_tran_examination.is_lesson_plan',
                    'adm_tran_examination.created_by',
                    'adm_tran_examination.created_at',
                    'adm_tran_examination.updated_by',
                    'adm_tran_examination.updated_at',
                    'aes.assign_exam_student_id'
                      )
    //->selectRaw("DB::raw(if('adm_tran_examination.start_time','adm_tran_examination.start_time', 'elps.start_time') as start_time)")
    ->selectRaw("elps.start_time, elps.end_time as end_at, elps.max_instruction_page_time, IFNULL(adm_tran_examination.duration, elps.duration) as duration")
    ->first();
    // dd($exam_session);
    $general_instruction = $exam_info->instruction;
    $assign_exam_student_id = $exam_info->assign_exam_student_id;
    $instruct_page_remaining_seconds = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first()->instruct_page_remaining_seconds;
    $exam_start_time = $exam_info->start_time;
    if(!is_null($instruct_page_remaining_seconds)) {
      $max_instruction_page_time = $instruct_page_remaining_seconds;
    } else {
      $max_instruction_page_time = ($exam_info->max_instruction_page_time) ?  (int)$exam_info->max_instruction_page_time*60 : 300;
      $update_data = array(
        'instruct_page_remaining_seconds' => $max_instruction_page_time,
        'updated_by' => $student_id
      );
      AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->update($update_data);
    }
    $ins_duration = formatSecondsToMinutesSeconds($max_instruction_page_time);
    if($exam_session['exam_type']=='a') {
      $exam_config_details =  ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
                                  ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'ecd.examination_configuration_id')
                                  ->leftjoin('courses as c', 'c.id','ecd.course_id')
                                  ->where('ecd.examination_configuration_id', '=', $exam_info->exam_configuration_id)
                                  ->first([
                                    'ec.total_marks',
                                    'c.title'
                                  ]);
      return view('front.assignment_instruction',compact('exam_session','exam_info','general_instruction','exam_config_details','exam_id','assign_exam_student_id', 'exam_start_time', 'exam_screen_name'));
    } else {
        if($exam_screen_name == 'zoom_livestream_exam' && $exam_info->exam_type == 'e') {
          return view('front.exam_instruction_zoom',compact('exam_session','exam_info','general_instruction','exam_id','assign_exam_student_id','ins_duration', 'exam_start_time', 'exam_screen_name'));
        }
        else{
          return view('front.exam_instruction',compact('exam_session','exam_info','general_instruction','exam_id','assign_exam_student_id','ins_duration', 'exam_start_time', 'exam_screen_name'));
        }
    }
  }

  public function instructionTimerSave(Request $request)
  {
    $student_id = Auth::user()->id;
    $exam_session = Session::get('exam_session');
    $examination_id = $exam_session['examination_id'];
    $instruct_page_remaining_seconds = AssignExamStudentModel::where('examination_id', $examination_id)->where('student_id', $student_id)->first()->instruct_page_remaining_seconds;
    $instruct_page_remaining_seconds = $instruct_page_remaining_seconds-INSTRUCT_PAGE_AJAX_INTERVAL;
    if($instruct_page_remaining_seconds>=0) {
      $update_data = array(
        'instruct_page_remaining_seconds' => $instruct_page_remaining_seconds,
        'updated_by' => $student_id
      );
      AssignExamStudentModel::where('examination_id', $examination_id)->where('student_id', $student_id)->update($update_data);
    }
  }

  public function processing_exam(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $this->route_exam = $exam_session['route_exam'];
    if(empty($exam_session)) 
    {
      return redirect()->to($this->route_exam);
    }
    $student_id = Auth::user()->id;
    $examination_id = $exam_session['examination_id'];
    $update_data = array(
      'is_paused' => 'n',
      'updated_by' => $student_id
    );
    AssignExamStudentModel::where('examination_id', $examination_id)->where('student_id', $student_id)->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');                                            
    if(Auth::user()->user_type != 's') {
      StudentExaminationModel::init_student_exam($student_id,$examination_id);
      // ActivityLog::create_activity_log('create', 'Admin/Teacher Exam', '-100');                                            
    } else if($exam_session['require_attendance_in_centre']=='n') {
      StudentExaminationModel::init_student_exam($student_id,$examination_id);
      // ActivityLog::create_activity_log('create', 'Student Exam', '-100');                                            
    }
    return redirect()->route('myexams.start');
  }


  public function init_student_exam_all_student($examination_id)
  {
    $exam_session = Session::get('exam_session');
    $this->route_exam = $exam_session['route_exam'];
    $student_list = AssignExamStudentModel::where('examination_id', $examination_id)->get();
    foreach($student_list as $key=>$value)
    {
      StudentExaminationModel::init_student_exam($value->student_id,$value->examination_id);
      // ActivityLog::create_activity_log('create', 'Student Exam', '-100');                                            
    }
    return redirect()->to($this->route_exam);
  }

  public function start_exam()
  {
    $client_id = Auth::user()->client_id;
    $exam_screen_name = ClientSettingsValueModel::where('client_id', $client_id)
      ->value('exam_screen_name');
    
    // dd($exam_screen_name);
    $validated = request()->validate([
      'all_question_one_file_upload' => 'nullable|mimes:pdf,jpg,png,xls,ppt', // max 10MB
    ], [
        'all_question_one_file_upload.mimes' => 'Please upload a file in one of the following formats: pdf, jpg, png, xls, ppt.',
    ]);

    $current_datetime = date('Y-m-d H:i:s');
    $student_id = Auth::user()->id;
    $exam_session = Session::get('exam_session');
    $examination_name = ExaminationModel::where('examination_id', $exam_session['examination_id'])
                                   ->value('name');
    $examination_duration = ExaminationModel::where('examination_id', $exam_session['examination_id'])
    ->value('duration');
    // dd($examination_duration);

    $examination_start_time = ExaminationLessonPlanSchedule::where('examination_id', '=', $exam_session['examination_id'])
                                  ->value('start_time');
    // dd($examination_start_time);

    $current_time = now();
    $exam_end_time = Carbon::parse($examination_start_time)->addMinutes($examination_duration);

    $remaining_seconds = $current_time->diffInSeconds($exam_end_time, false);

    if ($remaining_seconds <= 0) {
        // Exam has already expired
        $remaining_time = "00:00";
    } else {
        // Format remaining time as MM:SS
        $minutes = floor($remaining_seconds / 60);
        $seconds = $remaining_seconds % 60;
        $remaining_time = sprintf("%d:%02d", $minutes, $seconds);
    }

    $this->route_exam = $exam_session['route_exam'];
    $custom_param = isset($exam_session['custom_param']) ? $exam_session['custom_param'] : null;
    $exam_type = $exam_session['exam_type'];
    //dd($exam_lesson_plan_id);
    $assign_exam_data = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
    $assign_exam_data_id = $assign_exam_data->assign_exam_student_id;
    if($assign_exam_data->start_time == NULL) {
      $start_time = $current_datetime;
      $upload_answer_sheet_start_time = $exam_end_time->format('Y-m-d H:i:s');
      $max_answer_sheet_upload_time = $exam_session['max_answer_sheet_upload_time'] ? $exam_session['max_answer_sheet_upload_time'] : 10;
      $upload_answer_sheet_end_time = Carbon::parse($upload_answer_sheet_start_time)->addMinutes((int)$max_answer_sheet_upload_time)->format('Y-m-d H:i:s');
      $update_data = [
        'start_time'  => $current_datetime,
        'upload_answer_sheet_start_time'  => $upload_answer_sheet_start_time,
        'upload_answer_sheet_end_time' => $upload_answer_sheet_end_time,
        'updated_by' => $student_id
      ];
      AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data); 
      // ActivityLog::create_activity_log('update', 'Assign Exam Student', $exam_session['assign_exam_student_id']);                                            
    }
    $this->save_time_elapsed($exam_session);

    //$current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$exam_session['examination_id'], $exam_session['exam_type'], $exam_lesson_plan_id])->first();

    $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$exam_session['examination_id']], $exam_type,$custom_param)->first();

    $duration_in_minutes = (int)($current_exam->duration_pending/60);
    if($duration_in_minutes<=0 && Auth::user()->user_type != 's') {
      $duration_in_minutes = 60;
    }
    $duration_in_seconds = (int)($current_exam->duration_pending%60);
    $duration_in_seconds = ($duration_in_seconds<10) ? '0'.$duration_in_seconds : $duration_in_seconds;
    $exam_session = [
      'assign_exam_student_id'        => $exam_session['assign_exam_student_id'],
      'examination_id'                => $exam_session['examination_id'], 
      'exam_instruction'              => $exam_session['exam_instruction'], 
      'exam_name'                     => $exam_session['exam_name'], 
      'exam_type'                     => $exam_session['exam_type'],
      'total_questions'               => $exam_session['total_questions'], 
      'duration'                      => $duration_in_minutes.':'.$duration_in_seconds,
      'exam_duration_current'         => $remaining_time,
      'is_paused'                     => $exam_session['is_paused'],
      'exam_start_time'               => $current_datetime,
      'route_exam'                    => $this->route_exam,
      'require_attendance_in_centre'  => $exam_session['require_attendance_in_centre'],
      'is_proctoring_exam'            => $exam_session['is_proctoring_exam'],
      'has_manual_submit'             => $exam_session['has_manual_submit'],
      'max_answer_sheet_upload_time'  => $exam_session['max_answer_sheet_upload_time'],
      'custom_param'                  => $custom_param
    ];
    // dd($exam_session);
    function formatDuration($examination_duration) {
      $totalSeconds = 0;
      
      if (is_numeric($examination_duration)) {
          // If it's a numeric value, treat it as minutes and convert to seconds
          $totalSeconds = (int)$examination_duration * 60;
      } else {
          // Handle time string formats (HH:MM:SS or MM:SS)
          $parts = explode(':', $examination_duration);
          if (count($parts) === 3) {
              $totalSeconds = $parts[0] * 3600 + $parts[1] * 60 + $parts[2];
          } elseif (count($parts) === 2) {
              $totalSeconds = $parts[0] * 60 + $parts[1];
          }
      }
      
      $hours = floor($totalSeconds / 3600);
      $minutes = floor(($totalSeconds % 3600) / 60);
      $seconds = $totalSeconds % 60;
      
      if ($hours > 0) {
          return $hours . 'h ' . $minutes . 'm';
      } elseif ($minutes > 0) {
          return $minutes . 'm';
      } else {
          return $seconds . 's';
      }
    }

    $formate_duration = formatDuration($examination_duration);
    Session::put('exam_session',$exam_session);
    $general_instruction = $exam_session['exam_instruction'];
    $exam_settings = ExaminationModel::where('examination_id',$exam_session['examination_id'])
                                     ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                     ->join('adm_mst_examination_configuration_details as ecd','ec.examination_configuration_id','ecd.examination_configuration_id')->first();

                                     
    $examination_question_groups = StudentExaminationModel::get_examination_question_group($exam_session['assign_exam_student_id']);
    $examination_questions = StudentExaminationModel::prepare_examination_questions($student_id,$exam_session['assign_exam_student_id']);
    if(empty($examination_questions)) {
      return redirect()->to($this->route_exam);
    }
    if(Auth::user()->user_type && $exam_session['is_proctoring_exam']=='y') {
      $client = Client::find(2);
      $user_image = Auth::User()->user_img;
      if(!empty($user_image) && ImageHelper::file_exists_check('profile_img/'.$user_image))
      {
        $path = AWS_PATH.'/profile_img/'.$user_image;
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $profile_image = 'data:image/' . $type . ';base64,' . base64_encode($data);
      }
      else
      {
        $profile_image = Avatar::create(Auth::user()->fname)->toBase64();
      }
      $proctoring_api_url = 'https://ai-proctoring.arivoo.in/validate_user'; // Example
      $post_data = [
        'app_client_id'     =>  (string)$client->id,
        'app_client_secret' =>  (string)$client->secret,
        'user_id'           =>  (string)$student_id,
        'exam_id'           =>  (string)$exam_session['examination_id'],
        'base64_img'        =>  $profile_image
      ];
      $response = Http::sendRawData($proctoring_api_url,$post_data);
    }
    $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $exam_session['examination_id'])->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
    $exam_id = $exam_session['examination_id'];
    if($exam_settings->exam_template_type != 'ns') 
    {
      if($exam_settings->exam_template_type == 'snt')
      {
        foreach($examination_question_groups as $group_key => $examination_question_group) {
          $examination_question_groups[$group_key]->examination_questions = [];
          foreach($examination_questions as $examination_question) {
            if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
            {
              $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
            }
          }
        }
        $exam_info = ExaminationModel::find($exam_session['examination_id']);
        $exam_config_details =  ExaminationConfigurationModel::where('examination_configuration_id', '=', $exam_info->exam_configuration_id)
                                  ->first(['total_marks', 'question_type', 'is_live_streaming_required', 'answer_sheet']);
          if($exam_screen_name == 'zoom_livestream_exam' && $exam_info->exam_type == 'e') {
            return view('front.exam_paper_sectional_non_timed_zoom_proctoring', compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload','general_instruction','exam_config_details', 'exam_id', 'assign_exam_data_id','examination_name', 'formate_duration','exam_screen_name','exam_info'));
          } else {
            return view('front.exam_paper_sectional_non_timed_ais', compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload','general_instruction','exam_config_details', 'exam_id', 'assign_exam_data_id', 'examination_name', 'formate_duration','exam_screen_name','exam_info'));
          }
      }
      else
      {
        $exam_info = ExaminationModel::find($exam_session['examination_id']);
        $duration = 0;
        foreach($examination_question_groups as $group_key => $examination_question_group) {
            foreach($examination_questions as $examination_question) {
                if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                {
                    $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                }
            }
            $duration = $duration+(int)$examination_question_group->duration_in_minutes;
        }
        $exam_config_details =  ExaminationConfigurationModel::where('examination_configuration_id', '=', $exam_info->exam_configuration_id)
                          ->first(['total_marks', 'question_type', 'is_live_streaming_required', 'answer_sheet']);
        $exam_session['duration'] = (int)$duration.':00';
        Session::put('exam_session',$exam_session);
        return view('front.AIS_exam_paper_sectional_with_timed',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload','general_instruction', 'exam_id', 'assign_exam_data_id', 'examination_name', 'formate_duration','exam_screen_name','exam_config_details','exam_info','examination_questions')); 
      }
    } else {
      $exam_info = ExaminationModel::find($exam_session['examination_id']);
      $exam_config_details =  ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
                                  ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'ecd.examination_configuration_id')
                                  ->leftjoin('courses as c', 'c.id','ecd.course_id')
                                  ->where('ecd.examination_configuration_id', '=', $exam_info->exam_configuration_id)
                                  ->first([
                                    'ec.total_marks',
                                    'ec.question_type',
                                    'c.title',
                                    'ec.is_live_streaming_required',
                                    'ec.is_fileupload'
                                  ]);
      // dd($exam_config_details);
      if($exam_session['exam_type'] == 'a') {
        return view('front.assignment_paper_no_section_ais',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload','exam_info','general_instruction', 'exam_config_details','exam_id', 'assign_exam_data_id', 'examination_name', 'formate_duration','exam_screen_name'));
      } else {
        return view('front.exam_paper_no_section_ais',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload','exam_info','general_instruction', 'exam_config_details', 'exam_id', 'assign_exam_data_id', 'examination_name', 'formate_duration','exam_screen_name'));
      }
    }
  }

  public function save_answer(Request $request)
  {
    try {
      $exam_session = Session::get('exam_session');
      // dd($exam_session);
      $this->save_time_elapsed($exam_session);
      $student_examination_id = $request->input('student_examination_id');
      $count_assign_exam_student_id = $request->input('assign_exam_student_id');
      $sequence_number = $request->input('sequence_number');
      $question_type = $request->input('question_type');
      $question_group = $request->input('question_group');
      $answer_fields = 'ans';
      $total_fields = 5;
      if($question_type == 6 || $question_type == 12) {
          $answer_fields = 'desc_ans';
          $total_fields = 2;  
      }
      $answer_options = $request->input('answer_option');
      if(isset($answer_options[$sequence_number]) && $answer_options[$sequence_number] != NULL) {
          $already_answered = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->first(['is_student_answered'])->is_student_answered;
          $i=1;
          $update_data = [];
          if(is_array($answer_options[$sequence_number]) && $question_type != 12) {
            for($i=1; $i<=$total_fields; $i++) {
              $field_ans =$answer_fields.$i;
              $update_data[$field_ans] = isset($answer_options[$sequence_number][$i]) ? $answer_options[$sequence_number][$i] : NULL;
            }
          } else {
            if($question_type == 12 && $already_answered == 'n') {
              if($answer_options[$sequence_number]) {
                $audioData = $answer_options[$sequence_number];
                $audioData = preg_replace('/^data:audio\/\w+;base64,/', '', $audioData);
                $audioData = base64_decode($audioData);
                if ($audioData === false) {
                  $data['success'] = 0;
                  $data['message'] = 'Invalid audio data';
                  return Response::json($data);
                }
                $tmpFilePath = tempnam(sys_get_temp_dir(), 'audio_');
                file_put_contents($tmpFilePath, $audioData);
                $file = new \Illuminate\Http\UploadedFile($tmpFilePath,'audio_' . time() . '.mp3','audio/mpeg',null,true);               
                $filename = ImageHelper::file_upload($file, 'student_ans_files');
                $answer_options[$sequence_number] = $filename;
                $i=2;
                $field_ans = $answer_fields.$i;
                $update_data[$field_ans] = $answer_options[$sequence_number];
              }
            } else if($question_type != 12) {
              $field_ans = $answer_fields.$i;
              $update_data[$field_ans] = $answer_options[$sequence_number];
            }
          }
          $max_attempt_question = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id', '=', $question_group)->first(['max_attempt_question'])->max_attempt_question;
          $total_grouped_question_answered = StudentExaminationModel::where('assign_exam_student_id', '=', $exam_session['assign_exam_student_id'])->where('examination_configuration_details_id', '=', $question_group)->where('is_student_answered', '=', 'y')->count();
          if($total_grouped_question_answered < $max_attempt_question || $already_answered == 'y')
          {
              $data['success'] = 1;
              $data['message'] = 'Successfully Answered';
              $update_data['is_student_answered'] = 'y';
              StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
              // ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);                                            
          }
          else
          {
              $data['success'] = 0;
              $data['message'] = 'You cannot answer more than '.$max_attempt_question.' questions';
          } 
      } else {
          $update_data = [];
          $unlink_row = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->first();
          for($i=1; $i<=$total_fields; $i++) {
              $field_ans =$answer_fields.$i;
              if($question_type == 12) {
                ImageHelper::file_remove('student_ans_files',$unlink_row->desc_ans2);
              }
              $update_data[$field_ans] = NULL;
          }
          $update_data['is_student_answered'] = 'n';
          StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
          // ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);                                            
          $data['success'] = 2;
          $data['message'] = 'Successfully Cleared Answered';
      } 
      // Count records from adm_tran_assign_exam_student_activity table
      $log_count = AssignExamStudentActivity::where('assign_exam_student_id', $count_assign_exam_student_id)
      ->count();
      $data['log_count'] = $log_count;
      $examination_id = $exam_session['examination_id'];
      $mercy_misbehaviour = ExaminationModel::where('examination_id', $examination_id)
          ->value('mercy_misbehaviour');

      // If log_count equals or exceeds mercy_misbehaviour, force leave exam
      if ($mercy_misbehaviour && $log_count >= $mercy_misbehaviour) {
        // Get student_id from adm_tran_assign_exam_student table
        $student_id = AssignExamStudentModel::where('assign_exam_student_id', $count_assign_exam_student_id)
            ->value('student_id');
        
        // Update adm_tran_assign_exam_student table to mark as exam left
        AssignExamStudentModel::where('assign_exam_student_id', $count_assign_exam_student_id)
            ->update(['is_excalate' => 'y']); // Assuming the enum field is 'is_exam_left'
        
        
        $data['success'] = 0;
        $data['message'] = 'You have been removed from the exam due to suspicious activities.';
        $data['force_leave'] = true;
        $data['redirect_url'] = route('myexams.show');
        
        return Response::json($data);
      }
      return Response::json($data);
    }   
    catch(Exception $e) {   
      $data['success'] = 0;
      $data['message'] = 'Server has not responding. Please try again later.';
      return Response::json($data);
    }
  }

// public function save_answer(Request $request)
// {
//     $exam_session = Session::get('exam_session');
//     $examination_id = $exam_session['examination_id'];
//     $exam_type = $exam_session['exam_type'];
//     $count_assign_exam_student_id = $request->input('assign_exam_student_id') ?? $exam_session['assign_exam_student_id'];

//     $assign_exam = AssignExamStudentModel::where(
//         'assign_exam_student_id', $count_assign_exam_student_id
//     )->first(['end_at', 'student_id']);

//     $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
//         ->value('exam_configuration_id');

//     $course_id = ExaminationConfigurationDetailsModel::where(
//         'examination_configuration_id', $exam_config_id
//     )->value('course_id');

//     $content_sessions = DB::table('adm_tran_course_structure_content_session as scs')
//         ->join('adm_tran_course_structure as cs', 'cs.course_structure_id', '=', 'scs.course_structure_id')
//         ->where('cs.course_id', $course_id)
//         ->where('cs.is_deleted', 'n')
//         ->where('scs.is_active', 'y')
//         ->pluck('scs.course_structure_content_session_id');

//     // dd([
//     //     'exam_type'                    => $exam_type,
//     //     'examination_id'               => $examination_id,
//     //     'count_assign_exam_student_id' => $count_assign_exam_student_id,
//     //     'assign_exam'                  => $assign_exam,
//     //     'in_array_check'               => in_array($exam_type, ['q', 'a']),
//     //     'end_at'                       => $assign_exam->end_at ?? 'NULL',
//     //     'exam_config_id'               => $exam_config_id,
//     //     'course_id'                    => $course_id,
//     //     'content_sessions_count'       => $content_sessions->count(),
//     //     'content_sessions'             => $content_sessions,
//     // ]);

//     try {
//         $this->save_time_elapsed($exam_session);
//         $student_examination_id = $request->input('student_examination_id');
//         $sequence_number = $request->input('sequence_number');
//         $question_type = $request->input('question_type');
//         $question_group = $request->input('question_group');
//         $answer_fields = 'ans';
//         $total_fields = 5;

//         if ($question_type == 6 || $question_type == 12) {
//             $answer_fields = 'desc_ans';
//             $total_fields = 2;
//         }

//         $answer_options = $request->input('answer_option');

//         if (isset($answer_options[$sequence_number]) && $answer_options[$sequence_number] != NULL) {
//             $already_answered = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)
//                 ->first(['is_student_answered'])->is_student_answered;
//             $i = 1;
//             $update_data = [];

//             if (is_array($answer_options[$sequence_number]) && $question_type != 12) {
//                 for ($i = 1; $i <= $total_fields; $i++) {
//                     $field_ans = $answer_fields . $i;
//                     $update_data[$field_ans] = isset($answer_options[$sequence_number][$i])
//                         ? $answer_options[$sequence_number][$i]
//                         : NULL;
//                 }
//             } else {
//                 if ($question_type == 12 && $already_answered == 'n') {
//                     if ($answer_options[$sequence_number]) {
//                         $audioData = $answer_options[$sequence_number];
//                         $audioData = preg_replace('/^data:audio\/\w+;base64,/', '', $audioData);
//                         $audioData = base64_decode($audioData);
//                         if ($audioData === false) {
//                             $data['success'] = 0;
//                             $data['message'] = 'Invalid audio data';
//                             return Response::json($data);
//                         }
//                         $tmpFilePath = tempnam(sys_get_temp_dir(), 'audio_');
//                         file_put_contents($tmpFilePath, $audioData);
//                         $file = new \Illuminate\Http\UploadedFile(
//                             $tmpFilePath,
//                             'audio_' . time() . '.mp3',
//                             'audio/mpeg',
//                             null,
//                             true
//                         );
//                         $filename = ImageHelper::file_upload($file, 'student_ans_files');
//                         $answer_options[$sequence_number] = $filename;
//                         $i = 2;
//                         $field_ans = $answer_fields . $i;
//                         $update_data[$field_ans] = $answer_options[$sequence_number];
//                     }
//                 } else if ($question_type != 12) {
//                     $field_ans = $answer_fields . $i;
//                     $update_data[$field_ans] = $answer_options[$sequence_number];
//                 }
//             }

//             $max_attempt_question = ExaminationConfigurationDetailsModel::where(
//                 'examination_configuration_details_id', '=', $question_group
//             )->first(['max_attempt_question'])->max_attempt_question;

//             $total_grouped_question_answered = StudentExaminationModel::where(
//                 'assign_exam_student_id', '=', $exam_session['assign_exam_student_id']
//             )->where('examination_configuration_details_id', '=', $question_group)
//              ->where('is_student_answered', '=', 'y')
//              ->count();

//             if ($total_grouped_question_answered < $max_attempt_question || $already_answered == 'y') {
//                 $data['success'] = 1;
//                 $data['message'] = 'Successfully Answered';
//                 $update_data['is_student_answered'] = 'y';
//                 StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)
//                     ->update($update_data);
//             } else {
//                 $data['success'] = 0;
//                 $data['message'] = 'You cannot answer more than ' . $max_attempt_question . ' questions';
//             }
//         } else {
//             $update_data = [];
//             $unlink_row = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->first();
//             for ($i = 1; $i <= $total_fields; $i++) {
//                 $field_ans = $answer_fields . $i;
//                 if ($question_type == 12) {
//                     ImageHelper::file_remove('student_ans_files', $unlink_row->desc_ans2);
//                 }
//                 $update_data[$field_ans] = NULL;
//             }
//             $update_data['is_student_answered'] = 'n';
//             StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)
//                 ->update($update_data);
//             $data['success'] = 2;
//             $data['message'] = 'Successfully Cleared Answered';
//         }

//         // ---------------------------------------------------------------
//         // PERFORMANCE TRACKING: trigger when SRT exam (type q or a) ends
//         // ---------------------------------------------------------------
//         if (in_array($exam_type, ['q', 'a'])) {
//             if (!empty($assign_exam->end_at)) {
//                 if ($course_id) {
//                     if ($content_sessions->isNotEmpty()) {
//                         foreach ($content_sessions as $cid) {
//                             CourseStudentPerformanceModel::addCourseContentPerformanceData(
//                                 $course_id,
//                                 $cid
//                             );
//                         }

//                         $student_id = Auth::user()->id;
//                         $performance = DB::select(
//                             'call test_student_course_performance_course_id(' . $course_id . ',' . $student_id . ')'
//                         );
//                         $percentage = round($performance[0]->total_red_performance_percentage ?? 0);
//                         $data['course_performance_percentage'] = $percentage;

//                         if ($percentage == 100) {
//                             $already_certified = DB::table('adm_mst_ind_course_student_certification')
//                                 ->where('course_id', $course_id)
//                                 ->where('student_id', $student_id)
//                                 ->exists();

//                             if (!$already_certified) {
//                                 $client_id = Auth::user()->client_id;
//                                 DB::table('adm_mst_ind_course_student_certification')->insertGetId([
//                                     'course_id'    => $course_id,
//                                     'student_id'   => $student_id,
//                                     'is_publish'   => 'y',
//                                     'publish_date' => now(),
//                                     'is_active'    => 'y',
//                                     'client_id'    => $client_id,
//                                     'created_by'   => $student_id,
//                                     'created_at'   => now(),
//                                 ]);
//                             }
//                         }
//                     }
//                 }
//             }
//         }
//         // ---------------------------------------------------------------

//         $log_count = AssignExamStudentActivity::where(
//             'assign_exam_student_id', $count_assign_exam_student_id
//         )->count();

//         $data['log_count'] = $log_count;

//         $mercy_misbehaviour = ExaminationModel::where('examination_id', $examination_id)
//             ->value('mercy_misbehaviour');

//         if ($mercy_misbehaviour && $log_count >= $mercy_misbehaviour) {
//             AssignExamStudentModel::where('assign_exam_student_id', $count_assign_exam_student_id)
//                 ->update(['is_excalate' => 'y']);

//             $data['success'] = 0;
//             $data['message'] = 'You have been removed from the exam due to suspicious activities.';
//             $data['force_leave'] = true;
//             $data['redirect_url'] = route('myexams.show');

//             return Response::json($data);
//         }

//         return Response::json($data);

//     } catch (Exception $e) {
//         $data['success'] = 0;
//         $data['message'] = 'Server has not responding. Please try again later.';
//         return Response::json($data);
//     }
// }

  public function save_assignment(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $this->save_time_elapsed($exam_session);
    $student_examination_ids = $request->input('student_examination_id');
    $answer_options = $request->input('answer_option');
    foreach($student_examination_ids as $student_examination_id)
    {
      if(isset($answer_options[$student_examination_id]) && $answer_options[$student_examination_id] != NULL) {
        $update_data['desc_ans1'] = $answer_options[$student_examination_id];
        StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
        // ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);                                            
      }
    }
    $data['success'] = 1;
    $data['message'] = 'Answers Successfully Saved';
    return Response::json($data);
  }

  public function pause_exam(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $this->route_exam = $exam_session['route_exam'];
    $student_id = Auth::user()->id;
    $update_data = array(
        'is_paused' => 'y',
        'updated_by' => Auth::user()->id
    );
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
    AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student', $exam_session['assign_exam_student_id']);                                            
    $this->save_time_elapsed($exam_session);
    $current_exam = StudentExaminationModel::get_student_examination($student_id, $exam_session['examination_id'], $exam_details->exam_type)->first();
    if(!$current_exam) {
      return redirect()->to($this->route_exam);
    }
    $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
    Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_instruction' => $current_exam->instruction, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
    $data['success'] = 1;
    $data['message'] = 'Successfully Paused';
    return Response::json($data);
  }

  public function resume_exam(Request $request,$slug,$id, $custom_param = null)
  {
    $this->route_exam = url()->previous();
    $student_id = Auth::user()->id;
    $examination_id = $id;
    $update_data = array(
      'is_paused' => 'n',
      'updated_by' => $student_id
    );
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
    AssignExamStudentModel::where('examination_id', $examination_id)->where('student_id', $student_id)->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');                                            
    if(Auth::user()->user_type == 's')
    {
      $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type, $custom_param)->first();
    }
    else
    {
      if(permissionCheck(['exam_setup','All Permission']))
      {
        $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type)->first();
      }
    }
    if(!$current_exam) {
      return redirect()->to($this->route_exam);
    }
    $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
    $duration_in_minutes = (int)($current_exam->duration_pending/60);
    $duration_in_seconds = (int)($current_exam->duration_pending%60);
    $duration_in_seconds = ($duration_in_seconds<10) ? '0'.$duration_in_seconds : $duration_in_seconds;
    Session::put('exam_session', [
      'assign_exam_student_id' => $current_exam->assign_exam_student_id,
      'examination_id' => $current_exam->examination_id,
      'exam_instruction' => $current_exam->instruction, 
      'exam_name' => $current_exam->name, 
      'exam_type' => $current_exam->exam_type,
      'total_questions' => $total_questions, 
      'duration' => $duration_in_minutes.':'.$duration_in_seconds, 
      'is_paused' => $current_exam->is_paused, 
      'time_elapsed' => $current_exam->time_elapsed,
      'route_exam'   => $this->route_exam,
      'require_attendance_in_centre' => $current_exam->require_attendance_in_centre,
      'is_proctoring_exam' => $current_exam->is_proctoring_exam,
      'has_manual_submit' => $current_exam->has_manual_submit,
      'max_answer_sheet_upload_time'  => $current_exam->max_answer_sheet_upload_time,
      'exam_lesson_plan_id' => $current_exam->exam_lesson_plan_id,
      'custom_param'      => $custom_param
    ]);
    return redirect()->route('myexams.start');
  }

  public function reattempt_exam(Request $request,$slug,$id,$custom_param = null)
  {
    $this->route_exam = url()->previous();
    $student_id = Auth::user()->id;
    $examination_id = $id;
    $client_id = Auth::user()->client_id;
    $update_data = array(
      'is_paused' => 'n',
      'updated_by' => $student_id
    );
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
    AssignExamStudentModel::where('examination_id', $examination_id)->where('student_id', $student_id)->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');                                            
    if(Auth::user()->user_type == 's')
    {
      $this->reinitialize_exam($client_id, $student_id, $examination_id);
      $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type,$custom_param)->first();
    }
    else
    {
      if(permissionCheck(['exam_setup','All Permission']))
      {
        $this->reinitialize_exam($client_id, $student_id, $examination_id);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$examination_id], $exam_details->exam_type, $custom_param)->first();
      }
    }
    if(!$current_exam) {
      return redirect()->to($this->route_exam);
    }
    $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
    $duration_in_minutes = (int)($current_exam->duration_pending/60);
    $duration_in_seconds = (int)($current_exam->duration_pending%60);
    $duration_in_seconds = ($duration_in_seconds<10) ? '0'.$duration_in_seconds : $duration_in_seconds;
    Session::put('exam_session', [
      'assign_exam_student_id' => $current_exam->assign_exam_student_id,
      'examination_id' => $current_exam->examination_id,
      'exam_instruction' => $current_exam->instruction, 
      'exam_name' => $current_exam->name,
      'exam_type' => $current_exam->exam_type, 
      'total_questions' => $total_questions, 
      'duration' => $duration_in_minutes.':'.$duration_in_seconds, 
      'is_paused' => $current_exam->is_paused, 
      'time_elapsed' => $current_exam->time_elapsed,
      'route_exam'   => $this->route_exam,
      'require_attendance_in_centre' => $current_exam->require_attendance_in_centre,
      'is_proctoring_exam' => $current_exam->is_proctoring_exam,
      'has_manual_submit' => $current_exam->has_manual_submit,
      'custom_param' => $custom_param,
      'max_answer_sheet_upload_time' => $current_exam->max_answer_sheet_upload_time
    ]);
    StudentExaminationModel::init_student_exam($student_id,$examination_id);
    // ActivityLog::create_activity_log('create', 'Student Exam', '-100');                                            
    return redirect()->route('myexams.start');
  }

  public function save_answer_file(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $examination_id = $exam_session['examination_id'];
    $student_id = Auth::user()->id;
    $validator = Validator::make($request->all(), [
        'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ppt|max:5120'
    ], [
        'file.max' => 'The file may not be greater than 5 MB.',
    ]);

    if ($validator->fails()) {
        $data['success'] = 0;
        $data['message'] = $validator->errors()->first('file');// Error response
    } else {
      if($request->file('file')) {
          $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
          $file = $request->file('file');

          $filename = ImageHelper::file_upload($file,'student_ans_files',$all_question_one_file_upload);

          //Update DB Data
          $update_data = array(
              'all_question_one_file_upload' => $filename,
              'updated_by' => $student_id
          );
          //Update Query
          AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->update($update_data);
          // ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');                                            
          // Response
          $data['success'] = 1;
          $data['message'] = 'File Uploaded Successfully!';
          $data['filename'] = $filename;
      } else {
          $data['success'] = 2;
          $data['message'] = 'File not uploaded.'; 
      }
    }
    return Response::json($data); 
  }

  public function remove_answer_file(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $examination_id = $exam_session['examination_id'];
    $student_id = Auth::user()->id;
    $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
    if($all_question_one_file_upload) {
      ImageHelper::file_remove('student_ans_files',$all_question_one_file_upload);
    }
    //Update DB Data
    $update_data = array(
      'all_question_one_file_upload' => NULL,
      'updated_by' => $student_id
    );
    //Update Query
    AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student', '-100');                                            
    // Response
    $data['success'] = 1;
    $data['message'] = 'File Removed Successfully!';
    return Response::json($data); 
  }

  public function mark_review(Request $request)
  {
    $validator = Validator::make($request->all(), [
        'student_examination_id' => 'required',
    ]);
    if ($validator->fails()) {
        $data['success'] = 0;
        $data['message'] = $validator->errors()->first('file');// Error response
    } else {
        $student_examination_id = $request->input('student_examination_id');
        $update_data['student_remark'] = $request->input('question_review');
        StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
        // ActivityLog::create_activity_log('update', 'Student Exam', $student_examination_id);                                            
        $data['success'] = 1;
        $data['message'] = 'Review Submitted Successfully!';
    }
    return Response::json($data);
  }

  public function clear_answer(Request $request)
  {
    $student_examination_id = $request->input('student_examination_id');
    $sequence_number = $request->input('sequence_number');
    $update_data = [];
    for($i=1;$i<=5;$i++) {
        $field_ans = 'ans'.$i;
        $update_data[$field_ans] = NULL;
    }
  }

  public function proctoring_feedback(Request $request)
  {
    $exam_session = Session::get('exam_session');
    $data['response_message'] = NULL;
    if(Auth::user()->user_type && $exam_session['is_proctoring_exam']=='y')
    {
      $student_id = Auth::user()->id;
      $examination_id = $exam_session['examination_id'];
      $proctoring_feedback = DB::select("call proctoring_feedback($student_id,$examination_id)");
      $data['response_message'] = $proctoring_feedback[0]->respone_value;
    }
    return Response::json($data);
  }

  // public function end_exam()
  // {
  //   $client_id = Auth::user()->client_id;
  //   $exam_screen_name = ClientSettingsValueModel::where('client_id', $client_id)
  //     ->value('exam_screen_name');
    
  //   $current_datetime = date('Y-m-d H:i:s');
  //   $exam_session = Session::get('exam_session');
  //   // $this->route_exam = $exam_session['route_exam'];
  //   $examination_id = $exam_session['examination_id'];
  //   $exam_type = ExaminationModel::where('examination_id', '=', $examination_id)
  //   ->value('exam_type');
  //   if(Auth::User()->user_type == 's') {
  //     if($exam_screen_name == 'soe'){
  //       if($exam_type == 'a') {
  //         $current_exam = StudentExaminationModel::get_student_examination(Auth::user()->id, ['examination_id'=>$examination_id], $exam_type)->first();
  //         $course_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
  //                       ->join('adm_tran_course_structure as cs','cs.course_structure_id','cscs.course_structure_id')
  //                       ->where('cscs.course_structure_content_session_id',$current_exam->course_structure_content_session_id)
  //                       ->first('cs.course_id')->course_id;
  //         CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $current_exam->course_structure_content_session_id);
  //         $this->route_exam = route('student.assignments');
  //       } 
  //       elseif($exam_type == 'q'){
  //         $current_exam = StudentExaminationModel::get_student_examination(Auth::user()->id, ['examination_id'=>$examination_id], $exam_type)->first();
  //         $course_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
  //                       ->join('adm_tran_course_structure as cs','cs.course_structure_id','cscs.course_structure_id')
  //                       ->where('cscs.course_structure_content_session_id',$current_exam->course_structure_content_session_id)
  //                       ->first('cs.course_id')->course_id;
  //         CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $current_exam->course_structure_content_session_id);
  //         $this->route_exam = route('myexams.simple_online_exam');
  //       }
  //       else{
  //         $this->route_exam = route('myexams.simple_online_exam');
  //       }
  //     }
  //     else{
  //       $this->route_exam = route('myexams.show');
  //     }
  //   } else {
  //       $this->route_exam = $exam_session['route_exam'];
  //   }
  //   $examination_id = $exam_session['examination_id'];
  //   $assign_exam_student_id = $exam_session['assign_exam_student_id'];
  //   $this->save_time_elapsed($exam_session);
  //   if(Auth::user()->user_type && $exam_session['is_proctoring_exam']=='y') {
  //     //Need to receive from AI Team
  //     $proctoring_api_url = 'https://ai-proctoring.arivoo.in/examStatusStop'; // Example
  //     $response = Http::get($proctoring_api_url);
  //   }

  //   $upload_answer_sheet_start_time = $current_datetime;
  //   $max_answer_sheet_upload_time = $exam_session['max_answer_sheet_upload_time'] ? $exam_session['max_answer_sheet_upload_time'] : 10;
  //   $upload_answer_sheet_end_time = Carbon::parse($upload_answer_sheet_start_time)->addMinutes((int)$max_answer_sheet_upload_time)->format('Y-m-d H:i:s');

  //   $update_data = [
  //     'end_at'  => $current_datetime,
  //     'upload_answer_sheet_start_time'  => $upload_answer_sheet_start_time,
  //     'upload_answer_sheet_end_time' => $upload_answer_sheet_end_time,
  //     'updated_by' => Auth::user()->id
  //   ];
  //   AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
  //   $result_publish_type = ExaminationModel::where('examination_id', '=', $examination_id)->first(['result_publish_type'])->result_publish_type;

  //   // Get examination_configuration_id from examination table
  //   $exam_configuration_id = ExaminationModel::where('examination_id', '=', $examination_id)
  //       ->first(['exam_configuration_id'])
  //       ->exam_configuration_id;
    
  //   // Get question_type from adm_mst_examination_configuration table
  //   $question_type = ExaminationConfigurationModel::where('examination_configuration_id', '=', $exam_configuration_id)
  //       ->first(['question_type'])
  //       ->question_type;

  //   if($result_publish_type == 'i') {
  //       ExaminationResultDetailsModel::prepare_student_exam_result($assign_exam_student_id);
  //       // ActivityLog::create_activity_log('create', 'Exam Result Details', '-100');                                            
  //       AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['is_result_publish'=>'y']);
  //       $data['redirect_url'] = $this->route_exam;
  //       if(Auth::User()->user_type == 's') {
  //         $data['redirect_url'] = route('myexams.result',$assign_exam_student_id);
  //       }
  //       $data['publish_type'] = "i";
  //   } else {
  //     // $data['redirect_url'] = (Auth::User()->user_type == 's') ? route('myexams.show') : $this->route_exam;
  //     $data['redirect_url'] = $this->route_exam;
  //     $data['publish_type'] = "ba";

  //     if(Auth::User()->user_type == 'op') {
  //         $data['upload_exam_url'] = route('exam_setup');
  //         $data['message'] = "Admin!";
  //         $data['button_text'] = "Submit";
  //     } else if($exam_screen_name == 'zoom_livestream_exam') {
  //         $data['upload_exam_url'] = route('answer_sheet.answersheet_view',$assign_exam_student_id);
  //         $data['message'] = "Please Upload the Answer sheet.";
  //         $data['button_text'] = "Upload";
  //     } else {
  //         $data['message'] = "Please come back once result is published by Admin!";
  //         $data['button_text'] = "OK";
  //     }
  //   }
  //   // ActivityLog::create_activity_log('update', 'Assign Exam Student',$assign_exam_student_id);                                            
  //   return Response::json($data); 
  // }

public function end_exam()
{
    $client_id = Auth::user()->client_id;
    $exam_screen_name = ClientSettingsValueModel::where('client_id', $client_id)
        ->value('exam_screen_name');

    $current_datetime = date('Y-m-d H:i:s');
    $exam_session = Session::get('exam_session');
    $examination_id = $exam_session['examination_id'];
    $exam_type = ExaminationModel::where('examination_id', '=', $examination_id)
        ->value('exam_type');

    if (Auth::User()->user_type == 's') {
        if ($exam_screen_name == 'soe') {
            if ($exam_type == 'a') {
                $current_exam = StudentExaminationModel::get_student_examination(Auth::user()->id, ['examination_id' => $examination_id], $exam_type)->first();
                $course_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                    ->join('adm_tran_course_structure as cs', 'cs.course_structure_id', 'cscs.course_structure_id')
                    ->where('cscs.course_structure_content_session_id', $current_exam->course_structure_content_session_id)
                    ->first('cs.course_id')->course_id;
                CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $current_exam->course_structure_content_session_id);
                $this->route_exam = route('student.assignments');
            } elseif ($exam_type == 'q') {
                $current_exam = StudentExaminationModel::get_student_examination(Auth::user()->id, ['examination_id' => $examination_id], $exam_type)->first();
                $course_id = CourseStructureContentSessionModel::from('adm_tran_course_structure_content_session as cscs')
                    ->join('adm_tran_course_structure as cs', 'cs.course_structure_id', 'cscs.course_structure_id')
                    ->where('cscs.course_structure_content_session_id', $current_exam->course_structure_content_session_id)
                    ->first('cs.course_id')->course_id;
                CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $current_exam->course_structure_content_session_id);
                $this->route_exam = route('myexams.simple_online_exam');
            } else {
                $this->route_exam = route('myexams.simple_online_exam');
            }
        } else {
            // ---------------------------------------------------------------
            // PERFORMANCE TRACKING FOR NON-SOE SCREEN (exam type q or a)
            // ---------------------------------------------------------------
            if (in_array($exam_type, ['q', 'a'])) {
                $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
                    ->value('exam_configuration_id');

                $course_id = ExaminationConfigurationDetailsModel::where(
                    'examination_configuration_id', $exam_config_id
                )->value('course_id');

                if ($course_id) {
                    $content_sessions = DB::table('adm_tran_course_structure_content_session as scs')
                        ->join('adm_tran_course_structure as cs', 'cs.course_structure_id', '=', 'scs.course_structure_id')
                        ->where('cs.course_id', $course_id)
                        ->where('cs.is_deleted', 'n')
                        ->where('scs.is_active', 'y')
                        ->pluck('scs.course_structure_content_session_id');

                    if ($content_sessions->isNotEmpty()) {
                        foreach ($content_sessions as $cid) {
                            CourseStudentPerformanceModel::addCourseContentPerformanceData($course_id, $cid);
                        }
                    }
                }
            }
            // ---------------------------------------------------------------
            $this->route_exam = route('myexams.show');
        }
    } else {
        $this->route_exam = $exam_session['route_exam'];
    }

    $assign_exam_student_id = $exam_session['assign_exam_student_id'];
    $this->save_time_elapsed($exam_session);

    if (Auth::user()->user_type && $exam_session['is_proctoring_exam'] == 'y') {
        $proctoring_api_url = 'https://ai-proctoring.arivoo.in/examStatusStop';
        $response = Http::get($proctoring_api_url);
    }

    $upload_answer_sheet_start_time = $current_datetime;
    $max_answer_sheet_upload_time = $exam_session['max_answer_sheet_upload_time'] ? $exam_session['max_answer_sheet_upload_time'] : 10;
    $upload_answer_sheet_end_time = Carbon::parse($upload_answer_sheet_start_time)->addMinutes((int)$max_answer_sheet_upload_time)->format('Y-m-d H:i:s');

    $update_data = [
        'end_at'                         => $current_datetime,
        'upload_answer_sheet_start_time' => $upload_answer_sheet_start_time,
        'upload_answer_sheet_end_time'   => $upload_answer_sheet_end_time,
        'updated_by'                     => Auth::user()->id
    ];
    AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);

    // ---------------------------------------------------------------
    // CERTIFICATION CHECK AFTER END (for all screen names, exam type q or a)
    // ---------------------------------------------------------------
    if (Auth::User()->user_type == 's' && in_array($exam_type, ['q', 'a'])) {
        $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
            ->value('exam_configuration_id');

        $course_id = ExaminationConfigurationDetailsModel::where(
            'examination_configuration_id', $exam_config_id
        )->value('course_id');

        if ($course_id) {
            $student_id = Auth::user()->id;

            $performance = DB::select(
                'call test_student_course_performance_course_id(' . $course_id . ',' . $student_id . ')'
            );
            $percentage = round($performance[0]->total_red_performance_percentage ?? 0);

            if ($percentage == 100) {
                $already_certified = DB::table('adm_mst_ind_course_student_certification')
                    ->where('course_id', $course_id)
                    ->where('student_id', $student_id)
                    ->exists();

                if (!$already_certified) {
                    // Get certificate_header_id from course map
                    $certificate_header_id = DB::table('adm_mst_certificate_course_map')
                        ->where('course_id', $course_id)
                        ->where('client_id', $client_id)
                        ->where('is_active', 'y')
                        ->value('certificate_header_id');

                    // Insert and get the new record id
                    $new_id = DB::table('adm_mst_ind_course_student_certification')->insertGetId([
                        'certificate_header_id' => $certificate_header_id ?? null,
                        'course_id'             => $course_id,
                        'student_id'            => $student_id,
                        'is_publish'            => 'y',
                        'publish_date'          => now(),
                        'is_active'             => 'y',
                        'client_id'             => $client_id,
                        'created_by'            => $student_id,
                        'created_at'            => now(),
                    ]);

                    // Generate view/download URLs same way as existing records
                    $view_url     = url('certificates/view/' . base64_encode($new_id . ':view'));
                    $download_url = url('certificates/download/' . base64_encode($new_id . ':download'));

                    // Update the record with the generated URLs
                    DB::table('adm_mst_ind_course_student_certification')
                        ->where('ind_course_student_certification_id', $new_id)
                        ->update([
                            'view_url'     => $view_url,
                            'download_url' => $download_url,
                        ]);
                }
            }
        }
    }
    // ---------------------------------------------------------------

    $result_publish_type = ExaminationModel::where('examination_id', '=', $examination_id)
        ->first(['result_publish_type'])
        ->result_publish_type;

    $exam_configuration_id = ExaminationModel::where('examination_id', '=', $examination_id)
        ->first(['exam_configuration_id'])
        ->exam_configuration_id;

    $question_type = ExaminationConfigurationModel::where('examination_configuration_id', '=', $exam_configuration_id)
        ->first(['question_type'])
        ->question_type;

    if ($result_publish_type == 'i') {
        ExaminationResultDetailsModel::prepare_student_exam_result($assign_exam_student_id);
        AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)
            ->update(['is_result_publish' => 'y']);
        $data['redirect_url'] = $this->route_exam;
        if (Auth::User()->user_type == 's') {
            $data['redirect_url'] = route('myexams.result', $assign_exam_student_id);
        }
        $data['publish_type'] = "i";
    } else {
        $data['redirect_url'] = $this->route_exam;
        $data['publish_type'] = "ba";

        if (Auth::User()->user_type == 'op') {
            $data['upload_exam_url'] = route('exam_setup');
            $data['message']         = "Admin!";
            $data['button_text']     = "Submit";
        } else if ($exam_screen_name == 'zoom_livestream_exam') {
            $data['upload_exam_url'] = route('answer_sheet.answersheet_view', $assign_exam_student_id);
            $data['message']         = "Please Upload the Answer sheet.";
            $data['button_text']     = "Upload";
        } else {
            $data['message']     = "Please come back once result is published by Admin!";
            $data['button_text'] = "OK";
        }
    }

    return Response::json($data);
}

  protected function save_time_elapsed($exam_session)
  {
    $exam_session = Session::get('exam_session');
    $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
    $current_datetime = date('Y-m-d H:i:s');
    if(!isset($exam_session['exam_start_time'])) {
      $exam_session['exam_start_time'] = $current_datetime;
    }
    $time_elapsed = strtotime($current_datetime)-strtotime($exam_session['exam_start_time']);
    $time_elapsed = ($time_elapsed==0) ? 1 : $time_elapsed;
    $update_data = array(
      'time_elapsed' => (int)$assign_exam_student->time_elapsed + $time_elapsed,
      'updated_by' => Auth::user()->id
    );
    $exam_session['exam_start_time'] = $current_datetime;
    Session::put('exam_session', $exam_session);
    AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
    // ActivityLog::create_activity_log('update', 'Assign Exam Student',$exam_session['assign_exam_student_id']);                                            
  }

  protected function reinitialize_exam($client_id, $student_id,$examination_id)
	{
		if(AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) 
		{
			$assign_exam_student_id = AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)
																											->first(['assign_exam_student_id'])->assign_exam_student_id;
			if(StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam','-100');                                            
			}
      // Delete from Student examination final
      if(StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Final','-100');                                            
			}

			if(StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Option','-100');                                            
			}

      // Delete from Student examination Option final
      if(StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Option Final','-100');                                            
			}


			if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Matching Option','-100');                                            
			}

      // Delete from Student examination matching Option final
      if(StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->exists()) {
				StudentExaminationMatchingOptionFinalModel::where('student_id',$student_id)->where('assign_exam_student_id',$assign_exam_student_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Student Exam Matching Option Final','-100');                                            
			}

      // Delete from Student gradebook data
      if(IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				IndGradeBook::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Gradebook','-100');                                            

			}

			if(ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->exists()) {
				ExaminationResultDetailsModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
        // ActivityLog::create_activity_log('delete', 'Exam Result Details','-100');                                            
			}
			AssignExamStudentModel::where('student_id',$student_id)->where('examination_id',$examination_id)->delete();
      // ActivityLog::create_activity_log('delete', 'Assign Exam Student',$assign_exam_student_id);                                            

		}
		$assign_exam_data[]=[
			'examination_id'=>$examination_id,
			'student_id'=>$student_id,
			'client_id'=>$client_id,
			'created_by'=>$student_id
		];
		AssignExamStudentModel::insert($assign_exam_data);
    // ActivityLog::create_activity_log('create', 'Assign Exam Student','-100');                                            
		return true;
	}

  public function save_assign_exam_activity(Request $request)
  {
      $assign_exam_student_id = $request->input('assign_exam_student_id');
      $activity_details = $request->input('activity_details'); // optional, if you want to store activity details

      $insert_data = [
          'assign_exam_student_id' => $assign_exam_student_id,
          'created_at'             => now(), // Laravel's current timestamp
      ];

      AssignExamStudentActivity::create($insert_data);

      return response()->json(['status' => 'success', 'message' => 'Activity saved successfully.']);
  }
}