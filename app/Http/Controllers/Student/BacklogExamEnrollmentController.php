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

class BacklogExamEnrollmentController extends Controller
{
   
    // public function index(Request $request)
    // {
    //     if(!permissionCheck(['student_backlog_exam_enrollment','All Permission']))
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
    //     $exam_enrolment_student_method = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
    //         ->value('exam_enrolment_student_method');

    //     if ($request->ajax()) {
    //         $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
    //                                             ->where('is_active','=','y')
    //                                             ->first()->program_id;

    //         $this->data['current_program_id'] = $current_program_id;
    //         $courses = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
    //         ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
    //         ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
    //         ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
    //         ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
    //         ->join('adm_tran_course_student_grade as acsg', function($join) {
    //             $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
    //                 ->where('acsg.is_active', '=', 'y')
    //                 ->where(function($query) {
    //                     $query->where('acsg.name', '=', 'F')
    //                         ->orWhere('acsg.is_cencle_result', '=', 'y');
    //                 });
    //         })
    //         ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
    //         ->join('adm_tran_program_student as ps', function($join) {
    //             $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id');
    //         })
    //         ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
            
    //         ->whereColumn('adm_tran_course_student.term_id', '!=', 'es.term_id')
            
    //         ->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) use($current_program_id) {
    //             $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
    //                 ->where('esa.student_id', '=', Auth::user()->id)
    //                 ->where('esa.program_id', '!=', $current_program_id);
    //         })
            
    //         ->leftJoin('adm_tran_exam_schedule_student as ess', 'ess.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            
    //         ->where('adm_tran_course_student.user_id', '=', Auth::user()->id)
    //         ->where('acsg.student_id', '=', Auth::user()->id) 
            
    //         ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status')
    //         ->orderBy('es.examination_schedule_id', 'DESC')
    //         ->select([
    //             'es.examination_schedule_id',
    //             'en.name as exam_type',
    //             't.term_name as term',
    //             'es.start_date as start_date',
    //             'es.end_date as end_date',
    //             'esa.application_status as status',
    //             'es.is_enrollment_finalise as final',
    //             'es.application_end_date as application_end_date',
    //             'es.is_generate_admit_card',
    //             'ess.exam_schedule_student_id',
    //             'ps.university_program_id',
    //             'p.program_id',
    //             DB::raw('COUNT(DISTINCT c.mst_courses_id) as backlog_courses_count'),
    //             DB::raw('GROUP_CONCAT(DISTINCT mc.course_name) as backlog_course_names')
    //         ]);
        
    //             if(permissionCheck(['student_view_schedule_info','All Permission'])) {
    //                 $student_view_schedule_info = true;
    //             } else{
    //                 $student_view_schedule_info = false;
    //             }

    //             $current_program_id = $courses->first()->program_id;

    //             $this->data['current_program_id'] = $current_program_id;

    //             return DataTables::of($courses)
    //             ->addIndexColumn()
    //             ->addColumn('exam_type', fn($row) => $row['exam_type'])
    //             ->addColumn('term', fn($row) => $row['term'])
    //             ->addColumn('start_date', function ($row) {
    //                 return Carbon::parse($row['start_date'])->format('d-m-Y');
    //             })
    //             ->addColumn('end_date', function ($row) {
    //                 return Carbon::parse($row['end_date'])->format('d-m-Y');
    //             })              
    //             ->addColumn('actions', function ($row) use($student_view_schedule_info, $exam_enrolment_student_method, $current_program_id) {
    //                 $btn = '<div class="btn-group" role="group">';
    //                   if (strtolower($row['status']) == 'p') {
                        
    //                     if (strtolower($row['final']) == 'n') {
    //                         $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', parameters: ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $current_program_id, 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-warning">
    //                                 Incomplete Form
    //                                 </a>';
    //                         }
    //                     } 
    //                   elseif (strtolower($row['status']) == 'sa') {
    //                     $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                 <i class="ti ti-eye"></i>
    //                             </a>';     
    //                     }                      
    //                     elseif (strtolower($row['status']) == 'wp') {
    //                         if (strtolower($row['final']) == 'n') {
    //                         $btn .= '<a href="' . route('student.backlog-exam-enrollment.pay_now', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $current_program_id]). '" class="btn btn-sm btn-success">
    //                                     Pay Now
    //                                 </a>';
    //                         }
                  
    //                         $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                   <i class="ti ti-eye"></i>
    //                                 </a>';
                          
    //                     }
                  
    //                   elseif (strtolower($row['status']) == 'c') {
    //                       $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" class="btn btn-sm btn-icon" title="Review">
    //                                   <i class="ti ti-eye"></i>
    //                               </a>';
    //                   }
    //                   elseif (strtolower($row['status']) == 'r') {
                          
    //                       if (strtolower($row['final']) == 'n') {
    //                           $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $current_program_id, 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-danger">
    //                                       Re-fill Form
    //                                   </a>';
    //                         } 
                          
    //                       $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.backlog-exam-enrollment.rejection_reason', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
    //                                   <i class="ti ti-eye"></i>
    //                               </a>';                          
    //                     } 
    //                   else{                        
    //                       if (strtolower($row['final']) == 'n') {
    //                         $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $current_program_id, 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-primary">
    //                                     Enrollment Form
    //                                 </a>';
    //                       }
                         
    //                     }
                
    //                 $btn .= '</div>';
                
    //                 return $btn;
    //             })
                
            
    //             ->rawColumns(['actions'])
    //             ->make(true);
    //     }            

    //     $this->data['title'] = 'Backlog Exam Enrollment';
    //     $this->data['terms'] = Terms::getClientTerms();
    //     $program_id = ProgramModel::getClientProgram();
    //     $this->data['program_id'] = $program_id;
    //     $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

    //     return view(view_student.'.backlog_exam_enrollment.index', $this->data);      
    // }

    public function index(Request $request)
    {
        if(!permissionCheck(['student_backlog_exam_enrollment','All Permission']))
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
        
        if ($request->ajax()) {
            $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;

            $this->data['current_program_id'] = $current_program_id;
            $user = Auth::user();
            $academic_struct_id = $user->last_login_auth_struct; 
            $userId = Auth::user()->id;
            $clientId = Auth::user()->client_id;
            $student_academic_structure_method = ClientSettingsValueModel::where('client_id', $user->client_id)->first();

            if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') {
                $parentChildAccount = CommonModel::childAccountStructure($academic_struct_id);
            } else {
                $parentChildAccount = CommonModel::parentChildAccountStructure($academic_struct_id);
            }
            // $courses = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
            //     ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
            //     ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            //     ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            //     ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
            //     ->join('adm_tran_course_student_grade as acsg', function($join) {
            //         $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
            //             ->where('acsg.is_active', '=', 'y')
            //             ->where(function($query) {
            //                 $query->where('acsg.name', '=', 'F')
            //                     ->orWhere('acsg.is_cencle_result', '=', 'y');
            //             });
            //     })
            //     ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
            //     ->join('adm_tran_program_student as ps', function($join) {
            //         $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id');
            //     })
            //     ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id');

            // if(!empty($parentChildAccount)) {
            //     if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') {
            //         $courses = $courses->join('adm_trn_academic_structure_user_role as asur', function($join) use ($user) {
            //             $join->on('asur.user_id', '=', 'adm_tran_course_student.user_id')
            //                 ->where('asur.user_id', $user->id);
            //         })
            //         ->where(function($query) use ($parentChildAccount) {
            //             $query->whereNull('es.academic_struct_id')
            //                 ->where('es.client_id', Auth::user()->client_id)
            //                 ->whereIn('asur.academic_struct_id', $parentChildAccount);
            //         })->orWhere(function($query) use ($parentChildAccount) {
            //             $query->whereNotNull('es.academic_struct_id')
            //                 ->where('es.client_id', Auth::user()->client_id)
            //                 ->whereIn('es.academic_struct_id', $parentChildAccount);
            //         });
            //     } else {
            //     $courses = $courses->join('adm_mst_university_program as up', function($join) {
            //             $join->on('up.university_program_id', '=', 'ps.university_program_id');
            //         })
            //         ->where(function($query) use ($parentChildAccount) {
            //             $query->whereNull('es.academic_struct_id')
            //                 ->where('es.client_id', Auth::user()->client_id)
            //                 ->whereIn('up.academic_struct_id', $parentChildAccount);
            //         })->orWhere(function($query) use ($parentChildAccount) {
            //             $query->whereNotNull('es.academic_struct_id')
            //                 ->where('es.client_id', Auth::user()->client_id)
            //                 ->whereIn('es.academic_struct_id', $parentChildAccount);
            //         });
            //     }
            // }
            // else {
            //     $courses = $courses->whereNull('es.academic_struct_id');
            // }
                                
            // $courses = $courses->leftJoin('adm_tran_examination_schedule_application as esa', function ($join) {
            //         $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
            //             ->where('esa.student_id', '=', Auth::user()->id)
            //             ->whereColumn('esa.program_id', '=', 'c.program_id'); 
            //     })
                
            //     ->leftJoin('adm_tran_exam_schedule_student as ess', 'ess.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                
            //     ->where('adm_tran_course_student.user_id', '=', Auth::user()->id)
            //     ->where('acsg.student_id', '=', Auth::user()->id) 
            //     ->whereColumn('adm_tran_course_student.term_id', '<', 'es.term_id')
                
            //     ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status', 'c.program_id')
            //     ->orderBy('es.examination_schedule_id', 'DESC')
            //     ->select([
            //         'es.examination_schedule_id',
            //         'es.schedule_title',
            //         'en.name as exam_type',
            //         't.term_name as term',
            //         'es.start_date as start_date',
            //         'es.end_date as end_date',
            //         'esa.application_status as status',
            //         'es.is_enrollment_finalise as final',
            //         'es.application_end_date as application_end_date',
            //         'es.is_generate_admit_card',
            //         'ess.exam_schedule_student_id',
            //         'ps.university_program_id',
            //         'c.program_id',
            //         'p.name as program_name', 
            //         'esa.examination_schedule_application_id', 
            //         DB::raw('COUNT(DISTINCT c.mst_courses_id) as backlog_courses_count'),
            //         DB::raw('GROUP_CONCAT(DISTINCT mc.course_name) as backlog_course_names')
            //     ]);

            $courses = DB::table('adm_tran_examination_schedule as es')
                ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
                ->join('adm_mst_university_program as up', function($join) use ($userId) {
                    $join->on('up.university_program_id', '=', DB::raw("(
                        SELECT DISTINCT acsg.university_program_id
                        FROM adm_tran_course_student_grade as acsg
                        WHERE acsg.student_id = " . $userId . "
                            AND acsg.is_active = 'y'
                            AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                            AND acsg.term_id < es.term_id
                        LIMIT 1
                    )"));
                })
                ->join('adm_mst_program as p', function($join) use ($userId) {
                    $join->on('p.program_id', '=', DB::raw("(
                        SELECT DISTINCT acsg.program_id
                        FROM adm_tran_course_student_grade as acsg
                        WHERE acsg.student_id = " . $userId . "
                            AND acsg.is_active = 'y'
                            AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                            AND acsg.term_id < es.term_id
                        LIMIT 1
                    )"));
                })
                ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) use ($userId) {
                    $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
                        ->where('esa.student_id', '=', $userId);
                })
                ->leftJoin('adm_tran_exam_schedule_student as ess', 'ess.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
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
                    DB::raw("(
                        SELECT DISTINCT acsg.university_program_id
                        FROM adm_tran_course_student_grade as acsg
                        WHERE acsg.student_id = " . $userId . "
                            AND acsg.is_active = 'y'
                            AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                            AND acsg.term_id < es.term_id
                        LIMIT 1
                    ) as university_program_id"),
                    DB::raw("(
                        SELECT DISTINCT acsg.program_id
                        FROM adm_tran_course_student_grade as acsg
                        WHERE acsg.student_id = " . $userId . "
                            AND acsg.is_active = 'y'
                            AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                            AND acsg.term_id < es.term_id
                        LIMIT 1
                    ) as program_id"),
                    'p.name as program_name',
                    'esa.examination_schedule_application_id'
                ])
                ->addSelect(DB::raw("(
                    SELECT COUNT(DISTINCT acsg.mst_course_id)
                    FROM adm_tran_course_student_grade as acsg
                    WHERE acsg.student_id = " . $userId . "
                        AND acsg.is_active = 'y'
                        AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                        AND acsg.term_id < es.term_id
                ) as backlog_courses_count"))
                ->addSelect(DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT mc.course_name)
                    FROM adm_tran_course_student_grade as acsg
                    INNER JOIN adm_mst_courses as mc ON mc.mst_courses_id = acsg.mst_course_id
                    WHERE acsg.student_id = " . $userId . "
                        AND acsg.is_active = 'y'
                        AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                        AND acsg.term_id < es.term_id
                ) as backlog_course_names"))
                ->where('es.client_id', '=', $clientId)
                ->where(function($query) use ($parentChildAccount) {
                    if (!empty($parentChildAccount)) {
                        $query->where(function($q) use ($parentChildAccount) {
                            $q->whereNull('es.academic_struct_id')
                                ->whereIn('up.academic_struct_id', $parentChildAccount);
                        })->orWhere(function($q) use ($parentChildAccount) {
                            $q->whereNotNull('es.academic_struct_id')
                                ->whereIn('es.academic_struct_id', $parentChildAccount);
                        });
                    } else {
                        $query->whereNull('es.academic_struct_id');
                    }
                })
                ->whereRaw("(
                    SELECT COUNT(DISTINCT acsg.mst_course_id)
                    FROM adm_tran_course_student_grade as acsg
                    WHERE acsg.student_id = " . $userId . "
                        AND acsg.is_active = 'y'
                        AND (acsg.name = 'F' OR acsg.is_cencle_result = 'y')
                        AND acsg.term_id < es.term_id
                ) > 0")
                ->groupBy('es.examination_schedule_id')
                ->orderBy('es.examination_schedule_id', 'DESC')
                ->get();

                $courses = $courses->map(function($item) {
                    return (array) $item;
                })->toArray();
    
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
                ->addColumn('program_name', fn($row): mixed => $row['program_name'])
                ->addColumn('start_date', function ($row) {
                    return Carbon::parse($row['start_date'])->format('d-m-Y');
                })
                ->addColumn('end_date', function ($row) {
                    return Carbon::parse($row['end_date'])->format('d-m-Y');
                })     
                ->addColumn('download_admit_card', function($row){
                    $btn = '';
                    if ($row['is_generate_admit_card'] === 'y' && !empty($row['exam_schedule_student_id'])) { 
                        $btn = '<a href="'.route("student.exam-enrollment.admit_card_print", ['id' => $row['exam_schedule_student_id']]).'" class="btn btn-sm btn-success" title="'.__('adminstaticword.Print').'"><i class="ti ti-download"></i></a>';
                    } else {
                        $btn = '-';
                    }
                    return $btn;
                })         
                ->addColumn('actions', function ($row) use($student_view_schedule_info) {
                    $btn = '<div class="btn-group" role="group">';
                    if (strtolower($row['status']) == 'p') { 
                        
                        if (strtolower($row['final']) == 'n') { 
                            $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', parameters: ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-warning">
                                    Incomplete Form
                                    </a>';
                            }
                        } 
                    elseif (strtolower($row['status']) == 'sa') { 
                        $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                    <i class="ti ti-eye"></i>
                                </a>';     
                        }                      
                        elseif (strtolower($row['status']) == 'wp') { 
                            if (strtolower($row['final']) == 'n') { 
                            $btn .= '<a href="' . route('student.backlog-exam-enrollment.pay_now', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id']]). '" class="btn btn-sm btn-success">
                                        Pay Now
                                    </a>';
                            }
                    
                            $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                    <i class="ti ti-eye"></i>
                                    </a>';
                        
                        }
                
                    elseif (strtolower($row['status']) == 'c') { 
                        $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id']]) . '" class="btn btn-sm btn-icon" title="Review">
                                    <i class="ti ti-eye"></i>
                                </a>';
                    }
                    elseif (strtolower($row['status']) == 'r') { 
                        
                        if (strtolower($row['final']) == 'n') {
                            $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-danger">
                                        Re-fill Form
                                    </a>';
                            } 
                        
                        $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon form-open" data-action="' . route('student.backlog-exam-enrollment.rejection_reason', ['examination_schedule_id' => $row['examination_schedule_id']]) . '" data-title="Rejection Reason" title="View Rejection Reason">
                                    <i class="ti ti-eye"></i>
                                </a>';                          
                        } 
                    else{                        
                        if (strtolower($row['final']) == 'n') { 
                            $btn .= '<a href="' . route('student.backlog-exam-enrollment.dabs_create', ['examination_schedule_id' => $row['examination_schedule_id'], 'program_id' => $row['program_id'], 'university_program_id' => $row['university_program_id']]) . '" class="btn btn-sm btn-primary">
                                        Enrollment Form
                                    </a>';
                        }
                        
                        }
                
                    $btn .= '</div>';
                
                    return $btn;
                })
                
                ->rawColumns(['download_admit_card','actions'])
                ->make(true);
            }            

        $this->data['title'] = 'Backlog Exam Enrollment';
        $this->data['terms'] = Terms::getClientTerms();
        $program_id = ProgramModel::getClientProgram();
        $this->data['program_id'] = $program_id;
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

        return view(view_student.'.backlog_exam_enrollment.index', $this->data);      
    }
        

    // public function dabs_create(Request $request)
    // {
    //     $student_id = Auth::user()->id;
    //     $examination_schedule_id = $request->examination_schedule_id;
    //     $program_id = $request->program_id;
    //     $university_program_id = $request->university_program_id;
    //     $user = Auth::user();
        
    //     try {
    //         $existingApplication = ExaminationScheduleApplication::where('student_id', $student_id)
    //             ->where('examination_schedule_id', $examination_schedule_id)
    //             ->where('program_id', $program_id)
    //             ->first();

    //         if ($existingApplication) {
    //             $submittedCourses = ExaminationScheduleApplicantCourse::join('adm_tran_course_student_grade as csg', function($join) use ($existingApplication) {
    //                 $join->on('csg.mst_course_id', '=', 'adm_tran_examination_schedule_applicnt_course.mst_courses_id')
    //                     ->where('csg.student_id', '=', $existingApplication->student_id)
    //                     ->where(function($q) {
    //                         $q->where('csg.name', '=', 'F')
    //                         ->orWhere('csg.is_cencle_result', '=', 'y');
    //                     });
    //             })
    //             ->where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
    //             ->count();

    //             if ($submittedCourses > 0) {
    //                 return redirect()->route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $examination_schedule_id]);
    //             } else {
    //                 return redirect()->route('student.backlog-exam-enrollment.dabs_new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //             }
    //         }

    //         $applicationId = 0;
    //         if (!$existingApplication) {
    //             $applicationId = ExaminationScheduleApplication::insertGetId([
    //                 'examination_schedule_id' => $examination_schedule_id,
    //                 'university_program_id' => $university_program_id,
    //                 'program_id' => $program_id,
    //                 'student_id' => $user->id,
    //                 'registration_no' => $user->identification_number ?? '',
    //                 'is_mig_student' => 'n',
    //                 'client_id' => $user->client_id,
    //                 'is_active' => 'y',
    //                 'ready_for_exam_enrolement' => 'n',
    //                 'created_by' => $user->id,
    //                 'created_at' => now()
    //             ]);
    //         }

    //         $applicationId = $applicationId <= 0 ? $existingApplication->examination_schedule_application_id : $applicationId;

    //         return redirect()->route('student.backlog-exam-enrollment.dabs_new_enrollment', ['examination_schedule_id' => $examination_schedule_id]);
    //     } catch (Exception $e) {
    //         return redirect()->route('student.backlog-exam-enrollment.index')
    //             ->with('error', 'Failed to submit enrollment application. Please try again later.');
    //     }
    // }

    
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
                $submittedCourses = ExaminationScheduleApplicantCourse::join('adm_tran_course_student_grade as csg', function($join) use ($existingApplication) {
                        $join->on('csg.mst_course_id', '=', 'adm_tran_examination_schedule_applicnt_course.mst_courses_id')
                            ->where('csg.student_id', '=', $existingApplication->student_id)
                            ->where(function($q) {
                                $q->where('csg.name', '=', 'F')
                                ->orWhere('csg.is_cencle_result', '=', 'y');
                            });
                    })
                    ->where('examination_schedule_application_id', $existingApplication->examination_schedule_application_id)
                    ->count();

                if ($submittedCourses > 0) {
                    return redirect()->route('student.backlog-exam-enrollment.dabs_review', [
                        'examination_schedule_id' => $examination_schedule_id,
                        'program_id' => $program_id
                    ]);
                } else {
                    return redirect()->route('student.backlog-exam-enrollment.dabs_new_enrollment', [
                        'examination_schedule_id' => $examination_schedule_id,
                        'program_id' => $program_id 
                    ]);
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
                    'application_status' => 'p', 
                    'created_by' => $user->id,
                    'created_at' => now()
                ]);
            }

            $applicationId = $applicationId <= 0 ? $existingApplication->examination_schedule_application_id : $applicationId;

            return redirect()->route('student.backlog-exam-enrollment.dabs_new_enrollment', [
                'examination_schedule_id' => $examination_schedule_id,
                'program_id' => $program_id
            ]);
            
        } catch (Exception $e) {
            return redirect()->route('student.backlog-exam-enrollment.index')
                ->with('error', 'Failed to submit enrollment application. Please try again later.');
        }
    }
    
    public function dabs_new_enrollment(Request $request)
    {
        if (url()->previous() !== url()->current()) {
            session(['back_url' => url()->previous()]);
        }
        
        $examination_schedule_id = $request->examination_schedule_id;
        $program_id = $request->program_id; 
        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $student_id = Auth::user()->id;

        // $backlogcourses = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
        //     ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
        //     ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
        //         $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
        //             ->where('acsg.is_active', '=', 'y')
        //             ->where(function($query) {
        //                 $query->where('acsg.name', '=', 'F')
        //                     ->orWhere('acsg.is_cencle_result', '=', 'y');
        //             })
        //             ->where('acsg.student_id', '=', $student_id);
        //     })
        //     ->join('adm_tran_examination_schedule as es', function($join) use ($examination_schedule_id) {
        //         $join->where('es.examination_schedule_id', '=', $examination_schedule_id);
        //     })
        //     ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
        //     ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        //     ->join('adm_tran_program_student as ps', function($join) {
        //         $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
        //             ->where('ps.is_active', '=', 'y');
        //     })
        //     ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        //     ->join('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id, $program_id) {
        //         $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
        //             ->where('esa.student_id', '=', $student_id)
        //             ->where('esa.program_id', '=', $program_id); 
        //     })
        //     ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
        //         $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
        //             ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
        //     })
        //     ->where('adm_tran_course_student.user_id', $student_id)
        //     ->where('c.program_id', $program_id) 
        //     ->whereColumn('adm_tran_course_student.term_id', '!=', 'es.term_id')
        //     ->whereNull('esac.examination_schedule_applicnt_course_id')
        //     ->select([
        //         'mc.mst_courses_id as mst_courses_id',
        //         'mc.course_name as course_name',
        //         'mc.course_code',
        //         'mc.course_credits',
        //         'en.name as exam_type',
        //         't.term_name as term',
        //         'es.start_date as start_date',
        //         'es.end_date as end_date',
        //         'esa.application_status as status',
        //         'esa.is_approved as is_approved',
        //         'esac.examination_schedule_applicnt_course_id as selected',
        //         'ps.university_program_id', 
        //         'p.program_id',
        //         'p.name as program_name'
        //     ])
        //     ->groupBy('mst_courses_id')
        //     ->orderBy('mst_courses_id')
        //     ->get();

        $studentProgram = DB::table('adm_tran_program_student')
            ->where('user_id', '=', $student_id)
            ->where('is_active', '=', 'y')
            ->select('program_id', 'university_program_id')
            ->first();
        
        $actualProgramId = $studentProgram->program_id;
        $actualUniversityProgramId = $studentProgram->university_program_id;

        $examSchedule = DB::table('adm_tran_examination_schedule as es')
            ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
            ->where('es.examination_schedule_id', $examination_schedule_id)
            ->select('es.term_id', 'es.start_date', 'es.end_date', 'en.name as exam_type')
            ->first();
        
        $examTermId = $examSchedule->term_id;
        $examType = $examSchedule->exam_type;
        $startDate = $examSchedule->start_date;
        $endDate = $examSchedule->end_date;

        $backlogcourses = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
                $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
                    ->where('acsg.student_id', '=', $student_id)
                    ->where(function($q) {
                        $q->where('acsg.name', '=', 'F')
                            ->orWhere('acsg.is_cencle_result', '=', 'y');
                    });
            })
            ->join('adm_trn_term as t', 't.term_id', '=', 'adm_tran_course_student.term_id')
            ->join('adm_tran_program_student as ps', function($join) use ($student_id) {
                $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                    ->where('ps.user_id', '=', $student_id);
            })
            ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
            ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) use ($student_id, $examination_schedule_id) {
                $join->on('esa.program_id', '=', 'c.program_id')
                    ->where('esa.student_id', '=', $student_id)
                    ->where('esa.examination_schedule_id', '=', $examination_schedule_id);
            })
            ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function($join) {
                $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                    ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
            })
            ->where('adm_tran_course_student.user_id', $student_id)
            ->where('adm_tran_course_student.term_id', '<', $examTermId)
            ->select([
                'mc.mst_courses_id as mst_courses_id',
                'mc.course_name as course_name',
                'mc.course_code',
                'mc.course_credits',
                DB::raw("'$examType' as exam_type"),
                't.term_name as term',
                DB::raw("'$startDate' as start_date"),
                DB::raw("'$endDate' as end_date"),
                'esa.application_status as status',
                'esa.is_approved as is_approved',
                'esac.examination_schedule_applicnt_course_id as selected',
                'ps.university_program_id', 
                'c.program_id',
                'p.name as program_name'
            ])
            ->groupBy('mc.mst_courses_id')
            ->orderBy('mc.mst_courses_id')
            ->get();

            //dd($backlogcourses);
        
        $backlogcourses_new = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
            ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
                $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
                    ->where('acsg.student_id', '=', $student_id)
                    ->where(function($q) {
                        $q->where('acsg.name', '=', 'F')
                            ->orWhere('acsg.is_cencle_result', '=', 'y');
                    });
            })
            ->join('adm_trn_term as t', 't.term_id', '=', 'adm_tran_course_student.term_id')
            ->join('adm_tran_program_student as ps', function($join) use ($student_id) {
                $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                    ->where('ps.user_id', '=', $student_id);
            })
            ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
            ->leftJoin('adm_tran_examination_schedule_application as esa', function($join) use ($student_id, $examination_schedule_id) {
                $join->on('esa.program_id', '=', 'c.program_id')
                    ->where('esa.student_id', '=', $student_id)
                    ->where('esa.examination_schedule_id', '=', $examination_schedule_id);
            })
            ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function($join) {
                $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                    ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
            })
            ->where('adm_tran_course_student.user_id', $student_id)
            ->where('adm_tran_course_student.term_id', '<', $examTermId)
            ->select([
                'mc.mst_courses_id as mst_courses_id',
                'mc.course_name as course_name',
                'mc.course_code',
                'mc.course_credits',
                DB::raw("'$examType' as exam_type"),
                't.term_name as term',
                DB::raw("'$startDate' as start_date"),
                DB::raw("'$endDate' as end_date"),
                'esa.application_status as status',
                'esa.is_approved as is_approved',
                'esac.examination_schedule_applicnt_course_id as selected',
                'ps.university_program_id', 
                'c.program_id',
                'p.name as program_name'
            ])
            ->groupBy('mc.mst_courses_id')
            ->orderBy('mc.mst_courses_id')
            ->get();

            // CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
            //     ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
            //     ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
            //         $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
            //             ->where('acsg.is_active', '=', 'y')
            //             ->where(function($query) {
            //                 $query->where('acsg.name', '=', 'F')
            //                     ->orWhere('acsg.is_cencle_result', '=', 'y');
            //             })
            //             ->where('acsg.student_id', '=', $student_id);
            //     })
            //     ->join('adm_tran_examination_schedule as es', function($join) use ($examination_schedule_id) {
            //         $join->where('es.examination_schedule_id', '=', $examination_schedule_id);
            //     })
            //     ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
            //     ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            //     ->join('adm_tran_program_student as ps', function($join) {
            //         $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
            //             ->where('ps.is_active', '=', 'y');
            //     })
            //     ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
            //     ->join('adm_tran_examination_schedule_application as esa', function ($join) use ($student_id, $program_id) {
            //         $join->on('es.examination_schedule_id', '=', 'esa.examination_schedule_id')
            //             ->where('esa.student_id', '=', $student_id)
            //             ->where('esa.program_id', '=', $program_id); 
            //     })
            //     ->leftJoin('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
            //         $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
            //             ->on('esac.mst_courses_id', '=', 'mc.mst_courses_id');
            //     })
            //     ->where('adm_tran_course_student.user_id', $student_id)
            //     ->where('c.program_id', $program_id) 
            //     ->whereColumn('adm_tran_course_student.term_id', '!=', 'es.term_id')
            //     ->select([
            //         'mc.mst_courses_id as mst_courses_id',
            //         'mc.course_name as course_name',
            //         'mc.course_code',
            //         'mc.course_credits',
            //         'en.name as exam_type',
            //         't.term_name as term',
            //         'es.start_date as start_date',
            //         'es.end_date as end_date',
            //         'esa.application_status as status',
            //         'esa.is_approved as is_approved',
            //         'esac.examination_schedule_applicnt_course_id as selected',
            //         'ps.university_program_id', 
            //         'p.program_id',
            //         'p.name as program_name'
            //     ])
            //     ->groupBy('mst_courses_id')
            //     ->orderBy('mst_courses_id')
            //     ->get();

        $current_program_id = ProgramStudentModel::where('user_id','=',Auth::user()->id)
                                                ->where('is_active','=','y')
                                                ->first()->program_id;

        $this->data['current_program_id'] = $current_program_id;
        $this->data['backlog_program_id'] = $program_id; 
        $this->data['backlogcourses'] = $backlogcourses;
        $this->data['backlogcourses_new'] = $backlogcourses_new;
        $this->data['backlog_count'] = $backlogcourses->count();
        $this->data['student_id'] = $student_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        return view(view_student . '.backlog_exam_enrollment.dabs_new_enrollment', $this->data);     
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
        
        $formHtml = view(view_student.'.backlog_exam_enrollment.rejection_reason', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('student.backlog-exam-enrollment.rejection_reason', $examination_schedule_id)]);
        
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
          ->route('student.backlog-exam-enrollment.dabs_review', ['examination_schedule_id' => $examination_schedule_id, 'program_id' => $program_id])
          ->with('success', 'Courses selected successfully. Please review and confirm your selection.');
        } catch (\Exception $e) {
            //dd($e);
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function dabs_reviewSelectedCourses(Request $request, $examination_schedule_id, $program_id)
    {
        $student_id = Auth::user()->id;
        
        $application = ExaminationScheduleApplication::where('student_id', $student_id)
            ->where('examination_schedule_id', $examination_schedule_id)
            ->where('program_id', $program_id)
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

        $selectedBacklogCourses = ExaminationScheduleApplicantCourse::from('adm_tran_examination_schedule_applicnt_course as esac')
        ->join('adm_tran_examination_schedule_application as esa', 'esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
        ->join('adm_mst_courses as mc', 'esac.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
        ->join('adm_tran_course_student as cs', function($join) use ($student_id) {
            $join->on('cs.course_id', '=', 'c.id')
                ->where('cs.user_id', '=', $student_id);
        })
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esa.examination_schedule_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
        // ->join('adm_tran_course_student_grade as acsg', function($join) use ($student_id) {
        //     $join->on('acsg.mst_course_id', '=', 'esac.mst_courses_id')
        //         ->where('acsg.is_active', '=', 'y')
        //         ->where(function($query) {
        //             $query->where('acsg.name', '=', 'F')
        //                 ->orWhere('acsg.is_cencle_result', '=', 'y');
        //         })
        //         ->where('acsg.student_id', '=', $student_id);
        // })
        ->where('esac.examination_schedule_application_id', $application->examination_schedule_application_id)
        ->whereColumn('es.term_id', '!=', 'cs.term_id')
        ->get();
        $this->data['program_id'] = $program_id;
        $this->data['selectedBacklogCourses'] = $selectedBacklogCourses;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['is_enrollment_finalise'] = $examinationSchedule->is_enrollment_finalise; 
        
        return view(view_student . '.backlog_exam_enrollment.dabs_review', $this->data);     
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
            ->route('student.backlog-exam-enrollment.index')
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
        $program_id = $request->input('program_id');
        
        DB::beginTransaction();
        try {
            $application = ExaminationScheduleApplication::where('student_id', $student_id)
                ->where('examination_schedule_id', $examination_schedule_id)
                ->where('program_id', $program_id)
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
                ->route('student.backlog-exam-enrollment.index')
                ->with('success', 'Application submitted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}