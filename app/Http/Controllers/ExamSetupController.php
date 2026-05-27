<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;

use App\ChapterModel;
use App\ModuleModel;
use App\SubjectModel;
use App\TopicModel;
use App\QuestionDifficultyModel;
use App\QuestionTypeModel;
use App\MstCourse;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\MatchingOptionModel;
use App\ParagraphContainModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\QuestionPaperMasterModel;
use App\Batch;
use App\User;

use App\QuestionTaggingModel;

use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use Carbon\Carbon;
use App\SectionModel;
use App\OfflineQuestionLebel;
use App\OfflineQuestionSerial;

use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\ClientRoleModel;
use App\RoleModel;
use App\AcademicStructModel;
use App\StudentExaminationModel;
use App\ProctoringActionValueModel;
use App\ProctoringResponseValueModel;
use App\CommonModel;
use App\ClientSettingsValueModel;
use App\Models\ExamSlotModel;

use App\Mail\StudentViewSolutionOnboard;
use Illuminate\Support\Facades\Mail;

use App\ClientModel;
use App\Models\ActivityLog;
use App\PartialMarkRulesModel;
use App\Models\ExamLessonPlanSchedule;
use App\OMPDetailsModel;
use App\OMPExaminationModel;
use App\Models\ExamSlotInvigilatorStudentModel;
use App\Models\ExaminationLessonPlanSchedule;

use App\ProgramStudentModel;

class ExamSetupController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{

    if(!permissionCheck(['exam_setup','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    if ($request->ajax()) {


      
      $current_datetime = date('Y-m-d H:i:s');
      $examType = $request->exam_type;
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users as tu','tu.id','aet.teacher_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users as su',function($join) {
                                        $join->on('su.id','aes.student_id')
                                             ->where('su.user_type','s');
                                      })
                                      ->leftJoin('adm_client_settings_value as csv', 'csv.client_id', '=', 'adm_tran_examination.client_id')
                                      ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
                                      
                                      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps','adm_tran_examination.examination_id','elps.examination_id')

                                      ->leftJoin('adm_tran_question as q',function($join){
                                        $join->on('q.question_id','eq.question_id')
                                        ->whereIn('q.question_type_id',[6,12]);
                                      })
                                      
                                      ->groupBy('adm_tran_examination.examination_id')
                                      ->where('adm_tran_examination.exam_type',$examType)

                                      ->where('ec.examination_schedule_id',null)
                                      ->where('ec.examination_schedule_details_id',null)

                                      ->where('adm_tran_examination.client_id',Auth::User()->client_id);

                                      if(Auth::User()->user_type != 'c' &&  RoleModel::where('name',Auth::User()->last_login_role)->first()->show_partial_data == 'y')
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.created_by',Auth::User()->id);
                                      }

                                      if($request->exam_name)
                                      {
                                      	$examinations = $examinations->where('adm_tran_examination.name','like','%'.$request->exam_name.'%')
                                      	->whereNotNull('adm_tran_examination.name');
                                      }



																      if($request->status){
																        if($request->status == 'on') {

																          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','on');
																        } else {
																          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','off');
																        }
																      }

																      if($request->sort_by){
																        if($request->sort_by == 'date_asc') {
																          $examinations = $examinations->orderBy('elps.start_time', 'asc');
																        } else if($request->sort_by == 'date_dsc') {
																          $examinations = $examinations->orderBy('elps.start_time', 'desc');
																        } else {
																          $examinations = $examinations->orderBy('elps.start_time', 'desc');
																        }
																      }
                                      else
                                      {
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                        $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                      }


                                      $examinations = $examinations->select(
                                        "adm_tran_examination.examination_id",
                                        "adm_tran_examination.examination_name_id",
                                        "adm_tran_examination.exam_configuration_id",
                                        "adm_tran_examination.exam_type",
                                        "adm_tran_examination.exam_method",
                                        "adm_tran_examination.require_attendance_in_centre",
                                        "adm_tran_examination.name",
                                        "adm_tran_examination.set_name_id",
                                        "elps.start_time",
                                        "adm_tran_examination.have_grace_time",
                                        "adm_tran_examination.grace_time",
                                        "elps.end_time",
                                        "elps.examination_lesson_plan_schedule_id",
                                        "adm_tran_examination.is_fixed_end_time",
                                        "adm_tran_examination.duration",
                                        "adm_tran_examination.pop_quiz_duration",
                                        "adm_tran_examination.is_end_time_alert",
                                        "adm_tran_examination.endtimealert_duration",
                                        "adm_tran_examination.is_publish",
                                        "adm_tran_examination.is_examination_paper_generate",
                                        "adm_tran_examination.examination_step_complete",
                                        "adm_tran_examination.schedule_id",
                                        "adm_tran_examination.remark",
                                        "adm_tran_examination.instruction",
                                        "adm_tran_examination.question_paper_uploaded_file",
                                        "adm_tran_examination.result_publish_type",
                                        "elps.result_process_status",
                                        "adm_tran_examination.publish_time",
                                        "adm_tran_examination.client_id",
                                        "adm_tran_examination.status",
                                        "adm_tran_examination.off_line_examination_paper_status",
                                        "adm_tran_examination.approver_id",
                                        "adm_tran_examination.approver_status",
                                        "adm_tran_examination.sms_gate_data_approve_status",
                                        "adm_tran_examination.is_active",
                                        "adm_tran_examination.is_scheduled_selective_exam_paper",
                                        "adm_tran_examination.is_proctoring_exam",
                                        "adm_tran_examination.has_manual_submit",
                                        "adm_tran_examination.is_lesson_plan",
                                        "adm_tran_examination.created_by",
                                        "adm_tran_examination.created_at",
                                        "adm_tran_examination.updated_by",
                                        "adm_tran_examination.updated_at",
                                        "ec.is_live_streaming_required",
                                        "csv.is_slot_specific_schedule",
                                        "csv.is_exam_schedule_date_remove"
                                        )

                                      ->selectRaw('
                                        ec.is_nat_exam_format, 
                                        CASE 
                                        
                                        WHEN elps.end_time < NOW()
                                        
                                        THEN "complete" 
                                        
                                        else adm_tran_examination.examination_step_complete 
                                        
                                        END AS examination_step_complete_, 
                                        
                                        CASE WHEN adm_tran_examination.status = "on" AND COUNT(DISTINCT eq.question_id) > 0
                                        
                                        THEN "Generated" 
                                        
                                        else 
                                        
                                        "In Progress" 
                                        
                                        END AS examination_status,

                                        COUNT(DISTINCT tu.id) as total_teacher,
                                        GROUP_CONCAT(DISTINCT tu.full_name SEPARATOR ",") AS teachers_name,
                                        count(DISTINCT su.id) as total_student,
                                        SUM(CASE
                                        WHEN q.question_type_id = 6 THEN 1
                                        WHEN q.question_type_id = 12 THEN 1
                                        ELSE 0 END) as des_question
                                      ');
                                      // $examinations = $examinations->get();
                                      // dd($examinations);

        if($request->input('search.value')){
          $examinations = $examinations->get();
        }
        if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission'])){
          $off_line_paper_reviewer = true;
        } else{
          $off_line_paper_reviewer = false;
        }

        if(permissionCheck(['exam_setup.off_line_paper_delete','All Permission'])){
          $off_line_paper_delete = true;
        } else{
          $off_line_paper_delete = false;
        }
        if(permissionCheck(['exam_setup.view_question_details','All Permission'])) {
          $view_question_details = true;
        } else{
          $view_question_details = false;
        }
        if(permissionCheck(['exam_setup.view_answer_details','All Permission'])) {
          $view_answer_details = true;
        } else{
          $view_answer_details = false;
        }
        if(permissionCheck(['exam_setup.view_student_result','All Permission'])) {
          $view_student_result = true;
        } else{
          $view_student_result = false;
        }
        if(permissionCheck(['exam_setup.delete_exam','All Permission'])){
          $delete_exam = true;
        } else{
          $delete_exam = false;
        }
        if(permissionCheck(['exam_setup.exam.prod_edit_exam','All Permission'])) {
          $prod_edit_exam = true;
        } else{
          $prod_edit_exam = false;
        }
        if(permissionCheck(['exam_setup.exam.edit','All Permission'])) {
          $exam_edit = true;
        } else{
          $exam_edit = false;
        }
        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                $duration = !empty($row->duration) ? (int)$row->duration.' Mins' : '--';
                $shortName = strlen($row->name) > 50 ? substr($row->name, 0, 50) . '...' : $row->name;
                $btn = '<div>' . $shortName . '</div><small class="text-muted">' . __('adminstaticword.Duration') . ': ' . $duration . '</small>';
                return $btn;
              })
              // ->addColumn('is_proctoring_exam', function($row){
              //   $btn = '';
              //   if($row->is_proctoring_exam == 'y')
              //   {
              //     $btn = "<span class='badge  bg-label-success'>YES</span>";
              //   }
              //   else
              //   {
              //     $btn = '<span class="badge  bg-label-danger">NO</span>';
              //   }

              //   return $btn;
              // })
              ->addColumn('assign_student', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">Assign Now</a>';
                // if($row->is_examination_paper_generate == 'on') {
                  $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">Assign Now</a>');
                // }
                return $btn;
              })
              // ->addColumn('schedule_exam', function($row){
              //   $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
              //   if($row->total_teacher) {
              //     $btn = (($row->start_time && $row->end_time) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_time))) ? 'same day' : date("d-M-Y",strtotime($row->end_time))).' at '.date("h:i A",strtotime($row->end_time)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
              //   }
              //   return $btn;
              // })
              ->addColumn('schedule_exam', function($row){
                  $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                  
                  // if($row->total_teacher) {
                  if($row->start_time && $row->end_time) {
                      $scheduleInfo = '<div class="d-flex align-items-center gap-2">
                          <div>
                              <div>'.date("d-M-Y", strtotime($row->start_time)).' at '.date("h:i A", strtotime($row->start_time)).'</div>
                              <small class="text-muted">
                                  Ends on '. ((date("Y-m-d", strtotime($row->start_time)) == date("Y-m-d", strtotime($row->end_time))) ? 'same day' : date("d-M-Y", strtotime($row->end_time)) ).' at '.date("h:i A", strtotime($row->end_time)).'
                              </small>
                          </div>';
                      
                      // Check if remove schedule is allowed
                      if($row->is_exam_schedule_date_remove == 'y') {
                          $scheduleInfo .= '<a href="javascript:void(0);" class="btn btn-xs btn-icon btn-danger remove-schedule" 
                              data-id="'.$row->examination_id.'" 
                              data-action="'.route('exam_setup.remove_schedule').'" 
                              title="Remove Schedule">
                              <i class="ti ti-x"></i>
                          </a>';
                      }
                      
                      $scheduleInfo .= '</div>';
                      $btn = $scheduleInfo;
                  } else {
                      $route = ($row->is_slot_specific_schedule == 'y') ? route('exam_setup.schedule_exam_slot') : route('exam_setup.schedule_exam');
                      $class = ($row->is_slot_specific_schedule == 'y') ? 'form-open-slot' : 'form-open';
                      $btn = '<a href="javascript:void(0);" class="btn btn-primary btn-sm '.$class.'" 
                          data-id="'.$row->examination_id.'" 
                          data-action="'.$route.'" 
                          data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">
                          '. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'
                      </a>';
                  }
                  // }
                  return $btn;
              })


              ->addColumn('assign_teacher', function($row){
                $current_datetime = date('Y-m-d H:i:s');
              	$btn = '';
              	// if($row->des_question)
              	//{

                  if ($row->end_time && $row->end_time < $current_datetime) {
									// if($row->total_student && $row->start_time && $row->end_time) {
                    // if($row->total_student) {
									    $btn = ($row->total_teacher ? '<a href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">Assign Now</a>');
                    // }
									//}
                  } else {
                    	$btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">Assign Now</a>';
                  }
              	//}
          
                return $btn;
              })
              ->addColumn('action', function($row) use($off_line_paper_reviewer, $off_line_paper_delete, $view_question_details, $view_answer_details, $view_student_result, $delete_exam, $prod_edit_exam, $exam_edit){
                  $current_datetime = date('Y-m-d H:i:s');
                  $exam_ended = ($row->end_time && $current_datetime > $row->end_time);
                  $exam_started = ($row->start_time && $current_datetime >= $row->start_time);
                  

                if($row->exam_method == 'off')
                {

                  $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0 overflow-auto" style="max-height: 200px;">
                  ';

                  if($off_line_paper_reviewer)
                  {

                    if($row->off_line_examination_paper_status == 'c')
                    {
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'rp']).'" class="text-primary dropdown-item">Select for Print Varification </a>'; 
                    }
                    else if($row->off_line_examination_paper_status == 'rp')
                    {
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'wp']).'" class="text-primary dropdown-item">Complete To Print Varification</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 


                      if($row->is_nat_exam_format == "y"){
                        
                        // PDF //
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',1]).'" class="text-primary dropdown-item">Download PDF Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',2]).'" class="text-primary dropdown-item">Download PDF Question Paper-2</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',3]).'" class="text-primary dropdown-item">Download PDF Question Paper-3</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',4]).'" class="text-primary dropdown-item">Download PDF Question Paper-4</a>';  

                        // DOC // 

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',1]).'" class="text-primary dropdown-item">Download DOC Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',2]).'" class="text-primary dropdown-item">Download DOC Question Paper-2 </a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',3]).'" class="text-primary dropdown-item">Download DOC Question Paper-3</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',4]).'" class="text-primary dropdown-item">Download DOC Question Paper-4</a>';

                      }
                      else
                      {
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">Download PDF Question Paper</a>';  

                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc']).'" class="text-primary dropdown-item">Download DOC Question Paper</a>';
                      }

                    }
                    else if($row->off_line_examination_paper_status == 'wp')
                    {

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'p']).'" class="text-primary dropdown-item">Print Complete</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 
                    }

                  }
                  else
                  {
                     $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">View Question Paper</a>';
                  }

                  if($off_line_paper_delete && !$exam_started)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.delete",$row->examination_id).'" method="post">
                    '.csrf_field().'
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>';
                  }

                   $btn .=   '</div>
                          </div>';

                   if(!$exam_started) {
                      if($row->off_line_examination_paper_status == 'i')
                      {
                        $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                      }
                      else
                      {
                        if($off_line_paper_reviewer)
                        {
                          $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                        }
                      }
                  }

                  return $btn;
                }
                else
                {



                	$btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0 overflow-auto" style="max-height: 200px;">
                              <form class="pre-process-examination" name="pre_process_examination" method="post" action="'.route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">
                                '.csrf_field().'
                                <button type="submit" name="processed_examination" class="text-primary dropdown-item">Start Exam <i class="ti ti-eye"></i></button>
                              </form>';

                  

                  if($row->require_attendance_in_centre=='y')
                  {
                  //  $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.AttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.attendance_in_centre").'">'.__("adminstaticword.attendance_in_centre").'</a>';
                  //  $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.RemoveAttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'">'.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'</a>';



                    $btn.= '<div class="dropdown-divider"></div><a class="dropdown-item text-primary" href="'.route('exam_setup.AttendanceInCenterNew',$row->examination_id).'" data-title="'. __("adminstaticword.Mark").' '.__("adminstaticword.Attandance").'">'.__("adminstaticword.Mark").' '.__("adminstaticword.Attandance").'</a>';


                    $btn.= '<div class="dropdown-divider"></div><a class="dropdown-item text-primary" href="'.route('exam_setup.RemoveAttendanceInCenterNew',$row->examination_id).'" data-title="'.__("adminstaticword.Present").' '.__("adminstaticword.Student").'">'.__("adminstaticword.Present").' '.__("adminstaticword.Student").'</a>';


                  }

                  if($row->exam_method == 'on')
                  {
                    if($view_question_details) {

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="text-primary dropdown-item">Questions Details</a>';
                    }
                    if($view_answer_details) {

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'wa']).'" class="text-primary dropdown-item">Answer Paper</a>'; 
                    }
                  }
                  else
                  {
                  
                      if($row->is_nat_exam_format == "y"){
                        
                        // PDF //
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',1]).'" class="text-primary dropdown-item">Download PDF Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',2]).'" class="text-primary dropdown-item">Download PDF Question Paper-2</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',3]).'" class="text-primary dropdown-item">Download PDF Question Paper-3</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',4]).'" class="text-primary dropdown-item">Download PDF Question Paper-4</a>';  

                        // DOC // 

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',1]).'" class="text-primary dropdown-item">Download DOC Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',2]).'" class="text-primary dropdown-item">Download DOC Question Paper-2</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',3]).'" class="text-primary dropdown-item">Download DOC Question Paper-3</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',4]).'" class="text-primary dropdown-item">Download DOC Question Paper-4</a>';

                      } else {
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">Download PDF Question Paper</a>';  

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc']).'" class="text-primary dropdown-item">Download DOC Question Paper</a>';
                      }

                  }               

                  if($view_student_result) {

                    // $btn .=   '<div class="dropdown-divider"></div>
                    //           <a href="'.route("myexams.adminResult",$row->examination_id).'" class="text-primary dropdown-item">Student Result</a>';    
                    if($exam_ended) {
                        $btn .= '<div class="dropdown-divider"></div>
                                <a href="'.route("myexams.adminResult",$row->examination_id).'" class="text-primary dropdown-item">Learner Result</a>';
                    } else {
                        $btn .= '<div class="dropdown-divider"></div>
                                <a href="javascript:void(0)" class="text-muted dropdown-item disabled" title="Available after exam ends">Learner Result</a>';
                    }                
                  
                  }

                           
                  if(5 == 6)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.delete",$row->examination_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                  }
                  if(!$exam_started)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.schedule_delete",$row->examination_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Schedule Delete</button>
                      </form>';
                  }
                  // if($row->result_publish_type=='ba' && $row->result_process_status!='c')
                  // {
                  //   $current_datetime1 = date('Y-m-d H:i:s');
                  //   if($current_datetime1 > $row->end_at)
                  //   {
                  //     $btn .=   '<div class="dropdown-divider"></div>
                  //             <a href="'.route("exam_setup.resultProcess",[$row->examination_id, $row->examination_lesson_plan_schedule_id]).'" class="text-warning dropdown-item">Result Process</button></a>';
                  //   }
                  // }
                  // else
                  // {
                  //   $btn .=   '<div class="dropdown-divider"></div>
                  //             <a href="javascript:void(0)" data-action="'.route("exam_setup.resultReProcess",[$row->examination_id, $row->examination_lesson_plan_schedule_id]).'" data-title="'.$row->name.'" data-examination-id="'.$row->examination_id.'" class="text-warning dropdown-item result-reprocess">Result Re-Process</button></a>';
                  // }
                   if($row->result_publish_type=='ba' && $row->result_process_status!='c')
                    {
                     // if(permissionCheck(['exam_setup.result_process','All Permission'])) {
                        if($exam_ended) {
                            $btn .= '<div class="dropdown-divider"></div>
                                    <a href="'.route("exam_setup.resultProcess",[$row->examination_id, $row->examination_lesson_plan_schedule_id]).'" class="text-warning dropdown-item">Result Process</a>';
                        } else {
                            $btn .= '<div class="dropdown-divider"></div>
                                    <a href="javascript:void(0)" class="text-muted dropdown-item disabled" title="Available after exam ends">Result Process</a>';
                        }
                     // }
                    }
                    else
                    {
                     // if(permissionCheck(['exam_setup.result_re_process','All Permission'])) {
                        if($exam_ended) {
                            $btn .= '<div class="dropdown-divider"></div>
                                    <a href="javascript:void(0)" data-action="'.route("exam_setup.resultReProcess",[$row->examination_id, $row->examination_lesson_plan_schedule_id]).'" data-title="'.$row->name.'" data-examination-id="'.$row->examination_id.'" class="text-warning dropdown-item result-reprocess">Result Re-Process</a>';
                        } else {
                            $btn .= '<div class="dropdown-divider"></div>
                                    <a href="javascript:void(0)" class="text-muted dropdown-item disabled" title="Available after exam ends">Result Re-Process</a>';
                        }
                     // }
                    }

                  if($row->result_process_status=='c')
                  {
                   // if(permissionCheck(['exam_setup.send_mail_for_view_solution','All Permission'])) {
                      $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("exam_setup.send_mail_for_view_solution",$row->examination_id).'" class="text-primary dropdown-item">Send mail for view solution</a>';
                   // }
                  }

                  // if(permissionCheck(['exam_setup.set_as_proctoring','All Permission'])) {

                  //   $btn .= '<div class="dropdown-divider"></div>

                  //   <a href="javascript:;" class="dropdown-item text-primary change-is_proctoring_exam" data-id="'.$row->examination_id.'" data-action="'.route('proctoring.change_is_proctoring_exam').'" data-inverse-status="'.($row->is_proctoring_exam=='n' ? "y" : "n").'">'.($row->is_proctoring_exam=='n' ? "Set as Proctoring Exam" : "Remove Proctoring Exam").'</a>';
                  // }

                  if($delete_exam && !$exam_started){
                            $btn .= '<div class="dropdown-divider"></div>
                                  <form class="form-exam-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route('exam_setup.delete_exam',$row->examination_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>';
                  }



                  $btn .=   '</div>
                          </div>';
                  
                  if(!$exam_started) {
                    if($prod_edit_exam) {
                          $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                    else
                    {
                      if($row->total_student == 0)
                      {
                        if($row->is_examination_paper_generate != 'on')
                        {
                          if($exam_edit) {
                            $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                          }
                        }
                      }
                    }
                  }






                  return $btn;

                }


              })
              ->rawColumns(['name','assign_student','schedule_exam','assign_teacher','action'])
              ->make(true);
    } else {
      $this->data['order'] =  0;
      $this->data['dt_ajax_url'] = route('exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.exam_setup.index',$this->data);
    }
		
	}

	public function getAjax(Request $request)
	{
		if($request->ajax()) {
		$column_list = ["1" => 'examination_id', "2" => 'examination_status', "3" => 'duration', "4" => 'start_time', "5" => 'total_teacher', "6" => 'total_student'];
		$order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
		$orderColumn = $column_list[$order['column']];
		$examType = $request->exam_type;
		$records = array();
		$records["data"] = array();
		// Custom Actions
		if ($request->input('customActionType') == "group_action") {
			$records["customActionStatus"] = "OK";
			$records["customActionMessage"] = "Group action has been successfully completed. Well done!";
		}
		$examinations = new ExaminationModel;
		$examinations = $examinations->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id');
		$examinations = $examinations->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');

    $examinations = $examinations->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id');
    $examinations = $examinations->leftJoin('adm_tran_question as q',function($join){
      $join->on('q.question_id','eq.question_id')
      ->where('q.question_type_id',6);
    });


		$examinations = $examinations->select('adm_tran_examination.*');
		$examinations = $examinations->selectRaw('CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,count(DISTINCT aes.student_id) as total_student,sum(if(q.question_type_id=6,1,0)) as des_question');
		$examinations = $examinations->groupBy('adm_tran_examination.examination_id');
		$examinations = $examinations->where('adm_tran_examination.exam_type',$examType);
		
		$preXhrDt = array();
		$iTotalRecords = $examinations->count();
		$iDisplayLength = intval($request->input('length'));
		$iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
		$iDisplayStart = intval($request->input('start'));
		$sEcho = intval($request->input('draw'));

		$end = $iDisplayStart + $iDisplayLength;
		$end = $end > $iTotalRecords ? $iTotalRecords : $end; 

		$preXhrDt['order'] = $request->order[0]['column'];
		$preXhrDt['order_type'] = $request->order[0]['dir'];
		$preXhrDt['start'] = $request->start;
		$preXhrDt['length'] = $request->length;

		$queryString = http_build_query($preXhrDt);
		$examinations = $examinations->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->get();
		$i = $iDisplayStart;
		$status_list = [
		'on' => ['color'=>'green','label'=>'Active'],
		'off' => ['color'=>'red','label'=>'Inactive'],
		];


    //dd($examinations);

		foreach ($examinations as $key => $examination) {
			$actions = "";
			$view = "";
			$edit ="";
			$download ="";
			$delete = "";
			$check_exam = "";
			$status = $status_list[$examination->status];

      if($examination->is_examination_paper_generate == 'on')
      {

        $check_exam .='<div class="d-flex"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route('myexams.preprocessing',['slug' => str_slug($examination->name),'id' => $examination->examination_id]).'">
        '.csrf_field().'
        <button type="submit" name="processed_examination" class="btn btn-info btn-sm" title="Demo Test"><i class="fa fa-play"></i></button>
        </form>';

      }

			

			$edit .='<a class="btn btn-primary ml-5" href="'.route('exam_setup.edit',$examination->examination_id).'" title="'.__('adminstaticword.Edit').' '.__('adminstaticword.exam').'">
									<i class="glyphicon glyphicon-pencil"></i></a>';
			$download .='<a class="btn btn-warning" href="'.route('myexams.questionPaperTemplate',$examination->examination_id).'" title="'.__('adminstaticword.Download').' '.__('adminstaticword.exam').'">
									<i class="fa fa-download"></i></a>';                        
			$delete .= '<form class="ml-5" method="post" action="'.route('exam_setup.delete',$examination->examination_id).'" data-parsley-validate class="form-horizontal form-label-left">
			'.csrf_field().' 
			<button  type="submit" name="submit" value="submit" class="btn btn-danger"  ><i class="fa fa-trash-o"></i></button>
			</form>';
		
			$records["data"][] = [
			//Utils::getReadModeStr($examination->name),
			$examination->name,

			$examination->is_examination_paper_generate == 'on' ? '<span class="text-success">'. __('adminstaticword.generated').'</span>' : '<span class="text-warning">'. __('adminstaticword.in_progress').'</span>',

			$examination->duration.' '.__('adminstaticword.min'),

      $examination->is_examination_paper_generate == 'on' ?  ($examination->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$examination->examination_id).'"><span class="text-success"><i class="fa fa-check-circle-o" aria-hidden="true"></i> '.$examination->total_student.' '.__('adminstaticword.Assigned').'</span></a>' : '<a href="'.route('exam_setup.assignStudentExam',$examination->examination_id).'"><span class="text-primary">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</span></a>') : '',

			$examination->total_student ? ($examination->start_time && $examination->end_at ? '<p class="text-success">Start Date : </p><p class="text-success">'.date("d-m-Y h:i A",strtotime($examination->start_time)).'</p><p class="text-success">End Date : </p><p class="text-success">'.date("d-m-Y h:i A",strtotime($examination->end_at)).'</p>' : '<a href="javascript:void(0);" class="form-open" data-examination-id="'.$examination->examination_id.'"><span class="text-primary">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</span></a>') : '',



			$examination->total_student && $examination->des_question > 0 ? ($examination->total_teacher ? '<a href="'.route('exam_setup.assignTeacherExam',$examination->examination_id).'"><span class="text-success"><i class="fa fa-check-circle-o" aria-hidden="true"></i> '.$examination->total_teacher.' '.__('adminstaticword.Assigned').'</span></a>' : '<a href="'.route('exam_setup.assignTeacherExam',$examination->examination_id).'"><span class="text-primary">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</span></a>') : '',

      $examination->result_publish_type == 'i' ? '<span class="text-success">'. __('adminstaticword.Instan').' '. __('adminstaticword.Result').'</span>' : ($examination->result_process_status == 'p' ?  '<a href="'.route('exam_setup.resultProcess',$examination->examination_id).'"><span class="text-warning"><i class="fa fa-check-circle-o" aria-hidden="true"></i> Now Result Process </span></a>' : '<span class="text-success">'. __('adminstaticword.generated').'</span>'),

      $examination->result_publish_type == 'i' ? ('<span class="text-success">'. __('adminstaticword.Instan').' '.__('adminstaticword.Result').'</span>') : ($examination->publish_time ?   '<span class="text-success">'.$examination->publish_time.'</span>' : '<a href="javascript:void(0);" class="publish-now" data-examination-id="'.$examination->examination_id.'"><span class="text-primary">'. __('adminstaticword.Publish') .' '. __('adminstaticword.Now') .'</span></a>'),

			$check_exam.' '.$edit.' '.$download.' '.$delete
			];
		}
		$records["draw"] = $sEcho;
		$records["recordsTotal"] = $iTotalRecords;
		$records["recordsFiltered"] = $iTotalRecords;
		return response()->json($records);
		}
	}

  public function resultProcess(Request $request,$examination_id, $examination_lesson_plan_schedule_id = null)
  {
   
    ExaminationResultDetailsModel::prepare_exam_result($examination_id, $examination_lesson_plan_schedule_id);

    Session::flash('success', trans('flash.AddedSuccessfully', ['title' => 'the result process']));
    return redirect(Route('exam_setup'));
  }

  public function Create(Request $request)
  {
    //$this->data['QuestionPaperMaster'] = QuestionPaperMasterModel::getInfo();
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'course_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        'schedule_type' => 'required',
        'question_navigation' => 'required',
        'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        'examination_name_id' => 'required',
        // 'question_type' => 'required',
        'answer_sheet' => 'required',
      ]);
      if($request->has('publish_date') && $request->has('end_date'))
      {
        $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
        $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

        // Check if the end_date is before the publish_date
        if ($endDate < $publishDate) {
          $validator->after(function ($validator) {
              $validator->errors()->add('end_date', 'End date cannot be before the Publish date.');
          });
        }
        
        // Check if the time parts are the same (same date but different time will be allowed)
        if ($publishDate->toDateString() == $endDate->toDateString() && $publishDate->toTimeString() == $endDate->toTimeString()) {
            $validator->after(function ($validator) {
                $validator->errors()->add('end_date', 'Publish date and End date cannot have the same time.');
            });
        }
      }
      
      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exists');
        });
      }

      // Validate each pass_marks value against total_marks
      if ($request->has('pass_marks')) {
        foreach ($request->input('pass_marks') as$pass_mark) {
        if ($pass_mark > $request->input('total_marks')) {
                    $validator->after(function ($validator) {
                        $validator->errors()->add('pass_marks', 'Pass marks cannot exceed total marks');
                    });
        break;
                }
            }
        }

        if ($request->has('max_attempt_question') && $request->has('total_number_question')) {
          foreach ($request->input('max_attempt_question') as $index => $max_attempt_question) {
              $total_number_question = $request->input('total_number_question')[$index] ?? 0;
              if ($max_attempt_question > $total_number_question) {
                  $validator->after(function ($validator) {
                      $validator->errors()->add('max_attempt_question', 'Max Attempt Questions cannot exceed Total number of Questions');
                  });
                  break;
              }
          }
        }

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'errors' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {

    		//Set exam configuration data
        //dd($request->input('publish_time'));        
        //dd($publish_time);

        $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    		$examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=>$request->input('schedule_type'),
    			'description'=>$request->input('instruction'),
    			'question_navigation'=>$request->input('question_navigation'),
    			'shuffle_question'=>$request->input('shuffle_question'),
    			// 'exam_review_by_student'=>$request->input('exam_review_by_student'),
          'exam_review_by_student' => 'y',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          //'is_template'=>'y',
          'duration'=>$sum_of_duration,

          'is_end_time_alert'=>!empty($request->input('is_end_time_alert'))?$request->input('is_end_time_alert'):'off',
          'endtimealert_duration'=>!empty($request->input('endtimealert_duration'))?$request->input('endtimealert_duration'):'',


          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id'=>!empty($request->input('integrated_course_id'))?$request->input('integrated_course_id'):NULL,

          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),
          'examination_schedule_id'=>!empty($request->input('examination_schedule_id'))?$request->input('examination_schedule_id'): null,
          'examination_schedule_details_id'=>!empty($request->input('examination_schedule_details_id'))?$request->input('examination_schedule_details_id'): null,



    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_graded_exam' => $request->input('is_graded_exam', 'n'),
          'attachment_allow_for_subjective_exam' => !empty($request->input('attachment_allow_for_subjective_exam')) ? 'y' : 'n',
          'is_live_streaming_required' => $request->input('is_live_streaming_required', 'y'),
          'is_photo_verification_required' => $request->input('is_photo_verification_required', 'n'),
          // 'question_type' => $request->input('question_type', 'at'),
          'answer_sheet' => $request->input('answer_sheet', 'onf'),
          'is_fileupload' => !empty($request->input('is_fileupload')) ? 'y' : 'n',

    		];
        //Insert exam configuration data and return insert id


        $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);
        ActivityLog::create_activity_log('create', 'Exam Configuration', $examConfigurationId);         
    

        // $publish_time = $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null;
        // dd($publish_time);

    		//Set exam data
    		$examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'publish_time'=>$request->input('publish_time') ? $request->input('publish_time') : null,
    			'exam_configuration_id'=>$examConfigurationId,
          'exam_method'=>$request->input('exam_method'),
          'require_attendance_in_centre'=>($request->input('exam_method')=='on' && $request->input('require_attendance_in_centre')) ? 'y' : 'n',
          'has_manual_submit' => !empty($request->input('has_manual_submit')) ? 'y' : 'n',
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>$sum_of_duration,
          'mercy_misbehaviour'=>$request->input('mercy_misbehaviour'),


          'is_end_time_alert'=>!empty($request->input('is_end_time_alert'))?$request->input('is_end_time_alert'):'off',
          'endtimealert_duration'=>!empty($request->input('endtimealert_duration'))?$request->input('endtimealert_duration'):'',


    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>$request->input('result_publish_type'),

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          

    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
    		];


    		//Insert exam data and return insert id
    		$examId = ExaminationModel::insertGetId($examData);
        ActivityLog::create_activity_log('create', 'Exam', $examId);         

    		$totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
    		$examConfigurationDetailsId = [];      


    		for($i=0;$i<$totalSection;$i++)
    		{

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;

            //$endtimealert_duration=!empty($request->input('endtimealert_duration')[0])?$request->input('endtimealert_duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;

            //$endtimealert_duration=!empty($request->input('endtimealert_duration')[$i])?$request->input('endtimealert_duration')[$i]:NULL;
          }


    			//Set exam configuration details data
    			$examConfigurationDetailsData = [
    				'examination_configuration_id'=>$examConfigurationId,
    				'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
    				'course_id'=>!empty($request->input('course_id')[$i])?$request->input('course_id')[$i]:NULL,
    				'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,

    				

    				'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
    				'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
    				'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,
            'duration_in_minutes'=>$duration_in_minutes,

         //   'endtimealert_duration'=>!empty($request->input('endtimealert_duration')[$i])?$request->input('endtimealert_duration')[$i]:NULL,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

    				'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            		//'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
    				'client_id'=>Auth::User()->client_id,
    				'created_by'=>Auth::User()->id
    			];
    			//Insert exam configuration details data and return insert id
    			$examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
    		}
        ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationId);         

        if($examConfigurationId && $examId && $examConfigurationDetailsId)
        {

          // ===================== Call SP to generate multi paper set ================= // (1,2,3,4)

          // ===================== Call SP to generate multi paper set =================

          
          DB::commit();
          if($request->ajax())
          {
            if($request->input('exam_method') == 'off')
            {
              return \Response::json(['redirect_url' => Route('myexams.questionPaperTemplate',[$examId,'preview']), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Examination']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);
            }
            else
            {
              return \Response::json(['redirect_url' => Route('exam_setup.assignQuestionSelection',$examId), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Examination']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);
            }
       
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('exam_setup.assignQuestionSelection',$examId));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup'));
        }
      }
      catch(\Throwable  $e){

      	dd($e); 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup'));
      }
    }
    $this->data['title']="Create new question paper";
    $this->data['ai_image_proctoring'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('ai_image_proctoring');
    $this->data['exam_screen_name'] = ClientSettingsValueModel::where(
          'client_id',
          Auth::user()->client_id
      )->value('exam_screen_name');

    $this->data['course_list'] = Course::getInfo();
    $this->data['client_courses'] = Course::getClientCourse();
    $this->data['exam_type'] = $request->type;
  	$this->data['exam_type_arr'] = ['exam'=>'e','quiz'=>'q','assignment'=>'a'];
  	$this->data['exam_type_text'] = __('adminstaticword.exam');
  	if($request->type == 'quiz') {
  		$this->data['exam_type_text'] = __('adminstaticword.Quiz');
  	} else if($request->type == 'assignment') {
  		$this->data['exam_type_text'] = __('adminstaticword.Assignment');
  	}
  	$this->data['exam_config_ajax_url'] = route('exam_setup.examConfiguationAjax');
    $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();
    // dd($this->data['schedule_list']);
  	return view(view_admin.'.exam_setup.create',$this->data);
  }


  public function template(Request $request)
  {



    $select_template = $request->select_template;

    $this->data['examination_name_id'] = $request->examination_name_id;

    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();

    $is_edit = $request->is_edit;

    $this->data['per_info'] = ExaminationConfigurationModel::leftJoin('adm_tran_examination as e','e.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')->select('adm_mst_examination_configuration.*','e.exam_type')->find($select_template);

    $this->data['number_of_section'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->count();


    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = $this->data['per_info']->exam_type ? $this->data['per_info']->exam_type :  'e';
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');
    $this->data['ai_image_proctoring'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('ai_image_proctoring');

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    else
    {
      $this->data['exam_config_ajax_url'] = route('exam_setup.examConfiguationAjax');
      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();
      return view(view_admin.'.exam_setup.template',$this->data);
    }
  }
 
  public function edit(Request $request,$examination_id)
  {


    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.examination_schedule_id','ec.examination_schedule_details_id','ec.number_of_set','ec.number_of_suffle_set','ec.attachment_allow_for_subjective_exam','ec.is_graded_exam', 'ec.integrated_course_id', 'ec.is_live_streaming_required', 'ec.is_photo_verification_required', 'ec.answer_sheet')->find($examination_id);

    $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'examination_name_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        'schedule_type' => 'required',
        'question_navigation' => 'required',
        'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        // 'question_type' => 'required',
        'answer_sheet' => 'required',
      ]);

      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$this->data['per_info']->examination_configuration_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exist');
        });
      }
      // Validate each pass_marks value against total_marks
      if ($request->has('pass_marks')) {
        foreach ($request->input('pass_marks') as$pass_mark) {
        if ($pass_mark > $request->input('total_marks')) {
                    $validator->after(function ($validator) {
                        $validator->errors()->add('pass_marks', 'Pass marks cannot exceed total marks');
                    });
        break;
                }
            }
        }

        if ($request->has('max_attempt_question') && $request->has('total_number_question')) {
          foreach ($request->input('max_attempt_question') as $index => $max_attempt_question) {
              $total_number_question = $request->input('total_number_question')[$index] ?? 0;
              if ($max_attempt_question > $total_number_question) {
                  $validator->after(function ($validator) {
                      $validator->errors()->add('max_attempt_question', 'Max Attempt Questions cannot exceed Total number of Questions');
                  });
                  break;
              }
          }
        }
        
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'errors' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {

      	  //dd($request->input());
        //Set exam configuration data
        $examConfigurationData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          //'exam_template_type'=>$request->input('exam_template_type'),
          'configuration_name'=>$request->input('name'),
          'schedule_type'=>$request->input('schedule_type'),
          'description'=>$request->input('instruction'),
          'question_navigation'=>$request->input('question_navigation'),
          'shuffle_question'=>$request->input('shuffle_question'),
          'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',

          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',

          //'is_template'=>'y',


          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id'=>!empty($request->input('integrated_course_id'))?$request->input('integrated_course_id'):NULL,
          
          //'map_template_id'=>$request->input('template_name'),
          'duration' =>$sum_of_duration,

          'is_end_time_alert'=>!empty($request->input('is_end_time_alert'))?$request->input('is_end_time_alert'):'off',
          'endtimealert_duration'=>!empty($request->input('endtimealert_duration'))?$request->input('endtimealert_duration'):null,



          'client_id'=>Auth::User()->client_id,
          //'created_by'=>Auth::User()->id

          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),
          'examination_schedule_id'=>!empty($request->input('examination_schedule_id'))?$request->input('examination_schedule_id'): null,
          'examination_schedule_details_id'=>!empty($request->input('examination_schedule_details_id'))?$request->input('examination_schedule_details_id'): null,
          'attachment_allow_for_subjective_exam' =>$request->input('attachment_allow_for_subjective_exam') ? 'y' : 'n',
          'is_graded_exam' => $request->input('is_graded_exam') === 'y' ? 'y' : 'n',
          'is_live_streaming_required' => $request->input('is_live_streaming_required') === 'y' ? 'y' : 'n',
          'is_photo_verification_required' => $request->input('is_photo_verification_required') === 'y' ? 'y' : 'n',
          // 'question_type' => $request->input('question_type', 'at'),
          'answer_sheet' => $request->input('answer_sheet', 'onf'),
        ];

        // dd($examConfigurationData);

        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);

        AssignExamStudentModel::where('examination_id', $this->data['per_info']->examination_id)
            ->update([
                'is_live_streaming_required' => $examConfigurationData['is_live_streaming_required'],
                'is_photo_verification_required' => $examConfigurationData['is_photo_verification_required'],
            ]);

        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);         

        //Set exam data
        $examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'exam_configuration_id'=>$this->data['per_info']->examination_configuration_id,
          'exam_method'=>$request->input('exam_method'),
          'require_attendance_in_centre'=>($request->input('exam_method')=='on' && $request->input('require_attendance_in_centre')) ? 'y' : 'n',
          'has_manual_submit' => !empty($request->input('has_manual_submit')) ? 'y' : 'n',
          
          //'exam_type'=>$request->input('exam_type'),
          'name'=>$request->input('name'),
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          
          //'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):'off',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',


          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'duration'=>$sum_of_duration,
          'mercy_misbehaviour'=>$request->input('mercy_misbehaviour'),


          'is_end_time_alert'=>!empty($request->input('is_end_time_alert'))?$request->input('is_end_time_alert'):'off',
          'endtimealert_duration'=>!empty($request->input('endtimealert_duration'))?$request->input('endtimealert_duration'):null,



          'instruction'=>$request->input('instruction'),
          'result_publish_type'=>$request->input('result_publish_type'),

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,

          'client_id'=>Auth::User()->client_id,
                //'created_by'=>Auth::User()->id
        ];
      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id',$this->data['per_info']->examination_id)->update($examData);

        ActivityLog::create_activity_log('update', 'Exam', $this->data['per_info']->examination_id);         
        $totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
        $examConfigurationDetailsId = [];
        $ch = 0;
       
        for($i=0;$i<$totalSection;$i++)
        {

          $examination_configuration_details_id = !empty($request->input('examination_configuration_details_id')[$i])?$request->input('examination_configuration_details_id')[$i]:NULL;

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;

            //$endtimealert_duration=!empty($request->input('endtimealert_duration')[0])?$request->input('endtimealert_duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;

            //$endtimealert_duration=!empty($request->input('endtimealert_duration')[$i])?$request->input('endtimealert_duration')[$i]:NULL;
          }

          //Set exam configuration details data
          $examConfigurationDetailsData = [
            'examination_configuration_id'=>$this->data['per_info']->examination_configuration_id,
            'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
            'course_id'=>!empty($request->input('course_id')[$i])?$request->input('course_id')[$i]:NULL,
            'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,
            'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
            'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
            'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

           // 'endtimealert_duration'=>!empty($request->input('endtimealert_duration')[$i])?$request->input('endtimealert_duration')[$i]:NULL,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

            'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            //'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=>Auth::User()->client_id,
            //'created_by'=>Auth::User()->id
          ];

          // dd($examConfigurationDetailsData);
          //Insert exam configuration details data and return insert id
          if($examination_configuration_details_id)
          {
            $examConfigurationDetailsId = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->update($examConfigurationDetailsData);
            ActivityLog::create_activity_log('update', 'Exam Configuration Details', $examination_configuration_details_id);         
          }
          else
          {
            $examConfigurationDetailsId = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
            ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationDetailsId);         
          }
          
          if($examConfigurationDetailsId)
          {
            $ch = 1;
          }
        }
        if($examConfigurationId || $examId || $ch)
        {

          // ===================== Call SP to generate multi paper set ================= // (1,2,3,4)

          // ===================== Call SP to generate multi paper set =================

          DB::commit();
         	if($request->ajax())
          {

            if($request->input('exam_method') == 'off')
            {
              return \Response::json(['redirect_url' => Route('myexams.questionPaperTemplate',[$examination_id,'preview']), 'status' => 'true', 'success'=> trans('flash.Updated',['module'=>'Examination']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->input('name')])]);
            }
            else
            {
              return \Response::json(['redirect_url' => Route('exam_setup.assignQuestionSelection',$examination_id), 'status' => 'true', 'success'=> trans('flash.Updated',['module'=>'Examination']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->input('name')])]);
            }

          	
          }
          else
          {
            Session::flash('success',trans('flash.UpdatedSuccessfully'));
            return redirect(Route('exam_setup.assignQuestionSelection',$examination_id));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup'));
        }
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup'));
      }
    }


    $this->data['number_of_section'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->count();

    $this->data['section_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['client_courses'] = Course::getClientCourse();
    $this->data['exam_type'] = $this->data['per_info']->exam_type;
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');

    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    $this->data['ai_image_proctoring'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('ai_image_proctoring');

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    $this->data['exam_config_ajax_url'] = route('exam_setup.examConfiguationAjax');
    $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

    $this->data['schedule_details'] = ExamScheduleDetailsModel::getScheduleDetailsCourseBySchedule($this->data['per_info']->examination_schedule_id);


    if(isset($examination_id))
    {
      $this->data['edit_mode'] = 'disabled';
    }
    else
    {
      $this->data['edit_mode'] = '';
    }
    

    //dd($this->data['schedule_details']);
    return view(view_admin.'.exam_setup.edit',$this->data);
  }

  public function delete(Request $request,$examination_id)
  {
    
    if($request->isMethod('post'))
    {

      DB::beginTransaction();
      try {
        $is_delete = ExaminationModel::deleteExamination($examination_id);

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Exam', $examination_id);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('exam_setup'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('exam_setup'));
        }  

      }
      catch(\Throwable  $e){ 
        
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('exam_setup'));
    }
  }

  public function schedule_delete(Request $request, $examination_id)
  {
    if ($request->isMethod('post')) {
      DB::beginTransaction();

      try {
        ExaminationLessonPlanSchedule::where('examination_id', $examination_id)->delete();

        $exam = ExaminationModel::where('examination_id', $examination_id)->first();
        
        $is_updated = true;

        // $is_updated = DB::table('adm_tran_examination')->where('examination_id', $examination_id)->update(['exam_slot_id' => null]);

        if ($exam && $exam->exam_slot_id !== null) {
          $updateResult = ExaminationModel::where('examination_id', $examination_id)->update(['exam_slot_id' => null]);

          $is_updated = $updateResult > 0;
        }

        $assignExamStudentIds = AssignExamStudentModel::where('examination_id', $examination_id)->pluck('assign_exam_student_id');

        if ($assignExamStudentIds->isNotEmpty()) {
          ExamSlotInvigilatorStudentModel::whereIn('assign_exam_student_id', $assignExamStudentIds)->delete();
        }

        if ($is_updated) {
          ActivityLog::create_activity_log('update', 'Exam Slot Cleared', $examination_id);
          DB::commit();

          if ($request->ajax()) {
            return response()->json(['status' => true]);
          } else {
              Session::flash('success', trans('flash.DeletedSuccessfully', ['title' => '']));
              return redirect(Route('exam_setup'));
          }
        } else {
            DB::rollback();
            Session::flash('error', trans('flash.DeletedError'));
            return redirect(Route('exam_setup'));
        }
      } catch (\Throwable $e) {
          dd($e);
          DB::rollback();
          return back()->with('error', 'Something went wrong.');
      }
    } else {
        Session::flash('error', trans('flash.DeletedError'));
        return redirect(Route('exam_setup'));
    }
  }

  public function examConfiguationAjax(Request $request)
  {
    $this->data = array(
      'examination_name' => $request->examination_name,
      'exam_config_type' => $request->exam_config_type,
      'exam_template_type' => $request->exam_template_type,
      'schedule_type'=>$request->schedule_type,
      'number_of_section' => $request->number_of_section?$request->number_of_section:2,
      'exam_method' => $request->exam_method,
      'partial_marks' => $request->partial_marks,
    );
  	$this->data['examination_configuration_details'] = NULL;
  	$this->data['exam_info'] = NULL;
     /* Edit info */

    
  	if(!empty($request->examination_configuration_id))
  	{
  		$examination_configuration_id = $request->examination_configuration_id;
  		$this->data['exam_info'] =  ExaminationConfigurationModel::leftJoin('adm_tran_examination as e','e.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')->select('adm_mst_examination_configuration.*','e.exam_type','e.name')->find($examination_configuration_id);
     

  		$this->data['examination_configuration_details'] = array();
  	
  		if($this->data['exam_info']->exam_template_type == 'ns')
  		{
  		  $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->first();
  		}
  		else
  		{
  		  $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->get();
  		}
  	}

   
  	$this->data['exam_type'] = $request->exam_type;
  	$this->data['exam_type_text'] = __('adminstaticword.exam');
  	if($request->exam_type == 'quiz') {
  		$this->data['exam_type_text'] = __('adminstaticword.Quiz');
  	} else if($request->exam_type == 'assignment') {
  		$this->data['exam_type_text'] = __('adminstaticword.Assignment');
  	}
    $this->data['partial_mark_rules'] = PartialMarkRulesModel::getpartialmarksrulesList();

    $this->data['client_course'] = Course::getClientCourse();
    $this->data['terms'] = Terms::getClientTerms();

    //dd($request->examination_name_id,$request->exam_config_type,$request->exam_template_type);

    if($request->exam_config_type && $request->exam_template_type)
    {
      $returnHTML = view(view_admin.'.exam_setup.exam_configuration', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      return response()->json(array('success' => true, 'html'=>$returnHTML) );
    }
  	else
  	{
  		return response()->json(array('success' => false, 'html'=>'') );
  	}   
  }

  public function schedule_exam(Request $request)
  {
    $examination = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
        ->where('adm_tran_examination.examination_id', $request->id)
        ->select(
            'ec.is_fixed_end_time',
            'ec.examination_configuration_id'
        )
        ->first();

    $this->data['row'] = $examination;

    $this->data['id'] = $request->id;
    $returnHTML = view(view_admin.'.exam_setup.schedule_exam', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
    return response()->json(array('success' => true, 'html'=>$returnHTML, 'action' => route('exam_setup.schedule_exam.update')));
  }

  public function schedule_exam_slot(Request $request)
  {
    $this->data['id'] = $request->id;
    $returnHTML = view(view_admin.'.exam_setup.schedule_exam_slot', $this->data)->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML, 'action' => route('exam_setup.schedule_exam_slot.create')));
  }

  public function getSlotsByDate(Request $request)
  {
    $date = $request->input('date');

    try {
      $parsedDate = Carbon::parse($date)->format('Y-m-d');

        $slots = ExamSlotModel::whereDate('exam_start_at', $parsedDate)
            ->where('is_active', 'y')
            ->where('client_id', Auth::user()->client_id)
            ->select('exam_slot_id as id', 'exam_start_at', 'exam_end_at', 'name')
            ->orderBy('exam_start_at')
            ->get();

        $formattedSlots = $slots->map(function ($slot) {
            return [
                'id' => $slot->id,
                'display' => $slot->name . ' ' .
                    Carbon::parse($slot->exam_start_at)->format('d F Y (h:i A)') .
                    ' To ' .
                    Carbon::parse($slot->exam_end_at)->format('d F Y (h:i A)'),
            ];
        });

        return response()->json([
            'success' => true,
            'slots' => $formattedSlots
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid date format.',
            'debug' => $e->getMessage()
        ]);
    }
  }

  // public function schedule_exam_slot_create(Request $request)
  // {
  //   $request->validate([
  //     'examination_id' => 'required',
  //     'exam_slot_id' => 'required',
  //   ]);

  //   DB::beginTransaction();

  //   try {
  //     $created_by = Auth::user()->id;

  //     DB::table('adm_tran_examination')->where('examination_id', $request->examination_id)
  //         ->update([
  //           'exam_slot_id' => $request->exam_slot_id,
  //           'client_id' => Auth::user()->client_id,
  //           'updated_by' => Auth::user()->id,
  //         ]);

  //       $slot = DB::table('adm_tran_exam_slot')->where('exam_slot_id', $request->exam_slot_id)->first();

  //       DB::table('adm_tran_examination_lesson_plan_schedule')
  //           ->updateOrInsert(
  //               ['examination_id' => $request->examination_id],
  //               [
  //                 'max_instruction_page_time' => $slot->instruction_page_duration,
  //                 'max_answer_sheet_upload_time' => $slot->ans_sheet_upload_duration,
  //                 'start_time' => $slot->exam_start_at,
  //                 'end_time' => $slot->exam_end_at,
  //                 'client_id' => Auth::user()->client_id,
  //                 'updated_by' => Auth::user()->id,
  //                 'updated_at' => now(),
  //               ]
  //           );

  //       // ===== INVIGILATOR LOGIC STARTS HERE =====

  //       $assign_exam_student_ids = DB::table('adm_tran_assign_exam_student')
  //         ->where('examination_id', $request->examination_id)
  //         ->where('client_id', Auth::user()->client_id)
  //         ->pluck('assign_exam_student_id')
  //         ->toArray();

  //       $examination = DB::table('adm_tran_examination')->where('examination_id', $request->examination_id)->first();

  //       if ($examination && $examination->exam_slot_id && count($assign_exam_student_ids) > 0) {
  //         $invigilators = DB::table('adm_tran_exam_slot_invigilator')->where('exam_slot_id', $examination->exam_slot_id)->where('client_id', Auth::user()->client_id)->where('is_active', 'y')->get();

  //         if ($invigilators->count() > 0) {
  //           foreach ($assign_exam_student_ids as $assign_exam_student_id) 
  //           {
  //             $invigilator_student_counts = DB::table('adm_tran_exam_slot_invigilator as esi')
  //               ->leftJoin('adm_tran_exam_slot_invigilator_student as esis', 'esi.exam_slot_invigilator_id', '=', 'esis.exam_slot_invigilator_id')
  //               ->where('esi.exam_slot_id', $examination->exam_slot_id)
  //               ->groupBy('esi.exam_slot_invigilator_id')
  //               ->select('esi.exam_slot_invigilator_id', DB::raw('COUNT(esis.exam_slot_invigilator_student_id) as student_count'))
  //               ->orderBy('student_count')
  //               ->get();

  //             $selected_invigilator = $invigilator_student_counts->first();

  //             if ($selected_invigilator) {
  //               try {
  //                 DB::table('adm_tran_exam_slot_invigilator_student')->insert([
  //                     'exam_slot_invigilator_id' => $selected_invigilator->exam_slot_invigilator_id,
  //                     'assign_exam_student_id' => $assign_exam_student_id,
  //                     'client_id' => Auth::user()->client_id,
  //                     'is_active' => 'y',
  //                     'created_by' => Auth::user()->id,
  //                     'created_at' => now()
  //                 ]);
  //               } catch (\Exception $e) {
  //                   \Log::error('Insert failed for student ID ' . $assign_exam_student_id . ': ' . $e->getMessage());
  //               }
  //             } else {
  //                 \Log::warning('No invigilator selected for student ID ' . $assign_exam_student_id);
  //             }
  //           }
  //         } else {
  //             \Log::warning('No invigilators found for exam_slot_id ' . $examination->exam_slot_id);
  //         }
  //       } else {
  //           \Log::warning('No assign_exam_student_ids found or exam_slot_id missing.');
  //       }

  //       // ===== INVIGILATOR LOGIC ENDS HERE =====

  //       DB::commit();

  //       return response()->json([
  //         'status' => true,
  //         'success' => trans('flash.Added', ['module' => 'Exam Slot']),
  //         'success_details' => trans('flash.AddedSuccessfully', ['title' => 'Exam Slot']),
  //       ]);
  //   } catch (\Exception $e) {
  //       DB::rollBack();
  //       return response()->json([
  //         'status' => false,
  //         'error' => 'Failed to update exam schedule: ' . $e->getMessage()
  //       ], 500);
  //   }
  // }

  public function schedule_exam_slot_create(Request $request)
  {
    $request->validate([
      'examination_id' => 'required',
      'exam_slot_id' => 'required',
    ]);

    DB::beginTransaction();

    try {
      $slot = ExamSlotModel::where('exam_slot_id', $request->exam_slot_id)->first();

      $examination = ExaminationModel::where('examination_id', $request->examination_id)->where('exam_method', 'on')->where('exam_type', 'e')->first();
      $examConfig = ExaminationConfigurationModel::where('examination_configuration_id', $examination->exam_configuration_id)->first();
      $duration = $examConfig->duration ?? null;
      
      if (empty($duration) || is_null($duration)) {
        $startTime = Carbon::parse($slot->exam_start_at);
        $endTime = Carbon::parse($slot->exam_end_at);
        $duration = $startTime->diffInMinutes($endTime);

        // Update ExaminationConfigurationModel
        ExaminationConfigurationModel::where('examination_configuration_id', $examination->exam_configuration_id)
          ->update([
              'duration' => $duration,
              'updated_by' => Auth::user()->id,
          ]);
          
        // Update ExaminationModel with duration
        ExaminationModel::where('examination_id', $request->examination_id)
          ->update([
              'duration' => $duration,
              'updated_by' => Auth::user()->id,
          ]);
      }
      
      ExaminationModel::where('examination_id', $request->examination_id)
          ->update([
              'exam_slot_id' => $request->exam_slot_id,
              'client_id' =>Auth::user()->client_id,
              'updated_by' => Auth::user()->id,
          ]);


        ExaminationLessonPlanSchedule::updateOrInsert(
                ['examination_id' => $request->examination_id],
                [
                  'max_instruction_page_time' => $slot->instruction_page_duration,
                  'max_answer_sheet_upload_time' => $slot->ans_sheet_upload_duration,
                  'start_time' => $slot->exam_start_at,
                  'end_time' => $slot->exam_end_at,
                  'client_id' => Auth::user()->client_id,
                  'updated_by' => Auth::user()->id,
                ]
            );

        ExaminationModel::assignStudentsToInvigilatorsByExamSlot($request->exam_slot_id);
        $is_update = ExaminationModel::where('adm_tran_examination.examination_id', $request->examination_id)
                ->update(['examination_step_complete' => 'on']);
        DB::commit();

        return response()->json([
          'status' => true,
          'success' => trans('flash.Added', ['module' => 'Exam Slot']),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'Exam Slot']),
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
          'status' => false,
          'error' => 'Failed to update exam schedule: ' . $e->getMessage()
        ], 500);
    }
  }

  // public function schedule_exam_update(Request $request)
  // {
  //   if($request->post()) {
  //     $startTime = Carbon::parse($request->start_time);
  //     $end_time_duration = 360;
  //     $endTime = $startTime->copy()->addMinutes($end_time_duration);
  //     $examinationId = $request->examination_id;
  //     $clientId = Auth::user()->client_id;


  //     $validator = Validator::make($request->all(), [
  //       'start_time' => 'required|date',
  //     ]);

  //     $validator->after(function ($validator) use ($startTime, $endTime, $examinationId, $clientId) {
  //         $assignedTeachers = DB::table('adm_tran_assign_exam_teacher')
  //             ->where('examination_id', $examinationId)
  //             ->where('client_id', $clientId)
  //             ->count();
      
  //             $availableSlots = DB::select("
  //             SELECT COUNT(*) AS total
  //             FROM adm_tran_omp_details AS od
  //             LEFT JOIN adm_tran_omp_examination AS oe
  //                 ON od.omp_details_id = oe.omp_details_id
  //                 AND DATE_ADD(
  //                     STR_TO_DATE(SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1), '%Y-%m-%dT%H:%i:%s'),
  //                     INTERVAL oe.zoom_duration MINUTE
  //                 ) BETWEEN STR_TO_DATE('" . $startTime->format('Y-m-d H:i:s') . "', '%Y-%m-%d %H:%i:%s')
  //                     AND STR_TO_DATE('" . $endTime->format('Y-m-d H:i:s') . "', '%Y-%m-%d %H:%i:%s')
  //             WHERE oe.omp_examination_id IS NULL
  //         ");

  //         $availableCount = $availableSlots[0]->total ? $availableSlots[0]->total : 0;

  //         if ($availableCount < $assignedTeachers) {
  //           $validator->errors()->add('start_time', 'Available exam slots (' . $availableCount . ') are fewer than the number of assigned teachers (' . $assignedTeachers . ').');
  //       }
  //     });

  //     // $validator = Validator::make($request->all(), [
  //     //     'start_time' => 'required|date',
  //     //     'end_at' => [
  //     //         'required',
  //     //         'date',
  //     //         'after:start_time',
  //     //         function ($attribute, $value, $fail) use ($startTime, $endTime, $examinationId, $clientId) {
  //     //             $assignedTeachers = DB::table('adm_tran_assign_exam_teacher')
  //     //                 ->where('examination_id', $examinationId)
  //     //                 ->where('client_id', $clientId)
  //     //                 ->count();

  //     //             $availableSlots = DB::select("
  //     //                 SELECT COUNT(*) AS total
  //     //                 FROM adm_tran_omp_details AS od
  //     //                 LEFT JOIN adm_tran_omp_examination AS oe
  //     //                     ON od.omp_details_id = oe.omp_details_id
  //     //                     AND DATE_ADD(
  //     //                         STR_TO_DATE(SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1), '%Y-%m-%dT%H:%i:%s'),
  //     //                         INTERVAL oe.zoom_duration MINUTE
  //     //                     ) BETWEEN STR_TO_DATE('" .$startTime. "', '%Y-%m-%d %H:%i:%s')
  //     //                         AND STR_TO_DATE('" .$endTime. "', '%Y-%m-%d %H:%i:%s')
  //     //                 WHERE oe.omp_examination_id IS NULL
  //     //             ");

  //     //             $availableCount = $availableSlots[0]->total ? $availableSlots[0]->total : 0;

  //     //             if ($availableCount < $assignedTeachers) {
  //     //                 $fail('Available exam slots (' . $availableCount . ') are fewer than the number of assigned teachers (' . $assignedTeachers . ').');
  //     //             }
  //     //         },
  //     //     ],
  //     // ], [
  //     //     'end_at.after' => 'End time should be greater than Start time',
  //     // ]);

  //     if ($validator->fails()) {
  //         return response()->json(['errors' => $validator->errors()]);
  //     }
  //     DB::beginTransaction();
  //     try {
  //   		//Update Schedule Data
        
  //       // $data = ExaminationModel::findOrFail($request->examination_id);
  //       // $data->start_time = date('Y-m-d H:i:s', strtotime($request->start_time));
  //       // $data->end_at = date('Y-m-d H:i:s', strtotime($request->end_at));
  //       // $data->save();
  //       $ins_data = array(
  //         'examination_id' => $request->examination_id,
  //         'start_time' => $startTime->format('Y-m-d H:i:s'),
  //         'end_time' => $endTime->format('Y-m-d H:i:s'),
  //         'max_instruction_page_time' => $request->max_instruction_page_time,
  //         'max_answer_sheet_upload_time' => $request->max_answer_sheet_upload_time,
  //         'client_id' => Auth::user()->client_id
  //       );
  //       $exam_start_time = gmdate('Y-m-d\TH:i:s\Z', strtotime($ins_data['start_time']));

  //       $addSchedule = ExamLessonPlanSchedule::insertGetId($ins_data);

	// 			$examinations = ExaminationModel::leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
	// 			->leftJoin('adm_tran_question as q',function($join){
	// 			$join->on('q.question_id','eq.question_id')
	// 			->where('q.question_type_id',6);
	// 			})
	// 			->where('adm_tran_examination.examination_id',$request->examination_id)
	// 			->groupBy('adm_tran_examination.examination_id');
	// 			$examinations = $examinations->selectRaw('sum(if(q.question_type_id=6,1,0)) as des_question');
	// 			$examinations = $examinations->first();
	// 			if($examinations->des_question == 0)
	// 			{
	// 				$is_update = ExaminationModel::where('adm_tran_examination.examination_id',$request->examination_id)->update(['examination_step_complete'=>'on']);
	// 			}
  //       ActivityLog::create_activity_log('update', 'Exam', $request->examination_id); 
  //       $startTime = $startTime->format('Y-m-d H:i:s');
  //       $endTime = $endTime->format('Y-m-d H:i:s');

  //       $ompExams = DB::select("
  //           SELECT
  //               od.omp_details_id
  //           FROM adm_tran_omp_details AS od
  //           LEFT JOIN adm_tran_omp_examination AS oe
  //               ON od.omp_details_id = oe.omp_details_id
  //               AND DATE_ADD(
  //                   STR_TO_DATE(
  //                       SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1),
  //                       '%Y-%m-%dT%H:%i:%s'
  //                   ),
  //                   INTERVAL oe.zoom_duration MINUTE
  //               ) BETWEEN STR_TO_DATE('" .$startTime. "', '%Y-%m-%d %H:%i:%s')
  //                   AND STR_TO_DATE('" .$endTime. "', '%Y-%m-%d %H:%i:%s')
  //           WHERE oe.omp_examination_id IS NULL
  //       ");

  //       foreach ($ompExams as $exam) {
  //         $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
  //             ->where('adm_tran_omp_details.client_id', Auth::user()->client_id)
  //             ->where('adm_tran_omp_details.is_active', 'y')
  //             ->where('adm_tran_omp_details.omp_details_id', $exam->omp_details_id)
  //             ->select(
  //                 'adm_tran_omp_details.omp_details_id',
  //                 'adm_tran_omp_details.zoom_account_id',
  //                 'adm_tran_omp_details.zoom_client_id',
  //                 'adm_tran_omp_details.zoom_client_secret',
  //                 'adm_tran_omp_details.omp_id',
  //                 'adm_tran_omp_details.zoom_user_id'
  //             )
  //             ->first(); 
      
  //           if ($ompDetails) { 
  //             $existing_meeting = OMPExaminationModel::where('examination_id', $request->examination_id)->first();
              
  //             $teachersWithoutOmpExams = DB::table('adm_tran_assign_exam_teacher as aet')
  //             ->leftJoin('adm_tran_omp_examination as oex', 'aet.assign_exam_teacher_id', '=', 'oex.assign_exam_teacher_id')
  //             ->whereNull('oex.omp_examination_id')
  //             ->where('aet.examination_id', $request->examination_id)
  //             ->where('aet.client_id', Auth::user()->client_id)
  //             ->select('aet.assign_exam_teacher_id') 
  //             ->first();
  //             // foreach ($teachersWithoutOmpExams as $teacher) {
  //               if ($existing_meeting && $ompDetails) {
  //                   $meetingDetails = [
  //                       'success' => true,
  //                       'sdkKey' => $ompDetails->sdk_key,
  //                       'sdkSecret' => $ompDetails->sdk_secret_key,
  //                       'message' => "Meeting already exists",
  //                       'meetingId' => $existing_meeting->zoom_id,
  //                       'passWord' => $existing_meeting->zoom_password ?? null,
  //                       'userId' => Auth::user()->id,
  //                       'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
  //                       'role'=> 1,
  //                   ];
  //                   session($meetingDetails);
  //                   // return response()->json($meetingDetails);
  //               }  
  //               $insert_id=0;
  //               if(OMPExaminationModel::where('examination_id',$request->examination_id)
  //                                       ->where('assign_exam_teacher_id', $teachersWithoutOmpExams->assign_exam_teacher_id)
  //                                       ->count() == 0)
  //                 {
  //                   $userSec = $ompDetails->zoom_client_id.':'.$ompDetails->zoom_client_secret;
  //                   $client_id_client_secret = base64_encode($userSec);
  //                   $this->data['meeting_details'] = array();
  //                   $curl = curl_init();
  //                   curl_setopt_array($curl, array(
  //                     CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id='.$ompDetails->zoom_account_id,
  //                     CURLOPT_RETURNTRANSFER => true,
  //                     CURLOPT_ENCODING => '',
  //                     CURLOPT_MAXREDIRS => 10,
  //                     CURLOPT_TIMEOUT => 0,
  //                     CURLOPT_FOLLOWLOCATION => true,
  //                     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  //                     CURLOPT_CUSTOMREQUEST => 'POST',
  //                     CURLOPT_HTTPHEADER => array(
  //                       'Authorization: Basic '.$client_id_client_secret,
  //                     ),
  //                   ));
  //                   $response = curl_exec($curl);
  //                   curl_close($curl);
  //                   $response=$response_temp = json_decode($response);
  //                   //dd($response);
  //                   $exam_start_time = gmdate('Y-m-d\TH:i:s\Z', strtotime($request->start_time)); 
  //                   $exam_duration = ceil((strtotime($request->end_at) - strtotime($request->start_time)) / 60); 
  //                   curl_setopt_array($curl, array(
  //                     CURLOPT_URL => 'https://api.zoom.us/v2/users/me/meetings',
  //                     CURLOPT_RETURNTRANSFER => true,
  //                     CURLOPT_ENCODING => '',
  //                     CURLOPT_MAXREDIRS => 10,
  //                     CURLOPT_TIMEOUT => 0,
  //                     CURLOPT_FOLLOWLOCATION => true,
  //                     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  //                     CURLOPT_CUSTOMREQUEST => 'POST',
  //                     CURLOPT_POSTFIELDS =>'{
  //                       "topic": "'.$examinations->name.'",
  //                       "type": 2,
  //                       "start_time": "'.$exam_start_time.'",
  //                       "duration": "70",
  //                       "timezone" : "Asia/Calcutta",
  //                       "settings": {
  //                         "host_video": true,
  //                         "participant_video": true,
  //                         "cn_meeting": false,
  //                         "in_meeting": false,
  //                         "join_before_host": false,
  //                         "jbh_time": 0,
  //                         "mute_upon_entry": false,
  //                         "watermark": false,
  //                         "use_pmi": false,
  //                         "approval_type": 2,
  //                         "audio": "both",
  //                         "auto_recording": "none",
  //                         "enforce_login": false,
  //                         "enforce_login_domains": "",
  //                         "alternative_hosts": "",
  //                         "close_registration": false,
  //                         "show_share_button": false,
  //                         "allow_multiple_devices": false,
  //                         "registrants_confirmation_email": false,
  //                         "waiting_room": false,
  //                         "request_permission_to_unmute_participants": false,
  //                         "registrants_email_notification": false,
  //                         "meeting_authentication": false,
  //                         "encryption_type": "enhanced_encryption",
  //                         "approved_or_denied_countries_or_regions": {
  //                           "enable": false
  //                         },
  //                         "breakout_room": {
  //                           "enable": false
  //                         },
  //                         "internal_meeting": false,
  //                         "continuous_meeting_chat": {
  //                           "enable": false,
  //                           "auto_add_invited_external_users": false
  //                         },
  //                         "participant_focused_meeting": false,
  //                         "push_change_to_calendar": false,
  //                         "resources": [],
  //                         "auto_start_meeting_summary": false,
  //                         "auto_start_ai_companion_questions": false
  //                       }
  //                     }',
  //                     CURLOPT_HTTPHEADER => array(
  //                       'Content-Type: application/json',
  //                       'Authorization: Bearer '.$response->access_token,
  //                     ),
  //                   ));
  //                 $response = curl_exec($curl);
        
  //                 curl_close($curl);
        
  //                 $response = json_decode($response);
        
  //                 $omp_examination = [
  //                   'omp_details_id' => $ompDetails->omp_details_id,
  //                   'examination_id' => $request->examination_id,
  //                   'assign_exam_teacher_id' => $teachersWithoutOmpExams->assign_exam_teacher_id,
  //                   'access_token' => $response_temp->access_token,
  //                   'token_type' => $response_temp->token_type,
  //                   'expires_in' => $response_temp->expires_in,
  //                   'zoom_uuid' => $response->uuid ?? null,
  //                   'zoom_id' => (string)$response->id, 
  //                   'zoom_host_id' => $response->host_id ?? null,
  //                   'zoom_host_email' => $response->host_email ?? null,
  //                   'zoom_topic' => $response->topic ?? null,
  //                   'zoom_type' => $response->type ?? null,
  //                   'zoom_status' => $response->status ?? null,
  //                   'zoom_start_time' => isset($response->start_time) ? strtotime($response->start_time) : strtotime($request->start_time), 
  //                   'zoom_duration' => $response->duration,
  //                   'zoom_timezone' => $response->timezone ?? 'Asia/Calcutta',
  //                   'zoom_created_at' => $response->created_at ?? null,
  //                   'zoom_start_url' => $response->start_url ?? null,
  //                   'zoom_join_url' => $response->join_url ?? '', 
  //                   'zoom_password' => $response->password ?? null,
  //                   'zoom_h323_password' => $response->h323_password ?? null,
  //                   'zoom_pstn_password' => $response->pstn_password ?? null,
  //                   'zoom_encrypted_password' => $response->encrypted_password ?? null,
  //                   'encode_client_idsecret' => $client_id_client_secret,
  //                   'created_by' => Auth::user()->id, 
  //                   'is_active' => 'y' 
  //                 ];

        
  //                   $insert_id = OMPExaminationModel::insertGetId($omp_examination);
                  
        
  //                 if ($insert_id) {
  //                   ActivityLog::create_activity_log('create', 'OMP Examination Model', $insert_id);
  //                   DB::commit();
        
  //                   $meetingDetails =[
  //                       'success' => true,
  //                       'sdkKey' => $ompDetails->sdk_key,
  //                       'sdkSecret' => $ompDetails->sdk_secret_key,
  //                       'meetingId' => $response->id,
  //                       'passWord' => $response->password ?? null,
  //                       'userId' => Auth::user()->id,
  //                       'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
  //                       'role'=> 1,
  //                     ];
  //                     session($meetingDetails);
  //                     // return response()->json($meetingDetails);
  //                 }
  //                 else {
  //                   DB::rollback();
  //                   return response()->json(['success' => false, 'message' => "Failed to save meeting details"]);
  //                 }
  //               }
  //               else
  //               {
  //                 return response()->json(['success' => false, 'message' => "Some problem, try again."]);      
  //               }
  //             //}
  //           } 
  //       } 

	// 			DB::commit();
  //       return \Response::json(['status' => 'true', 'success'=> trans('flash.Scheduled',['module'=>__('adminstaticword.Exam')]), 'success_details'=> trans('flash.ScheduledSuccessfully',['title'=>__('adminstaticword.Exam'),'date'=>date('d/m/Y', strtotime($request->start_time))])]);
  //     }
  //     catch(\Throwable  $e){
  //       dd($e);
  //       DB::rollback(); 
  //         return redirect()
  //         ->back();
  //       Session::flash('error',trans('flash.AddErorr'));
  //       return false;
  //     }
  //   }
  //   else
  //   {
  //   	  return redirect()
  //         ->back();
  //   }
  // }

  public function schedule_exam_update(Request $request)
  {
      if($request->post()) {
          $startTime = Carbon::parse($request->start_time);
            //'max_instruction_page_time' => $request->max_instruction_page_time,
             //      'max_answer_sheet_upload_time' => $request->max_answer_sheet_upload_time,

            $exam_info = ExaminationModel::from('adm_tran_examination as e')

            ->where('e.examination_id',$request->examination_id)
            ->first();

          $client_max_time = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->select('examination_max_time')->first();
          $max_time = $client_max_time->examination_max_time;

          $end_time_duration = $exam_info->duration+$request->max_instruction_page_time+$request->max_answer_sheet_upload_time+$max_time;

          $endTime = $request->end_time ? Carbon::parse($request->end_time) : $startTime->copy()->addMinutes($end_time_duration);

          // dd($endTime);
          $examinationId = $request->examination_id;
          $clientId = Auth::user()->client_id;

          $validator = Validator::make($request->all(), [
              'start_time' => 'required|date',
          ]);
/*
          $validator->after(function ($validator) use ($startTime, $endTime, $examinationId, $clientId) {
              $assignedTeachers = DB::table('adm_tran_assign_exam_teacher')
                  ->where('examination_id', $examinationId)
                  ->where('client_id', $clientId)
                  ->count();
          
              $availableSlots = DB::select("
                  SELECT COUNT(*) AS total
                  FROM adm_tran_omp_details AS od
                  LEFT JOIN adm_tran_omp_examination AS oe
                      ON od.omp_details_id = oe.omp_details_id
                      AND DATE_ADD(
                          STR_TO_DATE(SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1), '%Y-%m-%dT%H:%i:%s'),
                          INTERVAL oe.zoom_duration MINUTE
                      ) BETWEEN STR_TO_DATE('" . $startTime->format('Y-m-d H:i:s') . "', '%Y-%m-%d %H:%i:%s')
                          AND STR_TO_DATE('" . $endTime->format('Y-m-d H:i:s') . "', '%Y-%m-%d %H:%i:%s')
                  WHERE oe.omp_examination_id IS NULL
              ");

              $availableCount = $availableSlots[0]->total ? $availableSlots[0]->total : 0;

              if ($availableCount < $assignedTeachers) {
                  $validator->errors()->add('start_time', 'Available exam slots (' . $availableCount . ') are fewer than the number of assigned teachers (' . $assignedTeachers . ').');
              }
          });
*/
          if ($validator->fails()) {
              return response()->json(['errors' => $validator->errors()]);
          }

          DB::beginTransaction();
          try {
              $ins_data = array(
                  'examination_id' => $request->examination_id,
                  'start_time' => $startTime->format('Y-m-d H:i:s'),
                  'end_time' => $endTime->format('Y-m-d H:i:s'),
                  'max_instruction_page_time' => $request->max_instruction_page_time,
                  'max_answer_sheet_upload_time' => $request->max_answer_sheet_upload_time,
                  'client_id' => Auth::user()->client_id
              );
              $exam_start_time = gmdate('Y-m-d\TH:i:s\Z', strtotime($ins_data['start_time']));

              $addSchedule = ExamLessonPlanSchedule::insertGetId($ins_data);

              $examinations = ExaminationModel::leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
                  ->leftJoin('adm_tran_question as q',function($join){
                      $join->on('q.question_id','eq.question_id')
                          ->where('q.question_type_id',6);
                  })
                  ->where('adm_tran_examination.examination_id',$request->examination_id)
                  ->groupBy('adm_tran_examination.examination_id');
              $examinations = $examinations->selectRaw('sum(if(q.question_type_id=6,1,0)) as des_question, adm_tran_examination.name');
              $examinations = $examinations->first();

              // dd($examinations);

              if($examinations->des_question == 0) {
                  $is_update = ExaminationModel::where('adm_tran_examination.examination_id',$request->examination_id)
                      ->update(['examination_step_complete'=>'on']);
              }

              ActivityLog::create_activity_log('update', 'Exam', $request->examination_id); 
              $startTime = $startTime->format('Y-m-d H:i:s');
              $endTime = $endTime->format('Y-m-d H:i:s');

              $ompExams = DB::select("
                  SELECT od.omp_details_id
                  FROM adm_tran_omp_details AS od
                  LEFT JOIN adm_tran_omp_examination AS oe
                      ON od.omp_details_id = oe.omp_details_id
                      AND DATE_ADD(
                          STR_TO_DATE(
                              SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1),
                              '%Y-%m-%dT%H:%i:%s'
                          ),
                          INTERVAL oe.zoom_duration MINUTE
                      ) BETWEEN STR_TO_DATE('" .$startTime. "', '%Y-%m-%d %H:%i:%s')
                          AND STR_TO_DATE('" .$endTime. "', '%Y-%m-%d %H:%i:%s')
                  WHERE oe.omp_examination_id IS NULL
              ");

              $teachersWithoutOmpExams = AssignExamTeacherModel::from('adm_tran_assign_exam_teacher as aet')
                  ->leftJoin('adm_tran_omp_examination as oex', 'aet.assign_exam_teacher_id', '=', 'oex.assign_exam_teacher_id')
                  ->whereNull('oex.omp_examination_id')
                  ->where('aet.examination_id', $request->examination_id)
                  ->where('aet.client_id', Auth::user()->client_id)
                  ->select('aet.assign_exam_teacher_id')
                  ->get(); 

              if ($teachersWithoutOmpExams->isEmpty()) {
                  \Log::warning('No teachers found without OMP examinations for exam ID: ' . $request->examination_id);
                  DB::commit();
                  return response()->json([
                      'status' => 'true', 
                      'success' => 'Exam scheduled successfully, but no new meetings created as all teachers already have OMP examinations.',
                  ]);
              }

              $teacherIndex = 0; 

              foreach ($ompExams as $exam) {
                  if ($teacherIndex >= $teachersWithoutOmpExams->count()) {
                      \Log::info('All available teachers have been assigned. Remaining OMP details will be skipped.');
                      break;
                  }

                  $currentTeacher = $teachersWithoutOmpExams[$teacherIndex];

                  $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
                      ->where('adm_tran_omp_details.client_id', Auth::user()->client_id)
                      ->where('adm_tran_omp_details.is_active', 'y')
                      ->where('adm_tran_omp_details.omp_details_id', $exam->omp_details_id)
                      ->select(
                          'adm_tran_omp_details.omp_details_id',
                          'adm_tran_omp_details.zoom_account_id',
                          'adm_tran_omp_details.zoom_client_id',
                          'adm_tran_omp_details.zoom_client_secret',
                          'adm_tran_omp_details.omp_id',
                          'adm_tran_omp_details.zoom_user_id',
                          'adm_tran_omp_details.sdk_key',
                          'adm_tran_omp_details.sdk_secret_key'
                      )
                      ->first(); 
          
                  if ($ompDetails) { 
                      $existing_meeting = OMPExaminationModel::where('examination_id', $request->examination_id)
                          ->where('assign_exam_teacher_id', $currentTeacher->assign_exam_teacher_id)
                          ->first();

                      if ($existing_meeting && $ompDetails) {
                          $meetingDetails = [
                              'success' => true,
                              'sdkKey' => $ompDetails->sdk_key,
                              'sdkSecret' => $ompDetails->sdk_secret_key,
                              'message' => "Meeting already exists",
                              'meetingId' => $existing_meeting->zoom_id,
                              'passWord' => $existing_meeting->zoom_password ?? null,
                              'userId' => Auth::user()->id,
                              'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                              'role'=> 1,
                          ];
                          session($meetingDetails);
                          $teacherIndex++; 
                          continue;
                      }  

                      $insert_id = 0;
                      if(OMPExaminationModel::where('examination_id',$request->examination_id)
                          ->where('assign_exam_teacher_id', $currentTeacher->assign_exam_teacher_id)
                          ->count() == 0) {
                          
                          $userSec = $ompDetails->zoom_client_id.':'.$ompDetails->zoom_client_secret;
                          $client_id_client_secret = base64_encode($userSec);
                          
                          $curl = curl_init();
                          curl_setopt_array($curl, array(
                              CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id='.$ompDetails->zoom_account_id,
                              CURLOPT_RETURNTRANSFER => true,
                              CURLOPT_ENCODING => '',
                              CURLOPT_MAXREDIRS => 10,
                              CURLOPT_TIMEOUT => 0,
                              CURLOPT_FOLLOWLOCATION => true,
                              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                              CURLOPT_CUSTOMREQUEST => 'POST',
                              CURLOPT_HTTPHEADER => array(
                                  'Authorization: Basic '.$client_id_client_secret,
                              ),
                          ));
                          
                          $token_response = curl_exec($curl);
                          $token_http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                          curl_close($curl);
                          
                          if ($token_http_code !== 200) {
                              DB::rollback();
                              return response()->json([
                                  'success' => false, 
                                  'message' => "Failed to get Zoom access token. HTTP Code: " . $token_http_code,
                                  'debug' => $token_response
                              ]);
                          }
                          
                          $response_temp = json_decode($token_response);
                          
                          if (!$response_temp || !isset($response_temp->access_token)) {
                              DB::rollback();
                              return response()->json([
                                  'success' => false, 
                                  'message' => "Invalid token response from Zoom API",
                                  'debug' => $token_response
                              ]);
                          }
                          
                          $exam_start_time = gmdate('Y-m-d\TH:i:s\Z', strtotime($request->start_time)); 
                          $exam_duration = ceil((strtotime($request->end_at ?? $endTime) - strtotime($request->start_time)) / 60); 
                          
                          $curl = curl_init();
                          curl_setopt_array($curl, array(
                              CURLOPT_URL => 'https://api.zoom.us/v2/users/me/meetings',
                              CURLOPT_RETURNTRANSFER => true,
                              CURLOPT_ENCODING => '',
                              CURLOPT_MAXREDIRS => 10,
                              CURLOPT_TIMEOUT => 0,
                              CURLOPT_FOLLOWLOCATION => true,
                              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                              CURLOPT_CUSTOMREQUEST => 'POST',
                              CURLOPT_POSTFIELDS =>'{
                                  "topic": "'.($examinations->name ?? 'Exam').'",
                                  "type": 2,
                                  "start_time": "'.$exam_start_time.'",
                                  "duration": "'.$end_time_duration.'",
                                  "timezone" : "Asia/Calcutta",
                                  "settings": {
                                      "host_video": true,
                                      "participant_video": true,
                                      "cn_meeting": false,
                                      "in_meeting": false,
                                      "join_before_host": true,
                                      "jbh_time": 0,
                                      "mute_upon_entry": false,
                                      "watermark": false,
                                      "use_pmi": false,
                                      "approval_type": 2,
                                      "audio": "both",
                                      "auto_recording": "none",
                                      "enforce_login": false,
                                      "enforce_login_domains": "",
                                      "alternative_hosts": "",
                                      "close_registration": false,
                                      "show_share_button": false,
                                      "allow_multiple_devices": false,
                                      "registrants_confirmation_email": false,
                                      "waiting_room": false,
                                      "request_permission_to_unmute_participants": true,
                                      "registrants_email_notification": false,
                                      "meeting_authentication": false,
                                      "encryption_type": "enhanced_encryption",
                                      "approved_or_denied_countries_or_regions": {
                                          "enable": false
                                      },
                                      "breakout_room": {
                                          "enable": false
                                      },
                                      "internal_meeting": false,
                                      "continuous_meeting_chat": {
                                          "enable": false,
                                          "auto_add_invited_external_users": false
                                      },
                                      "participant_focused_meeting": false,
                                      "push_change_to_calendar": false,
                                      "resources": [],
                                      "auto_start_meeting_summary": false,
                                      "auto_start_ai_companion_questions": false
                                  }
                              }',
                              CURLOPT_HTTPHEADER => array(
                                  'Content-Type: application/json',
                                  'Authorization: Bearer '.$response_temp->access_token,
                              ),
                          ));
                          
                          $meeting_response = curl_exec($curl);
                          $meeting_http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                          curl_close($curl);
                          
                          if ($meeting_http_code !== 201) {
                              DB::rollback();
                              return response()->json([
                                  'success' => false, 
                                  'message' => "Failed to create Zoom meeting. HTTP Code: " . $meeting_http_code,
                                  'debug' => $meeting_response
                              ]);
                          }
                          
                          $response = json_decode($meeting_response);
                          
                          if (!$response || !isset($response->id)) {
                              DB::rollback();
                              return response()->json([
                                  'success' => false, 
                                  'message' => "Invalid meeting response from Zoom API - missing meeting ID",
                                  'debug' => $meeting_response
                              ]);
                          }
                          
                          $omp_examination = [
                              'omp_details_id' => $ompDetails->omp_details_id,
                              'examination_id' => $request->examination_id,
                              'assign_exam_teacher_id' => $currentTeacher->assign_exam_teacher_id,
                              'access_token' => $response_temp->access_token,
                              'token_type' => $response_temp->token_type ?? 'Bearer',
                              'expires_in' => $response_temp->expires_in ?? 3600,
                              'zoom_uuid' => $response->uuid ?? null,
                              'zoom_id' => (string)$response->id, 
                              'zoom_host_id' => $response->host_id ?? null,
                              'zoom_host_email' => $response->host_email ?? null,
                              'zoom_topic' => $response->topic ?? null,
                              'zoom_type' => $response->type ?? null,
                              'zoom_status' => $response->status ?? null,
                              'zoom_start_time' => isset($response->start_time) ? strtotime($response->start_time) : strtotime($request->start_time), 
                              'zoom_duration' => $response->duration ?? 70,
                              'zoom_timezone' => $response->timezone ?? 'Asia/Calcutta',
                              'zoom_created_at' => $response->created_at ?? null,
                              'zoom_start_url' => $response->start_url ?? null,
                              'zoom_join_url' => $response->join_url ?? '', 
                              'zoom_password' => $response->password ?? null,
                              'zoom_h323_password' => $response->h323_password ?? null,
                              'zoom_pstn_password' => $response->pstn_password ?? null,
                              'zoom_encrypted_password' => $response->encrypted_password ?? null,
                              'encode_client_idsecret' => $client_id_client_secret,
                              'created_by' => Auth::user()->id, 
                              'is_active' => 'y' 
                          ];

                          $insert_id = OMPExaminationModel::insertGetId($omp_examination);
                          
                          if ($insert_id) {
                              ActivityLog::create_activity_log('create', 'OMP Examination Model', $insert_id);
                              
                              $meetingDetails = [
                                  'success' => true,
                                  'sdkKey' => $ompDetails->sdk_key,
                                  'sdkSecret' => $ompDetails->sdk_secret_key,
                                  'meetingId' => $response->id,
                                  'passWord' => $response->password ?? null,
                                  'userId' => Auth::user()->id,
                                  'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                                  'role'=> 1,
                              ];
                              session($meetingDetails);
                          } else {
                              DB::rollback();
                              return response()->json(['success' => false, 'message' => "Failed to save meeting details"]);
                          }
                      } else {
                          \Log::info('OMP Examination already exists for teacher ID: ' . $currentTeacher->assign_exam_teacher_id);
                      }
                      
                      $teacherIndex++;
                  } 
              } 

              DB::commit();
              return \Response::json([
                  'status' => 'true', 
                  'success'=> trans('flash.Scheduled',['module'=>__('adminstaticword.Exam')]), 
                  'success_details'=> trans('flash.ScheduledSuccessfully',[
                      'title'=>__('adminstaticword.Exam'),
                      'date'=>date('d/m/Y', strtotime($request->start_time))
                  ])
              ]);
              
          } catch(\Throwable $e) {
              DB::rollback(); 
              \Log::error('Exam scheduling error: ' . $e->getMessage(), [
                  'file' => $e->getFile(),
                  'line' => $e->getLine(),
                  'trace' => $e->getTraceAsString()
              ]);
              return response()->json([
                  'success' => false, 
                  'message' => 'An error occurred while scheduling the exam. Please try again.',
                  'debug' => config('app.debug') ? $e->getMessage() : null
              ]);
          }
      } else {
          return redirect()->back();
      }
  }

  public function publish_exam(Request $request)
  {
    $this->data['id'] = $request->id;
    $returnHTML = view(view_admin.'.exam_setup.publish_exam', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
    return response()->json(array('success' => true, 'html'=>$returnHTML, 'action' => route('exam_setup.publishExam')));
  }

  public function publishExamAjax(Request $request)
  {

    if($request->ajax()) {
      //dd($request);
      $validator = Validator::make($request->all(), [
        'publish_time' => 'required',
       
      ]);
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {

        /*process Exam result*/
        //ExaminationResultDetailsModel::prepare_exam_result($request->examination_id);
        //Set exam data
        // $scheduleData = [
        //   'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          
          
        // ];
        //Update Schedule Data
        $data = ExaminationModel::findOrFail($request->examination_id);
        $data->publish_time = $request->publish_time ? date('Y-m-d H:i:s', strtotime($request->publish_time)) : null;
        $data->save();
        ActivityLog::create_activity_log('update', 'Exam', $request->examination_id);         
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Published',['module'=>__('adminstaticword.Exams')]), 'success_details'=> trans('flash.PublishedSuccessfully',['title'=>$data->name, 'date'=> date('d-M-y',strtotime($request->publish_time))])]);
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return false;
      }
    }
  }

  /* Assign Student to Exam */
  public function assignStudentExam(Request $request,$examination_id)
  {

    //$this->data['batch']=SectionModel::where('is_active','y')->get();
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);

    //$course = Course::get();

    $this->data['course_list'] = ExaminationModel::getExamCourse($examination_id);

    $examSchedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
                  ->first();
    // dd($examSchedule);  

    $this->data['is_exam_ended'] = ''; // Default state

    if ($examSchedule) {
        $currentDateTime = now();
        
        if ($examSchedule->end_time) {
            $examEndDateTime = Carbon::parse($examSchedule->end_time);
            
            // If current time is greater than end time, exam is completed
            if ($currentDateTime->gt($examEndDateTime)) {
                $this->data['is_exam_ended'] = 'completed';
            }
        }
    }   
    
    // dd($this->data['is_exam_ended']);

    //dd($this->data['course_list']);


    if($request->isMethod('post')) {

      if($request->input('is_submit') == 'delete')
      {
        $validator = Validator::make($request->all(), [
    
        'assign_exam_student_id'=>'required'
      ]);
      }
      else
      {
        $validator = Validator::make($request->all(), [
        //'batch' => 'required',
        'student_id' => 'required',
        
      ]);

      }

      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
      
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
        }
      }

      
     
      try {


        $saveData = array();
        $insertId = 0;
        $is_delete = 0;
        $is_insert = 0;

        //$batch_array = $request->input('batch');
        $student_array = $request->input('student_id');
        $assign_exam_student_id_array = $request->input('assign_exam_student_id');
        DB::beginTransaction();
        $saveData = array();


        if($request->input('is_submit') == 'delete')
        {

            foreach ($assign_exam_student_id_array as $key => $value) {

            $deleteData = [
            'examination_id'=>$examination_id,
            
            'assign_exam_student_id'=>$value,
            
            ];
            $is_delete = AssignExamStudentModel::where($deleteData)->delete();

            ExamSlotInvigilatorStudentModel::where('assign_exam_student_id', $value)->delete();

            ActivityLog::create_activity_log('delete', 'Assign Exam Student', $value);         
            
          }

             

        }
        else
        {

          $exam = ExaminationModel::select('exam_configuration_id')->where('examination_id', $examination_id)->first();

          $is_photo_verification_required = 'n';
          $is_live_streaming_required = 'n';

          if ($exam && $exam->exam_configuration_id) {
              $examConfig = ExaminationConfigurationModel::select('is_photo_verification_required', 'is_live_streaming_required')
                              ->where('examination_configuration_id', $exam->exam_configuration_id)
                              ->first();

              if ($examConfig) {
                  $is_photo_verification_required = $examConfig->is_photo_verification_required;
                  $is_live_streaming_required = $examConfig->is_live_streaming_required;
              }
          }

          foreach ($student_array as $key => $value) {

            $saveData[] = [
            'examination_id'=>$examination_id,
            //'batch_id'=>$batch_array[$key],
            'student_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id,
            'is_photo_verification_required' => $is_photo_verification_required,
            'is_live_streaming_required' => $is_live_streaming_required,
            ];
          }    

     

          if(!empty($saveData))
          {
            $insertId = AssignExamStudentModel::insert($saveData);
            ActivityLog::create_activity_log('create', 'Assign Exam Student', '-100');         
          }
        }

        



        if($insertId||$is_delete)
        {
          if ($request->filled('exam_slot_id')) {
            ExaminationModel::assignStudentsToInvigilatorsByExamSlot($request->exam_slot_id);
          }

          if(!$is_delete) {  
            DB::statement("CALL exam_paper_alocation_exam_id(?)", [$examination_id]);
          }
          

         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {
            if($is_delete==1)
            {
              //dd('deleted');
              //Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Assigned')]));
             // Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$this->data['per_info']->name]));
              Session::flash('success',trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.ShowFilesstudent') .' from '. __('adminstaticword.Assign_student')]));
              // return redirect(Route('exam_setup'));
              return redirect(Route('exam_setup.assignStudentExam', $examination_id));
              //return redirect(Route('exam_setup.assignQuestionSelection',$per_info->examination_id));
            }
            else
            {
              //dd('not deleted');
              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.ShowFilesstudent')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.ShowFilesstudent').' in '.$this->data['per_info']->name]));
              //return redirect(Route('exam_setup.assignStudentExam',$examination_id));
              return redirect(Route('exam_setup'));
            }
            
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup.assignStudentExam',$examination_id));
        }

      }
      catch(\Throwable  $e){ 

        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup.assignStudentExam',$examination_id));
      }
    }

    $this->data['is_new'] = AssignExamStudentModel::where('examination_id',$examination_id)->count() ? 'assing' : 'new';


      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;



   
    $this->data['dt_ajax_url'] = route('exam_setup.getSssignStudentExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id);

    
    $this->data['section_list'] = SectionModel::getClientSection();

    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

    $this->data['programs'] = ProgramModel::getClientProgram();
   
    return view(view_admin.'.exam_setup.assign_student_exam',$this->data);
  }

  public function assignNotListedStudent(Request $request, $examination_id)
  {
      if ($request->isMethod('post')) {
          try {
            // dd(123);
              $request->validate([
                  'student_id' => 'required|array|min:1',
                  'student_id.*' => 'required|integer|exists:users,id'
              ]);

              $student_ids = $request->input('student_id');
              $client_id = Auth::user()->client_id;
              $created_by = Auth::user()->id;
              $assigned_students = [];
              $already_assigned = [];
              $errors = [];

              $examination = ExaminationModel::where('examination_id', $examination_id)
                  ->where('client_id', $client_id)
                  ->first();
              $exam_config = ExaminationConfigurationModel::where('examination_configuration_id', $examination->exam_configuration_id)
                  ->where('client_id', $client_id)
                  ->first();

              $is_photo_verification_required = $exam_config->is_photo_verification_required;

              foreach ($student_ids as $student_id) {
                  $existing_assignment = AssignExamStudentModel::where('examination_id', $examination_id)
                      ->where('student_id', $student_id)
                      ->where('client_id', $client_id)
                      ->first();

                  if ($existing_assignment) {
                      $student = User::where('id', $student_id)->first();
                      $already_assigned[] = $student->full_name ?? 'Learner ID: ' . $student_id;
                      continue;
                  }

                  $assign_exam_student = AssignExamStudentModel::create([
                     'examination_id' => $examination_id,
                     'student_id' => $student_id,
                     'client_id' => $client_id,
                     'created_by' => $created_by,
                     'created_at' => now(),
                     'attendence_status' => 'i',
                     'attendence_status_in_centre' => 'i',
                     'is_result_publish' => 'n',
                     'is_live_streaming_required' => 'y',
                     'is_photo_verification_required' => $is_photo_verification_required,
                     'is_paused' => 'n',
                     'is_sent_mail' => 'n',
                     'is_excalate' => 'n',
                     'is_answer_sheet_upload' => 'n',
                     'is_process_image_to_pdf' => 'n',
                     'is_apply_for_reupload_answersheet' => 'n',
                    'is_upload_one_pdf' => 'n'
                ]);

                 $assign_exam_student_id = $assign_exam_student->assign_exam_student_id;


                  $assigned_teachers = AssignExamTeacherModel::where('examination_id', $examination_id)
                      ->where('client_id', $client_id)
                      ->get();

                  if ($assigned_teachers->count() == 1) {
                      $teacher = $assigned_teachers->first();

                     AssignExamTeacherStudent::create([
                       'examination_id' => $examination_id,
                       'assign_exam_teacher__id' => $teacher->assign_exam_teacher_id, 
                       'assign_exam_student_id' => $assign_exam_student_id,
                       'paper_checking_status' => 'n',
                       'client_id' => $client_id,
                       'created_by' => $created_by,
                       'created_at' => now(),
                    ]);
                  }

                  


                  // END OF NEW INVIGILATOR ASSIGNMENT LOGIC

                  $assigned_students[] = $student_id;
              }
              ExaminationModel::assignStudentsToInvigilatorsByExamSlot($examination->exam_slot_id);

              if (!empty($assigned_students)) {
                  return \Response::json(['status' => 'true', 'redirect' => true, 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Students')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Students'])]);
              } else {
                  return response()->json([
                      'error' => !empty($already_assigned) ? 
                          'All selected students are already assigned to this exam.' : 
                          'No students were assigned.'
                  ]);
              }

          } catch (\Exception $e) {
              return response()->json([
                  'error' => 'Something went wrong: ' . $e->getMessage()
              ]);
          }
      }
      
      else {
          $examination_info = ExaminationModel::getInfo($examination_id);
        
          $students = User::from('users as u')
              ->select(
                  'u.id',
                  'u.full_name',
                  'u.identification_number',
                  'u.email'
              )
              ->leftJoin('adm_tran_assign_exam_student as aes', function($join) use ($examination_id) {
                  $join->on('u.id', '=', 'aes.student_id')
                      ->where('aes.examination_id', '=', $examination_id);
              })
              ->where('u.client_id', Auth::user()->client_id)
              ->where('u.user_type', 's')
              ->whereNull('aes.assign_exam_student_id')
              ->get();
          
          // Format students for dropdown
          $student_options = [];
          foreach ($students as $student) {
              $student_options[] = [
                  'value' => $student->id,
                  'text' => ($student->identification_number ?? 'N/A') . '/' . $student->full_name . '/' . $student->email
              ];
          }
          
          $formHtml = view(view_admin.'.exam_setup.assign_not_listed_student', [
              'examination_id' => $examination_id,
              'examination_info' => $examination_info,
              'students' => $student_options
          ])->render();
          
          return \Response::json([
              'html' => $formHtml, 
              'action' => route('exam_setup.assign_not_list_students', $examination_id)
          ]);
      }
  }

  // public function assignNotListedStudent(Request $request, $examination_id)
  // {
  //     if ($request->isMethod('post')) {
  //         try {
  //             $request->validate([
  //                 'student_id' => 'required|array|min:1',
  //                 'student_id.*' => 'required|integer|exists:users,id'
  //             ]);

  //             $student_ids = $request->input('student_id');
  //             $client_id = Auth::user()->client_id;
  //             $created_by = Auth::user()->id;
  //             $assigned_students = [];
  //             $already_assigned = [];
  //             $errors = [];

  //             foreach ($student_ids as $student_id) {
  //                 $existing_assignment = DB::table('adm_tran_assign_exam_student')
  //                     ->where('examination_id', $examination_id)
  //                     ->where('student_id', $student_id)
  //                     ->where('client_id', $client_id)
  //                     ->first();

  //                 if ($existing_assignment) {
  //                     $student = DB::table('users')->where('id', $student_id)->first();
  //                     $already_assigned[] = $student->full_name ?? 'Student ID: ' . $student_id;
  //                     continue;
  //                 }

  //                 $assign_exam_student_id = DB::table('adm_tran_assign_exam_student')->insertGetId([
  //                     'examination_id' => $examination_id,
  //                     'student_id' => $student_id,
  //                     'client_id' => $client_id,
  //                     'created_by' => $created_by,
  //                     'created_at' => now(),
  //                     'attendence_status' => 'i', 
  //                     'attendence_status_in_centre' => 'i', 
  //                     'is_result_publish' => 'n',
  //                     'is_live_streaming_required' => 'y', 
  //                     'is_photo_verification_required' => 'y', 
  //                     'is_paused' => 'n', 
  //                     'is_sent_mail' => 'n', 
  //                     'is_excalate' => 'n', 
  //                     'is_answer_sheet_upload' => 'n',
  //                     'is_process_image_to_pdf' => 'n', 
  //                     'is_apply_for_reupload_answersheet' => 'n', 
  //                     'is_upload_one_pdf' => 'n' 
  //                 ]);

  //                 $assigned_teachers = DB::table('adm_tran_assign_exam_teacher')
  //                     ->where('examination_id', $examination_id)
  //                     ->where('client_id', $client_id)
  //                     ->get();

  //                 if ($assigned_teachers->count() == 1) {
  //                     $teacher = $assigned_teachers->first();
                      
  //                     DB::table('adm_tran_assign_exam_teacher_student')->insert([
  //                         'examination_id' => $examination_id,
  //                         'assign_exam_teacher__id' => $teacher->assign_exam_teacher_id,
  //                         'assign_exam_student_id' => $assign_exam_student_id,
  //                         'paper_checking_status' => 'n', // default value
  //                         'client_id' => $client_id,
  //                         'created_by' => $created_by,
  //                         'created_at' => now()
  //                     ]);
  //                 }

  //                 $assigned_students[] = $student_id;
  //             }

  //             if (!empty($assigned_students)) {
  //                 return \Response::json(['status' => 'true', 'redirect' => true, 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Students')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Students'])]);
  //             } else {
  //                 return response()->json([
  //                     'error' => !empty($already_assigned) ? 
  //                         'All selected students are already assigned to this exam.' : 
  //                         'No students were assigned.'
  //                 ]);
  //             }

  //         } catch (\Exception $e) {
  //             return response()->json([
  //                 'error' => 'Something went wrong: ' . $e->getMessage()
  //             ]);
  //         }
  //     }
      
  //     else {
  //         $examination_info = ExaminationModel::getInfo($examination_id);
        
  //         $students = DB::table('users as u')
  //             ->select(
  //                 'u.id',
  //                 'u.full_name',
  //                 'u.identification_number',
  //                 'u.email'
  //             )
  //             ->leftJoin('adm_tran_assign_exam_student as aes', function($join) use ($examination_id) {
  //                 $join->on('u.id', '=', 'aes.student_id')
  //                     ->where('aes.examination_id', '=', $examination_id);
  //             })
  //             ->where('u.client_id', Auth::user()->client_id)
  //             ->where('u.user_type', 's')
  //             ->whereNull('aes.assign_exam_student_id')
  //             ->get();
          
  //         // Format students for dropdown
  //         $student_options = [];
  //         foreach ($students as $student) {
  //             $student_options[] = [
  //                 'value' => $student->id,
  //                 'text' => ($student->identification_number ?? 'N/A') . '/' . $student->full_name . '/' . $student->email
  //             ];
  //         }
          
  //         $formHtml = view(view_admin.'.exam_setup.assign_not_listed_student', [
  //             'examination_id' => $examination_id,
  //             'examination_info' => $examination_info,
  //             'students' => $student_options
  //         ])->render();
          
  //         return \Response::json([
  //             'html' => $formHtml, 
  //             'action' => route('exam_setup.assign_not_list_students', $examination_id)
  //         ]);
  //     }
  // }






  // public function getSssignStudentExamAjax(Request $request,$examination_id)
  // {
  //   if($request->ajax()) {


  //     $questions = new ExaminationModel;

  //     $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');
  //     $questions = $questions->Join('users as u','u.id','aes.student_id');

  //     if(Auth::user()->client_id=='29')
  //     {

  //       $questions = $questions->leftJoin('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','adm_tran_examination.exam_configuration_id');
  //       $questions = $questions->leftJoin('courses as c',function($join){
  //           $join->on('c.id','ecd.course_id')
  //           ->orWhereNull('ecd.course_id');
  //       });
  //       $questions = $questions->leftjoin('adm_tran_course_student as cst','cst.course_id','c.id');





  //       $questions = $questions->Join('adm_tran_program_student as ps',function($join)

  //         {
  //           $join->on('aes.student_id','ps.user_id')
  //           ->where('ps.is_active','y');
  //         });


  //         if($request->input('section_id'))
  //         {
  //           $questions = $questions->where('ps.section_id',$request->input('section_id'));
  //         }
  //         if($request->input('section_id2'))
  //         {
  //             $questions =  $questions->where('ps.section_id_2',$request->input('section_id2'));
  //         }
  //         if($request->input('section_id3'))
  //         {
  //             $questions =  $questions->where('ps.section_id_3',$request->input('section_id3'));
  //         }

  //         if($request->input('course_id')) {
  //             $questions = $questions->where('cst.course_id',$request->input('course_id'));
  //         }
  //         if($request->input('course_id2')) {
  //             $questions = $questions->where('cst.course_id',$request->input('course_id2'));
  //         } 

  //         // if($request->input('course_id') || $request->input('course_id2')) {
  //         //   $questions = $questions->where(function($query) use ($request) {
  //         //       if ($request->input('course_id')) {
  //         //           $query->where('cst.course_id', $request->input('course_id'));
  //         //       }
  //         //       if ($request->input('course_id2')) {
  //         //           $query->orWhere('cst.course_id', $request->input('course_id2'));
  //         //       }
  //         //   });
  //         // }
  //     }
  //     else
  //     {
  //       $questions = $questions->Join('adm_tran_program_student as ps',function($join)

  //         {
  //           $join->on('aes.student_id','ps.user_id')
  //           ->where('ps.is_active','y');
  //         });
  //     }

  //     if($request->input('term_id'))
  //     {
  //       $questions = $questions->where('ps.term_id',$request->input('term_id'));
  //     }

  //     if($request->input('program_id'))
  //     {
  //       $questions = $questions->where('ps.program_id',$request->input('program_id'));
  //     }
      
  //     if($request->input('university_program_id'))
  //     {
  //       $questions = $questions->where('ps.university_program_id',$request->input('university_program_id'));
  //     }
      

  //     $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
  //     $questions = $questions->where('u.user_type','s');

  //     $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile, aes.is_live_streaming_required,aes.is_photo_verification_required")->get();


      

  //     return DataTables::of($programs)
  //             ->addIndexColumn()
  //             ->addColumn('checkbox', function($row){
  //                   $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';


                    
  //                   return $btn;
  //               })
  //             ->addColumn('action', function($row){
  //             /*    $btn = '<div class="d-inline-block">
  //                           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
  //                           <div class="dropdown-menu dropdown-menu-end m-0">
  //                             <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->user_id.'" </a>
  //                             <div class="dropdown-divider"></div>
  //                             <form class="form-delete" id="form_delete_'.$row->user_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->user_id).'" method="post">
  //                             '.csrf_field().'
  //                             <button type="submit" class="dropdown-item text-danger">Delete</button>
  //                             </form>
  //                           </div>
  //                         </div>'; */

  //                     $btn = '<div class="d-inline-block">
  //                           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
  //                           <div class="dropdown-menu dropdown-menu-end m-0">
     
  //                             <a href="javascript:void(0);" data-action="'.route('exam_setup.student_reset_exam_form',['assign_exam_student_id'=>$row->assign_exam_student_id]).'" class="dropdown-item change-status-form-open" data-title="Reset Exam">Reset Exam</a>
  //                             <div class="dropdown-divider"></div>
  //                             <a href="javascript:void(0);" 
  //                               class="dropdown-item change_photo_verification_status ' . ($row->is_photo_verification_required == 'y' ? 'text-danger' : 'text-primary') . '" 
  //                               data-id="' . $row->assign_exam_student_id . '" 
  //                               data-action="' . route('exam_setup.change_photo_verification_status') . '" 
  //                               data-inverse-status="' . ($row->is_photo_verification_required == 'y' ? 'n' : 'y') . '">' .
  //                               ($row->is_photo_verification_required == 'y' ? 'Photo Verification Not Required' : 'Photo Verification Required') .
  //                             '</a>
  //                             <div class="dropdown-divider"></div>
  //                             <a href="javascript:void(0);" 
  //                               class="dropdown-item change_live_streaming_status '.($row->is_live_streaming_required == 'y' ? 'text-danger' : 'text-primary').'" 
  //                               data-id="'.$row->assign_exam_student_id.'"
  //                               data-action="' . route('exam_setup.change_live_streaming_status') . '" 
  //                               data-inverse-status="'.($row->is_live_streaming_required == 'y' ? 'n' : 'y').'">'.
  //                               ($row->is_live_streaming_required == 'y' ? 'Live Streaming Not Required' : 'Live Streaming Required').
  //                             '</a>
  //                           </div>
  //                         </div>';
                  
  //                 return $btn;
  //             })
  //             ->rawColumns(['action','checkbox'])
  //             ->make(true);

      

      

  //    return response()->json($records);
  //   }
  // }

  public function getSssignStudentExamAjax(Request $request, $examination_id)
  {
      if($request->ajax()) {
          $questions = new ExaminationModel;

          $questions = $questions->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', 'adm_tran_examination.examination_id');
          $questions = $questions->join('users as u', 'u.id', 'aes.student_id');
          $questions = $questions->join('adm_tran_program_student as ps', function($join) {
              $join->on('aes.student_id', 'ps.user_id')
                  ->where('ps.is_active', 'y');
          });

          if(Auth::user()->client_id == '29') {
              $questions = $questions->leftJoin('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'adm_tran_examination.exam_configuration_id');
              $questions = $questions->leftJoin('courses as c', function($join) {
                  $join->on('c.id', 'ecd.course_id')
                      ->orWhereNull('ecd.course_id');
              });
              
              // Apply course filters if present
              if($request->input('course_id') || $request->input('course_id2')) {
                  $questions = $questions->leftJoin('adm_tran_course_student as cst', 'cst.course_id', 'c.id');
                  
                  if($request->input('course_id')) {
                      $questions = $questions->where('cst.course_id', $request->input('course_id'));
                  }
                  if($request->input('course_id2')) {
                      $questions = $questions->orWhere('cst.course_id', $request->input('course_id2'));
                  }
              }
          }

          // Apply filters
          if($request->input('section_id')) {
              $questions = $questions->where('ps.section_id', $request->input('section_id'));
          }
          if($request->input('section_id2')) {
              $questions = $questions->where('ps.section_id_2', $request->input('section_id2'));
          }
          if($request->input('section_id3')) {
              $questions = $questions->where('ps.section_id_3', $request->input('section_id3'));
          }
          if($request->input('term_id')) {
              $questions = $questions->where('ps.term_id', $request->input('term_id'));
          }
          if($request->input('program_id')) {
              $questions = $questions->where('ps.program_id', $request->input('program_id'));
          }
          if($request->input('university_program_id')) {
              $questions = $questions->where('ps.university_program_id', $request->input('university_program_id'));
          }

          $questions = $questions->where('adm_tran_examination.examination_id', $examination_id);
          $questions = $questions->where('u.user_type', 's');

          // ADD THIS: Group by to prevent duplicates
          $programs = $questions->selectRaw("u.id as user_id, concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name, u.email, aes.assign_exam_student_id, u.mobile, aes.is_live_streaming_required, aes.is_photo_verification_required")
              ->groupBy('aes.assign_exam_student_id', 'u.id', 'u.fname', 'u.mname', 'u.lname', 'u.email', 'u.mobile', 'aes.is_live_streaming_required', 'aes.is_photo_verification_required')
              ->get();

          return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row) {
                  return '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';
              })
             ->addColumn('action', function ($row) {

                return '
                <div class="d-inline-block">
                    <a href="javascript:void(0);"
                      class="btn btn-sm btn-icon dropdown-toggle hide-arrow"
                      data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end m-0">

                        <a href="javascript:void(0);"
                          data-action="'.route('exam_setup.student_reset_exam_form', [
                              'assign_exam_student_id' => $row->assign_exam_student_id
                          ]).'"
                          class="dropdown-item change-status-form-open"
                          data-title="Reset Exam">
                          Reset Exam
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="javascript:void(0);"
                          class="dropdown-item change_photo_verification_status '
                          .($row->is_photo_verification_required == 'y' ? 'text-danger' : 'text-primary').'"
                          data-id="'.$row->assign_exam_student_id.'"
                          data-action="'.route('exam_setup.change_photo_verification_status').'"
                          data-inverse-status="'.($row->is_photo_verification_required == 'y' ? 'n' : 'y').'">
                          '.($row->is_photo_verification_required == 'y'
                              ? 'Photo Verification Not Required'
                              : 'Photo Verification Required').'
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="javascript:void(0);"
                          class="dropdown-item change_live_streaming_status '
                          .($row->is_live_streaming_required == 'y' ? 'text-danger' : 'text-primary').'"
                          data-id="'.$row->assign_exam_student_id.'"
                          data-action="'.route('exam_setup.change_live_streaming_status').'"
                          data-inverse-status="'.($row->is_live_streaming_required == 'y' ? 'n' : 'y').'">
                          '.($row->is_live_streaming_required == 'y'
                              ? 'Live Streaming Not Required'
                              : 'Live Streaming Required').'
                        </a>

                    </div>
                </div>';
            })

              ->rawColumns(['action','checkbox'])
              ->make(true);
      }
  }


  public function newSssignStudentExamAjax(Request $request, $examination_id)
  {
      if($request->ajax()) {
          try {
              $loggedInUser = Auth::user();
              
              // Get user's accessible academic structure IDs
              $accessibleStructIds = [];
              if ($loggedInUser->access_to_academic_struct_id) {
                  $userStructIds = explode(',', $loggedInUser->access_to_academic_struct_id);
                  
                  // Get all child academic structures for each accessible structure
                  foreach ($userStructIds as $structId) {
                      if (!empty(trim($structId))) {
                          $childIds = CommonModel::childAccountStructure(trim($structId));
                          $accessibleStructIds = array_merge($accessibleStructIds, $childIds);
                          $accessibleStructIds[] = trim($structId); // Include the parent structure itself
                      }
                  }
                  
                  // Remove duplicates and empty values
                  $accessibleStructIds = array_unique($accessibleStructIds);
                  $accessibleStructIds = array_filter($accessibleStructIds, function($value) {
                      return !empty(trim($value));
                  });
              }

              if($request->input('course_id') || $request->input('course_id2')) {
                  // Course-based query (original logic)
                  $questions = new ExaminationModel;

                  $questions = $questions->leftJoin('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','adm_tran_examination.exam_configuration_id');

                  $questions = $questions->leftJoin('courses as c',function($join){
                      $join->on('c.id','ecd.course_id')
                      ->orWhereNull('ecd.course_id');
                  });
                  $questions = $questions->join('adm_tran_course_student as cst','cst.course_id','c.id');
                  $questions = $questions->join('users as u','u.id','cst.user_id');
                  $questions = $questions->leftJoin('adm_tran_assign_exam_student as aes',function($join) use($examination_id){
                      $join->on('aes.student_id','u.id')
                      ->where('aes.examination_id',$examination_id);
                  });

                  $questions = $questions->join('adm_tran_program_student as tps','tps.user_id','u.id');

                  $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
                  $questions = $questions->where('u.client_id',$loggedInUser->client_id);

                  // Apply academic structure filtering - THIS IS THE KEY ADDITION
                  if (!empty($accessibleStructIds)) {
                      $questions = $questions->whereIn('u.academic_struct_id', $accessibleStructIds);
                  } elseif ($loggedInUser->access_to_academic_struct_id) {
                      // Direct structure access
                      $directStructIds = array_filter(explode(',', $loggedInUser->access_to_academic_struct_id));
                      if (!empty($directStructIds)) {
                          $questions = $questions->whereIn('u.academic_struct_id', $directStructIds);
                      } else {
                          $questions = $questions->where('u.id', 0); // No access
                      }
                  } elseif ($loggedInUser->user_type !== 'admin' && $loggedInUser->user_type !== 'a') {
                      // Non-admin without structure access sees nothing
                      $questions = $questions->where('u.id', 0);
                  }

                  // Role-based filtering for teachers
                  if ($loggedInUser->user_type === 'teacher' || $loggedInUser->user_type === 't') {
                      $questions = $questions->join('adm_tran_course_teacher as ct', function($join) use($loggedInUser) {
                          $join->on('ct.course_id', 'c.id')
                              ->where('ct.teacher_id', $loggedInUser->id);
                      });
                  }

                  // Apply request filters
                  if($request->input('term_id')) {
                      $questions = $questions->where('tps.term_id',$request->input('term_id'));
                  }

                  if($request->input('program_id')) {
                      $questions = $questions->where('tps.program_id',$request->input('program_id'));
                  }
                  
                  if($request->input('university_program_id')) {
                      $questions = $questions->where('tps.university_program_id',$request->input('university_program_id'));
                  }

                  if($request->input('course_id')) {
                      $questions = $questions->where('cst.course_id',$request->input('course_id'));
                  }
                  if($request->input('course_id2')) {
                      $questions = $questions->where('cst.course_id',$request->input('course_id2'));
                  }

                  // if ($request->input('course_id') || $request->input('course_id2')) {
                  //     $questions = $questions->where(function($query) use ($request) {
                  //         if ($request->input('course_id')) {
                  //             $query->where('cst.course_id', $request->input('course_id'));
                  //         }
                  //         if ($request->input('course_id2')) {
                  //             $query->orWhere('cst.course_id', $request->input('course_id2'));
                  //         }
                  //     });
                  // }
                  
                  if($request->input('section_id')) {
                      $questions = $questions->where('cst.section_id',$request->input('section_id'));
                  }

                  if($request->input('section_id2')) {
                      $questions = $questions->where('tps.section_id_2',$request->input('section_id2'));
                  }
                  
                  if($request->input('section_id3')) {
                      $questions = $questions->where('tps.section_id_3',$request->input('section_id3'));
                  }

                  $questions = $questions->whereNull('aes.student_id');
                  $questions = $questions->groupBy('u.id');
                  $questions = $questions->where('u.user_type','s');

                  $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,u.mobile,u.academic_struct_id")->get();
              } else {
                  // Program-based query (original logic)
                  $questions = ProgramStudentModel::from('adm_tran_program_student as tps');        
                  
                  $questions = $questions->join('users as u','u.id','tps.user_id');
                  $questions = $questions->leftJoin('adm_tran_assign_exam_student as aes',function($join) use($examination_id){
                      $join->on('aes.student_id','u.id')
                      ->where('aes.examination_id',$examination_id);
                  });

                  $questions = $questions->where('u.client_id',$loggedInUser->client_id);

                  // Apply academic structure filtering - THIS IS THE KEY ADDITION
                  if (!empty($accessibleStructIds)) {
                      $questions = $questions->whereIn('u.academic_struct_id', $accessibleStructIds);
                  } elseif ($loggedInUser->access_to_academic_struct_id) {
                      // Direct structure access
                      $directStructIds = array_filter(explode(',', $loggedInUser->access_to_academic_struct_id));
                      if (!empty($directStructIds)) {
                          $questions = $questions->whereIn('u.academic_struct_id', $directStructIds);
                      } else {
                          $questions = $questions->where('u.id', 0); // No access
                      }
                  } elseif ($loggedInUser->user_type !== 'admin' && $loggedInUser->user_type !== 'a') {
                      // Non-admin without structure access sees nothing
                      $questions = $questions->where('u.id', 0);
                  }

                  // Role-based filtering for teachers
                  if ($loggedInUser->user_type === 'teacher' || $loggedInUser->user_type === 't') {
                      // For teachers, join with course_teacher to limit to their courses
                      $questions = $questions->join('adm_tran_course_student as cst', 'cst.user_id', 'u.id');
                      $questions = $questions->join('adm_tran_course_teacher as ct', function($join) use($loggedInUser) {
                          $join->on('ct.course_id', 'cst.course_id')
                              ->where('ct.teacher_id', $loggedInUser->id);
                      });
                  }

                  // Apply request filters
                  if($request->input('term_id')) {
                      $questions = $questions->where('tps.term_id',$request->input('term_id'));
                  }

                  if($request->input('program_id')) {
                      $questions = $questions->where('tps.program_id',$request->input('program_id'));
                  }
                  
                  if($request->input('university_program_id')) {
                      $questions = $questions->where('tps.university_program_id',$request->input('university_program_id'));
                  }
                  
                  if($request->input('section_id')) {
                      $questions = $questions->where('tps.section_id',$request->input('section_id'));
                  }

                  if($request->input('section_id2')) {
                      $questions = $questions->where('tps.section_id_2',$request->input('section_id2'));
                  }
                  
                  if($request->input('section_id3')) {
                      $questions = $questions->where('tps.section_id_3',$request->input('section_id3'));
                  }

                  $questions = $questions->whereNull('aes.student_id');
                  $questions = $questions->groupBy('u.id');
                  $questions = $questions->where('u.user_type','s');

                  $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,u.mobile,u.academic_struct_id")->get();
              }

              // Debug: Log the results
              \Log::info('Filtered students count: ' . $programs->count());
              \Log::info('User accessible structures: ', $accessibleStructIds);
              \Log::info('Student academic structure IDs: ', $programs->pluck('academic_struct_id')->unique()->toArray());

              return DataTables::of($programs)
                  ->addIndexColumn()
                  ->addColumn('checkbox', function($row){
                      return '<input type="checkbox" class="form-check-input all_select" name="student_id[]" value="'.$row->user_id.'">';
                  })
                  ->addColumn('academic_structure', function($row) {
                      return '<span class="badge bg-secondary">' . ($row->academic_struct_id ?? 'N/A') . '</span>';
                  })
                  ->addColumn('action', function($row){
                      return '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                      <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                      <a href="javascript:;" class="dropdown-item view-student" data-id="'.$row->user_id.'">View Details</a>
                                      <div class="dropdown-divider"></div>
                                      <a href="javascript:;" class="dropdown-item assign-individual" data-id="'.$row->user_id.'">Assign to Exam</a>
                                  </div>
                              </div>';
                  })
                  ->rawColumns(['action','checkbox','academic_structure'])
                  ->make(true);

          } catch (\Exception $e) {
              \Log::error('Error in newSssignStudentExamAjax: ' . $e->getMessage());
              \Log::error('Stack trace: ' . $e->getTraceAsString());
              return response()->json(['error' => 'An error occurred while fetching students'], 500);
          }
      }

      return response()->json(['error' => 'Invalid request'], 400);
  }

  /* Assign Teacher to exam */
  public function assignTeacherExam(Request $request,$examination_id)
  {
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);
    $this->data['count_student'] = AssignExamStudentModel::where('examination_id',$examination_id)->count();
    $this->data['teacher_info'] = AssignExamTeacherModel::getExamTeacherStudentCount($examination_id);
    if($request->isMethod('post')) {

      //dd($request->input());

        if($request->input('submit') == 'delete')
        {
          $validator = Validator::make($request->all(), [
      
          'assign_exam_student_id'=>'required'
        ]);
        }
        else
        {
          $validator = Validator::make($request->all(), [
          
          'teacher_id' => 'required',
          
        ]);

        }

        if ($validator->fails()) {

         // dd(113123);

          if($request->ajax())
          {
            return response()->json([

              'error' => $validator->errors()->all()

            ]);
          }
          else
          {
        
            return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
          }
        }

        //dd(9999999);
     
        try {


          $saveData = array();
          $insertId = 0;
          $is_delete = 0;
          $is_insert = 0;

        
          $teacher_array = $request->input('teacher_id');
          $role_id = $request->input('role_id');
          $assign_exam_student_id_array = $request->input('assign_exam_student_id');
          DB::beginTransaction();
          $saveData = array();
        

          if($request->input('submit') == 'delete')
          {

              foreach ($assign_exam_student_id_array as $key => $value) {

              $deleteData = [
              'examination_id'=>$examination_id,
              
              'assign_exam_student_id'=>$value,
              
              ];
              $is_delete = AssignExamStudentModel::where($deleteData)->delete();  
              ActivityLog::create_activity_log('delete', 'Assign Exam Student', $value);         
            }

          }
        else
        {

          foreach ($teacher_array as $key => $value) {

            /*$getAuthStructureByCourse = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as esd', 'esd.examination_configuration_id', 'ec.examination_configuration_id')
            ->leftjoin('courses','courses.id','esd.course_id')
            ->where('adm_tran_examination.examination_id',$examination_id)
            ->first('courses.academic_struct_id','courses.academic_group_id');*/

            //dd($getAuthStructureByCourse);
            //$param['academic_struct_id'] = $getAuthStructureByCourse->academic_struct_id;
            //$param['academic_group_id'] = $getAuthStructureByCourse->academic_group_id;
            $param['role_id'] = $role_id;
            $param['user_id'] = $value;
            //$checkUserRoleOrAssign = RoleModel::checkUserRoleOrAssign($param);

            $saveData[] = [
            'examination_id'=>$examination_id,
            
            'teacher_id'=>$value,
            'role_id'=>$role_id,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];

          }

          //dd($saveData);
          
          if(!empty($saveData))
          {
            $insertId = AssignExamTeacherModel::insert($saveData);
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher', $insertId);         
          }
        }

        if($insertId||$is_delete)
        {

        	$is_update = ExaminationModel::where('adm_tran_examination.examination_id',$examination_id)->update(['examination_step_complete'=>'on']);
          ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {//dd('123');
         // Session::flash('success',trans('flash.AddedSuccessfully'));
          //return redirect(Route('exam_setup',$examination_id));


          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Evaluator')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.Evaluator')]));


          return redirect()->back();
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }

   
    
    $this->data['dt_ajax_url'] = route('exam_setup.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('exam_setup.newSssignTeacherExamAjax',$examination_id);
    $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    
    $schedule_end_time = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)->value('end_time');
    $this->data['is_schedule_finished'] = Carbon::now() > Carbon::parse($schedule_end_time);

    $this->data['is_new'] = AssignExamTeacherModel::where('examination_id',$examination_id)->count() ? 'assing' : 'new';
    
    return view(view_admin.'.exam_setup.assign_teacher_exam',$this->data);
  }

  public function assignTeacherExamDelete(Request $request,$assign_exam_teacher_id)
  {
    $per_info = AssignExamTeacherModel::find($assign_exam_teacher_id);
    try {

      DB::beginTransaction();

      $is_deleted = AssignExamTeacherModel::deleteAssignTeacherData($assign_exam_teacher_id);
      if($is_deleted)
      {
        ActivityLog::create_activity_log('delete', 'Assign Exam Teacher', $assign_exam_teacher_id);         
        DB::commit();

        //Session::flash('success',trans('flash.DeletedSuccessfully'));

        Session::flash('success',trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.Evaluator')]));


        return redirect(Route('exam_setup.assignTeacherExam',$per_info->examination_id));

      }



    }catch(\Throwable  $e){ 
      DB::rollback();
      
      Session::flash('delete',trans('flash.DeletedError'));
      return redirect(Route('exam_setup.assignTeacherExam',$per_info->examination_id));
    }  
  }

  public function getSssignTeacherExamAjax(Request $request,$examination_id)
  {


    if($request->ajax()) {

      $column_list = [
        "1" => 'adm_tran_examination.examination_id',
      ];

      $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
      //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
      $orderColumn = $column_list[$order['column']];

      $records = array();
      $records["data"] = array();

      /* 
       * Custom Actions
       */
      if ($request->input('customActionType') == "group_action") {
          $records["customActionStatus"] = "OK";
          $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
      }

      $questions = new ExaminationModel;

      // $questions = $questions->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id');

      $questions = $questions->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id');
      $questions = $questions->join('adm_tran_batch_allowed_courses as bac','bac.course_id','ec.course_id');
      $questions = $questions->join('adm_tran_batch_allowed_users as bau','bau.batch_id','bac.batch_id');

      $questions = $questions->Join('users as u','u.id','bau.user_id','bac.batch_id');


      $questions = $questions->leftJoin('adm_tran_assign_exam_student as aes',function($join) use($examination_id){
        $join->on('aes.student_id','bau.user_id')->where('aes.examination_id',$examination_id);
      });
      

      $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
      $questions = $questions->where('u.role',2);
      $questions = $questions->whereNull('aes.assign_exam_student_id');




      // $questions = $questions->Join('adm_mst_question_paper_master as qpm','qpm.question_paper_master_id','adm_tran_examination.question_paper_master_id');

      $questions = $questions->select('u.id','u.fname','u.lname','u.email','bac.batch_id');
      // $questions = $questions->selectRaw('count(DISTINCT aet.teacher_id) as total_teacher,count(DISTINCT aes.student_id) as total_student');

      //$questions = $questions->groupBy('adm_tran_examination.examination_id');


     


      $preXhrDt = array();
       
      

      $iTotalRecords = $questions->count();
      $iDisplayLength = intval($request->input('length'));
      $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
      $iDisplayStart = intval($request->input('start'));
      $sEcho = intval($request->input('draw'));

      $end = $iDisplayStart + $iDisplayLength;
      $end = $end > $iTotalRecords ? $iTotalRecords : $end; 


      $preXhrDt['order'] = $request->order[0]['column'];
      $preXhrDt['order_type'] = $request->order[0]['dir'];
      $preXhrDt['start'] = $request->start;
      $preXhrDt['length'] = $request->length;


      $queryString = http_build_query($preXhrDt);

     
      $questions = $questions->orderBy($orderColumn, $order['dir'])
        ->limit($iDisplayLength)
        ->offset($iDisplayStart)
      
        ->get();

      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];
      $type_list=[
        'e'=>'Examination','q'=>'Quizzes','a'=>'Assignment',''=>''
      ];

      foreach ($questions as $key => $question) {

        $records["data"][] = [ 
      
          $key+1,
          $question->id,
          $question->fname.' '.$question->lname,
          //'<input type="checkbox" class="form-check-input">',
          $question->email,

          '<input type="hidden" name="batch['.$key.']" value="'.$question->batch_id.'"/><input type="checkbox" class="form-check-input all_select" name="student_id['.$key.']" value="'.$question->id .'">',
        ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;

     // echo json_encode($records);

     return response()->json($records);
    }
  }

  public function newSssignTeacherExamAjax(Request $request,$examination_id)
  {


   	if($request->ajax()) {
      $questions = new User;

      $questions = $questions->leftJoin('adm_tran_assign_exam_teacher as aet',function($join) use($examination_id){
        $join->on('aet.teacher_id','users.id')->where('aet.examination_id',$examination_id);
      });

      $questions = $questions->where('users.client_id',Auth::User()->client_id);
      

      //$questions = $questions->where('aet.examination_id',$examination_id);
      $questions = $questions->where('users.user_type','!=','s');
      $questions = $questions->whereNull('aet.teacher_id');


      //$questions = $questions->select('users.id','users.fname','users.lname','users.email');

      if($request->input('account_id'))
      {
        $questions = $questions->where('users.academic_struct_id',$request->input('account_id'));
      }

      if($request->input('role_id'))
      {
        $questions = $questions->where('users.role',$request->input('role_id'));
      }

      $programs = $questions->selectRaw("users.id as user_id,concat(users.fname,' ',if(users.mname,users.mname,' '),' ',users.lname) as name,users.email")->get();

      //dd($programs);
      

			return DataTables::of($programs)
			  ->addIndexColumn()
			  ->addColumn('checkbox', function($row){
			        $btn = '<input type="checkbox" class="form-check-input all_select" name="teacher_id[]" value="'.$row->user_id.'">';
			        return $btn;
			    })
			  ->addColumn('action', function($row){
			      $btn = '<div class="d-inline-block">
			                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
			                <div class="dropdown-menu dropdown-menu-end m-0">
			                  <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->user_id.'" </a>
			                  <div class="dropdown-divider"></div>
			                  <form class="form-delete" id="form_delete_'.$row->user_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->user_id).'" method="post">
			                  '.csrf_field().'
			                  <button type="submit" class="dropdown-item text-danger">Delete</button>
			                  </form>
			                </div>
			              </div>';
			      
			      return $btn;
			  })
			  ->rawColumns(['action','checkbox'])
			  ->make(true);

      

      

     	return response()->json($records);
    }

  }

  /*End teacher Assign*/
  public function assignQuestionSelectionBack(Request $request,$examination_id,$examination_configuration_details_id=null,$type=null)
  {



    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->find($examination_id);
    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;

    


 


    if($request->ajax()) {

    	if($type == 'new')
    	{




				$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();




				$questions = new QuestionModel;
				if($request->input('library_id'))
				{
				  $library_id = $request->input('library_id');
				  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
				    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

				  });
				}
				$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

				$examination_configuration_id = $examination_configuration_details->examination_configuration_id;

				$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
				  $join->on('ec.examination_name_id','tqt.examination_name_id')
				  ->where('ec.examination_configuration_id',$examination_configuration_id);
				});

				if($examination_configuration_details->course_id)
				{

				  $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
				  $join->on('ecd.course_id','tqt.courses_id')
				  ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
				});

				}

				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				});


				$questions = $questions->whereNull('eq.question_id');


				if($request->input('question_difficulty_id'))
				{
				  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
				}

				if($request->input('course_id'))
				{

				  $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
				}



				if($request->input('question_type_id'))
				{
				  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
				}


				/*question label checking*/
				if($request->input('label0'))
				{
				  $questions =$questions->where('tqt.label-0',$request->input('label0'));
				}
				if($request->input('label1'))
				{
				  $questions =$questions->where('tqt.label-1',$request->input('label1'));
				}
				if($request->input('label2'))
				{
				  $questions =$questions->where('tqt.label-2',$request->input('label2'));
				}
				if($request->input('label3'))
				{
				  $questions =$questions->where('tqt.label-3',$request->input('label3'));
				}
				if($request->input('label4'))
				{
				  $questions =$questions->where('tqt.label-4',$request->input('label4'));
				}
				if($request->input('label5'))
				{
				  $questions =$questions->where('tqt.label-5',$request->input('label5'));
				}
				if($request->input('label6'))
				{
				  $questions =$questions->where('tqt.label-6',$request->input('label6'));
				}
				if($request->input('label7'))
				{
				  $questions =$questions->where('tqt.label-7',$request->input('label7'));
				}


				$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,tqt.marks')->get();



	      

	      return DataTables::of($programs)
	              ->addIndexColumn()
	              ->addColumn('checkbox', function($row){
	                    $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';


	                    
	                    return $btn;
	                })

	              	->addColumn('marks', function($row){
	                    $btn = '<input type="text" class="form-control" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';


	                    
	                    return $btn;
	                })
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '<div class="d-inline-block">
	                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                            <div class="dropdown-menu dropdown-menu-end m-0">
	                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
	                              <div class="dropdown-divider"></div>
	                              <form class="form-delete" id="form_delete_'.$row->question_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->question_id).'" method="post">
	                              '.csrf_field().'
	                              <button type="submit" class="dropdown-item text-danger">Delete</button>
	                              </form>
	                            </div>
	                          </div>';
	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','checkbox','question','marks'])
	              ->make(true);
      }
      else
      {




			$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();




			$questions = new QuestionModel;
			if($request->input('library_id'))
			{
			  $library_id = $request->input('library_id');
			  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
			    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

			  });
			}
			$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

			$examination_configuration_id = $examination_configuration_details->examination_configuration_id;

			$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
			  $join->on('ec.examination_name_id','tqt.examination_name_id')
			  ->where('ec.examination_configuration_id',$examination_configuration_id);
			});

			if($examination_configuration_details->course_id)
			{

			  $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
			  $join->on('ecd.course_id','tqt.courses_id')
			  ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
			});

			}

			$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

			$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
			$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
			});


			$questions = $questions->whereNotNull('eq.question_id');


			if($request->input('question_difficulty_id'))
			{
			  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
			}

			if($request->input('course_id'))
			{

			  $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
			}



			if($request->input('question_type_id'))
			{
			  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
			}


			/*question label checking*/
			if($request->input('label0'))
			{
			  $questions =$questions->where('tqt.label-0',$request->input('label0'));
			}
			if($request->input('label1'))
			{
			  $questions =$questions->where('tqt.label-1',$request->input('label1'));
			}
			if($request->input('label2'))
			{
			  $questions =$questions->where('tqt.label-2',$request->input('label2'));
			}
			if($request->input('label3'))
			{
			  $questions =$questions->where('tqt.label-3',$request->input('label3'));
			}
			if($request->input('label4'))
			{
			  $questions =$questions->where('tqt.label-4',$request->input('label4'));
			}
			if($request->input('label5'))
			{
			  $questions =$questions->where('tqt.label-5',$request->input('label5'));
			}
			if($request->input('label6'))
			{
			  $questions =$questions->where('tqt.label-6',$request->input('label6'));
			}
			if($request->input('label7'))
			{
			  $questions =$questions->where('tqt.label-7',$request->input('label7'));
			}


			$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,tqt.marks,eq.examination_question_id')->get();



      

      return DataTables::of($programs)
	              ->addIndexColumn()
	              ->addColumn('checkbox', function($row){
	                    $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';


	                    
	                    return $btn;
	                })

	              
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '<div class="d-inline-block">
	                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                            <div class="dropdown-menu dropdown-menu-end m-0">
	                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
	                              <div class="dropdown-divider"></div>
	                              <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.$row->examination_question_id.'" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
	                              '.csrf_field().'
	                              <button type="submit" class="dropdown-item text-danger">Delete</button>
	                              </form>
	                            </div>
	                          </div>';

	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','checkbox','question'])
	              ->make(true);


      }        


     return response()->json($records);
    }


    if($request->isMethod('post')) {
      
      $validator = Validator::make($request->all(), [
        'examination_id' => 'required',
      ]);


      $validator->after(function ($validator) use($examination_id,$examination_configuration_id)
        {

          $group_question = ExaminationConfigurationDetailsModel::getGroupQuestion($examination_configuration_id,$examination_id);

          $examination_configuration_details_get = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_configuration_id)->get();
          foreach ($examination_configuration_details_get as $key_psd => $value_psd) {

            if($value_psd->total_number_question != count($group_question[$value_psd->examination_configuration_details_id]))
            {
              $validator->errors()->add('question_count', 'Please assign the required no of questions before generating the exam');

            }
          }

        
      });

      
      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {

          // Session::flash('error',trans('flash.AddErorr'));
          // return redirect(Route('library'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }

      
      DB::beginTransaction();
      try {

       
        
          $courseSubject=[
            'is_examination_paper_generate'=>'on',
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
       
        $ExaminationQuestionId = ExaminationModel::where('examination_id',$examination_id)->update($courseSubject);




        if($ExaminationQuestionId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('exam_setup'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup'));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup'));
      }

    }




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = $this->data['per_info']->exam_type;
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }



    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();



    $this->data['examination_configuration_details_get'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    if($examination_configuration_details_id == null)
    {
    	$examination_configuration_details_id=$this->data['examination_configuration_details']->examination_configuration_details_id;

    }

    $this->data['examination_configuration_details_id']=$examination_configuration_details_id;



    $this->data['group_question'] = ExaminationConfigurationDetailsModel::getGroupQuestion($this->data['per_info']->exam_configuration_id,$examination_id);


    //dd( count($this->data['group_question'][$this->data['examination_configuration_details_id']]));


    $this->data['active'] = count($this->data['group_question'][$this->data['examination_configuration_details_id']]) ? 'assing' : 'new';


    $this->data['dt_ajax_url'] = route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'assing']);


    $this->data['dt_ajax_url_new'] = route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'new']);


    return view(view_admin.'.exam_setup.question_selection',$this->data);


  }


   /*End teacher Assign*/
  public function assignQuestionSelection(Request $request,$examination_id,$examination_configuration_details_id=null,$type=null)
  {



    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
    ->select('adm_tran_examination.*','ec.examination_schedule_details_id','ec.examination_configuration_id')

    ->find($examination_id);
    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;
    $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();
    if($request->ajax()) {
    	if($type == 'new')
    	{
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

				$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
				$marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : 100;
				//$marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : null;
				$questions = new QuestionModel;
				if($request->input('library_id'))
				{
				  $library_id = $request->input('library_id');
				  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
				    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

				  });
				}
				$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
        $questions = $questions->leftJoin('adm_tran_question_co_tagging as cotag','cotag.question_id','adm_tran_question.question_id');
        $questions = $questions->leftJoin('adm_tran_question_btl_tagging as btltag','btltag.question_id','adm_tran_question.question_id');
        $questions = $questions->leftJoin('courses as c','c.id','tqt.courses_id');

				$examination_configuration_id = $examination_configuration_details->examination_configuration_id;
				/*$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
				  $join->on('ec.examination_name_id','tqt.examination_name_id')
				  ->where('ec.examination_configuration_id',$examination_configuration_id);
				});*/
				if($examination_configuration_details->course_id)
				{
				  $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
                                        $join->on('ecd.course_id','tqt.courses_id')
                                        ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
                                      })
                                      ->join('courses as c1', 'c1.id', '=', 'ecd.course_id');
				}
				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');
				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				                                    $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				                                  });
				$questions = $questions->whereNull('eq.question_id');
				$questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);
        $questions = $questions->where('adm_tran_question.is_active', 'y');
        $questions = $questions->where('qutype.name','!=','Survey');

				if($request->input('marks'))
				{
				  $questions = $questions->where('tqt.marks',$request->input('marks'));
				}
        if($request->input('remark_search_key_id'))
        {
          $questions = $questions->where('adm_tran_question.remark_search_key_id',$request->input('remark_search_key_id'));
        }
				if($request->input('question_difficulty_id'))
				{
				  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
				}
        if($request->term_id)
        {
          $questions =$questions->where('c.term_id',$request->term_id);
        }
				if($request->input('course_id'))
				{
				  $questions = $questions->where('c.mst_courses_id',$request->input('course_id'));
				}
				if($request->input('examination_name_id'))
				{
				  $questions = $questions->where('tqt.examination_name_id',$request->input('examination_name_id'));
				}
				if($request->input('question_type_id'))
				{
				  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
				}
        if($request->input('co_id'))
				{
				  $questions = $questions->where('cotag.co_id',$request->input('co_id'));
				}
        if($request->input('blooms_taxonomy_level_id'))
				{
				  $questions = $questions->where('btltag.blooms_taxonomy_level_id',$request->input('blooms_taxonomy_level_id'));
				}
				/*question label checking*/
				if($request->input('label0'))
				{
				  $questions =$questions->where('tqt.label-0',$request->input('label0'));
				}
				if($request->input('label1'))
				{
				  $questions =$questions->where('tqt.label-1',$request->input('label1'));
				}
				if($request->input('label2'))
				{
				  $questions =$questions->where('tqt.label-2',$request->input('label2'));
				}
				if($request->input('label3'))
				{
				  $questions =$questions->where('tqt.label-3',$request->input('label3'));
				}
				if($request->input('label4'))
				{
				  $questions =$questions->where('tqt.label-4',$request->input('label4'));
				}
				if($request->input('label5'))
				{
				  $questions =$questions->where('tqt.label-5',$request->input('label5'));
				}
				if($request->input('label6'))
				{
				  $questions =$questions->where('tqt.label-6',$request->input('label6'));
				}
				if($request->input('label7'))
				{
				  $questions =$questions->where('tqt.label-7',$request->input('label7'));
				}
        $questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);
        $questions = $questions->where('adm_tran_question.question_type_id','!=',11);

        if(!empty($parentChildAccount))
          {
            $questions = $questions->whereIn('c.academic_struct_id',$parentChildAccount);
          }
				$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks');
        $programs = $programs->groupBy('tqt.question_id');
        if($request->search['value'])
          {
            $programs = $programs->Where('adm_tran_question.question_txt', 'like', '%' . $request->search['value'] . '%');
          }

          if ($request->input('search.value')) {
            $programs = $programs->get();
          }
	      return DataTables::of($programs)
	              	->addColumn('marks', function($row){
	                    $btn = '<input type="text" class="form-control" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';


	                    
	                    return $btn;
	                })
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '<div class="d-inline-block">
	                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                            <div class="dropdown-menu dropdown-menu-end m-0">
	                              <a href="javascript:;" class="dropdown-item change-status d-none" data-id="'.$row->question_id.'" </a>
	                              <div class="dropdown-divider"></div>

	                              <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>

	                            
	                            </div>
	                          </div>';
	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','question','marks'])
	              ->make(true);
      }
      else
      {




			$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();




			$questions = new QuestionModel;
			if($request->input('library_id'))
			{
			  $library_id = $request->input('library_id');
			  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
			    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

			  });
			}
			$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
      $questions = $questions->leftJoin('courses as c','c.id','tqt.courses_id');

			$examination_configuration_id = $examination_configuration_details->examination_configuration_id;
			/*
			$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
			  $join->on('ec.examination_name_id','tqt.examination_name_id')
			  ->where('ec.examination_configuration_id',$examination_configuration_id);
			});
			*/

		

			$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');



			$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
			$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
			});





			$questions = $questions->whereNotNull('eq.question_id');

			$questions = $questions->where('eq.examination_configuration_details_id',$examination_configuration_details_id);
      $questions = $questions->where('qutype.name','!=','Survey');


			if($request->input('question_difficulty_id'))
			{
			  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
			}

			if($request->input('course_id'))
			{
        $questions = $questions->where('c.mst_courses_id',$request->input('course_id'));
			}



			if($request->input('question_type_id'))
			{
			  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
			}


			/*question label checking*/
			if($request->input('label0'))
			{
			  $questions =$questions->where('tqt.label-0',$request->input('label0'));
			}
			if($request->input('label1'))
			{
			  $questions =$questions->where('tqt.label-1',$request->input('label1'));
			}
			if($request->input('label2'))
			{
			  $questions =$questions->where('tqt.label-2',$request->input('label2'));
			}
			if($request->input('label3'))
			{
			  $questions =$questions->where('tqt.label-3',$request->input('label3'));
			}
			if($request->input('label4'))
			{
			  $questions =$questions->where('tqt.label-4',$request->input('label4'));
			}
			if($request->input('label5'))
			{
			  $questions =$questions->where('tqt.label-5',$request->input('label5'));
			}
			if($request->input('label6'))
			{
			  $questions =$questions->where('tqt.label-6',$request->input('label6'));
			}
			if($request->input('label7'))
			{
			  $questions =$questions->where('tqt.label-7',$request->input('label7'));
			}


			$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if(eq.weightage,eq.weightage,tqt.marks) as marks,eq.examination_question_id');    
      $programs = $programs->groupBy('tqt.question_id');

      return DataTables::of($programs)
	              ->addIndexColumn()
	              ->addColumn('checkbox', function($row){
	                    $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';


	                    
	                    return $btn;
	                })

	              
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '<div class="d-inline-block">
	                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                            <div class="dropdown-menu dropdown-menu-end m-0">
	                              <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> View Question</a>
                                <div class="dropdown-divider"></div>
	                              <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
	                              '.csrf_field().'
	                              <button type="submit" class="dropdown-item text-danger">Delete</button>
	                              </form>
	                            </div>
	                          </div>';

	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','checkbox','question'])
	              ->make(true);


      }        


     return response()->json($records);
    }


    if($request->isMethod('post')) {
      



      $validator = Validator::make($request->all(), [
        //'examination_id' => 'required',
      ]);


      $validator->after(function ($validator) use($examination_id,$examination_configuration_id)
        {

          $group_question = ExaminationConfigurationDetailsModel::getGroupQuestion($examination_configuration_id,$examination_id);

          $examination_configuration_details_get = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_configuration_id)->get();
          foreach ($examination_configuration_details_get as $key_psd => $value_psd) {

            if($value_psd->total_number_question != count($group_question[$value_psd->examination_configuration_details_id]))
            {
              $validator->errors()->add('question_count', 'Please assign the required no of questions before generating the exam');

            }
          }

        
      });

      
      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {

          // Session::flash('error',trans('flash.AddErorr'));
          // return redirect(Route('library'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }

      
      DB::beginTransaction();
      try {

       
        
          $courseSubject=[
            'is_examination_paper_generate'=>'on',
            'examination_step_complete'=>'on',
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
       
        $ExaminationQuestionId = ExaminationModel::where('examination_id',$examination_id)->update($courseSubject);




        if($ExaminationQuestionId)
        {
          ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Examination')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>'Examination']));

           // Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('exam_setup'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup'));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup'));
      }

    }



    $this->data['programs'] = ProgramModel::getClientProgram(); 
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    // $this->data['course_list'] = Course::getInfo();
    $this->data['course_list'] = MstCourse::getClientCourse();
    $this->data['library_list']=LibraryModel::getSelectOption();
    $this->data['co_list'] = QuestionTaggingModel::getQuestionCoTagging();
    $this->data['btl_list'] = QuestionTaggingModel::getQuestionBtlTagging();
    $this->data['examinations_list'] = ExaminationNameModel::getClientExaminationNameActive();

    //dd($this->data['examinations_list']);




    $this->data['title']="Create new question paper";
    
    $this->data['exam_type'] = $this->data['per_info']->exam_type;
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }



    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();



    $this->data['examination_configuration_details_get'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    if($examination_configuration_details_id == null)
    {
    	$examination_configuration_details_id=$this->data['examination_configuration_details']->examination_configuration_details_id;

    }

    $this->data['examination_configuration_details_id']=$examination_configuration_details_id;



    $this->data['group_question'] = ExaminationConfigurationDetailsModel::getGroupQuestion($this->data['per_info']->exam_configuration_id,$examination_id);


    //dd( count($this->data['group_question'][$this->data['examination_configuration_details_id']]));


    $this->data['active'] = count($this->data['group_question'][$this->data['examination_configuration_details_id']]) ? 'assing' : 'new';
    $this->data['dt_ajax_url'] = route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'assing']);
    $this->data['dt_ajax_url_new'] = route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'new']);

    // For Offline Exam Paper Create //

    
    if($this->data['per_info']->exam_method == "off"){
      $this->data['examination_id'] = $examination_id;
     
      return view(view_admin.'.exam_setup.offline_question_paper_create',$this->data);
    } else {
      // For Onlinr Exam Paper Create //
      return view(view_admin.'.exam_setup.question_selection',$this->data);
    }  
    
    
  }

  public function addQuestionSelection(Request $request,$examination_configuration_details_id)
  {
    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
    $this->data['course_list'] = Course::getSelectOptionQBank($this->data['examination_configuration_details']->course_id);
    $this->data['examination_configuration'] = ExaminationConfigurationModel::join('adm_tran_examination as exa','exa.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')
    ->where('examination_configuration_id', $this->data['examination_configuration_details']->examination_configuration_id)
    ->first();
    if($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'examination_configuration_details_id' => 'required',
        'question_id' => 'required|array|min:1',
        'weightage' => 'required|array',
        'weightage.*' => 'nullable|numeric',
      ]);

      $questionIds = $request->question_id ?? [];
      $weightages = $request->weightage ?? [];

      // Add custom validation logic after the initial validation
      $validator->after(function ($validator) use ($questionIds, $weightages) {
        foreach ($questionIds as $key => $questionId) {
            // Check if the weightage for the given question_id key is null
            if (!isset($weightages[$key]) || $weightages[$key] === null) {
                // Add a custom error to the validator
                $validator->errors()->add("weightage.{$key}", "Weightage is required for question ID {$questionId}.");
            }
        }
      });

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json(['error' => $validator->errors()->all()]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        $examination_id =$this->data['examination_configuration']->examination_id; 
        $weightage_array = $request->input('weightage');
        $question_id_array = $request->input('question_id');
        foreach ($question_id_array as $key => $value) {
          $courseSubject[]=[
            'examination_configuration_details_id'=>$request->input('examination_configuration_details_id'),
            'examination_id'=>$examination_id,
            'question_id'=>$value,
            'weightage'=>$weightage_array[$key],
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
        }
        $ExaminationQuestionId = ExaminationQuestionModel::insert($courseSubject);
        if($ExaminationQuestionId)
        {
          ActivityLog::create_activity_log('create', 'Exam Question', '-100');         
          DB::commit();
          if($request->ajax()) {
            return true;
          }
          else {
            $text_question = count($question_id_array)>1 ? __('adminstaticword.Questions') : __('adminstaticword.Question');
            Session::flash('success',trans('flash.Assigned',['module'=>__('adminstaticword.Question')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>count($question_id_array).' '.$text_question]));
            return redirect(Route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id]));
        }
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup'));
      }
    }
    else
    {
			return redirect()
			->back();
    }

   
  }

  public function getAjaxQuestion(Request $request,$examination_configuration_details_id)
  {

      $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();

      $per_info = ExaminationConfigurationModel::join('adm_tran_examination as exa','exa.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')
      ->where('examination_configuration_id', $examination_configuration_details->examination_configuration_id)
      ->first();
      $examination_id = $per_info->examination_id;

     
      if($request->ajax()) {


            $column_list = [
                "1" => 'question_id',
                
                ];
    
            $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
            //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
            $orderColumn = $column_list[$order['column']];
    
            $records = array();
            $records["data"] = array();
    
            /* 
             * Custom Actions
             */
            if ($request->input('customActionType') == "group_action") {
                $records["customActionStatus"] = "OK";
                $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
            }
    
            $questions = new QuestionModel;
            if($request->input('library_id'))
            {
              $library_id = $request->input('library_id');
              $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
                $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

              });
            }
            $questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

            $examination_configuration_id = $examination_configuration_details->examination_configuration_id;

            $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
              $join->on('ec.examination_name_id','tqt.examination_name_id')
              ->where('ec.examination_configuration_id',$examination_configuration_id);
            });

            if($examination_configuration_details->course_id)
            {

              $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
              $join->on('ecd.course_id','tqt.courses_id')
              ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
            });

            }

            $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

            $questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
            $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
          });


            $questions = $questions->whereNull('eq.question_id');
            $questions = $questions->where('qutype.name','!=','Survey');

            // if($examination_configuration_details->course_id)
            // {
            //   $questions = $questions->where('tqt.courses_id',$examination_configuration_details->course_id);
            // }
            

           


            
            if($request->input('question_difficulty_id'))
            {
              $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
            }

            if($request->input('course_id'))
            {

              $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
            }
            


            if($request->input('question_type_id'))
            {
              $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
            }


            /*question label checking*/
            if($request->input('label0'))
            {
              $questions =$questions->where('tqt.label-0',$request->input('label0'));
            }
            if($request->input('label1'))
            {
              $questions =$questions->where('tqt.label-1',$request->input('label1'));
            }
            if($request->input('label2'))
            {
              $questions =$questions->where('tqt.label-2',$request->input('label2'));
            }
            if($request->input('label3'))
            {
              $questions =$questions->where('tqt.label-3',$request->input('label3'));
            }
            if($request->input('label4'))
            {
              $questions =$questions->where('tqt.label-4',$request->input('label4'));
            }
            if($request->input('label5'))
            {
              $questions =$questions->where('tqt.label-5',$request->input('label5'));
            }
            if($request->input('label6'))
            {
              $questions =$questions->where('tqt.label-6',$request->input('label6'));
            }
            if($request->input('label7'))
            {
              $questions =$questions->where('tqt.label-7',$request->input('label7'));
            }

           


            $preXhrDt = array();
             
            
    
            $iTotalRecords = $questions->count();
            $iDisplayLength = intval($request->input('length'));
            $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
            $iDisplayStart = intval($request->input('start'));
            $sEcho = intval($request->input('draw'));
    
            $end = $iDisplayStart + $iDisplayLength;
            $end = $end > $iTotalRecords ? $iTotalRecords : $end; 


            $preXhrDt['order'] = $request->order[0]['column'];
            $preXhrDt['order_type'] = $request->order[0]['dir'];
            $preXhrDt['start'] = $request->start;
            $preXhrDt['length'] = $request->length;


            $queryString = http_build_query($preXhrDt);
    
           
            $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_tran_question.*','qutype.name as qutype_name','tqt.marks')->groupBy('adm_tran_question.question_id')->get();

            //print_r($questions);die;
            $i = $iDisplayStart;
            $status_list = [
            'y' => ['color'=>'green','label'=>'Active'],
            'n' => ['color'=>'red','label'=>'Inactive'],
            ];

            foreach ($questions as $key => $question) {

                $actions = "";
                $view = "";
                $edit ="";
                $delete = "";
                $status = $status_list[$question->is_active];
                

                  $view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
                   <i class="fa fa-binoculars" aria-hidden="true"></i></a>';
                  $edit .= '';

                  $delete .= '';

                  $marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : $question->marks;
                

                $records["data"][] = [
               
                  
                  '<input type="checkbox" name="question_id['.$key.']" class="all_check checkBox" value="'.$question->question_id.'">',

                  '<h5>'.$question->qutype_name.'</h5><br><div class="math-equation">'.Utils::getReadModeStrOnly(strip_tags($question->question_txt)).'</div>',

                  '<input value="'.$marks.'"  name="weightage['.$key.']" type="text" class="form-control clear_txt" placeholder=""/>',
                  
                  
                         

                 
                  $delete.' '.$view.' '.$edit
                ];
            }
    
            $records["draw"] = $sEcho;
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;
    
           // echo json_encode($records);

           return response()->json($records);
        }
  }


  public function removeExamQuestion(Request $request,$examination_question_id)
  {



    if($request->ajax() || $request->isMethod('post'))
    {

      $per_info=ExaminationQuestionModel::find($examination_question_id);
      DB::beginTransaction();
      try {

        $is_delete = ExaminationQuestionModel::assignQuestionSelectionDelete($examination_question_id);

        //$is_delete = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->delete();
        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Exam Question', $examination_question_id);         
          DB::commit();

          if($request->ajax())
          {
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.question')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.assign') .' '. __('adminstaticword.question')])]);
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('exam_setup.assignQuestionSelection',$per_info->examination_id));

          }
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }

          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('exam_setup.assignQuestionSelection',$per_info->examination_id));
        }  

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
    }
    else if($examination_question_id)
    {


      $per_info=ExaminationQuestionModel::find($examination_question_id);
      DB::beginTransaction();
      try {
        $is_delete = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->delete();

        if(ExaminationQuestionModel::where('off_line_question_lebel_id',$per_info->off_line_question_lebel_id)->count()== 0)
        {

          $per_info_label=OfflineQuestionLebel::find($per_info->off_line_question_lebel_id);

          OfflineQuestionLebel::where('off_line_question_lebel_id',$per_info->off_line_question_lebel_id)->delete();
          ActivityLog::create_activity_log('delete', 'Offline Question Lebel', $per_info->off_line_question_lebel_id);         

          if(OfflineQuestionLebel::where('off_line_question_sl_id',$per_info_label->off_line_question_sl_id)->count() == 0)
          {
           OfflineQuestionSerial::where('off_line_question_sl_id',$per_info_label->off_line_question_sl_id)->delete();
           ActivityLog::create_activity_log('delete', 'Offline Question Serial', $per_info_label->off_line_question_sl_id);         
          }

        }

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Exam Question', $examination_question_id);         
          DB::commit();

            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return back();
        }
        else
        {
         
          Session::flash('error',trans('flash.DeletedError'));
          return back();
        }  

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('exam_setup'));
    };
  }

  public function bulkDeleteExamQuestion(Request $request)
  {
    try {
      $ids = $request->input('ids');
      if (empty($ids)) {
          return response()->json(['error' => 'No question selected.']);
      }
      ExaminationQuestionModel::whereIn('examination_question_id', $ids)->delete();
      return response()->json(['success' => 'Selected Question deleted successfully.']);
    } catch (Exception $e) {
        return response()->json(['error' => 'An error occurred while deleting.']);
    }
  }

  public function removeExamQuestionLebel(Request $request,$off_line_question_lebel_id)
  {

    
      

      $per_info=OfflineQuestionLebel::find($off_line_question_lebel_id);
      DB::beginTransaction();
      try {

            DB::statement("DELETE t1.*,t2.* FROM `adm_off_line_question_lebel` as t1
            JOIN adm_tran_examination_question as t2 on t1.off_line_question_lebel_id = t2.off_line_question_lebel_id
            where t1.off_line_question_lebel_id =$off_line_question_lebel_id");

            ActivityLog::create_activity_log('delete', 'Offline Question Lebel', $off_line_question_lebel_id);         
            ActivityLog::create_activity_log('delete', 'Exam Question', '-100');         

        
          DB::commit();

          Session::flash('success',trans('flash.DeletedSuccessfully'));
          return back();
       

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
      

  }

  public function removeExamQuestionSl(Request $request,$off_line_question_sl_id)
  {
      
      $per_info=OfflineQuestionSerial::find($off_line_question_sl_id);
      DB::beginTransaction();
      try {

            DB::statement("DELETE t1.*,t2.*,t3.* FROM adm_off_line_question_sl as t1 join `adm_off_line_question_lebel` as t2 on t1.off_line_question_sl_id = t2.off_line_question_sl_id
            JOIN adm_tran_examination_question as t3 on t2.off_line_question_lebel_id = t3.off_line_question_lebel_id
            where t1.off_line_question_sl_id =$off_line_question_sl_id");

            ActivityLog::create_activity_log('delete', 'Offline Question Serial', $off_line_question_sl_id);
            ActivityLog::create_activity_log('delete', 'Exam Question', '-100');         
            ActivityLog::create_activity_log('delete', 'Offline Question Lebel', '-100');         
        
          DB::commit();

            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return back();
       

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
      

      
      

  }

  public function assignExamTeacherStudent(Request $request,$examination_id)
  {
    if($request->isMethod('post')) 
    {
      $validator = Validator::make($request->all(), [
        'assigned_teacher_student' => 'required',
      ]);

      $assigned_teacher_student_array = $request->input('assigned_teacher_student');


      $total_assign_student = AssignExamStudentModel::where('examination_id',$examination_id)
        ->join('users', 'adm_tran_assign_exam_student.student_id', '=', 'users.id')
        ->where('users.user_type', 's')
        ->count();

      $teacher_student_intrgrate = array_sum($assigned_teacher_student_array);

      $validator->after(function ($validator) use($total_assign_student,$teacher_student_intrgrate)
      {
        if($total_assign_student < $teacher_student_intrgrate)
        {
          $validator->errors()->add('student_count', 'Mismatch ! Your Integrate Learner Not Matching on count of Assigned Learner');   
        }
         
      });

    
      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {

          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }

    
      DB::beginTransaction();
      try{

          /*Delete previous Assign Student*/
          $AssignExamTeacherStudentDelete = AssignExamTeacherStudentModel::where('examination_id',$examination_id)->delete();
          ActivityLog::create_activity_log('delete', 'Assign Exam Teacher Student', '-100');         

          /*Retrive Assign Student*/
          $assign_student_list = AssignExamStudentModel::where('examination_id',$examination_id)->select('assign_exam_student_id')->get()->toArray();

          $assign_student_list_key = array_keys($assign_student_list);

          //dd($request->input());

          foreach ($assigned_teacher_student_array as $key => $value) {
            $value = $value ? $value : 0;
            
            for($i=0;$i<$value;$i++)
            {

              $current_key = reset($assign_student_list_key);
              $current_student_value = $assign_student_list[$current_key];
              $saveData[] = [
                'examination_id'=>$examination_id,
                'assign_exam_teacher__id'=>$key,
                'assign_exam_student_id'=>$current_student_value['assign_exam_student_id'],
                'client_id'=>Auth::User()->client_id,
                'created_by'=>Auth::User()->id,
              ];
            
              unset($assign_student_list[$current_key]);
              $assign_student_list_key = array_keys($assign_student_list);
            }
          }

          $isInsert = AssignExamTeacherStudentModel::insert($saveData);

          if($isInsert)
          {
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher Student', '-100');         
            DB::commit();

            if($request->ajax())
            {
              return true;
            }
            else
            {
              //Session::flash('success',trans('flash.AddedSuccessfully'));

              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Teacher')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.Teacher')]));

              return redirect(Route('exam_setup'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
          }
      }
      catch(\Throwable  $e){ 
        DB::rollback();
 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
      }

    }
    else
    {
      Session::flash('error',trans('flash.AddErorr'));
      return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
    }
  }

  public function assignTeacherExamDetails(Request $request,$assign_exam_teacher_id)
  {
    $this->data['primary_info']=$primary_info = AssignExamTeacherModel::where('assign_exam_teacher_id',$assign_exam_teacher_id)->first();
    // dd($this->data['primary_info']);


    $this->data['instruction_info'] = AssignExamTeacherModel::getExamTeacherStudentCount($primary_info->examination_id,$primary_info->assign_exam_teacher_id);
    // dd($this->data['instruction_info']);




    if($request->isMethod('post')) {

      if($request->input('submit') == 'delete')
      {
        $validator = Validator::make($request->all(), [
    
        'assign_exam_teacher_student_id'=>'required'
      ]);
      }
      else
      {
        $validator = Validator::make($request->all(), [
        //'batch' => 'required',
        'assign_exam_student_id' => 'required',
        
      ]);

      }

      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
      
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
        }
      }

      
     
      try {


        $saveData = array();
        $insertId = 0;
        $is_delete = 0;
        $is_insert = 0;

        //$batch_array = $request->input('batch');
        $assign_exam_teacher_student_id_array = $request->input('assign_exam_teacher_student_id');
        $assign_exam_student_id_array = $request->input('assign_exam_student_id');
        DB::beginTransaction();
        $saveData = array();


        if($request->input('submit') == 'delete')
        {

            foreach ($assign_exam_teacher_student_id_array as $key => $value) {

            $deleteData = [
            
            
            'assign_exam_teacher_student_id'=>$value,
            
            ];
            $is_delete = AssignExamTeacherStudentModel::where($deleteData)->delete();
            ActivityLog::create_activity_log('delete', 'Assign Exam Teacher Student', $value);         
          }

             

        }
        else
        {

          foreach ($assign_exam_student_id_array as $key => $value) {

            $saveData[] = [
            'examination_id'=>$primary_info->examination_id,
            'assign_exam_teacher__id'=>$assign_exam_teacher_id,
            'assign_exam_student_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];
          }    

     

          if(!empty($saveData))
          {
            $insertId = AssignExamTeacherStudentModel::insert($saveData); 
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher Student', '-100');         
          }
        }

        



        if($insertId||$is_delete)
        {


         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {
          Session::flash('success',trans('flash.AddedSuccessfully'));
          return redirect(Route('exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
     
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
      }
    }



    $examinations = new User;
    $examinations = $examinations->join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id');
    $examinations = $examinations->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id');

    $examinations = $examinations->join('adm_tran_examination as e','e.examination_id','aets.examination_id');
    $examinations = $examinations->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id');
    $examinations = $examinations->join('users as u_student','u_student.id','aes.student_id');

    $examinations = $examinations->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
      $join->on('elps.examination_id', '=', 'aes.examination_id')
           ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
           ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
           ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
    });

    $examinations = $examinations->where('aet.teacher_id',$primary_info->teacher_id);
    $examinations = $examinations->where('e.examination_id',$primary_info->examination_id);
    $examinations = $examinations->where('u_student.role',2);
   
    $examinations = $examinations->select('aets.assign_exam_teacher_student_id' ,'e.name','u_student.fname','u_student.lname','elps.end_time','aets.paper_checking_status','aes.start_time')->get();

    $this->data['student_info'] = $examinations;


		$this->data['is_new'] = AssignExamTeacherStudentModel::where('examination_id',$primary_info->examination_id)->count() ? 'assing' : 'new';

    $this->data['instruction_info'] = AssignExamTeacherModel::where('assign_exam_teacher_id', $assign_exam_teacher_id)->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')->first();





		$this->data['dt_ajax_url'] = route('exam_setup.assignTeacherExamDetailsAjax',$assign_exam_teacher_id);
		$this->data['dt_ajax_url_new'] = route('exam_setup.newassignTeacherExamDetailsAjax',$primary_info->examination_id);

    return view(view_admin.'.exam_setup.view_teacher_student',$this->data);
    
  }

  public function assignTeacherExamDetailsAjax(Request $request,$assign_exam_teacher_id)
  {


    if($request->ajax()) {

      $questions = new ExaminationModel;

      $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');
      $questions = $questions->Join('users as u','u.id','aes.student_id');

      //$questions = $questions->Join('adm_tran_assign_exam_teacher as aet','u.id','aet.teacher_id');


      $questions = $questions->Join('adm_tran_assign_exam_teacher_student as aets','aes.assign_exam_student_id','aets.assign_exam_student_id');


      $questions = $questions->where('aets.assign_exam_teacher__id',$assign_exam_teacher_id);
   

      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile,aets.assign_exam_teacher_student_id")->get();


      

      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_teacher_student_id[]" value="'.$row->assign_exam_teacher_student_id.'">';


                    
                    return $btn;
                })
              
              ->rawColumns(['checkbox'])
              ->make(true);

      

      

     return response()->json($records);
    }


  }

  public function newassignTeacherExamDetailsAjax(Request $request,$examination_id)
  {



  	
    if($request->ajax()) {

      $questions = new ExaminationModel;

      $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');
      $questions = $questions->Join('users as u','u.id','aes.student_id');

      //$questions = $questions->Join('adm_tran_assign_exam_teacher as aet','u.id','aet.teacher_id');


      $questions = $questions->LeftJoin('adm_tran_assign_exam_teacher_student as aets','aes.assign_exam_student_id','aets.assign_exam_student_id');


      $questions = $questions->where('aes.examination_id',$examination_id);
      $questions = $questions->whereNull('aets.assign_exam_student_id');

   

      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile,aes.assign_exam_student_id")->get();


      

      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';


                    
                    return $btn;
                })
              
              ->rawColumns(['checkbox'])
              ->make(true);

      

      

     return response()->json($records);
    }

  }
  
  public function questionPaperTemplate(Request $request,$examination_id)
  {
    echo 'Question Paper';
  }


  public function create_offline_questionPaper(Request $request){
    if($request->isMethod('post')) {

      $validator = Validator::make($request->all(), [
        //'sl_no' => 'required',
      ]);
      
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }
            
      DB::beginTransaction();
      try {
          $examination_id = $request->examination_id;
          $examination_configuration_details_id = $request->examination_configuration_details_id;
          $inputData=[
            'sl_no'=> $request->sl_no,
            'question_sl_txt'=> $request->question_sl_txt,
            'marks_division'=> $request->marks_division,
            'total_marks'=> $request->total_marks,
            'examination_id'=> $request->examination_id,
            'examination_configuration_details_id'=> $request->examination_configuration_details_id,
            'created_by'=>Auth::User()->id
          ];
          $questionSl = OfflineQuestionSerial::insertGetId($inputData);

        if($questionSl)
        {
          ActivityLog::create_activity_log('create', 'Offline Question Serial', $questionSl);         
          $inputLableData = [
            'off_line_question_sl_id' => $questionSl,
            'lebel_order_no' => $request->lebel_order_no,
            'lebel_txt' => $request->lebel_txt,
            'marks_division' =>$request->lable_marks_division,
           'total_marks' => $request->lable_total_marks,
            'created_by' => Auth::User()->id
          ];
          $questionLable = OfflineQuestionLebel::insertGetId($inputLableData);
          if($questionLable){
            ActivityLog::create_activity_log('create', 'Offline Question Lebel', $questionLable);         
            DB::commit();
            $url = route('exam_setup.assignQuestionSelectionOffline', [$examination_id,$examination_configuration_details_id,$questionSl,$questionLable]);
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>"Offline Question Paper"]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>"Offline Question Paper"]), 'next_url' => $url]);
          } else {
            return response()->json(['errors' => "Some error occurred. Please try again!"]);
          }
        }
        else
        {
          return response()->json(['errors' => "Some error occurred. Please try again!"]);
        }

      }
      catch(\Throwable  $e){ 
        dd($e);

        
        DB::rollback(); 
        return response()->json(['errors' => "Some error occurred. Please try again!"]);
      }

    }
  }

  public function assignQuestionSelectionOffline(Request $request,$examination_id,$examination_configuration_details_id=null,$sl_id,$lable_id=null,$type=null){

     

      $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->find($examination_id);
      $examination_configuration_id = $this->data['per_info']->examination_configuration_id;

      if($request->ajax()) 
      {
        
        if($type == 'new')
        {

          $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();

          $marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : 100;
          $questions = new QuestionModel;
          if($request->input('library_id'))
          {
            $library_id = $request->input('library_id');
            $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
              $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

            });
          }
          $questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
          $examination_configuration_id = $examination_configuration_details->examination_configuration_id;
          /*$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
            $join->on('ec.examination_name_id','tqt.examination_name_id')
            ->where('ec.examination_configuration_id',$examination_configuration_id);
          });*/

          if($examination_configuration_details->course_id)
          {

            $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
              $join->on('ecd.course_id','tqt.courses_id')
              ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
            });
          }

          $questions = $questions->leftJoin('adm_mst_question_type_label as qutype','qutype.question_type_label_id','adm_tran_question.question_type_label_id');

          $questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
          $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
          });
          $questions = $questions->whereNull('eq.question_id');
          $questions = $questions->where('qutype.name','!=','Survey');

          $questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);
          if($request->input('marks'))
          {
            $questions = $questions->where('tqt.marks',$request->input('marks'));
          }
          if($request->input('question_difficulty_id'))
          {
            $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
          }
          if($request->input('course_id') && $request->input('term_id'))
          {
            $course_id = Course::where('term_id',$request->input('term_id'))
              ->where('mst_courses_id',$request->input('course_id'))->first()->id;
            $questions = $questions->where('tqt.courses_id',$course_id);
          }
          if($request->input('examination_name_id'))
          {
            $questions = $questions->where('tqt.examination_name_id',$request->input('examination_name_id'));
          }
          if($request->input('question_type_id'))
          {
            $questions = $questions->where('adm_tran_question.question_type_label_id',$request->input('question_type_id'));
          }
          /*question label checking*/
          if($request->input('label0'))
          {
            $questions =$questions->where('tqt.label-0',$request->input('label0'));
          }
          if($request->input('label1'))
          {
            $questions =$questions->where('tqt.label-1',$request->input('label1'));
          }
          if($request->input('label2'))
          {
            $questions =$questions->where('tqt.label-2',$request->input('label2'));
          }
          if($request->input('label3'))
          {
            $questions =$questions->where('tqt.label-3',$request->input('label3'));
          }
          if($request->input('label4'))
          {
            $questions =$questions->where('tqt.label-4',$request->input('label4'));
          }
          if($request->input('label5'))
          {
            $questions =$questions->where('tqt.label-5',$request->input('label5'));
          }
          if($request->input('label6'))
          {
            $questions =$questions->where('tqt.label-6',$request->input('label6'));
          }
          if($request->input('label7'))
          {
            $questions =$questions->where('tqt.label-7',$request->input('label7'));
          }
          $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks');         

          return DataTables::of($programs)
            
                    ->addColumn('marks', function($row){
                        $btn = '<input type="text" class="form-control weitage_'.$row->question_id.'" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';
                        return $btn;
                    })
                  ->addColumn('question', function($row){
                        $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';                        
                        return $btn;
                    })
                  ->addColumn('action', function($row){
                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
                                  <div class="dropdown-divider"></div>

                                  <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>

                                
                                </div>
                              </div>';
                      
                      return $btn;
                  })
                  ->rawColumns(['action','question','marks'])
                  ->make(true);
        }
        else
        {
          $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
          $questions = new QuestionModel;
          if($request->input('library_id'))
          {
            $library_id = $request->input('library_id');
            $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
              $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

            });
          }
          $questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
          $questions = $questions->leftJoin('courses as c','c.id','tqt.courses_id');

          $examination_configuration_id = $examination_configuration_details->examination_configuration_id;
          if($examination_configuration_details->course_id)
          {
            $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
                                          $join->on('ecd.course_id','tqt.courses_id')
                                          ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
                                        })
                                        ->join('courses as c', 'c.id', '=', 'ecd.course_id');
          }
          /*
          $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
            $join->on('ec.examination_name_id','tqt.examination_name_id')
            ->where('ec.examination_configuration_id',$examination_configuration_id);
          });
          */
          $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');
            $questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
            $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
          });
          $questions = $questions->whereNotNull('eq.question_id');
          $questions = $questions->where('qutype.name','!=','Survey');

          $questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);

          //$questions = $questions->where('eq.examination_configuration_details_id',$examination_configuration_details_id);
          if($request->input('marks'))
          {
            $questions = $questions->where('tqt.marks',$request->input('marks'));
          }
          if($request->input('question_difficulty_id'))
          {
            $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
          }

          if($request->term_id)
          {
            $questions =$questions->where('c.term_id',$request->term_id);
          }
          if($request->input('course_id'))
          {
            $questions = $questions->where('c.mst_courses_id',$request->input('course_id'));
          }
          if($request->input('examination_name_id'))
				{
				  $questions = $questions->where('tqt.examination_name_id',$request->input('examination_name_id'));
				}
          if($request->input('question_type_id'))
          {
            $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
          }
          /*question label checking*/
          if($request->input('label0'))
          {
            $questions =$questions->where('tqt.label-0',$request->input('label0'));
          }
          if($request->input('label1'))
          {
            $questions =$questions->where('tqt.label-1',$request->input('label1'));
          }
          if($request->input('label2'))
          {
            $questions =$questions->where('tqt.label-2',$request->input('label2'));
          }
          if($request->input('label3'))
          {
            $questions =$questions->where('tqt.label-3',$request->input('label3'));
          }
          if($request->input('label4'))
          {
            $questions =$questions->where('tqt.label-4',$request->input('label4'));
          }
          if($request->input('label5'))
          {
            $questions =$questions->where('tqt.label-5',$request->input('label5'));
          }
          if($request->input('label6'))
          {
            $questions =$questions->where('tqt.label-6',$request->input('label6'));
          }
          if($request->input('label7'))
          {
            $questions =$questions->where('tqt.label-7',$request->input('label7'));
          }


          if(!empty($parentChildAccount))
          {
            $questions = $questions->whereIn('c.academic_struct_id',$parentChildAccount);
          }

          $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks')->get();

          if($request->search['value'])
          {
            $programs = $programs->Where('adm_tran_question.question_txt', 'like', '%' . $request->search['value'] . '%');
          }

          if ($request->input('search.value')) {
            $programs = $programs->get();
          }
          // $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if(eq.weightage,eq.weightage,tqt.marks) as marks,eq.examination_question_id')->get();       

          return DataTables::of($programs)
                    ->addIndexColumn()
                    ->addColumn('checkbox', function($row){
                          $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';                        
                          return $btn;
                      })
                    
                    ->addColumn('question', function($row){
                          $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';                        
                          return $btn;
                      })
                    ->addColumn('action', function($row){
                        $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
                                    <div class="dropdown-divider"></div>


                                    <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>

                                    
                                    <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.$row->examination_question_id.'" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
                                    '.csrf_field().'
                                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                                    </form>
                                  </div>
                                </div>';

                        
                        return $btn;
                    })
                    ->rawColumns(['action','checkbox','question'])
                    ->make(true);

        } 
        return response()->json($records);
      }      

      $this->data['examination_configuration'] = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();


      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
      $this->data['course_list'] = Course::getInfo();
      $this->data['library_list']=LibraryModel::getSelectOption();

      $this->data['examinations_list'] = ExaminationNameModel::getClientExaminationNameActive();








      $this->data['term_list'] = Terms::getClientTerms();
      $this->data['programs'] = ProgramModel::getClientProgram();

      $this->data['title']="Create new question paper";
      
      $this->data['exam_type'] = $this->data['per_info']->exam_type;
      $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

      $this->data['exam_type_text'] = __('adminstaticword.exam');

      if($this->data['per_info']->exam_type == 'q') {
        $this->data['exam_type_text'] = __('adminstaticword.Quiz');
      } else if($this->data['per_info']->exam_type == 'a') {
        $this->data['exam_type_text'] = __('adminstaticword.Assignment');
      }

      $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();

      $this->data['examination_configuration_details_get'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

      if($examination_configuration_details_id == null)
      {
        $examination_configuration_details_id=$this->data['examination_configuration_details']->examination_configuration_details_id;
      }

      $this->data['examination_configuration_details_id']=$examination_configuration_details_id;
      $this->data['group_question'] = ExaminationConfigurationDetailsModel::getGroupQuestion($this->data['per_info']->exam_configuration_id,$examination_id);

      //dd( count($this->data['group_question'][$this->data['examination_configuration_details_id']]));
      $this->data['active'] = count($this->data['group_question'][$this->data['examination_configuration_details_id']]) ? 'assing' : 'new';
      $this->data['dt_ajax_url'] = route('exam_setup.assignQuestionSelectionOffline',[$examination_id,$examination_configuration_details_id,$sl_id,$lable_id, 'assing']);
      $this->data['dt_ajax_url_new'] = route('exam_setup.assignQuestionSelectionOffline',[$examination_id,$examination_configuration_details_id,$sl_id,$lable_id,'new']);

      // For Offline Exam Paper Create //
      $this->data['examination_id'] = $examination_id;
      $this->data['sl_id'] = $sl_id;
      $this->data['lable_id'] = $lable_id;
      $question_level = OfflineQuestionLebel::where('off_line_question_lebel_id', $lable_id)->select('lebel_txt')->first();
      $this->data['question_lebel'] = strip_tags($question_level->lebel_txt);

      $this->data['offline_question_url'] = route('exam_setup.assignOfflineQuestion');
      
      return view(view_admin.'.exam_setup.question_selection_offline', $this->data);
    }


  public function QuestionLebelCreate(Request $request)
	{
		
		if($request->isMethod('post')) { 
			
			$rule  =  array(
				'add_on_opt' => 'required',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'add_on_opt'        		    => $request->add_on_opt,
						'off_line_question_sl_id' 	=> $request->sl_id,
						'lebel_order_no' 	          => $request->lebel_order_no,
						'lebel_txt'			            => $request->lebel_txt,
						'marks_division' 					  => $request->marks_division,
						'total_marks' 						  => $request->total_marks,
						'created_by'					      => Auth::User()->id	
					);
          
          $examination_id = $request->exam_id;
          $sl_id = $request->sl_id;
          $examination_configuration_details_id = $request->exam_detail_id;

					$leble = OfflineQuestionLebel::insertGetId($input);

          $url = route('exam_setup.assignQuestionSelectionOffline', [$examination_id,$examination_configuration_details_id,$sl_id,$leble]);
          ActivityLog::create_activity_log('create', 'Offline Question Lebel', $leble);         
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>"Offline Question Paper"]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>"Offline Question Paper"]), 'next_url' => $url]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
      $this->data[] = '';
			$formHtml = view(view_admin.'.exam_setup.offline_exam_lable_form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('exam_setup.QuestionLebelCreate')]);
		}
	}

  public function assignOfflineQuestion(Request $request){
      //dd($request->all());
      $rule  =  array(
				//'sl_no' => 'required',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$input = array(
						'examination_configuration_details_id'  => $request->exam_conf_details_id,
						'examination_id' 	                      => $request->exam_id,
						'off_line_question_lebel_id'            => $request->lable_id,
						'off_line_question_sl'			            => $request->sl_no,
						'question_id' 					                => $request->question_id,
						'weightage' 						                => $request->weitage,
						'created_by'					                  => Auth::User()->id	
					);
          
          $examination_id = $request->exam_id;
          $sl_id = $request->sl_id;
          $examination_configuration_details_id = $request->exam_detail_id;
          $ExaminationQuestionId = ExaminationQuestionModel::insertGetId($input);
          ActivityLog::create_activity_log('create', 'Exam Question', $ExaminationQuestionId);         					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>"Assign Offline Question"]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>"Offline Question Assigned Successfully"])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
    
  }

  public function changeOfflinePaperStatus(Request $request,$examination_id,$status,$approve_status = null)
  {
    $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
    //dd($loginrole);
    $next_action_role = RoleModel::where('dependent_role_id',$loginrole->id)->first();

    $data_set['off_line_examination_paper_status'] = $status;
    $data_set['approver_id'] = $loginrole->id;
    $data_set['approver_status'] =$approve_status;

    if($approve_status != null && $approve_status == "fp"){
      $data_set['examination_step_complete'] = 'on';
      $data_set['is_examination_paper_generate'] = 'on';
    }

    if($approve_status == 'n'){
      $data_set['approver_id'] = null;
    } 
    ExaminationModel::where('examination_id',$examination_id)->update($data_set);
    ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
    Session::flash('success',"Your modefication complete");

    $is_schedule_exam = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('ec.examination_schedule_id','examination_schedule_details_id')->where('adm_tran_examination.examination_id',$examination_id)->first();
    if($is_schedule_exam->examination_schedule_id != null){
      return redirect(Route('schedule_exam_setup.schedule_details_wise_paper', $is_schedule_exam->examination_schedule_details_id));
    } else {
      return redirect(Route('exam_setup'));
    }
  }

  public function attendance_in_centre(Request $request,$examination_id)
  {
    if($request->isMethod('post')) {
      try {
        if(!empty($request->assign_exam_student_id) && count($request->assign_exam_student_id)>0)
        {
          DB::beginTransaction();
          foreach($request->assign_exam_student_id as $assign_exam_student_id)
          {
            $assignExamStudent = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
            AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update(['attendence_status_in_centre'=>'p']);
            StudentExaminationModel::init_student_exam($assignExamStudent->student_id,$examination_id);
          }
          ActivityLog::create_activity_log('create', 'Student Exam', '-100');         
          ActivityLog::create_activity_log('create', 'Assign Exam Student', '-100');                   
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.attendance_in_centre')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>'Students'])]);
        }
        else
        {
          return \Response::json(['errors'=>'Please check atleast one learner']);
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['assigned_students'] = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'i',$section_id='',$section_id_two='',$section_id_three='');
      $formHtml = view(view_admin.'.exam_setup.student_attendance_in_center', $this->data)->render();;
      return \Response::json(['html'=>$formHtml, 'action'=>route('exam_setup.AttendanceInCenter',$examination_id)]);
    }
    
  }

  public function remove_attendance_in_centre(Request $request,$examination_id)
  {
    $assigned_students = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'p',$section_id='',$section_id_two='',$section_id_three='');
    if($request->isMethod('post')) {
      try {
        DB::beginTransaction();
        $counter = 0;
        foreach($assigned_students as $assigned_student)
        {
          if(empty($request->assign_exam_student_id) || !in_array($assigned_student->assign_exam_student_id,$request->assign_exam_student_id))
          {
            $counter++;
            AssignExamStudentModel::where('assign_exam_student_id',$assigned_student->assign_exam_student_id)->update(['attendence_status_in_centre'=>'i']);
            ActivityLog::create_activity_log('update', 'Assign Exam Student', $assigned_student->assign_exam_student_id);         
          }
        }
        DB::commit();
        if($counter>0) {
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.attendance_in_centre')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'Students'])]);
        } else {
          return \Response::json(['errors'=>'Please uncheck atleast one learner']);
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
      $this->data['assigned_students'] = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'p',$section_id='',$section_id_two='',$section_id_three='');
      $formHtml = view(view_admin.'.exam_setup.student_attendance_in_center', $this->data)->render();;
      return \Response::json(['html'=>$formHtml, 'action'=>route('exam_setup.RemoveAttendanceInCenter',$examination_id)]);
    }
    
  }

  


  public function proctoring_list(Request $request)
  {

    // if(!permissionCheck(['exam_setup','All Permission'])){
    //   return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    // }

    if ($request->ajax()) {

      //dd('123');
      
      $current_datetime = date('Y-m-d H:i:s');
      $examType = $request->exam_type;
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users','users.id','aet.teacher_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                                        $join->on('elps.examination_id', '=', 'aes.examination_id')
                                
                                             ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                                
                                             ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                                
                                             ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                                
                                      })
                                      ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes1',function($join){
                                        $join->on('aes1.examination_id','adm_tran_examination.examination_id')
                                        ->on('users.id','aes1.student_id')
                                        //->where('users.user_type','s')
                                        ->whereNotNull('aes1.start_time');
                                      })
                                      ->leftJoin('adm_tran_question as q',function($join){
                                        $join->on('q.question_id','eq.question_id')
                                        ->where('q.question_type_id',6);
                                      })
                                      ->groupBy('adm_tran_examination.examination_id')
                                      ->where('adm_tran_examination.exam_type',$examType)

                                      ->where('ec.examination_schedule_id',null)
                                      ->where('ec.examination_schedule_details_id',null)

                                      ->where('adm_tran_examination.is_proctoring_exam','y')

                                      ->where('adm_tran_examination.client_id',Auth::User()->client_id);

                                      if(Auth::User()->user_type != 'c' &&  RoleModel::where('name',Auth::User()->last_login_role)->first()->show_partial_data == 'y')
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.created_by',Auth::User()->id);
                                      }

                                      if($request->exam_name)
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.name','like','%'.$request->exam_name.'%')
                                        ->whereNotNull('adm_tran_examination.name');
                                      }



                                      if($request->status){
                                        if($request->status == 'on') {

                                          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','on');
                                        } else {
                                          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','off');
                                        }
                                      }

                                      if($request->sort_by){
                                        if($request->sort_by == 'date_asc') {
                                          $examinations = $examinations->orderBy('elps.start_time', 'asc');
                                        } else if($request->sort_by == 'date_dsc') {
                                          $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                        } else {
                                          $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                        }
                                      }
                                      else
                                      {
                                        $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                      }


                                      $examinations = $examinations->select('adm_tran_examination.*')
                                      ->selectRaw('ec.is_nat_exam_format, CASE WHEN elps.end_time < NOW() THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete, CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
                                      ->get();

  
        if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission'])){
          $off_line_paper_reviewer = true;
        } else{
          $off_line_paper_reviewer = false;
        }

        if(permissionCheck(['exam_setup.off_line_paper_delete','All Permission'])){
          $off_line_paper_delete = true;
        } else{
          $off_line_paper_delete = false;
        }

        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $duration = !empty($row->duration) ? (int)$row->duration.' Mins' : '--';
                $btn = '<div>'.$row->name.'</div><small class="text-muted">'.__('adminstaticword.Duration').': '.$duration.'</div>';
                return $btn;
              })
              ->addColumn('assign_student', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                if($row->is_examination_paper_generate == 'on') {
                  //$btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
                  $btn = ($row->total_student ? '<a href="#"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
                }
                return $btn;
              })
              ->addColumn('schedule_exam', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                if($row->total_student) {
                  $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              ->addColumn('assign_teacher', function($row){

                $btn = '';
                if($row->des_question)
                {

                  $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                  if($row->total_student && $row->start_time && $row->end_at) {
                  $btn = ($row->total_teacher ? '<a href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</a>');
                  }


                }
          
                return $btn;
              })
              ->addColumn('action', function($row) use($off_line_paper_reviewer, $off_line_paper_delete){

                if($row->exam_method == 'off')
                {

                  $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                  ';

                  if($off_line_paper_reviewer)
                  {

                    if($row->off_line_examination_paper_status == 'c')
                    {
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'rp']).'" class="text-primary dropdown-item">Select for Print Varification </a>'; 
                    }
                    else if($row->off_line_examination_paper_status == 'rp')
                    {
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'wp']).'" class="text-primary dropdown-item">Complete To Print Varification</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 


                      if($row->is_nat_exam_format == "y"){
                        
                        // PDF //
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',1]).'" class="text-primary dropdown-item">Download PDF Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',2]).'" class="text-primary dropdown-item">Download PDF Question Paper-2</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',3]).'" class="text-primary dropdown-item">Download PDF Question Paper-3</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',4]).'" class="text-primary dropdown-item">Download PDF Question Paper-4</a>';  

                        // DOC // 

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',1]).'" class="text-primary dropdown-item">Download DOC Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',2]).'" class="text-primary dropdown-item">Download DOC Question Paper-2 </a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',3]).'" class="text-primary dropdown-item">Download DOC Question Paper-3</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',4]).'" class="text-primary dropdown-item">Download DOC Question Paper-4</a>';

                      }
                      else
                      {
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">Download PDF Question Paper</a>';  

                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc']).'" class="text-primary dropdown-item">Download DOC Question Paper</a>';
                      }

                    }
                    else if($row->off_line_examination_paper_status == 'wp')
                    {

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'p']).'" class="text-primary dropdown-item">Print Complete</a>'; 

                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'i']).'" class="text-primary dropdown-item">Re-Allocate Creater</a>'; 
                    }

                  }
                  else
                  {
                     $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">View Question Paper</a>';
                  }

                  if($off_line_paper_delete)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.delete",$row->examination_id).'" method="post">
                    '.csrf_field().'
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>';
                  }

                   $btn .=   '</div>
                          </div>';

                  if($row->off_line_examination_paper_status == 'i')
                  {
                    $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  else
                  {
                    if($off_line_paper_delete)
                    {
                      $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                  }

                  return $btn;
                }
                else
                {



                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                              <form class="pre-process-examination" name="pre_process_examination" method="post" action="'.route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">
                                '.csrf_field().'
                                <button type="submit" name="processed_examination" class="text-primary dropdown-item">Start Exam</button>
                              </form>';

                  if($row->assigned_start_time && $row->assigned_end_time==NULL)
                  {
                    $btn .= '<div class="dropdown-divider"></div><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="text-primary dropdown-item">Resume Exam</button></form>';
                  }

                  if($row->require_attendance_in_centre=='y')
                  {
                    $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.AttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.attendance_in_centre").'">'.__("adminstaticword.attendance_in_centre").'</a>';
                    $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.RemoveAttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'">'.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'</a>';
                  }

                  if($row->exam_method == 'on')
                  {

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="text-primary dropdown-item">Questions Details</a>';

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'wa']).'" class="text-primary dropdown-item">Answer Paper</a>'; 

                  }
                  else
                  {
                  
                      if($row->is_nat_exam_format == "y"){
                        
                        // PDF //
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',1]).'" class="text-primary dropdown-item">Download PDF Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',2]).'" class="text-primary dropdown-item">Download PDF Question Paper-2</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',3]).'" class="text-primary dropdown-item">Download PDF Question Paper-3</a>';  
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',4]).'" class="text-primary dropdown-item">Download PDF Question Paper-4</a>';  

                        // DOC // 

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',1]).'" class="text-primary dropdown-item">Download DOC Question Paper-1</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',2]).'" class="text-primary dropdown-item">Download DOC Question Paper-2</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',3]).'" class="text-primary dropdown-item">Download DOC Question Paper-3</a>';
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',4]).'" class="text-primary dropdown-item">Download DOC Question Paper-4</a>';

                      } else {
                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">Download PDF Question Paper</a>';  

                        $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc']).'" class="text-primary dropdown-item">Download DOC Question Paper</a>';
                      }

                  }               

   
                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.adminResult",$row->examination_id).'" class="text-primary dropdown-item">Learner Result</a>';                    
                  


                           
                  if(5 == 6)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.delete",$row->examination_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                  }
                  if($row->result_publish_type=='ba' && $row->result_process_status!='c')
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("exam_setup.resultProcess",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><button type="submit" class="dropdown-item text-warning">Result Process</button></a>';
                  }




                  $btn .=   '</div>
                          </div>';
                  if($row->total_student_give_exam == 0)
                  {
                    $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  return $btn;

                }


              })
              ->rawColumns(['name','assign_student','schedule_exam','assign_teacher','action'])
              ->make(true);
    } else {
      $this->data['order'] =  0;
    //  $this->data['dt_ajax_url'] = route('exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.proctoring_list.index',$this->data);
    }
    
  }

  public function proctoring_action_value(Request $request)
  {
    if($request->ajax()) {
      try {
          sleep(1);
          $proctoring_action_value = ProctoringActionValueModel::where('proc_mst_action.client_id', '=' , Auth::User()->client_id);
          $proctoring_action_value =$proctoring_action_value->get();
          return DataTables::of($proctoring_action_value)
            ->addIndexColumn()
            ->addColumn('is_need_to_process', function($row){

              if($row->is_need_to_process == 'y')
              {
                $is_need_to_process = '<span class="badge  bg-label-success">YES</span>';
              }
              else
              {
                $is_need_to_process = '<span class="badge  bg-label-danger">NO</span>';
              }
              


              return $is_need_to_process;
            })
            ->addColumn('action', function($row){
              $btn = '';
            //  if(permissionCheck(['terms_update','terms_delete','All Permission'])) {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';
                       //   if(permissionCheck(['terms_update','All Permission'])){
                         //   $btn .= '<a href="javascript:;" class="dropdown-item change-admission" data-id="'.$row->term_id.'" data-action="'.route('terms.change_admission').'" data-inverse-status="'.($row->is_admission=='n' ? "y" : "n").'">'.($row->is_admission=='n' ? "Set for Admission" : "Set for Admission").'</a>';
                         //   $btn .= '<div class="dropdown-divider"></div>';
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->action_id.'" data-action="'.route('proctoring.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';

                           $btn .= '<div class="dropdown-divider"></div>';
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status-need-to-process" data-id="'.$row->action_id.'" data-action="'.route('proctoring.change_status_need_to_process').'" data-inverse-status="'.($row->is_need_to_process=='n' ? "y" : "n").'">'.($row->is_need_to_process=='n' ? "Set as need to process" : "Cancel need to process").'</a>';
                       //   }

                         // $btn .= '<div class="dropdown-divider"></div>';
                      //    $btn .= '<a href="'.route('terms.autoAssignActiveCourse',$row->term_id).'" class="dropdown-item auto-assign-active-course1" data-id="'.$row->term_id.'" data-action="'.route('terms.autoAssignActiveCourse',$row->term_id).'">Auto Assign Active Course</a>';
                          //$btn .= '<div class="dropdown-divider"></div>';


                       //   if(permissionCheck(['terms_delete','All Permission'])){
                            $btn .= '<div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->action_id.'" data-title="'.$row->value.'" action="'.route("proctoring.action_value_delete",$row->action_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>';
                        //  }
                $btn .= '</div>
                        </div>';
             //   if(permissionCheck(['terms_update','All Permission'])){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("proctoring.proctoring_update",$row->action_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Term').'"><i class="text-primary ti ti-pencil"></i></a>';
              //  }
            //  }
              return $btn;
            })
            ->rawColumns(['action','is_need_to_process'])
            ->make(true);

      }
      //catch exception
      catch(Exception $e) {
        return null;

        //echo 'Message: ' .$e->getMessage();
      }
    } else {
        // if(!permissionCheck(['term_list','All Permission']))
        // {
        //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
        // }
        //$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['proctoring_action_value'] = ProctoringActionValueModel::where('client_id',Auth::user()->client_id)->get();


        return view(view_admin.'.proctoring_list.proctoring_action_value', $this->data);
    }      
  }

  public function action_value_delete(Request $request, $action_id)
  {
    // if(!permissionCheck(['terms_delete','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $data = ProctoringActionValueModel::findOrFail($action_id);
          $old_data = $data;
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Proctoring Action Value', $action_id);         
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Value')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->value])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function change_status(Request $request)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProctoringActionValueModel::where('action_id', $request->id)->firstOrFail();
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Proctoring Action Value', $request->id);         
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Action').' '.__('adminstaticword.Value'),'title'=>$data->value];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
  public function proctoring_create(Request $request)
  {
    // if(!permissionCheck(['terms_create','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) { 
      
      $rule  =  array(
        'value' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {

          $input = array(
            'value'           => $request->value,
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          $insertId = ProctoringActionValueModel::insertGetId($input);
          ActivityLog::create_activity_log('create', 'Proctoring Action Value', $insertId);         

          //$data->save();
          DB::commit();


          
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Action'). ' ' .__('adminstaticword.Value')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->value])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $formHtml = view(view_admin.'.proctoring_list.form')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('proctoring.create')]);
    }
  }

  public function proctoring_update(Request $request, $action_id)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) {
      $rule  =  array(
        'value' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = ProctoringActionValueModel::where('action_id', $action_id)->firstOrFail();
          $input = array(
            'value'               => $request->value,
            'updated_by'          => Auth::User()->id 
          );
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Proctoring Action Value', $action_id);         
          DB::commit();


          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Action'). ' ' .__('adminstaticword.Value')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->value])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $action_id = $action_id;

      $this->data['row'] = ProctoringActionValueModel::findOrFail($action_id);


      $formHtml = view(view_admin.'.proctoring_list.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('proctoring.proctoring_update', $action_id)]);
    }
  }



  public function proctoring_response_value(Request $request)
  {
    if($request->ajax()) {
      try {
          sleep(1);
          $proctoring_response_value = ProctoringResponseValueModel::where('proc_mst_respone_value.client_id', '=' , Auth::User()->client_id);
          $proctoring_response_value =$proctoring_response_value->get();
          if(permissionCheck(['terms_delete','All Permission'])){
            $terms_delete = true;
          } else{
            $terms_delete = false;
          }
          if(permissionCheck(['terms_update','All Permission'])){
            $terms_update = true;
          } else{
            $terms_update = false;
          }
          return DataTables::of($proctoring_response_value)
            ->addIndexColumn()
            ->addColumn('is_need_to_process', function($row) {

              if($row->is_need_to_process == 'y')
              {
                $is_need_to_process = '<span class="badge  bg-label-success">YES</span>';
              }
              else
              {
                $is_need_to_process = '<span class="badge  bg-label-danger">NO</span>';
              }
              


              return $is_need_to_process;
            })
            ->addColumn('action', function($row) use($terms_delete, $terms_update){
              $btn = '';
              if($terms_update || $terms_delete) {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';
                       //   if(permissionCheck(['terms_update','All Permission'])){
                         //   $btn .= '<a href="javascript:;" class="dropdown-item change-admission" data-id="'.$row->term_id.'" data-action="'.route('terms.change_admission').'" data-inverse-status="'.($row->is_admission=='n' ? "y" : "n").'">'.($row->is_admission=='n' ? "Set for Admission" : "Set for Admission").'</a>';
                         //   $btn .= '<div class="dropdown-divider"></div>';
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->respone_value_id.'" data-action="'.route('proctoring.response_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';


                            $btn .= '<div class="dropdown-divider"></div>';
                            $btn .= '<a href="javascript:;" class="dropdown-item response-change-status-need-to-process" data-id="'.$row->respone_value_id.'" data-action="'.route('proctoring.response_change_status_need_to_process').'" data-inverse-status="'.($row->is_need_to_process=='n' ? "y" : "n").'">'.($row->is_need_to_process=='n' ? "Set as need to process" : "Cancel need to process").'</a>';


                       //   }

                         // $btn .= '<div class="dropdown-divider"></div>';
                      //    $btn .= '<a href="'.route('terms.autoAssignActiveCourse',$row->term_id).'" class="dropdown-item auto-assign-active-course1" data-id="'.$row->term_id.'" data-action="'.route('terms.autoAssignActiveCourse',$row->term_id).'">Auto Assign Active Course</a>';
                          //$btn .= '<div class="dropdown-divider"></div>';


                          if($terms_delete){
                            $btn .= '<div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->respone_value_id.'" data-title="'.$row->value.'" action="'.route("proctoring.response_value_delete",$row->respone_value_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>';
                          }
                $btn .= '</div>
                        </div>';
                if($terms_update){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit response-form-open" data-action="'.route("proctoring.proctoring_response_update",$row->respone_value_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Value').'"><i class="text-primary ti ti-pencil"></i></a>';
                }
              }
              return $btn;
            })
            ->rawColumns(['action','is_need_to_process'])
            ->make(true);

      }
      //catch exception
      catch(Exception $e) {
        return null;

        //echo 'Message: ' .$e->getMessage();
      }
    } else {
        // if(!permissionCheck(['term_list','All Permission']))
        // {
        //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
        // }

        $this->data['proctoring_response_value'] = ProctoringResponseValueModel::where('client_id',Auth::user()->client_id)->get();


        return view(view_admin.'.proctoring_list.proctoring_response_value', $this->data);
    }      
  }

  public function response_value_delete(Request $request, $respone_value_id)
  {
    // if(!permissionCheck(['terms_delete','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $data = ProctoringResponseValueModel::findOrFail($respone_value_id);
          $old_data = $data;
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Proctoring Response Value', $respone_value_id);         
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Value')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->value])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function response_change_status(Request $request)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProctoringResponseValueModel::where('respone_value_id', $request->id)->firstOrFail();
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Proctoring Response Value', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Action').' '.__('adminstaticword.Value'),'title'=>$data->value];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function proctoring_response_create(Request $request)
  {
    // if(!permissionCheck(['terms_create','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) { 
      
      $rule  =  array(
        'value' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {

          $input = array(
            'value'           => $request->value,
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          $insertId = ProctoringResponseValueModel::insertGetId($input);
      
          //$data->save();
          ActivityLog::create_activity_log('change status', 'Proctoring Response Value', $insertId);         
          DB::commit();


          
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Response'). ' ' .__('adminstaticword.Value')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->value])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $formHtml = view(view_admin.'.proctoring_list.proctoring_response_form')->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('proctoring.proctoring_response_create')]);
    }
  }

  public function proctoring_response_update(Request $request, $respone_value_id)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) {
      $rule  =  array(
        'value' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = ProctoringResponseValueModel::where('respone_value_id', $respone_value_id)->firstOrFail();
          $input = array(
            'value'               => $request->value,
            'updated_by'          => Auth::User()->id 
          );
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Proctoring Response Value', $respone_value_id);         
          DB::commit();


          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Action'). ' ' .__('adminstaticword.Value')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->value])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

      $this->data['row'] = ProctoringResponseValueModel::findOrFail($respone_value_id);


      $formHtml = view(view_admin.'.proctoring_list.proctoring_response_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('proctoring.proctoring_response_update', $respone_value_id)]);
    }
  }

  public function change_is_proctoring_exam(Request $request)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ExaminationModel::where('examination_id', $request->id)->firstOrFail();
              $data->is_proctoring_exam = $request->status;
              $data->save();
              ActivityLog::create_activity_log('update', 'Exam', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Proctoring').' '.__('adminstaticword.Status'),'title'=>$data->value];
              return response()->json(['success' => ($data->is_proctoring_exam == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function change_status_need_to_process(Request $request)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProctoringActionValueModel::where('action_id', $request->id)->firstOrFail();
              $data->is_need_to_process = $request->status;
              $data->save();
              ActivityLog::create_activity_log('update', 'Proctoring Action Value', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Action').' '.__('adminstaticword.Change'),'title'=>$data->value];
              return response()->json(['success' => ($data->is_need_to_process == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function response_change_status_need_to_process(Request $request)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProctoringResponseValueModel::where('respone_value_id', $request->id)->firstOrFail();
              $data->is_need_to_process = $request->status;
              $data->save();
              ActivityLog::create_activity_log('update', 'Proctoring Response Value', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Action').' '.__('adminstaticword.Status'),'title'=>$data->value];
              return response()->json(['success' => ($data->is_need_to_process == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function student_reset_exam_form(Request $request,$assign_exam_student_id)
  {
    $this->data = [];
    $formHtml = view(view_admin.'.exam.form_reset_exam', $this->data)->render();
  return \Response::json(['html'=>$formHtml, 'action'=>route('exam_setup.student_reset_exam',$assign_exam_student_id)]);
  }


  public function student_reset_exam(Request $request,$assign_exam_student_id)
  {
    $time_minutes = $request->time_elapsed;
    if(isset($time_minutes))
    {
      $seconds = $time_minutes * 60;
      AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
      ->update([
          //'total_time_elapsed' => \DB::raw('time_elapsed'),
          'time_elapsed' => $seconds,
          'end_at' => null
      ]);
      ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);         
      return \Response::json(['status' => 'true', 'success'=> 'Reset Exam', 'success_details'=> 'Exam reset successfully.']);
    }
    else
    {
      return \Response::json(['errors'=>'Something went wrong! Please try again.']);
    }
  }

  public function remove_attendance_in_centre_new(Request $request,$examination_id)
  {
    
    if($request->isMethod('post')) {
      $assigned_students = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'p',$section_id='',$section_id_two='',$section_id_three='');
      
      
      try {
        DB::beginTransaction();
        $counter = 0;
        foreach($assigned_students as $assigned_student)
        {
          if(empty($request->assign_exam_student_id) || !in_array($assigned_student->assign_exam_student_id,$request->assign_exam_student_id))
          {
            $counter++;
            AssignExamStudentModel::where('assign_exam_student_id',$assigned_student->assign_exam_student_id)->update(['attendence_status_in_centre'=>'i']);
            ActivityLog::create_activity_log('update', 'Assign Exam Student', $assigned_student->assign_exam_student_id);         
          }
        }
        DB::commit();
        if($counter>0) {
         // return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.attendance_in_centre')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'Students'])]);

            Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.attendance_in_centre')]));
            Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>'Students']));
            return redirect()->route('exam_setup.RemoveAttendanceInCenterNew',$examination_id);


        } else {
          //return \Response::json(['errors'=>'Please uncheck atleast one student']);

            Session::flash('error',trans('Please uncheck atleast one learner'));
            return redirect()->route('exam_setup.RemoveAttendanceInCenterNew',$examination_id);


        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }


    if($request->ajax())
    {
      try
      {
       //dd($request->all());

        if(isset($request->section_id))
        {
          $section_id = $request->section_id;
        }
        else
        {
          $section_id = '';
        }
        if(isset($request->section_id2))
        {
          $section_id_two = $request->section_id2;
        }
        else
        {
          $section_id_two = '';
        }
        if(isset($request->section_id3))
        {
          $section_id_three = $request->section_id3;
        }
        else
        {
          $section_id_three = '';
        }
        
      

      $assigned_students = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'p',$section_id,$section_id_two,$section_id_three);
      return DataTables::of($assigned_students)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                      $btn.= '</div>
                        </div>';

                return $btn;
            })
            ->rawColumns(['publish_date','action'])
            ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }

    } else {
      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;


        $this->data['examination_id'] = $examination_id;
        $this->data['title'] = __("adminstaticword.Student").' '.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre");

        $this->data['parent_url'] = route('exam_setup');

        return view(view_admin.'.exam_setup.student_already_attendance_in_center_new',$this->data);
    }    
  }

  public function attendance_in_centre_new(Request $request,$examination_id)
  {

    if($request->isMethod('post')) {
      try {
        if(!empty($request->assign_exam_student_id) && count($request->assign_exam_student_id)>0)
        {
          DB::beginTransaction();
          foreach($request->assign_exam_student_id as $assign_exam_student_id)
          {
            $assignExamStudent = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
            AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update(['attendence_status_in_centre'=>'p']);
            ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);         
            StudentExaminationModel::init_student_exam($assignExamStudent->student_id,$examination_id);
            ActivityLog::create_activity_log('create', 'Student Exam', '-100');         
          }
          DB::commit();

            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.attendance_in_centre')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>'Students']));
            return redirect()->route('exam_setup.AttendanceInCenterNew',$examination_id);


        }
        else
        {
          //return \Response::json(['errors'=>'Please check atleast one student']);

          Session::flash('error',trans('Please check atleast one learner'));
          return redirect()->route('exam_setup.AttendanceInCenterNew',$examination_id);
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }
    
    if($request->ajax())
    {
      try
      {
      // dd('123');

        if(isset($request->section_id))
        {
          $section_id = $request->section_id;
        }
        else
        {
          $section_id = '';
        }
        if(isset($request->section_id2))
        {
          $section_id_two = $request->section_id2;
        }
        else
        {
          $section_id_two = '';
        }
        if(isset($request->section_id3))
        {
          $section_id_three = $request->section_id3;
        }
        else
        {
          $section_id_three = '';
        }
        //$section_id = !empty($request->section_id) ? $request->section_id : '';
        //$section_id_two = !empty($request->section_id2) ? $request->section_id2 : '';
        //$section_id_three = !empty($request->section_id3) ? $request->section_id3 : '';

        $assigned_students = ExaminationModel::getStudentsByExamination(Auth::user()->client_id,$examination_id,'i',$section_id,$section_id_two,$section_id_three);
        return DataTables::of($assigned_students)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                      $btn.= '</div>
                        </div>';

                return $btn;
            })
            ->rawColumns(['publish_date','action'])
            ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }

    } else {
        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
        if(!empty($parentChildAccount))
        {
          $section_list = $section_list->where(function($con) use($parentChildAccount){
          $con->whereIn('academic_struct_id',$parentChildAccount)
          ->orWhereNull('academic_struct_id');
          });
        }
        $section_list = $section_list->get();
        $this->data['sections'] = $section_list;

        $this->data['examination_id'] = $examination_id;
        $this->data['title'] = __("adminstaticword.Student").' '.__("adminstaticword.attendance_in_centre");

        $this->data['parent_url'] = route('exam_setup');

        return view(view_admin.'.exam_setup.student_attendance_in_centernew',$this->data);
    }
    
  }



  public function exam_export_list(Request $request)
  {

    // if(!permissionCheck(['exam_setup','All Permission'])){
    //   return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    // }

    if ($request->ajax()) {


      
      $current_datetime = date('Y-m-d H:i:s');
      $examType = $request->exam_type;
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users','users.id','aet.teacher_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')

                                       //->leftJoin('adm_tran_examination_lesson_plan_schedule as elps','adm_tran_examination.examination_id','elps.examination_id')

                                        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
                                          $join->on(function($on) {                                          
                                            $on->whereRaw('elps.course_structure_content_session_id = aes.course_structure_content_session_id')
                                            ->orWhereRaw('elps.examination_id = adm_tran_examination.examination_id');
                                          });
                                        })

                                      ->leftJoin('adm_tran_assign_exam_student as aes1',function($join){
                                        $join->on('aes1.examination_id','adm_tran_examination.examination_id')
                                        ->on('users.id','aes1.student_id')
                                        //->where('users.user_type','s')
                                        ->whereNotNull('aes1.start_time');
                                      })
                                      ->leftJoin('adm_tran_question as q',function($join){
                                        $join->on('q.question_id','eq.question_id')
                                        ->where('q.question_type_id',6);
                                      })
                                      ->groupBy('adm_tran_examination.examination_id')
                                      ->where('adm_tran_examination.exam_type',$examType)

                                      ->where('ec.examination_schedule_id',null)
                                      ->where('ec.examination_schedule_details_id',null)
                                      ->where('elps.result_process_status','c')
                                    //  ->where('adm_tran_examination.sms_gate_data_approve_status','!=','pr')

                                      ->where('adm_tran_examination.client_id',Auth::User()->client_id);

                                      if(Auth::User()->user_type != 'c' &&  RoleModel::where('name',Auth::User()->last_login_role)->first()->show_partial_data == 'y')
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.created_by',Auth::User()->id);
                                      }

                                      if($request->exam_name)
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.name','like','%'.$request->exam_name.'%')
                                        ->whereNotNull('adm_tran_examination.name');
                                      }



                                      if($request->status){
                                        if($request->status == 'on') {

                                          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','on');
                                        } else {
                                          $examinations = $examinations->where('adm_tran_examination.examination_step_complete','off');
                                        }
                                      }

                                      if($request->sort_by){
                                        if($request->sort_by == 'date_asc') {
                                          $examinations = $examinations->orderBy('elps.start_time', 'asc');
                                        } else if($request->sort_by == 'date_dsc') {
                                          $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                        } else {
                                          $examinations = $examinations->orderBy('elps.start_time', 'desc');
                                        }
                                      }
                                      else
                                      {
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                      }


                                      $examinations = $examinations->select('adm_tran_examination.*')
                                      ->selectRaw('aes.start_time as assigned_start_time, 
                                      aes.end_at as assigned_end_time, 
                                      ec.is_nat_exam_format, 
                                      CASE WHEN elps.end_time < NOW()
                                       THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete_, 
                                       CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
                                      ;

                                      if($request->input('search.value')){
                                        $examinations = $examinations->get();
                                      }
  

        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('name', function($row) {
                $duration = !empty($row->duration) ? (int)$row->duration.' Mins' : '--';
                $shortName = strlen($row->name) > 50 ? substr($row->name, 0, 50) . '...' : $row->name;
                $btn = '<div>' . $shortName . '</div><small class="text-muted">' . __('adminstaticword.Duration') . ': ' . $duration . '</small>';
                return $btn;
              })
              ->addColumn('assign_student', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                if($row->is_examination_paper_generate == 'on') {
                  $btn = ($row->total_student ? ''.$row->total_student.' '.__('adminstaticword.Assigned').'' : '0 Learner');
                }
                return $btn;
              })
              ->addColumn('sms_gate_data_approve_status', function($row){                
                if($row->sms_gate_data_approve_status == 'i') {
                  $btn = '<span class="badge  bg-label-success">'.__('adminstaticword.Initial').'</span>';
                }
                elseif($row->sms_gate_data_approve_status == 'gd')
                {
                  $btn = '<span class="badge  bg-label-success">'.__('adminstaticword.SMS_Gate_Data').'</span>';
                }
                elseif($row->sms_gate_data_approve_status == 'pd')
                {
                  $btn = '<span class="badge  bg-label-success">'.__('adminstaticword.SMS_Process_Data').'</span>';
                }
                elseif($row->sms_gate_data_approve_status == 'pr')
                {
                  $btn = '<span class="badge  bg-label-danger">'.__('adminstaticword.SMS_Publish_Result').'</span>';
                }
                else
                {
                  $btn = '<span class="badge  bg-label-success">'.__('adminstaticword.Initial').'</span>';
                }
                return $btn;
              })
              ->addColumn('schedule_exam', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                if($row->total_student) {
                  $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              ->addColumn('action', function($row){

                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';

                    $btn.= '<a href="javascript:;" data-action="'.route("reports.change_sms_gate_data_approve_status").'" class="dropdown-item change-sms_gate_data_approve_status" data-id="'.$row->examination_id.'" data-inverse-status="'.($row->sms_gate_data_approve_status == 'i' ? "gd" :
               ($row->sms_gate_data_approve_status == 'gd' ? "pd" :
               ($row->sms_gate_data_approve_status == 'pd' ? "pr" :
               ($row->sms_gate_data_approve_status == 'pr' ? "prc" : "")))).'">'.($row->sms_gate_data_approve_status == 'i' ? __('adminstaticword.SMS_Gate_Data') :
                       ($row->sms_gate_data_approve_status == 'gd' ? __('adminstaticword.SMS_Process_Data') :
                       ($row->sms_gate_data_approve_status == 'pd' ? __('adminstaticword.SMS_Publish_Result') :
                       ($row->sms_gate_data_approve_status == 'pr' ? __('adminstaticword.SMS_Exchange_Process_Completed') : "")))).'</a>';

                     $btn.= '</div>
                        </div>';



                    $btn .= '<a href="'.route("reports.exam_export_list.exam_export_view",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-eye"></i></a>';
                  
                  return $btn;

                


              })
              ->rawColumns(['name','assign_student','schedule_exam','assign_teacher','action','sms_gate_data_approve_status'])
              ->make(true);
    } else {
      $this->data['order'] =  0;
      $this->data['dt_ajax_url'] = route('exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.exam_export.exam_export_list',$this->data);
    }
    
  }

  public function exam_export_view(Request $request,$examination_id,$type=null)
  {


    /*

      $this->data['examination_info'] = DB::select("SELECT
    s.name AS group_name,
    s2.name AS section,
    s3.name AS stream,
    u.full_name,
    u.email,
    t1.*
FROM
    (
    SELECT
        rd.`assign_exam_student_id`,
        ec.configuration_name AS exam_name,
        ecd.group_name AS exam_subject,
        IF(
            ecd.question_marks,
            ecd.question_marks * ecd.max_attempt_question,
            SUM(COALESCE(eq.weightage))
        ) AS full_mask,
        SUM(COALESCE(rd.weightage)) - SUM(COALESCE(rd.negative_marks)) AS score,
        SUM(COALESCE(rd.weightage)) AS get_marks_gross,
        SUM(COALESCE(rd.negative_marks)) AS negative_marks,
        SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
        ecd.max_attempt_question - SUM(
            IF(
                rd.answer_status IN('c', 'p', 'i'),
                1,
                0
            )
        ) AS not_attempted,
        ecd.max_attempt_question AS total_question,
        SUM(IF(rd.answer_status = 'i', 1, 0)) AS get_incorrect
    FROM
        `adm_tran_result_details` AS rd
    JOIN adm_mst_examination_configuration_details AS ecd
    ON
        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec ON
        ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question AS eq
    ON
        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
    JOIN adm_tran_student_examination AS se
    ON
        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
    WHERE
        rd.examination_id = 317
    GROUP BY
        rd.examination_configuration_details_id,
        rd.assign_exam_student_id
    ORDER BY
        rd.`assign_exam_student_id`
) AS t1
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.assign_exam_student_id = t1.assign_exam_student_id
JOIN users AS u
ON
    u.id = aes.student_id
JOIN adm_tran_program_student AS ps
ON
    ps.user_id = u.id
JOIN adm_mst_section AS s
ON
    s.section_id = ps.section_id
LEFT JOIN adm_mst_section AS s2
ON
    s2.section_id = ps.section_id_2
LEFT JOIN adm_mst_section AS s3
ON
    s2.section_id = ps.section_id_3");
*/

      $subquery = ExaminationResultDetailsModel::from('adm_tran_result_details AS rd')
    ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_details_id', '=', 'rd.examination_configuration_details_id')
    ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'ecd.examination_configuration_id')
    ->join('adm_tran_examination_question AS eq', function ($join) {
        $join->on('eq.examination_id', '=', 'rd.examination_id')
            ->on('eq.question_id', '=', 'rd.question_id');
    })
    ->join('adm_tran_student_examination_final AS se', function ($join) {
        $join->on('se.examination_configuration_details_id', '=', 'rd.examination_configuration_details_id')
            ->on('se.assign_exam_student_id', '=', 'rd.assign_exam_student_id')
            ->on('se.question_id', '=', 'rd.question_id');
    })
    ->selectRaw("
        rd.assign_exam_student_id,
        ec.configuration_name AS exam_name,
        ecd.group_name AS exam_subject,
        IF(
            ecd.question_marks,
            ecd.question_marks * ecd.max_attempt_question,
            SUM(COALESCE(eq.weightage))
        ) AS full_mask,
        SUM(COALESCE(rd.weightage)) - SUM(COALESCE(rd.negative_marks)) AS score,
        SUM(COALESCE(rd.weightage)) AS get_marks_gross,
        SUM(COALESCE(rd.negative_marks)) AS negative_marks,
        SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
        ecd.max_attempt_question - SUM(
            IF(rd.answer_status IN('c', 'p', 'i'), 1, 0)
        ) AS not_attempted,
        ecd.max_attempt_question AS total_question,
        SUM(IF(rd.answer_status = 'i', 1, 0)) AS get_incorrect
    ")
    ->where('rd.examination_id', $examination_id)
    ->groupBy('rd.examination_configuration_details_id', 'rd.assign_exam_student_id')
    ->orderBy('rd.assign_exam_student_id');


    $this->data['examination_info'] = AssignExamStudentModel::from(DB::raw("({$subquery->toSql()}) as t1"))
    ->mergeBindings($subquery) // Merge the bindings from the subquery
    ->join('adm_tran_assign_exam_student AS aes', 'aes.assign_exam_student_id', '=', 't1.assign_exam_student_id')
    ->join('users AS u', 'u.id', '=', 'aes.student_id')
    ->join('adm_tran_program_student AS ps', 'ps.user_id', '=', 'u.id')
    ->join('adm_mst_section AS s', 's.section_id', '=', 'ps.section_id')
    ->leftJoin('adm_mst_section AS s2', 's2.section_id', '=', 'ps.section_id_2')
    ->leftJoin('adm_mst_section AS s3', 's3.section_id', '=', 'ps.section_id_3')
    ->select('s.name AS group_name', 's2.name AS section', 's3.name AS stream', 'u.full_name', 'u.email', 't1.*')
    ->get();



    //  dd($this->data['examination_info']);
      
         
          return view(view_admin.'.exam_export.exam_export_view',$this->data);
       
  }
  public function export_absent_list(Request $request)
  {
      $current_datetime = date('Y-m-d H:i:s');
      $examType = 'e';
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users','users.id','aet.teacher_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')

                                       //->leftJoin('adm_tran_examination_lesson_plan_schedule as elps','adm_tran_examination.examination_id','elps.examination_id')

                                      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
                                        $join->on(function($on) {                                          
                                          $on->whereRaw('elps.course_structure_content_session_id = aes.course_structure_content_session_id')
                                          ->orWhereRaw('elps.examination_id = adm_tran_examination.examination_id');
                                        });
                                      })
                                       
                                      ->leftJoin('adm_tran_assign_exam_student as aes1',function($join){
                                        $join->on('aes1.examination_id','adm_tran_examination.examination_id')
                                        ->on('users.id','aes1.student_id')
                                        //->where('users.user_type','s')
                                        ->whereNotNull('aes1.start_time');
                                      })
                                      ->leftJoin('adm_tran_question as q',function($join){
                                        $join->on('q.question_id','eq.question_id')
                                        ->where('q.question_type_id',6);
                                      })
                                      ->groupBy('adm_tran_examination.examination_id')
                                      ->where('adm_tran_examination.exam_type',$examType)

                                      ->where('ec.examination_schedule_id',null)
                                      ->where('ec.examination_schedule_details_id',null)
                                      ->where('elps.result_process_status','c')

                                      ->where('adm_tran_examination.client_id',Auth::User()->client_id);

                                      if(Auth::User()->user_type != 'c' &&  RoleModel::where('name',Auth::User()->last_login_role)->first()->show_partial_data == 'y')
                                      {
                                        $examinations = $examinations->where('adm_tran_examination.created_by',Auth::User()->id);
                                      }

                                      
                                      
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                      

                                      $examinations = $examinations->select('adm_tran_examination.*')
                                      ->selectRaw('aes.start_time as assigned_start_time, 
                                      aes.end_at as assigned_end_time, 
                                      ec.is_nat_exam_format, 
                                      CASE WHEN elps.end_time < NOW()
                                       THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete_, 
                                       CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
                                      ;

                                      
                                        $examinations = $examinations->get();


                                       // dd($examinations);
    $this->data['examinations'] = $examinations;                               
    return view(view_admin.'.exam_export.export_absent_list',$this->data);
  }
  public function exam_export_absent_view(Request $request)
  {
    //$examination_array = implode(',', $request->examination_id);dd($examination_array);
    $examination_ids = $request->examination_id ?? [];
    $results = ProgramStudentModel::from('adm_tran_program_student AS ps')
    ->join('users AS u', 'u.id', '=', 'ps.user_id')
    ->join('adm_mst_university_program AS up', 'ps.university_program_id', '=', 'up.university_program_id')
    ->join('adm_mst_section AS s', 'ps.section_id', '=', 's.section_id')
    ->join('adm_tran_assign_exam_student AS aes', function ($join) use ($examination_ids) {
        $join->on('ps.user_id', '=', 'aes.student_id')
            ->whereIn('aes.examination_id', $examination_ids);
    })
    ->leftJoin('adm_tran_examination AS ate','ate.examination_id','=','aes.examination_id')
    ->whereNull('aes.start_time')
    ->select(
        'ps.user_id',
        'u.email',
        'u.full_name',
        'up.name AS class_name',
        's.name AS section_name',
        'ate.name AS exam_name'
    )
    ->get();

    $this->data['student'] = $results;

    //  dd($this->data['student']);
      
         
          return view(view_admin.'.exam_export.exam_export_absent_view',$this->data);
  }

  public function change_sms_gate_data_approve_status(Request $request)
  {
  
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'examination_id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ExaminationModel::findOrFail($request->examination_id);
              $data->sms_gate_data_approve_status = $request->status;
              $data->save();
              ActivityLog::create_activity_log('update', 'Exam', $request->examination_id);          
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Examination'),'title'=>$data->title];
              return response()->json(['success' => ($data->sms_gate_data_approve_status == 'i' ? __('adminstaticword.Status').' '.__('adminstaticword.Change').'-'.__('adminstaticword.Initial') :
                       ($data->sms_gate_data_approve_status == 'gd' ? __('adminstaticword.Status').' '.__('adminstaticword.Change').'-'.__('adminstaticword.SMS_Gate_Data') :
                       ($data->sms_gate_data_approve_status == 'pd' ? __('adminstaticword.Status').' '.__('adminstaticword.Change').'-'.__('adminstaticword.SMS_Process_Data') :
                       ($data->sms_gate_data_approve_status == 'pr' ? __('adminstaticword.Status').' '.__('adminstaticword.Change').'-'.__('adminstaticword.SMS_Publish_Result') : ""))))]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function send_mail_for_view_solution(Request $request, $examination_id)
  {
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);
    $this->data['course_list'] = ExaminationModel::getExamCourse($examination_id);
    if($request->isMethod('post')) {     
      try{
            $selected_exam_student_id_array = $request->input('assign_exam_student_id');
            $selectedStudent = array();
            $user_type = 'student';

            foreach ($selected_exam_student_id_array as $key => $value)
            {
                $user = User::join('adm_tran_assign_exam_student AS aes', 'users.id', '=', 'aes.student_id')->where('aes.assign_exam_student_id',$value)->first();
                  $selectedStudent[$key] = $user->email;                  
            }

        
            if(count($selectedStudent) > 1) {
              $mail_status = $this->viewSolutionSendBulkOnboardEmail($selectedStudent,$user_type,$examination_id);
            } else {
              $mail_status = $this->viewSolutionSendSingleOnboardEmail($selectedStudent,$user_type,$examination_id);
            }
            $mail_status = 1;
            if($mail_status==1) {
              Session::flash('success','Email sent successfully');
              if(count($selectedStudent) > 1) {
                Session::flash('success_details','Email sent successfully to '.count($selectedStudent).' user(s)');
              } else {
                Session::flash('success_details','Email sent successfully to '.$user->full_name);
              }
              return redirect()->back();
            } else {
              return redirect()->back()->withErrors('Email has not sent due to wrong configuration. Please contact to the Administrator');
            }
      }
      catch(\Throwable  $e){ 

        DB::rollback();
        return redirect(Route('exam_setup.send_mail_for_view_solution',$examination_id));
      }
    }

    $this->data['is_new'] = AssignExamStudentModel::where('examination_id',$examination_id)->count() ? 'assing' : 'new';

      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;
   
    $this->data['dt_ajax_url'] = route('exam_setup.getStudentExamAjaxForViewSolution',$examination_id);
    
    $this->data['section_list'] = SectionModel::getClientSection();
   
    return view(view_admin.'.exam_setup.send_mail_for_view_solution',$this->data);
  }
  public function viewSolutionSendSingleOnboardEmail($mail_users, $user_type='Student',$examination_id)
  {
      try{

        $client_details = ClientModel::where('client_id', Auth::User()->client_id)->first();
        
        $user = User::where('email', $mail_users[0])->where('is_deleted', 'n')->first();
        $user_type = 'student';
        $fname = 'Student';
        $resetUrl = route('emailsolutionview.user_check',base64_encode($examination_id));
        $mail_data = [
          'fname' => $user->fname,
          'user_type' => $user_type,
          'client_name'=> $client_details->name,
          'action' => 'single',
          'resetUrl' => $resetUrl
        ];

        $mail_status = Mail::to($mail_users[0])->send(new StudentViewSolutionOnboard($mail_data));
        if(isset($user->id))
        {
          AssignExamStudentModel::where('examination_id', '=', $examination_id)
        ->where('student_id', '=', $user->id)->update(['is_sent_mail'=>'y']);
        }
       
        return 1;
      }
      catch(\Swift_TransportException $e){
        return 2;
      }
  }

  public function viewSolutionSendBulkOnboardEmail($mail_users, $user_type='Student',$examination_id)
  {
      try{

        $client_details = ClientModel::where('client_id', Auth::User()->client_id)->first();

        $user_type = 'student';
        $fname = 'Student';
        $resetUrl = route('emailsolutionview.user_check',base64_encode($examination_id));
        $mail_data = [
          'fname' => $fname,
          'user_type' => $user_type,
          'client_name'=> $client_details->name,
          'action' => 'bulk',
          'resetUrl' => $resetUrl
        ];

        $mail_status = Mail::bcc($mail_users)->send(new StudentViewSolutionOnboard($mail_data));

        $user_details_id = User::whereIn('email', $mail_users)->pluck('id');

        if(isset($user_details_id))
        {
          AssignExamStudentModel::where('examination_id', $examination_id)
        ->whereIn('student_id', $user_details_id)->update(['is_sent_mail'=>'y']);
        }
        


        return 1;
      }
      catch(\Swift_TransportException $e){
        return 2;
      }
  }
  public function getStudentExamAjaxForViewSolution(Request $request,$examination_id)
  {
    if($request->ajax()) {


      $questions = new ExaminationModel;

      $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');
      $questions = $questions->Join('users as u','u.id','aes.student_id');

      if(Auth::user()->client_id=='29')
      {
        $questions = $questions->Join('adm_tran_program_student as ps',function($join)

          {
            $join->on('aes.student_id','ps.user_id')
            ->where('ps.is_active','y');
          });


          if($request->input('section_id'))
          {
            $questions = $questions->where('ps.section_id',$request->input('section_id'));
          }
          if($request->input('section_id2'))
          {
              $questions =  $questions->where('ps.section_id_2',$request->input('section_id2'));
          }
          if($request->input('section_id3'))
          {
              $questions =  $questions->where('ps.section_id_3',$request->input('section_id3'));
          } 
      }
      

      $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
      $questions = $questions->where('u.user_type','s');
      $questions = $questions->whereNotNull('aes.start_time');

      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile,aes.is_sent_mail")->get();


      

      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';


                    
                    return $btn;
                })
              ->addColumn('is_sent_mail', function($row){
                  //  $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';

                    if($row->is_sent_mail == 'y')
                    {
                       $btn = '<span class="badge  bg-label-success">Yes</span>';
                    }
                    else
                    {
                       $btn = '<span class="badge  bg-label-warning">No</span>';
                    }


                    
                    return $btn;
                })
              ->addColumn('action', function($row){

                      $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
     
                              <a href="'.route('exam_setup.student_reset_exam',['assign_exam_student_id'=>$row->assign_exam_student_id]).'" class="dropdown-item change-status" >Reset Exam</a>

                            </div>
                          </div>';
                  
                  return $btn;
              })
              ->rawColumns(['action','checkbox','is_sent_mail'])
              ->make(true);

      

      

     return response()->json($records);
    }
  }


  public function showMailView(Request $request,$examination_id)
  {
    $user_type = 'student';
          $fname = 'Student';
          $resetUrl = route('emailsolutionview.user_check',$examination_id);
          $mail_data = [
            'fname' => $fname,
            'user_type' => $user_type,
            'client_name'=> "AIS",
            'action' => 'bulk',
            'resetUrl' => $resetUrl
          ];
      // Create an instance of the Mailable
      $mailable = new StudentViewSolutionOnboard($mail_data);

      // Render the view and return it as a response
      return response($mailable->render());
  }
  public function resultReProcess(Request $request,$examination_id,$examination_lesson_plan_schedule_id = null)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          ExaminationResultDetailsModel::where('examination_id',$examination_id)->delete();
          ActivityLog::create_activity_log('delete', 'Exam Result Details', '-100');          

          DB::statement("update adm_tran_assign_exam_student as aes  set aes.is_result_publish = 'n' WHERE  aes.examination_id ='".$examination_id."'");

         // DB::statement("update  adm_tran_examination  set result_process_status = 'p' WHERE  examination_id ='".$examination_id."'");

          ExaminationResultDetailsModel::re_process_prepare_exam_result($examination_id,$examination_lesson_plan_schedule_id);
          ActivityLog::create_activity_log('update', 'Exam Result Details', '-100');          

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> 'Result Process', 'success_details'=> 'Result reprocess status successfully.']);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }

  }

  public function delete_exam(Request $request,$examination_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {

        $examdetails = ExaminationModel::where('examination_id', $examination_id)->first();
          $is_delete =  ExaminationModel::from('adm_tran_examination as t1')
          ->leftJoin('adm_tran_examination_question as eq', 'eq.examination_id', '=', 't1.examination_id')
          ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 't1.examination_id')
          ->where('t1.examination_id', $examination_id)
          ->delete();
          ActivityLog::create_activity_log('delete', 'Exam', $examination_id);         
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Exam')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$examdetails->name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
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

  public function removeSchedule(Request $request)
  {
      try {
          $examinationId = $request->id;
          
          // Find the examination lesson plan schedule
          $schedule = ExamLessonPlanSchedule::where('examination_id', $examinationId)
              ->first();
          
          if (!$schedule) {
              return response()->json([
                  'success' => false,
                  'message' => 'Schedule not found.'
              ]);
          }
          
          // Delete the schedule
          $schedule->delete();
          
          return response()->json([
              'success' => true,
              'message' => 'Schedule removed successfully.'
          ]);
          
      } catch (\Exception $e) {
          return response()->json([
              'success' => false,
              'message' => 'Error removing schedule: ' . $e->getMessage()
          ]);
      }
  }
  

}

