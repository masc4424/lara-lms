<?php

namespace App\Http\Controllers\Teacher;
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
            if ($row['status'] === 'Upcoming') {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item form-open" data-action="'.route("teacher.myclass.scheduled.view_location").'">View Location</a>
                            <div class="dropdown-divider"></div>
                            <a href="' . route("teacher.myclass.scheduled.attendance") . '" class="dropdown-item">Attendance</a>
                          </div>
                        </div>';
            } else {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item">Join Now</a>
                          </div>
                        </div>';
            }
            return $btn;
          })
          
          ->rawColumns(['action'])
          ->make(true);
    } else {
      return view(view_teacher.'.myclass.index', $this->data);

    }
  }

  public function schedule_form(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.scheduled.view_location')]);
  }

  public function upload_recording(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.upload_recording_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.completed.upload_recording')]);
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
              'status' => 'Skipped',
              'type' => 'online',
              'program' => 'B.Tech in Civil Engineering',
              'schedule' => '14-Jul-2023 at 11:00 AM',
              'time' => '120 min',
          ],
          [
              'name' => 'Concrete & Raw Materials',
              'status' => 'Completed',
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
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:void(0);" class="dropdown-item form-open" data-action="'.route("teacher.myclass.completed.view_location").'">View Location</a>
                            <div class="dropdown-divider"></div>
                            <a href="' . route("teacher.myclass.scheduled.attendance") . '" class="dropdown-item">Edit Attendance</a>
                          </div>
                        </div>';
            } else {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="' . route("teacher.myclass.completed.play_recording") . '" class="dropdown-item">Play Recording</a>
                            <a href="javascript:void(0);" class="dropdown-item form-open" data-action="'.route("teacher.myclass.completed.upload_recording").'">Upload Recording</a>
                            <a href="' . route("teacher.myclass.scheduled.attendance") . '" class="dropdown-item">Edit Attendance</a>
                          </div>
                        </div>';
            }
            return $btn;
          })
          
          ->rawColumns(['action'])
          ->make(true);
    } else {
      return view(view_teacher.'.myclass.completed_index', $this->data);

    }
  }

  public function completed_form(Request $request)
  {
    $formHtml = view(view_teacher . '.myclass.completed_view_location_form')->render();
    return response()->json(['html' => $formHtml, 'action' => route('teacher.myclass.completed.view_location')]);
  }


  public function play_recording(Request $request)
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
      return view(view_teacher.'.myclass.play_recording');

    }
  }

  
}