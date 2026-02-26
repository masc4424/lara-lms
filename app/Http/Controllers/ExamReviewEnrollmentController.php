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
use App\ExaminationScheduleReviewApplicantCourse;
use App\CourseStudentModel;
use App\ProgramStudentModel;
use App\ExaminationScheduleReviewApplication;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleReviewModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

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
        $this->data['examination_schedule_review_id'] = $request->input('examination_schedule_review_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        
        $term_id = $request->input('term_id');
        $examination_schedule_review_id = $request->input('examination_schedule_review_id');
        $university_program_id = $request->input('university_program_id');
        $program_id = $request->input('program_id');
        
        if($request->ajax()) {                
            $data = ExaminationScheduleReviewApplicantCourse::join('adm_tran_examination_schedule_review_application as esra','esra.examination_schedule_review_application_id','=','adm_tran_examination_schedule_review_applicnt_course.examination_schedule_review_application_id')
                ->join('adm_tran_examination_schedule_details_review as esdr','esdr.examination_schedule_review_id','=','esra.examination_schedule_review_id')
                ->join('adm_tran_examination_schedule_review as esr','esr.examination_schedule_review_id','=','esdr.examination_schedule_review_id')
                ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esr.examination_schedule_id')
                ->leftJoin('users as u','u.id','=','esra.student_id')
                ->groupBy('esra.examination_schedule_review_application_id')
                ->where('es.term_id','=', $term_id)
                ->where('esra.examination_schedule_review_id','=', $examination_schedule_review_id)
                ->where('adm_tran_examination_schedule_review_applicnt_course.university_program_id','=', $university_program_id)
                //->where('adm_tran_examination_schedule_review_applicnt_course.program_id','=', $program_id)
                ->select(
                    'esra.examination_schedule_review_application_id as id',
                    'u.id as student_primary_id',
                    'u.full_name as name',
                    'u.identification_number as student_id',
                    'u.email as email',
                    'u.user_img as user_img',
                    'u.mobile as phone',
                    'esra.application_status as status',
                    // 'es.is_enrollment_finalise as final'
                );
                
                $firstRow = (clone $data)->first();
                // $is_enrollment_finalise = strtolower($firstRow->final ?? 'y');                        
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
                ->addColumn('checkbox', function ($row) {
                    if (strtolower($row['status']) == 'sa' || $row['status'] == 'p') {
                        return $row['id']; 
                    }
                    return null;
                })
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
                
                    $examination_schedule_review_id = $request->input('examination_schedule_review_id');
                
                    $url = route('review-exam-enrollment.student_details', [
                        'student_id' => $row['student_primary_id'],
                        'examination_schedule_review_id' => $examination_schedule_review_id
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
                
                                    
                ->addColumn('actions', function ($row) use ($examination_schedule_review_id) {
                    $btn = '<div class="btn-group" role="group">';
                
                    if (!empty($row['alert_id']) && strtolower($row['status']) === 'p') {
                        $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-primary disabled">
                            Alert Sent
                        </a>';
                    } else {
                        switch (strtolower($row['status'])) {
                            case 'sa':
                                //if (strtolower($row['final']) == 'n') {
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-primary individual-approve-btn" data-id="' . $row['id'] . '">Approve</a>';
                                //}
                                //if (strtolower($row['final']) == 'n') {
                                // $btn .= '<a href="' . route('review-exam-enrollment.student_details', [
                                //     'student_id' => $row['student_primary_id'],
                                //     'examination_schedule_review_id' => $examination_schedule_review_id
                                // ]) . '" class="btn btn-sm btn-icon" title="Edit"><i class="ti ti-pencil"></i></a>';
                                //}
                                break;
                
                            case 'wp':
                                $btn .= '<a href="' 
                                            . route('review-exam-enrollment.pay_now', [
                                                'student_id' => $row['student_primary_id'],
                                                'examination_schedule_review_id' => $examination_schedule_review_id
                                            ]) 
                                            . '" class="btn btn-sm btn-success">Pay and Complete Process</a>';
                            case 'c':
                                $btn .= '<a href="' . route('review-exam-enrollment.student_details', [
                                    'student_id' => $row['student_primary_id'],
                                    'examination_schedule_review_id' => $examination_schedule_review_id
                                ]) . '" class="btn btn-sm btn-icon" title="View"><i class="ti ti-eye"></i></a>';
                
                                break;
                            case 'r':
                                $btn .= '<a href="' . route('review-exam-enrollment.student_details', [
                                    'student_id' => $row['student_primary_id'],
                                    'examination_schedule_review_id' => $examination_schedule_review_id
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
                
                //->with(['is_enrollment_finalise' => $is_enrollment_finalise]) 
                ->rawColumns(['checkbox', 'name', 'status', 'actions'])
                ->make(true);
        }
                    
        $this->data['title'] = 'Review Exam Enrollment';
        $this->data['terms'] = Terms::getClientTerms();

        return view(theme_admin . '.review_exam_enrollment.index', $this->data);     
    }

    public function student_details(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $student_id = $request->student_id;
        $review_application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            ->first();
        $examinationSchedule = ExamScheduleReviewModel::where('examination_schedule_review_id', $examination_schedule_review_id)
            ->where('client_id', Auth::user()->client_id)
            ->first();
        $review_application_id = $review_application->examination_schedule_review_application_id;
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

            $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                    ->first();
        $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
            ->join('adm_tran_examination_schedule_details_review as esdr', 'esdr.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_examination_schedule_review as esr', 'esr.examination_schedule_review_id', '=', 'esdr.examination_schedule_review_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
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
            ->where('acsg.student_id', $student_id)

            ->select([
                'mc.mst_courses_id as mst_courses_id',
                'mc.course_name as course_name',
                'mc.course_code',
                'mc.course_credits',
                'en.name as exam_type',
                't.term_name as term',
                'esr.start_date as start_date',
                'esr.end_date as end_date',
                'esrac.examination_schedule_review_applicnt_course_id as selected',
                'esra.application_status as application_status',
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
            ->join('adm_tran_examination_schedule_details_review as esdr', 'esdr.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_examination_schedule_review as esr', 'esr.examination_schedule_review_id', '=', 'esdr.examination_schedule_review_id')  
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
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
                'esr.start_date as start_date',
                'esr.end_date as end_date',
                'esrac.examination_schedule_review_applicnt_course_id as selected',
                'esra.application_status as application_status',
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
        $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;
        $this->data['review_application_id'] = $review_application_id;
        //$this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        $this->data['profile_leftbar'] = view(theme_admin.'.review_exam_enrollment.user_profile_leftbar', $this->data)->render();
        return view(theme_admin . '.review_exam_enrollment.student_details', $this->data);     
    }

    public function submitSelectedCourses(Request $request)
    {
        $student_id = $request->input('student_id');
        $examination_schedule_review_id = $request->input('examination_schedule_review_id');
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
            $application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
                ->where('examination_schedule_review_id', $examination_schedule_review_id)
                ->first();

            $existingCoursesCount = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_application_id', $application->examination_schedule_review_application_id)
                ->count();

                if (empty($mst_courses_ids) && $existingCoursesCount == 0) {
                    return back()->with('error', 'Please select at least one course before approving.');
                }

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
                ->with('success', 'Review Application approved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function afterApprovalInfo($student_id, $examination_schedule_review_id)
    {
        try {
            $courses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
                ->join('adm_tran_examination_schedule_details_review as esdr', 'esdr.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_tran_examination_schedule_review as esr', 'esr.examination_schedule_review_id', '=', 'esdr.examination_schedule_review_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esr.examination_schedule_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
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
                ->whereNotNull('esrac.examination_schedule_review_applicnt_course_id') 
                ->select([
                    'mc.mst_courses_id as mst_courses_id',
                    'mc.course_name as course_name',
                    'mc.course_code',
                    'mc.course_credits',
                    'en.name as exam_type',
                    't.term_name as term',
                    'esr.start_date as start_date',
                    'esr.end_date as end_date',
                    'esrac.examination_schedule_review_applicnt_course_id as selected',
                ])
                ->get();
            
            $this->data['count'] = $courses->count();
            $this->data['courses'] = $courses;
            $this->data['student_id'] = $student_id;
            $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;

            $returnHTML = view(theme_admin . '.review_exam_enrollment.after_approval_modal', $this->data)->render();

            return response()->json(['success' => true, 'html' => $returnHTML]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => 'Some error occurred!']);
        }
    }



    public function bulkApprove(Request $request)
    {
        $applicationIds = $request->input('review_application_ids', []);
        
        if (empty($applicationIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No applications selected for approval.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $updated = ExaminationScheduleReviewApplication::whereIn('examination_schedule_review_application_id', $applicationIds)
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
                'message' => $updated . 'review application(s) approved successfully.',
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
        $review_application_id = $request->input('review_application_id');

        DB::beginTransaction();
        try {
            $application = ExaminationScheduleReviewApplication::where('examination_schedule_review_application_id', $review_application_id)->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found.'
                ], 404);
            }

            if ($application->application_status !== 'sa') {
                return response()->json([
                    'success' => false,
                    'message' => 'Review Application cannot be approved. Current status: ' . $application->application_status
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
                'review_application_id' => 'required',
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

            $review_application_id = $request->input('review_application_id');
            $rejection_reason = $request->input('rejection_reason');
            
            DB::beginTransaction();
            try {
                $application = ExaminationScheduleReviewApplication::where('examination_schedule_review_application_id', $review_application_id)->first();
                
                if (!$application) {
                    if($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Review Application not found.'
                        ], 404);
                    } else {
                        Session::flash('error', 'Review Application not found.');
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
                
                $updateResult = ExaminationScheduleReviewApplication::where('examination_schedule_review_application_id', $review_application_id)
                                                            ->update($saveData);

                $deleteCoursesResult = ExaminationScheduleReviewApplicantCourse::where('examination_schedule_review_application_id', $review_application_id)->delete();

                if($updateResult) {
                    DB::commit();
                    ActivityLog::create_activity_log('reject', 'Examination Review Application', $review_application_id);
                    
                    if($request->ajax()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Review Application rejected successfully.'
                        ]);
                    } else {
                        Session::flash('success', 'Review Application rejected successfully.');
                        return redirect()->back();
                    }
                } else {
                    Session::flash('error', 'Failed to reject review application.');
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
                    Session::flash('error', 'Error occurred while rejecting review application.');
                    return redirect()->back();
                }
            }
        } else {
            $review_application_id = $request->input('review_application_id');
            
            $this->data['review_application_id'] = $review_application_id;
            
            $formHtml = view(theme_admin.'.review_exam_enrollment.reject_form', $this->data)->render();
            return \Response::json(['html'=>$formHtml, 'action'=>route('review-exam-enrollment.reject')]);
        }
    }

    public function payment(Request $request)
    {
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $student_id = $request->student_id;
        $review_application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            ->first();
        $review_application_id = $review_application->examination_schedule_review_application_id;
        
        if (!$review_application) {
            return redirect()->back()->with('error', 'Review Application not found.');
        }
        
        $this->data['examination_schedule_review_id'] = $examination_schedule_review_id;
        $this->data['student_id'] = $student_id;
        
        return view(theme_admin . '.review_exam_enrollment.pay_now', $this->data);     
    }
    public function pay_now(Request $request)
    {
        $examination_schedule_review_id = $request->examination_schedule_review_id;
        $student_id = $request->student_id;

        DB::beginTransaction();
        try {
        $review_application = ExaminationScheduleReviewApplication::where('student_id', $student_id)
            ->where('examination_schedule_review_id', $examination_schedule_review_id)
            ->first();
        
        if (!$review_application) {
            return redirect()->back()->with('error', 'Review Application not found.');
        }
        
        $review_application->application_status = 'c';
        $review_application->is_approved = 'y';
        $review_application->ready_for_exam_enrolement = 'y';
        $review_application->save();

        DB::commit();
        
        return redirect()
            ->back()
            ->with('success', 'Marked as Paid successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }  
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
    
}