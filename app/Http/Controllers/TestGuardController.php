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

use App\QuestionModel;
use App\QuestionOptionModel;
use App\MatchingOptionModel;
use App\ParagraphContainModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\QuestionPaperMasterModel;
use App\Batch;
use App\User;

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

class TestGuardController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{
    if(!permissionCheck(['testGuard','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }    
    return view(view_admin.'.testGuard.index');		

    if ($request->ajax()) {


      
      $current_datetime = date('Y-m-d H:i:s');
      $examType = $request->exam_type;
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
                                      ->leftJoin('users','users.id','aet.teacher_id')
                                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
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
                                      ->where('ec.is_testgurad','y')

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
																          $examinations = $examinations->orderBy('adm_tran_examination.start_time', 'asc');
																        } else if($request->sort_by == 'date_dsc') {
																          $examinations = $examinations->orderBy('adm_tran_examination.start_time', 'desc');
																        } else {
																          $examinations = $examinations->orderBy('adm_tran_examination.start_time', 'desc');
																        }
																      }
                                      else
                                      {
                                        $examinations = $examinations->orderBy('adm_tran_examination.start_time', 'desc');
                                        $examinations = $examinations->orderBy('adm_tran_examination.examination_id', 'desc');
                                      }


                                      $examinations = $examinations->select('adm_tran_examination.*')
                                      ->selectRaw('aes.start_time as assigned_start_time, 
                                      aes.end_at as assigned_end_time, 
                                      ec.is_nat_exam_format, 
                                      CASE WHEN adm_tran_examination.end_at < NOW()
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
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                if($row->is_examination_paper_generate == 'on') {
                  $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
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
              ->addColumn('action', function($row){

                if($row->exam_method == 'off')
                {

                  $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                  ';

                  if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission']))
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

                  if(permissionCheck(['exam_setup.off_line_paper_delete','All Permission']))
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
                    if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission']))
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
                  //  $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.AttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.attendance_in_centre").'">'.__("adminstaticword.attendance_in_centre").'</a>';
                  //  $btn.= '<div class="dropdown-divider"></div><a href="javascript:void(0);" class="dropdown-item text-primary form-open" data-action="'.route('exam_setup.RemoveAttendanceInCenter',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'">'.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'</a>';



                    $btn.= '<div class="dropdown-divider"></div><a class="dropdown-item text-primary" href="'.route('exam_setup.AttendanceInCenterNew',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.attendance_in_centre").'">'.__("adminstaticword.attendance_in_centre").'</a>';


                    $btn.= '<div class="dropdown-divider"></div><a class="dropdown-item text-primary" href="'.route('exam_setup.RemoveAttendanceInCenterNew',$row->examination_id).'" data-title="'. __("adminstaticword.Student").' '.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'">'.__("adminstaticword.Already").' '.__("adminstaticword.attended_in_centre").'</a>';


                  }

                  if($row->exam_method == 'on')
                  {
                    if(permissionCheck(['exam_setup.view_question_details','All Permission'])) {

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="text-primary dropdown-item">Questions Details</a>';
                    }
                    if(permissionCheck(['exam_setup.view_answer_details','All Permission'])) {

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

                  if(permissionCheck(['exam_setup.view_student_result','All Permission'])) {

                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.adminResult",$row->examination_id).'" class="text-primary dropdown-item">Student Result</a>';                    
                  
                  }

                           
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
                              <a href="'.route("exam_setup.resultProcess",$row->examination_id).'" class="text-warning dropdown-item">Result Process</button></a>';
                  }

                  if(permissionCheck(['exam_setup.set_as_proctoring','All Permission'])) {

                    $btn .= '<div class="dropdown-divider"></div>

                    <a href="javascript:;" class="dropdown-item text-primary change-is_proctoring_exam" data-id="'.$row->examination_id.'" data-action="'.route('proctoring.change_is_proctoring_exam').'" data-inverse-status="'.($row->is_proctoring_exam=='n' ? "y" : "n").'">'.($row->is_proctoring_exam=='n' ? "Set as Proctoring Exam" : "Remove Proctoring Exam").'</a>';
                  }



                  $btn .=   '</div>
                          </div>';
                  if($row->total_student_give_exam == 0)
                  {
                    if(permissionCheck(['exam_setup.exam.edit','All Permission'])) {
                      $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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

  public function create(Request $request)
  {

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
      ]);

      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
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

        $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    		$examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=>$request->input('schedule_type'),
    			'description'=>$request->input('instruction'),
    			'question_navigation'=>$request->input('question_navigation'),
    			'shuffle_question'=>$request->input('shuffle_question'),
    			'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'is_testgurad'=>'y',
          'duration'=>$sum_of_duration,
          'is_end_time_alert'=>!empty($request->input('is_end_time_alert'))?$request->input('is_end_time_alert'):'off',
          'endtimealert_duration'=>!empty($request->input('endtimealert_duration'))?$request->input('endtimealert_duration'):'',
          'map_template_id'=>$request->input('template_name'),
          'total_marks'=>$request->input('total_marks'),
          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),
          'examination_schedule_id'=>!empty($request->input('examination_schedule_id'))?$request->input('examination_schedule_id'): null,
          'examination_schedule_details_id'=>!empty($request->input('examination_schedule_details_id'))?$request->input('examination_schedule_details_id'): null,

    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
    		];
        //Insert exam configuration data and return insert id

        $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);

    		$totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
    		$examConfigurationDetailsId = [];   


    		for($i=0;$i<$totalSection;$i++)
    		{

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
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

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

    				'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
    				'client_id'=>Auth::User()->client_id,
    				'created_by'=>Auth::User()->id
    			];
    			//Insert exam configuration details data and return insert id
    			$examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
    		}
        if($examConfigurationId && $examConfigurationDetailsId)
        {
          // ===================== Call SP to generate multi paper set ================= // (1,2,3,4)
          
          DB::commit();
          if($request->ajax())
          {            
            return \Response::json(['redirect_url' => Route('testGuard'), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Examination']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);       
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('testGuard'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('testGuard'));
        }
      }
      catch(\Throwable  $e){
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('testGuard'));
      }
    } else {
      $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
      $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
      $this->data['exam_type_text'] = __('adminstaticword.exam');
      $this->data['exam_config_ajax_url'] = route('testGuard.examConfiguationAjax');
      return view(view_admin.'.testGuard.create',$this->data);
    }
    
  }

  /* Assign Student to Exam */
  public function assignStudentExam(Request $request,$examination_id)
  {

    //$this->data['batch']=SectionModel::where('is_active','y')->get();
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);

    //$course = Course::get();

    $this->data['course_list'] = ExaminationModel::getExamCourse($examination_id);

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
            
          }

             

        }
        else
        {

          foreach ($student_array as $key => $value) {

            $saveData[] = [
            'examination_id'=>$examination_id,
            //'batch_id'=>$batch_array[$key],
            'student_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];
          }    

     

          if(!empty($saveData))
          {
            $insertId = AssignExamStudentModel::insert($saveData); 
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
            if($is_delete==1)
            {
              //dd('deleted');
              //Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Assigned')]));
             // Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$this->data['per_info']->name]));
              Session::flash('success',trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.ShowFilesstudent') .' from '. __('adminstaticword.Assign_student')]));
              return redirect(Route('testGuard'));
              //return redirect(Route('exam_setup.assignQuestionSelection',$per_info->examination_id));
            }
            else
            {
              //dd('not deleted');
              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.ShowFilesstudent')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.ShowFilesstudent').' in '.$this->data['per_info']->name]));
              //return redirect(Route('exam_setup.assignStudentExam',$examination_id));
              return redirect(Route('testGuard'));
            }
            
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('testGuard.assignStudentExam',$examination_id));
        }

      }
      catch(\Throwable  $e){ 

        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('testGuard.assignStudentExam',$examination_id));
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
   
    return view(view_admin.'.testGuard.assign_student_exam',$this->data);
  }

  public function view_exam_paper(Request $request)
  {
        return view(view_admin.'.testGuard.view_exam_paper');
  }

}