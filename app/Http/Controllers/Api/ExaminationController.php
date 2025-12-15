<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use Carbon\Carbon;

use DB;
use Validator;
use App\Models\Api\ExaminationModel;
use App\StudentExaminationModel;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;

class ExaminationController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getExaminations(Request $request)
	{
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);

			$programId = $request->has('programId') ? $request->get('programId') : NULL;
			$semesterId = $request->has('semesterId') ? $request->get('semesterId') : NULL;
			$termId = $request->has('termId') ? $request->get('termId') : NULL;
			$courseId = $request->has('courseId') ? $request->get('courseId') : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
      $isComplete = $request->has('isComplete') ? $request->get('isComplete') : NULL;
      $isForToday = $request->has('isForToday') ? $request->get('isForToday') : NULL;
      $examTypes = ['e'];
			$results = ExaminationModel::getExaminations($userId, $userType, $programId, $semesterId, $termId, $courseId, $examTypes, $page, $limit, $isComplete, $isForToday);
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['examLists'] as $result)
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
        if($userType == 's')
        {
          $this->data['examLists'][] = array(
            "examId" => (int)$result->examination_id,
            "examStudentAssignedId" => (int)$result->assign_exam_student_id,
            "examName" => $result->exam_name,
            "examType" => $result->exam_type,
            "examTypeName" => $examTypeName,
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
            'termName' => $result->term_name,
            'requirePhotoVerification' => $result->is_photo_verification_required=='y' ? true : false,
            'isAnswerUploadRequired' => ($result->answer_sheet == 'ue' ? false : true),
            'answerSheetUploadStartTime' => $result->upload_answer_sheet_start_time,
            'answerSheetUploadEndTime' => $result->upload_answer_sheet_end_time,
            'answerSheet' => ($result->all_question_one_file_upload ? ImageHelper::file_get_path('student_ans_files/' . $result->all_question_one_file_upload) : NULL),
            'answerSheetMimeType' => ($result->all_question_one_file_upload ? getMimeFromExtension($result->all_question_one_file_upload) : NULL),
          );
        }
        else
        {
          $this->data['examLists'][] = array(
            "examId" => (int)$result->examination_id,
            "examName" => $result->exam_name,
            //"checkPaperStatus" => $result->is_active,
            "examType" => $result->exam_type,
            "examTypeName" => $examTypeName,
            "courseName" => $result->course_name,
            "programName" => $result->program_name,
            "examStart"		=> $result->start_time,
            "examEnd"		=> $result->end_at,
            'examDuration' => $result->duration,
            'examFullMarks' => $result->total_marks,
            'examPassMarks' => $result->pass_marks,
            'examStatus' => $result->exam_status,
            'exam_method' =>$result->exam_method,
            'termName' => $result->term_name,
            'requirePhotoVerification' => false,
            'isAnswerUploadRequired' => false,
            'answerSheetUploadStartTime' => NULL,
            'answerSheetUploadEndTime' => NULL,
            'answerSheet' => NULL,
            'answerSheetMimeType' => NULL
          );
        }
				
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function initializeExamination(Request $request)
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

			$examId = $request->examId;
      $reAttempt = $request->has('reAttempt') ? $request->get('reAttempt') : 'false';
      $examinationLessonPlanId = $request->has('examinationLessonPlanId') ? $request->get('examinationLessonPlanId') : NULL;
			if($reAttempt=='true')
			{
				$clearData = ExaminationModel::clear_exam_records($clientId,$userId,$examId);
			}
			StudentExaminationModel::init_student_exam($userId,$examId);
      $examShortDetails = ExaminationModel::where('examination_id',$examId)->first();
      $examDetails = StudentExaminationModel::get_student_examination($userId, ['examination_id'=>$examId], $examShortDetails->exam_type,$examinationLessonPlanId)->first();
      
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questions = ExaminationModel::prepare_examination_questions($userId,$examDetails->assign_exam_student_id);
				$current_datetime = date('Y-m-d H:i:s');

        $start_time = $current_datetime;
        $duration_pending = $examDetails->duration_pending;
        $upload_answer_sheet_start_time = Carbon::parse($start_time)->addSeconds((int)$duration_pending)->format('Y-m-d H:i:s');
        $max_answer_sheet_upload_time = $examDetails->max_answer_sheet_upload_time ? $examDetails->max_answer_sheet_upload_time : 10;
        $upload_answer_sheet_end_time = Carbon::parse($upload_answer_sheet_start_time)->addMinutes((int)$max_answer_sheet_upload_time)->format('Y-m-d H:i:s');

        $update_data = [
          'start_time'  => $current_datetime,
          'upload_answer_sheet_start_time'  => $upload_answer_sheet_start_time,
          'upload_answer_sheet_end_time' => $upload_answer_sheet_end_time,
          'updated_by' => $userId
        ];
				DB::table('adm_tran_assign_exam_student')->where('examination_id',$examId)->where('student_id',$userId)->update($update_data);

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
                case 7:
                  $option_value = 'option_1';
                  $correctAnswers = $question->$option_value;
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
							}
							$questionLists[] = array(
								'studentExaminationId' => (int)$question->student_examination_id,
								'sequenceNumber' => (int)$question->sequence_number,
								'questionTypeId' => (int)$question->question_type_id,
								'questionType' => $question->question_type_name,
								'isGroupQuestion' =>  $question->is_group_question,
								'questionTitle' => $question->question_txt,
                'questionAudio' => ((!empty($question->question_img) && ImageHelper::file_exists_check('question_file/'.$question->question_img)) ? ImageHelper::file_get_path('question_file/'.$question->question_img) : NULL),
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
          'isFixedEndTime' => ($examDetails->is_fixed_end_time == 'on' ? 'yes' : 'no'),
					'duration' => $examDetails->duration,
					'durationPending' => $examDetails->duration_pending>0 ? (string)($examDetails->duration_pending/60) : '0',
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
			$logInfo['referral_id'] = $userId;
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

	public function saveExamAnswered(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'examId' => 'required',
				'examStudentAssignedId' => 'required',
				'answers' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $user_details = Auth::User();
        $userId = $user_details->id;
        
				$examId = $request->examId;
				$examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
				$answers = $request->has('answers') ? $request->get('answers') : NULL;
        $examShortDetails = ExaminationModel::where('examination_id',$examId)->first();
        $examDetails = StudentExaminationModel::get_student_examination($userId, ['examination_id'=>$examId], $examShortDetails->exam_type)->first();
				$current_datetime = date('Y-m-d H:i:s');
				if(!empty($answers))
				{
					foreach($answers as $value)
					{
						$student_examination_id = $value['studentExaminationId'];
						$question_type = $value['questionTypeId'];
						$answer_options = !empty($value['answer']) ? explode(",",$value['answer']) : NULL;
						$answer_fields =  ($question_type == 6) ? 'desc_ans' : 'ans';
						$total_fields =  ($question_type == 6) ? 2 : 5;
						if(!empty($answer_options)) {
							$update_data = [];
							$i=1;
							foreach($answer_options as $answer_option)
							{
								$field_ans = $answer_fields.$i;
								$update_data[$field_ans] = $answer_option;
								$i++;
							}
							$update_data['is_student_answered'] = 'y';
							DB::table('adm_tran_student_examination')->where('student_examination_id', '=', $student_examination_id)->update($update_data);
						} else {
							$update_data = [];
							$i=1;
							for($i=1; $i<=$total_fields; $i++)
							{
								$field_ans = $answer_fields.$i;
								$update_data[$field_ans] = NULL;
							}
							$update_data['is_student_answered'] = 'n';
							DB::table('adm_tran_student_examination')->where('student_examination_id', '=', $student_examination_id)->update($update_data);
						}
					}
					DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id', '=', $examStudentAssignedId)->update(['end_at'=>$current_datetime]);
					if($examDetails->result_publish_type == 'i')
					{
						ExaminationModel::prepare_student_exam_result($examStudentAssignedId);
						DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id', '=', $examStudentAssignedId)->update(['is_result_publish'=>'y']);
					}

				}
				/*Activity Log Start*/
				$logInfo['referral_id'] = $userId;
				$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
				$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
				ActivityLog::create_activity_logAPI('Save exam answer', 'Exam', $logInfo);
				/*Activity Log End*/
				return $this->sendResponse($this->data,'', 'array');
			}
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function saveExamAnsweredFile(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'examStudentAssignedId' => 'required',
				'answerFile' => 'required|mimes:jpg,jpeg,png,heic,pdf,doc,docx|max:5120',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $user_details = Auth::User();
        $userId = $user_details->id;

        $current_datetime = date('Y-m-d H:i:s');
				$examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
				$answerComments = $request->has('answerComments') ? $request->get('answerComments') : NULL;
				$all_question_one_file_upload = DB::table('adm_tran_assign_exam_student')
																					->where('assign_exam_student_id', '=', $examStudentAssignedId)
																					->where('student_id', '=', $userId)
																					->first(['all_question_one_file_upload'])->all_question_one_file_upload;
				$file = $request->file('answerFile');
				// File extension
				//$extension = $file->getClientOriginalExtension();
				// File Name
				$filename = ImageHelper::file_upload($file,'student_ans_files');

				//Update DB Data
				$update_data = array(
						'all_question_one_file_upload' => $filename,
            'is_upload_one_pdf' => 'y',
            'is_answer_sheet_upload' => 'y',
						'all_question_one_comment' => $answerComments,
            'end_at' => $current_datetime,
						'updated_by' => $userId
				);
				//Update Query
				DB::table('adm_tran_assign_exam_student')
					->where('assign_exam_student_id', '=', $examStudentAssignedId)
					->where('student_id', '=', $userId)->update($update_data);
			}
			/*Activity Log Start*/
			$logInfo['referral_id'] = $userId;
			$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
			$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
			ActivityLog::create_activity_logAPI('Save exam answer file', 'Exam', $logInfo);
			/*Activity Log End*/
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

	public function getExaminationResult(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $user_details = Auth::User();
      $userId = $user_details->id;

			$examId = $request->examId;
      $examinationLessonPlanId = $request->has('examinationLessonPlanId') ? $request->get('examinationLessonPlanId') : NULL;
      $classId = $request->has('classId') ? $request->get('classId') : NULL;
      $examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
      if($classId && $examinationLessonPlanId)
      {
        $examStudentAssigned =  DB::table('adm_tran_assign_exam_student AS aes')
                                  ->join('adm_mst_routine_lesson_plan_session AS rlps','rlps.routine_lesson_plan_session_id','aes.routine_lesson_plan_session_id')
                                  ->join('adm_mst_examination_lesson_plan AS elp','elp.examination_id','aes.examination_id')
                                  ->where('elp.examination_lesson_plan_id',$examinationLessonPlanId)
                                  ->where('rlps.routine_id',$classId)
                                  ->where('aes.examination_id',$examId)
                                  ->where('aes.student_id',$userId)
                                  ->select('aes.*');
        if($examStudentAssigned->exists()) {
          $examStudentAssignedId = $examStudentAssigned->first()->assign_exam_student_id;
        } else {
          return $this->sendError('Invalid Input', 403);
        }      
      }
			$examDetails = ExaminationModel::get_student_examination($userId,$examId);
			//dd($examDetails);
			$examPerformanceInfo = DB::table('adm_tran_assign_exam_student as aes')
												->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
													$join->on('elps.examination_id', '=', 'aes.examination_id')
														->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
														->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
														->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
												})
												->join('adm_tran_examination as e','e.examination_id','aes.examination_id')
												->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
												->join('users as u','u.id','aes.student_id')
												->where('aes.assign_exam_student_id',$examStudentAssignedId)
												->select('aes.assign_exam_student_id','e.name','elps.start_time','c.name','u.fname','u.lname','u.email','aes.is_result_publish','e.result_publish_type','e.result_process_status','aes.end_at','e.examination_id')
												->first();
			$resultData = [];
			$resultStatus = "inprogress";
			$resultMessage = "";
			if(!empty($examDetails) && $examDetails->exam_scheduled_status=='completed' && !empty($examPerformanceInfo))
			{
				if(($examDetails->result_publish_type == 'ba' && $examDetails->result_process_status == 'c') || ($examDetails->result_publish_type != 'ba'))
				{
					$resultStatus = "published";
					$resultData = ExaminationModel::get_examination_result($userId,$examStudentAssignedId,$examPerformanceInfo->examination_id);
				}
				else if($examDetails->result_publish_type == 'ba' && $examDetails->result_process_status != 'c')
				{
					$resultMessage = "Result will be publish after Examiner Approval";
				}
			}
			$this->data = [
				'resultStatus' => $resultStatus,
				'resultMessage' => $resultMessage
			];
			if($resultStatus == 'published')
			{
				$this->data['resultData'] = $resultData;
			}
			return $this->sendResponse($this->data,'', 'array');
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
		
	}




	/*Teacher Get Exam*/
	/*public function getTeacherExam(Request $request){
		$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
		$limit = $request->has('limit') ? $request->get('limit') : 20;
		$teacherId = Auth::id(); // Get the current authenticated user's ID

		$data = DB::table('adm_tran_examination')
		    ->select(
		        'ec.examination_configuration_id',
		        'adm_tran_examination.examination_id',
		        'adm_tran_examination.name',
		        'adm_tran_examination.start_time as schedule',
		        //'c.title as course_name',
		        DB::raw("CASE 
		            WHEN t_s_status._status = 'n' THEN 'Incomplete'
		            WHEN t_s_status._status = 'c' THEN 'completed'
		            ELSE 'Unmarked'
		        END AS is_active"),
		        DB::raw('SUM(ec.total_marks) AS marks'),
		        DB::raw('SUM(ec.duration) AS duration')
		    )
		    ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
		    ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')

		    //->join('courses as c', 'c.id', 'ecd.course_id')

		    ->join('adm_tran_assign_exam_teacher as et', function ($join) use ($teacherId) {
		        $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
		            ->where('et.teacher_id', '=', $teacherId);
		    })
		    ->join(DB::raw('(SELECT examination_id, GROUP_CONCAT(DISTINCT paper_checking_status SEPARATOR ", ") AS _status
		        FROM adm_tran_assign_exam_teacher_student
		        GROUP BY examination_id) AS t_s_status'), 't_s_status.examination_id', '=', 'adm_tran_examination.examination_id')
		    ->where('adm_tran_examination.exam_type', 'e')
		    ->groupBy(
		        'ec.examination_configuration_id',
		        'adm_tran_examination.examination_id',
		        'adm_tran_examination.name',
		        'adm_tran_examination.start_time'
		    );

		    $result['total_record'] = $data->count();
			$data = $data->limit($limit)->offset(($page - 1) * $limit);
			$result['examLists'] = $data->get();

	 	dd($result);
	}*/

	public function getExamLeaderboard(Request $request){
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$examId = $request->examId;
			$exam_data = ExaminationModel::getAdminResult($examId);

			if(isset($exam_data) && !empty($exam_data)){
				$this->data = $exam_data; 
			} else{
				$this->data['leaderboar'] = null; 
			}

			
			return $this->sendResponse($this->data,'', 'array');

		} catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 

		
	}


	public function getStudentPerformance(Request $request){
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$examination_id = $request->examId;
			$userId = $request->studentId;
			
    
    $this->data['student_id'] = DB::table('adm_tran_assign_exam_student')->where('examination_id',$examination_id)->where('student_id',$userId)->count() ? DB::table('adm_tran_assign_exam_student')->where('examination_id',$examination_id)->where('student_id',$userId)->first()->assign_exam_student_id : 0;

    $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($this->data['student_id']);

   // dd($this->data['result_summary_details']);

    $this->data['user_info'] = DB::table('users')->find($userId);

    $this->data['exam_id'] = $examination_id;
    $highestMarks = 0;

      
      $chartData = array();
      /*Data*/
      if($examination_id)
      {
        $exam_info = DB::select("

              SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            c.start_time,
            c.end_at,
            c.name,
            if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
            if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
            ec.duration,
            sum(cd.pass_marks) as pass_marks,
            sum(cd.total_marks) as total_marks,
            sum(cd.max_attempt_question) as max_attempt_question,
            sum(cd.total_number_question) as total_number_question 
            FROM
            adm_tran_examination AS c
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



            WHERE
            c.examination_id = ".$examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                  
        );
      
        if(count($exam_info)){

          $this->data['exam_info'] = $exam_info[0];

         /*Rank List*/

         
          

         $this->data['Rank_list'] = DB::Select("
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
         
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id   and u.user_type = 's' 
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1 

        ");

        
        if(count($this->data['Rank_list'])){

          $my_rank_sql = DB::Select("
          select t2.* from (
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
            
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id    and u.user_type = 's'
        WHERE
            rd.examination_id = " .$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1) as t2 where t2.id =" .$userId

                );



         $this->data['my_rank'] = $my_rank = $my_rank_sql[0];



        //dd($this->data['my_rank']); 
        /*Get persentage*/

        $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

        $get_persentage = round($get_persentage,1);

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        $get_accuracy = round($get_accuracy,1);

        /*Correct Persentage*/
        $correct_persentage = round(($my_rank->get_correct*100/$my_rank->total_question),1);



        /*In correct Persentage*/
        $incorrect_persentage = round(($my_rank->get_incorrect*100/$my_rank->total_question),1);


        /*Not Attemp*/




        $not_atm_persentage = round(($my_rank->not_attempted*100/$my_rank->total_question),1);



        /*percentile cal*/
        $percentile_cal = round((((count($this->data['Rank_list'])-$my_rank->student_rank)+1)/count($this->data['Rank_list']))*100,2);
        //dd($percentile_cal);

        $collection = collect($this->data['Rank_list']);
        $highestMarks = $collection->max('get_marks');
          

        $chartData = array(
            'correct_persentage' => $correct_persentage,
            'incorrect_persentage' => $incorrect_persentage,
            'not_atm_persentage' => $not_atm_persentage,
            'accuracy' => $get_accuracy,
            'percentile' => $percentile_cal,
            'highestMarks' => $highestMarks
        );



        } 
        else
        {
          $this->data['exam_id'] = null;
        }


       /*My rank*/


        }
        else
        {
          $this->data['exam_id'] = NULL;
        }
      }
      $this->data['permofmrnce'] = $chartData;








			return $this->sendResponse($this->data,'', 'array');

		} catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

  public function getQuizQuestionAnswer(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
			$clientId = $user_details->client_id;

			$examId = $request->examId;
      $examinationLessonPlanId = $request->has('examinationLessonPlanId') ? $request->get('examinationLessonPlanId') : NULL;
      $examShortDetails = ExaminationModel::where('examination_id',$examId)->first();
      $examDetails = StudentExaminationModel::get_student_examination($userId, ['examination_id'=>$examId], $examShortDetails->exam_type,$examinationLessonPlanId)->first();
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questions = ExaminationModel::prepare_examination_questions($userId,$examDetails->assign_exam_student_id);
				//dd($questions);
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
                  $givenOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; $option_chosen = 'ans'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_id;
										}
                    if(!empty($question->$option_chosen))
                    {
                      $givenOptions[] = $question->$option_chosen;
                    }
										$questionOptions[] = array(
											'optionId' => (int)$question->$option_id,
											'optionValue' => $question->$option_value,
											'isCorrect' => ($question->$is_correct == 'on' ? 'true' : 'false')
										);
									}
									$questionTotalOptions = $question->maxoption; 
									$correctAnswers = implode(",",$correctOptions);
                  $givenAnswers = implode(",",$givenOptions);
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
                  $givenOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i;  $option_chosen = 'ans'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_id;
										}
                    if(!empty($question->$option_chosen))
                    {
                      $givenOptions[] = $question->$option_chosen;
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
                  $givenAnswers = implode(",",$givenOptions);
									break;
								case 5:
									$correctOptions = [];
                  $givenOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; $option_chosen = 'ans'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = strip_tags($question->$option_value);
										}
                    if(!empty($question->$option_chosen))
                    {
                      $givenOptions[] = $question->$option_chosen;
                    }
									}
									$correctAnswers = implode(",",$correctOptions); 
                  $givenAnswers = implode(",",$givenOptions);
									break;
                case 7:
                  $option_value = 'option_1';
                  $correctAnswers = $question->$option_value;
                  $givenAnswers = $question->ans1;
                  break;
								case 9:
								case 10:
									$correctOptions = [];
                  $givenOptions = [];
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; $option_chosen = 'ans'.$i;
										if($question->$is_correct == 'on')
										{
											$correctOptions[] = $question->$option_value;
										}
                    if(!empty($question->$option_chosen))
                    {
                      $givenOptions[] = $question->$option_chosen;
                    }
									}
									$correctAnswers = implode(",",$correctOptions); 
                  $givenAnswers = implode(",",$givenOptions);
									break;	
							}
							$questionLists[] = array(
								'studentExaminationId' => (int)$question->student_examination_id,
								'sequenceNumber' => (int)$question->sequence_number,
								'questionTypeId' => (int)$question->question_type_id,
								'questionType' => $question->question_type_name,
								'isGroupQuestion' =>  $question->is_group_question,
								'questionTitle' => $question->question_txt,
                'questionAudio' => ((!empty($question->question_img) && ImageHelper::file_exists_check('question_file/'.$question->question_img)) ? ImageHelper::file_get_path('question_file/'.$question->question_img) : NULL),
								'questionHint' => $question->question_hint_txt,
								'questionPositiveMarks' => $question->weightage,
								'questionNegetiveMarks' => $question->negative_marks,
								'questionTotalMatchingOptions' => (int)$questionTotalMatchingOptions,
								'questionMatchingOptions' => $questionMatchingOptions,
								'questionTotalOptions' => (int)$questionTotalOptions,
								'questionOptions' => $questionOptions,
								'correctAnswers' => $correctAnswers,
                'givenAnswers' => $givenAnswers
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
					'durationPending' => $examDetails->duration_pending>0 ? (string)($examDetails->duration_pending/60) : '0',
					'examInstruction' => $examDetails->instruction,
					'totalMarks' => $examDetails->total_marks,
					'timeElapsed' => $examDetails->time_elapsed,
					'totalTimeElapsed' => $examDetails->total_time_elapsed,
					'resultPublishType' => $examDetails->result_publish_type,
					'resultProcessStatus' => $examDetails->result_process_status,
					'questionGroups' => $questionGroupLists
				];
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}



}