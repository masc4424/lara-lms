<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Session;
use Redirect;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Course;
use App\common\Utils;
use DateTime;
use DataTables;
use App\Terms;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;

class MentorshipController extends Controller
{
  public function mentorship_session(Request $request)
	{
		if($request->ajax()) {
			try {
		
        return DataTables::of($terms)
          ->addIndexColumn()
          ->addColumn('action', function($row){
              $btn .= '<a href="'.route("mentors.student_details", $mentor_id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';

            return $btn;
          })
          ->rawColumns(['action','term_name'])
          ->make(true);

			}
			catch(Exception $e) {
				return null;
			}
		} else {
        $this->data['dt_ajax_url_all'] = route('mentors.allSessionAjax');
        $this->data['dt_ajax_url_running'] = route('mentors.runningSessionAjax');
        $this->data['dt_ajax_url_upcoming'] = route('mentors.upcomingSessionAjax');
        $this->data['dt_ajax_url_completed'] = route('mentors.completedSessionAjax');
        
        $type = $request->query('type');

        if ($type === 'completed') {
          $this->data['is_new'] = 'completed';
        } else if ($type === 'running') {
          $this->data['is_new'] = 'running';
        } else if ($type === 'upcoming') {
          $this->data['is_new'] = 'upcoming';
        } else {
          $this->data['is_new'] = 'all';
        }
				return view(theme_teacher.'.mentor.mentorship_session', $this->data);
		}      
	}

  public function allSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('session_name', function($row) {
            return 'Mentoship Session  number 5';
        })
        ->addColumn('total_mentee', function($row) {
            return '20';
        })
        ->addColumn('start_time', function($row) {
            return '15:32:00 PM<br><small class="text-muted">on 09-Oct-2025</small>';
        })
        ->addColumn('end_time', function($row) {
            return '15:42:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->addColumn('status', function($row) {
            return 'r';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.session_index").'"
                    class="btn btn-sm btn-primary">
                    Enter Session
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'start_time', 'end_time'])
        ->make(true);
    }
  }

  public function runningSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('session_name', function($row) {
            return 'Mentoship Session  number 5';
        })
        ->addColumn('total_mentee', function($row) {
            return '20';
        })
        ->addColumn('start_time', function($row) {
            return '15:32:00 PM<br><small class="text-muted">on 09-Oct-2025</small>';
        })
        ->addColumn('end_time', function($row) {
            return '15:42:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->addColumn('status', function($row) {
            return 'r';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.session_index").'"
                    class="btn btn-sm btn-primary">
                    Enter Session
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'start_time', 'end_time'])
        ->make(true);
    }
  }

  public function upcomingSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('session_name', function($row) {
            return 'Mentoship Session  number 5';
        })
        ->addColumn('total_mentee', function($row) {
            return '20';
        })
        ->addColumn('start_time', function($row) {
            return '15:32:00 PM<br><small class="text-muted">on 09-Oct-2025</small>';
        })
        ->addColumn('end_time', function($row) {
            return '15:42:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->addColumn('status', function($row) {
            return 'u';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.change_mentor_with_reason").'"
                    class="btn btn-sm btn-outline-primary disabled">
                    View Details
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'start_time', 'end_time'])
        ->make(true);
    }
  }

  public function completedSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('session_name', function($row) {
            return 'Mentoship Session  number 5';
        })
        ->addColumn('total_mentee', function($row) {
            return '20';
        })
        ->addColumn('start_time', function($row) {
            return '15:32:00 PM<br><small class="text-muted">on 09-Oct-2025</small>';
        })
        ->addColumn('end_time', function($row) {
            return '15:42:00 PM<br><small class="text-muted">on 10-Oct-2025</small>';
        })
        ->addColumn('status', function($row) {
            return 'c';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.session_index").'"
                    class="btn btn-sm btn-outline-primary">
                    View Details
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'start_time', 'end_time'])
        ->make(true);
    }
  }

  public function session_index(Request $request)
	{
		if($request->ajax()) {
			try {
		
        return DataTables::of($terms)
          ->addIndexColumn()
          ->addColumn('action', function($row){
              $btn .= '<a href="'.route("mentors.student_details", $mentor_id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';

            return $btn;
          })
          ->rawColumns(['action','term_name'])
          ->make(true);

			}
			catch(Exception $e) {
				return null;
			}
		} else {
        $this->data['dt_ajax_url_all'] = route('mentors.allStudentSessionAjax');
        $this->data['dt_ajax_url_not_started'] = route('mentors.NotstartedStudentSessionAjax');
        $this->data['dt_ajax_url_completed'] = route('mentors.completedStudentSessionAjax');
        
        $type = $request->query('type');

        if ($type === 'yet_to_start') {
          $this->data['is_new'] = 'yet_to_start';
        } else if ($type === 'completed') {
          $this->data['is_new'] = 'completed';
        } else {
          $this->data['is_new'] = 'all';
        }
				return view(theme_teacher.'.mentor.session', $this->data);
		}      
	}

  public function allStudentSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">Brooklyn Simmons</span>
                  <small class="text-muted">192UD8E</small>
                </div>
              </div>';
        })
        ->addColumn('program', function($row) {
            return 'Electronics & Communication';
        })
        ->addColumn('semester', function($row) {
            return '4';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.student_details", $student_id="509").'"
                    class="btn btn-sm btn-primary">
                    Start Session
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

  public function NotstartedStudentSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">Brooklyn Simmons</span>
                  <small class="text-muted">192UD8E</small>
                </div>
              </div>';
        })
        ->addColumn('program', function($row) {
            return 'Electronics & Communication';
        })
        ->addColumn('semester', function($row) {
            return '4';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.student_details", $student_id="509").'"
                    class="btn btn-sm btn-primary">
                    Start Session
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

  public function completedStudentSessionAjax(Request $request)
  {
  	if($request->ajax()) {
      $pending_list = Terms::where(['client_id' => Auth::User()->client_id])->get();
      return DataTables::of($pending_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
            return '
              <div class="d-flex justify-content-start align-items-center user-name">
                <div class="d-flex flex-column">
                  <span class="text-truncate">Brooklyn Simmons</span>
                  <small class="text-muted">192UD8E</small>
                </div>
              </div>';
        })
        ->addColumn('program', function($row) {
            return 'Electronics & Communication';
        })
        ->addColumn('semester', function($row) {
            return '4';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route("mentors.student_details", $student_id="509").'"
                    class="btn btn-sm btn-outline-primary">
                    Edit Session
                  </a>';
          return $btn;
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

  public function student_details(Request $request, $student_id)
  { 
    $this->data['student'] = User::where('id', $student_id)->where('client_id', Auth::user()->client_id)->firstOrFail();
    $this->data['student_profile_data'] = 
    [
      'full_name' => 'John Doe',
      'short_name' => 'JD',
      'dob' => '05-Dec-2005',
      'phone' => '9007263541',
      'email' => 'johndoe@stuarivoo.com',
      'department' => 'Electronics & Communication',
      'semester' => 'Semester II',
      'user_img' => null,
    ];
    $this->data['mentorship_sessions'] = 
    [
      [
        'title' => 'Session 2',
        'date' => '15/07/2025',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. It has survived...'
      ],
      [
        'title' => 'Session 1',
        'date' => '25/10/2024',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text. It has survived...'
      ]
    ];
    return view(theme_teacher.'.mentor.mentor_student_details', $this->data);
  }

  public function addMedicalIncidentRow()
  {
    return response()->json([
      'html' => view(theme_teacher.'.mentor.add_medical_incident')->render()
    ]);
  }
}