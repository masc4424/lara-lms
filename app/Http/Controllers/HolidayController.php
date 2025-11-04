<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;



use Carbon\Carbon;

use App\HolyDayCalendar;
use App\Models\ActivityLog;
use App\Models\HolyDayType;

class HolidayController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */
  public function index(Request $request)
  {
    if ($request->ajax()) 
    {
      try
      {
        sleep(1);
        $pages = HolyDayCalendar::from('adm_tran_holy_day_calendar as ca')
        ->join('adm_mst_holy_day_type as u','u.holy_type_id','ca.holy_type_id');
        if($request->name)
        {
          $pages =$pages->where('ca.name','like','%'.$request->name.'%');
        }
        $pages = $pages->where('ca.client_id', Auth::User()->client_id)
                       ->select('ca.*','u.name as type');
        $pages = $pages->orderBy('ca.holy_day_calendar_id', 'desc');

        if ($request->input('search.value')) {              
          $pages = $pages->get();
        }

        if(permissionCheck(['holiday_update','All Permission'])){
          $holiday_update = true;
        } else{
          $holiday_update = false;
        }
        if(permissionCheck(['holiday_delete','All Permission'])){
          $holiday_delete = true;
        } else{
          $holiday_delete = false;
        }
        return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row) use($holiday_update, $holiday_delete){
                $btn = '';
                if($holiday_update || $holiday_delete) {
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                          if($holiday_update){
                          $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->holy_day_calendar_id.'" data-action="'.route('holiday.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                          }
                          if($holiday_delete){
                          $btn.= '<div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$row->holy_day_calendar_id.'"  action="'.route("holiday.delete",$row->holy_day_calendar_id).'" method="post" data-title="'.$row->name.'">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                          }
                $btn.= '  </div>
                        </div>';
                }
                if($holiday_update){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('holiday.update',$row->holy_day_calendar_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Holiday').'"><i class="text-primary ti ti-pencil"></i></a>';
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
      if(!permissionCheck(['holiday_list','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.Holidays');
      return view(theme_admin.'.holiday.index', $this->data);
    }
  }




/**
   * Program Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

  public function create(Request $request)
  {
    if(!permissionCheck(['holiday_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {

      $rule  =  array(
        //'term_name' => 'required',
        'holy_type_id' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $input = array(
            'name'          => $request->name,
            'holy_type_id'  => $request->holy_type_id,
            'start_day'     => date('Y-m-d',strtotime($request->start_date)),
            'end_day'       => date('Y-m-d',strtotime($request->end_date)),
            'client_id'     => Auth::User()->client_id,
            'created_by'    => Auth::User()->id 
          );
          $data = HolyDayCalendar::create($input);
          $data->save();
          $insertId = $data->holy_day_calendar_id;
          ActivityLog::create_activity_log('create', 'Holiday', $insertId);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Holiday')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data = array();
      $this->data['holiday_type'] = HolyDayType::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      $formHtml = view(theme_admin.'.holiday.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('holiday.create')]);
    }
  }

  /**
   * Program Update
   *
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function update(Request $request, $id) 
  {
    if(!permissionCheck(['holiday_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
       // 'term_name' => 'required',
        'holy_type_id' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return response()->json(['status'=>0, 'message'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = HolyDayCalendar::where('holy_day_calendar_id',$id)->first();
          $input = array(
            'name'          => $request->name,
            'holy_type_id'  => $request->holy_type_id,
            'start_day'     => date('Y-m-d',strtotime($request->start_date)),
            'end_day'       => date('Y-m-d',strtotime($request->end_date)),
            'updated_by'    => Auth::User()->id 
          );
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Holiday', $id);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.updated',['module'=>__('adminstaticword.Holiday')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Holiday');
      $this->data['holiday_type'] = HolyDayType::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      $this->data['row'] = HolyDayCalendar::where('client_id',Auth::user()->client_id)->where('holy_day_calendar_id',$id)->first();
      $formHtml = view(theme_admin.'.holiday.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('holiday.update',$id)]);


    }
  }
  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['holiday_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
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
              $data = HolyDayCalendar::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Holiday', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Holiday'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function delete(Request $request, $id)
  {
    if(!permissionCheck(['holiday_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
      try {
          $data = HolyDayCalendar::findOrFail($id);
          $old_data = $data;
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Holiday', $id);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Holiday')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }
}
