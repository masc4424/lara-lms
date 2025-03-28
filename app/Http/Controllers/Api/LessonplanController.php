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
use App\Models\ActivityLog;
use App\Models\Api\RoutineLessonPlanSession;
use App\Models\Api\LessonPlanReason;
use App\Models\Api\ExaminationModel;

class LessonplanController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}


	// public function getAllLessonPlans(Request $request)
	// {
  //   try {
	// 		$validator = Validator::make($request->all(), [
	// 			'courseId' => 'nullable|integer|exists:adm_mst_courses,mst_courses_id'
	// 		]);

	// 		if ($validator->fails()) {
	// 			return $this->sendError('Invalid Input', 403);
	// 		}

	// 		$courseId = $request->get('courseId');

	// 		$lessonPlans = DB::table('adm_tran_teacher_lesson_plan_course as tlpc')
	// 			->join('adm_mst_courses as mst_courses', 'mst_courses.mst_courses_id', '=', 'tlpc.mst_courses_id')
	// 			->join('courses', 'courses.mst_courses_id', '=', 'mst_courses.mst_courses_id')
	// 			->join('adm_tran_teacher_lesson_plan_course_session as cs', 'tlpc.teacher_lesson_plan_course_id', '=', 'cs.teacher_lesson_plan_course_id')
	// 			->join('adm_tran_lesson_plan as lp', 'cs.lesson_plan_id', '=', 'lp.lesson_plan_id')
	// 			->when($courseId, function ($query) use ($courseId) {
	// 					return $query->where('tlpc.mst_courses_id', $courseId);
	// 			})
	// 			->select(
	// 					'lp.lesson_plan_id',
	// 					'lp.module_title as title',
	// 					'lp.learning_outcome as learningOutcomes'
	// 			)
	// 			->get();

	// 		$classOutcomes = DB::table('adm_tran_lesson_plan_cos as lp_cos')
	// 			->join('adm_mst_co as amc', 'lp_cos.co_id', '=', 'amc.co_id')
	// 			->select(
	// 					'lp_cos.lesson_plan_id',
	// 					'amc.co_id as id',
	// 					'amc.name as titles',
	// 					'amc.description as description'
	// 			)
	// 			->get();

	// 		$bloomsTaxonomyLevels = DB::table('adm_tran_lesson_plan_blooms_taxonomy as lp_btl')
	// 			->join('adm_mst_blooms_taxonomy_level as btl', 'lp_btl.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
	// 			->select(
	// 					'lp_btl.lesson_plan_id',
	// 					'btl.blooms_taxonomy_level_id as id',
	// 					'btl.name'
	// 			)
	// 			->get();

	// 		$units = DB::table('adm_tran_lesson_plan_units as atlp')
	// 			->join('adm_tran_lesson_plan_blooms_taxonomy as atlpbt', 'atlp.lesson_plan_units_id', '=', 'atlpbt.lesson_plan_units_id')
	// 			->join('adm_mst_blooms_taxonomy_level as btl', 'atlpbt.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
	// 			->select(
	// 					'atlp.lesson_plan_id',
	// 					'atlp.lesson_plan_units_id',
	// 					'atlp.unit_title as unitTitle',
	// 					'atlp.learning_outcome as unitLearningOutcomes',
	// 					'btl.blooms_taxonomy_level_id as id',
	// 					'btl.name'
	// 			)
	// 			->get();

  //       $formattedLessonPlans = [];

  //       foreach ($lessonPlansQuery as $lesson) {
	// 				$lessonClassOutcomes = [];
	// 				foreach ($classOutcomes as $outcome) {
	// 					if ($outcome->lesson_plan_id == $lesson->lesson_plan_id) {
	// 						$lessonClassOutcomes[] = [
	// 							'id' => $outcome->id,
	// 							'titles' => $outcome->titles,
	// 							'description' => $outcome->description
	// 						];
	// 					}
	// 				}

	// 				$lessonBloomsTaxonomyLevels = [];
	// 				foreach ($bloomsTaxonomyLevels as $bloomLevel) {
	// 					if ($bloomLevel->lesson_plan_id == $lesson->lesson_plan_id) {
	// 						$lessonBloomsTaxonomyLevels[] = [
	// 							'id' => $bloomLevel->id,
	// 							'title' => $bloomLevel->name
	// 						];
	// 					}
	// 				}

	// 				$lessonUnits = [];
	// 				$processedUnitIds = [];
	// 				foreach ($units as $unit) {
	// 					if ($unit->lesson_plan_id == $lesson->lesson_plan_id) {								
	// 						$unitBloomLevels = [];
	// 						foreach ($units as $bloomUnit) {
	// 							if ($bloomUnit->lesson_plan_id == $lesson->lesson_plan_id && 
	// 								$bloomUnit->lesson_plan_units_id == $unit->lesson_plan_units_id) {
	// 								$unitBloomLevels[] = [
	// 									'id' => $bloomUnit->id,
	// 									'title' => $bloomUnit->name
	// 								];
	// 							}
	// 						}

	// 						$lessonUnits[] = [
	// 							'unitTitle' => $unit->unitTitle,
	// 							'unitLearingOutcomes' => $unit->unitLearningOutcomes,
	// 							'bloomsTaxonomyLevels' => $unitBloomLevels
	// 						];

	// 						$processedUnitIds[] = $unit->lesson_plan_units_id;	
	// 					}
	// 				}

	// 				$formattedLessonPlans[] = [
	// 					'lessonPlanId' => $lesson->lesson_plan_id,
	// 					'details' => [
	// 						'title' => $lesson->title,
	// 						'learningOutcomes' => $lesson->learningOutcomes,
	// 						'classOutcomes' => $lessonClassOutcomes,
	// 						'bloomsTaxonomyLevels' => $lessonBloomsTaxonomyLevels,
	// 						'units' => $lessonUnits
	// 					]
	// 				];
  //       }

  //       return $this->sendResponse($formattedLessonPlans, 'Lesson plans retrieved successfully.');

  //   } catch (Exception $e) {
  //       return $this->sendError('Forbidden', 403);
  //   }
	// }

	public function addLessonPlan(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'lessonPlanId' => 'required',
				'classId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$existingLessonPlan = RoutineLessonPlanSession::where('routine_id', $request->classId)
					->where('teacher_lesson_plan_course_session_id', $request->lessonPlanId)
					->where('partial_status', 'c')
					->first();

				if ($existingLessonPlan) { 
						return $this->sendError('This lesson plan is already added to this routine', 400); 
				} else {
					$lessonplan = new RoutineLessonPlanSession();
					$lessonplan->teacher_lesson_plan_course_session_id = $request->lessonPlanId;
					$lessonplan->routine_id = $request->classId;
					$lessonplan->client_id = Auth::user()->client_id;
					$lessonplan->created_by = Auth::id();
				}

				if ($lessonplan->save()) {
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
				'lessonPlanId' => 'required',
				'classId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$lessonplan = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanId)
            ->where('routine_id', $request->classId)
            ->first();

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
				'lessonPlanId' => 'required',
				'classId' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$lessonplan = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanId)
            ->where('routine_id', $request->classId)
            ->first();

				if ($lessonplan->partial_status === 'c') {
					return $this->sendError('Lesson Plan is already marked as complete', 400);
				}

				$lessonplan->partial_status = 'c';
				$lessonplan->updated_by = Auth::id();

				if ($lessonplan->save()) {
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
					'lessonPlanId' => 'required',
					'classId' => 'required',
					'incompleteReason' => 'required',
			]);

			if ($validator->fails()) {
					return $this->sendError('Invalid Input', 403);
			}

			$lessonplan = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $request->lessonPlanId)
					->where('routine_id', $request->classId)
					->first();

			if ($lessonplan->partial_status !== 'c') {
				$lessonplan->partial_status = 'p';
				$lessonplan->updated_by = Auth::id();

				if ($lessonplan->save()) {
						$reason = new LessonPlanReason();
						$reason->routine_lesson_plan_session_id = $lessonplan->routine_lesson_plan_session_id;
						$reason->reason = $request->input('incompleteReason');
						$reason->client_id = Auth::user()->client_id;
						$reason->created_by = Auth::id();
						$reason->save();

						/* Activity Log Start */
						$logInfo['referral_id'] = Auth::user()->id;
						$logInfo['ip'] = $request->has('ip') ? $request->ip() : null;
						$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent() : null;
						ActivityLog::create_activity_logAPI('Mark Incomplete', 'Lesson Plan', $logInfo);
						/* Activity Log End */

						return $this->sendResponse('', '', 'array');
				} else {
						return $this->sendError('Update Failed', 500);
				}
			} else {
      		return $this->sendError('Lesson plan is already in a complete state', 400);
				}
    } catch (Exception $e) {
        return $this->sendError('Error: ' . $e->getMessage(), 500);
    }
	}

	public function startLessonQuiz(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$clientId = Auth::User()->client_id;
			$studentId = Auth::User()->id;
			$examId = $request->examId;
			ExaminationModel::reinitialize_exam($clientId,$studentId,$examId);
			ExaminationModel::init_student_exam($studentId,$examId);
			$examDetails = ExaminationModel::get_student_examination($studentId,$examId);
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questions = ExaminationModel::prepare_examination_questions($studentId,$examDetails->assign_exam_student_id);
				//return $this->sendResponse($questions,'', 'array');
				$current_datetime = date('Y-m-d H:i:s');
				// DB::table('adm_tran_assign_exam_student')->where('examination_id',$examId)->where('student_id',$studentId)->update(['start_time'=>$current_datetime]);
				$questionGroupLists = [];
				foreach($questionGroups as $questionGroup)
				{
					$questionLists = [];
					$totalQuestions = 0;
					foreach($questions as $question)
					{
						if($questionGroup->examination_configuration_details_id == $question->examination_configuration_details_id)
						{
							$questionOptions = [];
							$questionTotalOptions = 0;
							$questionMatchingOptions = [];
							$questionTotalMatchingOptions = 0;
							$correctAnswers = "";
							switch($question->question_type_id)
							{
								case 1:
								case 2:
									$correctOptions = []; 
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; 
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_id;
										}
										$questionOptions[] = array(
											'optionId' => (int)$question->$option_id,
											'optionValue' => $question->$option_value,
											'isCorrect' => ($question->$is_correct == 'on' ? 'true' : 'false')
										);
									}
									$questionTotalOptions = $question->maxoption; 
									$correctAnswers = implode(",",$correctOptions);
									break;
								case 3:
									for($i=1;$i<=$question->maxmatching;$i++)
									{
										$left_matching = 'left_matching_'.$i; $right_matching = 'right_matching_'.$i;
										$questionMatchingOptions[] = array(
											'leftMatching' => $question->$left_matching,
											'rightMatching' => $question->$right_matching,
										);
									}
									$correctOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_id;
										}
										$questionOptions[] = array(
											'optionId' => (int)$question->$option_id,
											'optionValue' => $question->$option_value,
											'isCorrect' => ($question->$is_correct == 'on' ? 'true' : 'false')
										);
									}
									$questionTotalMatchingOptions = $question->maxmatching; 
									$questionTotalOptions = $question->maxoption;
									$correctAnswers = implode(",",$correctOptions); 
									break;
								case 5:
									$correctOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = strip_tags($question->$option_value);
										}
									}
									$correctAnswers = implode(",",$correctOptions); 
									break;
								case 9:
								case 10:
									$correctOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_value;
										}
									}
									$correctAnswers = implode(",",$correctOptions); 
									break;
								case 7:
									$option_value = 'option_1';
									$correctAnswers = $question->$option_value;
									break;	
							}
							$questionLists[] = array(
								'studentExaminationId' => (int)$question->student_examination_id,
								'sequenceNumber' => (int)$question->sequence_number,
								'questionTypeId' => (int)$question->question_type_id,
								'questionType' => $question->question_type_name,
								'isGroupQuestion' =>  $question->is_group_question,
								'questionTitle' => $question->question_txt,
								'questionHint' => $question->question_hint_txt,
								'questionPositiveMarks' => $question->weightage,
								'questionNegetiveMarks' => $question->negative_marks,
								'questionTotalMatchingOptions' => (int)$questionTotalMatchingOptions,
								'questionMatchingOptions' => $questionMatchingOptions,
								'questionTotalOptions' => (int)$questionTotalOptions,
								'questionOptions' => $questionOptions,
								'correctAnswers' => $correctAnswers
							);
							$totalQuestions++;
						}
					}
					$questionGroupLists[] = array(
						'questionGroupId' => (int)$questionGroup->examination_configuration_details_id,
						'groupName' => $questionGroup->group_name,
						'groupDuration' => ($examDetails->exam_template_type=='st') ? $questionGroup->duration_in_minutes : NULL,
						'totalMarks' => $questionGroup->total_marks,
						'maxQuestionAttempt' => (int)$questionGroup->max_attempt_question,
						'totalQuestions'=> $totalQuestions,
						'questionLists' => $questionLists
					);
				}				
				if($examDetails->exam_type=='q') $examTypeName = 'Quiz';
				else if($examDetails->exam_type=='a') $examTypeName = 'Assignment';
				else $examTypeName = 'Exam';
				$this->data = [
					'examId' => (int)$examDetails->examination_id,
					'examStudentAssignedId' => (int)$examDetails->assign_exam_student_id,
					'examName' => $examDetails->exam_name,
					'examType' => $examDetails->exam_type,
					'examTypeName' => $examTypeName,
					'examMethod' => ($examDetails->exam_method == 'on' ? 'Online' : 'Offline'),
					'examStartTime' => $examDetails->start_time,
					'examEndTime' => $examDetails->end_at,
					'examTemplateType' => $examDetails->exam_template_type,
					'scheduleType' => $examDetails->schedule_type,
					'duration' => $examDetails->duration,
					'durationPending' => $examDetails->duration_pending,
					'examInstruction' => $examDetails->instruction,
					'totalMarks' => $examDetails->total_marks,
					'timeElapsed' => $examDetails->time_elapsed,
					'totalTimeElapsed' => $examDetails->total_time_elapsed,
					'resultPublishType' => $examDetails->result_publish_type,
					'resultProcessStatus' => $examDetails->result_process_status,
					'questionGroups' => $questionGroupLists
				];
			}
			/*Activity Log Start*/
			$logInfo['referral_id'] = Auth::user()->id;
			$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
			$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
			ActivityLog::create_activity_logAPI('Examination initialization', 'Exam', $logInfo);
			/*Activity Log End*/
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}