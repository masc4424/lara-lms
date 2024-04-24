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
    ,v.name as venue_name
    ,c.title as course_name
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

    join courses as c on c.id = esd.courses_id 
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.'
        GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id;';

    $result =  DB::select($sql);
      

    
    //dd($result);
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row){
              $btn = '<a href="'.route('schedule_exam_marks.presentStudentForMarksEntry',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-icon " data-title="Present Attendance"><i class="text-primary ti ti-eye"></i></a>';
          return $btn;
        })

        ->addColumn('student', function($row){
              $btn = $row->present_student.'/'.$row->total_foil_student;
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
      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT
      adm_tran_exam_schedule_foil.exam_schedule_foil_id
      
      ,v.name as venue_name
      ,c.title as course_name
      ,adm_tran_exam_schedule_foil.foil_no
      ,adm_tran_exam_schedule_foil.foil_number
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
      ,c.have_theory_marks
      ,c.theory_marks
      ,c.have_practical_marks
      ,c.practical_marks
      ,c.have_viva_marks
      ,c.viva_marks
      ,c.have_internal_marks
      ,c.internal_marks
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

      join courses as c on c.id = esd.courses_id 
      join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
      join adm_tran_examination as e on e.examination_id = aes.examination_id
      join adm_mst_question_paper_set as qps on e.set_name_id = qps.question_paper_set_id

      WHERE
          `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foil_id.' AND (aes.attendence_status = "p" )
          ;';

      $result =  DB::select($sql);
      //dd($result);
      $this->data['present_student'] =  $result;
      $this->data['order'] =  0;
      $this->data['foil_id'] =$foil_id;
      $this->data['upload_ans_sheet_url'] = route('schedule_exam_setup.uploadStudentAnswersheet');
      return view(view_admin.'.schedule_exam_marks_entry.present_student',$this->data);
		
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
              // File extension
              $extension = $file->getClientOriginalExtension();
              // File Name
              $filename = 'S'.$user_id.time().'.'.$extension;
              // File upload location
              $location = AWS_PATH.'/'.AWS_PATH_FOLDER.'/';
              // Upload file
              $file->move($location,$filename);
              // Remove if file exist
              if(!empty($all_question_one_file_upload)){
                  if(file_exists(AWS_PATH.'/'.$all_question_one_file_upload)){
                      unlink(AWS_PATH.'/'.$all_question_one_file_upload);
                  }
              }
              //Update DB Data
              $update_data = array(
                  'all_question_one_file_upload' => AWS_PATH_FOLDER.'/'.$filename,
                  'updated_by' => $user_id
              );
              //Update Query
              AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update($update_data);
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

