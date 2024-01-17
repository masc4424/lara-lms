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

	public function validateAuthToken(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$this->data['appVertionDetails'] = [
				'android' => [
					'versionName' => $this->client->android_version_name,
					'versionCode' => $this->client->android_version_code,
					'isForceUpdate' => $this->client->android_force_update,
					'isForceLogout' => $this->client->android_force_logout,
				],
				'ios' => [
					'versionName' => $this->client->ios_version_name,
					'versionCode' => $this->client->ios_version_code,
					'isForceUpdate' => $this->client->ios_force_update,
					'isForceLogout' => $this->client->ios_force_logout,
				]
			];
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getProfileDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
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

		if(!$this->validateClient($this->client))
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
		if(!$this->validateClient($this->client))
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
		if(!$this->validateClient($this->client))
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


	public function courseList(Request $request){
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$user_details = Auth::user();
			$userId = $user_details->id;
			$programId = $request->programId;
			$termId = $request->termId;
			
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;			

			$courses = DB::table('adm_tran_course_student as course_students')->select(        
					'courses.*',				
					DB::raw('COUNT(course_contents.course_content_id) AS total_content'),
					DB::raw('COUNT(course_contents.course_content_id) * 100 AS total_percentage'),
					DB::raw('COUNT(course_student_performances.course_student_performance_id) AS contain_read_count'),
					DB::raw('SUM(course_student_performances.performance_percentage) AS total_red_performance'),
					DB::raw('(SUM(course_student_performances.performance_percentage) / COUNT(course_contents.course_content_id)) AS total_red_performance_percentage'),
					DB::raw('group_concat(DISTINCT u.user_img) as instructor_images'),
					DB::raw('group_concat(DISTINCT u.id) as teacher_ids'),
					DB::raw('GROUP_CONCAT(DISTINCT CONCAT(u.fname," ",u.lname)) AS teacher_names')
				)
				->join('users','course_students.user_id','users.id')
				->join('courses', 'course_students.course_id', '=', 'courses.id')
				->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
				->leftJoin('adm_tran_course_structure_content_session as course_structure_content_sessions', function ($join) {
					$join->on('course_structure_content_sessions.course_structure_id', '=', 'course_structures.course_structure_id')
						->whereNotNull('course_structure_content_sessions.course_content_id');
				})
				->leftJoin('adm_tran_course_content as course_contents', 'course_contents.course_content_id', '=', 'course_structure_content_sessions.course_content_id')
				->leftJoin('adm_tran_course_student_performance as course_student_performances', function ($join) use ($userId) {
					$join->on('course_student_performances.course_structure_content_session_id', '=', 'course_structure_content_sessions.course_structure_content_session_id')
						->where('course_students.user_id', '=', $userId)
						->on('course_student_performances.student_id', '=', 'course_students.user_id');
				})

				// -----For instructor----- // 
				->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
				->leftJoin('users as u','cu.user_id','u.id')
				// -----For instructor----- // 

				->whereNotNull('course_contents.course_content_id')
				->where('courses.is_active', '=', 'y')
				->where('course_students.user_id', '=', $userId);
				$courses->where('courses.client_id', '=' , Auth::User()->client_id);

				/*if($termId) {
				    $courses = $courses->where('courses.term_id',$termId);
				}
				if($programId) {
				    $courses = $courses->where('courses.program_id',$programId);
				}*/				
						
				$courses = $courses->groupBy('course_students.course_student_id');
				$total_record = $courses->get();
				$total_record = $total_record->count();

				$courses = $courses->limit($limit)->offset(($page - 1) * $limit);
				$courses = $courses->get();

				$this->data = array();
				$this->data['numberOfPages'] =  ceil($total_record/$limit);
				if($courses && !empty($courses)){
					foreach($courses as $val){						
						$teacherDetails= [];
						$instructor_images = explode(',',$val->instructor_images);
						$teacher_names = explode(',',$val->teacher_names);
						$teacher_ids = explode(',',$val->teacher_ids); $i = 0;
						foreach($teacher_ids as $tid){
							$teacherDetails[$i]['name'] = $teacher_names[$i];
							if(isset($instructor_images[$i]) && !empty($instructor_images[$i])){

								if(file_exists(AWS_PATH.'/profile_img/'.$instructor_images[$i])) {
									$user_img = URL::to('').AWS_PATH_SHOW.'/profile_img/'.$instructor_images[$i];
								} else {
									$user_img = NULL;
								}
								$teacherDetails[$i]['profileImage'] = $user_img;
							} else {
								$teacherDetails[$i]['profileImage'] = null;
							}
							$i++;
						}

						if(is_null($val->preview_image)){
							$preview_image = NULL;
						} else {
							if(file_exists(AWS_PATH.'/course/'.$val->preview_image)) {
								$preview_image = URL::to('').AWS_PATH_SHOW.'/course/'.$val->preview_image;
							} else {
								$preview_image = NULL;
							}
						}

						$this->data['courseList'][] = [
								"courses_id" => $val->id,
								"is_elective_course" => $val->is_elective_course,
								"course_code" => $val->course_code,
								"course_title" => $val->title,
								"total_content" => $val->total_content,
								"total_percentage" => $val->total_percentage,
								"contain_read_count" => $val->contain_read_count,
								"total_red_performance" => $val->total_red_performance,
								"total_red_performance_percentage" => $val->total_red_performance_percentage,
								"preview_image" => $preview_image,
								"teacherDetails" => $teacherDetails
								
						];		
					}
				}			

				//dd($courses);

				// $ContinuedCourses = [
				// 	[
				// 		"id" => "1",
				// 		"courseName" => "Msc Physics",
				// 		"completedPercentage" => "80",
				// 		"lastViewedContent" => "",
				// 		"teacherDetails" => [
				// 			"name" => "Ankit",
				// 			"profileImage" => ""
				// 		]
				// 	],
				// 	[
				// 		"id" => "2",
				// 		"courseName" => "Msc Physics",
				// 		"completedPercentage" => "80",
				// 		"lastViewedContent" => "",
				// 		"teacherDetails" => [
				// 			"name" => "Ankit",
				// 			"profileImage" => ""
				// 		]
				// 	]
				// ];

			
			return $this->sendResponse($this->data,'', 'array');

		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}



}