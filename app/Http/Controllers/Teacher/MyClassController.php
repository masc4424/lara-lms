<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Validator;
use Image;
use DataTables;
use Illuminate\Http\Request;
use App\RoutineModel;
use App\RoutineHeaderModel;
use Carbon\Carbon;
use App\Course;
use App\OmpTransactionModel;
use App\OmpAttendanceModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\User;

use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;
use App\Models\ActivityLog;


class MyClassController extends Controller
{
  public function schedule_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

   //dd(13123123);

    if ($request->ajax()) 
    {
      
      $search_param['term_id'] = $request->input('term_id');
      $search_param['course_id'] = $request->input('course_id');
      $search_param['section_id'] = $request->input('section_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getMyClass($is_scheduled = true, $search_param);
      //dd($schedule_class);
  
      return DataTables::of(collect($schedule_class))
          ->addIndexColumn()
          
          ->addColumn('class_name', function($row) {
            $btn = '<div>'.$row->title.'</div>';
            return $btn;
          })
          ->addColumn('program', function($row) {
            $btn = '<div>'.$row->p_name.'</div>';
            return $btn;
          })

          ->addColumn('status', function($row){
            $current_time = str_replace(':', '', date("H:i:s"));
            $start_time = str_replace(':', '', $row->start_time);
            $end_time = str_replace(':', '', $row->end_time);

            if(Carbon::parse($row->date)->isToday())
            {
              if ($current_time > $start_time && $current_time < $end_time) {
                return '<span class="badge bg-label-danger me-1">Ongoing</span>';
              } elseif ($current_time > $end_time) {
                return '<span class="badge bg-label-success me-1">Finished</span>';
              } elseif ($current_time < $start_time) {
                return '<span class="badge bg-label-warning me-1">Not Started</span>';
              } else {
                return '<span class="badge bg-label-info me-1">--</span>';
              }

            } else {
              return '<span class="badge bg-label-warning me-1">Upcoming</span>';
            }


          })

          

          ->addColumn('action', function($row) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
        
            $btn = '<div class="d-flex align-items-center">';
        
            if ($row->routine_type == 'on') {
                if (($current_time > $start_time) && ($current_time < $end_time) && $row->date == date('Y-m-d')) {
                    $btn .= '<button href="" class="btn btn-danger p-2 me-2" id="joinMeetingzoom" data-routine_id="' . $row->routine_id . '">Join</button>';
                    if(permissionCheck(['under_development','All Permission'])) {
                      $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-25" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                              </a>';
                    }
                } else {
                    $btn .= '<a href="javascript:void(0);" class="btn btn-secondary me-2">Join</a>';
                    if(permissionCheck(['under_development','All Permission'])) {
                      $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-25" href="'.route('teacher.lesson_plan.add_lesson', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                              </a>';
                    }
                }

                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                         </a>';

                $current_time = str_replace(':', '', date("H:i:s"));
                $start_time = str_replace(':', '', $row->start_time);
                $end_time = str_replace(':', '', $row->end_time);

                if(Carbon::parse($row->date)->isToday())
                {
                  if ($current_time > $start_time && $current_time < $end_time) {
                    $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>
                          </div>';
                  } elseif ($current_time > $end_time) {
                    $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>
                          </div>';
                  } elseif ($current_time < $start_time) {
                    $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Mark Attendance</a>
                          </div>';
                  } else {
                    $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item btn-label-secondary" >Mark Attendance</a>
                          </div>';
                  }

                } else {
                 $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item btn-label-secondary" >Mark Attendance</a>
                          </div>';
                }
        
            } else {

              $current_time = str_replace(':', '', date("H:i:s"));
                $start_time = str_replace(':', '', $row->start_time);
                $end_time = str_replace(':', '', $row->end_time);

                
                $btn .= '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="text-primary ti ti-dots-vertical"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end m-0">   
                            
                                                        
                                <a href="javascript:void(0)" class="dropdown-item form-open"  data-action="'.route("teacher.myclass.scheduled.view_location", array($row->routine_header_id, $row->routine_id)).'?type=schedule" data-title="View Location">View Location</a>';
                                
                                if(Carbon::parse($row->date)->isToday())
                                {
                                  if ($current_time > $start_time && $current_time < $end_time) {
                                    $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>';
                                  } elseif ($current_time > $end_time) {
                                    $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>';
                                  }elseif ($current_time < $start_time) {
                                     $btn .= '<a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Mark Attendance</a>';
                                  } else {
                                     $btn .= '<a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Mark Attendance</a>';
                                  }
                                } 
                                else
                                {
                                  $btn .= '<a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Mark Attendance</a>';
                                }


                            $btn .= '</div>
                          </div>';
                          if(permissionCheck(['under_development','All Permission'])) {
                            $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-25" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                              </a>';
                            }
            }
        
            $btn .= '</div>';
        
            return $btn;
        })
        

          ->addColumn('time', function($row) {
            $currentDateTime = Carbon::now();
                  // Combining the date and start_time from the response
                  $routineDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $row->date . ' ' . $row->start_time);
                  // Calculating the difference
                  $diffInSeconds = $routineDateTime->diffInSeconds($currentDateTime);
                  $diffInDays = floor($diffInSeconds / (60 * 60 * 24));
                  $diffInHours = floor(($diffInSeconds % (60 * 60 * 24)) / (60 * 60));
                  $diffInMinutes = floor(($diffInSeconds % (60 * 60)) / 60);
                  $countdown = '';
                  if ($diffInDays > 0) {
                      $countdown .= "$diffInDays day" . ($diffInDays > 1 ? 's' : '');
                  }
                  if ($diffInHours > 0) {
                      $countdown .= ($countdown ? ' ' : '') . "$diffInHours hour" . ($diffInHours > 1 ? 's' : '');
                  }
                  if ($diffInMinutes > 0 || (!$diffInDays && !$diffInHours)) {
                      $countdown .= ($countdown ? ' ' : '') . "$diffInMinutes minute" . ($diffInMinutes > 1 ? 's' : '');
                  }
                  $current_time = str_replace(':', '', date("H:i:s"));
                  $start_time = str_replace(':', '', $row->start_time);
                  $end_time = str_replace(':', '', $row->end_time);

                  if(Carbon::parse($row->date)->isToday())
                  {
                   if ($current_time > $start_time && $current_time < $end_time) {
                    return '<div>' . $countdown . ' ago</div>';
                   } else {
                    return '<div>' . $countdown . ' Left </div>';
                   } 
                  }
                  else{
                    return '<div>' . $countdown . ' Left </div>';
                  }
          })

          ->addColumn('class_type', function($row) {
            $btn = $row->routine_type == "on" ? 'Online' : 'Offline';
            return $btn;
          })

          ->addColumn('schedule', function($row) {
            return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
                          <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . ' - ' . date("h:i A", strtotime($row->end_time)) . '</small>';
          })          
          ->rawColumns(['class_name','status','action','time','schedule','class_type','program'])
          ->make(true);
    } 
    else 
    {
      $this->data['courses'] = Course::getClientCourse();
      //$this->data['programs'] = UniversityProgramModel::getClientProgram();
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getClientTerms();
      return view(view_teacher.'.myclass.index', $this->data);

    }
  }

  public function schedule_form(Request $request, $routine_header_id = null,$routine_id = null)
  {
    $user_id = Auth::user()->id;
    $client_id = Auth::user()->client_id;
    $offline_routine_data = RoutineModel::getOfflineRoutineData($routine_header_id, $routine_id);

    $current_time = str_replace(':', '', date("H:i:s"));
    $start_time = str_replace(':', '', $offline_routine_data->start_time);
    $end_time = str_replace(':', '', $offline_routine_data->end_time);

    if(Carbon::parse($offline_routine_data->date)->isToday())
    {
      if ($current_time > $start_time && $current_time < $end_time) {
        $this->data['status'] = '<h6 class="btn btn-sm btn-label-danger">Ongoing</h6>';
      } elseif ($current_time > $end_time) {
        $this->data['status'] = '<h6 class="btn btn-sm btn-label-success">Finished</h6>';
      } elseif ($current_time < $start_time) {
        $this->data['status'] = '<h6 class="btn btn-sm btn-label-warning">Not Started</h6>';
      } else {
        $this->data['status'] = '<h6 class="btn btn-sm btn-label-warning">-</h6>';
      }

    } else {
      $this->data['status'] = '<h6 class="btn btn-sm btn-label-warning">Upcoming</h6>';
    }

    $currentDateTime = Carbon::now();
    // Combining the date and start_time from the response
    $routineDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $offline_routine_data->date . ' ' . $offline_routine_data->start_time);
    // Calculating the difference
    $diffInSeconds = $routineDateTime->diffInSeconds($currentDateTime);
    $diffInDays = floor($diffInSeconds / (60 * 60 * 24));
    $diffInHours = floor(($diffInSeconds % (60 * 60 * 24)) / (60 * 60));
    $diffInMinutes = floor(($diffInSeconds % (60 * 60)) / 60);
    
    $result = '';
    if ($diffInDays > 0) {
        $result .= "$diffInDays day" . ($diffInDays > 1 ? 's' : '');
    }
    if ($diffInHours > 0) {
        $result .= ($result ? ' ' : '') . "$diffInHours hour" . ($diffInHours > 1 ? 's' : '');
    }
    if ($diffInMinutes > 0 || (!$diffInDays && !$diffInHours)) {
        $result .= ($result ? ' ' : '') . "$diffInMinutes minute" . ($diffInMinutes > 1 ? 's' : '');
    }

    if(Carbon::parse($offline_routine_data->date)->isToday())
    {
      if ($current_time > $start_time && $current_time < $end_time) {
        $this->data['time_duration'] = $result . ' ago';
      } else {
        $this->data['time_duration'] = $request->type == "completed" ? $result . ' ago' : $result . ' left';
      }
    } else {
      $this->data['time_duration'] = $request->type == "completed" ? $result . ' ago' : $result . ' left';
    }

    $this->data['meeting_desc'] = $offline_routine_data->description;
    $this->data['location'] = $offline_routine_data->location;
    $this->data['class_status'] = $offline_routine_data->is_conducted;
    $this->data['type'] = $request->type;    
    

    $formHtml = view(view_teacher . '.myclass.view_location_form', $this->data)->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.scheduled.view_location',[$routine_header_id,$routine_id])]);
  }

  public function upload_recording(Request $request, $routine_id = null)
  {
  
      $ompRutinedtls = OMPRoutineModel::where('routine_id', $routine_id)->first();
      if($request->isMethod('post')) {
        
        DB::beginTransaction();

        try {
            $routineData = RoutineModel::getOnlineRoutineData($routine_id);
            //dd($routineData);
            if (!$routineData) {
                return response()->json(['error' => trans('flash.RoutineNotFound')], 404);
            }

            $fileName = '';
            if ($request->file('recording_file')) {
                $uploadedFile = $request->file('recording_file');
                //dd($uploadedFile);
                $fileName = ImageHelper::file_upload($uploadedFile, 'zoom_recordings', $routineData->recording_file);
            }                  
            $recording = new OmpTransactionModel();
            $recording->omp_routine_id = $ompRutinedtls->omp_routine_id;
            if ($fileName) {
                $recording->recording_file = $fileName; 
            }
            $recording->created_by = auth()->id();
            $recording->save();
            $inputId = $data->omp_transaction_id;
            ActivityLog::create_activity_log('change status active', 'omp transaction id', $inputId);
            DB::commit();

            return response()->json([
                'status' => 'true',
                'success_details' => "File uploaded successfully",
                'redirect_url' => route('teacher.myclass.completed.index'),
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['error' => trans('flash.UploadFailed')], 500);
        }
      } else {          
          $routineData = RoutineModel::getOnlineRoutineData($routine_id);
          if (!$routineData) {
              return response()->json(['error' => trans('flash.RoutineNotFound')], 404);
          }

          $this->data['routin_data'] = $routineData;
          $formHtml = view(view_teacher . '.myclass.upload_recording_form', $this->data)->render();

          return response()->json([
              'html' => $formHtml,
              'action' => route('teacher.myclass.completed.upload_recording', $routine_id),
          ]);
      }
  }

  
  

  public function attendanceLog(Request $request, $routine_id)
  {
      if ($request->ajax()) {

            // Query to fetch attendance log details
            $attendances = OmpAttendanceModel::join('adm_tran_omp_routine as or', function ($join) use ($routine_id) {
                  $join->on('adm_tran_omp_attendances.omp_routine_id', 'or.omp_routine_id')
                      ->where('or.routine_id', $routine_id);
              })

              ->select([
                  'adm_tran_omp_attendances.name',
                  'adm_tran_omp_attendances.join_time',
                  'adm_tran_omp_attendances.leave_time',
                  'adm_tran_omp_attendances.duration',
              ]); //->groupBy('adm_tran_omp_attendances.zoom_user_id');

          return DataTables::of($attendances)
              ->addIndexColumn()

              ->addColumn('name', function($row) {
                return $row->name ? $row->name : '-';
            })

              ->addColumn('join_time', function($row) {
                  return $row->join_time ? Carbon::parse($row->join_time)->format('H:i:s') : '-';
              })

              ->addColumn('leave_time', function($row) {
                  return $row->leave_time ? Carbon::parse($row->leave_time)->format('H:i:s') : '-';
              })

              ->addColumn('duration', function($row) {
                  return $row->duration ? $row->duration.' Sec' : '-';
              })

              // Add action column if required
              // ->addColumn('action', function($row) {
              //     $btn = '<div class="d-inline-block">
              //             <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              //             <div class="dropdown-menu dropdown-menu-end m-0">
              //                 <form class="form-delete" id="form_delete_'.$row->omp_attendance_id.'" data-title="'.$row->name.'" action="'.route("attendance.delete",[$row->omp_attendance_id]).'" method="post">
              //                 '.csrf_field().'
              //                 <button type="submit" class="dropdown-item text-danger">Delete</button>
              //                 </form>
              //             </div>
              //             </div>';
              //     return $btn;
              // })
              // ->rawColumns(['action'])
              ->rawColumns(['name','join_time','leave_time','duration'])
              ->make(true);

      } else {

          $this->data['routine_details'] = RoutineModel::find($routine_id);
          return view(view_teacher.'.myclass.attendance_log', $this->data);
      }
  }


  public function attendance(Request $request)
  {
    if ($request->ajax()) {
      $staticData = [
          [
            'name' => 'Aman Verma',
          ]
      ];
  
      return DataTables::of(collect($staticData))
          ->addIndexColumn()
          
          ->addColumn('action', function($row){        
            $btn = '<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation" value="p" data-examfoil="" data-foil="" checked>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation">Present</label>
                    <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation1" value="a" data-examfoil="" data-foil="">
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation1">Absent</label>
                  </div>';
            return $btn;
          })
          
          ->rawColumns(['action'])
          ->make(true);
    } else {
      return view(view_teacher.'.myclass.attendance');

    }
  }


  public function completed_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

    if ($request->ajax()) {
      //$search_param = $request->all();
      $search_param['term_id'] = $request->input('term_id');
      $search_param['course_id'] = $request->input('course_id');
      $search_param['section_id'] = $request->input('section_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getMyClass($is_scheduled = false, $search_param);
  
        return DataTables::of(collect($schedule_class))
          ->addIndexColumn()
          
          ->addColumn('class_name', function($row) {
            $btn = '<div>'.$row->title.'</div>';
            if($row->is_conducted == 'y' && $row->recording == null && $row->routine_type == 'on'){
              $btn .= '<small class="text-danger">Class recording missing!</small>';
            }
            
            return $btn;
          })
          ->addColumn('program', function($row) {
            $btn = '<div>'.$row->p_name.'</div>';
            
            return $btn;
          })

          ->addColumn('status', function($row){
            if ($row->is_conducted == 'y') {
                $btn = '<span class="badge bg-label-success me-1">Completed</span>';
            } elseif ($row->is_conducted == 'n') {
                $btn = '<span class="badge bg-label-warning me-1">Skipped</span>';
            } else {
                $btn = '<span class="badge bg-label-secondary me-1">Unknown</span>';
            }
            return $btn;
        })


          ->addColumn('action', function($row) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
            $btn = '<div class="d-inline-block">';
            
            if ($row->routine_type == 'on') {
              if ($row->is_conducted == 'y' && $row->recording != null) {
                  $btn .= '<a href="' . route("teacher.myclass.completed.play_recording", $row->routine_id) . '" class="btn btn-sm btn-icon text-primary" title="Play Recording">
                              <i class="fas fa-play-circle fa-2x"></i>
                           </a>';
                if(permissionCheck(['under_development','All Permission'])) {
                  $btn .= '<a class="dropdown-item" href="'.route('teacher.myclass.lessonplan', $row->routine_id).'">
                           <i class="ti ti-subtask me-1"></i>
                       </a>';
                }
              } elseif ($row->is_conducted == 'y' && $row->recording == null) {
                $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" data-action="'.route('teacher.myclass.completed.upload_recording', $row->routine_id).'" data-title="'.$row->title.'"><i class="fa-solid fa-circle-arrow-up fa-2x"></i></a>';
                if(permissionCheck(['under_development','All Permission'])) {
                  $btn .= '<a class="dropdown-item" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                              </a>';
                }
              }
      
              
              
              if ($row->is_conducted == 'y') {
                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>';
                if(permissionCheck(['under_development','All Permission'])) {
     
                  $btn .='<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-25" 
                    href="'.route('teacher.routine.completed_lesson_plan',$row->routine_id).'" 
                    style="float: right"><i class="ti ti-subtask"></i>
                  </a>';
                }
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">';
                
                  if ($row->recording != null) {
                      $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.completed.upload_recording', $row->routine_id) . '" data-title="' . $row->title . '">Re-Upload Recording</a>';
                  }
                  
                  $btn .= '<a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>';
                  $btn .= '<a href="' . route("teacher.myclass.completed.attendance_log", $row->routine_id) . '" class="dropdown-item">Attendance Log</a>';

                $btn .= '</div>';  
              } else {

                
                 $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-secondary" data-title="'.$row->title.'"><i class="fa-solid fa-circle-arrow-up fa-2x"></i></a>';
                 
                 if(permissionCheck(['under_development','All Permission'])) {
                  $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-25" 
                      href="'.route('teacher.routine.completed_lesson_plan',$row->routine_id).'" 
                      style="float: right"><i class="ti ti-subtask"></i>
                    </a>';
                 }

                  $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="text-primary ti ti-dots-vertical"></i>
                  </a>
                 <div class="dropdown-menu dropdown-menu-end m-0">
                 <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>
                 <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Attendance Log</a>
                 </div>';                 
                  
                }
      
              
          } else {
              $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" title="View Location"
              data-action="'.route("teacher.myclass.scheduled.view_location", array($row->routine_header_id, $row->routine_id)).'?type=completed">
                <i class="fa-solid fa-location-dot fa-2x"></i>
              </a>';
              if(permissionCheck(['under_development','All Permission'])) {
                $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-25" 
                              href="'.route('teacher.routine.completed_lesson_plan',$row->routine_id).'" 
                              style="float: right"><i class="ti ti-subtask"></i>
                            </a>';
              }
      
              $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>';

            if($row->is_conducted == 'y'){
              $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="' . route("teacher.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>
              </div>';
            }
            if($row->is_conducted == 'n'){
              $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>
              </div>';
            } else {
              $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>
              </div>';
            }
                    
                       
          }
        
            $btn .= '</div>';
            return $btn;
        })
        

          ->addColumn('time', function($row) {

            $startTime = Carbon::parse($row->start_time); // Start time
            $endTime = Carbon::parse($row->end_time);  // End time

            // Get duration in various units
            $durationInSeconds = $startTime->diffInSeconds($endTime); // Duration in seconds
            $durationInMinutes = $startTime->diffInMinutes($endTime); // Duration in minutes
            $durationInHours = $startTime->diffInHours($endTime);     // Duration in hours


            $btn = '<div>'.$durationInMinutes.' min</div>';
            return $btn;
          })

          ->addColumn('class_type', function($row) {
            $btn = $row->routine_type == "on" ? 'Online' : 'Offline';
            return $btn;
          })

          ->addColumn('schedule', function($row) {
             return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
                          <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . ' - ' . date("h:i A", strtotime($row->end_time)) . '</small>';
          })          
          ->rawColumns(['class_name','status','action','time','schedule','class_type','program'])
          ->make(true);


    } else {
        $this->data['courses'] = Course::getClientCourse();
        //$this->data['programs'] = UniversityProgramModel::getClientProgram();
        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms();
        return view(view_teacher.'.myclass.completed_index', $this->data);

    }
  }

  public function completed_form(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.completed_view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.completed.view_location')]);
  }

  public function play_recording(Request $request, $routine_id = null, $omp_transaction_id = null)
  {
    $class_data = RoutineModel::getOnlineRoutineData($routine_id);
    $this->data['date'] = date('d M, Y', strtotime($class_data->date));
    $this->data['title'] = $class_data->title;
    $this->data['instructor'] = $class_data->full_name;
    $this->data['media_path'] = '';
    $this->data['omp_transaction_id'] = $omp_transaction_id;

    $startTime = Carbon::parse($class_data->start_time); // Start time
    $endTime = Carbon::parse($class_data->end_time);  // End time
    // Get duration in various units
    $durationInSeconds = $startTime->diffInSeconds($endTime);
    $durationInMinutes = $startTime->diffInMinutes($endTime);
    $durationInHours = $startTime->diffInHours($endTime);
    $this->data['time'] = $durationInMinutes;

    $this->data['recordings'] = OmpTransactionModel::getRecordings($routine_id);
    if($omp_transaction_id != null){
      $recording = OmpTransactionModel::where('omp_transaction_id', $omp_transaction_id)->first('recording_file');
      $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$recording->recording_file;
    } else {
      if(isset($this->data['recordings'][0]->recording_file) && !empty($this->data['recordings'][0]->recording_file)){
        $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$this->data['recordings'][0]->recording_file;
      }
    }
    return view(view_teacher.'.myclass.play_recording', $this->data);
  }

  public function myclass_lessonPlan(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.myclass_lesson_plan',$this->data); 
        
  }

  public function myclass_addlessonPlan(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.add_lesson',$this->data); 
        
  }

  public function myclass_showModalLessonPlan(Request $request)
  {
    $returnHTML = view(view_teacher.'.myclass.add_lesson_view')->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML) );        
  }

  public function myclass_showModalLessonPlan_view(Request $request)
  {
    $returnHTML = view(view_teacher.'.myclass.add_lesson_view_details')->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML) );        
  }


  public function showMeeting(Request $request)
  {
      return view(view_teacher.'.myclass.zoom', [
      ]);
  }

  public function clearZoomSession()
  {
      session()->forget(['success', 'sdkKey', 'sdkSecret', 'meetingId', 'passWord', 'userId', 'userName', 'role']);
      return response()->json(['success' => true]);
  }
  public function myclass_lessonPlan_live(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.myclass_lesson_plan_live',$this->data);    
  }

  public function completed_lesson_plan(Request $request, $routine_id)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    
    $routine_details = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
      ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
      ->where('adm_tran_routine.routine_id', $routine_id)
      ->select(
          'adm_tran_routine.*',
          'c.title as class_name',
          'rh.routine_type',
          DB::raw('(SELECT COUNT(DISTINCT section_id) FROM adm_tran_routine_header_section WHERE routine_header_id = rh.routine_header_id) as section_count')
      )
      ->first();
    
    if ($routine_details) {
      $routine_details->mode = $routine_details->routine_type == "on" ? 'Online' : 'Offline';
    }
    
    $lesson_plans = DB::table('courses as c')
      ->join('adm_tran_teacher_lesson_plan_course as tlpc', 'tlpc.mst_courses_id', '=', 'c.mst_courses_id')
      ->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpc.teacher_lesson_plan_course_id', '=', 'tlpcs.teacher_lesson_plan_course_id')
      ->join('adm_tran_lesson_plan as lp', 'tlpcs.lesson_plan_id', '=', 'lp.lesson_plan_id')
      ->where('c.id', $routine_details->course_id)
      ->select(
          'lp.module_title as module_name',
          'lp.learning_outcome as description', 
          'tlpcs.*', 
          'tlpc.*'
      )
      ->first();

    $this->data['routine_details'] = $routine_details;
    $this->data['lesson_plans'] = $lesson_plans;
    return view(view_teacher . '.myclass.completed_lesson_plan', $this->data);
  }


  public function endQuiz(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.end_quiz')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.course.end_quiz')]);
  }
  public function routine_incomplete(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.routine_incomplete')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.course.routine_incomplete')]);
  }
  public function viewResponse(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.view_response')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.course.view_response')]);
  }
  public function view_quiz_review(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.view_quiz_review',$this->data); 
        
  }
  public function quiz_response(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.quiz_response',$this->data); 
        
  }

  public function view_submissions(Request $request)
  {
    $userId = Auth::user()->id;
    
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.view_submissions',$this->data);
    
  }

  public function view_results(Request $request)
  {
    $userId = Auth::user()->id;
    
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.view_results',$this->data);
    
  }

  public function post_quiz_review(Request $request)
  {
    $userId = Auth::user()->id;
    
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.post_quiz_review',$this->data);
    
  }
  
}