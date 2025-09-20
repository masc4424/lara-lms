<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use App\CommonModel;
use App\Terms;
use Carbon\Carbon;
use Session;
use DB;
use Auth;
use DataTables;
use App\ProgramModel;
use App\Models\ExamScheduleModel;
use App\UniversityProgramModel;
use App\CourseStudentModel;
use App\ExaminationScheduleApplication;
use App\ExaminationScheduleApplicantCourse;
use App\ProgramStudentModel;
use App\ExaminationNameModel;
use App\Models\ExamScheduleAwardModel;
use App\Models\ExamScheduleProgramModel;
use App\Models\ExamScheduleUniversityProgramModel;
use App\Models\ActivityLog;
use App\AwardModel;
use App\DegreeTypeModel;
use App\Models\UniversityProgramCourseModel;

class ExamEnrollmentController extends Controller
{
    // public function index(Request $request)
    // {
    //     if(!permissionCheck(['student_exam_enrollment','All Permission']))
    //     {
    //         return redirect()->back()->withErrors(trans('flash.NoPermission'));
    //     }
    //     $client_id = Auth::user()->client_id;
    //     $user_id = Auth::user()->id;
    //     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //     $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
    //         ->where('is_active', 'y')
    //         ->orderBy('ordering_key', 'DESC')
    //         ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;
    //     $this->data['term_id'] = $request->input('term_id');
    //     $this->data['university_program_id'] = $request->input('university_program_id');  
    //     $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    //     try {
    //         if ($request->ajax()) {
    //             $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
    //                 ->join('adm_tran_examination_schedule_details as esd','esd.mst_courses_id','=','c.mst_courses_id')
    //                 ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esd.examination_schedule_id')
    //                 ->join('adm_trn_term as t','t.term_id','=','es.term_id')
    //                 ->join('adm_mst_examination_name as en','en.examination_name_id','=','es.examination_name_id')
    //                 ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) {
    //                     $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
    //                         ->where('esa.student_id', '=', Auth::user()->id);
    //                 })
    //                 ->where('adm_tran_course_student.user_id','=', Auth::user()->id)
    //                 ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status')
    //                 ->orderBy('es.examination_schedule_id','DESC')
    //                 ->select([
    //                     'es.examination_schedule_id', 
    //                     'en.name as exam_type',
    //                     't.term_name as term',
    //                     'es.start_date as start_date',
    //                     'es.end_date as end_date',
    //                     'esa.application_status as status',
    //                     'es.is_enrollment_finalise as final',
    //                     'es.application_end_date as application_end_date' 
    //                 ]);
            
    //                 return DataTables::of($courses)
    //                 ->addIndexColumn()
    //                 ->addColumn('exam_type', fn($row) => $row['exam_type'])
    //                 ->addColumn('term', fn($row) => $row['term'])
    //                 ->addColumn('start_date', function ($row) {
    //                     return Carbon::parse($row['start_date'])->format('d-m-Y');
    //                 })
    //                 ->addColumn('end_date', function ($row) {
    //                     return Carbon::parse($row['end_date'])->format('d-m-Y');
    //                 })
    //                 ->addColumn('status', function ($row) {
    //                     $badgeClass = match (strtolower($row['status'])) {
    //                         'p' => 'warning',
    //                         'sa' => 'info',
    //                         'wp'=> 'primary',
    //                         'c' => 'success',
    //                         'r' => 'danger',
    //                         default => 'warning',
    //                     };

    //                     $statusName = match (strtolower($row['status'])) {
    //                         'p' => 'Pending',
    //                         'sa' => 'Sent for Approval',
    //                         'wp'=> 'In Progress',
    //                         'c' => 'Payment Success',
    //                         'r' => 'Rejected',
    //                         default => 'Pending',
    //                     };
                    
    //                     return '<span class="badge bg-label-' . $badgeClass . '">' . $statusName . '</span>';
    //                 })                   
    //                 ->addColumn('actions', function ($row) {
    //                     $btn = '<div class="btn-group" role="group">';
                    
    //                     if (strtolower($row['status']) == 'p') {
                            
    //                         if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
    //                             $btn .= '<a href="' . route('student.exam-enrollment.create', parameters: ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-warning">
    //                                         Incomplete Form
    //                                     </a>';
    //                         }
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
    //                                     <i class="ti ti-info-circle"></i>
    //                                 </a>';
    //                         }
    //                     } 
    //                     elseif (strtolower($row['status']) == 'sa') {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                     <i class="ti ti-eye"></i>
    //                                 </a>';   
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {  
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
    //                                 <i class="ti ti-info-circle"></i>
    //                             </a>'; 
    //                         }      
    //                     }                      
    //                     elseif (strtolower($row['status']) == 'wp') {
    //                         if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
    //                             $btn .= '<a href="' . route('student.exam-enrollment.payment', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="btn btn-sm btn-success">
    //                                         Pay Now
    //                                     </a>';
    //                         }
                    
    //                         $btn .= '<a href="' . route('student.exam-enrollment.review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                     <i class="ti ti-eye"></i>
    //                                 </a>';
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
    //                                 <i class="ti ti-info-circle"></i>
    //                             </a>';
    //                         }
    //                     }
                    
    //                     elseif (strtolower($row['status']) == 'c') {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                     <i class="ti ti-eye"></i>
    //                                 </a>';
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
    //                                 <i class="ti ti-info-circle"></i>
    //                             </a>';
    //                         }
                    
    //                         // $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="Download">
    //                         //             <i class="ti ti-download"></i>
    //                         //          </a>';
    //                     }
    //                     elseif (strtolower($row['status']) == 'r') {
                            
    //                         if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
    //                             $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-danger">
    //                                         Re-fill Form
    //                                     </a>';
    //                         }
                            
    //                         $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.exam-enrollment.rejection_reason', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
    //                                     <i class="ti ti-eye"></i>
    //                                 </a>';
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
    //                                     <i class="ti ti-info-circle"></i>
    //                                 </a>';
    //                         }
    //                     } 
    //                     else{                        
    //                         if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
    //                             $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
    //                                         Enrollment Form
    //                                     </a>';
    //                         }
    //                         if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                         $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Info">
    //                                     <i class="ti ti-info-circle"></i>
    //                                 </a>';  
    //                         }
    //                     }
                    
    //                     $btn .= '</div>';
                    
    //                     return $btn;
    //                 })
                    
                
    //                 ->rawColumns(['status', 'actions'])
    //                 ->make(true);
    //         }            
    
    //         $this->data['title'] = 'Exam Enrollment';
    //         $this->data['terms'] = Terms::getClientTerms();
    //         $program_id = ProgramModel::getClientProgram();
    //         $this->data['program_id'] = $program_id;
    //         $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    
    //         return view(view_student . '.exam_enrollment.index', $this->data);     
    //     } catch (Exception $e) {
    //         return null;
    //     }    
    // }

    // public function create(Request $request)
    // {
    //   $examination_schedule_id = $request->examination_schedule_id;
    //   $user = Auth::user();
      
    //   try {
  
    //       $existingApplication = DB::table('adm_tran_examination_schedule_application')
    //           ->where('examination_schedule_id', $examination_schedule_id)
    //           ->where('student_id', $user->id)
    //           ->first();
  
    //       if ($existingApplication) {
    //           return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //       }
            
  
    //       DB::table('adm_tran_examination_schedule_application')->insert([
    //           'examination_schedule_id' => $examination_schedule_id,
    //           'student_id' => $user->id,
    //           'registration_no' => $user->identification_number ?? '',
    //           'is_mig_student' => 'n',
    //           'client_id' => $user->client_id,
    //           'is_active' => 'y',
    //           'ready_for_exam_enrolement' => 'n',
    //           'created_by' => $user->id,
    //           'created_at' => now()
    //       ]);
  
    //       return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //   } catch (Exception $e) {
    //       \Log::error("Exam enrollment creation error: " . $e->getMessage());
    //       return redirect()->route('student.exam-enrollment.index')
    //           ->with('error', 'Failed to submit enrollment application. Please try again later.');
    //   }
    // }

    
    public function index(Request $request)
    {
        if(!permissionCheck(['student_exam_enrollment','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;
        $this->data['term_id'] = $request->input('term_id');
        $this->data['university_program_id'] = $request->input('university_program_id');  
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        try {
            if ($request->ajax()) {
                $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
                    ->join('adm_tran_examination_schedule_details as esd','esd.mst_courses_id','=','c.mst_courses_id')
                    ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esd.examination_schedule_id')
                    ->join('adm_trn_term as t','t.term_id','=','es.term_id')
                    ->join('adm_mst_examination_name as en','en.examination_name_id','=','es.examination_name_id')
                    ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) {
                        $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
                            ->where('esa.student_id', '=', Auth::user()->id);
                    })
                    ->where('adm_tran_course_student.user_id','=', Auth::user()->id)
                    ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status')
                    ->orderBy('es.examination_schedule_id','DESC')
                    ->select([
                        'es.examination_schedule_id', 
                        'en.name as exam_type',
                        't.term_name as term',
                        'es.start_date as start_date',
                        'es.end_date as end_date',
                        'esa.application_status as status',
                        'es.is_enrollment_finalise as final',
                        'es.application_end_date as application_end_date' 
                    ]);
            
                    return DataTables::of($courses)
                    ->addIndexColumn()
                    ->addColumn('exam_type', fn($row) => $row['exam_type'])
                    ->addColumn('term', fn($row) => $row['term'])
                    ->addColumn('start_date', function ($row) {
                        return Carbon::parse($row['start_date'])->format('d-m-Y');
                    })
                    ->addColumn('end_date', function ($row) {
                        return Carbon::parse($row['end_date'])->format('d-m-Y');
                    })
                    // ->addColumn('status', function ($row) {
                    //     $badgeClass = match (strtolower($row['status'])) {
                    //         'p' => 'warning',
                    //         'sa' => 'info',
                    //         'wp'=> 'primary',
                    //         'c' => 'success',
                    //         'r' => 'danger',
                    //         default => 'warning',
                    //     };

                    //     $statusName = match (strtolower($row['status'])) {
                    //         'p' => 'Pending',
                    //         'sa' => 'Sent for Approval',
                    //         'wp'=> 'In Progress',
                    //         'c' => 'Payment Success',
                    //         'r' => 'Rejected',
                    //         default => 'Pending',
                    //     };
                    
                    //     return '<span class="badge bg-label-' . $badgeClass . '">' . $statusName . '</span>';
                    // })                   
                    ->addColumn('actions', function ($row) {
                        $btn = '<div class="btn-group" role="group">';
                    
                        if (strtolower($row['status']) == 'p') {
                            
                            if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', parameters: ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-warning">
                                            Incomplete Form
                                        </a>';
                            }
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        elseif (strtolower($row['status']) == 'sa') {
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';   
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {  
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>'; 
                            }      
                        }                      
                        elseif (strtolower($row['status']) == 'wp') {
                            // if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
                            //     $btn .= '<a href="' . route('student.exam-enrollment.payment', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="btn btn-sm btn-success">
                            //                 Pay Now
                            //             </a>';
                            // }
                    
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                        }
                    
                        elseif (strtolower($row['status']) == 'c') {
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                    
                            // $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="Download">
                            //             <i class="ti ti-download"></i>
                            //          </a>';
                        }
                        elseif (strtolower($row['status']) == 'r') {
                            
                            if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
                                            Enrollment Form
                                        </a>';
                            }
                            
                            // $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.exam-enrollment.rejection_reason', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
                            //             <i class="ti ti-eye"></i>
                            //         </a>';
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        else{                        
                            if (strtolower($row['final']) == 'n' && Carbon::parse($row['application_end_date'])->isFuture()) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
                                            Enrollment Form
                                        </a>';
                            }
                            if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';  
                            }
                        }
                    
                        $btn .= '</div>';
                    
                        return $btn;
                    })
                    
                
                    ->rawColumns(['actions'])
                    ->make(true);
            }            
    
            $this->data['title'] = 'Exam Enrollment';
            $this->data['terms'] = Terms::getClientTerms();
            $program_id = ProgramModel::getClientProgram();
            $this->data['program_id'] = $program_id;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    
            return view(view_student . '.exam_enrollment.index', $this->data);     
        } catch (Exception $e) {
            return null;
        }    
    }
    
    // public function create(Request $request)
    // {
    //     $examination_schedule_id = $request->examination_schedule_id;
    //     $user = Auth::user();
        
    //     try {
    //         $existingApplication = ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
    //             ->where('student_id', $user->id)
    //             ->first();

    //         if ($existingApplication) {
    //             $submittedCourses = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
    //                 ->count();

    //             if ($submittedCourses > 0) {
    //                 return redirect()->route('student.exam-enrollment.review', ['examination_schedule_id' => $examination_schedule_id]);
    //             } else {
    //                 return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //             }
    //         }

    //         ExaminationScheduleApplication::create([
    //             'examination_schedule_id' => $examination_schedule_id,
    //             'student_id' => $user->id,
    //             'registration_no' => $user->identification_number ?? '',
    //             'is_mig_student' => 'n',
    //             'client_id' => $user->client_id,
    //             'is_active' => 'y',
    //             'ready_for_exam_enrolement' => 'n',
    //             'created_by' => $user->id,
    //             'created_at' => now()
    //         ]);

    //         return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //     } catch (Exception $e) {
    //         \Log::error("Exam enrollment creation error: " . $e->getMessage());
    //         return redirect()->route('student.exam-enrollment.index')
    //             ->with('error', 'Failed to submit enrollment application. Please try again later.');
    //     }
    // }

    
    public function create(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $user = Auth::user();
        
        try {
            // $existingApplication = ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
            //     ->where('student_id', $user->id)
            //     ->first();

            // if ($existingApplication) {
            //     $submittedCourses = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
            //         ->count();

                // if ($submittedCourses > 0) {
                //     return redirect()->route('student.exam-enrollment.review', ['examination_schedule_id' => $examination_schedule_id]);
                // } else {
                    // return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
                //}
            //}

            // ExaminationScheduleApplication::create([
            //     'examination_schedule_id' => $examination_schedule_id,
            //     'student_id' => $user->id,
            //     'registration_no' => $user->identification_number ?? '',
            //     'is_mig_student' => 'n',
            //     'client_id' => $user->client_id,
            //     'is_active' => 'y',
            //     'ready_for_exam_enrolement' => 'n',
            //     'created_by' => $user->id,
            //     'created_at' => now()
            // ]);

            return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
        } catch (Exception $e) {
            \Log::error("Exam enrollment creation error: " . $e->getMessage());
            return redirect()->route('student.exam-enrollment.index')
                ->with('error', 'Failed to submit enrollment application. Please try again later.');
        }
    }
    
    public function student_details(Request $request)
    {
      try {
        $returnHTML = view(view_student.'.exam_enrollment.side_modal')->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
        } catch (\Throwable $e) {    
          return response()->json(['errors' => "Some error occurred!"]);
        } 
    }

    public function new_enrollment(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
      $examination_schedule_id = $request->examination_schedule_id;
      $student_id = Auth::user()->id;
      $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id') 
      ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id') 
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id') 
      ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id') 
      ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id','=','adm_tran_course_student.user_id');
        })
      ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
      //->leftJoin('adm_tran_active_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id') 
      ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id) 
      { $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id') ->where('esa.student_id', '=', $student_id); }) 
      ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) 
      { $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id') 
        ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id'); }) 
        ->where('adm_tran_course_student.user_id', $student_id) 
        ->where('es.examination_schedule_id', $examination_schedule_id) 
        ->where('ps.is_active','y')
        // ->where(function ($q) { $q->where('acsg.is_active', '=', 'y') 
        //     ->orWhereNull('acsg.is_active'); }) 
        //     ->where(function ($q) { $q->where('acsg.name', '!=', 'F') 
        //         ->orWhereNull('acsg.name'); }) ->where(function ($q) 
        //         { $q->where('acsg.is_cencle_result', '!=', 'y') ->orWhereNull('acsg.is_cencle_result'); }) 
                ->select([ 
                    'mc.mst_courses_id', 
                    'mc.course_name', 
                    'mc.course_code',
                    'en.name as exam_type',
                    't.term_name as term',
                    'es.start_date as start_date',
                    'es.end_date as end_date',
                    'es.examination_schedule_id', 
                    'esa.examination_schedule_application_id', 
                    'esa.application_status as status',
                    'esac.examination_schedule_applicnt_course_id', 
                    // 'acsg.is_active', 
                    // 'acsg.name', 
                    // 'acsg.is_cencle_result', 
                ])
                //->groupBy('mc.mst_courses_id')
                ->orderBy('mc.mst_courses_id')
                ->get();

        $backlogcourses = DB::table('adm_tran_course_student')
    ->select(
        'adm_tran_course_student.course_student_id',
        'p.program_id',
        'p.name as semester_name',
        'mc.mst_courses_id',
        'mc.course_name',
        'mc.course_code',
        'mc.course_credits',
        'en.name as exam_type',
        't.term_name as term',
        't.term_id',
        'es.start_date',
        'es.end_date',
        'es.examination_schedule_id',
        'esa.examination_schedule_application_id',
        'esa.application_status as status',
        'esac.examination_schedule_applicnt_course_id as selected',
        'acsg.is_active',
        'acsg.name',
        'acsg.is_cencle_result'
    )
    ->join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
    ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
    ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
    ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
    ->join('adm_trn_term as t', function($join) {
        $join->on('t.term_id', '=', 'es.term_id')
             ->on('p.semester_type_id', '=', 't.semester_type_id')
             ->whereRaw('es.term_id != adm_tran_course_student.term_id');
    })
    ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
    ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
    ->join('adm_tran_active_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
    ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) use ($student_id) {
        $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
             ->where('esa.student_id', $student_id);
    })
    ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function($join) {
        $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
             ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
    })
    ->where('adm_tran_course_student.user_id', $student_id)
    ->where('es.examination_schedule_id', $examination_schedule_id)
    ->where('acsg.is_active', 'y')
    ->where(function($query) {
        $query->where('acsg.name', 'F')
              ->orWhere('acsg.is_cencle_result', 'y');
    })
    ->orderBy('mc.mst_courses_id', 'asc')
    ->get();

    //dd($backlogcourses_sampurna);


        $backlog_result = [];
        foreach($backlogcourses as $key => $backlogcourse)
        {
            $backlog_result[$backlogcourse->program_id][]=$backlogcourse;
        }

        $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;
        //dd($backlog_result);
       // $groupedBacklogs = $backlogcourses->groupBy('program_id');
        
        $this->data['current_program_id'] = $current_program_id;
        $this->data['count'] = $courses->count();
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['backlog_result'] = $backlog_result;
        //$this->data['groupedBacklogs'] = $groupedBacklogs;
        $this->data['backlog_count'] = $backlogcourses->count();
        $this->data['courses'] = $courses;
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        return view(view_student . '.exam_enrollment.new_enrollment', $this->data);     
    }

    public function delete(Request $request, $application_id)
    {
        if($request->isMethod('post'))
        {
            DB::beginTransaction();
            try {
                $examination_schedule_applicnt_course_id = $request->input('examination_schedule_applicnt_course_id');
                
                if (!$examination_schedule_applicnt_course_id) {
                    throw new \Exception('Missing examination_schedule_applicnt_course_id parameter');
                }
                
                $record = ExaminationScheduleApplicantCourse::where('examination_schedule_applicnt_course_id', $examination_schedule_applicnt_course_id)
                    ->first();
                    
                if (!$record) {
                    throw new \Exception('Course record not found with ID: ' . $examination_schedule_applicnt_course_id);
                }
                
                $is_delete = ExaminationScheduleApplicantCourse::where('examination_schedule_applicnt_course_id', $examination_schedule_applicnt_course_id)
                    ->delete();
                    
                if($is_delete)
                {
                    ActivityLog::create_activity_log('delete', 'ExamCourse', $examination_schedule_applicnt_course_id);
                    DB::commit();
                        
                    if($request->ajax())
                    {
                        return response()->json([
                            'success' => trans('flash.Deleted', ['module' => 'Course from Exam Enrollment']),
                            'success_details' => trans('flash.DeletedSuccessfully', ['title' => 'Course '])
                        ]);
                    }
                    else
                    {
                        Session::flash('success', trans('flash.DeletedSuccessfully'));
                        return redirect()->back();
                    }
                }
                else
                {
                    DB::rollback();
                    throw new \Exception('Delete operation returned false - no rows affected');
                }
                    
            }
            catch(\Throwable $e){
                DB::rollback();
                
                \Log::error('Error deleting course from exam: ' . $e->getMessage());
                \Log::error('Stack trace: ' . $e->getTraceAsString());
                \Log::error('Request data: ' . json_encode($request->all()));
                
                if($request->ajax())
                {
                    return response()->json([
                        'error' => $e->getMessage(),
                        'debug_info' => config('app.debug') ? [
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'trace' => $e->getTraceAsString()
                        ] : null
                    ]);
                }
                else
                {
                    Session::flash('error', $e->getMessage());
                    return back();
                }
            }
        }
        else
        {
            if($request->ajax())
            {
                return response()->json(['error' => trans('flash.DeletedError')]);
            }
            else
            {
                Session::flash('error', trans('flash.DeletedError'));
                return redirect()->back();
            }
        }
    }

    public function rejection_reason(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $student_id = Auth::user()->id;
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
        ->where('examination_schedule_id', $examination_schedule_id)
        ->first();
        $application_id = $application->examination_schedule_application_id;
        $rejection_reason = $application->rejection_reason;
        $this->data['rejection_reason'] = $rejection_reason; 
        $this->data['application_id'] = $application_id;
        
        $formHtml = view(view_student.'.exam_enrollment.rejection_reason', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('student.exam-enrollment.rejection_reason', $examination_schedule_id)]);
        
    }

    public function schedule_info(Request $request, $examination_schedule_id)
    {
    
        $schedule = ExamScheduleModel::where('examination_schedule_id', $examination_schedule_id)
                                   ->where('client_id', Auth::user()->client_id)
                                   ->first();
        
        if (!$schedule) {
            Session::flash('error', 'Schedule not found');
            return redirect()->route('exam_schedule.index');
        }

        $selected_awards = ExamScheduleAwardModel::where('examination_schedule_id', $examination_schedule_id)
                                                ->pluck('award_id')
                                                ->toArray();

        $selected_programs = ExamScheduleProgramModel::where('examination_schedule_id', $examination_schedule_id)
                                                    ->pluck('program_id')
                                                    ->toArray();

        $selected_university_programs = ExamScheduleUniversityProgramModel::where('examination_schedule_id', $examination_schedule_id)
                                                                         ->pluck('university_program_id')
                                                                         ->toArray();

        $this->data['title'] = __('adminstaticword.Schedule');
        $this->data['row'] = $schedule; 
        $this->data['selected_awards'] = $selected_awards;
        $this->data['selected_programs'] = $selected_programs;
        $this->data['selected_university_programs'] = $selected_university_programs;
        
        $this->data['terms'] = Terms::getClientTerms();
        $this->data['schedules'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['schedule_names'] = ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['award_list'] = AwardModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['programs'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $this->data['university_program_list'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        
        return view(view_student.'.exam_enrollment.schedule_info',$this->data);
    }

    public function status(Request $request, $application_id)
    {
    
        $application = ExaminationScheduleApplication::find($application_id);
        
        if (!$application) {
            Session::flash('error', 'Application not found');
            return redirect()->route('student.exam-enrollment.index');
        }

        $applicationStatus = $application->application_status;
        $semesterId = $application->program_id;

        $program = ProgramModel::find($semesterId);

        $this->data['semester_name'] = $program ? $program->name : null;
        
        $this->data['applicationStatus'] = $applicationStatus; 
        
        
        return view(view_student.'.exam_enrollment.status',$this->data);
    }
  
    // public function submitSelectedCourses(Request $request)
    // {
    //     $student_id = Auth::user()->id;
    //     $user = Auth::user();
    //     $examination_schedule_id = $request->input('examination_schedule_id');
    //     $mst_courses_ids = $request->input('mst_courses_ids', []);

    //     DB::beginTransaction();
    //     try {
    //       $applicationId = ExaminationScheduleApplication::insertGetId([
    //             'examination_schedule_id' => $examination_schedule_id,
    //             'program_id' => $request->input('program_id'),
    //             'student_id' => $student_id,
    //             'registration_no' => $user->identification_number ?? '',
    //             'is_mig_student' => 'n',
    //             'client_id' => $user->client_id,
    //             'is_active' => 'y',
    //             'ready_for_exam_enrolement' => 'n',
    //             'created_by' => $user->id,
    //             'created_at' => now()
    //         ]);

    //         if (!empty($mst_courses_ids)) {
    //             foreach ($mst_courses_ids as $mst_courses_id) {
    //                 $university_program_id = UniversityProgramCourseModel::where('mst_courses_id','=',$mst_courses_id)
    //                                                                     ->first()->university_program_id;
    //                 ExaminationScheduleApplicantCourse::create([
    //                     'examination_schedule_application_id' => $applicationId,
    //                     'mst_courses_id' => (int) $mst_courses_id,
    //                     'university_program_id' => (int) $university_program_id,
    //                     'program_id' => $request->input('program_id'),
    //                     'client_id' => Auth::user()->client_id,
    //                     'is_active' => 'y',
    //                     'ready_for_exam_enrolement' => 'y',
    //                     'created_by' => $student_id,
    //                 ]);
    //             }
    //         }

    //         $application = ExaminationScheduleApplication::find($applicationId);

    //         $application->application_status = 'sa';
    //         $application->save();

    //         DB::commit();
    //         return redirect()
    //         ->route('student.exam-enrollment.payment', ['examination_schedule_id' => $examination_schedule_id, 'program_id' => $request->input('program_id')])
    //         ->with('success', 'Applied successfully. Please make payment.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->with('error', 'Error: ' . $e->getMessage());
    //     }
    // }

    
    public function submitSelectedCourses(Request $request)
{
    $student_id = Auth::user()->id;
    $user = Auth::user();
    $examination_schedule_id = $request->input('examination_schedule_id');
    $program_id = $request->input('program_id');
    $mst_courses_ids = $request->input('mst_courses_ids', []);

    DB::beginTransaction();
    try {
        // 🔍 Check if application already exists for this student + schedule + program
        $existingApplication = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->where('program_id', $program_id)
            ->first();


        if ($existingApplication) {

            if(ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)->count())
            {
                return redirect()
                ->route('student.exam-enrollment.payment', [
                    'examination_schedule_id' => $examination_schedule_id,
                    'program_id' => $program_id
                ])
                ->with('info', 'You have already applied for this program. Please proceed to payment.');
            }
            // Already exists → don’t create new, just redirect to payment
        }

        $applicationId = 0;
        if (!$existingApplication) {

            $applicationId = ExaminationScheduleApplication::insertGetId([
                'examination_schedule_id' => $examination_schedule_id,
                'program_id' => $program_id,
                'student_id' => $student_id,
                'registration_no' => $user->identification_number ?? '',
                'is_mig_student' => 'n',
                'client_id' => $user->client_id,
                'is_active' => 'y',
                'ready_for_exam_enrolement' => 'n',
                'created_by' => $user->id,
                'created_at' => now()
            ]);
        }

        $applicationId = $applicationId <= 0 ? $existingApplication->examination_schedule_application_id : $applicationId;
        //dd($applicationId);

            if (!empty($mst_courses_ids)) {
                foreach ($mst_courses_ids as $mst_courses_id) {
                    $university_program_id = UniversityProgramCourseModel::where('mst_courses_id', $mst_courses_id)
                        ->value('university_program_id'); 

                    ExaminationScheduleApplicantCourse::create([
                        'examination_schedule_application_id' => $applicationId,
                        'mst_courses_id' => (int) $mst_courses_id,
                        'university_program_id' => (int) $university_program_id,
                        'program_id' => $program_id,
                        'client_id' => $user->client_id,
                        'is_active' => 'y',
                        'ready_for_exam_enrolement' => 'y',
                        'created_by' => $student_id,
                    ]);
                }
            }

        $application = ExaminationScheduleApplication::find($applicationId);
        $application->application_status = 'sa';
        $application->save();

        DB::commit();

        return redirect()
            ->route('student.exam-enrollment.payment', [
                'examination_schedule_id' => $examination_schedule_id,
                'program_id' => $program_id
            ])
            ->with('success', 'Applied successfully. Please make payment.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}


    public function reviewSelectedCourses(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->examination_schedule_id;
        
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        $examinationSchedule = ExamScheduleModel::where('examination_schedule_id', $examination_schedule_id)
        ->where('client_id', Auth::user()->client_id)
        ->first();

        if (!$examinationSchedule) {
            return redirect()->back()->with('error', 'Examination schedule not found.');
        }
        $studentId = Auth::user()->id;
        $selectedCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
            ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id')    
            ->leftJoin('adm_tran_active_course_student_grade as acsg', function ($join) use ($studentId) {
                $join->on('acsg.mst_course_id', '=', 'esac.mst_courses_id')
                     ->where('acsg.student_id', '=', $studentId);
            })
            ->where(function ($query) {
                $query->where('acsg.is_active', '=', 'y')
                      ->orWhereNull('acsg.is_active');
            })
            ->where(function ($query) {
                $query->where('acsg.name', '!=', 'F')
                      ->orWhereNull('acsg.name');
            })
            ->where(function ($query) {
                $query->where('acsg.is_cencle_result', '!=', 'y')
                      ->orWhereNull('acsg.is_cencle_result');
            }) 
            ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
            ->get();

        $selectedBacklogCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
            ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id')    
            ->leftJoin('adm_tran_active_course_student_grade as acsg', function ($join) use ($studentId) {
                $join->on('acsg.mst_course_id', '=', 'esac.mst_courses_id')
                     ->where('acsg.student_id', '=', $studentId);
            })
            ->where('acsg.is_active','=','y')
            ->where(function ($query) {
                $query->where('acsg.name', '=', 'F')
                      ->orWhere('acsg.is_cencle_result', '=', 'y');
            })
            ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
            ->get();

        $this->data['selectedCourses'] = $selectedCourses;
        $this->data['selectedBacklogCourses'] = $selectedBacklogCourses;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        $this->data['application_end_date'] = $examinationSchedule->application_end_date;
        
        return view(view_student . '.exam_enrollment.review', $this->data);     
    }

    public function payment(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->examination_schedule_id;
        $program_id = $request->program_id;
        
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }
        
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['program_id'] = $program_id;
        
        return view(view_student . '.exam_enrollment.pay_now', $this->data);     
    }
    
    public function pay_now(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->examination_schedule_id;
        $program_id = $request->program_id;
        
        DB::beginTransaction();
        try {
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->where('program_id', $program_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }
        
        $application->application_status = 'c';
        $application->is_approved = 'y';
        $application->ready_for_exam_enrolement = 'y';
        $application->save();

        DB::commit();
        
        return redirect()
            ->route('student.exam-enrollment.index')
            ->with('success', 'Paid successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }  
    }

    public function finalSubmitApplication(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->input('examination_schedule_id');
        
        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->first();
            
            if (!$application) {
                return back()->with('error', 'Application not found.');
            }
            
            $courseCount = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $application->examination_schedule_application_id)
                ->count();
            
            if ($courseCount == 0) {
                return back()->with('error', 'No courses selected for this application.');
            }
            
            $application->application_status = 'sa';
            $application->save();
            
            DB::commit();
            
            return redirect()
                ->route('student.exam-enrollment.index')
                ->with('success', 'Application submitted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
