<?php

namespace App\Http\Controllers\Student;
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
use App\OMPRoutineModel;



class RoutineContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      $this->data['courses'] = DB::table('adm_tran_course_student as course_students')
                        ->join('courses', 'course_students.course_id', '=', 'courses.id')
                        ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
                        ->where('courses.is_active', '=', 'y')
                        ->where('course_students.user_id', '=', Auth::User()->id)
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->groupBy('course_students.course_student_id')
                        ->get(['courses.id', 'courses.course_code', 'courses.title']);
      return view(view_student.'.routine.index',$this->data);
    }

    public function fetch_events(Request $request)
    {
      $calendar_events = DB::table('adm_tran_routine as routine')
                            ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                            ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
                            ->leftJoin('courses','routine.course_id','courses.id')
                            ->leftJoin('adm_mst_section as section','routine.section_id','section.section_id')
                            ->join('users as u', 'u.id', 'routine_head.user_id');

                            if($request->teacher)
                            {
  
                              $calendar_events =  $calendar_events->where('routine.user_id',$request->teacher);
  
                            }
                            if($request->course)
                            {
  
                              $calendar_events =  $calendar_events->where('routine.course_id',$request->course);
  
                            }

      $calendar_events =  $calendar_events->Join('adm_tran_course_student as cs', function ($join) {
        $join->on('cs.course_id', '=', 'routine.course_id')
            ->where(function ($query) {
                $query->on('cs.section_id', '=', 'routine.section_id')
                    ->orWhere('routine.section_id', '=', null);
            })
            ->orWhereNull('cs.course_id');
    });


    $calendar_events =  $calendar_events->where('routine.client_id',Auth::User()->client_id);

    $calendar_events =  $calendar_events->where('cs.user_id',Auth::User()->id);


      $calendar_events =  $calendar_events->selectRaw("
                              routine.routine_id as id,
                              routine_head.description as title,
                              CONCAT(routine.date, 'T', routine_head.start_time)  as start,
                              CONCAT(routine.date, 'T', routine_head.end_time)  as end,
                              concat(SUBSTRING(u.fname,1,1),'.',u.lname) as instructor_name,
                              concat(u.fname,' ',u.lname) as instructor_full_name,
                              routine_head.routine_type,
                              routine_head.routine_categories,
                              routine.location,
                              program.name as program_name,
                              courses.title as course_name,
                              section.name as section_name
                          ")->groupBy('routine.routine_id')->get();
      $calendar_events = $calendar_events->map(function($calendar_event){
        if(!isset($calendar_event->extendedProps)) {   // checking if a key exist
          $array = array('calendar' => $calendar_event->routine_type.'_'.strtolower($calendar_event->routine_categories));
          $calendar_event->extendedProps = $array;
        }
        return $calendar_event;
      });
      return \Response::json(['events' => $calendar_events]);
    }

    public function join_online_class(Request $request, $id)
    {

      
      $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$id)->first();

      //dd($this->data['routine_details_info']);

      $this->data['title'] = __('adminstaticword.OnlineClass');
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');


      return view(view_student.'.routine.join_online_class',$this->data);
      
    }

}