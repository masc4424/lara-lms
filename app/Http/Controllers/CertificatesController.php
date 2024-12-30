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

    public function course_certificate(Request $request)
    { 
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        $this->data['courses'] = Course::getClientCourse();
  
        if ($request->ajax()) {
            $data = [
                [
                    'id' => 1,
                    'name' => 'Guy Hawkins',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'D'
                ],
                [
                    'id' => 2,
                    'name' => 'Eleanor Pena',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'A+'
                ],
                [
                    'id' => 3,
                    'name' => 'Robert Fox',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'C'
                ],
                [
                    'id' => 4,
                    'name' => 'Kathryn Murphy',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'B'
                ],
                [
                    'id' => 5,
                    'name' => 'Cameron Williamson',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'A+'
                ]
            ];

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" value="'.$row['id'].'">';
                })
                ->addColumn('name_with_avatar', function($row){
                    return '<div class="d-flex align-items-center">
                            <img src="'.$row['avatar'].'" class="rounded-circle me-2" width="32" height="32">
                            <span>'.$row['name'].'</span>
                           </div>';
                })
                
                ->rawColumns(['checkbox', 'name_with_avatar'])
                ->make(true);
        }
      
        return view(theme_admin . '.certificates.course.generate_certificate', $this->data);
    }

    public function generate_certificate(Request $request)
    {
        $formHtml = view(theme_admin.'.certificates.course.form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.certificates.course_certificate.generate_certificate')]);
    }

    public function view_students(Request $request)
    { 
        if ($request->ajax()) {
            $data = [
                [
                    'id' => 1,
                    'name' => 'Guy Hawkins',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'D'
                ],
                [
                    'id' => 2,
                    'name' => 'Eleanor Pena',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'A+'
                ],
                [
                    'id' => 3,
                    'name' => 'Robert Fox',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'C'
                ],
                [
                    'id' => 4,
                    'name' => 'Kathryn Murphy',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'B'
                ],
                [
                    'id' => 5,
                    'name' => 'Cameron Williamson',
                    'avatar' => asset('images/default/user.png'),
                    'score' => '92%',
                    'grade' => 'A+'
                ]
            ];

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" value="'.$row['id'].'">';
                })
                ->addColumn('name_with_avatar', function($row){
                    return '<div class="d-flex align-items-center">
                            <img src="'.$row['avatar'].'" class="rounded-circle me-2" width="32" height="32">
                            <span>'.$row['name'].'</span>
                           </div>';
                })
                ->addColumn('action', function($row){
                    return '<div class="d-flex justify-content-center">
                            <button class="btn btn-primary btn-sm me-2">View</button>
                            <div class="dropdown">
                                <button class="btn btn-icon btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                
                            </div>
                           </div>';
                })
                ->rawColumns(['checkbox', 'name_with_avatar', 'action'])
                ->make(true);
        }
  
      return view(theme_admin . '.certificates.course.view_students');
    }

    public function template_create(Request $request)
    {
        return view(theme_admin . '.certificates.template_create');
    }

    

    
  

}
