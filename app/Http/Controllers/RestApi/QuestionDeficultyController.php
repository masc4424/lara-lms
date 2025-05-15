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
use App\ExaminationNameModel;
use App\QuestionDifficultyModel;

use DB;
use Validator;
use Carbon\Carbon;

class QuestionDeficultyController extends BaseController
{
	protected $data;

  public function getupsertQuestionDeficulty(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      if($erp_id) {
        $results = QuestionDifficultyModel::where('client_id',$lmsClientId)->where('erp_id',$erp_id)->first(['erp_id','name']);
      } else {
        $results = QuestionDifficultyModel::where('client_id',$lmsClientId)->get(['erp_id','name']);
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

  public function upsertQuestionDeficulty(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
        '*.erpId' => 'required',
        '*.name' => 'required'
      ]);
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      //DB::beginTransaction();
      $header_data = [
        "module_name" =>  "exam_type_api",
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
          'c2'                  => $value['name'],
          'created_by'          => $lmsClientUserId,
          'is_active'       => 'n',
          //'record_status'       => 'y'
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
          $exists = QuestionDifficultyModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'        => $val->c2,
              'updated_by'  => $lmsClientUserId
            ];
            //Update Records
            QuestionDifficultyModel::updateQuestionDeficultyByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'        => $val->c2,
              'client_id'   => $lmsClientId,
              'created_by'  => $lmsClientUserId,
              'erp_id'      => $val->c1
            ];
          }
        }
        //Insert Records
        //dd($insertData);
        $result = QuestionDifficultyModel::insertQuestionDeficultyByErpId($insertData);

        $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y']);

      }
      //Response Set
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      //DB::commit();
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
      dd($e);
      return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}
}