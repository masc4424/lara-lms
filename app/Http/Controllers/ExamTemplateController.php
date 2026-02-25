<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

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
use App\ExaminationQuestionModel;
use App\LibraryModel;
use Carbon\Carbon;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\Models\ActivityLog;
use App\PartialMarkRulesModel;


class ExamTemplateController extends Controller
{
  
  

  public function index(Request $request)
  {

    if(!permissionCheck(['exam_template','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    
    if ($request->ajax()) {

    $exam_templates = new ExaminationConfigurationModel;
    $exam_templates = $exam_templates->where('is_template','y');
    if($request->schedule_type)
    {
      $exam_templates = $exam_templates->where('schedule_type',$request->schedule_type);
    }
    if($request->exam_template_type)
    {
      $exam_templates = $exam_templates->where('exam_template_type',$request->exam_template_type);
    }
    $exam_templates = $exam_templates->where('client_id',Auth::User()->client_id);
    $programs = $exam_templates->selectRaw("adm_mst_examination_configuration.configuration_name as name,adm_mst_examination_configuration.examination_configuration_id,adm_mst_examination_configuration.is_active")->groupBy('adm_mst_examination_configuration.examination_configuration_id');
        
    if ($request->input('search.value')) {
      $programs = $programs->get();
    }
    if(permissionCheck(['update.exam_template'])){
      $update_exam_template = true; 
    } else{
      $update_exam_template = false;
    }
    if(permissionCheck(['delete.exam_template'])){  
      $delete_exam_template = true; 
    } else{
      $delete_exam_template = false;
    }
      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" name="">';
                    
                    return $btn;
                })
              ->addColumn('action', function($row) use($update_exam_template, $delete_exam_template){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                            
                          if($update_exam_template){ 
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->examination_configuration_id.'" data-action="'.route('exam_template.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                          }
                          if($delete_exam_template){     
                            $btn .='<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->examination_configuration_id.'" data-title="'.$row->name.'" action="'.route("exam_template.delete",$row->examination_configuration_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                          }

                            $btn .='</div>
                          </div>';
                      if($update_exam_template){       
                        $btn.= '<a href="'.route('exam_template.edit',$row->examination_configuration_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                      }

                  return $btn;
              })
              ->rawColumns(['action','checkbox'])
              ->make(true);
    } else {
      // if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      // {
      //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      // }
      $this->data['courses'] = Course::all();
      return view(view_admin.'.exam_template.index', $this->data);
    }
  }

  public function create(Request $request)
  {
  
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    if($request->isMethod('post')) {

      //dd($Request->input());


      $validator = Validator::make($request->all(), [
        'exam_template_type' => 'required',
        'name' => 'required',
        'schedule_type' => 'required',
        'question_navigation' => 'required',
        'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        'number_of_set' => 'required|numeric',              
        'number_of_suffle_set' => 'required|numeric',
        'max_attempt_question.*' => 'required|integer|min:1',
        'exam_paper_format' => 'required'
      ]);

      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','y')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exist');
        });
      }
      $totalSection = $request->input('exam_template_type') == 'ns' ? 1 : $request->input('number_of_section');

      for ($i = 0; $i < $totalSection; $i++) {
          $pass_marks = !empty($request->input('pass_marks')[$i]) ? $request->input('pass_marks')[$i] : 0;
          $question_marks = !empty($request->input('question_marks')[$i]) ? $request->input('question_marks')[$i] : 0;
          $total_number_question = !empty($request->input('total_number_question')[$i]) ? $request->input('total_number_question')[$i] : 0;
          
          $total_possible_marks = $question_marks * $total_number_question;
          
          if ($pass_marks > $total_possible_marks && $total_possible_marks > 0) {
              $section_name = !empty($request->input('group_name')[$i]) ? $request->input('group_name')[$i] : 'Section '.($i+1);
              $validator->after(function ($validator) use ($section_name) {
                  $validator->errors()->add(
                      'pass_marks', 
                      'Pass marks for '.$section_name.' cannot be greater than total marks'
                  );
              });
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

        //Set exam configuration data
        $examConfigurationData = [
         
          'exam_template_type'=>$request->input('exam_template_type'),
          'configuration_name'=>$request->input('name'),
          'schedule_type'=>$request->input('schedule_type'),
          'description'=>$request->input('description'),
          'question_navigation'=>$request->input('question_navigation'),
          'shuffle_question'=>$request->input('shuffle_question'),
          'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):'off',
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'is_template'=>'y',
          //'duration'=>$request->input('duration'),

          'description'=>$request->input('description'),
          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),
          'exam_paper_format' => $request->input('exam_paper_format'),

          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
        ];
        //Insert exam configuration data and return insert id

        $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);
        ActivityLog::create_activity_log('create', 'Exam Configuration', $examConfigurationId);         

        $totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
        //dd($request->input());

        $examConfigurationDetailsId = [];
        for($i=0;$i<$totalSection;$i++)
        {
          //Set exam configuration details data

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }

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
            'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];

          // dd($examConfigurationDetailsData);
          //Insert exam configuration details data and return insert id
          $examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
          ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationId);         
        }
        if($examConfigurationId  && $examConfigurationDetailsId)
        {
          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {


            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.ExamTemplate')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$request->input('name')]));

             return redirect(Route('exam_template'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_template'));
        }
      }
      catch(\Throwable  $e){ 
  
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup'));
      }
    }
    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = 'exam';
    $this->data['exam_type_arr'] = ['exam'=>'e','quiz'=>'q','assignment'=>'a'];
    $this->data['exam_type_text'] = __('adminstaticword.Exam');
    if($request->type == 'quiz') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    } else if($request->type == 'assignment') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    }
    $this->data['exam_config_ajax_url'] = route('exam_template.examConfiguationAjax');
    return view(view_admin.'.exam_template.create',$this->data);
  }


  public function edit(Request $request,$examination_configuration_id)
  {


    $this->data['per_info'] = ExaminationConfigurationModel::find($examination_configuration_id);

    if($request->isMethod('post')) {
  
      $validator = Validator::make($request->all(), [
      
        'exam_template_type' => 'required',
        'name' => 'required',
        'schedule_type' => 'required',
        'question_navigation' => 'required',
        'shuffle_question' => 'required',
        'exam_review_by_student' => 'required',
        'number_of_set' => 'required|numeric',              
        'number_of_suffle_set' => 'required|numeric',
        'exam_paper_format' => 'required'
      ]);

      if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$examination_configuration_id)->where('configuration_name', $request->name)->where('is_template','y')->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('name', 'Name already exist');
        });
      }
      $totalSection = $request->input('exam_template_type') == 'ns' ? 1 : $request->input('number_of_section');

      for ($i = 0; $i < $totalSection; $i++) {
          $pass_marks = !empty($request->input('pass_marks')[$i]) ? $request->input('pass_marks')[$i] : 0;
          $question_marks = !empty($request->input('question_marks')[$i]) ? $request->input('question_marks')[$i] : 0;
          $total_number_question = !empty($request->input('total_number_question')[$i]) ? $request->input('total_number_question')[$i] : 0;
          
          $total_possible_marks = $question_marks * $total_number_question;
          
          if ($pass_marks > $total_possible_marks && $total_possible_marks > 0) {
              $section_name = !empty($request->input('group_name')[$i]) ? $request->input('group_name')[$i] : 'Section '.($i+1);
              $validator->after(function ($validator) use ($section_name) {
                  $validator->errors()->add(
                      'pass_marks', 
                      'Pass marks for '.$section_name.' cannot be greater than total marks'
                  );
              });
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
        //Set exam configuration data
        $examConfigurationData = [
          
          'exam_template_type'=>$request->input('exam_template_type'),
          'configuration_name'=>$request->input('name'),
          'schedule_type'=>$request->input('schedule_type'),
          'description'=>$request->input('description'),
          'question_navigation'=>$request->input('question_navigation'),
          'shuffle_question'=>$request->input('shuffle_question'),
          'exam_review_by_student'=>$request->input('exam_review_by_student'),

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):NULL,
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('have_grace_time'):NULL,
          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):NULL,
          'is_template'=>'y',
          //'duration'=>$request->input('duration'),

          'description'=>$request->input('description'),
          'number_of_set'=>$request->input('number_of_set'),
          'number_of_suffle_set'=>$request->input('number_of_suffle_set'),
          'exam_paper_format' => $request->input('exam_paper_format'),
          'client_id'=>Auth::user()->client_id,
          'created_by'=>Auth::User()->id
        ];


        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);
        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);         

        $totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
        $examConfigurationDetailsId = [];
        $ch = 1;
        //dd($request->input());
        for($i=0;$i<$totalSection;$i++)
        {

          $examination_configuration_details_id = !empty($request->input('examination_configuration_details_id')[$i])?$request->input('examination_configuration_details_id')[$i]:NULL;
          //Set exam configuration details data

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }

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
            'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=> Auth::User()->client_id,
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
        if($examConfigurationId  && $ch)
        {
          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.ExamTemplate')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->input('name')]));
            return redirect(Route('exam_template'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('exam_template'));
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

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = 'e';
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

   
    $this->data['exam_config_ajax_url'] = route('exam_template.examConfiguationAjax');
    return view(view_admin.'.exam_template.edit',$this->data);
  }


  public function delete(Request $request,$examination_configuration_id)
  {
    if($request->isMethod('post')) {

      DB::beginTransaction();
      try {
        $data = ExaminationConfigurationModel::findOrFail($examination_configuration_id);
				$old_data = $data;

        $is_delete = ExaminationConfigurationModel::deleteInfo($examination_configuration_id);
        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Exam Configuration', $examination_configuration_id);         
          DB::commit();
          
          //Session::flash('delete',trans('flash.DeletedSuccessfully'));
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.ExamTemplate')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->configuration_name])]); //admin bug 1519

          //return redirect(Route('exam_template'));
         
        }

      }
      catch(\Throwable  $e){ 
 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        //return redirect(Route('exam_setup'));
      }


    }

  }

  public function examConfiguationAjax(Request $request)
  {

    $this->data = array(
      'course' => $request->course,
      'exam_config_type' => $request->exam_config_type,
      'exam_template_type' => $request->exam_template_type,
      'number_of_section' => $request->number_of_section?$request->number_of_section:2,
      'schedule_type'=>$request->schedule_type,
      'partial_marks' => $request->partial_marks,
    );
    $this->data['examination_configuration_details'] = NULL;
    $this->data['exam_info'] = NULL;
     /* Edit info */
    if(!empty($request->examination_configuration_id))
    {
      $examination_configuration_id = $request->examination_configuration_id;
      $this->data['exam_info'] =  ExaminationConfigurationModel::find($examination_configuration_id);
      $this->data['examination_configuration_details'] = array();
    
      if($this->data['exam_info']->exam_template_type == 'ns')
      {
        
        $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->first();
       
      }
      else
      {
        $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->get();

        //dd($this->data['examination_configuration_details']);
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
    $this->data['partial_mark_rules'] = PartialMarkRulesModel::getpartialmarksrulesList();

    
    $returnHTML = view('admin.exam_template.exam_configuration', $this->data)->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML) ); 
  }

  public function change_status(Request $request)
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
            $data = ExaminationConfigurationModel::findOrFail($request->id);
            $data->is_active = $request->status;
            $data->save();
            ActivityLog::create_activity_log('change status', 'Exam Configuration', $request->id);         
            DB::commit();
            $status_change = ['module'=>__('adminstaticword.Template'),'title'=>$data->configuration_name];
            return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

   

}
