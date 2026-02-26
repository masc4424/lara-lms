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
use App\CourseUser;
use App\SectionModel;

use Session;

class CourseTeacherController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function courseteacherMapping(Request $request){
		
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {

			
					
			if(isset($request_data) && !empty($request_data)){
				$header_data['module_name'] = 'course_section_teacher_mapping_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

				foreach($request_data as $key => $value){				

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = $value['teacherEmail'];
					$import_details[$key]['c2'] = $value['courseErpId'];
					$import_details[$key]['c3'] = $value['sectionErpId'];
					$import_details[$key]['c4'] = $value['groupErpId'];

				}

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

						$mstCourseID = MstCourse::getCourseIdByErpId($val->c2, $lms_client_id);
						$sectionID = SectionModel::getSectionIdByErpId($val->c3, $lms_client_id);
						$userDtls = User::where(['email' => $val->c1, 'client_id' => $lms_client_id,'user_type' => 't'])->first();
            if(!$mstCourseID){
              APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
              continue;
            }
						$courseID = MstCourse::getActiveTerm($mstCourseID, $lms_client_id);
            if(!$courseID) {
              $term = Terms::where('client_id', $lms_client_id)->where('is_active','y')->where('is_admission','y')->first();
              if(!$term) {
                APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
                continue;
              } else {
                $termID = $term->term_id;
                DB::statement('CALL termCreateActiveCourse(?,?)', [$termID,0]);
                $courseID = MstCourse::getActiveTerm($mstCourseID, $lms_client_id);
              }
            }
						if($courseID != null && $sectionID != null){
							
							$userId = isset($userDtls) && !empty($userDtls) ? $userDtls->id : null;

							$result = CourseUser::upsertCourseSectionUser($lmsClientUserId,$lms_client_id,$courseID,$sectionID,$userId);

							$update = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
						} else {
              APIImportDetails::where('api_import_details_id',$val->api_import_details_id)->update(['updated_by'=>$lmsClientUserId,'is_active' => 'y','record_status'=>'n','rand_upload_lock'=> NULL]);
              continue;
            }

					}
					
					$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
					return $this->sendResponse($response,'', 'object');
				} else {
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





	public function APIImportIndividualData(Request $request)
  {

    if($request->post()) 
    {
			// dd($request->all());

			

      //DB::beginTransaction();
      try {
				$lms_client_id = Auth::user()->client_id;
				$lmsClientUserId = Auth::user()->id;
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

						$mstCourseID = MstCourse::getCourseIdByErpId($val->c2, $lms_client_id);
						$sectionID = SectionModel::getSectionIdByErpId($val->c3, $lms_client_id);
						$userDtls = User::where(['email' => $val->c1, 'client_id' => $lms_client_id,'user_type' => 't'])->first();
	
						$courseID = MstCourse::getActiveTerm($mstCourseID, $lms_client_id);

						if($courseID != null && $sectionID != null){
							
							$userId = isset($userDtls) && !empty($userDtls) ? $userDtls->id : null;
							
							$result = CourseUser::upsertCourseSectionUser($lmsClientUserId,$lms_client_id,$courseID,$sectionID,$userId);

							$update = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
						}

					}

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