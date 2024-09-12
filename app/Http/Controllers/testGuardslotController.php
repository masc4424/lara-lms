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




class TestGuardslotController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

  public function index(Request $request, $exam_config_id = null)
  {
    if($request->ajax()) {
      try {
          if ($request->ajax()) {
              return DataTables::of(collect([1]))
                  ->addIndexColumn()
                  ->addColumn('sr_no', function($row) {
                    return 1;
                  })
                  ->addColumn('name', function($row) {
                    return 'Slot 1';
                  })
                  ->addColumn('date', function($row) {
                      return '24/05/2024';
                  })
                  ->addColumn('time', function($row) {
                    return '9AM-12PM';
                  })
                  ->addColumn('action', function($row) {
                    $deleteUrl = route('testGuard.tabs.slot.delete', ['id' => $row]);
                    $formId = 'form_delete_' . $row;

                    $btn = '<form id="' . $formId . '" class="form-delete" action="' . $deleteUrl . '" method="post" style="display:inline;">';
                    $btn .= csrf_field();
                    $btn .= '<input type="hidden" name="_method" value="DELETE">';
                    $btn .= '<button type="submit" class="btn btn-sm btn-icon item-trash" data-title="Delete"><i class="text-primary ti ti-trash"></i></button>';
                    $btn .= '</form>';

                    $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.slots').'"><i class="text-primary ti ti-pencil"></i></a>';

                    return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);
          }
      } catch (Exception $e) {
          return null;
      }
    } else {
      $this->data['exam_config_id'] = $exam_config_id;
      return view(view_admin.'.testGuard.tabs.slot_index', $this->data);		
    }
  }

  public function create(Request $request, $exam_config_id = null)
  {
      
    if ($request->isMethod('post')) {
        
        
        $validator = Validator::make($request->all(), [
          'start_time' => 'required',
          'end_at' => 'required',
        ]);         

        
        if ($validator->fails()) {
            return response()->json([
            'errors' => $validator->errors()->all()
          ]);
        } else {
            DB::beginTransaction();
            try {

              
                
                
                $exam_config = ExaminationConfigurationModel::where('examination_configuration_id', $exam_config_id)->first();
                $examData = [


                  'examination_name_id'=>$exam_config->examination_name_id,
                  'have_grace_time'=>$exam_config->have_grace_time,
                  'grace_time'=> $exam_config->grace_time,
                  'is_fixed_end_time'=>$exam_config->is_fixed_end_time,
                  'duration'=>$exam_config->duration,

                  'is_end_time_alert'=>$exam_config->is_end_time_alert,
                  'endtimealert_duration'=>$exam_config->endtimealert_duration,

                  'start_time' => $request->start_time ? Carbon::createFromFormat('d-m-Y H:i',$request->start_time)->format('Y-m-d H:i:0') : null,
                  'end_at' => $request->end_at ? Carbon::createFromFormat('d-m-Y H:i',$request->end_at)->format('Y-m-d H:i:0') : null,
                  'name' => $exam_config->configuration_name,
                  'client_id'=>Auth::User()->client_id,
                  'created_by'=>Auth::User()->id,
                  'exam_configuration_id' => $exam_config_id
              ];
              
              //Insert exam data and return insert id
              $examId = ExaminationModel::insertGetId($examData);
              DB::commit();
              return \Response::json(['redirect_url' => Route('testGuard'), 'status' => 'true', 'success'=> trans('flash.Added',['module'=>'Slot']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$exam_config->configuration_name])]);              

            } catch (Exception $e) {
                DB::rollback();
                \Log::error('Creation error: ' . $e->getMessage());
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    } else {
        $formHtml = view(view_admin.'.testGuard.tabs.slot_form')->render();
        return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.create', $exam_config_id)]);
    }
  }

  public function update(Request $request, $id)
  {
    if (!permissionCheck(['slot_update', 'All Permission'])) {
        return response()->json(['error' => trans('flash.NoPermission')]);
    }

    if ($request->isMethod('post')) {
        $rules = [
            
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        } else {
            DB::beginTransaction();
            try {

                

                DB::commit();

                return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Updated', ['module' => __('adminstaticword.slots')]),
                    'success_details' => trans('flash.UpdatedSuccessfully'),
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                \Log::error('Update error: ' . $e->getMessage());
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    } else {
        $formHtml = view(view_admin.'.testGuard.tabs.slot_form')->render();
        return response()->json(['html' => $formHtml, 'action' => route('testGuard.tabs.slot.update')]);
      }
  }

  public function delete(Request $request, $id)
  {
		if(!permissionCheck(['slot_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					// $data = Terms::findOrFail($id);
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.slot')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
}