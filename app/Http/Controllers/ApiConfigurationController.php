<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;
use App\RoleModel;
use App\City;
use App\State;
use App\Country;
use App\User;
use App\ModelHasRolesModel;
use App\EmployeeDetailsModel;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\Terms;
use App\SessionModel;
use App\CourseStudentModel;

use App\AcademicGroupModel;
use App\CourseTemplateHeaderModel;

use App\Imports\Bulkimport;
use App\Bulkimportdetail;
use App\Exports\UserExport;
use App\Exports\TeacherExport;
use App\Exports\StudentExport;
use App\Exports\CourseStudentExport;
use App\Exports\ProgramExport;
use App\Exports\SemesterExport;
use App\Exports\courseMasterExport;
use App\Exports\activeCourseExport;
use App\Exports\ScheduleStudentExport;
use App\Exports\CourseCriteriaExport;

use App\Exports\HolidayExport;
use App\Exports\OutSideDataExport;
use App\Exports\QuestionyExport;

use App\Exports\ExamAttendanceUploadExport;
use App\Exports\QuestionwiseMarksEntryExport;
use App\Exports\SectionwiseMarksEntryExport;
use App\Exports\ExamApplicationExport;
use App\Exports\AnswerSheetUploadExport;
use App\Exports\QuestionPaperUploadExport;
use App\Exports\StudentRegisterExport;
use App\Exports\RaScheduleDetailsStudent;
use App\Exports\StudentProfileDataExport;

use Maatwebsite\Excel\Facades\Excel;

use App\BulkImportDetailsModel;

use App\QuestionDifficultyModel;
use App\ExaminationNameModel;
use App\QuestionCategoriesModel;
use App\QuestionTypeModel;
use App\Course;
use App\Models\ExamScheduleModel;

use App\UniversityProgramModel;
use App\AwardModel;
use App\DegreeTypeModel;
use App\SectionModel;

use App\CommonModel;
use App\CourseCriteriaModel;

use App\AcademicStructModel;
use App\CourseTypeModel;
use App\Models\ActivityLog;
use App\Models\APIImportDetails;

use App\Helpers\ImageHelper;
use ZipArchive;

use Log;
use Laravel\Passport\ClientRepository;

use GuzzleHttp;

class ApiConfigurationController extends Controller
{
  
  public function api_configuration(Request $request)
  {    
      if(!permissionCheck(['bulkimport','All Permission'])) {
          return response()->json(['error' => trans('flash.NoPermission')]);
      }
      $this->data['title'] = 'Api Configuration';
      
      return view(theme_admin .'.api_configuration.index', $this->data); 
  }
  public function configuration(Request $request, $slug)
  {

      /*Start Filed defifination for users also create field name*/

      if(($slug == 'staff'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Role',
            'c9' => 'Employee id',
            'c10' => 'Account'
          );
      }      
      elseif(($slug == 'teacher'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c10' => 'Gender',
            'c4' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Employee id',
            'c9' => 'Role',
            'c10' => 'Account'
          );
      }
      elseif(($slug == 'student_api'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c10' => 'Gender',
            'c4' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Identification Number',
            'c18' => 'Term',
            'c19' => 'Program',
            'c20' => 'Semester'
          );
      }
      elseif($slug == 'program')
      {
          $field_name = array(
            'c1' => 'Program Name',
            'c2' => 'Level of Study',
            'c3' => 'Degree Type',
            'c4' => 'Code',
            'c5' => 'Duration',
            'c6' => 'Description',
            'c7' => 'Department'
          );
      }
      elseif($slug == 'active_course')
      {
          $field_name = array(
            'c1' => 'Terms',
          /*  'c2' => 'Course Title',
            'c3' => 'Course Code',
            'c4' => 'Course Credits',
            'c5' => 'Account Acadamic Structure',
            'c6' => 'Account Acadamic Structure Level',
            'c7' => 'Template',
            'c8' => 'Course Description'*/
            
            'c2' => 'Program',
            'c3' => 'Course Name'
          );
      }
      elseif($slug == 'course_master')
      {
          $field_name = array(
            'c1' => 'Course Title',
            'c2' => 'Course Code',
            'c3' => 'Course Credits',
            'c4' => 'Template',
            'c5' => 'Level of Study',
            'c6' => 'Course Type',
            'c7' => 'Is Elective Course',
            'c8' => 'L',
            'c9' => 'T',
            'c10' => 'P',
            'c11' => 'Account',
            'c12' => 'Department',
          );
      }
      elseif($slug == 'question')
      {
          $field_name = array(            
            'c1' => 'Question',
            'c2' => 'Option one',
            'c3' => 'Option two',
            'c4' => 'Option three',
            'c5' => 'Option four',
            'c6' => 'Answer',
            'c10' => 'Question Type',
            'c11' => 'Marks'
          );
      }
      elseif($slug == 'holiday')
      {
          $field_name = array(
            'c1' => 'Holiday Title',
            'c2' => 'Holiday Type',
            'c3' => 'Starts Date',
            'c4' => 'End Date',
            'c5' => 'Is Multiple Days'
          );
      }
      elseif($slug == 'exam_attendance_upload')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Absent status'
          );
      }
      elseif($slug == 'question_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'overall_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'section_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'exam_application')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }

      elseif($slug == 'course_student')
      {
          $field_name = array(
            'c1' => 'Student Name',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Roll',
            'c4' => 'Course',
            'c5' => 'Section',
            'c6' => 'Unique ID',
            'c7' => 'Is Allocate'
          );
      }
      elseif($slug == 'course_criteria')
      {
          $field_name = array(
            'c1' => 'Program',
            'c2' => 'Semester'                
          );
      }

      elseif($slug == 'student_profile_image')
      {
          $field_name = array(
            'c1' => 'Image',
            'c2' => 'Identification Number'
          );
      }

      elseif($slug == 'student_register')
      {
         Session::flash('error', "Configuration not required");
        return redirect(Route('development_mode.api_configuration'));
      }
      elseif(($slug == 'student_profile_data'))
      {
          $field_name = array(
            'c1' => 'ClassRollNo',
            'c2' => 'Name',
            'c3' => 'EnrollmentNo',
            'c4' => 'Rank',
            'c5' => 'EntranceExam',
            'c6' => 'Registration No',          
            'c7' => 'University Roll',
            'c8' => 'LateralEntry',
            'c9' => 'CasteName',
            'c10' => 'PWD',
            'c11' => 'CourseName',
            'c12' => 'CoreSubjectName',
            'c13' => 'Semester',
            'c14' => 'Mobile',
            'c15' => 'Email',
            'c16' => 'ClassRollYear',
            'c17' => 'DOB',
            'c18' => 'FathersName',
            'c19' => 'FathersOccupation',
            'c20' => 'MothersName',
            'c21' => 'MothersOccupation',
            'c22' => 'ParentsName',
            'c23' => 'ParentsMobile',
            'c24' => 'ParentsEmail',
            'c25' => 'FamilyIncome',
            'c26' => 'Gender',
            'c27' => 'GenderName',
            'c28' => 'NationalityName',
            'c29' => 'AadharCardNo',
            'c30' => 'ReligionName',
            'c31' => 'BloodGroup',
            'c32' => 'DomicleStateName',
            'c33' => 'PermAddress',
            'c34' => 'PermCountryName',
            'c35' => 'PermState',
            'c36' => 'PermDistrict',
            'c37' => 'PermPS',
            'c38' => 'PermPO',
            'c39' => 'PermPincode',
            'c40' => 'MailAsPermanent',
            'c41' => 'MailAddress',
            'c42' => 'MailCountryName',
            'c43' => 'MailState',
            'c44' => 'MailDistrict',
            'c45' => 'MailPO',
            'c46' => 'MailPS',
            'c47' => 'MailPincode',
            'c48' => 'BreakInStudies',
            'c49' => 'BreakInStudiesReason',
            'c50' => 'MakautRegistered',
         //   'c51' => 'RegistratioNo',
            'c51' => 'OtherUniversityName',
            'c52' => 'CourseType',
            'c53' => 'AllottedBranch',
            'c54' => 'AllottedCategory',
            'c55' => 'IsApproved',
            'c56' => 'IsFormSubmitted',
            'c57' => 'HSRegnNo',
            'c58' => 'ApplicationID1',
            'c59' => 'Total Marks UG',
            'c60' => 'Total Marks Class 10',
            'c61' => 'Total Marks Class 12',
            'c62' => 'Total Marks Diploma',
            'c63' => 'Marks Obtained UG',
            'c64' => 'Marks Obtained Class 10',
            'c65' => 'Marks Obtained Class 12',
            'c66' => 'Marks Obtained Diploma',
            'c67' => 'Percentage UG',
            'c68' => 'Percentage Class 10',
            'c69' => 'Percentage Class 12',
            'c70' => 'Percentage Diploma'
          );
      }
      

     

      $this->data['field_name'] = $field_name;
      /*End Filed defifination for users*/


     
      /*Start Fetch validation rule */
      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();
            
      /*End Fetch validation rule */

      /*Start Fetch validation rule selected for particular field */
      $select_validation = DB::table('adm_trn_bulk_import_validation as atbiv')
            ->Join('adm_mst_bulk_import_validation_rule as ambivr','ambivr.rule_id','=','atbiv.rule_id')
            ->select('atbiv.*','ambivr.rule_name','ambivr.rule_id as rid')
            ->where('atbiv.module_name', '=' , $slug)
            ->where('atbiv.client_id', Auth::User()->client_id)
            ->get();

      /*End Fetch validation rule selected for particular field */


      $this->data['select_type'] = $select_type;
      $this->data['slug'] = $slug;
      $this->data['select_validation'] = $select_validation;

      if ($slug == 'course_master') {
        $this->data['title'] = 'Course Master Configuration'; //Sampurna //9/8/24 because title for course master was coming as course_master configuration
      } 
      else if($slug == 'course_student'){
        $this->data['title'] = 'Course Student Configuration';
      }
      else if($slug == 'course_criteria'){
        $this->data['title'] = 'Course Criteria  Configuration';
      }
      else if($slug == 'student_profile_image'){
        $this->data['title'] = 'Student Profile Image  Configuration';
      }
      else {
          $this->data['title'] = ucfirst(trans($slug)) . ' Configuration';
      }
      $this->data['route_list'] = route('development_mode.api_configuration');
      $this->data['is_student'] = true;
      $this->data['required_role'] = false;
      return view(theme_admin.'.api_configuration.configuration',$this->data);
  }
  public function configurationSave(Request $request)
  {
    if($request->isMethod('post'))
    {      
      $request_data = $request->All();
      //dd($request_data);
      $slug = $request->slug;
      if(isset($request_data))
      {
        foreach($request_data['validation_id'] as $key => $val)
        {
          if($val == 'new')
          {
            $field_name = $request_data['field_name'][$key];
            $field_type = $request_data['field_type'][$key];
            $decidetorecord = $request_data['decidetorecord'][$key];

            $input = array(           
                            'rule_id'      => $field_type,
                            'module_name'  => $slug,
                            'field_name'   => $field_name,
                            'status'       => $decidetorecord,
                            'client_id'       => Auth::User()->client_id
                          );
            DB::table('adm_trn_bulk_import_validation')->insert($input);
          }
          else
          {
            $field_name = $request_data['field_name'][$key];
            $field_type = $request_data['field_type'][$key];
            $decidetorecord = $request_data['decidetorecord'][$key];
            $validation_id = $request_data['validation_id'][$key];

            $input = array(           
                            'rule_id'      => $field_type,
                            'module_name'  => $slug,
                            'field_name'   => $field_name,
                            'status'       => $decidetorecord,
                            'client_id'       => Auth::User()->client_id
                          );
            DB::table('adm_trn_bulk_import_validation')
          ->where('fieldvalidation_id', $validation_id)
          ->update($input);
          }
        }

        //Session::flash('success',trans('flash.UpdatedSuccessfully'));
       // return redirect(Route('bulkimport.index'));


        Session::flash('success',trans('flash.Updated',['module'=>$slug . ' configuration']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$slug . ' configuration']));
        return redirect(Route('development_mode.api_configuration'));

        //return back()->with('success', 'Bulk Import Configuration update successfully..');
      }
    }
  }

  public function viewLog(Request $request, $slug)
  {
  
    
    /*if($slug == 'staff') 
    {*/
      
      
    // $title=__('adminstaticword.ShowFiles'.$slug);
    $title = __("ShowFiles  {$slug}");

    if($request->ajax()) 
    {
      //dd(11);
      try 
      {
        sleep(1);

       
        //$staff_results=$this->get_showfiles_record($slug);
        //dd($staff_results);

        $staff_results =  DB::table('adm_tran_api_import_header as t1')
                            ->join('users as t2','t1.created_by','=','t2.id')
                            ->join('adm_tran_api_import_details as bid','bid.api_import_header_id','t1.api_import_header_id')
                            ->select('t1.api_import_header_id','t2.full_name as created_by','t1.created_at','t1.status')
                            ->selectRaw("count(bid.api_import_details_id) as total_recode, sum(IF(bid.record_status='n',1,0)) as total_error, sum(if((bid.is_active='y' and bid.record_status='y'),1,0)) as total_upload")
                            ->where('t1.module_name',$slug)
                            ->where('t1.client_id',Auth::User()->client_id)
                            ->groupBy('t1.api_import_header_id')
                            ->orderBy('t1.api_import_header_id', 'DESC')->get();

        //dd($staff_results);

        return DataTables::of($staff_results)
                ->addIndexColumn()

                ->addColumn('total_counter', function($row){

                  $btn_counter = '<span>'.$row->total_recode.'</span>';
                  $btn_counter .= '/<span>'.$row->total_error.'</span>';
                  $btn_counter .= '/<span>'.$row->total_upload.'</span>';
                  return $btn_counter;

                })

                ->addColumn('status', function($row){
                  $btn_record_counter = 0;
                  if(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_upload == $row->total_recode))
                  {
                    $btn_record_counter = 3; // Uploaded
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload == 0))
                  {
                    $btn_record_counter = 1; // Pending
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_error > 0) && ($row->total_recode > $row->total_upload))
                  {
                    $btn_record_counter = 2; // Partially
                  }

                  
                  return $btn_record_counter;

                })

                ->addColumn('created_at', function($row){
                  return date('d-M-Y H:m:s',strtotime($row->created_at));
                })

                ->addColumn('action', function($row) use ($slug) {
                    if (strtolower($slug) === 'student_profile_image') {
                      return '';
                    }

                    $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                      if(($row->total_recode > 0) && ($row->total_error > 0))
                      {
                        $btn .= '<a href="'.route('development_mode.showimportlogdata',[$slug,$row->api_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->api_import_header_id.'">View logs</a>';
                      }else{    
                      $btn .= '<a href="'.route('development_mode.showimportlogdata',[$slug,$row->api_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->api_import_header_id.'">View logs</a>';
                    }
                                                              
                    $btn .= '</div>
                    </div>';
                            
                    return $btn;
                })
                ->rawColumns(['status','total_counter','action','created_at'])
                ->make(true);          
      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {
      if(!permissionCheck(['bulkimport_view_data','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }

      $this->data['title'] = $title;
      $this->data['route_list'] = route('development_mode.view_log',[$slug]);
      $this->data['bulk_action_url'] = route('development_mode.api_configuration');
      return view(theme_admin.'.api_configuration.view_log',$this->data);
    }
  
  }

  public function viewLogdata(Request $request,$slug, $id)
  {
    if($request->ajax()) 
    {
        
      try 
      {
      

        if($slug== 'course_master' || $slug == 'active_course' || $slug=='holiday' || $slug=='question' || $slug=='program' || $slug=='exam_attendance_upload' || $slug=='schedule_student' || $slug=='exam_attendance_upload' || $slug=='course_student' || $slug=='student_register' || $slug=='course_criteria' || $slug=='student_profile_data')
        {
          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.api_import_header_id','=','t1.api_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.api_import_details_id','t3.api_import_details_id')
            ->where('t3.status','y');
          })
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')

          ->select('t1.api_import_details_id','t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c10',DB::raw("count(t3.api_import_details_id) as cntstatus"),'t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.api_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.api_import_details_id')
          ->get();

          return DataTables::of($rs)
          
          ->addColumn('errors', function($row){
         
            if($row->cntstatus < 1)
            {
              return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
            else
            {
              $field_name = $this->BulkImportConfigurationArray($row->slug);
              //dd($return_config_array);
              $error = '<ul class="bulk-errors-show">';
              if(isset($row->rule_name))
              {
                $rule = explode(',',$row->rule_name);
                $total_count = count($rule);

                $selected_field = null;
                
                foreach($rule as $key => $val)
                {
                  $key ++;

                  $new_val = explode('|',$val);

             /*     
                  $field_name_key = $new_val[1];


                  foreach ($field_name as $key_new => $value) {
                    
                      if ($key_new === trim($field_name_key)) {
                          $selected_field = $value;
                          break; // Exit the loop once the key is found
                      }
                  }
                  
                  if ($selected_field !== null) {
                      $selected_field = $selected_field;
                  } else {
                      $selected_field = '';
                  }

                  $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($selected_field)) . ' ' . $new_val[0] .'.</li>';

                  */

                  if(isset($field_name[trim($new_val[1])]))
                  {
                    $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                  }
                }
              }
              $error .= '</ul>';
              return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;" id="dropdownLabelOne'.$row->api_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->api_import_details_id.'">'.$error.'
                                </div>

                                ';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            
            if($row->slug == 'program')
            {
              $btn.= '<a href="'.route('development_mode.editProgram', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'course_master')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_master', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'active_course')
            {
              $btn.= '<a href="'.route('development_mode.edit_active_course', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question')
            {
              $btn.= '<a href="'.route('development_mode.edit_question', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday')
            {
              $btn.= '<a href="'.route('development_mode.edit_holiday', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'exam_attendance_upload')
            {
              $btn.= '<a href="'.route('development_mode.edit_exam_attendance_upload', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'schedule_student')
            {
              $btn.= '<a href="'.route('development_mode.edit_schedule_student', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_student')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_student', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_register')
            {
              $btn.= '<a href="'.route('development_mode.edit_student_register', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_criteria')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_criteria', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_profile_image')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("development_mode.edit_student_profile_image", $row->api_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_profile_image').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else
            {
              $btn.= '<a href="'.route('development_mode.edit_course_master', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 


        }

        else
        {
          $rs = DB::table('adm_tran_api_import_details as t1')
          ->join("adm_tran_api_import_header as t2",'t2.api_import_header_id','=','t1.api_import_header_id')
          ->leftJoin('adm_trn_api_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.api_import_details_id','t3.api_import_details_id')
            ->where('t3.status','y');
          }) 


          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')



          ->select('t1.api_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.api_import_details_id) as cntstatus"),'t1.c5','t1.c6','t1.c7','t1.c8','t1.c4','t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.api_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.api_import_details_id')
          ->get();

          //dd($rs);


          return DataTables::of($rs)
          
          ->addColumn('errors', function($row){
         
            if($row->cntstatus < 1)
            {
              return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
            else
            {
              $field_name = $this->BulkImportConfigurationArray($row->slug);
           
              $error = '<ul class="bulk-errors-show">';
              if(isset($row->rule_name))
              {
                $rule = explode(',',$row->rule_name);
                $total_count = count($rule);

                $selected_field = null;
                
                foreach($rule as $key => $val)
                {
                  $key ++;

                  $new_val = explode('|',$val);

                  if(isset($field_name[trim($new_val[1])]))
                  {
                    $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                  }

                  
                }
              }
              $error .= '</ul>';
              return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;" id="dropdownLabelOne'.$row->api_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->api_import_details_id.'">'.$error.'
                                </div>

                                ';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            if($row->slug == 'staff')
            {
              $btn.= '<a href="'.route('development_mode.editStaff', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'teacher')
            {
              $btn.= '<a href="'.route('development_mode.editTeacher', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_api')
            {
              $btn.= '<a href="'.route('development_mode.editStudent', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'program')
            {
              $btn.= '<a href="'.route('development_mode.editProgram', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 

        }
          
          


      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {

      
      $this->data['title'] = ucfirst($slug);
      $this->data['route_list'] = route('development_mode.viewLogdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('development_mode.api_configuration');
      $this->data['api_import_header_id'] = $id;
      $this->data['slug'] = $slug;
      if($slug=='program')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_program',$this->data);
      }
      else if($slug== 'course_master')
      {
        $this->data['title'] = __('adminstaticword.course_master');
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_master',$this->data);
      }
      else if($slug== 'active_course')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_active_course',$this->data);
      } 
      else if($slug== 'holiday')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_holiday',$this->data);
      } 
      else if($slug== 'question')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_question',$this->data);
      }
      else if($slug== 'exam_attendance_upload')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_exam_attendance_upload',$this->data);
      }
      else if($slug== 'schedule_student')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_schedule_student_upload',$this->data);
      }
      else if($slug== 'course_student')
      {
        $this->data['title'] = __('adminstaticword.course_student');
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_student_upload',$this->data);
      }

      else if($slug== 'student_register')
      {
        $this->data['title'] = __('adminstaticword.register').' '.__('adminstaticword.student');;
        return view(theme_admin.'.api_configuration.uploaded_data_log_register_student_upload',$this->data);
      }
      elseif($slug=='course_criteria')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_criteria',$this->data);
      }
      elseif($slug=='student_profile_data')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_student_profile_data',$this->data);
      }
      else
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log',$this->data);
      } 
      
    }
    
  }


  public function individualData(Request $request)
  {

    if($request->post()) 
    {



      DB::beginTransaction();
      try {
        $rand_number = rand();
        $slug = $request->input('slug');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));

        $api_import_header_id = $request->input('api_import_header_id');

        

        $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id',$api_import_header_id)->first();

        $datacount = BulkImportDetailsModel::where('api_import_header_id',$api_import_header_id)->where('is_active','y')->count();
        //print_r($datacount);dd();
        $is_update = 0;
        if((isset($datacount)) && (($datacount) > 0))
        {  

          
          $rand_number_is_unique = rand();      
          $update_id = BulkImportDetailsModel::where('api_import_header_id',$api_import_header_id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
                DB::commit();

          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);

          if($is_unique_check)
          {
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));

            return back();
          }

       
          $update_id = BulkImportDetailsModel::where('api_import_header_id',$api_import_header_id)->where('is_active','y')->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number]);
          
              if($update_id)
              {
                $is_update = 1;
              }
              

          if($is_update)
          {
            if ($student_slug === 'student_profile_image') {
              $sourcePath = storage_path('app/temp/');
              $files = [];

              \Log::info("Starting file move for slug = student_profile_image from: $sourcePath");

              foreach (glob($sourcePath . '*') as $filePath) {
                  \Log::info("File found: $filePath");
                  $files[] = new \Symfony\Component\HttpFoundation\File\File($filePath);
              }

              if (!empty($files)) {
                  $uploadedFiles = ImageHelper::multiple_file_upload($files, 'profile_img');
                  \Log::info('Files successfully moved to public/lms_media/profile_image', ['files' => $uploadedFiles]);
              } else {
                  \Log::warning('No files found in temp folder to move.');
              }
            }

            DB::commit();
            
            $validation_exicution = DB::select('call bullkUploadDataInTable('.$rand_number.')');
            if(ucfirst($slug) == 'Staff' || ucfirst($slug) == 'Teacher' || ucfirst($slug) == 'Student')
            {
              $bcc_recipients = DB::table('adm_tran_bulk_import_details as bid')
                ->join('users as u', 'u.email', 'bid.c5')
                ->where('bid.api_import_header_id',$api_import_header_id)
                ->pluck('bid.c5')->toArray();
              User::sendBulkOnboardEmail($bcc_recipients,strtolower($slug));
            }
            //dd(123);

            Session::flash('success',trans('flash.Updated',['module'=>ucfirst($slug).' List']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
           
            //return back();
            return redirect()->route('development_mode.view_log', [$import_header_data->module_name]);

          }
          else
          {
            Session::flash('error', "The data can't be move until the error is resolved.");
            return back();
          }
        }
        else
        {
          return back();
        }
      }
      catch(Exception $e) {
     
        
        DB::rollback(); 
        return back();
      }
    }



  }

  public function editStaff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        //dd($request->all());
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
          $insertData['c8'] = $request->c8;
          $insertData['c9'] = $request->c9;
          $insertData['c10'] = $request->c10;

          /*$insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
          $insertData['c14'] = $request->c14;
          $insertData['c15'] = $request->c15;
          $insertData['c16'] = $request->c16;
          $insertData['c17'] = $request->c17;
          $insertData['c18'] = $request->c18;
          $insertData['c19'] = $request->c19;
          $insertData['c20'] = $request->c20;
          $insertData['c21'] = $request->c21;
          $insertData['c22'] = $request->c22;
          $insertData['c23'] = $request->c23;
          $insertData['c24'] = $request->c24;*/

        //  $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
       //   $insertData['client_id'] = Auth::user()->client_id;
        //  $insertData['role']=null;
       //   $insertData['status'] = isset($request->status) ? 1 : 0;
       //   $insertData['verified'] = isset($request->verified) ? 1 : 0;
       //   $insertData['detail'] = $request->detail;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          $header_details = BulkImportDetailsModel::join('adm_tran_bulk_import_header','adm_tran_bulk_import_header.api_import_header_id','adm_tran_bulk_import_details.api_import_header_id')->where('api_import_details_id',$id)->first();
          $slug = $header_details->module_name;
          $api_import_header_id = $header_details->api_import_header_id;

        //  $isUpdate = DB::table('adm_tran_bulk_import_details')->where('api_import_details_id',$id)->update($insertData);

          //dd('123');


          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));

            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('development_mode.viewLogdata', ['staff', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
       
        /*$this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all(); */
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);

        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'staff', 'id' => $this->data['row']->api_import_header_id]);     
        $this->data['is_student'] = false;
        //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['required_role'] = false;

        $this->data['account'] = AcademicStructModel::get_acccount_structure();

        return view(theme_admin.'.api_configuration.form_staff',$this->data);
        //return view('admin.user.edit',$this->data);
      }
  }

  public function editTeacher(Request $request ,$id )
  {


    if($request->isMethod('post')) {
      //dd($request->all());
      $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
   
      $data = [
      //  'c1' => 'required',
      //  'c3' => 'required',
     //   'c5'=>'required',
      //  'c6' => 'required|regex:/[0-9]{9}/',          
     //   'c7'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1;
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
        $insertData['c8'] = $request->c8;
        $insertData['c9'] = $request->c9;
        $insertData['c10'] = $request->c10;

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

    


        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.teacher')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



          return redirect()->route('development_mode.viewLogdata', ['teacher', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
      
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
     
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
      $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
      ->select('*')
      ->where('atbid.api_import_details_id',$id)
      ->first();
      // dd($this->data['row']);

      $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'teacher', 'id' => $this->data['row']->api_import_header_id]);      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;

      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      return view(theme_admin.'.api_configuration.form_teacher',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }


  public function editStudent(Request $request ,$id )
  {

    if($request->isMethod('post')) {
      // dd($request->all());
      $user = APIImportDetails::where('api_import_details_id', $id)->first();
   

      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1; // F name
        $insertData['c2'] = $request->c2; // M name
        $insertData['c3'] = $request->c3; // L name
        $insertData['c4'] = $request->c4; // Email
        $insertData['c6'] = $request->c6; // Mobile
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d'); 
        $insertData['c8'] = $request->c8; // Identification Number / Roll No
        $insertData['c18'] = $request->c18; //Term
        $insertData['c19'] = $request->c19; //program
        $insertData['c20'] = $request->c20; // term catagory

     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call ApiValidation('.$id.','.'0)'); // SP is not working 

          $import_header_data = DB::table('adm_tran_api_import_header as header')->select('*')->where('header.api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
         // $rand_number_is_unique = Str::uuid()->toString();
          //$update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          
          //$is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          //$relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('development_mode.showimportlogdata', ['student_api', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
      
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
      $client_id = Auth::User()->client_id;

      /*Select Program*/
      $this->data['program'] = DB::table('adm_mst_university_program as t1')
        ->select('t1.erp_id', 't1.name')
        ->where('t1.client_id',$client_id)
       // ->where('t1.program_id',$program_id)
        ->get();

     /*Select Tearm*/

      $this->data['term'] = DB::table('adm_trn_term as t1')
      ->select('t1.erp_id','t1.term_name')
      ->where('t1.client_id',$client_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['row'] = DB::table('adm_tran_api_import_details as atbid')
      ->select('*')
      ->where('atbid.api_import_details_id',$id)
      ->first();
      
     //dd($this->data['term']);

      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['sections'] = SectionModel::getClientSection();


      $this->data['breadcrumbs'] = DB::table('adm_tran_api_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'student_api', 'id' => $this->data['row']->api_import_header_id]);      
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      // dd($this->data['program'], $this->data['term'], $this->data['semesters'], $this->data['sections']);
      return view(theme_admin.'.api_configuration.form_student',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function editProgram(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = $request->c7;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');




          $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id',$user->api_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('development_mode.viewLogdata', ['program', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Semester');
        $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'program', 'id' => $this->data['row']->api_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;


        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = DB::table('adm_mst_program')->where('client_id',  Auth::user()->client_id)->select('name')->get();

        return view(theme_admin.'.api_configuration.form_program',$this->data);
      }
  }
  public function edit_course_master(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course') . ' ' . __('adminstaticword.Master')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');


            $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id',$user->api_import_header_id)->first();
            $slug = $import_header_data->module_name;
            $rand_number_is_unique = rand();
            $update_id = BulkImportDetailsModel::where('api_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
            $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
            $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);

            
            return redirect()->route('development_mode.viewLogdata', ['course_master', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

       // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        /*Acadamic Structure*/

        $academic_structure_group = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['academic_structure_group'] = $academic_structure_group;


        //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        /*Template*/

        $this->data['templates'] = DB::table('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        /*Level*/

        $academic_structure_g = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.name',$this->data['row']->c4)
        ->where('t1.is_active','y')
        ->first();

     

        $academic_structure = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
       // ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        $this->data['academic_structure'] = $academic_structure;

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Course'). ' ' .__('adminstaticword.Master');
        $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'course_master', 'id' => $this->data['row']->api_import_header_id]);        $this->data['is_student'] = false;
        $this->data['required_role'] = false;



        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = DB::table('adm_mst_program')->where('client_id',  Auth::user()->client_id)->select('name')->get();

       $this->data['course_type'] = CourseTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

       $this->data['account'] = AcademicStructModel::get_acccount_structure();

        return view(theme_admin.'.api_configuration.form_course_master',$this->data);
      }
  }
  public function edit_active_course(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          /*  
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = $request->c7;
          $insertData['c8'] = $request->c8;*/

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Active') . ' ' . __('adminstaticword.Course')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata', ['active_course', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

       // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        /*Acadamic Structure*/
        /*
        $academic_structure_group = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['academic_structure_group'] = $academic_structure_group; */


        //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        /*Template*/

        /*    
        $this->data['templates'] = DB::table('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();*/

        /*Level*/

        /*    
        $academic_structure_g = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.name',$this->data['row']->c5)
        ->where('t1.is_active','y')
        ->first();

     

        $academic_structure = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
        ->where('t1.is_active','y')
        ->get();



        $this->data['academic_structure'] = $academic_structure;

        */

         $course_code = DB::table('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = DB::table('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = DB::table('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Active') . ' ' . __('adminstaticword.Course');
        $this->data['route_list'] = route('development_mode.api_configuration');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_active_course',$this->data);
      }
  }
  public function edit_question(Request $request ,$id ,$qt_id = null)
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
          'c10' => 'required'
        ];


        $messages = [
            'c10.required' => 'Question Type field is required.',
        ];

        foreach ($data as $field => $rule) {
            if ($field !== 'c10') {
                $messages["$field.required"] = 'Please select a question type.';
            }
        }

        $request->validate($data, $messages);

        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          /*
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->option[0];
          $insertData['c3'] = $request->option[1];
          $insertData['c4'] = $request->option[2];
          $insertData['c5'] = $request->option[3];
          $insertData['c6'] = $request->is_correct[0];
          $insertData['c7'] = $request->is_correct[1];
          $insertData['c8'] = isset($request->is_correct[2])?$request->is_correct[2]:'';
          $insertData['c9'] = isset($request->is_correct[3])?$request->is_correct[3]:'';
          */

          switch ($request->question_type_id) {
              case '1':

                    $insertData['c1'] = $request->c1;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];

                    $insertData['c10'] = $request->c10;

                    $insertData['c6'] = $request->is_correct;
                    $insertData['c11'] = $request->marks;
                    
                  break;
              case '2':

                    $insertData['c1'] = $request->c1;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];

                    $insertData['c10'] = $request->c10;

                    $insertData['c6'] = isset($request->is_correct[0])?$request->is_correct[0]:'';
                    $insertData['c7'] = isset($request->is_correct[1])?$request->is_correct[1]:'';
                    $insertData['c8'] = isset($request->is_correct[2])?$request->is_correct[2]:'';
                    $insertData['c9'] = isset($request->is_correct[3])?$request->is_correct[3]:'';
                    $insertData['c11'] = $request->marks;

                  break;
              case '5':
                   
                    $insertData['c1'] = $request->c1;

                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;

                  break;
              case '6':

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;
                    $insertData['c11'] = $request->marks;

                  break;
              case '7':

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;              

                    $insertData['c2'] = preg_replace('/<\/?p>/', '', $request->option[0]);
                    $insertData['c11'] = $request->marks;

                  break;
              case '9':
                   
                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;

                  break;
              case '10':
                   
                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;

                  break;
              default:

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = isset($request->is_correct[0])?$request->is_correct[0]:'';
                    $insertData['c3'] = isset($request->is_correct[1])?$request->is_correct[1]:'';
                    $insertData['c4'] = isset($request->is_correct[2])?$request->is_correct[2]:'';
                    $insertData['c5'] = isset($request->is_correct[3])?$request->is_correct[3]:'';
                    $insertData['c11'] = $request->marks;

          }

      



          $insertData['updated_at'] = date('Y-m-d H:i:s');

          //dd($insertData);

          
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Question')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata',['question', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')

        ->join('adm_tran_bulk_question_tagging as tag','tag.api_import_header_id','atbid.api_import_header_id')
        ->join('adm_mst_question_type_label as qtl','tag.question_type_id','qtl.question_type_label_id')


        ->select('atbid.*','qtl.question_type_id  as question_type_id')
        ->where('atbid.api_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        //dd($this->data['breadcrumbs']);
        // dd($this->data['employeeDetails']);

        $this->data['id'] = $id;
        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Question');
        $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'question', 'id' => $this->data['row']->api_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;

        $this->data['qt_id'] = $qt_id;


        $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
        return view(theme_admin.'.api_configuration.form_question',$this->data);
      }
  }
  public function edit_holiday(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = date('Y-m-d', strtotime($request->c3));
          $insertData['c4'] = date('Y-m-d', strtotime($request->c4));
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
         /* $insertData['c7'] = $request->c7;
          $insertData['c8'] = $request->c8;*/

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Holiday')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata', ['holiday', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();
       

         $holy_day_type = DB::table('adm_mst_holy_day_type as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['holy_day_type'] = $holy_day_type;


        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Holiday');
        $this->data['route_list'] = route('development_mode.api_configuration');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.api_configuration.form_holiday',$this->data);
      }
  }

  public function edit_exam_attendance_upload(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Exam'). ' ' .__('adminstaticword.Attendance'). ' ' .__('adminstaticword.Upload')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata', ['exam_attendance_upload', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();       

         

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Exam'). ' ' .__('adminstaticword.Attendance').' '.__('adminstaticword.Upload');
        $this->data['route_list'] = route('development_mode.api_configuration');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.api_configuration.form_exam_attendance_upload',$this->data);
      }
  }

  public function edit_schedule_student(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = $request->c7;
          $insertData['c8'] = $request->c8;
          $insertData['c9'] = $request->c9;
          $insertData['c10'] = $request->c10;
          $insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
          $insertData['c14'] = $request->c14;
          $insertData['c15'] = $request->c15;
          $insertData['c16'] = $request->c16;
          $insertData['c17'] = $request->c17;
          $insertData['c18'] = $request->c18;
         

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Schedule').' '.__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata', ['schedule_student', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {


        $this->data['semester_details'] = DB::table('adm_tran_examination_schedule_details as esd')
        ->select('p.program_id', 'p.name as semester')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        //->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('p.program_id')
        ->get();

        $this->data['program_details'] = DB::table('adm_tran_examination_schedule_details as esd')
        ->select('up.university_program_id', 'up.name as program')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        //->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('up.university_program_id')
        ->get();


        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();
       

        //  $holy_day_type = DB::table('adm_mst_holy_day_type as t1')
        // ->select('t1.name')
        // ->where('t1.client_id',Auth::User()->client_id)
        // ->where('t1.is_active','y')
        // ->get();

        // $this->data['holy_day_type'] = $holy_day_type;


        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Schedule'). ' ' . __('adminstaticword.Student');
        $this->data['route_list'] = route('development_mode.api_configuration');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.api_configuration.form_schedule_student',$this->data);
      }
  }

  public function edit_course_student(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
    
      $data = [
        // 'c1' => 'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1;
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = $request->c7;
      
      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['course_student', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
      
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
      
      $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
      ->select('*')
      ->where('atbid.api_import_details_id',$id)
      ->first();
      // dd($this->data['employeeDetails']);

      // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      /*Acadamic Structure*/

      $academic_structure_group = DB::table('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      
      ->where('t1.is_active','y')
      ->get();

      $this->data['academic_structure_group'] = $academic_structure_group;


      //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

      /*Template*/

      $this->data['templates'] = DB::table('adm_tran_course_template_header as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.is_active','y')
      ->get();

      /*Level*/

      $academic_structure_g = DB::table('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.name',$this->data['row']->c4)
      ->where('t1.is_active','y')
      ->first();

    

      $academic_structure = DB::table('adm_tran_academic_struct as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      // ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
      ->select('*')
      ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
      ->first();

      $this->data['academic_structure'] = $academic_structure;

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.ShowFilescourse_student');
      $this->data['route_list'] = route('development_mode.api_configuration');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.api_configuration.form_course_student',$this->data);
    }
  }
  public function edit_student_register(Request $request ,$id )
  {
     if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
    
      $data = [
        // 'c1' => 'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1;
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
      
      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.student') .' ' .__('adminstaticword.register')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('development_mode.viewLogdata', ['student_register', $user->api_import_header_id]);
        }
        else
        {
          Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
          DB::rollback();
          return back()->withInput();
        }

      }
      catch(Exception $e) {
      
        DB::rollback(); 
        return back();
      }
    } 
    else 
    {
      
      $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
      ->select('*')
      ->where('atbid.api_import_details_id',$id)
      ->first();

      $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
      ->select('*')
      ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
      ->first();

      $this->data['uinversity_program'] = DB::table('adm_mst_university_program')->where('is_active','y')->where('client_id',Auth::User()->client_id)->get();
      $this->data['semester'] = DB::table('adm_mst_program')->where('is_active','y')->where('client_id',Auth::User()->client_id)->get();

      

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.ShowFilesstudent_register');
      $this->data['route_list'] = route('development_mode.api_configuration');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.api_configuration.form_student_register',$this->data);
    }
  }

  public function edit_course_criteria(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('api_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
         // $insertData['c5'] = $request->c5;
         // $insertData['c6'] = $request->c6;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('api_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>'Course Criteria']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('development_mode.viewLogdata', ['course_criteria', $user->api_import_header_id]);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }

        }
        catch(Exception $e) {
        
          DB::rollback(); 
          return back();
        }
      } 
      else 
      {
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.api_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
        ->select('*')
        ->where('header.api_import_header_id',$this->data['row']->api_import_header_id)
        ->first();

        $this->data['programs'] = UniversityProgramModel::getClientProgram(); 
        $this->data['semester'] = DB::table('adm_mst_program')->where('client_id', Auth::User()->client_id)->get();


        $dynamicArray = array();

        for ($i = 1; $i <= 50; $i++) {
            $dynamicArray[] = $i;
        }
        $this->data['core'] = $dynamicArray;

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Course_criteria');
        $this->data['route_list'] = route('development_mode.viewLogdata', ['type' => 'course_criteria', 'id' => $this->data['row']->api_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.api_configuration.form_course_criteria',$this->data);
      }
  }

  public function edit_student_profile_image(Request $request, $id)
  {
    if ($request->isMethod('post')) {
      $user = Bulkimportdetail::where('api_import_details_id', $id)->first();

      if (!$user) {
        return back()->with('error', 'User record not found.');
      }

      $rules = [
        'c1' => 'required',
      ];

      $validator = Validator::make($request->all(), $rules);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      DB::beginTransaction();

      try {
        $user->c1 = $request->c1;

        if ($request->hasFile('file')) {
          $image = $request->file('file');
          $originalFilename = $image->getClientOriginalName();

          $destinationPath = storage_path('app/temp/');

          // Remove old file if it exists
          if (!empty($user->c2)) {
              $oldFilePath = $destinationPath . $user->c2;
              if (file_exists($oldFilePath)) {
                  unlink($oldFilePath);
              }
          }

          $image->move($destinationPath, $originalFilename);
          $user->c2 = $originalFilename;
        }

        $user->updated_at = now();
        $user->updated_by = Auth::id();
        $user->save();

        DB::commit();

        DB::select('CALL bulkUploadFromValidation(?, ?)', [$id, 0]);

        Session::flash('success', trans('flash.Updated', ['module' => __('adminstaticword.ShowFilesstudent_profile_image')]));
        Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => $request->c1]));

        $headerID = $user->api_import_header_id ?? null;
        $slug = 'student_profile_image';

        if (!$headerID) {
          return back()->with('error', 'Missing header ID.');
        }

        $rand_number_is_unique = rand();

        BulkImportDetailsModel::where('api_import_header_id', $headerID)->update(['updated_by' => Auth::id(), 'rand_upload_lock' => $rand_number_is_unique]);

        $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug, $rand_number_is_unique);
        $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug, $rand_number_is_unique);

        $details_data = BulkImportDetailsModel::where('api_import_header_id', $headerID)->first();

        if (is_null($details_data)) {
          return response()->json([
            'error' => "Your file did not upload successfully. Please review the file to ensure compatibility with our system.",
          ]);
        }

        return redirect()->route('development_mode.viewLogdata', [$slug, $user->api_import_header_id]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in bulkEdit_student_profile_image: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
        }

    } else {

        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
          ->select('*')
          ->where('atbid.api_import_details_id', $id)
          ->first();

        $this->data['profile_img'] = NULL; 
        if(isset($this->data['row']->c2)) {
          $filename = $this->data['row']->c2;
          $path = storage_path("app/temp/{$filename}");
          if(file_exists($path)) {
            $file = file_get_contents($path);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $this->data['profile_img'] = 'data:image/' . $type . ';base64,' . base64_encode($file);
          }
        }

      if (!$this->data['row']) {
        return response()->json(['error' => 'Data not found.']);
      }

      $this->data['user_image'] = DB::table('users')->select('user_img')->where('identification_number', $this->data['row']->c1)->first();

      $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.api_import_header_id', $this->data['row']->api_import_header_id)->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.ShowFilesstudent_profile_image');
      $this->data['route_list'] = route('development_mode.api_configuration');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;

      $formHtml = view(theme_admin . '.api_configuration.form_student_profile_image', $this->data)->render();
      return \Response::json([
        'html' => $formHtml,
        'action' => route('development_mode.edit_student_profile_image', $id)
      ]);
    }
  }
  public function showimportlogdata(Request $request,$slug, $id)
  {
    
    if($request->ajax()) 
    {
        
      try 
      {
      

        if($slug== 'course_master' || $slug == 'active_course' || $slug=='holiday' || $slug=='question' || $slug=='program' || $slug=='exam_attendance_upload' || $slug=='schedule_student' || $slug=='exam_attendance_upload' || $slug=='course_student' || $slug=='student_register' || $slug=='course_criteria' || $slug=='student_profile_data')
        {
          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.api_import_header_id','=','t1.api_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.api_import_details_id','t3.api_import_details_id')
            ->where('t3.status','y');
          })
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')

          ->select('t1.api_import_details_id','t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c10',DB::raw("count(t3.api_import_details_id) as cntstatus"),'t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.api_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.api_import_details_id')
          ->get();

          return DataTables::of($rs)
          
          ->addColumn('errors', function($row){
         
            if($row->cntstatus < 1)
            {
              return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
            else
            {
              $field_name = $this->BulkImportConfigurationArray($row->slug);
              //dd($return_config_array);
              $error = '<ul class="bulk-errors-show">';
              if(isset($row->rule_name))
              {
                $rule = explode(',',$row->rule_name);
                $total_count = count($rule);

                $selected_field = null;
                
                foreach($rule as $key => $val)
                {
                  $key ++;

                  $new_val = explode('|',$val);

             /*     
                  $field_name_key = $new_val[1];


                  foreach ($field_name as $key_new => $value) {
                    
                      if ($key_new === trim($field_name_key)) {
                          $selected_field = $value;
                          break; // Exit the loop once the key is found
                      }
                  }
                  
                  if ($selected_field !== null) {
                      $selected_field = $selected_field;
                  } else {
                      $selected_field = '';
                  }

                  $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($selected_field)) . ' ' . $new_val[0] .'.</li>';

                  */

                  if(isset($field_name[trim($new_val[1])]))
                  {
                    $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                  }
                }
              }
              $error .= '</ul>';
              return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;" id="dropdownLabelOne'.$row->api_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->api_import_details_id.'">'.$error.'
                                </div>

                                ';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            
            if($row->slug == 'program')
            {
              $btn.= '<a href="'.route('development_mode.editProgram', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'course_master')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_master', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'active_course')
            {
              $btn.= '<a href="'.route('development_mode.edit_active_course', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question')
            {
              $btn.= '<a href="'.route('development_mode.edit_question', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday')
            {
              $btn.= '<a href="'.route('development_mode.edit_holiday', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'exam_attendance_upload')
            {
              $btn.= '<a href="'.route('development_mode.edit_exam_attendance_upload', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'schedule_student')
            {
              $btn.= '<a href="'.route('development_mode.edit_schedule_student', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_student')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_student', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_register')
            {
              $btn.= '<a href="'.route('development_mode.edit_student_register', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_criteria')
            {
              $btn.= '<a href="'.route('development_mode.edit_course_criteria', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_profile_image')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("development_mode.edit_student_profile_image", $row->api_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_profile_image').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else
            {
              $btn.= '<a href="'.route('development_mode.edit_course_master', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 


        }

        else
        {

          
          $rs = DB::table('adm_tran_api_import_details as t1')
          ->join("adm_tran_api_import_header as t2",'t2.api_import_header_id','=','t1.api_import_header_id')
          ->leftJoin('adm_trn_api_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.api_import_details_id','t3.api_import_details_id')
            ->where('t3.status','y');
          }) 


          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')



          ->select('t1.api_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.api_import_details_id) as cntstatus"),'t1.c5','t1.c6','t1.c7','t1.c8','t1.c4','t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.api_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.api_import_details_id')
          ->get();

          // dd($rs);


          return DataTables::of($rs)
          
          ->addColumn('errors', function($row){
         
            if($row->cntstatus < 1)
            {
              return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
            else
            {
              $field_name = $this->BulkImportConfigurationArray($row->slug);
           
              $error = '<ul class="bulk-errors-show">';
              if(isset($row->rule_name))
              {
                $rule = explode(',',$row->rule_name);
                $total_count = count($rule);

                $selected_field = null;
                
                foreach($rule as $key => $val)
                {
                  $key ++;

                  $new_val = explode('|',$val);
                  
                  /*

                  $field_name_key = $new_val[1];


                  foreach ($field_name as $key_new => $value) {
                    
                      if ($key_new === trim($field_name_key)) {
                          $selected_field = $value;
                          break; // Exit the loop once the key is found
                      }
                  }
                  
                  if ($selected_field !== null) {
                      $selected_field = $selected_field;
                  } else {
                      $selected_field = '';
                  }
                  */

                  if(isset($field_name[trim($new_val[1])]))
                  {
                    $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                  }

                  
                }
              }
              $error .= '</ul>';
              return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;" id="dropdownLabelOne'.$row->api_import_details_id.'"
              data-bs-toggle="dropdown"
              aria-haspopup="true"
              aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

              <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->api_import_details_id.'">'.$error.'
              </div>

              ';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            if($row->slug == 'staff')
            {
              $btn.= '<a href="'.route('development_mode.editStaff', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'teacher')
            {
              $btn.= '<a href="'.route('development_mode.editTeacher', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_api')
            {
              $btn.= '<a href="'.route('development_mode.editStudent', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'program')
            {
              $btn.= '<a href="'.route('development_mode.editProgram', $row->api_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 

        }
          
          


      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {

      
      $this->data['title'] = ucfirst($slug);
      $this->data['route_list'] = route('development_mode.showimportlogdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('development_mode.api_configuration');
      $this->data['api_import_header_id'] = $id;
      $this->data['slug'] = $slug;
      if($slug=='program')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_program',$this->data);
      }
      else if($slug== 'course_master')
      {
        $this->data['title'] = __('adminstaticword.course_master');
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_master',$this->data);
      }
      else if($slug== 'active_course')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_active_course',$this->data);
      } 
      else if($slug== 'holiday')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_holiday',$this->data);
      } 
      else if($slug== 'question')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_question',$this->data);
      }
      else if($slug== 'exam_attendance_upload')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_exam_attendance_upload',$this->data);
      }
      else if($slug== 'schedule_student')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_schedule_student_upload',$this->data);
      }
      else if($slug== 'course_student')
      {
        $this->data['title'] = __('adminstaticword.course_student');
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_student_upload',$this->data);
      }

      else if($slug== 'student_register')
      {
        $this->data['title'] = __('adminstaticword.register').' '.__('adminstaticword.student');;
        return view(theme_admin.'.api_configuration.uploaded_data_log_register_student_upload',$this->data);
      }
      elseif($slug=='course_criteria')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_course_criteria',$this->data);
      }
      elseif($slug=='student_profile_data')
      {
        return view(theme_admin.'.api_configuration.uploaded_data_log_student_profile_data',$this->data);
      }
      else
      {
        return view(theme_admin.'.api_configuration.showuploadedData',$this->data);
      } 
      
    }
    
  }


  public function getBulkImportRow(Request $request)
  {
    $slug = $request->input('slug');
      if(($slug == 'staff'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Role',
            'c9' => 'Employee id',
            'c10' => 'Account'
          );
      }
      elseif(($slug == 'teacher'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Employee id',
            'c9' => 'Role',
            'c10' => 'Account'
          );
      }
      elseif(($slug == 'student_api'))
      {
         $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c10' => 'Gender',
            'c4' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Identification Number',
            'c18' => 'Term',
            'c19' => 'Program',
            'c20' => 'Semester'
          );
      }
      elseif($slug == 'program')
      {
          $field_name = array(
            'c1' => 'Program Name',
            'c2' => 'Level of Study',
            'c3' => 'Degree Type',
            'c4' => 'Code',
            'c5' => 'Duration',
            'c6' => 'Description',
            'c7' => 'Department'
          );
      }
      elseif($slug == 'active_course')
      {
           $field_name = array(
            'c1' => 'Terms',            
            'c2' => 'Program',
            'c3' => 'Course Name'
          );
      }
      elseif($slug == 'course_master')
      {
          $field_name = array(
            'c1' => 'Course Title',
            'c2' => 'Course Code',
            'c3' => 'Course Credits',
            'c4' => 'Template',
            'c5' => 'Level of Study',
            'c6' => 'Course Type',
            'c7' => 'Is Elective Course',
            'c8' => 'L',
            'c9' => 'T',
            'c10' => 'P',
            'c11' => 'Account',
            'c12' => 'Department',
          );
      }
      elseif($slug == 'question')
      {
          $field_name = array(            
            'c1' => 'Question',
            'c2' => 'Option one',
            'c3' => 'Option two',
            'c4' => 'Option three',
            'c5' => 'Option four',
            'c6' => 'Answer',
            'c10' => 'Question Type'
          );
      }
      elseif($slug == 'holiday')
      {
          $field_name = array(
            'c1' => 'Holiday Title',
            'c2' => 'Holiday Type',
            'c3' => 'Starts Date',
            'c4' => 'End Date',
            'c5' => 'Is Multiple Days'
          );
      }
      elseif($slug == 'exam_attendance_upload')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Absent status'
          );
      }
      elseif($slug == 'question_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'overall_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'section_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'exam_application')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'course_criteria')
      {
          $field_name = array(
            'c1' => 'Program',
            'c2' => 'Semester'                
          );
      }

      elseif($slug == 'student_profile_image')
      {
          $field_name = array(
            'c1' => 'Image',
            'c2' => 'Identification Number',
          );
      }
      elseif(($slug == 'student_profile_data'))
      {
          $field_name = array(
            'c1' => 'ClassRollNo',
            'c2' => 'Name',
            'c3' => 'EnrollmentNo',
            'c4' => 'Rank',
            'c5' => 'EntranceExam',
            'c6' => 'Registration No',          
            'c7' => 'University Roll',
            'c8' => 'LateralEntry',
            'c9' => 'CasteName',
            'c10' => 'PWD',
            'c11' => 'CourseName',
            'c12' => 'CoreSubjectName',
            'c13' => 'Semester',
            'c14' => 'Mobile',
            'c15' => 'Email',
            'c16' => 'ClassRollYear',
            'c17' => 'DOB',
            'c18' => 'FathersName',
            'c19' => 'FathersOccupation',
            'c20' => 'MothersName',
            'c21' => 'MothersOccupation',
            'c22' => 'ParentsName',
            'c23' => 'ParentsMobile',
            'c24' => 'ParentsEmail',
            'c25' => 'FamilyIncome',
            'c26' => 'Gender',
            'c27' => 'GenderName',
            'c28' => 'NationalityName',
            'c29' => 'AadharCardNo',
            'c30' => 'ReligionName',
            'c31' => 'BloodGroup',
            'c32' => 'DomicleStateName',
            'c33' => 'PermAddress',
            'c34' => 'PermCountryName',
            'c35' => 'PermState',
            'c36' => 'PermDistrict',
            'c37' => 'PermPS',
            'c38' => 'PermPO',
            'c39' => 'PermPincode',
            'c40' => 'MailAsPermanent',
            'c41' => 'MailAddress',
            'c42' => 'MailCountryName',
            'c43' => 'MailState',
            'c44' => 'MailDistrict',
            'c45' => 'MailPO',
            'c46' => 'MailPS',
            'c47' => 'MailPincode',
            'c48' => 'BreakInStudies',
            'c49' => 'BreakInStudiesReason',
            'c50' => 'MakautRegistered',
           // 'c51' => 'RegistratioNo',
            'c51' => 'OtherUniversityName',
            'c52' => 'CourseType',
            'c53' => 'AllottedBranch',
            'c54' => 'AllottedCategory',
            'c55' => 'IsApproved',
            'c56' => 'IsFormSubmitted',
            'c57' => 'HSRegnNo',
            'c58' => 'ApplicationID1',
            'c59' => 'Total Marks UG',
            'c60' => 'Total Marks Class 10',
            'c61' => 'Total Marks Class 12',
            'c62' => 'Total Marks Diploma',
            'c63' => 'Marks Obtained UG',
            'c64' => 'Marks Obtained Class 10',
            'c65' => 'Marks Obtained Class 12',
            'c66' => 'Marks Obtained Diploma',
            'c67' => 'Percentage UG',
            'c68' => 'Percentage Class 10',
            'c69' => 'Percentage Class 12',
            'c70' => 'Percentage Diploma'
          );
      }
      

      

      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();

        $i = $request->input('i');
        $new_qua = '';
        

        $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'.<input type="text" id="validation_id" name="validation_id[]" value="new" hidden></td>';
             //   $new_qua .='<td><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></td>';
             //   $new_qua .='<td><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="'.$i.'"/></td>';

                $new_qua .='<td>
                                <select id="field_name_'.($i).'" name="field_name[]" class="form-select select2 field_name validate-same" data-row="'.($i).'"  data-placeholder="Select" required>
                                <option value="">Select</option>';
                foreach($field_name as $key => $val)
                {
                  $new_qua .='<option value='.$key.'>'.$val.'</option>';
                }
                $new_qua .='</select>
                            </td>';

                $new_qua .='<td><select id="field_type_'.($i).'" name="field_type[]" class="form-select select2 field_type validate-same" data-row="'.($i).'" data-placeholder="Select" required>';

                $new_qua .='<option value="">Select</option>';
                foreach($select_type as $type_key => $type_val)
                {
                  $new_qua .='<option value='.$type_val->rule_id.'>'.$type_val->rule_name.'</option>';
                }
                $new_qua .='</select></td>';

                $new_qua .='<td class="text-center"><select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="Select">
                  <option value="n">No</option>                  
                  <option value="y">Yes</option>                  
              </select></td> <td class="text-center">
                <button type="button" name="btn_rem" id="rem_qua" class="btn btn-error waves-effect waves-light mt-2 btn_rem_del" data-repeater-create=""><i class="ti ti-x ti-xs"></i></button>
            </td>';


                $new_qua .='</tr>';

        echo $new_qua;

  }

    public function BulkImportConfigurationArray($slug)
  {
      if(($slug == 'staff'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Role',
            'c9' => 'Employee id',
            'c10' => 'Account'
          );
      }      
      elseif(($slug == 'teacher'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Employee id',
            'c9' => 'Role',
            'c10' => 'Account'
          );
      }
      elseif(($slug == 'student_api'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Program',
            'c9' => 'Admission Term',
            'c10' => 'Semester',
            'c11' => 'Section'
          );
      }
      elseif($slug == 'program')
      {
          $field_name = array(
            'c1' => 'Program Name',
            'c2' => 'Level of Study',
            'c3' => 'Degree Type',
            'c4' => 'Code',
            'c5' => 'Duration',
            'c6' => 'Description',
            'c7' => 'Department'
          );
      }
      elseif($slug == 'active_course')
      {
          $field_name = array(
            'c1' => 'Terms',
          /*  'c2' => 'Course Title',
            'c3' => 'Course Code',
            'c4' => 'Course Credits',
            'c5' => 'Account Acadamic Structure',
            'c6' => 'Account Acadamic Structure Level',
            'c7' => 'Template',
            'c8' => 'Course Description'*/
            
            'c2' => 'Program',
            'c3' => 'Course Name'
          );
      }
      elseif($slug == 'course_master')
      {
          $field_name = array(
            'c1' => 'Course Title',
            'c2' => 'Course Code',
            'c3' => 'Course Credits',
            'c4' => 'Template',
            'c5' => 'Level of Study',
            'c6' => 'Course Type',
            'c7' => 'Is Elective Course',
            'c8' => 'L',
            'c9' => 'T',
            'c10' => 'P',
            'c11' => 'Account',
            'c12' => 'Department',
          );
      }
      elseif($slug == 'question')
      {
          $field_name = array(            
            'c1' => 'Question',
            'c2' => 'Option one',
            'c3' => 'Option two',
            'c4' => 'Option three',
            'c5' => 'Option four',
            'c6' => 'Answer',
            'c10' => 'Question Type'
          );
      }
      elseif($slug == 'holiday')
      {
          $field_name = array(
            'c1' => 'Holiday Title',
            'c2' => 'Holiday Type',
            'c3' => 'Starts Date',
            'c4' => 'End Date',
            'c5' => 'Is Multiple Days'
          );
      }
      elseif($slug == 'exam_attendance_upload')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Absent status'
          );
      }
      elseif($slug == 'question_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'overall_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'section_wise_marks_entry')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }
      elseif($slug == 'exam_application')
      {
          $field_name = array(
            'c1' => 'Student Roll Number',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Name',
            'c4' => 'Marks'
          );
      }

      elseif($slug == 'course_student')
      {
          $field_name = array(
            'c1' => 'Student Name',
            'c2' => 'Student Mail ID',
            'c3' => 'Student Roll',
            'c4' => 'Course',
            'c5' => 'Section',
            'c6' => 'Unique ID',
            'c7' => 'Is Allocate'
          );
      }

      elseif($slug == 'student_profile_image')
      {
          $field_name = array(
            'c1' => 'Image',
            'c2' => 'Identification Number',
          );
      }
      elseif(($slug == 'student_profile_data'))
      {
          $field_name = array(
            'c1' => 'ClassRollNo',
            'c2' => 'Name',
            'c3' => 'EnrollmentNo',
            'c4' => 'Rank',
            'c5' => 'EntranceExam',
            'c6' => 'Registration No',          
            'c7' => 'University Roll',
            'c8' => 'LateralEntry',
            'c9' => 'CasteName',
            'c10' => 'PWD',
            'c11' => 'CourseName',
            'c12' => 'CoreSubjectName',
            'c13' => 'Semester',
            'c14' => 'Mobile',
            'c15' => 'Email',
            'c16' => 'ClassRollYear',
            'c17' => 'DOB',
            'c18' => 'FathersName',
            'c19' => 'FathersOccupation',
            'c20' => 'MothersName',
            'c21' => 'MothersOccupation',
            'c22' => 'ParentsName',
            'c23' => 'ParentsMobile',
            'c24' => 'ParentsEmail',
            'c25' => 'FamilyIncome',
            'c26' => 'Gender',
            'c27' => 'GenderName',
            'c28' => 'NationalityName',
            'c29' => 'AadharCardNo',
            'c30' => 'ReligionName',
            'c31' => 'BloodGroup',
            'c32' => 'DomicleStateName',
            'c33' => 'PermAddress',
            'c34' => 'PermCountryName',
            'c35' => 'PermState',
            'c36' => 'PermDistrict',
            'c37' => 'PermPS',
            'c38' => 'PermPO',
            'c39' => 'PermPincode',
            'c40' => 'MailAsPermanent',
            'c41' => 'MailAddress',
            'c42' => 'MailCountryName',
            'c43' => 'MailState',
            'c44' => 'MailDistrict',
            'c45' => 'MailPO',
            'c46' => 'MailPS',
            'c47' => 'MailPincode',
            'c48' => 'BreakInStudies',
            'c49' => 'BreakInStudiesReason',
            'c50' => 'MakautRegistered',
           // 'c51' => 'RegistratioNo',
            'c51' => 'OtherUniversityName',
            'c52' => 'CourseType',
            'c53' => 'AllottedBranch',
            'c54' => 'AllottedCategory',
            'c55' => 'IsApproved',
            'c56' => 'IsFormSubmitted',
            'c57' => 'HSRegnNo',
            'c58' => 'ApplicationID1',
            'c59' => 'Total Marks UG',
            'c60' => 'Total Marks Class 10',
            'c61' => 'Total Marks Class 12',
            'c62' => 'Total Marks Diploma',
            'c63' => 'Marks Obtained UG',
            'c64' => 'Marks Obtained Class 10',
            'c65' => 'Marks Obtained Class 12',
            'c66' => 'Marks Obtained Diploma',
            'c67' => 'Percentage UG',
            'c68' => 'Percentage Class 10',
            'c69' => 'Percentage Class 12',
            'c70' => 'Percentage Diploma'
          );
      }
      
    return $field_name;
  }
}
