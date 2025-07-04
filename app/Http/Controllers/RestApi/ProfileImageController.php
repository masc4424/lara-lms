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
use App\Helpers\ImageHelper;

use App\User;
use DB;
use Session;
use Validator;
use Carbon\Carbon;

class ProfileImageController extends BaseController
{
	protected $data;

  public function upsertUserProfileImage(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));

    $user = User::where('id', $lmsClientUserId)->where('client_id', $lmsClientId)->first();

    if ($user) {
      Auth::setUser($user);
    } else {
        return response()->json(['error' => 'User not found'], 401);
    }


    DB::beginTransaction();
    try {
      // Insert header
      $header_data = [
        "module_name" => "profile_image_api",
        "status"      => 1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];

      $header_id = APIImportHeader::createHeader($header_data);

      $import_details = [];

      $identificationNumbers = $request->input('identification_number', []);
      $files = $request->file('profile_image', []);

      foreach ($identificationNumbers as $index => $identificationNumber) {
        $file = $files[$index];

        // Check if user exists for given client and identification number
        $userExists = User::where([
          'client_id'             => $lmsClientId,
          'identification_number' => $identificationNumber
        ])->exists();

        if ($file && $file->isValid() && $userExists) {
          $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

          if ($originalName === $identificationNumber) {
            $filename = ImageHelper::file_upload_with_OriginalName($file, 'profile_img');

            $import_details[] = [
              'api_import_header_id' => $header_id,
              'c1'                   => $identificationNumber,
              'c2'                   => $filename,
              'created_by'           => $lmsClientUserId,
            ];
          }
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
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet)){
        $insertData = [];
        foreach($getSuccessDataSet as $val)
        {
          $match = [
            'client_id'             => $lmsClientId,
            'identification_number' => $val->c1,
          ];
          $exists = User::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'user_img'            => $val->c2,
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            User::where($match)->update($update_data);
          }
        }
        $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
      }

      $response = APIImportDetails::responseSuccessFailure($transactionId);
      DB::commit();

      return $this->sendResponse($response, '', 'object');

    } catch (Exception $e) {
        DB::rollBack();
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }
}