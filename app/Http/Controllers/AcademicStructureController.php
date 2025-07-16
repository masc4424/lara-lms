<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Helpers\AcademicStructureHelper;

use DB;
use Auth;
use Session;
use Validator;
use App\ClientModel;
use App\AcademicGroupModel;
use App\AcademicTypeModel;
use App\AcademicStructModel;
use App\AcademicStructureUserRoleModel;
use App\RoleModel;
use App\User;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;

use DataTables;

class AcademicStructureController extends Controller
{
  /**
   * Academic Structure List
   * @param Request
   * return if ajax_request then json else return list view
   * Author: Avik Basak
   */

  public function index(Request $request)
  {
    if(!permissionCheck(['academic_structure_list','All Permission'])) {
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $total_parent_account = AcademicStructModel::where('parent_academic_struct_id',0)->where('client_id',Auth::user()->client_id)->count();
    $account_hierarchy = '<div class="card text-center py-lg-5">
                            <div class="card-body">
                              <h5 class="card-title"></h5>
                              <p class="card-text">No Accounts added yet.';
                              if(permissionCheck(['academic_structure_create','All Permission']))
                              {
    $account_hierarchy .=       ' Click on the button to add a new one';                                    
                              }
    $account_hierarchy .=     '</p>';
                              if(permissionCheck(['academic_structure_create','All Permission']))
                              {
    $account_hierarchy .=       '<a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-structure="0" data-parent-structure="0" data-type="add" data-action="'.route('academic_structure.create').'" data-title="'.__('adminstaticword.New').' '.__('adminstaticword.Account').'">
                                  <i class="ti ti-plus me-1"></i>'.__("adminstaticword.Account").'
                                </a>';
                              }
    $account_hierarchy .=   '</div>
                          </div>';
    if($request->ajax()) {
      $grandParentId = 0;
      $parentId = $request->input('academic_struct_id');
      $grant_parent = AcademicStructModel::where('academic_struct_id',$parentId)->where('client_id',Auth::user()->client_id);
      if($grant_parent->exists()) {
        $grandParentId = $grant_parent->first()->parent_academic_struct_id;
      }
      if($total_parent_account>0) {
        $structures = AcademicStructModel::get_structure_hierarchy(Auth::user()->client_id);
        $account_hierarchy = AcademicStructureHelper::get_structure_hierarchy($structures->toArray(), array(), $parentId, $grandParentId);
      }
      return \Response::json(['html'=>$account_hierarchy,'total_parent_account'=>$total_parent_account]);
    } else {
      $this->data['client_name'] = ClientModel::where('client_id',Auth::user()->client_id)->pluck('name')->first();
      if($total_parent_account>0) {
        $structures = AcademicStructModel::get_structure_hierarchy(Auth::user()->client_id);
        $this->data['account_hierarchy'] = AcademicStructureHelper::get_structure_hierarchy($structures->toArray(), array(), 0);
      } else {
        $this->data['account_hierarchy'] = $account_hierarchy;
      }
      $this->data['total_parent_account'] = $total_parent_account;
      return view(theme_admin.'.academic_structure.index', $this->data);
    }
  }

  /**
   * 
   */

  public function create(Request $request)
  {
    if(!permissionCheck(['academic_structure_create','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    $academic_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->first();
    if($request->isMethod('post')) {
      $required = [
        'name' => 'required',
        'academic_type_id' => 'required',
        'code' => 'required',
      ];
      $validator = Validator::make($request->all(),$required, []);
      /*Check if name is unique*/ 
      if(AcademicStructModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->where('code',$request->code)->where('parent_academic_struct_id',$request->parent_academic_struct_id)->where('academic_group_id',$academic_group->academic_group_id)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already Exit', 'This group allready Exit');
        });
      }
      if($validator->fails()) 
      {
        return \Response::json(['errors'=>$validator->errors()]);        
      }
      else
      {
        DB::beginTransaction();
        try {
          $depth = ($request->parent_academic_struct_id) ? (AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$request->parent_academic_struct_id)->first(['depth'])->depth) + 1 : 1;
          $input = $request->all();
          $input['depth'] = $depth; 
          $input['client_id'] = Auth::User()->client_id;
          $input['created_by'] = Auth::User()->id;
          $input['academic_group_id'] = $academic_group->academic_group_id;
          $data = AcademicStructModel::create($input);
          $data->save();
          $insertId = $data->academic_struct_id;





          if(ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first()->section_create_method == 'by_account_name' && AcademicStructModel::where('academic_struct_id',$insertId)->first()->academic_type_id == 1)
          {
          DB::statement("
          INSERT INTO `adm_mst_section`(
          `client_id`,
          `academic_struct_id`,
          `name`,
          `is_default`,
          `created_at`,
          `created_by`,
          `updated_at`,
          `updated_by`
          )
          SELECT
          client_id,
          academic_struct_id,
          name,
          'y' AS is_default,
          `created_at`,
          `created_by`,
          `updated_at`,
          `updated_by`
          FROM
          `adm_tran_academic_struct`
          WHERE
          `academic_type_id` = 1 AND academic_struct_id = ". $insertId);
          }





          
          ActivityLog::create_activity_log('create', 'Academic Structure', $insertId);

          if(!Auth::User()->last_login_auth_struct && DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count() == 1) 
          {
            $last_account_structure_id = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->orderBy('academic_struct_id','asc')->first()->academic_struct_id;
            DB::table('users')->where('id',Auth::User()->id)->update(['last_login_auth_struct'=>$last_account_structure_id]);
            $userId = Auth::User()->id;
            ActivityLog::create_activity_log('update last login auth struct', 'Users', $userId);
          }
          DB::commit();

       

          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        } catch(Exception $e) { 
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['type_rows'] = AcademicTypeModel::where('is_active','y')->get();
      $this->data['parent_academic_struct_id'] = ($request->academic_struct_id) ? $request->academic_struct_id : 0;
      $formHtml = view(theme_admin.'.academic_structure.form_account', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.create')]);
    }
  }

  public function update(Request $request, $id)
  {
    if(!permissionCheck(['academic_structure_update','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    $academic_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->first();
    if($request->isMethod('post')) {
      $required = [
        'name' => 'required',
        'academic_type_id' => 'required',
        'code' => 'required',
      ];
      $validator = Validator::make($request->all(),$required, []);
      /*Check is name is quniue*/
      if(AcademicStructModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->where('code',$request->code)->where('parent_academic_struct_id',$request->parent_academic_struct_id)->where('academic_group_id',$academic_group->academic_group_id)->where('academic_struct_id','!=',$request->academic_struct_id)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already Exit', 'This group allready Exit');
        });
      }
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);         
      }
      else
      {
        DB::beginTransaction();
        try {
          $depth = ($request->parent_academic_struct_id) ? (AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$request->parent_academic_struct_id)->first(['depth'])->depth) + 1 : 1;
          $data = AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first();
          $input = $request->all();
          $input['depth'] = $depth;
          $input['updated_by'] = Auth::User()->id;
          $data->update($input);

          ActivityLog::create_activity_log('update', 'Academic Structure', $id);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['type_rows'] = AcademicTypeModel::where('is_active','y')->get();
      $this->data['parent_academic_struct_id'] = ($request->parent_academic_struct_id) ? $request->parent_academic_struct_id : 0;
      $this->data['row'] = AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$id)->first();
      $formHtml = view(theme_admin.'.academic_structure.form_account', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.update',$id)]);
    }
  }

  public function delete(Request $request, $id)
  {
    if(!permissionCheck(['academic_structure_delete','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
        $data = AcademicStructModel::where('academic_struct_id',$id)->first();
        $subaccount = AcademicStructModel::where('parent_academic_struct_id',$id);
        if($subaccount->exists()) {
          return \Response::json(['errors'=> 'Remove all sub account first']);
        } else {
          $old_data = $data;
          //Check from User Table
          $access_to_academic_struct_id = [];
          if(Auth::User()->last_login_auth_struct) {
            $access_to_academic_struct_id = explode(',',Auth::User()->last_login_auth_struct);
          }
          if(Auth::User()->last_login_auth_struct == $id || in_array($id, $access_to_academic_struct_id)) 
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          //Check from Term Table
          else if(DB::table('adm_trn_term')->where('academic_struct_id', $id)->exists())
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          //Check from Program Table
          else if(DB::table('adm_mst_university_program')->where('academic_struct_id', $id)->exists())
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          //Check from Semester Table
          else if(DB::table('adm_mst_program')->where('academic_struct_id', $id)->exists())
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          //Check from Course Master Table
          else if(DB::table('adm_mst_courses')->where('academic_struct_id', $id)->exists())
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          //Check from Course Table
          else if(DB::table('courses')->where('academic_struct_id', $id)->exists())
          {
            return \Response::json(['errors'=> 'This account is already used. You cannnot delete']);
          }
          else
          {
            $data->delete();
            ActivityLog::create_activity_log('delete', 'Academic Structure', $id);

            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
          }
        }
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
  /**
   * Academic Structure Level List
   * 
  */
  public function level_list(Request $request, $id) 
  {
    if($request->ajax()) {
      $academic_level = AcademicStructModel::get_structures(Auth::user()->client_id,$id);
      return response()->json($academic_level);
    } else {
      $this->data['group'] = AcademicGroupModel::find($id);
      $this->data['unique_code'] = AcademicStructModel::generate_unique_code();
      $this->data['rows'] = AcademicStructModel::get_structures(Auth::user()->client_id,$id);
      $this->data['type_rows'] = AcademicTypeModel::where('is_active','y')->get();
      return view('admin.academic_structure.level.index', $this->data);
    }
  }

  /**
   * Create new level
   *
   * @param  \Illuminate\Http\Request  $request
   * @return Redirected to list page
  */

  public function level_create(Request $request, $id) 
  {
    if(!permissionCheck(['academic_structure_create','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $required = [
        'name' => 'required',
        'academic_type_id' => 'required',
        'code' => 'required',
      ];
      $validator = Validator::make($request->all(),$required, []);
      /*Check is name is quniue*/
      if(AcademicStructModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->where('code',$request->code)->where('parent_academic_struct_id',$request->parent_academic_struct_id)->where('academic_group_id',$request->academic_group_id)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already Exit', 'This group allready Exit');
        });
      }
      if($validator->fails()) 
      {
        return \Response::json(['errors'=>$validator->errors()]);        
      }
      else
      {
        DB::beginTransaction();
        try {
          $depth = ($request->parent_academic_struct_id) ? (AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$request->parent_academic_struct_id)->first(['depth'])->depth) + 1 : 1;
          $input = $request->all();
          $input['depth'] = $depth; 
          $input['client_id'] = Auth::User()->client_id;
          $input['created_by'] = Auth::User()->id;
          $input['academic_group_id'] = $id;
          $data = AcademicStructModel::create($input);
          $data->save();
          $insertId = $data->academic_struct_id;

          ActivityLog::create_activity_log('create', 'Academic Structure Level', $insertId);

          if(!Auth::User()->last_login_auth_struct && DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count() == 1) 
          {
            $last_account_structure_id = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->orderBy('academic_struct_id','asc')->first()->academic_struct_id;
            DB::table('users')->where('id',Auth::User()->id)->update(['last_login_auth_struct'=>$last_account_structure_id]);
            $userId = Auth::User()->id;
            ActivityLog::create_activity_log('update last login auth struct', 'Users', $userId);
          }
          DB::commit();
          $resData = array(
            'type'=>'level',
            'jod'=>'add',
            'client_id'=>$data->client_id,
            'group_id'=>$data->academic_group_id,
            'struct_id'=>$data->academic_struct_id,
            'parent_id'=>$data->parent_academic_struct_id,
            'name'=>$data->name,
            'is_active'=>($data->is_active=='n' ? "y" : "n"),
            'create_route'=>route('academic_structure.level.create',[$data->academic_group_id]),
            'edit_route'=>route('academic_structure.level.update',$data->academic_struct_id),
            'status_route'=>route('academic_structure.level.change_status'),
            'delete_route'=>route("academic_structure.level.delete",$data->academic_group_id)
          );

          return \Response::json(['status' => 'true','data'=>$resData, 'success'=> trans('flash.Added',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        } catch(Exception $e) { 
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['group'] = AcademicGroupModel::find($id);
      $this->data['unique_code'] = AcademicStructModel::generate_unique_code();
      $this->data['rows'] = AcademicStructModel::get_structures(Auth::user()->client_id,$id);
      $this->data['type_rows'] = AcademicTypeModel::where('is_active','y')->get();
      $this->data['parent_academic_struct_id'] = ($request->parent_academic_struct_id) ? $request->parent_academic_struct_id : 0;
      $formHtml = view(theme_admin.'.academic_structure.level.form_popup', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.level.create', $id)]);
    } 
  }

  /**
   * Update group
   *
   * @param  \Illuminate\Http\Request  $request
   * @return Redirected to list page
  */

  public function level_update(Request $request, $id) 
  {
    if(!permissionCheck(['academic_structure_update','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $required = [
        'name' => 'required',
        'academic_type_id' => 'required',
        'code' => 'required',
      ];
      $validator = Validator::make($request->all(),$required, []);
      /*Check is name is quniue*/
      if(AcademicStructModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->where('code',$request->code)->where('parent_academic_struct_id',$request->parent_academic_struct_id)->where('academic_group_id',$request->academic_group_id)->where('academic_struct_id','!=',$request->academic_struct_id)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already Exit', 'This group allready Exit');
        });
      }
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);         
      }
      else
      {
        DB::beginTransaction();
        try {
          $depth = ($request->parent_academic_struct_id) ? (AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$request->parent_academic_struct_id)->first(['depth'])->depth) + 1 : 1;
          $data = AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first();
          $input = $request->all();
          $input['depth'] = $depth;
          $input['updated_by'] = Auth::User()->id;
          $data->update($input);

          ActivityLog::create_activity_log('update', 'Academic Structure Level', $id);

          DB::commit();

          $resData = array(
            'type'=>'level',
            'job' =>'edit',
            'client_id'=>$data->client_id,
            'group_id'=>$data->academic_group_id,
            'struct_id'=>$data->academic_struct_id,
            'parent_id'=>$data->parent_academic_struct_id,
            'name'=>$data->name,
            'is_active'=>($data->is_active=='n' ? "y" : "n"),
            'create_route'=>route('academic_structure.level.create',[$data->academic_group_id]),
            'edit_route'=>route('academic_structure.level.update',$data->academic_struct_id),
            'status_route'=>route('academic_structure.level.change_status'),
            'delete_route'=>route("academic_structure.level.delete",$data->academic_group_id)
          );
          return \Response::json(['status' => 'true','data'=>$resData, 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);

        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['group_rows'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['rows'] = AcademicStructModel::get_structures(Auth::user()->client_id);
      $this->data['row'] = AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$id)->first();
      $this->data['type_rows'] = AcademicTypeModel::where('is_active','y')->get();
      $this->data['parent_academic_struct_id'] = $this->data['row']->parent_academic_struct_id;
      $formHtml = view(theme_admin.'.academic_structure.level.form_popup', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.level.update', $id)]);
    }
  }

  public function level_delete(Request $request, $id) 
  {
    if(!permissionCheck(['academic_structure_delete','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
    }
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = AcademicStructModel::findOrFail($id);
					$old_data = $data;
					$data->delete();

          ActivityLog::create_activity_log('delete', 'Academic Structure Level', $id);

					DB::commit();
					return \Response::json(['status' => 'true','group_id'=>$old_data->academic_group_id,'struct_id'=>$old_data->academic_struct_id, 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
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
  public function level_change_status(Request $request)
  {
    if(!permissionCheck(['academic_structure_update','All Permission'])) {
      return \Response::json(['errors'=>trans('flash.NoPermission')]);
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
            $data = AcademicStructModel::findOrFail($request->id);
            $data->is_active = $request->status;
            $data->save();
            ActivityLog::create_activity_log('change status', 'Academic Structure Level', $request->id);
            DB::commit();
            $status_change = ['module'=>__('adminstaticword.level'),'title'=>$data->name];
            return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function managementBulkOperation(Request $request)
  {
    $data = [
      'id' => 'required',
      'role' => 'required',
      'select_user_id.*'=>'required',
    ];
    $validator = Validator::make($request->all(),$data, []);
    if($validator->fails()) {
      Session::flash('delete', trans('flash.DeletedError'));
      return back()
        ->withErrors($validator)
        ->withInput();        
    }
    else
    {

      DB::beginTransaction();

      try {




        $select_user_array = $request->input('select_user_id');




        $SaveData = [];
   
        foreach ($select_user_array as $key => $value) {


          if($request->input('submit') != 'delete')
          {

            $SaveData[]=array(

            'academic_struct_id' => $request->id,
            'user_id' => $value,
            'role_id' => $request->role,
            'client_id' => Auth::User()->client_id,
            'created_by' => Auth::User()->id,

            );

          }
          else
          {

            $SaveDataDelete=array(

            'academic_struct_id' => $request->id,
            'user_id' => $value,
            'role_id' => $request->role,
            
            

            );

           //dd($SaveData);

            AcademicStructureUserRoleModel::where($SaveDataDelete)->delete();

          }

         
        }


        if(!empty($SaveData))
        {
          $isinsert = AcademicStructureUserRoleModel::insert($SaveData);
          DB::commit();
          Session::flash('success', trans('flash.AddedSuccessfully'));
          return redirect(route('academic_structure.management',$request->id));
        }
        else
        {


          DB::commit();
          Session::flash('delete', trans('flash.DeletedSuccessfully'));
          return redirect(route('academic_structure.management',$request->id));

        }
       
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }  


  }

  public function management(Request $request,$id){

    $columnSort = array();
    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 2 ];
    $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
    $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];
   

    

    $this->data['datatable_listing'] = 1;
    $this->data['dt_ordering'] = 1;
    $this->data['order'] =  1;
    $this->data['order_type'] = 'asc';
    $this->data['dt_fixed_columns'] = 1;
    $this->data['dt_ajax_url'] = route('academic_structure.getUserAjax');
    $this->data['columnSort'] =  $columnSort;



    $this->data['group_rows'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $this->data['rows'] = AcademicStructModel::get_structures(Auth::user()->client_id);
    $this->data['row'] = AcademicStructModel::where('client_id',Auth::user()->client_id)->where('academic_struct_id',$id)->first();

    $this->data['role'] = RoleModel::getClientRoleAll(Auth::User()->client_id);

    //dd($this->data['role']);

    $this->data['users'] = User::getUser(Auth::User()->client_id);



    return view('admin.academic_structure.level.management', $this->data);
  }


  public function getUserAjax(Request $request)
  {



    if($request->ajax()) {

      $column_list = [
          "1" => 'paragraph_contain_id',
          "2"=>'question_id'
          
          ];

      $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
      //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
      $orderColumn = $column_list[$order['column']];

      $records = array();
      $records["data"] = array();

      /* 
       * Custom Actions
       */
      if ($request->input('customActionType') == "group_action") {
          $records["customActionStatus"] = "OK";
          $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
      }

      $questions = new User;

      $academic_structure = $request->academic_structure_id;
      $role = $request->role;


      $questions = $questions->join('adm_trn_employee_details as ed','ed.user_id','users.id');
      $questions = $questions->leftJoin('adm_trn_academic_structure_user_role as asur',function($join) use($academic_structure,$role){
        $join->on('asur.user_id','users.id')
        ->where('academic_struct_id',$academic_structure);
        if($role)
        {
          $join->where('role_id',$role);
        }
      })

      ->join('roles as r','r.id','asur.role_id')
      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id');



      if($request->is_assign == 'assign')
      {
        $questions = $questions->whereNotNull('asur.academic_structure_user_role_id');
      }
      else
      {
        $questions = $questions->whereNull('asur.academic_structure_user_role_id');
      }
      $questions = $questions->where('users.client_id',Auth::User()->client_id);


      $preXhrDt = array();
       
      $questions1 = $questions->select('users.*')
      ->selectRaw("GROUP_CONCAT(distinct (if(r.client_role_id is not null,cr.role_name,r.name)) SEPARATOR  ',') as role_name")
      ->groupBy('users.id')
      ->get();

      $iTotalRecords = count($questions1);
      $iDisplayLength = intval($request->input('length'));
      $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
      $iDisplayStart = intval($request->input('start'));
      $sEcho = intval($request->input('draw'));

      $end = $iDisplayStart + $iDisplayLength;
      $end = $end > $iTotalRecords ? $iTotalRecords : $end; 


      $preXhrDt['order'] = $request->order[0]['column'];
      $preXhrDt['order_type'] = $request->order[0]['dir'];
      $preXhrDt['start'] = $request->start;
      $preXhrDt['length'] = $request->length;


      $queryString = http_build_query($preXhrDt);

      $questions = $questions->select('users.*','ed.employee_id')->selectRaw("GROUP_CONCAT(distinct (if(r.client_role_id is not null,cr.role_name,r.name)) SEPARATOR  ',') as role_name")->groupBy('users.id')->get();

      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];

      foreach ($questions as $key => $question) {

        $checkBox = "";
        $checkBox .='<input type="checkbox" class="checkBox" name="select_user_id[]" value="'.$question->id.'">';
        $records["data"][] = [ 
          $key+1,
         $question->fname.' '.$question->mname.' '.$question->lname,
         $question->employee_id,
         $question->role_name,
         
          $checkBox
        ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;


     return response()->json($records);
    }


  }
}