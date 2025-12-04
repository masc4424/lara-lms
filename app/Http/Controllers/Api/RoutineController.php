<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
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

}