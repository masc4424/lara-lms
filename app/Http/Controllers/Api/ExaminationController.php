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
			//ExaminationModel::init_student_exam(Auth::User()->id,$examId);
			$examDetails = ExaminationModel::get_student_examination(Auth::User()->id,$examId);
			if(!empty($examDetails))
			{
				if($examDetails->exam_type=='q') $examTypeName = 'Quiz';
				else if($examDetails->exam_type=='a') $examTypeName = 'Assignment';
				else $examTypeName = 'Exam';
				$this->data = [
					'examId' => $examDetails->id,
					'examStudentAssignedId' => $examDetails->assign_exam_student_id,
					'examName' => $examDetails->exam_name,
					'examType' => $examDetails->exam_type,
					'examTypeName' => $examTypeName,
					'examMethod' => 'Online',
					'examTemplateType' => 'ns',
					'scheduleType' => 'npt',
					'duration' => $examDetails->duration,
					'totalQuestions' => '10',
					'timeElapsed' => '0.00',
					'totalTimeElapsed' => '0.00',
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