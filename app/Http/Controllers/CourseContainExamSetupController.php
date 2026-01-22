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
use App\Terms;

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
use App\CourseContentModel;
use App\ClientSettingsValueModel;
use App\Models\ActivityLog;
use App\Models\ExaminationLessonPlanSchedule;

class CourseContainExamSetupController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{

    if ($request->ajax()) {


      $examType = $request->exam_type;
      $examinations = ExaminationModel::leftJoin('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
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
                                      	->whereNotNull('aes1.start_time');
                                      })
                                      ->leftJoin('adm_tran_question as q',function($join){
                                        $join->on('q.question_id','eq.question_id')
                                        ->where('q.question_type_id',6);
                                      })
                                      ->groupBy('adm_tran_examination.examination_id')
                                      ->where('adm_tran_examination.exam_type',$examType)
                                      ->where('adm_tran_examination.client_id',Auth::User()->client_id);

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




                                    


                                      $examinations = $examinations->select('adm_tran_examination.*')
                                      ->selectRaw('CASE WHEN adm_tran_examination.status = "on" THEN "Generated" else "In Progress" END AS examination_status, count(DISTINCT aet.teacher_id) as total_teacher,GROUP_CONCAT(DISTINCT users.full_name,",") AS teachers_name,count(DISTINCT aes.student_id) as total_student,count(DISTINCT aes1.student_id) as total_student_give_exam,sum(if(q.question_type_id=6,1,0)) as des_question')
                                      ->get();

        //dd($examinations);

        return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('assign_student', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
                if($row->is_examination_paper_generate == 'on') {
                  $btn = ($row->total_student ? '<a href="'.route('course_contain_exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" target="_blank" href="'.route('course_contain_exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
                }
                return $btn;
              })
              ->addColumn('schedule_exam', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                if($row->total_student) {
                  $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('course_contain_exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              ->addColumn('assign_teacher', function($row){

              	$btn = '';
              	if($row->des_question)
              	{

									$btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
									if($row->total_student && $row->start_time && $row->end_at) {
									$btn = ($row->total_teacher ? '<a href="'.route('course_contain_exam_setup.assignTeacherExam',$row->examination_id).'" title="'.$row->teachers_name.'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_teacher.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" target="_blank" href="'.route('course_contain_exam_setup.assignTeacherExam',$row->examination_id).'"  title="'.$row->teachers_name.'">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</a>');
									}


              	}
          
                return $btn;
              })
              ->addColumn('action', function($row){
              	$btn = '';

              	if($row->total_student_give_exam == 0)
              	{
                  $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                              
                              <div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("course_contain_exam_setup.delete",$row->examination_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>
                             
                          </div>
                          </div>';
                  $btn.= '<a href="'.route("course_contain_exam_setup.edit",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                }
                else if($row->result_publish_type=='ba' && $row->result_process_status!='c')
                {
               
                  $btn.= '<a href="'.route("course_contain_exam_setup.resultProcess",$row->examination_id).'" class="btn btn-sm btn-icon item-edit"><button type="submit" class="dropdown-item text-warning">Result Process</button></a>';
                 
                }
                return $btn;
              })
              ->rawColumns(['assign_student','schedule_exam','assign_teacher','action'])
              ->make(true);
    } else {
      $this->data['order'] =  0;
      $this->data['dt_ajax_url'] = route('course_contain_exam_setup.getAjax');
      $this->data['create_exam_btn'] = '<div class="create-btn"><a href="'.route('course_contain_exam_setup.create','exam').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Exam').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Exam').'</a></div>';
      $this->data['create_quiz_btn'] = '<div class="create-btn"><a href="'.route('course_contain_exam_setup.create','quiz').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Quiz').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Quiz').'</a></div>';
      $this->data['create_assignment_btn'] = '<div class="create-btn"><a href="'.route('course_contain_exam_setup.create','assignment').'" class="btn btn-primary" title="'.__('adminstaticword.create').' '.__('adminstaticword.Assignment').'"><i class="fa fa-plus"></i> '. __('adminstaticword.create').' '. __('adminstaticword.Assignment').'</a></div>';
      $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();
      $this->data['exam_schedule_ajax_url'] = route('course_contain_exam_setup.schedule_exam');
      $this->data['exam_publish_ajax_url'] = route('course_contain_exam_setup.publishExam');

      $this->data['courses'] = Course::getClientCourse();
      return view(theme_admin.'.course_quiz.index',$this->data);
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

			

			$edit .='<a class="btn btn-primary ml-5" href="'.route('course_contain_exam_setup.edit',$examination->examination_id).'" title="'.__('adminstaticword.Edit').' '.__('adminstaticword.exam').'">
									<i class="glyphicon glyphicon-pencil"></i></a>';
			$download .='<a class="btn btn-warning" href="'.route('myexams.questionPaperTemplate',$examination->examination_id).'" title="'.__('adminstaticword.Download').' '.__('adminstaticword.exam').'">
									<i class="fa fa-download"></i></a>';                        
			$delete .= '<form class="ml-5" method="post" action="'.route('course_contain_exam_setup.delete',$examination->examination_id).'" data-parsley-validate class="form-horizontal form-label-left">
			'.csrf_field().' 
			<button  type="submit" name="submit" value="submit" class="btn btn-danger"  ><i class="fa fa-trash-o"></i></button>
			</form>';
		
			$records["data"][] = [
			//Utils::getReadModeStr($examination->name),
			$examination->name,

			$examination->is_examination_paper_generate == 'on' ? '<span class="text-success">'. __('adminstaticword.generated').'</span>' : '<span class="text-warning">'. __('adminstaticword.in_progress').'</span>',

			$examination->duration.' '.__('adminstaticword.min'),

      $examination->is_examination_paper_generate == 'on' ?  ($examination->total_student ? '<a href="'.route('course_contain_exam_setup.assignStudentExam',$examination->examination_id).'"><span class="text-success"><i class="fa fa-check-circle-o" aria-hidden="true"></i> '.$examination->total_student.' '.__('adminstaticword.Assigned').'</span></a>' : '<a href="'.route('course_contain_exam_setup.assignStudentExam',$examination->examination_id).'"><span class="text-primary">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</span></a>') : '',

			$examination->total_student ? ($examination->start_time && $examination->end_at ? '<p class="text-success">Start Date : </p><p class="text-success">'.date("d-m-Y h:i A",strtotime($examination->start_time)).'</p><p class="text-success">End Date : </p><p class="text-success">'.date("d-m-Y h:i A",strtotime($examination->end_at)).'</p>' : '<a href="javascript:void(0);" class="form-open" data-examination-id="'.$examination->examination_id.'"><span class="text-primary">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</span></a>') : '',



			$examination->total_student && $examination->des_question > 0 ? ($examination->total_teacher ? '<a href="'.route('course_contain_exam_setup.assignTeacherExam',$examination->examination_id).'"><span class="text-success"><i class="fa fa-check-circle-o" aria-hidden="true"></i> '.$examination->total_teacher.' '.__('adminstaticword.Assigned').'</span></a>' : '<a href="'.route('course_contain_exam_setup.assignTeacherExam',$examination->examination_id).'"><span class="text-primary">'. __('adminstaticword.Assign') .' '.__('adminstaticword.Now') .'</span></a>') : '',

      $examination->result_publish_type == 'i' ? '<span class="text-success">'. __('adminstaticword.Instan').' '. __('adminstaticword.Result').'</span>' : ($examination->result_process_status == 'p' ?  '<a href="'.route('course_contain_exam_setup.resultProcess',$examination->examination_id).'"><span class="text-warning"><i class="fa fa-check-circle-o" aria-hidden="true"></i> Now Result Process </span></a>' : '<span class="text-success">'. __('adminstaticword.generated').'</span>'),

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
    return redirect(Route('course_contain_exam_setup'));
  }

  public function create(Request $request, $type=NULL, $cid=NULL, $lid=NULL)
  {
    // dd($cid);
    
    $slug = $request->segments();
    // dd($request->all());
    
    //$this->data['QuestionPaperMaster'] = QuestionPaperMasterModel::getInfo();
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    if($request->isMethod('post')) {

      // dd($request->all());
      
      $validator = Validator::make($request->all(), [
        'course_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        //'schedule_type' => 'required',
        'question_navigation' => 'required',
        //'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        // 'publish_date' => 'required',
        // 'end_date' => 'required',
      ]);
      
      // $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
      // $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

      // // Check if the end_date is before the publish_date
      // if ($endDate < $publishDate) {
      //   $validator->after(function ($validator) {
      //       $validator->errors()->add('end_date', 'End date cannot be before the Publish date.');
      //   });
      // }
      
      // // Check if the time parts are the same (same date but different time will be allowed)
      // if ($publishDate->toDateString() == $endDate->toDateString() && $publishDate->toTimeString() == $endDate->toTimeString()) {
      //     $validator->after(function ($validator) {
      //         $validator->errors()->add('end_date', 'Publish date and End date cannot have the same time.');
      //     });
      // }
      
      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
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
      if(ExaminationConfigurationModel::where('client_id', Auth::User()->client_id)
          ->where('configuration_name', $request->name)
          ->where('is_template', 'n')
          ->exists())
      {
          $validator->after(function ($validator){
              $validator->errors()->add('name', 'Name already exists');
          });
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

     
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {

  
    		//Set exam configuration data

        //dd($request->input('publish_time'));
        
        //dd($publish_time);

        $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;
        $integratedCourseId = $request->input('is_graded_exam') === 'y' ? $cid : NULL;

    		$examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=>$request->input('schedule_type'),
    			'description'=>$request->input('description'),
    			'question_navigation'=>$request->input('question_navigation'),
    			
          //'shuffle_question'=>$request->input('shuffle_question'),
    			'exam_review_by_student'=>'y',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          //'is_template'=>'y',
          'duration'=>$sum_of_duration,
          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),
          // 'integrated_course_id'=>NULL,
          'integrated_course_id' => $integratedCourseId,

          // 'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          // 'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,

          'submission_type'=> $request->input('submission_type'),
          'is_fileupload' => ($request->type == 'quiz') ? 'n' : $request->input('is_fileupload'),


    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_graded_exam' => $request->input('is_graded_exam', 'n')

    		];
        if($request->type == 'quiz') {
          $examConfigurationData['answer_sheet'] = 'ue'; 
        } else{
          $examConfigurationData['answer_sheet'] = 'onf'; 
        }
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
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>$sum_of_duration,
    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>'i',

          // 'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,

          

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
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }


    			//Set exam configuration details data
    			$examConfigurationDetailsData = [
    				'examination_configuration_id'=>$examConfigurationId,
    				'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
    				'course_id'=> isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL,
    				'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,

    				

    				'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
    				'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,

            'no_of_attempt'=>!empty($request->input('no_of_attempt')[$i])?$request->input('no_of_attempt')[$i]:NULL,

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
          
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examId,$slug[3],$slug[4]])); //,$slug[3], $slug[4]
          }
        }
        else
        {
       
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course.content',$slug[3]));
        }
      }
      catch(\Throwable  $e){ 
      	
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course.content',$slug[3]));
      }
    }
    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = $request->type;
  	$this->data['exam_type_arr'] = ['exam'=>'e','quiz'=>'q','assignment'=>'a'];
  	$this->data['exam_type_text'] = __('adminstaticword.Exam');
  	
  	$this->data['exam_config_ajax_url'] = route('course_contain_exam_setup.examConfiguationAjax');
    $this->data['cid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : '';
    $this->data['lid'] = isset($slug[4]) && !empty($slug[4]) ? $slug[4] : '';
    if($this->data['cid']) {
      $this->data['course_details'] = Course::find($this->data['cid']);
    }
    if($request->type == 'quiz') {
  		$this->data['exam_type_text'] = __('adminstaticword.Quiz');

  		$this->data['content_list_url'] = route('course.content',$slug[3]);

      return view(theme_admin.'.course_quiz.create',$this->data);
  	} else if($request->type == 'assignment') {
  		$this->data['exam_type_text'] = __('adminstaticword.Assignment');
      return view(theme_admin.'.course_quiz.create_assignment',$this->data);
  	}

  	//return view(theme_admin.'.course_quiz.create',$this->data);
  }

  public function createAssignment(Request $request, $type=NULL, $cid=NULL, $lid=NULL){
    // dd($cid);
    $slug = $request->segments();
    if($request->isMethod('post')) {
      // dd($request->all());
      $validator = Validator::make($request->all(), [
        'course_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        'question_navigation' => 'required',
        //'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        // 'publish_date' => 'required',
        // 'end_date' => 'required',
      ]);
      // dd($request->all());
      
      // $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
      // $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

      // // Check if the end_date is before the publish_date
      // if ($endDate < $publishDate) {
      //   $validator->after(function ($validator) {
      //       $validator->errors()->add('end_date', 'End date cannot be before the Publish date.');
      //   });
      // }
      
      // // Check if the time parts are the same (same date but different time will be allowed)
      // if ($publishDate->toDateString() == $endDate->toDateString() && $publishDate->toTimeString() == $endDate->toTimeString()) {
      //     $validator->after(function ($validator) {
      //         $validator->errors()->add('end_date', 'Publish date and End date cannot have the same time.');
      //     });
      // }


      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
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
      if(ExaminationConfigurationModel::where('client_id', Auth::User()->client_id)
          ->where('configuration_name', $request->name)
          ->where('is_template', 'n')
          ->exists())
      {
          $validator->after(function ($validator){
              $validator->errors()->add('name', 'Name already exists');
          });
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
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
    		//Set exam configuration data

        //dd($request->input('publish_time'));
        
        //dd($publish_time);

        $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;
        $integratedCourseId = $request->input('is_graded_exam') === 'y' ? $cid : NULL;

    		$examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=> !empty($request->input('schedule_type'))?$request->input('schedule_type'):'nt', //$request->input('schedule_type'),
    			'description'=>$request->input('description'),
    			'question_navigation'=>$request->input('question_navigation'),
    			
          'shuffle_question'=>'n',
    			

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          //'is_template'=>'y',
          'duration'=>$sum_of_duration,
          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),
          // 'integrated_course_id'=>NULL,
          'integrated_course_id' => $integratedCourseId, //as discussed with satyajit da, Amit da this will be nullable in future. and need to modify grading scheme SP

          // 'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          // 'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,

          'submission_type'=> $request->input('submission_type'),


    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_graded_exam' => $request->input('is_graded_exam', 'n'),
          'is_fileupload' => 'y',
          'attachment_allow_for_subjective_exam' => !empty($request->input('attachment_allow_for_subjective_exam')) ? 'y' : 'n',

    		];
        // dd($examConfigurationData);

        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);
        ActivityLog::create_activity_log('create', 'Exam Configuration', $examConfigurationId);

        // $publish_time = $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null;
        // dd($publish_time);


    		//Set exam data
    		$examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          //'publish_time'=>$request->input('publish_time') ? $request->input('publish_time') : null,
    			'exam_configuration_id'=>$examConfigurationId,
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>$sum_of_duration,
    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>'ba',

          // 'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,

          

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
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }


    			//Set exam configuration details data
    			$examConfigurationDetailsData = [
    				'examination_configuration_id'=>$examConfigurationId,
    				'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
    				'course_id'=>$slug[3],
    				'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,

    				

    				'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
    				'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,

            'no_of_attempt'=>!empty($request->input('no_of_attempt')[$i])?$request->input('no_of_attempt')[$i]:NULL,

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
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examId,$slug[3],$slug[4]])); //,$slug[3], $slug[4]
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course.content',$slug[3]));
        }
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course.content',$slug[3]));
      }
    }
  }


//  public function scheduleQuizAssignment(Request $request, $examination_id = null, $cid = null, $lid = null)
// {
//     if($request->isMethod('post')) {
//         $examination = ExaminationModel::where('examination_id', $examination_id)
//             ->first();
        
//         $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
//             ->first();
        
//         $isDueDateEnabled = false;
        
//         if ($examination) {
//             if ($examination->exam_type === 'q' && $clientSettings->due_date_enable_for_quiz === 'y') {
//                 $isDueDateEnabled = true;
//             } elseif ($examination->exam_type === 'a' && $clientSettings->due_date_enable_for_assignment === 'y') {
//                 $isDueDateEnabled = true;
//             }
//         }
        
//         $validationRules = [
//             'publish_date' => 'required',
//         ];
        
//         if ($isDueDateEnabled) {
//             $validationRules['due_date'] = 'required';
//         } else {
//             $validationRules['end_date'] = 'required';
//         }
        
//         $validator = Validator::make($request->all(), $validationRules);

//         $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
        
//         if ($isDueDateEnabled) {
//             $dueDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('due_date'));
            
//             if ($dueDate < $publishDate) {
//                 $validator->after(function ($validator) {
//                     $validator->errors()->add('due_date', 'Due date cannot be before Publish date.');
//                 });
//             }
//         } else {
//             $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));
            
//             if ($endDate < $publishDate) {
//                 $validator->after(function ($validator) {
//                     $validator->errors()->add('end_date', 'End date cannot be before Publish date.');
//                 });
//             }
//         }

//         if ($validator->fails()) {
//             if ($request->ajax()) {
//                 return response()->json([
//                     'error' => $validator->errors()->all()
//                 ]);
//             } else {
//                 return redirect()->back()->withErrors($validator)->withInput();
//             }
//         }

//         DB::beginTransaction();
//         try {

//             $exam = ExaminationModel::select('duration')
//                 ->where('examination_id', $examination_id)
//                 ->first();

//             $duration = $exam ? $exam->duration : null;

//             $schedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
//                 ->where('course_structure_content_session_id', $lid)
//                 ->first();

//             $scheduleData = [
//                 'examination_id' => $examination_id,
//                 'course_structure_content_session_id' => $lid,
//                 'start_time' => date('Y-m-d H:i:s', strtotime($request->input('publish_date'))),
//                 'duration'   => $duration,
//                 'client_id'  => Auth::user()->client_id,
//                 'is_active'  => 'y',
//                 'updated_by' => Auth::user()->id,
//                 'updated_at' => now(),
//             ];

//             if ($isDueDateEnabled) {
//                 $latestTerm = Terms::where('client_id', Auth::user()->client_id)
//                     ->where('is_active', 'y')
//                     ->orderBy('end_date', 'desc')
//                     ->first();
                
//                 if (!$latestTerm) {
//                     throw new \Exception('No active term found. Please configure term settings.');
//                 }
                
//                 $dueDateCarbon = Carbon::createFromFormat('d-m-Y H:i', $request->input('due_date'));
//                 $scheduleData['due_date'] = $dueDateCarbon->format('Y-m-d H:i:s');
                
//                 $scheduleData['end_time'] = date('Y-m-d 23:59:59', strtotime($latestTerm->end_date));
                
//             } else {
//                 $scheduleData['end_time'] = date('Y-m-d H:i:s', strtotime($request->input('end_date')));
//                 $scheduleData['due_date'] = null;
//             }

//             if ($schedule) {
//                 $schedule->update($scheduleData);

//                 ActivityLog::create_activity_log(
//                     'update',
//                     'Exam Lesson Plan Schedule',
//                     $schedule->examination_lesson_plan_schedule_id
//                 );

//             } else {
//                 $scheduleData['created_by'] = Auth::user()->id;
//                 $scheduleData['created_at'] = now();

//                 $newSchedule = ExaminationLessonPlanSchedule::create($scheduleData);

//                 ActivityLog::create_activity_log(
//                     'create',
//                     'Exam Lesson Plan Schedule',
//                     $newSchedule->examination_lesson_plan_schedule_id
//                 );
//             }

//             DB::commit();

//             if ($request->ajax()) {
//                 return response()->json([
//                     'success' => 'Schedule saved successfully'
//                 ]);
//             } else {
//                 Session::flash('success', 'Schedule saved successfully');
//                 return redirect()->back();
//             }

//         } catch (\Throwable $e) {
//             DB::rollback();

//             if ($request->ajax()) {
//                 return response()->json(['error' => [$e->getMessage()]]);
//             }

//             Session::flash('error', 'Something went wrong while saving schedule: ' . $e->getMessage());
//             return redirect()->back();
//         }

//     } else {
//         $this->data['cid'] = $cid;
//         $this->data['lid'] = $lid;
//         $this->data['examination_id'] = $examination_id;

//         $existingSchedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
//             ->where('course_structure_content_session_id', $lid)
//             ->first();

//         $this->data['existingSchedule'] = $existingSchedule;
        
//         $examination = ExaminationModel::where('examination_id', $examination_id)
//             ->first();
        
//         $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
//             ->first();
        
//         $isDueDateEnabled = false;
        
//         if ($examination) {
//             if ($examination->exam_type === 'q' && $clientSettings->due_date_enable_for_quiz === 'y') {
//                 $isDueDateEnabled = true;
//             } elseif ($examination->exam_type === 'a' && $clientSettings->due_date_enable_for_assignment === 'y') {
//                 $isDueDateEnabled = true;
//             }
//         }
        
//         $this->data['isDueDateEnabled'] = $isDueDateEnabled;
//         $this->data['examType'] = $examination ? $examination->exam_type : null;

//         $formHtml = view(theme_admin.'.course_quiz.schedule_quiz_assignment', $this->data)->render();
        
//         return \Response::json([
//             'html'   => $formHtml,
//             'action' => route(
//                 'course_contain_exam_setup.scheduleQuizAssignment',
//                 [
//                     'id'  => $examination_id,   
//                     'cid' => $cid,  
//                     'lid' => $lid   
//                 ]
//             )
//         ]);
//     }
// }

  public function scheduleQuizAssignment(Request $request, $examination_id = null, $cid = null, $lid = null)
  {   

      $clientId = Auth::user()->client_id;

      $clientSettings = ClientSettingsValueModel::where('client_id', $clientId)
          ->where('is_active', 'y')
          ->first();

      $exam = ExaminationModel::select('exam_type', 'duration')
          ->where('examination_id', $examination_id)
          ->first();

      $showDueDate = false;

      if ($exam) {
          if (
              ($exam->exam_type === 'q' && $clientSettings->due_date_enable_for_quiz === 'y') ||
              ($exam->exam_type === 'a' && $clientSettings->due_date_enable_for_assignment === 'y')
          ) {
              $showDueDate = true;
          }
      }

      if($request->isMethod('post')) {
          $validator = Validator::make($request->all(), [
              'publish_date' => 'required',
              'end_date'     => 'required',
          ]);

          $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
          $endDate     = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

          if ($endDate < $publishDate) {
              $validator->after(function ($validator) {
                  $validator->errors()->add('end_date', 'End date cannot be before Publish date.');
              });
          }

          $dueDate = null;

          if ($showDueDate && $request->filled('due_date')) {

              $dueDate = Carbon::createFromFormat(
                  'd-m-Y H:i',
                  $request->input('due_date')
              );

              if ($dueDate < $publishDate) {
                  $validator->after(function ($validator) {
                      $validator->errors()->add(
                          'due_date',
                          'Due date cannot be before Publish date.'
                      );
                  });
              }
          }



          if ($validator->fails()) {
              if ($request->ajax()) {
                  return response()->json([
                      'error' => $validator->errors()->all()
                  ]);
              } else {
                  return redirect()->back()->withErrors($validator)->withInput();
              }
          }

          DB::beginTransaction();
          try {

              $exam = ExaminationModel::select('duration')
                  ->where('examination_id', $examination_id)
                  ->first();

              $duration = $exam ? $exam->duration : null;

              $schedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
                  ->where('course_structure_content_session_id', $lid)
                  ->first();

              $scheduleData = [
                  'examination_id' => $examination_id,
                  'course_structure_content_session_id' => $lid,
                  'start_time' => date('Y-m-d H:i:s', strtotime($request->input('publish_date'))),
                  'end_time'   => date('Y-m-d H:i:s', strtotime($request->input('end_date'))),
                  'duration'   => $duration,
                  'client_id'  => Auth::user()->client_id,
                  'is_active'  => 'y',
                  'updated_by' => Auth::user()->id,
                  'updated_at' => now(),
              ];

              if ($dueDate) {
                    $scheduleData['due_date'] = $dueDate;
                }


              if ($schedule) {
                  $schedule->update($scheduleData);

                  ActivityLog::create_activity_log(
                      'update',
                      'Exam Lesson Plan Schedule',
                      $schedule->examination_lesson_plan_schedule_id
                  );

              } else {
                  $scheduleData['created_by'] = Auth::user()->id;
                  $scheduleData['created_at'] = now();

                  $newSchedule = ExaminationLessonPlanSchedule::create($scheduleData);

                  ActivityLog::create_activity_log(
                      'create',
                      'Exam Lesson Plan Schedule',
                      $newSchedule->examination_lesson_plan_schedule_id
                  );
              }

              DB::commit();

              if ($request->ajax()) {
                  return response()->json([
                      'success' => 'Schedule saved successfully'
                  ]);
              } else {
                  Session::flash('success', 'Schedule saved successfully');
                  return redirect()->back();
              }

          } catch (\Throwable $e) {
              DB::rollback();

              if ($request->ajax()) {
                  return response()->json(['error' => [$e->getMessage()]]);
              }

              Session::flash('error', 'Something went wrong while saving schedule');
              return redirect()->back();
          }

      } else {
          $this->data['cid'] = $cid;
          $this->data['lid'] = $lid;
          $this->data['examination_id'] = $examination_id;

          $existingSchedule = ExaminationLessonPlanSchedule::where('examination_id', $examination_id)
              ->where('course_structure_content_session_id', $lid)
              ->first();

          $this->data['existingSchedule'] = $existingSchedule;
          $this->data['showDueDate'] = $showDueDate;


          $formHtml = view(theme_admin.'.course_quiz.schedule_quiz_assignment', $this->data)->render();
          
          return \Response::json([
              'html'   => $formHtml,
              'action' => route(
                  'course_contain_exam_setup.scheduleQuizAssignment',
                  [
                      'id'  => $examination_id,   
                      'cid' => $cid,  
                      'lid' => $lid   
                  ]
              )
          ]);
      }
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

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    else
    {
      $this->data['exam_config_ajax_url'] = route('course_contain_exam_setup.examConfiguationAjax');
      return view(theme_admin.'.course_quiz.template',$this->data);
    }
  }
 
  public function edit(Request $request,$examination_id = null,$cid = null,$lid = null)
  {
    // dd($cid);
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.publish_date','ec.end_date','ec.submission_type','ec.attachment_allow_for_subjective_exam','ec.is_graded_exam')->find($examination_id);

    //dd($this->data['per_info']);

     $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    //dd($this->data['per_info']);


    if($request->isMethod('post')) {


  
      $validator = Validator::make($request->all(), [
        'examination_name_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        //'schedule_type' => 'required',
        //'is_graded_exam' => 'required',

        'question_navigation' => 'required',
        //'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        // 'publish_date' => 'required',
        // 'end_date' => 'required',
      ]);
      
      // $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
      // $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

      // // Check if the end_date is before the publish_date
      // if ($endDate < $publishDate) {
      //   $validator->after(function ($validator) {
      //       $validator->errors()->add('end_date', 'End date cannot be before the Publish date.');
      //   });
      // }
      
      // // Check if the time parts are the same (same date but different time will be allowed)
      // if ($publishDate->toDateString() == $endDate->toDateString() && $publishDate->toTimeString() == $endDate->toTimeString()) {
      //     $validator->after(function ($validator) {
      //         $validator->errors()->add('end_date', 'Publish date and End date cannot have the same time.');
      //     });
      // }

      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$this->data['per_info']->examination_configuration_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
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

        $integratedCourseId = $request->input('is_graded_exam') === 'y' ? $cid : NULL;
        // dd('integratedCourseId =', $integratedCourseId);
        //Set exam configuration data
        $examConfigurationData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          //'exam_template_type'=>$request->input('exam_template_type'),
          'configuration_name'=>$request->input('name'),
          'schedule_type'=>$request->input('schedule_type'),
          'description'=>$request->input('description'),
          'question_navigation'=>$request->input('question_navigation'),          
          
          //'shuffle_question'=>$request->input('shuffle_question'),
    			'exam_review_by_student'=>'y',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',

          // 'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          // 'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,

          //'is_template'=>'y',
          'is_graded_exam' => $request->input('is_graded_exam'),

          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id' => $integratedCourseId,          
          //'map_template_id'=>$request->input('template_name'),
          'duration' =>$sum_of_duration,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
        ];


        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);
        //dd($examConfigurationData);
        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);


        //Set exam data
        $examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'exam_configuration_id'=>$this->data['per_info']->examination_configuration_id,
          //'exam_type'=>$request->input('exam_type'),
          'name'=>$request->input('name'),
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          
          //'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):'off',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',


          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'duration'=>$sum_of_duration,
          'instruction'=>$request->input('instruction'),
          'result_publish_type'=>'i',

          //'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          // 'publish_time'=> !empty($request->input('publish_time')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_time'))) : null,

          'client_id'=>Auth::User()->client_id,
           'created_by'=>Auth::User()->id,
        ];
      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id',$this->data['per_info']->examination_id)->update($examData);
        ActivityLog::create_activity_log('update', 'Exam', $this->data['per_info']->examination_id);

        $updateCourseContent = CourseContentModel::where('media_content', $this->data['per_info']->examination_id)->update(['media_title' => $request->input('name')]);
        $courseContentId = CourseContentModel::where('media_content', $this->data['per_info']->examination_id)->pluck('course_content_id')->first();
        ActivityLog::create_activity_log('update', 'Course Content', $courseContentId);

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
            'course_id'=> $request->input('cid'),
            'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,
            'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
            'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
            'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

            'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,

            // 'have_no_of_attempt'=>!empty($request->input('have_no_of_attempt')[$i])?$request->input('have_no_of_attempt')[$i]:'off',
            'no_of_attempt' => !empty($request->input('no_of_attempt')[$i]) ? $request->input('no_of_attempt')[$i] : null,
            
            //'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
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

          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
           return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
        }
      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
         return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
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

    
    $this->data['exam_config_ajax_url'] = route('course_contain_exam_setup.examConfiguationAjax');
    $this->data['cid'] = $cid;
    $this->data['lid'] = $lid;

    if($this->data['cid']) {
      $this->data['course_details'] = Course::find($this->data['cid']);
    }

    if($this->data['per_info']->exam_type == 'q') {
      // dd(123);
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
      return view(theme_admin.'.course_quiz.edit',$this->data);
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');

      $this->data['examination_configuration_details'] = NULL;

      if(!empty($this->data['per_info']->examination_configuration_id))
      {
        $examination_configuration_id = $this->data['per_info']->examination_configuration_id;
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
      //dd($this->data['examination_configuration_details']);
      $this->data['cid'] = $cid;
      return view(theme_admin.'.course_quiz.edit-assignment',$this->data);
    }
    
  }


  public function assignmentEdit(Request $request,$examination_id = null,$cid = null,$lid = null){
    // dd($cid);
    
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.publish_date','ec.end_date','ec.submission_type')->find($examination_id);

     $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    if($request->isMethod('post')) {

      $validator = Validator::make($request->all(), [
        'examination_name_id' => 'required',
        'exam_template_type' => 'required',
        'name' => 'required',
        'question_navigation' => 'required',
        'exam_review_by_student' => 'required',
        // 'publish_date' => 'required',
        // 'end_date' => 'required',
      ]);
      
      // $publishDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('publish_date'));
      // $endDate = Carbon::createFromFormat('d-m-Y H:i', $request->input('end_date'));

      // // Check if the end_date is before the publish_date
      // if ($endDate < $publishDate) {
      //   $validator->after(function ($validator) {
      //       $validator->errors()->add('end_date', 'End date cannot be before the Publish date.');
      //   });
      // }
      
      // // Check if the time parts are the same (same date but different time will be allowed)
      // if ($publishDate->toDateString() == $endDate->toDateString() && $publishDate->toTimeString() == $endDate->toTimeString()) {
      //     $validator->after(function ($validator) {
      //         $validator->errors()->add('end_date', 'Publish date and End date cannot have the same time.');
      //     });
      // }


        
      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$this->data['per_info']->examination_configuration_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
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

        $integratedCourseId = $request->input('is_graded_exam') === 'y' ? $cid : NULL;
        //Set exam configuration data
        $examConfigurationData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          //'exam_template_type'=>$request->input('exam_template_type'),
          'configuration_name'=>$request->input('name'),
          //'schedule_type'=>$request->input('schedule_type'),
          'description'=>$request->input('description'),
          'question_navigation'=>$request->input('question_navigation'),
          
          'shuffle_question'=>'n',
    			

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',

          //'is_template'=>'y',
          'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,


          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id' => $integratedCourseId,
          
          //'map_template_id'=>$request->input('template_name'),
          'duration' =>$sum_of_duration,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'attachment_allow_for_subjective_exam' =>$request->input('attachment_allow_for_subjective_exam') ? 'y' : 'n',
          'is_graded_exam' => $request->input('is_graded_exam') === 'y' ? 'y' : 'n',
        ];


        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);
        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);



        //Set exam data
        $examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'exam_configuration_id'=>$this->data['per_info']->examination_configuration_id,
          //'exam_type'=>$request->input('exam_type'),
          'name'=>$request->input('name'),
          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          
          //'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):'off',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',


          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'duration'=>$sum_of_duration,
          'instruction'=>$request->input('instruction'),

          'result_publish_type'=>'ba',

          //'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
          'publish_time'=> !empty($request->input('publish_time')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_time'))) : null,

          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
        ];
      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id',$this->data['per_info']->examination_id)->update($examData);
        ActivityLog::create_activity_log('update', 'Exam', $this->data['per_info']->examination_id);

        $updateCourseContent = CourseContentModel::where('media_content', $this->data['per_info']->examination_id)->update(['media_title' => $request->input('name')]);
        $courseContentId = CourseContentModel::where('media_content', $this->data['per_info']->examination_id)->pluck('course_content_id')->first();
        ActivityLog::create_activity_log('update', 'Course Content', $courseContentId);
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
            'course_id'=>$request->input('cid'),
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
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
        }
      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$request->input('cid'),$request->input('lid')]));
      }
    }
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
            return redirect(Route('course_contain_exam_setup'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('course_contain_exam_setup'));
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
      return redirect(Route('course_contain_exam_setup'));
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
      if($request->exam_type == 'q'){
        $returnHTML = view(theme_admin.'.course_quiz.exam_configuration', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      } else if($request->exam_type == 'a') {
        $returnHTML = view(theme_admin.'.course_quiz.exam_configuration_for_assignment', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      }
      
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
    $returnHTML = view(theme_admin.'.course_quiz.schedule_exam', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
    return response()->json(array('success' => true, 'html'=>$returnHTML, 'action' => route('exam_setup.schedule_exam.update')));
  }

  public function schedule_exam_update(Request $request)
  {
    if($request->post()) {
      $validator = Validator::make($request->all(), [
        'start_time' => 'required',
        'end_at' => 'required',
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
        ActivityLog::create_activity_log('update schedule', 'Exam', $request->examination_id);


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
          ActivityLog::create_activity_log('update', 'Exam', $request->examination_id);

				}




				DB::commit();



      
         return redirect()
          ->back(); 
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
    $returnHTML = view(theme_admin.'.course_quiz.publish_exam', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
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
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Assigned').' '.__('adminstaticword.Assigned')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$this->data['per_info']->name]));
          return redirect(Route('course_contain_exam_setup'));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup.assignStudentExam',$examination_id));
        }

      }
      catch(\Throwable  $e){ 

        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup.assignStudentExam',$examination_id));
      }
    }

    $this->data['is_new'] = AssignExamStudentModel::where('examination_id',$examination_id)->count() ? 'assing' : 'new';






   
    $this->data['dt_ajax_url'] = route('course_contain_exam_setup.getSssignStudentExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('course_contain_exam_setup.newSssignStudentExamAjax',$examination_id);
   
    return view(theme_admin.'.course_quiz.assign_student_exam',$this->data);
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
    $this->data['teacher_info'] = AssignExamTeacherModel::getExamTeacherStudentCount($examination_id);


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

            $saveData[] = [
            'examination_id'=>$examination_id,
            
            'teacher_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];
          }    

     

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
          {
          Session::flash('success',trans('flash.AddedSuccessfully'));
          return redirect(Route('course_contain_exam_setup',$examination_id));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup.assignTeacherExam',$examination_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup.assignTeacherExam',$examination_id));
      }
    }

    $this->data['dt_ajax_url'] = route('course_contain_exam_setup.getSssignTeacherExamAjax',$examination_id);
    $this->data['dt_ajax_url_new'] = route('course_contain_exam_setup.newSssignTeacherExamAjax',$examination_id);
    //$this->data['dt_ajax_url_new'] = route('exam_setup.newSssignStudentExamAjax',$examination_id);
   

    return view(theme_admin.'.course_quiz.assign_teacher_exam',$this->data);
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

        Session::flash('success',trans('flash.DeletedSuccessfully'));
        return redirect(Route('course_contain_exam_setup.assignTeacherExam',$per_info->examination_id));

      }



    }catch(\Throwable  $e){ 
      DB::rollback();
      
      Session::flash('delete',trans('flash.DeletedError'));
      return redirect(Route('course_contain_exam_setup.assignTeacherExam',$per_info->examination_id));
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
      $questions = $questions->where('users.role','!=',2);
      $questions = $questions->whereNull('aet.teacher_id');


      //$questions = $questions->select('users.id','users.fname','users.lname','users.email');



      $programs = $questions->selectRaw("users.id as user_id,concat(users.fname,' ',if(users.mname,users.mname,' '),' ',users.lname) as name,users.email")->get();


      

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
	                              <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.$row->examination_question_id.'" action="'.route('course_contain_exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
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
            return redirect(Route('course_contain_exam_setup'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup'));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup'));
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


    $this->data['dt_ajax_url'] = route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'assing']);


    $this->data['dt_ajax_url_new'] = route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$examination_configuration_details_id,'new']);


    return view(theme_admin.'.course_quiz.question_selection',$this->data);


  }


   /*End teacher Assign*/
  public function assignQuestionSelection(Request $request, $examination_id = null, $cid=null, $lid = null, $examination_configuration_details_id=null, $type=null)
  {
    //dd(123);
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->find($examination_id);
    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;

    
    if($request->ajax()) {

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

				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				  $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				});

        $questions = $questions->where('qutype.name', '!=', 'Survey');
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

				if($cid)
				{
				  $questions = $questions->where('tqt.courses_id',$cid);
				}

        if ($request->input('term_id')) {
          $filteredCourse = Course::from('courses as c')
              ->join('courses as s_c', 'c.mst_courses_id', '=', 's_c.mst_courses_id')
              ->join('adm_trn_term as t', 't.term_id', '=', 's_c.term_id')
              ->where('c.id', $cid)
              ->where('t.term_id', $request->input('term_id'))
              ->pluck('s_c.id'); 
      
          $questions = $questions->whereIn('tqt.courses_id', $filteredCourse);
        }      

				if($request->input('question_type_id'))
				{
				  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
				} 

        if($this->data['per_info']->exam_type != "a"){
          $questions = $questions->where('adm_tran_question.question_type_id','!=', 6);
        }else{
          $questions = $questions->where('adm_tran_question.question_type_id', 6);
        }

        // $lebel_result_arr = DB::select('call Child_to_parent_course_structure('.$lid.')'); // As discussed with QA this checking is stopped  
				/*question label checking*/
				/*if(!empty($lebel_result_arr[0]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-0', $lebel_result_arr[0]->course_structure_id);
				}
				if(!empty($lebel_result_arr[1]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-1',$lebel_result_arr[1]->course_structure_id);
				}
				if(!empty($lebel_result_arr[2]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-2',$lebel_result_arr[2]->course_structure_id);
				}
				if(!empty($lebel_result_arr[3]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-3',$lebel_result_arr[3]->course_structure_id);
				}
				if(!empty($lebel_result_arr[4]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-4',$lebel_result_arr[4]->course_structure_id);
				}
				if(!empty($lebel_result_arr[5]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-5',$lebel_result_arr[5]->course_structure_id);
				}
				if(!empty($lebel_result_arr[6]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-6',$lebel_result_arr[6]->course_structure_id);
				}
				if(!empty($lebel_result_arr[7]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-7',$lebel_result_arr[7]->course_structure_id);
				}*/


				//$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,tqt.marks')->get();	
        $questions = $questions->where('adm_tran_question.is_active', 'y');
        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks')->get();      
        // dd($programs->toArray());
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
	                            <div class="dropdown-menu dropdown-menu-end m-0">';
                    // $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'"></a>';
                    // $btn .= '<div class="dropdown-divider"></div>';

	                  $btn .= '<a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view Question</a>	                            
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

        if ($request->input('term_id')) {
          $filteredCourse = Course::from('courses as c')
              ->join('courses as s_c', 'c.mst_courses_id', '=', 's_c.mst_courses_id')
              ->join('adm_trn_term as t', 't.term_id', '=', 's_c.term_id')
              ->where('c.id', $cid)
              ->where('t.term_id', $request->input('term_id'))
              ->pluck('s_c.id'); 
      
          $questions = $questions->whereIn('tqt.courses_id', $filteredCourse);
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


        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,eq.examination_question_id,eq.weightage as marks')->get(); //tqt.marks,



        

        return DataTables::of($programs)
                  ->addIndexColumn()
                  ->addColumn('checkbox', function($row){
                        $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';


                        
                        return $btn;
                    })

                  
                  ->addColumn('question', function($row){
                        $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db));
                        
                        return $btn;
                    })
                  ->addColumn('action', function($row){
                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  
                                  <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> View Question</a>
                                  <div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->examination_question_id.'"  action="'.route('course_contain_exam_setup.removeExamQuestion',$row->examination_question_id).'"  data-title="'.e(strip_tags($row->question_db)).'"  method="post">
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
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'examination_id' => 'required',
        "lid" => 'required',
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

      $validator->after(function ($validator) use ($examination_id, $examination_configuration_id) {
        $config = DB::table('adm_mst_examination_configuration')->where('examination_configuration_id', $examination_configuration_id)->first();

        if ($config) {
          $assigned_marks = DB::table('adm_tran_examination_question as eq')
            ->join('adm_tran_examination as e', 'e.examination_id', '=', 'eq.examination_id')
            ->where('e.exam_configuration_id', $examination_configuration_id)
            ->where('eq.examination_id', $examination_id)
            ->sum('eq.weightage');

          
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
          // Course content logic //

          //$sp_call = DB::select("CALL 	cour_exam_examascontain($examination_id, ".$request->input('cid').",  )",array($examination_id, $request->input('cid'), $request->input('lid'), Auth::User()->id));
          $cid = $request->input("cid");
          $lid = $request->input("lid");
          $created_by = Auth::User()->id;


          $exam_course_exam = DB::select('call cour_exam_examascontain('.$examination_id.','.$cid.','.$lid.','.Auth::User()->id.')');
          
          //DB::select('CALL exam_paper_alocation_exam_id(?)', [$examination_id]); //as instructed by Satyajit da


          // Date will be update from SP //
          /*$updateDate = DB::table('adm_tran_examination as ate')
            ->join('adm_mst_examination_configuration as amec', 'ate.exam_configuration_id', '=', 'amec.examination_configuration_id')
            ->where('ate.examination_id', $examination_id)
            ->update([
                'ate.start_time' => DB::raw('amec.publish_date'),
                'ate.end_at' => DB::raw('amec.end_date')
            ]); */     
          
          ActivityLog::create_activity_log('update', 'Exam', $examination_id);         
          DB::commit();

          //dd($exam_course_exam);

          if($request->ajax())
          {
            return true;
          }
          else
          {
            if($this->data['per_info']->exam_type != "a"){
               Session::flash('success',"You have successfully added a quiz");
            } else {
              Session::flash('success',"You have successfully added an Assignment");
            }
            
            return redirect(Route('course.content',$cid));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          //return redirect(Route('course_contain_exam_setup'));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 

      	dd($e);
        DB::rollback(); 


        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back();
      }

    }




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['course_list'] = Course::getInfo();
    $this->data['library_list']=LibraryModel::getSelectOption();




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


    $this->data['dt_ajax_url'] = route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$cid,$lid,$examination_configuration_details_id,'assing']);


    $this->data['dt_ajax_url_new'] = route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$cid,$lid,$examination_configuration_details_id,'new']);

    $this->data['cid'] = $cid;
    $this->data['lid'] = $lid;
    $this->data['terms'] = Terms::getClientTerms();

    
    return view(theme_admin.'.course_quiz.question_selection',$this->data);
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

        $cid = $request->input('cid');
        $lid = $request->input('lid');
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

        //dd($courseSubject);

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
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$cid,$lid,$examination_configuration_details_id]));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup.assignQuestionSelection',[$examination_id,$cid,$lid,$examination_configuration_details_id]));
        }

      }
      catch(\Throwable  $e){ 
     
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup'));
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
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('course_contain_exam_setup.assignQuestionSelection',$per_info->examination_id));

          }
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }

          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('course_contain_exam_setup.assignQuestionSelection',$per_info->examination_id));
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
      return redirect(Route('course_contain_exam_setup'));
    };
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
              Session::flash('success',trans('flash.AddedSuccessfully'));
              return redirect(Route('course_contain_exam_setup'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('course_contain_exam_setup.assignTeacherExam',$examination_id));
          }
      }
      catch(\Throwable  $e){ 
        DB::rollback();
 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup.assignTeacherExam',$examination_id));
      }

    }
    else
    {
      Session::flash('error',trans('flash.AddErorr'));
      return redirect(Route('course_contain_exam_setup.assignTeacherExam',$examination_id));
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
          return redirect(Route('course_contain_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('course_contain_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
     
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('course_contain_exam_setup.assignTeacherExamDetails',$assign_exam_teacher_id));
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







		$this->data['dt_ajax_url'] = route('course_contain_exam_setup.assignTeacherExamDetailsAjax',$assign_exam_teacher_id);
		$this->data['dt_ajax_url_new'] = route('course_contain_exam_setup.newassignTeacherExamDetailsAjax',$primary_info->examination_id);

    return view(theme_admin.'.course_quiz.view_teacher_student',$this->data);
    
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

  public function reAllocateStudentExam(Request $request, $examination_id, $cid, $lid){ //  Quiz & Assignment
    $exam_course_exam = DB::select('call cour_exam_examascontain('.$examination_id.','.$cid.','.$lid.','.Auth::User()->id.')');
    DB::select('CALL exam_paper_alocation_exam_id(?)', [$examination_id]);
    Session::flash('success',"Student Assigned Successfully");
    return redirect()->back();
  }

}

