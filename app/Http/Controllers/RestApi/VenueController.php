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
use App\CameraModel;
use App\RfidModel;
use App\State;
use App\City;
use App\Country;
use App\AcademicStructModel;
use App\Models\VenueModel;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

class VenueController extends BaseController
{
	protected $data;

  public function getVenue(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_tran_venue as v')
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','v.account_struct_id')
                    ->leftJoin('adm_mst_camera AS c','c.camera_id','v.camera_id')
                    ->leftJoin('adm_mst_rfid AS r','r.rfid_id','v.rfid_id')
                    ->leftJoin('allcountry AS ac','ac.id','v.country')
                    ->leftJoin('allstates AS st','as.id','v.state_id')
                    ->leftJoin('allcities AS act','act.id','v.city')
                    ->where('v.client_id',$lmsClientId)
                    ->where('ast.academic_type_id', 1) 
                    ->select(
                      'v.erp_id as erpId',
                      'v.name as venueName',
                      'v.code as venueCode',
                      'v.code_numeric as venueCodeNumeric',
                      'v.total_capacity as totalCapacity',
                      'v.actual_capacity as actualCapacity',
                      'v.contact_person as contactPerson',
                      'v.phone as contactNumber',
                      'v.email as contactEmail',
                      'v.alternative_email as contactAlternativeEmail',
                      'v.altenative_phone as contactAlternativePhone',
                      'v.pincode as pincode',
                      'v.address_1 as address',
                      'ac.id as country_id',
                      'ac.name as country_name',
                      'as.id as state_id',
                      'as.name as state_name',
                      'act.id as city_id',
                      'act.name as city_name',
                      'ast.erp_id as accountErpId',
                      'ast.name as accountName',
                      'c.erp_id as cameraErpId',
                      'c.name as cameraName',
                      'r.erp_id as rfidErpId',
                      'r.name as rfidName'
                    );
      if($erp_id) {
        $results = $results->where('v.erp_id',$erp_id)->first();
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

  public function upsertVenue(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      // $validator = Validator::make($request->all(), [
      //   '*.erpId'                 => 'required',
      //   '*.sectionName'           => 'required',
      //   '*.accountErpId'          => 'required|exists:adm_tran_academic_struct,erp_id',
      // ]);
      // if ($validator->fails()) {
      //   return $this->sendError($validator->errors(), 403);
      // }
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "venue_api",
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
          'c2'                  => $value['venueName'],
          'c3'                  => $value['accountErpId'],
          'c4'                  => $value['venueCode'],
          'c5'                  => $value['venueCodeNumeric'],
          'c6'                  => $value['totalCapacity'],
          'c7'                  => $value['actualCapacity'],
          'c8'                  => $value['contactPerson'],
          'c9'                  => $value['contactNumber'],
          'c10'                 => $value['contactEmail'],
          'c11'                 => $value['contactAlternativeEmail'],
          'c12'                 => $value['contactAlternativePhone'],
          'c13'                 => $value['cameraErpId'],
          'c14'                 => $value['rfidErpId'],
          'c15'                 => $value['country_id'],
          'c16'                 => $value['state_id'],
          'c17'                 => $value['city_id'],
          'c18'                 => $value['address'],
          'c19'                 => $value['pincode'],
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
          $exists = VenueModel::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                => $val->c2,
              'account_struct_id'   => AcademicStructModel::getCenterByErpId($val->c3,$lmsClientId),
              'code'                => $val->c4,
              'code_numeric'        => $val->c5,
              'total_capacity'      => $val->c6,
              'actual_capacity'     => $val->c7,
              'contact_person'      => $val->c8,
              'phone'               => $val->c9,
              'email'               => $val->c10,
              'alternative_email'   => $val->c11,
              'altenative_phone'    => $val->c12,
              'camera_id'           => CameraModel::getCameraIdByErpId($val->c13,$lmsClientId),
              'rfid_id'             => RfidModel::getRfidIdByErpId($val->c14,$lmsClientId),
              'country'             => Country::getCountryIdByErpId($val->c15,$lmsClientId),
              'state_id'            => State::getStateIdByErpId($val->c16,$lmsClientId),
              'city'                => City::getCityIdByErpId($val->c17,$lmsClientId),
              'address_1'           => $val->c18,
              'pincode'             => $val->c19,
              'updated_by'          => $lmsClientUserId
            ];
            //Update Records
            VenueModel::updateVenueByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'name'                => $val->c2,
              'account_struct_id'   => AcademicStructModel::getCenterByErpId($val->c3,$lmsClientId),
              'code'                => $val->c4,
              'code_numeric'        => $val->c5,
              'total_capacity'      => $val->c6,
              'actual_capacity'     => $val->c7,
              'contact_person'      => $val->c8,
              'phone'               => $val->c9,
              'email'               => $val->c10,
              'alternative_email'   => $val->c11,
              'altenative_phone'    => $val->c12,
              'camera_id'           => CameraModel::getCameraIdByErpId($val->c13,$lmsClientId),
              'rfid_id'             => RfidModel::getRfidIdByErpId($val->c14,$lmsClientId),
              'country'             => Country::getCountryIdByErpId($val->c15,$lmsClientId),
              'state_id'            => State::getStateIdByErpId($val->c16,$lmsClientId),
              'city'                => City::getCityIdByErpId($val->c17,$lmsClientId),
              'address_1'           => $val->c18,
              'pincode'             => $val->c19,
              'client_id'           => $lmsClientId,
              'created_by'          => $lmsClientUserId,
              'erp_id'              => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) VenueModel::insertVenueByErpId($insertData);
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

            $exists = VenueModel::where($match)->exists();

            $centreId = AcademicStructModel::getCenterByErpId($val->c3,$lmsClientId);
            $cameraId = CameraModel::getCameraIdByErpId($val->c13,$lmsClientId);
            $rfidId = RfidModel::getRfidIdByErpId($val->c14,$lmsClientId);
            $countryId = Country::getCountryIdByErpId($val->c15,$lmsClientId);
            $stateId = State::getStateIdByErpId($val->c16,$lmsClientId);
            $cityId = City::getCityIdByErpId($val->c17,$lmsClientId);

            if ($exists) {
              $update_data = [
                'erp_id'            => $val->c1,
                'name'              => $val->c2,
                'account_struct_id' => $centreId,
                'code'              => $val->c4,
                'code_numeric'      => $val->c5,
                'total_capacity'    => $val->c6,
                'actual_capacity'   => $val->c7,
                'contact_person'    => $val->c8,
                'phone'             => $val->c9,
                'email'             => $val->c10,
                'alternative_email' => $val->c11,
                'altenative_phone'  => $val->c12,
                'camera_id'         => $cameraId,
                'rfid_id'           => $rfidId,
                'country'           => $countryId,
                'state_id'          => $stateId,
                'city'              => $cityId,
                'address_1'         => $val->c18,
                'pincode'           => $val->c19,
                'client_id'         => $lmsClientId,
                'updated_by'        => $lmsClientUserId
              ];

              VenueModel::updateVenueByErpId($update_data,$match);
            } else {
                $insertData[] = [
                  'erp_id'            => $val->c1,
                  'name'              => $val->c2,
                  'account_struct_id' => $centreId,
                  'code'              => $val->c4,
                  'code_numeric'      => $val->c5,
                  'total_capacity'    => $val->c6,
                  'actual_capacity'   => $val->c7,
                  'contact_person'    => $val->c8,
                  'phone'             => $val->c9,
                  'email'             => $val->c10,
                  'alternative_email' => $val->c11,
                  'altenative_phone'  => $val->c12,
                  'camera_id'         => $cameraId,
                  'rfid_id'           => $rfidId,
                  'country'           => $countryId,
                  'state_id'          => $stateId,
                  'city'              => $cityId,
                  'address_1'         => $val->c18,
                  'pincode'           => $val->c19,
                  'client_id'         => $lmsClientId,
                  'created_by'        => $lmsClientUserId,
                ];
            }
          }
          if($insertData) VenueModel::insertVenueByErpId($insertData);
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