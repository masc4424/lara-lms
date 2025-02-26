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


use App\RoleModel;
use App\PermissionsModel;
use App\Models\ActivityLog;


class PermissionController extends Controller
{
  public function meaning_of_permission(Request $request)
  {
    if($request->ajax())
    {
      try {
        $result = PermissionsModel::where('permissions.parents_id','!=','0');

        if($request->description) {
            $result = $result->where('permissions.description','like','%'.$request->description.'%');
          }

        if($request->name) {
            $result = $result->where('permissions.name','like','%'.$request->name.'%');
          }

        $result =$result->select('permissions.*')->get();
        return DataTables::of($result)
        ->addIndexColumn()
        ->addColumn('description', function($row){

            $limit = 65;
            $preview = substr($row->description, 0, $limit);

            if (strlen($row->description) > $limit) {
                  $preview .= '... <a href="javascript:void(0);" class="read-more" data-action="'.route("permission.meaning_of_permission.meaning_of_permission_view_more",$row->id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Details').'">View more</a>';
              }
              return $preview;
            })
        ->addColumn('action', function($row){
            $btn = '';
            
              if(Auth::User()->client_id == '1')
              {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("permission.meaning_of_permission.update",$row->id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Details').'"><i class="text-primary ti ti-pencil"></i></a>';
              }
              else
              {
                if(!permissionCheck(['meaning_of_permission_edit','All Permission']))
                {
                  $btn.= '<a href="javascript:void(0);" class="read-more" data-action="'.route("permission.meaning_of_permission.meaning_of_permission_view_more",$row->id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Details').'"><i class="text-primary ti ti-eye"></i></a>';
                }
                else
                {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("permission.meaning_of_permission.update",$row->id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Details').'"><i class="text-primary ti ti-pencil"></i></a>';
                }
              }
              
            
            return $btn;
        })
        ->rawColumns(['action','description'])
        ->make(true);
      }
      //catch exception
      catch(Exception $e) {
       // return null;

        echo 'Message: ' .$e->getMessage();
      }
    }
    else
    {
      if(!permissionCheck(['meaning_of_permission','All Permission']))
      {
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(view_admin.'.permission.list_meaning_of_permission');
    }
  }

  public function update_meaning_of_permission(Request $request, $id)
  {
    // if(!permissionCheck(['terms_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) {
      $rule  =  array(
        'description' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = PermissionsModel::findOrFail($id);
          $input = array(
            'description'         => $request->description
          );
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Permissions',$id);                                            
          DB::commit();


          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Details')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->term_name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      
      $this->data['row'] = PermissionsModel::where('id',$id)->first();


      $formHtml = view(view_admin.'.permission.form_description', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('permission.meaning_of_permission.update', $id)]);
    }
  }

  public function meaning_of_permission_view_more(Request $request, $id)
  {
    
      
      $this->data['row'] = PermissionsModel::where('id',$id)->first();


      $formHtml = view(view_admin.'.permission.meaning_of_permission_view_more', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('permission.meaning_of_permission.meaning_of_permission_view_more', $id)]);
    
  }
}
