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

use Session;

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
      $this->data['certificate'] = SectionModel::where(['client_id' => Auth::User()->client_id])->count();
      $this->data['template'] = SectionModel::where(['client_id' => Auth::User()->client_id])->count();

      if ($segment === 'template') {
          return view(theme_admin . '.certificates.template', $this->data);
      } else {
          return view(theme_admin . '.certificates.index', $this->data);
      }
  }

    public function course_certificate(Request $request)
    { 
      if ($request->ajax()) {
          $data = [
              [
                  'id' => 1,
                  'name' => 'Guy Hawkins',
                  'avatar' => asset('images/default/user.png'),
                  'roll' => '29384',
                  'score' => '92%',
                  'grade' => 'D'
              ],
              [
                  'id' => 2,
                  'name' => 'Eleanor Pena',
                  'avatar' => asset('images/default/user.png'),
                  'roll' => '29384',
                  'score' => '92%',
                  'grade' => 'A+'
              ],
              [
                  'id' => 3,
                  'name' => 'Robert Fox',
                  'avatar' => asset('images/default/user.png'),
                  'roll' => '29384',
                  'score' => '92%',
                  'grade' => 'C'
              ],
              [
                  'id' => 4,
                  'name' => 'Kathryn Murphy',
                  'avatar' => asset('images/default/user.png'),
                  'roll' => '29384',
                  'score' => '92%',
                  'grade' => 'B'
              ],
              [
                  'id' => 5,
                  'name' => 'Cameron Williamson',
                  'avatar' => asset('images/default/user.png'),
                  'roll' => '29384',
                  'score' => '92%',
                  'grade' => 'A+'
              ]
          ];

          return Datatables::of($data)
              ->addIndexColumn()
              ->addColumn('name_with_avatar', function($row){
                return '<div class="d-flex align-items-center">
                        <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                        <div>
                          <div>'.$row['name'].'</div>
                          <small class="text-muted">'.$row['roll'].'</small>
                        </div>
                        </div>';
              })
              ->rawColumns(['name_with_avatar'])
              ->make(true);
      }
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      return view(theme_admin . '.certificates.course.generate_certificate', $this->data);
    }

    public function schemeDetailsInfo(Request $request) 
    {
      $returnHTML = view(theme_admin.'.certificates.side_modal')->render();
      return response()->json(['success' => true, 'html' => $returnHTML]);
      
    }

    public function generate_certificate(Request $request)
    {
        $formHtml = view(theme_admin.'.certificates.course.form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.certificates.course_certificate.generate_certificate')]);
    }

    public function generate_program_certificate(Request $request)
    {
        $formHtml = view(theme_admin.'.certificates.program.form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.certificates.program_certificate.generate_program_certificate'),'view_students_route'=>route('grading-certificate.certificates.program_certificate.view_students')
        ]);
    }

    public function view_students(Request $request)
    { 
        if ($request->ajax()) {
            $data = [
                [
                    'id' => 1,
                    'name' => 'Guy Hawkins',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'score' => '92%',
                    'grade' => 'D'
                ],
                [
                    'id' => 2,
                    'name' => 'Eleanor Pena',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'score' => '92%',
                    'grade' => 'A+'
                ],
                [
                    'id' => 3,
                    'name' => 'Robert Fox',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'score' => '92%',
                    'grade' => 'C'
                ],
                [
                    'id' => 4,
                    'name' => 'Kathryn Murphy',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'score' => '92%',
                    'grade' => 'B'
                ],
                [
                    'id' => 5,
                    'name' => 'Cameron Williamson',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'score' => '92%',
                    'grade' => 'A+'
                ]
            ];

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('name_with_avatar', function($row){
                  return '<div class="d-flex align-items-center">
                          <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                          <div>
                            <div>'.$row['name'].'</div>
                            <small class="text-muted">'.$row['roll'].'</small>
                          </div>
                         </div>';
                })
                ->addColumn('action', function($row){
                    return '<div class="d-flex justify-content-center">
                            <button class="btn btn-primary btn-sm me-2">View</button>
                            <div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0 p-3">
                                <a href="">'.__('adminstaticword.View').' '.__('adminstaticword.Profile').'</a>
                              </div>
                            </div>
                           </div>';
                })
                ->rawColumns(['name_with_avatar', 'action'])
                ->make(true);
        }
  
      return view(theme_admin . '.certificates.course.view_students');
    }

    public function view_program_students(Request $request)
    { 
        if ($request->ajax()) {
            $data = [
                [
                    'id' => 1,
                    'name' => 'Guy Hawkins',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '33',
                    'cgpa' => '2.3',
                    'score' => '31.3%'
                    
                ],
                [
                    'id' => 2,
                    'name' => 'Eleanor Pena',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '33',
                    'cgpa' => '2.3',
                    'score' => '31.3%'
                ],
                [
                    'id' => 3,
                    'name' => 'Robert Fox',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '33',
                    'cgpa' => '2.3',
                    'score' => '31.3%'
                ],
                [
                    'id' => 4,
                    'name' => 'Kathryn Murphy',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '33',
                    'cgpa' => '2.3',
                    'score' => '31.3%'
                ],
                [
                    'id' => 5,
                    'name' => 'Cameron Williamson',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '33',
                    'cgpa' => '2.3',
                    'score' => '31.3%'
                ]
            ];


            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('name_with_avatar', function($row){
                    return '<div class="d-flex align-items-center">
                            <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                            <div>
                              <div>'.$row['name'].'</div>
                              <small class="text-muted">'.$row['roll'].'</small>
                            </div>
                           </div>';
                })
            
                ->rawColumns(['name_with_avatar'])
                ->make(true);
        }
  
      return view(theme_admin . '.certificates.program.view_students');
    }

    public function view_published_students(Request $request)
    { 
        if ($request->ajax()) {
            $data = [
                [
                    'name' => 'Guy Hawkins',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '105',
                    'cgpa' => '8.9',
                    'score' => '92%'
                    
                ],
                [
                    'name' => 'Eleanor Pena',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '105',
                    'cgpa' => '8.9',
                    'score' => '92%'
                ],
                [
                    'name' => 'Robert Fox',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '105',
                    'cgpa' => '8.9',
                    'score' => '92%'
                ],
                [
                    'name' => 'Kathryn Murphy',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '105',
                    'cgpa' => '8.9',
                    'score' => '92%'
                ],
                [
                    'name' => 'Cameron Williamson',
                    'avatar' => asset('images/default/user.png'),
                    'roll' => '29384',
                    'credit' => '105',
                    'cgpa' => '8.9',
                    'score' => '92%'
                ]
            ];


            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('name_with_avatar', function($row){
                  return '<div class="d-flex align-items-center">
                          <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                          <div>
                            <div>'.$row['name'].'</div>
                            <small class="text-muted">'.$row['roll'].'</small>
                          </div>
                         </div>';
                })
                ->addColumn('action', function($row){
                  return '<div class="d-flex justify-content-center">
                            <button class="btn btn-primary btn-sm me-2">View</button>
                            <div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="javascript:void(0);" class="dropdown-item">Terminate</a>
                              </div>
                            </div>
                          </div>';
              })
            
                ->rawColumns(['name_with_avatar','action'])
                ->make(true);
        }
  
      return view(theme_admin . '.certificates.program.view_published_students');
    }

    public function template_create(Request $request)
    {
      return view(theme_admin . '.certificates.template_create');
    }

    public function templateDetailsInfo(Request $request) 
    {
      $returnHTML = view(theme_admin.'.certificates.template_details_side_modal')->render();
      return response()->json(['success' => true, 'html' => $returnHTML]);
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

    if ($request->ajax()) {
      $data = [
          [
              'id' => 1,
              'name' => 'Guy Hawkins',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%',
          ],
          [
              'id' => 2,
              'name' => 'Eleanor Pena',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%',
          ],
          [
              'id' => 3,
              'name' => 'Robert Fox',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%',
          ],
          [
              'id' => 4,
              'name' => 'Kathryn Murphy',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%',
          ],
          [
              'id' => 5,
              'name' => 'Cameron Williamson',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%',
          ]
      ];

      return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('name_with_avatar', function($row){
          return '<div class="d-flex align-items-center">
                  <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                  <div>
                    <div>'.$row['name'].'</div>
                    <small class="text-muted">'.$row['roll'].'</small>
                  </div>
                  </div>';
          })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route('grading-certificate.certificates.program_certificate.transcript').'" class="btn btn-sm btn-primary">Transcript</a>';
          $btn .= '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0 p-3">
                        <a href="">'.__('adminstaticword.View').' '.__('adminstaticword.Profile').'</a>
                      </div>
                  </div>';
      
          return $btn;
        })   
        ->rawColumns(['name_with_avatar','action'])
        ->make(true);
      }
    return view(theme_admin . '.certificates.program.generate_certificate', $this->data);
  }

  public function transcript(Request $request)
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
    $this->data['transcript'] = SectionModel::where(['client_id' => Auth::User()->client_id])->count();
    
    return view(theme_admin . '.certificates.program.transcript', $this->data);
  }

  public function settings(Request $request, $template_id)
  {
    $this->data = [];
    return view(theme_admin.'.certificates.index',$this->data);
  }

  public function set_parameters(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("PROGRAM-TITLE","B.Tech in Electronics & Communication",$preview);
      $preview = str_replace("PROGRAM-DURATION","2021-2024",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("VERIFICATION-URL","http://arivoo.in",$preview);
      Session::put('certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.preview',1);
    }
    return view(theme_admin.'.certificates.set_parameters',$this->data);
  }

  public function preview(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("PROGRAM-TITLE","B.Tech in Electronics & Communication",$preview);
      $preview = str_replace("PROGRAM-DURATION","2021-2024",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("VERIFICATION-URL","http://arivoo.in",$preview);
      Session::put('certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.preview',1);
    }
    $certificate_preview = Session::get('certificate_preview');
    $this->data['preview'] = $certificate_preview;
    return view(theme_admin.'.certificates.preview',$this->data);
  }

  public function course_template_create(Request $request)
  {
    return view(theme_admin . '.certificates.course_template_create');
  }

  public function course_set_parameters(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("COURSE-TITLE","Advanced Data Analysis",$preview);
      $preview = str_replace("COURSE-ID","DSH10102",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("GRADE","A",$preview);
      Session::put('course_certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.course_preview',2);
    }
    return view(theme_admin.'.certificates.course_set_parameters',$this->data);
  }

  public function course_preview(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
      $preview = str_replace("COURSE-TITLE","Advanced Data Analysis",$preview);
      $preview = str_replace("COURSE-ID","DSH10102",$preview);
      $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
      $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
      $preview = str_replace("GRADE","A",$preview);
      Session::put('course_certificate_preview', $preview);
      return redirect()->route('grading-certificate.certificates.course_preview',2);
    }
    $certificate_preview = Session::get('course_certificate_preview');
    $this->data['preview'] = $certificate_preview;
    return view(theme_admin.'.certificates.course_preview',$this->data);
  }
}
