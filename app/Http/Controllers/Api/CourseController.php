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
	public function createFullCourseAPI(Request $request)
  {
    if(!$this->validateClient($this->client)){
        return $this->sendError('Invalid Client ID or Secret',401);
    }

    DB::beginTransaction();

    try{

        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'course_code' => 'required',
            'academic_struct_id' => 'required',
            'course_template_header_id' => 'required',
            'section_create_methode' => 'required',
            'university_program_id' => 'required',
            'program_ids' => 'required|array',
            'term_id' => 'required',
            'media_type_id' => 'required',
            'media_title' => 'required',

            // student fields
            'student_fname' => 'required',
            'student_lname' => 'required',
            'student_email' => 'required|email',
            'student_username' => 'required',
            'student_password' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError($validator->errors()->first(),422);
        }

        $user = Auth::user();

        /*
        ---------------------------------------
        1️⃣ CREATE COURSE MASTER
        ---------------------------------------
        */

        $course = new MstCourse();

        $course->client_id = $user->client_id;
        $course->title = $request->title;
        $course->name = $request->title;
        $course->course_name = $request->title;
        $course->course_code = $request->course_code;

        $course->academic_struct_id = $request->academic_struct_id;
        $course->course_template_header_id = $request->course_template_header_id;
        $course->section_create_methode = $request->section_create_methode;

        $course->course_type_id = $request->course_type_id;
        $course->course_category_id = $request->course_category_id;
        $course->award_id = $request->award_id;
        $course->department_id = $request->department_id;

        $course->featured = $request->has('featured') ? 1 : 0;

        $course->l = $request->Periods_per_week_L;
        $course->t = $request->Periods_per_week_T;
        $course->p = $request->Periods_per_week_P;

        $course->save();

        ActivityLog::create_activity_log('create','Course Master',$course->mst_courses_id);

        /*
        ---------------------------------------
        2️⃣ ASSIGN PROGRAM
        ---------------------------------------
        */

        $upc_id = UniversityProgramCourseModel::insertGetId([
            'mst_courses_id' => $course->mst_courses_id,
            'university_program_id' => $request->university_program_id,
            'client_id' => $user->client_id,
            'created_by' => $user->id
        ]);

        /*
        ---------------------------------------
        3️⃣ ASSIGN SEMESTERS
        ---------------------------------------
        */

        foreach($request->program_ids as $program_id){

            UniversityProgramCourseSemesterModel::insert([
                'university_program_course_id' => $upc_id,
                'program_id' => $program_id,
                'client_id' => $user->client_id,
                'created_by' => $user->id
            ]);
        }

        /*
        ---------------------------------------
        4️⃣ TERM PROGRAM INSERT
        ---------------------------------------
        */

        $rand_number = time().rand(100,999);

        $termInsert = [];

        foreach($request->program_ids as $program_id){

            $termInsert[] = [
                'term_id' => $request->term_id,
                'university_program_id' => $request->university_program_id,
                'program_id' => $program_id,
                'client_id' => $user->client_id,
                'created_by' => $user->id,
                'rand_number' => $rand_number
            ];
        }

        TermUpProgramSemesterModel::insert($termInsert);

        /*
        ---------------------------------------
        5️⃣ CALL STORED PROCEDURE
        ---------------------------------------
        */

        DB::select("CALL termCreateActiveCourse(?,?)",[
            $request->term_id,
            $rand_number
        ]);

        /*
        ---------------------------------------
        6️⃣ FETCH COURSE INSTANCE
        ---------------------------------------
        */

        $courseInstance = DB::table('courses')
            ->where('mst_courses_id',$course->mst_courses_id)
            ->where('term_id',$request->term_id)
            ->first();

        if(!$courseInstance){
            throw new Exception("Course instance not created");
        }

        /*
        ---------------------------------------
        7️⃣ GET COURSE STRUCTURE
        ---------------------------------------
        */

        $parentChildAccount = CommonModel::childAccountStructure(
            $user->last_login_auth_struct
        );

        $sections_list = SectionModel::courseSection(
            $courseInstance->id,
            null,
            $parentChildAccount
        );

        $section_id = null;

        if(count($sections_list)>0 && $courseInstance->contain_seperation == 'n'){
            $section_id = $sections_list[0]->section_id;
        }

        $structures = CourseStructureModel::getCourseStructures(
            'op',
            $courseInstance->id,
            $section_id
        );

        $leafStructure = collect($structures)
            ->where('is_leaf_node','y')
            ->first();

        if(!$leafStructure){
            throw new Exception("No leaf structure found");
        }

        $sid = $leafStructure->course_structure_id;

        /*
        ---------------------------------------
        8️⃣ CREATE COURSE CONTENT
        ---------------------------------------
        */

        $media_content = $request->media_content ?? $request->media_content_url;

        $course_content_id = CourseContentModel::insertGetId([
            'media_type_id' => $request->media_type_id,
            'media_title' => $request->media_title,
            'media_content' => $media_content,
            'created_by' => $user->id
        ]);

        $session_id = CourseStructureContentSessionModel::insertGetId([
            'course_structure_id' => $sid,
            'course_content_id' => $course_content_id,
            'term_id' => $courseInstance->term_id,
            'created_by' => $user->id
        ]);

        CourseStructureContentSessionModel::updateFirstContent($session_id);

        /*
        ---------------------------------------
        9️⃣ CREATE STUDENT USER
        ---------------------------------------
        */

        if(User::where('email',$request->student_email)->exists()){
            throw new Exception('Student email already exists');
        }

        if(User::where('username',$request->student_username)->exists()){
            throw new Exception('Student username already exists');
        }

        $academic_group_id = DB::table('adm_tran_academic_struct')
            ->where('academic_struct_id',$request->academic_struct_id)
            ->value('academic_group_id');

        $role = DB::table('roles')
            ->where('client_id',$user->client_id)
            ->where('is_dafult_student_role','y')
            ->first();

        $student = User::create([

            'fname' => $request->student_fname,
            'lname' => $request->student_lname,
            'full_name' => trim($request->student_fname.' '.$request->student_lname),

            'email' => $request->student_email,
            'username' => $request->student_username,

            'password' => Hash::make($request->student_password),

            'client_id' => $user->client_id,
            'user_type' => 's',

            'academic_struct_id' => $request->academic_struct_id,
            'last_login_auth_struct' => $request->academic_struct_id,
            'academic_group_id' => $academic_group_id,

            'role' => $role->id ?? null,
            'last_login_role' => $role->name ?? null,

            'status' => 1,
            'verified' => 1,
            'braintree_id' => 1,
            'created_at' => now()
        ]);

        /*
        |--------------------------------------------------------------------------
        | 🔟 ASSIGN STUDENT TO COURSE
        |--------------------------------------------------------------------------
        */

        $term_id = ProgramStudentModel::where([
            'user_id' => $student->id,
            'is_active' => 'y',
            'client_id' => $user->client_id
        ])->value('term_id');

        /*
        If student not yet mapped in ProgramStudentModel,
        fallback to request term
        */
        if(!$term_id){
            $term_id = $request->term_id;
        }

        $courseStudent = CourseStudentModel::create([
            'course_id' => $courseInstance->id,
            'section_id' => $section_id,
            'university_program_id' => $request->university_program_id ?? null,
            'user_id' => $student->id,
            'term_id' => $term_id,
            'client_id' => $user->client_id,
            'created_by' => $user->id
        ]);

        ActivityLog::create_activity_log(
            'create',
            'Active Course Student',
            $courseStudent->course_student_id
        );

        DB::commit();

        return $this->sendResponse([
            'course_master_id' => $course->mst_courses_id,
            'course_id' => $courseInstance->id,
            'structure_id' => $sid,
            'content_session_id' => $session_id,
            'student_id' => $student->id
        ],'Course created, content added and student created','object');

    }
    catch(Exception $e){

        DB::rollBack();

        return $this->sendError($e->getMessage(),500);
    }
  }

}