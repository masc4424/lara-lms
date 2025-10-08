<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use App\RoutineModel;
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
use App\AcademicGroupModel;
use App\RoutineCategory;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\ProgramModel;
use App\CommonModel;
use App\ClientSettingsValueModel;
use App\Models\VenueModel;
use App\Models\ActivityLog;
use App\Models\MentorAssign;
use App\Models\MentorDiractory;
use App\Models\MentorDiractoryRating;
use App\Models\MentorDiractoryMedicalDetails;
use App\Models\Incr;
use Illuminate\Support\Facades\Log;

class MentorshipController extends Controller
{
  public function mentorship_session(Request $request)
	{
        $this->data['dt_ajax_url_all'] = route('teacher.mentors.allSessionAjax');
        $this->data['dt_ajax_url_running'] = route('teacher.mentors.runningSessionAjax');
        $this->data['dt_ajax_url_upcoming'] = route('teacher.mentors.upcomingSessionAjax');
        $this->data['dt_ajax_url_completed'] = route('teacher.mentors.completedSessionAjax');
        
        $type = $request->query('type');

        if ($type === 'completed') {
          $this->data['is_new'] = 'completed';
        } else {
          $this->data['is_new'] = 'upcoming';
        }
				return view(theme_teacher.'.mentor.mentorship_session', $this->data);
	}

    private function getAllMentorSessions()
    {
        $sessions = RoutineHeaderModel::join('users as u', 'u.id', 'adm_tran_routine_header.user_id')
            ->join('adm_tran_mentor_assign as ma', 'ma.teacher__id', 'adm_tran_routine_header.user_id')
            ->join('adm_tran_routine as r','r.routine_header_id','adm_tran_routine_header.routine_header_id')
            ->select([
                'r.*',
                'adm_tran_routine_header.duration as duration',
                'u.full_name as user_name',
                'u.created_at as user_created_at',
                'ma.created_at as mentor_assign_created_at'
            ])
            ->where('ma.is_active', 'y')
            ->where('adm_tran_routine_header.user_id', Auth::user()->id)
            ->where(['adm_tran_routine_header.routine_categories' => 'Mentor Session'])
            ->groupBy('r.routine_id')   
            ->orderBy('r.date','desc')
            ->orderBy('r.start_time','desc')
            ->get();
    
            $total = $sessions->count();
            return $sessions->values()->map(function ($row, $index) use ($total) {
                $row->session_number = $total - $index;   
                return $row;
            });
            
    }
  
    public function upcomingSessionAjax(Request $request)
    {
        if ($request->ajax()) {
            Carbon::setLocale('en');

            $sessions = $this->getAllMentorSessions();

            $pending_list = $sessions->filter(function ($row) {
                try {
                    $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $row->date . ' ' . $row->start_time);
                    $endDateTime = $startDateTime->copy()->addMinutes($row->duration ?? 60);

                    $row->start_datetime = $startDateTime;
                    $row->end_datetime = $endDateTime;

                    return $endDateTime->greaterThan(now());
                } catch (Exception $e) {
                    Log::error("DateTime error: " . $e->getMessage());
                    return false;
                }
            });

            $pending_list = $pending_list->map(function ($row) {
                $row->status = now()->between($row->start_datetime, $row->end_datetime) ? 'r' : 'u';
                return $row;
            });

            $pending_list = $pending_list->sortByDesc(function ($row) {
                return $row->status === 'r' ? 1 : 0;
            })->values();
            //dd($pending_list);

            return DataTables::of($pending_list)
                ->addIndexColumn()
                ->addColumn('session_name', fn($row) => 'Mentorship Session No. ' . $row->session_number)
                ->addColumn('total_mentee', fn($row) => MentorAssign::where('teacher__id', $row->user_id)
                    ->where('is_active', 'y')
                    ->count('student_id'))
                ->addColumn('start_time', fn($row) =>
                    $row->start_datetime->format('h:i:s A') .
                    '<br><small class="text-muted">on ' . $row->start_datetime->format('d-M-Y') . '</small>'
                )
                ->addColumn('end_time', fn($row) =>
                    $row->end_datetime->format('h:i:s A') .
                    '<br><small class="text-muted">on ' . $row->end_datetime->format('d-M-Y') . '</small>'
                )
                ->addColumn('status', fn($row) => $row->status)
                ->addColumn('action', function ($row) {
                  if(permissionCheck(['teacher_mentorship_enter_session','All Permission'])){
                    if ($row->status === 'r') {
                        return '<a href="' . route("teacher.mentors.session_index",$row->routine_id) . '" class="btn btn-sm btn-primary">Enter Session</a>';
                    } else {
                        return '<a href="' . route("teacher.mentors.session_index", $row->routine_id) . '" class="btn btn-sm btn-primary disabled">Enter Session</a>';
                    }
                  }
                  return '';
                })
                ->rawColumns(['action', 'start_time', 'end_time'])
                ->make(true);
        }
    }

    public function completedSessionAjax(Request $request)
    {
        if ($request->ajax()) {
            Carbon::setLocale('en');

            $sessions = $this->getAllMentorSessions();

            // Filter completed sessions
            $pending_list = $sessions->filter(function ($row) {
                try {
                    $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $row->date . ' ' . $row->start_time);
                    $endDateTime = $startDateTime->copy()->addMinutes($row->duration ?? 60);

                    $row->start_datetime = $startDateTime;
                    $row->end_datetime = $endDateTime;

                    return $endDateTime->lessThanOrEqualTo(now());
                } catch (Exception $e) {
                    Log::error("DateTime error: " . $e->getMessage());
                    return false;
                }
            });

            $pending_list = $pending_list->map(function ($row) {
                $row->status = 'c';
                return $row;
            });

            return DataTables::of($pending_list)
                ->addIndexColumn()
                ->addColumn('session_name', fn($row) => 'Mentorship Session No. ' . $row->session_number)
                ->addColumn('total_mentee', fn($row) =>MentorAssign::where('teacher__id', $row->user_id)
                    ->where('is_active', 'y')
                    ->count('student_id'))
                ->addColumn('start_time', fn($row) =>
                    $row->start_datetime->format('h:i:s A') .
                    '<br><small class="text-muted">on ' . $row->start_datetime->format('d-M-Y') . '</small>'
                )
                ->addColumn('end_time', fn($row) =>
                    $row->end_datetime->format('h:i:s A') .
                    '<br><small class="text-muted">on ' . $row->end_datetime->format('d-M-Y') . '</small>'
                )
                ->addColumn('status', fn($row) => $row->status)
                ->addColumn('action', function($row) {
                  if (permissionCheck(['teacher_mentorship_view_session_details','All Permission'])) {
                      return '<a href="' . route("teacher.mentors.completed_session", $row->routine_id) . '" class="btn btn-sm btn-outline-primary">View Details</a>';
                  }
                  return '';
                })              
                ->rawColumns(['action', 'start_time', 'end_time'])
                ->make(true);
        }
    }

  
  public function session_index(Request $request, $routine_id)
	{
    //$routine = RoutineModel::where('routine_header_id', $routine_header_id)->first();
    //$routine_id = $routine->routine_id;
    $sessions = $this->getAllMentorSessions();

    $currentSession = $sessions->firstWhere('routine_id', $routine_id);

    $this->data['dt_ajax_url_all'] = route('teacher.mentors.allStudentSessionAjax',$routine_id);
    $this->data['dt_ajax_url_not_started'] = route('teacher.mentors.NotstartedStudentSessionAjax', $routine_id);
    $this->data['dt_ajax_url_completed'] = route('teacher.mentors.completedStudentSessionAjax',$routine_id);
        
    $type = $request->query('type');

    if ($type === 'yet_to_start') {
      $this->data['is_new'] = 'yet_to_start';
    } else if ($type === 'completed') {
      $this->data['is_new'] = 'completed';
    } else {
      $this->data['is_new'] = 'all';
    }
    $this->data['routine_id'] = $routine_id;
    $this->data['mentorship_name'] = $currentSession 
        ? 'Mentorship Session No. ' . $currentSession->session_number
        : 'Mentorship Session';

		return view(theme_teacher.'.mentor.session', $this->data);     
	}

  public function completed_session(Request $request, $routine_id)
	{
    $sessions = $this->getAllMentorSessions();

    $currentSession = $sessions->firstWhere('routine_id', $routine_id);

    $this->data['dt_ajax_url_completed'] = route('teacher.mentors.completedStudentSessionAjax',$routine_id);
        
    $this->data['routine_id'] = $routine_id;
    $this->data['mentorship_name'] = $currentSession 
        ? 'Mentorship Session No. ' . $currentSession->session_number
        : 'Mentorship Session';

		return view(theme_teacher.'.mentor.completed_session', $this->data);     
	}

  public function allStudentSessionAjax(Request $request, $routine_id)
  {
  	if($request->ajax()) {
      $student_list = User::join('adm_tran_mentor_assign as ma','ma.student_id','users.id')
      ->join('adm_tran_program_student as ps',function($join) {
        $join->on('ps.user_id','users.id')
            ->where('ps.is_active','y');
      })
      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
      ->leftJoin('adm_tran_mentor_diractory as md', function($join) use ($routine_id){
        $join->on('md.student_id','=','ma.student_id')
             ->where('md.routine_id',$routine_id)
             ->where('md.teacher_id', Auth::id())
             ->where('md.client_id', Auth::user()->client_id);
        })    
      ->where('ma.is_active','y')
      ->where('ma.teacher__id',Auth::user()->id)
      ->where('users.user_type','s')
      ->where('users.client_id',Auth::User()->client_id)
      ->where('users.is_deleted','n')
      ->orderBy('users.id', 'desc')
      ->select([
        'users.*',
        'up.name as program_name',
        'p.name as semester_name',
        DB::raw('ast.name as account_name'),
        'md.mentor_diractory_id as mentor_diractory_id',
      ])
      ->get();

      return DataTables::of($student_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
          return '<div class="d-flex justify-content-start align-items-center user-name">
          <div class="d-flex flex-column">
            <span class="emp_name text-truncate">'.$row->full_name.'</span>
            <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
          </div>
        </div>';
        })
        ->addColumn('program', function($row) {
          return $row->program_name;
        })
        ->addColumn('semester', function($row) {
          return $row->semester_name;
        })
        ->addColumn('action', function($row) use ($routine_id) {
            if (!empty($row->mentor_diractory_id)) {
              if (permissionCheck(['teacher_mentorship_edit_or_start_session','All Permission'])) {
                return '<a href="'.route("teacher.mentors.student_details", [$row->id, $routine_id]).'"
                            class="btn btn-sm btn-outline-primary">
                            Edit Session
                        </a>';
                }
                return '';
          } else {
            $timestamp = now()->timestamp; 
            if (permissionCheck(['teacher_mentorship_edit_or_start_session','All Permission'])) {

            return '<a href="'.route("teacher.mentors.student_details", [$row->id, $routine_id, 'ts' => $timestamp]).'"
                        class="btn btn-sm btn-primary">
                        Start Session
                    </a>';
            }
            return '';
          }
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

  public function NotstartedStudentSessionAjax(Request $request, $routine_id)
  {
  	if($request->ajax()) {
      $student_list = User::join('adm_tran_mentor_assign as ma','ma.student_id','users.id')
      ->join('adm_tran_program_student as ps',function($join) {
        $join->on('ps.user_id','users.id')
            ->where('ps.is_active','y');
      })
      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
      ->leftJoin('adm_tran_mentor_diractory as md', function($join) use ($routine_id){
        $join->on('md.student_id','ma.student_id')
        ->where('md.routine_id',$routine_id)
        ->where('md.teacher_id', Auth::user()->id);
      })
      ->where('ma.is_active','y')
      ->where('ma.teacher__id',Auth::user()->id)
      ->where('users.user_type','s')
      ->where('users.client_id',Auth::User()->client_id)
      ->where('users.is_deleted','n')
      ->whereNull('md.mentor_diractory_id')
      ->orderBy('users.id', 'desc')
      ->select([
        'users.*',
        'up.name as program_name',
        'p.name as semester_name',
        DB::raw('ast.name as account_name'),
        'md.mentor_diractory_id as mentor_diractory_id',
      ])
      ->get();

      return DataTables::of($student_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
          return '<div class="d-flex justify-content-start align-items-center user-name">
          <div class="d-flex flex-column">
            <span class="emp_name text-truncate">'.$row->full_name.'</span>
            <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
          </div>
        </div>';
        })
        ->addColumn('program', function($row) {
          return $row->program_name;
        })
        ->addColumn('semester', function($row) {
          return $row->semester_name;
        })
        ->addColumn('action', function($row) use($routine_id) {
            $timestamp = now()->timestamp; // generate at click time
            if (permissionCheck(['teacher_mentorship_edit_or_start_session','All Permission'])) {
            return '<a href="'.route("teacher.mentors.student_details", [$row->id, $routine_id, 'ts' => $timestamp]).'"
                        class="btn btn-sm btn-primary">
                        Start Session
                    </a>';
            }
            return '';
          
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

  public function completedStudentSessionAjax(Request $request, $routine_id)
  {
  	if($request->ajax()) {
      $student_list = User::join('adm_tran_mentor_assign as ma','ma.student_id','users.id')
      ->join('adm_tran_program_student as ps',function($join) {
        $join->on('ps.user_id','users.id')
            ->where('ps.is_active','y');
      })
      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
      ->leftJoin('adm_tran_mentor_diractory as md', function($join) use ($routine_id){
        $join->on('md.student_id','ma.student_id')
        ->where('md.routine_id',$routine_id)
        ->where('md.teacher_id', Auth::user()->id);
      })
      ->where('ma.is_active','y')
      ->where('ma.teacher__id',Auth::user()->id)
      ->where('users.user_type','s')
      ->where('users.client_id',Auth::User()->client_id)
      ->where('users.is_deleted','n')
      ->whereNotNull('md.mentor_diractory_id')
      ->orderBy('users.id', 'desc')
      ->select([
        'users.*',
        'up.name as program_name',
        'p.name as semester_name',
        DB::raw('ast.name as account_name'),
        'md.mentor_diractory_id as mentor_diractory_id',
      ])
      ->get();

      return DataTables::of($student_list)
        ->addIndexColumn()
        ->addColumn('student_name', function($row) {
          return '<div class="d-flex justify-content-start align-items-center user-name">
          <div class="d-flex flex-column">
            <span class="emp_name text-truncate">'.$row->full_name.'</span>
            <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
          </div>
        </div>';
        })
        ->addColumn('program', function($row) {
          return $row->program_name;
        })
        ->addColumn('semester', function($row) {
          return $row->semester_name;
        })
        ->addColumn('action', function($row) use($routine_id) {
          if (permissionCheck(['teacher_mentorship_edit_or_start_session','All Permission'])) {

              return '<a href="'.route("teacher.mentors.student_details", [$row->id, $routine_id]).'"
            class="btn btn-sm btn-outline-primary">
            Edit Session
          </a>';
          }
          return '';
          
        })
        ->rawColumns(['action', 'student_name'])
        ->make(true);
    }
  }

    // public function student_details(Request $request, $student_id, $routine_id)
    // {
    //   $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
    //           $join->on('ps.user_id', '=', 'users.id')->where('ps.is_active', 'y');
    //       })
    //       ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
    //       ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
    //       ->where('users.id', $student_id)
    //       ->where('users.client_id', Auth::user()->client_id)
    //       ->select(['users.*','up.name as program_name','p.name as semester_name'])
    //       ->firstOrFail();
  
    //   $this->data['student_profile_data'] = [
    //       'full_name'  => $this->data['student']->full_name,
    //       'short_name' => collect(explode(' ', $this->data['student']->full_name))->filter()->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))->join(''),
    //       'dob'        => $this->data['student']->dob,
    //       'phone'      => $this->data['student']->mobile,
    //       'email'      => $this->data['student']->email,
    //       'department' => $this->data['student']->program_name,
    //       'semester'   => $this->data['student']->semester_name,
    //       'user_img'   => $this->data['student']->user_img,
    //   ];
  
    //   $routine_header = RoutineModel::where('routine_id', $routine_id)->first();
    //   if (!$routine_header) {
    //       abort(404, 'Routine not found');
    //   }
    //   $routine_header_id = $routine_header->routine_header_id;
  
    //   $sessions = $this->getAllMentorSessions();
    //   $currentSession = $sessions->firstWhere('routine_header_id', $routine_header_id);
    //   $this->data['mentorship_name'] = $currentSession
    //       ? 'Mentorship Session No. ' . $currentSession->session_number
    //       : 'Mentorship Session';
  
    //   $mentorDirectory = DB::table('adm_tran_mentor_diractory')
    //       ->where('routine_id', $routine_id)
    //       ->where('student_id', $student_id)
    //       ->where('teacher_id', Auth::id())
    //       ->where('client_id', Auth::user()->client_id)
    //       ->first();
  
    //   $this->data['session_details'] = $mentorDirectory;
  
    //   $this->data['medical_incidents'] = [];
    //   if ($mentorDirectory) {
    //       $this->data['medical_incidents'] = DB::table('adm_tran_mentor_diractory_medical_details')
    //           ->where('mentor_diractory_id', $mentorDirectory->mentor_diractory_id)
    //           ->orderBy('incident_date','desc')
    //           ->get();
    //   }
  
    //   $completed_sessions = $sessions->filter(function ($row) {
    //       try {
    //           $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $row->start_date . ' ' . $row->start_time);
    //           $endDateTime   = $startDateTime->copy()->addMinutes($row->duration ?? 60);
    //           return $endDateTime->lessThanOrEqualTo(now());
    //       } catch (\Exception $e) {
    //           return false;
    //       }
    //   });
  
    //   $this->data['mentorship_sessions'] = $completed_sessions->map(function ($row) use ($student_id) {
    //       // pull saved notes for this specific routine (if any)
    //       $dir = DB::table('adm_tran_mentor_diractory')
    //           ->where('routine_id', $row->routine_id)
    //           ->where('student_id', $student_id)
    //           ->where('teacher_id', Auth::id())
    //           ->where('client_id', Auth::user()->client_id)
    //           ->first();
  
    //       $incidents = collect();
    //       if ($dir) {
    //           $incidents = DB::table('adm_tran_mentor_diractory_medical_details')
    //               ->where('mentor_diractory_id', $dir->mentor_diractory_id)
    //               ->orderBy('incident_date','desc')
    //               ->get();
    //       }
  
    //       return [
    //           'title'     => 'Mentorship Session No. ' . $row->session_number,
    //           'date'      => \Carbon\Carbon::parse($row->start_date)->format('d-M-Y'),
    //           'agenda'    => $dir->agenda_desc ?? ($row->agenda ?? 'No agenda recorded'),
    //           'solution'  => $dir->notes ?? ($row->solution ?? 'No solution recorded'),
    //           'incidents' => $incidents,
    //       ];
    //   });
  
    //   // 6) ids
    //   $this->data['student_id'] = $student_id;
    //   $this->data['routine_id'] = $routine_id;
  
    //   return view(theme_teacher.'.mentor.mentor_student_details', $this->data);
    // }

   
  //   public function student_details(Request $request, $student_id, $routine_id)
  //   {
  //   // 1) Student info
  //   $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
  //           $join->on('ps.user_id', '=', 'users.id')->where('ps.is_active', 'y');
  //       })
  //       ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
  //       ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
  //       ->where('users.id', $student_id)
  //       ->where('users.client_id', Auth::user()->client_id)
  //       ->select(['users.*','up.name as program_name','p.name as semester_name'])
  //       ->firstOrFail();

  //   $this->data['student_profile_data'] = [
  //       'full_name'  => $this->data['student']->full_name,
  //       'short_name' => collect(explode(' ', $this->data['student']->full_name))
  //                       ->filter()
  //                       ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
  //                       ->join(''),
  //       'dob'        => $this->data['student']->dob,
  //       'phone'      => $this->data['student']->mobile,
  //       'email'      => $this->data['student']->email,
  //       'department' => $this->data['student']->program_name,
  //       'semester'   => $this->data['student']->semester_name,
  //       'user_img'   => $this->data['student']->user_img,
  //   ];

  //   // 2) Routine header
  //   $routine_header = RoutineModel::where('routine_id', $routine_id)->first();
  //   if (!$routine_header) {
  //       abort(404, 'Routine not found');
  //   }
  //   $routine_header_id = $routine_header->routine_header_id;

  //   // 3) All mentor sessions
  //   $sessions = $this->getAllMentorSessions();
  //   $currentSession = $sessions->firstWhere('routine_header_id', $routine_header_id);

  //   $this->data['mentorship_name'] = $currentSession
  //       ? 'Mentorship Session No. ' . $currentSession->session_number
  //       : 'Mentorship Session';

  //   // 4) Current session details
  //   $mentorDirectory = DB::table('adm_tran_mentor_diractory')
  //       ->where('routine_id', $routine_id)
  //       ->where('student_id', $student_id)
  //       ->where('teacher_id', Auth::id())
  //       ->where('client_id', Auth::user()->client_id)
  //       ->first();

  //   $this->data['session_details'] = $mentorDirectory;

  //   // 5) Incidents for current session
  //   $this->data['medical_incidents'] = [];
  //   if ($mentorDirectory) {
  //       $this->data['medical_incidents'] = DB::table('adm_tran_mentor_diractory_medical_details')
  //           ->where('mentor_diractory_id', $mentorDirectory->mentor_diractory_id)
  //           ->orderBy('incident_date','desc')
  //           ->get();
  //   }

  //   // 6) Completed sessions (only past ones)
  //   $completed_sessions = $sessions->filter(function ($row) {
  //       try {
  //           $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $row->start_date . ' ' . $row->start_time);
  //           $endDateTime   = $startDateTime->copy()->addMinutes($row->duration ?? 60);
  //           return $endDateTime->lessThanOrEqualTo(now());
  //       } catch (\Exception $e) {
  //           return false;
  //       }
  //   });

  //   // 7) Build mentorship sessions list
  //   $this->data['mentorship_sessions'] = $completed_sessions->map(function ($row) use ($student_id) {
  //       // pull saved notes for this specific routine (if any)
  //       $dir = DB::table('adm_tran_mentor_diractory')
  //           ->where('routine_id', $row->routine_id)
  //           ->where('student_id', $student_id)
  //           ->where('teacher_id', Auth::id())
  //           ->where('client_id', Auth::user()->client_id)
  //           ->first();

  //       // incidents for this specific directory
  //       $incidents = collect();
  //       if ($dir) {
  //           $incidents = DB::table('adm_tran_mentor_diractory_medical_details')
  //               ->where('mentor_diractory_id', $dir->mentor_diractory_id)
  //               ->orderBy('incident_date','desc')
  //               ->get();
  //       }

  //       return [
  //           'title'     => 'Mentorship Session No. ' . $row->session_number,
  //           'date'      => \Carbon\Carbon::parse($row->start_date)->format('d-M-Y'),
  //           'agenda'    => $dir->agenda_desc ?? ($row->agenda ?? 'No agenda recorded'),
  //           'solution'  => $dir->notes ?? ($row->solution ?? 'No solution recorded'),
  //           'incidents' => $incidents,
  //       ];
  //   });

  //   // 8) ids
  //   $this->data['student_id'] = $student_id;
  //   $this->data['routine_id'] = $routine_id;

  //   return view(theme_teacher.'.mentor.mentor_student_details', $this->data);
  // }

  // public function student_details(Request $request, $student_id, $routine_id)
  // {
  //     $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
  //             $join->on('ps.user_id', '=', 'users.id')
  //                  ->where('ps.is_active', 'y');
  //         })
  //         ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
  //         ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
  //         ->where('users.id', $student_id)
  //         ->where('users.client_id', Auth::user()->client_id) 
  //         ->select([
  //             'users.*',
  //             'up.name as program_name',
  //             'p.name as semester_name'
  //         ])
  //         ->firstOrFail();
  
  //     $this->data['student_profile_data'] = [
  //         'full_name'  => $this->data['student']->full_name,
  //         'short_name' => collect(explode(' ', $this->data['student']->full_name))
  //                         ->filter()
  //                         ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
  //                         ->join(''),
  //         'dob'        => $this->data['student']->dob,
  //         'phone'      => $this->data['student']->mobile,
  //         'email'      => $this->data['student']->email,
  //         'department' => $this->data['student']->program_name,
  //         'semester'   => $this->data['student']->semester_name,
  //         'user_img'   => $this->data['student']->user_img,
  //     ];
  
  //     $routine = RoutineModel::where('routine_id', $routine_id)->first();
  //     if (!$routine) {
  //         abort(404, 'Routine not found');
  //     }
  //     $routine_header_id = $routine->routine_header_id;
  
  //     $all_sessions = RoutineHeaderModel::join('adm_tran_mentor_assign as ma','ma.teacher__id','adm_tran_routine_header.user_id')
  //         ->join('adm_tran_routine as r','r.routine_header_id','adm_tran_routine_header.routine_header_id')
  //         ->where('ma.student_id', $student_id)
  //         ->where('ma.client_id', Auth::user()->client_id)
  //         ->where('adm_tran_routine_header.routine_categories', 'Mentor Session')
  //         ->select([
  //             'adm_tran_routine_header.routine_header_id',
  //             'adm_tran_routine_header.start_date as header_start_date',
  //             'adm_tran_routine_header.user_id',
  //             'r.routine_id',
  //             'r.date as date',
  //             'r.end_time'
  //         ])
  //         ->groupBy('r.routine_id')
  //         ->orderBy('r.date')
  //         ->get();
  
  //     // Find current session position in chronological order
  //     $currentSessionIndex = null;
  //     foreach ($all_sessions as $index => $session) {
  //         if ($session->routine_id == $routine_id) {
  //             $currentSessionIndex = $index;
  //             break;
  //         }
  //     }
  
  //     $completed_sessions = $all_sessions->filter(function ($row) use ($routine_id) {
  //         return $row->routine_id != $routine_id; // exclude current
  //     });
  
  //     $this->data['mentorship_sessions'] = $completed_sessions->values()->map(function ($row, $index) use ($student_id, $all_sessions, $routine_id) {
  //         $dir = DB::table('adm_tran_mentor_diractory')
  //             ->where('routine_id', $row->routine_id)
  //             ->where('student_id', $student_id)
  //             ->where('teacher_id', $row->user_id)
  //             ->where('client_id', Auth::user()->client_id)
  //             ->first();
  
  //         if (!$dir) {
  //             return null;
  //         }
  
  //         $rating = DB::table('adm_tran_mentor_diractory_rating')
  //             ->where('mentor_diractory_id', $dir->mentor_diractory_id)
  //             ->where('student_id', $student_id)
  //             ->where('client_id', Auth::user()->client_id)
  //             ->value('number_of_rating');
  
  //         $incidents = DB::table('adm_tran_mentor_diractory_medical_details')
  //             ->where('mentor_diractory_id', $dir->mentor_diractory_id)
  //             ->orderBy('incident_date','desc')
  //             ->get();
  
  //         // Find the correct session number based on chronological position
  //         $sessionNumber = null;
  //         foreach ($all_sessions as $sessionIndex => $session) {
  //             if ($session->routine_id == $row->routine_id) {
  //                 $sessionNumber = $sessionIndex + 1;
  //                 break;
  //             }
  //         }
  
  //         return [
  //             'mentor_diractory_id' => $dir->mentor_diractory_id,
  //             'routine_id'          => $row->routine_id,
  //             'teacher_id'          => $row->user_id,
  //             'title'               => 'Mentorship Session No. ' . $sessionNumber,
  //             'date'                => Carbon::parse($row->date)->format('d-M-Y'),
  //             'agenda'              => $dir->agenda_desc ?? 'No agenda recorded',
  //             'solution'            => $dir->notes ?? 'No notes recorded',
  //             'rating'              => $rating,
  //             'incidents'           => $incidents,
  //         ];
  //     })
  //     ->filter()
  //     ->values();

  //     $sessions = $this->getAllMentorSessions();
  //     $currentSession = $sessions->firstWhere('routine_header_id', $routine_header_id);
  
  //     // Set the correct mentorship name using the same logic as session_index
  //     $this->data['mentorship_name'] = $currentSession 
  //         ? 'Mentorship Session No. ' . $currentSession->session_number
  //         : 'Mentorship Session';
  
  //     $this->data['session_details'] = DB::table('adm_tran_mentor_diractory')
  //         ->where('routine_id', $routine_id)
  //         ->where('student_id', $student_id)
  //         ->where('teacher_id', Auth::id())
  //         ->where('client_id', Auth::user()->client_id)
  //         ->first();
  
  //     $this->data['medical_incidents'] = [];
  //     if ($this->data['session_details']) {
  //         $this->data['medical_incidents'] = DB::table('adm_tran_mentor_diractory_medical_details')
  //             ->where('mentor_diractory_id', $this->data['session_details']->mentor_diractory_id)
  //             ->orderBy('incident_date','desc')
  //             ->get();
  //     }
  
  //     $this->data['student_id'] = $student_id;
  //     $this->data['routine_id'] = $routine_id;
  
  //     return view(theme_teacher.'.mentor.mentor_student_details', $this->data);
  // }
  
    public function student_details(Request $request, $student_id, $routine_id)
    {
        $sessiontime = MentorDiractory::where('routine_id', $routine_id)
        ->where('student_id', $student_id)
        ->where('teacher_id', Auth::id())
        ->where('client_id', Auth::user()->client_id)
        ->first();

        if ($sessiontime) {
            $this->data['session_timestamp'] = $sessiontime->created_at->format('d-M-Y H:i:s');
        } else {
            $ts = $request->get('ts');
            $this->data['session_timestamp'] = $ts 
                ? Carbon::createFromTimestamp($ts)->format('d-M-Y H:i:s')
                : now()->format('d-M-Y H:i:s');
        }

        $this->data['session_details'] = $sessiontime;

        $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
              $join->on('ps.user_id', '=', 'users.id')
                   ->where('ps.is_active', 'y');
          })
          ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
          ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
          ->where('users.id', $student_id)
          ->where('users.client_id', Auth::user()->client_id) 
          ->select([
              'users.*',
              'up.name as program_name',
              'p.name as semester_name'
          ])
          ->firstOrFail();
  
      $this->data['student_profile_data'] = [
          'full_name'  => $this->data['student']->full_name,
          'short_name' => collect(explode(' ', $this->data['student']->full_name))
                          ->filter()
                          ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                          ->join(''),
          'dob'        => $this->data['student']->dob,
          'phone'      => $this->data['student']->mobile,
          'email'      => $this->data['student']->email,
          'department' => $this->data['student']->program_name,
          'semester'   => $this->data['student']->semester_name,
          'user_img'   => $this->data['student']->user_img,
      ];
  
      $routine = RoutineModel::where('routine_id', $routine_id)->first();
      if (!$routine) {
          abort(404, 'Routine not found');
      }
      //$routine_header_id = $routine->routine_header_id;
  
      $all_sessions = RoutineModel::join('adm_tran_mentor_assign as ma','ma.teacher__id','adm_tran_routine.user_id')
          //->join('adm_tran_routine as r','r.routine_header_id','adm_tran_routine_header.routine_header_id')
          ->where('ma.student_id', $student_id)
          ->where('ma.client_id', Auth::user()->client_id)
          ->where('ma.teacher__id', Auth::user()->id) // Add this filter for current teacher only
          ->where('adm_tran_routine.routine_categories', 'Mentor Session')
          ->select([
              'adm_tran_routine.routine_id',
              'adm_tran_routine.date as header_start_date',
              'adm_tran_routine.user_id',
              'adm_tran_routine.routine_id',
              'adm_tran_routine.date as date',
              'adm_tran_routine.end_time'
          ])
          ->groupBy('adm_tran_routine.routine_id')
          ->orderBy('adm_tran_routine.date')
          ->get();
  
      try {
          $sessions = $this->getAllMentorSessions();
          $currentSession = $sessions->firstWhere('routine_id', $routine_id);
          
          $sessionNumberMap = [];
          foreach ($sessions as $session) {
              foreach ($all_sessions as $allSession) {
                  if ($allSession->routine_id == $session->routine_id) {
                      $sessionNumberMap[$allSession->routine_id] = $session->session_number;
                      break;
                  }
              }
          }
      } catch (Exception $e) {
          // Fallback if getAllMentorSessions() doesn't exist
          $sessions = collect();
          $currentSession = null;
          $sessionNumberMap = [];
          
          foreach ($all_sessions as $index => $session) {
              $sessionNumberMap[$session->routine_id] = $index + 1;
          }
      }
  
      $completed_sessions = $all_sessions->filter(function ($row) use ($routine_id) {
          return $row->routine_id != $routine_id; // exclude current
      });
  
      // Keep original mentorship_sessions for backward compatibility
      $this->data['mentorship_sessions'] = $completed_sessions->values()->map(function ($row, $index) use ($student_id, $sessionNumberMap) {
          $dir = MentorDiractory::where('routine_id', $row->routine_id)
              ->where('student_id', $student_id)
              ->where('teacher_id', $row->user_id)
              ->where('client_id', Auth::user()->client_id)
              ->first();
  
          if (!$dir) {
              return null;
          }
  
          $rating = MentorDiractoryRating::where('mentor_diractory_id', $dir->mentor_diractory_id)
              ->where('student_id', $student_id)
              ->where('client_id', Auth::user()->client_id)
              ->value('number_of_rating');
  
          $incidents = MentorDiractoryMedicalDetails::where('mentor_diractory_id', $dir->mentor_diractory_id)
              ->orderBy('incident_date','desc')
              ->get()
              ->map(function($incident) {
                  return (object) [
                      'desc' => $incident->medical_incidant_desc,
                      'date' => $incident->incident_date
                  ];
              });
  
          $sessionNumber = $sessionNumberMap[$row->routine_id] ?? ($index + 1);
  
          return [
              'mentor_diractory_id' => $dir->mentor_diractory_id,
              'routine_id'          => $row->routine_id,
              'teacher_id'          => $row->user_id,
              'title'               => 'Mentorship Session No. ' . $sessionNumber,
              'date'                => Carbon::parse($dir->created_at)->format('d-M-Y'),
              'agenda'              => $dir->agenda_desc ?? 'No agenda recorded',
              'solution'            => $dir->notes ?? 'No notes recorded',
              'rating'              => $rating,
              'incidents'           => $incidents,
          ];
      })
      ->filter()
      ->values();
  
      // NEW: Create timeline version for better UI
      $mentorship_sessions_timeline = $completed_sessions->values()->map(function ($row, $index) use ($student_id, $sessionNumberMap) {
          $dir = MentorDiractory::where('routine_id', $row->routine_id)
              ->where('student_id', $student_id)
              ->where('teacher_id', $row->user_id)
              ->where('client_id', Auth::user()->client_id)
              ->first();
  
          if (!$dir) {
              return null;
          }
  
          $rating = MentorDiractoryRating::where('mentor_diractory_id', $dir->mentor_diractory_id)
              ->where('student_id', $student_id)
              ->where('client_id', Auth::user()->client_id)
              ->value('number_of_rating');
  
          $incidents = MentorDiractoryMedicalDetails::where('mentor_diractory_id', $dir->mentor_diractory_id)
              ->orderBy('incident_date','desc')
              ->get()
              ->map(function($incident) {
                  return (object) [
                      'desc' => $incident->medical_incidant_desc,
                      'date' => $incident->incident_date
                  ];
              });
  
          $sessionNumber = $sessionNumberMap[$row->routine_id] ?? ($index + 1);
          $sessionDate = Carbon::parse($dir->created_at);
  
          return [
              'type' => 'session',
              'mentor_diractory_id' => $dir->mentor_diractory_id,
              'routine_id'          => $row->routine_id,
              'teacher_id'          => $row->user_id,
              'title'               => 'Mentorship Session No. ' . $sessionNumber,
              'date'                => $sessionDate->format('d-M-Y'),
              'datetime'            => $sessionDate,
              'sort_timestamp'      => $sessionDate->timestamp,
              'agenda'              => $dir->agenda_desc ?? 'No agenda recorded',
              'solution'            => $dir->notes ?? 'No notes recorded',
              'rating'              => $rating,
              'incidents'           => $incidents,
          ];
      })
      ->filter()
      ->values();
  
      // Get ALL mentor assignments for this student to track changes
      $all_mentor_assignments = MentorAssign::from('adm_tran_mentor_assign as ma')
          ->join('users as u', 'u.id', 'ma.teacher__id')
          ->where('ma.student_id', $student_id)
          ->where('ma.client_id', Auth::user()->client_id)
          ->select([
              'ma.start_date',
              'ma.end_date',
              'ma.is_active',
              'ma.change_mentor_request',
              'u.full_name as mentor_name',
              'u.user_img as user_img',
              'ma.teacher__id as mentor_id',
              'ma.created_at'
          ])
          ->orderBy('ma.start_date')
          ->get();
  
      // Process mentor changes by comparing consecutive assignments
      $mentor_change_items = collect();
  
      for ($i = 0; $i < count($all_mentor_assignments) - 1; $i++) {
          $current = $all_mentor_assignments[$i];
          $next = $all_mentor_assignments[$i + 1];
          
          // Only show mentor changes that involve the current teacher
          if ($current->end_date && $current->change_mentor_request === 'c' && 
              ($current->mentor_id == Auth::user()->id || $next->mentor_id == Auth::user()->id)) {
              
              $changeDate = Carbon::parse($current->end_date);
              
              $mentor_change_items->push([
                  'type' => 'mentor_change',
                  'title' => 'Mentor Changed',
                  'date' => $changeDate->format('d-M-Y'),
                  'datetime' => $changeDate,
                  'sort_timestamp' => $changeDate->timestamp,
                  'old_mentor_name' => $current->mentor_name,
                  'new_mentor_name' => $next->mentor_name,
                  'short_old_name' => collect(explode(' ', $current->mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                  'short_new_name' => collect(explode(' ', $next->mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                  'old_mentor_img' => $current->user_img,
                  'new_mentor_img' => $next->user_img,
                  'old_mentor_id' => $current->mentor_id,
                  'new_mentor_id' => $next->mentor_id,
                  'involves_current_teacher' => ($current->mentor_id == Auth::user()->id || $next->mentor_id == Auth::user()->id)
              ]);
          }
      }
  
      if ($mentor_change_items->isEmpty()) {
        $mentor_changes_direct = MentorAssign::from('adm_tran_mentor_assign as ma1')
            ->join('users as old_mentor', 'old_mentor.id', 'ma1.teacher__id')
            ->where('ma1.student_id', $student_id)
            ->where('ma1.client_id', Auth::user()->client_id)
            ->where('ma1.is_active', 'n')
            ->where('ma1.change_mentor_request', 'c')
            ->where(function ($query) use ($student_id) {
                $query->where('ma1.teacher__id', Auth::user()->id)
                      ->orWhereExists(function ($subQuery) use ($student_id) {
                          $subQuery->select(DB::raw(1))
                              ->from('adm_tran_mentor_assign as ma2')
                              ->where('ma2.student_id', $student_id)
                              ->where('ma2.teacher__id', Auth::user()->id)
                              ->whereColumn('ma2.start_date', '>=', 'ma1.end_date'); 
                      });
            })
            ->select([
                'ma1.end_date as change_date',
                'ma1.start_date as old_mentor_start_date',
                'old_mentor.full_name as old_mentor_name',
                'old_mentor.user_img as old_mentor_img',
                'ma1.teacher__id as old_mentor_id',
            ])
            ->orderBy('ma1.end_date')
            ->get();
    
        $mentor_change_items = $mentor_changes_direct->map(function ($change) use ($student_id) {
            $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                ->join('users as u', 'u.id', 'ma.teacher__id')
                ->where('ma.student_id', $student_id)
                ->where('ma.client_id', Auth::user()->client_id)
                ->where('ma.start_date', '>=', $change->change_date)
                ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                ->orderBy('ma.start_date')
                ->select([
                    'u.full_name as new_mentor_name',
                    'u.user_img as new_mentor_img',
                    'ma.teacher__id as new_mentor_id'
                ])
                ->first();
    
            if (!$new_mentor) {
                $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                    ->join('users as u', 'u.id', 'ma.teacher__id')
                    ->where('ma.student_id', $student_id)
                    ->where('ma.client_id', Auth::user()->client_id)
                    ->where('ma.is_active', 'y')
                    ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                    ->select([
                        'u.full_name as new_mentor_name',
                        'u.user_img as new_mentor_img',
                        'ma.teacher__id as new_mentor_id'
                    ])
                    ->first();
            }
    
            if ($change->old_mentor_id == Auth::user()->id || ($new_mentor && $new_mentor->new_mentor_id == Auth::user()->id)) {
                $changeDate = Carbon::parse($change->change_date);
    
                return [
                    'type' => 'mentor_change',
                    'title' => 'Mentor Changed',
                    'date' => $changeDate->format('d-M-Y'),
                    'datetime' => $changeDate,
                    'sort_timestamp' => $changeDate->timestamp,
                    'old_mentor_name' => $change->old_mentor_name,
                    'new_mentor_name' => $new_mentor ? $new_mentor->new_mentor_name : 'Not Assigned',
                    'short_old_name' => collect(explode(' ', $change->old_mentor_name))
                                        ->filter()
                                        ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                        ->join(''),
                    'short_new_name' => $new_mentor
                        ? collect(explode(' ', $new_mentor->new_mentor_name))
                            ->filter()
                            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                            ->join('')
                        : 'NA',
                    'old_mentor_img' => $change->old_mentor_img,
                    'new_mentor_img' => $new_mentor ? $new_mentor->new_mentor_img : null,
                    'old_mentor_id' => $change->old_mentor_id,
                    'new_mentor_id' => $new_mentor ? $new_mentor->new_mentor_id : null,
                ];
            }
    
            return null;
        })->filter()->values();
    }
    
  
      $timeline_items = $mentorship_sessions_timeline->concat($mentor_change_items)
          ->sortByDesc('sort_timestamp')
          ->values();
  
      $this->data['mentorship_timeline'] = $timeline_items;
  
      if ($currentSession && isset($currentSession->session_number)) {
          $this->data['mentorship_name'] = 'Mentorship Session No. ' . $currentSession->session_number;
      } else {
          $currentSessionNumber = $sessionNumberMap[$routine_id] ?? 1;
          $this->data['mentorship_name'] = 'Mentorship Session No. ' . $currentSessionNumber;
      }
  
      // Get current session details
      $this->data['session_details'] = MentorDiractory::where('routine_id', $routine_id)
          ->where('student_id', $student_id)
          ->where('teacher_id', Auth::id())
          ->where('client_id', Auth::user()->client_id)
          ->first();
  
      $this->data['medical_incidents'] = [];
      if ($this->data['session_details']) {
          $this->data['medical_incidents'] = MentorDiractoryMedicalDetails::where('mentor_diractory_id', $this->data['session_details']->mentor_diractory_id)
              ->orderBy('incident_date','desc')
              ->get();
      }
  
      $this->data['student_id'] = $student_id;
      $this->data['routine_id'] = $routine_id;
      //$this->data['routine_header_id'] = $routine_header_id;
  
      return view(theme_teacher.'.mentor.mentor_student_details', $this->data);
    }
  

    public function save_session_details(Request $request, $student_id, $routine_id)
    {
      $request->validate([
          'agenda_desc' => 'required',
          'notes'       => 'required',
          'medical_incidents.explain.*' => 'nullable',
          'medical_incidents.date.*'    => 'nullable',
      ]);
  
      DB::beginTransaction();
      try {
          $mentorDirectory = MentorDiractory::where('routine_id', $routine_id)
              ->where('student_id', $student_id)
              ->where('teacher_id', Auth::id())
              ->where('client_id', Auth::user()->client_id)
              ->first();
  
          if ($mentorDirectory) {
              MentorDiractory::where('mentor_diractory_id', $mentorDirectory->mentor_diractory_id)
                  ->update([
                      'agenda_desc' => $request->agenda_desc,
                      'notes'       => $request->notes,
                      'updated_by'  => Auth::id(),
                      'updated_at'  => now(),
                  ]);
              $mentor_diractory_id = $mentorDirectory->mentor_diractory_id;
          } else {

            $ts = $request->input('ts');
            $createdAt = $ts 
                ? Carbon::createFromTimestamp($ts)
                : now();
                $mentorDiractory = new MentorDiractory([
                  'routine_id'  => $routine_id,
                  'student_id'  => $student_id,
                  'teacher_id'  => Auth::id(),
                  'client_id'   => Auth::user()->client_id,
                  'agenda_desc' => $request->agenda_desc,
                  'notes'       => $request->notes,
                  'created_by'  => Auth::id(),
              ]);
              
              $mentorDiractory->created_at = $createdAt; 
              $mentorDiractory->save();


              $mentor_diractory_id = $mentorDiractory->mentor_diractory_id;

          }
  
         MentorDiractoryMedicalDetails::where('mentor_diractory_id', $mentor_diractory_id)
              ->delete();
  
          if ($request->has('medical_incidents')) {
              $medicalData = $request->input('medical_incidents');
  
              if (!empty($medicalData['explain']) && is_array($medicalData['explain'])) {
                  foreach ($medicalData['explain'] as $index => $explanation) {
                      $explanation = trim($explanation ?? '');
                      $date = $medicalData['date'][$index] ?? null;
                      if (!empty($date)) {
                          $date = Carbon::parse($date)->format('Y-m-d'); 
                      }

  
                      if ($explanation !== '' || !empty($date)) {
                          MentorDiractoryMedicalDetails::create([
                              'mentor_diractory_id'    => $mentor_diractory_id,
                              'medical_incidant_desc'  => $explanation,
                              'incident_date'          => $date,
                              'student_id'             => $student_id,
                              'client_id'              => Auth::user()->client_id,
                              'created_by'             => Auth::id(),
                              'created_at'             => now(),
                          ]);
                      }
                  }
              }
          }
  
          DB::commit();
          return redirect()->back()->with('success', 'Session details saved successfully!');
      } catch (\Exception $e) {
          DB::rollBack();
          return redirect()->back()->with('error', 'Failed to save session details: '.$e->getMessage());
      }
    }
  

  public function addMedicalIncidentRow()
  {
    return response()->json([
      'html' => view(theme_teacher.'.mentor.add_medical_incident')->render()
    ]);
  }

  public function addSession(Request $request)
  {

    $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['programs'] = ProgramModel::getClientProgram();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['users'] = User::getUser(Auth::User()->client_id);
    $this->data['categories'] = RoutineCategory::where('client_id', Auth::user()->client_id)->get();
    if($request->isMethod('post')){
      /*Validation*/
      $data = [
        'term_id'=>'required',
        'class_mode' => 'required',
        'online_platform' => 'required_if:class_mode,on',
        'class_joining_link' => 'required_if:online_platform,3',
        'start_date'=>'required',
        'begin_at'=>'required',
        'duration'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->online_platform)->count();
      if(($request->input('class_mode') != 'off' && $request->input('online_platform') == '1') && ($omp_details_id == 0))
      {
        $validator->after(function ($validator){
        $validator->errors()->add('OMP', 'OMP details Missing');
        });
      }
      // CUSTOM VALIDATION: Prevent crossing to next day
      $startTime = Carbon::parse($request->input('begin_at'));
      $duration = intval($request->input('duration'));
      $endTime = $startTime->copy()->addMinutes($duration);

      if ($endTime->day != $startTime->day) {
          $validator->after(function ($validator) {
              $validator->errors()->add('time', 'Session cannot end on the next day. Please adjust the time or duration.');
          });
      }

        // CUSTOM VALIDATION: Prevent duplicate routines at same datetime & location
        $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
        $startTime = date("H:i:s", strtotime($request->input('begin_at')));
        $endTime   = date("H:i:s", strtotime('+'.$request->input('duration').' minutes', strtotime($request->input('begin_at'))));

        $conflictRoutine = RoutineHeaderModel::where('client_id', Auth::user()->client_id)
          ->where('start_date', $startDate)
          ->where('location', $request->input('location'))
          ->where(function($q) use ($startTime, $endTime) {
              $q->whereBetween('start_time', [$startTime, $endTime])
                ->orWhereBetween('end_time', [$startTime, $endTime])
                ->orWhere(function($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<=', $startTime)
                      ->where('end_time', '>=', $endTime);
                });
          })
          ->exists();

        if ($conflictRoutine) {
          $validator->after(function ($validator) {
              $validator->errors()->add('location', 'A routine already exists at this location and time.');
          });
        }

      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $time = strtotime(date("H:i", strtotime($request->input('begin_at'))));

      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

      DB::beginTransaction();
      try {
        /*OMP Details Id*/
        $omp_details_id = null;
        if($request->input('class_mode') == 'off' || $request->input('online_platform') == '3')
        {
          $omp_details_id = null;
        }
        else
        {
          $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->online_platform)->first()->omp_details_id;
        }
        $saveData=[
          'routine_type'=>$request->class_mode,
          'online_platform' => $request->online_platform,
          'category_id' => $request->category_id,
          'program_id' => $request->program_id,
          'routine_categories'=>'Mentor Session',
          'term_id'=>$request->term_id,
          'user_id'=>Auth::user()->id,
          'class_joining_link' => $request->class_joining_link,
          'is_repeat'=>$request->isRepetition ? 'y' : 'n',
          'start_date'=>Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          'end_date'=>$request->end_date ? Carbon::createFromFormat('d-m-Y',$request->end_date)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          'start_time'=>date("H:i:s", strtotime($request->input('begin_at') . ' +1 seconds')),
          'end_time'=>date("H:i:s", strtotime('+'.$request->input('duration').' minutes +1 seconds', $time)),
          'duration'=>$request->input('duration'),
          'location'=>$request->input('location'),
          'description'=>$request->description,
          'omp_details_id'=>$omp_details_id,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
        ];
        if($request->isRepetition)
        {
          $saveData['sun']=$request->input('sun') == 'y' ? 'y' : 'n';
          $saveData['mon']=$request->input('mon') == 'y' ? 'y' : 'n';
          $saveData['tue']=$request->input('tue') == 'y' ? 'y' : 'n';
          $saveData['wed']=$request->input('wed') == 'y' ? 'y' : 'n';
          $saveData['thu']=$request->input('thu') == 'y' ? 'y' : 'n';
          $saveData['fri']=$request->input('fri') == 'y' ? 'y' : 'n';
          $saveData['sat']=$request->input('sat') == 'y' ? 'y' : 'n';
        }
        else
        {
          $saveData['sun']='y';
          $saveData['mon']='y';
          $saveData['tue']='y';
          $saveData['wed']='y';
          $saveData['thu']='y';
          $saveData['fri']='y';
          $saveData['sat']='y';
        }
        $routineInsertId = RoutineHeaderModel::insertGetId($saveData);


        if($routineInsertId)
        {
          ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);          

          $result = RoutineHeaderModel::conflictCheck($routineInsertId);

          if($result[0]->is_confict > 0)
          {
            
            DB::select("

            DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
            ");
            
            $validator = Validator::make($request->all(),[], []);
              $validator->after(function ($validator){
              $validator->errors()->add('OMP', 'Your Routine shedule is conflicted');
            });
            if($validator->fails()) {
              return back()->withErrors($validator)->withInput();
            }
          }

          $update_sataus = $this->CreateRoutineByInsertId($routineInsertId); 
          DB::commit();         
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Session')]));
          return redirect()->route('teacher.mentorship_session.index');
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }
      }
      catch(Exception $e) {
          DB::rollback(); 
          return back();
      } 
    }

    $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
    $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.Routine');
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('teacher.mentorship_session.index');
    $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    $this->data['venues'] = VenueModel::where('client_id',Auth::User()->client_id)->get();

    $this->data['back_log_routine_enabled_data'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first('back_log_routine_enabled');
  
    return view(theme_teacher.'.mentor.add_session',$this->data);
  }

    public function CreateRoutineByInsertId($routineInsertId)
    {
      try {
          $routineHeader = RoutineHeaderModel::where('routine_header_id', $routineInsertId)
              ->first();
  
          if (!$routineHeader) {
              Log::error("Routine header not found for ID: " . $routineInsertId);
              return false;
          }
  
          $startTime = Carbon::parse($routineHeader->start_time);
          $endTime = $startTime->copy()->addMinutes($routineHeader->duration);
          $endTimeFormatted = $endTime->format('H:i:s');
  
          $incrCount = Incr::count();
          if ($incrCount == 0) {
              Log::error("adm_incr table is empty");
              return false;
          }
  
          $insertResult = DB::statement("
          INSERT INTO adm_tran_routine(
              routine_header_id,
              routine_type,
              online_platform,
              routine_categories,
              program_id,
              course_id,
              category_id,
              user_id,
              class_joining_link,
              location,
              description,
              client_id,
              date,
              start_time,
              end_time,
              created_by
          )
          SELECT 
              t1.routine_header_id,
              t1.routine_type,
              t1.online_platform,
              t1.routine_categories,
              t1.program_id,
              t1.course_id,
              t1.category_id,
              t1.user_id,
              t1.class_joining_link,
              t1.location,
              t1.description,
              t1.client_id,
              t1.dt,
              t1.start_time,
              ?, -- Use parameter for calculated end_time
              t1.created_by 
          FROM (
              SELECT 
                  t1.routine_header_id,
                  t1.routine_type,
                  t1.online_platform,
                  t1.routine_categories,
                  t1.program_id,
                  t1.course_id,
                  t1.category_id,
                  t1.user_id,
                  t1.class_joining_link,
                  t1.location,
                  t1.description,
                  t1.client_id,
                  DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY) as dt,
                  t1.start_time,
                  t1.created_by,
                  CASE 
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 6 AND t1.sun = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 0 AND t1.mon = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 1 AND t1.tue = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 2 AND t1.wed = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 3 AND t1.thu = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 4 AND t1.fri = 'y' THEN 1
                      WHEN WEEKDAY(DATE_ADD(t1.start_date, INTERVAL (t2.id-1) DAY)) = 5 AND t1.sat = 'y' THEN 1
                      ELSE 0
                  END as active_day
              FROM adm_tran_routine_header as t1
              CROSS JOIN adm_incr as t2 
              WHERE t1.routine_header_id = ?
                  AND t2.id <= CASE 
                      WHEN t1.end_date IS NOT NULL THEN DATEDIFF(t1.end_date, t1.start_date) + 1
                      ELSE 1 -- For single day sessions
                  END
          ) as t1 
          WHERE t1.active_day = 1", [$endTimeFormatted, $routineInsertId]);
  
          if ($insertResult) {
              $insertedCount = RoutineModel::where('routine_header_id', $routineInsertId)
                  ->count();
              
              Log::info("Inserted {$insertedCount} routine records for routine_header_id: {$routineInsertId}");
              return $insertedCount > 0;
          }
  
          return false;
  
      } catch (Exception $e) {
          Log::error("Error in CreateRoutineByInsertId: " . $e->getMessage());
          return false;
      }
    }
}