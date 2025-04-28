<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use Carbon\Carbon;

use App\OMPDetailsModel;
use App\User;
use App\Course;
use App\CommonModel;
use App\RoutineHeaderModel;

class RoutineController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function createRoutine(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
        'routineCategoryId' => 'required',
        'termId' => 'required',
        'semesterId' => 'required',
        'courseId' => 'required',
        'allowForAllSections' => 'required|in:y,n',
        'sectionId' => 'required_if:allowForAllSections,n',
        'teacherEmail' => 'required|email',
        'routineMode' => 'required|in:on,off',
        'routinePlatform' => 'nullable|required_if:routineMode,on|in:1,3',
        'venueId' => 'required_if:routineMode,off',
        'isRepetition' => 'required|boolean',
        'startDate' => 'required',
        'endDate' => 'required_if:isRepetition,true',
        'startTime' => 'required',
        'duration' => 'required|integer'
      ])->sometimes('routineJoinLink', 'required', function ($input) {
        return $input->routineMode === 'on' && (int)$input->routinePlatform == 3;
      })->sometimes('weekDays', 'required|array', function ($input) {
          return (bool)$input->isRepetition === true;
      })->sometimes('weekDays.*', 'in:mon,tue,wed,thu,fri,sat,sun', function ($input) {
          return (bool)$input->isRepetition === true;
      });
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      DB::beginTransaction();
      $omp_details_count=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$request->routinePlatform)->count();
      if(($request->routineMode != 'off' && $request->routinePlatform == '1') && ($omp_details_count == 0))
      {
        return $this->sendError('OMP details Missing', 403);
      }
      if(Course::where('mst_courses_id',$request->courseId)->where('term_id',$request->termId)->where('client_id',$lmsClientId)->exists())
      {
        $course_details = Course::where('mst_courses_id',$request->courseId)->where('term_id',$request->termId)->where('client_id',$lmsClientId)->first();
        $courseId = $course_details->id;
        $description = $course_details->title;
      }
      else
      {
        $courseId = NULL;
        $description =  NULL;
        return $this->sendError('Course Not found', 403);
      }
      $description = Course::find($courseId)->title;
      $startTime = strtotime(date("H:i", strtotime($request->startTime)));
      
      if(User::where('email',$request->teacherEmail)->where('client_id',$lmsClientId)->exists()) {
        $instructorId = User::where('email',$request->teacherEmail)->where('client_id',$lmsClientId)->first()->id;
      } else {
        $instructorId = NULL;
        return $this->sendError('Teacher not found', 403);
      }
      /*OMP Details Id*/
      $omp_details_id = null;
      if($request->routineMode != 'off' && $request->routinePlatform != '3')
      {
        $omp_details_id=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$request->routinePlatform)->first()->omp_details_id;
      }
      $inputData=[
        'routine_type'=>$request->routineMode,
        'online_platform' => $request->routinePlatform ? $request->routinePlatform : 1,
        'category_id' => $request->routineCategoryId,
        'routine_categories'=>'Classes',
        'term_id'=>$request->termId,
        'course_id'=>$courseId,
        'user_id'=>$instructorId,
        'class_joining_link' => $request->routineJoinLink,
        'is_repeat'=>$request->isRepetition ? 'y' : 'n',
        'start_date'=>Carbon::createFromFormat('d-m-Y',$request->startDate)->format('Y-m-d'),
        'end_date'=>$request->isRepetition == 'y' ? Carbon::createFromFormat('d-m-Y',$request->endDate)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$request->startDate)->format('Y-m-d'),
        'start_time'=>date("H:i:s", strtotime($request->startTime . ' +1 seconds')),
        'end_time'=>date("H:i:s", strtotime('+'.$request->duration.' minutes +1 seconds', $startTime)),
        'duration'=>$request->duration,
        'location'=>$request->venueId ? $request->venueId : NULL,
        'description'=>$description,
        'omp_details_id'=>$omp_details_id,
        'client_id'=>$lmsClientId,
        'created_by'=>$lmsClientId,
      ];//dd($inputData);
      if($request->isRepetition)
      {
        $inputData['sun']= in_array('sun', $request->weekDays) ? 'y' : 'n';
        $inputData['mon']= in_array('mon', $request->weekDays) ? 'y' : 'n';
        $inputData['tue']= in_array('tue', $request->weekDays) ? 'y' : 'n';
        $inputData['wed']= in_array('wed', $request->weekDays) ? 'y' : 'n';
        $inputData['thu']= in_array('thu', $request->weekDays) ? 'y' : 'n';
        $inputData['fri']= in_array('fri', $request->weekDays) ? 'y' : 'n';
        $inputData['sat']= in_array('sat', $request->weekDays) ? 'y' : 'n';
      }
      else
      {
        $inputData['sun']='y';
        $inputData['mon']='y';
        $inputData['tue']='y';
        $inputData['wed']='y';
        $inputData['thu']='y';
        $inputData['fri']='y';
        $inputData['sat']='y';
      }
      $routineInsertId = RoutineHeaderModel::insertGetId($inputData);
      if($routineInsertId)
      {
        //ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
        if($request->allowForAllSections == 'y') {
          $sections = DB::table('adm_trn_course_user as cu');
          $sections = $sections->join('adm_mst_section',function($join) {
            $join->on('cu.section_id','adm_mst_section.section_id');  
          });
          $sections = $sections->where('cu.course_id', $courseId);
          $sections = $sections->groupBy('adm_mst_section.section_id');
          $sections = $sections->pluck('adm_mst_section.section_id')->all();
        } else {
          $sections = isset($request->sectionId) ?  array($request->sectionId) : [];
        }
        $inputSubData = [];
        foreach($sections as $section_id) 
        {
          $inputSubData[] = array(
            'routine_header_id' => $routineInsertId,
            'section_id'        => $section_id,
            'created_by'        => $lmsClientId
          );
        }
        if(!empty($inputSubData)) {
          DB::table('adm_tran_routine_header_section')->insert($inputSubData);
        }
        $result = RoutineHeaderModel::conflictCheck($routineInsertId);
        if($result[0]->is_confict > 0)
        {
          DB::select("
            DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineInsertId;
            DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
          ");
          return $this->sendError('Your Routine shedule conficts with other routine', 403);
        }

        DB::statement("INSERT INTO adm_tran_routine(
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
        //ActivityLog::create_activity_log('create', 'Routine Header Section', '-100');          
        DB::commit();         
        return $this->sendResponse('','Routine Created Successfully', 'object');
      }
      else
      {
        Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
        DB::rollback();
        return $this->sendError('Routine is not created successfully for some wrong inputs', 403);
      }
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

}