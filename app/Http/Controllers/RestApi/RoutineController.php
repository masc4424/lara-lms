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
        'items.*.termErpId' => 'required|exists:adm_trn_term,erp_id',
        'items.*.courseErpId' => 'required|exists:adm_mst_courses,erp_id',
        'items.*.teacherEmail' => 'required|email|exists:users,email',
        'items.*.allowForAllSections' => 'required|in:y,n',
        // 'items.*.sectionErpId' => 'nullable|exists:adm_mst_section,erp_id',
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

        if(!Course::where('term_id',$termId)->where('mst_courses_id',$courseId)->where('client_id',$lmsClientId)->exists()) {
          $validator->after(function ($validator) use ($index) {
              $validator->errors()->add("items.$index.courseErpId", "This Course is not active for this term");
          });
        }

        if(isset($item['allowForAllSections']) && $item['allowForAllSections'] === 'n') {
          $validator->after(function ($validator) use ($item, $index, $courseId) {
            if(!is_array($item['sectionErpId'])) {
              $validator->errors()->add("items.$index.sectionErpId", "The sectionErpId field should be an array and required atleast one sectionErpId");
            } else {
              $courseSectionErpIds = DB::table('adm_trn_course_user as cu')
                                       ->join('courses as c','c.id','cu.course_id')
                                       ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                       ->where('c.mst_courses_id',$courseId)
                                       ->whereNotNull('sec.erp_id')
                                       ->groupBy('cu.section_id')
                                       ->pluck('sec.erp_id');
              if($courseSectionErpIds->isEmpty()) {
                $validator->errors()->add("items.$index.sectionErpId", "The sectionErpId field value are not correct with the course");
              } else {
                foreach($item['sectionErpId'] as $sectionErpId)
                {
                  if (!$courseSectionErpIds->contains($sectionErpId)) {
                    $validator->errors()->add("items.$index.sectionErpId", "The sectionErpId field value are not correct with the course");
                  }
                }
              }
            }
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
          'c5'                  => $value['routineCategoryErpId'],
          'c6'                  => $value['semesterErpId'],
          'c7'                  => $value['routineMode'] ?? 'off',
          'c8'                  => $value['routinePlatform'] ?? '1',
          'c9'                  => $value['venueErpId'],
          'c10'                 => $value['isRepetition'],
          'c11'                 => $value['startDate'],
          'c12'                 => $value['endDate'],
          'c13'                 => $value['startTime'],
          'c14'                 => $value['duration'],
          'c15'                 => $value['routineJoinLink'],
          'c16'                 => in_array('sun', $weekDays) ? 'sun' : null,
          'c17'                 => in_array('mon', $weekDays) ? 'mon' : null,
          'c18'                 => in_array('tue', $weekDays) ? 'tue' : null,
          'c19'                 => in_array('wed', $weekDays) ? 'wed' : null,
          'c20'                 => in_array('thu', $weekDays) ? 'thu' : null,
          'c21'                 => in_array('fri', $weekDays) ? 'fri' : null,
          'c22'                 => in_array('sat', $weekDays) ? 'sat' : null,
          'c23'                 => (isset($value['sectionErpId'][0]) && $value['sectionErpId'][0] ? $value['sectionErpId'][0] : NULL),
          'c24'                 => (isset($value['sectionErpId'][1]) && $value['sectionErpId'][1] ? $value['sectionErpId'][1] : NULL),
          'c25'                 => (isset($value['sectionErpId'][2]) && $value['sectionErpId'][2] ? $value['sectionErpId'][2] : NULL),
          'c26'                 => (isset($value['sectionErpId'][3]) && $value['sectionErpId'][3] ? $value['sectionErpId'][3] : NULL),
          'c27'                 => (isset($value['sectionErpId'][4]) && $value['sectionErpId'][4] ? $value['sectionErpId'][4] : NULL),
          'c28'                 => (isset($value['sectionErpId'][5]) && $value['sectionErpId'][5] ? $value['sectionErpId'][5] : NULL),
          'c29'                 => (isset($value['sectionErpId'][6]) && $value['sectionErpId'][6] ? $value['sectionErpId'][6] : NULL),
          'c30'                 => (isset($value['sectionErpId'][7]) && $value['sectionErpId'][7] ? $value['sectionErpId'][7] : NULL),
          'c31'                 => (isset($value['sectionErpId'][8]) && $value['sectionErpId'][8] ? $value['sectionErpId'][8] : NULL),
          'c32'                 => (isset($value['sectionErpId'][9]) && $value['sectionErpId'][9] ? $value['sectionErpId'][9] : NULL),
          'c33'                 => (isset($value['sectionErpId'][10]) && $value['sectionErpId'][10] ? $value['sectionErpId'][10] : NULL),
          'c34'                 => (isset($value['sectionErpId'][11]) && $value['sectionErpId'][11] ? $value['sectionErpId'][11] : NULL),
          'c35'                 => (isset($value['sectionErpId'][12]) && $value['sectionErpId'][12] ? $value['sectionErpId'][12] : NULL),
          'c36'                 => (isset($value['sectionErpId'][13]) && $value['sectionErpId'][13] ? $value['sectionErpId'][13] : NULL),
          'c37'                 => (isset($value['sectionErpId'][14]) && $value['sectionErpId'][14] ? $value['sectionErpId'][14] : NULL),
          'c38'                 => (isset($value['sectionErpId'][15]) && $value['sectionErpId'][15] ? $value['sectionErpId'][15] : NULL),
          'c39'                 => (isset($value['sectionErpId'][16]) && $value['sectionErpId'][16] ? $value['sectionErpId'][16] : NULL),
          'c40'                 => (isset($value['sectionErpId'][17]) && $value['sectionErpId'][17] ? $value['sectionErpId'][17] : NULL),
          'c41'                 => (isset($value['sectionErpId'][18]) && $value['sectionErpId'][18] ? $value['sectionErpId'][18] : NULL),
          'c42'                 => (isset($value['sectionErpId'][19]) && $value['sectionErpId'][19] ? $value['sectionErpId'][19] : NULL),
          'c43'                 => (isset($value['sectionErpId'][20]) && $value['sectionErpId'][20] ? $value['sectionErpId'][20] : NULL),
          'c44'                 => (isset($value['sectionErpId'][21]) && $value['sectionErpId'][21] ? $value['sectionErpId'][21] : NULL),
          'c45'                 => (isset($value['sectionErpId'][22]) && $value['sectionErpId'][22] ? $value['sectionErpId'][22] : NULL),
          'c46'                 => (isset($value['sectionErpId'][23]) && $value['sectionErpId'][23] ? $value['sectionErpId'][23] : NULL),
          'c47'                 => (isset($value['sectionErpId'][24]) && $value['sectionErpId'][24] ? $value['sectionErpId'][24] : NULL),
          'c48'                 => (isset($value['sectionErpId'][25]) && $value['sectionErpId'][25] ? $value['sectionErpId'][25] : NULL),
          'c49'                 => (isset($value['param1']) && $value['param1'] ? $value['param1'] : NULL),
          'c50'                 => (isset($value['param2']) && $value['param2'] ? $value['param2'] : NULL),
          'c51'                 => (isset($value['param3']) && $value['param3'] ? $value['param3'] : NULL),
          'c52'                 => (isset($value['param4']) && $value['param4'] ? $value['param4'] : NULL),
          'c53'                 => (isset($value['param5']) && $value['param5'] ? $value['param5'] : NULL),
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
          // $sectionId = NULL;
          // if($val->c5) {
          //   $sectionId = SectionModel::getSectionIdByErpId($val->c5,$lmsClientId);
          // }
          $course_details = Course::where('mst_courses_id',$courseId)->where('term_id',$termId)->where('client_id',$lmsClientId)->first();
          if(empty($course_details)) {
            $customError++;
            continue;
          }
          $activeCourseId = $course_details->id;
          $description = $course_details->title;
          $startTime = strtotime(date("H:i", strtotime($val->c13)));
          $instructorId = User::where('email',$val->c3)->where('client_id',$lmsClientId)->first()->id;
          /*OMP Details Id*/
          $omp_details_id = null;
          if($val->c7 != 'off' && $val->c8 != '3') {
            $omp_details_id=OMPDetailsModel::where('client_id',$lmsClientId)->where('is_active','y')->where('omp_id',$val->c8)->first()->omp_details_id;
          }
          $inputData=[
            'routine_type'=>$val->c7,
            'online_platform' => $val->c8 ? $val->c8 : 1,
            'category_id' => $val->c5 ? $val->c5 : NULL,
            'routine_categories'=>'Classes',
            'term_id'=>$termId,
            'course_id'=>$activeCourseId,
            'user_id'=>$instructorId,
            'class_joining_link' => $val->c15 ? $val->c15 : NULL,
            'is_repeat'=>$val->c10,
            'start_date'=>Carbon::createFromFormat('d-m-Y',$val->c11)->format('Y-m-d'),
            'end_date'=>$val->c10=='y' ? Carbon::createFromFormat('d-m-Y',$val->c12)->format('Y-m-d') : Carbon::createFromFormat('d-m-Y',$val->c11)->format('Y-m-d'),
            'start_time'=>date("H:i:s", strtotime($val->c13 . ' +1 seconds')),
            'end_time'=>date("H:i:s", strtotime('+'.(int)$val->c14.' minutes +1 seconds', $startTime)),
            'duration'=>$val->c14,
            'location'=>$val->c9 ? $val->c9 : NULL,
            'description'=>$description,
            'omp_details_id'=>$omp_details_id,
            'param1'=>$val->c49,
            'param2'=>$val->c50,
            'param3'=>$val->c51,
            'param4'=>$val->c52,
            'param5'=>$val->c53,
            'client_id'=>$lmsClientId,
            'created_by'=>$lmsClientUserId,
          ];
          if($val->c10=='y')
          {
            $inputData['sun']= ($val->c16=='sun') ? 'y' : 'n';
            $inputData['mon']= ($val->c17=='mon') ? 'y' : 'n';
            $inputData['tue']= ($val->c18=='tue') ? 'y' : 'n';
            $inputData['wed']= ($val->c19=='wed') ? 'y' : 'n';
            $inputData['thu']= ($val->c20=='thu') ? 'y' : 'n';
            $inputData['fri']= ($val->c21=='fri') ? 'y' : 'n';
            $inputData['sat']= ($val->c22=='sat') ? 'y' : 'n';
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
              $sections = [];
              for($i=23; $i<=48; $i++)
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