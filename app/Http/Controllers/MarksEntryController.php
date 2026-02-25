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

use App\common\Utils;

use App\User;

use App\ExaminationModel;

use App\Models\ExamScheduleDetailsModel;
use App\RoleModel;
use App\Models\ExamScheduleFoilModel;
use App\AssignExamStudentModel;
use App\Models\FoilRegistrationQuestionPapperModel;
use App\TabTwoModel;
use App\Models\ActivityLog;


class MarksEntryController extends Controller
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
      $sql = 'SELECT
    adm_tran_exam_schedule_foil.exam_schedule_foil_id
    ,count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student
    ,count(aes.assign_exam_student_id) as present_student
    ,count(aes.all_question_one_file_upload) as num_ans_paper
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
        `es`.`client_id` = '.Auth::user()->client_id.'
        GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
        ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC;';

    $result =  DB::select($sql);
      

    
    //dd($result);
    if(permissionCheck(['admin_result_entry_present_attendance_button', 'All Permission'])){
        $admin_result_entry_present_attendance_button = true;
    } else{
        $admin_result_entry_present_attendance_button = false;
    }
    if(permissionCheck(['admin_result_entry_total_foil_student_button', 'All Permission'])){
        $admin_result_entry_total_foil_student_button = true;
    } else{
        $admin_result_entry_total_foil_student_button = false;
    }
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row) use($admin_result_entry_present_attendance_button){
            $btn = '';
            if($admin_result_entry_present_attendance_button){
              $btn = '<a href="'.route('schedule_exam_marks.presentStudentForMarksEntry',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-icon " data-title="Present Attendance"><i class="text-primary ti ti-eye"></i></a>';
            }
          return $btn;
        })

        ->addColumn('student', function($row) use($admin_result_entry_total_foil_student_button){
            $btn = '';
            if($admin_result_entry_total_foil_student_button){
              $btn = $row->num_ans_paper.'/'.$row->present_student.'/'.$row->total_foil_student;
            }
          return $btn;
        })
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        $this->data['order'] =  0;

        return view(view_admin.'.schedule_exam_marks_entry.index',$this->data);

      }
		
	  }



  public function presentStudentForMarksEntry(Request $request, $foil_id)
	{
        // dd(123);

      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT t1.*,
t2.tab2_id,t2.theory_marks 

    FROM  (

    SELECT
        adm_tran_exam_schedule_foil.exam_schedule_foil_id,
        v.name AS venue_name,
        CONCAT(c.title, " (", c.course_code, ")") as course_name,
        adm_tran_exam_schedule_foil.foil_no,
        adm_tran_exam_schedule_foil.foil_number,
        es.schedule_title,
        ess.full_name,
        ess.phone_no,
        ess.registration_no,
        ess.exam_schedule_student_id,
        aes.attendence_status,
        frqp.foil_registration_question_papper_id,
        aes.assign_exam_student_id,
        e.name AS exam_paper,
        qps.name AS paper_set,
        aes.all_question_one_file_upload,
        c.id as course_id,
        "y" as have_theory_marks,
        0  as theory_marks_max,
        
        esd.examination_schedule_details_id
        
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
    JOIN adm_tran_exam_schedule_student AS ess
    ON
        ess.registration_no = frqp.registration_no AND es.examination_schedule_id = ess.examination_schedule_id
    JOIN adm_tran_assign_exam_student AS aes
    ON
        aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id 
        
    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
    
    JOIN adm_tran_venue AS v
    ON
        v.venue_id = adm_tran_exam_schedule_foil.venue_id
    JOIN adm_tran_examination AS e
    ON
        e.examination_id = aes.examination_id
    JOIN adm_mst_question_paper_set AS qps
    ON
        e.set_name_id = qps.question_paper_set_id
    WHERE
        es.client_id = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foil_id.' AND aes.attendence_status = "p"
    ) AS t1 
    
   LEFT JOIN (

    SELECT
        examination_schedule_details_id,
        registration_no,
        tab2_id,
        MAX(IF(marks_type = "t", marks, NULL)) AS theory_marks
       
    FROM
        adm_tran_tab2
    GROUP BY
    registration_no,
    examination_schedule_details_id
     ) as t2 ON t1.examination_schedule_details_id = t2.examination_schedule_details_id AND t1.registration_no = t2.registration_no;';

      $result =  DB::select($sql);
   
      $this->data['present_student'] =  $result;
      $this->data['order'] =  0;
      $this->data['foil_id'] =$foil_id;
      $this->data['upload_ans_sheet_url'] = route('schedule_exam_setup.uploadStudentAnswersheet');
      return view(view_admin.'.schedule_exam_marks_entry.present_student',$this->data);
		
	  }


    public function scheduleExamMarksEntry(Request $request){
        $marks = $request->input('marks');





        try{
            DB::beginTransaction();
            if(isset($marks) && !empty($marks)){
                foreach($marks as $tab_key => $value){
                    foreach($value as $key => $val){
                        foreach($val as $st_key => $res){
                            if($res){

                            if(TabTwoModel::where(['examination_schedule_details_id' => $tab_key, 'registration_no' => $key, 'marks_type' => $st_key])->count())
                            {
                               $update = TabTwoModel::where(['examination_schedule_details_id' => $tab_key, 'registration_no' => $key, 'marks_type' => $st_key])->update(['marks'=> $res, 'ready_for_result' => 'y', 'updated_by' => Auth::user()->id]); 
                            }
                            else
                            {
                                // $insert_by_get_id = TabTwoModel::InsertByGetid(['examination_schedule_details_id' => $tab_key,'registration_no' => $key, 'marks_type' => $st_key,'marks'=> $res, 'ready_for_result' => 'y', 'created_by' => Auth::user()->id]);
                                try {
                                    $inserted = TabTwoModel::create([
                                        'examination_schedule_details_id' => $tab_key,
                                        'registration_no' => $key,
                                        'marks_type' => $st_key,
                                        'marks' => $res,
                                        'ready_for_result' => 'y',
                                        'client_id' => Auth::user()->client_id,
                                        'created_by' => Auth::user()->id,
                                        'is_active' => 'y',
                                    ]);
                                    $insertedId = $inserted->id;
                                } catch (\Exception $e) {
                                    // Handle the exception, log it, or return an error response
                                    dd($e->getMessage());
                                }
                            }


                            
                        }
                    }
                        
                    }
                }
                ActivityLog::create_activity_log('update', 'Tab Two', '-100');

                DB::commit();
                Session::flash('success', __('adminstaticword.update_success_msg'));
            } else {
                Session::flash('error', __('adminstaticword.Error_msg'));
            }

        }
        catch(\Throwable  $e){ 
            DB::rollback();
            Session::flash('error', __('adminstaticword.Error_msg'));
        }

        return redirect()->back();
    }






}

