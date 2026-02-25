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
use App\User;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\SectionModel;

use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\Models\ChangeAcadmicInfoModel;
use Session;

class StudentAcademicInfoController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function updateStudentAcademicInfo(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "student_academic_api",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      $header_id = APIImportHeader::createHeader($header_data);
      $import_details = [];
      foreach($request->all() as $key=> $value)
      {
        $import_details[$key] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['userId'],
          'c2'                  => $value['termErpId'],
          'c3'                  => $value['programErpId'],
          'c4'                  => $value['semesterErpId'],
          'c5'                  => $value['sectionErpId'] ? $value['sectionErpId'] : NULL,
          'created_by'          => $lmsClientUserId,
        ];
        $courseErpIdStart = 0;
        for($i=6; $i<=56;$i++)
        {
          $import_details[$key]['c'.$i] = (isset($value['courseErpId'][$courseErpIdStart]) && $value['courseErpId'][$courseErpIdStart] ? $value['courseErpId'][$courseErpIdStart] : NULL);
          $courseErpIdStart++;
        }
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
        $inputData = [];
        foreach($getSuccessDataSet as $val)
        {
          $userId = User::getIdByEnrolmentId($val->c1,$lmsClientId);
          $termId = Terms::getTermIdByErpId($val->c2,$lmsClientId);
          $programId = UniversityProgramModel::getProgramIdByErpId($val->c3,$lmsClientId);
          $semesterId = ProgramModel::getSemesterIdByErpId($val->c4,$lmsClientId);
          if(empty($userId) || empty($termId) || empty($programId) || empty($semesterId))
          {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          
          if($val->c6 && empty($val->c5))
          {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $sectionId = SectionModel::getSectionIdByErpId($val->c5,$lmsClientId);
          //return $this->sendResponse([$userId,$termId,$programId,$semesterId,$sectionId],'', 'object');
          $coursesIds = [];
          for($i=6; $i<=56; $i++)
          {
            $field = 'c'.$i;
            if(!empty($val->$field)) {
              $erp_id = $val->$field;
              $course_details = DB::table('courses as c')
                                  ->join('adm_mst_courses as mc', function($join) use ($erp_id) {
                                    $join->on('mc.mst_courses_id','c.mst_courses_id')
                                        ->where('mc.erp_id',$erp_id);
                                  })
                                  ->join('adm_mst_university_program_course as upc', function($join) use ($programId) {
                                    $join->on('upc.mst_courses_id','c.mst_courses_id')
                                        ->where('upc.university_program_id',$programId);
                                  })
                                  ->join('adm_mst_university_program_course_semester as upcs', function($join) use ($semesterId) {
                                    $join->on('upcs.university_program_course_id','upc.university_program_course_id')
                                        ->where('upcs.program_id',$semesterId);
                                  })
                                  ->select('c.id');
              if($course_details->exists())
              {
                $coursesIds[] = $course_details->first('id')->id;
              }
              else
              {
                $coursesIds[] = NULL;
              }
            }
          }
          if(count($coursesIds) > 0 && in_array(null, $coursesIds, true)) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            $customError++;
            continue;
          }
          $inputData = [
            'user_id' => $userId,
            'term_id' => $termId,
            'university_program_id' => $programId,
            'program_id'  => $semesterId,
            'section_id'  => $sectionId,
            'courses' => $coursesIds
          ];
          //return $this->sendResponse($inputData,'', 'object');
          $pre_response = ChangeAcadmicInfoModel::updateAcademicInfo($inputData,$lmsClientUserId,$lmsClientId);
          if(isset($pre_response['success']) && $pre_response['success'] == true)
          {
            APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
          }
          else
          {
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
          }
        }
      }
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }

	public function APIImportIndividualData(Request $request)
  {
    if($request->post()) 
    {
      DB::beginTransaction();
      try {
				
      }
      catch(Exception $e) { 
				dd($e);  
        DB::rollback(); 
        return back();
      }
    }
  }



}