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

class SheetMatrixController extends Controller
{
  public function index(Request $request)
  { 




    if ($request->ajax())
    {
     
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
        
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"

    join courses as c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id 
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.'
        GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id
        ORDER BY adm_tran_exam_schedule_foil.exam_schedule_foil_id DESC;';


    $result =  DB::select($sql);
      

    
    //dd($result);
    if(permissionCheck(['view_sheet_matrix','All Permission'])) {
      $view_sheet_matrix = true;
    } else{
      $view_sheet_matrix = false;
    }
    if(permissionCheck(['create_sheet_matrix','All Permission'])) {
      $create_sheet_matrix = true;
    } else{
      $create_sheet_matrix = false;
    }
    return DataTables::of($result)
      ->addIndexColumn()

      ->addColumn('action', function($row) use($view_sheet_matrix, $create_sheet_matrix){
        $btn = '';
        if($view_sheet_matrix) {
            $btn = '<a href="'.route('sheet_matrix.view',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-icon " data-title="Student Attendance"><i class="text-primary ti ti-eye"></i></a>';
        }
        if($create_sheet_matrix) {
            $btn .= '<a href="'.route('sheet_matrix.create',[$row->exam_schedule_foil_id]).'" class="btn btn-sm btn-icon " data-title="Student Attendance"><i class="text-primary ti ti-plus"></i></a>';
          }
          return $btn;
        })
       
        ->addColumn('student', function($row){

              //$btn = $row->total_foil_student.'/'.$row->present_student;
          $btn = $row->total_foil_student;
            
          return $btn;
        })
      
      
      ->rawColumns(['action','add_btn'])
      ->make(true);

      } else {
        if(!permissionCheck(['seat_matrix', 'All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        $this->data['order'] =  0;
        return view(view_admin.'.sheet_matrix.index',$this->data);

      }
  }


    public function create(Request $request, $id)
    {
      if($request->isMethod('post')) {
        $data = [
          'name' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          unset($input['_token']);
          // $data = ResultTemplateModel::insertGetId($input);
          if($data)
          {
            DB::commit();
            Session::flash('success',trans('flash.Added',['module'=>'Seat']));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$input['name']]));
            return redirect()->route('sheet_matrix.index');
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } else {
        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Sheet').' '.__('adminstaticword.Matrix');
        $this->data['parent_title'] = __('adminstaticword.Sheet');
        $this->data['route_list'] = route('sheet_matrix.index');     
        return view(view_admin.'.sheet_matrix.form',$this->data);
      }
    }


  public function sheetMatrixView(Request $request,$id)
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

    join courses as c on c.mst_courses_id = esd.mst_courses_id 
    join adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id 

    WHERE
        `es`.`client_id` = '.Auth::user()->client_id.'
        and adm_tran_exam_schedule_foil.exam_schedule_foil_id = '.$id;

    $this->data['schedule_array'] =  DB::select($sql);
    $this->data['client_details'] = ClientModel::find(Auth::User()->client_id);

    $this->data['title'] = __('adminstaticword.Sheet').' '.__('adminstaticword.Matrix').' '.__('adminstaticword.View');
        return view(view_admin.'.sheet_matrix.view_sheet_matrix', $this->data);
  }

  

  
}
