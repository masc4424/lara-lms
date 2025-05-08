<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use App\Models\Api\APIImportHeader;
use App\Models\Api\APIImportDetails;

use DB;
use Validator;
use Carbon\Carbon;

class GenderController extends BaseController
{
	protected $data;
  protected $lms_client_id;

  public function createGender(Request $request)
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
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "gender",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      $header_id = APIImportHeader::createHeader($header_data);
      $inputData = [];
      foreach($request->all() as $gender)
      {
        $import_details[] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $gender['erpId'],
          'c2'                  => $gender['name'],
          'created_by'          => $lmsClientUserId
        ];
      }
      APIImportDetails::createAPIHeaderDetails($import_details);
      $validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');
      $rand_number_is_unique = rand();
      $update_id = DB::table('adm_tran_api_import_details')->where('api_import_header_id',$header_id)->update(['updated_by'=>$lmsClientId,'rand_upload_lock'=>$rand_number_is_unique]);
      DB::commit();
      return $this->sendResponse('','', 'object');
    } catch (Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

}