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
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\Terms;
use App\RoutineModel;
use App\OMPRoutineModel;
use App\HolyDayCalendar;
use App\CommonModel;

use App\Models\ActivityLog;
use App\OMPDetailsModel;
use App\UniversityProgramModel;
use App\CourseUser;
use App\AcademicStructModel;
use App\ExaminationModel;
use App\ClientSettingsValueModel;
use DateTime;


class RoutineController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
  {
      if(!permissionCheck(['routine','All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }

      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

      $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
      $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
      $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)
          ->where('is_active','y')
          ->get(['program_id','name']);
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);

      $this->data['terms'] = Terms::getTermsByLoggedInUser();
      $firstTerm = $this->data['terms']->first();
      $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;

      $this->data['courses'] = CourseUser::from('adm_trn_course_user as cu')
          ->join('courses as c', 'c.id', '=', 'cu.course_id')
          ->where('cu.client_id', Auth::user()->client_id)
          ->where('cu.term_id', $this->data['selected_term_id'])  
          ->where('cu.user_id', Auth::user()->id)   
          ->where('cu.is_active', 'y')
          ->get(['c.id as course_id', 'c.title']);

      $firstCourse = $this->data['courses']->first();
      $this->data['selected_course_id'] = $firstCourse ? $firstCourse->course_id : null;

      $this->data['university_programs'] = UniversityProgramModel::where('client_id', Auth::User()->client_id)
          ->where('is_active', 'y')
          ->when(!empty($parentChildAccount), function($q) use ($parentChildAccount) {
              $q->whereIn('academic_struct_id', $parentChildAccount)
                ->orWhereNull('academic_struct_id');
          })
          ->pluck('name','university_program_id')
          ->all();

      $this->data['departments'] = AcademicStructModel::where('client_id', Auth::user()->client_id)
          ->where('academic_type_id', 2)
          ->where('is_active', 'y')
          ->get(['academic_struct_id', 'name']);

      $firstDepartment = $this->data['departments']->first();
      $this->data['selected_department_id'] = $firstDepartment ? $firstDepartment->academic_struct_id : null;

      // $this->data['sections'] = SectionModel::programSectionConCatData();
      $selectedCourseId = $this->data['selected_course_id'];

      $courseSectionsQuery = CourseUser::from('adm_trn_course_user as cu')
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
        ->join('adm_mst_section as sec', function ($join) use ($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');
            if (!empty($parentChildAccount)) {
                $join->where(function ($con) use ($parentChildAccount) {
                    $con->whereIn('sec.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                });
            }
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        ->leftJoin('adm_mst_university_program as up', function ($join) use ($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');
            if (!empty($parentChildAccount)) {
                $join->whereIn('up.academic_struct_id', $parentChildAccount);
            }
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where(function ($con) {
            $con->WhereNotNull('cu.university_program_id')
                ->orWhereNull('cu.university_program_id');
        })
        ->where(function ($q) {
            $q->where('users.status', 1)
                ->orWhereNull('cu.user_id');
        });

    if ($selectedCourseId) {
        $courseSectionsQuery->where('cu.course_id', $selectedCourseId);
    }

    $courseSections = $courseSectionsQuery
        ->groupBy('cu.section_id', 'cu.university_program_id')
        ->pluck('name', 'section_id');

    $this->data['sections'] = $courseSections;
    $firstSection = $courseSections->first();
    $this->data['selected_section_id'] = $firstSection ? array_key_first($courseSections->toArray()) : null;




      return view(view_teacher.'.routine.index',$this->data);
  }

    public function fetch_events(Request $request)
    {
      $class_event = RoutineModel::from('adm_tran_routine as routine')
                            ->join('adm_tran_routine_header as routine_head','routine.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','routine_head.routine_header_id')
                            ->join('adm_trn_term as term', 'term.term_id', 'routine_head.term_id')
                            ->Join('courses','routine.course_id','courses.id')
                            ->Join('adm_mst_section as section','rhs.section_id','section.section_id')

                            ->join('users as u', 'u.id', 'routine_head.user_id')

                            ->leftJoin('adm_mst_program as program','routine.program_id','program.program_id')
                          
                            ->leftJoin('adm_tran_venue as v', 'v.venue_id', 'routine.location')

                            ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','routine_head.routine_header_id')
                            ->leftjoin('adm_mst_groups as g','rhg.group_id','g.group_id')


                            ->where('routine_head.is_deleted','n')
                            ->where('routine.is_active','y');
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
                            // if($request->section)
                            // {
                            //   $class_event =  $class_event->where('routine.section_id',$request->section);
                            // }
                           

                          if($request->group_id)
                          {

                            $class_event =  $class_event->where('rhg.group_id',$request->group_id);

                          }
                          if($request->start_date && $request->end_date) {
                              $class_event = $class_event->whereDate('routine.date', '>=', $request->start_date)
                                                        ->whereDate('routine.date', '<=', $request->end_date);
                          }

                            if(Auth::User()->user_type != 'c')
                            {
                              $class_event =  $class_event->where('routine.user_id',Auth::User()->id);

                              //dd(Auth::User()->id);
                            }

                            $class_event =  $class_event->where('routine.client_id',Auth::User()->client_id);





                          $class_event =  $class_event->selectRaw("
                              routine.routine_id as id,
                              routine_head.description as title,
                              CONCAT(routine.date, 'T', routine.start_time)  as start,
                              CONCAT(routine.date, 'T', routine.end_time)  as end,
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
                              GROUP_CONCAT( DISTINCT g.name) as group_name,
                              routine.date as routine_start_date,
                              routine.online_platform,
                              routine.class_joining_link
                              
                              ")->groupBy('routine.routine_id')->get();





    
     $exam_event = ExaminationModel::join('adm_mst_examination_configuration_details', 'adm_mst_examination_configuration_details.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
    ->leftJoin('courses', 'courses.id', '=', 'adm_mst_examination_configuration_details.course_id')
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
    

    $exam_event =  $exam_event->where('adm_tran_examination.client_id',Auth::User()->client_id);

    $exam_event =  $exam_event->where('adm_tran_assign_exam_teacher.teacher_id',Auth::User()->id);

    $exam_event = $exam_event->where('adm_tran_examination.exam_type', 'e')
    ->groupBy('adm_tran_examination.examination_id')
    //->limit(5)
    ->get();

   


    $calendar_events = collect($class_event)->merge(collect($exam_event));   
    

      $calendar_events = $calendar_events->map(function($calendar_event){
        if(!isset($calendar_event->extendedProps)) {   // checking if a key exist
          $array = array('calendar' => $calendar_event->routine_type.'_'.strtolower($calendar_event->routine_categories));
          $calendar_event->extendedProps = $array;
        }
        if($calendar_event->routine_categories=='exam') {
          $calendar_event->joinLink = route('myexams.preprocessing',['join-online-exam',$calendar_event->id]);
        } else {
          $calendar_event->joinLink = route('teacher.routine.join_online_class',$calendar_event->id); 
          $calendar_event->attandenceLink = route('teacher.routine.attandance', $calendar_event->id);

          
          if(!permissionCheck(['teacher_routine_mark_attendance','All Permission'])){
            $calendar_event->teacher_routine_mark_attendance_button = 'n';
          }
          else
          {
            $calendar_event->teacher_routine_mark_attendance_button = 'y';
          }

           $client_attendance_grace_period = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->select('attendance_grace_period_for_teacher')->first();
          $max_grace_period = $client_attendance_grace_period->attendance_grace_period_for_teacher + 1;


          $now = new DateTime();

          // Combine date and end time
          $routineEndDateTime = new DateTime($calendar_event->routine_start_date);

          // Add days to the original date
          $routineDatePlusgraceDays = new DateTime($calendar_event->routine_start_date);
          $routineDatePlusgraceDays->modify('+'.$max_grace_period.' days');

          if ($now > $routineDatePlusgraceDays) {
              $calendar_event->teacher_routine_graceday_over = 'y';
          }
          else
          {
            $calendar_event->teacher_routine_graceday_over = 'n';
          }


        }
        return $calendar_event;
      });
      return \Response::json(['events' => $calendar_events]);
    }


  public function join_online_class(Request $request, $routine_id)
  {
    
    $user_id = Auth::user()->id;
    $routine_details = RoutineModel::join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
    ->leftJoin('adm_tran_omp_details as od','od.omp_details_id','rh.omp_details_id')
    ->leftJoin('adm_mst_omp as omp','omp.omp_id','od.omp_id')
    ->where('adm_tran_routine.routine_id',$routine_id)
    ->select('adm_tran_routine.*','od.zoom_account_id','od.zoom_client_id','od.zoom_client_secret','od.omp_id','od.zoom_user_id','od.omp_details_id');

    //dd($routine_details->count());
    if($routine_details->count())
    {
      $routine_details= $routine_details->first();
      //dd($routine_details);
      DB::beginTransaction();
      try 
      {
        //Class Conducted
        RoutineModel::where('routine_id', $routine_id)->update(['is_conducted'=>'y']);
        if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
        {
          return redirect($routine_details->class_joining_link);
        }
        else if($routine_details->omp_id == 1)
        {
          $existing_meeting = OMPRoutineModel::where('routine_id', $routine_id)->first();
          $ompdetails = OMPDetailsModel::where(['client_id'=>Auth::user()->client_id, 'is_active' => 'y'])->first();
          if ($existing_meeting && $ompdetails) {
            $meetingDetails = [
                'success' => true,
                'sdkKey' => $ompdetails->sdk_key,
                'sdkSecret' => $ompdetails->sdk_secret_key,
                'message' => "Meeting already exists",
                'meetingId' => $existing_meeting->zoom_id,
                'passWord' => $existing_meeting->zoom_password ?? null,
                'userId' => Auth::user()->id,
                'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                'role'=> 1,
            ];
            session($meetingDetails);
            return response()->json($meetingDetails);
          } 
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
            //dd($response->access_token);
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
                "topic": "'.$routine_details->description.'",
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
          //dd($response);

          //dd($client_id_client_secret);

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

            'zoom_password'=> isset($response->password) ? $response->password : null,
            'zoom_h323_password'=> isset($response->h323_password) ? $response->h323_password : null,
            'zoom_pstn_password'=> isset($response->pstn_password) ? $response->pstn_password : null,
            'zoom_encrypted_password'=> isset($response->encrypted_password) ? $response->encrypted_password : null,
            'encode_client_idsecret' => $client_id_client_secret

          ];

            $insert_id = OMPRoutineModel::insertGetId($omp_routine);
          }

          if ($insert_id) {
            ActivityLog::create_activity_log('create', 'OMP Routine Model', $insert_id);
            DB::commit();

            $meetingDetails =[
                'success' => true,
                'sdkKey' => $ompdetails->sdk_key,
                'sdkSecret' => $ompdetails->sdk_secret_key,
                'meetingId' => $response->id,
                'passWord' => $response->password ?? null,
                'userId' => Auth::user()->id,
                'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                'role'=> 1,
              ];
              session($meetingDetails);
              return response()->json($meetingDetails);
          }
        }
        else
        {
          return response()->json(['success' => false, 'message' => "Some problem, try again."]);
        }  
      }
      catch (Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => "Transaction failed."]);
      }


    }  
    else {
      return response()->json(['success' => false, 'message' => "Routine not found."]);
    }    
  }
}