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



class ManualResultEntryController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

	public function index(Request $request)
	{
    
    if ($request->ajax()) {
      $current_datetime = date('Y-m-d H:i:s');

      $exam_schedule = ExamScheduleDetailsModel::join('adm_tran_examination_schedule AS es', 'adm_tran_examination_schedule_details.examination_schedule_id', 'es.examination_schedule_id');
      $exam_schedule = $exam_schedule->join('courses as c','c.id','adm_tran_examination_schedule_details.courses_id');
      $exam_schedule = $exam_schedule->join('adm_mst_program as p','p.program_id','c.program_id');
      $exam_schedule = $exam_schedule->join('adm_trn_term as t','t.term_id','c.term_id');
      $exam_schedule = $exam_schedule->leftjoin('adm_mst_degree_type as dt','dt.degree_type_id','p.degree_type_id');
      
      $exam_schedule = $exam_schedule->leftjoin('adm_mst_examination_configuration as ec','ec.examination_schedule_details_id','adm_tran_examination_schedule_details.examination_schedule_details_id');

      $exam_schedule = $exam_schedule->select('adm_tran_examination_schedule_details.examination_schedule_details_id','t.term_name','c.title as course_title','p.name as program_name','dt.name as degree_type','es.schedule_title','es.start_date','es.end_date','es.publish_date','es.is_active','es.examination_schedule_id', 'ec.examination_configuration_id as exam_id');

      $exam_schedule = $exam_schedule->where(['adm_tran_examination_schedule_details.client_id' => Auth::user()->client_id]); 

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      if($loginrole->show_partial_data == 'y')
      {
        $exam_schedule = $exam_schedule->join('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');

        $exam_schedule = $exam_schedule->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id');

        $exam_schedule = $exam_schedule->where('aet.teacher_id',Auth::user()->id);

      }

      $exam_schedule = $exam_schedule->groupBy('adm_tran_examination_schedule_details.examination_schedule_details_id');
      
    

    return DataTables::of($exam_schedule)
      ->addIndexColumn()
      ->addColumn('add_exam', function($row){

        $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
        if($row->is_examination_paper_generate == 'on') {
          $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
        }
        return $btn;
      })
      ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                        
                        
                        $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->examination_schedule_details_id.'" data-action="'.route('exam_schedule.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                        
                        
                     /*     $btn.= '<form class="form-delete" id="form_delete_'.$row->examination_schedule_details_id.'" data-title="'.$row->name.'" action="'.route("exam_schedule.delete",$row->examination_schedule_details_id).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';*/
                      $btn.= '</div>
                    </div>';
            if($row->exam_id > 0){
            //  $btn.= '<a href="'.route('schedule_exam_setup.schedule_details_wise_paper',[$row->examination_schedule_details_id]).'" class="btn btn-sm btn-icon " data-title=""><i class="text-primary ti ti-eye"></i></a>';
            } else {
             // $btn.= '<a href="'.route('schedule_exam_setup.create',[$row->examination_schedule_details_id,'exam']).'" class="btn btn-sm btn-icon " data-title=""><i class="text-primary ti ti-plus"></i></a>';
            }
            
          return $btn;
        })
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $this->data['dt_ajax_url'] = route('schedule_exam_setup.getAjax');        

        $this->data['count_details'] = ExaminationModel::where('status','on')->select('exam_type',DB::raw('count(exam_type) as count_details'))->groupBy('exam_type')->orderByRaw( "FIELD(exam_type,'e','q','a')")->get();

        //$this->data['exam_schedule_ajax_url'] = route('exam_setup.schedule_exam');
        //$this->data['exam_publish_ajax_url'] = route('exam_setup.publishExam');

        $this->data['courses'] = Course::getClientCourse();

        return view(view_admin.'.manual_result_entry.index',$this->data);

      }
		
	  } 

}

