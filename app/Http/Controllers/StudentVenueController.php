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
                        <a href="'.route('student_venue.assign_student',$row->course_template_header_id).'" class="dropdown-item change-status" data-action=>'."Add Student".'</a>

                        <div class="dropdown-divider"></div>

                       <a href="'.route('student_venue.view_assign_student_details',$row->course_template_header_id).'" class="dropdown-item change-status">'."View Details".'</a>

                        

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

  public function assign_student(Request $request, $id)
  {
      if($request->isMethod('post'))
      {


        

      $data = [
        'hiearchy.*' => 'required',
        'name' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);






      foreach($request->hiearchy as $key=>$value)
      {

        if($value['level']==null)
        {
          $validator->after(function ($validator) use ($key){
            $validator->errors()->add('Required level-'.$key, 'Please provide Significant value in levels-'.$key+2);
          });
        }
     
        
      }

 
      if($validator->fails()) { 
        return back()->withErrors($validator)->withInput();
      }

        $input = $request->all();
        $courseTemplateHeaderId = $id;
        CourseTemplateHeaderModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->update(['name' => $request->name]);
        if (CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->exists()) {
          CourseTemplateModel::where('course_template_header_id', '=', $courseTemplateHeaderId)->delete();
        }
        $countTemplateHeiarchy = isset($request->hiearchy) ? count($request->hiearchy) : 0;
        $courseTemplateId = 0;
        if($countTemplateHeiarchy>0) {
          for($i=0; $i<$countTemplateHeiarchy; $i++)
          {
            $templateData['course_template_header_id'] = $courseTemplateHeaderId;
            $templateData['parent_course_template_id'] = $courseTemplateId;
            $templateData['name'] = $request->hiearchy[$i]['level'];
            if (CourseTemplateModel::where('course_template_id', '=', $courseTemplateId)->exists()) {
              CourseTemplateModel::where('course_template_id', '=', $courseTemplateId)->update(['is_leaf_node' => 'n']);
            }
            $courseTemplateId = CourseTemplateModel::insertGetId($templateData);
          }
        }
        Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Template')]));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->name]));
        return redirect()->route('coursetemplate.index');
      } 
      else
      {


        $users = User::where('users.user_type','s')->where('users.client_id',Auth::User()->client_id)
        ->where('users.is_deleted','n');


        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Students');
        //$this->data['action'] = route('coursetemplate.edit', $id);
        return view(view_admin.'.student_venue.assign_student_form', $this->data);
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
