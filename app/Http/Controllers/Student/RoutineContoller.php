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
use App\RoutineModel;
use App\OMPRoutineModel;
use App\HolyDayCalendar;



class RoutineContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
      $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
      $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      $this->data['courses'] = DB::table('adm_tran_course_student as course_students')
                        ->join('courses', 'course_students.course_id', '=', 'courses.id')
                        ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
                        ->where('courses.is_active', '=', 'y')
                        ->where('course_students.user_id', '=', $userId)
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->groupBy('course_students.course_student_id')
                        ->get(['courses.id', 'courses.course_code', 'courses.title']);
      return view(view_student.'.routine.index',$this->data);
    }

    public function fetch_events(Request $request)
    {
      $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
      $class_event = DB::table('adm_tran_routine as routine')
                            ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                            ->Join('courses','routine.course_id','courses.id')
                            ->join('users as u', 'u.id', 'routine_head.user_id')
                            ->Join('adm_mst_section as section','rhs.section_id','section.section_id')
                            ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
                            
                            
                            
                            ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')
                            ->where('routine_head.is_deleted','n')
                            ->where('routine.is_active','y');
                            if($request->teacher)
                            {
  
                              $class_event =  $class_event->where('routine.user_id',$request->teacher);
  
                            }
                            if($request->course)
                            {
  
                              $class_event =  $class_event->where('routine.course_id',$request->course);
  
                            }

      $class_event =  $class_event->Join('adm_tran_course_student as cs', function ($join) {
        $join->on('cs.course_id', '=', 'routine.course_id')
            ->where(function ($query) {
                $query->on('cs.section_id', '=', 'rhs.section_id');
                  
            })
            ->orWhereNull('cs.course_id');
      });
      $class_event =  $class_event->where('routine.client_id',Auth::User()->client_id);
      $class_event =  $class_event->where('cs.user_id',$userId);
      $class_event =  $class_event->selectRaw("
                              routine.routine_id as id,
                              routine_head.description as title,
                              CONCAT(routine.date, 'T', routine_head.start_time) as start,
                              CONCAT(routine.date, 'T', routine_head.end_time) as end,
                              concat(SUBSTRING(u.fname,1,1),'.',u.lname) as instructor_name,
                              concat(u.fname,' ',u.lname) as instructor_full_name,
                              routine_head.routine_type,
                              routine_head.routine_categories,
                              IFNULL(v.name,'N/A') as location,
                              routine.is_conducted,
                              program.name as program_name,
                              courses.title as course_name,
                              section.name as section_name 
                          ")->groupBy('routine.routine_id')->get();
      $exam_event = DB::table('adm_tran_examination')->join('adm_mst_examination_configuration_details', 'adm_mst_examination_configuration_details.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
      ->leftJoin('courses', 'courses.id', '=', 'adm_mst_examination_configuration_details.course_id')
      ->leftJoin('adm_mst_program', 'adm_mst_program.program_id', '=', 'courses.program_id')
      ->leftJoin('adm_tran_assign_exam_teacher', 'adm_tran_assign_exam_teacher.examination_id', '=', 'adm_tran_examination.examination_id')
      ->leftJoin('adm_tran_assign_exam_student','adm_tran_assign_exam_student.examination_id','adm_tran_examination.examination_id')
      ->leftJoin('users', 'users.id', '=', 'adm_tran_assign_exam_teacher.teacher_id')
      ->selectRaw("
        adm_tran_examination.examination_id AS id,
        adm_tran_examination.name AS title,
        CONCAT(DATE_FORMAT(adm_tran_examination.start_time, '%Y-%m-%d'), 'T', TIME_FORMAT(adm_tran_examination.start_time, '%H:%i:%s')) AS start,
        CONCAT(DATE_FORMAT(adm_tran_examination.end_at, '%Y-%m-%d'), 'T', TIME_FORMAT(adm_tran_examination.end_at, '%H:%i:%s')) AS end,
        GROUP_CONCAT(DISTINCT users.fname) AS instructor_name,
        GROUP_CONCAT(DISTINCT users.full_name) AS instructor_full_name,
        adm_tran_examination.exam_method AS routine_type,
        'exam' AS routine_categories,
        'N/A' AS location,
        '' AS is_conducted,
        GROUP_CONCAT(DISTINCT adm_mst_program.name) AS program_name,
        GROUP_CONCAT(DISTINCT courses.title) AS course_name,
        NULL AS section_name
      ");
      $exam_event =  $exam_event->where('adm_tran_examination.client_id',Auth::User()->client_id);
      $exam_event =  $exam_event->where('adm_tran_assign_exam_student.student_id',$userId);
      $exam_event = $exam_event->where('adm_tran_examination.exam_type', 'e')
      ->groupBy('adm_tran_examination.examination_id')
      ->get();
      $calendar_events = $class_event->merge($exam_event);   
      $calendar_events = $calendar_events->map(function($calendar_event){
        if(!isset($calendar_event->extendedProps)) {   // checking if a key exist
          $array = array('calendar' => $calendar_event->routine_type.'_'.strtolower($calendar_event->routine_categories));
          $calendar_event->extendedProps = $array;
        }
        if($calendar_event->routine_categories=='exam') {
          $exam_status = getexaminationStateForStudent($calendar_event->id);
          if($exam_status->exam_scheduled_status == 'yet_to_start'){
            $calendar_event->joinLink = route('myexams.preprocessing',['join-online-exam',$calendar_event->id]);
          }
          else if($exam_status->exam_scheduled_status == 'resume_exam'){
            $calendar_event->joinLink = route('myexams.resume_exam',['join-online-exam',$calendar_event->id]);
          }
          else{
            $calendar_event->joinLink = NULL;
          }
        } else {
          $calendar_event->joinLink = route('student.routine.join_online_class',$calendar_event->id); 
        }
        return $calendar_event;
      });
      return \Response::json(['events' => $calendar_events]);
    }

    public function join_online_class(Request $request, $id)
    {
      $userId = Auth::user()->id;
      $routine_details = RoutineModel::find($id);
      $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$id)->first();

      if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
      {
        return redirect($routine_details->class_joining_link);
      }
      //dd($this->data['routine_details_info']->zoom_join_url);
      if($routine_details->online_platform == 1 && !empty($this->data['routine_details_info']->zoom_join_url)){
         $join_link = $this->data['routine_details_info']->zoom_join_url.'?customer_key='.$userId;
         //dd($join_link);
        return redirect($join_link);
      }
      if(empty($this->data['routine_details_info']))
      {
          return redirect(Route('admin.index'))->withErrors(['errorTeacherJoin' => 'Please wait patiently for the teacher to join the Zoom call and please try again in a few seconds.']);
      }
      $this->data['title'] = __('adminstaticword.OnlineClass');
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      return view(view_student.'.routine.join_online_class',$this->data);
      
    }

    public function live_lesson_plan(Request $request, $id)
    {
      $userId = Auth::user()->id;
      $routine_details = RoutineModel::find($id);
      $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$id)->first();

      if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
      {
        return redirect($routine_details->class_joining_link);
      }
      
      $this->data['title'] = 'My Classes';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      return view(view_student.'.routine.live_lesson_plan',$this->data);
      
    }

    public function pre_lesson_plan(Request $request, $id)
    {
      $userId = Auth::user()->id;
      $routine_details = RoutineModel::find($id);
      $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$id)->first();
      
      $this->data['title'] = 'My Classes';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      return view(view_student.'.routine.pre_lesson_plan',$this->data);
      
    }

    public function completed_lesson_plan(Request $request, $id)
    {
      $userId = Auth::user()->id;
      $routine_details = RoutineModel::find($id);
      $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$id)->first();

      if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
      {
        return redirect($routine_details->class_joining_link);
      }
      
      $this->data['title'] = 'My Classes';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      return view(view_student.'.routine.completed_lesson_plan',$this->data);
      
    }

    public function view_leaderboard(Request $request)
    {
      $userId = Auth::user()->id;
      
      $this->data['title'] = 'My Classes';
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('routine.index');
      return view(view_student.'.routine.view_leaderboard',$this->data);
      
    }
}