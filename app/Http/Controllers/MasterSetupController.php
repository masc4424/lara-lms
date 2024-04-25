<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;
use App\CategoryModel;
use App\CategoryDetailsModel;
use App\ExaminationNameModel;
use App\QuestionDifficultyModel;
use App\QuestionCategoriesModel;

class MasterSetupController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {

      if(!(permissionCheck(['master_setup_list','All Permission']) || Gate::check('master_setup.index'))){
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
    
      // $this->data['exam_data'] = ExaminationNameModel::getClientExaminationName();
      // $this->data['difficalty_data'] = QuestionDifficultyModel::getClientDifficaltyName();
      // $this->data['question_ccategories_data'] = QuestionCategoriesModel::getCategoriesName();
      // return view('admin.master_setup.show',$this->data);

      if ($request->ajax()) {
        $header_code = $request->header_code;
        $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
        $model_name = $master_setup->model_name;
        $primary_key = app("App\\".$model_name)->getKeyName();

        if($header_code=='omp'){
          $examinations = app("App\\".$model_name)::get();

        } else {
          if($header_code == "examination" && permissionCheck(['master_setup_examination','All Permission']) || $header_code == "question_difficulty" && permissionCheck(['master_setup_question_difficulty','All Permission']) || $header_code == "question_categories" && permissionCheck(['master_setup_question_categories','All Permission']) || $header_code == "gender" && permissionCheck(['master_setup_gender','All Permission']) || $header_code == "section" && permissionCheck(['master_setup_section','All Permission']) || $header_code == "question_type" && permissionCheck(['master_setup_question_type','All Permission']) || $header_code == "holiday_type" && permissionCheck(['master_setup_holiday_type','All Permission']) || $header_code == "degree_type" && 
            permissionCheck(['master_setup_holiday_type','All Permission']) || $header_code == "award" &&
            permissionCheck(['master_setup_degree_type','All Permission']) || $header_code == "result_formate_header" &&
            permissionCheck(['master_setup_degree_type','All Permission']) || $header_code == "specialization" && permissionCheck(['master_setup_specialization','All Permission']) || $header_code == "course_type" && permissionCheck(['master_setup_gender','All Permission'])){
            $examinations = app("App\\".$model_name)::where('client_id',Auth::user()->client_id);
          } else {
            $examinations = [];
          }
        }

        //$examinations = [''];
          return DataTables::of($examinations)
          ->addIndexColumn()
          ->addColumn('action', function($row) use($primary_key, $master_setup, $header_code){
            $btn = '<div class="d-inline-block">
              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              <div class="dropdown-menu dropdown-menu-end m-0">';
              if($master_setup->has_details=='y') {
                $btn .='<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="dropdown-item">View Details</a>';
              }
              $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                if($header_code!='omp'){
                  $btn .='<div class="dropdown-divider"></div>
                <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                '.csrf_field().'
                <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                <button type="submit" class="dropdown-item text-danger">Delete</button>
                </form>
              </div>';
                }
              $btn .='</div>';
            $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
      } else {


      
        $this->data['headers'] = DB::table('master_setup_header')->where('is_active','y')->get();

        return view(view_admin.'.master_setup.index',$this->data);
      }

      
    }


    /**
   * Master Setup Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function create(Request $request)
	{
    $header_code = $request->header_code;
		if($request->isMethod('post')) {
			$rule  =  array(
				'name' => 'required',
        'header_code' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {

       
				DB::beginTransaction();
				try {
					$input = array(
						'name'        		    => $request->name,
						'client_id'						=> Auth::User()->client_id,
						'created_by'					=> Auth::User()->id	
					);

          if($request->header_code == 'question_type')
          {
            $input['question_type_id']=5;
            $input['menual_order']=11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;

          }
          $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
          $model_name = $master_setup->model_name;

          // if($model_name == 'QuestionTypeModel')
          // {

          // }
					$data = app("App\\".$model_name)::create($input);
					$data->save();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>$master_setup->name]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['header_code'] = $header_code;
			$formHtml = view(view_admin.'.master_setup.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.create')]);
		}
	}

  /**
   * Master Setup Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

	public function update(Request $request, $id)
	{
    $header_code = $request->header_code;
    $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
    $model_name = $master_setup->model_name;
		if($request->isMethod('post')) { 
      
			$rule  =  array(
				'name' => 'required',
        'header_code' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$data = app("App\\".$model_name)::findOrFail($id);
					$input = array(
						'name'        		    => $request->name,
						'updated_by'					=> Auth::User()->id	
					);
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
			$formHtml = view(view_admin.'.master_setup.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('master_setup.update', $id)]);
		}
	}

  /**
   * Master Setup Details
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function details(Request $request, $hid, $id)
  {
    $master_setup = DB::table('master_setup_header')->where('id',$hid)->first();
    $model_name = $master_setup->model_name;
    $primary_key = app("App\\".$model_name)->getKeyName();
    $master_setup_details = app("App\\".$model_name)::where($primary_key,$id)->first();
    $this->data['master_setup'] = $master_setup;
    $this->data['master_setup_details'] = $master_setup_details;
    return view(view_admin.'.master_setup.'.$master_setup->code, $this->data);
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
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
