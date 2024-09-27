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
use App\Models\Api\AIfaceAttendanceModel;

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
        $client_id = Auth::user()->client_id;
        $userid = Auth::user()->id;
        $classId = $request->class_id;
        if($request->file('face')) {
          $files = $request->file('face');
          //Call AI API to Sync with AI
          $response = AiAttendanceModel::detectUserImageFromAI($files);
          $classStudents = RoutineModel::getClassStudents($classId);
          //dd($response);
          $classStudentsIds = $classStudents->pluck('user_id')->toArray();
          if(isset($response['success']) && $response['success'])
          {
            $detectedUsers = $response['msg'];
            if(!$detectedUsers) {
              return $this->sendError('Incorrect Pictures', 403);
            } else {
              foreach($detectedUsers as $val){
                $ins_dataset[] = array(
                  'class_id' => $classId,
                  'box_area' => $val['box_area'],
                  'conf_score' => $val['conf_score'],
                  'ext_img_id' => $val['ext_img_id'],
                  'is_present' => $val['present'],
                  'recognized' => $val['recognized'],
                  'unrecognized' => $val['unrecognized'],
                  'client_id' => $client_id,
                  'created_by' => $userid
                );
              }
              if(isset($ins_dataset) && !empty($ins_dataset)){
                //dd($ins_dataset);
                $insert = AIfaceAttendanceModel::insert($ins_dataset);
              }          
            }


            foreach($classStudents as $student)
            {
              $key = array_search($student->user_id, array_column($detectedUsers, 'ext_img_id'));
              if($key === false) {
                $attendance_type = 'Absent';
              } else {
                $attendance_type = ($detectedUsers[$key]['present']) ? 'Present' : 'Absent';
              }
              if(file_exists(AWS_PATH.'/profile_img/'.$student->user_img)) {
								$user_img = URL::to('').AWS_PATH_SHOW.'/profile_img/'.$student->user_img;
							} else {
								$user_img = NULL;
							}
              $this->data['recognized'][] = [
                "semester_name" => $student->semester_name,
                "section_name"=>$student->section_name,
                "student_id" => (int)$student->user_id,
                "student_uid" => (string)$student->identification_number,
                "student_name" => (string)$student->full_name,
                "student_image" => $user_img,
                "present" => (string)$attendance_type
              ]; 
            }
            foreach($detectedUsers as $student)
            {
              if(!in_array($student['ext_img_id'],$classStudentsIds))
              {
                $identification_number = "";
                $full_name = "";
                if((int)$student['ext_img_id']) {
                  $user = DB::table('users')->where('id',$student['ext_img_id']);
                  if($user->exists()) {
                    $user = $user->first(['identification_number','full_name']);
                    $identification_number = $user->identification_number;
                    $full_name = $user->full_name;
                  }
                }
                $attendance_type = ($student['present']) ? 'Present' : 'Absent';
                $this->data['unrecognized'][] = [
                  "semester_name"=>null,
                  "section_name"=>null,
                  "student_id" => (int)$student['ext_img_id'],
                  "student_uid" => (string)$identification_number,
                  "student_name" => (string)$full_name,
                  "student_image" => $student['recognized'] ? $student['recognized'] : $student['unrecognized'],
                  "present" => 'Absent'
                ];
              }
            }
            return $this->sendResponse($this->data,'', 'array');
          }
          else
          {
            return $this->sendError('Not detected. Internal Server Error', 500);
          }
        }
      }
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

}