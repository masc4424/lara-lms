<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;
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

use App\ProgramModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\OMPDetailsModel;
Use App\OMPModel;
use App\AnnouncementModel;
use App\Course;
use App\Terms;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;
class OmpController extends Controller
{
  public function __construct()
  {

   
  }
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);

      $pages = OMPDetailsModel::from('adm_tran_omp_details as od')
                      ->Join('adm_mst_omp as mo','mo.omp_id','od.omp_id')
                    

                      ->where('od.client_id', Auth::User()->client_id)
                      //->where('ca.course_id', $id)
                      ->select(['mo.name', 'od.*']);

      $pages = $pages->orderBy('od.omp_details_id', 'desc');

      if ($request->input('search.value')) {              
        $pages = $pages->get();
      }

      if(permissionCheck(['omp_status_change_button','All Permission'])){
        $omp_status_change_button = true;
      } else{
        $omp_status_change_button = false;
      }
      if(permissionCheck(['omp_delete','All Permission'])){
        $omp_delete = true;
      } else{
        $omp_delete = false;
      }

      if(permissionCheck(['omp_update_button','All Permission'])){
        $omp_update_button = true;
      } else{
        $omp_update_button = false;
      }
      
      return DataTables::of($pages)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($omp_status_change_button, $omp_delete, $omp_update_button){
            $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                    
                      <div class="dropdown-divider"></div>';
                      if($omp_status_change_button){
                        $btn .=  '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->omp_details_id.'" data-action="'.route('omp.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                      }
                      $btn .='<div class="dropdown-divider"></div>';
                      if($omp_delete)
                      {
                      $btn .= '<form class="form-delete" id="form_delete_'.$row->omp_details_id.'" data-title="'.$row->name.'" action="'.route("omp.delete",$row->omp_details_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>';
                      }
                    $btn .= '</div>
                    </div>';
                    if($omp_update_button){
                      $btn.= '<a href="'.route('omp.update', $row->omp_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);

      }
      catch(Exception $e)
      {
        return true;
      }  
    } else {
      if(!permissionCheck(['omp.index','All Permission']))
      {
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.OMP');
      return view(theme_admin.'.omp.index',$this->data);
    } 
  }

  public function create(Request $request)
  {
    if(!permissionCheck(['omp.create','All Permission']))
    {
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {

      $rule  =  array(
        'omp_id' => 'required',
        'zoom_account_id' => 'required',
        'zoom_client_id' => 'required',
        'zoom_client_secret' => 'required',
        'zoom_user_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          
          $saveData['omp_id'] = $request->omp_id;
          $saveData['zoom_account_id'] = $request->zoom_account_id;
          $saveData['zoom_client_id'] = $request->zoom_client_id;
          $saveData['zoom_client_secret'] = $request->zoom_client_secret;
          $saveData['zoom_user_id'] = $request->zoom_user_id;
          $saveData['created_by'] = Auth::User()->id;
          $saveData['client_id'] = (int)Auth::User()->client_id;

          //dd(Auth::User());

          //client_id

          //dd($saveData);

          

          $data = OMPDetailsModel::create($saveData);
          $data->save();
          $insertId = $data->omp_details_id;
          ActivityLog::create_activity_log('create', 'OMP Details', $insertId);                                            
          DB::commit();

          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.OMP')]));
          return redirect()->route('omp.index');
        }
        catch(Exception $e) {

          
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['omp_list'] = OMPModel::orderBy("name")->get();
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.OMP');
      $this->data['parent_title'] = __('adminstaticword.OMP');
      $this->data['route_list'] = route('omp.index');
      return view(theme_admin.'.omp.form',$this->data);
    }
  }

  public function update(Request $request,$id)
  {
    if($request->isMethod('post')) {

      $rule  =  array(
        'omp_id' => 'required',
        'zoom_account_id' => 'required',
        'zoom_client_id' => 'required',
        'zoom_client_secret' => 'required',
        'zoom_user_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          
          $saveData['omp_id'] = $request->omp_id;
          $saveData['zoom_account_id'] = $request->zoom_account_id;
          $saveData['zoom_client_id'] = $request->zoom_client_id;
          $saveData['zoom_client_secret'] = $request->zoom_client_secret;
          $saveData['zoom_user_id'] = $request->zoom_user_id;
          $saveData['updated_by'] = Auth::User()->id;
  
          $data = OMPDetailsModel::where('omp_details_id',$id)->update($saveData);

          if($data)
          {
            ActivityLog::create_activity_log('update', 'OMP Details', $id);                                            
            DB::commit();

            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.OMP')]));
            return redirect()->route('omp.index');
          }
       
          

          Session::flash('error',trans('flash.UpdateErorr',['module'=>__('adminstaticword.OMP')]));
          return redirect()->route('omp.index');
        }
        catch(Exception $e) {

  
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['omp_list'] = OMPModel::orderBy("name")->get();

      $this->data['id'] = $id;
      $this->data['row'] = OMPDetailsModel::findOrFail($id);
      
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.OMP');
      $this->data['parent_title'] = __('adminstaticword.OMP');
      $this->data['route_list'] = route('omp.index');
      return view(theme_admin.'.omp.form',$this->data);
    }
  }


  public function view(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = AnnouncementModel::findOrFail($id);
    $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
    $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
    $this->data['parent_title'] = __('adminstaticword.Announcements');
    $this->data['route_list'] = route('announcement.index');
    return view(theme_admin.'.announcements.view',$this->data);
  }



  public function delete(Request $request, $id) 
  {
    if(!permissionCheck(['omp_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = OMPDetailsModel::findOrFail($id);

          $ompTitle = OMPModel::where('omp_id', $data->omp_id)
                ->value('name');
          // Remove if file exist
          $announcement_file = $data->announcement_file;
          if(!empty($announcement_file)){
            if(ImageHelper::file_exists_check('announcements/'.$announcement_file)){
              ImageHelper::file_remove('announcements',$announcement_file);            }
          }
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'OMP Details', $id);                                            

					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.OMP')]), 'success_details'=> trans('flash.DeletedSuccessfully', ['title'=>$ompTitle])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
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
              $data = OMPDetailsModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'OMP Details', $request->id);                                            

              DB::commit();
							$status_change = ['module'=>__('adminstaticword.OMP')];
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