<?php

namespace App\Http\Controllers;

use App\RoutineCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use DataTables;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\Terms;
use App\RoutineModel;
use App\RoutineDayModel;
use App\OMPRoutineModel;
use App\ExaminationModel;
use App\City;
use App\Models\VenueModel;
use App\CommonModel;
use App\HolyDayCalendar;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;
use App\UniversityProgramModel;
use App\Models\RoutineHeaderSection;
use App\Models\RoutineHeaderGroup;
use App\AcademicStructModel;
use App\CourseUser;
use App\ClientSettingsValueModel;
use App\StudentAttendenceModel;

use App\AcademicStructureUserRoleModel;
class RoutineController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    if(!permissionCheck(['routine','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
    //$this->data['holidays'] = json_encode(['2025-01-01','2025-01-15']);
    $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
    $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']);
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    $this->data['courses'] = Course::getClientCourse();
    $firstCourse = $this->data['courses']->first();
    $this->data['selected_course_id'] = $firstCourse ? $firstCourse->id : null;

   
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $this->data['departments'] = AcademicStructModel::where('client_id', Auth::user()->client_id)
      ->where('academic_type_id', 2)
      ->where('is_active', 'y')
      ->get(['academic_struct_id', 'name']);
    $firstTerm = $this->data['terms']->first();
    $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;


    $firstDepartment = $this->data['departments']->first();
    $this->data['selected_department_id'] = $firstDepartment ? $firstDepartment->academic_struct_id : null;
    //$this->data['sections'] = SectionModel::getClientSection();

    $this->data['sections'] = SectionModel::programSectionConCatData();


    $term_id = $this->data['selected_term_id'];
    $universityProgramsQuery = UniversityProgramModel::join('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')
        ->where('adm_mst_university_program.client_id', Auth::User()->client_id)
        ->where('c.term_id', $term_id);

    if (!empty($parentChildAccount)) {
        $universityProgramsQuery->whereIn('adm_mst_university_program.academic_struct_id', $parentChildAccount);
    }

    $this->data['university_programs'] = $universityProgramsQuery
        ->groupBy('adm_mst_university_program.university_program_id')
        ->pluck('adm_mst_university_program.name', 'adm_mst_university_program.university_program_id');

    $firstUniversityProgram = $this->data['university_programs']->first();
    $this->data['selected_university_program_id'] = $firstUniversityProgram
        ? array_key_first($this->data['university_programs']->toArray())
        : null;


    $programsQuery = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
        ->join('adm_mst_program as p', 'p.program_id', 'upcs.program_id')
        ->where('courses.term_id', $term_id)
        ->where('p.is_active', 'y')
        ->orderBy('p.program_id', 'asc');

    $this->data['programs'] = $programsQuery->pluck('p.name', 'p.program_id');
    

    $firstProgram = $this->data['programs']->first();
    $this->data['selected_program_id'] = $firstProgram
        ? array_key_first($this->data['programs']->toArray())
        : null;


    $university_program_id = $this->data['selected_university_program_id'];

    $this->data['courses'] = Course::getCourseByTermOrUniversityProgram($university_program_id, $term_id);

    $firstCourse = collect($this->data['courses'])->first();
    if ($firstCourse) {
        if (is_array($this->data['courses'])) {
            $this->data['selected_course_id'] = array_key_first($this->data['courses']);
        } else {
            $this->data['selected_course_id'] = $firstCourse->id ?? null;
        }
    } else {
        $this->data['selected_course_id'] = null;
    }

    $course_id = $this->data['selected_course_id'];
    $course_sections = CourseUser::from('adm_trn_course_user as cu')
            ->select([
                'up.university_program_id',
                'cu.course_user_id',
                'cu.section_id',
                DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
                DB::raw("CASE 
                    WHEN up.name IS NULL OR up.name = '' 
                    THEN sec.name 
                    ELSE CONCAT(up.name, ' : ', sec.name) 
                    END AS name"),
            ])
            ->join('adm_mst_section as sec', function($join) use ($parentChildAccount) {
                $join->on('cu.section_id', '=', 'sec.section_id');
                if (!empty($parentChildAccount)) {
                    $join->where(function($con) use ($parentChildAccount) {
                        $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                    });
                }
            })
            ->leftJoin('users', 'users.id', '=', 'cu.user_id')
            ->leftJoin('adm_mst_university_program as up', function($join) use ($parentChildAccount) {
                $join->on('up.university_program_id', '=', 'cu.university_program_id');
                if (!empty($parentChildAccount)) {
                    $join->whereIn('up.academic_struct_id', $parentChildAccount);
                }
            })
            ->where('cu.client_id', Auth::user()->client_id)
            ->where(function($con) {
                $con->WhereNotNull('cu.university_program_id')
                    ->orWhereNull('cu.university_program_id');
            })
            ->where('cu.course_id', $course_id)
            ->where(function($q) {
                $q->where('users.status', 1)
                  ->orWhereNull('cu.user_id');
            })
            ->groupBy('cu.section_id', 'cu.university_program_id')
            ->pluck('name', 'section_id');

        $this->data['sections'] = $course_sections;
        $firstSection = $course_sections->first();
        $this->data['selected_section_id'] = $firstSection
            ? array_key_first($course_sections->toArray())
            : null;

    $selectedDepartmentId = $this->data['selected_department_id'];

    $teachers = AcademicStructureUserRoleModel::from('adm_trn_academic_structure_user_role as asur')
        ->join('roles as r', 'r.id', '=', 'asur.role_id')
        ->join('users as u', 'u.id', '=', 'asur.user_id')
        ->where('asur.academic_struct_id', $selectedDepartmentId)
        ->where('r.is_teacher_spacific', 'y')
        ->where('asur.client_id', Auth::user()->client_id)
        ->where('asur.status', 'y')
        ->pluck('u.full_name', 'u.id');  

    $this->data['teachers'] = $teachers;
    $firstTeacher = $teachers->first();
    $this->data['selected_teacher_id'] = $firstTeacher ? array_key_first($teachers->toArray()) : null;


    return view(theme_admin.'.routine.index',$this->data);

  }

  public function fetch_events(Request $request)
  {
    

    $ChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //dd($parentChildAccount);
    $class_event = RoutineModel::from('adm_tran_routine as routine')
                          ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')

                            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')

                          ->join('adm_trn_term as term', 'term.term_id', 'routine_head.term_id')
                          ->join('adm_mst_section as section',function($join) use($ChildAccount){
                              $join->on('section.section_id','rhs.section_id');
                              if(!empty($ChildAccount))
                              {
                              $join->where(function($con) use($ChildAccount){
                              $con->whereIn('section.academic_struct_id',$ChildAccount)
                              ->orWhereNull('section.academic_struct_id');
                              });
                              }  
                          })
                          ->join('users as u', 'u.id', 'routine_head.user_id')
                         
                          ->Join('courses',function($join) use($parentChildAccount){
                            $join->on('routine.course_id','courses.id');
                             if(!empty($parentChildAccount))
                              {
                                $join->where(function($con) use($parentChildAccount){
                                $con->whereIn('courses.academic_struct_id',$parentChildAccount)
                                  ->orWhereNull('courses.academic_struct_id');
                                });
                              }
                            })
                            ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
                          ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')

                          ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                          ->leftjoin('adm_mst_groups as g','rhg.group_id','g.group_id')


                          ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', 'rhs.university_program_id')
                          ->where(function($q) use ($parentChildAccount) { 
                              if (!empty($parentChildAccount)) {
                                  $q->whereNull('rhs.university_program_id');
                                  $q->orWhere(function($sub) use ($parentChildAccount) {
                                      $sub->whereNotNull('rhs.university_program_id')
                                          ->whereIn('up.academic_struct_id', $parentChildAccount);
                                  });
                              }
                          })



                          ->where('routine_head.is_deleted','n')
                          ->where('routine.is_active','y')
                          ->where('term.is_active', 'y');
                          if($request->termId)
                          {
                            $class_event = $class_event->where('routine_head.term_id', $request->termId);
                          }

                         

                          if ($request->department) {
                              $class_event = $class_event->where('u.academic_struct_id', $request->department);
                          }

                          if($request->programId)
                          {
                           
                            $class_event =  $class_event->where('routine.program_id',$request->programId);

                          }
                          if($request->teacher)
                          {

                            $class_event =  $class_event->where('routine.user_id',$request->teacher);

                          }
                          if($request->course)
                          {

                            $class_event =  $class_event->where('routine.course_id',$request->course);

                          }
                          if($request->section)
                          {
                            $sec_up = explode(',',$request->section);

                            if(isset($sec_up) && !empty($sec_up['0'])){ //  Section 
                              $class_event =  $class_event->where('rhs.section_id',$sec_up['0']);
                            }
                            if(isset($sec_up) && !empty($sec_up['1'])){ // University program
                              $class_event =  $class_event->where('rhs.university_program_id',$sec_up['1']);
                            }
                            

                          }

                          if($request->group_id)
                          {

                            $class_event =  $class_event->where('rhg.group_id',$request->group_id);

                          }
                          if($request->start_date && $request->end_date) {
                              $class_event = $class_event->whereDate('routine.date', '>=', $request->start_date)
                                                        ->whereDate('routine.date', '<=', $request->end_date);
                          }

                          
                          // if(Auth::User()->user_type == 'c')
                          // {
                          //   $class_event =  $class_event->where('routine.user_id',Auth::User()->id);
                          // }


                          $class_event =  $class_event->where('routine.client_id',Auth::User()->client_id);

                          $class_event =  $class_event->selectRaw("
                          routine_head.routine_header_id,
                          routine.routine_id as id,
                          routine_head.description as title,
                          CONCAT(routine.date, 'T', routine_head.start_time)  as start,
                          CONCAT(routine.date, 'T', routine_head.end_time)  as end,
                          concat(SUBSTRING(u.fname,1,1),'.',u.lname) as instructor_name,
                          concat(u.fname,' ',u.lname) as instructor_full_name,
                          routine_head.routine_type,
                          routine_head.routine_categories,
                          IFNULL(v.name,'N/A') as location,
                          routine.is_conducted,
                          term.term_name,
                          program.name as program_name,
                          courses.title as course_name,
                          GROUP_CONCAT( DISTINCT section.name) as section_name,
                          GROUP_CONCAT( DISTINCT g.name) as group_name
                      ")
                      ->groupBy('routine.routine_id')   
                       ->toBase() 
                      ->get();

        //dd($class_event);


         $exam_event = array();            
         $exam_event = ExaminationModel::join('adm_mst_examination_configuration_details', 'adm_mst_examination_configuration_details.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')

        //->leftJoin('courses', 'courses.id', '=', 'adm_mst_examination_configuration_details.course_id')

        ->leftjoin('courses',function($join) use($parentChildAccount)
        {
          $join->on('adm_mst_examination_configuration_details.course_id','courses.id');

          if(!empty($parentChildAccount))
          {
            $join->where(function($con) use($parentChildAccount){
            $con->whereIn('courses.academic_struct_id',$parentChildAccount)
              ->orWhereNull('courses.academic_struct_id');
            });
          }

        })
        
        ->leftJoin('adm_mst_program', 'adm_mst_program.program_id', '=', 'courses.program_id')
        ->leftJoin('adm_tran_assign_exam_teacher', 'adm_tran_assign_exam_teacher.examination_id', '=', 'adm_tran_examination.examination_id')
        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'adm_tran_assign_exam_teacher.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'adm_tran_assign_exam_teacher.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'adm_tran_assign_exam_teacher.routine_lesson_plan_session_id');
  
              //  ->orOn('elps.course_survey_header_id', '=', 'adm_tran_assign_exam_teacher.course_survey_header_id');
  
      })
        ->leftJoin('users', 'users.id', '=', 'adm_tran_assign_exam_teacher.teacher_id')
        ->selectRaw("
          adm_tran_examination.examination_id AS id,
          adm_tran_examination.name AS title,
          CONCAT(DATE_FORMAT(elps.start_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.start_time, '%H:%i:%s')) AS start,
          CONCAT(DATE_FORMAT(elps.end_time, '%Y-%m-%d'), 'T', TIME_FORMAT(elps.end_time, '%H:%i:%s')) AS end,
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
        $exam_event = $exam_event->where('adm_tran_examination.client_id',Auth::User()->client_id)
                                 ->where('adm_tran_examination.exam_type', 'e')
                                 ->groupBy('adm_tran_examination.examination_id')
                                 ->get();
                                                   
        $calendar_events = $class_event->merge($exam_event);                       


       //dd($calendar_events);                       
      $calendar_events = $calendar_events->map(function($calendar_event){
        if(!isset($calendar_event->extendedProps)) {   // checking if a key exist
          $array = array('calendar' => $calendar_event->routine_type.'_'.strtolower($calendar_event->routine_categories));
          $calendar_event->extendedProps = $array;
        }
        if($calendar_event->routine_categories=='exam') {
          $calendar_event->downloadRecordingLink = NULL;
          $calendar_event->joinLink = route('myexams.preprocessing',['join-online-exam',$calendar_event->id]);
          $calendar_event->attandenceLink = '#';
        } else {
          $calendar_event->downloadRecordingLink = route('admin.zoom.fetchZoomMeetingDetails', $calendar_event->id);
          $calendar_event->joinLink = route('routine.join_online_class',$calendar_event->id);
          $calendar_event->attandenceLink = route('routine.attandance', $calendar_event->id);
        }
        return $calendar_event;
      });
        return \Response::json(['events' => $calendar_events]);
  }


  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create(Request $request)
  {
    
    $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['programs'] = ProgramModel::getClientProgram();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['courses'] = Course::getClientCourse();
    $this->data['sections'] = SectionModel::getClientSection();
    $this->data['users'] = User::getUser(Auth::User()->client_id);
    $this->data['categories'] = RoutineCategory::where('client_id', Auth::user()->client_id)->get();
    if($request->isMethod('post')){
      /*Validation*/
 
      $data = [
        'term_id'=>'required',
        'course_id' => 'required',
        'allow_for_all_sections' => 'required',
        'section_id'=>'required_if:allow_for_all_sections,n',
        'instructor_id'=>'required',
        'class_mode' => 'required',
        'online_platform' => 'required_if:class_mode,on',
        'class_joining_link' => 'required_if:online_platform,3',
        'start_date'=>'required',
        // 'begin_at'=>'required',
        'duration'=>'required'
      ];

      if($request->isRepetition == '1') {
        $data['end_date'] = 'required';
        $data['repetition_start_time'] = 'required|array|min:1';
        $data['repetition_start_time.*'] = 'required';
        } else {
            $data['begin_at'] = 'required';
        }

      $validator = Validator::make($request->all(),$data, []);

      if($request->isRepetition == '1') {
        $repetitionStartTimes = $request->input('repetition_start_time', []);
        
        foreach($repetitionStartTimes as $index => $startTime) {
            $hasWeekday = false;
            $weekdays = ['mon','tue','wed','thu','fri','sat','sun'];
            
            foreach($weekdays as $day) {
                $dayFieldName = "repetition_{$index}_{$day}";
                if($request->input($dayFieldName) == 'y') {
                    $hasWeekday = true;
                    break;
                }
            }
            
            if(!$hasWeekday) {
                $validator->after(function ($validator) use ($index) {
                    $validator->errors()->add('repetition_start_time.' . $index, 'Please select at least one weekday for repetition row ' . ($index + 1));
                });
            }
        }
      }

      if($request->isRepetition == '1') {
          $repetitionStartTimes = $request->input('repetition_start_time', []);
          $duration = intval($request->input('duration'));
          
          $daySchedule = [];
          
          foreach($repetitionStartTimes as $index => $startTime) {
              $weekdays = ['mon','tue','wed','thu','fri','sat','sun'];
              
              foreach($weekdays as $day) {
                  $dayFieldName = "repetition_{$index}_{$day}";
                  
                  if($request->input($dayFieldName) == 'y') {
                      $startTimestamp = strtotime($startTime);
                      if ($startTimestamp === false) {
                          $validator->after(function ($validator) use ($index, $startTime) {
                              $validator->errors()->add('repetition_start_time.' . $index, 'Invalid time format for row ' . ($index + 1) . ': ' . $startTime);
                          });
                          continue;
                      }
                      
                      $endTimestamp = strtotime('+' . $duration . ' minutes', $startTimestamp);
                      
                      if(isset($daySchedule[$day])) {
                          foreach($daySchedule[$day] as $existing) {
                              if(($startTimestamp >= $existing['start'] && $startTimestamp < $existing['end']) ||
                                  ($endTimestamp > $existing['start'] && $endTimestamp <= $existing['end']) ||
                                  ($startTimestamp <= $existing['start'] && $endTimestamp >= $existing['end'])) {
                                  
                                  $validator->after(function ($validator) use ($index, $existing, $day, $startTime) {
                                      $dayName = ucfirst($day);
                                      $existingTime = date('H:i', $existing['start']);
                                      $validator->errors()->add(
                                          'repetition_start_time.' . $index, 
                                          "Your data is not correct, please rectify it"
                                      );
                                  });
                              }
                          }
                      }
                      
                      $daySchedule[$day][] = [
                          'row' => $index,
                          'start' => $startTimestamp,
                          'end' => $endTimestamp,
                          'time' => $startTime
                      ];
                  }
              }
          }
      }

      $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->online_platform)->count();
      if(($request->input('class_mode') != 'off' && $request->input('online_platform') == '1') && ($omp_details_id == 0))
      {
        $validator->after(function ($validator){
        $validator->errors()->add('OMP', 'OMP details Missing');
        });
      }
      // CUSTOM VALIDATION: Prevent crossing to next day
      $startTime = Carbon::parse($request->input('begin_at'));
      $duration = intval($request->input('duration'));
      $endTime = $startTime->copy()->addMinutes($duration);
 
      if ($endTime->day != $startTime->day) {
          $validator->after(function ($validator) {
              $validator->errors()->add('time', 'Routine cannot end on the next day. Please adjust the time or duration.');
          });
      }

      if($request->isRepetition == '1') {
        $repetitionStartTimes = $request->input('repetition_start_time', []);
        foreach($repetitionStartTimes as $index => $startTime) {
            $startCarbon = Carbon::parse($startTime);
            $duration = intval($request->input('duration'));
            $endCarbon = $startCarbon->copy()->addMinutes($duration);
            
            if ($endCarbon->day != $startCarbon->day) {
                $validator->after(function ($validator) use ($index) {
                    $validator->errors()->add('repetition_start_time.' . $index, 'Routine cannot end on the next day. Please adjust the time or duration for row ' . ($index + 1));
                });
            }
        }
      }
 
      $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
      if ($clientSettings && $clientSettings->routine_start_time && $clientSettings->routine_end_time) {
          $routineStartTime = strtotime($request->input('begin_at'));
          $routineEndTime = strtotime('+' . $request->input('duration') . ' minutes', $routineStartTime);
          $allowedStartTime = strtotime($clientSettings->routine_start_time);
          $allowedEndTime = strtotime($clientSettings->routine_end_time);
          
          if ($routineStartTime < $allowedStartTime || $routineEndTime > $allowedEndTime) {
              $validator->after(function ($validator) use ($allowedStartTime, $allowedEndTime) {
                  $validator->errors()->add('time_range', 'Routine time must be between ' .
                      date('h:i A', $allowedStartTime) . ' and ' . date('h:i A', $allowedEndTime));
              });
          }
      }

      if($request->isRepetition == '1') {
        if ($clientSettings && $clientSettings->routine_start_time && $clientSettings->routine_end_time) {
          $repetitionStartTimes = $request->input('repetition_start_time', []);
          foreach($repetitionStartTimes as $index => $startTime) {
            $routineStartTime = strtotime($startTime);
            $routineEndTime = strtotime('+' . $request->input('duration') . ' minutes', $routineStartTime);
            $allowedStartTime = strtotime($clientSettings->routine_start_time);
            $allowedEndTime = strtotime($clientSettings->routine_end_time);
            
            if ($routineStartTime < $allowedStartTime || $routineEndTime > $allowedEndTime) {
                $validator->after(function ($validator) use ($index, $allowedStartTime, $allowedEndTime) {
                    $validator->errors()->add('repetition_start_time.' . $index, 
                        'Routine time must be between ' . date('h:i A', $allowedStartTime) . 
                        ' and ' . date('h:i A', $allowedEndTime) . ' for row ' . ($index + 1));
                });
            }
          }
        }
      }
    
      // CUSTOM VALIDATION: Prevent duplicate routines at same datetime & location
      $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
      $startTime = date("H:i:s", strtotime($request->input('begin_at')));
      $endTime   = date("H:i:s", strtotime('+'.$request->input('duration').' minutes', strtotime($request->input('begin_at'))));
 
      /*$conflictRoutine = RoutineHeaderModel::where('client_id', Auth::user()->client_id)
          ->where('start_date', $startDate)
          ->where('location', $request->input('location'))
          ->where(function($q) use ($startTime, $endTime) {
              $q->whereBetween('start_time', [$startTime, $endTime])
                ->orWhereBetween('end_time', [$startTime, $endTime])
                ->orWhere(function($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<=', $startTime)
                      ->where('end_time', '>=', $endTime);
                });
          })
          ->exists();
 
      if ($conflictRoutine) {
          $validator->after(function ($validator) {
              $validator->errors()->add('location', 'A routine already exists at this location and time.');
          });
      }*/
 
      if($validator->fails()) {
        if($request->ajax()) {
          return response()->json([
              'success' => false,
              'message' => 'Validation failed',
              'errors' => $validator->errors()
          ], 422);
        }
        return back()->withErrors($validator)->withInput();
      }
      $description = Course::find($request->course_id)->title;
      //dd($request->input());
      $time = strtotime(date("H:i", strtotime($request->input('begin_at'))));
 
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
 
      DB::beginTransaction();
      try {
        /*OMP Details Id*/
        $omp_details_id = null;
        if($request->input('class_mode') == 'off' || $request->input('online_platform') == '3')
        {
          $omp_details_id = null;
        }
        else
        {
          $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->online_platform)->first()->omp_details_id;
        }
        $saveData=[
          'routine_type'=>$request->class_mode,
          'online_platform' => $request->online_platform,
          'category_id' => $request->category_id,
          'program_id' => $request->program_id,
          'routine_categories'=>'Classes',
          'term_id'=>$request->term_id,
          'course_id'=>$request->course_id,
          'user_id'=>$request->instructor_id,
          'class_joining_link' => $request->class_joining_link,
          'is_repeat'=>$request->isRepetition ? 'y' : 'n',
          'start_date'=>Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          'end_date'=>$request->end_date ? Carbon::createFromFormat('d-m-Y',$request->end_date)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          //'start_time'=>date("H:i:s", strtotime($request->input('begin_at') . ' +1 seconds')),
          //'end_time'=>date("H:i", strtotime('+'.$request->input('duration').' minutes', $time)),
          //'end_time'=>date("H:i:s", strtotime('+'.$request->input('duration').' minutes -1 seconds', $time)),
          'duration'=>$request->input('duration'),
          'location'=>$request->input('location'),
          'description'=>$description,
          'omp_details_id'=>$omp_details_id,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
        ];//dd($saveData);
 
        if ($request->begin_at) {
          $time = strtotime($request->input('begin_at'));
          $saveData['start_time'] = date("H:i:s", strtotime($request->input('begin_at') . ' +1 seconds'));
        }
        // if ($request->duration) {
        //   $saveData['end_time'] = date("H:i:s", strtotime('+' . $request->input('duration') . ' minutes -1 seconds', $time));
        // }
 
        // if($request->instructor_id){
        //   $saveData['user_id'] = $request->instructor_id;
        // }
 
        $routineInsertId = RoutineHeaderModel::insertGetId($saveData);
 
        if($request->isRepetition && $routineInsertId)
        {
            $repetitionData = [];
            
            $repetitionStartTimes = $request->input('repetition_start_time', []);
            
            foreach($repetitionStartTimes as $index => $startTime) {
                $weekdays = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
                
                foreach($weekdays as $day) {
                    $dayFieldName = "repetition_{$index}_{$day}";
                    
                    if($request->input($dayFieldName) == 'y') {
                        $time = strtotime($startTime);
                        $startTimeFormatted = date("H:i:s", strtotime($startTime . ' +1 seconds'));
                        $endTimeFormatted = date("H:i:s", strtotime('+' . $request->input('duration') . ' minutes -1 seconds', $time));
                        
                        $repetitionData[] = [
                            'routine_header_id' => $routineInsertId,
                            'day_name' => $day,
                            'start_time' => $startTimeFormatted,
                            'duration' => $request->input('duration'),
                            'end_time' => $endTimeFormatted,
                            'user_id' => $request->instructor_id,
                            'client_id' => Auth::User()->client_id,
                            'description' => $description,
                            'is_active' => 'y',
                            'created_by' => Auth::User()->id,
                            'created_at' => now(),
                        ];
                    }
                }
            }
            
            if(!empty($repetitionData)) {
                RoutineDayModel::insert($repetitionData);
                ActivityLog::create_activity_log('create', 'Routine Day', '-100');
            }
        }
 
        if($routineInsertId)
        {
          ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);          
 
          if($request->allow_for_all_sections == 'y') {            
 
            $course_id = $request->course_id;
 
            /*$sections = DB::table('adm_trn_course_user as cu');
            $sections = $sections->join('adm_mst_section',function($join) use($parentChildAccount){
                $join->on('cu.section_id','adm_mst_section.section_id');
                  
            });
            $sections = $sections->where('cu.course_id', $course_id);
            $sections = $sections->groupBy('adm_mst_section.section_id');
            $sections = $sections->pluck('adm_mst_section.section_id')->all();*/
 
            $course_sections = CourseUser::from('adm_trn_course_user as cu')
              ->select([
                  'up.university_program_id',
                  'cu.course_user_id',
                  'cu.section_id',
                   DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
                  //DB::raw("CONCAT(sec.section_id, ',', up.university_program_id)  AS section_idss"),
              ])
              ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
                  $join->on('cu.section_id', '=', 'sec.section_id');
 
                    if(!empty($parentChildAccount))
                    {
                      $join->where(function($con) use($parentChildAccount){
                        $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                            ->orWhereNull('sec.academic_struct_id');
                      });
                    }
              })
              ->leftJoin('users', 'users.id', '=', 'cu.user_id')
              //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
              ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
                  $join->on('up.university_program_id', '=', 'cu.university_program_id');
                  if(!empty($parentChildAccount))
                  {
                      $join->whereIn('up.academic_struct_id',$parentChildAccount);
                  }
              })
              ->leftJoin(DB::raw("(
                  SELECT
                      cs.course_id,
                      cs.section_id,
                      cs.university_program_id,
                      COUNT(cs.course_student_id) AS total_student
                  FROM adm_tran_course_student AS cs
                  JOIN users ON users.id = cs.user_id
                  GROUP BY cs.section_id, cs.university_program_id, cs.course_id
              ) AS t1"), function($join) {
                  $join->on('t1.section_id', '=', 'cu.section_id')
                      ->on('t1.course_id', '=', 'cu.course_id')
                      ->where(function($q) {
                          $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                            ->orWhereNull('cu.university_program_id');
                      });
              })
              ->where('cu.client_id', Auth::user()->client_id)
              ->where(function($con){
                $con->WhereNotNull('up.university_program_id');
                $con->orWhereNull('cu.university_program_id');
              })
              ->where(function($con){
                $con->WhereNotNull('up.university_program_id');
                $con->orWhereNull('cu.university_program_id');
              });
 
              if($course_id)
              {
                $course_sections = $course_sections->where('cu.course_id', $course_id);
              }
              
              $course_sections = $course_sections->where(function($q) {
              $q->where('users.status', 1)
                  ->orWhereNull('cu.user_id');
              });
 
              $sections = $course_sections->groupBy('cu.section_id', 'cu.university_program_id')->get();
              $sections = $sections->pluck('section_id')->all();
              //dd($sections);
 
          } else {
            $sections = isset($request->section_id) ?  $request->section_id : [];
          }
 
          $group_ids = isset($request->group_id) ?  $request->group_id : [];
          $group_input_data = [];
          $input_data = [];
          
          //dd($sections);
          // Section //
          foreach($sections as $section_id)
          {
            $sec_id = explode(',', $section_id);
            $input_data[] = array(
              'routine_header_id' => $routineInsertId,
              'section_id'        => $sec_id[0],
              'university_program_id'        => isset($sec_id[1]) && !empty($sec_id[1]) ? $sec_id[1] : null,
              'created_by'        => Auth::User()->id
            );
          }
          if(!empty($input_data)) {
            //dd($input_data);
            RoutineHeaderSection::insert($input_data);
 
          }
 
          // Group //
          foreach($group_ids as $gp)
          {            
            $group_input_data[] = array(
              'routine_header_id' => $routineInsertId,
              'group_id'        => $gp,              
              'created_by'      => Auth::User()->id
            );
          }
          if(!empty($group_input_data)) {
            RoutineHeaderGroup::insert($group_input_data);
          }
        
 
 
          
          $result = RoutineHeaderModel::conflictCheck($routineInsertId);
 
          //dd($result);
 
           //DB::commit();
          //dd($result);
          if($result[0]->is_confict > 0)
          {
            
            DB::select("
 
            DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineInsertId;
            DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
            ");
 
 
            $getConflictDetails = RoutineHeaderModel::getConflictDetails($result[0]->routine_header_id);
            
            if($request->ajax()) {
              $conflictMessage = "Your routine schedule is in conflict.\n";
              $conflictMessage .= "Term: {$getConflictDetails->term_name}, ";
              $conflictMessage .= "Course: {$getConflictDetails->course_name}, ";
              $conflictMessage .= "Section: {$getConflictDetails->section_names}, ";
              $conflictMessage .= "Group: {$getConflictDetails->group_names}, ";
              $conflictMessage .= "Faculty: {$getConflictDetails->full_name}, ";
              $conflictMessage .= "Time: {$getConflictDetails->start_time} - {$getConflictDetails->end_time}, ";
              $conflictMessage .= "Date: {$getConflictDetails->start_date}";
              
              return response()->json([
                  'success' => false,
                  'message' => $conflictMessage
              ], 422);
            }
                    
            $validator = Validator::make($request->all(),[], []);
            $validator->after(function ($validator) use ($getConflictDetails) {
                if (!empty($getConflictDetails)) {                   
                    $conflictMessages = [];
                   
                        $conflictMessages[] = "Term: {$getConflictDetails->term_name}, Course: {$getConflictDetails->course_name},Section: {$getConflictDetails->section_names},Group: {$getConflictDetails->group_names}, Faculty: {$getConflictDetails->full_name}, "
                                            . "Time: {$getConflictDetails->start_time} - {$getConflictDetails->end_time}, Date: {$getConflictDetails->start_date}";
                   
                    $detailsText = implode("\n", $conflictMessages);
                    $validator->errors()->add('OMP', "Your routine schedule is in conflict.\nConflict Details:\n" . $detailsText);
                }
            });
            if($validator->fails()) {
              if($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
              }
              return back()->withErrors($validator)->withInput();
            }
          }
 
          $update_sataus = $this->CreateRoutineByInsertId($routineInsertId);
          ActivityLog::create_activity_log('create', 'Routine Header Section', '-100');          
          DB::commit();
          if($request->ajax()) {
              return response()->json([
                  'success' => true,
                  'message' => trans('flash.Added', ['module' => __('adminstaticword.Routine')]),
                  'redirect_url' => route('routine.index')
              ]);
          }         
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Routine')]));
          return redirect()->route('routine.index');
        }
        else
        {
          if($request->ajax()) {
              return response()->json([
                  'success' => false,
                  'message' => trans('flash.NotCreatedSuccessfully')
              ], 422);
          }
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }
      }
      catch(Exception $e) {
          DB::rollback();
          return back();
      }
    }
 
    $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
    $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.Routine');
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    // $this->data['venues'] = VenueModel::all();
    $this->data['venues'] = VenueModel::where('client_id',Auth::User()->client_id)->get();
 
    $this->data['back_log_routine_enabled_data'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first('back_log_routine_enabled');
    //dd($this->data['back_log_routine_enabled_data']);
    //return view('admin.routine.create',$this->data);
 
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
 
    $firstTerm = $this->data['terms']->first();
    $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;
  
    return view(theme_admin.'.routine.form',$this->data);
  }

  public function addRepetitionRow(Request $request)
  {
    $this->data['index'] = $request->index;
    $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    return response()->json([
      'html' => view(theme_admin.'.routine.add_repetition',$this->data)->render()
    ]);
  }

  public function CreateRoutineByInsertId($routineInsertId)
  {

   
         
      /* Insert Routine data */
      DB::statement("
      INSERT INTO adm_tran_routine(
          routine_header_id
          ,routine_type
          ,online_platform
          ,routine_categories
          ,program_id
          ,course_id
          ,category_id
          
          ,user_id
          ,class_joining_link
          ,location
          ,description
          ,client_id
          ,date
          ,start_time
          ,end_time
          ,created_by

     
      )
      SELECT t1.routine_header_id
      ,t1.routine_type
      ,t1.online_platform
      ,t1.routine_categories
      ,t1.program_id
      ,t1.course_id
      ,t1.category_id
     
      ,t1.user_id
      ,t1.class_joining_link
      ,t1.location
      ,t1.description
      ,t1.client_id
      ,t1.dt
      ,t1.start_time
      ,t1.end_time
      ,t1.created_by FROM
      ( 
      SELECT 
          t1.routine_header_id
          ,t1.routine_type
          ,t1.online_platform
          ,t1.routine_categories
          ,t1.program_id
          ,t1.course_id
          ,t1.category_id
         
          ,t1.user_id
          ,t1.class_joining_link
          ,t1.location
          ,t1.description
          ,t1.client_id
          ,date_add(start_date, interval (t2.id-1) day) as dt
          ,t1.start_time
          ,t1.end_time
          ,t1.created_by
          
          FROM `adm_tran_routine_header` as t1
          join adm_incr as t2 on t2.id<=datediff(end_date,start_date)+1
          WHERE t1.routine_header_id=".$routineInsertId."
          ) as t1 ;"
      );

      return true;
          
  }


  





  public function join_online_class(Request $request, $routine_id)
  {
    $routine_details = RoutineModel::join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
    ->leftJoin('adm_tran_omp_details as od','od.omp_details_id','rh.omp_details_id')
    ->leftJoin('adm_mst_omp as omp','omp.omp_id','od.omp_id')
    ->where('adm_tran_routine.routine_id',$routine_id)
    ->select('adm_tran_routine.*','od.zoom_account_id','od.zoom_client_id','od.zoom_client_secret','od.zoom_user_id','od.omp_id','od.omp_details_id');
    if($routine_details->count())
    {
      $routine_details= $routine_details->first();
      DB::beginTransaction();
      try 
      {
        if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
        {
          $joinLink = $routine_details->class_joining_link."?tk={1234567890}";
          return redirect($joinLink);
          //return redirect($routine_details->class_joining_link);
        }
        else if($routine_details->omp_id == 1)
        {
          $insert_id=0;
          if(OMPRoutineModel::where('routine_id',$routine_id)->count() == 0)
          {
          $userSec = $routine_details->zoom_client_id.':'.$routine_details->zoom_client_secret;
          //$client_id_client_secret = base64_encode('zWMpxqFJSem6BT_4N6wp_Q:e0hUckMlohR2BSH8P8uMp9Fk5G4g4JeW');
          $client_id_client_secret = base64_encode($userSec);
          $this->data['meeting_details'] = array();
          $curl = curl_init();
          curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id='.$routine_details->zoom_account_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
              'Authorization: Basic '.$client_id_client_secret,
            ),
          ));
          $response = curl_exec($curl);
          curl_close($curl);
          $response=$response_temp = json_decode($response);
          //dd($response);
          if(isset($response->error))
          {
            return redirect()->back();
          }
          $curl = curl_init();
          curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.zoom.us/v2/users/me/meetings',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
              "topic": "The title of your zoom meeting",
              "type": 2,
              "start_time": "2023-07-10T11:00:00Z",
              "duration": "45",
              "timezone" : "Asia/Calcutta"
            }',
            CURLOPT_HTTPHEADER => array(
              'Content-Type: application/json',
              'Authorization: Bearer '.$response->access_token,
            ),
          ));
          $response = curl_exec($curl);
          curl_close($curl);
          $response = json_decode($response);
          $omp_routine=[
            'omp_details_id'=>$routine_details->omp_details_id,
            'routine_id'=>$routine_details->routine_id,
            'access_token'=>$response_temp->access_token,
            'token_type'=>$response_temp->token_type,
            'expires_in'=>$response_temp->expires_in,
            'zoom_uuid'=>$response->uuid,
            'zoom_id'=>$response->id,
            'zoom_host_id'=>$response->host_id,
            'zoom_host_email'=>$response->host_email,
            'zoom_topic'=>$response->topic,
            'zoom_type'=>$response->type,
            'zoom_status'=>$response->status,
            'zoom_start_time'=>$response->start_time,
            'zoom_duration'=>$response->duration,
            'zoom_timezone'=>$response->timezone,
            'zoom_created_at'=>$response->created_at,
            'zoom_start_url'=>$response->start_url,
            'zoom_join_url'=>$response->join_url,
            'zoom_password'=>$response->password,
            'zoom_h323_password'=>$response->h323_password,
            'zoom_pstn_password'=>$response->pstn_password,
            'zoom_encrypted_password'=>$response->encrypted_password,
          ];
            $insert_id = OMPRoutineModel::insertGetId($omp_routine);
          }
          if($insert_id)
          {
            ActivityLog::create_activity_log('create', 'OMP Routine', $insert_id);          
            DB::commit();
          }
        }
        else
        {
          Session::flash('delete', "Some problem Try Again");
          return back()->withInput();
        }  
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }  
    else
    {
      Session::flash('delete', "Some problem Try Again");
      return back()->withInput();
    }
    $this->data['routine_details_info'] = OMPRoutineModel::where('routine_id',$routine_id)->first();
    //dd($this->data['routine_details_info']);
    $this->data['title'] = __('adminstaticword.OnlineClass');
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    return view(theme_admin.'.routine.join_online_class',$this->data);  
  }

  public function routeSchedule(Request $request)
  {


    $AWS_PATH_SHOW = AWS_PATH_SHOW;
    // dd($AWS_PATH_SHOW);
    $AWS_PATH = AWS_PATH;

    if(!permissionCheck(['routine_schedule','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    if ($request->ajax()) {
      try
      {
        sleep(1);
        $ChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $shedule_list = RoutineHeaderModel::join('adm_tran_routine as tr','tr.routine_header_id','adm_tran_routine_header.routine_header_id')
                                          ->join('adm_trn_term as t','t.term_id','adm_tran_routine_header.term_id')
                                          ->join('courses as c',function($join) use($parentChildAccount){
                                            $join->on('c.id','adm_tran_routine_header.course_id');
                                            if(!empty($parentChildAccount))
                                              {
                                                $join->where(function($con) use($parentChildAccount){
                                                $con->whereIn('c.academic_struct_id',$parentChildAccount)
                                                  ->orWhereNull('c.academic_struct_id');
                                                });
                                            }
                                          })
                                          ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','adm_tran_routine_header.routine_header_id')
                                          ->join('adm_mst_section as s',function($join) use($ChildAccount){
                                              $join->on('s.section_id','rhs.section_id');
                                              if(!empty($ChildAccount))
                                              {
                                                $join->where(function($con) use($ChildAccount){
                                                $con->whereIn('s.academic_struct_id',$ChildAccount)
                                                  ->orWhereNull('s.academic_struct_id');
                                                });
                                              }  
                                          })
                                           ->leftJoin('adm_trn_student_attendence as sa', 'sa.routine_id', 'tr.routine_id')
                                          ->leftJoin('adm_mst_program as p','p.program_id','adm_tran_routine_header.program_id') 
                                          ->leftjoin('adm_mst_routine_categories as rc', 'rc.category_id', 'adm_tran_routine_header.category_id')
                                          ->join('users','users.id','adm_tran_routine_header.user_id')
                                          ->where('adm_tran_routine_header.is_deleted','n')
                                          ->where('t.is_active', 'y');

          if($request->term_id)
          {
            $shedule_list =$shedule_list->where('t.term_id',$request->term_id);
          }
          if($request->program_id)
          {
            $shedule_list =$shedule_list->where('adm_tran_routine_header.program_id',$request->program_id);
          }
          if($request->course_id)
          {
            $shedule_list =$shedule_list->where('c.id',$request->course_id);
          }
          if ($request->teacher_id) {
            $shedule_list = $shedule_list->where('users.id', $request->teacher_id);
          }
          if ($request->category_id) {
            $shedule_list =$shedule_list->where('adm_tran_routine_header.category_id',$request->category_id);
          }
        

          $shedule_list =$shedule_list->where('adm_tran_routine_header.client_id',Auth::User()->client_id);
          $shedule_list = $shedule_list->select('adm_tran_routine_header.*', 't.term_name', 'p.name as p_name', 'c.title as c_title', 's.name as s_name', 'users.full_name as teacher', 's.name as teacher_section', 'users.user_img as teacher_image')
          
          ->selectRaw('
            adm_tran_routine_header.start_time as time,
            adm_tran_routine_header.start_date as date_from,
            adm_tran_routine_header.end_date as date_to,
            adm_tran_routine_header.end_time as end_time,
            users.full_name as teacher,
            s.name as teacher_section,
            rc.name as category_name,
            CASE
              WHEN NOW() > CONCAT(adm_tran_routine_header.end_date, " ", adm_tran_routine_header.end_time) 
                  AND tr.is_conducted = "y" 
              THEN "CON"
              WHEN NOW() > CONCAT(adm_tran_routine_header.end_date, " ", adm_tran_routine_header.end_time) 
                  AND tr.is_conducted = "n" 
              THEN "NOTCON"
              WHEN adm_tran_routine_header.is_active = "n"
              THEN "INACT"
              WHEN CONCAT(adm_tran_routine_header.start_date, " ", adm_tran_routine_header.start_time) > NOW() 
              THEN "YTS"
              ELSE "R" 
            END as is_active_time,
            COUNT(sa.student_attendence_id) as attendence_exists'
          );

          $shedule_list = $shedule_list->orderByDesc('adm_tran_routine_header.routine_header_id');

         // if ($request->input('search.value')) {              
            $shedule_list = $shedule_list->groupBY('adm_tran_routine_header.routine_header_id')
            ->whereNotNull('tr.routine_header_id')
            ->get();
          //dd($shedule_list->toArray());
            //->sortByDesc(function($item) { return $item->start_date . ' ' . $item->start_time; }) 
            //->values();
         // }
         if(permissionCheck(['admin_routine_delete', 'All Permission'])) {
          $admin_routine_delete = true;
         } else {
          $admin_routine_delete = false;
         }
         if(permissionCheck(['admin_routine_status', 'All Permission'])) {
          $admin_routine_status = true;
         } else {
          $admin_routine_status = false;
         }
      return DataTables::of($shedule_list)
            ->addIndexColumn()
            // ->addColumn('teacher', function($row){
            //   if((isset($row->teacher_image)) && ($row->teacher_image != "") && (ImageHelper::file_exists_check('profile_img/'.$row->teacher_image))) {
            //     $image_path = '<img src="'.AWS_PATH_SHOW.'/profile_img/'.$row->teacher_image.'" alt="Avatar" class="rounded-circle">';
            //   } else {
            //     $shortname = strtoupper(substr($row->teacher, 0, 1));
            //     $image_path = default_user_profile_image($shortname,"rounded-circle pull-up");
            //   }  
            //   $btn = '<div class="d-flex justify-content-start align-items-center user-name">
            //             <div class="avatar-wrapper">
            //               <div class="avatar me-2">
            //                 '.$image_path.'
            //               </div>
            //             </div>
            //             <div class="d-flex flex-column">
            //               <span class="emp_name text-truncate">'.$row->teacher.'</span>
            //               <small class="emp_post text-truncate text-muted">'.$row->teacher_section.'</small>
            //             </div>
            //           </div>';
            // return $btn;
            // })
            ->addColumn('teacher', function($row){
              // Check for teacher image
             
                  $shortname = strtoupper(substr($row->teacher, 0, 1));
                  $image_path = default_user_profile_image($shortname,"rounded-circle pull-up");
              
              // Truncate section name to 25 characters
              $section_name = $row->teacher_section;
              $truncated_section_name = strlen($section_name) > 25 ? substr($section_name, 0, 25) . '...' : $section_name;
              
              // Create the tooltip HTML
              $tooltip = 'data-bs-toggle="tooltip" title="' . e($section_name) . '"';
          
              // Construct the teacher and section display with the tooltip
              $btn = '<div class="d-flex justify-content-start align-items-center user-name">
                          <div class="avatar-wrapper">
                              <div class="avatar me-2">
                                  '.$image_path.'
                              </div>
                          </div>
                          <div class="d-flex flex-column">
                              <span class="emp_name text-truncate">'.$row->teacher.'</span>
                              <small class="emp_post text-truncate text-muted" '.$tooltip.'>'.$truncated_section_name.'</small>
                          </div>
                      </div>';
          
              return $btn;
          })
          
          
            ->addColumn('action', function($row) use($admin_routine_delete, $admin_routine_status){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                            if($admin_routine_status) {
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->routine_header_id.'" data-action="'.route('routine.schduleChangeStatus').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                              <div class="dropdown-divider"></div>';
                            }
                            if($admin_routine_delete) {
                              if((int)$row->attendence_exists > 0) {
                                $btn .= '<button type="button" class="dropdown-item text-danger form-modify-delete" data-title="Delete Schedule" data-action="'.route("routine.routeScheduleModifyDelete",$row->routine_header_id).'">Modify & Delete</button>';
                              } else {
                                $btn .= '<form class="form-delete" id="form_delete_'.$row->routine_header_id.'" data-title="this class" action="'.route("routine.routeScheduleDelete",$row->routine_header_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                              }
                              
                            }
                        $btn .= '</div>
                        </div>';
                return $btn;
            })
            ->rawColumns(['teacher','action'])
            ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }
    


    } else {
        // if(!(Gate::check('All Permission') || Gate::check('term.index')))
        // {
        //    return redirect()->back()->withErrors(trans('flash.NoPermission'));
        // }

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['term_list'] = Terms::getClientTerms();
        $this->data['categories'] = RoutineCategory::where('client_id', Auth::user()->client_id)->get();
        $this->data['courses'] = Course::getClientCourse();
        $this->data['sections'] = SectionModel::getClientSection();
        $this->data['AWS_PATH_SHOW'] = $AWS_PATH_SHOW;
        $this->data['AWS_PATH'] = $AWS_PATH;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','ASC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','ASC')->first()->term_id : -1;
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);


        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        return view(theme_admin.'.routine.shedule', $this->data);
    }      

  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\User  $user
   * @return \Illuminate\Http\Response
   */
  public function deleteRoutine(Request $request)
  {
    if($request->id) {
      DB::beginTransaction();
      try {
        if(StudentAttendenceModel::where('routine_id',$request->id)->exists()) {
          DB::commit();
          return response()->json(['error' => "You Cannot delete this routine/class as attendance records exist."]);                                       
        } else {
          $data = $temp_data = RoutineModel::findOrFail($request->id);
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Routine', $request->id);          
          DB::commit();
          return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Routine')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>'Class '. $temp_data->description])]);
        }
        
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function routeScheduleModifyDelete(Request $request,$id)
  {
    if($request->isMethod('post')) {
      $from_date = $request->input('start_date');
      $header_id = $id; // assuming $id is your routine_header_id

      // Step 1: Delete routines from the given date onward
      DB::table('adm_tran_routine as r')
          ->join('adm_tran_routine_header as rh', 'rh.routine_header_id', '=', 'r.routine_header_id')
          ->where('rh.routine_header_id', $header_id)
          ->where('r.date', '>=', date('Y-m-d', strtotime($from_date)))
          ->delete();

      // Step 2: Update end_date in header to (from_date - 1 day)
      $previous_day = date('Y-m-d', strtotime($from_date . ' -1 day'));

      DB::table('adm_tran_routine_header')
          ->where('routine_header_id', $header_id)
          ->update(['end_date' => $previous_day]);
      
      $data = RoutineHeaderModel::findOrFail($header_id);
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Schedule')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->description])]); 

		} else {
      $sub = DB::table('adm_trn_student_attendence as sa')
               ->selectRaw('MAX(sa.routine_id) as last_attendance_routine_id')
               ->join('adm_tran_routine as tr', 'tr.routine_id', '=', 'sa.routine_id')
               ->where('tr.routine_header_id', $id);

      $this->data['routine_header'] = RoutineHeaderModel::from('adm_tran_routine_header as rh')
                                ->join('courses as c','c.id','rh.course_id')
                                ->join('users as u', 'u.id', 'rh.user_id')
                                ->leftJoinSub($sub, 'sa_max', function ($join) use($id) {
                                    $join->on('rh.routine_header_id', '=', DB::raw($id));
                                })
                                ->leftJoin('adm_tran_routine as tr', 'tr.routine_id', '=', 'sa_max.last_attendance_routine_id')
                                ->where('rh.routine_header_id',$id)
                                ->where('rh.client_id',Auth::User()->client_id)
                                ->selectRaw('
                                  rh.start_date,
                                  rh.start_time,
                                  rh.end_date,
                                  rh.end_time,
                                  u.full_name as teacher,
                                  c.title as course_name,
                                  tr.routine_id as last_attendance_routine_id,
                                  tr.date as last_attendance_routine_date'
                                )
                                ->first();
			$formHtml = view(theme_admin.'.routine.form_schedule', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('routine.routeScheduleModifyDelete',$id)]);
		}
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */

  public function routeScheduleDelete(Request $request,$id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
        $data = RoutineHeaderModel::findOrFail($request->id);
        $data->is_deleted ='y';
        $data->save();
        ActivityLog::create_activity_log('update', 'Routine', $request->id);          
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Schedule')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$data->description])]);  
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function schduleChangeStatus(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
        DB::beginTransaction();
        try {
            $data = RoutineHeaderModel::findOrFail($request->id);
            $current_date = Carbon::now()->toDateString();
            if($request->status == 'y') {
              RoutineModel::where('routine_header_id',$request->id)->update(['is_active'=>'y']);
            } else {
              RoutineModel::where('routine_header_id',$request->id)->where('date','>=',$current_date)->update(['is_active'=>'n']);
            }
            $data->is_active = $request->status;
            $data->save();
            ActivityLog::create_activity_log('update', 'Routine', $request->id);          
            DB::commit();
            $status_change = ['module'=>__('adminstaticword.Schedule'),'title'=>$data->description];
            return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }
  }
}
