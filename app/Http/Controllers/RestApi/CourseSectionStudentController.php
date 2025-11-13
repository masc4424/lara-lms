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
use App\User;
use App\Terms;
use App\SectionModel;
use App\MstCourse;
use App\CourseStudentModel;
use App\CourseUser;

use DB;
use Session;
use Validator;
use Carbon\Carbon;

class CourseSectionStudentController extends BaseController
{
	protected $data;

  public function getCourseSectionStudent(Request $request, $erp_id=NULL)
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

  public function upsertCourseSectionStudent(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $header_data = [
        "module_name" =>  "course_section_student_mapping_api",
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
          'c1'                  => $value['courseErpId'],
          'c2'                  => $value['sectionErpId'],
          'c3'                  => $value['groupErpId'],
          'c4'                  => $value['studentId'],
          'created_by'          => $lmsClientUserId,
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
          $mstCourseID = MstCourse::getCourseIdByErpId($val->c1, $lmsClientId);
          $sectionID = SectionModel::getSectionIdByErpId($val->c2, $lmsClientId);
          $userID = User::getStudentByIdentification($val->c4, $lmsClientId);
          $courseID = MstCourse::getActiveTerm($mstCourseID, $lmsClientId);
          if(!$mstCourseID){
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
          if(!$courseID) {
            $term = Terms::where('client_id', $lmsClientId)->where('is_active','y')->where('is_admission','y')->first();
            if(!$term) {
              APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
              continue;
            } else {
              $termID = $term->term_id;
              DB::statement('CALL termCreateActiveCourse(?,?)', [$termID,0]);
              $courseID = MstCourse::getActiveTerm($mstCourseID, $lmsClientId);
            }
          }
          if ($courseID != null && $sectionID!= null && $userID !=null) {
            $result = CourseUser::upsertCourseSectionUser($lmsClientUserId,$lmsClientId,$courseID,$sectionID,NULL);
            $User = CourseStudentModel::upsertCourseSectionUser(
              $lmsClientUserId,
              $lmsClientId,
              $courseID,
              $sectionID,
              $userID,
            );
            $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
          } else {
            APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
            continue;
          }
        }        
      }
      //Response Set
      $response = APIImportDetails::responseSuccessFailure($transactionId);
      DB::commit();
      return $this->sendResponse($response,'', 'object');
    } catch (Exception $e) {
      dd($e);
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
            $mstCourseID = MstCourse::getCourseIdByErpId($val->c1, $lmsClientId);
            $sectionID = SectionModel::getSectionIdByErpId($val->c2, $lmsClientId);
            $userID = User::getStudentByIdentification($val->c4, $lmsClientId);

            $courseID = MstCourse::getActiveTerm($mstCourseID, $lmsClientId);

            if ($courseID != null && $sectionID!= null && $userID !=null) {
              $User = CourseStudentModel::upsertCourseSectionUser(
                $lmsClientUserId,
                $lmsClientId,
                $courseID,
                $sectionID,
                $userID,
              );
              $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
            }
          }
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