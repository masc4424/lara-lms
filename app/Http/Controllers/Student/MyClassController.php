<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;



use Auth;
use DB;
use Image;
use DataTables;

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

  public function schedule_index(Request $request)
  {
    $this->data['segment'] = request()->segment(2);

    if ($request->ajax()) 
    {
      

      $schedule_class = RoutineModel::getStudentClass($is_scheduled = true);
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
            $current_time = str_replace(':','',date("H:i:s"));
            $start_time = str_replace(':','',$row->start_time);
            $end_time = str_replace(':','',$row->end_time);

            if(($current_time > $start_time)&&($current_time < $end_time)){
            $btn = '<span class="badge bg-label-danger me-1">Ongoing</span>';
            } elseif(($current_time > $end_time)){
              $btn = '<span class="badge bg-label-success me-1">Finished</span>';
            } elseif(($current_time < $start_time)){
              $btn = '<span class="badge bg-label-warning me-1">Not Yet Started</span>';
            } else {
              $btn = '<span class="badge bg-label-info me-1">--</span>';
            }
            return $btn;
          })

          ->addColumn('action', function($row) {
              if ($row['type'] === 'offline') {
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.scheduled.view_location").'">View Location</a>   
                          </div>';
              } else {
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-primary">Join Now</a>
                          </div>';
              }          
            return $btn;
          })

          ->addColumn('time', function($row) {
            $btn = '<div>'.date("h:i A", strtotime($row->start_time)).'</div>';
            return $btn;
          })

          ->addColumn('class_type', function($row) {
            $btn = $row->routine_type == "on" ? 'Online' : 'Offline';
            return $btn;
          })

          ->addColumn('schedule', function($row) {
            $btn = '<div>'.date('d-m-Y', strtotime($row->date)).'</div>
                    <small class="text-muted">'.date("h:i A", strtotime($row->start_time)).'</small>
                  ';
            return $btn;
          })          
          ->rawColumns(['class_name','status','action','time','schedule','class_type','program'])
          ->make(true);
    } 
    else 
    {
      return view(view_student.'.myclass.index', $this->data);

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

    // if($this->data['segment'] == "scheduled")
    // {
    //   $onlineclass =$onlineclass->where('is_completed','like','%y%');
    // } else {
    //   $onlineclass =$onlineclass->where('is_completed','like','%n%');
    // }

    if ($request->ajax()) {
      $staticData = [
          [
              'name' => 'Concrete & Raw Materials',
              'status' => 'Absent',
              'type' => 'online',
              'program' => 'B.Tech in Civil Engineering',
              'schedule' => '14-Jul-2023 at 11:00 AM',
              'time' => '120 min',
          ],
          [
              'name' => 'Concrete & Raw Materials',
              'status' => 'Present',
              'type' => 'offline',
              'program' => 'B.Tech in Civil Engineering',
              'schedule' => '14-Jul-2023 at 11:00 AM',
              'time' => '120 min',
          ]
      ];
  
      return DataTables::of(collect($staticData))
          ->addIndexColumn()
          
          ->addColumn('action', function($row) {
            if ($row['type'] === 'offline') {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="'.route("student.myclass.completed.view_location").'">View Location</a>
                        </div>';
            } else {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" data-bs-toggle="tooltip" title="No recording available for this class">
                          <i class="fa-sharp fa-solid fa-circle-play fa-3x"></i>  
                        </a>
                      </div>';
            }
            return $btn;
          })
          
          ->rawColumns(['action'])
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
}