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
use App\OtherTypeMarksModel;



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

      $exam_schedule = $exam_schedule->select('adm_tran_examination_schedule_details.examination_schedule_details_id','t.term_name','c.title as course_title','p.name as program_name','dt.name as degree_type','es.schedule_title','es.start_date','es.end_date','es.publish_date','es.is_active','es.examination_schedule_id', 'ec.examination_configuration_id as exam_id','c.have_theory_marks','c.have_practical_marks','c.have_viva_marks','c.have_internal_marks');

      $exam_schedule = $exam_schedule->where(['adm_tran_examination_schedule_details.client_id' => Auth::user()->client_id]); 

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      if($loginrole->show_partial_data == 'y')
      {
        $exam_schedule = $exam_schedule->join('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');

        $exam_schedule = $exam_schedule->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id');

        $exam_schedule = $exam_schedule->where('aet.teacher_id',Auth::user()->id);

      }

      $exam_schedule = $exam_schedule->groupBy('adm_tran_examination_schedule_details.examination_schedule_details_id'); //->get();
      $exam_schedule = $exam_schedule->where('t.is_active', 'y');

      //dd($exam_schedule);

      if ($request->input('search.value')) {
        $exam_schedule = $exam_schedule->get();
      }

    return DataTables::of($exam_schedule)
      ->addIndexColumn()
      ->addColumn('add_exam', function($row){

        $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>';
        if($row->is_examination_paper_generate == 'on') {
          if(permissionCheck(['assignStudentExam', 'All Permission'])){
          $btn = ($row->total_student ? '<a href="'.route('exam_setup.assignStudentExam',$row->examination_id).'"><i class="ti ti-point-filled text-success ti-sm"></i> '.$row->total_student.' '.__('adminstaticword.Assigned').'</a>' : '<a class="btn btn-primary btn-sm" href="'.route('exam_setup.assignStudentExam',$row->examination_id).'">'. __('adminstaticword.Assign').' '.__('adminstaticword.Now').'</a>');
          }
        }
        return $btn;
      })
      ->addColumn('theory', function($row){
        $btn = '';
          if($row->have_theory_marks == 'y'){
            if(permissionCheck(['manual_result_entry_theory', 'All Permission'])){
              $btn = '<a href="'.route('manual_result_entry.manual_entry',['examination_schedule_details_id' => $row->examination_schedule_details_id,'type' => 't']).'" class="btn btn-sm btn-icon btn-primary" data-title=""><i class="fa-solid fa-arrow-right"></i></a>';
            }  
          } else {
            $btn = "--";
          }
          
          return $btn;

        })
      ->addColumn('internal', function($row){
        $btn = '';
          if($row->have_internal_marks == 'y'){
            if(permissionCheck(['manual_result_entry_internal', 'All Permission'])){
              $btn = '<a href="'.route('manual_result_entry.manual_entry',['examination_schedule_details_id' => $row->examination_schedule_details_id,'type' => 'i']).'" class="btn btn-sm btn-icon btn-primary" data-title=""><i class="fa-solid fa-arrow-right"></i></a>';
            }
          } else{
            $btn = "--";
          }
          return $btn;
      })
      ->addColumn('practical', function($row){
        $btn = '';
          if($row->have_practical_marks == 'y'){
            if(permissionCheck(['manual_result_entry_practical', 'All Permission'])){
              $btn = '<a href="'.route('manual_result_entry.manual_entry',['examination_schedule_details_id' => $row->examination_schedule_details_id,'type' => 'p']).'" class="btn btn-sm btn-icon btn-primary" data-title=""><i class="fa-solid fa-arrow-right"></i></a>';
            }
          } else {
            $btn = "--";
          }
          return $btn;

        })
      ->addColumn('viva', function($row){
        $btn = '';
          if($row->have_viva_marks == 'y'){
            if(permissionCheck(['manual_result_entry_viva', 'All Permission'])){
              $btn = '<a href="'.route('manual_result_entry.manual_entry',['examination_schedule_details_id' => $row->examination_schedule_details_id,'type' => 'v']).'" class="btn btn-sm btn-icon btn-primary" data-title=""><i class="fa-solid fa-arrow-right"></i></a>';
            }
          } else {
            $btn = "--";
          }
          return $btn;
        })
      ->addColumn('action', function($row){
        $btn = '';
        if(permissionCheck(['manual_result_entry_changestatus', 'All Permission'])){
                  $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
                        
                        $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->examination_schedule_details_id.'" data-action="'.route('exam_schedule.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                      $btn.= '</div>
                    </div>';
        }
          return $btn;
        })
      
      
      ->rawColumns(['action','theory','internal','practical','viva'])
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


  public function manual_entry(Request $request, $examination_schedule_details_id, $type, $exam_schedule_student_id = null)
  {
    $where = $exam_schedule_student_id != null ? "AND ess.exam_schedule_student_id = $exam_schedule_student_id" : "";
    //dd($where);
    
      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT t1.*, 
          t1.examination_schedule_details_id as esd_id,
          t2.examination_schedule_details_id,
          t2.others_type_marks_id,
          t2.marks
          FROM  (
 
        SELECT
        es.schedule_title,
        ess.full_name,
        ess.phone_no,
        ess.registration_no,
        ess.exam_schedule_student_id,
        c.id as course_id,
        c.have_theory_marks,
        c.theory_marks AS theory_marks_max,
        c.have_practical_marks,
        c.practical_marks AS practical_marks_max,
        c.have_viva_marks,
        c.viva_marks AS viva_marks_max,
        c.have_internal_marks,
        c.internal_marks AS internal_marks_max,
        esd.examination_schedule_details_id
    FROM
         `adm_tran_examination_schedule_details` as esd
    JOIN `adm_tran_examination_schedule` AS `es`
    ON
        `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
    JOIN `adm_tran_exam_schedule_student` AS `ess`
    ON
        `ess`.`examination_schedule_id` = es.examination_schedule_id
        and (esd.courses_id = ess.sub_1 OR esd.courses_id = ess.sub_2 OR esd.courses_id = ess.sub_3 OR
             esd.courses_id = ess.sub_4 OR esd.courses_id = ess.sub_5 OR esd.courses_id = ess.sub_6 OR
             esd.courses_id = ess.sub_7 OR esd.courses_id = ess.sub_8 OR esd.courses_id = ess.sub_9 OR
             esd.courses_id = ess.sub_10)
 
    JOIN courses AS c
    ON
        c.id = esd.courses_id


    WHERE
        es.client_id = '.Auth::user()->client_id.' AND esd.examination_schedule_details_id='.$examination_schedule_details_id.' '.$where.'
    ) AS t1
   
    left JOIN (
 
    SELECT
        examination_schedule_details_id,
        registration_no,
        others_type_marks_id,
    
        MAX(IF(marks_type = "'.$type.'", marks, NULL)) AS marks
    FROM
        adm_tran_others_type_marks
        WHERE examination_schedule_details_id = '.$examination_schedule_details_id.' and marks_type="'.$type.'"
    GROUP BY
    registration_no,
    examination_schedule_details_id
    ) as t2 ON t1.examination_schedule_details_id = t2.examination_schedule_details_id AND t1.registration_no = t2.registration_no;';

      $result =  DB::select($sql);
      //dd($result);

      $this->data['type'] =  $type;
      $this->data['examination_schedule_details_id'] = $examination_schedule_details_id;

      $this->data['present_student'] =  $result;
      $this->data['order'] =  0;
     // $this->data['foil_id'] =$foil_id;
      $this->data['upload_ans_sheet_url'] = route('schedule_exam_setup.uploadStudentAnswersheet');
      return view(view_admin.'.manual_result_entry.type_with_student',$this->data);
    
  }


  public function scheduleExamOthersMarksEntry(Request $request){
    $marks = $request->input('marks');
    $examination_schedule_details_id = $request->input('examination_schedule_details_id');
    $marks_type = $request->input('marks_type');
    try{
      DB::beginTransaction();
      foreach($marks as $reg_no => $value){
        $marks_val = $value != '' ? $value : 0; 
        $is_exist = OtherTypeMarksModel::where(['marks_type' => $marks_type, 'examination_schedule_details_id' => $examination_schedule_details_id, 'registration_no' => $reg_no, 'client_id' => Auth::user()->client_id])->count();
        if($is_exist){
          OtherTypeMarksModel::where(['marks_type' => $marks_type, 'examination_schedule_details_id' => $examination_schedule_details_id, 'client_id' => Auth::user()->client_id, 'registration_no' => $reg_no])->update(['marks' => $marks_val]);
        } else {
          OtherTypeMarksModel::insert(['marks_type' => $marks_type, 'examination_schedule_details_id' => $examination_schedule_details_id, 'client_id' => Auth::user()->client_id, 'marks' => $marks_val, 'registration_no' => $reg_no, 'created_by' => Auth::user()->id]);
        }
      }        
      DB::commit();
      $t2Table = DB::select('call OtherTypeMarksToTab2('.$examination_schedule_details_id.', "'.$marks_type.'")');
      Session::flash('success', __('adminstaticword.update_success_msg'));
        
    }
    catch(\Throwable  $e){ 
      dd($e);
        DB::rollback();
        Session::flash('error', __('adminstaticword.Error_msg'));
      }

      return redirect()->back();
  }





}

