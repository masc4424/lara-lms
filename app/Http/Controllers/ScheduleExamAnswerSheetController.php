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
use Response;
use Validator;
use DataTables;
use App\Setting;
use App\ClientSetting;
use App\common\Utils;

use App\User;

use App\ExaminationModel;

use App\Models\ExamScheduleDetailsModel;
use App\RoleModel;
use App\Models\ExamScheduleFoilModel;
use App\AssignExamStudentModel;
use App\Models\FoilRegistrationQuestionPapperModel;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;

use App\Terms;
use App\ProgramModel;
use App\ExaminationNameModel;
use App\Models\ExamScheduleModel;
use App\MstCourse;

class ScheduleExamAnswerSheetController extends Controller
{
  
	/*
	* Display a listing of the resource.
	*
	* @return \Illuminate\Http\Response
	*/

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                          ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                          ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                          ->where('term.is_active', 'y')
                                          ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree')
                                          ->orderByDesc('adm_tran_examination_schedule.examination_schedule_id')->where('adm_tran_examination_schedule.admit_card_generate_status', 'c');

        if($request->input('name'))
        {
          $exam_schedules = $exam_schedules->where('adm_tran_examination_schedule.schedule_title','like','%'.$request->input('name').'%');
        }
        if ($request->input('status')) {
          $status = $request->input('status');
      
          if ($status === 'finalised') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'y')
                  ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'y');
          } elseif ($status === 'y') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'y')
                  ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'n');
          } elseif ($status === 'n') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'n');
          }
        }

        if($request->input('search.value')){
          $exam_schedules = $exam_schedules->get();
        }

        // Get the minimise_exam_implementation setting for the current client
        $minimiseExamSetting = DB::table('adm_client_settings_value')
                                ->where('client_id', Auth::User()->client_id)
                                ->value('minimise_exam_implementation');

        return DataTables::of($exam_schedules)
              ->addIndexColumn()
              ->addColumn('schedule_on', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
                return $btn;
              })
              ->addColumn('publish_date', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->publish_date)).' at '.date("h:i A",strtotime($row->publish_date)).'</div>';
                return $btn;
              })
              ->addColumn('degree_type_id', function($row) {
                return !empty($row->degree_type_id) ? $row->degree_type_id : '-';
              })
              ->addColumn('action', function($row) use ($minimiseExamSetting){
                  $btn = '<div class="d-inline-block dropstart position-static">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';                              
                              
                              // Add Process Pre/Post Exam Automatically button conditionally
                              if($minimiseExamSetting === 'y') {
                                $btn.= '<a href="javascript:void(0);" class="dropdown-item" data-schedule-id="'.$row->examination_schedule_id.'"></a>';
                                $btn .= '<div class="dropdown-divider"></div>';
                              }
                              
                              $btn.= '<a href="" class="dropdown-item" data-title=""></a>';
                              $btn.= '</div>
                          </div>';

                
                  $btn.= '<a href="'.route('schedule_exam_setup.examFoilList',$row->examination_schedule_id).'" class="btn btn-sm btn-icon item-edit" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-eye"></i></a>';
                

                return $btn;
              })
              ->rawColumns(['action','schedule_on','publish_date'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['exam_schedule', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(view_admin.'.schedule_exam_answersheet.schedule_exam_ans_index');
    }
  }


	public function examFoilList(Request $request, $schedule_id = null)
	{
    
    if ($request->ajax()) {
      $current_datetime = date('Y-m-d H:i:s');
      $tcond = $ccond = $pcond = '';

      if ($request->term_id) {
          $tcond = ' AND c.term_id = ' . (int)$request->term_id . ' ';
      }
      if ($request->course_id) {
          $ccond = ' AND c.id = ' . (int)$request->course_id . ' ';
      }
      if ($request->program_id) {
          $pcond = ' AND c.program_id = ' . (int)$request->program_id . ' ';
      }

      $sql = 'SELECT
    adm_tran_exam_schedule_foil.exam_schedule_foil_id
    ,count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student
    ,count(aes.assign_exam_student_id) as present_student
    ,count(aes.all_question_one_file_upload) as unm_ans_paper
    ,v.name as venue_name
    ,CONCAT(c.title, " (", c.course_code, ")") as course_name
    ,adm_tran_exam_schedule_foil.foil_no
    ,es.schedule_title
    
    FROM
        `adm_tran_exam_schedule_foil`
        
    JOIN `adm_tran_examination_schedule_details` AS `esd`
    ON
        `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
    JOIN `adm_tran_examination_schedule` AS `es`
    ON
        `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`

    JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
    ON
        `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
        
        JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
        
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"

    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 

    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 
    

    WHERE
      `es`.`client_id` = '.Auth::user()->client_id.'  AND `es`.`examination_schedule_id` = ' . (int)$schedule_id . '
      ' . $tcond . ' ' . $ccond . ' ' . $pcond . '
      GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
      ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC';

    $result =  DB::select($sql);
      

    
    //dd($result);
    if(permissionCheck(['admin_upload_answer_sheet_presentStudent_button', 'All Permission'])){
      $admin_upload_answer_sheet_presentStudent_button = true;
    } else{
      $admin_upload_answer_sheet_presentStudent_button = false;
    }
    if(permissionCheck(['admin_upload_answer_sheet_total_foil_student_button', 'All Permission'])){
      $admin_upload_answer_sheet_total_foil_student_button = true;
    } else{
      $admin_upload_answer_sheet_total_foil_student_button = false;
    }
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row) use($admin_upload_answer_sheet_presentStudent_button){
          $btn = '';
          if($admin_upload_answer_sheet_presentStudent_button){
            $btn = '<a href="'.route('schedule_exam_setup.presentStudent',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-icon " data-title="Present Attendance"><i class="text-primary ti ti-eye"></i></a>';
          }
          return $btn;
        })

        ->addColumn('student', function($row) use($admin_upload_answer_sheet_total_foil_student_button){
            $btn = '';
            if($admin_upload_answer_sheet_total_foil_student_button){


              $btn = $row->unm_ans_paper.'/'.$row->present_student.'/'.$row->total_foil_student;

            }
          return $btn;
        })
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $this->data['schedule_id'] =  $schedule_id;

        $this->data['programs'] = ProgramModel::getClientProgram();        
        $this->data['term_list'] = Terms::getClientTerms();
        $this->data['courses'] = MstCourse::getClientCourse();

        return view(view_admin.'.schedule_exam_answersheet.index',$this->data);

      }
		
	  }



  public function presentStudent(Request $request, $foil_id)
	{
    
    if ($request->ajax()) {
      $current_datetime = date('Y-m-d H:i:s');

      $ClientSetting = ClientSetting::select('answersheet_upload_without_attendance')->where('client_id', Auth::user()->client_id)->first();
      $attendanceCondition = '';
      if ($ClientSetting->answersheet_upload_without_attendance !== "y") {
          $attendanceCondition = ' AND (aes.attendence_status = "p") ';
      } else {
        $attendanceCondition = ' AND (aes.attendence_status IS NOT NULL) ';
      }

      $sql = 'SELECT DISTINCT
      adm_tran_exam_schedule_foil.exam_schedule_foil_id
      
      ,v.name as venue_name
      ,CONCAT(c.title, " (", c.course_code, ")") AS course_name
      ,adm_tran_exam_schedule_foil.foil_no
      ,es.schedule_title
      ,ess.full_name
      ,ess.phone_no
      ,ess.registration_no
      ,ess.exam_schedule_student_id
      ,aes.attendence_status
      ,frqp.foil_registration_question_papper_id
      ,aes.assign_exam_student_id
      ,e.name as exam_paper
      ,qps.name as paper_set
      ,aes.all_question_one_file_upload
    FROM
        `adm_tran_exam_schedule_foil`
        
    JOIN `adm_tran_examination_schedule_details` AS `esd`
    ON
        `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
    JOIN `adm_tran_examination_schedule` AS `es`
    ON
        `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`

    JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
    ON
        `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
        
    JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
        
    JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id

    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
     
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
    join adm_tran_examination as e on e.examination_id = aes.examination_id
    join adm_mst_question_paper_set as qps on e.set_name_id = qps.question_paper_set_id

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foil_id 
        . $attendanceCondition. '
    GROUP BY aes.assign_exam_student_id, frqp.foil_registration_question_papper_id
        ;';

    $result =  DB::select($sql);
      
    //dd($result);
    if(permissionCheck(['admin_upload_answer_sheet_exam_paper_button', 'All Permission'])){  
      $admin_upload_answer_sheet_exam_paper_button = true;       
    } else{
      $admin_upload_answer_sheet_exam_paper_button = false;
    }
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row){ 
        $btn = '';
        // if(permissionCheck(['admin_upload_answer_sheet_media_button', 'All Permission'])){
          if($row->all_question_one_file_upload != null){
            $file_path = ImageHelper::file_get_path('student_ans_files/'.$row->all_question_one_file_upload);
            $btn = '<a href="'.$file_path.'" target="_blank"><button type="button" class="btn btn-outline-primary waves-effect"><i class="fa-solid fa-file-arrow-down"></i></button></a>';
          // }
        } else { 
            // if(permissionCheck(['admin_upload_answer_sheet_media_upload_button', 'All Permission'])){         
              $btn = '<form method="post" action="'.route('schedule_exam_setup.uploadStudentAnswersheet').'" enctype="multipart/form-data" name="AnserSheetFrm" id="AnserSheetFrm'.$row->assign_exam_student_id.'"><div class="input-group">
                        '.csrf_field().'
                        <input type="hidden" name="assign_exam_student_id" id="assign_exam_student_id'.$row->assign_exam_student_id.'" value="'.$row->assign_exam_student_id.'">
                        <input type="file" class="form-control student_answer_sheet" name="file" id="inputGroupFile04'.$row->assign_exam_student_id.'" aria-describedby="inputGroupFileAddon04" aria-label="Upload" required>
                        <button class="btn btn-outline-primary waves-effect ans_uploadBtn" type="submit" data-id="'.$row->assign_exam_student_id.'" id="inputGroupFileAddon04">Upload</button>
                        </form>
                      </div>';
            }
          // }
          return $btn;
        })

        ->addColumn('exam_paper', function($row) use($admin_upload_answer_sheet_exam_paper_button){
            if($admin_upload_answer_sheet_exam_paper_button){         
              $btn = $row->exam_paper. ' | '.$row->paper_set;
            }
            return $btn;
        })
      
      
      ->rawColumns(['action','exam_paper'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $exam_paper = ExamScheduleFoilModel::getExamPaperByFoil($foil_id);
        $this->data['exam_paper'] =$exam_paper;
        $this->data['foil_id'] =$foil_id;
        $this->data['upload_ans_sheet_url'] = route('schedule_exam_setup.uploadStudentAnswersheet');
        return view(view_admin.'.schedule_exam_answersheet.present_student',$this->data);

      }
		
	  }


    public function uploadStudentAnswersheet(Request $request){
      
      if($request->isMethod('post')) {      
        $assign_exam_student_id = $request->assign_exam_student_id;
        $user_id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:jpg,jpeg,pdf,doc|max:5120'
        ]);
        if ($validator->fails()) {
            Session::flash('error','Please upload jpg, jpeg, pdf, doc|max size:5120kb file only');
        } else {
          if($request->file('file')) {
              $all_question_one_file_upload = AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
              $file = $request->file('file');
              
              $filename = ImageHelper::file_upload($file,'student_ans_files',$all_question_one_file_upload);

              //Update DB Data
              $update_data = array(
                  'all_question_one_file_upload' => $filename,
                  'updated_by' => $user_id
              );
              //Update Query
              AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update($update_data);
              ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);          
              // Response
              Session::flash('success','File has been uploaded successfully');
          } else {
              // $data['success'] = 2;
              // $data['message'] = 'File not uploaded.'; 
              Session::flash('error','File has not been uploaded successfully');
          }
        }
        return redirect()->back();

        
      }


    }






}

