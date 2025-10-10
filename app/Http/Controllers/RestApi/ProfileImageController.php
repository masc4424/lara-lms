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
use App\Models\Api\AiAttendanceModel;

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
      $header_data = [
        "module_name" => "profile_image_api",
        "status"      => 1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];

      $header_id = APIImportHeader::createHeader($header_data);

      $import_details = [];

      $identificationNumber = $request->input('identification_number');
      $base64Image = $request->input('profile_image');


      
        $import_details[] = [
          'api_import_header_id' => $header_id,
          'c1'                   => $identificationNumber,
          'c2'                   => $base64Image,
          'created_by'           => $lmsClientUserId,
        ];
      

      // Insert into adm_tran_api_import_details
      APIImportDetails::createAPIHeaderDetails($import_details);

      // Validate API details
      DB::select('call ApiValidation(0,'.$header_id.')');

      // Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      // Update Transaction ID
      APIImportDetails::updateTransactionId([
        'headerID' => $header_id,
        'updated_by' => $lmsClientUserId,
        'rand_no' => $transactionId
      ]);

      // Get Success Data
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);
      if (!empty($getSuccessDataSet)) {
        foreach($getSuccessDataSet as $val) {
          $match = [
            'client_id'             => $lmsClientId,
            'identification_number' => $val->c1,
          ];

          $userExists = User::where([
            'client_id'             => $lmsClientId,
            'identification_number' => $identificationNumber
          ])->exists();

          if (!$val->c2 || !$userExists) {
            $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
          
          if (User::where($match)->exists()) {
            $file = ImageHelper::base64ToUploadedFile($val->c2);
            $response = AiAttendanceModel::syncProfileImageToAI($val->c1,$file);
            if($response['success'])
            {
              //Upload image
              $filename = ImageHelper::base64convertTofile($val->c2, 'profile_img', $val->c1, $user->user_img ?? null, $lmsClientId);

              User::where($match)->update([
                'user_img'   => $filename,
                'user_img_sync_with_ai' => (isset($response['success']) && $response['success']==1) ? 'y' : 'n',
                'updated_by' => $lmsClientUserId
              ]);
            }
            else
            {
              $update_id = APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
              continue;
            } 
          }
        }

        APIImportDetails::where('rand_upload_lock',$transactionId)
          ->where('record_status','y')
          ->update([
              'updated_by'=>$lmsClientUserId,
              'is_active' => 'n'
          ]);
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