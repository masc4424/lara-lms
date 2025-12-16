<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;



use Auth;
use DB;
use Image;
use DataTables;
use Carbon\Carbon;
use App\OmpTransactionModel;
use App\RoutineModel;
use App\Course;
use App\CoursePageModel;
use Avatar;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\User;
use App\Models\UniversityProgramCourseModel;
use App\StudentAttendenceModel;
use App\Models\ExamLessonPlan;
use App\Models\LessonPlan;
use App\Models\RoutineLessonPlanSession;
use App\CourseStudentModel;
use App\Models\ExaminationLessonPlan;

use Illuminate\Http\Request;
use App\Helpers\ImageHelper;

class MyClassController extends Controller
{
  public function schedule_index(Request $request)
  {
      $this->data['segment'] = request()->segment(2);
      $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

      if ($request->ajax()) {
          
          $search_param['course_id'] = $request->input('course_id');
          $search_param['teacher_id'] = $request->input('teacher_id');
          $search_param['start_on'] = $request->input('start_on');
          $search_param['end_at'] = $request->input('end_at');
          $search_param['type'] = $request->input('type');

          $schedule_class = RoutineModel::getStudentClass($is_scheduled = true, $search_param);
          // dd($schedule_class);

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

          if (permissionCheck(['student_view_lesson_plan', 'All Permission'])) {
            $student_view_lesson_plan = true;
          } else{
            $student_view_lesson_plan = false;
          }

          return DataTables::of(collect($schedule_class))
              ->addIndexColumn()
              ->addColumn('class_name', function ($row) {
                  return '<div>' . $row->title . '</div>';
              })
              ->addColumn('program', function($row) {
                  return '<div>' . $row->p_name . '</div>';
              })
              ->addColumn('status', function ($row) {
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
              ->addColumn('time', function ($row) {                      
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
                  return $row->routine_type == "on" ? 'Online' : 'Offline';
              })
              ->addColumn('schedule', function($row) {
                  return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
                          <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . ' - ' . date("h:i A", strtotime($row->end_time)) . '</small>';
              })
              ->addColumn('action', function ($row) use($student_view_lesson_plan) {
                  $current_time = str_replace(':', '', date("H:i:s"));
                  $start_time = str_replace(':', '', $row->start_time);
                  $end_time = str_replace(':', '', $row->end_time);
                  $hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();

                  if ($current_time > $start_time && $current_time < $end_time) {
                      $lesson_plan_route = route('student.routine.live_lesson_plan', $row->routine_id);
                  } else {
                      $lesson_plan_route = route('student.routine.pre_lesson_plan', $row->routine_id);
                  }

                  if ($row->routine_type == 'on') {

                      if(Carbon::parse($row->date)->isToday()) {
                          if (($current_time > $start_time) && ($current_time < $end_time)) {
                              $disable_class = $row->is_conducted == 'y' ? "btn-danger" : "btn-secondary";
                              $disable_attrs = $row->is_conducted == 'y' ? "" : 'disabled title="Class is Not started by teacher yet"';
                              
                              $output = '<div class="d-flex justify-content-between align-items-center gap-2">';

                              if ($row->online_platform == 3) {
                                  $output .= '<a href="'.$row->class_joining_link.'" class="btn '.$disable_class.'" '.$disable_attrs.'>Join</a>';
                              } else {
                                  $output .= '<button type="button"
                                              class="btn '.$disable_class.'"
                                              id="joinZoom"
                                              data-routine_id="'.$row->routine_id.'"
                                              '.$disable_attrs.'>Join</button>';
                              }

                              if ($student_view_lesson_plan) {
                                  if ($hasLessonPlan) {
                                      $output .= '<a class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center bg-label-primary"
                                                  href="'.$lesson_plan_route.'"
                                                  style="width:40px;height:40px;">
                                                  <i class="ti ti-subtask"></i>
                                                </a>';
                                  } else {
                                      $output .= '<a class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center bg-label-secondary"
                                                  href="javascript:void(0);"
                                                  style="width:40px;height:40px;"
                                                  title="Lesson plan not available">
                                                  <i class="ti ti-subtask"></i>
                                                </a>';
                                  }
                              }

                              $output .= '</div>';
                              return $output;

                          } else {
                              $btn = '<div class="d-flex justify-content-between align-items-center gap-2">
                                          <span class="btn btn-secondary disabled" title="Class is Not started by teacher yet">Join</span>';
                          
                              if ($student_view_lesson_plan) {
                                  $btn .= $hasLessonPlan
                                      ? '<a class="btn btn-sm d-flex align-items-center justify-content-center rounded-circle bg-label-primary waves-effect" 
                                              href="' . $lesson_plan_route . '" 
                                              style="width: 40px; height: 40px;">
                                              <i class="ti ti-subtask"></i>
                                        </a>'
                                      : '<a class="btn btn-sm d-flex align-items-center justify-content-center rounded-circle bg-label-secondary" 
                                              href="javascript:void(0);" 
                                              style="width: 40px; height: 40px;" 
                                              title="Lesson plan not available">
                                              <i class="ti ti-subtask"></i>
                                        </a>';
                              }
                          
                              $btn .= '</div>';
                              return $btn;
                          }
                      } else {
                          $html = '<div class="d-flex justify-content-between align-items-center gap-2">
                                      <span class="btn btn-secondary disabled" title="Class is Not started by teacher yet">Join</span>';
                      
                          if ($student_view_lesson_plan) {
                              $html .= $hasLessonPlan
                                  ? '<a class="btn btn-sm d-flex align-items-center justify-content-center rounded-circle bg-label-primary waves-effect" 
                                          href="' . $lesson_plan_route . '" 
                                          style="width: 40px; height: 40px;">
                                          <i class="ti ti-subtask"></i>
                                    </a>'
                                  : '<a class="btn btn-sm d-flex align-items-center justify-content-center rounded-circle bg-label-secondary" 
                                          href="javascript:void(0);" 
                                          style="width: 40px; height: 40px;" 
                                          title="Lesson plan not available">
                                          <i class="ti ti-subtask"></i>
                                    </a>';
                          }
                      
                          $html .= '</div>';
                          return $html;
                      }

                  } else {
                      $btn = '<div class="d-flex justify-content-between align-items-center gap-2">
                                <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.completed.view_location", array($row->routine_header_id, $row->routine_id)).'?type=upcoming">Location</a>';
                                
                      if ($student_view_lesson_plan) {
                          if ($hasLessonPlan) {
                              $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex align-items-center justify-content-center" 
                                          href="' . $lesson_plan_route . '" 
                                          style="width: 40px; height: 40px;">
                                          <i class="ti ti-subtask"></i>
                                      </a>';
                          } else {
                              $btn .= '<a class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center bg-label-secondary" 
                                          href="javascript:void(0);" 
                                          style="width: 40px; height: 40px;" 
                                          title="Lesson plan not available">
                                          <i class="ti ti-subtask"></i>
                                      </a>';
                          }
                      }
                      $btn .= '</div>';

                      return $btn;
                  }
              })
            ->rawColumns(['class_name', 'status', 'action', 'time', 'schedule', 'class_type', 'program'])
            ->make(true);
      } else {

          $this->data['programs'] = UniversityProgramModel::getClientProgram();
          $this->data['semester'] = ProgramModel::getClientProgram();
      
          $this->data['courses'] = CourseStudentModel::from('adm_tran_course_student as course_students')
          ->join('courses', 'course_students.course_id', '=', 'courses.id')
          ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
          ->where('courses.is_active', '=', 'y')
          ->where('course_students.user_id', '=', $userId)
          ->where('courses.client_id', '=' , Auth::User()->client_id)
          ->groupBy('course_students.course_student_id')
          ->get(['courses.id', 'courses.course_code', 'courses.title']);            

          return view(view_student . '.myclass.index', $this->data);
      }
  }

  public function schedule_form(Request $request)
  {
    $formHtml = view(view_student . '.myclass.view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('student.myclass.scheduled.view_location')]);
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
      return view(view_student.'.myclass.attendance');

    }
  }

  public function completed_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);
    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

    if ($request->ajax()) {

      $search_param['course_id'] = $request->input('course_id');
      $search_param['teacher_id'] = $request->input('teacher_id');
      $search_param['start_on'] = $request->input('start_on');
      $search_param['end_at'] = $request->input('end_at');
      $search_param['type'] = $request->input('type');

      $schedule_class = RoutineModel::getStudentClass($is_scheduled = false, $search_param);
      //dd(count($schedule_class->toArray()));
      // $schedule_class = RoutineModel::getStudentClass($is_scheduled = false);

      if(permissionCheck(['student_view_lesson_plan','All Permission'])) {
        $student_view_lesson_plan = true;
      } else{
        $student_view_lesson_plan = false;
      }

      return DataTables::of(collect($schedule_class))
          ->addIndexColumn()
          ->addColumn('class_name', function ($row) {
              return '<div>' . $row->title . '</div>';
                      // <small class="text-muted">' . $row->p_name . ' - ' . $row->t_name . '</small>';
          })
          ->addColumn('program', function($row) {
              return '<div>' . $row->p_name . '</div>';
          })
          ->addColumn('status', function ($row) {
            $current_time = str_replace(':', '', date("H:i:s"));
            $start_time = str_replace(':', '', $row->start_time);
            $end_time = str_replace(':', '', $row->end_time);

            /*if ($row->routine_type == 'on') {
              if ($row->attendence_type == 1) { 
                return '<span class="text-info">Present</span>';
            } elseif ($row->attendence_type == null) { 
                return '<span class="badge bg-label-warning me-1">No Mark</span>';
            } else { 
                return '<span class="text-danger">Absent</span>';
            }
            } 
            else {
                return '<span class="badge bg-label-danger me-1">Absent</span>';
            }*/


            if ($row->student_attendence_id != null) {
              if ($row->attendence_type == 1) { 
                return '<span class="text-success">Present</span>';
              }  else { 
                  return '<span class="text-danger">Absent</span>';
              }
            } 
            else {
                return '<span class="badge bg-label-warning me-1">Not Marked</span>';
            }
            // if ($row->routine_type == 'on') {
            //   return '<span class="text-warning">No Mark</span>';    
            // } else {
            //     return '<span class="text-danger">Absent</span>';
            // }
          })
          ->addColumn('duration', function ($row) {
            $startTime = Carbon::parse($row->start_time);
            $endTime = Carbon::parse($row->end_time);
            $durationInMinutes = $startTime->diffInMinutes($endTime);

            return '<div>' . $durationInMinutes . ' min</div>';
          })
          ->addColumn('class_type', function($row) {
              return $row->routine_type == "on" ? 'Online' : 'Offline';
          })
          ->addColumn('schedule', function($row) {
            return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
                    <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) .' - '. date("h:i A", strtotime($row->end_time)) . '</small>';
          })
          ->addColumn('action', function ($row) use($student_view_lesson_plan) {
              $hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();

              if ($row['routine_type'] === 'off') {
                $btn = '<div class="d-flex gap-2">
                          <a href="javascript:void(0);" class="btn btn-primary form-open rounded-circle" data-action="'.route("student.myclass.completed.view_location", array($row->routine_header_id, $row->routine_id)).'?type=completed" style="width: 40px; height: 40px;"><i class="fa-solid fa-location-dot"></i></a>';
                          if($student_view_lesson_plan) {

                            if ($hasLessonPlan) {
                              $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex" 
                                         href="' . route('student.routine.completed_lesson_plan', $row->routine_id) . '" 
                                         style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>';
                            } else {
                                $btn .= '<a class="btn btn-sm rounded-circle d-flex bg-label-secondary" 
                                          href="javascript:void(0);" 
                                          style="float: right; width: 40px; height: 40px;" 
                                          title="Lesson plan not available"><i class="ti ti-subtask"></i></a>';
                            }
                          }
                       $btn .= '</div>';

              } else {

                if ($row->is_conducted == 'y' && $row->recording != null) {
                  $btn = '<div class="d-flex gap-2">
                          <a href="'.route("student.myclass.completed.play_recording", $row->routine_id).'" data-bs-toggle="tooltip" title="">
                            <svg xmlns="http://www.w3.org/2000/svg" height="48" width="48" viewBox="0 0 24 24" fill="currentColor">
                              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>
                            </svg>
                          </a>';
                          if($student_view_lesson_plan) {
                            if ($hasLessonPlan) {
                              $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex" 
                                         href="' . route('student.routine.completed_lesson_plan', $row->routine_id) . '" 
                                         style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>';
                            } else {
                                $btn .= '<a class="btn btn-sm rounded-circle bg-label-secondary d-flex" 
                                          href="javascript:void(0);" 
                                          style="float: right; width: 40px; height: 40px;" 
                                          title="Lesson plan not available"><i class="ti ti-subtask"></i></a>';
                            }
                          }
                      $btn .=  '</div>';
                } else {
                  $btn = '<div class="d-flex gap-2">                          
                          <button type="button" class="btn rounded-pill btn-icon btn-secondary waves-effect waves-light" title="No Recording available for this class">
                            <span class="ti ti-player-play-filled"></span>
                          </button>';
                          if($student_view_lesson_plan) {
                            if ($hasLessonPlan) {
                              $btn .= '<a class="btn btn-sm waves-effect rounded-circle bg-label-primary d-flex" 
                                         href="' . route('student.routine.completed_lesson_plan', $row->routine_id) . '" 
                                         style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>';
                            } else {
                                $btn .= '<a class="btn btn-sm rounded-circle bg-label-secondary d-flex" 
                                          href="javascript:void(0);" 
                                          style="float: right; width: 40px; height: 40px;" 
                                          title="Lesson plan not available"><i class="ti ti-subtask"></i></a>';
                            }
                          }
                        $btn .='</div>';
                }
                
              }
              return $btn;
          })
        ->rawColumns(['class_name', 'status', 'action', 'duration', 'schedule', 'class_type', 'program'])
        ->make(true);
    } else {
          $this->data['programs'] = UniversityProgramModel::getClientProgram();
          $this->data['semester'] = ProgramModel::getClientProgram();
      
          $this->data['courses'] =   CourseStudentModel::from('adm_tran_course_student as course_students')
                        ->join('courses', 'course_students.course_id', '=', 'courses.id')
                        ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
                        ->where('courses.is_active', '=', 'y')
                        ->where('course_students.user_id', '=', $userId)
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->groupBy('course_students.course_student_id')
                        ->get(['courses.id', 'courses.course_code', 'courses.title']);
      return view(view_student.'.myclass.completed_index', $this->data);

    }
  }

  public function completed_form(Request $request, $routine_header_id = null,  $routine_id = null)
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

    $this->data['student_attendance'] = StudentAttendenceModel::where(['routine_id' => $routine_id, 'student_id' => $user_id, 'client_id' => $client_id])->first();

    $formHtml = view(view_student . '.myclass.completed_view_location_form', $this->data)->render();
    return response()->json(['html' => $formHtml, 'action' => route('student.myclass.completed.view_location', array($routine_header_id,$routine_id))]);
  }

  // public function play_recording(Request $request)
  // {
  //   if ($request->ajax()) {
  //     $staticData = [
  //         [
  //           'name' => 'Aman Verma',
  //         ]
  //     ];
  
  //     return DataTables::of(collect($staticData))
  //         ->addIndexColumn()
          
  //         ->addColumn('action', function($row){        
  //           $btn = '<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
  //                   <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation" value="p" data-examfoil="" data-foil="" checked>
  //                   <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation">Present</label>
  //                   <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation1" value="a" data-examfoil="" data-foil="">
  //                   <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation1">Absent</label>
  //                 </div>';
  //           return $btn;
  //         })
          
  //         ->rawColumns(['action'])
  //         ->make(true);
  //   } else {
  //     return view(view_student.'.myclass.play_recording');

  //   }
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
      $this->data['media_path'] = ImageHelper::file_get_path('zoom_recordings/'.$recording->recording_file);
    } else {
      if(isset($this->data['recordings'][0]->recording_file) && !empty($this->data['recordings'][0]->recording_file)){
        $this->data['media_path'] = ImageHelper::file_get_path('zoom_recordings/'.$this->data['recordings'][0]->recording_file);
      }
    }

    //dd($this->data['recordings']);
    return view(view_student.'.myclass.play_recording', $this->data);
  }

  public function getMeetingDetails(Request $request)
  {
      $routineId = $request->query('routine_id');
      $routine = RoutineModel::where('routine_id', $routineId)->first();
  
      if (!$routine) {
          return response()->json(['error' => 'Routine not found'], 404);
      }
  
      $zoomId = $routine->zoom_id; 
      $zoomPass = $routine->zoom_password;
      $user = Auth::user();
  
      // Store meeting details in session
      session([
          'meetingId' => $zoomId,
          'sdkKey' => 'oJQ4SagyQhSzS38QFPXfw',
          'sdkSecret' => 'UfoKj5HnFKNqtM41l1kMde3vhkjGOitB',
          'userId' => $user->id,
          'userName' => $user->fullname.'|'.$user->id,
          'passWord' => $zoomPass,
          'role' => 0,
      ]);
  
      return response()->json(['success' => true]);
  }

  public function showMeeting(Request $request)
  {
      return view(view_student.'.zoom', [
      ]);
  }

  public function clearZoomSession()
  {
      session()->forget(['success', 'sdkKey', 'sdkSecret', 'meetingId', 'passWord', 'userId', 'userName', 'role']);
      return response()->json(['success' => true]);
  }

  public function live_lesson_plan(Request $request, $routine_id)
  {
    if(!permissionCheck(['student_view_lesson_plan','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;
    $this->data['session'] = RoutineLessonPlanSession::where('client_id', Auth::user()->client_id)->where('routine_id', $routine_id)->first();
    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);
    
    $lesson_plan_id = $this->data['lesson_plans']->isNotEmpty() ? $this->data['lesson_plans']->first()->lesson_plan_id : null;

    $pop_quizzes = ''; $assessments = '';
    if ($lesson_plan_id) {
      $client_id = Auth::user()->client_id;

      $pop_quizzes = ExaminationLessonPlan::join('adm_tran_examination as e', 'adm_mst_examination_lesson_plan.examination_id', '=', 'e.examination_id')
      ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "e.examination_id")
      ->join('adm_tran_examination_lesson_plan_schedule as elps', function($join){
          $join->on('elps.routine_lesson_plan_session_id','asgn_exm.routine_lesson_plan_session_id');
          
      })
      ->join('adm_mst_routine_lesson_plan_session as rlps', function($join) use($routine_id){
          $join->on('rlps.routine_lesson_plan_session_id','elps.routine_lesson_plan_session_id')
          ->where('rlps.routine_id', $routine_id);
          
      })
      
      ->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', '=', 'ecd.examination_configuration_id')
      ->leftJoin('adm_tran_examination_question as eq', 'e.examination_id', '=', 'eq.examination_id')
      ->where([
          'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id,
          'adm_mst_examination_lesson_plan.client_id' => $client_id,
          'adm_mst_examination_lesson_plan.exam_type' => 'q',
          // 'e.is_examination_paper_generate' => 'on',
          'asgn_exm.student_id' => Auth::user()->id
      ])
      ->select(
          'e.name', 'e.examination_id', 
          'adm_mst_examination_lesson_plan.validity_type', 
          'adm_mst_examination_lesson_plan.validity',
          'adm_mst_examination_lesson_plan.examination_lesson_plan_id',
          'elps.routine_lesson_plan_session_id',
          'elps.end_time',
          'elps.start_time',
          DB::raw('COUNT(DISTINCT eq.examination_question_id) as total_questions'),  
          DB::raw('ROUND(ecd.total_marks) as total_marks')
      )
      
      ->groupBy('e.examination_id')
      ->get();
      // dd($pop_quizzes);

        
        $assessments = ExaminationLessonPlan::join('adm_tran_examination as e', 'adm_mst_examination_lesson_plan.examination_id', '=', 'e.examination_id')
          ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "e.examination_id")
          ->join('adm_tran_examination_lesson_plan_schedule as elps', function($join){
              $join->on('elps.routine_lesson_plan_session_id','asgn_exm.routine_lesson_plan_session_id');
              
          })
          ->join('adm_mst_routine_lesson_plan_session as rlps', function($join) use($routine_id){
              $join->on('rlps.routine_lesson_plan_session_id','elps.routine_lesson_plan_session_id')
              ->where('rlps.routine_id', $routine_id);
              
          })
          
          ->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', '=', 'ecd.examination_configuration_id')
          ->leftJoin('adm_tran_examination_question as eq', 'e.examination_id', '=', 'eq.examination_id')
          ->where([
              'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id,
              'adm_mst_examination_lesson_plan.client_id' => $client_id,
              'adm_mst_examination_lesson_plan.exam_type' => 'a',
              'e.is_examination_paper_generate' => 'on',
              'asgn_exm.student_id' => Auth::user()->id
          ])
          ->select(
              'e.name', 'e.examination_id', 
              'adm_mst_examination_lesson_plan.validity_type', 
              'adm_mst_examination_lesson_plan.validity'
              ,'adm_mst_examination_lesson_plan.examination_lesson_plan_id',
              DB::raw('COUNT(eq.examination_question_id) as total_questions'), 
              DB::raw('ROUND(ecd.total_marks) as total_marks'),
              'elps.routine_lesson_plan_session_id'
          )
          
          ->groupBy('e.examination_id')
          ->get();

      }

    $this->data['PopQuiz'] = $pop_quizzes;
    $this->data['assesment'] = $assessments;

    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_details'] = $routine_details;
    return view(view_student.'.myclass.live_lesson_plan',$this->data);
    
  }

  public function pre_lesson_plan(Request $request, $routine_id)
  {
    if(!permissionCheck(['student_view_lesson_plan','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;

    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);

    $this->data['routine_details'] = $routine_details;
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    
    return view(view_student.'.myclass.pre_lesson_plan',$this->data);
  }

  public function completed_lesson_plan(Request $request, $routine_id)
  {
    if(!permissionCheck(['student_view_lesson_plan','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $routine_details = LessonPlan::getLessonPlansByRoutine($routine_id);
    $course_id = $routine_details->course_id;
    $this->data['session'] = RoutineLessonPlanSession::where('client_id', Auth::user()->client_id)->where('routine_id', $routine_id)->first();
    $this->data['lesson_plans'] = LessonPlan::getLessonPlans($routine_id, $course_id);
    $this->data['routine_details'] = $routine_details;
    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['routine_id'] = $routine_id;

    $lesson_plan_id = $this->data['lesson_plans']->isNotEmpty() ? $this->data['lesson_plans']->first()->lesson_plan_id : null;
    $pop_quizzes = ''; $assessments = '';
    if ($lesson_plan_id) {
      $client_id = Auth::user()->client_id;

      $pop_quizzes = ExaminationLessonPlan::join('adm_tran_examination as e', 'adm_mst_examination_lesson_plan.examination_id', '=', 'e.examination_id')
      ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "e.examination_id")
      ->join('adm_tran_examination_lesson_plan_schedule as elps', function($join){
          $join->on('elps.routine_lesson_plan_session_id','asgn_exm.routine_lesson_plan_session_id');
          
      })
      ->join('adm_mst_routine_lesson_plan_session as rlps', function($join) use($routine_id){
          $join->on('rlps.routine_lesson_plan_session_id','elps.routine_lesson_plan_session_id')
          ->where('rlps.routine_id', $routine_id);
          
      })
      
      ->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', '=', 'ecd.examination_configuration_id')
      ->leftJoin('adm_tran_examination_question as eq', 'e.examination_id', '=', 'eq.examination_id')
      ->where([
          'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id,
          'adm_mst_examination_lesson_plan.client_id' => $client_id,
          'adm_mst_examination_lesson_plan.exam_type' => 'q',
          // 'e.is_examination_paper_generate' => 'on',
          'asgn_exm.student_id' => Auth::user()->id
      ])
      ->select(
          'e.name', 'e.examination_id', 
          'adm_mst_examination_lesson_plan.validity_type', 
          'adm_mst_examination_lesson_plan.validity',
          'adm_mst_examination_lesson_plan.examination_lesson_plan_id',
          'elps.routine_lesson_plan_session_id',
          DB::raw('COUNT(DISTINCT eq.examination_question_id) as total_questions'),  
          DB::raw('ROUND(ecd.total_marks) as total_marks')
      )
      
      ->groupBy('e.examination_id')
      ->get();

        
        $assessments =ExaminationLessonPlan::join('adm_tran_examination as e', 'adm_mst_examination_lesson_plan.examination_id', '=', 'e.examination_id')
          ->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "e.examination_id")
          ->join('adm_tran_examination_lesson_plan_schedule as elps', function($join){
              $join->on('elps.routine_lesson_plan_session_id','asgn_exm.routine_lesson_plan_session_id');
              
          })
          ->join('adm_mst_routine_lesson_plan_session as rlps', function($join) use($routine_id){
              $join->on('rlps.routine_lesson_plan_session_id','elps.routine_lesson_plan_session_id')
              ->where('rlps.routine_id', $routine_id);
              
          })
          
          ->join('adm_mst_examination_configuration as ecd', 'e.exam_configuration_id', '=', 'ecd.examination_configuration_id')
          ->leftJoin('adm_tran_examination_question as eq', 'e.examination_id', '=', 'eq.examination_id')
          ->where([
              'adm_mst_examination_lesson_plan.lesson_plan_id' => $lesson_plan_id,
              'adm_mst_examination_lesson_plan.client_id' => $client_id,
              'adm_mst_examination_lesson_plan.exam_type' => 'a',
              'e.is_examination_paper_generate' => 'on',
              'asgn_exm.student_id' => Auth::user()->id
          ])
          ->select(
              'e.name', 'e.examination_id', 
              'adm_mst_examination_lesson_plan.validity_type', 
              'adm_mst_examination_lesson_plan.validity'
              ,'adm_mst_examination_lesson_plan.examination_lesson_plan_id',
              DB::raw('COUNT(eq.examination_question_id) as total_questions'), 
              DB::raw('ROUND(ecd.total_marks) as total_marks'),
              'elps.routine_lesson_plan_session_id'
          )
          
          ->groupBy('e.examination_id')
          ->get();

      }

     

    $this->data['PopQuiz'] = $pop_quizzes;
    $this->data['assesment'] = $assessments;

    $this->data['teacher_lesson_plan_course_session_id'] = RoutineLessonPlanSession::where('routine_id', $routine_id)
      ->value('teacher_lesson_plan_course_session_id');

    $this->data['course_id'] = RoutineModel::where('routine_id', $routine_id)
      ->value('course_id');

    //dd($this->data);

    return view(view_student.'.myclass.completed_lesson_plan',$this->data);  
  }

  public function view_leaderboard(Request $request, $course_id, $tlpcs_id)
  {
    if(!permissionCheck(['student_view_leaderboard','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['course_id'] = $course_id;
    
    $this->data['teacher_lesson_plan_course_session_id'] = $tlpcs_id;

    $this->data['routine_id'] = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $tlpcs_id)->value('routine_id');
    
    $this->data['course_title'] = Course::where('id', $course_id)->value('title');

    $this->data['lesson_details'] = LessonPlan::view_leaderboard($course_id, $tlpcs_id);

    $this->data['title'] = 'My Classes';
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');

    return view(view_student.'.myclass.view_leaderboard',$this->data);  
  }
}