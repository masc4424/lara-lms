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

use Illuminate\Http\Request;



class MyClassController extends Controller
{
  // public function schedule_index(Request $request)
  // {
  //   $this->data['segment'] = request()->segment(2);

  //   // if($this->data['segment'] == "scheduled")
  //   // {
  //   //   $onlineclass =$onlineclass->where('is_completed','like','%y%');
  //   // } else {
  //   //   $onlineclass =$onlineclass->where('is_completed','like','%n%');
  //   // }

  //   if ($request->ajax()) {
  //     $staticData = [
  //         [
  //             'name' => 'Concrete & Raw Materials',
  //             'status' => 'Started',
  //             'type' => 'online',
  //             'program' => 'B.Tech in Civil Engineering',
  //             'schedule' => '14-Jul-2023 at 11:00 AM',
  //             'time' => '2 min ago',
  //         ],
  //         [
  //             'name' => 'Concrete & Raw Materials',
  //             'status' => 'Upcoming',
  //             'type' => 'offline',
  //             'program' => 'B.Tech in Civil Engineering',
  //             'schedule' => '14-Jul-2023 at 11:00 AM',
  //             'time' => '2d left',
  //         ]
  //     ];
  
  //     return DataTables::of(collect($staticData))
  //         ->addIndexColumn()
          
  //         ->addColumn('action', function($row) {
  //           if ($row['type'] === 'offline') {
  //               $btn = '<div class="d-inline-block">
  //                         <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.scheduled.view_location").'">View Location</a>   
  //                       </div>';
  //           } else {
  //               $btn = '<div class="d-inline-block">
  //                         <a href="javascript:void(0);" class="btn btn-primary">Join Now</a>
  //                       </div>';
  //           }
  //           return $btn;
  //         })
          
  //         ->rawColumns(['action'])
  //         ->make(true);
  //   } else {
  //     return view(view_student.'.myclass.index', $this->data);

  //   }
  // }

  // public function schedule_index(Request $request)
  // {
  //     $this->data['segment'] = request()->segment(2);

  //     if ($request->ajax()) {
  //         $schedule_class = RoutineModel::getStudentClass($is_scheduled = true);

  //         return DataTables::of(collect($schedule_class))
  //             ->addIndexColumn()
  //             ->addColumn('class_name', function($row) {
  //                 return '<div>' . $row->title . '</div>';
  //             })
  //             ->addColumn('program', function($row) {
  //                 return '<div>' . $row->p_name . '</div>';
  //             })
  //             ->addColumn('status', function($row) {
  //                 $current_time = str_replace(':', '', date("H:i:s"));
  //                 $start_time = str_replace(':', '', $row->start_time);
  //                 $end_time = str_replace(':', '', $row->end_time);

  //                 if ($current_time > $start_time && $current_time < $end_time) {
  //                     return '<span class="badge bg-label-danger me-1">Ongoing</span>';
  //                 } elseif ($current_time > $end_time) {
  //                     return '<span class="badge bg-label-success me-1">Finished</span>';
  //                 } else {
  //                     return '<span class="badge bg-label-warning me-1">Not Yet Started</span>';
  //                 }
  //             })
  //             ->addColumn('action', function($row) {
  //                 $current_time = str_replace(':', '', date("H:i:s"));
  //                 $start_time = str_replace(':', '', $row->start_time);
  //                 $end_time = str_replace(':', '', $row->end_time);

  //                 if ($row->routine_type == 'on') {
  //                     if (($current_time > $start_time) && ($current_time < $end_time)) {
  //                         return '<div class="d-inline-block">
  //                                     <a href="' . route('student.routine.join_online_class', $row->routine_id) . '" class="btn btn-primary">
  //                                         Join Here
  //                                     </a>
  //                                 </div>';
  //                     } elseif ($current_time > $end_time) {
  //                         return '<div class="d-inline-block">
  //                                     <span class="text-warning">No Mark</span>
  //                                 </div>';
  //                     } else {
  //                         return '<div class="d-inline-block">
  //                                     <span class="btn btn-primary disabled">Join Now</span>
  //                                 </div>';
  //                     }
  //                 } else {
  //                     return '<div class="d-inline-block">
  //                                 <span class="text-danger">Absent</span>
  //                             </div>';
  //                 }
  //             })
  //             ->addColumn('time', function($row) {
  //                 return '<div>' . date("h:i A", strtotime($row->start_time)) . '</div>';
  //             })
  //             ->addColumn('class_type', function($row) {
  //                 return $row->routine_type == "on" ? 'Online' : 'Offline';
  //             })
  //             ->addColumn('schedule', function($row) {
  //                 return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
  //                         <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . '</small>';
  //             })
  //             ->rawColumns(['class_name', 'status', 'action', 'time', 'schedule', 'class_type', 'program'])
  //             ->make(true);
  //     } else {
  //         return view(view_student . '.myclass.index', $this->data);
  //     }
  // }

  public function schedule_index(Request $request)
  {
      $this->data['segment'] = request()->segment(2);

      if ($request->ajax()) {
          $schedule_class = RoutineModel::getStudentClass($is_scheduled = true);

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

                  if ($current_time > $start_time && $current_time < $end_time) {
                      return '<span class="badge bg-label-danger me-1">Ongoing</span>';
                  } elseif ($current_time > $end_time) {
                      return '<span class="badge bg-label-success me-1">Finished</span>';
                  } elseif ($current_time < $start_time) {
                      return '<span class="badge bg-label-warning me-1">Not Started</span>';
                  } else {
                      return '<span class="badge bg-label-info me-1">--</span>';
                  }
              })
              ->addColumn('time', function ($row) {
                  return '<div>' . date("h:i A", strtotime($row->start_time)) . '</div>';
              })
              ->addColumn('class_type', function($row) {
                  return $row->routine_type == "on" ? 'Online' : 'Offline';
              })
              ->addColumn('schedule', function($row) {
                  return '<div>' . date('d-m-Y', strtotime($row->date)) . '</div>
                          <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . '</small>';
              })
              ->addColumn('action', function ($row) {
                  $current_time = str_replace(':', '', date("H:i:s"));
                  $start_time = str_replace(':', '', $row->start_time);
                  $end_time = str_replace(':', '', $row->end_time);

                  if ($row->routine_type == 'on') {
                      if(($current_time > $start_time)&&($current_time < $end_time) && $row->date==date('Y-m-d') ){
                          return '<a href="' . route('student.routine.join_online_class', $row->routine_id) . '" class="btn btn-primary">
                                      Join Here
                                  </a>';
                      } elseif ($current_time > $end_time) {
                          return '<span class="text-warning">No Mark</span>';
                      } else {
                          return '<span class="btn btn-primary disabled">Join Now</span>';
                      }
                  } else {
                      return '<span class="text-danger">Absent</span>';
                  }
              })
            ->rawColumns(['class_name', 'status', 'action', 'time', 'schedule', 'class_type', 'program'])
            ->make(true);
      } else {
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


  // public function completed_index(Request $request)
  // {
  //   $this->data['segment'] = request()->segment(2);

  //   // if($this->data['segment'] == "scheduled")
  //   // {
  //   //   $onlineclass =$onlineclass->where('is_completed','like','%y%');
  //   // } else {
  //   //   $onlineclass =$onlineclass->where('is_completed','like','%n%');
  //   // }

  //   if ($request->ajax()) {
  //     $staticData = [
  //         [
  //             'name' => 'Concrete & Raw Materials',
  //             'status' => 'Absent',
  //             'type' => 'online',
  //             'program' => 'B.Tech in Civil Engineering',
  //             'schedule' => '14-Jul-2023 at 11:00 AM',
  //             'time' => '120 min',
  //         ],
  //         [
  //             'name' => 'Concrete & Raw Materials',
  //             'status' => 'Present',
  //             'type' => 'offline',
  //             'program' => 'B.Tech in Civil Engineering',
  //             'schedule' => '14-Jul-2023 at 11:00 AM',
  //             'time' => '120 min',
  //         ]
  //     ];
  
  //     return DataTables::of(collect($staticData))
  //         ->addIndexColumn()
          
  //         ->addColumn('action', function($row) {
  //           if ($row['type'] === 'offline') {
  //               $btn = '<div class="d-inline-block">
  //                         <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.completed.view_location").'">View Location</a>
  //                       </div>';
  //           } else {
  //             $btn = '<div class="d-inline-block">
  //                       <a href="javascript:void(0);" data-bs-toggle="tooltip" title="No recording available for this class">
  //                         <i class="fa-sharp fa-solid fa-circle-play fa-3x"></i>  
  //                       </a>
  //                     </div>';
  //           }
  //           return $btn;
  //         })
          
  //         ->rawColumns(['action'])
  //         ->make(true);
  //   } else {
  //     return view(view_student.'.myclass.completed_index', $this->data);

  //   }
  // }

  public function completed_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

    if ($request->ajax()) {
      $schedule_class = RoutineModel::getStudentClass($is_scheduled = false);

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

            if ($row->routine_type == 'on') {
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
                    <small class="text-muted">' . date("h:i A", strtotime($row->start_time)) . '</small>';
          })
          ->addColumn('action', function ($row) {

              if ($row['routine_type'] === 'off') {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.completed.view_location").'">Location</a>
                        </div>';
              } else {
                $btn = '<div class="d-inline-block">
                          <a href="'.route("student.myclass.completed.play_recording", $row->routine_id).'" data-bs-toggle="tooltip" title="">
                            <svg xmlns="http://www.w3.org/2000/svg" height="48" width="48" viewBox="0 0 24 24" fill="currentColor">
                              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>
                            </svg>
                          </a>
                        </div>';
              }
              return $btn;
          })
        ->rawColumns(['class_name', 'status', 'action', 'duration', 'schedule', 'class_type', 'program'])
        ->make(true);
    } else {
      return view(view_student.'.myclass.completed_index', $this->data);

    }
  }

  public function completed_form(Request $request)
  {
    $formHtml = view(view_student . '.myclass.completed_view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('student.myclass.completed.view_location')]);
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
      $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$recording->recording_file;
    } else {
      if(isset($this->data['recordings']) && !empty($this->data['recordings'])){
        $this->data['media_path'] = AWS_PATH_SHOW.'/zoom_recordings/'.$this->data['recordings'][0]->recording_file;
      }
    }
    return view(view_student.'.myclass.play_recording', $this->data);
  }
}