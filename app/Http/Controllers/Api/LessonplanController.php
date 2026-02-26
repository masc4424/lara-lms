<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use Hash;
use App\StudentExaminationModel;
use App\RoutineModel;
use App\Models\ActivityLog;
use App\Models\Api\LessonPlanModel;
use App\Models\Api\RoutineLessonPlanSession;
use App\Models\Api\LessonPlanReason;
use App\Models\Api\ExaminationModel;
use App\Models\Api\CourseModel;
use App\Models\TeacherLessonPlanCourseSession;

class LessonplanController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function getLessonPlansByClass(Request $request)
  {
    try {
			$validator = Validator::make($request->all(), [
				'classId' => 'required'
			]);

			if ($validator->fails()) {
				return $this->sendError('Invalid Input', 403);
			}
			$classId = $request->get('classId');
      $getAllLessonPlan = LessonPlanModel::getSingleLessonPlanByRoutineId(Auth::User()->id,$classId);
      return $this->sendResponse($getAllLessonPlan,'');
    } catch (Exception $e) {
        return $this->sendError('Forbidden', 403);
    }
  }

	public function getAllLessonPlans(Request $request)
	{
    try {
			$validator = Validator::make($request->all(), [
				'courseId' => 'required'
			]);

			if ($validator->fails()) {
				return $this->sendError('Invalid Input', 403);
			}
			$courseId = $request->get('courseId');
      $course = CourseModel::find($courseId);
      if(empty($course)) {
        return $this->sendError('Invalid Course ID', 403);
      }
      $getAllLessonPlan = LessonPlanModel::getAllLessonPlans(Auth::User()->id,$course->mst_courses_id,$courseId);
      return $this->sendResponse($getAllLessonPlan,'','object');
    } catch (Exception $e) {
        return $this->sendError('Forbidden', 403);
    }
	}

	public function addLessonPlan(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			// ------------------------------------------------------------
      // 1. Basic validation
      // ------------------------------------------------------------
      $validator = Validator::make($request->all(), [
          'lessonPlanCourseSessionId' => 'required|integer',
          'classId' => 'required|integer',
          'unitIds' => 'array', // validated later conditionally
      ]);

      if ($validator->fails()) {
          return $this->sendError('Invalid Input', 403);
      }

      $clientId = Auth::user()->client_id;

      // ------------------------------------------------------------
      // 2. Check lesson plan + class existence
      // ------------------------------------------------------------
      $hasLessonPlan = TeacherLessonPlanCourseSession::from('adm_tran_teacher_lesson_plan_course_session as tlpcs')
          ->join('adm_tran_lesson_plan as lp', 'lp.lesson_plan_id', '=', 'tlpcs.lesson_plan_id')
          ->where('tlpcs.client_id', $clientId)
          ->where('tlpcs.teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
          ->exists();

      $hasClass = RoutineModel::where('client_id', $clientId)
          ->where('routine_id', $request->classId)
          ->exists();

      if (!$hasLessonPlan || !$hasClass) {
          return $this->sendError('Invalid Lesson Plan ID or Class ID', 403);
      }

      // ------------------------------------------------------------
      // 3. Count units under this lesion plan
      // ------------------------------------------------------------
      $unitsCount = DB::table('adm_tran_lesson_plan_units as lpu')
          ->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpcs.lesson_plan_id', '=', 'lpu.lesson_plan_id')
          ->where('tlpcs.teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
          ->count();

      // ------------------------------------------------------------
      // 4. Conditional validation - unitIds required if units exist
      // ------------------------------------------------------------
      $rules = [];
      if ($unitsCount > 0) {
          $rules['unitIds'] = 'required|array|min:1';
      }

      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
          return $this->sendError('unitIds is required', 403);
      }

      // ------------------------------------------------------------
      // 5. Insert Multiple Rows in RoutineLessonPlanSession
      // ------------------------------------------------------------
      $insertRows = [];

      if ($unitsCount > 0) {

          $routineLessonPlanSession = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
					                                              ->whereIn('lesson_plan_units_id', $request->unitIds)
                                                        ->where(function ($q) use($request) {
                                                          $q->where('partial_status', 'c')
                                                            ->orWhere('routine_id', $request->classId);
                                                        })
                                                        ->exists();
          if($routineLessonPlanSession)
          {
            return $this->sendError('Lesson Plan Units are already added.', 400); 
          }

          foreach ($request->unitIds as $unitId) {
              $insertRows[] = [
                  'client_id'                             => $clientId,
                  'routine_id'                            => $request->classId,
                  'teacher_lesson_plan_course_session_id' => $request->lessonPlanCourseSessionId,
                  'lesson_plan_units_id'                  => $unitId,
                  'created_by'                            => Auth::id()
              ];
          }
      } else {
        $routineLessonPlanSession = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
                                                            ->where(function ($q) use($request) {
                                                              $q->where('is_complete', 'c')
                                                                ->orWhere('routine_id', $request->classId);
                                                            })
                                                            ->exists();
        if($routineLessonPlanSession)
        {
          return $this->sendError('Lesson Plan is already added', 400); 
        }
        // If no units exist, insert only one row (without unit id)
        $insertRows[] = [
            'client_id'                             => $clientId,
            'routine_id'                            => $request->classId,
            'teacher_lesson_plan_course_session_id' => $request->lessonPlanCourseSessionId,
            'lesson_plan_units_id'                  => null,
            'created_by'                            => Auth::id()
        ];
      }

      $saved = RoutineLessonPlanSession::insert($insertRows);

      if ($saved) {
        /*Activity Log Start*/
        $logInfo['referral_id'] = Auth::user()->id;
        $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
        $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
        ActivityLog::create_activity_logAPI('insert', 'Lesson Plan', $logInfo);
        /*Activity Log End*/
        return $this->sendResponse('','', 'array');
      } else {
        return $this->sendError('Something went wrong', 403);
      }
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function removeLessonPlan(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'lessonPlanCourseSessionId' => 'required',
				'classId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $classDetails = RoutineModel::find($request->classId);
        $targetDateTime = new \DateTime("$classDetails->date $classDetails->start_time");
        // Get the current datetime
        $currentDateTime = new \DateTime();
        if($currentDateTime > $targetDateTime)
        {
          return $this->sendError('You cannot delete this Lesson Plan.Class already started.', 403);
        }

				$lessonplan = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
            ->where('routine_id', $request->classId);

				if ($lessonplan->delete()) {
          /*Activity Log Start*/
          $logInfo['referral_id'] = Auth::user()->id;
          $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
          $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
          ActivityLog::create_activity_logAPI('delete', 'Lesson Plan', $logInfo);
          /*Activity Log End*/
					return $this->sendResponse('','', 'array');
				} else {
						return $this->sendError('Forbidden', 403);
				}
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function markCompleteLessonPlan(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'lessonPlanCourseSessionId' => 'required',
				'classId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $clientId = Auth::user()->client_id;
        // ------------------------------------------------------------
        // 2. Check lesson plan + class existence
        // ------------------------------------------------------------
        $hasLessonPlan = TeacherLessonPlanCourseSession::from('adm_tran_teacher_lesson_plan_course_session as tlpcs')
            ->join('adm_tran_lesson_plan as lp', 'lp.lesson_plan_id', '=', 'tlpcs.lesson_plan_id')
            ->where('tlpcs.client_id', $clientId)
            ->where('tlpcs.teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
            ->exists();

        $hasClass = RoutineModel::where('client_id', $clientId)
            ->where('routine_id', $request->classId)
            ->exists();

        if (!$hasLessonPlan || !$hasClass) {
            return $this->sendError('Invalid Lesson Plan ID or Class ID', 403);
        }

				$lessonplan = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
            ->where('routine_id', $request->classId)
            ->where('is_complete','c');

				if ($lessonplan->count() > 0) {
					return $this->sendError('Lesson Plan is already marked as complete', 400);
				}

        $update_data = [
          'partial_status' => 'c',
          'is_complete' => 'c',
          'updated_by' => Auth::user()->id
        ];

        $update = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
            ->where('routine_id', $request->classId)->update($update_data);


				if ($update) {
          /*Activity Log Start*/
          $logInfo['referral_id'] = Auth::user()->id;
          $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
          $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
          ActivityLog::create_activity_logAPI('Mark Complete', 'Lesson Plan', $logInfo);
          /*Activity Log End*/
					return $this->sendResponse('','', 'array');
				} else {
					return $this->sendError('Forbidden', 403);
				}
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

	public function markIncompleteLessonPlan(Request $request)
	{
    if (!$this->validateClient($this->client)) {
      return $this->sendError('Invalid Client ID or Secret', 401);
    }

    try {
			$validator = Validator::make($request->all(), [
					'lessonPlanCourseSessionId' => 'required',
					'classId' => 'required',
          'unitIds' => 'array', // validated later conditionally
					'incompleteReason' => 'required',
			]);

			if ($validator->fails()) {
					return $this->sendError('Invalid Input', 403);
			}

      $clientId = Auth::user()->client_id;
      // ------------------------------------------------------------
      // 2. Check lesson plan + class existence
      // ------------------------------------------------------------
      $hasLessonPlan = TeacherLessonPlanCourseSession::from('adm_tran_teacher_lesson_plan_course_session as tlpcs')
          ->join('adm_tran_lesson_plan as lp', 'lp.lesson_plan_id', '=', 'tlpcs.lesson_plan_id')
          ->where('tlpcs.client_id', $clientId)
          ->where('tlpcs.teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
          ->exists();

      $hasClass = RoutineModel::where('client_id', $clientId)
          ->where('routine_id', $request->classId)
          ->exists();

      if (!$hasLessonPlan || !$hasClass) {
          return $this->sendError('Invalid Lesson Plan ID or Class ID', 403);
      }

      // ------------------------------------------------------------
      // 3. Count units under this lesion plan
      // ------------------------------------------------------------
      $unitsCount = DB::table('adm_tran_lesson_plan_units as lpu')
          ->join('adm_tran_teacher_lesson_plan_course_session as tlpcs', 'tlpcs.lesson_plan_id', '=', 'lpu.lesson_plan_id')
          ->where('tlpcs.teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
          ->count();

      // ------------------------------------------------------------
      // 4. Conditional validation - unitIds required if units exist
      // ------------------------------------------------------------
      $rules = [];
      if ($unitsCount > 0) {
          $rules['unitIds'] = 'required|array|min:1';
      }

      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
          return $this->sendError('unitIds is required', 403);
      }

      $update = 0;

      if ($unitsCount > 0) {
        $routineLessonPlanSession = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
					                                              ->whereIn('lesson_plan_units_id', $request->unitIds)
                                                        ->where('partial_status','c')
                                                        ->exists();
        if($routineLessonPlanSession) {
          return $this->sendError('Lesson plan is already in a complete state', 400);
        } else {
          $update_data = [
            'partial_status' => 'c',
            'updated_by' => Auth::user()->id
          ];
          $update = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
					                                              ->whereIn('lesson_plan_units_id', $request->unitIds)
                                                        ->where('routine_id', $request->classId)
                                                        ->update($update_data);
        }
      } else {
        $update_data = [
          'is_complete' => 'p',
          'updated_by' => Auth::user()->id
        ];
        $update = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanCourseSessionId)
                                                        ->where('routine_id', $request->classId)
                                                        ->update($update_data);
      }

      if($update)
      {
        // $reason = new LessonPlanReason();
        // $reason->routine_lesson_plan_session_id = $lessonplan->routine_lesson_plan_session_id;
        // $reason->reason = $request->input('incompleteReason');
        // $reason->client_id = Auth::user()->client_id;
        // $reason->created_by = Auth::id();
        // $reason->save();
        /* Activity Log Start */
        $logInfo['referral_id'] = Auth::user()->id;
        $logInfo['ip'] = $request->has('ip') ? $request->ip() : null;
        $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent() : null;
        ActivityLog::create_activity_logAPI('Mark Incomplete', 'Lesson Plan', $logInfo);
        return $this->sendResponse('', '', 'array');
      }
      else
      {
        return $this->sendError('Update Failed', 500);
      }
    } catch (Exception $e) {
        return $this->sendError('Error: ' . $e->getMessage(), 500);
    }
	}

  public function getLessonPlanExamDetails(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    $validator = Validator::make($request->all(), [
      'examId' => 'required',
      'examinationLessonPlanId' => 'required',
      'classId' => 'required',
    ]);
    if($validator->fails()) 
    {
      return $this->sendError('Invalid Input', 403);
    }
    else
    {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

      $examId = $request->get('examId');
      $examinationLessonPlanId = $request->get('examinationLessonPlanId');
      $classId = $request->get('classId');
      $routineLessonPlanSession = RoutineLessonPlanSession::join('adm_tran_routine as r', 'r.routine_id','adm_mst_routine_lesson_plan_session.routine_id')->where('adm_mst_routine_lesson_plan_session.routine_id',$classId)->whereNotNull('r.course_id')->first(['adm_mst_routine_lesson_plan_session.*','r.course_id']);
      if(!$routineLessonPlanSession) {
        return $this->sendResponse($this->data,'', 'object');
      }
      $teacherLessonPlanCourseSessionId = $routineLessonPlanSession->teacher_lesson_plan_course_session_id;
      $courseId = $routineLessonPlanSession->course_id;
      $getAllLessonPlan = LessonPlanModel::getLessonPlanReviewDetails($userType,$examinationLessonPlanId,$teacherLessonPlanCourseSessionId,$courseId);
      if(!$getAllLessonPlan) {
        $getAllLessonPlan = LessonPlanModel::getLessonPlanReviewDetails($userType,$examinationLessonPlanId,$teacherLessonPlanCourseSessionId,$courseId,'LEFT JOIN');
      }
      return $this->sendResponse($getAllLessonPlan,'', 'object');
    }
  }

	public function startLessonQuizOrAssignment(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    $validator = Validator::make($request->all(), [
      'examId' => 'required',
      'examinationLessonPlanId' => 'required',
      'classId' => 'required',
    ]);
    if($validator->fails()) 
    {
      return $this->sendError('Invalid Input', 403);
    }
    else
    {
      $examId = $request->get('examId');
      $examinationLessonPlanId = $request->get('examinationLessonPlanId');
      $classId = $request->get('classId');
      $examinationLessonPlan = DB::table('adm_mst_examination_lesson_plan')->where('examination_lesson_plan_id',$examinationLessonPlanId)->where('examination_id',$examId)->first();
      $routineLessonPlanSession = RoutineLessonPlanSession::join('adm_tran_routine as r', 'r.routine_id','adm_mst_routine_lesson_plan_session.routine_id')->where('adm_mst_routine_lesson_plan_session.routine_id',$classId)->whereNotNull('r.course_id')->first(['adm_mst_routine_lesson_plan_session.*','r.course_id']);
      if (!$routineLessonPlanSession || !$examinationLessonPlan) {
        return $this->sendError('Invalid Input', 403);
      }
      $routineLessonPlanSessionId = $routineLessonPlanSession->routine_lesson_plan_session_id;
      $examType = $examinationLessonPlan->exam_type;
      $examTypeName = $examType=='q' ? 'Quiz' : 'Assignment';
      $responseMsg = $examTypeName.' assigned to all students successfully';
      DB::select('CALL lessonplan_routine_assign_teacher_student(?, ?, ?)', [$routineLessonPlanSessionId, $examType, $examId]);
      return $this->sendResponse($this->data, $responseMsg, 'object');
    }
	}

  public function getLessonPlanExamStudents(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    $validator = Validator::make($request->all(), [
      'examId' => 'required',
      'examinationLessonPlanId' => 'required',
      'classId' => 'required',
    ]);
    if($validator->fails()) 
    {
      return $this->sendError('Invalid Input', 403);
    }
    else
    {
      $examId = $request->get('examId');
      $examinationLessonPlanId = $request->get('examinationLessonPlanId');
      $classId = $request->get('classId');
      $routineLessonPlanSession = RoutineLessonPlanSession::join('adm_tran_routine as r', 'r.routine_id','adm_mst_routine_lesson_plan_session.routine_id')->where('adm_mst_routine_lesson_plan_session.routine_id',$classId)->whereNotNull('r.course_id')->first(['adm_mst_routine_lesson_plan_session.*','r.course_id']);
      if(!$routineLessonPlanSession) {
        return $this->sendResponse($this->data,'', 'object');
      }
      $routineLessonPlanSessionId = $routineLessonPlanSession->routine_lesson_plan_session_id;
      $lessonPlanExamStudents = LessonPlanModel::getLessonPlanExamStudents($examinationLessonPlanId,$routineLessonPlanSessionId);
      return $this->sendResponse($lessonPlanExamStudents,'', 'object');
    }
  }

}