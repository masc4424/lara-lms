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
use App\Terms;
use App\Models\MarkingSchemeHeader;
use App\SectionModel;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\Models\MarkingSchemeCourse;
use App\CourseUser;
use App\Models\MarkingScheme;
use App\Models\ResultFormateMarksDivision;
use App\ExaminationScheduleApplicantCourse;
use App\CourseStudentModel;

class ExamEnrollmentController extends Controller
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
        $this->data['examination_schedule_id'] = $request->input('examination_schedule_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        
        try {
            // Check if we're processing a search request with all required params
            if($request->filled('term_id') && $request->filled('examination_schedule_id') && 
            $request->filled('university_program_id') && $request->filled('program_id')) {                
                $term_id = $request->input('term_id');
                $examination_schedule_id = $request->input('examination_schedule_id');
                $university_program_id = $request->input('university_program_id');
                $program_id = $request->input('program_id');
                
                if($request->ajax()) {                
                    $data = ExaminationScheduleApplicantCourse::join('adm_tran_examination_schedule_application as esa','esa.examination_schedule_application_id','=','adm_tran_examination_schedule_applicnt_course.examination_schedule_application_id')
                        ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_id','=','esa.examination_schedule_id')
                        ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esd.examination_schedule_id')
                        ->join('users as u','u.id','=','esa.student_id')
                        //->groupBy('adm_tran_examination_schedule_applicnt_course.mst_courses_id')
                        ->groupBy('esa.student_id')
                        ->where('es.term_id','=', $term_id)
                        ->where('esa.examination_schedule_id','=', $examination_schedule_id)
                        ->where('adm_tran_examination_schedule_applicnt_course.university_program_id','=', $university_program_id)
                        ->where('adm_tran_examination_schedule_applicnt_course.program_id','=', $program_id)
                        ->select(
                            'u.id as id',
                            'u.full_name as name',
                            'u.identification_number as student_id',
                            'u.email as email',
                            'u.mobile as phone',
                            DB::raw("'Incomplete' as status")
                        );
                                                        
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->addColumn('checkbox', function ($row) {
                            return '<input type="checkbox" class="form-check-input" name="student_ids[]" value="' . $row['id'] . '">';
                        })
                        ->addColumn('name', function ($row) use ($request) {
                            $shortName = strtoupper(substr($row['name'], 0, 1));
                            $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                        
                            $examination_schedule_id = $request->input('examination_schedule_id');
                        
                            $url = route('exam-enrollment.student_details', [
                                'student_id' => $row['id'],
                                'examination_schedule_id' => $examination_schedule_id
                            ]);
                        
                            return '<div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                                            ' . $imagePath . '
                                        </div>
                                        <div class="ms-2 text-primary">
                                            <div><a href="' . $url . '" class="text-primary fw-medium">' . $row['name'] . '</a></div>
                                        </div>
                                    </div>';
                        })
                        ->addColumn('student_id', fn($row) => $row['student_id'])
                        ->addColumn('email', fn($row) => $row['email'])
                        ->addColumn('phone', fn($row) => $row['phone'])
                        ->addColumn('status', function ($row) {
                            $badgeClass = match (strtolower($row['status'])) {
                                'incomplete' => 'secondary',
                                'approval pending' => 'warning',
                                'approved' => 'info',
                                'payment success' => 'success',
                                default => 'secondary',
                            };
                        
                            return '<span class="badge bg-label-' . $badgeClass . '">' . $row['status'] . '</span>';
                        })                   
                        ->addColumn('actions', function ($row) {
                            $btn = '<div class="btn-group" role="group">';
                        
                            if (strtolower($row['status']) == 'incomplete') {
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-outline-primary">
                                            Send Alert
                                        </a>';
                            }
                        
                            if (strtolower($row['status']) == 'approval pending') {
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-primary">
                                            Approve
                                        </a>';
                            }
                        
                            if (strtolower($row['status']) == 'approved') {
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="Edit">
                                            <i class="ti ti-pencil"></i>
                                        </a>';
                            }
                        
                            if (strtolower($row['status']) == 'payment success') {
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>';
                        
                                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon" title="Download">
                                            <i class="ti ti-download"></i>
                                        </a>';
                            }
                        
                            $btn .= '</div>';
                        
                            return $btn;
                        })
                    
                        ->rawColumns(['checkbox', 'name', 'status', 'actions'])
                        ->make(true);
                }
            }            

            $this->data['title'] = 'Exam Enrollment';
            $this->data['terms'] = Terms::getClientTerms();

            return view(theme_admin . '.exam_enrollment.index', $this->data);     
        } catch (Exception $e) {
            // Log the error for debugging
            \Log::error('Error in exam enrollment: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'An error occurred while processing your request.'], 500);
            }
            
            return view(theme_admin . '.exam_enrollment.index', $this->data)->withErrors(['error' => 'An error occurred. Please try again.']);
        }    
    }

    public function student_details(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;
        $student_id = $request->student_id;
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
        $this->data['profile_leftbar'] = view(theme_admin.'.exam_enrollment.user_profile_leftbar')->render();
        return view(theme_admin . '.exam_enrollment.student_details', $this->data);     
    }
    
}
