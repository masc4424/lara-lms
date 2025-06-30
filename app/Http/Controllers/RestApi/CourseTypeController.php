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
use App\CourseTypeModel;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

class CourseTypeController extends BaseController
{
	protected $data;

  public function getCourseType(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      if($erp_id) {
        $results = CourseTypeModel::where('client_id',$lmsClientId)->where('erp_id',$erp_id)->first(['erp_id','name','is_elective']);
      } else {
        $results = CourseTypeModel::where('client_id',$lmsClientId)->get(['erp_id','name','is_elective']);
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

  public function upsertCourseType(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      // $validator = Validator::make($request->all(), [
      //   '*.erpId' => 'required',
      //   '*.name' => 'required'
      // ]);
      // if ($validator->fails()) {
      //   return $this->sendError($validator->errors(), 403);
      // }
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "course_type_api",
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
          'c3'                  => $value['is_elective'],
          'created_by'          => $lmsClientUserId,
          // 'record_status'       => 'y'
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
          $exists = CourseTypeModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'        => $val->c2,
              'is_elective' => $val->c3,
              'updated_by'  => $lmsClientUserId
            ];
            //Update Records
            CourseTypeModel::updateCourseTypeByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'        => $val->c2,
              'is_elective' => $val->c3,
              'client_id'   => $lmsClientId,
              'created_by'  => $lmsClientUserId,
              'erp_id'      => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) CourseTypeModel::insertCourseTypeByErpId($insertData);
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
    if ($request->post()) {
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
          foreach ($getSuccessDataSet as $val) {
            $match = [
              'client_id' => $lmsClientId,
              'erp_id'    => $val->c1,
            ];

            $exists = CourseTypeModel::where($match)->exists();

            if ($exists) {
              $update_data = [
                'name'        => $val->c2,
                'is_elective' => $val->c3,
                'updated_by'  => $lmsClientUserId
              ];
              //Update Records
              DegreeTypeModel::updateCourseTypeByErpId($update_data,$match);
            } else {
              $inputData[] = [
                'erp_id'      => $val->c1,
                'name'        => $val->c2,
                'is_elective' => $val->c3,
                'client_id'   => $lmsClientId,
                'created_by'  => $lmsClientUserId,
              ];
            }
          }

          if($insertData) CourseTypeModel::insertCourseTypeByErpId($insertData);
          $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
        }
        Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => 'all ' . ucfirst($slug) . ' List']));
        return redirect()->route('development_mode.api_import');
        //=====================================================// 
      } catch (Exception $e) {
        dd($e);
        //DB::rollback(); 
        return back();
      }
    }
  }
}