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
        $this->data['university_program_id'] = $request->input('university_program_id');
        
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

        try {
            if ($request->ajax()) {
                $courses = collect([
                    ['id' => 1, 'name' => 'John Doe', 'student_id' => 'Stud1231', 'email' => 'johndoe@gmail.com', 'phone' => '9876543210', 'status' => 'Incomplete'],
                    ['id' => 2, 'name' => 'John Doe', 'student_id' => 'Stud1231', 'email' => 'johndoe@gmail.com', 'phone' => '9876543210', 'status' => 'Approval Pending'],
                    ['id' => 3, 'name' => 'John Doe', 'student_id' => 'Stud1231', 'email' => 'johndoe@gmail.com', 'phone' => '9876543210', 'status' => 'Approved'],
                    ['id' => 4, 'name' => 'John Doe', 'student_id' => 'Stud1231', 'email' => 'johndoe@gmail.com', 'phone' => '9876543210', 'status' => 'Payment Success'],
                ]);
            
                return DataTables::of($courses)
                    ->addIndexColumn()
                    ->addColumn('checkbox', function ($row) {
                        return '<input type="checkbox" class="form-check-input" name="student_ids[]" value="' . $row['id'] . '">';
                    })
                    ->addColumn('name', function ($row) {
                        $shortName = strtoupper(substr($row['name'], 0, 1));
                        $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                        $url = route('exam-enrollment.student_details'); // <-- add this line
                    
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
  
            $this->data['title'] = 'Exam Enrollment';
            $this->data['terms'] = Terms::getClientTerms();
            $program_id = ProgramModel::getClientProgram();
            $this->data['program_id'] = $program_id;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
  
            return view(theme_admin . '.exam_enrollment.index', $this->data);     
        } catch (Exception $e) {
            return null;
        }    
    }

    public function student_details(Request $request)
    {
        $this->data['profile_leftbar'] = view(theme_admin.'.exam_enrollment.user_profile_leftbar')->render();
        return view(theme_admin . '.exam_enrollment.student_details', $this->data);     
    }
    
}
