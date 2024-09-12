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
	}

  public function create(Request $request)
  {
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    $this->data['exam_type_text'] = __('adminstaticword.exam');
    $this->data['exam_config_ajax_url'] = route('exam_setup.examConfiguationAjax');
  	return view(view_admin.'.testGuard.create',$this->data);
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