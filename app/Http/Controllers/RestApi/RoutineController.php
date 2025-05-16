<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

use DB;
use Validator;
use Carbon\Carbon;

use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\OMPDetailsModel;
use App\MstCourse;
use App\User;
use App\Course;
use App\CommonModel;
use App\Terms;
use App\RoutineHeaderModel;
use App\RoutineModel;
use App\SectionModel;

class RoutineController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function createRoutine(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $rules = [
        'items' => 'required|array',
        'items.*.termErpId' => 'required|exists:adm_trn_term,erp_id',
        'items.*.courseErpId' => 'required|exists:adm_mst_courses,erp_id',
        'items.*.teacherEmail' => 'required|email|exists:users,email',
        'items.*.allowForAllSections' => 'required|in:y,n',
        'items.*.sectionErpId' => 'nullable|exists:adm_mst_section,erp_id',
        'items.*.routineCategoryErpId' => 'nullable|exists:adm_mst_routine_categories,erp_id',
        'items.*.semesterErpId' => 'nullable|exists:adm_mst_program,erp_id',
        'items.*.routineMode' => 'required|in:on,off',
        'items.*.routinePlatform' => 'nullable|required_if:items.*.routineMode,on|in:1,3',
        'items.*.venueErpId' => 'required_if:items.*.routineMode,off|exists:adm_tran_venue,erp_id',
        'items.*.isRepetition' => 'required|in:y,n',
        'items.*.startDate' => 'required|date_format:d-m-Y',
        'items.*.startTime' => 'required|date_format:h:i A',
        'items.*.duration' => 'required|integer',
      ];

      // Base validation
      $validator = Validator::make(['items' => $request->all()], $rules);

      // Manually loop to apply conditional rules per item
      foreach ($request->all() as $index => $item) {
        $termId = Terms::getTermIdByErpId($item['termErpId'],$lmsClientId);
        $courseId = MstCourse::getCourseIdByErpId($item['courseErpId'],$lmsClientId);

        if(!DB::table('adm_trn_course_user as cu')->join('users as u','u.id','cu.user_id')->where('u.email',$item['teacherEmail'])->where('cu.term_id',$termId)->exists()) {
          $validator->after(function ($validator) use ($index) {
              $validator->errors()->add("items.$index.teacherEmail", "Teacher has not assigned with the course");
          });
        }

        if (isset($item['isRepetition']) && $item['isRepetition'] === 'y') {
            $validator->after(function ($validator) use ($item, $index) {
                if (empty($item['endDate'])) {
                    $validator->errors()->add("items.$index.endDate", "The endDate field is required when isRepetition is 'y'.");
                }

                if (empty($item['weekDays']) || !is_array($item['weekDays'])) {
                    $validator->errors()->add("items.$index.weekDays", "The weekDays field is required when isRepetition is 'y'.");
                } else {
                    foreach ($item['weekDays'] as $day) {
                        if (!in_array($day, ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'])) {
                            $validator->errors()->add("items.$index.weekDays", "Invalid weekday value: $day");
                        }
                    }
                }
            });
        }

        if (
            isset($item['routineMode'], $item['routinePlatform']) &&
            $item['routineMode'] === 'on' && (int)$item['routinePlatform'] === 3 &&
            empty($item['routineJoinLink'])
        ) {
            $validator->after(function ($validator) use ($index) {
                $validator->errors()->add("items.$index.routineJoinLink", "The routineJoinLink field is required when platform is 3 and routine mode is on.");
            });
        }
      }
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      //DB::beginTransaction();
      $header_data = [
        "module_name" =>  "routine",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      $header_id = APIImportHeader::createHeader($header_data);
      $import_details = [];
      foreach($request->all() as $value)
      {
        $weekDays = isset($value['weekDays']) ? $value['weekDays'] : []; 
        $import_details[] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['termErpId'],
          'c2'                  => $value['courseErpId'],
          'c3'                  => $value['teacherEmail'],
          'c4'                  => $value['allowForAllSections'],
          'c5'                  => $value['sectionErpId'],
          'c6'                  => $value['routineCategoryErpId'],
          'c7'                  => $value['semesterErpId'],
          'c8'                  => $value['routineMode'] ?? 'off',
          'c9'                  => $value['routinePlatform'] ?? '1',
          'c10'                 => $value['venueErpId'],
          'c11'                 => $value['isRepetition'],
          'c12'                 => $value['startDate'],
          'c13'                 => $value['endDate'],
          'c14'                 => $value['startTime'],
          'c15'                 => $value['duration'],
          'c16'                 => $value['routineJoinLink'],
          'c17'                 => in_array('sun', $weekDays) ? 'sun' : null,
          'c18'                 => in_array('mon', $weekDays) ? 'mon' : null,
          'c19'                 => in_array('tue', $weekDays) ? 'tue' : null,
          'c20'                 => in_array('wed', $weekDays) ? 'wed' : null,
          'c21'                 => in_array('thu', $weekDays) ? 'thu' : null,
          'c22'                 => in_array('fri', $weekDays) ? 'fri' : null,
          'c23'                 => in_array('sat', $weekDays) ? 'sat' : null,
          'created_by'          => $lmsClientUserId,
          'record_status'       => 'y'
        ];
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
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet))
      {
        $inputData = [];
        foreach($getSuccessDataSet as $val){
          $termId = Terms::getTermIdByErpId($val->c1,$lmsClientId);
          $courseId = MstCourse::getCourseIdByErpId($val->c2,$lmsClientId);
          $sectionId = NULL;
          if($val->c5) {
            $sectionId = SectionModel::getSectionIdByErpId($val->c5,$lmsClientId);
          }
          $course_details = Course::where('mst_courses_id',$courseId)->where('term_id',$termId)->where('client_id',$lmsClientId)->first();
          if(empty($course_details)) {
            $customError++;
            continue;
          }
          $activeCourseId = $course_details->id;
          $description = $course_details->title;
          $startTime = strtotime(date("H:i", strtotime($val->c14)));
          $instructorId = User::where('email',$val->c3)->where('client_id',$lmsClientId)->first()->id;
          /*OMP Details Id*/
          $omp_details_id = null;
          if($val->c8 != 'off' && $val->c9 != '3') {
            $omp_details_id=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$val->c9)->first()->omp_details_id;
          }
          $inputData=[
            'routine_type'=>$val->c8,
            'online_platform' => $val->c9 ? $val->c9 : 1,
            'category_id' => $val->c6 ? $val->c6 : NULL,
            'routine_categories'=>'Classes',
            'term_id'=>$termId,
            'course_id'=>$activeCourseId,
            'user_id'=>$instructorId,
            'class_joining_link' => $val->c16 ? $val->c16 : NULL,
            'is_repeat'=>$val->c11,
            'start_date'=>Carbon::createFromFormat('d-m-Y',$val->c12)->format('Y-m-d'),
            'end_date'=>$val->c11=='y' ? Carbon::createFromFormat('d-m-Y',$val->c13)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$val->c12)->format('Y-m-d'),
            'start_time'=>date("H:i:s", strtotime($val->c14 . ' +1 seconds')),
            'end_time'=>date("H:i:s", strtotime('+'.(int)$val->c15.' minutes +1 seconds', $startTime)),
            'duration'=>$val->c15,
            'location'=>$val->c10 ? $val->c10 : NULL,
            'description'=>$description,
            'omp_details_id'=>$omp_details_id,
            'client_id'=>$lmsClientId,
            'created_by'=>$lmsClientUserId,
          ];
          if($val->c11=='y')
          {
            $inputData['sun']= ($val->c17=='sun') ? 'y' : 'n';
            $inputData['mon']= ($val->c18=='mon') ? 'y' : 'n';
            $inputData['tue']= ($val->c19=='tue') ? 'y' : 'n';
            $inputData['wed']= ($val->c20=='wed') ? 'y' : 'n';
            $inputData['thu']= ($val->c21=='thu') ? 'y' : 'n';
            $inputData['fri']= ($val->c22=='fri') ? 'y' : 'n';
            $inputData['sat']= ($val->c23=='sat') ? 'y' : 'n';
          }
          else
          {
            $inputData['sun']='y';
            $inputData['mon']='y';
            $inputData['tue']='y';
            $inputData['wed']='y';
            $inputData['thu']='y';
            $inputData['fri']='y';
            $inputData['sat']='y';
          }
        }
        if($inputData)
        {
          $routineInsertId = RoutineHeaderModel::insertGetId($inputData);
          if($routineInsertId)
          {
            //ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
            if($val->c4 == 'y') {
              $sections = DB::table('adm_trn_course_user as cu');
              $sections = $sections->join('adm_mst_section',function($join) {
                $join->on('cu.section_id','adm_mst_section.section_id');  
              });
              $sections = $sections->where('cu.course_id', $activeCourseId);
              $sections = $sections->groupBy('adm_mst_section.section_id');
              $sections = $sections->pluck('adm_mst_section.section_id')->all();
            } else {
              $sections = isset($sectionId) ?  array($sectionId) : [];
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
              DB::select("
                DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineInsertId;
                DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineInsertId;
              ");
            }
            RoutineModel::insertRoutineData($routineInsertId);
            //DB::commit();
          }
        }
      }
      $response = APIImportDetails::responseSuccessFailure($transactionId,$customError);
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
      $validator = Validator::make($request->all(), [
        'termErpId' => 'required|exists:adm_trn_term,erp_id',
        'courseErpId' => 'required|exists:adm_mst_courses,erp_id',
        'teacherEmail' => 'required|email|exists:users,email',
        'startDate' => 'required|date_format:d-m-Y',
        'startTime' => 'required|date_format:h:i A'
      ]);
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      $termId = Terms::getTermIdByErpId($request->termErpId,$lmsClientId);
      $courseId = MstCourse::getCourseIdByErpId($request->courseErpId,$lmsClientId);
      $course_details = Course::where('mst_courses_id',$courseId)->where('term_id',$termId)->where('client_id',$lmsClientId)->first();
      $activeCourseId = $course_details->id;
      $instructorId = User::where('email',$request->teacherEmail)->where('client_id',$lmsClientId)->first()->id;
      $date = Carbon::createFromFormat('d-m-Y',$request->startDate)->format('Y-m-d');
      $startTime = date("H:i:s", strtotime($request->startTime . ' +1 seconds'));
      $routineQuery = DB::table('adm_tran_routine as r')->join('adm_tran_routine_header as rh','rh.routine_header_id','r.routine_header_id')
                         ->where('rh.term_id',$termId)->where('rh.course_id',$activeCourseId)->where('r.date',$date)->where('r.start_time',$startTime);
      if($routineQuery->exists()){
        $singleRoutine = $routineQuery->first(['r.routine_header_id','r.routine_id']);
        $routineHeaderId = $singleRoutine->routine_header_id;
        $routineId = $singleRoutine->routine_id;
        RoutineModel::where('routine_id',$routineId)->delete();
        if(RoutineModel::where('routine_header_id',$routineHeaderId)->count()==0) {
          DB::select("
            DELETE  FROM `adm_tran_routine_header_section` WHERE `routine_header_id` = $routineHeaderId;
            DELETE  FROM `adm_tran_routine_header` WHERE `routine_header_id` = $routineHeaderId;
          ");
        }
        return $this->sendResponse('','Routine deleted successfully', 'object');
      } else {
        return $this->sendError('No Record found', 403);
      }
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }

}