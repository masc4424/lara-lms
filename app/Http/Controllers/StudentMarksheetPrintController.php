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
use App\ClientModel;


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
        $exam_schedules = $exam_schedules->where('term.is_active', 'y');
        if(permissionCheck(['admin_student_marksheet_print_status_button', 'All Permission'])){
          $admin_student_marksheet_print_status_button = true;
        } else{
          $admin_student_marksheet_print_status_button = false;
        }
        if(permissionCheck(['admin_student_marksheet_print_button', 'All Permission'])){
          $admin_student_marksheet_print_button = true;
        } else{
          $admin_student_marksheet_print_button = false;
        }
        return DataTables::of($exam_schedules)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($admin_student_marksheet_print_status_button, $admin_student_marksheet_print_button){
              // $btn = '<a href="'.route('student_marksheet_print.marksheet_print',[$row->examination_schedule_id]).'" class="btn btn-sm btn-icon " data-title="Student Attendance">Print</a>';

                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                            <div class="dropdown-menu dropdown-menu-end m-0">';
                            if($admin_student_marksheet_print_status_button){
                              $btn .= '<a href="'.route('student_marksheet_print.program_list_by_schedule',[$row->examination_schedule_id]).'" class="dropdown-item change-status" data-action=>'."Program wise print".'</a>
                              <div class="dropdown-divider"></div>';
                            }
                            if($admin_student_marksheet_print_button){
                              $btn .= '<a href="'.route('student_marksheet_print.marksheet_print',[$row->examination_schedule_id]).'" class="dropdown-item change-status">'."Schedule wise print".'</a>';
                            }
                            $btn .= '</div>
                          </div>';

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

    $this->data['sl_no'] = 1234; //"I should be make dynamic"

    $this->data['student_list'] = ExamScheduleModel::getExamSheduleResultProcessStudent($id);




    return view(view_admin.'.student_marksheet_print.marksheet_print', $this->data);
  }


  public function sample_print(Request $request,$id)
  {



    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');





    return view(view_admin.'.student_marksheet_print.sampale_print1', $this->data);


  }
  public function individual_marksheet_print(Request $request)
  {
    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
        return view(view_admin.'.student_marksheet_print.marksheet_print', $this->data);
  }

  public function program_list_by_schedule(Request $request,$schedule_id)
  {
    if($request->ajax()) {
      try {
        $results = ExamScheduleModel::from('adm_tran_examination_schedule as es')
                    ->select(
                        'es.examination_schedule_id',
                        'es.schedule_title',
                        'up.university_program_id',
                        'up.name as university_program_name',
                        'p.program_id',
                        'p.name as program_name',
                        'srt.result_template_id',
                        'rt.name as result_template_name'
                    )
                    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_id', '=', 'es.examination_schedule_id')
                    ->join('courses as c', 'esd.courses_id', '=', 'c.id')
                    ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
                    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                    ->join('adm_mst_program as p', 'p.program_id', '=', 'es.program_id')
                    ->leftJoin('adm_schedule_result_template as srt', function ($join) {
                        $join->on('srt.examination_schedule_id', '=', 'es.examination_schedule_id')
                            ->on('srt.university_program_id', '=', 'up.university_program_id')
                            ->on('srt.program_id', '=', 'p.program_id');
                    })
                    ->leftJoin('adm_result_template as rt', 'rt.result_template_id', '=', 'srt.result_template_id')
                    ->where('es.examination_schedule_id', '=' , $request->id)
                    ->groupBy('p.program_id');
        return DataTables::of($results)
          ->addIndexColumn()
          ->addColumn('action', function($row){
             // $btn = '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("result_formate_marks_division.update",$row->examination_schedule_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.marks_division').' ('.$row->schedule_title.')"><i class="text-primary ti ti-pencil"></i></a>';

            $btn = '<a href="'.route('student_marksheet_print.marksheet_print',[$row->examination_schedule_id]).'" class="btn btn-sm btn-icon " data-title="Learner Attendance">Print</a>';


            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
      }
      //catch exception
      catch(Exception $e) {
        return null;
        //echo 'Message: ' .$e->getMessage();
      } 
    } else {
      $this->data = [];
      $this->data['id'] = $schedule_id;
      return view(view_admin.'.student_marksheet_print.program_wise_print', $this->data);
    }   
  }

  public function marksheet_print_view(Request $request)
  {
      $this->data['title'] = 'Mark Sheet Print';
      return view(view_admin . '.student_marksheet_print.marksheet_print_view', $this->data);
  }

  public function attendancesheet_print_view(Request $request)
  {
      $this->data['client_info'] = ClientModel::getPerInfo();
      $this->data['title'] = 'Attendance Sheet Print';
      
      return view(view_admin.'.student_marksheet_print.attendancesheet_print_view', $this->data);
  }

}
