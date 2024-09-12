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

  public function index(Request $request)
  {
    if($request->ajax()) {
      try {
          if ($request->ajax()) {
              return DataTables::of(collect([1]))
                  ->addIndexColumn()
                  ->addColumn('slot', function($row) {
                    return 'Slot 1 (24/05/2024, 9AM-12PM)';
                  })

                  ->addColumn('status', function($row) {
                    return '32/32';
                  })

                  ->addColumn('action', function($row) {
                    $btn = '<a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open m-2" data-action="" data-title="">Add questions</a>';
                    $btn .= '<a href="' . route('testGuard.view_exam_paper') . '" class="btn btn-secondary waves-effect waves-light form-open m-2" data-action="" data-title="">Preview</a>';
                    return $btn;
                  })
                  ->rawColumns(['action'])
                  ->make(true);
          }
      } catch (Exception $e) {
          return null;
      }
    } else {
      return view(view_admin.'.testGuard.tabs.paper_index');		
    }
  }
}