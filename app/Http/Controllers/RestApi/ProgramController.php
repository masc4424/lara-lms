<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\UniversityProgramModel;
use App\AcademicStructModel;
use App\AwardModel;
use App\DegreeTypeModel;
use App\ProgramModel;

use DB;
use Validator;
use Carbon\Carbon;

class ProgramController extends BaseController
{
	protected $data;

  public function getPrograms(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      if($erp_id) {
        $results =  UniversityProgramModel::leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_university_program.academic_struct_id')
                                          ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
                                          ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
                                          ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', 'adm_mst_university_program.degree_type_id')
                                          ->where('adm_mst_university_program.client_id',$lmsClientId)
                                          ->where('adm_mst_university_program.erp_id',$erp_id)
                                          ->first([
                                            'adm_mst_university_program.erp_id as erpId',
                                            'adm_mst_university_program.code as programCode',
                                            'adm_mst_university_program.name as programName',
                                            'ast.erp_id as departmentErpId',
                                            'ast.name as departmentErpName',
                                            'a.erp_id as levelOfStudyErpId',
                                            'a.name as levelOfStudyErpName',
                                            'amp.erp_id as semesterDurationErpId',
                                            'amp.name as semesterDurationErpName',
                                            'dt.erp_id as degreeErpId',
                                            'dt.name as degreeErpName'
                                          ]);
      } else {
        $results =  UniversityProgramModel::leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_university_program.academic_struct_id')
                                          ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
                                          ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
                                          ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', 'adm_mst_university_program.degree_type_id')
                                          ->where('adm_mst_university_program.client_id',$lmsClientId)
                                          ->get([
                                            'adm_mst_university_program.erp_id as erpId',
                                            'adm_mst_university_program.code as programCode',
                                            'adm_mst_university_program.name as programName',
                                            'ast.erp_id as departmentErpId',
                                            'ast.name as departmentErpName',
                                            'a.erp_id as levelOfStudyErpId',
                                            'a.name as levelOfStudyErpName',
                                            'amp.erp_id as semesterDurationErpId',
                                            'amp.name as semesterDurationErpName',
                                            'dt.erp_id as degreeErpId',
                                            'dt.name as degreeErpName'
                                          ]);
      }
      if($results) {
        return $this->sendResponse($results,'Record(s) fetched successfully', 'object');
      } else {
        return $this->sendError('No records found', 404);
      }
      
    } catch (Exception $e) {
      return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }

  public function upsertPrograms(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
        '*.erpId'                 => 'required',
        '*.programName'           => 'required',
        '*.programCode'           => 'required',
        '*.departmentErpId'       => 'required|exists:adm_tran_academic_struct,erp_id',
        '*.degreeErpId'           => 'nullable|exists:adm_mst_degree_type,erp_id',
        '*.levelOfStudyErpId'     => 'nullable|exists:adm_mst_award,erp_id',
        '*.semesterDurationErpId' => 'nullable|exists:adm_mst_program,erp_id',
      ]);
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "program",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      $header_id = APIImportHeader::createHeader($header_data);
      $import_details = [];
      foreach($request->all() as $value)
      {
        $import_details[] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['programName'],
          'c3'                  => $value['programCode'],
          'c4'                  => $value['departmentErpId'],
          'c5'                  => $value['degreeErpId'] ?? NULL,
          'c6'                  => $value['levelOfStudyErpId'] ?? NULL,
          'c7'                  => $value['semesterDurationErpId'] ?? NULL,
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
      DB::commit();
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet)){
        $insertData = [];
        foreach($getSuccessDataSet as $val){
          $match = [
            'client_id' => $lmsClientId,
            'erp_id'    => $val->c1,
          ];
          $exists = UniversityProgramModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                => $val->c2,
              'code'                => $val->c3,
              'academic_struct_id'  => AcademicStructModel::getAccountIdByErpId($val->c4,$lmsClientId),
              'degree_type_id'      => DegreeTypeModel::getDegreeTypeIdByErpId($val->c5,$lmsClientId),
              'award_id'            => AwardModel::getAwardIdByErpId($val->c6,$lmsClientId),
              'duration'            => ProgramModel::getSemesterIdByErpId($val->c7,$lmsClientId),
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            UniversityProgramModel::updateProgramByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'                => $val->c2,
              'code'                => $val->c3,
              'academic_struct_id'  => AcademicStructModel::getAccountIdByErpId($val->c4,$lmsClientId),
              'degree_type_id'      => DegreeTypeModel::getDegreeTypeIdByErpId($val->c5,$lmsClientId),
              'award_id'            => AwardModel::getAwardIdByErpId($val->c6,$lmsClientId),
              'duration'            => ProgramModel::getSemesterIdByErpId($val->c7,$lmsClientId),
              'client_id'           => $lmsClientId,
              'created_by'          => $lmsClientUserId,
              'erp_id'              => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) UniversityProgramModel::insertProgramByErpId($insertData);
      }
      //Response Set
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      DB::commit();
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
      return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}
}