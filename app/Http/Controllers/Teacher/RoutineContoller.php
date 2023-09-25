<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;

use App\RoutineModel;



class RoutineContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

      $this->data['holidays'] = array();
      $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
      $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']);
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);

      return view(view_teacher.'.routine.index',$this->data);
    }

    public function fetch_events(Request $request)
    {
      $calendar_events = DB::table('adm_tran_routine as routine')
                            ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                            ->join('users as u', 'u.id', 'routine_head.user_id');



                            if($request->programId)
                            {
                             
                              $calendar_events =  $calendar_events->where('routine.program_id',$request->programId);

                            }
                            if($request->teacher)
                            {

                              $calendar_events =  $calendar_events->where('routine.user_id',$request->teacher);

                            }
                            if($request->course)
                            {

                              $calendar_events =  $calendar_events->where('routine.course_id',$request->course);

                            }
                            if($request->section)
                            {
                             
                              $calendar_events =  $calendar_events->where('routine.section_id',$request->section);

                            }



                          $calendar_events =  $calendar_events->selectRaw("
                              routine.routine_id as id,
                              routine_head.description as title,
                              CONCAT(routine.date, 'T', routine_head.start_time)  as start,
                              CONCAT(routine.date, 'T', routine_head.end_time)  as end,
                              concat(SUBSTRING(u.fname,1,1),'.',u.lname) as instructor_name,
                              routine_head.routine_categories
                          ")->get();
      $calendar_events = $calendar_events->map(function($calendar_event){
        if(!isset($calendar_event->extendedProps)) {   // checking if a key exist
          $array = array('calendar' => 'Classes');
          $calendar_event->extendedProps = $array;
        }
        return $calendar_event;
      });
      return \Response::json(['events' => $calendar_events]);
    }







}