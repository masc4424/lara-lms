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

class VenueFoilController extends Controller
{
  public function index(Request $request)
  {
      if($request->isMethod('post'))
      {
        try
        {
          
          
            $course_template = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id);

            if($request->name)
            {
            $course_template =$course_template->where('name','like','%'.$request->name.'%');
            }

            $course_template = $course_template->get();
            return DataTables::of($course_template)
            ->addIndexColumn()
            ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="'.route('venue.add_student',$row->course_template_header_id).'" class="dropdown-item change-status" data-action=>'."Add Student".'</a>

                          <div class="dropdown-divider"></div>

                         <a href="'.route('venue.view_details',$row->course_template_header_id).'" class="dropdown-item change-status">'."View Details".'</a>

                          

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
        $this->data['title'] = __('adminstaticword.Venue').' '.__('adminstaticword.Foil');
        return view(view_admin.'.venue_foil.index', $this->data);
      }
  }

  public function add_venue_foil(Request $request)
  {
      if($request->isMethod('post'))
      {
        dd('Add Section');
      } 
      else
      {
        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Venue').' '.__('adminstaticword.Foil');
        $this->data['route_list'] = route('venue_foil.index');
        return view(view_admin.'.venue_foil.add_venue_foil', $this->data);
      }
  }
  public function venue_foil_assign_student(Request $request, $id)
  {
      if($request->isMethod('post'))
      {

        dd('add code');
        

      } 
      else
      {


        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.venue_foil.venue_foil_assign_student_form', $this->data);
      }
  }


}
