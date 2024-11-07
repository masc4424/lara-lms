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
			$semesterId = $request->semesterId;
			$programId = $request->programId;
			$termId = $request->termId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$keyword = $request->has('keyword') ? $request->get('keyword') : NULL;
			$isComplete = $request->has('isComplete') ? $request->get('isComplete') : NULL;
      $isForToday = $request->has('isForToday') ? $request->get('isForToday') : 'no';
			$result = RoutineModel::getClassDetails(Auth::user()->id, Auth::user()->user_type_mobile, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete, $isForToday);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($result['total_record']/$limit);
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && ImageHelper::file_exists_check('profile_img/'.$class->teacher_image)) ? AWS_PATH_SHOW.'/profile_img/'.$class->teacher_image : NULL;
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
            $user_img = AWS_PATH_SHOW.'/profile_img/'.$student->user_img;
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
      $this->data = array(
        'sessionStartDate' => '2024-04-01T00:00:00',
        'sessionEndDate'   => '2025-03-31T00:00:00',
      );
      $this->data['eventList'] = [
        [
          "id" => (int)1,
          "monthName" => "November",
          "eventCategory" => "Exam",
          "eventType" => NULL,
          "eventName" => "Exam 1",
          "eventMode" => "Online",
          "startDate" => "2024-11-09T11:00:00",
          "endDate" => "2024-11-09T13:00:00",
          "location" => NULL,
          "description" => NULL,
          "programId" => (int)156,
          "programName" => "B.Tech in Computer Science",
          "courseId" => (int)56,
          "courseName"  =>  "Thermodynamics (COM 4SEC 3T)",
          "teacherId" => (int)5191,
          "teacherName" => "Prasant Sample Kumar",
          "teacherImage" => "https://au-lms.s3.ap-south-1.amazonaws.com/pp/user_profile_default_image/1728281458.png"
        ],
        [
          "id" => (int)2,
          "monthName" => "November",
          "eventCategory" => "Classes",
          "eventType" => NULL,
          "eventName" => "Class 1",
          "eventMode" => "Offline",
          "startDate" => "2024-11-08T11:00:00",
          "endDate" => "2024-11-08T13:00:00",
          "location" => "Room 1",
          "description" => "Test Description",
          "programId" => (int)156,
          "programName" => "B.Tech in Computer Science",
          "courseId" => (int)56,
          "courseName"  =>  "Thermodynamics (COM 4SEC 3T)",
          "teacherId" => (int)5191,
          "teacherName" => "Prasant Sample Kumar",
          "teacherImage" => "https://au-lms.s3.ap-south-1.amazonaws.com/pp/user_profile_default_image/1728281458.png"
        ],
        [
          "id" => (int)3,
          "monthName" => "November",
          "eventCategory" => "Holiday",
          "eventType" => "National",
          "eventName" => "Jagadhatri Puja",
          "eventMode" => "NULL",
          "startDate" => "2024-11-10T00:00:00",
          "endDate" => "2024-11-10T00:00:00",
          "location" => NULL,
          "description" => NULL,
          "programId" => NULL,
          "programName" => NULL,
          "courseId" => NULL,
          "courseName"  =>  NULL,
          "teacherId" => NULL,
          "teacherName" => NULL,
          "teacherImage" => NULL
        ],
      ];
      return $this->sendResponse($this->data,'', 'array');
    }
    catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
  }

}