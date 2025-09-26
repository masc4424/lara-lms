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
use Session;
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
      $results =  DB::table('adm_mst_university_program as up')
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','up.academic_struct_id')
                    ->leftJoin('adm_mst_award as a', 'a.award_id', 'up.award_id')
                    ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'up.duration')
                    ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', 'up.degree_type_id')
                    ->where('up.client_id',$lmsClientId)
                    ->select(
                      'up.erp_id as erpId',
                      'up.code as programCode',
                      'up.name as programName',
                      'ast.erp_id as departmentErpId',
                      'ast.name as departmentErpName',
                      'a.erp_id as levelOfStudyErpId',
                      'a.name as levelOfStudyErpName',
                      'amp.erp_id as semesterDurationErpId',
                      'amp.name as semesterDurationErpName',
                      'dt.erp_id as degreeErpId',
                      'dt.name as degreeErpName'
                    );
      if($erp_id) {
        $results = $results->where('up.erp_id',$erp_id)->first();
      } else {
        $results = $results->get();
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
      //DB::beginTransaction();
      $header_data = [
        "module_name" =>  "program_api",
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
          'c5'                  => $value['degreeErpId'],
          'c6'                  => $value['levelOfStudyErpId'],
          'c7'                  => $value['semesterDurationErpId'],
          'c8'                  => !empty($value['status']) ? $value['status'] : 'y',  
          'created_by'          => $lmsClientUserId
        ];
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
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet)){
        $insertData = [];
        foreach($getSuccessDataSet as $val){
          $match = [
            'client_id' => $lmsClientId,
            'erp_id'    => $val->c1,
          ];
          $academic_struct_id = AcademicStructModel::getDepartmentIdByErpId($val->c4,$lmsClientId);
          if(!$academic_struct_id) {
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
          $exists = UniversityProgramModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                => $val->c2,
              'code'                => $val->c3,
              'academic_struct_id'  => $academic_struct_id,
              'degree_type_id'      => DegreeTypeModel::getDegreeTypeIdByErpId($val->c5,$lmsClientId),
              'award_id'            => AwardModel::getAwardIdByErpId($val->c6,$lmsClientId),
              'duration'            => ProgramModel::getSemesterIdByErpId($val->c7,$lmsClientId),
              'is_active'          => ($val->c8 && ($val->c8 == 'n')) ? 'n' : 'y',
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            UniversityProgramModel::updateProgramByErpId($update_data,$match);
            $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
          } else {
            $insertData[] = [
              'name'                => $val->c2,
              'code'                => $val->c3,
              'academic_struct_id'  => $academic_struct_id,
              'degree_type_id'      => DegreeTypeModel::getDegreeTypeIdByErpId($val->c5,$lmsClientId),
              'award_id'            => AwardModel::getAwardIdByErpId($val->c6,$lmsClientId),
              'duration'            => ProgramModel::getSemesterIdByErpId($val->c7,$lmsClientId),
              'is_active'          => ($val->c8 && ($val->c8 == 'n')) ? 'n' : 'y',
              'client_id'           => $lmsClientId,
              'created_by'          => $lmsClientUserId,
              'erp_id'              => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) UniversityProgramModel::insertProgramByErpId($insertData);
        $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
      }
      //Response Set
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      DB::commit();
      return $this->sendResponse($response,'', 'object');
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
        $transactionId = Str::uuid()->toString();
        $slug = $request->input('slug');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));
        $headerID = $request->input('api_import_header_id');
				$update_id = APIImportDetails::updateTransactionIdWithOutAPI(['headerID' => $headerID, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);
				$getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);	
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
                'academic_struct_id'  => AcademicStructModel::getDepartmentIdByErpId($val->c4,$lmsClientId),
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
                'academic_struct_id'  => AcademicStructModel::getDepartmentIdByErpId($val->c4,$lmsClientId),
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
          $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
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

  public function deleteProgram(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));

    try {
      $header_data = [
        "module_name" => "program_api",
        "status"      => 1,
        "action"      => "d",
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      $header_id = APIImportHeader::createHeader($header_data);

      $validator = Validator::make($request->all(), [
        'erpId' => 'required'
      ]);

      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }

      $erpId = $request->erpId;
      $program = UniversityProgramModel::where('erp_id', $erpId)->where('client_id', $lmsClientId)->first();

      if (!$program) {
        return $this->sendError("Program not found for erpId: {$erpId}", 404);
      }

      $program_name = $program->name;
      $program->delete();

      return $this->sendResponse(['program_name' => $program_name], "Program deleted successfully", 'object');
    } catch (\Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }
}