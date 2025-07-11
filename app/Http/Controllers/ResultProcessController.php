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
use App\Models\ActivityLog;
class ResultProcessController extends Controller
{
  public function index(Request $request)
  { 

 
    if($request->ajax())
    {
      $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                           ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                           ->Join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_id','adm_tran_examination_schedule.examination_schedule_id')
                                           ->Join('adm_tran_tab2 as tt','tt.examination_schedule_details_id','esd.examination_schedule_details_id')
                                           ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                           ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree')
                                           ->selectRaw('4 as prcess_student,2 as in_process_student,1 as process_for_faild,10 as total_student')
                                           ->orderBy('adm_tran_examination_schedule.examination_schedule_id', 'desc');

      //$result =  DB::select($sql);
        //dd($result);
        $exam_schedules = $exam_schedules->where('term.is_active', 'y');

        if($request->input('examination_schedule'))
        {
          $exam_schedules = $exam_schedules->where('adm_tran_examination_schedule.examination_schedule_id', $request->input('examination_schedule'));
        }
        
        if ($request->input('search.value')) {              
          $exam_schedules = $exam_schedules->get();
        }
        
        return DataTables::of($exam_schedules)
        ->addIndexColumn()
        ->addColumn('action', function($row){
          $btn ='';
          if(permissionCheck(['admin_result_process_button', 'All Permission'])){
              $btn .= '<a href="'.route('result_process.process',[$row->examination_schedule_id]).'" class="btn btn-primary btn-sm" data-title="Student Attendance">Process</a>';
          }
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
      }
      else
      {
        $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();
        $this->data['order'] =  0;
        return view(view_admin.'.result_process.index',$this->data);
      }
  }

  public function process(Request $request,$var_examination_schedule_id)
  {
 

    try
    {



      DB::select('call schedulTotalMarksCal('.$var_examination_schedule_id.')');
      ActivityLog::create_activity_log('create', 'Exam Schedule Detail Total Marks', '-100');          

      Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Result').''.__('adminstaticword.Process')]));

      return redirect()->route('result_process.index');



    }
    catch(Exception $e) {
      DB::rollback(); 
      return back();
    }

  }

  

}
