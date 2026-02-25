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
use App\QuestionTypeModel;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

class QuestionTypeController extends BaseController
{
	protected $data;

  public function getQuestionType(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_mst_question_type_label as qtl')
                    ->leftJoin('adm_mst_question_type as qt','qt.question_type_id','qtl.question_type_id')
                    ->where('qtl.client_id',$lmsClientId)
                    ->select(
                      'qtl.erp_id as erpId',
                      'qtl.name as questionTypeLabelName',
                      'qtl.is_numeric_or_single_word as numericOrSingleword',
                      'qt.erp_id as questionTypeErpId',
                      'qt.name as questionTypeName'
                    );
      if($erp_id) {
        $results = $results->where('qtl.erp_id',$erp_id)->first();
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

  public function upsertQuestionType(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      // DB::beginTransaction();
      $header_data = [
        "module_name" =>  "question_type_api",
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
          'c2'                  => $value['questionTypeLabelName'],
          'c3'                  => $value['questionTypeErpId'],
          'c4'                  => $value['numericOrSingleword'],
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
          $exists = QuestionTypeModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                      => $val->c2,
              'question_type_id'          => QuestionTypeModel::getQuestionTypeIdByErpId($val->c3,$lmsClientId),
              'is_numeric_or_single_word' => $val->c4,
              'updated_by'                => $lmsClientUserId
            ];
            //Update Records
            QuestionTypeModel::updateQuestionTypeByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'                      => $val->c2,
              'question_type_id'          => QuestionTypeModel::getQuestionTypeIdByErpId($val->c3,$lmsClientId),
              'is_numeric_or_single_word' => $val->c4,
              'menual_order'              => 11,
              'client_id'                 => $lmsClientId,
              'created_by'                => $lmsClientUserId,
              'erp_id'                    => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) QuestionTypeModel::insertQuestionTypeByErpId($insertData);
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
            $exists = QuestionTypeModel::where($match)->exists();
            $questionTypeId = QuestionTypeModel::getQuestionTypeIdByErpId($val->c3, $lmsClientId);
            if ($exists) {
              $update_data = [
                'name'                      => $val->c2,
                'question_type_id'          => $questionTypeId,
                'is_numeric_or_single_word' => $val->c4,
                'updated_by'                => $lmsClientUserId,
              ];

              QuestionTypeModel::updateQuestionTypeByErpId($update_data,$match);
            } else {
                $insertData[] = [
                  'erp_id'                    => $val->c1,
                  'name'                      => $val->c2,
                  'question_type_id'          => $questionTypeId,
                  'is_numeric_or_single_word' => $val->c4,
                  'menual_order'              => 11,
                  'client_id'                 => $lmsClientId,
                  'created_by'                => $lmsClientUserId,
                ];
              }
            }
            if($insertData) QuestionTypeModel::insertQuestionTypeByErpId($insertData);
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

  

}