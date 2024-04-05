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
        $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                           ->join('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                           ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                           ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree');
        return DataTables::of($exam_schedules)
              ->addIndexColumn()
              ->addColumn('schedule_on', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
                return $btn;
              })
              ->addColumn('publish_date', function($row){
                $btn = '<div>'.date("d-M-Y",strtotime($row->publish_date)).' at '.date("h:i A",strtotime($row->publish_date)).'</div>';
                return $btn;
              })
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
              ->rawColumns(['action','schedule_on','publish_date'])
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
   * Schedule Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

   public function create(Request $request)
   {
     if($request->isMethod('post')) {
       $rule  =  array(
         'name' => 'required',
         'academic_group_id' => 'required',
         'academic_struct_id' => 'required'
       );
       $validator = Validator::make($request->all(),$rule);
       if($validator->fails()) {
         return back()->withErrors($validator)->withInput();
       } else {
         DB::beginTransaction();
         try {
           $setting = Setting::first();
           $input = array(
             'name'        => $request->name,
             'description' => ($request->description ? $request->description : NULL),
             'academic_group_id' => $request->academic_group_id,
             'academic_struct_id' => $request->academic_struct_id,
             'degree_type_id' => ($request->degree_type_id ? $request->degree_type_id : NULL),
             'client_id'   => Auth::User()->client_id,
             'is_active'   => 'y',
             'created_by'  => Auth::User()->id
           );
           if($setting->number_of_specialization_course)
           {
             for($i=1; $i<=$setting->number_of_specialization_course;$i++)
             {
               $specialization_id = 'specialization_id_'.$i;
               $input[$specialization_id] = ($request->$specialization_id ? $request->$specialization_id : NULL);
             }
           }
           $data = ProgramModel::create($input);
           $data->save();
           DB::commit();
           return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Program')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
         }
         catch(Exception $e) {
           DB::rollback(); 
           return back();
         }
       }
     } else {
       $this->data['title'] = __('adminstaticword.Schedule');
       if(Auth::user()->academic_group_id) {
           $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
       } else {
         $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
       }
       $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
       $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
       return view(view_admin.'.exam_schedule.create',$this->data);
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
