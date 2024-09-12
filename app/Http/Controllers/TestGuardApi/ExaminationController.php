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
        $this->data = array(
          'exam_id'             => (string)$result->examination_id,
          'exam_name'           => (string)$result->name,
          'exam_type'           => (string)$result->exam_type,
          'start_datetime'      => (string)$result->start_time,
          'end_datetime'        => (string)$result->end_at,
          'duration'            => (string)$result->duration,
          'allocated_students'  => (string)$result->allocated_students
        );
        return $this->sendResponse($this->data,'', 'array');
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
        $this->data = array();
				$exam_id = $request->get('exam_id');
        $results = ExaminationModel::getAssignedStudentsByExamid(Auth::User(), $exam_id);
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

}