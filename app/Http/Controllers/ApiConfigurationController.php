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
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Employee id',
            'c9' => 'Role',
            'c10' => 'Account'
          );
      }
      elseif(($slug == 'student'))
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

}
