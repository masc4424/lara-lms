<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleFoilModel;

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;

use App\ExaminationModel;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\VenueModel;


class VenuePrintAttendanceSheetController extends Controller
{
  public function index(Request $request)
  { 
    if ($request->ajax())
    {
      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT adm_tran_exam_schedule_foil.exam_schedule_foil_id,count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student,count(aes.assign_exam_student_id) as present_student,v.name as venue_name,CONCAT(c.title, " (", c.course_code, ")") as course_name,adm_tran_exam_schedule_foil.foil_no,es.schedule_title 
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
          `es`.`client_id` = '.Auth::user()->client_id.'
          GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
          ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC;';

      $result =  DB::select($sql);
      

    
    //dd($result);
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row){
              $btn = '<a href="'.route('attendance_sheet_print.print',[$row->exam_schedule_foil_id]).'" class="btn btn-primary btn-sm" data-title="Student Attendance" target="_blank">Print</a>

              ';
          return $btn;
        })

        ->addColumn('student', function($row){
              //$btn = $row->total_foil_student.'/'.$row->present_student;
              $btn = $row->total_foil_student;
          return $btn;
        })
      
      
      ->rawColumns(['action'])
      ->make(true);

      } else {
        if(!permissionCheck(['print_attendance_sheet', 'All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        $this->data['order'] =  0;

        return view(view_admin.'.attendance_sheet_print.index',$this->data);

      }
  }

  public function studentAttendance(Request $request, $foil_id)
  {
    if ($request->ajax())
    {
      $current_datetime = date('Y-m-d H:i:s');
      $sql = 'SELECT
      adm_tran_exam_schedule_foil.exam_schedule_foil_id
      
      ,v.name as venue_name
      ,CONCAT(c.title, " (", c.course_code, ")") as course_name
      ,adm_tran_exam_schedule_foil.foil_no
      ,es.schedule_title
      ,ess.full_name
      ,ess.phone_no
      ,ess.registration_no
      ,ess.exam_schedule_student_id
      ,aes.attendence_status
      ,frqp.foil_registration_question_papper_id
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
      LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
            
      join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 

      join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
      WHERE
      `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foil_id.'
      AND (aes.attendence_status = "i" or aes.attendence_status is null);';

      $result =  DB::select($sql);
      
    

        return DataTables::of($result)
        ->addIndexColumn()
        ->addColumn('action', function($row){        
          $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route('attendance_sheet_print.print',[$row->exam_schedule_student_id]).'" class="dropdown-item change-status" data-action=>'."Print".'</a>                

                        </div>
                      </div>';
          return $btn;
        })        
        ->rawColumns(['action'])
        ->make(true);

    }
    else
    {
      $this->data['order'] =  0;
      $exam_paper = ExamScheduleFoilModel::getExamPaperByFoil($foil_id);
      $this->data['exam_paper'] =$exam_paper;
      $this->data['foil_id'] =$foil_id;
      return view(view_admin.'.attendance_sheet_print.student_Attendance_mark',$this->data);
    }
    
  }

  public function print(Request $request,$id)
  {


    $sql = 'SELECT adm_tran_exam_schedule_foil.exam_schedule_foil_id,v.name as venue_name,CONCAT(c.title, " (", c.course_code, ")") as course_name,adm_tran_exam_schedule_foil.foil_no,es.schedule_title,sac.admit_card_no,ess.registration_no,ess.full_name, slot.date as date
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

      JOIN `adm_tran_schedule_admit_card` as sac 
      ON
      sac.registration_no = ess.registration_no AND sac.examination_schedule_id = ess.examination_schedule_id
        
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
    LEFT JOIN adm_tran_examination_schedule_slot as slot 
    ON
    `esd`.`examination_schedule_details_id` = `slot`.`examination_schedule_details_id`

    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 

    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.'
        and adm_tran_exam_schedule_foil.exam_schedule_foil_id = '.$id;

    $this->data['schedule_array'] =  DB::select($sql);

    //dd($result);


    /*$this->data['schedule_array'] = DB::table('adm_tran_exam_schedule_student as ess')
      ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','ess.examination_schedule_id')
      ->join('adm_tran_schedule_admit_card as sac', 'sac.registration_no', 'ess.registration_no')
      ->where('ess.examination_schedule_id', $id)
      ->get();*/
    $this->data['title'] = __('adminstaticword.Attendance').' '.__('adminstaticword.Sheet').' '.__('adminstaticword.Print');
    return view(view_admin.'.attendance_sheet_print.sheet_print', $this->data);
  }

  

  
}
