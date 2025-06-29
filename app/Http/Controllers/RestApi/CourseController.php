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
use App\MstCourse;
use App\CourseTemplateHeaderModel;
use App\CourseTypeModel;
use App\AcademicStructModel;
use App\AwardModel;
use App\DegreeTypeModel;
use App\ProgramModel;

use DB;
use Validator;
use Carbon\Carbon;

class CourseController extends BaseController
{
	protected $data;

  public function getCourses(Request $request, $erp_id=NULL)
  {
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $results =  DB::table('adm_mst_courses as c')
                    ->join('adm_tran_course_template_header as cth','cth.course_template_header_id','c.course_template_header_id')
                    ->leftJoin('adm_tran_academic_struct as ast1','ast1.academic_struct_id','c.academic_struct_id')
                    ->leftJoin('adm_tran_academic_struct as ast2','ast2.academic_struct_id','c.department_id')
                    ->leftJoin('adm_mst_award as a', 'a.award_id', 'c.award_id')
                    ->leftJoin('adm_mst_course_type as ct', 'ct.course_type_id', 'c.course_type_id')
                    ->where('c.client_id',$lmsClientId)
                    ->select(
                      'c.erp_id as erpId',
                      'c.course_code as courseCode',
                      'c.name as courseName',
                      'cth.erp_id as courseTemplateErpId',
                      'cth.name as courseTemplateName',
                      'c.course_credits as courseCredit',
                      'c.is_elective_course as isElectiveCourse',
                      'ct.erp_id as courseTypeErpId',
                      'ct.name as courseTypeErpName',
                      'ast1.erp_id as accountErpId',
                      'ast1.name as accountErpName',
                      'ast2.erp_id as departmentErpId',
                      'ast2.name as departmentErpName',
                      'a.erp_id as levelOfStudyErpId',
                      'a.name as levelOfStudyErpName'
                    );
      if($erp_id) {
        $results = $results->where('c.erp_id',$erp_id)->first();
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

  public function upsertCourses(Request $request)
	{
    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
    try {
      $validator = Validator::make($request->all(), [
        '*.erpId'               => 'required',
        '*.courseName'          => 'required',
        '*.courseCode'          => 'required',
        //'*.courseCredit'        => 'required',
        '*.isElectiveCourse'    => 'required|boolean',
        //'*.courseTemplateErpId' => 'required|exists:adm_tran_course_template_header,erp_id',
        //'*.courseTypeErpId'     => 'nullable|exists:adm_mst_course_type,erp_id',
        //'*.accountErpId'        => 'required|exists:adm_tran_academic_struct,erp_id',
        '*.departmentErpId'     => 'required|exists:adm_tran_academic_struct,erp_id',
        '*.levelOfStudyErpId'   => 'nullable|exists:adm_mst_award,erp_id',
        '*.canUseMultipleDept'    => 'required'
      ]);
      if ($validator->fails()) {
        return $this->sendError($validator->errors(), 403);
      }
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "course",
        "status"      =>  1,
        "created_by"  => $lmsClientUserId,
        "client_id"   => $lmsClientId
      ];
      //Insert header data into adm_tran_api_import_header table
      //dd($request->all());
      $header_id = APIImportHeader::createHeader($header_data);
      $import_details = [];
      foreach($request->all() as $value)
      {

        $account_id = null;
        if($value['canUseMultipleDept'] == 'y'){
          $account_id = AcademicStructModel::where(['client_id' => $lmsClientId, 'parent_academic_struct_id' => 0])->first('academic_struct_id')->academic_struct_id;
        } else {
          $account_id = AcademicStructModel::getAccountIdByErpId($value['departmentErpId'],$lmsClientId);
        }


        $import_details[] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['courseName'],
          'c3'                  => $value['courseCode'],
          'c4'                  => $value['courseCredit'],
          'c5'                  => $value['isElectiveCourse'],
          'c6'                  => CourseTemplateHeaderModel::getCourseTemplateByErpId(NULL,$lmsClientId),
          'c7'                  => $value['courseTypeErpId'],
          'c8'                  => $account_id, //$value['accountErpId'],
          'c9'                  => $value['departmentErpId'],
          'c10'                 => $value['levelOfStudyErpId'],
          'c11'                 => $value['L'],
          'c12'                 => $value['T'],
          'c13'                 => $value['P'],
          'c14'                 => $value['canUseMultipleDept'],
          'created_by'          => $lmsClientUserId,
          'record_status'       => 'y'
        ];
      }
      //Insert details data into adm_tran_api_import_details table
      APIImportDetails::createAPIHeaderDetails($import_details);

      //Validate API details data
      //$validation_execution = DB::select('call ApiValidation(0,'.$header_id.')');

      //Generate Transaction ID
      $transactionId = Str::uuid()->toString();

      //Update Transaction ID to adm_tran_api_import_details Table
      $update_id = APIImportDetails::updateTransactionId(['headerID' => $header_id, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$transactionId]);
      
      //Return Success Data Set to be create/update on actual table
      $getSuccessDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $transactionId]);
      DB::commit();
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet)){
        $insertData = [];
        foreach($getSuccessDataSet as $val){
          $match = [
            'client_id' => $lmsClientId,
            'erp_id'    => $val->c1,
          ];
          $exists = MstCourse::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'name'                      => $val->c2,
              'course_code'               => $val->c3,
              'course_credits'            => $val->c4,
              'is_elective_course'        => $val->c5 ? 'y' : 'n',
              'course_template_header_id' => $val->c6,
              'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c7,$lmsClientId),
              'academic_struct_id'        => $val->c8,
              'department_id'             => AcademicStructModel::getAccountIdByErpId($val->c9,$lmsClientId),
              'award_id'                  => AwardModel::getAwardIdByErpId($val->c10,$lmsClientId),
              'l'                         => $val->c11,
              't'                         => $val->c12,
              'p'                         => $val->c13
            ];
            //Update Records
            MstCourse::updateCourseByErpId($update_data,$match);
          } else {
            $insertData[] = [
              'title'                     => $val->c2,
              'name'                      => $val->c2,
              'course_name'               => $val->c2,
              'course_code'               => $val->c3,
              'course_credits'            => $val->c4,
              'is_elective_course'        => $val->c5 ? 'y' : 'n',
              'course_template_header_id' => $val->c6,
              'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c7,$lmsClientId),
              'academic_struct_id'        => $val->c8,
              'department_id'             => AcademicStructModel::getAccountIdByErpId($val->c9,$lmsClientId),
              'award_id'                  => AwardModel::getAwardIdByErpId($val->c10,$lmsClientId),
              'l'                         => $val->c11,
              't'                         => $val->c12,
              'p'                         => $val->c13,
              'client_id'                 => $lmsClientId,
              'erp_id'                    => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) MstCourse::insertCourseByErpId($insertData);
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
    if($request->post()) 
    {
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
            $exists = UniversityProgramModel::where($match)->exists();
            if ($exists) {
              // Perform update
              $update_data = [
                
                'updated_by'          => $lmsClientUserId
              ];
              //Update Records
              UniversityProgramModel::updateProgramByErpId($update_data,$match);
            } else {
              $insertData[] = [
               
                'client_id'           => $lmsClientId,
                'created_by'          => $lmsClientUserId,
                'erp_id'              => $val->c1
              ];
            }
          }
          //Insert Records
          if($insertData) UniversityProgramModel::insertProgramByErpId($insertData);
          $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
        }
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
        return redirect()->route('development_mode.api_import');
        //=====================================================// 
      }
      catch(Exception $e) { 
				dd($e);  
        //DB::rollback(); 
        return back();
      }
    }
  }
}