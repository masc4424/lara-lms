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
                                           ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                           ->where('term.is_active', 'y')
                                           ->select('adm_tran_examination_schedule.*')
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
        ->addColumn('paper_result', function($row){
            return '<a href="'.route('result_process-paper', [$row->examination_schedule_id]).'" 
                      class="btn btn-sm" title="View Paper Specific Result Process">
                        <i class="ti ti-eye text-primary"></i>
                    </a>';
        })
        // ->addColumn('action', function($row){
        //   $btn ='';
        //   // if(permissionCheck(['admin_result_process_button', 'All Permission'])){
        //   //     $btn .= '<a href="'.route('result_process.process',[$row->examination_schedule_id]).'" class="btn btn-primary btn-sm" data-title="Student Attendance">Process</a>';
        //   // }
        //     $btn .= '<button 
        //               class="btn btn-primary btn-sm result-process-btn"
        //               data-schedule_id="'.$row->examination_schedule_id.'"
        //           >Process</button>';
        //   return $btn;
        // })
        ->addColumn('action', function($row){
            if ($row->is_result_process === 'p') {
                return '<span class="badge bg-label-warning text-dark">In Progress</span>';
            } elseif ($row->is_result_process === 'y') {
                return '<span class="badge bg-label-success">Completed</span>';
            } else {
                return '<button 
                          class="btn btn-primary btn-sm result-process-btn"
                          data-schedule_id="'.$row->examination_schedule_id.'"
                        >Process</button>';
            }
        })

        ->rawColumns(['action', 'paper_result'])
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

  public function scheduleSpecificResultProcess(Request $request)
  {
      if ($request->isMethod('post')) {
          try {
            //   DB::beginTransaction();

              $schedule_id = $request->schedule_id;
              

              DB::statement('CALL sp_process_grade_card_genarate(?, ?, ?, ?, ?, ?, ?)', [
                  0,                 
                  $schedule_id,       
                  0,
                  0,
                  0,                  
                  0,                  
                  0                   
              ]);

            //   DB::commit();
              return response()->json(['status' => 'success', 'message' => 'Schedule specific result processed successfully.']);
          } catch (\Exception $e) {
            //   DB::rollBack();
              return response()->json(['status' => 'error', 'message' => 'Failed to execute SP.', 'error' => $e->getMessage()], 500);
          }
      }

      return response()->json(['status' => 'error', 'message' => 'Invalid request method'], 405);
  }

  

  public function paperSpecificResultpage(Request $request, $var_examination_schedule_id)
  {
      if ($request->ajax()) {
        $data = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
          ->join('adm_mst_courses as course', 'course.mst_courses_id', '=', 'esd.mst_courses_id')
          ->where('esd.examination_schedule_id', $var_examination_schedule_id)
          ->where('esd.is_active', 'y')
          ->select(
              'esd.examination_schedule_details_id',
              DB::raw('CONCAT(course.course_name, " (", course.course_code, ")") as course_name'),
              'esd.is_result_process'
          )
          ->orderByRaw("FIELD(esd.is_result_process, 'n', 'p', 'y')")
          ->get();


          return DataTables::of($data)
              ->addIndexColumn()
              ->addColumn('action', function($row) {
                  if ($row->is_result_process === 'p') {
                      return '<span class="badge bg-label-warning">In Progress</span>';
                  } elseif ($row->is_result_process === 'y') {
                      return '<span class="badge bg-label-success">Completed</span>';
                  } else {
                      return '<button 
                                  class="btn btn-primary btn-sm paper-result-process-btn"
                                  data-id="'.$row->examination_schedule_details_id.'"
                              >Process</button>';
                  }
              })

              ->rawColumns(['action'])
              ->make(true);
      } else {
          $this->data['schedule_id'] = $var_examination_schedule_id;
          $this->data['schedule_list'] = ExamScheduleModel::where('client_id', Auth::User()->client_id)->get();

          return view(view_admin . '.result_process.paper_specific_result_page', $this->data);
      }
  }

  public function paperSpecificResultProcess(Request $request)
  {
      if ($request->isMethod('post')) {
          try {
            //   DB::beginTransaction();

             $examScheduleDetailId = $request->examination_schedule_details_id;
              

              DB::statement('CALL sp_process_grade_card_genarate(?, ?, ?, ?, ?, ?, ?)', [
                  0,                 
                  0,       
                  $examScheduleDetailId,
                  0,
                  0,                  
                  0,                  
                  0                   
              ]);

            //   DB::commit();
              return response()->json(['status' => 'success', 'message' => 'Schedule specific result processed successfully.']);
          } catch (\Exception $e) {
            //   DB::rollBack();
              return response()->json(['status' => 'error', 'message' => 'Failed to execute SP.', 'error' => $e->getMessage()], 500);
          }
      }

      return response()->json(['status' => 'error', 'message' => 'Invalid request method'], 405);
  }





  

}
