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
use App\ClientModel;


class VenuePrintAttendanceSheetController extends Controller
{
  // public function index(Request $request)
  // { 
  //   if ($request->ajax())
  //   {
  //     $examination_schedule_id = $request->input('examination_schedule_id');
  //     $university_program_id = $request->input('university_program_id');
  //     $program_id = $request->input('program_id');
  //     $course_id = $request->input('mst_courses_id');

  //     $current_datetime = date('Y-m-d H:i:s');
  //     $sql = 'SELECT adm_tran_exam_schedule_foil.exam_schedule_foil_id,count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student,count(aes.assign_exam_student_id) as present_student,v.name as venue_name,CONCAT(c.title, " (", c.course_code, ")") as course_name,adm_tran_exam_schedule_foil.foil_no,es.schedule_title 
  //     FROM
  //     `adm_tran_exam_schedule_foil`
  //     JOIN `adm_tran_examination_schedule_details` AS `esd`
  //     ON
  //     `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
  //     JOIN `adm_tran_examination_schedule` AS `es`
  //     ON
  //     `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
  //     JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
  //     ON
  //     `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
  //     JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 

  //     join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
    
  //     join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 
      
        
  //     LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"



  //     WHERE
  //         `es`.`client_id` = '.Auth::user()->client_id;

  //     if (!empty($examination_schedule_id)) {
  //         $sql .= ' AND es.examination_schedule_id = '.(int)$examination_schedule_id;
  //     }

  //     if (!empty($university_program_id)) {
  //         $sql .= ' AND ess.university_program_id = '.(int)$university_program_id;
  //     }

  //     if (!empty($program_id)) {
  //         $sql .= ' AND ess.program_id = '.(int)$program_id;
  //     }

  //     if (!empty($course_id)) {
  //         $sql .= ' AND esd.mst_courses_id = '.(int)$course_id;
  //     }

  //     $sql .= ' GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
  //         ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC';

  //     $result =  DB::select($sql);
      

    
  //   //dd($result);
  //   return DataTables::of($result)
  //     ->addIndexColumn()

  //     ->addColumn('action', function($row){
  //             $btn = '<a href="'.route('attendance_sheet_print.print',[$row->exam_schedule_foil_id]).'" class="btn btn-primary btn-sm" data-title="Student Attendance" target="_blank">Print</a>

  //             ';
  //         return $btn;
  //       })

  //       ->addColumn('student', function($row){
  //             //$btn = $row->total_foil_student.'/'.$row->present_student;
  //             $btn = $row->total_foil_student;
  //         return $btn;
  //       })
      
      
  //     ->rawColumns(['action'])
  //     ->make(true);

  //     } else {
  //       if(!permissionCheck(['print_attendance_sheet', 'All Permission'])){
  //         return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
  //       }
  //       $this->data['order'] =  0;
  //       $this->data['examination_schedules'] = ExamScheduleModel::getScheduleList();

  //               // Add these lines to pass the variables
  //       $this->data['university_program_id'] = $request->input('university_program_id', null);
  //       $this->data['program_id'] = $request->input('program_id', null);
  //       $this->data['examination_schedule_id'] = $request->input('examination_schedule_id', null);

  //       return view(view_admin.'.attendance_sheet_print.index',$this->data);

  //     }
  // }

  public function index(Request $request)
  {
    if (!permissionCheck(['print_attendance_sheet', 'All Permission'])) {
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $examination_schedule_id = $request->input('examination_schedule_id');
    $university_program_id   = $request->input('university_program_id');
    $program_id              = $request->input('program_id');
    $course_id               = $request->input('mst_courses_id');
    $datetime                = $request->input('datetime');

    if ($request->ajax()) 
    {
      if (empty($examination_schedule_id)) {
        return DataTables::of(collect([]))->make(true);
      }

      $query = DB::table('adm_tran_exam_schedule_foil as f')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'f.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'f.exam_schedule_foil_id')
        ->join('adm_tran_exam_schedule_student as ess', function($join) {
            $join->on('ess.registration_no', '=', 'frqp.registration_no')
                  ->on('ess.examination_schedule_id', '=', 'ess.examination_schedule_id');
        })
        ->join('adm_mst_courses as c','c.mst_courses_id', '=', 'esd.mst_courses_id')
        ->join('adm_tran_venue as v', 'v.venue_id', '=', 'f.venue_id')
        ->leftjoin('adm_tran_examination_schedule_slot as atess', 'atess.examination_schedule_details_id', 'esd.examination_schedule_details_id')
        ->leftJoin('adm_tran_assign_exam_student as aes', function($join) {
            $join->on('aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                  ->where('aes.attendence_status', '=', 'p');
        })
        ->where('es.client_id', Auth::user()->client_id);

      if ($examination_schedule_id) {
        $query->where('es.examination_schedule_id', $examination_schedule_id);
      }

      if ($university_program_id){
        $query->where('ess.university_program_id', $university_program_id);
      }

      if ($program_id) {
        $query->where('ess.program_id', $program_id);
      }

      if ($course_id) {
        $query->where('esd.mst_courses_id', $course_id);
      }

      if ($datetime) {
        $dateTimeParts = explode(' ', $datetime);
        $dateOnly = $dateTimeParts[0];
        $timeOnly = $dateTimeParts[1];
        
        $formattedDate = \Carbon\Carbon::createFromFormat('d-m-Y', $dateOnly)->format('Y-m-d');
          
        $query->whereDate('atess.date', '=', $formattedDate)->where('atess.start_time', '=', $timeOnly);
      }

      $result = $query->select(
              'f.exam_schedule_foil_id',
              DB::raw('COUNT(f.exam_schedule_foil_id) AS total_foil_student'),
              DB::raw('COUNT(aes.assign_exam_student_id) AS present_student'),
              'v.name as venue_name',
              DB::raw('CONCAT(c.name, " (", c.course_code, ")") as course_name'),
              'f.foil_no',
              'es.schedule_title'
          )
          ->groupBy('f.exam_schedule_foil_id')
          ->orderBy('f.exam_schedule_foil_id', 'DESC')
          ->get();

      return DataTables::of($result)
          ->addIndexColumn()
          ->addColumn('student', function($row){
              $btn = $row->total_foil_student;
            return $btn;
          })
          ->addColumn('action', function ($row) {
              $url = route('attendance_sheet_print.print', [$row->exam_schedule_foil_id]);
              return '<a href="' . $url . '" class="btn btn-primary btn-sm">Print</a>';
          })
          ->rawColumns(['action'])
          ->make(true);
    } 
    else 
    {
      $this->data['examination_schedules']     = ExamScheduleModel::getScheduleList();
      $this->data['university_program_id']     = $university_program_id;
      $this->data['program_id']                = $program_id;
      $this->data['examination_schedule_id']   = $examination_schedule_id;

      return view(view_admin . '.attendance_sheet_print.index', $this->data);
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

  // public function print(Request $request,$id)
  // {


  //   $sql = 'SELECT adm_tran_exam_schedule_foil.exam_schedule_foil_id,v.name as venue_name,CONCAT(c.title, " (", c.course_code, ")") as course_name,adm_tran_exam_schedule_foil.foil_no,es.schedule_title,sac.admit_card_no,ess.registration_no,ess.full_name, slot.date as date
  //     FROM
  //     `adm_tran_exam_schedule_foil`
  //     JOIN `adm_tran_examination_schedule_details` AS `esd`
  //     ON
  //     `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
  //     JOIN `adm_tran_examination_schedule` AS `es`
  //     ON
  //     `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
     

  //     JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
  //     ON
  //     `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
  //     JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 

  //     JOIN `adm_tran_schedule_admit_card` as sac 
  //     ON
  //     sac.registration_no = ess.registration_no AND sac.examination_schedule_id = ess.examination_schedule_id
        
  //   LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
  //   LEFT JOIN adm_tran_examination_schedule_slot as slot 
  //   ON
  //   `esd`.`examination_schedule_details_id` = `slot`.`examination_schedule_details_id`

  //   join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 

  //   join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 

  //   WHERE
  //       `es`.`client_id` = '.Auth::user()->client_id.'
  //       and adm_tran_exam_schedule_foil.exam_schedule_foil_id = '.$id;

  //   $this->data['schedule_array'] =  DB::select($sql);

  //   //dd($result);


  //   /*$this->data['schedule_array'] = DB::table('adm_tran_exam_schedule_student as ess')
  //     ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','ess.examination_schedule_id')
  //     ->join('adm_tran_schedule_admit_card as sac', 'sac.registration_no', 'ess.registration_no')
  //     ->where('ess.examination_schedule_id', $id)
  //     ->get();*/

  //   // Separate query for course details
  //   $courseQuery = 'SELECT 
  //       c.title as course_name,
  //       c.course_code,
  //       c.mst_courses_id,
  //       p.name as semester_name
  //   FROM adm_tran_exam_schedule_foil as esf
  //   JOIN adm_tran_examination_schedule_details as esd 
  //       ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
  //   JOIN adm_tran_examination_schedule as es 
  //       ON es.examination_schedule_id = esd.examination_schedule_id
  //   JOIN courses as c 
  //       ON c.mst_courses_id = esd.mst_courses_id
  //   JOIN adm_mst_program as p
  //       ON p.program_id = c.program_id
  //   WHERE esf.exam_schedule_foil_id = '.$id.'
  //       AND es.client_id = '.Auth::user()->client_id;

  //   $courseData = DB::select($courseQuery);
  //   $this->data['course_name'] = !empty($courseData) ? $courseData[0]->course_name : '';
  //   $this->data['course_code'] = !empty($courseData) ? $courseData[0]->course_code : '';
  //   $this->data['semester_name'] = !empty($courseData) ? $courseData[0]->semester_name : '';

  //   // Separate query for venue details
  //   $venueQuery = 'SELECT 
  //       v.name as venue_name
  //   FROM adm_tran_exam_schedule_foil as esf
  //   JOIN adm_tran_venue as v 
  //       ON v.venue_id = esf.venue_id
  //   JOIN adm_tran_examination_schedule_details as esd 
  //       ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
  //   JOIN adm_tran_examination_schedule as es 
  //       ON es.examination_schedule_id = esd.examination_schedule_id
  //   WHERE esf.exam_schedule_foil_id = '.$id.'
  //       AND es.client_id = '.Auth::user()->client_id;

  //   $venueData = DB::select($venueQuery);
  //   $this->data['venue_name'] = !empty($venueData) ? $venueData[0]->venue_name : '';

  //   // Separate query for exam schedule details
  //   $examScheduleQuery = 'SELECT 
  //       es.start_date as exam_start_date,
  //       es.schedule_title
  //   FROM adm_tran_exam_schedule_foil as esf
  //   JOIN adm_tran_examination_schedule_details as esd 
  //       ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
  //   JOIN adm_tran_examination_schedule as es 
  //       ON es.examination_schedule_id = esd.examination_schedule_id
  //   WHERE esf.exam_schedule_foil_id = '.$id.'
  //       AND es.client_id = '.Auth::user()->client_id;

  //   $examScheduleData = DB::select($examScheduleQuery);
  //   $this->data['exam_start_date'] = !empty($examScheduleData) ? $examScheduleData[0]->exam_start_date : '';
  //   $this->data['schedule_title'] = !empty($examScheduleData) ? $examScheduleData[0]->schedule_title : '';

  //   // Format the date
  //   if ($this->data['exam_start_date']) {
  //       $this->data['formatted_exam_date'] = date('d.m.Y', strtotime($this->data['exam_start_date']));
  //   } else {
  //       $this->data['formatted_exam_date'] = '';
  //   }

  //   $this->data['client_info'] = ClientModel::getPerInfo();
  //   $this->data['total_students'] = count($this->data['schedule_array']);
  //   $this->data['title'] = __('adminstaticword.Attendance').' '.__('adminstaticword.Sheet').' '.__('adminstaticword.Print');
  //   return view(view_admin.'.attendance_sheet_print.sheet_print', $this->data);
  // }

  public function print(Request $request, $id)
  {
    $scheduleArray = DB::table('adm_tran_foil_registration_question_papper AS frqp')
      ->join('adm_tran_exam_schedule_foil AS esf', 'esf.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
      ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 'frqp.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_tran_schedule_admit_card AS sac', function ($join) {
          $join->on('sac.registration_no', '=', 'frqp.registration_no');
          $join->on('sac.examination_schedule_id', '=', 'es.examination_schedule_id');
      })
      ->join('users AS u', 'u.identification_number', '=', 'sac.registration_no')
      ->leftJoin('adm_tran_exam_schedule_room_alloted_student AS ras', function ($join) {
          $join->on('ras.admit_card_number', '=', 'sac.admit_card_number');
          $join->on('ras.examination_schedule_details_id', '=', 'frqp.examination_schedule_details_id');
      })
      ->where('es.client_id', Auth::user()->client_id)
      ->where('frqp.exam_schedule_foil_id', $id)
      ->select(
          'frqp.registration_no',
          'esf.exam_schedule_foil_id',
          'esf.foil_no',
          'es.schedule_title',
          'sac.admit_card_no as final_admit_no',
          'sac.admit_card_number as final_admit_num',
          'u.full_name'
      )
      ->orderBy('frqp.foil_registration_question_papper_id', 'asc')
      ->orderBy('sac.admit_card_number', 'asc')
      ->get();

    // dd($scheduleArray);

    $this->data['header_info'] = [
      'serial_from'   => 1,
      'serial_to'     => 17,
      'course_name'   => 'B. Tech (CSE)',
      'semester'      => 'SEM-2',
      'paper_name'    => 'Physics',
      'paper_code'    => 'RCC-BSC-PH-201',
      'date_of_exam'  => '03.06.2025',
      'half'          => '1ST',
      'room_no'       => 'N006',
    ];

    $this->data['schedule_array'] = $scheduleArray;
    $this->data['client_details']   = ClientModel::getPerInfo();
    $this->data['total_students'] = count($scheduleArray);
    $this->data['title'] = __('Attendance Sheet Print');

    return view(view_admin.'.attendance_sheet_print.sheet_print', $this->data);
  }


  public function bulkPrint(Request $request)
  {
    $ids = explode(",", $request->ids);

    $scheduleArray = DB::table('adm_tran_foil_registration_question_papper AS frqp')
        ->join('adm_tran_exam_schedule_foil AS esf', 'esf.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 'frqp.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_tran_schedule_admit_card AS sac', function ($join) {
            $join->on('sac.registration_no', '=', 'frqp.registration_no');
            $join->on('sac.examination_schedule_id', '=', 'es.examination_schedule_id');
        })
        ->join('users AS u', 'u.identification_number', '=', 'sac.registration_no')
        ->leftJoin('adm_tran_exam_schedule_room_alloted_student AS ras', function ($join) {
            $join->on('ras.admit_card_number', '=', 'sac.admit_card_number');
            $join->on('ras.examination_schedule_details_id', '=', 'frqp.examination_schedule_details_id');
        })
        ->where('es.client_id', Auth::user()->client_id)
        ->whereIn('frqp.exam_schedule_foil_id', $ids)
        ->select(
            'frqp.registration_no',
            'esf.exam_schedule_foil_id',
            'esf.foil_no',
            'es.schedule_title',
            'sac.admit_card_no as final_admit_no',
            'sac.admit_card_number as final_admit_num',
            'u.full_name'
        )
        ->orderBy('frqp.exam_schedule_foil_id')
        ->orderBy('frqp.foil_registration_question_papper_id', 'asc')
        ->orderBy('sac.admit_card_number', 'asc')
        ->get();

    $grouped = $scheduleArray->groupBy('exam_schedule_foil_id');
    $bulk_data = [];

    foreach ($grouped as $foil_id => $rows) {
      $bulk_data[] = [
        'header_info' => [
          'serial_from'   => 1,
          'serial_to'     => count($rows),
          'course_name'   => 'B. Tech (CSE)',
          'semester'      => 'SEM-2',
          'paper_name'    => 'Physics',
          'paper_code'    => 'RCC-BSC-PH-201',
          'date_of_exam'  => '03.06.2025',
          'half'          => '1ST',
          'room_no'       => 'N006',
        ],
        'schedule_array' => $rows
      ];
    }

    $this->data['bulk_data'] = $bulk_data;
    $this->data['client_details']   = ClientModel::getPerInfo();
    $this->data['title'] = __('Attendance Sheet Print');

    return view(view_admin . '.attendance_sheet_print.sheet_print_bulk', $this->data);
  }
}
