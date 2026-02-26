<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Hash;
use Session;
use Image;
use Auth;
use Cookie;
use Validator;
use App\Setting;
use App\RoutineHeaderModel;
use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use App\Course;
use App\Terms;
use App\QuestionModel;
use App\ProgramModel;
use App\GenderModel;
use App\SectionModel;
use App\QuestionCategoriesModel;
use App\QuestionDifficultyModel;
use App\AcademicStructModel;
use App\MstCourse;
use App\CourseTemplateHeaderModel;
use App\OMPDetailsModel;
use App\common\Utils;
use DB;

class DataInformationController extends Controller
{
  public function __construct()
  {
    return $this->middleware('auth');
  }
  public function index(Request $request)
  {
    $this->data=[];
    if(!permissionCheck(['step_of_lms_list','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['examination_name']     = ExaminationNameModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['question_difficulty']  = QuestionDifficultyModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['question_categories']  = QuestionCategoriesModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['question_gender']      = GenderModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['section']              = SectionModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['academic_structure']   = AcademicStructModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['program']              = ProgramModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['terms']                = Terms::where('client_id',Auth::User()->client_id)->count();
    $this->data['course_template']      = CourseTemplateHeaderModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['course_master']        = MstCourse::where('client_id',Auth::User()->client_id)->count();
    $this->data['courses']              = Course::where('client_id',Auth::User()->client_id)->count();
    $this->data['teacher']              = count(User::getTeacher(Auth::User()->client_id));
    $this->data['student']              = count(User::getStudent(Auth::User()->client_id));
    $this->data['omp']                  = OMPDetailsModel::where('client_id', Auth::User()->client_id)->count();
    $this->data['routine_shedule']      = RoutineHeaderModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['question_back']        = QuestionModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['libraries']            = LibraryModel::where('client_id',Auth::User()->client_id)->count();
    $this->data['exam_template']        = ExaminationConfigurationModel::where('is_template','y')->where('client_id',Auth::User()->client_id)->count();
    $this->data['exam_center']          = ExaminationModel::where('client_id',Auth::User()->client_id)->count();
    return view(theme_admin.'.data_information.index',$this->data);      
  }

    
}
