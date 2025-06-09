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
      if(checkMailConfiguration('user_img_sync_with_ai') == 'y') {
        try {
          $client = new GuzzleHttp\Client();
          $umsDomain = 'ums.domain/api/attendance/save';
          $apiEndpoint = 'api/attendance/save';
          $routineDetails = DB::table('adm_tran_routine as r')
                              ->join('adm_tran_routine_header as rh','rh.routine_header_id','r.routine_header_id')
                              ->join('users as u','u.id','r.user_id')
                              ->leftJoin('courses as c','c.id','r.course_id')
                              ->leftJoin('adm_mst_courses as mc','mc.mst_courses_id','c.mst_courses_id')
                              ->leftJoin('adm_tran_venue as v','v.venue_id','r.location')
                              ->where('r.routine_id',$classId)
                              ->first(['r.*','rh.param1','rh.param2','rh.param3','rh.param4','rh.param5','rh.param6','rh.param7','rh.param8','rh.param9','rh.param10','mc.erp_id as courseErpId','u.email as teacherEmail','v.erp_id as venueErpId']);
          $classStudents = RoutineModel::getClassStudents($classId);
          $classStudentsIds = collect($classStudents)->pluck('erp_id')->toArray();
          $presentStudentIds = collect($classStudents)->where('attendence_type', 'Present')->pluck('erp_id')->values()->toArray();

          $attendanceData = [
            'courseErpId' => $routineDetails->courseErpId,
            'teacherEmail'=> $routineDetails->teacherEmail,
            'startDate'   => $routineDetails->date,
            'startTime'   => date("g:i A", strtotime($routineDetails->start_time)),
            'endTime'     => date("g:i A", strtotime($routineDetails->end_time)),
            'routineMode' => $routineDetails->routine_type,
            'venueErpId'  => $routineDetails->venueErpId,
            'param1'      => $routineDetails->param1,
            'param2'      => $routineDetails->param2,
            'param3'      => $routineDetails->param3,
            'param4'      => $routineDetails->param4,
            'param5'      => $routineDetails->param5,
            'param6'      => $routineDetails->param6,
            'param7'      => $routineDetails->param7,
            'param8'      => $routineDetails->param8,
            'param9'      => $routineDetails->param9,
            'param10'     => $routineDetails->param10,
            'all_students'=> $classStudentsIds,
            'students'    => $presentStudentIds
          ];

          dd($attendanceData);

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


