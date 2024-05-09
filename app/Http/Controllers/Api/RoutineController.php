<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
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
			$result = RoutineModel::getClassDetails(Auth::user()->id, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($result['total_record']/$limit);
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && file_exists(AWS_PATH.'/profile_img/'.$class->teacher_image)) ? URL::to('').AWS_PATH_SHOW.'/profile_img/'.$class->teacher_image : NULL;
				$this->data['classList'][] = array(
					//"class_status" => "Completed",
					"date" => $class->date,
					"class_mode" => $class->class_mode,
					"present" => $class->present,
					"programName" => $class->programName,
					"courseName" => $class->courseName,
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
			// $data = [
			// 	[
			// 			"class_status" => "Completed",
			// 			"date" => "2023-06-26T07:16:06.000000Z",
			// 			"class_mode" => "Online",
			// 			"present" => false,
			// 			"programName" => "Mcom(2023-2024)",
			// 			"courseName" => "Media & Coummunication",
			// 			"duration" => "60 Mins",
			// 			"join_link" => "yuuuuu",
			// 			"record_link" => null,
			// 			"teacherDetails" =>
			// 			[
			// 					"name" => "Teacher One",
			// 					"profileImage" => ""
			// 			]
			// 	],
			// 	[
			// 			"class_status" => "Completed",
			// 			"date" => "2023-06-26T07:16:06.000000Z",
			// 			"class_mode" => "Online",
			// 			"present" => false,
			// 			"programName" => "Mcom(2023-2024)",
			// 			"courseName" => "Media & Coummunication",
			// 			"duration" => "60 Mins",
			// 			"join_link" => "yuuuuu",
			// 			"record_link" => null,
			// 			"teacherDetails" =>
			// 			[
			// 					"name" => "Teacher Two",
			// 					"profileImage" => ""
			// 			]
			// 	]
			// ];
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}