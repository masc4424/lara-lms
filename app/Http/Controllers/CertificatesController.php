<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\common\Utils;
use DateTime;
use DataTables;
use Mail;
use App\CommonModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\Course;
use App\SectionModel;
use App\AcademicStructModel;

class CertificatesController extends Controller
{
  public function index(Request $request)
  {
      $this->data['segment'] = $segment = request()->segment(3); 
      $client_id = Auth::user()->client_id;
      $user_id = Auth::user()->id;
  
      $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', $client_id)
          ->where('is_active', 'y')
          ->orderBy('ordering_key', 'DESC')
          ->first()
          ->term_id ?? -1;
  
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);
  
      $this->data['scheme'] = 0;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['courses'] = Course::getClientCourse();
      $this->data['sections'] = SectionModel::getClientSection();
  
      if ($segment === 'template') {
          return view(theme_admin . '.certificates.template', $this->data);
      } else {
          return view(theme_admin . '.certificates.index', $this->data);
      }
  }
  
  public function program_certificate(Request $request)
  {
      $this->data['segment'] = $segment = request()->segment(3); 
      $client_id = Auth::user()->client_id;
      $user_id = Auth::user()->id;
  
      $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', $client_id)
          ->where('is_active', 'y')
          ->orderBy('ordering_key', 'DESC')
          ->first()
          ->term_id ?? -1;
  
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);
  
      $this->data['scheme'] = 0;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['courses'] = Course::getClientCourse();
      $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']);
      $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
      $this->data['departments'] = array_filter($this->data['accounts'], function ($item) {
        return isset($item->academic_type_id) && $item->academic_type_id == '2';
      });
      $this->data['centres'] = array_filter($this->data['accounts'], function ($item) {
        return isset($item->academic_type_id) && $item->academic_type_id == '1';
      });
  
      return view(theme_admin . '.certificates.program.generate_certificate', $this->data);
  }
}