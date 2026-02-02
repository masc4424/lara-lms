<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\CommonModel;
use App\Terms;
use Carbon\Carbon;
use Session;
use DB;
use Auth;
use DataTables;
use App\ClientSettingsValueModel;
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
use App\Models\ExamScheduleStudent;
use App\ClientModel;

class ExamEnrollmentController extends Controller
{
   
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
        $exam_enrolment_student_method = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
            ->value('exam_enrolment_student_method');
        $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;

        $this->data['current_program_id'] = $current_program_id;

        if ($request->ajax()) {
            // $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
            //                                     ->where('is_active','=','y')
            //                                     ->first()->program_id;

            // $this->data['current_program_id'] = $current_program_id;
            
            $user = Auth::user();
            $academic_struct_id = $user->last_login_auth_struct; 

            $student_academic_structure_method = ClientSettingsValueModel::where('client_id', $user->client_id)->first();

            if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') {
                $parentChildAccount = CommonModel::childAccountStructure($academic_struct_id);
            } else {
                $parentChildAccount = CommonModel::parentChildAccountStructure($academic_struct_id);
            }
            $courses = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id') 
                ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
                ->join('adm_tran_program_student as ps', function($join) use($user) {
                        $join->on('ps.user_id','=','adm_tran_course_student.user_id')
                            ->on('ps.term_id', '=', 'es.term_id')
                            ->where('ps.user_id', $user->id)
                            ->where('ps.is_active', 'y');
                    })
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id');

                if(!empty($parentChildAccount)) {
                    if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') {
                        $courses = $courses->join('adm_trn_academic_structure_user_role as asur', function($join) use ($user) {
                            $join->on('asur.user_id', '=', 'adm_tran_course_student.user_id')
                                ->where('asur.user_id', $user->id);
                        })
                        ->where(function($query) use ($parentChildAccount) {
                            $query->whereNull('es.academic_struct_id')
                                ->where('es.client_id', Auth::user()->client_id)
                                ->whereIn('asur.academic_struct_id', $parentChildAccount);
                        })->orWhere(function($query) use ($parentChildAccount) {
                            $query->whereNotNull('es.academic_struct_id')
                                ->where('es.client_id', Auth::user()->client_id)
                                ->whereIn('es.academic_struct_id', $parentChildAccount);
                        });
                    } else {
                        $courses = $courses->join('adm_mst_university_program as up', function($join) {
                                $join->on('up.university_program_id', '=', 'ps.university_program_id');
                            })
                            ->where(function($query) use ($parentChildAccount) {
                                $query->whereNull('es.academic_struct_id')
                                    ->where('es.client_id', Auth::user()->client_id)
                                    ->whereIn('up.academic_struct_id', $parentChildAccount);
                            })->orWhere(function($query) use ($parentChildAccount) {
                                $query->whereNotNull('es.academic_struct_id')
                                    ->where('es.client_id', Auth::user()->client_id)
                                    ->whereIn('es.academic_struct_id', $parentChildAccount);
                            });
                        }
                }
                else {
                    $courses = $courses->whereNull('es.academic_struct_id');
                }


                if ($exam_enrolment_student_method == 'paba') {
                    $courses = $courses->join('adm_tran_examination_schedule_application as esa', function ($join) use($current_program_id) {
                        $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
                            ->where('esa.student_id', '=', Auth::user()->id);
                            // ->where('esa.program_id', '=', $current_program_id);
                    });
                } else {
                    $courses = $courses->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) use($current_program_id) {
                        $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
                            ->where('esa.student_id', '=', Auth::user()->id);
                            // ->where('esa.program_id', '=', $current_program_id);
                    });
                }

                $courses = $courses->leftJoin('adm_tran_exam_schedule_student as ess', 'ess.examination_schedule_application_id', 'esa.examination_schedule_application_id')
                    ->where('adm_tran_course_student.user_id', '=', Auth::user()->id)
                    ->where('es.client_id', Auth::user()->client_id)
                    ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status')
                    ->orderBy('es.examination_schedule_id', 'DESC')
                    ->select([
                        'es.examination_schedule_id', 
                        'es.schedule_title',
                        'en.name as exam_type',
                        't.term_name as term',
                        'es.start_date as start_date',
                        'es.end_date as end_date',
                        'esa.application_status as status',
                        'es.is_enrollment_finalise as final',
                        'es.application_end_date as application_end_date',
                        'es.is_generate_admit_card',
                        'ess.exam_schedule_student_id',
                        'ps.university_program_id',
                        'ps.program_id'
                    ]);
        
                if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                    $student_view_schedule_info = true;
                } else{
                    $student_view_schedule_info = false;
                }

                return DataTables::of($courses)
                ->addIndexColumn()
                ->addColumn('exam_type', fn($row) => $row['exam_type'])
                ->addColumn('schedule_title', fn($row) => $row['schedule_title'])
                ->addColumn('term', fn($row) => $row['term'])
                ->addColumn('start_date', function ($row) {
                    return Carbon::parse($row['start_date'])->format('d-m-Y');
                })
                ->addColumn('end_date', function ($row) {
                    return Carbon::parse($row['end_date'])->format('d-m-Y');
                })      
                ->addColumn('download_admit_card', function($row){
                    $btn = '';
                    if ($row->is_generate_admit_card === 'y' && !empty($row->exam_schedule_student_id)) {
                        $btn = '<a href="'.route("student.exam-enrollment.admit_card_print", ['id' => $row->exam_schedule_student_id]).'" class="btn btn-sm btn-success" title="'.__('adminstaticword.Print').'"><i class="ti ti-download"></i></a>';
                    } else {
                        $btn = '-';
                    }
                    return $btn;
                })          
                ->addColumn('actions', function ($row) use($student_view_schedule_info, $exam_enrolment_student_method, $current_program_id) {
                    $btn = '<div class="btn-group" role="group">';
                    if($exam_enrolment_student_method == 'paba'){
                        if (strtolower($row['status']) == 'p') {
                            
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
                                            Apply
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        elseif (strtolower($row['status']) == 'sa') {
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';   
                            if($student_view_schedule_info) {  
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>'; 
                            }      
                        }                      
                        elseif (strtolower($row['status']) == 'wp') {                   
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                        }
                    
                        elseif (strtolower($row['status']) == 'c') {
                            $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                    
                        }
                        elseif (strtolower($row['status']) == 'r') {
                            
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
                                            Apply
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        else{                        
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.create', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-primary">
                                            Apply
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';  
                            }
                        }
                    }
                    else{
                        if (strtolower($row['status']) == 'p') {
                        
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.dabs_create', parameters: ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-warning">
                                            Incomplete Form
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        elseif (strtolower($row['status']) == 'sa') {
                            $btn .= '<a href="' . route('student.exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';   
                            if($student_view_schedule_info) {  
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>'; 
                            }      
                        }                      
                        elseif (strtolower($row['status']) == 'wp') {
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.pay_now', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id']]). '" class="btn btn-sm btn-success">
                                            Pay Now
                                        </a>';
                            }
                    
                            $btn .= '<a href="' . route('student.exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                        }
                    
                        elseif (strtolower($row['status']) == 'c') {
                            $btn .= '<a href="' . route('student.exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                    

                        }
                        elseif (strtolower($row['status']) == 'r') {
                            
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-danger">
                                            Re-fill Form
                                        </a>';
                            }
                            
                            $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.exam-enrollment.rejection_reason', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        else{                        
                            if (strtolower($row['final']) == 'n' && (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-primary">
                                            Enrollment Form
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.exam-enrollment.schedule_info', ['examination_schedule_id' => $row['examination_schedule_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';  
                            }
                        }
                    }
                    
                
                    $btn .= '</div>';
                
                    return $btn;
                })
                
            
                ->rawColumns(['download_admit_card','actions'])
                ->make(true);
        }            

        $this->data['title'] = 'Exam Enrollment';
        $this->data['terms'] = Terms::getClientTerms();
        $program_id = ProgramModel::getClientProgram();
        $this->data['program_id'] = $program_id;
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

        return view(view_student . '.exam_enrollment.index', $this->data);      
    }
    
    public function create(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $current_term_id = $schedule->term_id;
        $current_program = ProgramStudentModel::where('user_id', Auth::user()->id)
                                        ->where('term_id',$current_term_id)
                                        ->first();

        $current_program_id = $current_program ? $current_program->program_id : null;                 

        $exam_application= ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
                                                        ->where('student_id', Auth::user()->id)
                                                        ->where('program_id', $current_program_id)->first();
        if (!$exam_application) {
            return redirect()->back()->with('error', 'Student is not allowed to enroll');
        }
        $exam_application_id = $exam_application->examination_schedule_application_id;
        
        $user = Auth::user();
        $this->data['is_enrollment_finalise'] = $schedule->is_enrollment_finalise;
        return redirect()->route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    }

    public function dabs_create(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->examination_schedule_id;
        $program_id = $request->program_id;
        $university_program_id = $request->university_program_id;
        $user = Auth::user();
        
        try {
            $existingApplication = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->where('program_id', $program_id)
                ->first();

            if ($existingApplication) {
                $submittedCourses = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
                    ->count();

                if ($submittedCourses > 0) {
                    return redirect()->route('student.exam-enrollment.dabs_review', ['examination_schedule_id' => $examination_schedule_id]);
                } else {
                    return redirect()->route('student.exam-enrollment.dabs_new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
                }
            }

            $applicationId = 0;
            if (!$existingApplication) {
                $applicationId = ExaminationScheduleApplication::insertGetId([
                    'examination_schedule_id' => $examination_schedule_id,
                    'university_program_id' => $university_program_id,
                    'program_id' => $program_id,
                    'student_id' => $user->id,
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

            return redirect()->route('student.exam-enrollment.dabs_new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
        } catch (Exception $e) {
            return redirect()->route('student.exam-enrollment.index')
                ->with('error', 'Failed to submit enrollment application. Please try again later.');
        }
    }
    
    public function student_details(Request $request)
    {
        $returnHTML = view(view_student.'.exam_enrollment.side_modal')->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
    }

    public function dabs_new_enrollment(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        $examination_schedule_id = $request->examination_schedule_id;
        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $current_term_id = $schedule->term_id;
        $student_id = Auth::user()->id;
        $current_program = ProgramStudentModel::where('user_id', Auth::user()->id)
                                        ->where('term_id',$current_term_id)
                                        ->first();

        $application = ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
                                                    ->where('student_id', Auth::user()->id)
                                                    ->first();

        $current_program_id = $current_program ? $current_program->program_id : null;
        
        if (!$current_program_id) {
            return redirect()->back()->with('error', 'No active term category found for the student.');
        }
        $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        ->join('adm_tran_examination_schedule_details as esd', function($join) use ($examination_schedule_id) {
            $join->on('esd.mst_courses_id', '=', 'c.mst_courses_id')
                ->where('esd.examination_schedule_id', '=', $examination_schedule_id);
        }) 
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id','=','adm_tran_course_student.user_id')
                ->where('ps.is_active', '=', 'y')
                ->where('ps.is_delete', '=', 'n');
        })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        //->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
        ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id) {
            $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
                ->where('esa.student_id', '=', $student_id);
        })
        ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
            $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
        })
        ->where('adm_tran_course_student.user_id', $student_id)
        ->where('es.examination_schedule_id', $examination_schedule_id)
        ->where('c.program_id',$current_program_id)
        //->where('ps.is_active','y')
        //->where('ps.is_delete','n')
        // ->where(function ($query) {
        //     $query->where('acsg.is_active', '=', 'y')
        //           ->orWhereNull('acsg.is_active');
        // })
        // ->where(function ($query) {
        //     $query->where('acsg.name', '!=', 'F')
        //           ->orWhereNull('acsg.name');
        // })
        // ->where(function ($query) {
        //     $query->where('acsg.is_cencle_result', '!=', 'y')
        //           ->orWhereNull('acsg.is_cencle_result');
        // })       
        //->where('acsg.student_id', $student_id) 
        ->whereNull('esac.examination_schedule_applicnt_course_id')
        ->select([
            'mc.mst_courses_id as mst_courses_id',
            'mc.course_name as course_name',
            'mc.course_code',
            'mc.course_credits',
            'en.name as exam_type',
            't.term_name as term',
            'es.start_date as start_date',
            'es.end_date as end_date',
            'esa.application_status as status',
            'esa.is_approved as is_approved',
            'esac.examination_schedule_applicnt_course_id as selected',
            'ps.university_program_id',
        ])
        ->groupBy([
            'mst_courses_id',
        ])
        ->orderBy('mst_courses_id')
        ->get();

        $courses_new = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id','=','adm_tran_course_student.user_id');
        })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
        ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id) {
            $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
                ->where('esa.student_id', '=', $student_id);
        })
        ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
            $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
        })
        ->where('adm_tran_course_student.user_id', $student_id)
        ->where('es.examination_schedule_id', $examination_schedule_id)
        ->where('ps.is_active','y')
        ->where('ps.is_delete','n')
        // ->where(function ($query) {
        //     $query->where('acsg.is_active', '=', 'y')
        //           ->orWhereNull('acsg.is_active');
        // })
        // ->where(function ($query) {
        //     $query->where('acsg.name', '!=', 'F')
        //           ->orWhereNull('acsg.name');
        // })
        // ->where(function ($query) {
        //     $query->where('acsg.is_cencle_result', '!=', 'y')
        //           ->orWhereNull('acsg.is_cencle_result');
        // })       
        //->where('acsg.student_id', $student_id) 
       // ->whereNull('esac.examination_schedule_applicnt_course_id')
        ->select([
            'mc.mst_courses_id as mst_courses_id',
            'mc.course_name as course_name',
            'mc.course_code',
            'mc.course_credits',
            'en.name as exam_type',
            't.term_name as term',
            'es.start_date as start_date',
            'es.end_date as end_date',
            // 'esa.application_status as status',
            // 'esa.is_approved as is_approved',
            // 'esac.examination_schedule_applicnt_course_id as selected',
            'ps.university_program_id',
        ])
        ->groupBy([
            'mst_courses_id',
        ])
        ->orderBy('mst_courses_id')
        ->get();

        $backlogcourses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        //->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        ->join('adm_trn_term as t', function($join) {
            $join->on('t.term_id', '=', 'es.term_id')
                ->on('p.semester_type_id', '=', 't.semester_type_id')
                ->whereRaw('es.term_id != adm_tran_course_student.term_id');
        })
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                ->where('ps.is_active', '=', 'y');
        })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
        ->join('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id) {
            $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
                ->where('esa.student_id', '=', $student_id);
        })
        ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
            $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
        })
        ->where('adm_tran_course_student.user_id', $student_id)
        ->where('es.examination_schedule_id', $examination_schedule_id)
        ->where('acsg.is_active','=','y')
        ->where(function ($query) {
            $query->where('acsg.name', '=', 'F')
                  ->orWhere('acsg.is_cencle_result', '=', 'y');
        })
        ->where('acsg.student_id', $student_id)
        ->whereNull('esac.examination_schedule_applicnt_course_id')
        ->select([
            'mc.mst_courses_id as mst_courses_id',
            'mc.course_name as course_name',
            'mc.course_code',
            'mc.course_credits',
            'en.name as exam_type',
            't.term_name as term',
            'es.start_date as start_date',
            'es.end_date as end_date',
            'esa.application_status as status',
            'esa.is_approved as is_approved',
            'esac.examination_schedule_applicnt_course_id as selected',
        ])
        ->groupBy([
            'mst_courses_id',
        ])
        ->orderBy('mst_courses_id')
        ->get();

        $this->data['current_program_id'] = $current_program_id;
        $this->data['count'] = $courses->count();
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['backlog_count'] = $backlogcourses->count();
        $this->data['courses'] = $courses;
        $this->data['courses_new'] = $courses_new;
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        return view(view_student . '.exam_enrollment.dabs_new_enrollment', $this->data);     
    }

    public function new_enrollment(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        $examination_schedule_id = $request->examination_schedule_id;
        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $current_term_id = $schedule->term_id;
        $student_id = Auth::user()->id;
        $current_program = ProgramStudentModel::where('user_id', Auth::user()->id)
                                        ->where('term_id',$current_term_id)
                                        ->first();

        $current_program_id = $current_program ? $current_program->program_id : null;
        
        if (!$current_program_id) {
            return redirect()->back()->with('error', 'No active term category found for the student.');
        }           

        $exam_application= ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
                                                        ->where('student_id', Auth::user()->id)
                                                        ->where('program_id', $current_program_id)->first();

        if (!$exam_application) {
            return redirect()->back()->with('error', 'Student is not allowed to enroll');
        }

        $exam_application_id = $exam_application->examination_schedule_application_id;

        $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id') 
        ->join('adm_tran_examination_schedule_details as esd', function($join) use ($examination_schedule_id) {
                $join->on('esd.mst_courses_id', '=', 'c.mst_courses_id')
                    ->where('esd.examination_schedule_id', '=', $examination_schedule_id);
            }) 
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id') 
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id') 
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id','=','adm_tran_course_student.user_id')
                ->where('ps.is_active', '=', 'y')
                ->where('ps.is_delete', '=', 'n');
        })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id) 
        { $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id') ->where('esa.student_id', '=', $student_id); }) 
        ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) 
        { $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id') 
            ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id'); }) 
        // ->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
        //     ->where(function ($query) {
        //         $query->where('acsg.is_active', '=', 'y')
        //             ->orWhereNull('acsg.is_active');
        //     })
        //     ->where(function ($query) {
        //         $query->where('acsg.name', '!=', 'F')
        //             ->orWhereNull('acsg.name');
        //     })
        //     ->where(function ($query) {
        //         $query->where('acsg.is_cencle_result', '!=', 'y')
        //             ->orWhereNull('acsg.is_cencle_result');
        //     })       
            //->where('acsg.student_id', $student_id) 
            ->where('adm_tran_course_student.user_id', $student_id) 
            ->where('adm_tran_course_student.term_id', $current_term_id)
            ->where('es.examination_schedule_id', $examination_schedule_id) 
            //->where('ps.is_active','y')
            //->where('ps.is_delete','n')
            ->where('c.program_id',$current_program_id)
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
                    'ps.university_program_id', 
                ])
                ->orderBy('mc.mst_courses_id')
                ->groupBy('mc.mst_courses_id')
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
            'acsg.is_cencle_result',
            'ps.university_program_id'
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
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                ->where('ps.is_active', '=', 'y');
        })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esd.mst_courses_id')
        ->join('adm_tran_examination_schedule_application as esa', function($join) use ($student_id) {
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
        ->where('acsg.student_id', $student_id)
        ->orderBy('mc.mst_courses_id', 'asc')
        ->get();

        $backlog_result = [];
        foreach($backlogcourses as $key => $backlogcourse)
        {
            $backlog_result[$backlogcourse->program_id][]=$backlogcourse;
        }

        $program = ProgramModel::find($current_program_id);
        $program_name = $program->name;

        $this->data['current_program_id'] = $current_program_id;
        $this->data['program_name'] = $program_name;
        $this->data['count'] = $courses->count();
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['backlog_result'] = $backlog_result;
        $this->data['backlog_count'] = $backlogcourses->count();
        $this->data['courses'] = $courses;
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['is_enrollment_finalise'] = $schedule->is_enrollment_finalise;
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
                            'success_details' => trans('flash.DeletedSuccessfully', ['title' => 'Enrolled Course '])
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
    
    public function submitSelectedCourses(Request $request)
    {
        $student_id = Auth::user()->id;
        $user = Auth::user();
        $examination_schedule_id = $request->input('examination_schedule_id');
        $program_id = $request->input('program_id');
        $university_program_id = $request->input('university_program_id');
        $mst_courses_ids = $request->input('mst_courses_ids', []);

        DB::beginTransaction();
        try {
            $existingApplication = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->where('program_id', $program_id)
                ->first();


            if ($existingApplication) {

                $nonBacklogCoursesCount = ExaminationScheduleApplicantCourse::leftJoin('adm_tran_course_student_grade as csg', function($join) use ($existingApplication) {
                        $join->on('csg.mst_course_id', '=', 'adm_tran_examination_schedule_applicnt_course.mst_courses_id')
                            ->where('csg.student_id', '=', $existingApplication->student_id);
                    })
                    ->where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
                    ->where(function($query) {
                        $query->where(function($q) {
                            $q->where('csg.name', '!=', 'F')
                            ->orWhereNull('csg.name');
                        })
                        ->where(function($q) {
                            $q->where('csg.is_cencle_result', '!=', 'y')
                            ->orWhereNull('csg.is_cencle_result');
                        })
                        ->where(function($q) {
                            $q->where('csg.is_active', '=', 'y')
                            ->orWhereNull('csg.is_active');
                        });
                    })
                    ->count();

                if($nonBacklogCoursesCount > 0) {

                // if(ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)->count())
                // {
                    return redirect()
                    ->route('student.exam-enrollment.payment', [
                        'examination_schedule_id' => $examination_schedule_id,
                        'program_id' => $program_id
                    ])
                    ->with('info', 'You have already applied for this program. Please proceed to payment.');
                }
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

            if (!empty($mst_courses_ids)) {
                foreach ($mst_courses_ids as $mst_courses_id) {
                    // $university_program_id = UniversityProgramCourseModel::where('mst_courses_id', $mst_courses_id)
                    //     ->value('university_program_id'); 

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

    public function dabs_submitSelectedCourses(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->input('examination_schedule_id');
        $program_id = $request->input('program_id');
        $university_program_id = $request->input('university_program_id');
        $mst_courses_ids = $request->input('mst_courses_ids', []);

        DB::beginTransaction();
        try {
            
            $application = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->where('program_id', $program_id)
                ->first();

            if (!empty($mst_courses_ids)) {
                foreach ($mst_courses_ids as $mst_courses_id) {
                  ExaminationScheduleApplicantCourse::create([
                        'examination_schedule_application_id' => $application->examination_schedule_application_id,
                        'mst_courses_id' => $mst_courses_id,
                        'university_program_id' => $university_program_id,
                        'program_id' => $program_id,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 'y',
                        'ready_for_exam_enrolement' => 'y',
                        'created_by' => $student_id,
                    ]);
                }
            }
            DB::commit();
            return redirect()
            ->route('student.exam-enrollment.dabs_review', ['examination_schedule_id' => $examination_schedule_id])
            ->with('success', 'Courses selected successfully. Please review and confirm your selection.');
        } catch (\Exception $e) {
            //dd($e);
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
            ->leftJoin('adm_tran_course_student_grade as acsg', function ($join) use ($studentId) {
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
            ->leftJoin('adm_tran_course_student_grade as acsg', function ($join) use ($studentId) {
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

    public function dabs_reviewSelectedCourses(Request $request)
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
        
        // $selectedCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
        //     ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
        //     ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id')    
        //     ->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esac.mst_courses_id')
        //     ->where(function ($query) {
        //         $query->where('acsg.is_active', '=', 'y')
        //               ->orWhereNull('acsg.is_active');
        //     })
        //     ->where(function ($query) {
        //         $query->where('acsg.name', '!=', 'F')
        //               ->orWhereNull('acsg.name');
        //     })
        //     ->where(function ($query) {
        //         $query->where('acsg.is_cencle_result', '!=', 'y')
        //               ->orWhereNull('acsg.is_cencle_result');
        //     }) 
        //     ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
        //     //->where('acsg.student_id', $student_id)
        //     ->get();

        $selectedCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
            ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id')    
            ->leftJoin('adm_tran_course_student_grade as acsg', function($join) use ($application) {
                $join->on('acsg.mst_course_id', '=', 'esac.mst_courses_id')
                    ->where('acsg.student_id', '=', $application->student_id); // Add student_id condition
            })
            ->where(function ($query) {
                $query->where(function($q) {
                    $q->where('acsg.name', '!=', 'F')
                    ->orWhereNull('acsg.name');
                })
                ->where(function($q) {
                    // Exclude if cancelled (if cancelled means backlog)
                    $q->where('acsg.is_cencle_result', '!=', 'y')
                    ->orWhereNull('acsg.is_cencle_result');
                })
                ->where(function($q) {
                    // Only active records (optional, depends on your logic)
                    $q->where('acsg.is_active', '=', 'y')
                    ->orWhereNull('acsg.is_active');
                });
            })
            ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
            ->get();

        $selectedBacklogCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
            ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id') 
            ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('adm_tran_course_student as cs','cs.course_id','=','c.id')
            ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')   
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esa.examination_schedule_id')
            ->join('adm_trn_term as t', function($join) {
                $join->on('t.term_id', '=', 'es.term_id')
                    ->on('p.semester_type_id', '=', 't.semester_type_id')
                    ->whereRaw('es.term_id != cs.term_id');
            })
            ->join('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esac.mst_courses_id')
            ->where('acsg.is_active','=','y')
            ->where(function ($query) {
                $query->where('acsg.name', '=', 'F')
                      ->orWhere('acsg.is_cencle_result', '=', 'y');
            })
            ->where('acsg.student_id', $student_id)
            ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
            ->get();

        $this->data['selectedCourses'] = $selectedCourses;
        $this->data['application'] = $application;
        $this->data['selectedBacklogCourses'] = $selectedBacklogCourses;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        
        return view(view_student . '.exam_enrollment.dabs_review', $this->data);     
    }

    public function payment(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_id = $request->examination_schedule_id;
        $program_id = $request->program_id;
        
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->where('program_id', $program_id)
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

    public function admit_card_print_bkp(Request $request, $id)
    {
        $student_schedule = ExamScheduleStudent::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_exam_schedule_student.examination_schedule_id')
            ->join('users as u', 'u.identification_number', '=', 'adm_tran_exam_schedule_student.registration_no')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'adm_tran_exam_schedule_student.registration_no')
            ->join('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
            ->join('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')

            ->leftJoin('adm_mst_courses as c1', 'c1.mst_courses_id', 'adm_tran_exam_schedule_student.sub_1')
            ->leftJoin('adm_mst_courses as c2', 'c2.mst_courses_id', 'adm_tran_exam_schedule_student.sub_2')
            ->leftJoin('adm_mst_courses as c3', 'c3.mst_courses_id', 'adm_tran_exam_schedule_student.sub_3')
            ->leftJoin('adm_mst_courses as c4', 'c4.mst_courses_id', 'adm_tran_exam_schedule_student.sub_4')
            ->leftJoin('adm_mst_courses as c5', 'c5.mst_courses_id', 'adm_tran_exam_schedule_student.sub_5')
            ->leftJoin('adm_mst_courses as c6', 'c6.mst_courses_id', 'adm_tran_exam_schedule_student.sub_6')
            ->leftJoin('adm_mst_courses as c7', 'c7.mst_courses_id', 'adm_tran_exam_schedule_student.sub_7')
            ->leftJoin('adm_mst_courses as c8', 'c8.mst_courses_id', 'adm_tran_exam_schedule_student.sub_8')
            ->leftJoin('adm_mst_courses as c9', 'c9.mst_courses_id', 'adm_tran_exam_schedule_student.sub_9')
            ->leftJoin('adm_mst_courses as c10', 'c10.mst_courses_id', 'adm_tran_exam_schedule_student.sub_10')
            ->leftJoin('adm_mst_courses as c11', 'c11.mst_courses_id', 'adm_tran_exam_schedule_student.sub_11')
            ->leftJoin('adm_mst_courses as c12', 'c12.mst_courses_id', 'adm_tran_exam_schedule_student.sub_12')
            ->leftJoin('adm_mst_courses as c13', 'c13.mst_courses_id', 'adm_tran_exam_schedule_student.sub_13')
            ->leftJoin('adm_mst_courses as c14', 'c14.mst_courses_id', 'adm_tran_exam_schedule_student.sub_14')
            ->leftJoin('adm_mst_courses as c15', 'c15.mst_courses_id', 'adm_tran_exam_schedule_student.sub_15')
            ->leftJoin('adm_mst_courses as c16', 'c16.mst_courses_id', 'adm_tran_exam_schedule_student.sub_16')
            ->leftJoin('adm_mst_courses as c17', 'c17.mst_courses_id', 'adm_tran_exam_schedule_student.sub_17')
            ->leftJoin('adm_mst_courses as c18', 'c18.mst_courses_id', 'adm_tran_exam_schedule_student.sub_18')
            ->leftJoin('adm_mst_courses as c19', 'c19.mst_courses_id', 'adm_tran_exam_schedule_student.sub_19')
            ->leftJoin('adm_mst_courses as c20', 'c20.mst_courses_id', 'adm_tran_exam_schedule_student.sub_20')
            ->where('adm_tran_exam_schedule_student.exam_schedule_student_id', $id)
            ->select(
                'adm_tran_exam_schedule_student.*',
                'es.examination_schedule_id',
                'u.user_img',
                'u.full_name',
                'u.signature_img',
                't.academic_year',
                'atsac.*',
                'u.identification_number_of',
                'ace.signature as asst_controller_signature',
                'ce.signature as controller_examination_signature',

                'c1.course_name as sub_1_name', 'c1.course_code as sub_1_code',
                'c2.course_name as sub_2_name', 'c2.course_code as sub_2_code',
                'c3.course_name as sub_3_name', 'c3.course_code as sub_3_code',
                'c4.course_name as sub_4_name', 'c4.course_code as sub_4_code',
                'c5.course_name as sub_5_name', 'c5.course_code as sub_5_code',
                'c6.course_name as sub_6_name', 'c6.course_code as sub_6_code',
                'c7.course_name as sub_7_name', 'c7.course_code as sub_7_code',
                'c8.course_name as sub_8_name', 'c8.course_code as sub_8_code',
                'c9.course_name as sub_9_name', 'c9.course_code as sub_9_code',
                'c10.course_name as sub_10_name', 'c10.course_code as sub_10_code',
                'c11.course_name as sub_11_name', 'c11.course_code as sub_11_code',
                'c12.course_name as sub_12_name', 'c12.course_code as sub_12_code',
                'c13.course_name as sub_13_name', 'c13.course_code as sub_13_code',
                'c14.course_name as sub_14_name', 'c14.course_code as sub_14_code',
                'c15.course_name as sub_15_name', 'c15.course_code as sub_15_code',
                'c16.course_name as sub_16_name', 'c16.course_code as sub_16_code',
                'c17.course_name as sub_17_name', 'c17.course_code as sub_17_code',
                'c18.course_name as sub_18_name', 'c18.course_code as sub_18_code',
                'c19.course_name as sub_19_name', 'c19.course_code as sub_19_code',
                'c20.course_name as sub_20_name', 'c20.course_code as sub_20_code'
            )
            ->first();

        // dd($student_schedule);

        $subjects = [];
        for ($i = 1; $i <= 20; $i++) {
            $name = 'sub_'.$i.'_name';
            $code = 'sub_'.$i.'_code';
            if (!empty($student_schedule->$name)) {
                $subjects[] = [
                    'name' => $student_schedule->$name,
                    'code' => $student_schedule->$code,
                ];
            }
        }

        $this->data['student_info'] = $student_schedule;
        $this->data['subjects'] = $subjects;
        // dd($this->data['subjects']);
        $this->data['client_details'] = ClientModel::getPerInfo();
        $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

        return view(view_student . '.exam_enrollment.admit_card', $this->data);
    }

    public function admit_card_print(Request $request, $id)
    {
        $examScheduleStudent = ExamScheduleStudent::find($id);
        $this->data['student_info'] = ExamScheduleStudent::getAdmitCards($examScheduleStudent->examination_schedule_id, $id);
        $this->data['client_details'] = ClientModel::getPerInfo();
        $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

        $this->data['client_code'] = 'L00015';

        return view(view_student . '.exam_enrollment.admit_card_new', $this->data);
    }
}