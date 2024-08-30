<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use App\Setting;
use App\ClientModel;
use App\Models\Api\RoutineModel;
use App\Models\Api\ExaminationModel;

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
			$defaultSettings = Setting::find(1);
			$clientInfo = ClientModel::getPerInfo();
			$this->data = [
				'projectTitle' => $defaultSettings->project_title,
				'copyRightText' => $defaultSettings->cpy_txt,
				'clientLogo' => (!empty($clientInfo->logo_2) && file_exists(AWS_PATH.'/client_logo/'.$clientInfo->logo_2)) ? URL::to('').AWS_PATH_SHOW.'/client_logo/'.$clientInfo->logo_2 : NULL,
				'defaultLogo' => (!empty($defaultSettings->logo) && file_exists(public_path().'/images/logo/'.$defaultSettings->logo)) ? URL::to('').'/images/logo/'.$defaultSettings->logo : NULL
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
				"status" => (int) $user->status,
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
					->select('up.name as programName', 'up.university_program_id as program_id','p.name as semester_name','raw_data.program_id as semester_id', 'raw_data.term_id', 't.term_name as termsName', 't.start_date as sessionStartDate', 't.end_date as sessionEndDate')
					->join(DB::raw('(SELECT c.*,cs.user_id
									FROM `courses` AS c
									JOIN adm_tran_course_student AS cs
									ON c.id = cs.course_id AND cs.user_id = '.$user_details->id.') AS raw_data'), function ($join) {
										$join->on('raw_data.program_id', '=', 'p.program_id');
									})
						
					->join('adm_trn_term AS t', 't.term_id', '=', 'raw_data.term_id')
					->join('adm_mst_courses as mc','mc.mst_courses_id','raw_data.mst_courses_id')
					->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')
					->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')

					->join('adm_tran_program_student as ps',function($join){
								$join->on('ps.university_program_id', '=', 'up.university_program_id');
								$join->on('raw_data.term_id', '=', 'ps.term_id')
								->on('raw_data.user_id', '=', 'ps.user_id');
            })

					->orderBy('t.start_date','asc')
					->groupBy('up.university_program_id')
					->groupBy('raw_data.term_id')
					->get();
					//$grouped = $result;
					//dd($result);
			$grouped = $result->groupBy('program_id')->map(function ($items) 
			{
				$firstItem = $items->first();
				return 
				[
					"id" => (int) $firstItem->program_id,
					"programName" => $firstItem->programName,
					"termsList" => $items->map(function ($item) {
						return [
							"id" => (int) $item->term_id,
							"termsName" => $item->termsName,
							"semesterId" => (int) $item->semester_id,
							"semesterName" => $item->semester_name,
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
			$semesterId = $request->semesterId;
			$programId = $request->programId;
			$termId = $request->termId;
			$page = $request->has('page') ? $request->get('page') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 5;
			$keyword = NULL;
			$isComplete = $request->has('isComplete') ? $request->get('isComplete') : 'no';
			$result = RoutineModel::getClassDetails(Auth::user()->id, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete);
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
					"duration" => (string)$class->duration,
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
			$programId = $request->has('programId') ? $request->get('programId') : NULL;
			$semesterId = $request->has('programId') ? $request->get('programId') : NULL;
			$termId = $request->has('termId') ? $request->get('termId') : NULL;
			$courseId = $request->has('courseId') ? $request->get('courseId') : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$results = ExaminationModel::getExaminations(Auth::user()->id, $programId, $semesterId, $termId, $courseId, $page, $limit);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['examLists'] as $result)
			{
				if($result->exam_scheduled_status=='yet_to_start')
				{
					$examTypeName = 'Exam';
					if($result->exam_type == 'q')
					{
						$examTypeName = 'Quiz';
					}
					else if($result->exam_type == 'a')
					{
						$examTypeName = 'Assignment';
					}
					$this->data['examLists'][] = array(
						"examId" => $result->examination_id,
						"examStudentAssignedId" => $result->assign_exam_student_id,
						"examName" => $result->exam_name,
						"examType" => $result->exam_type,
						"examTypeName" => $examTypeName,
						"examStart"		=> $result->start_time,
						"examEnd"		=> $result->end_at,
						'examDuration' => $result->duration,
						'examFullMarks' => $result->total_marks,
						'examAttendanceStatus' => ($result->exam_start_time ? 'true' : 'false'),
						'examStatus' => $result->exam_scheduled_status
					);
				}
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function courseList(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$user_details = Auth::user();
			$userId = $user_details->id;
			$clientId = $user_details->client_id;
			$programId = $request->programId;
			$semesterId = $request->semesterId;
			$termId = $request->termId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$courses = DB::table(DB::raw('(SELECT
			`courses`.*,
			`course_students`.`user_id` AS user_id,
			p.name AS program_name,
			COUNT(course_contents.course_content_id) AS total_content,
			COUNT(course_contents.course_content_id) * 100 AS total_percentage,
			COUNT(course_student_performances.course_student_performance_id) AS content_read_count,
			SUM(course_student_performances.performance_percentage) AS total_read_performance,
			(SUM(course_student_performances.performance_percentage) / COUNT(course_contents.course_content_id)) AS total_read_performance_percentage,
			GROUP_CONCAT(DISTINCT u.user_img) AS instructor_images,
			GROUP_CONCAT(DISTINCT u.id) AS teacher_ids,
			GROUP_CONCAT(DISTINCT CONCAT(u.fname, " ", u.lname)) AS teacher_name,
			MAX(course_student_performances.updated_at) AS last_updated_at
			FROM
					`adm_tran_course_student` AS `course_students`
			INNER JOIN `users` ON `course_students`.`user_id` = `users`.`id`
			INNER JOIN `courses` ON `course_students`.`course_id` = `courses`.`id`
			INNER JOIN `adm_mst_program` AS `p` ON `p`.`program_id` = `courses`.`program_id`
			INNER JOIN `adm_tran_course_structure` AS `course_structures` ON `course_structures`.`course_id` = `courses`.`id`
			LEFT JOIN `adm_tran_course_structure_content_session` AS `course_structure_content_sessions` ON `course_structure_content_sessions`.`course_structure_id` = `course_structures`.`course_structure_id` AND `course_structure_content_sessions`.`course_content_id` IS NOT NULL
			LEFT JOIN `adm_tran_course_content` AS `course_contents` ON `course_contents`.`course_content_id` = `course_structure_content_sessions`.`course_content_id`
			LEFT JOIN `adm_tran_course_student_performance` AS `course_student_performances` ON `course_student_performances`.`course_structure_content_session_id` = `course_structure_content_sessions`.`course_structure_content_session_id` AND `course_students`.`user_id` = '.$userId.' AND `course_student_performances`.`student_id` = `course_students`.`user_id`
			LEFT JOIN `adm_trn_course_user` AS `cu` ON `cu`.`course_id` = `courses`.`id`
			LEFT JOIN `users` AS `u` ON `cu`.`user_id` = `u`.`id`
			WHERE
					`course_contents`.`course_content_id` IS NOT NULL AND `courses`.`is_active` = "y" AND `course_students`.`user_id` = '.$userId.' AND `courses`.`client_id` = '.$clientId.'
			GROUP BY
					`course_students`.`course_student_id`
			) AS t1'))
			->join('adm_trn_term as t','t.term_id','t1.term_id')
			->join('adm_mst_courses as mc','mc.mst_courses_id','t1.mst_courses_id')
			->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')
			->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
			->leftJoin('adm_tran_course_student_performance as csp', function($join) {
					$join->on('csp.student_id', '=', 't1.user_id')
							->on('csp.updated_at', '=', 't1.last_updated_at')
							->whereNotNull('csp.updated_at');
			})
			->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_structure_content_session_id', '=', 'csp.course_structure_content_session_id')
			->leftJoin('adm_tran_course_content as cc', 'cc.course_content_id', '=', 'cscs.course_content_id')
			->where('t1.user_id', $userId)
			->groupBy('t1.id')
			->select('t1.*', 'cc.media_title as last_viewed_content','up.name as university_program_name','t.term_name');
			if($termId) {
					$courses = $courses->where('t1.term_id',$termId);
			}
			if($programId) {
					$courses = $courses->where('up.university_program_id',$programId);
			}
			if($semesterId) {
				$courses = $courses->where('t1.program_id',$semesterId);
			}
			$total_record = $courses->count();
			$courses = $courses->limit($limit)->offset(($page - 1) * $limit);
			$courses = $courses->get();
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($total_record/$limit);
			if($courses && !empty($courses)){
				foreach($courses as $val){						
					$teacherDetails= [];
					$instructor_images = explode(',',$val->instructor_images);
					$teacher_names = explode(',',$val->teacher_name);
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
							"courses_id" => (int)$val->id,
							"is_elective_course" => $val->is_elective_course,
							"course_code" => (string)$val->course_code,
							"course_title" => (string)$val->title,
							"program_name" => (string)$val->university_program_name,
							"semester_name" => (string)$val->program_name,
							"term_name" => (string)$val->term_name,
							"total_content" => (int)$val->total_content,
							"last_viewed_content" => (string)$val->last_viewed_content,
							"total_percentage" => (string)$val->total_percentage,
							"content_read_count" => (int)$val->content_read_count,
							"total_read_performance" => (($val->total_read_performance) ? (string)$val->total_read_performance : NULL),
							"total_read_performance_percentage" => (($val->total_read_performance_percentage) ? (string)$val->total_read_performance_percentage : NULL),
							"preview_image" => $preview_image,
							"teacherDetails" => $teacherDetails
							
					];		
				}
			}			
			return $this->sendResponse($this->data,'', 'array');

		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}


	public function getSupportData(Request $request)
	{
		try {
			$client_id = Auth::user()->client_id;
			$support_data = ClientModel::where('client_id', $client_id)->select('support_email', 'support_phone')->first();
			return $this->sendResponse($support_data, 'success', 'array');
		} catch (Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
	}
			
			
}