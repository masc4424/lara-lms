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

class QuestionPaperPrintController extends Controller
{
  public function scheduleDetailsWisePaperList(Request $request)
  {

    $this->data['exam_data'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->get('adm_tran_examination.examination_id');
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
          ->where('adm_tran_examination.client_id',Auth::User()->client_id);
         // ->where('ec.examination_schedule_details_id',$examination_schedule_details_id);

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      if($loginrole->show_partial_data == 'y')
      {
        $examinations = $examinations->where('aet.teacher_id',Auth::user()->id);
        $examinations = $examinations->where('aet.role_id',$loginrole->id);
      } 
      if($loginrole->dependent_role_id)
      {
       $examinations = $examinations->where('adm_tran_examination.approver_status','y');
        $examinations = $examinations->where('adm_tran_examination.approver_id',$loginrole->dependent_role_id);
      }    


      $examinations = $examinations->select('adm_tran_examination.*','qpc.name as set_name')
          ->selectRaw('aes.start_time as assigned_start_time, aes.end_at as assigned_end_time, ec.is_nat_exam_format, CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
          ->orderBy('adm_tran_examination.examination_id', 'desc');

      if($request->exam_name) {
        $examinations = $examinations->where('adm_tran_examination.name','like','%'.$request->exam_name.'%');
      }

      if ($request->input('search.value')) {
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
  
        return DataTables::of($examinations)
              ->addIndexColumn()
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

                $btn = ($row->total_teacher ? '<a href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</a>');
                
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
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'rp']).'" class="text-primary dropdown-item">Select for Print Verification </a>'; 
                    }
                    else if($row->off_line_examination_paper_status == 'rp')
                    {
                      $btn .=   '<div class="dropdown-divider"></div>
                      <a href="'.route("exam_setup.change_offline_paper_status",[$row->examination_id,'wp']).'" class="text-primary dropdown-item">Complete To Print Verification</a>'; 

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
                      <a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'preview']).'" class="text-primary dropdown-item">View Question Paper</a>';

                      if($row->is_examination_paper_generate != 'on') {
                        $leble_msg = $row->is_scheduled_selective_exam_paper == 'n' ? "Set Schedule Exam Paper" : "Remove Schedule Exam Paper";
                        $btn .=   '<div class="dropdown-divider"></div>
                        <a href="'.route("schedule_exam_setup.set_schedule_exam_paper",[$row->examination_id,$row->is_scheduled_selective_exam_paper]).'" class="text-primary dropdown-item">'.$leble_msg .'</a>';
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
                  $btn.= '<a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'off']).'" class="btn btn-primary btn-sm item-edit" target="_blank">Print</a>';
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
              ->rawColumns(['assign_student','schedule_exam','assign_teacher','action'])
              ->make(true);
    } else {
      if(!permissionCheck(['print_question_paper','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      //$this->data['examination_schedule_details_id'] = $examination_schedule_details_id;
      $this->data['order'] =  0;
      $this->data['dt_ajax_url'] = route('exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(view_admin.'.question_paper_print.schedule_exam_list',$this->data);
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
}
