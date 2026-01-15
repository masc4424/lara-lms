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

use App\User;

use App\ExaminationModel;

use App\Models\ExamScheduleDetailsModel;
use App\RoleModel;
use App\Models\ExamScheduleFoilModel;
use App\AssignExamStudentModel;
use App\Models\FoilRegistrationQuestionPapperModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleModel;
use App\MstCourse;
use App\Terms;
use App\ProgramModel;
use App\ExaminationNameModel;


class ScheduleExamAttendanceController extends Controller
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

                
                  $btn.= '<a href="'.route('schedule_exam_setup.attendance',$row->examination_schedule_id).'" class="btn btn-label-primary btn-sm btn-icon item-edit" title="'. __("adminstaticword.Next").'"><i class="ti ti-arrow-right"></i></a>';
                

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
      return view(view_admin.'.schedule_exam_attendance.schedule_exam_index');
    }
  }

	public function scheduleExamAttendance(Request $request, $schedule_id = null)
	{
    
    if ($request->ajax()) {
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
      //dd($tcond);

      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT
    adm_tran_exam_schedule_foil.exam_schedule_foil_id
    ,COUNT(DISTINCT frqp.foil_registration_question_papper_id) as total_foil_student
    ,COUNT(DISTINCT aes.assign_exam_student_id) as present_student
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

    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id     
        
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"

   

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.'  AND `es`.`examination_schedule_id` = ' . (int)$schedule_id . '
        ' . $tcond . ' ' . $ccond . ' ' . $pcond . '
        GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
        ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC';

    $result =  DB::select($sql);
      

    
    //dd($result);
    if(permissionCheck(['studentAttendance', 'All Permission'])){
      $studentAttendance = true;
    } else{
      $studentAttendance = false;
    }
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row) use($studentAttendance){
          if($studentAttendance){
              $btn = '<a href="'.route('schedule_exam_setup.studentAttendance',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-label-primary" title="Next"><i class="ti ti-arrow-right"></i></a>';
          return $btn;
          }
        })

        ->addColumn('student', function($row){
              $btn = $row->present_student.'/'.$row->total_foil_student;
          return $btn;
        })
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $this->data['schedule_id'] =  $schedule_id;
        $this->data['schedule_title'] = ExamScheduleModel::where('examination_schedule_id', $schedule_id)->value('schedule_title');
        $this->data['programs'] = ProgramModel::getClientProgram();        
        $this->data['term_list'] = Terms::getClientTerms();
        $this->data['courses'] = MstCourse::getClientCourse();

        return view(view_admin.'.schedule_exam_attendance.index',$this->data);

      }
		
	}



  public function studentAttendance(Request $request, $foil_id)
	{
    if ($request->ajax()) {
      $current_datetime = date('Y-m-d H:i:s');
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
      ,u.full_name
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


    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
    
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 
        
    join users as u on u.identification_number = ess.registration_no
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id


    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foil_id.'
    GROUP BY ess.registration_no, frqp.foil_registration_question_papper_id
    ORDER BY ess.registration_no;';

    $result =  DB::select($sql);

    //dd($result);
      
    //$exam_paper = ExamScheduleFoilModel::getExamPaperByFoil($foil_id);
    // $select = '<select class="form-select exam_paper select2" data-allow-clear="true" data-placeholder="Select Select Exam Paper">
    // <option value="">Select Paper</option>';
    // foreach($exam_paper as $paper){
    //   $select .= '<option value='.$paper->examination_id.'  >'.$paper->exam_name. ' ' .$paper->set.'</option>';
    // }

    // $select .= '</select>';    
    //dd($result);
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row){        
         /* $btn = '<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation'.$row->foil_registration_question_papper_id.'" value="p" data-examfoil="'.$row->foil_registration_question_papper_id.'" data-foil="'.$row->exam_schedule_foil_id.'">
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation'.$row->foil_registration_question_papper_id.'">Present</label>
                  <input type="radio" class="btn-check mark_attendance" name="question_navigation" id="question_navigation1'.$row->foil_registration_question_papper_id.'" value="a" data-examfoil="'.$row->foil_registration_question_papper_id.'" data-foil="'.$row->exam_schedule_foil_id.'">
                  <label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation1'.$row->foil_registration_question_papper_id.'">Absent</label>
                </div>';
          $btn = "--";*/
          $pcheck = ""; $acheck = "";
          if($row->attendence_status == 'p'){
            $pcheck = "checked";
          } else if($row->attendence_status == 'a'){
            $acheck = "checked";
          }

            $btn = '<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check attendance present" name="attendance['.$row->foil_registration_question_papper_id.']" id="attendance1'.$row->foil_registration_question_papper_id.'" value="p" '.$pcheck.'>
              <label class="btn btn-outline-primary waves-effect" for="attendance1'.$row->foil_registration_question_papper_id.'">'.__('adminstaticword.Present').'</label>


              <input type="radio" class="btn-check attendance absent" name="attendance['.$row->foil_registration_question_papper_id.']" id="attendance2'.$row->foil_registration_question_papper_id.'" value="a" '.$acheck.'>
              <label class="btn btn-outline-primary waves-effect" for="attendance2'.$row->foil_registration_question_papper_id.'" >'.__('adminstaticword.Absent').'</label>
            </div>';
          return $btn;
        })

        
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;
        $exam_paper = ExamScheduleFoilModel::getExamPaperByFoil($foil_id);
        $this->data['exam_paper'] =$exam_paper;
        $this->data['foil_id'] =$foil_id;
        $this->data['attendanceMarkUrl'] = route('schedule_exam_setup.markIndiStudentAttendance');
        $this->data['schedule_details'] = DB::table('adm_tran_exam_schedule_foil as f')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'f.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
          ->join('courses as c', 'c.mst_courses_id', '=', 'esd.mst_courses_id')
          ->where('f.exam_schedule_foil_id', $foil_id)
          ->select('es.examination_schedule_id', 'es.schedule_title', DB::raw('CONCAT(c.title, " (", c.course_code, ")") as course_name'))
          ->first();
        return view(view_admin.'.schedule_exam_attendance.student_attendance_mark',$this->data);
      }
		
	}


    public function markIndiStudentAttendance(Request $request){

      if($request->isMethod('post')) {      
        $data['foil_registration_question_papper_id'] = $request->input('foil_registration_question_papper_id');
        $exam_schedule_foil_id= $request->input('exam_schedule_foil_id');
        $data['examination_id'] = $request->input('examination_id');
        $data['attendence_status'] = $request->input('attendence_status');
        $data['client_id'] = Auth::user()->client_id;
        $data['created_by'] = Auth::user()->id;

        $scheduleDetails = ExamScheduleFoilModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->first('examination_schedule_details_id');
        $data['examination_schedule_details_id'] = $scheduleDetails->examination_schedule_details_id;

        try{
            DB::beginTransaction();

            $insert = AssignExamStudentModel::insertGetId($data);
            if($insert){
              ActivityLog::create_activity_log('create', 'Assign Exam Student', $insert); 

              if(empty($data['examination_id'])){
                 $update = FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $data['foil_registration_question_papper_id'])->update(['examination_id' => $data['examination_id'],'updated_by' => Auth::user()->id]);
                ActivityLog::create_activity_log('update', 'Foil Registration Question Paper', $data['foil_registration_question_papper_id']);
              }
               
              
              
            }
            
            if($insert){
              DB::commit();
              if($request->ajax())
              {
                if($data['attendence_status'] == "p"){
                  return response()->json(['success' => "Present marked successfully."]);
                } else {
                  return response()->json(['success' => "Absent marked successfully."]);
                }
                
              }
              else
              {
                return response()->json(['errors' => "Some error occurred. Please try again!"]);
              }
            }
            else
            {
              return response()->json(['errors' => "Some error occurred. Please try again!"]);
            }

          }
          catch(\Throwable  $e){ 
            DB::rollback();
            return response()->json(['errors' => "Some error occurred. Please try again!"]);
          }
      }


    }


    public function markAllStudentAttendance(Request $request){

      if($request->isMethod('post')) 
      {    
        $attendance = $request->input('attendance');  
        //$foil_registration_question_papper_id = $request->input('foil_registration_question_papper_id');
        $exam_schedule_foil_id= $request->input('exam_schedule_foil_id');
        $examination_id = $request->input('examination_id');
        $attendence_status = $request->input('attendence_status');
        $client_id = Auth::user()->client_id;
        $created_by = Auth::user()->id;

        $scheduleDetails = ExamScheduleFoilModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->first('examination_schedule_details_id');
        //$data['examination_schedule_details_id'] = $scheduleDetails->examination_schedule_details_id;
        //dd($foil_registration_question_papper_id);
        try
        {
          DB::beginTransaction();
            if(!empty($attendance)){
              foreach($attendance as $key => $value){
                $insData['foil_registration_question_papper_id'] = $key;
                $insData['examination_schedule_details_id'] = $scheduleDetails->examination_schedule_details_id;
                $insData['examination_id'] = $examination_id;
                $insData['attendence_status'] = $value;            
                

                //dd($insData);

                $checkExist = AssignExamStudentModel::where(['foil_registration_question_papper_id' => $key, 'examination_schedule_details_id' => $scheduleDetails->examination_schedule_details_id, 'client_id' => Auth::user()->client_id])->exists();
                if($checkExist){
                  // updaye
                  $insData['updated_by'] = $created_by;                  
                  $result = AssignExamStudentModel::where('foil_registration_question_papper_id',$key)->update($insData);

                }else{
                  // insert
                  $insData['created_by'] = $created_by;
                  $insData['client_id'] = $client_id;
                  $result = AssignExamStudentModel::insertGetId($insData);
                }
                

                if($result){
                  ActivityLog::create_activity_log('create', 'Assign Exam Student', $result);
                  if(empty($examination_id)){
                    $update = FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $key)->update(['examination_id' => $examination_id,'updated_by' => Auth::user()->id]);
                    ActivityLog::create_activity_log('update', 'Foil Registration Question Paper', $key);
                  }
                  
                }

              }

              DB::commit();
              
              return response()->json(['success' => "Attendance marked successfully."]);
              
            } 
            else
            {
              return response()->json(['errors' => "Some error occurred. Please try again!"]);
            }            
        }
        catch(\Throwable  $e){ 
          //dd($e);
          DB::rollback();
          return response()->json(['errors' => "Some error occurred. Please try again!"]);
        }
      }

    }






}

