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

use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;

use App\User;

use App\State;
use App\City;
use App\Country;

use App\VenueModel;
use App\ClientModel;
use App\UniversityProgramModel;
use App\Models\ExamScheduleVenueModel;
use App\Models\ExamScheduleFoilModel;
use App\Models\ExamScheduleStudent;

class VenueAdmitCardPrintController extends Controller
{
  public function index(Request $request)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            //$schedule = ExamScheduleModel::all();
          $schedule = ExamScheduleModel::from('adm_tran_examination_schedule as es')
          ->leftJoin('adm_tran_exam_schedule_student as ess', 'es.examination_schedule_id', '=', 'ess.examination_schedule_id')
          ->select('es.examination_schedule_id', 'es.schedule_title','es.is_active', DB::raw('COUNT(ess.exam_schedule_student_id) as student_count'))
          ->where('es.client_id', Auth::user()->client_id)
          ->groupBy('es.examination_schedule_id', 'es.schedule_title')
          ->orderByDesc('es.examination_schedule_id');

          if($request->input('examination_schedule_id'))
          {
            $schedule = $schedule->where('es.examination_schedule_id', $request->input('examination_schedule_id'));
          }
          
          if ($request->input('search.value')) {
            $schedule = $schedule->get();
          }

            if(permissionCheck(['print_admit_card', 'All Permission'])){
              $print_admit_card = true;
            } else{
              $print_admit_card = false;
            }

            return DataTables::of($schedule)
            ->addIndexColumn()
            ->addColumn('action', function($row) use($print_admit_card){
              if($print_admit_card){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route("admit_card_print.individual_admin_card_print",$row->examination_schedule_id).'" class="dropdown-item change-status" data-action=>'."Individual Print".'</a>

                          <div class="dropdown-divider"></div>
                            
                          <a href="'.route("admit_card_print.all_card_print",$row->examination_schedule_id).'" class="dropdown-item change-status" data-action=>'."Print All".'</a>                      

                        </div>
                      </div>';
              }
              return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
      } 
      else
      {
        if(!permissionCheck(['print_admit_card', 'All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['title'] = __('adminstaticword.Print').' '.__('adminstaticword.Admin').' '.__('adminstaticword.Card');
        return view(view_admin.'.admit_card_print.index', $this->data);
      }
  }
  // public function all_card_print(Request $request, $id)
  // { 
  //     $this->data['schedule_array'] = ExamScheduleStudent::from('adm_tran_exam_schedule_student as ess')->join('adm_tran_examination_schedule as es','es.examination_schedule_id','ess.examination_schedule_id')
  //       // ->leftJoin('adm_mst_gender as g','g.gender_id','ess.gender')
  //       // ->leftJoin('adm_student as ast','ast.system_generte_id','ess.registration_no')
  //       // ->leftJoin('users as u','u.id','ast.user_id')
  //       ->leftJoin('users as u', 'u.identification_number', 'ess.registration_no')
  //       ->leftJoin('adm_mst_gender as g', 'g.gender_id', 'u.gender_id')
  //       ->leftJoin('adm_sync_student_profile_data as spd','spd.enrollment_no','u.identification_number')
  //       ->where('ess.examination_schedule_id', $id)
  //       ->select('ess.*','es.*','g.name as gender_name','spd.fathers_name','u.dob as student_dob')
  //       ->get();

  //     $this->data['client_details'] = ClientModel::find(Auth::User()->client_id);
  //  // if($request->isMethod('post')) {     
  //       $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');
  //       // dd();
  //       return view(view_admin.'.admit_card_print.card_print', $this->data);
  //   //}
  // }

  public function all_card_print_bkp_mousumi(Request $request, $id)
  {
    $exam_schedule_students = DB::table('adm_tran_exam_schedule_student as ess')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'ess.examination_schedule_id')
      ->leftJoin('users as u', 'u.identification_number', '=', 'ess.registration_no')
      ->leftJoin('adm_tran_program_student as ps', 'ps.user_id', '=', 'u.id')
      ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
      ->leftJoin('adm_mst_program as prog', 'prog.program_id', '=', 'ps.program_id')
      ->leftJoin('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
      ->leftJoin('adm_mst_university_program_course as upc', function($join) {
          $join->on('upc.university_program_id', '=', 'up.university_program_id')
                ->where('upc.is_active', '=', 'y');
      })
      ->leftJoin('adm_mst_university_program_course_semester as upcs', function($join) {
          $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->whereColumn('upcs.program_id', '=', 'ps.program_id');
      })
      ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->leftJoin('adm_mst_program as sem', 'sem.program_id', '=', 'upcs.program_id')
      ->leftJoin('adm_mst_gender as g', 'g.gender_id', '=', 'u.gender_id')
      ->leftJoin('adm_sync_student_profile_data as spd', 'spd.enrollment_no', '=', 'u.identification_number')
      ->leftjoin('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'ess.registration_no')
      ->leftjoin('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
      ->leftjoin('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')
      ->where('ess.examination_schedule_id', $id)
      ->where('t.is_active', 'y')
      ->select(
          'ess.*',
          'u.id as user_id',
          'u.full_name',
          'u.user_img',
          'u.signature_img',
          'u.dob as student_dob',
          'g.name as gender_name',
          'spd.fathers_name',
          'ps.university_program_id',
          'ps.program_id',
          'ps.term_id',
          'up.name as program_name',
          'prog.name as current_semester_name',
          't.term_name',
          't.academic_year',
          'c.mst_courses_id',
          'c.course_code',
          'c.course_name',
          'sem.name as semester_name',
          'atsac.*',
          'u.identification_number_of',
          'ace.signature as asst_controller_signature',
          'ce.signature as controller_examination_signature'
      )
      ->orderBy('u.full_name')
      ->orderBy('c.course_code')
      ->get();

    $schedule_array = $exam_schedule_students->groupBy('registration_no');

    $this->data['schedule_array'] = $schedule_array;
    $this->data['client_details'] = ClientModel::find(Auth::user()->client_id);
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    return view(view_admin.'.admit_card_print.card_print', $this->data);
  }

  public function all_card_print(Request $request, $id, $university_program_id = null, $program_id = null)
  {
    $exam_schedule_students = DB::table('adm_tran_exam_schedule_student as ess')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'ess.examination_schedule_id')
      ->leftJoin('users as u', 'u.identification_number', '=', 'ess.registration_no')
      ->leftJoin('adm_tran_program_student as ps', 'ps.user_id', '=', 'u.id')
      ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
      ->leftJoin('adm_mst_program as prog', 'prog.program_id', '=', 'ps.program_id')
      ->leftJoin('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
      ->leftJoin('adm_mst_university_program_course as upc', function($join) {
          $join->on('upc.university_program_id', '=', 'up.university_program_id')
                ->where('upc.is_active', '=', 'y');
      })
      ->leftJoin('adm_mst_university_program_course_semester as upcs', function($join) {
          $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->whereColumn('upcs.program_id', '=', 'ps.program_id');
      })
      ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->leftJoin('adm_mst_program as sem', 'sem.program_id', '=', 'upcs.program_id')
      ->leftJoin('adm_mst_gender as g', 'g.gender_id', '=', 'u.gender_id')
      ->leftJoin('adm_sync_student_profile_data as spd', 'spd.enrollment_no', '=', 'u.identification_number')
      ->leftjoin('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'ess.registration_no')
      ->leftjoin('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
      ->leftjoin('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')
      ->where('ess.examination_schedule_id', $id)
      ->where('t.is_active', 'y')
      ->select(
          'ess.*',
          'u.id as user_id',
          'u.full_name',
          'u.user_img',
          'u.signature_img',
          'u.dob as student_dob',
          'g.name as gender_name',
          'spd.fathers_name',
          'ps.university_program_id',
          'ps.program_id',
          'ps.term_id',
          'up.name as program_name',
          'prog.name as current_semester_name',
          't.term_name',
          't.academic_year',
          'c.mst_courses_id',
          'c.course_code',
          'c.course_name',
          'sem.name as semester_name',
          'atsac.*',
          'u.identification_number_of',
          'ace.signature as asst_controller_signature',
          'ce.signature as controller_examination_signature',
      );
      if ($university_program_id) {
          $exam_schedule_students->where('ps.university_program_id', $university_program_id);
      }

      if ($program_id) {
          $exam_schedule_students->where('ps.program_id', $program_id);
      }

       $exam_schedule_students = $exam_schedule_students
      ->orderBy('u.full_name')
      ->orderBy('c.course_code')
      ->get();

    $schedule_array = $exam_schedule_students->groupBy('registration_no');

    $this->data['schedule_array'] = $schedule_array;
    $this->data['examination_schedule_id'] = $id;
    $this->data['client_details'] = ClientModel::find(Auth::user()->client_id);
    $this->data['programs'] = UniversityProgramModel::getClientProgram();
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    $this->data['university_program_id'] = $university_program_id;
    $this->data['program_id'] = $program_id;
    // $this->data['term_categories'] = ProgramModel::getClientProgram();
    // dd($this->data['term_categories']);

    if ($university_program_id) {
        // Get university program details
        $program_details = UniversityProgramModel::where('client_id', Auth::user()->client_id)
            ->where('university_program_id', $university_program_id)
            ->first();

        if ($program_details && $program_details->duration) {
            $this->data['term_categories'] = ProgramModel::where('client_id', Auth::user()->client_id)
                ->where('program_id', '<=', $program_details->duration)
                ->where('is_active', 'y')
                ->orderBy('program_id', 'asc')
                ->get();
        } else {
            $this->data['term_categories'] = ProgramModel::where('client_id', Auth::user()->client_id)
                ->where('is_active', 'y')
                ->get();
        }
    } else {
        $this->data['term_categories'] = ProgramModel::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->get();
    }

    return view(view_admin.'.admit_card_print.card_print', $this->data);
  }

  public function get_venue_by_schedule_details_id(Request $request)
  {      
        $venues_result = ExamScheduleVenueModel::from('adm_tran_exam_schedule_venue as esv')
        ->join('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
        ->select('v.name as venue_name', 'v.venue_id')
        ->where('esv.examination_schedule_details_id', $request->examination_schedule_details_id)
        ->get();

        if(!empty($venues_result))
        {
          return \Response::json(
            [
              'status' => 'true',
              'result'=>$venues_result
            ]
          );
        }
        else
        {
          return \Response::json(
            [
              'status' => 'error'
            ]
          );
        }
  }
  public function get_foil_by_venue_id(Request $request)
  {
    $foil_result = ExamScheduleFoilModel::where('examination_schedule_details_id', $request->examination_schedule_details_id)
    ->where('venue_id', $request->foil_id)
    ->get();
    if(!empty($foil_result))
    {
      return \Response::json(
        [
          'status' => 'true',
          'result'=>$foil_result
        ]
      );
    }
    else
    {
      return \Response::json(
        [
          'status' => 'error'
        ]
      );
    }
  }

  public function block_wise_admin_card_print(Request $request)
  {
        $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');
        return view(view_admin.'.admit_card_print.block_wise_admin_card_print', $this->data);
  }
  public function individual_admin_card_print(Request $request,$id)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            //$schedule = ExamScheduleModel::all();

          $schedule = ExamScheduleStudent::from('adm_tran_exam_schedule_student as ess')
          ->join('adm_tran_examination_schedule as es', 'ess.examination_schedule_id', '=', 'es.examination_schedule_id')
          ->select('ess.*', 'es.schedule_title')
          ->where('ess.examination_schedule_id', $id)
          ->get();


          // $schedule = DB::table('adm_tran_examination_schedule as es')
          // ->leftJoin('adm_tran_exam_schedule_student as ess', 'es.examination_schedule_id', '=', 'ess.examination_schedule_id')
          // ->select('es.examination_schedule_id', 'es.schedule_title','es.is_active', DB::raw('COUNT(ess.exam_schedule_student_id) as student_count'))
          // ->groupBy('es.examination_schedule_id', 'es.schedule_title')
          // ->get();
                  

            return DataTables::of($schedule)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                          </a>
            
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="'.route("admit_card_print.individual_card_print", ['id' => $row->exam_schedule_student_id,]).'" class="dropdown-item change-status" data-action="Print">Print</a>                
                          </div>
                        </div>';
            
                return $btn;
            })
          
            ->rawColumns(['action'])
            ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }
      } 
      else
      {
        $this->data['schedule_details'] = ExamScheduleModel::where('examination_schedule_id', $id)->first();

        $this->data['id'] = $id;

        $this->data['title'] = __('adminstaticword.Print').' '.__('adminstaticword.Admin').' '.__('adminstaticword.Card');
        return view(view_admin.'.admit_card_print.individual_admin_card_print', $this->data);
      }
  }

  // public function individual_card_print(Request $request, $id)
  // { 
  //   // $this->data['schedule'] = DB::table('adm_tran_exam_schedule_student as ess')->join('adm_tran_examination_schedule as es','es.examination_schedule_id','ess.examination_schedule_id')
  //   //   ->leftJoin('adm_mst_gender as g','g.gender_id','ess.gender')
  //   //   ->leftJoin('adm_student as ast','ast.system_generte_id','ess.registration_no')
  //   //   ->leftJoin('users as u','u.id','ast.user_id')
  //   //   ->leftJoin('adm_sync_student_profile_data as spd','spd.enrollment_no','u.identification_number')
  //   //   ->where('ess.exam_schedule_student_id', $id)
  //   //   ->select('ess.*','es.*','g.name as gender_name','spd.fathers_name')
  //   //   ->first();

  //   $this->data['schedule'] = ExamScheduleStudent::from('adm_tran_exam_schedule_student as ess')
  //   ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'ess.examination_schedule_id')
  //   ->leftJoin('users as u', 'u.identification_number', 'ess.registration_no')
  //   ->leftJoin('adm_mst_gender as g', 'g.gender_id', 'u.gender_id')
  //   ->leftJoin('adm_sync_student_profile_data as spd', 'spd.enrollment_no', 'u.identification_number')
  //   ->where('ess.exam_schedule_student_id', $id)
  //   ->select('ess.*', 'es.*', 'g.name as gender_name', 'spd.fathers_name', 'u.dob as student_dob')
  //   ->first();

    
  //   $this->data['client_details'] = ClientModel::getPerInfo();
          
  //   //$this->data['registration_no'] = $this->data['schedule']->registration_no ?? 'N/A';

  //   $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');
  //   return view(view_admin.'.admit_card_print.individual_card_print', $this->data);
    
  // }

  public function individual_card_print(Request $request, $id)
  {
    $student_schedule = ExamScheduleStudent::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_exam_schedule_student.examination_schedule_id')
      ->leftJoin('users as u', 'u.identification_number', '=', 'adm_tran_exam_schedule_student.registration_no')
      ->leftJoin('adm_tran_program_student as ps', 'ps.user_id', '=', 'u.id')
      ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
      ->leftJoin('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
      ->leftJoin('adm_mst_program as prog', 'prog.program_id', '=', 'ps.program_id')
      ->leftJoin('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
      ->leftJoin('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->leftJoin('adm_mst_program as sem', 'sem.program_id', '=', 'upcs.program_id')
      ->leftjoin('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'adm_tran_exam_schedule_student.registration_no')
      ->leftjoin('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
      ->leftjoin('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')
      ->where('adm_tran_exam_schedule_student.exam_schedule_student_id', $id)
      ->where('t.is_active', 'y')
      ->where('upc.is_active', 'y')
      ->whereColumn('upcs.program_id', 'ps.program_id')
      ->select(
          'adm_tran_exam_schedule_student.*',
          'es.examination_schedule_id',
          'u.user_img',
          'u.full_name',
          'u.signature_img',
          'ps.user_id',
          'ps.university_program_id',
          'ps.program_id',
          'ps.term_id',
          'up.name as program_name',
          'prog.name as current_semester_name',
          't.term_name',
          't.academic_year',
          'c.mst_courses_id',
          'c.course_code',
          'c.course_name',
          'sem.name as semester_name',
          'atsac.*',
          'u.identification_number_of',
          'ace.signature as asst_controller_signature',
          'ce.signature as controller_examination_signature'
      )
      ->get();

    // dd($student_schedule);

    $this->data['student'] = $student_schedule;
    $this->data['client_details'] = ClientModel::getPerInfo();
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    return view(view_student . '.exam_enrollment.admit_card', $this->data);
  }
  
}
