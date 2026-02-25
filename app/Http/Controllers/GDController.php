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
use App\Models\RapaScheduleDetails;
use App\Models\ActivityLog;
class GDController extends Controller
{
  public function create(Request $request, $ra_schedule_id = null, $ra_scdtls_id = null, $type = null)
  {
    $this->data['ra_schedule_id'] = $ra_schedule_id;
    $this->data['ra_scdtls_id'] = $ra_scdtls_id;
    $this->data['type'] = $type;
    $schedule_detaisl = RapaScheduleDetails::getScheduleDtls($ra_scdtls_id);

    if ($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'name' => 'required',
          'total_marks' => 'required|numeric',
          'duration' => 'required|numeric',
          'break_between_pls_gd' => 'required|numeric',
          'no_student_in_gd' => 'required|numeric',
      ]);

      if (ExaminationConfigurationModel::where('client_id', Auth::user()->client_id)
          ->where('configuration_name', 'like', '%' . $request->name . '%')->exists()) {
          $validator->after(function ($validator) {
              $validator->errors()->add('name', 'Name already exists');
          });
      }

      if ($validator->fails()) {
          \Log::info('Validation errors:', $validator->errors()->all());
          return response()->json(['errors' => $validator->errors()->all()]);
      }

      DB::beginTransaction();
      try {
          // Exam Configuration Table Data
          $examConfigurationData = [
              'configuration_name' => $request->input('name'),
              'duration' => $request->input('duration'),
              'total_marks' => $request->input('total_marks'),
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
              'break_between_pls_gd' => $request->input('break_between_pls_gd'),
              'no_student_in_gd' => $request->input('no_student_in_gd'),
              'rapa_schedule_id' => $request->input('rapa_schedule_id'),
              'rapa_schedule_details_id' => $request->input('rapa_schedule_details_id'),
              'exam_method' => $request->input('exam_config_type', 'on'),
          ];

          // Insert exam configuration data and return insert ID
          $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);
          ActivityLog::create_activity_log('create', 'Exam Configuration', $examConfigurationId);         

          // Store Examination table data
          // $examData = [
          //   'name' => $request->input('name'),
          //   'client_id' => Auth::user()->client_id,
          //   'created_by' => Auth::user()->id,
          //   'exam_configuration_id'=>$examConfigurationId,
          // ];

          // $examId = ExaminationModel::insertGetId($examData);

          //Set exam configuration details data
          $examConfigurationDetailsData = [
            'examination_configuration_id'=>$examConfigurationId,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
          
          //Insert exam configuration details data and return insert id
          $examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
          ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationId);         
        
          DB::commit();
          return \Response::json(['redirect_url' => Route('testGuard.gd.rubric', ['rapa_schedule_details_id' => $ra_scdtls_id]), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'GD']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->input('name')])]);        } catch (\Throwable $e) {
          DB::rollback();
          \Log::error('Error in create method: ' . $e->getMessage());
          return response()->json(['error' => 'An error occurred while creating exam configuration.']);
      }
    } else {
        return view(view_admin . '.testGuard.group_discussions.gd_form', [
          'ra_schedule_id' => $ra_schedule_id,
          'ra_scdtls_id' => $ra_scdtls_id,
          'type' => $type,
          'schedule_detaisl' => $schedule_detaisl
        ]);
    }
  }

  public function edit(Request $request, $ra_schedule_id = null, $ra_scdtls_id = null, $exam_config_id = null, $type = null)
  {
      $this->data['ra_schedule_id'] = $ra_schedule_id;
      $this->data['ra_scdtls_id'] = $ra_scdtls_id;
      $this->data['exam_config_id'] = $exam_config_id;
      $this->data['type'] = $type;
      $schedule_detaisl = RapaScheduleDetails::getScheduleDtls($ra_scdtls_id);

      if ($request->ajax()) {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'total_marks' => 'required|numeric',
            'duration' => 'required|numeric',
            'break_between_pls_gd' => 'required|numeric',
            'no_student_in_gd' => 'required|numeric',
        ]);

        // Check for name uniqueness (except for the current record)
        if (ExaminationConfigurationModel::where('client_id', Auth::user()->client_id)
            ->where('configuration_name', 'like', '%' . $request->name . '%')
            ->where('examination_configuration_id', '!=', $exam_config_id)
            ->exists()) {
            $validator->after(function ($validator) {
                $validator->errors()->add('name', 'Name already exists');
            });
        }

        if ($validator->fails()) {
            \Log::info('Validation errors:', $validator->errors()->all());
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        DB::beginTransaction();
          try {
            $examConfiguration = ExaminationConfigurationModel::findOrFail($exam_config_id);

            $examConfiguration->configuration_name = $request->input('name');
            $examConfiguration->duration = $request->input('duration');
            $examConfiguration->total_marks = $request->input('total_marks');
            $examConfiguration->break_between_pls_gd = $request->input('break_between_pls_gd');
            $examConfiguration->no_student_in_gd = $request->input('no_student_in_gd');
            $examConfiguration->exam_method = $request->input('exam_config_type');
            $examConfiguration->save();
            ActivityLog::create_activity_log('update', 'Exam Configuration', $exam_config_id);         

            $exam = ExaminationModel::where('exam_configuration_id', $exam_config_id)->first();
            if ($exam) {
                $exam->name = $request->input('name');
                $exam->save();
                ActivityLog::create_activity_log('update', 'Exam', $exam->examination_id);
            }


            $examConfigurationDetails = ExaminationConfigurationDetailsModel::where('examination_configuration_id', $exam_config_id)->first();
            if ($examConfigurationDetails) {
                $examConfigurationDetails->client_id = Auth::user()->client_id;
                $examConfigurationDetails->created_by = Auth::user()->id;
                $examConfigurationDetails->save();
                ActivityLog::create_activity_log('update', 'Exam', $examConfigurationDetails->examination_configuration_details_id);
            }

          DB::commit();
          return \Response::json(['redirect_url' => Route('testGuard.gd.rubric', ['rapa_schedule_details_id' => $ra_scdtls_id]), 'status' => 'true', 'success' => trans('flash.Updated', ['module' => 'GD']), 'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $request->input('name')])]);
      } catch (\Throwable $e) {
          DB::rollback();
          \Log::error('Error in edit method: ' . $e->getMessage());
          return response()->json(['error' => 'An error occurred while updating exam configuration.']);
        }
    } else {
        $exam_config_id = $exam_config_id ? ExaminationConfigurationModel::find($exam_config_id) : null;

        return view(view_admin . '.testGuard.group_discussions.gd_edit_form', [
          'ra_schedule_id' => $ra_schedule_id,
          'ra_scdtls_id' => $ra_scdtls_id,
          'exam_config_id' => $exam_config_id,
          'type' => $type,
          'schedule_detaisl' => $schedule_detaisl,
        ]);
      }
  }

  public function rubric(Request $request, $rapa_schedule_details_id)
  {
    $scheduleDetails = RapaScheduleDetailModel::where('ra_pa_schedule_details_id', $rapa_schedule_details_id)->first();

    $this->data['scheduleDetails'] = $scheduleDetails;

    $rubrics = RubricModel::where('rapa_schedule_details_id', $rapa_schedule_details_id)->get();

    $this->data['rubrics'] = $rubrics;
    $this->data['rapa_schedule_details_id'] = $rapa_schedule_details_id;
    $this->data['schedule_detaisl'] = RapaScheduleDetails::getScheduleDtls($rapa_schedule_details_id);

    return view(view_admin . '.testGuard.group_discussions.rubric', $this->data);
  }

  public function rubric_create(Request $request, $rapa_schedule_details_id)
  {
    if ($request->isMethod('post')) {
        $rules = [
            'name' => 'required',
            'points' => 'required',
            'description' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        } else {
            DB::beginTransaction();
            try {
                $rubric = new RubricModel();

                $rubric->name = $request->name;
                $rubric->points = $request->points;
                $rubric->description = $request->description;
                $rubric->is_rapa = 'y';
                $rubric->client_id = Auth::user()->id;
                $rubric->rapa_schedule_details_id = $rapa_schedule_details_id;
                $rubric->created_by = Auth::user()->id;

                $rubric->save();
                $insertId = $rubric->rubric_id;
                ActivityLog::create_activity_log('create', 'Rubric', $insertId);

                DB::commit();

                return redirect()->route('testGuard.gd.rubric', ['rapa_schedule_details_id' => $rapa_schedule_details_id])
                    ->with('success', trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.rubric')]));
            } catch (Exception $e) {
                DB::rollback();
                \Log::error('Creation error: ' . $e->getMessage());
                return response()->json(['status' => 'false', 'error' => 'An error occurred while saving.']);
            }
        }
    } else {
        $formHtml = view(view_admin . '.testGuard.group_discussions.rubric_form')->render();
        return response()->json(['html' => $formHtml, 'action' => route('testGuard.gd.rubric.create', ['rapa_schedule_details_id' => $rapa_schedule_details_id])]);
    }
  }

  public function rubric_update(Request $request, $id)
  {
    $rubric = RubricModel::findOrFail($id);

    if ($request->isMethod('post')) {
        $rules = [
            'name' => 'required',
            'points' => 'required',
            'description' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        } else {
            DB::beginTransaction();
            try {
                $rubric->name = $request->name;
                $rubric->points = $request->points;
                $rubric->description = $request->description;
                $rubric->updated_by = Auth::user()->id; 

                $rubric->save();
                ActivityLog::create_activity_log('update', 'Rubric', $id);

                DB::commit();

                return redirect()->route('testGuard.gd.rubric', ['rapa_schedule_details_id' => $rubric->rapa_schedule_details_id])
                    ->with('success', trans('flash.UpdatedSuccessfully', ['title' => __('adminstaticword.rubric')]));
            } catch (Exception $e) {
                DB::rollback();
                \Log::error('Update error: ' . $e->getMessage());
                return response()->json(['status' => 'false', 'error' => 'An error occurred while updating.']);
            }
          }
      } else {
          $row = RubricModel::findOrFail($id);
          $formHtml = view(view_admin . '.testGuard.group_discussions.rubric_form', compact('row'))->render();
          return response()->json(['html' => $formHtml, 'action' => route('testGuard.gd.rubric.update', ['id' => $id])]);    
    }
  }
  
  public function rubric_delete(Request $request, $id)
  {
    if ($request->ajax()) {
      DB::beginTransaction();
      try {
          $schedule = RubricModel::findOrFail($id);
          $old_data = $schedule;

          $schedule->delete();
          ActivityLog::create_activity_log('delete', 'Rubric', $id);
          DB::commit();

          return response()->json([
              'status' => true,
              'success' => trans('flash.Deleted', ['module' => __('adminstaticword.rubric')]),
              'success_details' => trans('flash.DeletedSuccessfully', ['title' => $old_data->name])
          ]);
      } catch (\Throwable $e) {
          DB::rollback();
          return response()->json(['success' => false, 'message' => 'Error occurred while deleting.']);
      }
    }

    return response()->json(['success' => false, 'message' => trans('flash.DeletedError')]);
  }


  public function student_list(Request $request)
  {
    if ($request->ajax()) {
      try {
        $students = User::all();

        return DataTables::of($students)
        ->addIndexColumn()

        ->addColumn('name', function($row) {
            return 'Aisha Singh Rajput';
        })

        ->addColumn('email', function($row) {
            return 'kabir.sahani@organization.com';
        })

        ->addColumn('unique_id', function($row) {
            return '9999999999';
        })

        ->make(true);
      } catch (Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
    } else {
      return view(view_admin . '.testGuard.group_discussions.student_list');
    }
  }

  public function panel(Request $request)
  {
    if ($request->ajax()) {
      try {
        $students = User::all();

        return DataTables::of($students)
        ->addIndexColumn()

        ->addColumn('name', function($row) {
            return 'Aisha Singh Rajput';
        })

        ->addColumn('email', function($row) {
            return 'kabir.sahani@organization.com';
        })

        ->addColumn('unique_id', function($row) {
            return '9999999999';
        })

        ->make(true);
      } catch (Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
    } else {
      return view(view_admin . '.testGuard.group_discussions.panel');
    }
  }
  
  
  public function student(Request $request, $examination_id = null)
  {
    $this->data['schedule_dtls_id'] = ExaminationModel::where('examination_id', $examination_id)->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first('ec.rapa_schedule_details_id');
   $student_details_list = RapaScheduleDetailModel::get_schedule_details_student($examination_id);

    //dd($student_details_list->count());
   $student_count = $student_details_list->count();
   $this->data['student_count'] = $student_count;
   
   $result=array();
   $this->data['panel_details']= $student_details_list->count() == 0 ? array() : $student_details_list[0];

   foreach($student_details_list as $key=>$value)
   {
    $result[$value->rapa_schedule_details_exam_time_id][]=$value;
   }
   $this->data['result']=$result;

   return view(view_admin . '.testGuard.group_discussions.student',$this->data);

  }

}

