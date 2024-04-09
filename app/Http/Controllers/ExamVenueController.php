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

class ExamVenueController extends Controller
{
  

  public function index(Request $request)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            $result = DB::table('adm_tran_examination_schedule as es')
            ->select('en.name as exam_name', 'es.schedule_title', 'esd.examination_schedule_details_id', 'c.title as course_name')
            ->selectRaw('GROUP_CONCAT(v.name) as venue_name')
            ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
            ->join('adm_tran_examination_schedule_details as esd', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('courses as c', 'c.id', '=', 'esd.courses_id')
            ->leftJoin('adm_tran_exam_schedule_venue as esv', 'esv.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
            ->leftJoin('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
            ->groupBy('esd.examination_schedule_details_id')
            ->get();
            

            return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route("exam_venue.assign_exam_venue",$row->examination_schedule_details_id).'" class="dropdown-item change-status" data-action=>'."Edit Venue".'</a>
                          <div class="dropdown-divider"></div>

                              <a href="#" class="dropdown-item change-status">Edit</a>

                              <div class="dropdown-divider"></div>

                              <a href="#" class="dropdown-item change-status">Delete</a>                        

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
        $this->data['title'] = __('adminstaticword.Exam').' '.__('adminstaticword.Venue');
        return view(view_admin.'.exam_venue.index', $this->data);
      }
  }
  public function assign_exam_venue(Request $request, $id)
  {
      if($request->ajax())
      {
        try
        {
          sleep(1);
          
            $result = VenueModel::all();

            return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route("venue.edit_venue",$row->venue_id).'" class="dropdown-item change-status"><i class="text-primary ti ti-eye"></i> view Question</a>
                          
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
        $this->data['id'] = $id;
        $this->data['venue'] = VenueModel::all();
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Venue');
        return view(view_admin.'.exam_venue.assign_exam_venue', $this->data);
      }
  }
  
  

}
