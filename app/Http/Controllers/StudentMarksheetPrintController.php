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
use App\RemarkSearchKeyModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\RoleModel;

class StudentMarksheetPrintController extends Controller
{
  public function index(Request $request)
  { 
    if($request->ajax())
    {
      $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                           ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                           ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                           ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree');

      //$result =  DB::select($sql);
        //dd($result);
        return DataTables::of($exam_schedules)
        ->addIndexColumn()
        ->addColumn('action', function($row){
              $btn = '<a href="'.route('student_marksheet_print.marksheet_print',[$row->examination_schedule_id]).'" class="btn btn-sm btn-icon " data-title="Student Attendance">Print</a>';
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
      }
      else
      {
        $this->data['schedule_list'] = ExamScheduleModel::all();
        $this->data['order'] =  0;
        return view(view_admin.'.student_marksheet_print.index',$this->data);
      }
  }
  public function marksheet_print(Request $request,$id)
  {
    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
        return view(view_admin.'.student_marksheet_print.marksheet_print', $this->data);
  }
  public function individual_marksheet_print(Request $request)
  {
    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
        return view(view_admin.'.student_marksheet_print.marksheet_print', $this->data);
  }
  

}
