<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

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
use App\Models\ActivityLog;
use App\Models\ExamScheduleFoilModel;
class VenueFoilController extends Controller
{
  public function index(Request $request)
  {

    if(!permissionCheck(['venue_foil', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['schedule_list'] = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
                                      ->select('esf.exam_schedule_foil_id','frqp.registration_no', 'tv.name as venue_name', 'es.schedule_title as schedule_name', 'esf.foil_no','es.examination_schedule_id','c.title as course_name',
                                          DB::raw('COUNT(esf.foil_no) as count_foil_no'))
                                      ->join('adm_tran_foil_registration_question_papper as frqp', 'esf.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
                                      ->join('adm_tran_venue as tv', 'tv.venue_id', '=', 'esf.venue_id')
                                      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')

                                      ->join('courses as c',function($join){
                                        $join->on('c.mst_courses_id','esd.mst_courses_id')
                                        ->on('c.term_id','es.term_id');
                                      })

                                      //->where('esf.created_by', Auth::user()->client_id)
                                      ->groupBy('es.examination_schedule_id')
                                      ->groupBy('esd.examination_schedule_details_id')
                                      ->groupBy('tv.venue_id')
                                      ->groupBy('esf.foil_no')
                                      ->orderByDesc('esf.exam_schedule_foil_id')
                                      ->get();
    $this->data['schedule'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['title'] = __('adminstaticword.Venue').' '.__('adminstaticword.Foil');
    return view(view_admin.'.venue_foil.index', $this->data);
  }

  public function add_venue_foil(Request $request)
  {
      if($request->isMethod('post'))
      {
        if($request->input('schedule_id'))
        {
          $schedule_id = $request->input('schedule_id');
        }
        else
        {
          $schedule_id = '';
        }

        if($request->input('number_of_student'))
        {
          $number_of_student = $request->input('number_of_student');
        }
        else
        {
          $number_of_student = '';
        }
        //echo $schedule_id.','.$number_of_student;dd();
        $per_formance = DB::select('call FoilNoGenerate('.$schedule_id.','.$number_of_student.')');
        ActivityLog::create_activity_log('create', 'Foil Registration Question Paper', '-100');         
        // Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Staff')]));
        //     Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
            return redirect()->route('venue_foil.index');
      }
  }
  public function venue_foil_assign_student(Request $request, $id)
  {



      if($request->ajax())
      {

        try
        {
          sleep(1);


          /*
          $student = DB::table('adm_tran_foil_registration_question_papper123 as rqp')
          ->select('ess.registration_no','ess.full_name','ess.pincode','rqp.foil_registration_question_papper_id')
          ->join('adm_tran_exam_schedule_student as ess', function ($join) {
              $join->on(DB::raw('ess.registration_no COLLATE utf8mb4_general_ci'), '=', DB::raw('rqp.registration_no COLLATE utf8mb4_general_ci'));
          })  
          ->where('rqp.exam_schedule_foil_id', $id);

          if ($request->input('search.value')) {              
            $student = $student->get();
          }
          */


        $student = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
            ->join('adm_tran_foil_registration_question_papper as rqp', 'rqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
            ->join('adm_tran_exam_schedule_student as ess', function ($join) {
                $join->on('ess.registration_no', '=', 'rqp.registration_no')
                     ->on('ess.examination_schedule_id', '=', 'esd.examination_schedule_id');
            })
            ->where('esf.exam_schedule_foil_id', '=', $id)
            //->select('rqp.*')
            //->get();
            ->select([
                'ess.registration_no',
                'ess.full_name',
                'ess.pincode',
                'rqp.foil_registration_question_papper_id'
            ])
            ->groupBy('ess.registration_no', 'ess.full_name', 'ess.pincode', 'rqp.foil_registration_question_papper_id');

            if ($request->input('search.value')) {              
            $student = $student->get();
          }

              

            return DataTables::of($student)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="" class="dropdown-item change-status" data-action=>'."Print".'</a>                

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

        $this->data['section_details'] = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil AS esf')
        ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('adm_tran_venue AS v', 'v.venue_id', '=', 'esf.venue_id')
        ->select('es.schedule_title', 'v.name as venue_name', 'v.code', 'v.total_capacity')
        ->where('esf.exam_schedule_foil_id', '=', $id)
        ->first();
        
        $this->data['id'] = $id;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.venue_foil.venue_foil_assign_student_form', $this->data);
      }
  }

  public function generate_foil_no(Request $request)
  {
    

      $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $this->data['title'] = __('adminstaticword.Generate').' '.__('adminstaticword.Foil').' '.__('adminstaticword.No');

      $formHtml = view(view_admin.'.venue_foil.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('venue_foil.add_venue_foil')]);
   
  }


}
