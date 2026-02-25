<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\MessageBag;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\Models\VenueModel;
use App\OMPDetailsModel;
use App\MstCourse;
use App\User;
use App\Course;
use App\CommonModel;
use App\Terms;
use App\RoutineHeaderModel;
use App\RoutineModel;
use App\SectionModel;
use App\ProgramModel;

use App\Helpers\ImageHelper;

class TimeTableController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function createTimeTable(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $errors = new MessageBag();

      $header_data = [
        "module_name" =>  "timetable_api",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      $header_id = APIImportHeader::createHeader($header_data);
      $import_details = [];
      foreach($request->all() as $key=> $value)
      {
        $weekDays = isset($value['weekDays']) ? $value['weekDays'] : []; 
        $import_details[$key] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['termErpId'],
          'c2'                  => $value['courseErpId'],
          'c3'                  => $value['teacherEmail'],
          'c4'                  => $value['startDate'],
          'c5'                  => $value['endDate'],
          //'c6'                  => $value['startTime'],
          //'c7'                  => $value['duration'],
          'c8'                  => $value['routineCategoryErpId'],
          'c9'                  => $value['semesterErpId'],
          'c10'                 => $value['routineMode'] ? $value['routineMode'] : 'off',
          'c11'                 => $value['routinePlatform'],
          'c12'                 => $value['routineJoinLink'],
          'c13'                 => $value['venueErpId'],
          'c14'                 => $value['programErpId'],

          'c15'                 => $value['sunday'],
          'c16'                 => $value['sun_start_time'],
          'c17'                 => $value['sun_end_time'],

          'c18'                 => $value['moday'],
          'c19'                 => $value['mon_start_time'],
          'c20'                 => $value['mon_end_time'],

          'c21'                 => $value['tuesday'],
          'c22'                 => $value['tue_start_time'],
          'c23'                 => $value['tue_end_time'],

          'c24'                 => $value['wednesday'],
          'c25'                 => $value['wed_start_time'],
          'c26'                 => $value['wed_end_time'],

          'c27'                 => $value['thursday'],
          'c28'                 => $value['thu_start_time'],
          'c29'                 => $value['thu_end_time'],

          'c30'                 => $value['friday'],
          'c31'                 => $value['fri_start_time'],
          'c32'                 => $value['fri_end_time'],

          'c33'                 => $value['saturday'],
          'c34'                 => $value['sat_start_time'],
          'c35'                 => $value['sat_end_time'],
          

          'created_by'          => $lmsClientUserId,
        ];
        $sectionErpIdStart = 0;
        for($i=36; $i<=56;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
          $sectionErpIdStart++;
        }
        $customParamStart = 1;
        for($i=57; $i<=67;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['param'.$customParamStart]) && $value['param'.$customParamStart] ? $value['param'.$customParamStart] : NULL);
          $customParamStart++;
        }
      }
      //Insert details data into adm_tran_api_import_details table
      APIImportDetails::createAPIHeaderDetails($import_details);

      //Validate API details data
      //$validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');

      //Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      //Update Transaction ID to adm_tran_api_import_details Table
      $update_id = APIImportDetails::updateTransactionId(['headerID' => $header_id, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);
      
      //Return Success Data Set to be create/update on actual table
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);
      $customError = 0;




      /*
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet))
      {
        $inputData = [];
        foreach($getSuccessDataSet as $val){
          $startDate = Carbon::createFromFormat('d-m-Y',$val->c4)->format('Y-m-d');
          $endDate = Carbon::createFromFormat('d-m-Y',$val->c5)->format('Y-m-d');
          $courseId = MstCourse::getCourseIdByErpId($val->c2,$lmsClientId);
          if(!empty($val->c1)) {
            $termId = Terms::getTermIdByErpId($val->c1,$lmsClientId);
          } else {
              $termQuery = Course::join('adm_trn_term as t',function($join) use($startDate,$endDate){
                                  $join->on('t.term_id','courses.term_id')
                                      ->on('t.client_id','courses.client_id')
                                      ->whereDate('t.start_date', '<=', $startDate)
                                      ->whereDate('t.end_date', '>=', $endDate);
                                  })
                                ->where('courses.mst_courses_id',$courseId)
                                ->where('courses.client_id',$lmsClientId);
              if($termQuery->exists()) {
                $termQuery = $termQuery->first(['courses.id','courses.term_id']);
                $termId = $termQuery->term_id;
              } else {
                $termId = '-1';
              }
          }
          $course_details = Course::where('mst_courses_id',$courseId)->where('term_id',$termId)->where('client_id',$lmsClientId)->first();
          if(empty($course_details)) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $program_id = ProgramModel::getSemesterIdByErpId($val->c9,$lmsClientId);
          if($val->c9 && empty($program_id)) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $activeCourseId = $course_details->id;
          $description = $course_details->title;
          $startTime = strtotime(date("H:i", strtotime($val->c6)));
          if(!User::where('email',$val->c3)->where('client_id',$lmsClientId)->exists()) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $instructorId = User::where('email',$val->c3)->where('client_id',$lmsClientId)->first()->id;
          ## OMP Details Id
          $omp_details_id = null;
          if($val->c10 != 'off' && $val->c11 != '3') {
            $omp_details_id=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$val->c11)->first()->omp_details_id;
          }
          $venueId = VenueModel::getVenueIdByErpId($val->c13,$lmsClientId);
          if($val->c10 == 'off' && empty($venueId)) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $inputData=[
            'routine_type'=>$val->c10,
            'online_platform' => $val->c11 ? $val->c11 : 1,
            'category_id' => $val->c8 ? $val->c8 : NULL,
            'program_id' => $program_id,
            'routine_categories'=>'Classes',
            'term_id'=>$termId,
            'course_id'=>$activeCourseId,
            'user_id'=>$instructorId,
            'class_joining_link' => $val->c12 ? $val->c12 : NULL,
            'is_repeat'=>'y',
            'start_date'=>$startDate,
            'end_date'=>$endDate,
            'start_time'=>date("H:i:s", strtotime($val->c6 . ' +1 seconds')),
            'end_time'=>date("H:i:s", strtotime('+'.(int)$val->c7.' minutes +1 seconds', $startTime)),
            'duration'=>$val->c7,
            'location'=>$venueId ? $venueId : NULL,
            'description'=>$description,
            'omp_details_id'=>$omp_details_id,
            'sun'=>(($val->c14=='sun') ? 'y' : 'n'),
            'mon'=>(($val->c15=='mon') ? 'y' : 'n'),
            'tue'=>(($val->c16=='tue') ? 'y' : 'n'),
            'wed'=>(($val->c17=='wed') ? 'y' : 'n'),
            'thu'=>(($val->c18=='thu') ? 'y' : 'n'),
            'fri'=>(($val->c19=='fri') ? 'y' : 'n'),
            'sat'=>(($val->c20=='sat') ? 'y' : 'n'),
            'client_id'=>$lmsClientId,
            'created_by'=>$lmsClientUserId,
          ];
          $customParamStart = 1;
          for($i=47; $i<=56;$i++)
          {
            $field = 'c'.$i;
            $inputData['param'.$customParamStart] = $val->$field;
            $customParamStart++;
          }
          if($inputData)
          {
            //dd($inputData);
            $routineInsertId = RoutineHeaderModel::insertGetId($inputData);
            if($routineInsertId)
            {
              //ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
              if(empty($val->c21)) {
                $sections = DB::table('adm_trn_course_user as cu');
                $sections = $sections->join('adm_mst_section',function($join) {
                  $join->on('cu.section_id','adm_mst_section.section_id');  
                });
                $sections = $sections->where('cu.course_id', $activeCourseId);
                $sections = $sections->groupBy('adm_mst_section.section_id');
                $sections = $sections->pluck('adm_mst_section.section_id')->all();
              } else {
                $sections = [];
                for($i=21; $i<=46; $i++)
                {
                  $field = 'c'.$i;
                  if(!empty($val->$field)) {
                    $sections[] = SectionModel::getSectionIdByErpId($val->$field,$lmsClientId);
                  }
                }
              }
              $inputSubData = [];
              foreach($sections as $section_id) 
              {
                $inputSubData[] = array(
                  'routine_header_id' => $routineInsertId,
                  'section_id'        => $section_id,
                  'created_by'        => $lmsClientUserId
                );
              }
              if(!empty($inputSubData)) {
                DB::table('adm_tran_routine_header_section')->insert($inputSubData);
              }

              $result = RoutineHeaderModel::conflictCheck($routineInsertId);
              if($result[0]->is_confict > 0)
              {
                $customError++;
                $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
                DB::select("
                  DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineInsertId;
                  DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
                ");
              } else {
                RoutineModel::insertRoutineData($routineInsertId);
                $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
              }
              
            }
          }
        }
      }
      */


      $response = APIImportDetails::responseSuccessFailure($transactionId);
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

 

}