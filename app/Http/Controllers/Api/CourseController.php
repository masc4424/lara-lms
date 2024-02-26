<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\CourseModel;
use App\Helpers\CourseStructureHelper;

class CourseController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getCourseContentDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$courseId = $request->courseId;
			$templates = CourseModel::getCourseTemplates($courseId);
			$structures = CourseModel::getCourseStructures($courseId);
			foreach($structures as $key => $structure)
			{
				$per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.Auth::User()->id.')');
				$completion_percentage = "0.0";
				if(!empty($per_formance) && $per_formance[0]->total_red_performance_percentage)
				{
					$completion_percentage = $per_formance[0]->total_red_performance_percentage;
				}
				$structures[$key]->completion_percentage = $completion_percentage;
			}
			$contents = CourseModel::getCourseContents($courseId, Auth::User()->id);
			$this->data['labels'] = CourseStructureHelper::get_structure_tree_api($templates, $structures, $contents);
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function CourseContentMaterialDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$courseId = $request->courseId;
			$contentId = $request->contentId;
			$studentId = Auth::User()->id;
			$content = CourseModel::getCourseContent($courseId, $contentId, Auth::User()->id);
			if(!empty($content))
			{
				$examStudentAssignedId = NULL;
				if($content->media_path) {
					$mimeType = pathinfo(basename($content->media_path), PATHINFO_EXTENSION); // To get extension
				} else {
					if($content->code == 'video') {
						$mimeType = 'youtube';
					} elseif($content->code == 'page') {
						$mimeType = 'html';
					} elseif($content->code == 'quiz' || $content->code == 'assignment') {
						$mimeType = $content->code;
						if(DB::table('adm_tran_assign_exam_student')->where('examination_id',$content->media_content)->where('student_id',$studentId)->count())
						{
							$examStudentAssignedId = DB::table('adm_tran_assign_exam_student')->where('examination_id',$content->media_content)->where('student_id',$studentId)->first('assign_exam_student_id')->assign_exam_student_id;
						}
					} else {
						$mimeType = $content->code;
					}
				}
				$this->data = array(
					'contentName' => $content->media_title,
					'contentType'	=> $content->code,
					'mimeType' => $mimeType,
					'content' => ($content->media_content ? $content->media_content : URL::to('/').AWS_PATH_SHOW.'/'.$content->media_path),
					'examStudentAssignedId' => $examStudentAssignedId,
					'contentCompletionStatus' => ($content->performance_percentage=='100.00') ? true : false,
					'contentRemaining' => (int)$content->remaining_time
				);
				return $this->sendResponse($this->data,'', 'array');
			} else {
				return $this->sendError('No Content found', 204); 
			}
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function markCourseMaterialStatus(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'courseId' => 'required',
				'contentId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$courseId = $request->courseId;
				$contentId = $request->contentId;
				$content = CourseModel::getCourseContent($courseId, $contentId, Auth::User()->id);
				if(!empty($content))
				{
					$this->data = CourseModel::markCourseMaterialStatus(Auth::User()->id, $courseId, $contentId);
					return $this->sendResponse($this->data,'', 'object');
				} else {
					return $this->sendError('No Content found', 204); 
				}
			}	
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function updateCourseMaterialProgress(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'courseId' => 'required',
				'contentId' => 'required',
				'remainingTime' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$courseId = $request->courseId;
				$contentId = $request->contentId;
				$remainingTime = $request->remainingTime;
				$content = CourseModel::getCourseContent($courseId, $contentId, Auth::User()->id);
				if(!empty($content))
				{
					$this->data = CourseModel::markCourseMaterialStatus(Auth::User()->id, $courseId, $contentId, $remainingTime);
					return $this->sendResponse($this->data,'', 'object');
				} else {
					return $this->sendError('No Content found', 204); 
				}
			}	
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getCoursePages(Request $request)
	{
		try {
			$courseId = $request->courseId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 10;
			$results = CourseModel::getCoursePages(Auth::user()->id, $courseId, $page, $limit);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['pages'] as $result)
			{
				$this->data['lists'][] = array(
					"title" => $result->title,
					"content"		=> $result->content
				);
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getCourseExams(Request $request)
	{
		try {
			$courseId = $request->courseId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$results = CourseModel::getCourseExams(Auth::user()->id, $courseId, $page, $limit);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['examLists'] as $result)
			{
				$examType = 'exam';
				if($result->exam_type == 'q')
				{
					$examType = 'quiz';
				}
				else if($result->exam_type == 'a')
				{
					$examType = 'assignment';
				}
				$this->data['examLists'][] = array(
					"examName" => $result->exam_name,
					"examType" => $examType,
					"examStart"		=> $result->start_time,
					"examEnd"		=> $result->end_at,
					'examDuration' => $result->duration,
					'examFullMarks' => $result->total_marks,
					'examAttendanceStatus' => ($result->exam_start_time ? 'true' : 'false'),
					'examStatus' => $result->exam_scheduled_status
				);
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}