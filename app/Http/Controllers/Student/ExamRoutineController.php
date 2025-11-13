<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use Auth;
use DB;
use Validator;
use Session;

use DataTables;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use App\CommonModel;
use App\UniversityProgramModel;
use App\HolyDayCalendar;

use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\Terms;
use App\RoutineModel;
use App\OMPRoutineModel;
use App\Models\ExamScheduleSlotModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleModel;
use App\CourseStudentModel;

class ExamRoutineController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    if(!permissionCheck(['student_examination_routine','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
    $this->data['courses'] = CourseStudentModel::from('adm_tran_course_student as cs')
    ->join('users', 'cs.user_id', '=', 'users.id')
    ->join('courses', 'cs.course_id', '=', 'courses.id')
    ->join('adm_trn_term', function($join){
      $join->on('adm_trn_term.term_id','=','courses.term_id')
            ->where('adm_trn_term.is_active','y');
      })
    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
    ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')

    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
    ->join('adm_tran_program_student as ps', function($join) {
        $join->on('ps.user_id', '=', 'cs.user_id')
             ->on('up.university_program_id', '=', 'ps.university_program_id')
             ->on('courses.term_id', '=', 'ps.term_id')
             ->where('ps.user_id', '=', Auth::User()->id);
    })
    
    ->Join('adm_trn_course_user as cu', function($join) {
        $join->on('cu.course_id', '=', 'courses.id')
             ->on('cs.section_id', '=', 'cu.section_id');
    })
    ->leftJoin('adm_tran_course_survey_header as chs', 'chs.course_id','courses.id')
    ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id','chs.course_survey_header_id')
    ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')

    ->leftJoin('users as u', 'cu.user_id', '=', 'u.id')
    ->where('courses.is_active', '=', 'y')
    ->where('cs.user_id', '=', Auth::User()->id)
    ->where('courses.client_id', '=', Auth::User()->client_id)
    ->select(
        'courses.*',
        'adm_trn_term.term_name',
        'p.name as semester_name',
        'up.name as program_name',
        'elps.start_time',
        'elps.end_time',
        DB::raw("GROUP_CONCAT(DISTINCT CONCAT(u.id, '-', u.full_name, '-', IF(u.user_img, u.user_img, 'df.png'))) AS instructors"),  
    )->get();

    $this->data['schedules'] = CourseStudentModel::join('courses as c','c.id','=','adm_tran_course_student.course_id')
                ->join('adm_tran_examination_schedule_details as esd','esd.mst_courses_id','=','c.mst_courses_id')
                ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','=','esd.examination_schedule_id')
                ->join('adm_trn_term as t','t.term_id','=','es.term_id')
                ->join('adm_mst_examination_name as en','en.examination_name_id','=','es.examination_name_id')
                ->join('adm_tran_examination_schedule_application as esa', function ($join) {
                    $join->on('esa.examination_schedule_id', '=', 'es.examination_schedule_id')
                        ->where('esa.student_id', '=', Auth::user()->id);
                })
                ->leftJoin('adm_tran_exam_schedule_student as ess', 'ess.examination_schedule_application_id', 'esa.examination_schedule_application_id')
                ->where('adm_tran_course_student.user_id','=', Auth::user()->id)
                ->groupBy('es.examination_schedule_id', 'en.name', 't.term_name', 'es.start_date', 'es.end_date', 'esa.application_status')
                ->orderBy('es.examination_schedule_id','DESC')
                ->select([
                    'es.examination_schedule_id', 
                    'es.schedule_title as schedule_title',
                    'en.name as exam_type',
                    't.term_name as term',
                    'es.start_date as start_date',
                    'es.end_date as end_date',
                    'esa.application_status as status',
                    'es.is_enrollment_finalise as final',
                    'es.application_end_date as application_end_date',
                    'es.is_generate_admit_card',
                    'ess.exam_schedule_student_id'
                ])->get();

    return view(view_student.'.exam_routine.index',$this->data);

  }

  public function fetch_events(Request $request)
  {
    $examination_schedule_id = $request->examination_schedule_id ? $request->examination_schedule_id : '-1';
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $exam_event = array();   
    $exam_event = ExamScheduleSlotModel::from('adm_tran_examination_schedule_slot as slot')
                          ->join('adm_tran_examination_schedule_details as details', 'slot.examination_schedule_details_id', '=', 'details.examination_schedule_details_id')
                          ->join('adm_tran_examination_schedule as schedule', 'details.examination_schedule_id', '=', 'schedule.examination_schedule_id')
                          ->leftjoin('courses',function($join) use($parentChildAccount)
                          {
                            $join->on('courses.mst_courses_id', '=', 'details.mst_courses_id')
                              ->on('courses.term_id', '=', 'schedule.term_id');

                            if(!empty($parentChildAccount))
                            {
                              $join->where(function($con) use($parentChildAccount){
                              $con->whereIn('courses.academic_struct_id',$parentChildAccount)
                                ->orWhereNull('courses.academic_struct_id');
                              });
                            }

                          })
                          ->join('adm_tran_course_student as cs', 'cs.course_id', '=', 'courses.id')
                          ->join('users', 'cs.user_id', '=', 'users.id')
                          ->join('adm_trn_term', function($join){
                              $join->on('adm_trn_term.term_id','=','courses.term_id')
                                    ->where('adm_trn_term.is_active','y');
                              })
                            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
                            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')

                            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                            ->join('adm_tran_program_student as ps', function($join) {
                                $join->on('ps.user_id', '=', 'cs.user_id')
                                    ->on('up.university_program_id', '=', 'ps.university_program_id')
                                    ->on('courses.term_id', '=', 'ps.term_id')
                                    ->where('ps.user_id', '=', Auth::User()->id);
                            })
                            ->join('adm_trn_course_user as cu', function($join) {
                            $join->on('cu.course_id', '=', 'courses.id')
                                ->on('cs.section_id', '=', 'cu.section_id');
                            })
                            ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')

                            ->leftJoin('users as u', 'cu.user_id', '=', 'u.id')
                            ->groupBy('courses.id');

                          if($examination_schedule_id)
                          {

                            // $exam_event =  $exam_event->where('details.course_id',$request->course);
                            $exam_event =  $exam_event->where('details.examination_schedule_id',$examination_schedule_id);

                          }
        
                          if($request->course)
                          {

                            // $exam_event =  $exam_event->where('details.course_id',$request->course);
                            $exam_event =  $exam_event->where('details.mst_courses_id',$request->course);

                          }
                          $exam_event =  $exam_event->where('slot.client_id',Auth::User()->client_id);
                          $exam_event =  $exam_event->where('slot.is_deleted','n');

                          $exam_event =  $exam_event->selectRaw("
                          slot.examination_schedule_slot_id as id,
                          CONCAT(courses.title, ' (', courses.course_code, ')') as title,                          
                          CONCAT(slot.date, 'T', slot.start_time)  as start,
                          schedule.schedule_title as course_name,
                          'on_exam' as calendar
                        ")
                    
                      ->get();

    $calendar_events = $exam_event;                       
   // dd($calendar_events);                       
    $calendar_events = $exam_event->map(function($event) {
      return [
          'id' => $event->id,
          'title' => $event->title,
          'start' => $event->start,
          'extendedProps' => [
              'calendar' => 'on_exam',
              'course_name' => $event->course_name
          ]
      ];
    });

    return \Response::json(['events' => $calendar_events]);
  }

}