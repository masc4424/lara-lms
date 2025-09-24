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
use App\ProgramModel;
use App\SemesterTypeModel;


use DB;
use Session;
use Validator;
use Carbon\Carbon;

class TermCategoryController extends BaseController
{
	protected $data;

  public function getTermCategory(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_mst_program as p')
                    ->leftJoin('adm_mst_semester_type as st','st.semester_type_id','p.semester_type_id')
                    ->where('p.client_id',$lmsClientId)
                    ->select(
                      'p.erp_id as erpId',
                      'p.name as programName',
                      'p.promote_from_id as promoteFrom',
                      'st.erp_id as semesterTypeErpId',
                      'st.name as semesterTypeName'
                    );
      if($erp_id) {
        $results = $results->where('p.erp_id',$erp_id)->first();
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

  public function upsertTermCategory(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $header_data = [
        "module_name" =>  "term_category_api",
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
          'c2'                  => $value['semesterName'],
          'c3'                  => $value['semesterTypeErpId'],
          'c4'                  => $value['promoteFrom'],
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
          $semester_type_id = SemesterTypeModel::getSemesterTypeByErpId($val->c3,$lmsClientId);
          if(!$semester_type_id) {
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
          $semester_id = ProgramModel::getSemesterIdByErpId($val->c4, $lmsClientId);
          if(!$semester_id) {
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
          $exists = ProgramModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                => $val->c2,
              'semester_type_id'    => $semester_type_id,
              'promote_from_id'     => $semester_id,
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            ProgramModel::updateTermCategoryByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'                => $val->c2,
              'semester_type_id'    => $semester_type_id,
              'promote_from_id'     => $semester_id,
              'client_id'           => $lmsClientId,
              'created_by'          => $lmsClientUserId,
              'erp_id'              => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) ProgramModel::insertTermCategoryByErpId($insertData);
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

            $exists = ProgramModel::where($match)->exists();

            $semesterTypeId = SemesterTypeModel::getSemesterTypeByErpId($val->c3,$lmsClientId);
            $semesterId = ProgramModel::getSemesterIdByErpId($val->c4, $lmsClientId);

            if ($exists) {
              $update_data = [
                'name'             => $val->c2,
                'semester_type_id' => $semesterTypeId,
                'promote_from_id'  => $semesterId,
                'updated_by'       => $lmsClientUserId
              ];
              //Update Records
              ProgramModel::updateTermCategoryByErpId($update_data,$match);
            } else {
              $insertData[] = [
                'erp_id'           => $val->c1,
                'name'             => $val->c2,
                'semester_type_id' => $semesterTypeId,
                'promote_from_id'  => $semesterId,
                'client_id'        => $lmsClientId,
                'created_by'       => $lmsClientUserId,
              ];
            }
          }
          if($insertData) ProgramModel::insertTermCategoryByErpId($insertData);
          $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
        }
        Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => 'all ' . ucfirst($slug) . ' List']));
        return redirect()->route('development_mode.api_import');
        //=====================================================// 
      } catch (Exception $e) {
        dd($e);
        return back();
      }
    }
  }

  public function deleteTermCategory(Request $request)
  {
    $lmsClientId     = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));

    try {
      $header_data = [
        "module_name" => "term_category_api",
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

      $semester = ProgramModel::where('erp_id', $erpId)->where('client_id', $lmsClientId)->first();

      if (!$semester) {
        return $this->sendError("Semester not found for erpId: {$erpId}", 404);
      }

      $semester_name = $semester->name;
      $semester->delete();

      return $this->sendResponse(['semester_name' => $semester_name], "Semester deleted successfully",'object');
    } catch (\Exception $e) {
        // dd($e);
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }
}