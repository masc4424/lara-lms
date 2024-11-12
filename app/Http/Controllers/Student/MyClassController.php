<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;



use Auth;
use DB;
use Image;
use DataTables;

use Illuminate\Http\Request;



class MyClassController extends Controller
{
  public function schedule_index(Request $request)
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
              'status' => 'Started',
              'type' => 'online',
              'program' => 'B.Tech in Civil Engineering',
              'schedule' => '14-Jul-2023 at 11:00 AM',
              'time' => '2 min ago',
          ],
          [
              'name' => 'Concrete & Raw Materials',
              'status' => 'Upcoming',
              'type' => 'offline',
              'program' => 'B.Tech in Civil Engineering',
              'schedule' => '14-Jul-2023 at 11:00 AM',
              'time' => '2d left',
          ]
      ];
  
      return DataTables::of(collect($staticData))
          ->addIndexColumn()
          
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
          
          ->rawColumns(['action'])
          ->make(true);
    } else {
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