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




class TestGuardExamPaperController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

  public function index(Request $request,$exam_config_id)
  {
    if($request->ajax()) {
      try {
              $testguard_slot = ExaminationModel::select(
                DB::raw("DATE_FORMAT(start_time, '%d-%m-%Y %h:%i %p') as start_time_formatted"),
                DB::raw("DATE_FORMAT(end_at, '%d-%m-%Y %h:%i %p') as end_at_formatted"),
                'name',
                'examination_id',
                'is_examination_paper_generate'
              )
             /* ->selectRaw('CASE WHEN adm_tran_examination.end_at < NOW()
                                       THEN "complete" else adm_tran_examination.examination_step_complete END AS examination_step_complete')*/
              ->where('exam_configuration_id', $exam_config_id)->get();
              return DataTables::of($testguard_slot)
                  ->addIndexColumn()
                  ->addColumn('slot', function($row) {
                    $name = $row->start_time_formatted .' To '.$row->end_at_formatted;
                    return $name;
                  })

                  // ->addColumn('status', function($row) {
                  //   return '32/32';
                  // })

                  ->addColumn('action', function($row) {
                    $btn = '<a href='. route('testGuard.assignQuestionSelection', $row->examination_id).' class="btn btn-primary waves-effect waves-light form-open m-2" data-action="" data-title="">Add questions</a>';
                    // $btn .= '<a href='. route('myexams.questionPaperTemplate', $row->examination_id).' class="btn btn-secondary waves-effect waves-light form-open m-2" data-action="" data-title="">Preview</a>';


                    //$btn .=   '<a href="'.route("myexams.questionPaperTemplate",[$row->examination_id,'woa']).'" class="btn btn-secondary waves-effect waves-light form-open m-2">Preview</a>';

                     $btn .=   '<a href="'.route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")" class="btn btn-secondary waves-effect waves-light form-open m-2">Preview</a>';

                    return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);

      } catch (Exception $e) {
          return null;
      }
    } else {
      $this->data['exam_details'] = ExaminationModel::where('exam_configuration_id', $exam_config_id)->first();
      return view(view_admin.'.testGuard.tabs.paper_index', $this->data);		
    }
  }
}