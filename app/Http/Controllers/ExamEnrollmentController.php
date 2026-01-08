<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Validator;
use Auth;
use DB;
use Session;
use App\User;
use DataTables;
use App\CommonModel;
use App\Terms;
use App\ClientSettingsValueModel;
use App\ExaminationScheduleApplicantCourse;
use App\CourseStudentModel;
use App\ProgramStudentModel;
use App\ExaminationScheduleApplication;
use App\ApplicationSendAlert;
use App\Models\ExamScheduleModel;
use App\Models\ExaminationScheduleApplicntCourse;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

class ExamEnrollmentController extends Controller
{
    public function index(Request $request)
    {
        if(!permissionCheck(['exam_enrollment','All Permission']))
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
        $this->data['examination_schedule_id'] = $request->input('examination_schedule_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        
                       
        $term_id = $request->input('term_id');
        $examination_schedule_id = $request->input('examination_schedule_id');
        $university_program_id = $request->input('university_program_id');
        
        if($request->ajax()) {                
            $data = ExaminationScheduleApplicantCourse::join('adm_tran_examination_schedule_application as esa','esa.examination_schedule_application_id','=','adm_tran_examination_schedule_applicnt_course.examination_schedule_application_id')
                ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_id','=','esa.examination_schedule_id')
                ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esd.examination_schedule_id')
                ->leftJoin('adm_tran_course_student_grade as csg', function($join) {
                    $join->on('csg.mst_course_id', '=', 'adm_tran_examination_schedule_applicnt_course.mst_courses_id')
                        ->on('csg.student_id', '=', 'esa.student_id')
                        ->where(function($q) {
                            // Identify backlog courses (grade 'F' or cancelled)
                            $q->where('csg.name', '=', 'F')
                            ->orWhere('csg.is_cencle_result', '=', 'y');
                        });
                })
                ->leftJoin('adm_tran_send_application_alert as sa','sa.examination_schedule_application_id','=','esa.examination_schedule_application_id')
                ->leftJoin('users as u','u.id','=','esa.student_id')
                //->groupBy('adm_tran_examination_schedule_applicnt_course.mst_courses_id')
                ->groupBy('esa.examination_schedule_application_id')
                ->where('es.term_id','=', $term_id)
                ->where('esa.examination_schedule_id','=', $examination_schedule_id)
                ->where('adm_tran_examination_schedule_applicnt_course.university_program_id','=', $university_program_id)
                ->whereNull('csg.mst_course_id')
                // ->where('adm_tran_examination_schedule_applicnt_course.program_id','=', $program_id)
                ->select(
                    'esa.examination_schedule_application_id as id',
                    'u.id as student_primary_id',
                    'u.full_name as name',
                    'u.identification_number as student_id',
                    'u.email as email',
                    'u.user_img as user_img',
                    'u.mobile as phone',
                    'esa.application_status as status',
                    'sa.send_application_alert_id as alert_id',
                    'es.is_enrollment_finalise as final'
                );
                $firstRow = (clone $data)->first();
                $is_enrollment_finalise = strtolower($firstRow->final ?? 'y');
                $exam_enrolment_student_method = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
                    ->value('exam_enrolment_student_method');
                     
            return DataTables::of($data)
                ->filter(function ($query) use ($request) {
                    if ($request->has('search') && $request->input('search.value') != '') {
                        $searchValue = $request->input('search.value');
            
                        $query->where(function ($q) use ($searchValue) {
                            $q->where('u.full_name', 'like', "%{$searchValue}%")
                            ->orWhere('u.identification_number', 'like', "%{$searchValue}%")
                            ->orWhere('u.email', 'like', "%{$searchValue}%")
                            ->orWhere('u.mobile', 'like', "%{$searchValue}%");
                        });
                    }
                })
                ->addIndexColumn()
                // ->addColumn('checkbox', function ($row) {
                //     if (strtolower($row['status']) == 'sa' || $row['status'] == 'p') {
                //         return $row['id']; 
                //     }
                //     return null;
                // })
                ->addColumn('name', function ($row) use ($request) {
                    $shortName = strtoupper(substr($row['name'], 0, 1));
                
                    // if (!empty($row['user_img']) && ImageHelper::file_exists_check('profile_img/' . $row['user_img'])) {
                    //     $imagePath = ImageHelper::file_get_path('profile_img/' . $row['user_img']);
                    //     $avatarHtml = '<img src="' . $imagePath . '" alt="' . $row['name'] . '" 
                    //                     class="rounded-circle pull-up" 
                    //                     style="width:30px; height:30px; object-fit:cover;">';
                    // } else {
                    $avatarHtml = default_user_profile_image($shortName, "rounded-circle pull-up");
                    //}
                
                    $examination_schedule_id = $request->input('examination_schedule_id');
                
                    $url = route('exam-enrollment.student_details', [
                        'student_id' => $row['student_primary_id'],
                        'examination_schedule_id' => $examination_schedule_id
                    ]);
                
                    $isDisabled = strtolower($row['status']) === 'p';
                
                    $nameHtml = $isDisabled
                        ? '<span class="text-muted fw-medium">' . $row['name'] . '</span>'
                        : '<a href="' . $url . '" class="text-primary fw-medium">' . $row['name'] . '</a>';
                
                    return '<div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                                    ' . $avatarHtml . '
                                </div>
                                <div>' . $nameHtml . '</div>
                            </div>';
                })
                
                
                ->addColumn('student_id', fn($row) => $row['student_id'])
                ->addColumn('email', fn($row) => $row['email'])
                ->addColumn('phone', fn($row) => $row['phone'])
                ->addColumn('status', function ($row) {
                    if (!empty($row['alert_id']) && strtolower($row['status']) === 'p') {
                        return '<span class="badge bg-label-secondary">Alert Sent</span>';
                    }
                
                    $badgeClass = match (strtolower($row['status'])) {
                        'p' => 'secondary',
                        'sa' => 'warning',
                        'wp'=> 'info',
                        'c' => 'success',
                        'r' => 'danger',
                        default => 'secondary',
                    };
                
                    $statusName = match (strtolower($row['status'])) {
                        'p' => 'Incomplete',
                        'sa' => 'Approval Pending',
                        'wp'=> 'Approved',
                        'c' => 'Payment Success',
                        'r' => 'Rejected',
                        default => 'Incomplete',
                    };
                
                    return '<span class="badge bg-label-' . $badgeClass . '">' . $statusName . '</span>';
                })
                
                                    
                ->addColumn('actions', function ($row) use ($examination_schedule_id, $exam_enrolment_student_method) {
                    $btn = '<div class="btn-group" role="group">';
                
                    if (!empty($row['alert_id']) && strtolower($row['status']) === 'p') {
                        $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-primary disabled">
                            Alert Sent
                        </a>';
                    } else {
                        switch (strtolower($row['status'])) {
                            case 'sa':
                                if ($exam_enrolment_student_method == 'dabs') {
                                    if (strtolower($row['final']) == 'n') {
                                        $btn .= '<a href="javascript:void(0);" 
                                            class="btn btn-sm btn-primary individual-approve-btn" 
                                            data-id="' . $row['id'] . '">
                                            Approve
                                        </a>';
                                    }
                                } else {
                                    if (strtolower($row['final']) == 'n') {
                                        $btn .= '<a href="' 
                                            . route('exam-enrollment.pay_now', [
                                                'student_id' => $row['student_primary_id'],
                                                'examination_schedule_id' => $examination_schedule_id
                                            ]) 
                                            . '" class="btn btn-sm btn-success">Pay and Complete Process</a>';
                                    }
                                }
                                break;
                                
                            case 'wp':
                                if ($exam_enrolment_student_method == 'dabs') {
                                    if (strtolower($row['final']) == 'n') {
                                        $btn .= '<a href="' 
                                            . route('exam-enrollment.pay_now', [
                                                'student_id' => $row['student_primary_id'],
                                                'examination_schedule_id' => $examination_schedule_id
                                            ]) 
                                            . '" class="btn btn-sm btn-success">Pay and Complete Process</a>';
                                    }
                                } 
                                break;
                                
                            case 'c':
                                $btn .= '<a href="' . route('exam-enrollment.student_details', [
                                    'student_id' => $row['student_primary_id'],
                                    'examination_schedule_id' => $examination_schedule_id
                                ]) . '" class="btn btn-sm btn-icon" title="View"><i class="ti ti-eye"></i></a>';
                                break;
                            case 'r':
                                $btn .= '<a href="' . route('exam-enrollment.student_details', [
                                    'student_id' => $row['student_primary_id'],
                                    'examination_schedule_id' => $examination_schedule_id
                                ]) . '" class="btn btn-sm btn-icon" title="View"><i class="ti ti-eye"></i></a>';
                                break;
                                
                            case 'p':
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-secondary disabled" title="Not Applicable" aria-disabled="true">
                                    N/A
                                </a>';
                                break;
                                
                            default:
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-outline-secondary disabled">
                                    No Action
                                </a>';
                                break;
                        }
                    }
                
                    $btn .= '</div>';
                    return $btn;
                })                        
                
                ->with(['is_enrollment_finalise' => $is_enrollment_finalise]) 
                ->rawColumns(['name', 'status', 'actions'])
                ->make(true);
        }
            

        $this->data['title'] = 'Exam Enrollment';
        $this->data['terms'] = Terms::getClientTerms();

        return view(theme_admin . '.exam_enrollment.index', $this->data);     
    }

    public function student_details(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        $examination_schedule_id = $request->examination_schedule_id;
        $student_id = $request->student_id;
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->first();
        $examinationSchedule = ExamScheduleModel::where('examination_schedule_id', $examination_schedule_id)
            ->where('client_id', Auth::user()->client_id)
            ->first();
        $application_id = $application->examination_schedule_application_id;
        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
              $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
              })
            ->where('users.id',$student_id)
            ->where('ps.is_active','y'); 

            $user = $user->select('users.*','up.name as program_name','up.code as code','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                    ->first();
        $current_program = ProgramStudentModel::where('user_id', $student_id)
                                        ->where('is_active', '=', 'y')
                                        ->first();

        $current_program_id = $current_program ? $current_program->program_id : null;
        $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id','=','adm_tran_course_student.user_id');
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
            ->where('ps.is_active','y')
            ->where('ps.is_delete','n')
            ->where('c.program_id',$current_program_id)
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
            // ->where('acsg.student_id', $student_id)
            ->select([
                'mc.mst_courses_id as mst_courses_id',
                'mc.course_name as course_name',
                'mc.course_code',
                'mc.course_credits',
                'en.name as exam_type',
                't.term_name as term',
                'es.start_date as start_date',
                'es.end_date as end_date',
                'esac.examination_schedule_applicnt_course_id as selected',
                'esa.application_status as application_status',
            ])
            ->groupBy([
                'mst_courses_id',
            ])
            ->orderBy('mst_courses_id')
            ->get();

            $courses = $courses->sortByDesc(function ($course) {
                return $course->selected ? 1 : 0;
            })->values(); 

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
            ->where('acsg.is_active','=','y')
            ->where(function ($query) {
                $query->where('acsg.name', '=', 'F')
                    ->orWhere('acsg.is_cencle_result', '=', 'y');
            })
            ->where('acsg.student_id', $student_id)
            ->select([
                'mc.mst_courses_id as mst_courses_id',
                'mc.course_name as course_name',
                'mc.course_code',
                'mc.course_credits',
                'en.name as exam_type',
                't.term_name as term',
                'es.start_date as start_date',
                'es.end_date as end_date',
                'esac.examination_schedule_applicnt_course_id as selected',
                'esa.application_status as application_status',
            ])
            ->groupBy([
                'mst_courses_id',
            ])
            ->orderBy('mst_courses_id')
            ->get();

            $backlogcourses = $backlogcourses->sortByDesc(function ($backlogcourse) {
                return $backlogcourse->selected ? 1 : 0;
            })->values();
            
            $status = $courses->first()?->application_status ?? null;
            $this->data['application_status'] = $status;

        $this->data['count'] = $courses->count();
        $this->data['courses'] = $courses;
        $this->data['backlogcourses_count'] = $backlogcourses->count();
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['user'] = $user;
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['application_id'] = $application_id;
        $this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        $this->data['profile_leftbar'] = view(theme_admin.'.exam_enrollment.user_profile_leftbar', $this->data)->render();
        $exam_enrolment_student_method = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
            ->value('exam_enrolment_student_method');
        $this->data['exam_enrolment_student_method'] = $exam_enrolment_student_method;
        return view(theme_admin . '.exam_enrollment.student_details', $this->data);     
    }

    public function submitSelectedCourses(Request $request)
    {
        $student_id = $request->input('student_id');
        $examination_schedule_id = $request->input('examination_schedule_id');
        $mst_courses_ids = $request->input('mst_courses_ids', []);

        $university_program_id = ProgramStudentModel::where('adm_tran_program_student.user_id', '=' , $student_id)
                                ->where('client_id', Auth::user()->client_id)
                                ->first()->university_program_id;

        $program_id = ProgramStudentModel::where('adm_tran_program_student.user_id', '=' , $student_id)
                                        ->where('university_program_id', $university_program_id)
                                        ->where('client_id', Auth::user()->client_id)
                                        ->first()->program_id;

        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->where('program_id', $program_id)
                ->first();

            $existingCoursesCount = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $application->examination_schedule_application_id)
                ->count();

                if (empty($mst_courses_ids) && $existingCoursesCount == 0) {
                    return back()->with('error', 'Please select at least one course before approving.');
                }

            if (!empty($mst_courses_ids)) {
                foreach ($mst_courses_ids as $mst_courses_id) {
                    ExaminationScheduleApplicantCourse::create([
                        'examination_schedule_application_id' => $application->examination_schedule_application_id,
                        'mst_courses_id' => (int) $mst_courses_id,
                        'university_program_id' => (int) $university_program_id,
                        'program_id' => (int) $program_id,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 'y',
                        'ready_for_exam_enrolement' => 'y',
                        'created_by' => Auth::user()->id,
                    ]);
                }
            }

            $application->is_approved = 'y';
            $application->application_status = 'wp';
            $application->save();

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Application approved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function afterApprovalInfo($student_id, $examination_schedule_id)
    {
        try {
            $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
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
                ->whereNotNull('esac.examination_schedule_applicnt_course_id') //Only Selected Courses
                ->select([
                    'mc.mst_courses_id as mst_courses_id',
                    'mc.course_name as course_name',
                    'mc.course_code',
                    'mc.course_credits',
                    'en.name as exam_type',
                    't.term_name as term',
                    'es.start_date as start_date',
                    'es.end_date as end_date',
                    'esac.examination_schedule_applicnt_course_id as selected',
                ])
                ->get();
            
            $this->data['count'] = $courses->count();
            $this->data['courses'] = $courses;
            $this->data['student_id'] = $student_id;
            $this->data['examination_schedule_id'] = $examination_schedule_id;

            $returnHTML = view(theme_admin . '.exam_enrollment.after_approval_modal', $this->data)->render();

            return response()->json(['success' => true, 'html' => $returnHTML]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'Some error occurred!']);
        }
    }



    public function bulkApprove(Request $request)
    {
        $applicationIds = $request->input('application_ids', []);
        
        if (empty($applicationIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No applications selected for approval.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $updated = ExaminationScheduleApplication::whereIn('examination_schedule_application_id', $applicationIds)
                ->where('application_status', 'sa') 
                ->update([
                    'is_approved' => 'y',
                    'application_status' => 'wp',
                    'ready_for_exam_enrolement' => 'y',
                    'updated_at' => now()
                ]);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $updated . ' application(s) approved successfully.',
                'updated_count' => $updated
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approve(Request $request)
    {
        $application_id = $request->input('application_id');

        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('examination_schedule_application_id', $application_id)->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }

            if ($application->application_status !== 'sa') {
                return response()->json([
                    'success' => false,
                    'message' => 'Application cannot be approved. Current status: ' . $application->application_status
                ], 400);
            }

            $application->is_approved = 'y';
            $application->application_status = 'wp';
            $application->ready_for_exam_enrolement = 'y';
            $application->save();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Application approved successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reject(Request $request)
    {
        if($request->isMethod('post')){
            
            $validator = Validator::make($request->all(), [
                'application_id' => 'required',
                'rejection_reason' => 'required'
            ]);

            if ($validator->fails()) {
                if($request->ajax()) {
                    return response()->json([
                        'error' => $validator->errors()->all()
                    ]);
                } else {
                    Session::flash('error', trans($validator->errors()->all()[0]));
                    return redirect()->back();
                }
            }

            $application_id = $request->input('application_id');
            $rejection_reason = $request->input('rejection_reason');
            
            DB::beginTransaction();
            try {
                $application = ExaminationScheduleApplication::where('examination_schedule_application_id', $application_id)->first();
                
                if (!$application) {
                    if($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Application not found.'
                        ], 404);
                    } else {
                        Session::flash('error', 'Application not found.');
                        return redirect()->back();
                    }
                }

                $saveData = [
                    'application_status' => 'r',
                    'is_approved' => 'n',
                    'rejection_reason' => $rejection_reason,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => now()
                ];
                
                $updateResult = ExaminationScheduleApplication::where('examination_schedule_application_id', $application_id)
                                                            ->update($saveData);

                $deleteCoursesResult = ExaminationScheduleApplicantCourse::where('examination_schedule_application_id', $application_id)->delete();

                if($updateResult) {
                    DB::commit();
                    ActivityLog::create_activity_log('reject', 'Examination Application', $application_id);
                    
                    if($request->ajax()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Application rejected successfully and all selected courses have been removed.'
                        ]);
                    } else {
                        Session::flash('success', 'Application rejected successfully and all selected courses have been removed.');
                        return redirect()->back();
                    }
                } else {
                    Session::flash('error', 'Failed to reject application.');
                    return redirect()->back();
                }

            } catch(\Throwable $e) { 
                
                DB::rollback(); 
                
                if($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                } else {
                    Session::flash('error', 'Error occurred while rejecting application.');
                    return redirect()->back();
                }
            }
        } else {
            $application_id = $request->input('application_id');
            
            $this->data['application_id'] = $application_id;
            
            $formHtml = view(theme_admin.'.exam_enrollment.reject_form', $this->data)->render();
            return \Response::json(['html'=>$formHtml, 'action'=>route('exam-enrollment.reject')]);
        }
    }

    public function payment(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $student_id = $request->student_id;
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->first();
        $application_id = $application->examination_schedule_application_id;
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }
        
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['student_id'] = $student_id;
        
        return view(theme_admin . '.exam_enrollment.pay_now', $this->data);     
    }
    public function pay_now(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $student_id = $request->student_id;

        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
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
                ->back()
                ->with('success', 'Marked as Paid successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }  
    }

    public function alert(Request $request)
    {
        $application_id = $request->input('application_id');

        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('examination_schedule_application_id', $application_id)->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }

            if ($application->application_status !== 'p') {
                return response()->json([
                    'success' => false,
                    'message' => 'Application cannot be approved. Current status: ' . $application->application_status
                ], 400);
            }

            ApplicationSendAlert::insertGetId([
                'examination_schedule_application_id' => $application_id,
                'send_alert' => 'y',
                'start_date' => now(),
            ]);
            

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Alert sent successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkAlert(Request $request)
    {
        $applicationIds = $request->input('application_ids', []);
        
        if (empty($applicationIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No applications selected for sending alerts.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $successCount = 0;
            
            $applications = ExaminationScheduleApplication::whereIn('examination_schedule_application_id', $applicationIds)
                ->where('application_status', 'p')
                ->get();
                
            if ($applications->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No eligible applications found for sending alerts.'
                ], 400);
            }

            foreach ($applications as $application) {
                $existingAlert = ApplicationSendAlert::where('examination_schedule_application_id', $application->examination_schedule_application_id)->first();

                if ($existingAlert) {
                    continue;
                }
                ApplicationSendAlert::insertGetId([
                    'examination_schedule_application_id' => $application->examination_schedule_application_id,
                    'send_alert' => 'y',
                    'start_date' => now(),
                ]);
                
                $successCount++;
            }

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $successCount . ' alert(s) sent successfully.',
                'updated_count' => $successCount
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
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
                
                $record = ExaminationScheduleApplicntCourse::where('examination_schedule_applicnt_course_id', $examination_schedule_applicnt_course_id)
                    ->first();
                    
                if (!$record) {
                    throw new \Exception('Course record not found with ID: ' . $examination_schedule_applicnt_course_id);
                }
                
                $is_delete = ExaminationScheduleApplicntCourse::where('examination_schedule_applicnt_course_id', $examination_schedule_applicnt_course_id)
                    ->delete();
                    
                if($is_delete)
                {
                    ActivityLog::create_activity_log('delete', 'ExamCourse', $examination_schedule_applicnt_course_id);
                    DB::commit();
                        
                    if($request->ajax())
                    {
                        return response()->json([
                            'success' => trans('flash.Deleted', ['module' => 'Course from Exam']),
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
                        'error' => $e,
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

    public function exam_schedule_allow_for_enrollment(Request $request)
    {
        if ($request->ajax()) {
        try
        {
            $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                            ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                            ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                            ->where('term.is_active', 'y')
                                            ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree')
                                            ->orderByDesc('adm_tran_examination_schedule.examination_schedule_id');

            if($request->input('name'))
            {
            $exam_schedules = $exam_schedules->where('adm_tran_examination_schedule.schedule_title','like','%'.$request->input('name').'%');
            }
            if ($request->input('status')) {
            $status = $request->input('status');
        
            if ($status === 'finalised') {
                $exam_schedules = $exam_schedules
                    ->where('adm_tran_examination_schedule.is_active', 'y')
                    ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'y');
            } elseif ($status === 'y') {
                $exam_schedules = $exam_schedules
                    ->where('adm_tran_examination_schedule.is_active', 'y')
                    ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'n');
            } elseif ($status === 'n') {
                $exam_schedules = $exam_schedules
                    ->where('adm_tran_examination_schedule.is_active', 'n');
            }
            }

            if($request->input('search.value')){
            $exam_schedules = $exam_schedules->get();
            }

            if(permissionCheck(['exam_schedule_allow_for_enrollment','All Permission'])){
                $exam_schedule_allow_for_enrollment = true;
            } else{
                $exam_schedule_allow_for_enrollment = false;
            }
            return DataTables::of($exam_schedules)
                ->addIndexColumn()
                // ->addColumn('schedule_on', function($row){
                //     $btn = '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
                //     return $btn;
                // })
                ->addColumn('schedule_on', function($row){
                    $btn = '<div>'.date("d-M-Y", strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. 
                        ((date("Y-m-d", strtotime($row->start_date)) == date("Y-m-d", strtotime($row->end_date))) 
                            ? 'same day' 
                            : date("d-M-Y", strtotime($row->end_date))).'</small>';
                    return $btn;
                })
                // ->addColumn('publish_date', function($row){
                //     $btn = '<div>'.date("d-M-Y",strtotime($row->publish_date)).' at '.date("h:i A",strtotime($row->publish_date)).'</div>';
                //     return $btn;
                // })
                ->addColumn('publish_date', function($row){
                    $btn = '<div>'.date("d-M-Y", strtotime($row->publish_date)).'</div>';
                    return $btn;
                })
                // ->addColumn('degree_type_id', function($row) {
                //     return !empty($row->degree_type_id) ? $row->degree_type_id : '-';
                // })
                ->addColumn('action', function($row) use ($exam_schedule_allow_for_enrollment){
                                $btn = '';
                                if($exam_schedule_allow_for_enrollment){
                                    if($row->is_enrollment_finalise === 'y') {
                                        $btn.= '<span class="btn btn-sm btn-icon btn-label-secondary disabled" data-title="Allow Student for Enrollment"><i class="text-secondary ti ti-arrow-right"></i></span>';
                                    } else {
                                        $btn.= '<a href="'.route('exam_schedule.student_enrollment_regular', ['examination_schedule_id' => $row->examination_schedule_id]).'" class="btn btn-sm btn-icon btn-label-primary" data-title="Allow Student for Enrollment"><i class="text-primary ti ti-arrow-right"></i></a>';
                                    }
                                }
                    return $btn;
                })
                ->rawColumns(['action','schedule_on','publish_date'])
                ->make(true);

        }
        catch(Exception $e)
        {
            return null;
        }        
        } else {
        if(!permissionCheck(['exam_schedule_allow_for_enrollment', 'All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        return view(view_admin.'.exam_schedule.allow_for_enrollment');
        }
    }
}