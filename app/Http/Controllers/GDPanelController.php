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
use App\RubricModel;
use App\RapaScheduleExamTime;
use App\Models\RapaScheduleDetails;
use App\Models\ActivityLog;
class GDPanelController extends Controller
{
  public function index(Request $request, $ra_scdtls_id = null)
  {
    $this->data['ra_scdtls_id'] = $ra_scdtls_id;
    $scheduleDetails = DB::table('adm_tran_rapa_schedule_details as sd')
                         ->join('adm_mst_examination_configuration as ec','ec.rapa_schedule_details_id','sd.ra_pa_schedule_details_id')
                         ->join('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id')
                         ->join('adm_tran_rapa_schedule_details_exam_time as sdet','sdet.examination_id','e.examination_id')
                         ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')
                         ->join('users as u','u.id','aet.teacher_id')
                         ->where('sd.ra_pa_schedule_details_id',$ra_scdtls_id)
                         ->select('e.examination_id','sdet.rapa_schedule_details_exam_time_id','e.name','sdet.start_on','sdet.end_at')
                         ->selectRaw('u.id,CONCAT(u.fname," ",u.lname) as teacher_name, COALESCE(u.user_img, "default123.jpg") as teacher_image')
                         ->get();
    $panels = array();                     
    
    foreach ($scheduleDetails as $item) {
      $panelKey = $item->examination_id;
      $panelCompositeKey = $item->examination_id.'-'.$item->rapa_schedule_details_exam_time_id;
      if (!isset($panels[$panelKey])) {
          $panels[$panelKey] = [
              'examination_id' => $item->examination_id,
              'name' => $item->name,
              'schedules' => [],
              'teachers' => [],
          ];
      }
      // Add schedules to the current panel
      if (!isset($panels[$panelKey]['schedules'][$panelCompositeKey])) {
        $panels[$panelKey]['schedules'][$panelCompositeKey] = [
            'start_on' => $item->start_on,
            'end_at' => $item->end_at,
        ];
    }

      // Add teacher to the teachers list for the current panel
      $panels[$panelKey]['teachers'][] = [
        'teacher_name' => $item->teacher_name,
        'teacher_image' => $item->teacher_image,
      ];
    }
    $this->data['scheduleDetails'] = $panels;

    $this->data['schedule_detaisl'] = RapaScheduleDetails::getScheduleDtls($ra_scdtls_id);

    $panelCountQuery = DB::table('adm_mst_examination_configuration as ec')
                         ->join('adm_tran_examination as e', 'e.exam_configuration_id', 'ec.examination_configuration_id')
                         ->where('ec.rapa_schedule_details_id', $ra_scdtls_id)
                         ->count('e.examination_id');

    $this->data['panel_count'] = $panelCountQuery;
    
    return view(view_admin . '.testGuard.group_discussions.panel_index', $this->data);
  }

  public function create(Request $request, $ra_scdtls_id = null)
  {
    $this->data['ra_scdtls_id'] = $ra_scdtls_id;
    
    if(Auth::User()->client_id == 29) {
        $this->data['teachers'] = User::getUser(Auth::User()->client_id);
    } else {
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    }

    $examConfiguration = DB::table('adm_mst_examination_configuration')->where('rapa_schedule_details_id', $ra_scdtls_id)->first();

    if (!$examConfiguration) {
        return redirect()->back()->withErrors(['error' => 'Invalid configuration ID']);
    }

    $exam_configuration_id = $examConfiguration->examination_configuration_id;
    $exam_method = $examConfiguration->exam_method;

    if ($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required',
            'location' => 'required',
            'start_on' => 'required',
            'end_at' => 'required',
        ]);

        if ($validator->fails()) {
            \Log::info('Validation errors:', $validator->errors()->all());
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $lastSet = DB::table('adm_tran_examination')
            ->where('exam_configuration_id', $exam_configuration_id)
            ->orderByDesc('set_name_id')
            ->first();

        $nextSetNameId = $lastSet ? $lastSet->set_name_id + 1 : 1;
        $panelName = 'Panel ' . $nextSetNameId;

        DB::beginTransaction();
        try {
            // Insert data into the examination table
            $examData = [
                'instruction' => $request->input('location'),
                'set_name_id' => $nextSetNameId,
                'name' => $panelName,
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id,
                'exam_configuration_id' => $exam_configuration_id,
                'examination_name_id' => 100,
                'exam_method' => $exam_method,
            ];

            $examId = ExaminationModel::insertGetId($examData);
            ActivityLog::create_activity_log('create', 'Exam', $examId);

            // Insert data into the exam teacher
            foreach ($request->teacher_id as $teacherId) {
              $assign_exam_teacher_id = DB::table('adm_tran_assign_exam_teacher')->insertGetId([
                  'examination_id' => $examId,
                  'teacher_id' => $teacherId,
                  'client_id' => Auth::user()->client_id,
                  'created_by' => Auth::user()->id,
              ]);
              ActivityLog::create_activity_log('create', 'Assign Exam Teacher', $assign_exam_teacher_id);
            }

            // Insert data into the exam time
            foreach ($request->start_on as $key => $startTime) {
              $rapa_schedule_details_exam_time_id = DB::table('adm_tran_rapa_schedule_details_exam_time')->insertGetId([
                  'client_id' => Auth::user()->client_id,
                  'created_by' => Auth::user()->id,
                  'start_on' => Carbon::parse($startTime),
                  'end_at' => Carbon::parse($request->end_at[$key]),
                  'examination_id' => $examId,
            ]);
            ActivityLog::create_activity_log('create', 'RPA Schwdule Details Exam Time', $rapa_schedule_details_exam_time_id);
          }
          
            DB::commit();
            
            return response()->json([
                'status' => 'true',
                'success' => 'Panel added successfully',
                'redirect_url' => route('testGuard.gd.panel', ['ra_scdtls_id' => $ra_scdtls_id]),
                'panel_name' => $panelName,
            ]);
        } catch (\Throwable $e) {
          dd($e);
            DB::rollback();
            \Log::error('Error in addPanel method: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while adding the panel.']);
        }
    }

    $lastSet = DB::table('adm_tran_examination')
              ->where('exam_configuration_id', $exam_configuration_id)
              ->orderByDesc('set_name_id')
              ->first();

          $nextSetNameId = $lastSet ? $lastSet->set_name_id + 1 : 1;
          $this->data['panelName'] = 'Panel ' . $nextSetNameId;
    $this->data['previousUrl'] = $request->headers->get('referer');

    return view(view_admin . '.testGuard.group_discussions.panel_create', $this->data);
  }

  public function editpanel(Request $request, $ra_scdtls_id = null, $examination_id = null)
  {
    $this->data['previousUrl'] = $request->headers->get('referer');

      $this->data['ra_scdtls_id'] = $ra_scdtls_id;
      $this->data['examination_id'] = $examination_id;

      if(Auth::User()->client_id == 29) {
          $this->data['teachers'] = User::getUser(Auth::User()->client_id);
      } else {
          $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      }

      $examConfiguration = DB::table('adm_mst_examination_configuration')
          ->where('examination_configuration_id', $ra_scdtls_id)
          ->first();

      if (!$examConfiguration) {
          return redirect()->back()->withErrors(['error' => 'Invalid configuration ID']);
      }

      $examMethod = $examConfiguration->exam_method;

      $exam = ExaminationModel::find($examination_id);
      if ($exam) {
          $panelName = $exam->name;
      } else {
          return redirect()->back()->withErrors(['error' => 'Examination not found']);
      }

      $assignedTeachers = DB::table('adm_tran_assign_exam_teacher')
          ->where('examination_id', $examination_id)
          ->pluck('teacher_id')->toArray();

      $timeData = RapaScheduleExamTime::where('examination_id', $examination_id)->get();

      if ($request->ajax()) {
          $validator = Validator::make($request->all(), [
              'teacher_id' => 'required',
              'location' => 'required',
              'start_on' => 'required',
              'end_at' => 'required',
          ]);

          if ($validator->fails()) {
              \Log::info('Validation errors:', $validator->errors()->all());
              return response()->json(['errors' => $validator->errors()->all()]);
          }

          DB::beginTransaction();
          try {
              $examData = [
                  'instruction' => $request->input('location'),
                  'updated_by' => Auth::user()->id,
                  'client_id' => Auth::user()->client_id,
                  'exam_method' => $examMethod,
              ];

              ExaminationModel::where('examination_id', $examination_id)->update($examData);
              ActivityLog::create_activity_log('update', 'Exam', $examination_id);

              // Update teacher assignments
              DB::table('adm_tran_assign_exam_teacher')
                  ->where('examination_id', $examination_id)
                  ->delete();

                ActivityLog::create_activity_log('delete', 'Assign Exam Teacher', '-100');


              foreach ($request->teacher_id as $teacherId) {
                $assign_exam_teacher_id = DB::table('adm_tran_assign_exam_teacher')->insertGetId([
                      'examination_id' => $examination_id,
                      'teacher_id' => $teacherId,
                      'client_id' => Auth::user()->client_id,
                      'updated_by' => Auth::user()->id,
                      'updated_at' => now(),
                  ]);
                  ActivityLog::create_activity_log('create', 'Assign Exam Teacher', $assign_exam_teacher_id);
              }

              // Update exam times
              DB::table('adm_tran_rapa_schedule_details_exam_time')
                  ->where('examination_id', $examination_id)
                  ->delete();

            ActivityLog::create_activity_log('delete', 'RPA Schedule Details Exam Time', '-100');

              foreach ($request->start_on as $key => $startTime) {
                $rapa_schedule_details_exam_time_id =  DB::table('adm_tran_rapa_schedule_details_exam_time')->insertGetId([
                      'client_id' => Auth::user()->client_id,
                      'updated_by' => Auth::user()->id,
                      'updated_at' => now(),
                      'start_on' => Carbon::parse($startTime),
                      'end_at' => Carbon::parse($request->end_at[$key]),
                      'examination_id' => $examination_id,
                  ]);
                  ActivityLog::create_activity_log('create', 'RPA Schedule Details Exam Time', $rapa_schedule_details_exam_time_id);
              }

              DB::commit();

              return response()->json([
                  'status' => 'true',
                  'success' => 'Panel updated successfully',
                  'redirect_url' => route('testGuard.gd.panel', ['ra_scdtls_id' => $ra_scdtls_id]),
                  'panel_name' => $panelName,
              ]);
          } catch (\Throwable $e) {
              DB::rollback();
              \Log::error('Error in editPanel method: ' . $e->getMessage());
              return response()->json(['error' => 'An error occurred while updating the panel.']);
          }
      }

      $this->data['exam'] = $exam;
      $this->data['assignedTeachers'] = $assignedTeachers;
      $this->data['timeData'] = $timeData;
      $this->data['panelName'] = $panelName;
      $this->data['examMethod'] = $examMethod;

      return view(view_admin . '.testGuard.group_discussions.edit_panel', $this->data);
  }


  public function deletePanel(Request $request, $ra_scdtls_id = null, $examination_id = null)
  {
      DB::beginTransaction();

      try {          
          ExaminationModel::where('examination_id', $examination_id)->delete();
          ActivityLog::create_activity_log('delete', 'Exam', $examination_id);

          DB::commit();

          return response()->json([
              'status' => 'true',
              'success' => trans('flash.Deleted', ['module' => 'Panel']),
              'redirect_url' => route('testGuard.gd.panel', ['ra_scdtls_id' => $ra_scdtls_id]),
              'success_details' => trans('flash.DeletedSuccessfully', ['title' => 'Panel'])
 
            ]);
      } catch (\Throwable $e) {
          DB::rollback();
          \Log::error('Error in deletePanel method: ' . $e->getMessage());
          return response()->json(['error' => 'An error occurred while deleting the panel.']);
      }
  }

}