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
		try {
			$examId = $request->examId; 
			$courseId = $request->has('courseId') ? $request->get('courseId') : NULL;
			$contentId = $request->has('contentId') ? $request->get('contentId') : NULL;
			ExaminationModel::init_student_exam(Auth::User()->id,$examId);
			$examDetails = ExaminationModel::get_student_examination(Auth::User()->id,$examId);
			if(!empty($examDetails))
			{
				$questionGroups = ExaminationModel::get_examination_question_group($examDetails->assign_exam_student_id);
				$questionLists = ExaminationModel::prepare_examination_questions(Auth::User()->id,$examDetails->assign_exam_student_id);


				return $this->sendResponse($questionLists,'', 'array');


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
					'examTemplateType' => $examDetails->exam_template_type,
					'scheduleType' => $examDetails->schedule_type,
					'duration' => $examDetails->duration,
					'durationPending' => $examDetails->duration_pending,
					'timeElapsed' => $examDetails->time_elapsed,
					'totalTimeElapsed' => $examDetails->total_time_elapsed,
					'questionGroups' => [
						[
							'question_group_id' 	=> '1',
							'question_group' => 'English',
							'questionLists' => [
								[
									'student_examination_id' => '12',
									'sequence_number' => '1',
									'question_type_id'=> '1',
									'question_type' 	=> 'mcq',
									'question_title' 	=> '<p style="text-align:center">What is the national animal in India ?</p>',
									'question_hint' 	=> '<p>Please follow the image</p>',
									'question_options'=> [
										[
											'option_id' 	=> '12',
											'option_value'=> '<p>Cat</p>'
										],
										[
											'option_id' 	=> '13',
											'option_value'=> '<p>Dog</p>'
										],
										[
											'option_id' 	=> '14',
											'option_value'=> '<p>Cow</p>'
										],
										[
											'option_id' 	=> '15',
											'option_value'=> '<p>Tiger</p>'
										]
									]
								]
						]
						]
					]
				];
			}

			
			return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}