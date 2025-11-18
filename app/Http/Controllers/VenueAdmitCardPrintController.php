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

  public function all_card_print_bkp(Request $request, $id, $university_program_id = null, $program_id = null)
  {
    $exam_schedule_students = ExamScheduleStudent::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_exam_schedule_student.examination_schedule_id')
      ->join('users as u', 'u.identification_number', '=', 'adm_tran_exam_schedule_student.registration_no')
      ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
      ->join('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'adm_tran_exam_schedule_student.registration_no')
      ->join('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
      ->join('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')

      ->leftJoin('adm_mst_courses as c1', 'c1.mst_courses_id', 'adm_tran_exam_schedule_student.sub_1')
      ->leftJoin('adm_mst_courses as c2', 'c2.mst_courses_id', 'adm_tran_exam_schedule_student.sub_2')
      ->leftJoin('adm_mst_courses as c3', 'c3.mst_courses_id', 'adm_tran_exam_schedule_student.sub_3')
      ->leftJoin('adm_mst_courses as c4', 'c4.mst_courses_id', 'adm_tran_exam_schedule_student.sub_4')
      ->leftJoin('adm_mst_courses as c5', 'c5.mst_courses_id', 'adm_tran_exam_schedule_student.sub_5')
      ->leftJoin('adm_mst_courses as c6', 'c6.mst_courses_id', 'adm_tran_exam_schedule_student.sub_6')
      ->leftJoin('adm_mst_courses as c7', 'c7.mst_courses_id', 'adm_tran_exam_schedule_student.sub_7')
      ->leftJoin('adm_mst_courses as c8', 'c8.mst_courses_id', 'adm_tran_exam_schedule_student.sub_8')
      ->leftJoin('adm_mst_courses as c9', 'c9.mst_courses_id', 'adm_tran_exam_schedule_student.sub_9')
      ->leftJoin('adm_mst_courses as c10', 'c10.mst_courses_id', 'adm_tran_exam_schedule_student.sub_10')
      ->leftJoin('adm_mst_courses as c11', 'c11.mst_courses_id', 'adm_tran_exam_schedule_student.sub_11')
      ->leftJoin('adm_mst_courses as c12', 'c12.mst_courses_id', 'adm_tran_exam_schedule_student.sub_12')
      ->leftJoin('adm_mst_courses as c13', 'c13.mst_courses_id', 'adm_tran_exam_schedule_student.sub_13')
      ->leftJoin('adm_mst_courses as c14', 'c14.mst_courses_id', 'adm_tran_exam_schedule_student.sub_14')
      ->leftJoin('adm_mst_courses as c15', 'c15.mst_courses_id', 'adm_tran_exam_schedule_student.sub_15')
      ->leftJoin('adm_mst_courses as c16', 'c16.mst_courses_id', 'adm_tran_exam_schedule_student.sub_16')
      ->leftJoin('adm_mst_courses as c17', 'c17.mst_courses_id', 'adm_tran_exam_schedule_student.sub_17')
      ->leftJoin('adm_mst_courses as c18', 'c18.mst_courses_id', 'adm_tran_exam_schedule_student.sub_18')
      ->leftJoin('adm_mst_courses as c19', 'c19.mst_courses_id', 'adm_tran_exam_schedule_student.sub_19')
      ->leftJoin('adm_mst_courses as c20', 'c20.mst_courses_id', 'adm_tran_exam_schedule_student.sub_20')
      ->where('adm_tran_exam_schedule_student.examination_schedule_id', $id)
      ->select(
          'adm_tran_exam_schedule_student.*',
          'es.examination_schedule_id',
          'u.user_img',
          'u.full_name',
          'u.signature_img',
          't.academic_year',
          'atsac.*',
          'u.identification_number_of',
          'ace.signature as asst_controller_signature',
          'ce.signature as controller_examination_signature',

          'c1.course_name as sub_1_name', 'c1.course_code as sub_1_code',
          'c2.course_name as sub_2_name', 'c2.course_code as sub_2_code',
          'c3.course_name as sub_3_name', 'c3.course_code as sub_3_code',
          'c4.course_name as sub_4_name', 'c4.course_code as sub_4_code',
          'c5.course_name as sub_5_name', 'c5.course_code as sub_5_code',
          'c6.course_name as sub_6_name', 'c6.course_code as sub_6_code',
          'c7.course_name as sub_7_name', 'c7.course_code as sub_7_code',
          'c8.course_name as sub_8_name', 'c8.course_code as sub_8_code',
          'c9.course_name as sub_9_name', 'c9.course_code as sub_9_code',
          'c10.course_name as sub_10_name', 'c10.course_code as sub_10_code',
          'c11.course_name as sub_11_name', 'c11.course_code as sub_11_code',
          'c12.course_name as sub_12_name', 'c12.course_code as sub_12_code',
          'c13.course_name as sub_13_name', 'c13.course_code as sub_13_code',
          'c14.course_name as sub_14_name', 'c14.course_code as sub_14_code',
          'c15.course_name as sub_15_name', 'c15.course_code as sub_15_code',
          'c16.course_name as sub_16_name', 'c16.course_code as sub_16_code',
          'c17.course_name as sub_17_name', 'c17.course_code as sub_17_code',
          'c18.course_name as sub_18_name', 'c18.course_code as sub_18_code',
          'c19.course_name as sub_19_name', 'c19.course_code as sub_19_code',
          'c20.course_name as sub_20_name', 'c20.course_code as sub_20_code'
      );

      if ($university_program_id) {
        $exam_schedule_students->where('adm_tran_exam_schedule_student.university_program_id', $university_program_id);
      }

      if ($program_id) {
        $exam_schedule_students->where('adm_tran_exam_schedule_student.program_id', $program_id);
      }

    $exam_schedule_students = $exam_schedule_students->orderBy('u.full_name')->get();

    $schedule_array = $exam_schedule_students->groupBy('registration_no');

    foreach ($schedule_array as $registration_no => $students) {
      $student = $students->first();
      $subjects = [];
      
      for ($i = 1; $i <= 20; $i++) {
        $name = 'sub_' . $i . '_name';
        $code = 'sub_' . $i . '_code';
        if (!empty($student->$name)) {
          $subjects[] = [
            'name' => $student->$name,
            'code' => $student->$code,
          ];
        }
      }
      
      $schedule_array[$registration_no][0]->subject_list = $subjects;
    }


    $this->data['schedule_array'] = $schedule_array;
    // dd($this->data['schedule_array']);
    $this->data['examination_schedule_id'] = $id;
    // $this->data['subjects'] = $subjects;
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

  public function all_card_print(Request $request, $id, $university_program_id = null, $program_id = null)
  {
    $this->data['student_admit_cards'] = ExamScheduleStudent::getAdmitCards($id, null, $university_program_id, $program_id);
    $this->data['examination_schedule_id'] = $id;
    // $this->data['subjects'] = $subjects;
    $this->data['client_details'] = ClientModel::find(Auth::user()->client_id);
    $this->data['programs'] = UniversityProgramModel::getClientProgram();
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    $this->data['university_program_id'] = $university_program_id;
    $this->data['program_id'] = $program_id;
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
    return view(view_admin.'.admit_card_print.all_card_print', $this->data);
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
          ->join('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'ess.registration_no')
          ->select('ess.*', 'es.schedule_title','atsac.admit_card_number')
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

  public function individual_card_print_bkp(Request $request, $id)
  {
    $this->data['student_admit_cards'] = ExamScheduleStudent::getAdmitCards($id, null, $university_program_id, $program_id);



    $student_schedule = ExamScheduleStudent::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_exam_schedule_student.examination_schedule_id')
      ->join('users as u', 'u.identification_number', '=', 'adm_tran_exam_schedule_student.registration_no')
      ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
      ->join('adm_tran_schedule_admit_card as atsac', 'atsac.registration_no', 'adm_tran_exam_schedule_student.registration_no')
      ->join('adm_mst_authority as ace', 'ace.authority_id', 'atsac.asst_controller_examinations')
      ->join('adm_mst_authority as ce', 'ce.authority_id', 'atsac.controller_examination')

      ->leftJoin('adm_mst_courses as c1', 'c1.mst_courses_id', 'adm_tran_exam_schedule_student.sub_1')
      ->leftJoin('adm_mst_courses as c2', 'c2.mst_courses_id', 'adm_tran_exam_schedule_student.sub_2')
      ->leftJoin('adm_mst_courses as c3', 'c3.mst_courses_id', 'adm_tran_exam_schedule_student.sub_3')
      ->leftJoin('adm_mst_courses as c4', 'c4.mst_courses_id', 'adm_tran_exam_schedule_student.sub_4')
      ->leftJoin('adm_mst_courses as c5', 'c5.mst_courses_id', 'adm_tran_exam_schedule_student.sub_5')
      ->leftJoin('adm_mst_courses as c6', 'c6.mst_courses_id', 'adm_tran_exam_schedule_student.sub_6')
      ->leftJoin('adm_mst_courses as c7', 'c7.mst_courses_id', 'adm_tran_exam_schedule_student.sub_7')
      ->leftJoin('adm_mst_courses as c8', 'c8.mst_courses_id', 'adm_tran_exam_schedule_student.sub_8')
      ->leftJoin('adm_mst_courses as c9', 'c9.mst_courses_id', 'adm_tran_exam_schedule_student.sub_9')
      ->leftJoin('adm_mst_courses as c10', 'c10.mst_courses_id', 'adm_tran_exam_schedule_student.sub_10')
      ->leftJoin('adm_mst_courses as c11', 'c11.mst_courses_id', 'adm_tran_exam_schedule_student.sub_11')
      ->leftJoin('adm_mst_courses as c12', 'c12.mst_courses_id', 'adm_tran_exam_schedule_student.sub_12')
      ->leftJoin('adm_mst_courses as c13', 'c13.mst_courses_id', 'adm_tran_exam_schedule_student.sub_13')
      ->leftJoin('adm_mst_courses as c14', 'c14.mst_courses_id', 'adm_tran_exam_schedule_student.sub_14')
      ->leftJoin('adm_mst_courses as c15', 'c15.mst_courses_id', 'adm_tran_exam_schedule_student.sub_15')
      ->leftJoin('adm_mst_courses as c16', 'c16.mst_courses_id', 'adm_tran_exam_schedule_student.sub_16')
      ->leftJoin('adm_mst_courses as c17', 'c17.mst_courses_id', 'adm_tran_exam_schedule_student.sub_17')
      ->leftJoin('adm_mst_courses as c18', 'c18.mst_courses_id', 'adm_tran_exam_schedule_student.sub_18')
      ->leftJoin('adm_mst_courses as c19', 'c19.mst_courses_id', 'adm_tran_exam_schedule_student.sub_19')
      ->leftJoin('adm_mst_courses as c20', 'c20.mst_courses_id', 'adm_tran_exam_schedule_student.sub_20')
      ->where('adm_tran_exam_schedule_student.exam_schedule_student_id', $id)
      ->select(
          'adm_tran_exam_schedule_student.*',
          'es.examination_schedule_id',
          'u.user_img',
          'u.full_name',
          'u.signature_img',
          't.academic_year',
          'atsac.*',
          'u.identification_number_of',
          'ace.signature as asst_controller_signature',
          'ce.signature as controller_examination_signature',

          'c1.course_name as sub_1_name', 'c1.course_code as sub_1_code',
          'c2.course_name as sub_2_name', 'c2.course_code as sub_2_code',
          'c3.course_name as sub_3_name', 'c3.course_code as sub_3_code',
          'c4.course_name as sub_4_name', 'c4.course_code as sub_4_code',
          'c5.course_name as sub_5_name', 'c5.course_code as sub_5_code',
          'c6.course_name as sub_6_name', 'c6.course_code as sub_6_code',
          'c7.course_name as sub_7_name', 'c7.course_code as sub_7_code',
          'c8.course_name as sub_8_name', 'c8.course_code as sub_8_code',
          'c9.course_name as sub_9_name', 'c9.course_code as sub_9_code',
          'c10.course_name as sub_10_name', 'c10.course_code as sub_10_code',
          'c11.course_name as sub_11_name', 'c11.course_code as sub_11_code',
          'c12.course_name as sub_12_name', 'c12.course_code as sub_12_code',
          'c13.course_name as sub_13_name', 'c13.course_code as sub_13_code',
          'c14.course_name as sub_14_name', 'c14.course_code as sub_14_code',
          'c15.course_name as sub_15_name', 'c15.course_code as sub_15_code',
          'c16.course_name as sub_16_name', 'c16.course_code as sub_16_code',
          'c17.course_name as sub_17_name', 'c17.course_code as sub_17_code',
          'c18.course_name as sub_18_name', 'c18.course_code as sub_18_code',
          'c19.course_name as sub_19_name', 'c19.course_code as sub_19_code',
          'c20.course_name as sub_20_name', 'c20.course_code as sub_20_code'
      )
      ->first();

    // dd($student_schedule);

    $subjects = [];
    for ($i = 1; $i <= 20; $i++) {
      $name = 'sub_'.$i.'_name';
      $code = 'sub_'.$i.'_code';
      if (!empty($student_schedule->$name)) {
        $subjects[] = [
          'name' => $student_schedule->$name,
          'code' => $student_schedule->$code,
        ];
      }
    }

    $this->data['student_info'] = $student_schedule;
    $this->data['subjects'] = $subjects;
    // dd($this->data['subjects']);

    $this->data['client_details'] = ClientModel::getPerInfo();
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    return view(view_student . '.exam_enrollment.admit_card', $this->data);
  }

  public function individual_card_print(Request $request, $id)
  {
    $examScheduleStudent = ExamScheduleStudent::find($id);
    $this->data['student_info'] = ExamScheduleStudent::getAdmitCards($examScheduleStudent->exam_schedule_student_id, $id);
    $this->data['client_details'] = ClientModel::getPerInfo();
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    return view(view_student . '.exam_enrollment.admit_card_new', $this->data);
  }
  
}
