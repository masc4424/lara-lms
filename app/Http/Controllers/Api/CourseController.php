<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Crypt;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\SectionModel;
use App\Models\Api\CourseModel;
use App\Helpers\CourseStructureHelper;
use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use App\User;
use App\Course;
use App\CourseStudentModel;
use App\Models\CourseStudentCertification;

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
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$courseId = $request->courseId;
      $course = CourseModel::find($courseId);
      if(!$course) {
        return $this->sendError('Invalid Input', 403);
      }
      $sectionId = NULL;
      if($course->contain_seperation == 'n')
      {
        if($userType == 't') {
          $sectionId = $request->has('sectionId') ? $request->get('sectionId') : NULL;
        } else {
          if(DB::table('adm_tran_course_student')->where('course_id', $courseId)->where('user_id', $userId)->exists())
          {
            $sectionId = DB::table('adm_tran_course_student')->where('course_id', $courseId)->where('user_id', $userId)->first()->section_id;
          }
        }
      }
      
			$templates = CourseModel::getCourseTemplates($courseId);
			$structures = CourseModel::getCourseStructures($courseId,$userType,$sectionId);
      foreach($structures as $key => $structure)
      {
        $per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.$userId.')');
        $completion_percentage = "0.0";
        if(!empty($per_formance) && $per_formance[0]->total_red_performance_percentage)
        {
          $completion_percentage = (string)$per_formance[0]->total_red_performance_percentage;
        }
        $structures[$key]->completion_percentage = $completion_percentage;
      }
			$contents = CourseModel::getCourseContents($courseId, $userId, $userType, $sectionId);
			$this->data['labels'] = CourseStructureHelper::get_structure_tree_api($templates, $structures, $contents, $userId, $userType);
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
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$courseId = $request->courseId;
			$contentId = $request->contentId;
			$content = CourseModel::getCourseContent($courseId, $contentId, $userId, $userType);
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
						if(DB::table('adm_tran_assign_exam_student')->where('examination_id',$content->media_content)->where('student_id',$userId)->count())
						{
							$examStudentAssignedId = DB::table('adm_tran_assign_exam_student')->where('examination_id',$content->media_content)->where('student_id',$userId)->first('assign_exam_student_id')->assign_exam_student_id;
						}
					} else {
						$mimeType = $content->code;
					}
				}
        $content->media_path = (!empty($content->media_path) && ImageHelper::file_exists_check('course_content/'.$content->media_path)) ? ImageHelper::file_get_path('course_content/'.$content->media_path) : NULL;
        if($content->code == 'scorm') {
          $encrypted_url = Crypt::encryptString($courseId.'/'.$contentId.'/'.$userId);
          $content->media_path = url('scorm/preview/'.$encrypted_url);
        }
				$this->data = array(
					'contentName' => $content->media_title,
					'contentType'	=> $content->code,
					'mimeType' => $mimeType,
					'content' => ($content->media_content ? $content->media_content : $content->media_path),
					'examStudentAssignedId' => (int)$examStudentAssignedId,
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
        $user_details = Auth::User();
			  $userId = $user_details->id;

				$courseId = $request->courseId;
				$contentId = $request->contentId;
				$content = CourseModel::getCourseContent($courseId, $contentId, $userId);
				if(!empty($content))
				{
					$this->data = CourseModel::markCourseMaterialStatus($userId, $courseId, $contentId);
					/*Activity Log Start*/
					$logInfo['referral_id'] = $userId;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('course content mark', 'Course', $logInfo);
					/*Activity Log End*/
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
        $user_details = Auth::User();
			  $userId = $user_details->id;

				$courseId = $request->courseId;
				$contentId = $request->contentId;
				$remainingTime = $request->remainingTime;
				$content = CourseModel::getCourseContent($courseId, $contentId, $userId);
				if(!empty($content))
				{
					$this->data = CourseModel::markCourseMaterialStatus($userId, $courseId, $contentId, $remainingTime);
					/*Activity Log Start*/
					$logInfo['referral_id'] = $userId;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('course material progress', 'Course', $logInfo);
					/*Activity Log End*/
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
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);

			$courseId = $request->courseId;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 10;
			$results = CourseModel::getCoursePages($userId, $userType, $courseId, $page, $limit);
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

  public function getCourseStudents(Request $request)
  {
    try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

			$courseId = $request->courseId;
      $page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 10;
      $this->data = array();
      $this->data['section_list'] = CourseModel::getCourseSections($clientId, $userId, $userType, $courseId);
      $this->data['student_list'] = CourseModel::getCourseStudents($clientId, $userId, $userType, $courseId);
      return $this->sendResponse($this->data,'', 'array');
    }
    catch(Exception $e) {   
      return $this->sendError('Forbidden', 403);
    }
  }

	public function getUserCourses(Request $request)
	{
    try {

				$username = $request->query('username');

        if (!$username) {
            return response()->json(['error' => 'Username is required'], 422);
        }

        $user = User::where('username', $username)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $enrollments = CourseStudentModel::where('user_id', $user->id)->get();

        $coursesData = [];

        foreach ($enrollments as $enrollment) {

            $course = Course::where('id', $enrollment->course_id)
								->where('is_active', 'y')
								->first();
            if (!$course) continue;

            $performance = DB::select(
                'call test_student_course_performance_course_id(?, ?)',
                [$course->id, $user->id]
            );

            $percentage = round($performance[0]->total_red_performance_percentage ?? 0);

            $isCompleted = $percentage >= 100;

            $certificateDetails = null;

            if ($isCompleted) {

                $certRecord = CourseStudentCertification::where([
                    'course_id' => $course->id,
                    'student_id' => $user->id
                ])->first();

                if ($certRecord) {

                    $certificateDetails = [
                        'status' => 'downloadable',
                        'view_url' => $certRecord->getViewUrl(),
                        'download_url' => $certRecord->getDownloadUrl(),
                    ];
                }
            }

            $coursesData[] = [
                'course_name' => $course->title,
								'course_code' => $course->course_code,
                'course_id' => $course->id,
                'user_name' => $user->username,
                'user_email' => $user->email,
                'is_course_completed' => $isCompleted,
                'course_completion_date' => $isCompleted ? now()->format('m/d/Y') : null,
                'certificate_details' => $certificateDetails,
                'enrollment_date' => $enrollment->created_at,
                'is_active' => $enrollment->is_active == 'y' ? true : false
            ];
        }

        return response()->json([
            "user" => [
                "user_id" => $user->id,
                "username" => $user->username,
                "email" => $user->email,
                "full_name" => $user->full_name
            ],
            "total_courses" => count($coursesData),
            "courses" => $coursesData
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
	}

	public function updateCourseCompletion(Request $request)
{
    try {

        $validator = Validator::make($request->all(), [
            'users'                        => 'required|array|min:1',
            'users.*.username'             => 'required|string',
            'users.*.courses'              => 'required|array|min:1',
            'users.*.courses.*.course_code'=> 'required|string',
            'users.*.courses.*.is_completed' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'   => 'Validation failed',
                'details' => $validator->errors()
            ], 422);
        }

        $finalResults = [];

        foreach ($request->users as $userInput) {

            $user = User::where('username', $userInput['username'])->first();

            if (!$user) {
                $finalResults[] = [
                    'username' => $userInput['username'],
                    'status'   => 'failed',
                    'message'  => 'User not found',
                    'courses'  => []
                ];
                continue;
            }

            $courseResults = [];

            foreach ($userInput['courses'] as $courseInput) {

                $course = Course::where('course_code', $courseInput['course_code'])
                    ->where('is_active', 'y')
                    ->first();

                if (!$course) {
                    $courseResults[] = [
                        'course_code' => $courseInput['course_code'],
                        'status'      => 'failed',
                        'message'     => 'Course not found or inactive',
                    ];
                    continue;
                }

                $enrollment = CourseStudentModel::where('course_id', $course->id)
                    ->where('user_id', $user->id)
                    ->first();

                if (!$enrollment) {
                    $courseResults[] = [
                        'course_code' => $courseInput['course_code'],
                        'status'      => 'failed',
                        'message'     => 'User not enrolled in this course',
                    ];
                    continue;
                }

                $certificateDetails = null;

                if ($courseInput['is_completed']) {

                    DB::table('adm_tran_course_student_performance')
                        ->where('course_id', $course->id)
                        ->where('student_id', $user->id)
                        ->update([
                            'performance_percentage' => 100,
                            'updated_at'             => now(),
                        ]);

                    $alreadyCertified = CourseStudentCertification::where('course_id', $course->id)
                        ->where('student_id', $user->id)
                        ->first();

                    if (!$alreadyCertified) {

                        $certificateHeaderId = DB::table('adm_mst_certificate_course_map')
                            ->where('course_id', $course->id)
                            ->value('certificate_header_id');

                        if ($certificateHeaderId) {

                            $certId = DB::table('adm_mst_ind_course_student_certification')->insertGetId([
                                'certificate_header_id' => $certificateHeaderId,
                                'course_id'             => $course->id,
                                'student_id'            => $user->id,
                                'is_publish'            => 'y',
                                'publish_date'          => now(),
                                'client_id'             => $user->client_id,
                                'created_by'            => $user->id,
                                'created_at'            => now(),
                            ]);

                            $certRecord  = CourseStudentCertification::find($certId);
                            $viewUrl     = $certRecord->getViewUrl();
                            $downloadUrl = $certRecord->getDownloadUrl();

                            DB::table('adm_mst_ind_course_student_certification')
                                ->where('ind_course_student_certification_id', $certId)
                                ->update([
                                    'view_url'     => $viewUrl,
                                    'download_url' => $downloadUrl,
                                ]);

                            $certificateDetails = [
                                'status'       => 'downloadable',
                                'view_url'     => $viewUrl,
                                'download_url' => $downloadUrl,
                            ];
                        }

                    } else {

                        $certificateDetails = [
                            'status'       => 'downloadable',
                            'view_url'     => $alreadyCertified->getViewUrl(),
                            'download_url' => $alreadyCertified->getDownloadUrl(),
                        ];
                    }
                }

                $courseResults[] = [
                    'course_code'            => $courseInput['course_code'],
                    'course_name'            => $course->title,
                    'course_id'              => $course->id,
                    'status'                 => 'success',
                    'is_completed'           => $courseInput['is_completed'],
                    'course_completion_date' => $courseInput['is_completed'] ? now()->format('m/d/Y') : null,
                    'certificate_details'    => $certificateDetails,
                ];
            }

            $finalResults[] = [
                'user' => [
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'email'     => $user->email,
                    'full_name' => $user->full_name,
                ],
                'total_courses' => count($courseResults),
                'courses'       => $courseResults,
            ];
        }

        return response()->json([
            'total_users' => count($finalResults),
            'results'     => $finalResults,
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

}