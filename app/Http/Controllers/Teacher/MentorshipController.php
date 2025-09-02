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
use App\Models\VenueModel;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;

class MentorshipController extends Controller
{
  public function mentorship_session(Request $request)
	{
		// if($request->ajax()) {
		// 	try {
		
    //     return DataTables::of($terms)
    //       ->addIndexColumn()
    //       ->addColumn('action', function($row){
    //           $btn .= '<a href="'.route("teacher.mentors.student_details", $mentor_id).'" class="btn btn-sm btn-icon btn-label-primary"><i class="text-primary ti ti-arrow-right"></i></a>';

    //         return $btn;
    //       })
    //       ->rawColumns(['action','term_name'])
    //       ->make(true);

		// 	}
		// 	catch(Exception $e) {
		// 		return null;
		// 	}
		// } else {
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
		//}      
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
          $btn = '<a href="'.route("teacher.mentors.session_index").'"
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
          $btn = '<a href="'.route("teacher.mentors.session_index").'"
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
      if ($request->ajax()) {
          // Set Carbon locale to English to avoid any localization issues
          Carbon::setLocale('en');
          
          $pending_list = RoutineHeaderModel::join('users as u', 'u.id', 'adm_tran_routine_header.user_id')
              ->join('adm_tran_mentor_assign as ma', 'ma.teacher__id', 'adm_tran_routine_header.user_id')
              ->select([
                  'adm_tran_routine_header.*',
                  'u.full_name as user_name',
                  'u.created_at as user_created_at',
                  'ma.created_at as mentor_assign_created_at'
              ])
              ->where('ma.is_active', 'y')
              ->where('adm_tran_routine_header.user_id', Auth::user()->id)
              ->where(['adm_tran_routine_header.routine_categories' => 'Mentor Session'])
              // ->whereRaw("STR_TO_DATE(CONCAT(adm_tran_routine_header.start_date, ' ', adm_tran_routine_header.start_time), '%Y-%m-%d %H:%i:%s') >= NOW()")
              ->whereRaw("STR_TO_DATE(CONCAT(adm_tran_routine_header.start_date, ' ', adm_tran_routine_header.start_time), '%Y-%m-%d %H:%i:%s') + INTERVAL IFNULL(adm_tran_routine_header.duration, 60) MINUTE > NOW()")
              ->groupBy('adm_tran_routine_header.routine_header_id')
              ->orderBy('adm_tran_routine_header.start_date')
              ->orderBy('adm_tran_routine_header.start_time')
              ->get();
  
          $pending_list = $pending_list->map(function ($row, $index) {
              $row->session_number = $index + 1;
  
              try {
                  $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                      $row->start_date . ' ' . $row->start_time);
                  
                  $endDateTime = $startDateTime->copy()->addMinutes($row->duration ?? 60);
  
                  $row->start_datetime = $startDateTime;
                  $row->end_datetime = $endDateTime;
  
              } catch (Exception $e) {
                  Log::error("DateTime error: " . $e->getMessage());
                  $row->start_datetime = now();
                  $row->end_datetime = now()->addHour();
              }
  
              $row->status = now()->between($row->start_datetime, $row->end_datetime) ? 'r' : 'u';
              return $row;
          });
    
          return DataTables::of($pending_list)
              ->addIndexColumn()
              ->addColumn('session_name', function ($row) {
                  return 'Mentorship Session No. ' . $row->session_number;
              })
              ->addColumn('total_mentee', function ($row) {
                  return DB::table('adm_tran_mentor_assign')
                      ->where('teacher__id', $row->user_id)
                      ->where('is_active', 'y')
                      ->count('student_id');
              })
              ->addColumn('start_time', function ($row) {
                  $formatted = $row->start_datetime->format('h:i:s A') .
                      '<br><small class="text-muted">on ' . $row->start_datetime->format('d-M-Y') . '</small>';                      
                  return $formatted;
              })
              ->addColumn('end_time', function ($row) {
                  $formatted = $row->end_datetime->format('h:i:s A') .
                      '<br><small class="text-muted">on ' . $row->end_datetime->format('d-M-Y') . '</small>';                  
                  return $formatted;
              })
              ->addColumn('status', function ($row) {
                  return $row->status;
              })
              ->addColumn('action', function ($row) {
                if ($row->status === 'r') {
                    return '<a href="' . route("teacher.mentors.session_index") . '"
                                class="btn btn-sm btn-primary">
                                Enter Session
                            </a>';
                } else {
                    return '<a href="' . route("teacher.mentors.session_index") . '"
                                class="btn btn-sm btn-outline-primary disabled">
                                View Details
                            </a>';
                  }
                })
              ->rawColumns(['action', 'start_time', 'end_time'])
              ->make(true);
      }
  }

  public function completedSessionAjax(Request $request)
  {
      if ($request->ajax()) {
          Carbon::setLocale('en');
          
          $pending_list = RoutineHeaderModel::join('users as u', 'u.id', 'adm_tran_routine_header.user_id')
              ->join('adm_tran_mentor_assign as ma', 'ma.teacher__id', 'adm_tran_routine_header.user_id')
              ->select([
                  'adm_tran_routine_header.*',
                  'u.full_name as user_name',
                  'u.created_at as user_created_at',
                  'ma.created_at as mentor_assign_created_at'
              ])
              ->where('ma.is_active', 'y')
              ->where('adm_tran_routine_header.user_id', Auth::user()->id)
              ->where(['adm_tran_routine_header.routine_categories' => 'Mentor Session'])
              // ->whereRaw("STR_TO_DATE(CONCAT(adm_tran_routine_header.start_date, ' ', adm_tran_routine_header.start_time), '%Y-%m-%d %H:%i:%s') >= NOW()")
              ->whereRaw("STR_TO_DATE(CONCAT(adm_tran_routine_header.start_date, ' ', adm_tran_routine_header.start_time), '%Y-%m-%d %H:%i:%s') + INTERVAL IFNULL(adm_tran_routine_header.duration, 60) MINUTE <= NOW()")
              ->groupBy('adm_tran_routine_header.routine_header_id')
              ->orderBy('adm_tran_routine_header.start_date')
              ->orderBy('adm_tran_routine_header.start_time')
              ->get();
  
          $pending_list = $pending_list->map(function ($row, $index) {
              $row->session_number = $index + 1;
  
              try {
                  $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                      $row->start_date . ' ' . $row->start_time);
                  
                  $endDateTime = $startDateTime->copy()->addMinutes($row->duration ?? 60);
  
                  $row->start_datetime = $startDateTime;
                  $row->end_datetime = $endDateTime;
  
              } catch (Exception $e) {
                  Log::error("DateTime error: " . $e->getMessage());
                  $row->start_datetime = now();
                  $row->end_datetime = now()->addHour();
              }
  
              $row->status = 'c';
              return $row;
          });
    
          return DataTables::of($pending_list)
              ->addIndexColumn()
              ->addColumn('session_name', function ($row) {
                  return 'Mentorship Session No. ' . $row->session_number;
              })
              ->addColumn('total_mentee', function ($row) {
                  return DB::table('adm_tran_mentor_assign')
                      ->where('teacher__id', $row->user_id)
                      ->where('is_active', 'y')
                      ->count('student_id');
              })
              ->addColumn('start_time', function ($row) {
                  $formatted = $row->start_datetime->format('h:i:s A') .
                      '<br><small class="text-muted">on ' . $row->start_datetime->format('d-M-Y') . '</small>';                      
                  return $formatted;
              })
              ->addColumn('end_time', function ($row) {
                  $formatted = $row->end_datetime->format('h:i:s A') .
                      '<br><small class="text-muted">on ' . $row->end_datetime->format('d-M-Y') . '</small>';                  
                  return $formatted;
              })
              ->addColumn('status', function ($row) {
                  return $row->status;
              })
              ->addColumn('action', function($row) {
                $btn = '<a href="'.route("teacher.mentors.session_index").'"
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
    $this->data['dt_ajax_url_all'] = route('teacher.mentors.allStudentSessionAjax');
    $this->data['dt_ajax_url_not_started'] = route('teacher.mentors.NotstartedStudentSessionAjax');
    $this->data['dt_ajax_url_completed'] = route('teacher.mentors.completedStudentSessionAjax');
        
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
          $btn = '<a href="'.route("teacher.mentors.student_details", $student_id="509").'"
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
          $btn = '<a href="'.route("teacher.mentors.student_details", $student_id="509").'"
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
          $btn = '<a href="'.route("teacher.mentors.student_details", $student_id="509").'"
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
          'start_time'=>date("H:i:s", strtotime($request->input('begin_at') . ' +1 seconds')),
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
              $validator->errors()->add('OMP', 'Your Routine shedule is conficted');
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

    $this->data['back_log_routine_enabled_data'] = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->first('back_log_routine_enabled');
  
    return view(theme_teacher.'.mentor.add_session',$this->data);
  }

  public function CreateRoutineByInsertId($routineInsertId)
  {
      try {
          $routineHeader = DB::table('adm_tran_routine_header')
              ->where('routine_header_id', $routineInsertId)
              ->first();
  
          if (!$routineHeader) {
              Log::error("Routine header not found for ID: " . $routineInsertId);
              return false;
          }
  
          $startTime = Carbon::parse($routineHeader->start_time);
          $endTime = $startTime->copy()->addMinutes($routineHeader->duration);
          $endTimeFormatted = $endTime->format('H:i:s');
  
          // Check if adm_incr table has data
          $incrCount = DB::table('adm_incr')->count();
          if ($incrCount == 0) {
              Log::error("adm_incr table is empty");
              return false;
          }
  
          /* Insert Routine data */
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
              // Check how many rows were actually inserted
              $insertedCount = DB::table('adm_tran_routine')
                  ->where('routine_header_id', $routineInsertId)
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