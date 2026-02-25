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
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;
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
				return $this->sendError($validator->errors(), 403);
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

          //Call UMS API to Push Data
          StudentAttendenceModel::syncAttendanceDataToUMS($classId);

          /*Activity Log Start*/
          $logInfo['referral_id'] = '-100';
          $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
          $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
          ActivityLog::create_activity_logAPI('create', 'Routine Attendance', $logInfo);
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
          $response = AiAttendanceModel::detectUserImageFromAI($classId,$files);
          $classStudents = RoutineModel::getClassStudents($classId);
          //dd($response);
          $classStudentsIds = $classStudents->pluck('user_id')->toArray();
          if(isset($response['success']) && $response['success'])
          {
            $detectedUsers = $response['msg'];
            if(!$detectedUsers) {
              return $this->sendError('Incorrect Pictures', 403);
            } else {
              $random_number = rand();
              foreach($detectedUsers as $val){
                $ins_dataset[] = array(
                  'class_id' => $classId,
                  'ext_img_id' => 0,
                  'ext_img_unique_id' => decodeIdentificationNumber($val['matched_face_ExternalImageId']),
                  'transaction_id' => $random_number,
                  'is_present' => ($val['attendance_status']==true) ? 'true' : 'false',
                  'recognized' => ($val['attendance_status']==true) ? $val['matched_registered_face_s3'] : '',
                  'unrecognized' => ($val['attendance_status']==false) ? $val['detected_face_s3'] : '',
                  'client_id' => $client_id,
                  'created_by' => $userid
                );
              }
              if(isset($ins_dataset) && !empty($ins_dataset)){
                $insert = AIfaceAttendanceModel::insert($ins_dataset);
                $update_query = DB::statement("UPDATE adm_tran_temp_ai_face_attendances AS aifa
                                              JOIN users AS u 
                                                  ON u.identification_number COLLATE utf8mb4_unicode_ci = aifa.ext_img_unique_id COLLATE utf8mb4_unicode_ci
                                              SET aifa.ext_img_id = u.id
                                              WHERE aifa.transaction_id = $random_number");
                /*Activity Log Start*/
                $logInfo['referral_id'] = '-100';
                $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
                $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
                ActivityLog::create_activity_logAPI('create', 'AI Attendance', $logInfo);
                /*Activity Log End*/
              }
              $recognizedStudents = AIfaceAttendanceModel::getClassRecognizedStudents($classId,$random_number);
              $recognizedStudentsIds = $recognizedStudents->pluck('user_id')->toArray();
              $unrecognizedStudents = AIfaceAttendanceModel::getClassUnRecognizedStudents($classId, $random_number, $recognizedStudentsIds);
              //AIfaceAttendanceModel::where('class_id',$classId)->delete();
              $this->data['recognized'] = [];
              $this->data['unrecognized'] = [];
              foreach($recognizedStudents as $student)
              {
                if($student->user_img && ImageHelper::file_exists_check('profile_img/'.$student->user_img)) {
                  $user_img = ImageHelper::file_get_path('profile_img/'.$student->user_img);
                } else {
                  $user_img = NULL;
                }
                $this->data['recognized'][] = [
                  "student_id" => (int)$student->user_id,
                  "student_uid" => (string)$student->identification_number,
                  "student_name" => (string)$student->full_name,
                  "student_image" => $user_img,
                  "semester_name" => $student->semester_name,
                  "section_name"=>$student->section_name,
                  "present" => (string)$student->attendence_type
                ]; 
              }
              foreach($unrecognizedStudents as $student)
              {
                if($student->user_img && ImageHelper::file_exists_check('profile_img/'.$student->user_img)) {
                  $user_img = ImageHelper::file_get_path('profile_img/'.$student->user_img);
                } else if($student->recognized) {
                  $user_img = $student->recognized;
                } else {
                  $user_img = $student->unrecognized;
                }
                $this->data['unrecognized'][] = [
                  "student_id" => (int)$student->user_id,
                  "student_uid" => (string)$student->identification_number,
                  "student_name" => (string)$student->full_name,
                  "student_image" => $user_img,
                  "semester_name" => $student->semester_name,
                  "section_name"=>$student->section_name,
                  "present" => (string)$student->attendence_type
                ]; 
              }
              return $this->sendResponse($this->data,'', 'array');
            }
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