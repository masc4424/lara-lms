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
use App\FaqCategoryModel;
use App\FaqModel;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

class FaqController extends BaseController
{
	protected $data;

  public function getFaq(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_tran_faq as f')
                    ->leftJoin('adm_mst_faq_categories as fc','fc.faq_categories_id','f.faq_categories_id')
                    ->where('f.client_id',$lmsClientId)
                    ->select(
                      'f.erp_id as erpId',
                      'f.question',
                      'f.answer',
                      'f.platforms_website',
                      'f.platforms_mobile',
                      'f.users_support_staff',
                      'f.users_support_teacher',
                      'f.users_support_students',
                      'fc.erp_id as faqCategoryErpId',
                      'fc.name as faqCategoryName'
                    );
      if($erp_id) {
        $results = $results->where('f.erp_id',$erp_id)->first();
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

  public function upsertFaq(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      // DB::beginTransaction();
      $header_data = [
        "module_name" =>  "faq_api",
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
          'c2'                  => $value['question'],
          'c3'                  => $value['answer'],
          'c4'                  => $value['faqCategoryErpId'],
          'c5'                  => $value['platforms_website'],
          'c6'                  => $value['platforms_mobile'],
          'c7'                  => $value['users_support_staff'],
          'c8'                  => $value['users_support_teacher'],
          'c9'                  => $value['users_support_students'],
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
          $exists = FaqModel::where($match)->exists();
          $faqcategory = FaqCategoryModel::getFaqCategoryIdByErpId($val->c4,$lmsClientId);
          if ($exists) {
            // Perform update
            $update_data = [
              'question'                => $val->c2,
              'answer'                  => $val->c3,
              'faq_categories_id'       => $faqcategory,
              'platforms_website'       => $val->c5,
              'platforms_mobile'        => $val->c6,
              'users_support_staff'     => $val->c7,
              'users_support_teacher'   => $val->c8,
              'users_support_students'  => $val->c9,
              'updated_by'              => $lmsClientUserId
            ];
            //Update Records
            FaqModel::updateFaqByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'question'                => $val->c2,
              'answer'                  => $val->c3,
              'faq_categories_id'       => $faqcategory,
              'platforms_website'       => $val->c5,
              'platforms_mobile'        => $val->c6,
              'users_support_staff'     => $val->c7,
              'users_support_teacher'   => $val->c8,
              'users_support_students'  => $val->c9,
              'client_id'               => $lmsClientId,
              'created_by'              => $lmsClientUserId,
              'erp_id'                  => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) FaqModel::insertFaqByErpId($insertData);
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
          foreach($getSuccessDataSet as $val){
          $match = [
            'client_id' => $lmsClientId,
            'erp_id'    => $val->c1,
          ];
          $exists = FaqModel::where($match)->exists();
          $faqcategory = FaqCategoryModel::getFaqCategoryIdByErpId($val->c4,$lmsClientId);
          if ($exists) {
            // Perform update
            $update_data = [
              'question'                => $val->c2,
              'answer'                  => $val->c3,
              'faq_categories_id'       => $faqcategory,
              'platforms_website'       => $val->c5,
              'platforms_mobile'        => $val->c6,
              'users_support_staff'     => $val->c7,
              'users_support_teacher'   => $val->c8,
              'users_support_students'  => $val->c9,
              'updated_by'              => $lmsClientUserId
            ];
            //Update Records
            FaqModel::updateFaqByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'question'                => $val->c2,
              'answer'                  => $val->c3,
              'faq_categories_id'       => $faqcategory,
              'platforms_website'       => $val->c5,
              'platforms_mobile'        => $val->c6,
              'users_support_staff'     => $val->c7,
              'users_support_teacher'   => $val->c8,
              'users_support_students'  => $val->c9,
              'client_id'               => $lmsClientId,
              'created_by'              => $lmsClientUserId,
              'erp_id'                  => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) FaqModel::insertFaqByErpId($insertData);
        $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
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
}