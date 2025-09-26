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
use Session;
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
      DB::beginTransaction();
      $header_data = [
        "module_name" =>  "course_master_api",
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
        $import_details[] = [
          'api_import_header_id'=> $header_id,
          'c1'                  => $value['erpId'],
          'c2'                  => $value['courseName'],
          'c3'                  => $value['courseCode'],
          'c4'                  => $value['courseCredit'],
          'c5'                  => $value['isElectiveCourse'],
          'c6'                  => $value['courseTypeErpId'],
          'c7'                  => $value['departmentErpId'],
          'c8'                  => $value['levelOfStudyErpId'],
          'c9'                  => $value['L'],
          'c10'                 => $value['T'],
          'c11'                 => $value['P'],
          'c12'                 => $value['canUseMultipleDept'] ?  $value['canUseMultipleDept'] : 'n',
          'c13'                 => !empty($value['status']) ? $value['status'] : 'y',   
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
      DB::commit();
      if(isset($getSuccessDataSet) && !empty($getSuccessDataSet)){
        $insertData = [];
        foreach($getSuccessDataSet as $val){
          $account_id = null;
          if($val->c12 == 'y'){
            $account_id = AcademicStructModel::where(['client_id' => $lmsClientId, 'parent_academic_struct_id' => 0])->first('academic_struct_id')->academic_struct_id;
          } else {
            $account_id = AcademicStructModel::getAcademicGroupIdByErpId($val->c7,$lmsClientId);
          }
          $match = [
            'client_id' => $lmsClientId,
            'erp_id'    => $val->c1,
          ];
          $exists = MstCourse::where($match)->exists();
          if ($exists) {
            // Perform update
            $update_data = [
              'title'                     => $val->c2,
              'name'                      => $val->c2,
              'course_name'               => $val->c2,
              'course_code'               => $val->c3,
              'course_credits'            => $val->c4,
              'is_elective_course'        => $val->c5 ? 'y' : 'n',
              'course_template_header_id' => CourseTemplateHeaderModel::getCourseTemplateByErpId($lmsClientId),
              'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c6,$lmsClientId),
              'academic_struct_id'        => $account_id,
              'department_id'             => AcademicStructModel::getDepartmentIdByErpId($val->c7,$lmsClientId),
              'award_id'                  => AwardModel::getAwardIdByErpId($val->c8,$lmsClientId),
              'l'                         => $val->c9,
              't'                         => $val->c10,
              'p'                         => $val->c11,
              'is_active'                 => ($val->c13 && ($val->c13 == 'n')) ? 'n' : 'y',
              'updated_by'                => $lmsClientUserId,
            ];
            //Update Records
            MstCourse::updateCourseByErpId($update_data,$match);
            $update_id = APIImportDetails::where('rand_upload_lock',$transactionId)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
          } else {
            $insertData[] = [
              'title'                     => $val->c2,
              'name'                      => $val->c2,
              'course_name'               => $val->c2,
              'course_code'               => $val->c3,
              'course_credits'            => $val->c4,
              'is_elective_course'        => $val->c5 ? 'y' : 'n',
              'course_template_header_id' => CourseTemplateHeaderModel::getCourseTemplateByErpId($lmsClientId),
              'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c6,$lmsClientId),
              'academic_struct_id'        => $account_id,
              'department_id'             => AcademicStructModel::getDepartmentIdByErpId($val->c7,$lmsClientId),
              'award_id'                  => AwardModel::getAwardIdByErpId($val->c8,$lmsClientId),
              'l'                         => $val->c9,
              't'                         => $val->c10,
              'p'                         => $val->c11,
              'is_active'                 => ($val->c13 && ($val->c13 == 'n')) ? 'n' : 'y',
              'client_id'                 => $lmsClientId,
              'created_by'                => $lmsClientUserId,
              'erp_id'                    => $val->c1
            ];
          }
        }
        //Insert Records
        if($insertData) MstCourse::insertCourseByErpId($insertData);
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
            $account_id = null;
            if($val->c12 == 'y'){
              $account_id = AcademicStructModel::where(['client_id' => $lmsClientId, 'parent_academic_struct_id' => 0])->first('academic_struct_id')->academic_struct_id;
            } else {
              $account_id = AcademicStructModel::getAcademicGroupIdByErpId($val->c7,$lmsClientId);
            }
            $match = [
              'client_id' => $lmsClientId,
              'erp_id'    => $val->c1,
            ];
            $exists = MstCourse::where($match)->exists();
            if ($exists) {
              // Perform update
              $update_data = [
                'title'                     => $val->c2,
                'name'                      => $val->c2,
                'course_name'               => $val->c2,
                'course_code'               => $val->c3,
                'course_credits'            => $val->c4,
                'is_elective_course'        => $val->c5 ? 'y' : 'n',
                'course_template_header_id' => CourseTemplateHeaderModel::getCourseTemplateByErpId($lmsClientId),
                'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c6,$lmsClientId),
                'academic_struct_id'        => $account_id,
                'department_id'             => AcademicStructModel::getDepartmentIdByErpId($val->c7,$lmsClientId),
                'award_id'                  => AwardModel::getAwardIdByErpId($val->c8,$lmsClientId),
                'l'                         => $val->c9,
                't'                         => $val->c10,
                'p'                         => $val->c11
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
                'course_template_header_id' => CourseTemplateHeaderModel::getCourseTemplateByErpId($lmsClientId),
                'course_type_id'            => CourseTypeModel::getCourseTypeByErpId($val->c6,$lmsClientId),
                'academic_struct_id'        => $account_id,
                'department_id'             => AcademicStructModel::getDepartmentIdByErpId($val->c7,$lmsClientId),
                'award_id'                  => AwardModel::getAwardIdByErpId($val->c8,$lmsClientId),
                'l'                         => $val->c9,
                't'                         => $val->c10,
                'p'                         => $val->c11,
                'client_id'                 => $lmsClientId,
                'erp_id'                    => $val->c1
              ];
            }
          }
          //Insert Records
          if($insertData) MstCourse::insertCourseByErpId($insertData);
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

  public function deleteCourse(Request $request)
  {
    $lmsClientId     = $this->getLmsClientId($request->header('x-api-key'));
    $lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));

    try {
      $header_data = [
        "module_name" => "course_master_api",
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

      $course = MstCourse::where('erp_id', $erpId)->where('client_id', $lmsClientId)->first();

      if (!$course) {
        return $this->sendError("Course not found for erpId: {$erpId}", 404);
      }

      $course_name = $course->course_name;
      $course->delete();

      return $this->sendResponse(['course_name' => $course_name], "Course deleted successfully",'object');
    } catch (\Exception $e) {
        // dd($e);
        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
    }
  }
}