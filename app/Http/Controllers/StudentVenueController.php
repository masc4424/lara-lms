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

use App\Models\VenueModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ExamScheduleVenueModel;
use App\VenueSelectionModel;
use App\Models\VenueSelectionTempModel;
use App\Models\ActivityLog;
class StudentVenueController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
        
          $result = DB::table('adm_tran_examination_schedule as es')
            ->select('en.name as exam_name', 'es.schedule_title', 'esd.examination_schedule_details_id', 'c.title as course_name','v.code','v.total_capacity','v.district_id','v.pincode')
            //->selectRaw('GROUP_CONCAT(v.name) as venue_name')
            ->selectRaw('v.name as venue_name')
            ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
            ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'esd.mst_courses_id')
            ->Join('adm_tran_exam_schedule_venue as esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
            ->leftJoin('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
            //->groupBy('esd.examination_schedule_details_id')
            ->get();
          return DataTables::of($result)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="'.route('student_venue.assign_student',$row->examination_schedule_details_id).'" class="dropdown-item change-status" data-action=>'."Assign Student".'</a>

                        <div class="dropdown-divider"></div>

                       <a href="'.route('student_venue.view_assign_student_details',$row->examination_schedule_details_id).'" class="dropdown-item change-status">'."View Details".'</a>

                        

                      </div>
                    </div>';
          //  $btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['student_venue_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(view_admin.'.student_venue.index');
    }
  }

  public function assign_student(Request $request)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            $result = DB::table('adm_tran_examination_schedule_details as esd')
                    ->join('adm_tran_examination_schedule_application as esa', 'esd.examination_schedule_id', '=', 'esa.examination_schedule_id')
                    ->join('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
                        $join->on('esac.mst_courses_id', '=', 'esd.mst_courses_id')
                            ->on('esa.examination_schedule_application_id', '=', 'esac.examination_schedule_application_id');
                    })
                    ->select('esa.*')
                    ->where('esd.examination_schedule_details_id', '=', 1);
                    
            return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route('student_venue.assign_student',$row->examination_schedule_application_id).'" class="dropdown-item change-status" data-action=>'."Assign Student".'</a>

                          <div class="dropdown-divider"></div>

                         <a href="'.route('student_venue.view_assign_student_details',$row->examination_schedule_application_id).'" class="dropdown-item change-status">'."View Details".'</a>

                          

                        </div>
                      </div>';
            //  $btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
        $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();



        $this->data['title'] = __('adminstaticword.Students').' '.__('adminstaticword.Venue');
        
        return view(view_admin.'.student_venue.assign_student_form', $this->data);
      }
  }

  public function get_venue_by_schedule(Request $request)
  {
    $venues_result = DB::table('adm_tran_examination_schedule_details AS esd')
    ->select('esv.venue_id', 'v.code', 'v.name as venue_name')
    ->join('adm_tran_exam_schedule_venue AS esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
    ->join('adm_tran_venue AS v', 'v.venue_id', '=', 'esv.venue_id')
    ->where('esd.examination_schedule_id', $request->examination_schedule_id)
    ->groupBy('v.venue_id')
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

  public function unallocatedStudents(Request $request)
  {
    if ($request->ajax()) {
      try
      { 
        $examination_schedule_id = $request->es;
        $examination_schedule_details_id =  $request->esd;
        $examination_schedule_venue_id =  $request->esv;  
        $result = DB::table('adm_tran_examination_schedule_application as esa')
                    ->join('adm_tran_examination_schedule_applicnt_course as esac','esa.examination_schedule_application_id','esac.examination_schedule_application_id')
                    ->join('adm_tran_exam_schedule_student as ess', function($join) {
                      $join->on('esa.examination_schedule_id', '=', 'ess.examination_schedule_id');
                      $join->on('esa.registration_no', '=', 'ess.registration_no');
                    })
                    ->join('adm_tran_examination_schedule_details as esd', function($join) use($examination_schedule_details_id) {
                      $join->on('esd.mst_courses_id', '=', 'esac.mst_courses_id');
                      $join->where('esd.examination_schedule_details_id', '=', $examination_schedule_details_id);
                    })
                    ->leftJoin('adm_mst_venue_selection as vs', function($join) {
                      $join->on('vs.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id');
                      $join->on('vs.registration_no', '=', 'esa.registration_no');
                    })
                    ->where('esa.examination_schedule_id','=', $examination_schedule_id)
                    ->whereNull('vs.venue_selection_id')
                    ->groupBy('esa.registration_no')
                    ->select(['esa.*','ess.full_name','ess.district_id','ess.pincode','ess.registration_no','esac.examination_schedule_applicnt_course_id'])->get();
        return DataTables::of($result)
        ->addIndexColumn()
        ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }        
    }

    if($request->isMethod('post')) {
      

      $rule  =  array(
        'examination_schedule_id_add' => 'required',
        'examination_schedule_details_id_add' => 'required',
        'examination_schedule_venue_add' => 'required',
        'examination_schedule_application_id'=>'required||array'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {

          $rand_number = rand();


          //dd($request->input());

          $student_array = $request->input('examination_schedule_application_id');

          foreach($student_array as $key=>$user_id)
          {
            $input = array(
              //'examination_schedule_id' => $request->input('examination_schedule_id_add'),
              'examination_schedule_details_id' =>  $request->input('examination_schedule_details_id_add'),
              'exam_schedule_venue_id' => $request->input('examination_schedule_venue_add'),
              'examination_schedule_applicnt_course_id' => $user_id,
              'transaction_id'=>$rand_number,
              'is_auto_add_other_unallocated_paper'=>$request->input('is_same_value_op') == 'on' ? 'y':'n',
              'oparation_value'=>'a',
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );

            //dd($input);

            $data = VenueSelectionTempModel::create($input);
            $data->save();
            $venueSelectionTempId = $data->venu_selection_temp_id;
            ActivityLog::create_activity_log('create', 'Venue Selection Temp', $venueSelectionTempId);

          }
          DB::commit();

         // dd(123);

         $createExamSheduleDetails = DB::select('call sp_venu_selection('.$rand_number.')');
         ActivityLog::create_activity_log('create', 'Venue Selection', '-100');

          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>"Successfully Add"]));
          return redirect()->route('student_venue.index');


        }
        catch(Exception $e) {

          dd($e);
          DB::rollback(); 
          return back();
        }
      }



    }



  }

  public function allocatedStudents(Request $request)
  {

   
    if ($request->ajax()) {
      try
      { 
        $examination_schedule_id = $request->es;
        $examination_schedule_details_id =  $request->esd;
        $examination_schedule_venue_id =  $request->esv;  
        $result = DB::table('adm_tran_examination_schedule_application as esa')
                    ->join('adm_tran_examination_schedule_applicnt_course as esac','esa.examination_schedule_application_id','esac.examination_schedule_application_id')
                    ->join('adm_tran_exam_schedule_student as ess', function($join) {
                      $join->on('esa.examination_schedule_id', '=', 'ess.examination_schedule_id');
                      $join->on('esa.registration_no', '=', 'ess.registration_no');
                    })
                    ->join('adm_tran_examination_schedule_details as esd', function($join) use($examination_schedule_details_id) {
                      $join->on('esd.mst_courses_id', '=', 'esac.mst_courses_id');
                      $join->where('esd.examination_schedule_details_id', '=', $examination_schedule_details_id);
                    })
                    ->leftJoin('adm_mst_venue_selection as vs', function($join) {
                      $join->on('vs.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id');
                      $join->on('vs.registration_no', '=', 'esa.registration_no');
                    })
                    ->where('esa.examination_schedule_id','=', $examination_schedule_id)
                    ->whereNotNull('vs.venue_selection_id')
                    ->select(['esa.*','ess.full_name','ess.district_id','ess.pincode','esac.examination_schedule_applicnt_course_id'])
                    ->groupBy('esa.registration_no');
        return DataTables::of($result)
        ->addIndexColumn()
        ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }        
    }

    if($request->isMethod('post')) {
      

      $rule  =  array(
        'examination_schedule_id_remove' => 'required',
        'examination_schedule_details_id_remove' => 'required',
        'examination_schedule_venue_remove' => 'required',
        'examination_schedule_application_id'=>'required||array'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {

          $rand_number = rand();


          //dd($request->input());

          $student_array = $request->input('examination_schedule_application_id');

          foreach($student_array as $key=>$user_id)
          {
            $input = array(
              //'examination_schedule_id' => $request->input('examination_schedule_id_add'),
              'examination_schedule_details_id' =>  $request->input('examination_schedule_details_id_remove'),
              'exam_schedule_venue_id' => $request->input('examination_schedule_venue_remove'),
              'examination_schedule_applicnt_course_id' => $user_id,
              'transaction_id'=>$rand_number,
              'is_auto_add_other_unallocated_paper'=>$request->input('is_same_value_op') == 'on' ? 'y':'n',
              'oparation_value'=>'r',
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );

            //dd($input);

            $data = VenueSelectionTempModel::create($input);
            $venueSelectionTempId = $data->venu_selection_temp_id;
            ActivityLog::create_activity_log('create', 'Venue Selection Temp', $venueSelectionTempId);
            $data->save();
          }
          DB::commit();

         // dd(123);

         $createExamSheduleDetails = DB::select('call sp_venu_selection('.$rand_number.')');
         ActivityLog::create_activity_log('create', 'Venue Selection', '-100');

          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>"Student"]));
          return redirect()->route('student_venue.index');


        }
        catch(Exception $e) {

          dd($e);
          DB::rollback(); 
          return back();
        }
      }



    }


  }

  public function view_assign_student_details(Request $request, $id)
  {
      if($request->isMethod('post'))
      {
        dd('123');
      } 
      else
      {
        $this->data['title'] = __('adminstaticword.View').' '.__('adminstaticword.Details');
        return view(view_admin.'.student_venue.view_details', $this->data);
      }
  }
}
