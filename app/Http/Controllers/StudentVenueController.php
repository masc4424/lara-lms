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

class StudentVenueController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    if(!permissionCheck(['course.program.index', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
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
            ->join('courses as c', 'c.id', '=', 'esd.courses_id')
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
                        $join->on('esac.courses_id', '=', 'esd.courses_id')
                            ->on('esa.examination_schedule_application_id', '=', 'esac.examination_schedule_application_id');
                    })
                    ->select('esa.*')
                    ->where('esd.examination_schedule_details_id', '=', 1)
                    ->get();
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
        $this->data['schedule_list'] = ExamScheduleModel::all();

        // $this->data['venue_details'] = DB::table('adm_tran_exam_schedule_venue as esv')
        //           ->join('adm_tran_venue as tv', 'esv.venue_id', '=', 'tv.venue_id')
        //           ->select('tv.name as venue_name', 'tv.code as venue_code', 'tv.total_capacity as venue_capacity')
        //           ->where('esv.examination_schedule_details_id', '=', $id)
        //           ->first();



        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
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

  public function get_search_student(Request $request)
  {

      // if($request->ajax())
      // {
      //   try
      //   {
      //     sleep(1);
          
      //       $result = DB::table('adm_tran_examination_schedule_details as esd')
      //               ->join('adm_tran_examination_schedule_application as esa', 'esd.examination_schedule_id', '=', 'esa.examination_schedule_id')
      //               ->join('adm_tran_examination_schedule_applicnt_course as esac', function ($join) {
      //                   $join->on('esac.courses_id', '=', 'esd.courses_id')
      //                       ->on('esa.examination_schedule_application_id', '=', 'esac.examination_schedule_application_id');
      //               })
      //               ->select('esa.*')
      //               ->where('esd.examination_schedule_details_id', '=', 1)
      //               ->get();
      //       return DataTables::of($result)
      //       ->addIndexColumn()
      //       ->addColumn('action', function($row){
      //         $btn = '<div class="d-inline-block">
      //                   <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

      //                   <div class="dropdown-menu dropdown-menu-end m-0">
      //                     <a href="" class="dropdown-item change-status" data-action=>'."Assign Student".'</a>

      //                     <div class="dropdown-divider"></div>

      //                    <a href="" class="dropdown-item change-status">'."View Details".'</a>

                          

      //                   </div>
      //                 </div>';
      //       //  $btn.= '<a href="'.route('coursetemplate.edit',$row->course_template_header_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
      //         return $btn;
      //       })
      //       ->rawColumns(['action'])
      //       ->make(true);

      //   }
      //   catch(Exception $e)
      //   {
      //     return null;
      //   }
        
      // }

    // $venues_result = DB::table('adm_tran_examination_schedule_details AS esd')
    // ->select('esv.venue_id', 'v.code', 'v.name as venue_name')
    // ->join('adm_tran_exam_schedule_venue AS esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
    // ->join('adm_tran_venue AS v', 'v.venue_id', '=', 'esv.venue_id')
    // ->where('esd.examination_schedule_id', $request->examination_schedule_id)
    // ->groupBy('v.venue_id')
    // ->get();

        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.student_venue.get_search_student', $this->data);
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
