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
use App\SectionModel;
use App\SemesterNatureModel;
use App\AcademicStructModel;
use App\FaqModel;
use App\CommonModel;

class MasterSetupController extends Controller
{
  protected $permissions;

  public function __construct()
  {
    $this->permissions = ['master_setup_examination','master_setup_question_difficulty','master_setup_question_categories','master_setup_gender','master_setup_section','master_setup_question_type','master_setup_holiday_type','master_setup_degree_type','master_setup_course_type','master_setup_semester_type','master_setup_award','master_setup_result_formate_header','master_setup_camera','master_setup_rfid','All Permission'];
  }
  
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {//dd(Auth::user());
    if(!permissionCheck($this->permissions)){
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      $header_code = $request->header_code;
      $master_setup = DB::table('master_setup_header')->where('code',$header_code)->first();
      $model_name = $master_setup->model_name;
      $primary_key = app("App\\".$model_name)->getKeyName();
      if($header_code=='omp'){
        $results = app("App\\".$model_name);
      }
      else if($header_code=='master_setup_section'){

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $results = app("App\\".$model_name)::leftJoin('adm_tran_academic_struct','adm_tran_academic_struct.academic_struct_id','adm_mst_section.academic_struct_id')->where('adm_mst_section.is_program_section','n')->where('adm_mst_section.client_id', Auth::user()->client_id);
        if(!empty($parentChildAccount))
        {
          $results = $results->where(function($con) use($parentChildAccount){
            $con->whereIn('adm_tran_academic_struct.academic_struct_id',$parentChildAccount)->orWhereNull('adm_tran_academic_struct.academic_struct_id');
          });
        }


        $results = $results->select(['adm_mst_section.*','adm_tran_academic_struct.name as struct_name']);
      }
      /////////////////////////////// Start For FAQ Section ////////////////////////////////
      else if($header_code=='master_setup_faq'){
        $results = DB::table('adm_tran_faq AS atf')->join('adm_mst_faq_categories as amfc','amfc.faq_categories_id','=','atf.faq_categories_id')->select(
          'amfc.name AS category_name'
          ,'atf.faq_id AS faq_id'
          ,'atf.client_id AS client_id'
          ,'atf.question AS name'
          ,'atf.answer AS answer'
          ,'atf.platforms_website AS platforms_website'
          ,'atf.platforms_mobile AS platforms_mobile'
          ,'atf.users_support_staff AS users_support_staff'
          ,'atf.users_support_teacher AS users_support_teacher'
          ,'atf.users_support_students AS users_support_students'
          ,'atf.is_active AS is_active'
        )->orderBy('atf.faq_id', 'desc');
        if(Auth::user()->client_id != "1")
        {
          $results = $results->where(function($query) {
            $query->where('atf.client_id', Auth::user()->client_id)
                  ->orWhere('atf.client_id', 1);
          });
        }
      }
      /////////////////////////////// End For FAQ Section ////////////////////////////////
      else if($header_code=='master_setup_semester_type') {
        $results = app("App\\".$model_name)::leftJoin('adm_mst_semester_nature','adm_mst_semester_nature.semester_nature_id','adm_mst_semester_type.semester_nature_id')->where('adm_mst_semester_type.client_id', Auth::user()->client_id)->select(['adm_mst_semester_type.*','adm_mst_semester_nature.name as nature_name']);
      }
      else {
        $results = app("App\\".$model_name)::where('client_id', Auth::user()->client_id);
      }
      if(!permissionCheck([$header_code,'All Permission'])) {
        $results = [];
      }

      $ChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
      $ParentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);

      return DataTables::of($results)
        ->addIndexColumn()
        ->filter(function ($query) use ($request, $header_code) {
          if ($request->has('search') && $request->search['value'] != '') {
              $search = $request->search['value'];
              if($header_code=='master_setup_section') 
              {
                $query->where('adm_mst_section.name', 'like', "%{$search}%")
                      ->orWhere('adm_tran_academic_struct.name', 'like', "%{$search}%");
              } 
              else if($header_code=='master_setup_semester_type') 
              {
                $query->where('adm_mst_semester_type.name', 'like', "%{$search}%")
                      ->orWhere('adm_mst_semester_nature.name', 'like', "%{$search}%");
              }
              else if($header_code=='master_setup_faq') 
              {
                $query->where(function($query) use ($search) {
                  $query->where('atf.question', 'like', "%{$search}%")
                        ->orWhere('amfc.name', 'like', "%{$search}%");
                });
              }
              else 
              {
                $query->where('name', 'like', "%{$search}%");
              }
              
              
          }
        })
        ->addColumn('name', function($row) use($primary_key, $master_setup, $header_code) {
            if($header_code=='master_setup_section') {
              return '<div class="d-flex flex-column">'.$row->name.(($row->is_default=='y') ? ' (Default)' : '').'<small class="emp_post text-truncate text-muted">'.$row->struct_name.'</small></div>';
            }
            if($header_code=='master_setup_semester_type') {
              return '<div class="d-flex flex-column">'.$row->name.'<small class="emp_post text-truncate text-muted">'.$row->nature_name.'</small></div>';
            }
            else if($header_code=='master_setup_faq') {
              return '<div class="truncate"><a href="'.route("faq.master_setupfaq_details",[$row->faq_id]).'">'.$row->name.'</a></div>';
            } else {
              return $row->name;
            }
        })
        ->addColumn('action', function($row) use($primary_key, $master_setup, $header_code,$ChildAccount,$ParentAccount){
          $btn = '<div class="d-inline-block">
            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
            <div class="dropdown-menu dropdown-menu-end m-0">';

            if($header_code=='master_setup_faq') {

              if(($row->client_id == Auth::user()->client_id) ||  (Auth::user()->client_id == '1'))
              {
                $btn .='<a href="'.route("faq.editfaq",[$row->faq_id]).'" class="dropdown-item">Edit</a>';

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->faq_id.'" data-action="'.route('faq.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>';
                $btn .='<form class="form-delete" id="form_delete_'.$row->faq_id.'" data-title="'.$row->name.'" action="'.route("faq.delete",$row->faq_id).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
              }

            }
            else
            {

              if($header_code=='master_setup_section')
              {



                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                }
                else
                {
                  if(empty($ParentAccount))
                  {
                    


                    $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                 
                    $btn .='<div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                      '.csrf_field().'
                      <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>';
                    


                  }
                }

                

              }
              else
              {


                if($master_setup->has_details=='y') {
                  $btn .='<a href="'.route("master_setup.details",[$master_setup->id,$row->$primary_key]).'" class="dropdown-item">View Details</a>';
                }

                $btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->$primary_key.'" data-action="'.route('master_setup.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                if($header_code!='omp')
                {
                  $btn .='<div class="dropdown-divider"></div>
                    <form class="form-delete" id="form_delete_'.$row->$primary_key.'" data-title="'.$row->name.'" action="'.route("master_setup.delete",$row->$primary_key).'" method="post">
                    '.csrf_field().'
                    <input type="hidden" name="header_code" value="'.$master_setup->code.'">
                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </div>';
                }


              }



              
            }
            $btn .='</div>';
            if($header_code!='master_setup_faq')
            {
              if($header_code=='master_setup_section')
              {
                if($row->academic_struct_id && in_array($row->academic_struct_id,$ChildAccount))
                {
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                }
                else
                {

                 
                  if(empty($ParentAccount) || (count($ParentAccount) == 1))
                  {
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                }

                

              }
              else
              {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("master_setup.update",$row->$primary_key).'" data-title="'.__('adminstaticword.Edit').' '.$master_setup->name.'"><i class="text-primary ti ti-pencil"></i></a>';
              }
              
            }
          return $btn;
        })
        ->rawColumns(['name','action'])
        ->make(true);
    } else {
      $headers = DB::table('master_setup_header')->where('is_active','y')->orderBy('ordering','asc')->get();
      $this->data['headers'] = [];
      foreach($headers as $key => $header)
      {
        if(permissionCheck([$header->code,'All Permission'])) {
          $this->data['headers'][] = $header;
        }
      }
      $this->data['code'] = request('code');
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
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
          }
          $master_setup = DB::table('master_setup_header')->where('code',$request->header_code)->first();
          $model_name = $master_setup->model_name;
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
			$this->data['header_code'] = $request->header_code;
      if($request->header_code == 'master_setup_question_type') {
        $this->data['mst_question_type'] = DB::table('adm_mst_question_type')->where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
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
          if($request->header_code == 'master_setup_question_type')
          {
            $input['question_type_id'] = !empty($request->question_type_id) ? $request->question_type_id : 5;
            $input['menual_order'] = 11;
            $input['is_numeric_or_single_word'] = $request->is_numeric_or_single_word;
          }
          if($request->header_code == 'master_setup_section')
          {
            $input['academic_struct_id'] = $request->academic_struct_id;
          }
          if($request->header_code == 'master_setup_semester_type')
          {
            $input['semester_nature_id'] = $request->semester_nature_id;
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
      if($request->header_code == 'master_setup_question_type') {
        $this->data['mst_question_type'] = DB::table('adm_mst_question_type')->where('is_active','y')->orderBy('menual_order')->get(['question_type_id','name']);
      }
      if($request->header_code == 'master_setup_semester_type') {
        $this->data['semester_nature'] = SemesterNatureModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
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
    if(!permissionCheck([$master_setup->code,'All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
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
