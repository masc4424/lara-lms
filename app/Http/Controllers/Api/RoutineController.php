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
			$isComplete = $request->has('isComplete') ? $request->get('isComplete') : 'no';
      $isForToday = 'yes'; //$request->has('isForToday') ? $request->get('isForToday') : 'no'; As discussed with Abir. code is commented
			$result = RoutineModel::getClassDetails(Auth::user()->id, Auth::user()->user_type, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete, $isForToday);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($result['total_record']/$limit);
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && file_exists(AWS_PATH.'/profile_img/'.$class->teacher_image)) ? URL::to('').AWS_PATH_SHOW.'/profile_img/'.$class->teacher_image : NULL;
				$this->data['classList'][] = array(
					"termId" => (int)$class->term_id,
					"termName" => $class->term_name,
          "class_id" => (int)$class->routine_id,
          "class_status" => $class->class_status,
					"date" => $class->date,
					"class_mode" => $class->class_mode,
					"present" => $class->present,
          "programId" => $class->programId,
					"programName" => $class->programName,
          "courseId" => $class->courseId,
					"courseName" => $class->courseName,
          "sectionId" => $class->sectionId,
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
          if($student->user_img && file_exists(AWS_PATH.'/profile_img/'.$student->user_img)) {
            $user_img = URL::to('').AWS_PATH_SHOW.'/profile_img/'.$student->user_img;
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

}