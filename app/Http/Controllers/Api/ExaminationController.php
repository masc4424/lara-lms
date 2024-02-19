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

	public function getExaminationDetails(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$studentId = Auth::User()->id;
			$examId = $request->examId; 
			$courseId = $request->has('courseId') ? $request->get('courseId') : NULL;
			$contentId = $request->has('contentId') ? $request->get('contentId') : NULL;
			ExaminationModel::init_student_exam($studentId,$examId);
			$examDetails = ExaminationModel::get_student_examination($studentId,$examId);
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questions = ExaminationModel::prepare_examination_questions($studentId,$examDetails->assign_exam_student_id);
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
							switch($question->question_type_id)
							{
								case 1:
								case 2: 
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i;
										$questionOptions[] = array(
											'optionId' => $question->$option_id,
											'optionValue' => $question->$option_value,
										);
									}
									$questionTotalOptions = $question->maxoption; 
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
									for($i=1;$i<=$question->maxoption;$i++)
									{
										$option_id = 'option_id_'.$i; $option_value = 'option_'.$i;
										$questionOptions[] = array(
											'optionId' => $question->$option_id,
											'optionValue' => $question->$option_value,
										);
									}
									$questionTotalMatchingOptions = $question->maxmatching; 
									$questionTotalOptions = $question->maxoption; 
									break;
							}
							$questionLists[] = array(
								'studentExaminationId' => $question->student_examination_id,
								'sequenceNumber' => $question->sequence_number,
								'questionTypeId' => $question->question_type_id,
								'questionType' => $question->question_type_name,
								'isGroupQuestion' =>  $question->is_group_question,
								'questionTitle' => $question->question_txt,
								'questionHint' => $question->question_hint_txt,
								'questionPositiveMarks' => $question->weightage,
								'questionNegetiveMarks' => $question->negative_marks,
								'questionTotalMatchingOptions' => (int)$questionTotalMatchingOptions,
								'questionMatchingOptions' => $questionMatchingOptions,
								'questionTotalOptions' => (int)$questionTotalOptions,
								'questionOptions' => $questionOptions
							);
							$totalQuestions++;
						}
					}
					$questionGroupLists[] = array(
						'questionGroupId' => $questionGroup->examination_configuration_details_id,
						'groupName' => $questionGroup->group_name,
						'groupDuration' => ($examDetails->exam_template_type=='st') ? $questionGroup->duration_in_minutes : NULL,
						'totalMarks' => $questionGroup->total_marks,
						'maxQuestionAttempt' => $questionGroup->max_attempt_question,
						'totalQuestions'=> $totalQuestions,
						'questionLists' => $questionLists
					);
				}				
				if($examDetails->exam_type=='q') $examTypeName = 'Quiz';
				else if($examDetails->exam_type=='a') $examTypeName = 'Assignment';
				else $examTypeName = 'Exam';
				$this->data = [
					'examId' => $examDetails->examination_id,
					'examStudentAssignedId' => $examDetails->assign_exam_student_id,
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
			$examStudentAssignedId = $request->has('examStudentAssignedId') ? $request->get('examStudentAssignedId') : NULL;
			$answers = $request->has('answers') ? $request->get('answers') : NULL;
			$current_datetime = date('Y-m-d H:i:s');
			if(!empty($answers))
			{
				foreach($answers as $value)
				{
					$student_examination_id = $value['studentExaminationId'];
					$question_type = $value['questionTypeId'];
					$answer_options = !empty($value['answer']) ? explode(",",$value['answer']) : NULL;
					$answer_fields =  ($question_type == 6) ? 'desc' : 'ans';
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
			}
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}
}