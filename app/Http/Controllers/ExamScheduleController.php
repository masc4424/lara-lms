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

class ExamScheduleController extends Controller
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
        $exam_schedules = ExamScheduleModel::where('client_id', '=' , Auth::User()->client_id);
        return DataTables::of($exam_schedules)
              ->addIndexColumn()
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                              
                              if(!permissionCheck(['course.schedule.update','All Permission'])){
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->examination_schedule_id.'" data-action="'.route('exam_schedule.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                              <div class="dropdown-divider"></div>';
                              }
                              
                              if(!permissionCheck(['course.schedule.delete','All Permission'])){
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->examination_schedule_id.'" data-title="'.$row->name.'" action="'.route("exam_schedule.delete",$row->examination_schedule_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                              }


                            $btn.= '</div>
                          </div>';
                if(!permissionCheck(['course.schedule.update','All Permission'])){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('exam_schedule.update',$row->examination_schedule_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Program').'"><i class="text-primary ti ti-pencil"></i></a>';
                }


                  return $btn;
              })
              ->rawColumns(['action','name'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      return view(view_admin.'.exam_schedule.index');
    }
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Program'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

}
