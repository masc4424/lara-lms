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
use Carbon;
use Session;
use DB;
use Auth;
use DataTables;
use App\ProgramModel;
use App\Models\ExamScheduleModel;
use App\UniversityProgramModel;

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
                    ['exam_type' => 'Unit Test 5', 'term' => 'Winter Semester', 'start_date' => '04/25/2018', 'end_date' => '04/25/2018', 'status' => 'Pending'],
                    ['exam_type' => 'Unit Test 5', 'term' => 'Winter Semester', 'start_date' => '04/25/2018', 'end_date' => '04/25/2018', 'status' => 'In Progress'],
                    ['exam_type' => 'Unit Test 5', 'term' => 'Winter Semester', 'start_date' => '04/25/2018', 'end_date' => '04/25/2018', 'status' => 'Payment Success'],
                ]);
            
                return DataTables::of($courses)
                    ->addIndexColumn()
                    ->addColumn('exam_type', fn($row) => $row['exam_type'])
                    ->addColumn('term', fn($row) => $row['term'])
                    ->addColumn('start_date', fn($row) => $row['start_date'])
                    ->addColumn('end_date', fn($row) => $row['end_date'])
                    ->addColumn('status', function ($row) {
                        $badgeClass = match (strtolower($row['status'])) {
                            'pending' => 'warning',
                            'in progress' => 'info',
                            'payment success' => 'success',
                        };
                    
                        return '<span class="badge bg-label-' . $badgeClass . '">' . $row['status'] . '</span>';
                    })                   
                    ->addColumn('actions', function ($row) {
                        $btn = '<div class="btn-group" role="group">';
                    
                        if (strtolower($row['status']) == 'pending') {
                          $btn .= '<a href="' . route('student.exam-enrollment.new_enrollment') . '" class="btn btn-sm btn-primary">
                                        Enrollment Form
                                    </a>';              
                        }
                    
                        if (strtolower($row['status']) == 'in progress') {
                          $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-success">
                                      Pay Now
                                    </a>';
      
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
                    
                
                    ->rawColumns(['status', 'actions'])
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
      return view(view_student . '.exam_enrollment.new_enrollment');     
    }
    
}
