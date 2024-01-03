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

	public function getCompletedClassDetails(Request $request)
	{
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$programId = $request->programId;
			$termId = $request->termId;
			$classes = RoutineModel::getClassDetails(Auth::user()->id,'completed',$termId,$programId);
			$this->data = array();
			foreach($classes as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && file_exists(AWS_PATH.'/profile_img/'.$class->teacher_image)) ? URL::to('').AWS_PATH_SHOW.'/profile_img/'.$class->teacher_image : NULL;
				$this->data[] = array(
					"class_status" => "Completed",
					"date" => $class->date,
					"class_mode" => $class->class_mode,
					"present" => $class->present,
					"programName" => $class->programName,
					"courseName" => $class->courseName,
					"duration" => $class->duration,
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

}