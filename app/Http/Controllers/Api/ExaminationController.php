<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\ExaminationModel;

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
      $userId = Auth::user()->id;
      $userType = Auth::user()->user_type;
			$programId = $request->has('programId') ? $request->get('programId') : NULL;
			$semesterId = $request->has('semesterId') ? $request->get('semesterId') : NULL;
			$termId = $request->has('termId') ? $request->get('termId') : NULL;
			$courseId = $request->has('courseId') ? $request->get('courseId') : NULL;
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 20;
			$results = ExaminationModel::getExaminations($userId, $userType, $programId, $semesterId, $termId, $courseId, $page, $limit);
			
			$this->data = array();
			$this->data['numberOfPages'] =  ceil($results['total_record']/$limit);
			foreach($results['examLists'] as $result)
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

				if($result->exam_scheduled_status == 'completed')
				{
					$resultStatus = "inprogress";
					if(($result->result_publish_type == 'ba' && $result->result_process_status == 'c') || ($result->result_publish_type != 'ba'))
					{
						$resultStatus = "published";
					}
				}
				else
				{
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
            'examStatus' => $result->exam_scheduled_status,
            'resultStatus' => $resultStatus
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
			$clientId = Auth::User()->client_id;
			$studentId = Auth::User()->id;
			$examId = $request->examId;
			$reAttempt = $request->reAttempt;
			if($reAttempt=='true')
			{
				$this->data = ExaminationModel::clear_exam_records($clientId,$studentId,$examId);
			}
			ExaminationModel::init_student_exam($studentId,$examId);
			$examDetails = ExaminationModel::get_student_examination($studentId,$examId);
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questions = ExaminationModel::prepare_examination_questions($studentId,$examDetails->assign_exam_student_id);
				//return $this->sendResponse($questions,'', 'array');
				$current_datetime = date('Y-m-d H:i:s');
				DB::table('adm_tran_assign_exam_student')->where('examination_id',$examId)->where('student_id',$studentId)->update(['start_time'=>$current_datetime]);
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
				$studentId = Auth::User()->id;
				$examId = $request->examId;
				$examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
				$answers = $request->has('answers') ? $request->get('answers') : NULL;
				$examDetails = ExaminationModel::get_student_examination($studentId,$examId);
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
				$student_id = Auth::user()->id;
				$examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
				$answerComments = $request->has('answerComments') ? $request->get('answerComments') : NULL;
				$all_question_one_file_upload = DB::table('adm_tran_assign_exam_student')
																					->where('assign_exam_student_id', '=', $examStudentAssignedId)
																					->where('student_id', '=', $student_id)
																					->first(['all_question_one_file_upload'])->all_question_one_file_upload;
				$file = $request->file('answerFile');
				// File extension
				$extension = $file->getClientOriginalExtension();
				// File Name
				$filename = 'S'.$student_id.time().'.'.$extension;
				// File upload location
				$location = AWS_PATH.'/'.AWS_PATH_FOLDER.'/';
				// Upload file
				$file->move($location,$filename);
				// Remove if file exist
				if(!empty($all_question_one_file_upload)){
						if(file_exists(AWS_PATH.'/'.$all_question_one_file_upload)){
								unlink(AWS_PATH.'/'.$all_question_one_file_upload);
						}
				}
				//Update DB Data
				$update_data = array(
						'all_question_one_file_upload' => AWS_PATH_FOLDER.'/'.$filename,
						'all_question_one_comment' => $answerComments,
						'updated_by' => $student_id
				);
				//Update Query
				DB::table('adm_tran_assign_exam_student')
					->where('assign_exam_student_id', '=', $examStudentAssignedId)
					->where('student_id', '=', $student_id)->update($update_data);
			}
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
			$examId = $request->examId;
			$examStudentAssignedId = $request->examStudentAssignedId;
			$studentId = Auth::User()->id;
			$examDetails = ExaminationModel::get_student_examination($studentId,$examId);
			$examPerformanceInfo = DB::table('adm_tran_assign_exam_student as aes')
												->join('adm_tran_examination as e','e.examination_id','aes.examination_id')
												->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
												->join('users as u','u.id','aes.student_id')
												->where('aes.assign_exam_student_id',$examStudentAssignedId)
												->select('aes.assign_exam_student_id','e.name','e.start_time','c.name','u.fname','u.lname','u.email','aes.is_result_publish','e.result_publish_type','e.result_process_status','aes.end_at','e.examination_id')
												->first();
			$resultData = [];
			$resultStatus = "inprogress";
			$resultMessage = "";
			if(!empty($examDetails) && $examDetails->exam_scheduled_status=='completed' && !empty($examPerformanceInfo))
			{
				if(($examDetails->result_publish_type == 'ba' && $examDetails->result_process_status == 'c') || ($examDetails->result_publish_type != 'ba'))
				{
					$resultStatus = "published";
					$resultData = ExaminationModel::get_examination_result($studentId,$examStudentAssignedId,$examPerformanceInfo->examination_id);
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

			$this->data = $exam_data; 
			return $this->sendResponse($this->data,'', 'array');

		} catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 

		
	}



}