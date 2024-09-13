<?php

namespace App\Http\Controllers\TestGuardApi;

use App\Http\Controllers\TestGuardApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use Hash;
use App\Models\Api\ExaminationModel;

class ExaminationController extends BaseController
{
	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(3);
	}

  public function getSchedule(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'exam_id' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$exam_id = $request->get('exam_id');
        $result = ExaminationModel::getTestGuardSchedule(Auth::User(), $exam_id);
        if($result) {
          $this->data = array(
            'exam_id'             => (string)$result->examination_id,
            'exam_name'           => (string)$result->name,
            'exam_type'           => (string)$result->exam_type,
            'start_datetime'      => (string)$result->start_time,
            'end_datetime'        => (string)$result->end_at,
            'duration'            => (string)$result->duration,
            'allocated_students'  => (string)$result->allocated_students
          );
        }
        return $this->sendResponse($this->data,'', 'object');
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
  }

  public function getAssignedStudents(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'exam_id' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $this->data['users'] = array();
				$exam_id = $request->get('exam_id');
        $results = ExaminationModel::getAssignedStudentsByTestGuardExamid(Auth::User(), $exam_id);
        foreach($results as $result)
        {
          $this->data['users'][] = array(
            'lms_id'                      => (string)$result->lms_id,
            'full_name'                   => (string)$result->full_name,
            'email'                       => (string)$result->email,
            'password'                    => (string)$result->password,
            'user_image'                  => (string)$result->user_image,
            'gender'                      => (string)$result->gender,
            'dob'                         => (string)$result->dob,
            'is_active'                   => (string)$result->is_active,
            'created_at'                  => (string)$result->created_at,
            'created_by'                  => (string)$result->created_by,
            'updated_at'                  => (string)$result->updated_at,
            'updated_by'                  => (string)$result->updated_by,
            'assign_exam_student_id'      => (string)$result->assign_exam_student_id,
            'attendence_status'           => (string)$result->attendence_status,
            'attendence_status_in_centre' => (string)$result->attendence_status_in_centre,
            'lms_examination_id'          => (string)$result->examination_id,
            'lms_student_id'              => (string)$result->lms_id,
            'room_no'                     => (string)$result->room_no,
            'start_time'                  => (string)$result->start_time,
            'end_at'                      => (string)$result->end_at,
            'duration'                    => (string)$result->duration,
            'is_result_publish'           => (string)$result->is_result_publish,
            'aes_created_by'              => (string)$result->aes_created_by,
            'aes_created_at'              => (string)$result->aes_created_at,
            'aes_updated_by'              => (string)$result->aes_updated_by,
            'aes_updated_at'              => (string)$request->aes_updated_at,
            'is_paused'                   => (string)$result->is_paused,
            'time_elapsed'                => (string)$result->time_elapsed,
            'total_time_elapsed'          => (string)$result->total_time_elapsed,
          );
        }
        return $this->sendResponse($this->data,'', 'array');
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
  }

  public function getQuestionPaper(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'exam_id' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $unique_lms_examination_configuration_details_id = [];
        $unique_lms_question_id = [];
        $unique_lms_question_option_id = [];
        $unique_lms_exam_question_id = [];
				$exam_id = $request->get('exam_id');
        $this->data = array(
          'examination' => (object)[],
          'examination_configuration' => (object)[],
          'examination_configuration_details' => [],
          'questions' => [],
          'question_options' => [],
          'examination_questions' => [],
        );
        $results = ExaminationModel::getQuestionPaperByTestGuardExamid(Auth::User(), $exam_id);
        foreach($results as $result)
        {
          $this->data['examination'] = array(
            'lms_exam_id'                   => (string)$result->lms_exam_id,
            'lms_exam_configuration_id'     => (string)$result->lms_exam_configuration_id,
            'name'                          => (string)$result->name,
            'exam_type'                     => (string)$result->exam_type,
            'exam_method'                   => (string)$result->exam_method,
            'require_attendance_in_centre'  => (string)$result->require_attendance_in_centre,
            'start_time'                    => (string)$result->start_time,
            'have_grace_time'               => (string)$result->have_grace_time,
            'grace_time'                    => (string)$result->grace_time,
            'end_at'                        => (string)$result->end_at,
            'duration'                      => (string)$result->duration,
            'is_fixed_end_time'             => (string)$result->is_fixed_end_time,
            'remark'                        => (string)$result->remark,
            'instruction'                   => (string)$result->instruction,
            'created_by'                    => (string)Auth::User()->id,
          );

          $this->data['examination_configuration'] = array(
            'lms_exam_configuration_id'     => (string)$result->lms_exam_configuration_id,
            'configuration_name'            => (string)$result->configuration_name,
            'exam_template_type'            => (string)$result->exam_template_type,
            'schedule_type'                 => (string)$result->schedule_type,
            'description'                   => (string)$result->description,
            'question_navigation'           => (string)$result->question_navigation,
            'shuffle_question'              => (string)$result->shuffle_question,
            'shuffle_question_option'       => (string)$result->shuffle_question_option,
            'total_marks'                   => (string)$result->total_marks,
            'pass_marks'                    => (string)$result->pass_marks,
            'have_grace_time'               => (string)$result->ec_have_grace_time,
            'grace_time'                    => (string)$result->grace_time,
            'is_fixed_end_time'             => (string)$result->is_fixed_end_time,
            'duration'                      => (string)$result->duration,
            'created_by'                    => (string)Auth::User()->id,
          );

          if (!in_array($result->lms_examination_configuration_details_id, $unique_lms_examination_configuration_details_id)) {
            $unique_lms_examination_configuration_details_id[] = $result->lms_examination_configuration_details_id;
            $this->data['examination_configuration_details'][] = array(
              'lms_examination_configuration_id'          => (string)$result->lms_exam_configuration_id,
              'lms_examination_configuration_details_id'  => (string)$result->lms_examination_configuration_details_id,
              'group_name'                                => (string)$result->group_name,
              'pass_marks'                                => (string)$result->pass_marks,
              'question_marks'                            => (string)$result->question_marks,
              'negative_marks'                            => (string)$result->negative_marks,
              'partial_marks'                             => (string)$result->partial_marks,
              'total_marks'                               => (string)$result->total_marks,
              'max_attempt_question'                      => (string)$result->max_attempt_question,
              'total_number_question'                     => (string)$result->total_number_question,
              'duration_in_minutes'                       => (string)$result->duration_in_minutes,
              'note'                                      => (string)$result->note,
              'created_by'                                => (string)Auth::User()->id
            );
          }

          if (!in_array($result->lms_question_id, $unique_lms_question_id)) {
            $unique_lms_question_id[] = $result->lms_question_id;
            $this->data['questions'][] = array(
              'lms_question_id'           => (string)$result->lms_question_id,
              'lms_question_type_id'      => (string)$result->lms_question_type_id,
              'is_group_question'         => (string)$result->is_group_question,
              'question_txt'              => (string)$result->question_txt,
              'lms_paragraph_contain_id'  => (string)$result->lms_paragraph_contain_id,
              'marks'                     => (string)$result->weightage,
              'created_by'                => (string)Auth::User()->id
            );
          }

          if (!in_array($result->lms_question_option_id, $unique_lms_question_option_id)) {
            $unique_lms_question_option_id[] = $result->lms_question_option_id;
            $this->data['question_options'][] = array(
              'lms_question_id'           => (string)$result->lms_question_id,
              'lms_question_option_id'    => (string)$result->lms_question_option_id,
              'option_sequence'           => (string)$result->option_sequence,
              'option_value'              => (string)$result->option_value,
              'is_correct'                => (string)$result->is_correct,
              'status'                    => (string)$result->status,
              'created_by'                => (string)Auth::User()->id
            );
          }

          if (!in_array($result->lms_question_id, $unique_lms_exam_question_id)) {
            $unique_lms_exam_question_id[] = $result->lms_question_id;
            $this->data['examination_questions'][] = array(
              'lms_examination_configuration_details_id'  =>  (string)$result->lms_examination_configuration_details_id,
              'lms_examination_id'                        =>  (string)$result->lms_exam_id,
              'position_order'                            =>  (string)$result->position_order,
              'lms_question_id'                           =>  (string)$result->lms_question_id,
              'weightage'                                 =>  (string)$result->weightage,
              'negative_marks'                            =>  (string)$result->negative_marks,
              'partial_marks'                             =>  (string)$result->partial_marks,
              'created_by'                                =>  (string)Auth::User()->id
            );
          }
        }
        return $this->sendResponse($this->data,'', 'array');
			}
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
				'lms_exam_id' => 'required',
				'student_response' => 'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
        $examination_id = $request->lms_exam_id;
        $student_response = $request->student_response;
        $input_array = [];
        $input_key = 0;
				if(count($student_response)>0) {
          foreach($student_response as $key => $each_response)
          {
            $examDetails = ExaminationModel::get_student_examination($each_response['lms_student_id'],$examination_id);
            $student_response[$key]['assign_exam_student_id'] = $examDetails->assign_exam_student_id;
            $student_response[$key]['result_publish_type'] = $examDetails->result_publish_type;
            foreach($each_response['lms_student_answers'] as $lms_student_answers)
            {
              $answers = $lms_student_answers['answer'] ? $lms_student_answers['answer'] : NULL;
              $answer_options = !empty($lms_student_answers['answer']) ? explode(",",$lms_student_answers['answer']) : NULL;
              $answer_fields =  ($lms_student_answers['lms_question_type_id'] == 6) ? 'desc_ans' : 'ans';
              $total_fields =  ($lms_student_answers['lms_question_type_id'] == 6) ? 2 : 5;
              $input_array[$input_key] = array(
                'examination_configuration_details_id'  => (int)$lms_student_answers['lms_examination_configuration_details_id'],
                'assign_exam_student_id'                => (int)$examDetails->assign_exam_student_id,
                'student_id'                            => (int)$each_response['lms_student_id'],
                'sequence_number'                       => (int)$lms_student_answers['sequence_number'],
                'question_id'                           => (int)$lms_student_answers['lms_question_id'],
                'created_by'                            => Auth::User()->id  
              );
              if(!empty($answer_options)) {
                $i=1;
                foreach($answer_options as $answer_option)
                {
                  $field_ans = $answer_fields.$i;
                  $input_array[$input_key][$field_ans] = $answer_option;
                  $i++;
                }
                $input_array[$input_key]['is_student_answered'] = 'y';
              } else {
                $i=1;
                for($i=1; $i<=$total_fields; $i++)
                {
                  $field_ans = $answer_fields.$i;
                  $update_data[$field_ans] = NULL;
                }
                $input_array[$input_key]['is_student_answered'] = 'n';
              }
              $input_key++;
            }
          }
          if(count($input_array)>0)
          {
            DB::beginTransaction();
            DB::table('adm_tran_student_examination')->insert($input_array);
            foreach($student_response as $each_response)
            {
              if($each_response['result_publish_type'] == 'i')
              {
                ExaminationModel::prepare_student_exam_result($each_response['assign_exam_student_id']);
						    DB::table('adm_tran_assign_exam_student')->where('assign_exam_student_id', '=', $each_response['assign_exam_student_id'])->update(['is_result_publish'=>'y']);
              }
            }
            DB::commit();
            return $this->sendResponse([],'Answers Submitted Successfully', 'object');
          }
        } else {
          return $this->sendError('No Student Response Found', 404);
        }
			}
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}