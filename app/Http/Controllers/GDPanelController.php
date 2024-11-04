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

class GDPanelController extends Controller
{
  public function index(Request $request, $rapa_schedule_details_id = null)
  {
    $this->data['rapa_schedule_details_id'] = $rapa_schedule_details_id;
    return view(view_admin . '.testGuard.group_discussions.panel_index', $this->data);
    
  }

  public function create(Request $request, $rapa_schedule_details_id = null)
  {
    $this->data['rapa_schedule_details_id'] = $rapa_schedule_details_id;
    
    if(Auth::User()->client_id == 29) {
        $this->data['teachers'] = User::getUser(Auth::User()->client_id);
    } else {
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    }

    $examConfiguration = DB::table('adm_mst_examination_configuration')
        ->where('examination_configuration_id', $rapa_schedule_details_id)
        ->first();

    if (!$examConfiguration) {
        return redirect()->back()->withErrors(['error' => 'Invalid configuration ID']);
    }

    $exam_configuration_id = $examConfiguration->examination_configuration_id;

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
            ];

            $examId = ExaminationModel::insertGetId($examData);

            foreach ($request->teacher_id as $teacherId) {
                        DB::table('adm_tran_assign_exam_teacher')->insert([
                            'examination_id' => $examId,
                            'teacher_id' => $teacherId,
                            'client_id' => Auth::user()->client_id,
                            'created_by' => Auth::user()->id,
                            'created_at' => now(),
                        ]);
                    }

            $timeData = [
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
              'created_at' => now(),
              'start_on' => $request->input('start_on'),
              'end_at' => $request->input('end_at'),
            ];

            $timeId = RapaScheduleExamTime::insertGetId($timeData);

            DB::commit();

            
            return response()->json([
                'status' => 'true',
                'success' => 'Panel added successfully',
                'redirect_url' => route('testGuard.gd.panel', ['rapa_schedule_details_id' => $rapa_schedule_details_id]),
                'panel_name' => $panelName,
            ]);
        } catch (\Throwable $e) {
          // dd($e);
            DB::rollback();
            \Log::error('Error in addPanel method: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while adding the panel.']);
        }
    }

    return view(view_admin . '.testGuard.group_discussions.panel_create', $this->data);
  }

}