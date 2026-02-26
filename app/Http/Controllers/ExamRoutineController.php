<?php

namespace App\Http\Controllers;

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
use App\CommonModel;
use App\UniversityProgramModel;
use App\HolyDayCalendar;

use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\Terms;
use App\RoutineModel;
use App\OMPRoutineModel;
use App\ExaminationModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ExamScheduleSlotModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleModel;


class ExamRoutineController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    if(!permissionCheck(['examination_routine','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
    $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
    $this->data['courses'] = Course::getClientCourse();
    $this->data['schedules'] = ExamScheduleModel::where('adm_tran_examination_schedule.client_id', Auth::user()->client_id)
                                                ->select(
                                                  'adm_tran_examination_schedule.examination_schedule_id',
                                                  'adm_tran_examination_schedule.schedule_title as schedule_title' 
                                                )
                                                ->get();

    return view(view_admin.'.exam_routine.index',$this->data);

  }

  public function fetch_events(Request $request)
  {
    $examination_schedule_id = $request->examination_schedule_id ? $request->examination_schedule_id : '-1';
    $ChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $exam_event = array();   
    $exam_event = ExamScheduleSlotModel::from('adm_tran_examination_schedule_slot as slot')
                          ->join('adm_tran_examination_schedule_details as details', 'slot.examination_schedule_details_id', '=', 'details.examination_schedule_details_id')
                          ->join('adm_tran_examination_schedule as schedule', 'details.examination_schedule_id', '=', 'schedule.examination_schedule_id')
                          ->leftjoin('adm_mst_courses',function($join) use($parentChildAccount)
                          {
                            // $join->on('details.courses_id','courses.id');
                            $join->on('adm_mst_courses.mst_courses_id', '=', 'details.mst_courses_id');
                              // ->on('courses.term_id', '=', 'schedule.term_id');

                            if(!empty($parentChildAccount))
                            {
                              $join->where(function($con) use($parentChildAccount){
                              $con->whereIn('adm_mst_courses.academic_struct_id',$parentChildAccount)
                                ->orWhereNull('adm_mst_courses.academic_struct_id');
                              });
                            }

                          });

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
                          CONCAT(adm_mst_courses.course_name, ' (', adm_mst_courses.course_code, ')') as title,                          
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
    $schedule_titles = ExamScheduleModel::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->pluck('schedule_title', 'examination_schedule_id');
    $this->data['schedule_titles'] = $schedule_titles;
    $this->data['semester'] = ProgramModel::getClientProgram();
    if($request->isMethod('post')){
      /*Validation*/
      $data = [
        'term_id'=>'required',
        'program_id' => 'required',
        'course_id' => 'required',
        'section_id'=>'required',
        'instructor_id'=>'required',
        'class_mode' => 'required',
        'start_date'=>'required',
        'begin_at'=>'required',
        'duration'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->customRadioImage)->count();
      if(($request->input('class_mode') != 'off') && ($omp_details_id == 0))
      {

        $validator->after(function ($validator){
        $validator->errors()->add('OMP', 'OMP details Missing');
        });
      }


      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      $description = Course::find($request->course_id)->title;
      //dd($request->input());
      $time = strtotime(date("H:i", strtotime($request->input('begin_at'))));
      DB::beginTransaction();
      try {

        /*OMP Details Id*/

        $omp_details_id = null;

        if($request->input('class_mode') == 'off')
        {
            $omp_details_id = null;
        }
        else
        {
          $omp_details_id=OMPDetailsModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('omp_id',$request->customRadioImage)->first()->omp_details_id;
        }

        
          
        $saveData=[
          'routine_type'=>$request->class_mode,
          'routine_categories'=>'Classes',

          'term_id'=>$request->term_id,

          'program_id'=>$request->program_id,
          'course_id'=>$request->course_id,
          'section_id'=>$request->section_id,
          'user_id'=>$request->instructor_id,
          'is_repeat'=>$request->isRepetition ? 'y' : 'n',
          'start_date'=>Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          'end_date'=>$request->end_date ? Carbon::createFromFormat('d-m-Y',$request->end_date)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
          'start_time'=>date("H:i", strtotime($request->input('begin_at'))),
          'end_time'=>date("H:i", strtotime('+'.$request->input('duration').' minutes', $time)),
          'duration'=>$request->input('duration'),
          'location'=>$request->input('location'),
          'description'=>$description,
          'omp_details_id'=>$omp_details_id,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
        ];


        if($request->isRepetition)
        {
          $saveData['sun']=$request->input('sun') == 'y' ? 'y' : 'n';
          $saveData['mon']=$request->input('mon') == 'y' ? 'y' : 'n';
          $saveData['tue']=$request->input('tue') == 'y' ? 'y' : 'n';
          $saveData['wed']=$request->input('wed') == 'y' ? 'y' : 'n';
          $saveData['thu']=$request->input('thu') == 'y' ? 'y' : 'n';
          $saveData['fri']=$request->input('fri') == 'y' ? 'y' : 'n';
          $saveData['sat']=$request->input('sat') == 'y' ? 'y' : 'n';
        }
        else
        {
          $saveData['sun']='y';
          $saveData['mon']='y';
          $saveData['tue']='y';
          $saveData['wed']='y';
          $saveData['thu']='y';
          $saveData['fri']='y';
          $saveData['sat']='y';
        }
        $routineInsertId = RoutineHeaderModel::insertGetId($saveData);


        /* Check  if any confict routine */

     



        if($routineInsertId)
        {
          ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
          DB::commit();

          $result = RoutineHeaderModel::conflictCheck($routineInsertId);

          if($result[0]->is_confict > 0)
          {

            $validator = Validator::make($request->all(),[], []);

            

              //dd(43645646);

              $validator->after(function ($validator){
              $validator->errors()->add('OMP', 'Your Routine shedule is confict');
            });
          
       


            if($validator->fails()) {

              return back()->withErrors($validator)->withInput();
            }

          }


          $update_sataus = $this->CreateRoutineByInsertId($routineInsertId);





          
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Routine')]));
          return redirect()->route('routine.index');
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }
      }
      catch(Exception $e) {
        //dd($e);

          DB::rollback(); 
          return back();
      } 
    }
    $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses','courses.mst_courses_id','upc.mst_courses_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('t.is_active','y')
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_university_program.is_active','y')
        ->select('adm_mst_university_program.*')
        ->groupBy('adm_mst_university_program.university_program_id')
        ->orderBy("adm_mst_university_program.name")
        ->get();
    $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.Routine');
    $this->data['parent_title'] = __('adminstaticword.Routine');
    $this->data['route_list'] = route('routine.index');
    $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    //return view('admin.routine.create',$this->data);
    return view(view_admin.'.exam_routine.form',$this->data);
  }
  
  public function manual_create(Request $request)
  {
    $this->data['schedules'] = ExamScheduleModel::where('adm_tran_examination_schedule.client_id', Auth::user()->client_id)
                                                ->select(
                                                  'adm_tran_examination_schedule.examination_schedule_id',
                                                  'adm_tran_examination_schedule.schedule_title as schedule_title' 
                                                )
                                                ->get();
    if ($request->isMethod('post')) {

        $validator = Validator::make($request->all(), [
            'examination_schedule_details_id' => 'required', 
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $examScheduleSlot = ExamScheduleSlotModel::where('examination_schedule_details_id', $request->examination_schedule_details_id)->where('is_deleted', 'n')->first();

            if ($examScheduleSlot) {
                $examScheduleSlot->update([
                    // 'date' => $request->date,
                    'date'=>Carbon::createFromFormat('d-m-Y',$request->date)->format('Y-m-d'),

                    'start_time' => $request->start_time,
                    'duration' => $request->duration,
                    'updated_by' => Auth::id(),
                    // dd($examScheduleSlot)
                ]);
            } else {
                $examScheduleSlot = ExamScheduleSlotModel::create([
                    'examination_schedule_details_id' => $request->examination_schedule_details_id,
                    'date'=>Carbon::createFromFormat('d-m-Y',$request->date)->format('Y-m-d'),
                    'start_time' => $request->start_time,
                    'duration' => $request->duration,
                    'client_id' => Auth::user()->client_id,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();
            Session::flash('success', 'Examination Schedule Slot updated successfully.');
            return redirect()->route('exam_routine.index');
        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    } else {
      $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.Routine');
      $this->data['parent_title'] = __('adminstaticword.Routine');
      $this->data['route_list'] = route('exam_routine.index');

        return view(view_admin . '.exam_routine.manual_form', $this->data);
    }
  }

  public function delete(Request $request)
  {
    if($request->id) {
      DB::beginTransaction();
      try {
        $data = ExamScheduleSlotModel::findOrFail($request->id);
        $data->is_deleted = 'y';
        $data->save();
        ActivityLog::create_activity_log('delete', 'Exam Schedule Slot', $request->id);
        DB::commit();
        return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Routine')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>'Exam Schedule Slot'])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }


  public function CreateRoutineByInsertId($routineInsertId)
  {

   
         
      /* Insert Routine data */
      DB::statement("
      INSERT INTO adm_tran_routine(


          routine_header_id


          ,routine_type
          ,routine_categories
          ,program_id
          ,course_id
          ,section_id
          ,user_id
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
      ,t1.routine_categories
      ,t1.program_id
      ,t1.course_id
      ,t1.section_id
      ,t1.user_id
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
          ,t1.routine_categories
          ,t1.program_id
          ,t1.course_id
          ,t1.section_id
          ,t1.user_id
          ,t1.location
          ,t1.description
          ,t1.client_id


          ,date_add(start_date, interval (t2.id-1) day) as dt
          ,t1.start_time
          ,t1.end_time
          ,t1.created_by
          ,case when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 6 and t1.sun = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 0 and t1.mon = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 1 and t1.tue = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 2 and t1.wed = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 3 and t1.thu = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 4 and t1.fri = 'y' then 1
          when WEEKDAY(date_add(start_date, interval (t2.id-1) day)) = 5 and t1.sat = 'y' then 1
          else 0
          end  as active_day
          FROM `adm_tran_routine_header` as t1
          join adm_incr as t2 on t2.id<=datediff(end_date,start_date)+1
          WHERE t1.routine_header_id=".$routineInsertId."
          ) as t1 where active_day=1;"
      );

      ActivityLog::create_activity_log('create', 'Routine', $routineInsertId);

      return true;
          
  }





  public function join_online_class(Request $request, $routine_id)
  {

    $routine_details = RoutineModel::join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
    ->join('adm_tran_omp_details as od','od.omp_details_id','rh.omp_details_id')
    ->join('adm_mst_omp as omp','omp.omp_id','od.omp_id')
    ->where('adm_tran_routine.routine_id',$routine_id)
    ->select('adm_tran_routine.*','od.zoom_account_id','od.zoom_client_id','od.zoom_client_secret','od.omp_id','od.omp_details_id');
    

    if($routine_details->count())
    {

      $routine_details= $routine_details->first();

      DB::beginTransaction();
      try 
      {

        if($routine_details->omp_id == 1)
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
          

    return view(view_admin.'.routine.join_online_class',$this->data);

      
  }

  public function routeSchedule(Request $request)
  {

    if(!permissionCheck(['routine_schedule','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    if ($request->ajax()) {

      try
      {
        sleep(1);



      $shedule_list = RoutineHeaderModel::join('adm_trn_term as t','t.term_id','adm_tran_routine_header.term_id')
                          ->join('adm_mst_program as p','p.program_id','adm_tran_routine_header.program_id') 
                          ->join('courses as c','c.id','adm_tran_routine_header.course_id')
                          ->join('adm_mst_section as s','s.section_id','adm_tran_routine_header.section_id')
                          ->join('users','users.id','adm_tran_routine_header.user_id');

          if($request->term_id)
          {
            $shedule_list =$shedule_list->where('t.term_id',$request->term_id);
          }
          if($request->program_id)
          {
            $shedule_list =$shedule_list->where('p.program_id',$request->program_id);
          }
          if($request->course_id)
          {
            $shedule_list =$shedule_list->where('c.id',$request->course_id);
          }

          $shedule_list =$shedule_list->where('adm_tran_routine_header.client_id',Auth::User()->client_id);



          $shedule_list =$shedule_list->select('adm_tran_routine_header.*','t.term_name','p.name as p_name','c.title as c_title','s.name as s_name')
          ->selectRaw('adm_tran_routine_header.start_time as time,adm_tran_routine_header.start_date as date_from,adm_tran_routine_header.end_date as date_to,users.full_name as teacher,CASE WHEN DATE_FORMAT(NOW(), "%Y-%m-%d") BETWEEN adm_tran_routine_header.start_date AND adm_tran_routine_header.end_date THEN "R" ELSE "NR" end as is_active_time')
          ->get();

                  




      return DataTables::of($shedule_list)
            ->addIndexColumn()


        


            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->routine_header_id.'" data-action="'.route('routine.schduleChangeStatus').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->routine_header_id.'" data-title="'.$row->routine_header_id.'" action="'.route("routine.routeScheduleDelete",$row->routine_header_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
        
                return $btn;
            })
            ->rawColumns(['action'])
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

        $this->data['courses'] = Course::getClientCourse();
        $this->data['sections'] = SectionModel::getClientSection();


        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        return view(view_admin.'.routine.shedule', $this->data);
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
    // if(!(Gate::check('All Permission') || Gate::check('user.delete')))
    // {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->id) {
      DB::beginTransaction();
      try {
        $data = $temp_data = RoutineModel::findOrFail($request->id);
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Routine', $request->id);
        DB::commit();
        return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Routine')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>'Class '. $temp_data->description])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function routeScheduleDelete(Request $request,$id)
  {
    // if(!(Gate::check('All Permission') || Gate::check('term.update')))
    // {
    //  return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
     
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = RoutineHeaderModel::findOrFail($request->id);
              $data->is_deleted ='y';
              $data->save();
              ActivityLog::create_activity_log('delete', 'Routine Header', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Schedule')];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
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
    // if(!(Gate::check('All Permission') || Gate::check('term.update')))
    // {
    //  return response()->json(['error' => trans('flash.NoPermission')]);
    // }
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
              $data = Terms::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Terms', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Term'),'title'=>$data->term_name];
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
