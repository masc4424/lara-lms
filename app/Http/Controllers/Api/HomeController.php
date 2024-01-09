<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use App\Models\Api\RoutineModel;

class HomeController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getProfileDetails(Request $request)
	{
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$user = Auth::user();
			$user_img = (!empty($user->user_img) && file_exists(AWS_PATH.'/profile_img/'.$user->user_img)) ? URL::to('').AWS_PATH_SHOW.'/profile_img/'.$user->user_img : NULL;
			$this->data = [
				'user_id' => $user->id,
				'fname' => $user->fname,
				'mname' => $user->mname,
				'lname' => $user->lname,
				"mobile" => $user->mobile,
				"dob" => $user->dob,
				"email" => $user->email,
				"user_img" => $user_img,
				"created_at" => $user->created_at,
				"status" => $user->status,
				"uniqueId" => null,
			];
			return $this->sendResponse($this->data,'', 'array');
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function getEnrolledProgramList(Request $request)
	{

		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}

		try {
			$user_details = Auth::user();

			$result = DB::table('adm_mst_program AS p')
					->select('p.name as programName', 'raw_data.program_id', 'raw_data.term_id', 't.term_name as termsName', 't.start_date as sessionStartDate', 't.end_date as sessionEndDate')
					->join(DB::raw('(SELECT c.*
									FROM `courses` AS c
									JOIN adm_tran_course_student AS cs
									ON c.id = cs.course_id AND cs.user_id = '.$user_details->id.') AS raw_data'), function ($join) {
										$join->on('raw_data.program_id', '=', 'p.program_id');
									})
					->join('adm_trn_term AS t', 't.term_id', '=', 'raw_data.term_id')
					->orderBy('t.start_date','asc')
					->get();
			//dd($result);
			//=======ROW Query=========//
			/*SELECT
				p.name as programName,
				raw_data.program_id,    
				raw_data.term_id,
				t.term_name as termsName,
				t.start_date as sessionStartDate,
				t.end_date as sessionEndDate
			FROM
				adm_mst_program AS p
			JOIN(
				SELECT c.*
				FROM
					`courses` AS c
				JOIN adm_tran_course_student AS cs
				ON
					c.id = cs.course_id AND cs.user_id = 147
			) AS raw_data
			ON
				raw_data.program_id = p.program_id
			JOIN adm_trn_term AS t
			ON
			t.term_id = raw_data.term_id;*/

			//========================//

			$grouped = $result->groupBy('program_id')->map(function ($items) 
			{
				$firstItem = $items->first();
				return 
				[
					"id" => $firstItem->program_id,
					"programName" => $firstItem->programName,
					"termsList" => $items->map(function ($item) {
						return [
							"id" => $item->term_id,
							"termsName" => $item->termsName,
							"sessionStartDate" => $item->sessionStartDate,
							"sessionEndDate" => $item->sessionEndDate
						];
					})->all()
				];
			})->values()->all();

			$this->data = [
				'programList' => $grouped
			];

			return $this->sendResponse($this->data,'', 'array');
		}   
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getScheduledClassDetails(Request $request)
	{
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$isComplete = "no";
			$programId = $request->programId;
			$termId = $request->termId;
			$page = $request->has('page') ? $request->get('page') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 5;
			$result = RoutineModel::getClassDetails(Auth::user()->id, $isComplete, $termId, $programId, $page, $limit);
			$this->data = array();
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && file_exists(AWS_PATH.'/profile_img/'.$class->teacher_image)) ? URL::to('').AWS_PATH_SHOW.'/profile_img/'.$class->teacher_image : NULL;
				$this->data[] = array(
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
			// $data = [
			// 	[
			// 			"class_status" => "Scheduled",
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
			// 			"class_status" => "Scheduled",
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

	public function getPendingTasks(Request $request)
	{
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$programId = $request->programId;
			$termId = $request->termId;
			$data = [
					"pendingAssignments" => [
						[
							"id" => "",
							"assignmaneName" => "Submission Physics",
							"assignDate" => "2023-06-26T07:16:06.000000Z",
							"dueDate" => "2023-06-26T07:16:06.000000Z",
							"programName" => "Msc",
							"termName" => "2023",
							"courseName" => "Msc in physics"
						],
						[
							"id" => "",
							"assignmaneName" => "Submission Physics",
							"assignDate" => "2023-06-26T07:16:06.000000Z",
							"dueDate" => "2023-06-26T07:16:06.000000Z",
							"programName" => "Msc",
							"termName" => "2023",
							"courseName" => "Msc in physics"
						]
					],
					"pendingQuiz" => [
					[
						"id" => "",
						"quizName" => "Monthly Quiz II",
						"assignDate" => "2023-06-26T07:16:06.000000Z",
						"dueDate" => "2023-06-26T07:16:06.000000Z",
						"programName" => "Msc",
						"termName" => "2023",
						"courseName" => "Msc in physics",
						"status" => "Started",
						"completedPercentage" => "10"
					],
					[
						"id" => "",
						"quizName" => "Monthly Quiz II",
						"assignDate" => "2023-06-26T07:16:06.000000Z",
						"dueDate" => "2023-06-26T07:16:06.000000Z",
						"programName" => "Msc",
						"termName" => "2023",
						"courseName" => "Msc in physics",
						"status" => "Started",
						"completedPercentage" => "10"
					]
				]
			];
			$this->data = $data;
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getContinuedCourses(Request $request)
	{
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$programId = $request->programId;
			$termId = $request->termId;
			$isComplete = $request->isComplete;			
			$ContinuedCourses = [
				[
					"id" => "1",
					"courseName" => "Msc Physics",
					"completedPercentage" => "80",
					"lastViewedContent" => "",
					"teacherDetails" => [
						"name" => "Ankit",
						"profileImage" => ""
					]
				],
				[
					"id" => "2",
					"courseName" => "Msc Physics",
					"completedPercentage" => "80",
					"lastViewedContent" => "",
					"teacherDetails" => [
						"name" => "Ankit",
						"profileImage" => ""
					]
				]
			];

			$this->data = $ContinuedCourses;
			return $this->sendResponse($this->data,'', 'array');

		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}



}