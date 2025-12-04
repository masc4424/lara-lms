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
use App\Models\Api\CourseModel;
use App\Models\Api\RoutineModel;
use App\Models\Api\ExaminationModel;
use App\Models\Api\UniversityProgramModel;
use App\Terms;

use App\Helpers\ImageHelper;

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
        'clientName'  => $clientInfo->name,
				'clientLogo' => (!empty($clientInfo->logo_2) && ImageHelper::file_exists_check('client_logo/'.$clientInfo->logo_2)) ? URL::to('').'/client_logo/'.$clientInfo->logo_2 : NULL,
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
			$user_img = (!empty($user->user_img) && ImageHelper::file_exists_check('profile_img/'.$user->user_img)) ? ImageHelper::file_get_path('profile_img/'.$user->user_img) : NULL;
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
				"uniqueId" => $user->employee_id,
				"identificationNumber" => $user->identification_number,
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
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$semesterId = $request->semesterId;
			$programId = $request->programId;
			$termId = $request->termId;
			$page = $request->has('page') ? $request->get('page') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 5;
			$keyword = NULL;
			$isComplete = $request->has('isComplete') ? $request->get('isComplete') : 'no';
      $isForToday = $request->has('isForToday') ? $request->get('isForToday') : 'yes';
			$result = RoutineModel::getClassDetails($userId, $userType, $termId, $semesterId, $programId, $page, $limit, $keyword, $isComplete, $isForToday);
      $this->data['today_total_class'] = $result['total_record'];
      $enable_gps = checkMailConfiguration('enable_gps_for_attendance',Auth::user()->client_id);
      if($result['total_record']==0)
      {
        $result = RoutineModel::getClassDetails($userId, $userType, $termId, $semesterId, $programId, $page, 3, $keyword, 'no', 'no');
      }
			foreach($result['classes'] as $class)
			{
				$teacher_image = (!empty($class->teacher_image) && ImageHelper::file_exists_check('profile_img/'.$class->teacher_image)) ? ImageHelper::file_get_path('profile_img/'.$class->teacher_image) : NULL;
				$this->data['classes'][] = array(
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
			return $this->sendResponse($this->data,'', 'object');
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
      $examTypes = ['q','a'];
			$results = ExaminationModel::getExaminations(Auth::user()->id, Auth::user()->user_type, $programId, $semesterId, $termId, $courseId, $examTypes, $page, $limit);
			//dd($results);
			$this->data = array();
			foreach($results['examLists'] as $result)
			{
        if($result->exam_status == 'yet_to_start' || $result->exam_status == 'resume_exam')
        {
          $examTypeName = 'Exam';
          if($result->exam_type == 'q') {
            $examTypeName = 'Quiz';
          } else if($result->exam_type == 'a') {
            $examTypeName = 'Assignment';
          }
          if($result->exam_status == 'completed') {
            $resultStatus = "inprogress";
            if(($result->result_publish_type == 'ba' && $result->result_process_status == 'c') || ($result->result_publish_type != 'ba'))
            {
              $resultStatus = "published";
            }
          } else {
            $resultStatus = "";
          }
          $this->data['examLists'][] = array(
            "examId" => (int)$result->examination_id,
            "examStudentAssignedId" => (int)$result->assign_exam_student_id,
            "examName" => $result->exam_name,
            "examType" => $result->exam_type,
            "examTypeName" => $examTypeName,
            "courseId" => (int)$result->course_id,
						"courseContentId" => (int)$result->course_structure_content_session_id,
            "courseName" => $result->course_name,
            "programName" => $result->program_name,
            "examStart"		=> $result->start_time,
            "examEnd"		=> $result->end_at,
            'examDuration' => $result->duration,
            'examFullMarks' => $result->total_marks,
            'examAttendanceStatus' => ($result->exam_start_time ? 'true' : 'false'),
            'examStatus' => $result->exam_status,
            'resultStatus' => $resultStatus,
            'exam_method' =>$result->exam_method,
            'termName' => $result->term_name
          );
        }
			}
			return $this->sendResponse($this->data,'', 'object');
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
			$user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;
      
			$programId = $request->has('programId') ? $request->get('programId') : NULL;
			$semesterId = $request->has('semesterId') ? $request->get('semesterId') : NULL;
			$termId = $request->has('termId') ? $request->get('termId') : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
      $default_course_img = default_course_image_api();
      $default_course_img = $default_course_img ? $default_course_img : NULL;
      $default_profile_img = default_user_profile_image_api();
      $default_profile_img = $default_profile_img ? $default_profile_img : NULL;
			$results = CourseModel::getCourseList($clientId, $userId, $userType, $termId, $programId, $semesterId, $page, $limit);
      $this->data['numberOfPages'] =  $results['total_record'] ? ceil($results['total_record']/$limit) : 0;
			if($results['courses'] && !empty($results['courses'])){
				foreach($results['courses'] as $val){						
					$teacherDetails= array();
					$arr_teachers = explode(',',$val->teacher_details);
			    $i = 0;
					foreach($arr_teachers as $each_teacher){
            $ind_teacher_arr = explode('|',$each_teacher);
            $teacher_id = isset($ind_teacher_arr[0]) ? $ind_teacher_arr[0] : NULL;
            $teacher_name = isset($ind_teacher_arr[1]) ? $ind_teacher_arr[1] : NULL;
            $teacher_image = isset($ind_teacher_arr[2]) ? $ind_teacher_arr[2] : NULL;
						$teacherDetails[$i]['name'] = $teacher_name;
						if($teacher_image){
							if(ImageHelper::file_exists_check('profile_img/'.$teacher_image)) {
								$user_img = ImageHelper::file_get_path('profile_img/'.$teacher_image);
							} else {
								$user_img = $default_profile_img;
							}
							$teacherDetails[$i]['profileImage'] = $user_img;
						} else {
							$teacherDetails[$i]['profileImage'] = $default_profile_img;
						}
						$i++;
					}

					if(is_null($val->preview_image)){
						$preview_image = NULL;
					} else {
						if(ImageHelper::file_exists_check('course/'.$val->preview_image)) {
							$preview_image = ImageHelper::file_get_path('course/'.$val->preview_image);
						} else {
							$preview_image = $default_course_img;
						}
					}

          $sectionDetails = [];
          if($userType == 't')
          {
            if($val->section_id) {
              $section_names = explode(',',$val->section_name);
              $section_ids = explode(',',$val->section_id); $j = 0;
              foreach($section_ids as $sid) {
                $sectionDetails[$j]['section_id'] = $section_ids[$j];
                $sectionDetails[$j]['section_name'] = $section_names[$j];
                $j++;
              }
            }
          }
          $per_formance = DB::select('call test_student_course_performance_course_id('.(int)$val->id.','.$userId.')');
          $completion_percentage = "0.0";
          if(!empty($per_formance) && $per_formance[0]->total_red_performance_percentage)
          {
            $completion_percentage = (string)$per_formance[0]->total_red_performance_percentage;
          }
					$this->data['courseList'][] = [
            "courses_id" => (int)$val->id,
            "is_elective_course" => $val->is_elective_course,
            "course_code" => (string)$val->course_code,
            "course_title" => (string)$val->title,
            "course_content_status" => (string)($val->contain_seperation=='y' ? 'unique' : 'common'),
            "program_id" => (int)$val->university_program_id,
            "program_name" => (string)$val->university_program_name,
            "semester_id" => (int)$val->program_id,
            "semester_name" => (string)$val->program_name,
            "term_id" => (int)$val->term_id,
            "term_name" => (string)$val->term_name,
            "total_content" => (int)$val->total_content,
            "last_viewed_content" => !empty($val->last_viewed_content) ? (string)$val->last_viewed_content : "",
            "total_percentage" => (string)$val->total_percentage,
            "content_read_count" => (int)$val->content_read_count,
            "total_read_performance" => (($val->total_read_performance) ? (string)$val->total_read_performance : NULL),
            "total_read_performance_percentage" => $completion_percentage,
            "preview_image" => $preview_image,
            "teacherDetails" => $teacherDetails,
            "sectionDetails" => $sectionDetails,
            "totalStudent" => isset($val->total_student) && !empty($val->total_student) ? (int)$val->total_student : null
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


	public function getAcademicsList(Request $request){
		try 
		{
			$this->data['terms'] = DB::table('adm_trn_term')
									 ->where(['is_active' => 'y', 'client_id' => Auth::user()->client_id])
									 ->orderBy('term_id','desc')
									->select('term_name', DB::raw('CAST(term_id AS CHAR) AS term_id'))
									 ->get();
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}
			
			
}