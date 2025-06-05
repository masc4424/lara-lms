<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models\Api\RoutineModel;

use DB;
use GuzzleHttp;

class StudentAttendenceModel extends Model
{

    protected $table = 'adm_trn_student_attendence';
    protected $primaryKey = 'student_attendence_id';

    public static function syncAttendanceDataToUMS($classId)
    {
      if(checkMailConfiguration('user_img_sync_with_ai') == 'w') {
        try {
          $client = new GuzzleHttp\Client();
          $umsDomain = 'ums.domain/api/attendance/save';
          $apiEndpoint = 'api/attendance/save';
          $routineDetails = DB::table('adm_tran_routine as r')
                              ->join('users as u','u.id','r.user_id')
                              ->where('r.routine_id',$classId)
                              ->first(['r.*','u.erp_id as teacher_id']);
          $classStudents = RoutineModel::getClassStudents($classId);
          $classStudentsIds = collect($classStudents)->pluck('erp_id')->toArray();
          $presentStudentIds = collect($classStudents)->where('attendence_type', 'Present')->pluck('erp_id')->values()->toArray();
          dd([
              'teacher_id' => $routineDetails->teacher_id, 
              'period_ids' => [$classId],
              'attend_date' => $routineDetails->date,
              'all_students'  => $classStudentsIds,
              'students' => $presentStudentIds
          ]);
          //Call API to post data
          $response = $client->post($umsDomain.$apiEndpoint, [
            'body' => json_encode([
              'teacher_id' => $routineDetails->teacher_id, 
              'period_ids' => [$classId],
              'attend_date' => $routineDetails->date,
              'all_students'  => $classStudentsIds,
              'students' => $presentStudentIds
            ]),
            // Optional: Set headers if required
            'headers' => [
              'api-key' => '*************',
              ''
            ],
          ]);
          $responseJson = json_decode($response->getBody()->getContents(),true);
          dd($responseJson);
        } catch (\Exception $e) {
          // Handle exception
          $responseBody = ['success' => 0, 'msg' => $e->getMessage()];
          return $responseBody; // Output or handle the response as needed
        }
      } else {
        $responseBody = ['success' => 2, 'msg' => 'Sync with UMS disabled'];
        return $responseBody;
      }
    }
   
}


