<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use Illuminate\Support\Str;
use DB;
use Validator;
use App\User;
use App\GenderModel;
use Hash;
use Carbon\Carbon;
use App\ModelHasRolesModel;
use App\Country;
use App\State;
use App\City;
use App\Models\ActivityLog;
use App\AcademicStructureUserRoleModel;
use App\Models\Api\UniversityProgramModel;
use App\Terms;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\UniversityProgramCourseModel;
use App\MstCourse;
use Session;

class ProgramCourseSemesterController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function programCourseSemesterMapping(Request $request){
		
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {

			
					
			if(isset($request_data) && !empty($request_data)){
				$header_data['module_name'] = 'course_program_semester_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

				foreach($request_data as $key => $value){					

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = $value['ProgramErpId'];
					$import_details[$key]['c2'] = $value['courseErpId'];
					$import_details[$key]['c3'] = $value['SemesterErpId'];

				}

				//dd($import_details);
				if(isset($import_details) && !empty($import_details)){
					$importDetailsBatchInsert = APIImportDetails::createAPIHeaderDetails($import_details);
				}			
				
				// Validation //
				$validation_exicution = DB::select('call 	ApiValidation(0,'.$headerID.')');

				$rand_number_is_unique = Str::uuid()->toString();

				$update_id = APIImportDetails::updateTransactionId(['headerID' => $headerID, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$rand_number_is_unique]);
				
				$getActiveDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $rand_number_is_unique]);	

				if(isset($getActiveDataSet) && $getActiveDataSet->isNotEmpty()){
					
					foreach($getActiveDataSet as $val){

						$getUniversityProgram = UniversityProgramModel::where(['erp_id' => $val->c1, 'client_id' => $lms_client_id])->first();
						$mstCourse = MstCourse::where(['erp_id' => $val->c2, 'client_id' => $lms_client_id])->first();					
						$semester = ProgramModel::where(['erp_id' => $val->c3, 'client_id' => $lms_client_id])->first();

						// if(isset($getUniversityProgram->university_program_id) && isset($mstCourse->mst_courses_id)){
						// 	$UniversityprogramCourse = UniversityProgramCourseModel::where(['mst_courses_id' => $mstCourse->mst_courses_id, 'university_program_id' => $getUniversityProgram->university_program_id, 'client_id' => $lms_client_id])->first();

						// 	$UniversityprogramCourse_id = isset($UniversityprogramCourse->university_program_course_id) ?$UniversityprogramCourse->university_program_course_id : null;
						
						// } else {

						// 	$UniversityprogramCourse_id = null;

						// }

						// if($UniversityprogramCourse_id == null){
						// 	$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
						// 	return $this->sendResponse($response,'', 'object');
						// }

						// $isExist = UniversityProgramCourseSemesterModel::where('university_program_course_id', $UniversityprogramCourse_id)->first();
						// if($isExist){
						// 	$upcs_id = $isExist->university_program_course_semester_id;
						// } else {
						// 	$upcs_id = null;
						// }
						

						if(isset($getUniversityProgram) && !empty($getUniversityProgram) && isset($mstCourse) && !empty($mstCourse))
						{

							$UniversityprogramCourse = UniversityProgramCourseModel::where(['mst_courses_id' => $mstCourse->mst_courses_id, 'university_program_id' => $getUniversityProgram->university_program_id, 'client_id' => $lms_client_id])->first();

							$UniversityprogramCourse_id = isset($UniversityprogramCourse->university_program_course_id) ?$UniversityprogramCourse->university_program_course_id : null;
						
						

							$isExist = UniversityProgramCourseSemesterModel::where('university_program_course_id', $UniversityprogramCourse_id)->first();
							if($isExist){
								$upcs_id = $isExist->university_program_course_semester_id;
							} else {
								$upcs_id = null;
							}

							$insertData['university_program_course_semester_id'] = $upcs_id; 
							$insertData['university_program_course_id'] = $UniversityprogramCourse_id;
							$insertData['program_id'] = isset($semester) && !empty($semester) ? $semester->program_id  : null;
							$insertData['client_id'] = $lms_client_id;
							$insertData['created_by'] = $lms_client_id; 

							$upcData['university_program_id'] = isset($getUniversityProgram) && !empty($getUniversityProgram) ? $getUniversityProgram->university_program_id : null;
							$upcData['mst_courses_id'] = isset($mstCourse) && !empty($mstCourse) ? $mstCourse->mst_courses_id : null;
							$upcData['client_id'] = $lms_client_id;
							$upcData['created_by'] = $lms_client_id; 

							//dd($insertData);						
							$all_data_set['insertData'] = $insertData;
							$all_data_set['upcData'] = $upcData;

							if($isExist){
								// Update //
								$updateData = $this->updateValidData($all_data_set);
								if($updateData){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$createData = $this->createValidData($all_data_set);
								if($createData){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							}
						}

					}
					
					$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
					return $this->sendResponse($response,'', 'object');
				}else{
					$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
					return $this->sendResponse($response,'', 'object');
					//return $this->sendError('Something went wrong: ' . '', 403);
				}
								
			}	

		}
		catch(Exception $e) {
			//dd($e);
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}




	}


	function updateValidData($data_set){
		if(!empty($data_set)){
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				DB::beginTransaction();
				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$result = UniversityProgramCourseSemesterModel::where('university_program_course_semester_id', $insertData['university_program_course_semester_id'])->update($insertData);

				if($result){
					DB::Commit();
					return true;
				} else {
					//DB::rollback();
					return false;
				}

			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function createValidData($data_set){

		try {
			if(!empty($data_set)){
				//dd($data_set);
				if(isset($data_set['insertData']) && !empty($data_set['insertData']) && isset($data_set['upcData']) && !empty($data_set['upcData'])){
					
					DB::beginTransaction();

					$insertData = $data_set['insertData'];

					if($insertData['university_program_course_id'] != null){
						$upc_id = $insertData['university_program_course_id'];
					} else {
						$upcData = $data_set['upcData'];						
						$upc_id = UniversityProgramCourseModel::insertGetId($data_set['upcData']);
					}

					$insertData['university_program_course_id'] =  $upc_id;

					$client_id = $insertData['client_id'];

					//dd($insertData);
					$result = UniversityProgramCourseSemesterModel::create($insertData);			
					$result->save();				
					$insertId = $result->id;
					DB::Commit();

					return true;
				} else {
					return false;
				}
			} else {
				return false;
			}
		} catch(Exception $e) {
			//dd($e);
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}
	}



	public function APIImportIndividualData(Request $request)
  {

    if($request->post()) 
    {
			// dd($request->all());

			

      //DB::beginTransaction();
      try {
				$lms_client_id = Auth::user()->client_id;
        $rand_number_is_unique = Str::uuid()->toString();
        $slug = $request->input('slug');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));
        $headerID = $request->input('api_import_header_id');
				// ===================================================// 

				$rand_number_is_unique = Str::uuid()->toString();

				$update_id = APIImportDetails::updateTransactionIdWithOutAPI(['headerID' => $headerID, 'updated_by'=>$lms_client_id, 'rand_no'=>$rand_number_is_unique]);

				
				
				$getActiveDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $rand_number_is_unique]);	
				//dd($getActiveDataSet);		

				if(isset($getActiveDataSet) && !empty($getActiveDataSet)){

					foreach($getActiveDataSet as $val){

						$getUniversityProgram = UniversityProgramModel::where(['erp_id' => $val->c1, 'client_id' => $lms_client_id])->first();
						$mstCourse = MstCourse::where(['erp_id' => $val->c2, 'client_id' => $lms_client_id])->first();					
						$semester = ProgramModel::where(['erp_id' => $val->c3, 'client_id' => $lms_client_id])->first();

						if(isset($getUniversityProgram) && !empty($getUniversityProgram) && isset($mstCourse) && !empty($mstCourse))
						{

							$UniversityprogramCourse = UniversityProgramCourseModel::where(['mst_courses_id' => $mstCourse->mst_courses_id, 'university_program_id' => $getUniversityProgram->university_program_id, 'client_id' => $lms_client_id])->first();

							$UniversityprogramCourse_id = isset($UniversityprogramCourse->university_program_course_id) ?$UniversityprogramCourse->university_program_course_id : null;
						
						

							$isExist = UniversityProgramCourseSemesterModel::where('university_program_course_id', $UniversityprogramCourse_id)->first();
							if($isExist){
								$upcs_id = $isExist->university_program_course_semester_id;
							} else {
								$upcs_id = null;
							}

							$insertData['university_program_course_semester_id'] = $upcs_id; 
							$insertData['university_program_course_id'] = $UniversityprogramCourse_id;
							$insertData['program_id'] = isset($semester) && !empty($semester) ? $semester->program_id  : null;
							$insertData['client_id'] = $lms_client_id;
							$insertData['created_by'] = $lms_client_id; 

							$upcData['university_program_id'] = isset($getUniversityProgram) && !empty($getUniversityProgram) ? $getUniversityProgram->university_program_id : null;
							$upcData['mst_courses_id'] = isset($mstCourse) && !empty($mstCourse) ? $mstCourse->mst_courses_id : null;
							$upcData['client_id'] = $lms_client_id;
							$upcData['created_by'] = $lms_client_id; 

							//dd($insertData);						
							$all_data_set['insertData'] = $insertData;
							$all_data_set['upcData'] = $upcData;

							if($isExist){
								// Update //
								$updateData = $this->updateValidData($all_data_set);
								if($updateData){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$createData = $this->createValidData($all_data_set);
								if($createData){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							}
						}						
					}

					//$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'y']);

					//DB::commit();
					Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
          return redirect()->route('development_mode.api_import');
				}
				else
				{
					return back();
				}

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