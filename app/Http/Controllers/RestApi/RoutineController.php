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

class RoutineController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function createRoutine(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $errors = new MessageBag();

      $header_data = [
        "module_name" =>  "routine_api",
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
          'c6'                  => $value['startTime'],
          'c7'                  => $value['duration'],
          'c8'                  => $value['routineCategoryErpId'],
          'c9'                  => $value['semesterErpId'],
          'c10'                 => $value['routineMode'] ? $value['routineMode'] : 'off',
          'c11'                 => $value['routinePlatform'],
          'c12'                 => $value['routineJoinLink'],
          'c13'                 => $value['venueErpId'],
          'c14'                 => in_array('sun', $weekDays) ? 'sun' : null,
          'c15'                 => in_array('mon', $weekDays) ? 'mon' : null,
          'c16'                 => in_array('tue', $weekDays) ? 'tue' : null,
          'c17'                 => in_array('wed', $weekDays) ? 'wed' : null,
          'c18'                 => in_array('thu', $weekDays) ? 'thu' : null,
          'c19'                 => in_array('fri', $weekDays) ? 'fri' : null,
          'c20'                 => in_array('sat', $weekDays) ? 'sat' : null,
          'created_by'          => $lmsClientUserId,
        ];
        $sectionErpIdStart = 0;
        for($i=21; $i<=46;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
          $sectionErpIdStart++;
        }
        $customParamStart = 1;
        for($i=47; $i<=56;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['param'.$customParamStart]) && $value['param'.$customParamStart] ? $value['param'.$customParamStart] : NULL);
          $customParamStart++;
        }
      }
      //Insert details data into adm_tran_api_import_details table
      APIImportDetails::createAPIHeaderDetails($import_details);

      //Validate API details data
      $validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');

      //Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      //Update Transaction ID to adm_tran_api_import_details Table
      $update_id = APIImportDetails::updateTransactionId(['headerID' => $header_id, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);
      
      //Return Success Data Set to be create/update on actual table
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);
      $customError = 0;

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
          /*OMP Details Id*/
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
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

  public function updateRoutine(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $errors = new MessageBag();
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "routine_api",
        "status"      =>  1,
        "action"      => "u",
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
          'c3'                  => $value['previousTeacherEmail'],
          'c4'                  => $value['startDate'],
          'c5'                  => $value['endDate'],
          'c6'                  => $value['startTime'] ? date("H:i:s", strtotime($value['startTime'])) : NULL,
          'c7'                  => $value['duration'],
          'c8'                  => $value['routineCategoryErpId'],
          'c9'                  => $value['semesterErpId'],
          'c10'                 => $value['routineMode'] ? $value['routineMode'] : 'off',
          'c11'                 => $value['routinePlatform'],
          'c12'                 => $value['routineJoinLink'],
          'c13'                 => $value['venueErpId'],
          'c14'                 => in_array('sun', $weekDays) ? 'sun' : null,
          'c15'                 => in_array('mon', $weekDays) ? 'mon' : null,
          'c16'                 => in_array('tue', $weekDays) ? 'tue' : null,
          'c17'                 => in_array('wed', $weekDays) ? 'wed' : null,
          'c18'                 => in_array('thu', $weekDays) ? 'thu' : null,
          'c19'                 => in_array('fri', $weekDays) ? 'fri' : null,
          'c20'                 => in_array('sat', $weekDays) ? 'sat' : null,
          'created_by'          => $lmsClientUserId,
        ];
        $sectionErpIdStart = 0;
        for($i=21; $i<=46;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
          $sectionErpIdStart++;
        }
        $customParamStart = 1;
        for($i=47; $i<=56;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['param'.$customParamStart]) && $value['param'.$customParamStart] ? $value['param'.$customParamStart] : NULL);
          $customParamStart++;
        }
        $import_details[$key]['c57'] =  $value['teacherEmail'];
      }
      //Insert details data into adm_tran_api_import_details table
      APIImportDetails::createAPIHeaderDetails($import_details);

      DB::commit();

      //Validate API details data
      $validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');

      //Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      //Update Transaction ID to adm_tran_api_import_details Table
      $update_id = APIImportDetails::updateTransactionId(['headerID' => $header_id, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);
      
      //Return Success Data Set to be create/update on actual table
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);
      $customError = 0;

      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet))
      {
        $process_loc_rand_number = rand(100000000, 999999999);
        APIImportDetails::where('api_import_header_id',$header_id)->update(['process_loc_rand_number'=>$process_loc_rand_number,'updated_by'=>$lmsClientUserId]);
        DB::select('call routine_update_delete('.$process_loc_rand_number.')');
        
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
          if(!User::where('email',$val->c57)->where('client_id',$lmsClientId)->exists()) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $instructorId = User::where('email',$val->c57)->where('client_id',$lmsClientId)->first()->id;
          /*OMP Details Id*/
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
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

  public function deleteRoutine(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $errors = new MessageBag();
      //DB::beginTransaction();
      $header_data = [
        "module_name" =>  "routine_api",
        "status"      =>  1,
        "action"      => "d",
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      $header_id = APIImportHeader::createHeader($header_data);
      $value = $request->all();
      $import_details = [];
      $weekDays = isset($value['weekDays']) ? $value['weekDays'] : []; 
      $import_details = [
        'api_import_header_id'=> $header_id,
        'c1'                  => $value['termErpId'],
        'c2'                  => $value['courseErpId'],
        'c3'                  => $value['teacherEmail'],
        'c4'                  => $value['startDate'],
        'c5'                  => $value['endDate'],
        'c6'                  => $value['startTime'] ? date("H:i:s", strtotime($value['startTime'])) : NULL,
        'c7'                  => $value['duration'],
        'c14'                 => in_array('sun', $weekDays) ? 'sun' : null,
        'c15'                 => in_array('mon', $weekDays) ? 'mon' : null,
        'c16'                 => in_array('tue', $weekDays) ? 'tue' : null,
        'c17'                 => in_array('wed', $weekDays) ? 'wed' : null,
        'c18'                 => in_array('thu', $weekDays) ? 'thu' : null,
        'c19'                 => in_array('fri', $weekDays) ? 'fri' : null,
        'c20'                 => in_array('sat', $weekDays) ? 'sat' : null,
        'created_by'          => $lmsClientUserId,
      ];
      $sectionErpIdStart = 0;
      for($i=21; $i<=46;$i++)
      {
        $import_details['c'.$i] = (isset($value['sectionErpId'][$sectionErpIdStart]) && $value['sectionErpId'][$sectionErpIdStart] ? $value['sectionErpId'][$sectionErpIdStart] : NULL);
        $sectionErpIdStart++;
      }
      $customParamStart = 1;
      for($i=47; $i<=56;$i++)
      {
        $import_details['c'.$i] = (isset($value['param'.$customParamStart]) && $value['param'.$customParamStart] ? $value['param'.$customParamStart] : NULL);
        $customParamStart++;
      }
      //Insert details data into adm_tran_api_import_details table
      APIImportDetails::createAPIHeaderDetails($import_details);

      //DB::commit();

      //Validate API details data
      $validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');

      //Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      //Update Transaction ID to adm_tran_api_import_details Table
      $update_id = APIImportDetails::updateTransactionId(['headerID' => $header_id, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);

      //Return Success Data Set to be create/update on actual table
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);

      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet))
      {
        $process_loc_rand_number = rand(100000000, 999999999);
        APIImportDetails::where('api_import_header_id',$header_id)->update(['process_loc_rand_number'=>$process_loc_rand_number,'updated_by'=>$lmsClientUserId]);
        DB::select('call routine_update_delete('.$process_loc_rand_number.')');
        $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
      }
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }

  public function getStudentListByClass(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
				'startDate' => 'required',
        'startTime'  => 'required',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      $startDate = Carbon::createFromFormat('d-m-Y',$request->get('startDate'))->format('Y-m-d');
      $startTime = date("H:i:s", strtotime($request->get('startTime') . ' +1 seconds'));
      $courseErpId = $request->has('courseErpId') ? $request->get('courseErpId') : NULL;
      $teacherEmail = $request->has('teacherEmail') ? $request->get('teacherEmail') : NULL;
      $sectionErpId = $request->has('sectionErpId') ? $request->get('sectionErpId') : NULL;
      $param1 = $request->has('param1') ? $request->get('param1') : NULL;
      $param2 = $request->has('param2') ? $request->get('param2') : NULL;
      $param3 = $request->has('param3') ? $request->get('param3') : NULL;
      $param4 = $request->has('param4') ? $request->get('param4') : NULL;
      $param5 = $request->has('param5') ? $request->get('param5') : NULL;
      $param6 = $request->has('param6') ? $request->get('param6') : NULL;
      $param7 = $request->has('param7') ? $request->get('param7') : NULL;
      $param8 = $request->has('param8') ? $request->get('param8') : NULL;
      $param9 = $request->has('param9') ? $request->get('param9') : NULL;
      $param10 = $request->has('param10') ? $request->get('param10') : NULL;
      
      $routineData = DB::table('adm_tran_routine as r')
        ->join('adm_tran_routine_header as rh','rh.routine_header_id','r.routine_header_id')
        ->join('users as u','u.id','r.user_id')
        ->leftJoin('courses as c','c.id','r.course_id')
        ->leftJoin('adm_mst_courses as cm','cm.mst_courses_id','c.mst_courses_id')
        ->where('r.date',$startDate)
        ->where('r.start_time',$startTime)
        ->when($courseErpId, function ($query, $courseErpId) {
          return $query->where('cm.erp_id', $courseErpId);
        })
        ->when($teacherEmail, function ($query, $teacherEmail) {
          return $query->where('u.email', $teacherEmail);
        })
        ->when($param1, function ($query, $param1) {
          return $query->where('rh.param1', $param1);
        })
        ->when($param2, function ($query, $param2) {
          return $query->where('rh.param2', $param2);
        })
        ->when($param3, function ($query, $param3) {
          return $query->where('rh.param3', $param3);
        })
        ->when($param4, function ($query, $param4) {
          return $query->where('rh.param4', $param4);
        })
        ->when($param5, function ($query, $param5) {
          return $query->where('rh.param5', $param5);
        })
        ->when($param6, function ($query, $param6) {
          return $query->where('rh.param6', $param6);
        })
        ->when($param7, function ($query, $param7) {
          return $query->where('rh.param7', $param7);
        })
        ->when($param8, function ($query, $param8) {
          return $query->where('rh.param8', $param8);
        })
        ->when($param9, function ($query, $param9) {
          return $query->where('rh.param9', $param9);
        })
        ->when($param10, function ($query, $param10) {
          return $query->where('rh.param10', $param10);
        })
        ->select('r.*');
      if($routineData->exists())
      {
        $classId = $routineData->first()->routine_id;
        $result = RoutineModel::getClassStudents($classId);
        $result_data = array();
        foreach($result as $student)
        {
          if($student->user_img && ImageHelper::file_exists_check('profile_img/'.$student->user_img,$lmsClientId)) {
            $user_img = AWS_PATH_SHOW.'/profile_img/'.$student->user_img;
          } else {
            $user_img = NULL;
          }
          $result_data[] = array(
            "student_id" => (int)$student->user_id,
            "student_uid" => (string)$student->identification_number,
            "student_name" => (string)$student->full_name,
            "student_image" => $user_img,
            "present" => (string)$student->attendence_type
          );
        }

        if(isset($result_data) && !empty($result_data)){
        	$this->data['student_list'] = $result_data;
        } else {
        	$this->data['student_list'] = null;
        }
        
        return $this->sendResponse($this->data, '', 'array');
      }




    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }

  public function APIImportIndividualData(Request $request)
  {

    if($request->post()) 
    {
      try {
        $lmsClientUserId = Auth::user()->id;
				$lmsClientId = Auth::user()->client_id;
        $rand_number_is_unique = Str::uuid()->toString();
        $slug = $request->input('slug');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));
        $headerID = $request->input('api_import_header_id');
        //dd(['headerID' => $headerID, 'updated_by'=>$lmsClientId, 'rand_no'=>$rand_number_is_unique]);
				$update_id = APIImportDetails::updateTransactionIdWithOutAPI(['headerID' => $headerID, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$rand_number_is_unique]);
        //dd($rand_number_is_unique);
				$getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $rand_number_is_unique]);	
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
              $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n','rand_upload_lock'=> NULL]);
              continue;
            }
            $activeCourseId = $course_details->id;
            $description = $course_details->title;
            $startTime = strtotime(date("H:i", strtotime($val->c6)));
            if(!User::where('email',$val->c3)->where('client_id',$lmsClientId)->exists()) {
              $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n','rand_upload_lock'=> NULL]);
              continue;
            }
            $instructorId = User::where('email',$val->c3)->where('client_id',$lmsClientId)->first()->id;
            /*OMP Details Id*/
            $omp_details_id = null;
            if($val->c10 != 'off' && $val->c11 != '3') {
              $omp_details_id=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$val->c11)->first()->omp_details_id;
            }
            $inputData=[
              'routine_type'=>$val->c10,
              'online_platform' => $val->c11 ? $val->c11 : 1,
              'category_id' => $val->c8 ? $val->c8 : NULL,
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
              'location'=>$val->c13 ? $val->c13 : NULL,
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
              'created_by'=>Auth::user()->id,
            ];
            $customParamStart = 1;
            for($i=47; $i<=56;$i++)
            {
              $field = 'c'.$i;
              $inputData['param'.$customParamStart] = $val->$field;
              $customParamStart++;
            }
          }
          if($inputData)
          {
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
                $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n','rand_upload_lock'=> NULL]);
                DB::select("
                  DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineInsertId;
                  DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
                ");
              }
              RoutineModel::insertRoutineData($routineInsertId);
              $update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
            }
          }
        }
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
        return redirect()->route('development_mode.api_import');
        //=====================================================// 
      }
      catch(Exception $e) { 
				dd($e);  
        //DB::rollback(); 
        return back();
      }
    }



  }

}