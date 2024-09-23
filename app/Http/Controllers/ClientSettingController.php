<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
Use App\ClientSetting;

use App\Helpers\ImageHelper;

class ClientSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $header_code = $request->header_code;
            $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
            $model_name = $master_setup->model_name;
            $primary_key = app("App\\".$model_name)->getKeyName();
            $setting = app("App\\".$model_name)::where('client_id',Auth::user()->client_id)->get();
              return DataTables::of($setting)
            //   ->only([
            //     'prop_label',
            //     'prop_value',
            //     'is_active'
            // ])
                    ->addIndexColumn()
                    ->editColumn('prop_value', function($row) use($primary_key, $master_setup){
                        if($row->prop_key=='logo'){
                          $image ='<img src="'.AWS_PATH_SHOW.'/client_logo/'.$row->prop_value.'" style="max-height:100px;" alt="logo">';
                          return $image;
                        }else{
                          $image =$row->prop_value;
                          return $image;
                        }
                      })
                    ->addColumn('action', function($row) use($primary_key, $master_setup){
                      $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('client_setting.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>                         
                        </div>
                      </div>';
                      $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open-setting" data-action="'.route("client_setting.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'" data-propkey="'.$row->prop_key.'"><i class="text-primary ti ti-pencil"></i></a>';
                      return $btn;
                    })
                    ->removeColumn('prop_key')
                    ->rawColumns(['action','prop_value'])
                    ->make(true);
          } else {
          
            $this->data['headers'] = DB::table('master_setup_header')->where('is_active','y')->get();
            return view(view_admin.'.master_setup.index',$this->data);
          }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function create(Request $request)
    // {
    //     $header_code = $request->header_code;
	// 	if($request->isMethod('post')) {
	// 		$rule  =  array(
	// 			'logo'=> 'required|image|mimes:jpeg,jpg,png,gif|max:2000'
	// 		);
	// 		$validator = Validator::make($request->all(),$rule);
	// 		if($validator->fails()) {
	// 			return \Response::json(['errors'=>$validator->errors()]);
	// 		} else {
	// 			DB::beginTransaction();
	// 			try {
    //                 if($request->file('logo')) {
    //                     $file = $request->file('logo');
    //                     // File extension
    //                     $extension = $file->getClientOriginalExtension();
    //                     // File Name
    //                     $filename = time().'.'.$extension;
    //                     // File upload location
    //                     $location = AWS_PATH.'/client_logo/';
    //                     // Upload file
    //                     $file->move($location,$filename);
    //                     // Remove if file exist
    //                     // if(!empty($user->user_img)){
    //                     //   if(file_exists(AWS_PATH.'/profile_img/'.$user->user_img)){
    //                     //       unlink(AWS_PATH.'/profile_img/'.$user->user_img);
    //                     //   }
    //                     // }
    //                     $input = array(
    //                     	'logo'        		            => $filename,
    //                     	'client_id'						=> Auth::User()->client_id,
    //                     	'created_by'					=> Auth::User()->id	
    //                     );
    //                     $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
    //                     $model_name = $master_setup->model_name;
    //                     $data = app("App\\".$model_name)::create($input);
    //                     $data->save();

    //                     DB::commit();
	// 				    return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$master_setup->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
    //                   }

					
					
	// 			}
	// 			catch(Exception $e) {
	// 				DB::rollback(); 
	// 				return back();
	// 			}
	// 		}
	// 	} else {
	// 		$this->data['header_code'] = $header_code;
	// 		$formHtml = view(view_admin.'.client_setting.form', $this->data)->render();
	// 		return \Response::json(['html'=>$formHtml, 'action'=>route('client_setting.create')]);
	// 	}
    // }

    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $header_code = $request->header_code;
        $propkey = $request->propkey;
        $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
        $model_name = $master_setup->model_name;
            if($request->isMethod('post')) { 
        
                if($propkey=='logo'){
                    $rule  =  array(
                        'prop_val' => 'required|image|mimes:jpeg,jpg,png,gif|max:2000',
                        'header_code' => 'required'
                    );
                }else{
                    $rule  =  array(
                        'prop_val' => 'required',
                        'header_code' => 'required'
                    );
                }
                $validator = Validator::make($request->all(),$rule);
                if($validator->fails()) {
                    return \Response::json(['errors'=>$validator->errors()]);
                } else {
                    DB::beginTransaction();
                    try {
                        $data = app("App\\".$model_name)::findOrFail($id);

                        if($propkey=='logo' && $request->file('prop_val')) {
                            $file = $request->file('prop_val');
                            $filename = ImageHelper::file_upload($file,'client_logo',$data->prop_value);

                            // File extension
                            // $extension = $file->getClientOriginalExtension();
                            // // File Name
                            // $filename = time().'.'.$extension;
                            // // File upload location
                            // $location = AWS_PATH.'/client_logo/';
                            // // Upload file
                            // $file->move($location,$filename);
                            // // Remove if file exist
                            // if(!empty($data->prop_value)){
                            //   if(file_exists(AWS_PATH.'/client_logo/'.$data->prop_value)){
                            //       unlink(AWS_PATH.'/client_logo/'.$data->prop_value);
                            //   }
                            // }
                            $input = array(
                                'prop_value'        		    => $filename,
                                'updated_by'					=> Auth::User()->id	
                            );
                        }else{
                            $input = array(
                                'prop_value'        		    => $request->prop_val,
                                'updated_by'					=> Auth::User()->id	
                            );                           
                        }
                        $data->update($input);
                        DB::commit();
                        return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>$master_setup->name]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
                    }
                    catch(Exception $e) {
                        DB::rollback(); 
                        return back();
                    }
                }
            } else {
                $this->data['row'] = app("App\\".$model_name)::findOrFail($id);
                $this->data['header_code'] = $header_code;
                $this->data['propkey']     = $propkey;
                $formHtml = view(view_admin.'.client_setting.form', $this->data)->render();
                return \Response::json(['html'=>$formHtml, 'action'=>route('client_setting.update', $id)]);
            }
    }

    public function change_status(Request $request)
    {
            // if(!(Gate::check('All Permission') || Gate::check('term.update')))
            // {
            // 	return response()->json(['error' => trans('flash.NoPermission')]);
            // }
        if($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
            'header_code' => 'required'
        ]);
        if($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {
                $header_code = $request->header_code;
                $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
                $model_name = $master_setup->model_name;
                $data = app("App\\".$model_name)::findOrFail($request->id);
                $data->is_active = $request->status;
                $data->save();
                DB::commit();
                                $status_change = ['module'=>$master_setup->name,'title'=>$data->name];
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
            // if(!(Gate::check('All Permission') || Gate::check('term.delete')))
            // {
            // 	return response()->json(['error' => trans('flash.NoPermission')]);
            // }
        if($request->ajax()) {
        DB::beginTransaction();
                try {
            $header_code = $request->header_code;
            $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
            $model_name = $master_setup->model_name;
            $data = app("App\\".$model_name)::findOrFail($request->id);
            $old_data = $data;

            

            $data->delete();
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>$master_setup->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
                }   
                catch(Exception $e) {   
                        DB::rollback(); 
                        return back();
                }
        }
    }
}
