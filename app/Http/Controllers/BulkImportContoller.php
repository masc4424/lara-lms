<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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
use App\Exports\StaffBulkDataModifyExport;
use App\Exports\TeacherBulkDataModifyExport;
use App\Exports\StudentBulkDataModifyExport;
use App\Exports\ProgramBulkDataModifyExport;
use App\Exports\GenderExport;
use App\Exports\CourseMasterBulkDataModifyExport;
use App\Exports\GenderBulkDataModifyExport;
use App\Exports\ExaminationExport;
use App\Exports\ExaminationBulkDataModifyExport;
use App\Exports\QuestionDifficultyExport;
use App\Exports\QuestionDifficultyBulkDataModifyExport;
use App\Exports\QuestionCategoriesExport;
use App\Exports\QuestionCategoriesBulkDataModifyExport;
use App\Exports\GradingSchemeExport;
use App\Exports\GradingSchemeBulkDataModifyExport;
use App\Exports\CourseTypeExport;
use App\Exports\CourseTypeBulkDataModifyExport;
use App\Exports\DegreeTypeExport;
use App\Exports\DegreeTypeBulkDataModifyExport;
use App\Exports\CourseCategoryExport;
use App\Exports\CourseCategoryBulkDataModifyExport;
use App\Exports\AwardExport;
use App\Exports\AwardBulkDataModifyExport;
use App\Exports\SemesterNatureExport;
use App\Exports\SemesterNatureBulkDataModifyExport;
use App\Exports\HolidayTypeExport;
use App\Exports\HolidayTypeBulkDataModifyExport;
use App\Exports\RoutineCategoryExport;
use App\Exports\RoutineCategoryBulkDataModifyExport;
use App\Exports\CameraExport;
use App\Exports\CameraBulkDataModifyExport;
use App\Exports\RFIDExport;
use App\Exports\RFIDBulkDataModifyExport;
use App\Exports\SectionExport;
use App\Exports\ExamRoutineExport;
use App\Exports\SectionBulkDataModifyExport;
use App\Exports\QuestionTypeExport;
use App\Exports\QuestionTypeBulkDataModifyExport;
use App\Exports\TermTypeExport;
use App\Exports\TermTypeBulkDataModifyExport;

use App\Exports\StudentProfileDataModifyExport;

use App\Exports\BacklogStudentDataResultExport;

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
use App\Models\QuestionTypeLabel;
use App\Models\UniversityProgramCourseModel;
use App\Models\BulkImportHeader;
use App\SemesterNatureModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ExamScheduleVenueModel;
use App\Models\BulkImportValidation;
use App\Models\SystemDowloadGnFile;
use App\MstCourse;
use App\Models\BulkImportValidationRule;
use App\Models\HolyDayType;
use App\Models\ExamScheduleFoilModel;
use App\Models\BulkQuestionTagging;
use App\Helpers\ImageHelper;
use ZipArchive;
use App\Exports\StudentClassAttendanceExport;
use App\Exports\SeatMatrixExport;

use App\Imports\StudentAttendanceImport;
use App\RoutineModel;
use App\Models\VenueModel;

use Log;

class BulkImportContoller extends Controller
{
  public function index(Request $request) {

    if(!permissionCheck(['bulkimport','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }

        
    return view(view_admin.'.bulk_import.index');
  }

  public function blukImportForm(Request $request, $slug, $page=NULL) 
  {
    //dd($slug);
    if($slug == 'staff') {
      $this->data['required_role'] = true;
      $this->data['slug'] = 'staff';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id;      
      $roles = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
      ->where(function($join) use($client_id){
      $join->where('roles.client_id', '=' , Auth::User()->client_id);
      
      })
      ->where('roles.name','!=',$client_id)
      ->where('roles.student_specific','n')
      ->where('roles.student_specific','n')
      ->select('roles.id','roles.is_active','roles.system_create')
      ->selectRaw("cr.role_name as role_name")
      ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
      ->get();      
      /*End Role DROPDOWN*/

      // echo "<pre>";
      // print_r($roles);
      // echo "</pre>";dd();

      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      
      $this->data['roles'] = $roles;


      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      // echo "<pre>";
      // print_r($this->data['academic_structure_group']);
      // echo "</pre>";dd();


			$formHtml = view(theme_admin.'.bulk_import.import-form', $this->data)->render();
			return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff',['staff',$page])]);
    }
    elseif($slug == 'staff_bulk_data_modify') 
    {


      
      $this->data['required_role'] = true;
      $this->data['slug'] = 'staff_bulk_data_modify';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id;      
      

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $formHtml = view(theme_admin.'.bulk_import.import-staff_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','staff_bulk_data_modify')]);
    }
    elseif($slug == 'teacher')
    {
      $client_id = Auth::User()->client_id; 
      $this->data['required_role'] = false;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();


      $this->data['slug'] = 'teacher';
      $formHtml = view(theme_admin.'.bulk_import.import-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff',['teacher',$page])]);
    }
    elseif($slug == 'teacher_bulk_data_modify') 
    {
      $this->data['required_role'] = true;
      $this->data['slug'] = 'teacher_bulk_data_modify';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id;      
      

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $formHtml = view(theme_admin.'.bulk_import.import-teacher_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','teacher_bulk_data_modify')]);
    }
    elseif($slug == 'student')
    {
      $this->data['required_role'] = true;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['programs'] = UniversityProgramModel::getClientProgram();   


      $formHtml = view(theme_admin.'.bulk_import.import-form-student', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff',['student',$page])]);
    }
    elseif($slug == 'student_bulk_data_modify') 
    {
      $this->data['required_role'] = true;
      $this->data['slug'] = 'student_bulk_data_modify';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id; 

       $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);     
      

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

      $formHtml = view(theme_admin.'.bulk_import.import-student_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student_bulk_data_modify')]);
    }
    elseif($slug == 'program')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'program';
      $formHtml = view(theme_admin.'.bulk_import.import-program', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','program')]);
    }
    elseif($slug == 'gender')
    {
      $this->data['slug'] = 'gender';
      $formHtml = view(theme_admin.'.bulk_import.import-gender', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','gender')]);
    }
    elseif($slug == 'gender_bulk_data_modify')
    {
      $this->data['slug'] = 'gender_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-gender-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','gender_bulk_data_modify')]);
    }
    elseif($slug == 'examination')
    {
      $this->data['slug'] = 'examination';
      $formHtml = view(theme_admin.'.bulk_import.import-examination', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','examination')]);
    }
    elseif($slug == 'examination_bulk_data_modify')
    {
      $this->data['slug'] = 'examination_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-examination-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','examination_bulk_data_modify')]);
    }
    elseif($slug == 'question_difficulty')
    {
      $this->data['slug'] = 'question_difficulty';
      $formHtml = view(theme_admin.'.bulk_import.import-question_difficulty', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_difficulty')]);
    }
    elseif($slug == 'question_difficulty_bulk_data_modify')
    {
      $this->data['slug'] = 'question_difficulty_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-question_difficulty-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_difficulty_bulk_data_modify')]);
    }
    elseif($slug == 'question_categories')
    {
      $this->data['slug'] = 'question_categories';
      $formHtml = view(theme_admin.'.bulk_import.import-question_categories', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_categories')]);
    }
    elseif($slug == 'question_categories_bulk_data_modify')
    {
      $this->data['slug'] = 'question_categories_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-question_categories-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_categories_bulk_data_modify')]);
    }
    elseif($slug == 'grading_scheme')
    {
      $this->data['slug'] = 'grading_scheme';
      $formHtml = view(theme_admin.'.bulk_import.import-grading_scheme', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','grading_scheme')]);
    }
    elseif($slug == 'grading_scheme_bulk_data_modify')
    {
      $this->data['slug'] = 'grading_scheme_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-grading_scheme-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','grading_scheme_bulk_data_modify')]);
    }
    elseif($slug == 'course_type')
    {
      $this->data['slug'] = 'course_type';
      $formHtml = view(theme_admin.'.bulk_import.import-course_type', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_type')]);
    }
    elseif($slug == 'course_type_bulk_data_modify')
    {
      $this->data['slug'] = 'course_type_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-course_type-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_type_bulk_data_modify')]);
    }
    elseif($slug == 'degree_type')
    {
      $this->data['slug'] = 'degree_type';
      $formHtml = view(theme_admin.'.bulk_import.import-degree_type', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','degree_type')]);
    }
    elseif($slug == 'degree_type_bulk_data_modify')
    {
      $this->data['slug'] = 'degree_type_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-degree_type-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','degree_type_bulk_data_modify')]);
    }
    elseif($slug == 'course_category')
    {
      $this->data['slug'] = 'course_category';
      $formHtml = view(theme_admin.'.bulk_import.import-course_category', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_category')]);
    }
    elseif($slug == 'course_category_bulk_data_modify')
    {
      $this->data['slug'] = 'course_category_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-course_category-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_category_bulk_data_modify')]);
    }
    elseif($slug == 'award')
    {
      $this->data['slug'] = 'award';
      $formHtml = view(theme_admin.'.bulk_import.import-award', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','award')]);
    }
    elseif($slug == 'award_bulk_data_modify')
    {
      $this->data['slug'] = 'award_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-award-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','award_bulk_data_modify')]);
    }
    elseif($slug == 'semester_nature')
    {
      $this->data['slug'] = 'semester_nature';
      $formHtml = view(theme_admin.'.bulk_import.import-semester_nature', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','semester_nature')]);
    }
    elseif($slug == 'semester_nature_bulk_data_modify')
    {
      $this->data['slug'] = 'semester_nature_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-semester_nature-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','semester_nature_bulk_data_modify')]);
    }
    elseif($slug == 'holiday_type')
    {
      $this->data['slug'] = 'holiday_type';
      $formHtml = view(theme_admin.'.bulk_import.import-holiday_type', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','holiday_type')]);
    }
    elseif($slug == 'holiday_type_bulk_data_modify')
    {
      $this->data['slug'] = 'holiday_type_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-holiday_type-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','holiday_type_bulk_data_modify')]);
    }
    elseif($slug == 'routine_categories')
    {
      $this->data['slug'] = 'routine_categories';
      $formHtml = view(theme_admin.'.bulk_import.import-routine_categories', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','routine_categories')]);
    }
    elseif($slug == 'routine_categories_bulk_data_modify')
    {
      $this->data['slug'] = 'routine_categories_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-routine_categories-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','routine_categories_bulk_data_modify')]);
    }
    elseif($slug == 'camera')
    {
      $this->data['slug'] = 'camera';
      $formHtml = view(theme_admin.'.bulk_import.import-camera', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','camera')]);
    }
    elseif($slug == 'camera_bulk_data_modify')
    {
      $this->data['slug'] = 'camera_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-camera-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','camera_bulk_data_modify')]);
    }
    elseif($slug == 'rfid')
    {
      $this->data['slug'] = 'rfid';
      $formHtml = view(theme_admin.'.bulk_import.import-rfid', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','rfid')]);
    }
    elseif($slug == 'rfid_bulk_data_modify')
    {
      $this->data['slug'] = 'rfid_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-rfid-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','rfid_bulk_data_modify')]);
    }
    elseif($slug == 'section')
    {
      $this->data['slug'] = 'section';
      $formHtml = view(theme_admin.'.bulk_import.import-section', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','section')]);
    }
    elseif($slug == 'section_bulk_data_modify')
    {
      $this->data['slug'] = 'section_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-section-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','section_bulk_data_modify')]);
    }
    elseif($slug == 'question_type')
    {
      $this->data['slug'] = 'question_type';
      $formHtml = view(theme_admin.'.bulk_import.import-question_type', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_type')]);
    }
    elseif($slug == 'term_type')
    {
      $this->data['slug'] = 'term_type';
      $formHtml = view(theme_admin.'.bulk_import.import-term_type', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','term_type')]);
    }
    elseif($slug == 'term_type_bulk_data_modify')
    {
      $this->data['slug'] = 'term_type_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-term_type-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','term_type_bulk_data_modify')]);
    }
    elseif($slug == 'programs_bulk_data_modify')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'programs_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-programs-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','programs_bulk_data_modify')]);
    }

    elseif($slug == 'semester')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'semester';
      $formHtml = view(theme_admin.'.bulk_import.semester', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','semester')]);
    }
    elseif($slug == 'course_master')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'course_master';

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $formHtml = view(theme_admin.'.bulk_import.import-course_master', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_master')]);
    }
    elseif($slug == 'course_master_bulk_data_modify')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'course_master_bulk_data_modify';

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $formHtml = view(theme_admin.'.bulk_import.import-course-master-bulk-data-modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_master_bulk_data_modify')]);
    }
    elseif($slug == 'active_course')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'active_course';

      $formHtml = view(theme_admin.'.bulk_import.import-active_course', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','active_course')]);
    }
    elseif($slug == 'course_criteria')
    {
      $client_id = Auth::User()->client_id;
      $this->data['program_list'] = Terms::getClientTerms();
      
      $this->data['slug'] = 'course_criteria';
      $formHtml = view(theme_admin.'.bulk_import.import-course_criteria', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_criteria')]);
    }
    elseif($slug == 'holiday')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'holiday';

      $formHtml = view(theme_admin.'.bulk_import.import-holiday', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','holiday')]);
    }

    elseif($slug == 'out_side_data')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'out_side_data';

      $formHtml = view(theme_admin.'.bulk_import.out_side_data', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','out_side_data')]);
    }


   

    elseif($slug == 'question')
    {
      $client_id = Auth::User()->client_id; 

      $this->data['question_difficulty_option'] = QuestionDifficultyModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();
      $this->data['question_type_option'] = QuestionTypeLabel::where('is_active','y')->whereNotIn('question_type_id',[3,4,8])->where('client_id',Auth::User()->client_id)->select('name','question_type_label_id as question_type_id')->get();

      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['course_list'] = Course::getClientCourse(); //getInfo();
      //dd($this->data['course_list']);
      $this->data['terms'] = Terms::getClientTerms();      
      $this->data['slug'] = 'question';

      $formHtml = view(theme_admin.'.bulk_import.import-question', $this->data)->render(); //theme_admin
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question')]);
    }
    
    elseif($slug == 'schedule_student')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'schedule_student';

      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

      $formHtml = view(theme_admin.'.bulk_import.import-schedule_student', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','schedule_student')]);
    }
    elseif($slug == 'exam_attendance_upload')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'exam_attendance_upload';

      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

      $formHtml = view(theme_admin.'.bulk_import.import-exam_attendance_upload', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','exam_attendance_upload')]);
    }
    elseif($slug == 'overall_marks_entry')
    {
      $client_id = Auth::User()->client_id; 
      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();
      $this->data['slug'] = 'overall_marks_entry';

      $terms = Terms::where('client_id', '=' , Auth::User()->client_id);
      $terms =$terms->get(['term_id','term_serial_id','term_name','end_date','is_active','is_admission']);

      $this->data['terms'] = $terms;

      $formHtml = view(theme_admin.'.bulk_import.import-overall_marks_entry', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','overall_marks_entry')]);
    }
    elseif($slug == 'section_wise_marks_entry')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'section_wise_marks_entry';

      $formHtml = view(theme_admin.'.bulk_import.import-section_wise_marks_entry', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','section_wise_marks_entry')]);
    }
    elseif($slug == 'exam_application')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'exam_application';

      $formHtml = view(theme_admin.'.bulk_import.import-exam_application', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','exam_application')]);
    }
    elseif($slug == 'answer_sheet_upload')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'answer_sheet_upload';

      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

      $formHtml = view(theme_admin.'.bulk_import.import-answer_sheet_upload', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','answer_sheet_upload')]);
    }
    elseif($slug == 'question_paper_upload')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'question_paper_upload';

      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

      $formHtml = view(theme_admin.'.bulk_import.import-question_paper_upload', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_paper_upload')]);
    }
    elseif($slug == 'question_wise_marks_entry')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'question_wise_marks_entry';

      $this->data['schedule_list'] = ExamScheduleModel::getScheduleList();

      $terms = Terms::where('client_id', '=' , Auth::User()->client_id);
      $terms =$terms->get(['term_id','term_serial_id','term_name','end_date','is_active','is_admission']);

      $this->data['terms'] = $terms;

      $formHtml = view(theme_admin.'.bulk_import.import-question_wise_marks_entry', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_wise_marks_entry')]);
    }

    elseif($slug == 'course_student'){
      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();      
      $formHtml = view(theme_admin.'.bulk_import.bulk-import-student-new-course-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_student')]);
    }




    elseif($slug == 'ra_schedule_details_student'){
      $this->data['programs'] = UniversityProgramModel::getClientProgram();      
      $formHtml = view(theme_admin.'.bulk_import.bulk-import-student-new-course-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','ra_schedule_details_student')]);
    }
    
    elseif($slug == 'student_register'){
      $this->data['programs'] = UniversityProgramModel::getClientProgram();      
      $formHtml = view(theme_admin.'.bulk_import.bulk-import-student-register-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student_register')]);
    }
    elseif($slug == 'student_class_attendance'){
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();      
      $formHtml = view(theme_admin.'.bulk_import.bulk-import-student-class-attendance-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student_class_attendance')]);
    }
    elseif($slug == 'student_profile_data')
    {
      $this->data['required_role'] = true;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['programs'] = UniversityProgramModel::getClientProgram();   


      $formHtml = view(theme_admin.'.bulk_import.import-form-student-profile-data', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student_profile_data')]);
    }
    elseif($slug == 'student_profile_bulk_data_modify') 
    {
      $this->data['required_role'] = true;
      $this->data['slug'] = 'student_profile_bulk_data_modify';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id;      
      

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $formHtml = view(theme_admin.'.bulk_import.import-form_student_profile_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student_profile_bulk_data_modify')]);
    }
    elseif($slug == 'question_type_bulk_data_modify')
    {
      $this->data['slug'] = 'question_type_bulk_data_modify';
      $formHtml = view(theme_admin.'.bulk_import.import-question_type_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question_type_bulk_data_modify')]);
    }
    elseif($slug == 'faq')
    {
      $this->data['slug'] = 'faq';
      $formHtml = view(theme_admin.'.bulk_import.import-faq', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','faq')]);
    }
    elseif($slug == 'term_type')
    {
      $this->data['slug'] = 'term_type';
      $formHtml = view(theme_admin.'.bulk_import.import-question_type_bulk_data_modify', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','term_type')]);
    }
    elseif($slug == 'backlog_student_data_result_entry')
    {
      $this->data['slug'] = 'backlog_student_data_result_entry';

      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();


      $formHtml = view(theme_admin.'.bulk_import.import-backlog_student_data_result_entry', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','backlog_student_data_result_entry')]);
    }
    elseif($slug == 'exam_routine')
    {
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();   
      $this->data['schedules'] = ExamScheduleModel::where('adm_tran_examination_schedule.client_id', Auth::user()->client_id)
                                  ->select(
                                    'adm_tran_examination_schedule.examination_schedule_id',
                                    'adm_tran_examination_schedule.schedule_title as schedule_title' 
                                  )
                                  ->get();
                        //dd($this->data['schedules']);
      $this->data['slug'] = 'exam_routine';
      $formHtml = view(theme_admin.'.bulk_import.import-exam-routine-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','exam_routine')]);
    }

    elseif($slug == 'seat_matrix')
    {
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();    
      $this->data['schedules'] = ExamScheduleModel::where('adm_tran_examination_schedule.client_id', Auth::user()->client_id)
                                  ->select(
                                    'adm_tran_examination_schedule.examination_schedule_id',
                                    'adm_tran_examination_schedule.schedule_title as schedule_title' 
                                  )
                                  ->get();
                        //dd($this->data['schedules']);
      $this->data['slug'] = 'seat_matrix';
      $formHtml = view(theme_admin.'.bulk_import.import-seat_matrix-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','seat_matrix')]);
    }
  }

  public function showimportfiles(Request $request, $slug)
  {
  

    /*if($slug == 'staff') 
    {*/
      
      
    $title=__('adminstaticword.ShowFiles'.$slug);

    if($request->ajax()) 
    {
      //dd(11);
      try 
      {
        sleep(1);

       
        //$staff_results=$this->get_showfiles_record($slug);
        //dd($staff_results);

        $staff_results =  BulkImportHeader::from('adm_tran_bulk_import_header as t1')
                            ->join('users as t2','t1.created_by','=','t2.id')
                            ->join('adm_tran_bulk_import_details as bid','bid.bulk_import_header_id','t1.bulk_import_header_id')
                            ->select('t1.bulk_import_header_id','t1.file_name','t2.full_name as created_by','t1.created_at','t1.status')
                            ->selectRaw("count(bid.bulk_import_details_id) as total_recode, sum(IF(bid.record_status='n',1,0)) as total_error, sum(if((bid.is_active='n' and bid.record_status='y'),1,0)) as total_upload")
                            ->where('t1.module_name',$slug)
                            ->where('t1.client_id',Auth::User()->client_id)
                            ->groupBy('t1.bulk_import_header_id')
                            ->orderBy('t1.bulk_import_header_id', 'DESC');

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
                      if(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_upload == $row->total_recode))
                      {
                        $btn .= '<a href="'.route('bulkimport.showimportlogdata',[$slug,$row->bulk_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>';
                      }else{    
                      $btn .= '<a href="'.route('bulkimport.showimportdata',[$slug,$row->bulk_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>';
                    }
                                                              
                      $btn .= '</div>
                            </div>';
                            
                    return $btn;
                })
                ->addColumn('action', function($row) use ($slug) {
                    if (strtolower($slug) === 'student_signature') {
                      return '';
                    }

                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">';
                      if(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_upload == $row->total_recode))
                      {
                        $btn .= '<a href="'.route('bulkimport.showimportlogdata',[$slug,$row->bulk_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>';
                      } else{    
                        $btn .= '<a href="'.route('bulkimport.showimportdata',[$slug,$row->bulk_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>';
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
      $this->data['route_list'] = route('bulkimport.showimportfiles',[$slug]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      return view(theme_admin.'.bulk_import.showFiles',$this->data);
    }
  
  }

  public function get_showfiles_record($module_name)
  {
    $rs=array();
    /*if($module_name == 'staff') 
    {*/
      $rs = BulkImportHeader::from('adm_tran_bulk_import_header as t1')
      ->join('users as t2','t1.created_by','=','t2.id')
      ->select('t1.bulk_import_header_id','t1.file_name','t2.full_name as created_by','t1.created_at','t1.status')
      ->where('t1.module_name',$module_name)
      ->get();
    //}

     return $rs;
  }

  public function showimportdata(Request $request,$slug, $id)
  {
  
    if($request->ajax()) 
    {
        
      try 
      {
      
        if($slug== 'course_master' || $slug == 'active_course' || $slug=='holiday' || $slug=='question' || $slug=='exam_attendance_upload' || $slug=='schedule_student' || $slug=='exam_attendance_upload' || $slug=='course_student' || $slug=='student_register' || $slug=='course_criteria' || $slug=='student_profile_image' || $slug=='student_signature' || $slug=='student_profile_data' || $slug=='student_profile_bulk_data_modify' || $slug=='gender' || $slug=='course_master_bulk_data_modify' || $slug=='programs_bulk_data_modify' || $slug=='gender_bulk_data_modify' || $slug=='examination' || $slug=='examination_bulk_data_modify' || $slug=='question_difficulty' || $slug=='question_difficulty_bulk_data_modify' || $slug=='question_categories' || $slug=='question_categories_bulk_data_modify' || $slug=='grading_scheme' || $slug=='grading_scheme_bulk_data_modify' || $slug=='course_type' || $slug=='course_type_bulk_data_modify' || $slug=='degree_type' || $slug=='degree_type_bulk_data_modify' || $slug=='course_category' || $slug=='course_category_bulk_data_modify' || $slug=='award' || $slug=='award_bulk_data_modify' || $slug=='semester_nature' || $slug=='semester_nature_bulk_data_modify' || $slug=='holiday_type' || $slug=='holiday_type_bulk_data_modify' || $slug=='routine_categories' || $slug=='routine_categories_bulk_data_modify' || $slug=='camera' || $slug=='camera_bulk_data_modify' || $slug=='question_type' || $slug=='rfid' || $slug=='rfid_bulk_data_modify' || $slug=='section' || $slug=='section_bulk_data_modify' || $slug=='question_type_bulk_data_modify' || $slug=='term_type' || $slug=='term_type_bulk_data_modify' || $slug=='staff_bulk_data_modify' || $slug=='teacher_bulk_data_modify' || $slug=='student_bulk_data_modify' || $slug=='backlog_student_data_result_entry' || $slug=='student_class_attendance' || $slug=='exam_routine' || $slug=='seat_matrix')
        {
          $rs = BulkImportDetailsModel::from('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          })
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')

          ->select('t1.bulk_import_details_id','t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c9','t1.c10','t1.c11','t1.c12','t1.c13','t1.c14', DB::raw("CONCAT(COALESCE(t1.c2, ' '), ' ', COALESCE(t1.c3, ' '), ' ', COALESCE(t1.c4, '')) as full_name"),DB::raw("count(t3.bulk_import_details_id) as cntstatus"),'t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.bulk_import_header_id',$id)
          ->where('t1.is_active','y')
          
          ->groupBy('t1.bulk_import_details_id');

          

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
              line-height: 18px;" id="dropdownLabelOne'.$row->bulk_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->bulk_import_details_id.'">'.$error.'
                                </div>

                                ';
            }
         
          })

          ->addColumn('action', function($row){

            // $btn = '<div class="d-inline-block">
            //           <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
            //         </div>';

          $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="text-primary ti ti-dots-vertical"></i>
                    </a>
                    <div class="dropdown-menu">';
                    if ($row->slug == 'student_profile_image') {
                        $btn .= '
                                <form class="form-delete" id="formdelete'.$row->bulk_import_details_id.'" data-title="'.$row->c1.'" action="'.route("bulkimport.student_profile_image_delete", $row->bulk_import_details_id).'" method="POST">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                    }
                    if ($row->slug == 'student_signature') {
                        $btn .= '
                                <form class="form-delete" id="formdelete'.$row->bulk_import_details_id.'" data-title="'.$row->c1.'" action="'.route("bulkimport.student_signature_data_delete", $row->bulk_import_details_id).'" method="POST">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                    }
                    $btn .= '</div></div>';


                  
            
            if($row->slug == 'program')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'course_master')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'active_course')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_active_course', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_holiday', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'exam_attendance_upload')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_exam_attendance_upload', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'schedule_student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_schedule_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_register')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student_register', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_criteria')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_criteria', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_profile_image')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_profile_image", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_profile_image').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_signature')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_signature_data", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_signature').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'student_profile_data')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student_profile_data', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'student_profile_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student_profile_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'gender')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_gender', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'gender_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_gender_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'examination')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_examination', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'examination_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_examination_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_difficulty')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_difficulty', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_difficulty_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_difficulty_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_categories')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_categories', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_categories_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_categories_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'grading_scheme')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_grading_scheme', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'grading_scheme_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_grading_scheme_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'course_type')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_type', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'course_type_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_type_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'degree_type')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_degree_type', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'degree_type_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_degree_type_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'course_category')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_category', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'course_category_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_category_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'award')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_award', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'award_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_award_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'semester_nature')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_semester_nature', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'semester_nature_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_semester_nature_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday_type')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_holiday_type', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday_type_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_holiday_type_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'routine_categories')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_routine_categories', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'routine_categories_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_routine_categories_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'camera')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_camera', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'camera_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_camera_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'rfid')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_rfid', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'rfid_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_rfid_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'section')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_section', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'section_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_section_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'term_type')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_term_type', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'term_type_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_term_type_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'course_master_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'programs_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_programs_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_type')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_type_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question_type_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question_type_bulk_data_modify_new', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'staff_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_staff_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'teacher_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_teacher_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'student_bulk_data_modify')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student_bulk_data_modify', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'backlog_student_data_result_entry')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_backlog_student_data_result_entry', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              //$btn.= '';
            }
            else if($row->slug == 'student_class_attendance')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEditstudent_class_attendance', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'exam_routine')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_exam_routine', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'seat_matrix')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_seat_matrix', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 


        }

        else
        {


          $rs = BulkImportDetailsModel::from('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          }) 


          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')



          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.bulk_import_details_id) as cntstatus"),'t1.c5','t1.c6','t2.module_name as slug','t1.c1',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.bulk_import_header_id',$id)
          ->where('t1.is_active','y')
          
          ->groupBy('t1.bulk_import_details_id')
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
              line-height: 18px;" id="dropdownLabelOne'.$row->bulk_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->bulk_import_details_id.'">'.$error.'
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
              $btn.= '<a href="'.route('bulkimport.bulkedit_staff', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'teacher')
            {
              $btn.= '<a href="'.route('bulkimport.bulkedit_teacher', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'program')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_profile_image')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_profile_image", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_profile_image').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_signature')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_signature", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_signature').'"><i class="text-primary ti ti-pencil"></i></a>';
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
      $this->data['page'] = 'bulk_import';
      $this->data['route_list'] = route('bulkimport.showimportdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      $this->data['bulk_import_header_id'] = $id;
      if($slug=='program')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_program',$this->data);
      }
      else if($slug== 'course_master')
      {
        $this->data['title'] = __('adminstaticword.course_master');
        return view(theme_admin.'.bulk_import.showuploadedData_course_master',$this->data);
      }
      else if($slug== 'active_course')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_active_course',$this->data);
      } 
      else if($slug== 'holiday')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_holiday',$this->data);
      } 
      else if($slug== 'question')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_question',$this->data);
      }
      else if($slug== 'exam_attendance_upload')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_exam_attendance_upload',$this->data);
      }
      else if($slug== 'schedule_student')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_schedule_student_upload',$this->data);
      }
      else if($slug== 'course_student')
      {
        $this->data['title'] = __('adminstaticword.course_student');
        return view(theme_admin.'.bulk_import.showuploadedData_course_student_upload',$this->data);
      }

      else if($slug== 'student_register')
      {
        $this->data['title'] = __('adminstaticword.register').' '.__('adminstaticword.student');;
        return view(theme_admin.'.bulk_import.showuploadedData_register_student_upload',$this->data);
      }
      else if($slug=='course_criteria')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_course_criteria',$this->data);
      }
      else if($slug == 'student_profile_image')
      {
        $this->data['title'] = __('adminstaticword.ShowFilesstudent_profile_image');
        return view(theme_admin.'.bulk_import.showuploadedData_student_profile_image', $this->data);
      }
      else if($slug == 'student_signature')
      {
        $this->data['title'] = __('adminstaticword.ShowFilesstudent_signature');
        return view(theme_admin.'.bulk_import.showuploadedData_student_signature', $this->data);
      }
      else if($slug== 'student_profile_data')
      {
        $this->data['title'] = __('adminstaticword.student_profile_data');
        return view(theme_admin.'.bulk_import.showuploadedData_student_profile_data',$this->data);
      }
      else if($slug== 'student_profile_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.student_profile_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_student_profile_bulk_data_modify',$this->data);
      }
      else if($slug== 'gender')
      {
        $this->data['title'] = __('adminstaticword.gender');
        return view(theme_admin.'.bulk_import.showuploadedData_gender',$this->data);
      }
      else if($slug== 'course_master_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.course_master_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_course_master_bulk_data_modify',$this->data);
      }
      else if($slug== 'programs_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.programs_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_programs_bulk_data_modify',$this->data);
      }
      else if($slug== 'gender_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.gender_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_gender_bulk_data_modify',$this->data);
      }
      else if($slug== 'examination')
      {
        $this->data['title'] = __('adminstaticword.Examination');
        return view(theme_admin.'.bulk_import.showuploadedData_examination',$this->data);
      }
       else if($slug== 'examination_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.examination_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_examination_bulk_data_modify',$this->data);
      }
      else if($slug== 'question_difficulty')
      {
        $this->data['title'] = __('adminstaticword.question_difficulty');
        return view(theme_admin.'.bulk_import.showuploadedData_question_difficulty',$this->data);
      }
       else if($slug== 'question_difficulty_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.question_difficulty_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_question_difficulty_bulk_data_modify',$this->data);
      }
      else if($slug== 'question_categories')
      {
        $this->data['title'] = __('adminstaticword.question_categories');
        return view(theme_admin.'.bulk_import.showuploadedData_question_categories',$this->data);
      }
       else if($slug== 'question_categories_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.question_categories_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_question_categories_bulk_data_modify',$this->data);
      }
      else if($slug== 'grading_scheme')
      {
        $this->data['title'] = __('adminstaticword.grading_scheme');
        return view(theme_admin.'.bulk_import.showuploadedData_grading_scheme',$this->data);
      }
       else if($slug== 'grading_scheme_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.grading_scheme_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_grading_scheme_bulk_data_modify',$this->data);
      }
      else if($slug== 'course_type')
      {
        $this->data['title'] = __('adminstaticword.course_type');
        return view(theme_admin.'.bulk_import.showuploadedData_course_type',$this->data);
      }
       else if($slug== 'course_type_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.course_type_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_course_type_bulk_data_modify',$this->data);
      }
      else if($slug== 'degree_type')
      {
        $this->data['title'] = __('adminstaticword.Degree_type');
        return view(theme_admin.'.bulk_import.showuploadedData_degree_type',$this->data);
      }
       else if($slug== 'degree_type_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.degree_type_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_degree_type_bulk_data_modify',$this->data);
      }
      else if($slug== 'course_category')
      {
        $this->data['title'] = __('adminstaticword.course_category');
        return view(theme_admin.'.bulk_import.showuploadedData_course_category',$this->data);
      }
       else if($slug== 'course_category_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.course_category_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_course_category_bulk_data_modify',$this->data);
      }
      else if($slug== 'award')
      {
        $this->data['title'] = __('adminstaticword.Award');
        return view(theme_admin.'.bulk_import.showuploadedData_award',$this->data);
      }
       else if($slug== 'award_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.award_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_award_bulk_data_modify',$this->data);
      }
      else if($slug== 'semester_nature')
      {
        $this->data['title'] = __('adminstaticword.semester_nature');
        return view(theme_admin.'.bulk_import.showuploadedData_semester_nature',$this->data);
      }
       else if($slug== 'semester_nature_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.semester_nature_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_semester_nature_bulk_data_modify',$this->data);
      }
      else if($slug== 'holiday_type')
      {
        $this->data['title'] = __('adminstaticword.holiday_type');
        return view(theme_admin.'.bulk_import.showuploadedData_holiday_type',$this->data);
      }
       else if($slug== 'holiday_type_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.holiday_type_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_holiday_type_bulk_data_modify',$this->data);
      }
      else if($slug== 'routine_categories')
      {
        $this->data['title'] = __('adminstaticword.routine_categories');
        return view(theme_admin.'.bulk_import.showuploadedData_routine_categories',$this->data);
      }
       else if($slug== 'routine_categories_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.routine_categories_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_routine_categories_bulk_data_modify',$this->data);
      }
      else if($slug== 'camera')
      {
        $this->data['title'] = __('adminstaticword.camera');
        return view(theme_admin.'.bulk_import.showuploadedData_camera',$this->data);
      }
       else if($slug== 'camera_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.camera_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_camera_bulk_data_modify',$this->data);
      }
      else if($slug== 'rfid')
      {
        $this->data['title'] = __('adminstaticword.rfid');
        return view(theme_admin.'.bulk_import.showuploadedData_rfid',$this->data);
      }
       else if($slug== 'rfid_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.rfid_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_rfid_bulk_data_modify',$this->data);
      }
      else if($slug== 'section')
      {
        $this->data['title'] = __('adminstaticword.Section');
        return view(theme_admin.'.bulk_import.showuploadedData_section',$this->data);
      }
       else if($slug== 'section_bulk_data_modify')
      {
        //dd(theme_admin);
        $this->data['title'] = __('adminstaticword.section_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_section_bulk_data_modify',$this->data);
      }
      else if($slug== 'question_type')
      {
        $this->data['title'] = __('adminstaticword.question_type');
        return view(theme_admin.'.bulk_import.showuploadedData_question_type',$this->data);
      }
      else if($slug== 'question_type_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.question_type_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_question_type_bulk_data_modify',$this->data);
      }
      else if($slug== 'term_type')
      {
        $this->data['title'] = __('adminstaticword.TermType');
        return view(theme_admin.'.bulk_import.showuploadedData_term_type',$this->data);
      }
      else if($slug== 'term_type_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.term_type_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_term_type_bulk_data_modify',$this->data);
      }
      else if($slug== 'staff_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.staff_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_staff_bulk_data_modify',$this->data);
      }
      else if($slug== 'teacher_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.teacher_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_teacher_bulk_data_modify',$this->data);
      }
      else if($slug== 'student_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.student_bulk_data_modify');
        return view(theme_admin.'.bulk_import.showuploadedData_student_bulk_data_modify',$this->data);
      }
      else if($slug== 'backlog_student_data_result_entry')
      {
        $this->data['title'] = __('adminstaticword.backlog_student_data_result_entry');
        return view(theme_admin.'.bulk_import.showuploadedData_backlog_student_data_result_entry',$this->data);
      }
      else if($slug== 'student_class_attendance')
      {
        $this->data['title'] = __('adminstaticword.student_class_attendance');
        return view(theme_admin.'.bulk_import.student_class_attendance',$this->data);
      }
      else if($slug== 'exam_routine')
      {
        $this->data['title'] = __('adminstaticword.exam_routine');
        return view(theme_admin.'.bulk_import.exam_routine',$this->data);
      }
      else if($slug== 'seat_matrix')
      {
        $this->data['title'] = __('adminstaticword.seat_matrix');
        return view(theme_admin.'.bulk_import.seat_matrix',$this->data);
      }
      else
      {
        return view(theme_admin.'.bulk_import.showuploadedData',$this->data);
      } 
      
    }
    
  }

  public function blukImportIndividualData(Request $request)
  {

    if($request->post()) 
    {



      DB::beginTransaction();
      try {
        $rand_number = rand();
        $slug = $request->input('slug');
        $page = $request->input('page');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));
        $bulk_import_header_id = $request->input('bulk_import_header_id');

        

        $import_header_data = BulkImportHeader::where('bulk_import_header_id',$bulk_import_header_id)->first();

        $datacount = BulkImportDetailsModel::where('bulk_import_header_id',$bulk_import_header_id)->where('is_active','y')->count();
        //print_r($datacount);dd();
        $is_update = 0;
        if((isset($datacount)) && (($datacount) > 0))
        {  

          
          $rand_number_is_unique = rand();      
          $update_id = BulkImportDetailsModel::where('bulk_import_header_id',$bulk_import_header_id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
                DB::commit();

          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);

          if($is_unique_check)
          {
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));

            return back();
          }

       
          $update_id = BulkImportDetailsModel::where('bulk_import_header_id',$bulk_import_header_id)->where('is_active','y')->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number]);
          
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

            if ($student_slug === 'student_signature') {
              $sourcePath = storage_path('app/temp/');
              $files = [];

              \Log::info("Starting file move for slug = student_signature from: $sourcePath");

              foreach (glob($sourcePath . '*') as $filePath) {
                  \Log::info("File found: $filePath");
                  $files[] = new \Symfony\Component\HttpFoundation\File\File($filePath);
              }

              if (!empty($files)) {
                  $uploadedFiles = ImageHelper::multiple_file_upload($files, 'signature_img');
                  \Log::info('Files successfully moved to public/lms_media/signature_img', ['files' => $uploadedFiles]);
              } else {
                  \Log::warning('No files found in temp folder to move.');
              }
            }

            DB::commit();

            $validation_result = DB::select("CALL file_validation_bulk_upload($bulk_import_header_id)");

            if ($slug === 'student') {
              if ($validation_result[0]->is_correct_va != 1) {
                return response()->json(['status' => 'error', 'message' => $validation_result[0]->is_correct_va]);
              }else {
                DB::select('call bullkUploadDataInTable('.$rand_number.')');
              }
            } else {
                $validation_exicution = DB::select('call bullkUploadDataInTable('.$rand_number.')');
            }
            
            // $validation_exicution = DB::select('call bullkUploadDataInTable('.$rand_number.')');
            if(ucfirst($slug) == 'Staff' || ucfirst($slug) == 'Teacher' || ucfirst($slug) == 'Student')
            {
              $bcc_recipients = BulkImportDetailsModel::from('adm_tran_bulk_import_details as bid')
                ->join('users as u', 'u.email', 'bid.c5')
                ->where('bid.bulk_import_header_id',$bulk_import_header_id)
                ->pluck('bid.c5')->toArray();
              User::sendBulkOnboardEmail($bcc_recipients,strtolower($slug));
            }
            //dd(123);

            Session::flash('success',trans('flash.Updated',['module'=>ucfirst($slug).' List']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
           
            if($page == 'user' || $page == 'adminteacher' || $page == 'student')
            {
              return redirect()->route($page.'.index');
            }
            else
            {
              return redirect()->route('bulkimport.showimportfiles', [$import_header_data->module_name]);
            }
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

  // public function blukImportIndividualData(Request $request)
  // {
  //     if ($request->post()) {

  //         DB::beginTransaction();
  //         try {
  //             $rand_number = rand();
  //             $slug = strtolower(str_replace(' ', '_', $request->input('slug')));
  //             $bulk_import_header_id = $request->input('bulk_import_header_id');

  //             \Log::info('Bulk import process started', [
  //                 'slug' => $slug,
  //                 'bulk_import_header_id' => $bulk_import_header_id,
  //                 'user_id' => Auth::id(),
  //                 'rand_number' => $rand_number
  //             ]);

  //             $import_header_data = DB::table('adm_tran_bulk_import_header as header')
  //                 ->select('*')
  //                 ->where('header.bulk_import_header_id', $bulk_import_header_id)
  //                 ->first();

  //             $datacount = BulkImportDetailsModel::where('bulk_import_header_id', $bulk_import_header_id)
  //                 ->where('is_active', 'y')
  //                 ->count();

  //             $is_update = 0;

  //             if (isset($datacount) && $datacount > 0) {

  //                 $rand_number_is_unique = rand();

  //                 BulkImportDetailsModel::where('bulk_import_header_id', $bulk_import_header_id)
  //                     ->update([
  //                         'updated_by' => Auth::id(),
  //                         'rand_upload_lock' => $rand_number_is_unique
  //                     ]);

  //                 DB::commit();

  //                 $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug, $rand_number_is_unique);

  //                 if ($is_unique_check) {
  //                     Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => 'all ' . ucfirst($slug) . ' List']));
  //                     \Log::info('Unique check passed. No update needed.');
  //                     return back();
  //                 }

  //                 $update_id = BulkImportDetailsModel::where('bulk_import_header_id', $bulk_import_header_id)
  //                     ->where('is_active', 'y')
  //                     ->where('record_status', 'y')
  //                     ->update([
  //                         'updated_by' => Auth::id(),
  //                         'rand_upload_lock' => $rand_number
  //                     ]);

  //                 if ($update_id) {
  //                     $is_update = 1;
  //                 }

  //                 if ($is_update) {

  //                     if ($slug === 'student_profile_image') {
  //                         $sourcePath = storage_path('app/temp/');
  //                         $files = [];

  //                         \Log::info("Starting file move for slug = student_profile_image from: $sourcePath");

  //                         foreach (glob($sourcePath . '*') as $filePath) {
  //                             \Log::info("File found: $filePath");
  //                             $files[] = new \Symfony\Component\HttpFoundation\File\File($filePath);
  //                         }

  //                         if (!empty($files)) {
  //                             $uploadedFiles = ImageHelper::multiple_file_upload($files, 'profile_img');
  //                             \Log::info('Files successfully moved to public/lms_media/profile_image', ['files' => $uploadedFiles]);
  //                         } else {
  //                             \Log::warning('No files found in temp folder to move.');
  //                         }
  //                     }

  //                     DB::commit();

  //                     $validation_exicution = DB::select('call bullkUploadDataInTable(' . $rand_number . ')');

  //                     if (in_array($slug, ['staff', 'teacher', 'student'])) {
  //                         $bcc_recipients = DB::table('adm_tran_bulk_import_details as bid')
  //                             ->join('users as u', 'u.email', 'bid.c5')
  //                             ->where('bid.bulk_import_header_id', $bulk_import_header_id)
  //                             ->pluck('bid.c5')
  //                             ->toArray();

  //                         User::sendBulkOnboardEmail($bcc_recipients, $slug);
  //                         \Log::info('Bulk onboarding emails sent', ['recipients' => $bcc_recipients]);
  //                     }

  //                     Session::flash('success', trans('flash.Updated', ['module' => ucfirst($slug) . ' List']));
  //                     Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => 'all ' . ucfirst($slug) . ' List']));

  //                     return redirect()->route('bulkimport.showimportfiles', [$import_header_data->module_name]);
  //                 } else {
  //                     \Log::error("Data update failed - errors exist.");
  //                     Session::flash('error', "The data can't be moved until the error is resolved.");
  //                     return back();
  //                 }
  //             } else {
  //                 \Log::warning("No active records found for bulk_import_header_id: $bulk_import_header_id");
  //                 return back();
  //             }
  //         } catch (Exception $e) {
  //             DB::rollback();
  //             \Log::error("Bulk import failed", [
  //                 'message' => $e->getMessage(),
  //                 'line' => $e->getLine(),
  //                 'file' => $e->getFile()
  //             ]);
  //             return back();
  //         }
  //     }
  // }


 

  public function blukImporStaff(Request $request,$slug, $page=NULL) 
  {
    $uploaded_file_name=$request->file('formFile')->getClientOriginalName();
    $collection = Excel::toCollection([], $request->file('formFile'))->first();
    $module_name=$slug;
    $status=3; //it will decide from sp;
    $created_by=Auth::User()->id;
    $updated_by=Auth::User()->id;
    $client_id=Auth::User()->client_id;
    $course_id=$request->course_id;
    $page = ($page != NULL) ? $page.'.' : NULL;
    if(($slug == 'teacher'))
    {

      $academic_group_id = $request->input('academic_group_id');
      $academic_struct_id = $request->input('academic_struct_id');

      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>$academic_group_id,
      "academic_struct_id"=>$academic_struct_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);

    }
    else if($slug == 'student_register'){
      $program_id = $request->input('program_id');
      $program_data = UniversityProgramModel::where('university_program_id',$program_id)->first();

      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=> $program_data->academic_group_id,
      "academic_struct_id"=> $program_data->academic_struct_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);
    }
    else if($slug == "course_student"){

      $course_id = $request->input('course_id');
      $section_id = $request->input('section_id');
      $course_data = Course::where('id',$course_id)->first();


      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=> $course_data->academic_group_id,
      "academic_struct_id"=> $course_data->academic_struct_id,
      "course_id"=>$course_id,
      "section_id"=>$section_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);
    }
    else if($slug == "course_criteria"){
      
      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>Auth::User()->academic_group_id,
      "academic_struct_id"=>Auth::User()->last_login_auth_struct ? Auth::User()->last_login_auth_struct :Auth::User()->academic_struct_id,
      "term_id"=>$request->term_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);

    }
    else if($slug == "staff_bulk_data_modify"){
      
      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>Auth::User()->academic_group_id,
      "academic_struct_id"=>Auth::User()->last_login_auth_struct ? Auth::User()->last_login_auth_struct :Auth::User()->academic_struct_id,
     // "term_id"=>$request->term_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);

    }
    else if($slug == 'student_class_attendance'){

      $program_id = $request->input('university_program');
      $program_data = UniversityProgramModel::where('university_program_id',$program_id)->first();

      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=> $program_data->academic_group_id,
      "academic_struct_id"=> $program_data->academic_struct_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);
    }

     else if($slug == 'exam_routine'){

      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>Auth::User()->academic_group_id,
      "academic_struct_id"=>Auth::User()->last_login_auth_struct ? Auth::User()->last_login_auth_struct :Auth::User()->academic_struct_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);
    }

    else if($slug == 'seat_matrix'){

      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>Auth::User()->academic_group_id,
      "academic_struct_id"=>Auth::User()->last_login_auth_struct ? Auth::User()->last_login_auth_struct :Auth::User()->academic_struct_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);
    }

    else
    {
      
      $header_data=array("module_name"=>$module_name,
      "file_name"=>$uploaded_file_name,
      "status"=>$status,
      "academic_group_id"=>Auth::User()->academic_group_id,
      "academic_struct_id"=>Auth::User()->last_login_auth_struct ? Auth::User()->last_login_auth_struct :Auth::User()->academic_struct_id,
      "course_id"=>$course_id,
      "created_by"=>$created_by,
      "updated_by"=>$updated_by,
      'client_id'=>$client_id);

    }
   
    $bulkImportHeader = BulkImportHeader::create($header_data);
    $header_id = $bulkImportHeader->bulk_import_header_id;
    ActivityLog::create_activity_log('create', 'Bulk Import Header', $header_id);

    if($slug == 'question')
    {
      $label_array = isset($request->input('label')[1]) ? $request->input('label')[1] : [];
      $bqt=[
        'bulk_import_header_id'=>$header_id,
        'question_type_id'=>$request->question_type_id,
        'examination_name_id'=>$request->examination_name_id,

        'label-0'=>isset($label_array[0]) ? $label_array[0] :null,
        'label-1'=>isset($label_array[1]) ? $label_array[1] :null,
        'label-2'=>isset($label_array[2]) ? $label_array[2] :null,
        'label-3'=>isset($label_array[3]) ? $label_array[3] :null,
        'label-4'=>isset($label_array[4]) ? $label_array[4] :null,
        'label-5'=>isset($label_array[5]) ? $label_array[5] :null,
        
        'university_program_id'=>$request->university_program_id,
        'question_categories_id'=>$request->question_categories_id,
        'question_difficulty_id'=>$request->question_difficulty_id,
        'courses_id'=>$request->course_id,
        'created_by'=>Auth::User()->id,

      ];


      $bulkQuestionTagging = BulkQuestionTagging::create($bqt);

      $bqt_id = $bulkQuestionTagging->bulk_question_tagging_id;
      ActivityLog::create_activity_log('create', 'Bulk Question Tagging', $bqt_id);
   
    }    
    
    //Excel::import(new Bulkimport, request()->file('formFile'));
    if($slug == 'student_class_attendance'){
      Excel::import(new StudentAttendanceImport($header_id), request()->file('formFile'));
    } else {
      Excel::import(new Bulkimport, request()->file('formFile'));
    }
    

  $blankrecodeDeleted = BulkImportDetailsModel::where(function($con){
  $con->whereNull('c1')
  ->orWhere('c1',' ')
  ->where('c1','');
  })->delete();

  $validation_exicution = DB::select('call bulkUploadFromValidation(0,'.$header_id.')');




  $rand_number_is_unique = rand();

  $update_id = BulkImportDetailsModel::where('bulk_import_header_id',$header_id)->update(['rand_upload_lock'=>$rand_number_is_unique]);

  $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);

  $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);

  
  $details_data = BulkImportDetailsModel::where('bulk_import_header_id', $header_id)->first();

  if(is_null($details_data)){


    return response()->json([
            'error' => "Your Excel file did not upload successfully. Please review the file to ensure compatibility with our system. It's possible that the data format or content within the Excel file is not supported"
          ]);
  }
    
    if($slug == 'staff')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route($page.'bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'staff_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'teacher')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route($page.'bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'teacher_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route($page.'bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'program')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'gender')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'examination')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_difficulty')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_categories')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'grading_scheme')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_type')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'degree_type')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_category')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'award')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'semester_nature')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'holiday_type')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'routine_categories')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'camera')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'rfid')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'section')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'term_type')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_master' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }

    elseif($slug == 'active_course' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }

    elseif($slug == 'out_side_data' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }

       elseif($slug == 'holiday' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question' )
    {
      return \Response::json(['status' => 'true','bulk_upload' => true, 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_wise_marks_entry' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'overall_marks_entry' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'exam_application' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'schedule_student' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'exam_attendance_upload' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'answer_sheet_upload' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_paper_upload' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }

    elseif($slug == 'course_student' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }

    elseif($slug == 'student_register' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_criteria')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_profile_image' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_signature' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_profile_data')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_profile_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_master_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'programs_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'gender_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'examination_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_difficulty_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_categories_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'grading_scheme_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_type_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'degree_type_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'course_category_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'award_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'semester_nature_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'holiday_type_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'routine_categories_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'camera_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'rfid_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'section_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_type')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'question_type_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'term_type_bulk_data_modify')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'backlog_student_data_result_entry' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'student_class_attendance' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'exam_routine' )
    {
      //dd($slug);
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
    elseif($slug == 'seat_matrix' )
    {
      //dd($slug);
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Filehasbeensuccessfullyuploadedforprocessing'), 'success_details'=> '', 'redirect'=>route('bulkimport.showimportdata',[$slug,$header_id])]);
    }
  }

  public function bulkEdit_staff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        //dd($request->all());
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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

          $insertData['c11'] = $request->c11;
          /*$insertData['c12'] = $request->c12;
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          $header_details = BulkImportDetailsModel::join('adm_tran_bulk_import_header','adm_tran_bulk_import_header.bulk_import_header_id','adm_tran_bulk_import_details.bulk_import_header_id')->where('bulk_import_details_id',$id)->first();
          $slug = $header_details->module_name;
          $bulk_import_header_id = $header_details->bulk_import_header_id;

        //  $isUpdate = DB::table('adm_tran_bulk_import_details')->where('bulk_import_details_id',$id)->update($insertData);

          //dd('123');


          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));

            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('bulkimport.showimportdata', ['staff', $user->bulk_import_header_id]);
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

        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['page'] = 'bulk_import';
        $this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'staff', 'id' => $this->data['row']->bulk_import_header_id]);        $this->data['is_student'] = false;
        //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['required_role'] = false;

        $this->data['account'] = AcademicStructModel::get_acccount_structure();

        return view(theme_admin.'.bulk_import.form_staff',$this->data);
        //return view('admin.user.edit',$this->data);
      }
  }

  public function bulkEdit_staff_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = $request->c7;
        $insertData['c8'] = Carbon::createFromFormat('d-m-Y',$request->c8)->format('Y-m-d');
        $insertData['c9'] = $request->c9;
        $insertData['c10'] = $request->c10;
        $insertData['c11'] = $request->c11;
        $insertData['c12'] = $request->c12;

      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['staff_bulk_data_modify', $user->bulk_import_header_id]);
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
      $this->data['row'] =BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      $this->data['title'] = $this->data['row']->c2;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'staff_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.bulkEdit_staff_bulk_data_modify',$this->data);
    }
  }

  public function bulkEdit_teacher(Request $request ,$id )
  {



    if($request->isMethod('post')) {
      //dd($request->all());
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
   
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
        $insertData['c11'] = $request->c11;
        $insertData['c12'] = $request->c12;

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

    


        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.teacher')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data =BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



          return redirect()->route('bulkimport.showimportdata', ['teacher', $user->bulk_import_header_id]);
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
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
      // dd($this->data['row']);

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'teacher', 'id' => $this->data['row']->bulk_import_header_id]);      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;

      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      return view(theme_admin.'.bulk_import.form_teacher',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function bulkEdit_teacher_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = $request->c7;
        $insertData['c8'] = Carbon::createFromFormat('d-m-Y',$request->c8)->format('Y-m-d');
        $insertData['c9'] = $request->c9;
        $insertData['c10'] = $request->c10;
        $insertData['c11'] = $request->c11;
        $insertData['c12'] = $request->c12;

      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.teacher')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['teacher_bulk_data_modify', $user->bulk_import_header_id]);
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
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      $this->data['title'] = $this->data['row']->c2;
      $this->data['parent_title'] = __('adminstaticword.teacher');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'teacher_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.bulkEdit_teacher_bulk_data_modify',$this->data);
    }
  }

  public function bulkEdit_student(Request $request ,$id )
  {




    if($request->isMethod('post')) {
      //dd($request->all());
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
   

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
        $insertData['c11'] = $request->c11;
        $insertData['c12'] = $request->c12;
        $insertData['c13'] = $request->c13;
        $insertData['c14'] = $request->c14;
        $insertData['c15'] = $request->c15;
        $insertData['c16'] = $request->c16;
      

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        


        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('bulkimport.showimportdata', ['student', $user->bulk_import_header_id]);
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
      $this->data['program'] = UniversityProgramModel::from('adm_mst_university_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
       // ->where('t1.program_id',$program_id)
        ->get();

     /*Select Tearm*/

      $this->data['term'] = Terms::from('adm_trn_term as t1')
      ->select('t1.term_name')
      ->where('t1.client_id',$client_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
     //dd($this->data['term']);


      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['sections'] = SectionModel::getClientSection();


      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'student', 'id' => $this->data['row']->bulk_import_header_id]);      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      return view(theme_admin.'.bulk_import.form_student',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function bulkEdit_student_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = $request->c7;
        $insertData['c8'] = Carbon::createFromFormat('d-m-Y',$request->c8)->format('Y-m-d');
       // $insertData['c9'] = $request->c9;
       // $insertData['c10'] = $request->c10;
       // $insertData['c11'] = $request->c11;
       // $insertData['c12'] = $request->c12;

      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['student_bulk_data_modify', $user->bulk_import_header_id]);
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
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      $this->data['title'] = $this->data['row']->c2;
      $this->data['parent_title'] = __('adminstaticword.student_bulk_data_modify');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'student_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.bulkEdit_student_bulk_data_modify',$this->data);
    }
  }

  public function blukImportConfiguration(Request $request, $slug)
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
      elseif(($slug == 'staff_bulk_data_modify'))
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
      elseif(($slug == 'teacher_bulk_data_modify'))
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
            'c11' => 'Section',
            'c12' => 'Identification Number',
          );
      }
      elseif(($slug == 'student_bulk_data_modify'))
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
            'c11' => 'Section',
            'c12' => 'Identification Number',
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
      elseif($slug == 'programs_bulk_data_modify')
      {
          $field_name = array(
            'c1' => 'Department',
            'c2' => 'Program Name',
            'c3' => 'Level of Study',
            'c4' => 'Degree Type',
            'c5' => 'Code',
            'c6' => 'Duration',
            'c7' => 'Description',
            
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
      elseif($slug == 'course_master_bulk_data_modify')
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

      elseif($slug == 'student_signature')
      {
        $field_name = array(
          'c1' => 'Image',
          'c2' => 'Identification Number'
        );
      }

      elseif($slug == 'student_register')
      {
         Session::flash('error', "Configuration not required");
        return redirect(Route('bulkimport.index'));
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
      elseif(($slug == 'student_profile_bulk_data_modify'))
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
            'c70' => 'Percentage Diploma',
           // 'c71' => 'StudentProfileDataId'
          );
      }
      elseif(($slug == 'gender'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id'
          );
      }
      elseif(($slug == 'gender_bulk_data_modify'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id'
          );
      }
      elseif(($slug == 'examination'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'examination_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_difficulty'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_difficulty_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_categories'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_categories_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'grading_scheme'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'grading_scheme_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'degree_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'degree_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_category'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_category_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'award'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'award_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'semester_nature'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'semester_nature_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'holiday_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'holiday_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'routine_categories'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'routine_categories_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'camera'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'rfid'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'section'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Account',
          'c3' => 'Erp Id'
        );
      }
      elseif(($slug == 'term_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Term Category Nature',
          'c3' => 'Erp Id'
        );
      }
      elseif(($slug == 'student_class_attendance'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Email',
          'c4' => 'Attendance Status'
        );
      }
      elseif(($slug == 'exam_routine'))
      {
        $field_name = array(
          'c1' => 'Schedule',
          'c2' => 'Program',
          'c3' => 'Semester',
          'c4' => 'Paper',
          'c8' => 'Paper Code',
          'c5' => 'Start Date',
          'c6' => 'Start Time',
          'c7' => 'Duration',
          'c9' => 'Term'
          
          
        );
      }
      elseif(($slug == 'seat_matrix'))
      {
        $field_name = array(
          'c1' => 'Schedule',
          'c2' => 'Program',
          'c3' => 'Semester',
          'c4' => 'Paper',
          'c15' => 'Paper Code',
          'c16' => 'Term'
          
        );
      }
      $this->data['field_name'] = $field_name;
      /*End Filed defifination for users*/


     
      /*Start Fetch validation rule */
      $select_type = BulkImportValidationRule::all();

      /*End Fetch validation rule */

      /*Start Fetch validation rule selected for particular field */
      $select_validation = BulkImportValidation::from('adm_trn_bulk_import_validation as atbiv')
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
        else if($slug == 'staff_bulk_data_modify'){
          $this->data['title'] = 'Staff bulk data modify';
        }
        else if($slug == 'course_student'){
          $this->data['title'] = 'Course Student Configuration';
        }
        else if($slug == 'course_criteria'){
          $this->data['title'] = 'Course Criteria Configuration';
        }
        else if($slug == 'student_profile_image'){
          $this->data['title'] = 'Student Profile Image Configuration';
        }
        else if($slug == 'student_signature'){
          $this->data['title'] = 'Student Signature Configuration';
        }
        else if($slug == 'routine_categories'){
          $this->data['title'] = 'Routine Category Configuration';
        }
        else if($slug == 'holiday_type'){
          $this->data['title'] = 'Holiday Type Configuration';
        }
        else if($slug == 'semester_nature'){
          $this->data['title'] = 'Term Nature Configuration';
        }
        else if($slug == 'award'){
          $this->data['title'] = 'Level Of Study Configuration';
        }
        else if($slug == 'course_category'){
          $this->data['title'] = 'Course Category Configuration';
        }
        else if($slug == 'degree_type'){
          $this->data['title'] = 'Degree Type Configuration';
        }
        else if($slug == 'course_type'){
          $this->data['title'] = 'Course Type Configuration';
        }
        else if($slug == 'grading_scheme'){
          $this->data['title'] = 'Grading Scheme Configuration';
        }
        else if($slug == 'question_categories'){
          $this->data['title'] = 'Question Categories Configuration';
        }
        else if($slug == 'question_difficulty'){
          $this->data['title'] = 'Question Difficulty Configuration';
        }
        else if($slug == 'term_type'){
          $this->data['title'] = 'Term Type Configuration';
        }
        else if($slug == 'programs_bulk_data_modify'){
          $this->data['title'] = 'Programs Bulk Data Modify Configuration';
        }
        else if($slug == 'course_master_bulk_data_modify'){
          $this->data['title'] = 'Course Master Bulk Data Modify Configuration';
        }
        else {
          $this->data['title'] = ucfirst(trans($slug)) . ' Configuration';
        }
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulk_import_configuration',$this->data);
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
      elseif(($slug == 'staff_bulk_data_modify'))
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
      elseif(($slug == 'teacher_bulk_data_modify'))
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
            'c11' => 'Section',
            'c12' => 'Identification Number'
          );
      }
      elseif(($slug == 'student_bulk_data_modify'))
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
            'c11' => 'Section',
            'c12' => 'Identification Number'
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
      elseif($slug == 'programs_bulk_data_modify')
      {
          $field_name = array(
            'c1' => 'Department',
            'c2' => 'Program Name',
            'c3' => 'Level of Study',
            'c4' => 'Degree Type',
            'c5' => 'Code',
            'c6' => 'Duration',
            'c7' => 'Description',
            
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
      elseif($slug == 'course_master_bulk_data_modify')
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
      elseif($slug == 'student_signature')
      {
        $field_name = array(
          'c1' => 'Image',
          'c2' => 'Identification Number'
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
      elseif(($slug == 'student_profile_bulk_data_modify'))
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
            'c70' => 'Percentage Diploma',
           // 'c71' => 'StudentProfileDataId',
          );
      }
      elseif(($slug == 'gender'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id',
          );
      }
      elseif(($slug == 'gender_bulk_data_modify'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id'
          );
      }
      elseif(($slug == 'examination'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id',
          );
      }
      elseif(($slug == 'examination_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_difficulty'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'question_difficulty_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_categories'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'question_categories_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'grading_scheme'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'grading_scheme_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'course_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'degree_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'degree_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_category'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'course_category_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'award'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'award_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'semester_nature'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'semester_nature_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'holiday_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'holiday_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'routine_categories'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'routine_categories_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'camera'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'rfid'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'section'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Account',
          'c3' => 'Erp Id',
        );
      }
      elseif(($slug == 'term_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Term Category Nature',
          'c3' => 'Erp Id',
        );
      }
      elseif(($slug == 'student_class_attendance'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Email',
          'c4' => 'Attendance Status'
        );
      }

      elseif(($slug == 'exam_routine'))
      {
       $field_name = array(
          'c1' => 'Schedule',
          'c2' => 'Program',
          'c3' => 'Semestre',
          'c4' => 'Paper',
          'c8' => 'Paper Code',
          'c5' => 'Start Date',
          'c6' => 'Start Time',
          'c7' => 'Duration',
          'c9' => 'Term'
          
        );
      }
       elseif(($slug == 'seat_matrix'))
      {
        $field_name = array(
          'c1' => 'Schedule',
          'c2' => 'Program',
          'c3' => 'Semester',
          'c4' => 'Paper',
          'c15' => 'Paper Code',
          'c16' => 'Term'
          
        );
      }
       

      $select_type = BulkImportValidationRule::all();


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

  public function getBulkImportSubmit(Request $request)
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
                            'client_id'    => Auth::User()->client_id,
                            'created_by'   => Auth::User()->id,
                            'created_at'   => now(),
                          );
            BulkImportValidation::create($input);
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
                            'client_id'    => Auth::User()->client_id,
                            'updated_by'   =>Auth::User()->id,
                            'updated_at'   => now(),
                          );
            BulkImportValidation::where('fieldvalidation_id', $validation_id)
          ->update($input);
          }
        }

        //Session::flash('success',trans('flash.UpdatedSuccessfully'));
       // return redirect(Route('bulkimport.index'));


        Session::flash('success',trans('flash.Updated',['module'=>$slug . ' configuration']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$slug . ' configuration']));
            return redirect(Route('bulkimport.index'));

        //return back()->with('success', 'Bulk Import Configuration update successfully..');
      }
    }
  }

  public function getBulkImportDeleteRow(Request $request,$slug,$fieldvalidation_id)
  {
          if(empty($fieldvalidation_id))
          {
              return back()->with('delete','Bulk Import Configuration update successfully..');
          }
          else{
              BulkImportValidation::where('fieldvalidation_id',$fieldvalidation_id)->delete();
              return back()->with('delete',trans('flash.DeletedSuccessfully'));
          }
  }

  public function getexporturl()
  {

  
    $slug=$_REQUEST['slug'];
    //dd($slug);
    if($slug == 'staff')
    {
      $role=$_REQUEST['role'];
      $blukexport=route('blukexport.export',[$slug,$role]);
    }
    else if($slug== 'student')
    {
      $program_id=$_REQUEST['program_id'];
      $blukexport=route('blukexport.export',[$slug,$program_id]);

    }
    else if($slug== 'gender')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'staff_bulk_data_modify')
    {
      $academic_struct_id=$_REQUEST['academic_struct_id'];
      $blukexport=route('blukexport.export',[$slug,$academic_struct_id]);

    }
    else if($slug== 'teacher_bulk_data_modify')
    {
      $academic_struct_id=$_REQUEST['academic_struct_id'];
      $blukexport=route('blukexport.export',[$slug,$academic_struct_id]);

    }
    else if($slug== 'student_bulk_data_modify')
    {
      $term_id=$_REQUEST['term_id'];
      $program_id=$_REQUEST['program_id'];
      $university_program_id=$_REQUEST['university_program_id'];
      $blukexport=route('blukexport.export',[$slug,$term_id,$university_program_id,$program_id]);

    }
    else if($slug== 'programs_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);

    }
    else if($slug== 'course_master_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);

    }
    else if($slug== 'gender_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);

    }
    else if($slug== 'examination')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'examination_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);

    }
    else if($slug== 'question_difficulty')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'question_difficulty_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'question_categories')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'question_categories_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'grading_scheme')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'grading_scheme_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'course_type')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'course_type_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'degree_type')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'degree_type_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'course_category')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'course_category_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'award')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'award_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'semester_nature')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'semester_nature_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'holiday_type')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'holiday_type_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'routine_categories')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'routine_categories_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'camera')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'question_type')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'camera_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'question_type_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'rfid')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'rfid_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'section')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'section_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'term_type')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'term_type_bulk_data_modify')
    {
      $blukexport=route('blukexport.export',[$slug]);
    }
    else if($slug== 'course_criteria')
    {
      $term_id=$_REQUEST['term_id'];
      $blukexport=route('blukexport.export',[$slug,$term_id]);

    }
    else if($slug== 'question')
    {
      $question_type_id=$_REQUEST['question_type_id'];
      $blukexport=route('blukexport.export',[$slug,$question_type_id]);

    }

    else if($slug=='out_side_data')
      {

        $file_name="active_holiday_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new HolidayExport($role), $file_name);
      }
    else if($slug== 'schedule_student')
    {
      
      $schedule_id=$_REQUEST['schedule_id'];
      $semester_id=$_REQUEST['semester_id'];
      $program_id=$_REQUEST['program_id'];
      $blukexport=route('blukexport.export',[$slug,$schedule_id,$semester_id,$program_id]);

    }
    else if($slug== 'exam_attendance_upload')
    {
      
      $schedule_id=$_REQUEST['schedule_id'];
      $semester_id=$_REQUEST['semester_id'];
      $program_id=$_REQUEST['program_id'];
      $course_id=$_REQUEST['course_id'];
      $exam_venue_id=$_REQUEST['exam_venue_id'];
      $venue_foil_id=$_REQUEST['venue_foil_id'];

      $blukexport=route('blukexport.export',[$slug,$schedule_id]);
      $blukexport = $blukexport . '/?semester_id='.$semester_id.'&program_id='.$program_id.'&course_id='.$course_id.'&exam_venue_id='.$exam_venue_id.'&venue_foil_id='.$venue_foil_id;
    }
    else if($slug== 'answer_sheet_upload')
    {
      $schedule_id=$_REQUEST['schedule_id'];
      $semester_id=$_REQUEST['semester_id'];
      $program_id=$_REQUEST['program_id'];

      $blukexport=route('blukexport.export',[$slug,$schedule_id]);
      $blukexport = $blukexport . '/?semester_id='.$semester_id.'&program_id='.$program_id;
    }
    else if($slug== 'question_paper_upload')
    {
      
      $schedule_id=$_REQUEST['schedule_id'];
      $semester_id=$_REQUEST['semester_id'];
      $program_id=$_REQUEST['program_id'];
      $course_id=$_REQUEST['course_id'];

      $blukexport=route('blukexport.export',[$slug,$schedule_id]);
      $blukexport = $blukexport . '/?semester_id='.$semester_id.'&program_id='.$program_id.'&course_id='.$course_id;
    }
    else if($slug== 'course_master')
    {
      $role=$_REQUEST['role'];
      $academic_group_id=$_REQUEST['academic_group_id'];
      $academic_struct_id=$_REQUEST['academic_struct_id'];
      $department_id=$_REQUEST['department_id'];
      $blukexport=route('blukexport.export',[$slug,$role]);
      $blukexport = $blukexport . '/?academic_group_id='.$academic_group_id.'&academic_struct_id='.$academic_struct_id.'&department_id='.$department_id;
    }

    else if($slug== 'student_class_attendance')
    {
      $term_id=$_REQUEST['term_id'];
      $program_id=$_REQUEST['program_id'];
      $university_program_id=$_REQUEST['university_program_id'];
      $course_id=$_REQUEST['course_id'];
      $section_id=isset($_REQUEST['section_id']) ? $_REQUEST['section_id'] : null;
      $group_id=isset($_REQUEST['group_id']) ? $_REQUEST['group_id'] : null;
      $start_date = $_REQUEST['start_date'];
      $end_date = $_REQUEST['end_date'];
      $exclude_data = $_REQUEST['exclude_data'];
      $blukexport=route('blukexport.export',[$slug]);
      //$blukexport=route('blukexport.export',[$slug,$term_id,$university_program_id,$program_id, $course_d,$section_d, $group_id]);
      $blukexport = $blukexport . '?term_id='.$term_id.'&university_program_id='.$university_program_id.'&program_id='.$program_id.'&course_id='.$course_id.'&sec_id='.$section_id.'&start_date='.$start_date.'&end_date='.$end_date.'&group_id='.$group_id.'&exclude_data='.$exclude_data;
      //dd($blukexport);

    }

    else if($slug== 'exam_routine')
    {
      $examinationschedule_id=$_REQUEST['examinationschedule_id'];
      $university_program = $_REQUEST['university_program'];
      $term_id = $_REQUEST['term_id'];
      $program_id = $_REQUEST['program'];
      $exclude_existing_data = $_REQUEST['exclude_existing_data'];

      $blukexport=route('blukexport.export',[$slug]);
      //$blukexport=route('blukexport.export',[$slug,$term_id,$university_program_id,$program_id, $course_d,$section_d, $group_id]);
      
      $blukexport = $blukexport . '?examinationschedule_id='.$examinationschedule_id.'&university_program='.$university_program.'&term_id='.$term_id.'&program='.$program_id.'&exclude_existing_data='.$exclude_existing_data;

    }
    else if($slug== 'seat_matrix')
    {
      $examinationschedule_id=$_REQUEST['examinationschedule_id'];
      $university_program = $_REQUEST['university_program'];
      $term_id = $_REQUEST['term_id'];
      $program_id = $_REQUEST['program'];
      $total_room = $_REQUEST['total_room'];
      
      $blukexport=route('blukexport.export',[$slug]);
      //$blukexport=route('blukexport.export',[$slug,$term_id,$university_program_id,$program_id, $course_d,$section_d, $group_id]);
      $blukexport = $blukexport . '?examinationschedule_id='.$examinationschedule_id.'&university_program='.$university_program.'&term_id='.$term_id.'&program='.$program_id.'&total_room='.$total_room;

    }

    

    
    echo $blukexport;
    die;
  }

  public function export($slug,$role = null,$id1 = null,$id2 = null)
  {
 
      ob_end_clean(); 
      ob_start();
  
      //dd($_REQUEST);
      if($slug=='staff')
      {

        $client_id = Auth::User()->client_id;      
        $roles = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
        ->where(function($join) use($client_id){
        $join->where('roles.client_id', '=' , Auth::User()->client_id);
        
        })
        ->where('roles.name','!=',$client_id)
        ->where('roles.student_specific','n')
        //->where('roles.is_teacher_spacific','n')
        ->select('roles.id','roles.is_active','roles.system_create')
        ->selectRaw("cr.role_name as role_name")
        ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
        ->get();
       

        $role_arr = array();
        foreach($roles as $roles_val)
        { 
           $role_arr[]=$roles_val->role_name;
        } 


       // $role=array($role);
        $file_name="staff_".rand()."--.xlsx";
        return Excel::download(new UserExport($role_arr), $file_name);
      }
      else if($slug=='teacher')
      {
        $client_id = Auth::User()->client_id;      
        $roles = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
        ->where(function($join) use($client_id){
        $join->where('roles.client_id', '=' , Auth::User()->client_id);

        })
        ->where('roles.name','!=',$client_id)
        ->where('roles.student_specific','n')
        ->where('roles.is_teacher_spacific','y')
       
        ->select('roles.id','roles.is_active','roles.system_create')
        ->selectRaw("cr.role_name as role_name")
        ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
        ->get();

        $role_arr = array();
        foreach($roles as $roles_val)
        { 
           $role_arr[]=$roles_val->role_name;
        }
        $file_name="teacher_".rand()."--.xlsx";
        return Excel::download(new TeacherExport($role_arr), $file_name);
      }
      else if($slug=='student')
      {
        $file_name="student_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new StudentExport($role), $file_name);
      }

      else if($slug=='program')
      {
        $file_name="program_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new ProgramExport($role), $file_name);
      }

      else if($slug=='semester')
      {
        $file_name="semester_".rand()."--.xlsx";
        
        return Excel::download(new SemesterExport($role), $file_name);
      }

      else if($slug=='course_master')
      {
        

        $file_name="course_master_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$role,

          ]);


        return Excel::download(new courseMasterExport($role), $file_name);
      }
      else if($slug=='gender')
      {
        $file_name="gender_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new GenderExport($slug), $file_name);
      }
      else if($slug=='gender_bulk_data_modify')
      {
        $file_name="gender_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new GenderBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='examination')
      {
        $file_name="examination_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new ExaminationExport($slug), $file_name);
      }
      else if($slug=='examination_bulk_data_modify')
      {
        $file_name="examination_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new ExaminationBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='question_difficulty')
      {
        $file_name="question_difficulty_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new QuestionDifficultyExport($slug), $file_name);
      }
      else if($slug=='question_difficulty_bulk_data_modify')
      {
        $file_name="question_difficulty_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new QuestionDifficultyBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='question_categories')
      {
        $file_name="question_categories_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new  QuestionCategoriesExport($slug), $file_name);
      }
      else if($slug=='question_categories_bulk_data_modify')
      {
        $file_name="question_categories_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new QuestionCategoriesBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='grading_scheme')
      {
        $file_name="grading_scheme_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new  GradingSchemeExport($slug), $file_name);
      }      
      else if($slug=='grading_scheme_bulk_data_modify')
      {
        $file_name="grading_scheme_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new GradingSchemeBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='course_type')
      {
        $file_name="course_type_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CourseTypeExport($slug), $file_name);
      }
      else if($slug=='course_type_bulk_data_modify')
      {
        $file_name="course_type_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CourseTypeBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='degree_type')
      {
        $file_name="degree_type_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new DegreeTypeExport($slug), $file_name);
      }
      else if($slug=='degree_type_bulk_data_modify')
      {
        $file_name="degree_type_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new DegreeTypeBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='course_category')
      {
        $file_name="course_category_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CourseCategoryExport($slug), $file_name);
      }
      else if($slug=='course_category_bulk_data_modify')
      {
        $file_name="course_category_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CourseCategoryBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='award')
      {
        $file_name="award_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new AwardExport($slug), $file_name);
      }
      else if($slug=='award_bulk_data_modify')
      {
        $file_name="award_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new AwardBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='semester_nature')
      {
        $file_name="term_nature_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new SemesterNatureExport($slug), $file_name);
      }
      else if($slug=='semester_nature_bulk_data_modify')
      {
        $file_name="term_nature_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new SemesterNatureBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='holiday_type')
      {
        $file_name="holiday_type_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new HolidayTypeExport($slug), $file_name);
      }
      else if($slug=='holiday_type_bulk_data_modify')
      {
        $file_name="holiday_type_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new HolidayTypeBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='routine_categories')
      {
        $file_name="routine_categories_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new RoutineCategoryExport($slug), $file_name);
      }
      else if($slug=='routine_categories_bulk_data_modify')
      {
        $file_name="routine_categories_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new RoutineCategoryBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='camera')
      {
        $file_name="camera_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CameraExport($slug), $file_name);
      }
      else if($slug=='camera_bulk_data_modify')
      {
        $file_name="camera_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new CameraBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='question_type')
      {
        $file_name="question_type_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new QuestionTypeExport($slug), $file_name);
      }
      else if($slug=='question_type_bulk_data_modify')
      {
        $file_name="question_type_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new QuestionTypeBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='rfid')
      {
        $file_name="rfid_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new RFIDExport($slug), $file_name);
      }
      else if($slug=='rfid_bulk_data_modify')
      {
        $file_name="rfid_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new RFIDBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='section')
      {
        $file_name="section_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new SectionExport($slug), $file_name);
      }
      else if($slug=='section_bulk_data_modify')
      {
        $file_name="section_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new SectionBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='term_type')
      {
        $file_name="term_type_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new TermTypeExport($slug), $file_name);
      }
      else if($slug=='term_type_bulk_data_modify')
      {
        $file_name="term_type_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,

          ]);
        return Excel::download(new TermTypeBulkDataModifyExport($slug), $file_name);
      }

      else if($slug=='active_course')
      {
        $file_name="active_course_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new activeCourseExport($role), $file_name);
      }
      else if($slug=='holiday')
      {
        $file_name="active_holiday_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new HolidayExport($role), $file_name);
      }

      else if($slug=='out_side_data')
      {
        $file_name="out_side_data_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new OutSideDataExport($role), $file_name);
      }

      else if($slug=='question')
      {
        $file_name="question_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new QuestionyExport($role), $file_name);
      }
      else if($slug=='exam_attendance_upload')
      {
        $file_name="exam_attendance_upload_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$role,
            'parm_2'=>$_REQUEST['semester_id'],
            'parm_3'=>$_REQUEST['program_id'],

            'parm_4'=>$_REQUEST['course_id'],
            'parm_5'=>$_REQUEST['exam_venue_id'],
          //  'parm_6'=>$_REQUEST['venue_foil_id']
          ]
        );
        return Excel::download(new ExamAttendanceUploadExport($role,$_REQUEST['semester_id'],$_REQUEST['program_id'],$_REQUEST['course_id'],$_REQUEST['exam_venue_id'],$_REQUEST['venue_foil_id']), $file_name);
      }
      else if($slug=='question_wise_marks_entry')
      {
        $file_name="question_wise_marks_entry_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        
        return Excel::download(new QuestionwiseMarksEntryExport($role), $file_name);
      }
      else if($slug=='section_wise_marks_entry')
      {
        $file_name="section_wise_marks_entry_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new SectionwiseMarksEntryExport($role), $file_name);
      }
      else if($slug=='exam_application')
      {
        $file_name="exam_application_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new ExamApplicationExport($role), $file_name);
      }
      else if($slug=='schedule_student')
      {
        $file_name="schedule_student_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role,'parm_2'=>$id1,'parm_3'=>$id2]);
        return Excel::download(new ScheduleStudentExport($role), $file_name);
      }
      else if($slug=='answer_sheet_upload')
      {
        $file_name="answer_sheet_upload_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role,'parm_2'=>$_REQUEST['semester_id'],'parm_3'=>$_REQUEST['program_id']]);
        return Excel::download(new AnswerSheetUploadExport($role,$_REQUEST['semester_id'],$_REQUEST['program_id']), $file_name);
      }
      else if($slug=='question_paper_upload')
      {
        $file_name="question_paper_upload_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role,'parm_2'=>$_REQUEST['semester_id'],'parm_3'=>$_REQUEST['program_id']]);
        return Excel::download(new QuestionPaperUploadExport($role,$_REQUEST['semester_id'],$_REQUEST['program_id']), $file_name);
      }

      else if($slug=='course_student'){

        $course_id = $id1;
        $section_id = $id2;

  
  

        $file_name="course_student_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new CourseStudentExport($role, $course_id, $section_id), $file_name);



      }



      else if($slug=='ra_schedule_details_student'){
        $course_id = $id1;
        $section_id = $id2;
  

        $file_name="course_student_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new RaScheduleDetailsStudent($role, $course_id, $section_id), $file_name);



      }

      else if($slug =='student_register'){
        $program_id = $id1;

        $file_name="student_register_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new StudentRegisterExport($role, $program_id), $file_name);



      }
      else if($slug=='course_criteria')
      {
        $file_name="course_criteria_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new CourseCriteriaExport($role), $file_name);
      }
      else if($slug=='student_profile_data')
      {
        $file_name="student_profile_data_".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new StudentProfileDataExport($role), $file_name);
      }
      else if($slug=='student_profile_bulk_data_modify')
      {
         //dd($role);
        //$academic_struct_id = $role;
        $file_name="student_profile_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
         //   'parm_2'=>$academic_struct_id

          ]);

        return Excel::download(new StudentProfileDataModifyExport(), $file_name);

      }
      else if($slug=='staff_bulk_data_modify')
      {
        
        //dd($role);
        $academic_struct_id = $role;
        $file_name="staff_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
            'parm_2'=>$academic_struct_id

          ]);


        return Excel::download(new StaffBulkDataModifyExport($academic_struct_id), $file_name);
      }
      else if($slug=='teacher_bulk_data_modify')
      {
        
        //dd($role);
        $academic_struct_id = $role;
        $file_name="teacher_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
            'parm_2'=>$academic_struct_id

          ]);


        return Excel::download(new TeacherBulkDataModifyExport($academic_struct_id), $file_name);
      }
      else if($slug=='student_bulk_data_modify')
      {
        
        $term_id=$role;
        $university_program_id=$id1;
        $program_id = $id2;
        
        $file_name="student_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
            'parm_2'=>$term_id,
            'parm_3'=>$university_program_id,
            'parm_4'=>$program_id

          ]);

        return Excel::download(new StudentBulkDataModifyExport($slug,$term_id,$university_program_id,$program_id), $file_name);
      }

      else if($slug=='student_class_attendance')
      {
        
        $term_id=$_REQUEST['term_id'];
        $program_id=$_REQUEST['program_id'];
        $university_program_id=$_REQUEST['university_program_id'];
        $course_id=$_REQUEST['course_id'];
        $section_id=isset($_REQUEST['sec_id']) ? $_REQUEST['sec_id'] : null;
        $group_id=isset($_REQUEST['group_id']) ? $_REQUEST['group_id'] : null;
        $start_date=$_REQUEST['start_date'];
        $end_date=$_REQUEST['end_date'];
        $exclude_data=$_REQUEST['exclude_data'];
        
        $file_name="student_class_attendance".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
            'parm_2'=>$term_id,
            'parm_3'=>$university_program_id,
            'parm_4'=>$program_id

          ]);
          //dd($file_name);
          $fetchClassRoutine = RoutineModel::fetchClassRoutine($term_id, $program_id, $university_program_id,$course_id,$section_id,$group_id, $start_date, $end_date, $exclude_data);
          //dd($fetchClassRoutine);
          $dates = []; $routine_id = [];

          if($fetchClassRoutine->isNotEmpty()){
            $dates = $fetchClassRoutine->pluck('startDate')->toArray();
            $routine_id = $fetchClassRoutine->pluck('routine_id')->toArray();

          }

          return Excel::download(
              new StudentClassAttendanceExport($slug, $term_id, $university_program_id, $program_id, $course_id, $section_id, $group_id, $dates,$routine_id),
              $file_name
          );
      }


      else if($slug=='programs_bulk_data_modify')
      {
        $file_name="programs_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug
          ]);

        return Excel::download(new ProgramBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='course_master_bulk_data_modify')
      {
        $file_name="course_master_bulk_data_modify_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug
          ]);

        return Excel::download(new CourseMasterBulkDataModifyExport($slug), $file_name);
      }
      else if($slug=='faq')
      {
        $file_name="faq_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug
          ]);

        return Excel::download(new FaqExport($slug), $file_name);
      }
      else if($slug=='backlog_student_data_result_entry')
      {
        
        $course_id = $id1;
        //$section_id = $id2;


        $file_name="backlog_student_data_result_entry_".rand()."--.xlsx";
        SystemDowloadGnFile::create(
          [
            'name'=>$file_name,
            'parm_1'=>$slug,
            'parm_2'=>$course_id,
          //  'parm_3'=>$term_id,
          //  'parm_4'=>$university_program_id

          ]);


        return Excel::download(new BacklogStudentDataResultExport($role, $course_id), $file_name);
      }
      else if($slug =='exam_routine'){
        $examinationschedule_id = $_REQUEST['examinationschedule_id'];
        $university_program_id = $_REQUEST['university_program'];
        $term_id = $_REQUEST['term_id'];
        $program_id = $_REQUEST['program'];
        $exclude_existing_data = $_REQUEST['exclude_existing_data'];
        $file_name="exam_routine".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new ExamRoutineExport($role, $examinationschedule_id,$university_program_id, $term_id, $program_id,$exclude_existing_data), $file_name);
      }
      else if($slug =='seat_matrix'){
        $examinationschedule_id = $_REQUEST['examinationschedule_id'];
        $university_program_id = $_REQUEST['university_program'];
        $term_id = $_REQUEST['term_id'];
        $program_id = $_REQUEST['program'];
        $roomCount = $_REQUEST['total_room'];
        $file_name="seat_matrix".rand()."--.xlsx";
        SystemDowloadGnFile::create(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new SeatMatrixExport($role, $examinationschedule_id, $university_program_id, $term_id, $program_id, $roomCount), $file_name);
      }
  }

  public function bulkEdit_program(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');




          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('bulkimport.showimportdata', ['program', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Semester');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'program', 'id' => $this->data['row']->bulk_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;


        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = ProgramModel::where('client_id',  Auth::user()->client_id)->select('name')->get();

        return view(theme_admin.'.bulk_import.form_program',$this->data);
      }
  }

  public function bulkEdit_course_criteria(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>'Course Criteria']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_criteria', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] =BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['programs'] = UniversityProgramModel::getClientProgram(); 
        $this->data['semester'] = ProgramModel::where('client_id', Auth::User()->client_id)->get();


        $dynamicArray = array();

        for ($i = 1; $i <= 50; $i++) {
            $dynamicArray[] = $i;
        }
        $this->data['core'] = $dynamicArray;

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Course_criteria');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'course_criteria', 'id' => $this->data['row']->bulk_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_course_criteria',$this->data);
      }
  }


  public function bulkEdit_question(Request $request ,$id ,$qt_id = null)
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
                    $insertData['c12'] = $request->c12;
                    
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
                    $insertData['c12'] = $request->c12;

                  break;
              case '5':
                   
                    $insertData['c1'] = $request->c1;

                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

                  break;
              case '6':

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

                  break;
              case '7':

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;              

                    $insertData['c2'] = preg_replace('/<\/?p>/', '', $request->option[0]);
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

                  break;
              case '9':
                   
                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

                  break;
              case '10':
                   
                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = $request->option[0];
                    $insertData['c3'] = $request->option[1];
                    $insertData['c4'] = $request->option[2];
                    $insertData['c5'] = $request->option[3];
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

                  break;
              default:

                    $insertData['c1'] = $request->c1;
                    $insertData['c10'] = $request->c10;

                    $insertData['c2'] = isset($request->is_correct[0])?$request->is_correct[0]:'';
                    $insertData['c3'] = isset($request->is_correct[1])?$request->is_correct[1]:'';
                    $insertData['c4'] = isset($request->is_correct[2])?$request->is_correct[2]:'';
                    $insertData['c5'] = isset($request->is_correct[3])?$request->is_correct[3]:'';
                    $insertData['c11'] = $request->marks;
                    $insertData['c12'] = $request->c12;

          }

      



          $insertData['updated_at'] = date('Y-m-d H:i:s');

          //dd($insertData);

          
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Question')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata',['question', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::from('adm_tran_bulk_import_details as atbid')

        ->join('adm_tran_bulk_question_tagging as tag','tag.bulk_import_header_id','atbid.bulk_import_header_id')
        ->join('adm_mst_question_type_label as qtl','tag.question_type_id','qtl.question_type_label_id')


        ->select('atbid.*','qtl.question_type_id  as question_type_id')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        //dd($this->data['breadcrumbs']);
        // dd($this->data['employeeDetails']);

        $this->data['id'] = $id;
        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Question');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'question', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;

        $this->data['qt_id'] = $qt_id;


        $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
        return view(theme_admin.'.bulk_import.form_question',$this->data);
      }
  }


  public function bulkEdit_course_master(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c8'] = $request->c8;
          $insertData['c9'] = $request->c9;
          $insertData['c10'] = $request->c10;
          $insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course') . ' ' . __('adminstaticword.Master')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');


            $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
            $slug = $import_header_data->module_name;
            $rand_number_is_unique = rand();
            $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
            $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
            $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);

            
            return redirect()->route('bulkimport.showimportdata', ['course_master', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

       // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        /*Acadamic Structure*/

        $academic_structure_group = AcademicGroupModel::from('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['academic_structure_group'] = $academic_structure_group;


        //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        /*Template*/

        $this->data['templates'] = CourseTemplateHeaderModel::from('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        /*Level*/

        $academic_structure_g = AcademicGroupModel::from('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.name',$this->data['row']->c4)
        ->where('t1.is_active','y')
        ->first();

     

        $academic_structure = AcademicStructModel::from('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
       // ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['academic_structure'] = $academic_structure;

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Course'). ' ' .__('adminstaticword.Master');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'course_master', 'id' => $this->data['row']->bulk_import_header_id]);        $this->data['is_student'] = false;
        $this->data['required_role'] = false;



        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = ProgramModel::where('client_id',  Auth::user()->client_id)->select('name')->get();

       $this->data['course_type'] = CourseTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

       $this->data['account'] = AcademicStructModel::get_acccount_structure();

        return view(theme_admin.'.bulk_import.form_course_master',$this->data);
      }
  }

  public function bulkEdit_student_register(Request $request ,$id )
  {
     if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.student') .' ' .__('adminstaticword.register')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['student_register', $user->bulk_import_header_id]);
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
      
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['uinversity_program'] = UniversityProgramModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get();
      $this->data['semester'] = ProgramModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get();

      

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.ShowFilesstudent_register');
      $this->data['route_list'] = route('bulkimport.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.form_student_register',$this->data);
    }
  }


  public function bulkEdit_course_student(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['course_student', $user->bulk_import_header_id]);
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
      
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
      // dd($this->data['employeeDetails']);

      // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      /*Acadamic Structure*/

      $academic_structure_group = AcademicGroupModel::from('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      
      ->where('t1.is_active','y')
      ->get();

      $this->data['academic_structure_group'] = $academic_structure_group;


      //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

      /*Template*/

      $this->data['templates'] = CourseTemplateHeaderModel::from('adm_tran_course_template_header as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.is_active','y')
      ->get();

      /*Level*/

      $academic_structure_g = AcademicGroupModel::from('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.name',$this->data['row']->c4)
      ->where('t1.is_active','y')
      ->first();

    

      $academic_structure = AcademicStructModel::from('adm_tran_academic_struct as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      // ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['academic_structure'] = $academic_structure;

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.ShowFilescourse_student');
      $this->data['route_list'] = route('bulkimport.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.form_course_student',$this->data);
    }
  }

   public function bulkEdit_backlog_student_data_result_entry(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
    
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
        //$insertData['c1'] = $request->c1;
        //$insertData['c2'] = $request->c2;
        //$insertData['c3'] = $request->c3;
        //$insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
       // $insertData['c6'] = $request->c6;
       // $insertData['c7'] = $request->c7;
      
      
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.backlog_student_data_result_entry')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['backlog_student_data_result_entry', $user->bulk_import_header_id]);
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
      
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
      // dd($this->data['employeeDetails']);

      // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      /*Acadamic Structure*/

      $academic_structure_group = AcademicGroupModel::from('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      
      ->where('t1.is_active','y')
      ->get();

      $this->data['academic_structure_group'] = $academic_structure_group;


      //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

      /*Template*/

      $this->data['templates'] = CourseTemplateHeaderModel::from('adm_tran_course_template_header as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.is_active','y')
      ->get();

      /*Level*/

      $academic_structure_g = AcademicGroupModel::from('adm_tran_academic_group as t1')
      ->select('t1.name','t1.academic_group_id')
      ->where('t1.client_id',Auth::User()->client_id)
      ->where('t1.name',$this->data['row']->c4)
      ->where('t1.is_active','y')
      ->first();

    

      $academic_structure = AcademicStructModel::from('adm_tran_academic_struct as t1')
      ->select('t1.name')
      ->where('t1.client_id',Auth::User()->client_id)
      // ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['academic_structure'] = $academic_structure;

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.backlog_student_data_result_entry');
      $this->data['route_list'] = route('bulkimport.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      return view(theme_admin.'.bulk_import.form_backlog_student_data_result_entry',$this->data);
    }
  }

  public function bulkEdit_active_course(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Active') . ' ' . __('adminstaticword.Course')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['active_course', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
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

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Active') . ' ' . __('adminstaticword.Course');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_active_course',$this->data);
      }
  }

   public function bulkEdit_student_profile_data(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c19'] = $request->c19;
          $insertData['c20'] = $request->c20;
          $insertData['c21'] = $request->c21;
          $insertData['c22'] = $request->c22;
          $insertData['c23'] = $request->c23;
          $insertData['c24'] = $request->c24;
          $insertData['c25'] = $request->c25;
          $insertData['c26'] = $request->c26;
          $insertData['c27'] = $request->c27;
          $insertData['c28'] = $request->c28;
          $insertData['c29'] = $request->c29;
          $insertData['c30'] = $request->c30;
          $insertData['c31'] = $request->c31;
          $insertData['c32'] = $request->c32;
          $insertData['c33'] = $request->c33;
          $insertData['c34'] = $request->c34;
          $insertData['c35'] = $request->c35;
          $insertData['c36'] = $request->c36;
          $insertData['c37'] = $request->c37;
          $insertData['c38'] = $request->c38;
          $insertData['c39'] = $request->c39;
          $insertData['c40'] = $request->c40;
          $insertData['c41'] = $request->c41;
          $insertData['c42'] = $request->c42;
          $insertData['c43'] = $request->c43;
          $insertData['c44'] = $request->c44;
          $insertData['c45'] = $request->c45;
          $insertData['c46'] = $request->c46;
          $insertData['c47'] = $request->c47;
          $insertData['c48'] = $request->c48;
          $insertData['c49'] = $request->c49;
          $insertData['c50'] = $request->c50;
          $insertData['c51'] = $request->c51;
          $insertData['c52'] = $request->c52;
          $insertData['c53'] = $request->c53;
          $insertData['c54'] = $request->c54;
          $insertData['c55'] = $request->c55;
          $insertData['c56'] = $request->c56;
          $insertData['c57'] = $request->c57;
          $insertData['c58'] = $request->c58;
          $insertData['c59'] = $request->c59;
          $insertData['c60'] = $request->c60;
          $insertData['c61'] = $request->c61;
          $insertData['c62'] = $request->c62;
          $insertData['c63'] = $request->c63;
          $insertData['c64'] = $request->c64;
          $insertData['c65'] = $request->c65;
          $insertData['c66'] = $request->c66;
          $insertData['c67'] = $request->c67;
          $insertData['c68'] = $request->c68;
          $insertData['c69'] = $request->c69;
          $insertData['c70'] = $request->c70;
          $insertData['c71'] = $request->c71;
          $insertData['c72'] = $request->c72;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.student') . ' ' . __('adminstaticword.Profile') . ' Data']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['student_profile_data', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Active') . ' ' . __('adminstaticword.Course');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_student_profile_data',$this->data);
      }
  }

  public function bulkEdit_student_profile_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c19'] = $request->c19;
          $insertData['c20'] = $request->c20;
          $insertData['c21'] = $request->c21;
          $insertData['c22'] = $request->c22;
          $insertData['c23'] = $request->c23;
          $insertData['c24'] = $request->c24;
          $insertData['c25'] = $request->c25;
          $insertData['c26'] = $request->c26;
          $insertData['c27'] = $request->c27;
          $insertData['c28'] = $request->c28;
          $insertData['c29'] = $request->c29;
          $insertData['c30'] = $request->c30;
          $insertData['c31'] = $request->c31;
          $insertData['c32'] = $request->c32;
          $insertData['c33'] = $request->c33;
          $insertData['c34'] = $request->c34;
          $insertData['c35'] = $request->c35;
          $insertData['c36'] = $request->c36;
          $insertData['c37'] = $request->c37;
          $insertData['c38'] = $request->c38;
          $insertData['c39'] = $request->c39;
          $insertData['c40'] = $request->c40;
          $insertData['c41'] = $request->c41;
          $insertData['c42'] = $request->c42;
          $insertData['c43'] = $request->c43;
          $insertData['c44'] = $request->c44;
          $insertData['c45'] = $request->c45;
          $insertData['c46'] = $request->c46;
          $insertData['c47'] = $request->c47;
          $insertData['c48'] = $request->c48;
          $insertData['c49'] = $request->c49;
          $insertData['c50'] = $request->c50;
          $insertData['c51'] = $request->c51;
          $insertData['c52'] = $request->c52;
          $insertData['c53'] = $request->c53;
          $insertData['c54'] = $request->c54;
          $insertData['c55'] = $request->c55;
          $insertData['c56'] = $request->c56;
          $insertData['c57'] = $request->c57;
          $insertData['c58'] = $request->c58;
          $insertData['c59'] = $request->c59;
          $insertData['c60'] = $request->c60;
          $insertData['c61'] = $request->c61;
          $insertData['c62'] = $request->c62;
          $insertData['c63'] = $request->c63;
          $insertData['c64'] = $request->c64;
          $insertData['c65'] = $request->c65;
          $insertData['c66'] = $request->c66;
          $insertData['c67'] = $request->c67;
          $insertData['c68'] = $request->c68;
          $insertData['c69'] = $request->c69;
          $insertData['c70'] = $request->c70;
          $insertData['c71'] = $request->c71;
          $insertData['c72'] = $request->c72;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.student') . ' ' . __('adminstaticword.Profile') . ' Data']));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['student_profile_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.student_profile_bulk_data_modify');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_student_profile_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_gender(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Gender')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['gender', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Gender');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_gender',$this->data);
      }
  }

  public function bulkEdit_gender_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Gender')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['gender_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Gender');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'gender_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_gender_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_examination(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Examination')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['examination', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Examination');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_examination',$this->data);
      }
  }

  public function bulkEdit_examination_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Examination')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['examination_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Examination');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'examination_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_examination_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_question_difficulty(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_difficulty')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['question_difficulty', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.question_difficulty');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_question_difficulty',$this->data);
      }
  }

  public function bulkEdit_question_difficulty_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_difficulty')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['question_difficulty_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.question_difficulty');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'question_difficulty_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_question_difficulty_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_question_categories(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_categories')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['question_categories', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.question_categories');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_question_categories',$this->data);
      }
  }

  public function bulkEdit_question_categories_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_categories')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['question_categories_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.question_categories');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'question_categories_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_question_categories_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_grading_scheme(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.grading_scheme')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['grading_scheme', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.grading_scheme');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_grading_scheme',$this->data);
      }
  }

  public function bulkEdit_grading_scheme_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Grading_Scheme')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['grading_scheme_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Grading_Scheme');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'grading_scheme_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_grading_scheme_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_course_type(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_type', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.course_type');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_course_type',$this->data);
      }
  }

  public function bulkEdit_course_type_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_type_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.course_type');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'course_type_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_course_type_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_degree_type(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Degree_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['degree_type', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Degree_type');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_degree_type',$this->data);
      }
  }

  public function bulkEdit_degree_type_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.degree_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['degree_type_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.degree_type');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'degree_type_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_degree_type_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_course_category(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_category')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_category', $user->bulk_import_header_id]);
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
       
        $this->data['row'] =BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.course_category');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_course_category',$this->data);
      }
  }

  public function bulkEdit_course_category_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_category')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_category_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.course_category');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'course_category_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_course_category_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_award(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Award')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['award', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Award');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_award',$this->data);
      }
  }

  public function bulkEdit_award_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Award')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['award_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Award');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'award_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_award_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_semester_nature(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.semester_nature')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['semester_nature', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.semester_nature');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_semester_nature',$this->data);
      }
  }

  public function bulkEdit_semester_nature_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.semester_nature')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['semester_nature_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.semester_nature');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'semester_nature_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_semester_nature_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_holiday_type(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.holiday_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['holiday_type', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.holiday_type');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_holiday_type',$this->data);
      }
  }

  public function bulkEdit_holiday_type_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.holiday_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['holiday_type_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.holiday_type');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'holiday_type_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_holiday_type_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_routine_categories(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.routine_categories')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['routine_categories', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.routine_categories');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_routine_categories',$this->data);
      }
  }

  public function bulkEdit_routine_categories_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.routine_categories')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['routine_categories_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.routine_categories');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'routine_categories_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_routine_categories_bulk_data_modify',$this->data);
      }
  }

  public function bulkEditstudent_class_attendance(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          // 'c1' => 'required',
          // 'c2' => 'required',
          'c4' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          // $insertData['c1'] = $request->c1;
          // $insertData['c2'] = $request->c2;
          $insertData['c4'] = $request->c4;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.camera')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['student_class_attendance', $user->bulk_import_header_id]);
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
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();


       

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.student_class_attendance');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_student_class_attendance',$this->data);
      }
  }

  public function bulkEdit_exam_routine(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c5' => 'required',
          'c6' => 'required',
          'c7' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c5'] = \Carbon\Carbon::parse($request->c5)->format('Y-m-d'); 
          $insertData['c6'] = \Carbon\Carbon::parse($request->c6)->format('H:i:s');
          $insertData['c7'] = $request->c7;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.exam_routine')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['exam_routine', $user->bulk_import_header_id]);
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
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();


       

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.exam_routine');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_exam_routine',$this->data);
      }
  }


  public function bulkEdit_seat_matrix(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c5' => 'required',
          'c6' => 'required',
          'c7' => 'required',
          'c8' => 'required',
          'c9' => 'required',
          'c10' => 'required',
          'c11' => 'required',
          'c12' => 'required',
          'c13' => 'required',
          'c14' => 'required'
         
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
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
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.seat_matrix')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['seat_matrix', $user->bulk_import_header_id]);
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
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        $client_id = Auth::user()->client_id;

        $this->data['venues'] = VenueModel::from('adm_tran_venue as v')
            ->join('adm_mst_venue_type as vt', function ($join) {
                $join->on('vt.venue_type_id', '=', 'v.venue_type_id')
                    ->where('vt.is_room', '=', 'y');
            })
            ->where('v.client_id', $client_id)
            ->pluck('v.name')
            ->toArray();

       

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.seat_matrix');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_seat_matrix',$this->data);
      }
  }

  public function bulkEdit_camera(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.camera')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['camera', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.camera');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_camera',$this->data);
      }
  }

  public function bulkEdit_camera_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.camera')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['camera_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.camera');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'camera_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_camera_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_rfid(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.rfid')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['rfid', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.rfid');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_rfid',$this->data);
      }
  }

  public function bulkEdit_rfid_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.rfid')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['rfid_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.rfid');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'rfid_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_rfid_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_section(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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

          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Section')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['section', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['account'] = AcademicStructModel::get_acccount_structure();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Section');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_section',$this->data);
      }
  }

  public function bulkEdit_section_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Section')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['section_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();
        $this->data['account'] = AcademicStructModel::get_acccount_structure();

        // dd($this->data['account']);

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Section');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'section_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_section_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_term_type(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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

          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.TermType')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['term_type', $user->bulk_import_header_id]);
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
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();

        $this->data['semester_nature'] = SemesterNatureModel::where('adm_mst_semester_nature.client_id', Auth::user()->client_id)
          ->select('adm_mst_semester_nature.*')
          ->get();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.TermType');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_term_type',$this->data);
      }
  }

  public function bulkEdit_term_type_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.TermType')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['term_type_bulk_data_modify', $user->bulk_import_header_id]);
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
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['semester_nature'] = SemesterNatureModel::where('adm_mst_semester_nature.client_id', Auth::user()->client_id)
          ->select('adm_mst_semester_nature.*')
          ->get();
       
        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.TermType');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'term_type_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_term_type_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_course_master_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          //'c1' => 'required'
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
          $insertData['c9'] = $request->c9;
          $insertData['c10'] = $request->c10;
          $insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
          
       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.course_master_bulk_data_modify')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_master_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['templates'] = CourseTemplateHeaderModel::from('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);

        $this->data['course_type'] = CourseTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['account'] = AcademicStructModel::get_acccount_structure();

        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

        $this->data['semester'] = ProgramModel::where('client_id',  Auth::user()->client_id)->select('name')->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.course_master');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.bulkEdit_course_master_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_programs_bulk_data_modify(Request $request ,$id)
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');




          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('bulkimport.showimportdata', ['programs_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Program');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'programs_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;


        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = ProgramModel::where('client_id',  Auth::user()->client_id)->select('name')->get();

        return view(theme_admin.'.bulk_import.form_programs_bulk_data_modify',$this->data);
      }
  }

  // public function bulkEdit_question_type_bulk_data_modify(Request $request ,$id)
  // {
  //   if($request->isMethod('post')) {
  //       $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
  //       $data = [
  //        // 'c1' => 'required'
  //       ];
  //       $validator = Validator::make($request->all(),$data, []);
  //       if($validator->fails()) {
  //         return back()->withErrors($validator)->withInput();
  //       }
  //       DB::beginTransaction();
  //       try {
  //         $input = $request->all();
  //         $insertData['c1'] = $request->c1;
  //         $insertData['c2'] = $request->c2;
  //         $insertData['c3'] = $request->c3;
  //         $insertData['c4'] = $request->c4;

       
  //         $insertData['updated_at'] = date('Y-m-d H:i:s');
  //         $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

  //         if($isUpdate)
  //         {
  //           DB::commit();
  //           Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_type')]));
  //           Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
  //           $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');




  //         $import_header_data = DB::table('adm_tran_bulk_import_header as header')->select('*')->where('header.bulk_import_header_id',$user->bulk_import_header_id)->first();
  //         $slug = $import_header_data->module_name;
  //         $rand_number_is_unique = rand();
  //         $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
  //         $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
  //         $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



  //           return redirect()->route('bulkimport.showimportdata', ['question_type_data_modify', $user->bulk_import_header_id]);
  //         }
  //         else
  //         {
  //           Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
  //           DB::rollback();
  //           return back()->withInput();
  //         }

  //       }
  //       catch(Exception $e) {
        
  //         DB::rollback(); 
  //         return back();
  //       }
  //     } 
  //     else 
  //     {
  //       $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
       
  //       $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
  //       ->select('*')
  //       ->where('atbid.bulk_import_details_id',$id)
  //       ->first();
  //       // dd($this->data['employeeDetails']);

  //       $this->data['breadcrumbs'] = DB::table('adm_tran_bulk_import_header as header')
  //       ->select('*')
  //       ->where('header.bulk_import_header_id',$this->data['row']->bulk_import_header_id)
  //       ->first();

  //       $this->data['question_types'] = QuestionTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

  //       $this->data['title'] = $this->data['row']->c1;
  //       $this->data['parent_title'] = __('adminstaticword.question_type');
  //       $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'question_type_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
  //       return view(theme_admin.'.bulk_import.form_question_type_bulk_data_modify',$this->data);
  //     }
  // }

  public function bulkEdit_question_type_bulk_data_modify(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
          'c1' => 'required'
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

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.question_type')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['question_type', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
       

         $course_code = MstCourse::from('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = Terms::from('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = ProgramModel::from('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();
        $this->data['question_types'] = QuestionTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.question_type');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_question_type_bulk_data_modify',$this->data);
      }
  }

  public function bulkEdit_question_type_bulk_data_modify_new(Request $request ,$id)
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c2'] = $request->c2;
          $insertData['c3'] = $request->c3;
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = $request->c7;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Question').' '.__('adminstaticword.Type').' '.__('adminstaticword.Bulk').' '.__('adminstaticword.Data').' '.__('adminstaticword.Modify')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c2]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');




          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



            return redirect()->route('bulkimport.showimportdata', ['question_type_bulk_data_modify', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

        $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
        $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.question_type_bulk_data_modify');
        $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'programs_bulk_data_modify', 'id' => $this->data['row']->bulk_import_header_id]);
        // $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;


        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']); 
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }        
        $this->data['department'] = $department->select('name')->get();

       $this->data['semester'] = ProgramModel::where('client_id',  Auth::user()->client_id)->select('name')->get();

       $this->data['mst_question_type'] = QuestionTypeModel::where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);

        return view(theme_admin.'.bulk_import.form_question_type_bulk_data_modify_for_all',$this->data);
      }
  }

  public function bulk_level_list(Request $request ,$id)
  {
    $academic_structure = AcademicStructModel::from('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.academic_group_id',$id)
        ->where('t1.is_active','y')
        ->get();

    return $academic_structure;
  }

  public function bulkEdit_holiday(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Holiday')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['holiday', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();
       

         $holy_day_type = HolyDayType::from('adm_mst_holy_day_type as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['holy_day_type'] = $holy_day_type;


        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Holiday');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_holiday',$this->data);
      }
  }

  public function get_semester_with_program(Request $request ,$id)
  {
    $semester_details = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
    ->select('p.program_id', 'p.name as semester')
    ->join('courses as c', 'c.id', '=', 'esd.courses_id')
    ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
    ->where('esd.examination_schedule_id', $id)
    ->groupBy('p.program_id')
    ->get();

    $program_details = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
    ->select('up.university_program_id', 'up.name as program')
    ->join('courses as c', 'c.id', '=', 'esd.courses_id')
    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
    ->where('esd.examination_schedule_id', $id)
    ->groupBy('up.university_program_id')
    ->get();

    $courses_details = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                              ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                              ->join('courses as c','c.id','esd.courses_id')
                              ->select('c.title as course_name','esd.examination_schedule_details_id','c.id as course_id')
                              ->where('esd.examination_schedule_id',$id)
                              ->get();
        //$courses_details = $courses_details->pluck('c.title as course_name','esd.examination_schedule_details_id')->all();


    if((!empty($semester_details)) || (!empty($program_details))  || (!empty($courses_details)))
    {
      return \Response::json(
        [
          'status' => 'true',
          'semester_details'=>$semester_details,
          'program_details'=>$program_details,
          'courses_details'=>$courses_details
        ]
      );
    }
    else
    {
      return \Response::json(
        [
          'status' => 'error'
        ]
      );
    }
  }

  public function bulkEdit_schedule_student(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Schedule').' '.__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['schedule_student', $user->bulk_import_header_id]);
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


        $this->data['semester_details'] = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
        ->select('p.program_id', 'p.name as semester')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'c.program_id')
        //->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('p.program_id')
        ->get();

        $this->data['program_details'] = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
        ->select('up.university_program_id', 'up.name as program')
        ->join('courses as c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        //->where('esd.examination_schedule_id', $schedule_id)
        ->groupBy('up.university_program_id')
        ->get();


        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();
       

        //  $holy_day_type = DB::table('adm_mst_holy_day_type as t1')
        // ->select('t1.name')
        // ->where('t1.client_id',Auth::User()->client_id)
        // ->where('t1.is_active','y')
        // ->get();

        // $this->data['holy_day_type'] = $holy_day_type;


        $this->data['title'] = $this->data['row']->c2;
        $this->data['parent_title'] = __('adminstaticword.Schedule'). ' ' . __('adminstaticword.Student');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_schedule_student',$this->data);
      }
  }

  public function exam_venue_by_course_id(Request $request ,$id)
  {
      $schedule_venue = ExamScheduleVenueModel::from('adm_tran_exam_schedule_venue as esv')
                            ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esv.examination_schedule_details_id')
                            ->join('adm_tran_venue as v','v.venue_id','esv.venue_id')
                            ->select('v.name as venue_name','esv.exam_schedule_venue_id','v.venue_id')
                            ->where('esv.examination_schedule_details_id',$id)
                            ->get();
      if((!empty($schedule_venue)))
      {
        return \Response::json(
          [
            'status' => 'true',
            'schedule_venue'=>$schedule_venue
          ]
        );
      }
      else
      {
        return \Response::json(
          [
            'status' => 'error'
          ]
        );
      }
  }
  public function foil_no_by_exam_venue_id(Request $request ,$id)
  {
      $schedule_foil = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
                            ->select('esf.foil_no as foil_no','esf.exam_schedule_foil_id')
                            ->where('esf.venue_id',$id)
                            ->groupBy('esf.exam_schedule_foil_id')
                            ->get();
      if((!empty($schedule_foil)))
      {
        return \Response::json(
          [
            'status' => 'true',
            'schedule_foil'=>$schedule_foil
          ]
        );
      }
      else
      {
        return \Response::json(
          [
            'status' => 'error'
          ]
        );
      }
  }
  public function bulkEdit_exam_attendance_upload(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['updated_by'] = Auth::id();
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Exam'). ' ' .__('adminstaticword.Attendance'). ' ' .__('adminstaticword.Upload')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['exam_attendance_upload', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
        ->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();       

         

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Exam'). ' ' .__('adminstaticword.Attendance').' '.__('adminstaticword.Upload');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(theme_admin.'.bulk_import.form_exam_attendance_upload',$this->data);
      }
  }

  public function bulkEdit_class_attendance()
  {
    $terms = Terms::where('client_id', '=' , Auth::User()->client_id);
    $terms =$terms->get(['term_id','term_serial_id','term_name','end_date','is_active','is_admission']);

    $this->data['terms'] = $terms;

    $this->data['title'] = 'Class Attendance';
    $this->data['route_list'] = route('bulkimport.index');
    $this->data['parent_title'] = __('adminstaticword.Bulk').' '.__('adminstaticword.Action');
    return view(theme_admin.'.bulk_import.form_class_attendance',$this->data);
  }

  public function get_semester_by_terms(Request $request ,$id)
  {
    $semester_details = ProgramModel::leftJoin('courses as c','c.program_id','adm_mst_program.program_id')                               
                                ->where('adm_mst_program.client_id', '=' , Auth::User()->client_id);
                                if($id!='')
                                {
                                  $semester_details = $semester_details->where('c.term_id',$id);
                                }
                                $semester_details = $semester_details->select(['adm_mst_program.program_id','adm_mst_program.name as semester'])
                                ->groupBy('adm_mst_program.program_id')->get();


      if((!empty($semester_details)))
      {
        return \Response::json(
          [
            'status' => 'true',
            'semester_details'=>$semester_details
          ]
        );
      }
      else
      {
        return \Response::json(
          [
            'status' => 'error'
          ]
        );
      }
  }




  public function blukImportStudentCourse(Request $request) 
  {
    dd(111);
        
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
            'c11' => 'Section',
            'c12' => 'Identification Number',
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
      elseif($slug == 'programs_bulk_data_modify')
      {
         $field_name = array(
            'c1' => 'Department',
            'c2' => 'Program Name',
            'c3' => 'Level of Study',
            'c4' => 'Degree Type',
            'c5' => 'Code',
            'c6' => 'Duration',
            'c7' => 'Description',
            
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
      elseif($slug == 'course_master_bulk_data_modify')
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
      elseif($slug == 'student_signature')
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
      elseif(($slug == 'gender'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'gender_bulk_data_modify'))
      {
          $field_name = array(
            'c1' => 'Name',
            'c2' => 'Erp Id'
          );
      }
      elseif(($slug == 'examination'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'examination_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_difficulty'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_difficulty_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_categories'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'question_categories_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'grading_scheme'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'grading_scheme_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'course_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id',
        );
      }
      elseif(($slug == 'degree_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'degree_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'award'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'award_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'holiday_type'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'holiday_type_bulk_data_modify'))
      {
        $field_name = array(
          'c1' => 'Name',
          'c2' => 'Erp Id'
        );
      }
      elseif(($slug == 'exam_routine'))
      {
        $field_name = array(
          'c5' => 'Start Date',
          'c6' => 'Start Time',
          'c7' => 'Duration',
        );
      }
    return $field_name;
  }

  public function showimportlogdata(Request $request,$slug, $id)
  {
  
    if($request->ajax()) 
    {
        
      try 
      {
      

        if($slug== 'course_master' || $slug == 'active_course' || $slug=='holiday' || $slug=='question' || $slug=='program' || $slug=='exam_attendance_upload' || $slug=='schedule_student' || $slug=='exam_attendance_upload' || $slug=='course_student' || $slug=='student_register' || $slug=='course_criteria' || $slug=='student_profile_data')
        {
          $rs = BulkImportDetailsModel::from('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          })
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')

          ->select('t1.bulk_import_details_id','t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c10',DB::raw("count(t3.bulk_import_details_id) as cntstatus"),'t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.bulk_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.bulk_import_details_id')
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
              line-height: 18px;" id="dropdownLabelOne'.$row->bulk_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->bulk_import_details_id.'">'.$error.'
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
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'course_master')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'active_course')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_active_course', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_holiday', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'exam_attendance_upload')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_exam_attendance_upload', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'schedule_student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_schedule_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_register')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student_register', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'course_criteria')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_criteria', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_profile_image')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_profile_image", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_profile_image').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student_signature')
            {
              $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("bulkimport.bulkEdit_student_signature", $row->bulk_import_details_id).'" data-title="'.__('adminstaticword.ShowFilesstudent_signature').'"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 


        }

        else
        {


          $rs = BulkImportDetailsModel::from('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          }) 


          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')



          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.bulk_import_details_id) as cntstatus"),'t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c7','t1.c8','t1.c4','t2.module_name as slug',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.bulk_import_header_id',$id)
          ->where('t1.is_active','n')
          
          ->groupBy('t1.bulk_import_details_id')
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
              line-height: 18px;" id="dropdownLabelOne'.$row->bulk_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>

                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->bulk_import_details_id.'">'.$error.'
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
              $btn.= '<a href="'.route('bulkimport.bulkedit_staff', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'teacher')
            {
              $btn.= '<a href="'.route('bulkimport.bulkedit_teacher', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'program')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
      $this->data['route_list'] = route('bulkimport.showimportlogdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      $this->data['bulk_import_header_id'] = $id;
      $this->data['slug'] = $slug;
      if($slug=='program')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_program',$this->data);
      }
      else if($slug== 'course_master')
      {
        $this->data['title'] = __('adminstaticword.course_master');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_course_master',$this->data);
      }
      else if($slug== 'active_course')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_active_course',$this->data);
      } 
      else if($slug== 'holiday')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_holiday',$this->data);
      } 
      else if($slug== 'question')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_question',$this->data);
      }
      else if($slug== 'exam_attendance_upload')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_exam_attendance_upload',$this->data);
      }
      else if($slug== 'schedule_student')
      {
        return view(theme_admin.'.bulk_import.showuploadedData_schedule_student_upload',$this->data);
      }
      else if($slug== 'course_student')
      {
        $this->data['title'] = __('adminstaticword.course_student');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_course_student_upload',$this->data);
      }

      else if($slug== 'student_register')
      {
        $this->data['title'] = __('adminstaticword.register').' '.__('adminstaticword.student');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_register_student_upload',$this->data);
      }
      elseif($slug=='course_criteria')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_course_criteria',$this->data);
      }
      elseif($slug=='student_profile_data')
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_student_profile_data',$this->data);
      }
      elseif($slug=='gender')
      {
        $this->data['title'] = __('adminstaticword.gender');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_gender',$this->data);
      }
      elseif($slug=='gender_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.gender_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_gender_bulk_data_modify',$this->data);
      }
      elseif($slug=='examination')
      {
        $this->data['title'] = __('adminstaticword.examination');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_examination',$this->data);
      }
      elseif($slug=='examination_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.examination_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_examination_bulk_data_modify',$this->data);
      }
      elseif($slug=='question_difficulty')
      {
        $this->data['title'] = __('adminstaticword.question_difficulty');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_question_difficulty',$this->data);
      }
      elseif($slug=='question_difficulty_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.question_difficulty_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_question_difficulty_bulk_data_modify',$this->data);
      }
      elseif($slug=='question_categories')
      {
        $this->data['title'] = __('adminstaticword.question_categories');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_question_categories',$this->data);
      }
      elseif($slug=='question_categories_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.question_difficulty_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_question_categories_bulk_data_modify',$this->data);
      }
      elseif($slug=='rfid')
      {
        $this->data['title'] = __('adminstaticword.Rfid_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_rfid',$this->data);
      }
      elseif($slug=='programs_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.programs_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_program_bulk_data_modify',$this->data);
      }
      elseif($slug=='course_master_bulk_data_modify')
      {
        $this->data['title'] = __('adminstaticword.course_master_bulk_data_modify');
        return view(theme_admin.'.bulk_import.log.showuploadedData_log_course_master_bulk_data_modify',$this->data);
      }
      else
      {
        return view(theme_admin.'.bulk_import.log.showuploadedData_log',$this->data);
      } 
      
    }
    
  }



  public function bulkImportQuestionFromCourse(Request $request, $course_id){  
      
      $client_id = Auth::User()->client_id;
      $course = Course::find($course_id);
      $this->data['course'] = $course;
      $this->data['question_difficulty_option'] = QuestionDifficultyModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();
      $this->data['question_type_option'] = QuestionTypeLabel::where('is_active','y')->whereNotIn('question_type_id',[3,4,8])->where('client_id',Auth::User()->client_id)->select('name','question_type_label_id as question_type_id')->get();

      $this->data['course_list'] = Course::getClientCourse(); //getInfo();
      $this->data['program_list'] = ProgramModel::getClientProgram();      
      $this->data['slug'] = 'question';

      //dd($this->data['course_list']);

      $formHtml = view(theme_admin.'.bulk_import.import-question-course', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question')]);

    }

    public function getCourseByProgramBulkImport(Request $request)
    {
        $university_program_id = $request['university_program_id'];
        $term_id = $request['program_term_id'];


        $sql = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc');
        $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
        $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');

        $sql = $sql->Join('adm_trn_term as t', function($join){
          $join->on('t.term_id', 'c.term_id')
          ->where('t.is_active','y');
        });
        
        $sql = $sql->where('upc.university_program_id', $university_program_id);
        $sql = $sql->where('upc.client_id', Auth::User()->client_id);
        //$sql = $sql->select('mc.course_name','c.id as course_id');
       //return $result = $sql->get();

        if($term_id)
        {
            $sql = $sql->where('c.term_id',$term_id);
        }

        $sql = $sql->pluck('mc.course_name','c.id as course_id');
        $result = $sql->all();

       return response()->json($result);
    }

    public function CourseCriteriaList(Request $request)
    {
      if($request->isMethod('post'))
      {
        $request_data = $request->All();
        //echo "<pre>";print_r($request_data);echo "</pre>";dd();

        $university_program_id = $request->university_program_id;
        $program_id = $request->program_id;
        $no_of_optional_subjects = $request->no_of_optional_subjects;
        $no_of_compulsory_subjects = $request->no_of_compulsory_subjects;
        if(isset($university_program_id))
        {
          foreach($university_program_id as $key => $val)
          {
          //  if(isset($no_of_optional_subjects[$key]) || isset($no_of_compulsory_subjects[$key]))
         //   {

              $select_course_criteria = CourseCriteriaModel::from('adm_tran_course_criteria as cc')
              ->where('cc.university_program_id',$val)
              ->where('cc.program_id',$program_id[$key])
              ->first();

              if(isset($select_course_criteria) && ($select_course_criteria !== null))
              {
                  $update_id = CourseCriteriaModel::where('university_program_id',$val)
                  ->where('program_id',$program_id[$key])
                  ->update(
                    [
                      'number_of_core_course'=>$no_of_optional_subjects[$key],
                      'number_of_elective_course'=>$no_of_compulsory_subjects[$key],
                      'client_id'=>Auth::user()->client_id,
                      'created_by'=>Auth::User()->id
                    ]
                  );
              }
              else
              {
                if(isset($no_of_optional_subjects[$key]) || isset($no_of_compulsory_subjects[$key]))
                {
                $saveData=array(
                  "university_program_id"=>$val,
                  "program_id"=>$program_id[$key],
                  "number_of_core_course"=>$no_of_optional_subjects[$key],
                  "number_of_elective_course"=>$no_of_compulsory_subjects[$key],
                  "client_id"=>Auth::user()->client_id,
                  "created_by"=>Auth::User()->id
                  );
                  $update_id = CourseCriteriaModel::insert($saveData);
                }
              }

          //    }
          }
        }
        return redirect(Route('bulkimport.CourseCriteriaList'));
      }

      $dynamicArray = array();
      for($i = 1; $i <= 30; $i++){
        $dynamicArray[] = $i;
      }

      $this->data[] = '';

      $results = UniversityProgramModel::from('adm_mst_university_program as up')
      ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->select(
          'up.university_program_id',
          'p.program_id',
          'up.name',
          'p.name as semester_name'
      )
      ->where('up.is_active', 'y')
      ->groupBy('up.university_program_id', 'upcs.program_id')
      ->orderBy('up.university_program_id')
      ->orderBy('upcs.program_id')
      ->get()
      ->map(function ($t1) {
          $cc = CourseCriteriaModel::from('adm_tran_course_criteria as cc')
              ->select('cc.number_of_core_course', 'cc.number_of_elective_course')
              ->where('cc.university_program_id', $t1->university_program_id)
              ->where('cc.program_id', $t1->program_id)
              ->first();

          return (object) array_merge((array) $t1, (array) $cc);
      });

      $this->data['data'] = $results;
      $this->data['dynamicArray'] = $dynamicArray;
                  // echo "<pre>";
                  // print_r($results);
                  // echo "</pre>";dd();

      return view(theme_admin.'.bulk_import.course_criteria_list',$this->data);
    }

    public function profileImageUpload(Request $request, $slug)
    {
      $this->data['slug'] = $slug;

      if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
          'file' => 'required|file|mimes:zip|max:51200', // 50MB max
        ]);

        $validator->after(function ($validator) use ($request) {
          if ($request->hasFile('file')) {
              $file = $request->file('file');
              $zip = new ZipArchive;

              if ($zip->open($file) === TRUE) {
                  for ($i = 0; $i < $zip->numFiles; $i++) {
                      $stat = $zip->statIndex($i);
                      $sizeInMB = $stat['size'] / 1024 / 1024;
                      if ($sizeInMB > 2) {
                          $validator->errors()->add('file', 'Each file inside the ZIP must be less than 2MB.');
                          break;
                      }
                  }
                  $zip->close();
              } else {
                  $validator->errors()->add('file', 'Invalid ZIP file.');
              }
          }
        });

        if ($validator->fails()) {
          if($request->ajax())
          {
            return response()->json([
              'errors' => $validator->errors()->all()
            ]);
          }
          else
          {
            return redirect()->back()->withErrors($validator)->withInput();
          }
        }

        $file = $request->file('file');
        
        $result = ImageHelper::extractImages($file);

        if (!$result) {
          return response()->json(['error' => 'Failed to extract images.'], 500);
        }

        // Insert bulk import header record
        $header = BulkImportHeader::create([
            'module_name' => $slug,
            'file_name'   => $result['zip_filename'],
            'status'      => 3,
            'created_by'  => Auth::user()->id,
            'client_id'   => Auth::user()->client_id,
        ]);

        $headerID = $header->bulk_import_header_id;

        // Insert each extracted file into the bulk import header details
        foreach ($result['extracted_files'] as $file) {
          BulkImportDetail::create([
            'bulk_import_header_id' => $headerID,
            'c1' => $file['filename_without_ext'],
            'c2' => $file['filename_with_ext'],
            'created_by' => Auth::user()->id,
          ]);
        }
        

        DB::select('call bulkUploadFromValidation(0, ?)', [$headerID]);

        $rand_number_is_unique = rand();

        $update_id = BulkImportDetailsModel::where('bulk_import_header_id',$headerID)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);

        $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);

        $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);

        
        $details_data = BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->first();

        if(is_null($details_data)){


          return response()->json([
                  'error' => "Your Excel file did not upload successfully. Please review the file to ensure compatibility with our system. It's possible that the data format or content within the Excel file is not supported"
                ]);
        }

        return response()->json([
          'success' => 'ZIP file uploaded successfully.',
          'redirect_url' => route('bulkimport.showimportdata',['student_profile_image', $headerID])
        ]);
      
      }
      return view(theme_admin . '.bulk_import.profile_image_upload1', $this->data);
    }

    public function bulkEdit_student_profile_image(Request $request, $id)
    {
      if ($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();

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

          $headerID = $user->bulk_import_header_id ?? null;
          $slug = 'student_profile_image';

          if (!$headerID) {
            return back()->with('error', 'Missing header ID.');
          }

          $rand_number_is_unique = rand();

          BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->update(['updated_by' => Auth::id(), 'rand_upload_lock' => $rand_number_is_unique]);

          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug, $rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug, $rand_number_is_unique);

          $details_data = BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->first();

          if (is_null($details_data)) {
            return response()->json([
              'error' => "Your file did not upload successfully. Please review the file to ensure compatibility with our system.",
            ]);
          }

          return redirect()->route('bulkimport.showimportdata', [$slug, $user->bulk_import_header_id]);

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

          $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id', $id)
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

        $this->data['user_image'] = User::select('user_img')->where('identification_number', $this->data['row']->c1)->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id', $this->data['row']->bulk_import_header_id)->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.ShowFilesstudent_profile_image');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;

        $formHtml = view(theme_admin . '.bulk_import.form_student_profile_image', $this->data)->render();
        return \Response::json([
          'html' => $formHtml,
          'action' => route('bulkimport.bulkEdit_student_profile_image', $id)
        ]);
      }
    }

    
    public function student_profile_image_delete(Request $request, $bulk_import_details_id)
    {
      if ($request->ajax()) {
        DB::beginTransaction();
        try {
          $data = Bulkimportdetail::findOrFail($bulk_import_details_id);

          $data->delete();
          DB::commit();

          $response = [
            'status' => 'true',
            'success' => trans('flash.Deleted', ['module' => __('adminstaticword.Image')]),
            'success_details' => trans('flash.DeletedSuccessfully', ['title'=>'image'])
          ];

          return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
              'status' => false,
              'error' => 'Something went wrong. Please try again.'
            ], 500);
        }
      } else {
          return response()->json([
            'status' => false,
            'error' => 'Invalid request type.'
          ], 400);
      }
    }

    public function studentSignatureUpload(Request $request, $slug)
    {
      $this->data['slug'] = $slug;

      if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
          'file' => 'required|file|mimes:zip|max:51200', // 50MB max
        ]);

        $validator->after(function ($validator) use ($request) {
          if ($request->hasFile('file')) {
              $file = $request->file('file');
              $zip = new ZipArchive;

              if ($zip->open($file) === TRUE) {
                  for ($i = 0; $i < $zip->numFiles; $i++) {
                      $stat = $zip->statIndex($i);
                      $sizeInMB = $stat['size'] / 1024 / 1024;
                      if ($sizeInMB > 2) {
                          $validator->errors()->add('file', 'Each file inside the ZIP must be less than 2MB.');
                          break;
                      }
                  }
                  $zip->close();
              } else {
                  $validator->errors()->add('file', 'Invalid ZIP file.');
              }
          }
        });

        if ($validator->fails()) {
          if($request->ajax())
          {
            return response()->json([
              'errors' => $validator->errors()->all()
            ]);
          }
          else
          {
            return redirect()->back()->withErrors($validator)->withInput();
          }
        }

        $file = $request->file('file');
        
        $result = ImageHelper::extractImages($file);

        if (!$result) {
          return response()->json(['error' => 'Failed to extract images.'], 500);
        }

        // Insert bulk import header record
        $header = BulkImportHeader::create([
            'module_name' => $slug,
            'file_name'   => $result['zip_filename'],
            'status'      => 3,
            'created_by'  => Auth::user()->id,
            'client_id'   => Auth::user()->client_id,
        ]);

        $headerID = $header->bulk_import_header_id;

        // Insert each extracted file into the bulk import header details
        foreach ($result['extracted_files'] as $file) {
          BulkImportDetail::create([
            'bulk_import_header_id' => $headerID,
            'c1' => $file['filename_without_ext'],
            'c2' => $file['filename_with_ext'],
            'created_by' => Auth::user()->id,
          ]);
        }
        

        DB::select('call bulkUploadFromValidation(0, ?)', [$headerID]);

        $rand_number_is_unique = rand();

        $update_id = BulkImportDetailsModel::where('bulk_import_header_id',$headerID)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);

        $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);

        $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);

        
        $details_data = BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->first();

        if(is_null($details_data)){
          return response()->json([
            'error' => "Your Excel file did not upload successfully. Please review the file to ensure compatibility with our system. It's possible that the data format or content within the Excel file is not supported"
          ]);
        }

        return response()->json([
          'success' => 'ZIP file uploaded successfully.',
          'redirect_url' => route('bulkimport.showimportdata',['student_signature', $headerID])
        ]);
      
      }
      return view(theme_admin . '.bulk_import.student_signature_upload', $this->data);
    }

    public function bulkEdit_student_signature_data(Request $request, $id)
    {
      if ($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();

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

          Session::flash('success', trans('flash.Updated', ['module' => __('adminstaticword.ShowFilesstudent_signature')]));
          Session::flash('success_details', trans('flash.UpdatedSuccessfully', ['title' => $request->c1]));

          $headerID = $user->bulk_import_header_id ?? null;
          $slug = 'student_signature';

          if (!$headerID) {
            return back()->with('error', 'Missing header ID.');
          }

          $rand_number_is_unique = rand();

          BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->update(['updated_by' => Auth::id(), 'rand_upload_lock' => $rand_number_is_unique]);

          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug, $rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug, $rand_number_is_unique);

          $details_data = BulkImportDetailsModel::where('bulk_import_header_id', $headerID)->first();

          if (is_null($details_data)) {
            return response()->json([
              'error' => "Your file did not upload successfully. Please review the file to ensure compatibility with our system.",
            ]);
          }

          return redirect()->route('bulkimport.showimportdata', [$slug, $user->bulk_import_header_id]);

          } catch (\Exception $e) {
              DB::rollBack();
              Log::error('Error in bulkEdit_student_signature: ' . $e->getMessage(), [
                  'line' => $e->getLine(),
                  'file' => $e->getFile(),
                  'trace' => $e->getTraceAsString(),
              ]);
              return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
          }

      } else {

          $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id', $id)
            ->first();

          $this->data['student_signature'] = NULL; 
          if(isset($this->data['row']->c2)) {
            $filename = $this->data['row']->c2;
            $path = storage_path("app/temp/{$filename}");
            if(file_exists($path)) {
              $file = file_get_contents($path);
              $type = pathinfo($path, PATHINFO_EXTENSION);
              $this->data['student_signature'] = 'data:image/' . $type . ';base64,' . base64_encode($file);
            }
          }

        if (!$this->data['row']) {
          return response()->json(['error' => 'Data not found.']);
        }

        $this->data['signature_img'] = User::select('signature_img')->where('identification_number', $this->data['row']->c1)->first();

        $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id', $this->data['row']->bulk_import_header_id)->first();

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.ShowFilesstudent_signature');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;

        $formHtml = view(theme_admin . '.bulk_import.form_student_signature_data', $this->data)->render();
        return \Response::json([
          'html' => $formHtml,
          'action' => route('bulkimport.bulkEdit_student_signature_data', $id)
        ]);
      }
    }

    public function student_signature_data_delete(Request $request, $bulk_import_details_id)
    {
      if ($request->ajax()) {
        DB::beginTransaction();
        try {
          $data = Bulkimportdetail::findOrFail($bulk_import_details_id);

          $data->delete();
          DB::commit();

          $response = [
            'status' => 'true',
            'success' => trans('flash.Deleted', ['module' => __('adminstaticword.Signature')]),
            'success_details' => trans('flash.DeletedSuccessfully', ['title'=>'signature'])
          ];

          return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
              'status' => false,
              'error' => 'Something went wrong. Please try again.'
            ], 500);
        }
      } else {
          return response()->json([
            'status' => false,
            'error' => 'Invalid request type.'
          ], 400);
      }
    }
}