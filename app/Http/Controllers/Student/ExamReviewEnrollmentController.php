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
use App\ProgramModel;
use App\Models\ExamScheduleModel;
use App\UniversityProgramModel;
use App\CourseStudentModel;
use App\ExaminationScheduleReviewApplication;
use App\ExaminationScheduleReviewApplicantCourse;
use App\ExaminationScheduleApplication;
use App\ProgramStudentModel;
use App\ExaminationNameModel;
use App\Models\ExamScheduleAwardModel;
use App\Models\ExamScheduleProgramModel;
use App\Models\ExamScheduleUniversityProgramModel;
use App\Models\ExamScheduleProgramReviewModel;
use App\Models\ExamScheduleUniversityProgramReviewModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleReviewModel;
use App\AwardModel;
use App\DegreeTypeModel;
use App\ClientSettingsValueModel;

class ExamReviewEnrollmentController extends Controller
{
    public function index(Request $request)
    {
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
                $user = Auth::user();
                $academic_struct_id = $user->last_login_auth_struct; 

                $student_academic_structure_method = ClientSettingsValueModel::where('client_id', $user->client_id)->first();

                if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') {
                    $parentChildAccount = CommonModel::childAccountStructure($academic_struct_id);
                } else {
                    $parentChildAccount = CommonModel::parentChildAccountStructure($academic_struct_id);
                }
                $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
                    ->join('adm_tran_examination_schedule_details_review as esdr','esdr.mst_courses_id','=','c.mst_courses_id')
                    ->join('adm_tran_examination_schedule_review as esr','esr.examination_schedule_review_id','=','esdr.examination_schedule_review_id')
                    ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esr.examination_schedule_id')
                    ->join('adm_trn_term as t','t.term_id','=','es.term_id')
                    ->join('adm_tran_course_student_grade as acsg','acsg.term_id','=','t.term_id')
                    ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id') 
                    ->join('adm_tran_program_student as ps', function($join) {
                            $join->on('ps.user_id','=','adm_tran_course_student.user_id');
                        })
                    ->join('adm_mst_examination_name as en','en.examination_name_id','=','es.examination_name_id');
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
                    }else {
                        $courses = $courses->whereNull('es.academic_struct_id');
                    }   
                    $courses = $courses->leftJoin('adm_tran_examination_schedule_review_application as esra', function ($join) {
                        $join->on('esra.examination_schedule_review_id', '=', 'esr.examination_schedule_review_id')
                            ->where('esra.student_id', '=', Auth::user()->id);
                    })
                    ->where('acsg.process_status','=','f')
                    ->where('adm_tran_course_student.user_id','=', Auth::user()->id)
                    ->groupBy('esr.examination_schedule_review_id', 'en.name', 't.term_name', 'esr.start_date', 'esr.end_date', 'esra.application_status')
                    ->orderBy('esr.examination_schedule_review_id','DESC')
                    ->select([
                        'esr.examination_schedule_review_id', 
                        'en.name as exam_type',
                        't.term_name as term',
                        'esr.start_date as start_date',
                        'esr.end_date as end_date',
                        'esra.application_status as status',
                        'es.schedule_title',
                        // 'es.is_enrollment_finalise as final' 
                        'esr.application_end_date as application_end_date',
                        'ps.university_program_id'
                    ]);

                if(permissionCheck(['student_view_schedule_info','All Permission'])) {
                    $student_view_schedule_info = true;
                } else{
                    $student_view_schedule_info = false;
                }

                $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;

                $this->data['current_program_id'] = $current_program_id;
            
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
                    //   ->addColumn('status', function ($row) {
                    //       $badgeClass = match (strtolower($row['status'])) {
                    //           'p' => 'warning',
                    //           'sa' => 'info',
                    //           'wp'=> 'primary',
                    //           'c' => 'success',
                    //           'r' => 'danger',
                    //           default => 'warning',
                    //       };

                    //       $statusName = match (strtolower($row['status'])) {
                    //         'p' => 'Pending',
                    //         'sa' => 'Sent for Approval',
                    //         'wp'=> 'In Progress',
                    //         'c' => 'Payment Success',
                    //         'r' => 'Rejected',
                    //         default => 'Pending',
                    //     };
                    
                    //       return '<span class="badge bg-label-' . $badgeClass . '">' . $statusName . '</span>';
                    //   })                   
                    ->addColumn('actions', function ($row) use($student_view_schedule_info, $current_program_id) {
                        $btn = '<div class="btn-group" role="group">';
                    
                        if (strtolower($row['status']) == 'p') {
                            
                            if (strtolower (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.review-exam-enrollment.create', parameters: ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-warning">
                                            Incomplete Form
                                            </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        elseif (strtolower($row['status']) == 'sa') {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.review', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';   
                            if($student_view_schedule_info) {  
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>'; 
                            }      
                        }                      
                        elseif (strtolower($row['status']) == 'wp') {
                            if (strtolower (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())){
                                $btn .= '<a href="' . route('student.review-exam-enrollment.pay_now', ['examination_schedule_review_id' => $row['examination_schedule_review_id'], 'program_id' => $current_program_id]). '" class="btn btn-sm btn-success">
                                            Pay Now
                                        </a>';
                            }
                    
                            $btn .= '<a href="' . route('student.review-exam-enrollment.review', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                        }
                    
                        elseif (strtolower($row['status']) == 'c') {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.review', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Schedule Info">
                                    <i class="ti ti-info-circle"></i>
                                </a>';
                            }
                    
                            // $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="Download">
                            //             <i class="ti ti-download"></i>
                            //          </a>';
                        }
                        elseif (strtolower($row['status']) == 'r') {
                            
                            if (strtolower (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.review-exam-enrollment.create', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-danger">
                                            Re-fill Form
                                        </a>';
                            }
                            
                            $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.review-exam-enrollment.rejection_reason', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
                                        <i class="ti ti-eye"></i>
                                    </a>';
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Schedule Info">
                                        <i class="ti ti-info-circle"></i>
                                    </a>';
                            }
                        } 
                        else{                        
                            if (strtolower (Carbon::parse($row['application_end_date'])->isToday() || Carbon::parse($row['application_end_date'])->isFuture())) {
                                $btn .= '<a href="' . route('student.review-exam-enrollment.create', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]) . '" class="btn btn-sm btn-primary">
                                            Enrollment Form
                                        </a>';
                            }
                            if($student_view_schedule_info) {
                            $btn .= '<a href="' . route('student.review-exam-enrollment.schedule_info', ['examination_schedule_review_id' => $row['examination_schedule_review_id']]). '" class="text-warning" title="Info">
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
    
            $this->data['title'] = 'Review Exam Enrollment';
            $this->data['terms'] = Terms::getClientTerms();
            $program_id = ProgramModel::getClientProgram();
            $this->data['program_id'] = $program_id;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    
            return view(view_student . '.review_exam_enrollment.index', $this->data);     
        } catch (Exception $e) {
            return null;
        }    
    }
    
    public function create(Request $request)
    {
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $user = Auth::user();
        $student_id = Auth::user()->id;
        $program_id = $request->program_id;
        $university_program_id = $request->university_program_id;
        
        try {
            $existingReviewApplication = ExaminationScheduleReviewApplication::where('examination_schedule_review_id', $examination_schedule_review_id)
                ->where('student_id', $user->id)
                ->first();

            if ($existingReviewApplication) {
                $submittedCourses = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_application_id', $existingReviewApplication->examination_schedule_review_application_id)
                    ->count();

                if ($submittedCourses > 0) {
                    return redirect()->route('student.review-exam-enrollment.review', ['examination_schedule_review_id' => $examination_schedule_review_id]);
                } else {
                    return redirect()->route('student.review-exam-enrollment.new_enrollment', ['examination_schedule_review_id' => $examination_schedule_review_id]);
                }
            }

            $reviewApplicationId = 0;
            if (!$existingReviewApplication) {
                $reviewApplicationId = ExaminationScheduleReviewApplication::insertGetId([
                'examination_schedule_review_id' => $examination_schedule_review_id,
                //'university_program_id' => $university_program_id,
                //'program_id' => $program_id,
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

        $reviewApplicationId = $reviewApplicationId <= 0 ? $existingReviewApplication->examination_schedule_review_application_id : $reviewApplicationId;

            return redirect()->route('student.review-exam-enrollment.new_enrollment', ['examination_schedule_review_id' => $examination_schedule_review_id]);
        } catch (Exception $e) {
            return redirect()->route('student.review-exam-enrollment.index')
                ->with('error', 'Failed to submit enrollment application. Please try again later.');
        }
    }

    public function student_details(Request $request)
    {
        $returnHTML = view(view_student.'.review_exam_enrollment.side_modal')->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
    }

    public function new_enrollment(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $schedule = ExamScheduleReviewModel::find($examination_schedule_review_id);
        $examination_schedule_id = $schedule->examination_schedule_id;
        $application = ExaminationScheduleApplication::where('examination_schedule_id', $examination_schedule_id)
                                                    ->where('student_id', Auth::user()->id)
                                                    ->first();
        $review_application = ExaminationScheduleReviewApplication::where('examination_schedule_review_id', $examination_schedule_review_id)
                                                                    ->where('student_id', Auth::user()->id)
                                                                    ->first();
        $student_id = Auth::user()->id;
        $current_program = ProgramStudentModel::where('user_id', Auth::user()->id)
                                            ->where('is_active', '=', 'y')
                                            ->first();
        // $current_program_id = $current_program ? $current_program->program_id : null;
        $current_program_id = $application ? $application->program_id : null;
        if (!$current_program_id) {
            return redirect()->back()->with('error', 'No active program found for the student.');
        }
        $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        ->join('adm_tran_examination_schedule_details_review as esdr', function($join) use ($examination_schedule_review_id) {
            $join->on('esdr.mst_courses_id', '=', 'c.mst_courses_id')
                ->where('esdr.examination_schedule_review_id', '=', $examination_schedule_review_id);
        })
        ->join('adm_tran_examination_schedule_review as esr', 'esr.examination_schedule_review_id', '=', 'esdr.examination_schedule_review_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id','=','adm_tran_course_student.user_id')
                    ->where('ps.is_active', '=', 'y')
                    ->where('ps.is_delete', '=', 'n');
            })
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esdr.mst_courses_id')
        ->leftJoin('adm_tran_examination_schedule_review_application as esra', function ($join) use ($student_id) {
            $join->on('esr.examination_schedule_review_id', '=', 'esra.examination_schedule_review_id')
                ->where('esra.student_id', '=', $student_id);
        })
        ->leftJoin('adm_tran_examination_schedule_review_applicnt_course as esrac', function ($join) {
            $join->on('esrac.examination_schedule_review_application_id', '=', 'esra.examination_schedule_review_application_id')
                ->on('esrac.mst_courses_id', '=', 'mc.mst_courses_id');
        })
        ->where('mc.is_non_reviewable', 'n')
        ->where('adm_tran_course_student.user_id', $student_id)
        ->where('esr.examination_schedule_review_id', $examination_schedule_review_id)
        ->where('acsg.student_id', $student_id)    
        ->where('c.program_id',$current_program_id)  
        ->whereNull('esrac.examination_schedule_review_applicnt_course_id')
        ->select([
            'mc.mst_courses_id as mst_courses_id',
            'mc.course_name as course_name',
            'mc.course_code',
            'mc.course_credits',
            'en.name as exam_type',
            't.term_name as term',
            'esr.start_date as start_date',
            'esr.end_date as end_date',
            'esra.application_status as status',
            'esra.is_approved as is_approved',
            'esrac.examination_schedule_review_applicnt_course_id as selected',
            'ps.university_program_id',
        ])
        ->groupBy([
            'mst_courses_id',
        ])
        ->orderBy('mst_courses_id')
        ->get();

        $backlogcourses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
            $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
                ->where('acsg.is_active', '=', 'y')
                ->where(function($query) {
                    $query->where('acsg.name', '=', 'F')
                        ->orWhere('acsg.is_cencle_result', '=', 'y');
                })
                ->where('acsg.student_id', '=', $student_id);
        })
        ->join('adm_tran_examination_schedule_review as esr', function($join) use ($examination_schedule_review_id) {
            $join->where('esr.examination_schedule_review_id', '=', $examination_schedule_review_id);
        })
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                ->where('ps.is_active', '=', 'y');
        })
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        //->join('adm_tran_examination_schedule_details_review as esdr', 'esdr.mst_courses_id', '=', 'c.mst_courses_id')
        // ->join('adm_tran_examination_schedule_review as esr', 'esr.examination_schedule_review_id', '=', 'esdr.examination_schedule_review_id')
        // ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
        //->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        // ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        // ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        // ->leftJoin('adm_tran_course_student_grade as acsg', 'acsg.mst_course_id', '=', 'esdr.mst_courses_id')
        ->leftJoin('adm_tran_examination_schedule_review_application as esra', function ($join) use ($student_id) {
            $join->on('esr.examination_schedule_review_id', '=', 'esra.examination_schedule_review_id')
                ->where('esra.student_id', '=', $student_id);
        })
        ->leftJoin('adm_tran_examination_schedule_review_applicnt_course as esrac', function ($join) {
            $join->on('esrac.examination_schedule_review_application_id', '=', 'esra.examination_schedule_review_application_id')
                ->on('esrac.mst_courses_id', '=', 'mc.mst_courses_id');
        })
        ->where('mc.is_non_reviewable', 'n')
        ->where('adm_tran_course_student.user_id', $student_id)
        ->whereColumn('adm_tran_course_student.term_id', '!=', 'es.term_id')
        //->where('esr.examination_schedule_review_id', $examination_schedule_review_id)
        // ->where('acsg.is_active','=','y')
        // ->where(function ($query) {
        //     $query->where('acsg.name', '=', 'F')
        //           ->orWhere('acsg.is_cencle_result', '=', 'y');
        // })
        // ->where('acsg.student_id', $student_id)
        ->whereNull('esrac.examination_schedule_review_applicnt_course_id')
        ->select([
            'mc.mst_courses_id as mst_courses_id',
            'mc.course_name as course_name',
            'mc.course_code',
            'mc.course_credits',
            'en.name as exam_type',
            't.term_name as term',
            'esr.start_date as start_date',
            'esr.end_date as end_date',
            'esra.application_status as status',
            'esra.is_approved as is_approved',
            'esrac.examination_schedule_review_applicnt_course_id as selected',
            'ps.university_program_id',
        ])
        ->groupBy([
            'mst_courses_id',
        ])
        ->orderBy('mst_courses_id')
        ->get();

        $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;

        $this->data['current_program_id'] = $current_program_id;
        
        $this->data['count'] = $courses->count();
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['backlog_count'] = $backlogcourses->count();
        $this->data['courses'] = $courses;
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;
        return view(view_student . '.review_exam_enrollment.new_enrollment', $this->data);     
    }

    public function delete(Request $request, $review_application_id)
    {
        if($request->isMethod('post'))
        {
            DB::beginTransaction();
            try {
                $examination_schedule_review_applicnt_course_id = $request->input('examination_schedule_review_applicnt_course_id');
                
                if (!$examination_schedule_review_applicnt_course_id) {
                    throw new \Exception('Missing examination_schedule_review_applicnt_course_id parameter');
                }
                
                $record = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_applicnt_course_id', $examination_schedule_review_applicnt_course_id)
                    ->first();
                    
                if (!$record) {
                    throw new \Exception('Course record not found with ID: ' . $examination_schedule_review_applicnt_course_id);
                }
                
                $is_delete = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_applicnt_course_id', $examination_schedule_review_applicnt_course_id)
                    ->delete();
                    
                if($is_delete)
                {
                    ActivityLog::create_activity_log('delete', 'ExamCourse', $examination_schedule_review_applicnt_course_id);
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
                
                if($request->ajax())
                {
                    return response()->json([
                        //'error' => $errorMessage,
                        'debug_info' => config('app.debug') ? [
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'trace' => $e->getTraceAsString()
                        ] : null
                    ]);
                }
                else
                {
                    Session::flash('error', $e);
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
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $student_id = Auth::user()->id;
        $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
        ->where('examination_schedule_review_id', $examination_schedule_review_id)
        ->first();
        $review_application_id = $application->examination_schedule_review_application_id;
        $rejection_reason = $application->rejection_reason;
        $this->data['rejection_reason'] = $rejection_reason; 
        $this->data['review_application_id'] = $review_application_id;
        
        $formHtml = view(view_student.'.review_exam_enrollment.rejection_reason', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('student.review-exam-enrollment.rejection_reason', $examination_schedule_review_id)]);
        
    }

    public function schedule_info(Request $request, $examination_schedule_review_id)
    {
    
        $schedule = ExamScheduleReviewModel::where('examination_schedule_review_id', $examination_schedule_review_id)
                                   ->where('client_id', Auth::user()->client_id)
                                   ->first();
        
        if (!$schedule) {
            Session::flash('error', 'Review Schedule not found');
            return redirect()->route('exam_schedule.index');
        }

        $selected_programs = ExamScheduleProgramReviewModel::where('examination_schedule_review_id', $examination_schedule_review_id)
                                                    ->pluck('program_id')
                                                    ->toArray();

        $selected_university_programs = ExamScheduleUniversityProgramReviewModel::where('examination_schedule_review_id', $examination_schedule_review_id)
                                                                         ->pluck('university_program_id')
                                                                         ->toArray();

        $this->data['title'] = 'Review Schedule';
        $this->data['row'] = $schedule; 
        //$this->data['selected_awards'] = $selected_awards;
        $this->data['selected_programs'] = $selected_programs;
        $this->data['selected_university_programs'] = $selected_university_programs;
        
        $this->data['terms'] = Terms::getClientTerms();
        $this->data['schedules'] = ExamScheduleReviewModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['schedule_names'] = ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        //$this->data['award_list'] = AwardModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['programs'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $this->data['university_program_list'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        
        return view(view_student.'.review_exam_enrollment.schedule_info',$this->data);
    }
  
    public function submitSelectedCourses(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_review_id = $request->input('examination_schedule_review_id');
        $program_id = $request->input('program_id');
        $university_program_id = $request->input('university_program_id');
        $mst_courses_ids = $request->input('mst_courses_ids', []);


        DB::beginTransaction();
        try {
          $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            //->where('program_id', $program_id)
            ->first();


            if (!empty($mst_courses_ids)) {
                foreach ($mst_courses_ids as $mst_courses_id) {
                  ExaminationScheduleReviewApplicantCourse::create([
                        'examination_schedule_review_application_id' => $application->examination_schedule_review_application_id,
                        'mst_courses_id' => (int) $mst_courses_id,
                        'university_program_id' => (int) $university_program_id,
                        'program_id' => (int) $program_id,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 'y',
                        'ready_for_exam_enrolement' => 'y',
                        'created_by' => $student_id,
                    ]);
                }
            }

            DB::commit();
            return redirect()
            ->route('student.review-exam-enrollment.review', ['examination_schedule_review_id' => $examination_schedule_review_id])
            ->with('success', 'Courses selected successfully. Please review and confirm your selection.');
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function reviewSelectedCourses(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        
        $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        $examinationSchedule = ExamScheduleReviewModel::where('examination_schedule_review_id', $examination_schedule_review_id)
        ->where('client_id', Auth::user()->client_id)
        ->first();

        if (!$examinationSchedule) {
            return redirect()->back()->with('error', 'Review Examination schedule not found.');
        }

        $studentId = Auth::user()->id;
        $selectedCourses = ExaminationScheduleReviewApplicantCourse::from('adm_tran_examination_schedule_review_applicnt_course as esrac')
            ->join('adm_tran_examination_schedule_review_application as esra', 'esrac.examination_schedule_review_application_id', '=', 'esra.examination_schedule_review_application_id')
            ->join('adm_mst_courses as mc', 'esrac.mst_courses_id', '=', 'mc.mst_courses_id')    
            ->leftJoin('adm_tran_course_student_grade as acsg', function ($join) use ($studentId) {
                $join->on('acsg.mst_course_id', '=', 'esrac.mst_courses_id')
                     ->where('acsg.student_id', '=', $studentId);
            })
            ->where('mc.is_non_reviewable', 'n')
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
            ->where('esrac.examination_schedule_review_application_id', $application->examination_schedule_review_application_id)
            ->get();

        $selectedBacklogCourses = ExaminationScheduleReviewApplicantCourse::from('adm_tran_examination_schedule_review_applicnt_course as esrac')
            ->join('adm_tran_examination_schedule_review_application as esra', 'esrac.examination_schedule_review_application_id', '=', 'esra.examination_schedule_review_application_id')
            ->join('adm_mst_courses as mc', 'esrac.mst_courses_id', '=', 'mc.mst_courses_id')    
            ->leftJoin('adm_tran_course_student_grade as acsg', function ($join) use ($studentId) {
                $join->on('acsg.mst_course_id', '=', 'esrac.mst_courses_id')
                     ->where('acsg.student_id', '=', $studentId);
            })
            ->where('mc.is_non_reviewable', 'n')
            ->where('acsg.is_active','=','y')
            ->where(function ($query) {
                $query->where('acsg.name', '=', 'F')
                      ->orWhere('acsg.is_cencle_result', '=', 'y');
            })
            ->where('esrac.examination_schedule_review_application_id', $application->examination_schedule_review_application_id)
            ->get();

        $this->data['selectedCourses'] = $selectedCourses;
        $this->data['selectedBacklogCourses'] = $selectedBacklogCourses;
        $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;
        // $this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        
        return view(view_student . '.review_exam_enrollment.review', $this->data);     
    }

    public function payment(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $program_id = $request->program_id;
        
        $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Review Application not found.');
        }
        
        $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;
        $this->data['program_id'] = $program_id;

        return view(view_student . '.review_exam_enrollment.pay_now', $this->data);     
    }
    public function pay_now(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        //$program_id = $request->program_id;
        
        DB::beginTransaction();
        try {
        $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            //->where('program_id', $program_id)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Review Application not found.');
        }
        
        $application->application_status = 'c';
        $application->is_approved = 'y';
        $application->ready_for_exam_enrolement = 'y';
        $application->save();

        DB::commit();
        
        return redirect()
            ->route('student.review-exam-enrollment.index')
            ->with('success', 'Paid successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }  
    }

    public function finalSubmitApplication(Request $request)
    {
        $student_id = Auth::user()->id;
        $examination_schedule_review_id = $request->input('examination_schedule_review_id');
        
        DB::beginTransaction();
        try {
            $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
                ->where('examination_schedule_review_id', $examination_schedule_review_id)
                ->first();
            
            if (!$application) {
                return back()->with('error', 'Review Application not found.');
            }
            
            $courseCount = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_application_id', $application->examination_schedule_review_application_id)
                ->count();
            
            if ($courseCount == 0) {
                return back()->with('error', 'No courses selected for this review application.');
            }
            
            $application->application_status = 'sa';
            $application->save();
            
            DB::commit();
            
            return redirect()
                ->route('student.review-exam-enrollment.index')
                ->with('success', 'Review Application submitted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}