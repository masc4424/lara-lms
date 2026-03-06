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
use Hash;
use App\SectionModel;
use App\Models\Api\CourseModel;
use App\Helpers\CourseStructureHelper;
use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use App\User;
use App\Course;
use App\CourseStudentModel;
use App\MstCourse;
use App\Models\UniversityProgramCourseModel;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\CourseStudentCertification;
use App\TermUpProgramSemesterModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;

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

	public function createCourseWithStudentAPI(Request $request)
	{
			if (!$this->validateClient($this->client)) {
					return $this->sendError('Invalid Client ID or Secret', 401);
			}

			try {

					$validator = Validator::make($request->all(), [
							'client_id'                  => 'required',
							'title'                      => 'required',
							'course_code'                => 'required',
							'academic_struct_id'         => 'required',
							'course_template_header_id'  => 'required',
							'section_create_methode'     => 'required',
							'student_fname'              => 'required',
							'student_lname'              => 'required',
							'student_email'              => 'required|email',
							'student_username'           => 'required',
							'student_password'           => 'required',
							'university_program_id'      => 'required',
							'program_ids'                => 'required|array',
							'term_id'                    => 'required'
					]);

					if ($validator->fails()) {
							return $this->sendError($validator->errors()->first(), 422);
					}

					$client_id = $request->client_id;

					/*
					|---------------------------------
					| EMAIL DUPLICATE CHECK
					|---------------------------------
					*/

					if (User::where('email', $request->student_email)->exists()) {
							return response()->json([
									'success' => false,
									'message' => 'Email already exist'
							], 409);
					}

					/*
					|---------------------------------
					| USERNAME DUPLICATE CHECK
					|---------------------------------
					*/

					if (User::where('username', $request->student_username)->exists()) {

							$suggestions  = [];
							$baseUsername = $request->student_username;

							for ($i = 1; $i <= 3; $i++) {
									$newUsername = $baseUsername . rand(10, 99);
									if (!User::where('username', $newUsername)->exists()) {
											$suggestions[] = $newUsername;
									}
							}

							return response()->json([
									'success'             => false,
									'message'             => 'Username already exist',
									'suggested_usernames' => $suggestions
							], 409);
					}

					DB::beginTransaction();

					$debug = [];

					/*
					|---------------------------------
					| RESOLVE DEFAULTS
					|---------------------------------
					*/

					$university_program_id = $request->university_program_id
							?? DB::table('adm_mst_university_program')
									->where('client_id', $client_id)
									->value('university_program_id');

					$term_id = $request->term_id
							?? DB::table('adm_trn_term')
									->where('client_id', $client_id)
									->where('is_active', 'y')
									->whereDate('start_date', '<=', now())
									->whereDate('end_date', '>=', now())
									->orderBy('ordering_key', 'desc')
									->value('term_id');

					$section_id = $request->section_id
							?? DB::table('adm_mst_section')
									->where('client_id', $client_id)
									->value('section_id');

					$academic_struct_id = $request->academic_struct_id
							?? DB::table('adm_tran_academic_struct')
									->where('client_id', $client_id)
									->value('academic_struct_id');

					$program_id = $request->semester_id
							?? DB::table('adm_mst_program')
									->where('client_id', $client_id)
									->value('program_id');

					$role = DB::table('roles')
											->where('client_id', $client_id)
											->where('is_dafult_student_role', 'y')
											->first();

					$academic_group_id = DB::table('adm_tran_academic_struct')
																	->where('academic_struct_id', $academic_struct_id)
																	->value('academic_group_id');

					$signaturePath = null;

					if ($request->hasFile('signature_img')) {
							$file     = $request->file('signature_img');
							$filename = time() . '_' . $file->getClientOriginalName();
							$file->move(public_path('lms_media/signature_img'), $filename);
							$signaturePath = 'lms_media/signature_img/' . $filename;
					}

					/*
					|---------------------------------
					| CREATE STUDENT USER
					|---------------------------------
					*/

					$student = User::create([
							'fname'                  => $request->student_fname,
							'lname'                  => $request->student_lname,
							'full_name'              => trim($request->student_fname . ' ' . $request->student_lname),
							'email'                  => $request->student_email,
							'username'               => $request->student_username,
							'password'               => Hash::make($request->student_password),
							'client_id'              => $client_id,
							'user_type'              => 's',
							'identification_number'  => $request->identification_number ?? null,
							'signature_img'          => $signaturePath,
							'academic_struct_id'     => $academic_struct_id,
							'last_login_auth_struct' => $academic_struct_id,
							'academic_group_id'      => $academic_group_id,
							'role'                   => $role->id ?? null,
							'last_login_role'        => $role->name ?? null,
							'status'                 => 1,
							'verified'               => 1,
							'braintree_id'           => 1,
							'created_at'             => now()
					]);

					$debug['step_1_student'] = $student ? [
							'status'  => 'success',
							'user_id' => $student->id,
							'email'   => $student->email,
					] : ['status' => 'failed', 'message' => 'Student creation failed'];

					if (!$student) {
							DB::rollback();
							return response()->json(['success' => false, 'debug' => $debug], 500);
					}

					/*
					|---------------------------------
					| CREATE COURSE MASTER
					|---------------------------------
					*/

					$courseMaster = MstCourse::create([
							'title'                     => $request->title,
							'name'                      => $request->title,
							'course_name'               => $request->title,
							'course_code'               => $request->course_code,
							'academic_struct_id'        => $request->academic_struct_id,
							'course_template_header_id' => $request->course_template_header_id,
							'section_create_methode'    => $request->section_create_methode,
							'client_id'                 => $client_id
					]);

					$mst_course_id = $courseMaster->mst_courses_id;

					$debug['step_2_course_master'] = $courseMaster ? [
							'status'        => 'success',
							'mst_course_id' => $mst_course_id,
					] : ['status' => 'failed', 'message' => 'Course master creation failed'];

					if (!$courseMaster) {
							DB::rollback();
							return response()->json(['success' => false, 'debug' => $debug], 500);
					}

					/*
					|---------------------------------
					| PROGRAM COURSE MAP
					|---------------------------------
					*/

					$upc_id = UniversityProgramCourseModel::insertGetId([
							'mst_courses_id'        => $mst_course_id,
							'university_program_id' => $university_program_id,
							'client_id'             => $client_id
					]);

					$debug['step_3_program_course_map'] = [
							'status' => $upc_id ? 'success' : 'failed',
							'upc_id' => $upc_id,
					];

					if (!$upc_id) {
							DB::rollback();
							return response()->json(['success' => false, 'debug' => $debug], 500);
					}

					foreach ($request->program_ids as $pid) {
							UniversityProgramCourseSemesterModel::insert([
									'university_program_course_id' => $upc_id,
									'program_id'                   => $pid,
									'client_id'                    => $client_id
							]);
					}

					$debug['step_4_program_semester_map'] = [
							'status'      => 'success',
							'program_ids' => $request->program_ids,
					];

					/*
					|---------------------------------
					| CREATE ACTIVE COURSE
					|---------------------------------
					*/

					$rand_number = rand();

					$termInsert = [];
					foreach ($request->program_ids as $pid) {
							$termInsert[] = [
									'term_id'               => $term_id,
									'university_program_id' => $university_program_id,
									'program_id'            => $pid,
									'client_id'             => $client_id,
									'created_by'            => $student->id,
									'rand_number'           => $rand_number
							];
					}

					TermUpProgramSemesterModel::insert($termInsert);

					$debug['step_5_term_program_insert'] = [
							'status'      => 'success',
							'rand_number' => $rand_number,
							'rows'        => $termInsert,
					];

					$spResult = DB::select("call termCreateActiveCourse(?,?)", [
							$term_id,
							$rand_number
					]);

					$debug['step_6_stored_procedure'] = [
							'status'      => 'executed',
							'term_id'     => $term_id,
							'rand_number' => $rand_number,
							'sp_result'   => $spResult,
					];

					/*
					|---------------------------------
					| GET COURSE INSTANCE
					|---------------------------------
					*/

					$courseInstance = Course::where('mst_courses_id', $mst_course_id)
							->where('term_id', $term_id)
							->first();

					if (!$courseInstance) {

							$existingCourse = Course::where('client_id', $client_id)->first();

							$courseInstance = Course::create([
									'mst_courses_id'            => $mst_course_id,
									'term_id'                   => $term_id,
									'program_id'                => $request->program_ids[0],
									'client_id'                 => $client_id,
									'academic_struct_id'        => $academic_struct_id,
									'course_template_header_id' => $request->course_template_header_id,
									'course_code'               => $request->course_code,
									'title'                     => $request->title,
									'is_active'                 => 'y',
									'is_deleted'                => 'n',
									'contain_seperation'        => $existingCourse->contain_seperation ?? 'y',
									'course_type_id'            => $existingCourse->course_type_id     ?? 1,
									'award_id'                  => $existingCourse->award_id           ?? 3,
									'language_id'               => $existingCourse->language_id        ?? 1,
									'assignment_enable'         => $existingCourse->assignment_enable  ?? 1,
									'appointment_enable'        => $existingCourse->appointment_enable ?? 1,
									'certificate_enable'        => $existingCourse->certificate_enable ?? 1,
									'created_by'                => $student->id,
									'created_at'                => now(),
							]);

							$debug['step_7_course_instance'] = $courseInstance ? [
									'status'    => 'success',
									'course_id' => $courseInstance->id,
									'term_id'   => $courseInstance->term_id,
									'source'    => 'manually_created',
							] : [
									'status'  => 'failed',
									'message' => 'Course instance could not be created manually',
							];

					} else {

							$debug['step_7_course_instance'] = [
									'status'    => 'success',
									'course_id' => $courseInstance->id,
									'term_id'   => $courseInstance->term_id,
									'source'    => 'created_by_stored_procedure',
							];
					}

					if (!$courseInstance) {
							DB::rollback();
							return response()->json(['success' => false, 'debug' => $debug], 500);
					}

					/*
					|---------------------------------
					| GET SECTION
					|---------------------------------
					*/

					$debug['step_8_section'] = [
							'status'     => $section_id ? 'success' : 'not_found',
							'section_id' => $section_id,
					];

					/*
					|---------------------------------
					| GET COURSE STRUCTURES
					|---------------------------------
					*/

					$structures      = CourseStructureModel::getCourseStructures('op', $courseInstance->id, $section_id);
					$first_structure = $structures->first();
					$sid             = $first_structure->course_structure_id ?? null;

					if (!$first_structure) {

							$courseTemplate = DB::table('adm_tran_course_template')
									->where('course_template_header_id', $request->course_template_header_id)
									->first();

							$debug['step_9_course_template'] = $courseTemplate ? [
									'status'             => 'success',
									'course_template_id' => $courseTemplate->course_template_id,
							] : [
									'status'  => 'failed',
									'message' => 'No course template found for header id ' . $request->course_template_header_id,
							];

							if (!$courseTemplate) {
									DB::rollback();
									return response()->json(['success' => false, 'debug' => $debug], 500);
							}

							$sid = CourseStructureModel::insertGetId([
									'course_id'                  => $courseInstance->id,
									'course_template_id'         => $courseTemplate->course_template_id,
									'parent_course_structure_id' => 0,
									'section_id'                 => $section_id,
									'title'                      => 'Module 1',
									'is_active'                  => 'y',
									'created_by'                 => $student->id,
									'created_at'                 => now(),
							]);

							$debug['step_9_course_structures'] = [
									'status'             => $sid ? 'success' : 'failed',
									'total_structures'   => $sid ? 1 : 0,
									'first_structure_id' => $sid,
									'source'             => 'default_created',
							];

					} else {

							$debug['step_9_course_structures'] = [
									'status'             => 'success',
									'total_structures'   => count($structures),
									'first_structure_id' => $sid,
									'source'             => 'existing',
							];
					}

					if (!$sid) {
							DB::rollback();
							return response()->json(['success' => false, 'debug' => $debug], 500);
					}

					/*
					|---------------------------------
					| ADD CONTENT
					|---------------------------------
					*/

					if ($request->media_type_id) {

							$course_content_id = CourseContentModel::insertGetId([
									'media_type_id' => $request->media_type_id,
									'media_title'   => $request->media_title,
									'media_content' => $request->media_content,
									'created_by'    => $student->id
							]);

							CourseStructureContentSessionModel::insert([
									'course_structure_id' => $sid,
									'course_content_id'   => $course_content_id,
									'term_id'             => $courseInstance->term_id,
									'created_by'          => $student->id
							]);

							$debug['step_10_content'] = [
									'status'            => 'success',
									'course_content_id' => $course_content_id,
									'structure_id'      => $sid,
							];

					} else {
							$debug['step_10_content'] = [
									'status' => 'skipped',
									'reason' => 'No media_type_id provided',
							];
					}

					/*
					|---------------------------------
					| ENROLL STUDENT IN COURSE
					|---------------------------------
					*/

					$alreadyEnrolled = DB::table('adm_tran_course_student')
							->where('course_id', $courseInstance->id)
							->where('user_id', $student->id)
							->exists();

					if ($alreadyEnrolled) {

							$debug['step_11_assign_student'] = [
									'status'  => 'skipped',
									'message' => 'Student already enrolled in this course',
							];

					} else {

							DB::table('adm_tran_course_student')->insert([
									'course_id'             => $courseInstance->id,
									'section_id'            => $section_id,
									'university_program_id' => $university_program_id,
									'user_id'               => $student->id,
									'term_id'               => $term_id,
									'client_id'             => $client_id,
									'created_by'            => $student->id,
									'created_at'            => now(),
							]);

							$debug['step_11_assign_student'] = [
									'status'     => 'success',
									'student_id' => $student->id,
									'course_id'  => $courseInstance->id,
							];
					}

					$logInfo = [
							'referral_id' => $student->id,
							'ip'          => $request->ip(),
							'user_agent'  => $request->userAgent(),
					];

					ActivityLog::create_activity_logAPI('create', 'CourseEnrollment', $logInfo);

					DB::commit();

					return response()->json([
							'success' => true,
							'message' => 'Course, content and student created successfully',
							'data'    => [
									'course_id'   => $courseInstance->id,
									'course_name' => $courseInstance->title,
									'course_code' => $courseInstance->course_code,
									'student_id'  => $student->id,
									'full_name'   => $student->full_name,
									'email'       => $student->email,
									'section_id'  => $section_id,
									'term_id'     => $term_id,
							],
							'debug' => $debug
					]);

			} catch (\Exception $e) {

					DB::rollback();

					return response()->json([
							'success' => false,
							'message' => $e->getMessage(),
							'line'    => $e->getLine(),
							'file'    => $e->getFile(),
							'debug'   => $debug ?? []
					], 500);
			}
	}

}