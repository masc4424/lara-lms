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
use App\RoleModel;
use App\ClientRoleModel;
use App\Models\ActivityLog;


class ExamPaperAllotmentController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{

    
    if ($request->ajax()) {
      $current_datetime = date('Y-m-d H:i:s');

      $exam_schedule = ExamScheduleDetailsModel::join('adm_tran_examination_schedule AS es', 'adm_tran_examination_schedule_details.examination_schedule_id', 'es.examination_schedule_id');
      $exam_schedule = $exam_schedule->join('courses as c',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id', 'c.mst_courses_id')
             ->on('es.term_id','c.term_id');
            });
      $exam_schedule = $exam_schedule->join('adm_mst_program as p','p.program_id','c.program_id');
      $exam_schedule = $exam_schedule->join('adm_trn_term as t','t.term_id','c.term_id');
      //$exam_schedule = $exam_schedule->leftjoin('adm_mst_degree_type as dt','dt.degree_type_id','p.degree_type_id');
      
      $exam_schedule = $exam_schedule->join('adm_mst_examination_configuration as ec','ec.examination_schedule_details_id','adm_tran_examination_schedule_details.examination_schedule_details_id');

      $exam_schedule = $exam_schedule->select('adm_tran_examination_schedule_details.examination_schedule_details_id','t.term_name', DB::raw("CONCAT(c.title, ' (', c.course_code, ')') as course_title"),'p.name as program_name','es.schedule_title','es.start_date','es.end_date','es.publish_date','es.is_active','es.examination_schedule_id', 'ec.examination_configuration_id as exam_id');

      $exam_schedule = $exam_schedule->where(['adm_tran_examination_schedule_details.client_id' => Auth::user()->client_id]); 

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      if($loginrole->show_partial_data == 'y')
      {
        $exam_schedule = $exam_schedule->join('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');

        $exam_schedule = $exam_schedule->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id');

        $exam_schedule = $exam_schedule->where('aet.teacher_id',Auth::user()->id);

      }

      $exam_schedule = $exam_schedule->groupBy('adm_tran_examination_schedule_details.examination_schedule_details_id');
      $exam_schedule = $exam_schedule->where('t.is_active', 'y');

      // if($request->sort_by){
      //   if($request->sort_by == 'date_asc') {
      //     $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'asc');
      //   } else if($request->sort_by == 'date_dsc') {
      //     $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'desc');
      //   } else {
      //     $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'desc');
      //   }
      // }
      $exam_schedule = $exam_schedule->orderBy('adm_tran_examination_schedule_details.created_at', 'desc');

      if($request->input('exam_name')) {
        $exam_schedule = $exam_schedule->where('es.schedule_title', 'like', '%' . $request->input('exam_name') . '%');
      }
      if ($request->input('search.value')) {
        $exam_schedule = $exam_schedule->get();
      }
    
    if(permissionCheck(['admin_assign_evaluator_add_exam_button', 'All Permission'])){
      $admin_assign_evaluator_add_exam_button = true;
    } else{
      $admin_assign_evaluator_add_exam_button = false;
    }
    if(permissionCheck(['admin_assign_evaluator_paper_generate_button', 'All Permission'])){
      $admin_assign_evaluator_paper_generate_button = true;
    } else{
      $admin_assign_evaluator_paper_generate_button = false;
    }
    if(permissionCheck(['admin_assign_evaluator_schedule_on_button', 'All Permission'])){
      $admin_assign_evaluator_schedule_on_button = true;
    } else{
      $admin_assign_evaluator_schedule_on_button = false;
    }
    if(permissionCheck(['admin_assign_evaluator_status_button', 'All Permission'])){
      $admin_assign_evaluator_status_button = true;
    } else{
      $admin_assign_evaluator_status_button = false;
    }
    if(permissionCheck(['admin_assign_evaluator_allotment_button', 'All Permission'])){
      $admin_assign_evaluator_allotment_button = true;
    } else{
      $admin_assign_evaluator_allotment_button = false;
    }

    return DataTables::of($exam_schedule)
      ->addIndexColumn()
      ->addColumn('add_exam', function($row) use($admin_assign_evaluator_add_exam_button, $admin_assign_evaluator_paper_generate_button){
        $btn = '';
        if($admin_assign_evaluator_add_exam_button){
          $btn .= '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
        }
        if($row->is_examination_paper_generate == 'on') {
          if($admin_assign_evaluator_paper_generate_button){
            $btn .= ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
          }
        }
        return $btn;
      })

      ->addColumn('schedule_on', function($row) use($admin_assign_evaluator_schedule_on_button){
        $btn = '';
        if($admin_assign_evaluator_schedule_on_button){
          $btn .= '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
        }
          return $btn;
        })

      ->addColumn('status', function($row) use($admin_assign_evaluator_status_button){
        $btn = '';
        if($admin_assign_evaluator_status_button){
          $btn .= '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
        }
        return $btn;

      })

      ->addColumn('action', function($row) use($admin_assign_evaluator_allotment_button){
            $btn = '';
            if($row->exam_id > 0){
              if($admin_assign_evaluator_allotment_button){
                $btn.= '<a href="'.route('schedule_exam_setup.paper_allotment.schedule_details_wise_paper',[$row->examination_schedule_details_id]).'" class="btn btn-sm btn-icon " data-title=""><i class="text-primary ti ti-eye"></i></a>';
              }
            } 
            
          return $btn;
        })
      
      
      ->rawColumns(['add_exam','schedule_on','status','action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $this->data['dt_ajax_url'] = route('schedule_exam_setup.getAjax');        

        $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();

        $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
        $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

        $this->data['courses'] = Course::getClientCourse();

        return view(view_admin.'.schedule_exam_paper_allotment.index',$this->data);

      }
		
	  }

  public function scheduleDetailsWisePaper(Request $request,$examination_schedule_details_id)
  {

  
    if(!permissionCheck(['exam_setup','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $this->data['exam_data'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->where('ec.examination_schedule_details_id', $examination_schedule_details_id)->first('adm_tran_examination.examination_id');
   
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
          ->join('adm_mst_question_paper_set as qpc', 'qpc.question_paper_set_id','adm_tran_examination.set_name_id')
          ->groupBy('adm_tran_examination.examination_id')
          ->where('adm_tran_examination.exam_type',$examType)
          ->where('adm_tran_examination.client_id',Auth::User()->client_id)
          ->where('ec.examination_schedule_details_id',$examination_schedule_details_id)
          ->where('adm_tran_examination.is_scheduled_selective_exam_paper','y');

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      if($loginrole->show_partial_data == 'y')
      {


        $examinations = $examinations->where('aet.teacher_id',Auth::user()->id);
        $examinations = $examinations->where('aet.role_id',$loginrole->id);
        $dependent_role_id = $loginrole->dependent_role_id;



        $examinations = $examinations->where(function($con) use ($dependent_role_id){

          if($dependent_role_id)
          {
            $con = $con->where('adm_tran_examination.approver_status','y');
            $con = $con->where('adm_tran_examination.approver_id',$dependent_role_id);
          }
          else
          {
            $con = $con->whereNull('adm_tran_examination.approver_id');
          }
         
        });

      } 
      if($loginrole->dependent_role_id)
      {
        $examinations = $examinations->where('adm_tran_examination.approver_status','y');
        $examinations = $examinations->where('adm_tran_examination.approver_id',$loginrole->dependent_role_id);
      }  


          $examinations = $examinations->select('adm_tran_examination.*','qpc.name as set_name')
          ->selectRaw('aes.start_time as assigned_start_time, aes.end_at as assigned_end_time, ec.is_nat_exam_format,  CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher, GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
          ->get();

        if(permissionCheck(['admin_assign_evaluator_assign_student_button', 'All Permission'])){
          $admin_assign_evaluator_assign_student_button = true;
        } else{
          $admin_assign_evaluator_assign_student_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_schedule_exam_button', 'All Permission'])){
          $admin_assign_evaluator_schedule_exam_button = true;
        } else{
          $admin_assign_evaluator_schedule_exam_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_assign_teacher_button', 'All Permission'])){
          $admin_assign_evaluator_assign_teacher_button = true;
        } else{
          $admin_assign_evaluator_assign_teacher_button = false;
        }
        if(permissionCheck(['exam_setup.off_line_paper_reviewer','All Permission'])){
          $off_line_paper_reviewer = true;
        } else{
          $off_line_paper_reviewer = false;
        }
        if(permissionCheck(['admin_assign_evaluator_questionPaperTemplate_button','All Permission'])){
          $admin_assign_evaluator_questionPaperTemplate_button = true;
        } else{
          $admin_assign_evaluator_questionPaperTemplate_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_lable_msg_button','All Permission'])){
          $admin_assign_evaluator_lable_msg_button = true;
        } else{
          $admin_assign_evaluator_lable_msg_button = false;
        }
        if(permissionCheck(['exam_setup.off_line_paper_delete','All Permission'])){
          $off_line_paper_delete = true;
        } else{
          $off_line_paper_delete = false;
        }
        if(permissionCheck(['admin_assign_evaluator_start_exam_button','All Permission'])){
          $admin_assign_evaluator_start_exam_button = true;
        } else{
          $admin_assign_evaluator_start_exam_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_resume_exam_button','All Permission'])){
          $admin_assign_evaluator_resume_exam_button = true;
        } else{
          $admin_assign_evaluator_resume_exam_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_questions_details_button','All Permission'])){
          $admin_assign_evaluator_questions_details_button = true;
        } else{
          $admin_assign_evaluator_questions_details_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_answer_paper_button','All Permission'])){
          $admin_assign_evaluator_answer_paper_button = true;
        } else{
          $admin_assign_evaluator_answer_paper_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_paper1_button','All Permission'])){
          $admin_assign_evaluator_paper1_button = true;
        } else{
          $admin_assign_evaluator_paper1_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_paper2_button','All Permission'])){
          $admin_assign_evaluator_paper2_button = true;
        } else{
          $admin_assign_evaluator_paper2_button = false;
        }

        if(permissionCheck(['admin_assign_evaluator_paper3_button','All Permission'])){
          $admin_assign_evaluator_paper3_button = true;
        } else{
          $admin_assign_evaluator_paper3_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_paper4_button','All Permission'])){
          $admin_assign_evaluator_paper4_button = true;
        } else{
          $admin_assign_evaluator_paper4_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_docpaper1_button','All Permission'])){
          $admin_assign_evaluator_docpaper1_button = true;
        } else{
          $admin_assign_evaluator_docpaper1_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_docpaper2_button','All Permission'])){
          $admin_assign_evaluator_docpaper2_button = true;
        } else{
          $admin_assign_evaluator_docpaper2_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_docpaper3_button','All Permission'])){
          $admin_assign_evaluator_docpaper3_button = true;
        } else{
          $admin_assign_evaluator_docpaper3_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_docpaper4_button','All Permission'])){
          $admin_assign_evaluator_docpaper4_button = true;
        } else{
          $admin_assign_evaluator_docpaper4_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_downloadpdfpaper_button','All Permission'])){
          $admin_assign_evaluator_downloadpdfpaper_button = true;
        } else{
          $admin_assign_evaluator_downloadpdfpaper_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_downloaddocpaper_button','All Permission'])){
          $admin_assign_evaluator_downloaddocpaper_button = true;
        } else{
          $admin_assign_evaluator_downloaddocpaper_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_student_result_button','All Permission'])){
          $admin_assign_evaluator_student_result_button = true;
        } else{
          $admin_assign_evaluator_student_result_button = false;
        }
        if(permissionCheck(['admin_assign_evaluator_delete_button','All Permission'])){
          $admin_assign_evaluator_delete_button = true;
        } else{
          $admin_assign_evaluator_delete_button = false;
        }


        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('assign_student', function($row) use($admin_assign_evaluator_assign_student_button){
                $btn = '';
                if($admin_assign_evaluator_assign_student_button){
                  $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                  if($row->is_examination_paper_generate == 'on') {
                    $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
                  }
                }
                return $btn;
              })
              ->addColumn('schedule_exam', function($row) use($admin_assign_evaluator_schedule_exam_button){
                $btn = '';
                if($admin_assign_evaluator_schedule_exam_button){
                  $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                  if($row->total_student) {
                    $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                  }
                }
                return $btn;
              })
              ->addColumn('assign_teacher', function($row) use($admin_assign_evaluator_assign_teacher_button){

                $btn = '';
                if($admin_assign_evaluator_assign_teacher_button){
                  $btn = ($row->total_teacher ? '<a href="'.route('schedule_exam_setup.paper_allotment.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('schedule_exam_setup.paper_allotment.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              // ->addColumn('no_total_student', function($row){
              //   $btn = '';
              //   if($row->exam_method == 'off')
              //   {
              //     $btn .= '123';
              //   }               
              //   return $btn;
              // })
              // ->addColumn('no_of_allocate_student', function($row){
              //   $btn = '';
              //   if($row->exam_method == 'off')
              //   {
              //     $btn .= '456';
              //   }               
              //   return $btn;
              // })
              // ->addColumn('not_allocate_student_student', function($row){
              //   $btn = '';
              //   if($row->exam_method == 'off')
              //   {
              //     $btn .= '789';
              //   }               
              //   return $btn;
              // })
              ->addColumn('action', function($row) use($off_line_paper_reviewer, $admin_assign_evaluator_questionPaperTemplate_button, $admin_assign_evaluator_lable_msg_button, $off_line_paper_delete, $admin_assign_evaluator_start_exam_button, $admin_assign_evaluator_resume_exam_button, $admin_assign_evaluator_questions_details_button, $admin_assign_evaluator_answer_paper_button, $admin_assign_evaluator_paper1_button, $admin_assign_evaluator_paper2_button, $admin_assign_evaluator_paper3_button, $admin_assign_evaluator_paper4_button, $admin_assign_evaluator_docpaper1_button, $admin_assign_evaluator_docpaper2_button, $admin_assign_evaluator_docpaper3_button, $admin_assign_evaluator_docpaper4_button, $admin_assign_evaluator_downloadpdfpaper_button, $admin_assign_evaluator_downloaddocpaper_button, $admin_assign_evaluator_student_result_button, $admin_assign_evaluator_delete_button){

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
                    if($admin_assign_evaluator_questionPaperTemplate_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'preview']).'" class="text-primary dropdown-item">View Question Paper</a>';
                    }
                    if($row->is_examination_paper_generate != 'on') {
                      if($admin_assign_evaluator_lable_msg_button){
                        $leble_msg = $row->is_scheduled_selective_exam_paper == 'n' ? "Set Schedule Exam Paper" : "Remove Schedule Exam Paper";
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("schedule_exam_setup.set_schedule_exam_paper",[$row->examination_id,$row->is_scheduled_selective_exam_paper]).'" class="text-primary dropdown-item">'.$leble_msg .'</a>';
                      }
                    }   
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


                  if($admin_assign_evaluator_start_exam_button){
                    $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                              <form class="pre-process-examination" name="pre_process_examination" method="post" action="'.route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">
                                '.csrf_field().'
                                <button type="submit" name="processed_examination" class="text-primary dropdown-item">Start Exam</button>
                              </form>';
                  }

                  if($row->assigned_start_time && $row->assigned_end_time==NULL)
                  {
                    if($admin_assign_evaluator_resume_exam_button){
                      $btn .= '<div class="dropdown-divider"></div><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="text-primary dropdown-item">Resume Exam</button></form>';
                    }
                  }

                  if($row->exam_method == 'on')
                  {
                    if($admin_assign_evaluator_questions_details_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="text-primary dropdown-item">Questions Details</a>';
                    }
                    if($admin_assign_evaluator_answer_paper_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'wa']).'" class="text-primary dropdown-item">Answer Paper</a>'; 
                    }
                  }
                  else
                  {
                  
                      if($row->is_nat_exam_format == "y"){
                        
                        // PDF //
                        if($admin_assign_evaluator_paper1_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',1]).'" class="text-primary dropdown-item">Download PDF Question Paper-1</a>';
                        }
                        if($admin_assign_evaluator_paper2_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',2]).'" class="text-primary dropdown-item">Download PDF Question Paper-2</a>';
                        }  
                        if($admin_assign_evaluator_paper3_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',3]).'" class="text-primary dropdown-item">Download PDF Question Paper-3</a>';
                        }  
                        if($admin_assign_evaluator_paper4_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off',4]).'" class="text-primary dropdown-item">Download PDF Question Paper-4</a>';  
                        }
                        // DOC // 
                        
                        if($admin_assign_evaluator_docpaper1_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',1]).'" class="text-primary dropdown-item">Download DOC Question Paper-1</a>';
                        }
                        if($admin_assign_evaluator_docpaper2_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',2]).'" class="text-primary dropdown-item">Download DOC Question Paper-2</a>';
                        }
                        if($admin_assign_evaluator_docpaper3_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',3]).'" class="text-primary dropdown-item">Download DOC Question Paper-3</a>';
                        }
                        if($admin_assign_evaluator_docpaper4_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                          <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc_con_img',4]).'" class="text-primary dropdown-item">Download DOC Question Paper-4</a>';
                        }
                      } else {
                        if($admin_assign_evaluator_downloadpdfpaper_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="text-primary dropdown-item">Download PDF Question Paper</a>';  
                        }
                        if($admin_assign_evaluator_downloaddocpaper_button){
                          $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'doc']).'" class="text-primary dropdown-item">Download DOC Question Paper</a>';
                        }
                      }

                  }               

                  if($admin_assign_evaluator_student_result_button){
                    $btn .=   '<div class="dropdown-divider"></div>
                              <a href="'.route("myexams.adminResult",$row->examination_id).'" class="text-primary dropdown-item">Student Result</a>';                    
                  }

                           
                  if(5 == 6)
                  {
                    if($admin_assign_evaluator_delete_button){
                      $btn .=   '<div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("exam_setup.delete",$row->examination_id).'" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                    }
                  }
                  if($row->result_publish_type=='ba' && $row->result_process_status!='c')
                  {
                    // $btn .=   '<div class="dropdown-divider"></div>
                    //           <a href="'.route("exam_setup.resultProcess",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><button type="submit" class="dropdown-item text-warning">Result Process</button></a>';
                  }
                  $btn .=   '</div>
                          </div>';
                  if($row->total_student_give_exam == 0)
                  {
                    // $btn.= '<a href="'.route("exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  return $btn;

                }


              })
              ->rawColumns(['assign_student','schedule_exam','assign_teacher','no_total_student','no_of_allocate_student','not_allocate_student_student'])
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
      return view(view_admin.'.schedule_exam_paper_allotment.schedule_exam_list',$this->data);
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
     ->join('courses',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id', 'courses.mst_courses_id')
             ->on('adm_tran_examination_schedule.term_id','courses.term_id');
            })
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

     

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('schedule_exam_setup'));
      }
    }
    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();


    $this->data['exam_type'] = $request->type;

  	$this->data['exam_type_arr'] = ['exam'=>'e','quiz'=>'q','assignment'=>'a'];
  	$this->data['exam_type_text'] = __('adminstaticword.Exam');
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

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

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


    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.examination_schedule_id','ec.examination_schedule_details_id','ec.number_of_set','ec.number_of_suffle_set','ec.number_of_selective_exam_paper')->find($examination_id);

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
          //'exam_type'=>$request->input('exam_type'),
          'name'=>$request->input('name'),
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          
          //'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):'off',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',


          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'duration'=>$sum_of_duration,
          'instruction'=>$request->input('instruction'),
          'result_publish_type'=>$request->input('result_publish_type'),

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,

          'client_id'=>Auth::User()->client_id,
                //'created_by'=>Auth::User()->id
        ];
      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id',$this->data['per_info']->examination_schedule_details_id)->update($examData);
        ActivityLog::create_activity_log('update', 'Exam', $this->data['per_info']->examination_schedule_details_id);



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

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    $this->data['exam_config_ajax_url'] = route('schedule_exam_setup.examConfiguationAjax');

    $this->data['schedule_details_perinfo'] = ExamScheduleDetailsModel::join('adm_tran_examination_schedule','adm_tran_examination_schedule.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id')
    ->join('courses',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id', 'courses.mst_courses_id')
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
  	$this->data['exam_type_text'] = __('adminstaticword.Exam');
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
            ActivityLog::create_activity_log('delete', 'Assign Student Exam', $value);
            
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
    $this->data['teacher_info'] = AssignExamTeacherModel::getPostExamAssignedStudentCount($examination_id);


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
              ActivityLog::create_activity_log('create', 'Assign Exam Student', $value);
            }

          }
        else
        {

          foreach ($teacher_array as $key => $value) {

            $getAuthStructureByCourse = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'ec.examination_schedule_details_id')

            ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')

            ->join('courses',function($join){
              $join->on('courses.mst_courses_id','esd.mst_courses_id')
              ->on('es.term_id','courses.term_id');
            })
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
            'schedule_user_type'=> "apc", // Answer Paper Checker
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
          Session::flash('success_details', trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.User')]));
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
      catch(\Throwable  $e){ dd($e);
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }

    $this->data['dt_ajax_url'] = route('schedule_exam_setup.paper_allotment.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('schedule_exam_setup.paper_allotment.newSssignTeacherExamAjax',$examination_id);

    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    //$this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id);
   

    return view(view_admin.'.schedule_exam_paper_allotment.assign_teacher_exam',$this->data);
  }

  public function assignTeacherExamDelete(Request $request,$assign_exam_teacher_id)
  {
    $per_info = AssignExamTeacherModel::find($assign_exam_teacher_id);
    try {

      DB::beginTransaction();

      $is_deleted = AssignExamTeacherModel::deleteAssignTeacherData($assign_exam_teacher_id);
      if($is_deleted)
      {
        ActivityLog::create_activity_log('create', 'Assign Exam Teacher', $assign_exam_teacher_id);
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
      
      //dd($result);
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

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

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
          ActivityLog::create_activity_log('create', 'Exam', $examination_id);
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

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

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


      $total_assign_student = AssignExamStudentModel::where('examination_id',$examination_id)->count();
      $teacher_student_intrgrate = array_sum($assigned_teacher_student_array);

      $validator->after(function ($validator) use($total_assign_student,$teacher_student_intrgrate)
      {
        if($total_assign_student < $teacher_student_intrgrate)
        {
          $validator->errors()->add('student_count', 'Mismatch ! Your Integrate Student Not Matching on count of Assigned Student');   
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
              Session::flash('success',trans('flash.AddedSuccessfully'));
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

    $examinations = $examinations->where('aet.teacher_id',$primary_info->teacher_id);
    $examinations = $examinations->where('e.examination_id',$primary_info->examination_id);
    $examinations = $examinations->where('u_student.role',2);
   
    $examinations = $examinations->select('aets.assign_exam_teacher_student_id' ,'e.name','u_student.fname','u_student.lname','e.end_at','aets.paper_checking_status','aes.start_time')->get();

    $this->data['student_info'] = $examinations;




		$this->data['is_new'] = AssignExamTeacherStudentModel::where('examination_id',$primary_info->examination_id)->count() ? 'assing' : 'new';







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








      $this->data['term_list'] = Terms::getClientTerms();
      $this->data['programs'] = ProgramModel::getClientProgram();

      $this->data['title']="Create new question paper";
      
      $this->data['exam_type'] = $this->data['per_info']->exam_type;
      $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

      $this->data['exam_type_text'] = __('adminstaticword.Exam');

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
          ActivityLog::create_activity_log('create', 'Offline Question Lebel', $leble);

          $url = route('exam_setup.assignQuestionSelectionOffline', [$examination_id,$examination_configuration_details_id,$sl_id,$leble]);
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
          ActivityLog::create_activity_log('create', 'Exam Question', $ExaminationQuestionId);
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
    ActivityLog::create_activity_log('change offline paper status', 'Exam', $examination_id);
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
      Session::flash('success','Scheduled exam paper has been removed');
    }

    return redirect()->back();

  }

  public function AutoPaperAllotment(Request $request, $exam_id){
    $result = DB::select('call AutoPaperChakerAllocation('.$exam_id.')');
    ActivityLog::create_activity_log('create', 'Assign Exam Teacher Student', $exam_id);
    Session::flash('success','Auto Allotment completed');
    return redirect()->back();
  }

  public function assignTeacherStudentExamList(Request $request, $examination_id = null, $assigned_teacher_id = null){
    $this->data['per_info'] = ExaminationModel::getInfo($examination_id);
    $this->data['count_student'] = AssignExamStudentModel::where('examination_id',$examination_id)->count();
    $this->data['teacher_info'] = AssignExamTeacherModel::assignedTeacherDetails($examination_id,$assigned_teacher_id);
    $this->data['teacher_list'] = AssignExamTeacherModel::getPostExamAssignedTeacher($examination_id,$assigned_teacher_id);

    //dd($this->data['teacher_list']);
    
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
            ->join('courses','courses.id','esd.courses_id')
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
            'schedule_user_type'=> "apc", // Answer Paper Checker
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
          Session::flash('success',trans('flash.AddedSuccessfully'));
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
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }

    $this->data['dt_ajax_url'] = route('schedule_exam_setup.paper_allotment.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('schedule_exam_setup.paper_allotment.assignedTeacherStudentExamAjax',[$examination_id,$assigned_teacher_id]);

    $this->data['role_list'] = ClientRoleModel::getCLientRole();
    //$this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id); newSssignTeacherExamAjax
   

    return view(view_admin.'.schedule_exam_paper_allotment.assign_teacher_student_exam',$this->data);
  }


  public function assignedTeacherStudentExamAjax(Request $request,$examination_id = null, $assigned_teacher_id = null)
  {


   	if($request->ajax()) {

      $result = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
              ->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','=', 'aets.assign_exam_student_id')
              ->join('adm_tran_foil_registration_question_papper as frqp', function($join) use($examination_id, $assigned_teacher_id) {
                $join->on('frqp.examination_id','=','aets.examination_id');
                $join->on('frqp.foil_registration_question_papper_id','=','aes.foil_registration_question_papper_id');                
              })
              ->where('aets.examination_id', $examination_id)
              ->where('aets.assign_exam_teacher__id', $assigned_teacher_id)

              ->select('frqp.registration_no', 'aets.assign_exam_student_id','aets.examination_id')
              ->get();
      

      
      //dd($result);
			return DataTables::of($result)
			  ->addIndexColumn()
			  ->addColumn('checkbox', function($row){
			        $btn = '<input type="checkbox" class="form-check-input all_select" name="assign_exam_student_id[]" value="'.$row->assign_exam_student_id.'">';
			        return $btn;
			    })
			  ->addColumn('action', function($row){
          
			      $btn = '<div class="d-inline-block">
			                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
			                <div class="dropdown-menu dropdown-menu-end m-0">
			                  <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->assign_exam_student_id.'" </a>
			                  <div class="dropdown-divider"></div>
			                  <form class="form-delete" id="form_delete_'.$row->assign_exam_student_id.'">
			                  '.csrf_field().'
			                  <button type="submit" class="dropdown-item text-danger">Move</button>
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

  public function reAllocateStudent(Request $request,$examination_id){
    if($request->isMethod('post')) {
        try {
          $resultUpdate = 0;


          $from_assign_exam_teacher_id = $request->input('from_assign_exam_teacher_id');
          $assign_exam_teacher_id = $request->input('assign_exam_teacher_id');
          $assign_exam_student_id_array = $request->input('assign_exam_student_id');
          DB::beginTransaction();     
          //dd($examination_id);
          foreach ($assign_exam_student_id_array as $key => $value) {
            $resultUpdate =  AssignExamTeacherStudentModel::where(['assign_exam_teacher__id'=>$from_assign_exam_teacher_id,'examination_id' => $examination_id, 'assign_exam_student_id' => $value])->update(['assign_exam_teacher__id'=>$assign_exam_teacher_id]);
            ActivityLog::create_activity_log('update', 'Assign Exam Teacher Student', $value);

            //dd($resultUpdate);
          }

        if($resultUpdate)
        {
         
         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {
             
          // Session::flash('success',trans('flash.AddedSuccessfully'));
          Session::flash('success', trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.Users')]));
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
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup.assignTeacherExam',$examination_id));
        return redirect()->back();
      }
    }
  }


}

