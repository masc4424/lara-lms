<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Client;

use DB;

class RoutineController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getCompletedClassDetails(Request $request){
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}

		try {
			$programId = $request->programId;
			$termId = $request->termId;

			$data = [
						[
							"class_status" => "Completed",
							"date" => "2023-06-26T07:16:06.000000Z",
							"subject_name" => "JMC",
							"class_mode" => "Online",
							"present" => false,
							"programName" => "Mcom(2023-2024)",
							"courseName" => "Media & Coummunication",
							"duration" => "60 Mins",
							"join_link" => "yuuuuu",
							"record_link" => null,
							"teacherDetails" => 
							[
								"name" => "User",
								"profileImage" => ""
							]
						],
						[
							"class_status" => "Completed",
							"date" => "2023-06-26T07:16:06.000000Z",
							"subject_name" => "JMC",
							"class_mode" => "Online",
							"present" => false,
							"programName" => "Mcom(2023-2024)",
							"courseName" => "Media & Coummunication",
							"duration" => "60 Mins",
							"join_link" => "yuuuuu",
							"record_link" => null,
							"teacherDetails" => 
							[
								"name" => "User",
								"profileImage" => ""
							]
						]
					];

			$this->data = [
				"ScheduledClass" => $data
			];

			return $this->sendResponse($this->data,'', 'array');

		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}