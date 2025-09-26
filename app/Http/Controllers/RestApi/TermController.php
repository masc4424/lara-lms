<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\Terms;
use App\SemesterTypeModel;
use App\AcademicStructModel;
use App\SectionModel;

use DB;
use Validator;
use Carbon\Carbon;

class TermController extends BaseController
{
	protected $data;

  public function getTerms(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_trn_term as t')
                    ->join('adm_tran_academic_struct as ast','ast.academic_struct_id','t.academic_struct_id')
                    ->join('adm_mst_semester_type as st','st.semester_type_id','t.semester_type_id')
                    ->where('t.client_id',$lmsClientId)
                    ->select(
                      't.erp_id',
                      't.term_name as name',
                      'st.erp_id as termTypeErpId',
                      'st.name as termTypeErpName',
                      'ast.erp_id as accountErpId',
                      'ast.name as accountErpName',
                      DB::raw("DATE_FORMAT(t.start_date, '%d-%m-%Y') as startDate"),
                      DB::raw("DATE_FORMAT(t.end_date, '%d-%m-%Y') as endDate")
                    );
      if($erp_id) {
        $results = $results->where('t.erp_id',$erp_id)->first();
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

  public function upsertTerms(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
        '*.erpId'         => 'required',
        '*.name'          => 'required',
        '*.termTypeErpId' => [
            'required',
            Rule::exists('adm_mst_semester_type','erp_id')->where('client_id', $lmsClientId),
        ],
        '*.accountErpId'  => [
            'required',
            Rule::exists('adm_tran_academic_struct','erp_id')->where('client_id', $lmsClientId),
        ],
        '*.startDate'     => 'required|date_format:d-m-Y',
        '*.endDate'       => 'required|date_format:d-m-Y',
      ]);
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      //DB::beginTransaction();
      $header_data = [
        "module_name" =>  "term",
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
          'c3'                  => $value['termTypeErpId'],
          'c4'                  => $value['accountErpId'],
          'c5'                  => $value['startDate'],
          'c6'                  => $value['endDate'],
          'created_by'          => $lmsClientUserId,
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
          $exists = Terms::where($match)->exists();
          $academic_struct_id = AcademicStructModel::getAccountIdByErpId($val->c4,$lmsClientId);
          if ($exists) {
            // Term update
            $update_data = [
              'term_name'           => $val->c2,
              'semester_type_id'    => SemesterTypeModel::getSemesterTypeByErpId($val->c3,$lmsClientId),
              'academic_group_id' 	=> AcademicStructModel::where('academic_struct_id',$academic_struct_id)->first()->academic_group_id,
						  'academic_struct_id' 	=> $academic_struct_id,
              'start_date' 					=> date('Y-m-d',strtotime($val->c5)),
						  'end_date' 						=> date('Y-m-d',strtotime($val->c6)),
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            Terms::updateTermByErpId($update_data,$match);
          } else {
            $term_serial_id = Terms::where('client_id',$lmsClientId)->max('term_serial_id');
					  $term_serial_id = ($term_serial_id) ? $term_serial_id : 1000;
            $insertData[] = [
              'term_name'           => $val->c2,
              'semester_type_id'    => SemesterTypeModel::getSemesterTypeByErpId($val->c3,$lmsClientId),
              'academic_group_id' 	=> AcademicStructModel::where('academic_struct_id',$academic_struct_id)->first()->academic_group_id,
						  'academic_struct_id' 	=> $academic_struct_id,
              'term_serial_id'			=> ($term_serial_id+1),
              'start_date' 					=> date('Y-m-d',strtotime($val->c5)),
						  'end_date' 						=> date('Y-m-d',strtotime($val->c6)),
              'client_id'           => $lmsClientId,
              'created_by'          => $lmsClientUserId,
              'erp_id'              => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) Terms::insertTermByErpId($insertData);
      }
      //Response Set
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      DB::commit();
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
      return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
	}

  public function deleteTerm(Request $request)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));

    try {
      $header_data = [
        "module_name" => "term",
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
      $term = Terms::where('erp_id', $erpId)->where('client_id', $lmsClientId)->first();

      if (!$term) {
        return $this->sendError("Term not found for erpId: {$erpId}", 404);
      }

      $term_name = $term->term_name;
      $term->delete();

      return $this->sendResponse(['term_name' => $term_name], "Term deleted successfully", 'object');
    } catch (\Exception $e) {
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }
}