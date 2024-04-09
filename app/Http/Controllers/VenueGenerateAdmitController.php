<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Models\ExamScheduleModel;

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\VenueModel;

class VenueGenerateAdmitController extends Controller
{
  public function index(Request $request)
  {
      if($request->isMethod('post'))
      {
        dd('123');
      } 
      else
      {
        $this->data['title'] = __('adminstaticword.Generate').' '.__('adminstaticword.Admin').' '.__('adminstaticword.Card');
        return view(view_admin.'.generate_admit_card.index', $this->data);
      }
  }
  public function generate_admit_card_individual_print(Request $request,$id)
  {
      if($request->isMethod('post'))
      {
        dd('123');
      } 
      else
      {
        $this->data['title'] = __('adminstaticword.Individual').' '.__('adminstaticword.Print');
        return view(view_admin.'.generate_admit_card.generate_admit_card_individual_print', $this->data);
      }
  }
  public function admit_card_print(Request $request,$id)
  {      
        $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');
        return view(view_admin.'.generate_admit_card.admit_card_print', $this->data);
  }

}
