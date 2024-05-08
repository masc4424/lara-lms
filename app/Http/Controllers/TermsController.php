<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Terms;
use App\AcademicGroupModel;
use App\AcademicStructModel;

use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\ParagraphContainModel;

class TermsController extends Controller
{
	public function index(Request $request)
	{
		if($request->ajax()) {
			try {
					sleep(1);
					$terms = Terms::where('client_id', '=' , Auth::User()->client_id);
					if(Auth::User()->access_to_academic_struct_id) {
            $terms = $terms->whereIn('academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
          }
					if($request->term_name) {
		        $terms =$terms->where('term_name','like','%'.$request->term_name.'%');
		      }
					$terms =$terms->get(['term_id','term_serial_id','term_name','end_date','is_active','is_admission']);
					return DataTables::of($terms)
						->addIndexColumn()
						->addColumn('term_name', function($row){
							$title = '<a href="'.route('course.create_active_course',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
							return $title;
						})
						->addColumn('action', function($row){
							$btn = '';
							if(permissionCheck(['terms_update','terms_delete','All Permission'])) {
								$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';
													if(permissionCheck(['terms_update','All Permission'])){
														$btn .= '<a href="javascript:;" class="dropdown-item change-admission" data-id="'.$row->term_id.'" data-action="'.route('terms.change_admission').'" data-inverse-status="'.($row->is_admission=='n' ? "y" : "n").'">'.($row->is_admission=='n' ? "Set for Admission" : "Set for Admission").'</a>';
														$btn .= '<div class="dropdown-divider"></div>';
														$btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->term_id.'" data-action="'.route('terms.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
													}
													if(permissionCheck(['terms_delete','All Permission'])){
														$btn .= '<div class="dropdown-divider"></div>
																	<form class="form-delete" id="form_delete_'.$row->term_id.'" data-title="'.$row->term_name.'" action="'.route("terms.delete",$row->term_id).'" method="post">
																	'.csrf_field().'
																	<button type="submit" class="dropdown-item text-danger">Delete</button>
																	</form>';
													}
								$btn .= '</div>
												</div>';
								if(permissionCheck(['terms_update','All Permission'])){
									$btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("terms.update",$row->term_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Term').'"><i class="text-primary ti ti-pencil"></i></a>';
								}
							}
							return $btn;
						})
						->rawColumns(['action','term_name'])
						->make(true);

			}
			//catch exception
			catch(Exception $e) {
				return null;

			  //echo 'Message: ' .$e->getMessage();
			}
		} else {
				if(!permissionCheck(['term_list','All Permission']))
				{
					return redirect()->back()->withErrors(trans('flash.NoPermission'));
				}
				//$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

				if(Auth::user()->academic_group_id)
        {
           $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }
        else
        {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }

				return view(view_admin.'.terms.index', $this->data);
		}      
	}

	/**
   * Term Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function create(Request $request)
	{
		if(!permissionCheck(['terms_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
		if($request->isMethod('post')) { 
			
			$rule  =  array(
				'term_name' => 'required',
				'academic_group_id' => 'required',
				'academic_struct_id' => 'required',
				'start_date' => 'required',
				'end_date' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$term_serial_id = Terms::where('client_id', '=' , Auth::User()->client_id)->max('term_serial_id');
					$term_serial_id = ($term_serial_id) ? $term_serial_id : 1000;
					$input = array(
						'term_name'        		=> $request->term_name,
						'academic_group_id' 	=> $request->academic_group_id,
						'academic_struct_id' 	=> $request->academic_struct_id,
						'term_serial_id'			=> ($term_serial_id+1),	
						'start_date' 					=> date('Y-m-d',strtotime($request->start_date)),
						'end_date' 						=> date('Y-m-d',strtotime($request->end_date)),
						'client_id'						=> Auth::User()->client_id,
						'created_by'					=> Auth::User()->id	
					);
					$data = Terms::create($input);
					$data->save();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->term_name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			//$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();


			  if(Auth::user()->academic_group_id)
        {
           $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }
        else
        {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }

			$formHtml = view(view_admin.'.terms.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('terms.create')]);
		}
	}

	/**
   * Term Update
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

	public function update(Request $request, $id)
	{
		if(!permissionCheck(['terms_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
		if($request->isMethod('post')) {
			$rule  =  array(
				'term_name' => 'required',
				'academic_group_id' => 'required',
				'academic_struct_id' => 'required',
				'start_date' => 'required',
				'end_date' => 'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$data = Terms::findOrFail($id);
					$input = array(
						'term_name'        		=> $request->term_name,
						'academic_group_id' 	=> $request->academic_group_id,
						'academic_struct_id' 	=> $request->academic_struct_id,
						'start_date' 					=> date('Y-m-d',strtotime($request->start_date)),
						'end_date' 						=> date('Y-m-d',strtotime($request->end_date)),
						'updated_by'					=> Auth::User()->id	
					);
					$data->update($input);
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->term_name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = Terms::findOrFail($id);
			//$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();


			 if(Auth::user()->academic_group_id)
        {
           $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }
        else
        {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }


			$this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
			$formHtml = view(view_admin.'.terms.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('terms.update', $id)]);
		}
	}

	/**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
		if(!permissionCheck(['terms_update','All Permission'])) {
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
              $data = Terms::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Term'),'title'=>$data->term_name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }


  public function change_admission(Request $request)
  {

		// if(!(Gate::check('All Permission') || Gate::check('term.update')))
		// {
		// 	return response()->json(['error' => trans('flash.NoPermission')]);
		// }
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
              $data = Terms::findOrFail($request->id);
              $is_update = Terms::where('client_id',Auth::User()->client_id)->update(['is_admission'=>'n']);
              $set_as_addmission_term = Terms::where('term_id',$request->id)->update(['is_admission'=>'y']);
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Term'),'title'=>$data->term_name];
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
		if(!permissionCheck(['terms_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					$data = Terms::findOrFail($id);
					$old_data = $data;
					$data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->term_name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }


  public function show()
  {
  	$items = Terms::first();
		return view('admin.terms.terms',compact('items'));
  }

  public function showpolicy()
  {
      $items = Terms::first();
      return view('admin.terms.policy',compact('items'));
  }

  public function updatepolicy(Request $request)
  {
      $data = Terms::first();
      $input = $request->all();

      if(isset($data))
      {
          $data->update($input);
      }
      else
      {
          $data = Terms::create($input);
        
          $data->save();
      }

      return back()->with('success',trans('flash.UpdatedSuccessfully'));
  }


    public function test($question_id =null)
    {

	    if($question_id){

	    	$question_text = DB::select("SELECT * FROM `adm_tran_question` WHERE question_id = ".$question_id." and `question_txt` LIKE '%base64%'");

	    }
	    else
	    {
	    	$question_text_limit = DB::select("SELECT question_id FROM `adm_tran_question` WHERE `question_txt` LIKE '%base64%'");
	    }
		
	    


	    foreach($question_text_limit as $key=>$value)
	    {

	    	/*question table base64 imge update*/

	    	$question_text = DB::select("SELECT * FROM `adm_tran_question` WHERE question_id = ".$value->question_id." and `question_txt` LIKE '%base64%'");


	    	$question_txt = Utils::base64_decode_image($question_text[0]->question_txt,$value->question_id);



	    	QuestionModel::where('question_id',$value->question_id)->update(['question_txt'=>$question_txt]);

	    }	

    	/*option table base64 imge update*/

	    if($question_id){

	    	$question_option_value = DB::select("SELECT * FROM `adm_tran_question_option` WHERE question_id = ".$question_id." and  `option_value` LIKE '%base64%'");

	    }
	    else
	    {
	    	$question_option_value = DB::select("SELECT * FROM `adm_tran_question_option` WHERE `option_value` LIKE '%base64%'");
	    }


    	foreach($question_option_value as $key1=>$value1)
    	{

				$question__option_txt = Utils::base64_decode_image($value1->option_value,$question_id.'_'.$value1->question_option_id);

				QuestionOptionModel::where('question_option_id',$value1->question_option_id)->update(['option_value'=>$question__option_txt]);
    	}

    	/*contain table base64 imge update*/

    	$contain_value = array(); 

    	if($question_id){

    		$question_text = DB::select("SELECT * FROM `adm_tran_question` WHERE question_id = ".$question_id." and paragraph_contain_id is not null and `question_txt` LIKE '%base64%'");

    		foreach($question_text as $kk=>$question_text_val)
    		{
    			$contain_value =  DB::select("SELECT * FROM `adm_tran_paragraph_contain` WHERE paragraph_contain_id = ".$question_text_val->paragraph_contain_id." and `contain` LIKE '%base64%'");
    		}


	    }
	    else
	    {
	    	$contain_value =  DB::select("SELECT * FROM `adm_tran_paragraph_contain` WHERE `contain` LIKE '%base64%'");
	    }
    
	  

    	foreach($contain_value as $key2=>$value2)
    	{

				$contain_txt = Utils::base64_decode_image($value2->contain,$value->question_id.'_'.$value2->paragraph_contain_id);

				ParagraphContainModel::where('paragraph_contain_id',$value2->paragraph_contain_id)->update(['contain'=>$contain_txt]);
    	}

    	
    
    dd("All is done");

		$this->data['titale'] = '';

		return view(view_admin.'.terms.test', $this->data);

    }
}
