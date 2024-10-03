<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Carbon\Carbon;

use App\ProgramModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\AnnouncementModel;
use App\Course;
use App\Terms;
use App\CommonModel;
use App\UniversityProgramModel;


class ApplyCourseController extends Controller
{
  public function index(Request $request, $program_id = null)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
    $this->data['terms'] = Terms::getClientTerms();
    $program_id = ProgramModel::getClientProgram();
    $this->data['program_id'] = $program_id;
    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

    return view(view_admin.'.application_course.index', $this->data);

  }

  public function courselist(Request $request, $program_id = null)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

      try {
          if ($request->ajax()) {
              $courses = Course::all();

              return DataTables::of($courses)
                  ->addIndexColumn()
                  ->addColumn('full_name', function($row) {
                      return 'Mousumi Dutta';
                  })
                  ->addColumn('email', function($row) {
                      return 'mousumi@gmail.com';
                  })
                  ->addColumn('system_unique_no', function($row) {
                      return 'M001';
                  })
                  ->addColumn('course_paper_name', function($row) {
                      return 'Political Science (AES001)';
                  })
                  ->addColumn('action', function($row) {
                      $btn = '<button type="submit" class="btn btn-label-primary m-1 waves-effect">Assign to course</button>';

                      $btn .= '</div></div>';
                      return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);
          }

          $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
          $this->data['terms'] = Terms::getClientTerms();
          $program_id = ProgramModel::getClientProgram();
          $this->data['program_id'] = $program_id;
          $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

          return view(view_admin.'.application_course.course_list', $this->data);
      } catch (Exception $e) {
          return null;
      }
  }
}
