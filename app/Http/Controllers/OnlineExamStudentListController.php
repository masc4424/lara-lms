<?php

namespace App\Http\Controllers;


use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;

use App\ChapterModel;
use App\ModuleModel;
use App\SubjectModel;
use App\TopicModel;
use App\QuestionDifficultyModel;
use App\QuestionTypeModel;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\MatchingOptionModel;
use App\ParagraphContainModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\QuestionPaperMasterModel;
use App\Batch;
use App\User;

use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use Carbon\Carbon;
use App\SectionModel;
use App\OfflineQuestionLebel;
use App\OfflineQuestionSerial;

use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\ClientRoleModel;
use App\RoleModel;
use App\AcademicStructModel;
use App\StudentExaminationModel;
use App\ProctoringActionValueModel;
use App\ProctoringResponseValueModel;
use App\CommonModel;
use App\RapaScheduleDetailModel;

use App\Mail\StudentViewSolutionOnboard;
use Illuminate\Support\Facades\Mail;

use App\ClientModel;

use App\Exports\OnlineExamStudentExport;

class OnlineExamStudentListController extends Controller
{

  public function assignStudentList(Request $request, $ra_pa_schedule_details_id)
  {
    $scheduleDetail = RapaScheduleDetailModel::find($ra_pa_schedule_details_id);

    if ($request->ajax()) {
        try {            
            $users = User::where('client_id', Auth::User()->client_id)
                ->select('id', 'fname', 'email', 'identification_number');
            
            return DataTables::of($users)
                ->addIndexColumn()
                ->rawColumns([])
                ->make(true);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    } else {
        $this->data['is_new'] = AssignExamStudentModel::where('examination_id', $ra_pa_schedule_details_id)->count() ? 'assign' : 'new';
        $this->data['course_list'] = ExaminationModel::all();
        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
        if(!empty($parentChildAccount))
        {
          $section_list = $section_list->where(function($con) use($parentChildAccount){
          $con->whereIn('academic_struct_id',$parentChildAccount)
          ->orWhereNull('academic_struct_id');
          });
        }
        $section_list = $section_list->get();
        $this->data['sections'] = $section_list;

        return view(view_admin . '.testGuard.exam_series.student_list', $this->data);
    }
  }

  public function bulk_upload_by_section(Request $request) 
  {
    $formHtml = view(view_admin.'.testGuard.exam_series.bulk-assign-student-new-course-form')->render();
		return \Response::json(['html'=>$formHtml,'action' => route('rapa.onlineexam.bulk_upload_by_section')]);
  }

  public function getexporturl()
  {

  
    $slug=$_REQUEST['slug'];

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
    else if($slug== 'question')
    {
      $question_type_id=$_REQUEST['question_type_id'];
      $blukexport=route('blukexport.export',[$slug,$question_type_id]);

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
      $blukexport=route('blukexport.export',[$slug,$role]);
      $blukexport = $blukexport . '/?academic_group_id='.$academic_group_id.'&academic_struct_id='.$academic_struct_id;
    }

    
    echo $blukexport;
    die;
  }

  public function export()
  {
 
      ob_end_clean(); 
      ob_start();
  
      $file_name="student_".rand()."--.xlsx";
      DB::table('adm_mst_system_dowload_gn_file');
      return Excel::download(new OnlineExamStudentExport, $file_name);
  }
}