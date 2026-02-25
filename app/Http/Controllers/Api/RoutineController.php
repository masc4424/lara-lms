<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\OMPRoutineModel;
use App\Models\Api\RoutineModel;

use App\Helpers\ImageHelper;


class RoutineController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getClassDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$semesterId = $request->semesterId;
			$programId = $request->programId;
			$termId = $request->termId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$keyword = $request->has('keyword') ? $request->get('keyword') : NULL;
			$isComplete = $request->has('isComplete') ? $request->get('isComplete') : NULL;
      $isForToday = $request->has('isForToday') ? $request->get('isForToday') : 'no';
			$result = RoutineModel::getClassDetails($userId, $userType, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete, $isForToday);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($result['total_record']/$limit);
      $enable_gps = checkMailConfiguration('enable_gps_for_attendance',$clientId);
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && ImageHelper::file_exists_check('profile_img/'.$class->teacher_image)) ? ImageHelper::file_get_path('profile_img/'.$class->teacher_image) : NULL;
				$this->data['classList'][] = array(
					"termId" => (int)$class->term_id,
					"termName" => $class->term_name,
          "class_id" => (int)$class->routine_id,
          "class_status" => $class->class_status,
					"date" => $class->date,
					"class_mode" => $class->class_mode,
					"present" => $class->present,
          "programId" => (string)$class->programId,
					"programName" => $class->programName,
          "courseId" => (string)$class->courseId,
					"courseName" => $class->courseName,
          "sectionId" => (string)$class->sectionId,
					"sectionName" => $class->sectionName,
					"duration" => (string)$class->duration,
					"location" => $class->location,
          "latitude" => ($enable_gps=='y') ? $class->latitude : "",
          "longitude" => ($enable_gps=='y') ? $class->longitude : "",
          "distance" => ($enable_gps=='y') ? $class->distance : "",
          "lesson_plan_id" => (string)$class->lesson_plan_id,
          "lesson_plan_title" => $class->lesson_plan_title,
          "lesson_plan_status" => $class->lesson_plan_status,
					"join_link" => $class->join_link,
					"record_link" => $class->record_link,
					"teacherDetails" => 
					[
						"name" => $class->teacher_name,
						"profileImage" => $teacher_image
					]
				);
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

  public function getStudentListByClass(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $validator = Validator::make($request->all(), [
				'class_id' => 'required',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      else
			{
        $classId = $request->class_id;
        $result = RoutineModel::getClassStudents($classId);
        $result_data = array();
        foreach($result as $student)
        {
          if($student->user_img && ImageHelper::file_exists_check('profile_img/'.$student->user_img)) {
            $user_img = ImageHelper::file_get_path('profile_img/'.$student->user_img);
          } else {
            $user_img = NULL;
          }
          $result_data[] = array(
            "student_id" => (int)$student->user_id,
            "student_uid" => (string)$student->identification_number,
            "student_name" => (string)$student->full_name,
            "student_image" => $user_img,
            "present" => (string)$student->attendence_type
          );
        }

        if(isset($result_data) && !empty($result_data)){
        	$this->data['student_list'] = $result_data;
        } else {
        	$this->data['student_list'] = null;
        }


        return $this->sendResponse($this->data, '', 'array');
      }
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

  public function getCalendarData(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    try {
      $criteria = [];
      if(Auth::user()->user_type_mobile == 's') {
        $criteria = [
          'term_id' => 'required',
          'program_id' => 'required',
          'semester_id' => 'required'
        ];
      }
      $validator = Validator::make($request->all(), $criteria);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input (Term, Program and Semester Missing).', 403);
			}
      else
      {
        $user_details = Auth::User();
        $userId = $user_details->id;
        $userType = getUserTypeByAPI($userId);
        $clientId = $user_details->client_id;

        $termId = $request->has('term_id') ? $request->get('term_id') : NULL;
        $programId = $request->has('program_id') ? $request->get('program_id') : NULL;
        $semesterId = $request->has('semester_id') ? $request->get('semester_id') : NULL;
        if(Auth::user()->user_type_mobile == 's')
        {
          $termData = DB::table('adm_trn_term')->where('client_id', $clientId)->where('term_id', $termId)
                        ->selectRaw("
                          CONCAT(DATE_FORMAT(start_date, '%Y-%m-%d'), 'T00:00:00') as startDate,
                          CONCAT(DATE_FORMAT(end_date, '%Y-%m-%d'), 'T00:00:00') as endDate
                        ")->first();
        }
        else
        {
          $termData = DB::table('adm_trn_course_user as cu')
                        ->join('adm_trn_term as t','t.term_id','cu.term_id')
                        ->where('cu.client_id', $clientId)
                        ->where('cu.user_id', $userId)
                        ->selectRaw("
                          CONCAT(DATE_FORMAT(MIN(t.start_date), '%Y-%m-%d'), 'T00:00:00') as startDate,
                          CONCAT(DATE_FORMAT(MAX(t.end_date), '%Y-%m-%d'), 'T00:00:00') as endDate
                        ")->first();
        }
        $calendar_events = RoutineModel::fetchEvents($userId, $userType, $clientId, $termId, $programId, $semesterId);
        $this->data = array(
          'sessionStartDate' => $termData->startDate,
          'sessionEndDate'   => $termData->endDate,
        );
        $this->data['eventList'] = [];
        foreach($calendar_events as $calendar_event)
        {
          $teacherImage = (!empty($calendar_event->teacherImage) && ImageHelper::file_exists_check('profile_img/'.$calendar_event->teacherImage)) ? ImageHelper::file_get_path('profile_img/'.$calendar_event->teacherImage) : NULL;
          $this->data['eventList'][] = [
            "id"            => (int)$calendar_event->id,
            "eventCategory" => $calendar_event->eventCategory,
            "eventType"     => $calendar_event->eventType,
            "eventName"     => $calendar_event->eventName,
            "eventMode"     => $calendar_event->eventMode,
            "eventColor"    => $calendar_event->eventColor,
            "startDate"     => $calendar_event->startDate,
            "endDate"       => $calendar_event->endDate,
            "location"      => $calendar_event->location,
            "description"   => $calendar_event->description,
            "programId"     => !empty($calendar_event->programId) ? (int)$calendar_event->programId : NULL,
            "programName"   => !empty($calendar_event->programName) ? $calendar_event->programName : NULL,
            "courseId"      => !empty($calendar_event->courseId) ? (int)$calendar_event->courseId : NULL,
            "courseName"    => !empty($calendar_event->courseName) ? $calendar_event->courseName : NULL,
            "teacherId"     => !empty($calendar_event->teacherId) ? (int)$calendar_event->teacherId : NULL,
            "teacherName"   => !empty($calendar_event->teacherName) ? $calendar_event->teacherName : NULL,
            "teacherImage"  => $teacherImage
          ];
        }
        return $this->sendResponse($this->data,'', 'array');
      }
      
    }
    catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
  }

  public function getClassJoiningLink(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    try {
			$validator = Validator::make($request->all(), [
				'class_id' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $routine_id = $request->class_id;
				$routine_details = DB::table('adm_tran_routine')
                              ->join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
                              ->leftJoin('adm_tran_omp_details as od','od.omp_details_id','rh.omp_details_id')
                              ->leftJoin('adm_mst_omp as omp','omp.omp_id','od.omp_id')
                              ->where('adm_tran_routine.routine_id',$routine_id)
                              ->select('adm_tran_routine.*','od.zoom_account_id','od.zoom_client_id','od.zoom_client_secret','od.zoom_user_id','od.omp_id','od.omp_details_id');
        if($routine_details->count()==0)
        {
          return $this->sendError('Incorrect Online Platform Configuration', 400);
        }
        else
        {
          $joinLink = '';
          $routine_details= $routine_details->first();
          if($routine_details->online_platform == 3 && !empty($routine_details->class_joining_link))
          {
            $joinLink = $routine_details->class_joining_link;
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
              if(isset($response->error))
              {
                return $this->sendError('Incorrect Online Platform Configuration', 400);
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
              $joinLink = $response->start_url;
            }
          }

          if($joinLink) {
            $this->data['joiningLink'] = $joinLink;
            return $this->sendResponse($this->data,'', 'object');
          } else {
            return $this->sendError('Incorrect Online Platform Configuration', 400);
          }
        }
			}
		}
		catch(Exception $e) {
			DB::rollback(); 
			return $this->sendError('Forbidden', 403);
		}
  }

}