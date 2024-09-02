<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\AiAttendanceModel;
use App\Models\Api\RoutineModel;
use App\StudentAttendenceModel;

class AttendanceController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function markAttendance(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $validator = Validator::make($request->all(), [
				'class_id' => 'required',
        'student_ids'  => 'required|array',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      else
      {
        $classId = $request->class_id;
        $student_ids = $request->student_ids;
        $classStudents = RoutineModel::getClassStudents($classId);
        $saveData = [];
        foreach($classStudents as $student)
        {
          $saveData[] = [
            'student_id'      =>  (int)$student->user_id,
            'routine_id'      =>  (int)$classId,
            'attendence_type' =>  (in_array($student->user_id, $student_ids) ? '1' : '0'),
            'teacher_id'      =>  Auth::user()->id,
            'client_id'       =>  Auth::user()->client_id,
            'created_by'      =>  Auth::user()->id, 
          ]; 
        }
        if(!empty($saveData))
        {
          DB::beginTransaction();
          //Delete all attendance
          StudentAttendenceModel::where('routine_id',$classId)->delete();
          //Insert Attendance
          StudentAttendenceModel::insert($saveData);
          DB::commit();
        }
        return $this->sendResponse($this->data,'Attendace mark successful', 'array');
      }
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

  public function getAttendaceByFace(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $validator = Validator::make($request->all(), [
				'class_id' => 'required',
        'face'  => 'required',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      else
      {
        $classId = $request->class_id;
        if($request->file('face')) {
          $files = $request->file('face');
          //Call AI API to Sync with AI
          $response = AiAttendanceModel::detectUserImageFromAI($files);
          $classStudents = RoutineModel::getClassStudents($classId);
          if(isset($response['success']) && $response['success'])
          {
            $detectedUsers = $response['msg'];
            foreach($classStudents as $student)
            {
              $key = array_search($student->user_id, array_column($response['msg'], 'ext_img_id'));
              if($key && $key >= 0) {
                $attendance_type = $detectedUsers[$key]['present'];
              } else {
                $attendance_type = false;
              }
              $this->data[] = [
                "student_id" => (int)$student->user_id,
                "student_name" => (string)$student->full_name,
                "present" => $attendance_type
              ]; 
            }
          }
          return $this->sendResponse($this->data,'', 'array');
        }
      }
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

}