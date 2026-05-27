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
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\ClientRoleModel;
use App\RoleModel;
use App\Models\ShedulePaperAllotHodModel;
use App\UniversityProgramModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;


class ScheduleExamSetupController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{

    if ($request->ajax()) 
    {
     

      $exam_schedule = ExamScheduleDetailsModel::join('adm_tran_examination_schedule AS es', 'adm_tran_examination_schedule_details.examination_schedule_id', 'es.examination_schedule_id');
      $exam_schedule = $exam_schedule->join('courses as c', function($join){

        $join->on('c.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id')
        ->on('c.term_id','es.term_id');
      });
      //$exam_schedule = $exam_schedule->join('adm_mst_program as p','p.program_id','c.program_id');
      $exam_schedule = $exam_schedule->join('adm_trn_term as t','t.term_id','c.term_id');

      $exam_schedule = $exam_schedule->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id');

      //$exam_schedule = $exam_schedule->leftjoin('adm_mst_degree_type as dt','dt.degree_type_id','p.degree_type_id');
      $exam_schedule = $exam_schedule->leftjoin('adm_mst_examination_configuration as ec','ec.examination_schedule_details_id','adm_tran_examination_schedule_details.examination_schedule_details_id');

      ////////////////  Allot HOD Table  ////////////////////

      $exam_schedule = $exam_schedule->leftjoin('shedule_paper_allot_hod as spah','spah.examination_schedule_details_id','adm_tran_examination_schedule_details.examination_schedule_details_id');

      $exam_schedule = $exam_schedule->leftjoin('users as u','u.id','spah.user_id');

      $exam_schedule = $exam_schedule->leftjoin('roles as r','r.id','u.role');

      $exam_schedule = $exam_schedule->leftjoin('adm_trn_client_role as atcr','atcr.client_role_id','r.client_role_id');




      ////////////////  Allot HOD Table  ////////////////////

      // $exam_schedule = $exam_schedule->select('adm_tran_examination_schedule_details.examination_schedule_details_id','t.term_name','c.title as course_title','es.schedule_title','es.start_date','es.end_date','es.publish_date','es.is_active','es.examination_schedule_id', 'ec.examination_configuration_id as exam_id');
      $exam_schedule = $exam_schedule->select(
          'adm_tran_examination_schedule_details.examination_schedule_details_id',
          't.term_name',
          DB::raw("
              IF(
                  c.course_code IS NULL OR c.course_code = '',
                  c.title,
                  CONCAT(c.title, ' (', c.course_code, ')')
              ) AS course_title
          "),

          'es.schedule_title',
          'es.start_date',
          'es.end_date',
          'es.publish_date',
          'es.is_active',
          'es.examination_schedule_id',
          'ec.examination_configuration_id as exam_id'
      );


      $exam_schedule = $exam_schedule->selectRaw('"Yearly" as program_name,"test" as degree_type');
      $exam_schedule = $exam_schedule->where(['adm_tran_examination_schedule_details.client_id' => Auth::user()->client_id]);
      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      $role_id = $loginrole->id;
      $dependent_role_id = $loginrole->dependent_role_id;
      $top_lable = 0;
      /*check any one depen on me*/
      if(RoleModel::where('dependent_role_id',$loginrole->id)->count() == 0)
      {
        $top_lable = 1;
      }

      $user_id = Auth::user()->id;
      if($loginrole->show_partial_data == 'y')
      {
        $exam_schedule = $exam_schedule->leftjoin('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');
        $exam_schedule = $exam_schedule->leftjoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id');
      
        $exam_schedule = $exam_schedule->where(function($con) use($user_id,$dependent_role_id,$top_lable,$role_id){
          $con->where('spah.user_id',$user_id);
          $con->orWhere('aet.teacher_id',$user_id);
           if($dependent_role_id)
          {
            $con->orWhere('e.approver_id',$dependent_role_id);
          }
          if($top_lable == 1)
          {
           $con->orWhere('e.approver_id',$role_id); 
          }
        });

      }
      else
      {
        
        if(Auth::user()->suppot_user_type != 'c')
        {

        $exam_schedule = $exam_schedule->leftjoin('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');  
        
        $exam_schedule = $exam_schedule->where(function($con) use($user_id,$dependent_role_id,$top_lable,$role_id){
          $con->where('u.id',$user_id);
          if($dependent_role_id)
          {
            $con->orWhere('e.approver_id',$dependent_role_id);
          }
          
          
          if($top_lable == 1)
          {
           $con->orWhere('e.approver_id',$role_id); 
          }
        });

        }
      }
      $exam_schedule = $exam_schedule->orderByDesc('adm_tran_examination_schedule_details.examination_schedule_details_id');
      if($request->sort_by){
        if($request->sort_by == 'date_asc') {
          $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'asc');
        } else if($request->sort_by == 'date_dsc') {
          $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'desc');
        } else {
          $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'desc');
        }
      }
      if($request->input('schedule_id'))
      {
        $exam_schedule = $exam_schedule->where('es.examination_schedule_id', $request->input('schedule_id'));
      }
      if($request->input('university_program_id'))
      {
        $exam_schedule = $exam_schedule->where('up.university_program_id', $request->input('university_program_id'));
      }
      if($request->input('exam_name')) {
        $exam_schedule = $exam_schedule->where('c.title', 'like', '%' . $request->input('exam_name') . '%');
      }
      if($request->input('course_code')) {
        $exam_schedule = $exam_schedule->where('c.course_code', 'like', '%' . $request->input('course_code') . '%');
      }

      $exam_schedule = $exam_schedule->groupBy('adm_tran_examination_schedule_details.examination_schedule_details_id');

      if($request->input('search.value')){
          $exam_schedule = $exam_schedule->get();
      }

      if(permissionCheck(['create_schedule_exam','All Permission'])) {
        $create_schedule_exam = true;
      } else{
        $create_schedule_exam = false;
      }
      
      return DataTables::of($exam_schedule)
        ->addIndexColumn()
        ->addColumn('add_exam', function($row){
          $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
          if($row->is_examination_paper_generate == 'on') {
            $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
          }
          return $btn;
        })
        
        ->addColumn('action', function($row) use($create_schedule_exam){
                  $btn = '';
                      
                      if($create_schedule_exam) {

                        if($row->exam_id > 0){
                          $btn.= '<a href="'.route('schedule_exam_setup.schedule_details_wise_paper',[$row->examination_schedule_details_id]).'" class="btn btn-sm btn-icon " data-title=""><i class="text-primary ti ti-eye"></i></a>';
                        } else {
                          $btn.= '<a href="'.route('schedule_exam_setup.create',[$row->examination_schedule_details_id,'exam']).'" class="btn btn-sm btn-icon " data-title=""><i class="text-primary ti ti-plus"></i></a>';
                        }
                      }
          return $btn;
        })
        ->rawColumns(['add_exam','action'])
        ->make(true);
      } else {
        if(!permissionCheck(['schedule_exam_centre', 'All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        $this->data['order'] =  0;
        $this->data['dt_ajax_url'] = route('schedule_exam_setup.getAjax');        
        $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
        $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
        $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');
        $this->data['courses'] = Course::getClientCourse();

        $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();
        $this->data['latest_schedule'] = ExamScheduleModel::where('client_id', Auth::User()->client_id)
          ->orderByDesc('examination_schedule_id')
          ->first();
        // dd($this->data['latest_schedule']);
        $this->data['programs'] = UniversityProgramModel::where('client_id',Auth::User()->client_id)->get();
        return view(view_admin.'.schedule_exam.index',$this->data);
      }
		
	  }
  
  public function createSchedulePaperAutomatically(Request $request)
  {
      try {
          $scheduleId = $request->examination_schedule_id;
          
          // Call the stored procedure
          DB::statement('CALL Create_Schedule_Paper_Automatically(?)', [$scheduleId]);
          
          return response()->json([
              'success' => true,
              'message' => 'Paper created automatically successfully'
          ]);
          
      } catch (\Exception $e) {
          return response()->json([
              'success' => false,
              'error' => 'Failed to create paper automatically: ' . $e->getMessage()
          ], 500);
      }
  }

  public function scheduleDetailsWisePaper(Request $request,$examination_schedule_details_id)
  {
    $this->data['examination_schedule_details_id']=$examination_schedule_details_id;
    if(!permissionCheck(['schedule_exam_centre','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['exam_data'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->where('ec.examination_schedule_details_id', $examination_schedule_details_id)->first('adm_tran_examination.examination_id');
    if ($request->ajax()) 
    {
      $examType = $request->exam_type;
      $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                      ->Join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','ec.examination_schedule_details_id');
                                      if(Auth::user()->suppot_user_type != 'c')
                                      {
                                        $examinations = $examinations->join('shedule_paper_allot_hod as spah','spah.examination_schedule_details_id','esd.examination_schedule_details_id');
                                      }


      $examinations = $examinations->leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')

      ->leftjoin('adm_tran_examination_lesson_plan_schedule as elps',function($join){
        $join->on('elps.examination_id','adm_tran_examination.examination_id')
        ->on('esd.examination_schedule_id','elps.examination_schedule_id');
      })

      ->leftJoin('users','users.id','aet.teacher_id')


      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id')
      ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1',function($join){
        $join->on('aes1.examination_id','adm_tran_examination.examination_id')
        ->on('users.id','aes1.student_id')
        //->where('users.user_type','s')
        ->whereNotNull('aes1.start_time');
      })
      ->join('adm_mst_question_paper_set as qpc', 'qpc.question_paper_set_id','adm_tran_examination.set_name_id')
      ->groupBy('adm_tran_examination.examination_id')
      ->where('adm_tran_examination.exam_type',$examType)
      ->where('adm_tran_examination.client_id',Auth::User()->client_id)
      ->where('ec.examination_schedule_details_id',$examination_schedule_details_id);
      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      $role_id = $loginrole->id;
      if($loginrole->show_partial_data == 'y')
      {
        $examinations = $examinations->where(function ($query) {
              $query->where('aet.teacher_id', Auth::user()->id);
              $query->orWhere('spah.user_id', Auth::user()->id);
        });
        $dependent_role_id = $loginrole->dependent_role_id;



        $examinations = $examinations->where(function($con) use ($dependent_role_id){

          if($dependent_role_id)
          {
            $con = $con->where('adm_tran_examination.approver_status','y');
            $con = $con->where('adm_tran_examination.approver_id',$dependent_role_id);
          }
          else
          {
            $con = $con->where('adm_tran_examination.approver_status','!=','y');
          }
          
         
        });

      } 
      if($loginrole->dependent_role_id)
      {
      
      $top_lable = 0;
      /*check any one depen on me*/
      if(RoleModel::where('dependent_role_id',$loginrole->id)->count() == 0)
      {
        $top_lable = 1;
      }

        //$examinations = $examinations->where('adm_tran_examination.approver_status','y');
        //$examinations = $examinations->where('adm_tran_examination.approver_id',$loginrole->dependent_role_id);
        $dependent_role_id = $loginrole->dependent_role_id;



        $examinations = $examinations->where(function($con) use($dependent_role_id,$top_lable,$role_id){
          $con->where('adm_tran_examination.approver_status','y');
          if($dependent_role_id)
          {
            $con->orWhere('adm_tran_examination.approver_id',$dependent_role_id);
          }
        
          
          if($top_lable == 1)
          {
           $con->orWhere('adm_tran_examination.approver_id',$role_id); 
          }
        });


      }    


         /* $examinations = $examinations->select('adm_tran_examination.*','qpc.name as set_name')
          ->selectRaw('aes.start_time as assigned_start_time, aes.end_at as assigned_end_time, ec.is_nat_exam_format, CASE WHEN adm_tran_examination.end_at < NOW() THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete, CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam')
          ->get();*/


          $examinations = $examinations->select('adm_tran_examination.*','qpc.name as set_name')
          ->selectRaw('aes.start_time as assigned_start_time, aes.end_at as assigned_end_time, ec.is_nat_exam_format, CASE WHEN elps.end_time < NOW() THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete, CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam')
          ->orderBy('adm_tran_examination.examination_id', 'desc')
          ->get();

        if(permissionCheck(['admin_schedule_details_wise_paper_schedule_exam_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_schedule_exam_button = true;
        } else{
          $admin_schedule_details_wise_paper_schedule_exam_button = false;
        }

        if(permissionCheck(['admin_schedule_details_wise_paper_assignTeacherExam_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_assignTeacherExam_button = true;
        } else{
          $admin_schedule_details_wise_paper_assignTeacherExam_button = false;
        }

        if(permissionCheck(['admin_schedule_details_wise_paper_questionPaperTemplate_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_questionPaperTemplate_button = true;
        } else{
          $admin_schedule_details_wise_paper_questionPaperTemplate_button = false;
        }
        if(permissionCheck(['admin_schedule_details_wise_paper_leble_msg_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_leble_msg_button = true;
        } else{
          $admin_schedule_details_wise_paper_leble_msg_button = false;
        }
        if(permissionCheck(['exam_setup.off_line_paper_delete','All Permission'])){
          $off_line_paper_delete = true;
        } else{
          $off_line_paper_delete = false;
        }
        if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission'])){
          $off_line_paper_reviewer = true;
        } else{
          $off_line_paper_reviewer = false;
        }
        if(permissionCheck(['admin_schedule_details_wise_paper_start_exam_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_start_exam_button = true;
        } else{
          $admin_schedule_details_wise_paper_start_exam_button = false;
        }
        if(permissionCheck(['admin_schedule_details_wise_paper_resume_exam_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_resume_exam_button = true;
        } else{
          $admin_schedule_details_wise_paper_resume_exam_button = false;
        }
        if(permissionCheck(['admin_schedule_details_wise_paper_questions_details_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_questions_details_button = true;
        } else{
          $admin_schedule_details_wise_paper_questions_details_button = false;
        }
        if(permissionCheck(['admin_schedule_details_wise_paper_answer_paper_button', 'All Permission'])){
          $admin_schedule_details_wise_paper_answer_paper_button = true;
        } else{
          $admin_schedule_details_wise_paper_answer_paper_button = false;
        }
        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('schedule_exam', function($row) use($admin_schedule_details_wise_paper_schedule_exam_button){
                $btn = '';
                if($admin_schedule_details_wise_paper_schedule_exam_button){
                  $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                  if($row->total_student) {
                    $btn .= (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                  }
                }
                return $btn;
              })
              // ->addColumn('assign_teacher', function($row){

              //   $btn = '';
              //   if(permissionCheck(['admin_schedule_details_wise_paper_assignTeacherExam_button', 'All Permission'])){
              //     $btn .= ($row->total_teacher ? '<a href="'.route('schedule_exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('schedule_exam_setup.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</a>');
              //   }
              //   return $btn;
              // })
              ->addColumn('assign_teacher', function($row) use($admin_schedule_details_wise_paper_assignTeacherExam_button){
                $btn = '';
                if($admin_schedule_details_wise_paper_assignTeacherExam_button){
                    // Check if there are students assigned to this examination
                    if($row->total_student > 0) {
                        // Students are assigned, show normal assign teacher functionality
                        $btn .= ($row->total_teacher ? 
                            '<a href="'.route('schedule_exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'">
                                <i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'
                            </a>' : 
                            '<a class="btn btn-primary btn-sm" href="'.route('schedule_exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'">
                                '. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'
                            </a>'
                        );
                    } else {
                        // No students assigned, show disabled button with message
                        $btn .= '<button class="btn btn-secondary btn-sm" disabled title="'.__('adminstaticword.NoStudentsAssigned').'">
                                    '. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'
                                </button>
                                <small class="text-muted d-block">'.__('adminstaticword.NoStudentsMessage').'</small>';
                    }
                }
                return $btn;
              })
              ->addColumn('generate_paper', function($row){

                $btn = '';
                  $btn .= ($row->is_examination_paper_generate=='on' ? "Yes" : "No");
                return $btn;
              })
              ->addColumn('action', function($row) use ($examination_schedule_details_id, $admin_schedule_details_wise_paper_questionPaperTemplate_button, $admin_schedule_details_wise_paper_leble_msg_button, $off_line_paper_delete, $off_line_paper_reviewer, $admin_schedule_details_wise_paper_start_exam_button, $admin_schedule_details_wise_paper_resume_exam_button, $admin_schedule_details_wise_paper_questions_details_button, $admin_schedule_details_wise_paper_answer_paper_button) {

                if($row->exam_method == 'off')
                {

                  $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                  ';

                  if($admin_schedule_details_wise_paper_questionPaperTemplate_button){
                     if(!empty($row->pdf_question_paper)) {
                        $pdfUrl = asset('lms_media/upload_question_paper/' . $row->pdf_question_paper);
                        $btn .= '<div class="dropdown-divider"></div>
                        <a href="'.$pdfUrl.'" target="_blank" class="text-primary dropdown-item">View Question Paper</a>';
                      } else {
                        $btn .= '<div class="dropdown-divider"></div>
                        <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'preview']).'" class="text-primary dropdown-item">View Question Paper</a>';
                      }
                  }

                  $btn .=   '<div class="dropdown-divider"></div>';

                  $btn .= '<a href="javascript:;" class="text-primary dropdown-item change-generate-paper-status" data-id="'.$row->examination_id.'" data-action="'.route('schedule_exam_setup.change_generate_paper_status').'" data-inverse-status="'.($row->is_examination_paper_generate=='on' ? "off" : "on").'">'.($row->is_examination_paper_generate=='on' ? "Remove Generate" : "Generate").'</a>';

                  if($row->off_line_examination_paper_status != 'i') {
                    if($admin_schedule_details_wise_paper_leble_msg_button){
                      $leble_msg = $row->is_scheduled_selective_exam_paper == 'n' ? "Set  Exam Paper" : "Remove Schedule Exam Paper";
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("schedule_exam_setup.set_schedule_exam_paper",[$row->examination_id,$row->is_scheduled_selective_exam_paper]).'" class="text-primary dropdown-item">'.$leble_msg .'</a>';
                    }
                  }
                  if(empty($row->pdf_question_paper)) {
                      $btn .= '<div class="dropdown-divider"></div>
                          <a class="form-open-pdf text-primary dropdown-item" 
                            href="javascript:void(0);" 
                            data-examid="'.$row->examination_id.'" 
                            data-action="'.route("schedule_exam_setup.uploadQuestionPaper", $examination_schedule_details_id).'"
                            data-title="'.__('Upload Question Paper').'">
                          '.__('adminstaticword.Upload').' '.__('adminstaticword.question').' '.__('adminstaticword.paper').'
                          </a>';
                  }



                  if($off_line_paper_delete)
                  {
                    $btn .=   '<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("schedule_exam_setup.delete",$row->examination_id).'" method="post">
                    '.csrf_field().'
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>';
                  }

                  $btn .=   '</div>
                          </div>';

                  if($row->off_line_examination_paper_status == 'i')
                  {
                    // $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  else
                  {
                    if($off_line_paper_reviewer)
                    {
                      // $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                  }

                  return $btn;
                }
                else
                {
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                  if($admin_schedule_details_wise_paper_start_exam_button){
                    $btn .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">
                      '.csrf_field().'
                      <button type="submit" name="processed_examination" class="text-primary dropdown-item">Start Exam</button>
                    </form>';
                  }
                  if($row->assigned_start_time && $row->assigned_end_time==NULL)
                  {
                    if($admin_schedule_details_wise_paper_resume_exam_button){
                      $btn .= '<div class="dropdown-divider"></div><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="text-primary dropdown-item">Resume Exam</button></form>';
                    }
                  }
                  if($row->exam_method == 'on')
                  {
                    if($admin_schedule_details_wise_paper_questions_details_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="text-primary dropdown-item">Questions Details</a>';
                    }
                    if($admin_schedule_details_wise_paper_answer_paper_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'wa']).'" class="text-primary dropdown-item">Answer Paper</a>'; 
                    }
                  }
                  if(empty($row->pdf_question_paper)) {
                    $btn .= '<div class="dropdown-divider"></div>
                        <a class="form-open-pdf text-primary dropdown-item" 
                          href="javascript:void(0);" 
                          data-examid="'.$row->examination_id.'" 
                          data-action="'.route("schedule_exam_setup.uploadQuestionPaper", $examination_schedule_details_id).'"
                          data-title="'.__('Upload Question Paper').'">
                          <i class="ti-xs ti ti-file-text me-1"></i> '.__('adminstaticword.Upload').' '.__('adminstaticword.question').' '.__('adminstaticword.paper').'
                        </a>';
                  }


                  $btn .=   '</div></div>';
                  if($row->total_student_give_exam == 0)
                  {
                    // $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  return $btn;
                }
            })

              ->rawColumns(['assign_student','schedule_exam','assign_teacher','action','generate_paper'])
              ->make(true);
    } else {
      $this->data['examination_schedule_details_id'] = $examination_schedule_details_id;
      $this->data['order'] =  0;
      $this->data['dt_ajax_url'] = route('exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.schedule_exam.schedule_exam_list',$this->data);
    }

  }

  public function change_generate_paper_status(Request $request)
  {
    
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
              $data = ExaminationModel::findOrFail($request->id);
              $data->is_examination_paper_generate = $request->status;
              $data->save();
              //ActivityLog::create_activity_log('change status', 'Terms', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.generate').' '.__('adminstaticword.paper'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_examination_paper_generate == 'on') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function generate_paper(Request $request,$id)
  {
    
  /*  if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {*/
          DB::beginTransaction();
          try {
              $data = ExaminationModel::findOrFail($id);
              $data->is_examination_paper_generate = 'on';
              $data->save();
              //ActivityLog::create_activity_log('change status', 'Terms', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.generate').' '.__('adminstaticword.paper'),'title'=>$data->name];
             // return response()->json(['success' => ($data->is_examination_paper_generate == 'on') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
              //return redirect()->route('myexams.questionPaperTemplate',[$id,'preview']);
              Session::flash('success',__('adminstaticword.generate').' '.__('adminstaticword.paper').' Successfully.');
              return redirect(Route('myexams.questionPaperTemplate',[$id,'preview']));
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
    //  }
  //  }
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

  public function resultProcess(Request $request,$examination_id)
  {
   
    ExaminationResultDetailsModel::prepare_exam_result($examination_id);

    Session::flash('success',trans('flash.AddedSuccessfully'));
    return redirect(Route('exam_setup'));
  }

  public function Create(Request $request)
  {

    //$this->data['QuestionPaperMaster'] = QuestionPaperMasterModel::getInfo();
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();


    $this->data['schedule_details_id'] = $request->schedule_details_id;

    $this->data['schedule_details_perinfo'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule','adm_tran_examination_schedule.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
    ->join('courses','courses.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id')
    ->join('adm_mst_examination_name','adm_mst_examination_name.examination_name_id','adm_tran_examination_schedule.examination_name_id')
    ->where('examination_schedule_details_id',$request->schedule_details_id)
    ->first();


    if($request->ajax()) {



      $validator = Validator::make($request->all(), [
        //'course_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        'schedule_type' => 'required',
        'question_navigation' => 'required',
        'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
      ]);

      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exist');
        });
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

          'is_course_specific_question' => $request->has('is_course_specific_question') ? $request->input('is_course_specific_question') : 'n',

    			'shuffle_question'=>$request->input('shuffle_question'),
    			'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          //'is_template'=>'y',
          'duration'=>$sum_of_duration,
          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),

          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),

          'number_of_selective_exam_paper'=>!empty($request->input('number_of_selective_exam_paper'))  && $request->input('number_of_selective_exam_paper') != 0 ? $request->input('number_of_selective_exam_paper') : 1,

          'examination_schedule_id'=>!empty($request->input('examination_schedule_id'))?$request->input('examination_schedule_id'): null,
          'examination_schedule_details_id'=>!empty($request->input('examination_schedule_details_id'))?$request->input('examination_schedule_details_id'): null,



    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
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
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>$sum_of_duration,
    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>$request->input('result_publish_type'),

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          

    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
    		];


    		//Insert exam data and return insert id
    		//$examId = ExaminationModel::insertGetId($examData);



        for($i=1;$i<= $request->input('number_of_set');$i++ )
        {
          $examData['set_name_id']=$i;
          $examId = ExaminationModel::insertGetId($examData);
          ActivityLog::create_activity_log('create', 'Exam', $examId);          

        }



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

    				'course_id'=>$this->data['schedule_details_perinfo']->id,
    				'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,

    				

    				'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
    				'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
    				'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

    				'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            		//'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
    				'client_id'=>Auth::User()->client_id,
    				'created_by'=>Auth::User()->id
    			];
    			//Insert exam configuration details data and return insert id
    			$examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
          ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationId);          
    		}
        if($examConfigurationId && $examId && $examConfigurationDetailsId)
        {
          DB::commit();
          return \Response::json(['redirect_url' => Route('schedule_exam_setup.schedule_details_wise_paper',[$this->data['schedule_details_perinfo']->examination_schedule_details_id]), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Examination']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('schedule_exam_setup'));
        }
      }
      catch(\Throwable  $e){

        dd($e);

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('schedule_exam_setup'));
      }
    }
    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();


    $this->data['exam_type'] = $request->type;

  	$this->data['exam_type_arr'] = ['exam'=>'e','quiz'=>'q','assignment'=>'a'];
  	$this->data['exam_type_text'] = __('adminstaticword.exam');
  	if($request->type == 'quiz') {
  		$this->data['exam_type_text'] = __('adminstaticword.Quiz');
  	} else if($request->type == 'assignment') {
  		$this->data['exam_type_text'] = __('adminstaticword.Assignment');
  	}
  	$this->data['exam_config_ajax_url'] = route('schedule_exam_setup.examConfiguationAjax');
    $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();
    //dd($this->data['schedule_list']);
  	return view(view_admin.'.schedule_exam.create',$this->data);
  }


  public function template(Request $request)
  {

    $select_template = $request->select_template;


    $this->data['schedule_details_id'] = $request->schedule_details_id;
    //dd($request->examination_schedule_details_id);

    $this->data['schedule_details_perinfo'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule','adm_tran_examination_schedule.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
      ->join('courses',function($join){
      $join->on('adm_tran_examination_schedule_details.mst_courses_id', 'courses.mst_courses_id')
      ->on('adm_tran_examination_schedule.term_id','courses.term_id');
      })
      ->join('adm_mst_examination_name','adm_mst_examination_name.examination_name_id','adm_tran_examination_schedule.examination_name_id')
    ->where('examination_schedule_details_id',$request->examination_schedule_details_id)
    ->first();

    //dd($this->data['schedule_details_perinfo']);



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

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    else
    {
      $this->data['exam_config_ajax_url'] = route('schedule_exam_setup.examConfiguationAjax');
      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();
      return view(view_admin.'.schedule_exam.template',$this->data);
    }
  }
 
  public function edit(Request $request,$examination_id)
  {


    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.examination_schedule_id','ec.examination_schedule_details_id','ec.number_of_set','ec.number_of_suffle_set','ec.number_of_selective_exam_paper','ec.is_course_specific_question')->find($examination_id);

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
      ]);
      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$this->data['per_info']->examination_configuration_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exist');
        });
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

          'is_course_specific_question' => $request->has('is_course_specific_question') ? $request->input('is_course_specific_question') : null,
          
          'shuffle_question'=>$request->input('shuffle_question'),
          'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',

          //'is_template'=>'y',


          'total_marks'=>$request->input('total_marks'),
          
          //'map_template_id'=>$request->input('template_name'),
          'duration' =>$sum_of_duration,
          'client_id'=>Auth::User()->client_id,
          //'created_by'=>Auth::User()->id

          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),

          'number_of_selective_exam_paper'=>!empty($request->input('number_of_selective_exam_paper'))  && $request->input('number_of_selective_exam_paper') !=0 ? $request->input('number_of_selective_exam_paper') : 1,

          'examination_schedule_id'=>!empty($request->input('examination_schedule_id'))?$request->input('examination_schedule_id'): null,
          'examination_schedule_details_id'=>!empty($request->input('examination_schedule_details_id'))?$request->input('examination_schedule_details_id'): null,

        ];


        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);
        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);          


        //Set exam data
        $examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'exam_configuration_id'=>$this->data['per_info']->examination_configuration_id,
          'exam_method'=>$request->input('exam_method'),
          'name'=>$request->input('name'),
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'duration'=>$sum_of_duration,
          'instruction'=>$request->input('instruction'),
          'result_publish_type'=>$request->input('result_publish_type'),
          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          'client_id'=>Auth::User()->client_id
        ];


      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id',$examination_id)->update($examData);
        ActivityLog::create_activity_log('update', 'Exam', $examination_id);          
    

        $totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
        $examConfigurationDetailsId = [];
        $ch = 0;
       
        for($i=0;$i<$totalSection;$i++)
        {

          $examination_configuration_details_id = !empty($request->input('examination_configuration_details_id')[$i])?$request->input('examination_configuration_details_id')[$i]:NULL;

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
            'examination_configuration_id'=>$this->data['per_info']->examination_configuration_id,
            'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
            'course_id'=>!empty($request->input('course_id')[$i])?$request->input('course_id')[$i]:NULL,
            'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,
            'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
            'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
            'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

            'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            //'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=>Auth::User()->client_id,
            //'created_by'=>Auth::User()->id
          ];

          //dd($examConfigurationDetailsData);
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
          DB::commit();
    

          // ===================== Call SP to generate multi paper set ================= // (1,2,3,4)

          // ===================== Call SP to generate multi paper set =================

          
         	if($request->ajax())
          {

           return \Response::json(['redirect_url' => Route('schedule_exam_setup.schedule_details_wise_paper',[$this->data['per_info']->examination_schedule_details_id]), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Examination']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);
          	
          }
        
        }
        else
        {
        
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('schedule_exam_setup'));
        }
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('schedule_exam_setup'));
      }
    }


    $this->data['number_of_section'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->count();

    $this->data['section_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = $this->data['per_info']->exam_type;
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');

    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    $this->data['exam_config_ajax_url'] = route('schedule_exam_setup.examConfiguationAjax');

    $this->data['schedule_details_perinfo'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule','adm_tran_examination_schedule.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
     ->join('courses', function($join){
      $join->on('courses.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id')
      ->on('adm_tran_examination_schedule.term_id','courses.term_id');
      })
    ->join('adm_mst_examination_name','adm_mst_examination_name.examination_name_id','adm_tran_examination_schedule.examination_name_id')
    ->where('examination_schedule_details_id',$this->data['per_info']->examination_schedule_details_id)
    ->first();
    //dd($this->data['schedule_details']);
    return view(view_admin.'.schedule_exam.edit',$this->data);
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
            return redirect(Route('schedule_exam_setup'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('schedule_exam_setup'));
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
      return redirect(Route('schedule_exam_setup'));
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

    $this->data['client_course'] = Course::getClientCourse();

    //dd($request->examination_name_id,$request->exam_config_type,$request->exam_template_type);

    if($request->exam_config_type && $request->exam_template_type)
    {
      $returnHTML = view(view_admin.'.schedule_exam.exam_configuration', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      return response()->json(array('success' => true, 'html'=>$returnHTML) );
    }
  	else
  	{
  		return response()->json(array('success' => false, 'html'=>'') );
  	}   
  }

  public function schedule_exam(Request $request)
  {
    $this->data['id'] = $request->id;
    $returnHTML = view(view_admin.'.exam_setup.schedule_exam', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
    return response()->json(array('success' => true, 'html'=>$returnHTML, 'action' => route('exam_setup.schedule_exam.update')));
  }

  public function schedule_exam_update(Request $request)
  {
    if($request->post()) {
      $validator = Validator::make($request->all(), [
        'start_time' => 'required',
        'end_at' => 'required|after:start_time',
      ],
      [
        'end_at.after'=> 'End time should be greater than Start time', // custom message
      ]);
      if ($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      }
      DB::beginTransaction();
      try {
    		//Update Schedule Data
        $data = ExaminationModel::findOrFail($request->examination_id);
        $data->start_time = date('Y-m-d H:i:s', strtotime($request->start_time));
        $data->end_at = date('Y-m-d H:i:s', strtotime($request->end_at));
        $data->save();
				$examinations = ExaminationModel::leftJoin('adm_tran_examination_question as eq','eq.examination_id','adm_tran_examination.examination_id')
				->leftJoin('adm_tran_question as q',function($join){
				$join->on('q.question_id','eq.question_id')
				->where('q.question_type_id',6);
				})
				->where('adm_tran_examination.examination_id',$request->examination_id)
				->groupBy('adm_tran_examination.examination_id');
				$examinations = $examinations->selectRaw('sum(if(q.question_type_id=6,1,0)) as des_question');
				$examinations = $examinations->first();
				if($examinations->des_question == 0)
				{
					$is_update = ExaminationModel::where('adm_tran_examination.examination_id',$request->examination_id)->update(['examination_step_complete'=>'on']);
				}
        ActivityLog::create_activity_log('update', 'Exam', $request->examination_id);          
				DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Scheduled',['module'=>__('adminstaticword.Exam')]), 'success_details'=> trans('flash.ScheduledSuccessfully',['title'=>__('adminstaticword.Exam'),'date'=>date('d/m/Y', strtotime($request->start_time))])]);
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
          return redirect()
          ->back();
        Session::flash('error',trans('flash.AddErorr'));
        return false;
      }
    }
    else
    {
    	  return redirect()
          ->back();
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
            ActivityLog::create_activity_log('delete', 'Assign Exam Student', $value);          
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
            ActivityLog::create_activity_log('create', 'Assign Exam Student', '-100');          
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
              return redirect(Route('exam_setup'));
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






   
    $this->data['dt_ajax_url'] = route('exam_setup.getSssignStudentExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id);
   
    return view(view_admin.'.exam_setup.assign_student_exam',$this->data);
  }


  public function getSssignStudentExamAjax(Request $request,$examination_id)
  {
    if($request->ajax()) {

      $questions = new ExaminationModel;

      $questions = $questions->Join('adm_tran_assign_exam_student as aes','aes.examination_id','adm_tran_examination.examination_id');
      $questions = $questions->Join('users as u','u.id','aes.student_id');

      $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);
      $questions = $questions->where('u.role',2);

      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,aes.assign_exam_student_id,u.mobile")->get();


      

      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';


                    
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


  public function newSssignStudentExamAjax(Request $request,$examination_id)
  {
  	if($request->ajax()) {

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
      $questions = $questions->where('adm_tran_examination.examination_id',$examination_id);

      $questions = $questions->where('u.client_id',Auth::User()->client_id);

      $questions = $questions->whereNull('aes.student_id');
      $questions = $questions->groupBy('u.id');



      $questions = $questions->where('u.user_type','s');



      $programs = $questions->selectRaw("u.id as user_id,concat(u.fname,' ',if(u.mname,u.mname,' '),' ',u.lname) as name,u.email,u.mobile")->get();


      

      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" class="form-check-input all_select" name="student_id[]" value="'.$row->user_id.'">';


                    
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

  /* Assign Teacher to exam */
  public function assignTeacherExam(Request $request,$examination_id)
  {

   
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);
    $this->data['count_student'] = AssignExamStudentModel::where('examination_id',$examination_id)->count();
    $this->data['teacher_info'] = AssignExamTeacherModel::getPreExamAssignedUserCount($examination_id);


    if($request->isMethod('post')) {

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

            $getAuthStructureByCourse = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'ec.examination_schedule_details_id')
            ->join('courses','courses.mst_courses_id','esd.mst_courses_id')
            ->where('adm_tran_examination.examination_id',$examination_id)
            ->first('courses.academic_struct_id','courses.academic_group_id');

            //dd($getAuthStructureByCourse);
            $param['academic_struct_id'] = $getAuthStructureByCourse->academic_struct_id;
            $param['academic_group_id'] = $getAuthStructureByCourse->academic_group_id;
            $param['role_id'] = $role_id;
            $param['user_id'] = $value;
            $checkUserRoleOrAssign = RoleModel::checkUserRoleOrAssign($param);

            $saveData[] = [
            'examination_id'=>$examination_id,
            'schedule_user_type'=> "qpc", // Answer Paper Checker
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
            ActivityLog::create_activity_log('create', 'Assign Exam Teacher', '-100');          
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
          {
          // Session::flash('success',trans('flash.AddedSuccessfully'));
          Session::flash('success', trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.User')]));
          //return redirect(Route('exam_setup',$examination_id));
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
        // dd($e);
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }

    $this->data['dt_ajax_url'] = route('schedule_exam_setup.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('schedule_exam_setup.newSssignTeacherExamAjax',$examination_id);

    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    //$this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id);
   

    return view(view_admin.'.schedule_exam.assign_teacher_exam',$this->data);
  }

  public function assignTeacherExamDelete(Request $request,$assign_exam_teacher_id)
  {
    $per_info = AssignExamTeacherModel::find($assign_exam_teacher_id);
    try {

      DB::beginTransaction();

      $is_deleted = AssignExamTeacherModel::deleteAssignTeacherData($assign_exam_teacher_id);
      if($is_deleted)
      {
        DB::commit();

        Session::flash('success',trans('flash.DeletedSuccessfully'));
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
      $from_role_id = $request->from_role_id;
      $assign_role_id = $request->role_id;

      if (empty($assign_role_id) || empty($examination_id)) {
        return DataTables::of([])->make(true);
      }

      $result = User::select('users.id','users.fname','users.lname','users.email')
      ->selectRaw("users.id as user_id,concat(users.fname,' ',if(users.mname,users.mname,' '),' ',users.lname) as name,users.email")
      ->Join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
      ->leftJoin(DB::raw('(SELECT * FROM adm_tran_assign_exam_teacher WHERE adm_tran_assign_exam_teacher.role_id = '.$assign_role_id.' AND adm_tran_assign_exam_teacher.examination_id = '.$examination_id.') as t1'), function($join) {
          $join->on('t1.teacher_id', '=', 'users.id');
      })
      ->whereNull('t1.teacher_id')
      ->where('users.client_id',Auth::User()->client_id)
      ->where('users.user_type','!=',"s");
      
      if($from_role_id != ''){
        $result = $result->where('model_has_roles.role_id', $from_role_id);
      }     

      $result = $result->groupBy('users.id');
      $result = $result->get();


      

			return DataTables::of($result)
			  ->addIndexColumn()
			  ->addColumn('checkbox', function($row){
			        $btn = '<input type="checkbox" class="form-check-input all_select" name="teacher_id[]" value="'.$row->user_id.'">';
			        return $btn;
			    })
			  // ->addColumn('action', function($row){
			  //     $btn = '<div class="d-inline-block">
			  //               <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
			  //               <div class="dropdown-menu dropdown-menu-end m-0">
			  //                 <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->user_id.'" </a>
			  //                 <div class="dropdown-divider"></div>
			  //                 <form class="form-delete" id="form_delete_'.$row->user_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->user_id).'" method="post">
			  //                 '.csrf_field().'
			  //                 <button type="submit" class="dropdown-item text-danger">Delete</button>
			  //                 </form>
			  //               </div>
			  //             </div>';
			      
			  //     return $btn;
			  // })
			  ->rawColumns(['checkbox'])
			  ->make(true);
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


    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->find($examination_id);
    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;

    $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();

    
    if($request->ajax()) {



    	if($type == 'new')
    	{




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

				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				});


				$questions = $questions->whereNull('eq.question_id');
				$questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);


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

				if($request->input('course_id'))
				{

				  $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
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


				$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks')->get();



	      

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


			$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if(eq.weightage,eq.weightage,tqt.marks) as marks,eq.examination_question_id')->get();



      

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

	                              
	                              <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.str_replace(['<p>', '</p>'], '', $row->question_db).'" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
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




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['course_list'] = Course::getInfo();
    $this->data['library_list']=LibraryModel::getSelectOption();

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




      
      $validator = Validator::make($request->all(), [
        'examination_configuration_details_id' => 'required',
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

          if($request->ajax())
          {
            return true;
          }
          else
          {
            //Session::flash('success',trans('flash.AddedSuccessfully'));
            Session::flash('success',"You have successfuly added question.");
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
        $is_delete = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->delete();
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

      //dd($assigned_teacher_student_array);
      $total_assign_student = AssignExamStudentModel::where('examination_id',$examination_id)->count();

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
          

          /*Retrive Assign Student*/
          $assign_student_list = AssignExamStudentModel::where('examination_id',$examination_id)->select('assign_exam_student_id')->get()->toArray();

          $assign_student_list_key = array_keys($assign_student_list);

          dd($request->input());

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
          //dd($saveData);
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
              Session::flash('success',trans('flash.AddedSuccessfully'));
              return redirect(Route('schedule_exam_setup'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('schedule_exam_setup.assignTeacherExam',$examination_id));
          }
      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback();
 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('schedule_exam_setup.assignTeacherExam',$examination_id));
      }

    }
    else
    {
      Session::flash('error',trans('flash.AddErorr'));
      return redirect(Route('schedule_exam_setup.assignTeacherExam',$examination_id));
    }
  }

  public function assignTeacherExamDetails(Request $request,$assign_exam_teacher_id)
  {
    $this->data['primary_info']=$primary_info = AssignExamTeacherModel::where('assign_exam_teacher_id',$assign_exam_teacher_id)->first();



    $this->data['instruction_info'] = AssignExamTeacherModel::getExamTeacherStudentCount($primary_info->examination_id,$primary_info->assign_exam_teacher_id);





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
          return redirect(Route('schedule_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('schedule_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
     
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('schedule_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
      }
    }



    $examinations = new User;
    $examinations = $examinations->join('adm_tran_assign_exam_teacher as aet','aet.teacher_id','users.id');
    $examinations = $examinations->join('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','aet.assign_exam_teacher_id');

    $examinations = $examinations->join('adm_tran_examination as e','e.examination_id','aets.examination_id');
    $examinations = $examinations->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id');
    $examinations = $examinations->join('users as u_student','u_student.id','aes.student_id');

    $examinations = $examinations->where('aet.teacher_id',$primary_info->teacher_id);
    $examinations = $examinations->where('e.examination_id',$primary_info->examination_id);
    $examinations = $examinations->where('u_student.role',2);
   
    $examinations = $examinations->select('aets.assign_exam_teacher_student_id' ,'e.name','u_student.fname','u_student.lname','e.end_at','aets.paper_checking_status','aes.start_time')->get();

    $this->data['student_info'] = $examinations;




		$this->data['is_new'] = AssignExamTeacherStudentModel::where('examination_id',$primary_info->examination_id)->count() ? 'assing' : 'new';







		$this->data['dt_ajax_url'] = route('schedule_exam_setup.assignTeacherExamDetailsAjax',$assign_exam_teacher_id);
		$this->data['dt_ajax_url_new'] = route('schedule_exam_setup.newassignTeacherExamDetailsAjax',$primary_info->examination_id);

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
          $questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);
          if($request->input('marks'))
          {
            $questions = $questions->where('tqt.marks',$request->input('marks'));
          }
          if($request->input('question_difficulty_id'))
          {
            $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
          }
          if($request->input('course_id'))
          {
            $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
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


          $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if(eq.weightage,eq.weightage,tqt.marks) as marks,eq.examination_question_id')->get();       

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
    
      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
      $this->data['course_list'] = Course::getInfo();
      $this->data['library_list']=LibraryModel::getSelectOption();

      $this->data['examinations_list'] = ExaminationNameModel::getClientExaminationNameActive();





      $this->data['examination_configuration'] = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();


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
					$ExaminationQuestionId = ExaminationQuestionModel::insert($input);
          ActivityLog::create_activity_log('create', 'Exam Question', $ExaminationQuestionId);         					DB::commit();
					DB::commit();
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
    dd($loginrole);
    $next_action_role = RoleModel::where('dependent_role_id',$this->data['loginrole']->id)->first();

    $data_set['off_line_examination_paper_status'] = $status;
    $data_set['approver_id'] = $loginrole->id;

    if($approve_status == 'n'){
      $data_set['approver_id'] = null;
    } 

    ExaminationModel::where('examination_id',$examination_id)->update($data_set);
    ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
    Session::flash('success',"Your modefication complete");
    return redirect(Route('exam_setup'));
  }



  public function set_schedule_exam_paper(Request $request,  $exam_id, $status){
    $sql = ExaminationConfigurationModel::join('adm_tran_examination as e','e.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id');
    $sql->select('adm_mst_examination_configuration.number_of_selective_exam_paper','exam_configuration_id');
    $sql = $sql->where('e.examination_id', $exam_id);
    $result = $sql->first();

    $tot_selected = ExaminationModel::where(['exam_configuration_id' => $result->exam_configuration_id, 'is_scheduled_selective_exam_paper' => 'y'])->count();
    if($status == 'n'){
      //dd($result->number_of_selective_exam_paper);
      if($tot_selected >= $result->number_of_selective_exam_paper){
        Session::flash('error','Maximum selected scheduled paper would be '. $result->number_of_selective_exam_paper);
      } else {
        ExaminationModel::where(['examination_id' => $exam_id])->update(['is_scheduled_selective_exam_paper' => 'y']);
        ActivityLog::create_activity_log('update', 'Exam', $exam_id);         
        Session::flash('success','Scheduled exam paper has been selected');
      }
      
    } else {
      ExaminationModel::where(['examination_id' => $exam_id])->update(['is_scheduled_selective_exam_paper' => 'n']);
      ActivityLog::create_activity_log('update', 'Exam', $exam_id);         
      Session::flash('success','Scheduled exam paper has been removed');
    }

    return redirect()->back();

  }

  public function assign_hod(Request $request)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            $result = ExamScheduleModel::from('adm_tran_examination_schedule as es')
        ->select('es.*', 'c.title', 'esd.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->leftJoin('shedule_paper_allot_hod as spah', function ($join) use ($request) {
            $join->on('spah.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                 ->where('spah.user_id', '=', $request->hod_user_id);
        })
        ->whereNull('spah.shedule_paper_allot_hod_id');
        
            return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route('student_venue.assign_student',$row->examination_schedule_application_id).'" class="dropdown-item change-status" data-action=>'."Assign Learner".'</a>

                          <div class="dropdown-divider"></div>

                         <a href="'.route('student_venue.view_assign_student_details',$row->examination_schedule_application_id).'" class="dropdown-item change-status">'."View Details".'</a>

                          

                        </div>
                      </div>';
            //  $btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
      } 
      else
      {


        $results = User::select('users.*')
        ->join('model_has_roles as mhr', 'mhr.model_id', '=', 'users.id')
        ->join('roles as r', 'r.id', '=', 'mhr.role_id')
        ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
        ->where('users.is_deleted', 'n')
        ->where('users.client_id', Auth::User()->client_id)
        ->where('users.user_type', '!=', 'c')
        ->where(function ($query) {
            $query->where('cr.role_name', 'HOD')
                  ->orWhere('cr.role_name', 'hod')
                  ->orWhere('cr.role_name', 'Paper Creator')
                  ->orWhere('cr.role_name', 'Head of Department');
        })
        ->groupBy('users.id')
        ->orderBy('users.fname', 'ASC')
        ->get();

        $this->data['client_result'] = $results;

        $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();


        $this->data['title'] = __('adminstaticword.assigned').' '.__('adminstaticword.HOD');
        
        return view(view_admin.'.assign_hod.assign_hod_form', $this->data);
      }
  }

  public function allocatedpaperofhod(Request $request)
  {

   
    if ($request->ajax()) {
      try
      {
     /*   $examination_schedule_id = $request->es;
        $examination_schedule_details_id =  $request->esd;
        $examination_schedule_venue_id =  $request->esv;  
        $result = DB::table('adm_tran_examination_schedule_application as esa')
                    ->join('adm_tran_examination_schedule_applicnt_course as esac','esa.examination_schedule_application_id','esac.examination_schedule_application_id')
                    ->join('adm_tran_exam_schedule_student as ess', function($join) {
                      $join->on('esa.examination_schedule_id', '=', 'ess.examination_schedule_id');
                      $join->on('esa.registration_no', '=', 'ess.registration_no');
                    })
                    ->join('adm_tran_examination_schedule_details as esd', function($join) use($examination_schedule_details_id) {
                      $join->on('esd.courses_id', '=', 'esac.courses_id');
                      $join->where('esd.examination_schedule_details_id', '=', $examination_schedule_details_id);
                    })
                    ->leftJoin('adm_mst_venue_selection as vs', function($join) {
                      $join->on('vs.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id');
                      $join->on('vs.registration_no', '=', 'esa.registration_no');
                    })
                    ->where('esa.examination_schedule_id','=', $examination_schedule_id)
                    ->whereNotNull('vs.venue_selection_id')
                    ->select(['esa.*','ess.full_name','ess.district_id','ess.pincode','ess.registration_no','esac.examination_schedule_applicnt_course_id']); */

        $result = ExamScheduleModel::from('adm_tran_examination_schedule as es')
        ->select('es.*', 'esd.examination_schedule_details_id', 
        DB::raw("
              IF(
                  c.course_code IS NULL OR c.course_code = '',
                  c.title,
                  CONCAT(c.title, ' (', c.course_code, ')')
              ) AS title
          ")
        )
        ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses as c', function ($join) {
            $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
              ->on('c.term_id', '=', 'es.term_id');
            })
        // ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->leftJoin('shedule_paper_allot_hod as spah', function ($join) use ($request) {
            $join->on('spah.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                 ->where('spah.user_id', '=', $request->hod_user_id);
        });
        if($request->schedule_id)
        {
          $result =$result->where('es.examination_schedule_id',$request->schedule_id);
        }
        $result = $result->whereNull('spah.shedule_paper_allot_hod_id')
        ->get();

        return DataTables::of($result)
        ->addIndexColumn()
        ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }        
    }

    if($request->isMethod('post')) {
      //dd($request);

      $rule  =  array(
        'hod_user_id_remove' => 'required',
        'examination_schedule_details_id'=>'required||array'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {

          $rand_number = rand();


          //dd($request->input());

          $student_array = $request->input('examination_schedule_details_id');
          $hod_user_id_remove = $request->input('hod_user_id_remove');

          foreach($student_array as $key=>$val)
          {
            $input = array(
            /*  'examination_schedule_details_id' =>  $request->input('examination_schedule_details_id_remove'),
              'exam_schedule_venue_id' => $request->input('examination_schedule_venue_remove'),
              'examination_schedule_applicnt_course_id' => $user_id,
              'transaction_id'=>$rand_number,
              'is_auto_add_other_unallocated_paper'=>$request->input('is_same_value_op') == 'on' ? 'y':'n',
              'oparation_value'=>'r',
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id */

              'examination_schedule_details_id' =>  $val,
              'user_id' => $hod_user_id_remove,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );

            //dd($input);

            $data = ShedulePaperAllotHodModel::create($input);
            $data->save();
            $insertHodId = $data->shedule_paper_allot_hod_id;
            ActivityLog::create_activity_log('create', 'Schedule Paper Allot HOD', $insertHodId);         
          }
          DB::commit();

         // dd(123);

         //$createExamSheduleDetails = DB::select('call sp_venu_selection('.$rand_number.')');

          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Paper')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Paper')]));
          return redirect()->route('assign_hod');


        }
        catch(Exception $e) {

          dd($e);
          DB::rollback(); 
          return back();
        }
      }



    }


  }
  public function unallocatedpaperofhod(Request $request)
  {

   
    if ($request->ajax()) {
      try
      {
        // $examination_schedule_id = $request->es;
        // $examination_schedule_details_id =  $request->esd;
        // $examination_schedule_venue_id =  $request->esv;  
        // $result = DB::table('adm_tran_examination_schedule_application as esa')
        //             ->join('adm_tran_examination_schedule_applicnt_course as esac','esa.examination_schedule_application_id','esac.examination_schedule_application_id')
        //             ->join('adm_tran_exam_schedule_student as ess', function($join) {
        //               $join->on('esa.examination_schedule_id', '=', 'ess.examination_schedule_id');
        //               $join->on('esa.registration_no', '=', 'ess.registration_no');
        //             })
        //             ->join('adm_tran_examination_schedule_details as esd', function($join) use($examination_schedule_details_id) {
        //               $join->on('esd.courses_id', '=', 'esac.courses_id');
        //               $join->where('esd.examination_schedule_details_id', '=', $examination_schedule_details_id);
        //             })
        //             ->leftJoin('adm_mst_venue_selection as vs', function($join) {
        //               $join->on('vs.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id');
        //               $join->on('vs.registration_no', '=', 'esa.registration_no');
        //             })
        //             ->where('esa.examination_schedule_id','=', $examination_schedule_id)
        //             ->whereNotNull('vs.venue_selection_id')
        //             ->select(['esa.*','ess.full_name','ess.district_id','ess.pincode','ess.registration_no','esac.examination_schedule_applicnt_course_id']);

        //dd($request);
        $result = ExamScheduleModel::from('adm_tran_examination_schedule as es')
        ->select('es.*', 'esd.examination_schedule_details_id',
         DB::raw("
              IF(
                  c.course_code IS NULL OR c.course_code = '',
                  c.title,
                  CONCAT(c.title, ' (', c.course_code, ')')
              ) AS title
          "))
        ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses as c', function ($join) {
            $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
              ->on('c.term_id', '=', 'es.term_id');
            })
        // ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->leftJoin('shedule_paper_allot_hod as spah', function ($join) use ($request) {
            $join->on('spah.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
            ->where('spah.user_id', '=', $request->hod_user_id);
        });
        if($request->schedule_id)
        {
          $result =$result->where('es.examination_schedule_id',$request->schedule_id);
        }
        $result =$result->whereNotNull('spah.shedule_paper_allot_hod_id')
    
        ->get();

        return DataTables::of($result)
        ->addIndexColumn()
        ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }        
    }

    if($request->isMethod('post')) {
      

      $rule  =  array(
        'hod_user_id_add' => 'required',
        'examination_schedule_details_id'=>'required||array'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {

          $rand_number = rand();


          //dd($request->input());

          $student_array = $request->input('examination_schedule_details_id');
          $hod_user_id_remove = $request->input('hod_user_id_remove');

          foreach($student_array as $key=>$val)
          {
            /*
            $input = array(
             
              'examination_schedule_details_id' =>  $val,
              'user_id' => $hod_user_id_remove,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );

            //dd($input);

            $data = VenueSelectionTempModel::create($input);
            $data->save(); */

            ShedulePaperAllotHodModel::where('examination_schedule_details_id', $val)->delete();
            ActivityLog::create_activity_log('delete', 'Schedule Paper Allot HOD', '-100');         

          }
          DB::commit();

         // dd(123);

         //$createExamSheduleDetails = DB::select('call sp_venu_selection('.$rand_number.')');

          Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Paper')]));
          Session::flash('success_details', trans('flash.DeletedSuccessfully', ['title' => __('adminstaticword.Assigned') . ' ' . __('adminstaticword.Paper')]));
          return redirect()->route('assign_hod');


        }
        catch(Exception $e) {

          dd($e);
          DB::rollback(); 
          return back();
        }
      }



    }


  }
 public function uploadQuestionPaper(Request $request, $examination_schedule_details_id)
{
    if($request->isMethod('post')) {
        DB::beginTransaction();
        try {
            $request->validate([
                'pdf_question_paper' => 'required|mimes:pdf|max:5120', // 5MB max
            ]);

            $examinations = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
              ->where('ec.examination_schedule_details_id', $examination_schedule_details_id)
              ->select('adm_tran_examination.*')
              ->get();

            

            if($examinations->isEmpty()) {
                return response()->json(['status' => 'false', 'error' => 'No examination found.']);
            }

        foreach($examinations as $exam) {
            $file = $request->file('pdf_question_paper');

            $scheduleDetails = ExamScheduleDetailsModel::find($examination_schedule_details_id);
            $scheduleTitle = 'default_schedule';
            if($scheduleDetails) {
                $schedule = ExamScheduleModel::find($scheduleDetails->examination_schedule_id);
                $scheduleTitle = $schedule->schedule_title ?? 'default_schedule';
            }

            $scheduleTitleSafe = preg_replace('/[^A-Za-z0-9]/', '_', $scheduleTitle);
            $examNameSafe = preg_replace('/[^A-Za-z0-9]/', '_', $exam->name);

            $folder = 'upload_question_paper/' . $scheduleTitleSafe;

            $uploadedFileName = ImageHelper::file_upload($file, $folder, $exam->pdf_question_paper);

            $extension = $file->getClientOriginalExtension();
            $correctFileName = $examNameSafe . '.' . $extension;

            $oldPath = public_path('lms_media/' . $folder . '/' . $uploadedFileName);
            $newPath = public_path('lms_media/' . $folder . '/' . $correctFileName);

            if(file_exists($oldPath)) {
                rename($oldPath, $newPath);
            }

            $exam->pdf_question_paper = $scheduleTitleSafe . '/' . $correctFileName;
            $exam->updated_by = Auth::user()->id;
            $exam->save();
        }



            DB::commit();
            return response()->json([
                'status' => 'true',
                'success' => 'PDF uploaded successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'false',
                'error' => 'Upload failed: ' . $e->getMessage()
            ]);
        }
    }

    $this->data['schedule_details_id'] = $examination_schedule_details_id;
    $formHtml = view(view_admin.'.exam_setup.upload_question_paper', $this->data)->render();

    return response()->json([
        'html' => $formHtml,
        'action' => route('schedule_exam_setup.uploadQuestionPaper', $examination_schedule_details_id)
    ]);
}


	

}
