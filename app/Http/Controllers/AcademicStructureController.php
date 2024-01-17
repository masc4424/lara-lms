<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use App\AcademicGroupModel;
use App\AcademicTypeModel;
use App\AcademicStructModel;
use App\AcademicStructureUserRoleModel;
use App\RoleModel;
use App\User;
use DataTables;

class AcademicStructureController extends Controller
{
  /**
   * Academic Structure Group List
   * 
  */
  public function group_list(Request $request) {
    if ($request->ajax()) {
      $academic_group = AcademicGroupModel::where('client_id',Auth::user()->client_id);
      return DataTables::of($academic_group)
              ->addIndexColumn()
              ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->academic_group_id.'" data-action="'.route('academic_structure.group.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->academic_group_id.'" data-title="'.$row->name.'" action="'.route("academic_structure.group.delete",$row->academic_group_id).'" method="post">
														'.csrf_field().'
														<button type="submit" class="dropdown-item text-danger">Delete</button>
														</form>
                          </div>
                        </div>';
                if(permissionCheck(['academic_structure_group_edit','All Permission']))
                {
                  $btn.= '<a href="'.route('academic_structure.group.update',$row->academic_group_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                }
                


                return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
    } else {
      if(!(Gate::check('All Permission') || Gate::check('academic_structure.group.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      return view(view_admin.'.academic_structure.index');
      // $this->data['rows'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->get();
      // return view('admin.academic_structure.group.index', $this->data);
    }
  }

  /**
   * Create new group
   *
   * @param  \Illuminate\Http\Request  $request
   * @return Redirected to list page
  */

  public function group_create(Request $request) {
    if($request->isMethod('post')) {
      $data = [
        'name' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      /*Check is name is quniue*/
      if(AcademicGroupModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already exist', 'Name already exist');
        });
      }
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);  
      }
      else
      {
        DB::beginTransaction();
        try {
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          $input['created_by'] = Auth::User()->id;
          $data = AcademicGroupModel::create($input);
          $data->save();
          $id = $data->academic_group_id;
          // dd($id);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.AcademicStructure')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name]),'readnotification_url'=>route('academic_structure.group.update',$id)]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
			$formHtml = view(view_admin.'.academic_structure.form_popup')->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.group.create')]);
    }
    
   
  }

  /**
   * Update group
   *
   * @param  \Illuminate\Http\Request  $request
   * @return Redirected to list page
  */

  public function group_update(Request $request, $id) {
    if($request->isMethod('post')) {
      $data = [
        'name' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      /*Check is name is quniue*/
      if(AcademicGroupModel::where('client_id',Auth::User()->client_id)->where('name',$request->name)->where('academic_group_id','!=',$id)->count())
      {
        $validator->after(function ($validator){
          $validator->errors()->add('Already exist', 'Name already exist');
        });
      }
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);       
      }
      else
      {
        DB::beginTransaction();
        try {
          $data = AcademicGroupModel::where('academic_group_id',$id)->first();
          $input['updated_by'] = Auth::User()->id;
          $input['name']=$request->input('name');
          $input['description']=$request->input('description');
          $input['is_active'] = isset($request->is_active) ? 'y' : 'n';
          $data->update($input);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.AcademicStructure')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } 
    } else {
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.AcademicStructure');
      $this->data['row'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('academic_group_id',$id)->first();
      return view(view_admin.'.academic_structure.form', $this->data);
    }
  }


  public function group_delete(Request $request, $id) 
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = AcademicGroupModel::findOrFail($id);
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.AcademicStructure')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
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
  public function group_change_status(Request $request)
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
            $data = AcademicGroupModel::findOrFail($request->id);
            $data->is_active = $request->status;
            $data->save();
            DB::commit();
            $status_change = ['module'=>__('adminstaticword.AcademicStructure'),'title'=>$data->name];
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
   * Academic Structure Level List
   * 
  */
  public function level_list(Request $request, $id) 
  {
    if($request->ajax()) {
      $academic_level = AcademicStructModel::get_structures(Auth::user()->client_id,$id);
      if(isset($request->datatable) && $request->datatable) {
        return DataTables::of($academic_level)
        ->addIndexColumn()
        ->addColumn('action', function($row){
          $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->academic_struct_id.'" data-action="'.route('academic_structure.level.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                      <div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->academic_struct_id.'" data-title="'.$row->name.'" action="'.route("academic_structure.level.delete",$row->academic_struct_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>
                  </div>';
          $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('academic_structure.level.update',$row->academic_struct_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.level').'"><i class="text-primary ti ti-pencil"></i></a>';
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
      } else {
        return response()->json($academic_level);
      }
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
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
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
      $formHtml = view(view_admin.'.academic_structure.level.form_popup', $this->data)->render();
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
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);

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
      $formHtml = view(view_admin.'.academic_structure.level.form_popup', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('academic_structure.level.update', $id)]);
    }
  }

  public function level_delete(Request $request, $id) 
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = AcademicStructModel::findOrFail($id);
					$old_data = $data;
					//$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.level')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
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