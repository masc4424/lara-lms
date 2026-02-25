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
use App\Models\LessonPlan;
use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;
use App\Models\ActivityLog;
use App\Models\RoutineLessonPlanSession;
use App\Models\LessonPlanCourseSession;
use App\Models\LessonPlanReason;
use Illuminate\Support\Facades\Log;
use App\Models\ExamLessonPlan;
use App\ClientSettingsValueModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationModel;
use App\AssignExamTeacherStudentModel;
use App\Models\LessonPlanUnits;
use Session;
use DateTime;

use App\Models\Api\LessonPlanModel;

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

      $schedule_class = collect($schedule_class)->sort(function ($a, $b) {
        $current_time = str_replace(':', '', date("H:i:s"));
        $current_date = date('Y-m-d');
        
        $getPriority = function($class) use ($current_time, $current_date) {
          $start_time = str_replace(':', '', $class->start_time);
          $end_time   = str_replace(':', '', $class->end_time);
          $class_date = $class->date;
          
          if ($class_date == $current_date) {
            if ($current_time >= $start_time && $current_time <= $end_time) {
              return 1;
            }
            if ($current_time < $start_time) {
              return 2;
            }
            return 4;
          }
          if ($class_date > $current_date) {
            return 3;
          }
          return 4;
        };
        
        $priorityA = $getPriority($a);
        $priorityB = $getPriority($b);
        
        if ($priorityA != $priorityB) {
          return $priorityA <=> $priorityB;
        }
        
        $dateTimeA = strtotime($a->date . ' ' . $a->start_time);
        $dateTimeB = strtotime($b->date . ' ' . $b->start_time);
        
        return $dateTimeA <=> $dateTimeB;
      })->values();
  
      if(permissionCheck(['teacher_myclass_lesson_plan', 'All Permission'])) {
        $teacher_myclass_lesson_plan = true;
      } else{
        $teacher_myclass_lesson_plan = false;
      }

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

          

          ->addColumn('action', function($row) use($teacher_myclass_lesson_plan) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
            $hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();

            $btn = '<div class="d-flex align-items-center">';
        
            if ($row->routine_type == 'on') {
                if (($current_time > $start_time) && ($current_time < $end_time) && $row->date == date('Y-m-d')) {
                  if($row->online_platform == 3){
                    $btn .= '<a href="' . route('teacher.myclass.joinClassCustomLink', $row->routine_id) . '" 
                              class="btn btn-danger p-2 me-2">
                              Join
                            </a>';
                  }
                  else{
                    $btn .= '<button href="" class="btn btn-danger p-2 me-2" id="joinMeetingzoom" data-routine_id="' . $row->routine_id . '">Join</button>';
                  }
                    if($teacher_myclass_lesson_plan) {
                      // if ($hasLessonPlan) {
                        $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                                </a>';
                      // } else {
                      //     $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20 disable" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                      //               <i class="ti ti-subtask me-1"></i>
                      //             </a>';
                      // }
                    }
                      
                      
                    // if(permissionCheck(['under_development','All Permission'])) {
                    //   $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                    //               <i class="ti ti-subtask me-1"></i>
                    //           </a>';
                    // }
                } else {
                    $btn .= '<a href="javascript:void(0);" class="btn btn-secondary me-2">Join</a>';
                    if($teacher_myclass_lesson_plan) {
                      $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.lesson_plan.add_lesson', $row->routine_id).'">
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
                            <a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>
                          </div>';
                  } elseif ($current_time > $end_time) {
                    $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>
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
                                    $btn .= '<a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>';
                                  } elseif ($current_time > $end_time) {
                                    $btn .= '<a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-schedule" class="dropdown-item">Mark Attendance</a>';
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

                          // if(permissionCheck(['under_development','All Permission'])) {
                          //   if (($current_time > $start_time) && ($current_time < $end_time) && Carbon::parse($row->date)->isToday()) {
                          //     $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                          //           <i class="ti ti-subtask me-1"></i>
                          //       </a>';
                          //   } else {
                          //     $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.myclass.lessonplan', $row->routine_id).'">
                          //           <i class="ti ti-subtask me-1"></i>
                          //       </a>';
                          //   }
                          // }
                          if($teacher_myclass_lesson_plan) {                        
                            if (($current_time > $start_time) && ($current_time < $end_time) && Carbon::parse($row->date)->isToday()) {
                              if ($hasLessonPlan) {
                                  $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" href="' . route('teacher.myclass.lessonplan_live', $row->routine_id) . '">
                                              <i class="ti ti-subtask me-1"></i>
                                          </a>';
                              } else {
                                  $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="' . route('teacher.myclass.lessonplan_live', $row->routine_id) . '">
                                              <i class="ti ti-subtask me-1"></i>
                                          </a>';
                              }
                            } else {
                              if ($hasLessonPlan) {
                                $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" href="'.route('teacher.myclass.lessonplan', $row->routine_id).'">
                                          <i class="ti ti-subtask me-1"></i>
                                        </a>';
                              } else {
                                  $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex w-20" href="'.route('teacher.lesson_plan.add_lesson', $row->routine_id).'">
                                          <i class="ti ti-subtask me-1"></i>
                                        </a>';
                              }

                            }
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

      $client_attendance_grace_period = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->select('attendance_grace_period_for_teacher')->first();
      $max_grace_period = $client_attendance_grace_period->attendance_grace_period_for_teacher + 1;

      //$search_param = $request->all();
      $search_param['term_id'] = $request->input('term_id');
      $search_param['course_id'] = $request->input('course_id');
      $search_param['section_id'] = $request->input('section_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getMyClass($is_scheduled = false, $search_param);
      if(permissionCheck(['teacher_myclass_lesson_plan', 'All Permission'])) {
        $teacher_myclass_lesson_plan = true;
      } else{
        $teacher_myclass_lesson_plan = false;
      }
      if (permissionCheck(['teacher_backlog_attendance', 'All Permission'])) {
        $teacher_backlog_attendance = true;
      } else{
        $teacher_backlog_attendance = false;
      }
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


          ->addColumn('action', function($row) use ($max_grace_period, $teacher_myclass_lesson_plan, $teacher_backlog_attendance) {
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);
            $hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();

            $now = new DateTime();
            $routineDatePlusgraceDays = new DateTime($row->date);
            $routineDatePlusgraceDays->modify('+'.$max_grace_period.' days');

            if($now < $routineDatePlusgraceDays) {
              $markattendance_graceday_over = 'y';
            }
            else
            {
              $markattendance_graceday_over = 'n';
            }

            $btn = '<div class="d-inline-flex gap-1">';
            
            if ($row->routine_type == 'on') {
              if ($row->is_conducted == 'y' && $row->recording != null) {
                $btn .= '<a href="' . route("teacher.myclass.completed.play_recording", $row->routine_id) . '" class="btn btn-sm btn-icon text-primary" title="Play Recording">
                            <i class="fas fa-play-circle fa-2x"></i>
                          </a>';
                if ($teacher_myclass_lesson_plan) {
                  if ($hasLessonPlan) {
                    $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" 
                                href="' . route('teacher.routine.completed_lesson_plan', $row->routine_id) . '" 
                                >
                                <i class="ti ti-subtask"></i>
                              </a>';
                  } else {
                      $btn .= '<button class="btn btn-sm waves-effect rounded-circle bg-label-secondary d-flex w-20" disabled>
                                  <i class="ti ti-subtask"></i>
                                </button>';
                  }
              }
              } elseif ($row->is_conducted == 'y' && $row->recording == null) {
                $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" data-action="'.route('teacher.myclass.completed.upload_recording', $row->routine_id).'" data-title="'.$row->title.'"><i class="fa-solid fa-circle-arrow-up fa-2x"></i></a>';
                if($teacher_myclass_lesson_plan) {
                  $btn .= '<a class="dropdown-item" href="'.route('teacher.myclass.lessonplan_live', $row->routine_id).'">
                                  <i class="ti ti-subtask me-1"></i>
                              </a>';
                }
              }
      
              
              
              if ($row->is_conducted == 'y') {
                $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>';

                  if ($teacher_myclass_lesson_plan) {
                    if ($hasLessonPlan) {
                        $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" 
                                    href="' . route('teacher.routine.completed_lesson_plan', $row->routine_id) . '" 
                                    >
                                    <i class="ti ti-subtask"></i>
                                  </a>';
                    } else {
                        $btn .= '<button class="btn btn-sm waves-effect rounded-circle bg-label-secondary d-flex w-20" disabled>
                                    <i class="ti ti-subtask"></i>
                                  </button>';
                    }
                  }
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">';
                
                  if ($row->recording != null) {
                      $btn .= '<a href="javascript:void(0)" class="dropdown-item form-open" data-action="' . route('teacher.myclass.completed.upload_recording', $row->routine_id) . '" data-title="' . $row->title . '">Re-Upload Recording</a>';
                  }

                  if ($teacher_backlog_attendance) {
                  $btn .= '<a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>';
                  }
                  $btn .= '<a href="' . route("teacher.myclass.completed.attendance_log", $row->routine_id) . '" class="dropdown-item">Attendance Log</a>';

                $btn .= '</div>';  
              } else {

                
                 $btn .= '<span title="Class Not Conducted"><a href="javascript:void(0)" class="border-0 btn btn-sm btn-icon text-secondary disabled" data-title="'.$row->title.'"><i class="fa-solid fa-circle-arrow-up fa-2x"></i></a></span>';
                 
                  if ($teacher_myclass_lesson_plan) {
                    if ($hasLessonPlan) {
                        $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" 
                                    href="' . route('teacher.routine.completed_lesson_plan', $row->routine_id) . '" 
                                    >
                                    <i class="ti ti-subtask"></i>
                                  </a>';
                    } else {
                        $btn .= '<button class="btn btn-sm waves-effect rounded-circle bg-label-secondary d-flex w-20" disabled>
                                    <i class="ti ti-subtask"></i>
                                  </button>';
                    }
                  }

                  $btn  = '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>';
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">';

                  if ($teacher_backlog_attendance) {
                    if($markattendance_graceday_over == 'y')
                    {
                      $btn .= '<a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>';
                    }
                    else
                    {
                      $btn .= '<a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>';
                    }
                  }

                  $btn .= '<a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Attendance Log</a>';
                  $btn .= '</div>';
                 
                  
                }
      
              
          } else {
              $btn .= '<a href="javascript:void(0)" class="btn btn-sm btn-icon text-primary form-open" title="View Location"
              data-action="'.route("teacher.myclass.scheduled.view_location", array($row->routine_header_id, $row->routine_id)).'?type=completed">
                <i class="fa-solid fa-location-dot fa-2x"></i>
              </a>';

              if ($teacher_myclass_lesson_plan) {
                if ($hasLessonPlan) {
                    $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-success d-flex w-20" 
                                href="' . route('teacher.routine.completed_lesson_plan', $row->routine_id) . '" 
                                >
                                <i class="ti ti-subtask"></i>
                              </a>';
                } else {
                    $btn .= '<button class="btn btn-sm waves-effect rounded-circle bg-label-secondary d-flex w-20" disabled>
                                <i class="ti ti-subtask"></i>
                              </button>';
                }
              }
      
              $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                       </a>';

            

            if($row->is_conducted == 'y'){
              if ($teacher_backlog_attendance) {
                $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                    <a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>
                </div>';
              }
            }
            if($row->is_conducted == 'n'){
              if ($teacher_backlog_attendance) {

                if($markattendance_graceday_over == 'y')
                {
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                    <a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>
                  </div>';
                }
                else
                {
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>
                    </div>';
                }                
              }
            } else {
              if ($teacher_backlog_attendance) {
                if($markattendance_graceday_over == 'y')
                {
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                    <a href="' . route("teacher.routine.attandance", $row->routine_id) . '?route=myclass-completed" class="dropdown-item">Edit Attendance</a>
                  </div>';
                }
                else
                {
                  $btn .= '<div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:void(0);" class="dropdown-item btn-label-secondary">Edit Attendance</a>
                  </div>';
                }
              }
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

  // public function completed_form(Request $request)
  // {
  //   $formHtml = view(view_teacher . '.myclass.completed_view_location_form')->render();
  //   return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.completed.view_location')]);
  // }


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
      $this->data['media_path'] = ImageHelper::file_get_path('zoom_recordings/' . $recording->recording_file);
    } else {
      if(isset($this->data['recordings'][0]->recording_file) && !empty($this->data['recordings'][0]->recording_file)){
        $this->data['media_path'] = ImageHelper::file_get_path('zoom_recordings/' . $this->data['recordings'][0]->recording_file);
      }
    }
    return view(view_teacher.'.myclass.play_recording', $this->data);
  }

  public function myclass_lessonPlan(Request $request, $routine_id)
  {

    $routines = RoutineModel::select(
        'routine_id',
        'routine_header_id',
        'date',
        'start_time',
        'end_time',
        DB::raw("
            CASE
                WHEN NOW() < CONCAT(date, ' ', start_time) THEN 'upcoming'
                WHEN NOW() BETWEEN CONCAT(date, ' ', start_time) AND CONCAT(date, ' ', end_time) THEN 'ongoing'
                WHEN NOW() > CONCAT(date, ' ', end_time) THEN 'completed'
                ELSE 'unknown'
            END AS status
        ")
    )
    ->where('routine_id',$routine_id)
    ->first();

    if($routines->status == "completed"){
      return redirect()->route('teacher.routine.completed_lesson_plan', ['routine_id' => $routine_id]);
    } else if($routines->status == "ongoing"){
      return redirect()->route('teacher.myclass.lessonplan_live', ['routine_id' => $routine_id]);
    } else {   


    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;

    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);

    $this->data['title'] = 'Add Lesson Plan';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_id'] = $routine_id;
    $this->data['routine_details'] = $routine_details;
    $this->data['routine_lesson_plan'] = RoutineLessonPlanSession::where(['client_id' => Auth::user()->client_id,'routine_id' => $routine_id])->count();
    $this->data['last_reason'] = LessonPlanReason::where('routine_lesson_plan_session_id', $this->data['session']->routine_lesson_plan_session_id ?? null)
      ->where('client_id', Auth::user()->client_id)
      ->orderBy('created_at', 'desc')
      ->first();
    // $this->data['PopQuiz'] = ExamLessonPlan::getPopQuiz($lesson->lesson_plan_id);
    // $this->data['assesment'] = ExamLessonPlan::getAssesment($lesson->lesson_plan_id);

    if ($this->data['lesson_plans']->count() > 0) {
      $lesson = $this->data['lesson_plans'][0];
      $this->data['PopQuiz'] = ExamLessonPlan::getPopQuiz($lesson->lesson_plan_id);
      $this->data['assesment'] = ExamLessonPlan::getAssesment($lesson->lesson_plan_id);
      $this->data['PopQuizCount'] = $this->data['PopQuiz']->count();
      $this->data['assesmentCount'] = $this->data['assesment']->count();
    } else {
        $this->data['PopQuiz'] = null;
        $this->data['assesment'] = null;
    }

    return view(view_teacher.'.myclass.myclass_lesson_plan',$this->data);  

    }
  
  }

  public function myclass_addlessonPlan(Request $request, $routine_id)
  {
    $routine_details = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
      ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'adm_tran_routine.routine_header_id')
      ->where('adm_tran_routine.routine_id', $routine_id)
      ->select(
          'adm_tran_routine.*',
          'c.id as course_id',
          'c.title as class_name',
          'rh.routine_type',
          'c.mst_courses_id',
          DB::raw('(SELECT COUNT(DISTINCT section_id) FROM adm_tran_routine_header_section WHERE routine_header_id = rh.routine_header_id) as section_count'),
          DB::raw('(SELECT GROUP_CONCAT(DISTINCT s.name ORDER BY s.name ASC SEPARATOR ", ") 
                      FROM adm_tran_routine_header_section AS h
                      JOIN adm_mst_section AS s ON s.section_id = h.section_id
                      WHERE h.routine_header_id = rh.routine_header_id) as section_names')
        )
        ->first();

    if ($routine_details) {
      $routine_details->mode = $routine_details->routine_type == "on" ? 'Online' : 'Offline';
    }

    $this->data['lesson_plans'] = LessonPlanModel::getAllLessonPlans(Auth::user()->id, $routine_details->mst_courses_id, $routine_details->course_id);

      // dd($this->data['lesson_plans']);

      if ($request->isMethod('post')) {
        $request->validate([
          'teacher_lesson_plan_course_session_id' => 'required',
        ]);

        $lessonPlanSession = RoutineLessonPlanSession::create([
          'teacher_lesson_plan_course_session_id' => $request->teacher_lesson_plan_course_session_id,
          'routine_id' => $routine_id,
          'client_id' => Auth::user()->client_id,
          'created_by' => Auth::id(),
        ]);

        if ($lessonPlanSession) {
          return redirect()->route('teacher.myclass.lessonplan', ['routine_id' => $routine_id])->with('success', 'Lesson Plan Added Successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to Add Lesson Plan!');
        }
      }

      $this->data['lesson_plan_course'] = DB::table('adm_tran_teacher_lesson_plan_course')
        ->where('mst_courses_id', $routine_details->mst_courses_id)
        ->where('user_id', Auth::id())
        ->where('is_active', 'y')
        ->first();

      $this->data['title'] = 'My Classes';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      $this->data['routine_id'] = $routine_id;
      $this->data['routine_details'] = $routine_details;

      return view(view_teacher . '.myclass.add_lesson', $this->data);
  }

  public function myclass_showModalLessonPlan_view(Request $request, $routine_id, $examination_id)
  {
    $this->data['routine_id'] = $routine_id;
    $this->data['examination_id'] = $examination_id;

    $this->data['lesson_details'] = LessonPlan::view_lesson_plan($routine_id, $examination_id);

    $returnHTML = view(view_teacher.'.myclass.add_lesson_view_details', $this->data)->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML) );        
  }

  public function showMeeting()
  {
      $response = response()->view(view_teacher.'.myclass.zoom');
      $response->headers->set('Cross-Origin-Embedder-Policy', 'require-corp');
      $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
      
      return $response;
  }

  public function clearZoomSession()
  {
      session()->forget(['success', 'sdkKey', 'sdkSecret', 'meetingId', 'passWord', 'userId', 'userName', 'role']);
      return response()->json(['success' => true]);
  }

  public function myclass_lessonPlan_live(Request $request, $routine_id)
  {
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;

    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_id'] = $routine_id;
    $this->data['routine_details'] = $routine_details;
    $this->data['routine_lesson_plan'] = $this->data['lesson_plans']->count();
    $this->data['session'] = RoutineLessonPlanSession::where('client_id', Auth::user()->client_id)->where('routine_id', $routine_id)->first();
    $this->data['settings'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
    $this->data['last_reason'] = LessonPlanReason::where('routine_lesson_plan_session_id', $this->data['session']->routine_lesson_plan_session_id ?? null)
      ->where('client_id', Auth::user()->client_id)
      ->orderBy('created_at', 'desc')
      ->first();

    if ($this->data['routine_lesson_plan'] == 0) {
      return redirect()->route('teacher.lesson_plan.add_lesson', ['routine_id' => $routine_id]);
    }

    if ($this->data['lesson_plans']->count() > 0) {
      $lesson = $this->data['lesson_plans'][0];
      $this->data['PopQuiz'] = ExamLessonPlan::getroutinePopQuiz($lesson->lesson_plan_id, $routine_id);
      $this->data['assesment'] = ExamLessonPlan::getroutineAssesment($lesson->lesson_plan_id, $routine_id);
      $this->data['PopQuizCount'] = $this->data['PopQuiz']->count();
      $this->data['assesmentCount'] = $this->data['assesment']->count();
    } else {
        $this->data['PopQuiz'] = null;
        $this->data['assesment'] = null;
    }

    $this->data['user'] = User::where('id', Auth::user()->id)->first();


    return view(view_teacher.'.myclass.myclass_lesson_plan_live',$this->data);    
  }

  public function startQuiz(Request $request, $examination_id, $routine_id)
  {
    $this->data['routine_id'] = $routine_id = $request->routine_id;
    $id = $examination_id;
    $this->data['exam_id'] = $examination_id;
    $this->data['parent_title'] = 'My Classes';
    $this->data['title'] = 'Pop Quiz';
    $session = RoutineLessonPlanSession::where('routine_id', $routine_id)->first();
    $routine_lesson_plan_session_id = $session->routine_lesson_plan_session_id;
    $exam_type = 'q';
    try {
      DB::select('CALL lessonplan_routine_assign_teacher_student(?, ?, ?)', [$routine_lesson_plan_session_id, $exam_type, $examination_id]);

      if ($request->ajax()) {

       $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id');
  
              //  ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
       })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('adm_mst_routine_lesson_plan_session as rlps','rlps.routine_lesson_plan_session_id','aes.routine_lesson_plan_session_id')
          ->join('adm_tran_routine as r', function($join) use($routine_id){
            $join->on('rlps.routine_id','r.routine_id')->where('r.routine_id', $routine_id);
          })
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id)->groupBy('aes.assign_exam_student_id');

          $students = $examinations->get();

        return DataTables::of($students)
          ->addIndexColumn()
          ->addColumn('name', function($row){
              return $row->name;
            })
          
          ->rawColumns(['name'])
          ->make(true);
      }

      return view(view_teacher . '.myclass.start_quiz', $this->data);

    } catch (\Exception $e) {
        
        \Log::error("Error calling stored procedure: " . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
    }
  }

  public function completed_lesson_plan(Request $request, $routine_id)
  {
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    
    $course_id = $routine_details->course_id;

    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);
    $this->data['routine_details'] = $routine_details;
    $this->data['routine_id'] = $routine_id;
    $this->data['session'] = RoutineLessonPlanSession::where('client_id', Auth::user()->client_id)->where('routine_id', $routine_id)->first();
    $this->data['settings'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
    $this->data['routine_lesson_plan'] = $this->data['lesson_plans']->count();
    $this->data['last_reason'] = LessonPlanReason::where('routine_lesson_plan_session_id', $this->data['session']->routine_lesson_plan_session_id ?? null)
      ->where('client_id', Auth::user()->client_id)
      ->orderBy('created_at', 'desc')
      ->first();

    if ($this->data['lesson_plans']->count() > 0) {
      $lesson = $this->data['lesson_plans'][0];
      $this->data['PopQuiz'] = ExamLessonPlan::getroutinePopQuiz($lesson->lesson_plan_id, $routine_id);
      // dd($this->data['PopQuiz']);
      $this->data['assesment'] = ExamLessonPlan::getroutineAssesment($lesson->lesson_plan_id, $routine_id);
      $this->data['PopQuizCount'] = $this->data['PopQuiz']->count();
      $this->data['assesmentCount'] = $this->data['assesment']->count();
    } else {
        $this->data['PopQuiz'] = null;
        $this->data['assesment'] = null;
    }
    $this->data['user'] = User::where('id', Auth::user()->id)->first();

    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');

    return view(view_teacher . '.myclass.completed_lesson_plan', $this->data);
  }
  
  public function routine_incomplete(Request $request, $routine_id)
  {
    if ($request->isMethod('post')) {
      $session = RoutineLessonPlanSession::where('routine_id', $routine_id)->first();

      $rule = [
        // 'reason' => 'required'
      ];

      $validator = Validator::make($request->all(), $rule);

      if ($validator->fails()) {
          return response()->json(['errors' => $validator->errors()]);
      } else {
          DB::beginTransaction();
          try {
            $input = [
              'routine_lesson_plan_session_id' => $session->routine_lesson_plan_session_id,
              'reason' => $request->input('reason'),
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::id(),
            ];

            $insertId = LessonPlanReason::insertGetId($input);
            ActivityLog::create_activity_log('create', 'Routine Incomplete Reason', $insertId);

            $isUpdated = RoutineLessonPlanSession::where('routine_id', $routine_id)->update(['partial_status' => 'p']);

            if ($request->has('unit_ids') && is_array($request->unit_ids)) {
              RoutineLessonPlanSession::whereIn('lesson_plan_units_id', $request->unit_ids)->update(['is_complete' => 'c']);
            }

            DB::commit();

            if(request()->ajax()) {
              return response()->json([
                'success' => trans('flash.Added', ['module' => __('adminstaticword.Reason')]),
                'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->reason])
              ]);
            }
            
            return redirect()->back()->with('success', 'Comment saved successfully!');
          
            
          } catch (Exception $e) {
              DB::rollback();
              return \Response::json(['error' => trans('flash.SomethingWentWrong')]);
            }
      }
    } else {
        $this->data['routine_id'] = $routine_id;
        $this->data['lesson_plan_units_blooms'] = LessonPlanUnits::from('adm_tran_lesson_plan_units as atlp')
            ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as atlpbt', 'atlp.lesson_plan_units_id', '=', 'atlpbt.lesson_plan_units_id')
            ->leftJoin('adm_mst_blooms_taxonomy_level as btl', 'atlpbt.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
            ->join('adm_mst_routine_lesson_plan_session as arlps', 'arlps.lesson_plan_units_id', '=', 'atlp.lesson_plan_units_id')
            ->where('arlps.routine_id', $routine_id)
            ->select(
                'atlp.lesson_plan_units_id',
                'atlp.unit_title as unit_name',
                'atlp.learning_outcome as description',
                'atlp.description as desc',
                'arlps.is_complete',
                DB::raw('COALESCE(btl.name, "") as blooms_taxonomy_level_name')
            )
            ->get()
            ->groupBy('lesson_plan_units_id');

        $formHtml = view(view_teacher . '.myclass.routine_incomplete', $this->data)->render();
        return \Response::json([
          'html' => $formHtml,
          'action' => route('teacher.myclass.lesson_plan.routine_incomplete', ['routine_id' => $routine_id])
        ]);
    } 
  }

  // public function markComplete(Request $request, $routine_id)
  // {
  //   $routine_id = $request->routine_id;
  //   $session = RoutineLessonPlanSession::where('routine_id', $routine_id)->first();

  //   try {
  //     $session->partial_status = 'c';
  //     $updated = $session->save();

  //     if ($updated) {
  //       DB::select('call lessonplan_routine_assign_teacher_student(?)', [$routine_id]);
  //       return response()->json(['status' => 'success', 'message' => 'Routine marked as complete.']);
  //     } else {
  //         return response()->json(['status' => 'error', 'message' => 'Update failed.']);
  //     }

  //   } catch (\Exception $e) {
  //       return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
  //   }
  // }

  public function markComplete(Request $request, $routine_id)
  {
    if ($request->isMethod('post')) {
      DB::beginTransaction();
      try {
        $lessonPlanId = DB::table('adm_mst_routine_lesson_plan_session AS rlps')
          ->join('adm_tran_teacher_lesson_plan_course_session AS tplcs', 'tplcs.teacher_lesson_plan_course_session_id', '=', 'rlps.teacher_lesson_plan_course_session_id')
          ->join('adm_tran_lesson_plan_units AS lpu', 'lpu.lesson_plan_units_id', '=', 'rlps.lesson_plan_units_id')
          ->where('rlps.routine_id', $routine_id)
          ->value('lpu.lesson_plan_id');
          
        $allRoutineIds = DB::table('adm_mst_routine_lesson_plan_session AS rlps')
          ->join('adm_tran_teacher_lesson_plan_course_session AS tplcs', 'tplcs.teacher_lesson_plan_course_session_id', '=', 'rlps.teacher_lesson_plan_course_session_id')
          ->join('adm_tran_lesson_plan_units AS lpu', 'lpu.lesson_plan_id', '=', 'tplcs.lesson_plan_id')
          ->where('lpu.lesson_plan_id', $lessonPlanId)
          ->distinct()
          ->pluck('rlps.routine_id');

        $incompleteUnits = DB::table('adm_tran_lesson_plan_units AS lpu')
          ->leftJoin('adm_mst_routine_lesson_plan_session AS rlps', 'rlps.lesson_plan_units_id', '=', 'lpu.lesson_plan_units_id')
          ->where('lpu.lesson_plan_id', $lessonPlanId)
          ->where(function ($q) {
            $q->whereNull('rlps.is_complete')
              ->orWhere('rlps.is_complete', '!=', 'c');
          })
          ->distinct()
          ->pluck('lpu.unit_title');

        if ($incompleteUnits->isEmpty()) {
          DB::table('adm_mst_routine_lesson_plan_session')
            ->whereIn('routine_id', $allRoutineIds)
            ->update(['is_complete' => 'c']);

          $updated = LessonPlan::markStatusComplete($routine_id);

          if ($updated && isset($updated->routine_lesson_plan_session_id)) {
            DB::select('CALL lessonplan_routine_assign_teacher_student(?, ?, ?)', [
              $updated->routine_lesson_plan_session_id,
              0,
              0
            ]);
            \Log::info("Stored Procedure executed successfully");
          }

          DB::commit();
          ActivityLog::create_activity_log('complete', 'LessonPlan', $routine_id);

          return response()->json([
            'status' => 'success',
            'message' => 'This module has been successfully completed.'
          ]);
        }

        if ($incompleteUnits->isNotEmpty() && !$request->has('force_complete')) {
          $numberedUnits = $incompleteUnits->values()->map(function ($unit, $index) {
            return ($index + 1) . '. ' . $unit;
          })->implode("\n");

          return response()->json([
            'status' => 'warning',
            'message' => "Following units are incomplete:\n" . $numberedUnits . "\nDo you want to mark the module as complete?"
          ]);
        }

        if ($request->has('force_complete')) {
          DB::table('adm_mst_routine_lesson_plan_session')
            ->whereIn('routine_id', $allRoutineIds)
            ->update(['is_complete' => 'c']);

          $updated = LessonPlan::markStatusComplete($routine_id);

          if ($updated && isset($updated->routine_lesson_plan_session_id)) {
            DB::select('CALL lessonplan_routine_assign_teacher_student(?, ?, ?)', [
              $updated->routine_lesson_plan_session_id,
              0,
              0
            ]);
          }

          DB::commit();
          ActivityLog::create_activity_log('complete', 'LessonPlan', $routine_id);

          return response()->json([
            'status' => 'success',
            'message' => 'This module has been successfully completed.'
          ]);
        }

      } catch (\Exception $e) {
        DB::rollback();
        return response()->json([
          'status' => 'error',
          'message' => 'Something went wrong: ' . $e->getMessage()
        ]);
      }
    } else {
      $this->data['routine_id'] = $routine_id;
      $formHtml = view(theme_admin . '.lessonplan.markcomplete', $this->data)->render();

      return response()->json([
        'html' => $formHtml,
        'action' => route('lessonplan.markComplete', $routine_id)
      ]);
    }
  }

  public function publish_leaderboard(Request $request, $routine_id)
  {
    $routine_id = $request->routine_id;
    $session = RoutineLessonPlanSession::where('routine_id', $routine_id)->first();

    try {
      $session->is_leaderboard_publish = 'y';
      $updated = $session->save();

      if ($updated) {
        return response()->json(['status' => 'success', 'message' => 'Leaderboard published successfully.']);
      } else {
          return response()->json(['status' => 'error', 'message' => 'Published failed.']);
      }
    } catch (\Exception $e) {
        \Log::error("Error calling stored procedure: " . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
    }
  }

  public function allocate_assignment(Request $request, $routine_id)
  {
    $routine_id = $request->routine_id;
    $session = RoutineLessonPlanSession::where('routine_id', $routine_id)->first();

    try {
      $routine_lesson_plan_session_id = $session->routine_lesson_plan_session_id;
      $exam_type = 0;
      $exam_id = 0;
      $result = DB::select('CALL lessonplan_routine_assign_teacher_student(?, ?, ?)', [$routine_lesson_plan_session_id, $exam_type, $exam_id]);

      return response()->json(['status' => 'success', 'message' => 'Assignment Allocation complete']);
        
    } catch (\Exception $e) {
        \Log::error("Error calling stored procedure: " . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Something went wrong.']);
    }
  }

  public function assignment_result(Request $request, $id, $routine_id)
  {
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;
    
    $this->data['lesson_plans'] = LessonPlan::from('adm_tran_lesson_plan as lp')
      ->join('adm_tran_teacher_lesson_plan_course_session as cs', 'lp.lesson_plan_id', '=', 'cs.lesson_plan_id')
      ->join('adm_tran_teacher_lesson_plan_course as tlc', 'cs.teacher_lesson_plan_course_id', '=', 'tlc.teacher_lesson_plan_course_id')
      ->join('courses as c', 'c.mst_courses_id', '=', 'tlc.mst_courses_id')
      ->leftJoin('adm_tran_lesson_plan_units as lu', 'lp.lesson_plan_id', '=', 'lu.lesson_plan_id')
      ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as bl', 'lp.lesson_plan_id', '=', 'bl.lesson_plan_id')
      ->join('adm_mst_blooms_taxonomy_level as btl', 'bl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
      ->join('adm_mst_routine_lesson_plan_session as rlps', function ($join) use ($routine_id) {
          $join->on('rlps.teacher_lesson_plan_course_session_id', '=', 'cs.teacher_lesson_plan_course_session_id')
              ->where('rlps.routine_id', '=', $routine_id)
              ->where('rlps.is_active', '=', 'y');
      })
      ->where('lp.client_id', Auth::user()->client_id)
      ->where('c.id', $course_id)
      ->select(
          'lp.lesson_plan_id',
          'lp.module_title',
          'lp.learning_outcome',
          'cs.teacher_lesson_plan_course_session_id',
          'lu.unit_title',
          'lu.learning_outcome as unit_learning_outcome',
          'btl.name as blooms_taxonomy_level_name'
      )
      ->groupBy('lp.lesson_plan_id', 'lp.module_title', 'cs.teacher_lesson_plan_course_session_id')
      ->get();

    if ($request->ajax()) 
    {
      // Step 1: Subquery for t_s_status
      $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('adm_tran_assign_exam_teacher as et', function ($join) {
          $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
              ->where('et.teacher_id', Auth::User()->id);
      })
      ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

        $join->on('elps.examination_id', '=', 'et.examination_id')

             ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')

             ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id');

            //  ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');

     })
      ->select(
          'ec.examination_configuration_id',
          'adm_tran_examination.examination_id',
          'adm_tran_examination.name',
          'elps.start_time as SCHEDULE',
          'adm_tran_examination.result_process_status',
          DB::raw('ec.total_marks as marks'),
          DB::raw('SUM(ec.duration) as duration')
      )
      ->groupBy('adm_tran_examination.examination_id')
      ->having('adm_tran_examination.examination_id', $id);

      // Step 2: Main Query
      $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
      ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
      ->join('users as u', 'u.id', '=', 'aes.student_id')
      ->joinSub($t_s_status, 't_s_status', function ($join) {
          $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
      })
      ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
      ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
        $join->on('cs.user_id', '=', 'aes.student_id')
          ->where('cs.course_id', $id);
      })
      ->select(
          'tc_al.assign_exam_teacher_student_id',
          'tc_al.assign_exam_student_id',
          DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
          'u.email',
          'tc_al.paper_checking_status as is_active',
          DB::raw("'-' as ranking"),
          't_s_status.marks as total_marks',
          'aes.end_at',
          't_s_status.result_process_status',
          DB::raw("SUM(rd.weightage) as student_marks"),
          // DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          DB::raw("
            CONCAT(
                TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM ROUND(SUM(rd.weightage), 1))),
                '/',
                TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM ROUND(t_s_status.marks, 1)))
            ) as marks
          ")

      )
      ->where('tc_al.examination_id', $id);
      $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
      $examinations = $examinations->get();

      //dd($examinations);

  
      return DataTables::of($examinations)
          ->addIndexColumn()
          // ->addColumn('action', function($row) {
          //     if ($row->is_active == 'n') {
          //         if ($row->end_at) {
          //             return '<a href="'.route("teacher.assessment", $row->assign_exam_teacher_student_id).'">
          //                         <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">View</button>
          //                     </a>';
          //         } else {
          //             return '<span class="badge bg-label-danger">Not submitted</span>';
          //         }
          //     } elseif ($row->is_active == 'p') {
          //         return '<a href="'.route("teacher.assessment", $row->assign_exam_teacher_student_id).'">
          //                     <button type="button" class="btn rounded-pill btn-primary waves-effect waves-light">Check Now</button>
          //                 </a>';
          //     } else {
          //         return '<a href="'.route("teacher.assessment", $row->assign_exam_teacher_student_id).'">
          //                     <button type="button" class="btn btn-primary waves-effect waves-light">View Result</button>
          //                 </a>';
          //     }
          // })
          ->addColumn('name', function($row) {
              return '<div class="d-flex flex-column">
                        <span class="emp_name text-truncate">'.$row->name.'</span>
                        <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                      </div>';
            })

          ->addColumn('is_active', function($row){
              if($row->is_active == 'n')
              {
                if($row->end_at)
                {
                  $btn = '<span class="badge bg-label-warning">Unmarked</span>';
                }
                else
                {
                  $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
                }
              }
              elseif($row->is_active == 'p')
              {
                $btn = '<span class="badge bg-label-success">In Progress</span>';
              }
              else
              {
                $btn = '<span class="badge bg-label-success">Submitted</span>';
              } 
              return $btn;
            })
            ->addColumn('action', function($row){
              if($row->is_active == 'n')
              {
                if($row->end_at)
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Check</button>
                  </a>';
                }
                else
                {
                  $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Check</button>';
                }
              }
              elseif($row->is_active == 'p')
              {
                $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                </a>';
              }
              elseif($row->result_process_status == 'c')
              {
                $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
              </a>';
              }
              else
              {
                $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Re-Check</button>
                </a>';
              }
                
                return $btn;
            })
          ->rawColumns(['name','is_active','action'])
          ->make(true);
    } else{

      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          elps.start_time,
          elps.end_time as end_at,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      // ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

        $join->on('elps.examination_id', '=', 'aes.examination_id')

             ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')

             ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')

             ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');

      })
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

     $this->data['result_details'] = AssignExamTeacherStudentModel::where('examination_id', $id)
      ->selectRaw('SUM(IF(paper_checking_status = "c", 1, 0)) as total_student_result_publish')
      ->first();

      $this->data['routine_details'] = $routine_details;
      $this->data['title'] = 'Assignment Results';
      $this->data['parent_title'] = __('adminstaticword.Examination');
      $this->data['route_list'] = route('teacher.myclass.completed.index');
      $this->data['id'] = $id;
      $this->data['routine_id'] = $routine_id;
      $lesson_plan_id = $this->data['lesson_plans']->isNotEmpty() ? $this->data['lesson_plans']->first()->lesson_plan_id : null;
      $this->data['assesment'] = $lesson_plan_id ? ExamLessonPlan::getAssesment($lesson_plan_id, null)->where('examination_id', $id) : null;
      
      return view(view_teacher . '.myclass.assignment_result', $this->data);
    }
  }

  public function viewResponse(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.view_response')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.course.view_response')]);
  }

  public function view_quiz_review(Request $request, $routine_id)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_id'] = $routine_id;
    return view(view_teacher.'.myclass.view_quiz_review',$this->data); 
  }

  public function quiz_response(Request $request, $routine_id)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_id'] = $routine_id;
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

  public function post_quiz_review(Request $request, $routine_lesson_plan_session_id, $examination_lesson_plan_id)
  {
    
    $this->data['routine_lesson_plan_session_id'] = $routine_lesson_plan_session_id;
    $this->data['examination_lesson_plan_id'] = $examination_lesson_plan_id;    
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');

    $routineSession = RoutineLessonPlanSession::find($routine_lesson_plan_session_id);
    $this->data['routine_id'] = $routineSession->routine_id;

    $quizData = LessonPlan::post_quiz_review($routine_lesson_plan_session_id, $examination_lesson_plan_id);
    // dd($quizData);
    if(empty($quizData)){
      return back()->with('error', 'No quiz found for this lesson plan!');
    }

    $this->data['quiz_details'] = $quizData['details'];
    // dd($this->data['quiz_details']);

    $this->data['quiz_questions'] = $quizData['question'];

    return view(view_teacher.'.myclass.post_quiz_review', $this->data);
  }

  public function view_results(Request $request, $routine_lesson_plan_session_id, $examination_lesson_plan_id)
  {
    $this->data['routine_lesson_plan_session_id'] = $routine_lesson_plan_session_id;
    $this->data['examination_lesson_plan_id'] = $examination_lesson_plan_id; 
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $studentData = LessonPlan::view_results($routine_lesson_plan_session_id, $examination_lesson_plan_id);
    $this->data['details'] = $studentData['details'];

    $search = $request->input('search', '');

    if (!empty($search)) {
      $this->data['attempted_students'] = array_filter($studentData['attempted_students'], function($student) use ($search) {
        return stripos($student['user_name'], $search) !== false;
      });
        
      $this->data['not_attempted_students'] = array_filter($studentData['not_attempted_students'], function($student) use ($search) {
        return stripos($student['user_name'], $search) !== false;
      });
    } else {
        $this->data['attempted_students'] = $studentData['attempted_students'];
        $this->data['not_attempted_students'] = $studentData['not_attempted_students'];
    }

    return view(view_teacher.'.myclass.view_results', $this->data);   
  }

  public function deleteroutinelessonplan(Request $request, $id)
  {
    if ($request->ajax()) {
      DB::beginTransaction();
      try {
        $routineLessonPlan = RoutineLessonPlanSession::where('routine_lesson_plan_session_id', $id);
        RoutineLessonPlanSession::where('routine_lesson_plan_session_id', $routineLessonPlan->routine_lesson_plan_session_id)->delete();
        ActivityLog::create_activity_log('delete', 'Routine Lesson Plan Mapping', $routineLessonPlan->routine_lesson_plan_session_id);
        DB::commit();
        return response()->json([
          'status' => 'true',
          'success' => trans('flash.Deleted', ['module' => __('adminstaticword.LessonPlan')]),
          'success_details' => trans('flash.DeletedSuccessfully', ['title' => __('adminstaticword.LessonPlan')])
        ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['status' => 'false','error' => 'Failed to delete Lesson Plan!','message' => $e->getMessage()]);
      }
    }
  }

  public function lessonplan_view(Request $request)
  {
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(view_teacher.'.myclass.lesson_plan_view',$this->data); 
  }

  public function joinClassCustomLink(Request $request, $routine_id)
  {
      $routine = RoutineModel::where('routine_id', $routine_id)->first();
      $routine->update([
          'is_conducted' => 'y',
      ]);
      return redirect()->away($routine->class_joining_link);
  }
}