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
use App\SectionModel;
use App\SemesterTypeModel;
use Session;
use App\UniversityProgramModel;
use App\TermUpProgramSemesterModel;
use App\CommonModel;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;
use App\Course;
use App\Models\ActiveCourseStudentGrade;

class TermsController extends Controller
{
	public function index(Request $request)
	{

		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		if($request->ajax()) {
			try {
					sleep(1);
					$terms = Terms::leftJoin('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')->where('adm_trn_term.client_id', '=' , Auth::User()->client_id)->orderBy('adm_trn_term.term_id', 'desc');
			
					/*
						if(!empty($parentChildAccount))
						{
						  $terms = $terms->whereIn('adm_trn_term.academic_struct_id',$parentChildAccount);
						}
						*/
					if($request->term_name) {
		        $terms =$terms->where('adm_trn_term.term_name','like','%'.$request->term_name.'%');
		      }
					$terms =$terms->select(['adm_trn_term.term_id','adm_trn_term.term_serial_id','adm_trn_term.term_name','adm_trn_term.start_date','adm_trn_term.end_date','adm_trn_term.is_active','adm_trn_term.is_admission','st.name as semester_type']);
					
          if($request->input('search.value')){
            $terms = $terms->get();
          }

          return DataTables::of($terms)
						->addIndexColumn()
						->addColumn('term_name', function($row){
							//$title = '<a href="'.route('course.create_active_course',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
              $title=$row->term_name;
              if(permissionCheck(['program_by_term','All Permission'])){
							$title = '<a href="'.route('terms.program_by_term',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
              }
							return $title;
						})
						->addColumn('action', function($row){
							$btn = '';
							if(permissionCheck(['terms_update','terms_delete','student_enroll','active_course_create','All Permission'])) {
								$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';
													
                          if(permissionCheck(['term_view_program','All Permission'])){
                            $btn .= '<a href="'.route('terms_details.terms_wise_program_details',$row->term_id).'" class="dropdown-item" data-id="'.$row->term_id.'" data-action="'.route('terms_details.terms_wise_program_details',$row->term_id).'">View Programs</a>';
                            $btn .= '<div class="dropdown-divider"></div>';
                          }

                          if(permissionCheck(['active_course_create','All Permission'])){
                            $btn .= '<a href="'.route('terms.createTermActiveCourse',$row->term_id).'" class="dropdown-item auto-assign-active-course1" data-id="'.$row->term_id.'" data-action="'.route('terms.createTermActiveCourse',$row->term_id).'">Create Active Course</a>';
                            $btn .= '<div class="dropdown-divider"></div>';
                          }

													if(permissionCheck(['terms_update','All Permission'])){
														$btn .= '<a href="javascript:;" class="dropdown-item change-admission" data-id="'.$row->term_id.'" data-action="'.route('terms.change_admission').'" data-inverse-status="'.($row->is_admission=='n' ? "y" : "n").'">'.($row->is_admission=='n' ? "Set for Admission" : "Inactive for Admission").'</a>';
														$btn .= '<div class="dropdown-divider"></div>';
														$btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->term_id.'" data-action="'.route('terms.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
													}

													// $btn .= '<div class="dropdown-divider"></div>';
													// $btn .= '<a href="'.route('terms.autoAssignActiveCourse',$row->term_id).'" class="dropdown-item auto-assign-active-course1" data-id="'.$row->term_id.'" data-action="'.route('terms.autoAssignActiveCourse',$row->term_id).'">Auto Assign Active Course</a>';
													//$btn .= '<div class="dropdown-divider"></div>';

                          // if(permissionCheck(['student_enroll','All Permission'])) {
                          //   $btn.= '<div class="dropdown-divider"></div>';
                          // }
                          if(permissionCheck(['student_enroll','All Permission'])) {
                            $btn.= '<div class="dropdown-divider"></div>';
                            $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['term',$row->term_id]).'" class="dropdown-item change-status">Auto Assign Student to Course </a>
                                    <div class="dropdown-divider"></div>';
                          }
                          if(permissionCheck(['ecom','All Permission'])) {
                            $btn.= '<a href="'.route('sell_program.index', $row->term_id).'" class="dropdown-item">Choose Sell Program</a>
                                    <div class="dropdown-divider"></div>';
                          }

													if(permissionCheck(['terms_delete','All Permission'])){
														$btn .= '
																	<form class="form-delete" id="form_delete_'.$row->term_id.'" data-title="'.$row->term_name.'" action="'.route("terms.delete",$row->term_id).'" method="post">
																	'.csrf_field().'
																	<button type="submit" class="dropdown-item text-danger">Delete</button>
																	</form>
                                  <div class="dropdown-divider"></div>';
													}
                          $btn .= '<a href="'.route('terms.result_process',$row->term_id).'" class="dropdown-item auto-assign-active-course1 d-none" data-id="'.$row->term_id.'" data-action="'.route('terms.result_process',$row->term_id).'">Result Process (Ending Term)</a>';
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

				return view(theme_admin.'.terms.index', $this->data);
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

      $sections = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->where('is_default','y')->count();
      if($sections <= 0) {
        return response()->json(['error' => trans('flash.NoSection')]);
      }

			
			$rule  =  array(
				'term_name' => 'required',
				//'academic_group_id' => 'required',
				'academic_struct_id' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'semester_type_id'=>'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
        $duplicateCheck = Terms::where('client_id', Auth::User()->client_id)
          ->where('term_name', $request->term_name)
          ->where('semester_type_id', $request->semester_type_id)
          ->where('academic_struct_id', $request->academic_struct_id)
          ->where('start_date', date('Y-m-d',strtotime($request->start_date)))
          ->where('end_date', date('Y-m-d',strtotime($request->end_date)))
          ->where('is_active', 'y') // Only check active terms
          ->first();
            
        if($duplicateCheck) {
            return \Response::json([
                'errors' => [
                    'duplicate' => ['A term with the same details already exists.']
                ]
            ]);
        }
				DB::beginTransaction();
				try {
					$term_serial_id = Terms::where('client_id', '=' , Auth::User()->client_id)->max('term_serial_id');
					$term_serial_id = ($term_serial_id) ? $term_serial_id : 1000;
					$input = array(
						'term_name'        		=> $request->term_name,
						'semester_type_id'=>$request->semester_type_id,
						'academic_group_id' 	=> AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first()->academic_group_id,
						'academic_struct_id' 	=> $request->academic_struct_id,
						'term_serial_id'			=> ($term_serial_id+1),	
						'start_date' 					=> date('Y-m-d',strtotime($request->start_date)),
						'end_date' 						=> date('Y-m-d',strtotime($request->end_date)),
						'client_id'						=> Auth::User()->client_id,
						'created_by'					=> Auth::User()->id,
            'ordering_key'        => Terms::where('client_id', '=' , Auth::User()->client_id)->max('ordering_key')+1,
            'is_department_specific' => $request->has('is_department_specific') ? 'y' : 'n',
            'referral_term_id'       =>$request->referral_term_id
					);
					$insertId = Terms::insertGetId($input);
          ActivityLog::create_activity_log('create', 'Terms', $insertId);
					//$data->save();
					DB::commit();

					//$result = DB::select('call 	termCreateActiveCourse('.$insertId.', 0)');
					
					return \Response::json(['status' => 'true', 'redirect_url' => route('terms.createTermActiveCourse',$insertId), 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->term_name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			//$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();


			$this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['examination_name_list'] = SemesterTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['referral_term'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['show_referral_term'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('is_copy_prev_yr_course_structure', 'y')->exists();

			$formHtml = view(theme_admin.'.terms.form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('terms.create')]);
		}
	}



	public function autoAssignActiveCourse(Request $request,$term_id)
	{
		try {
				//$return_auto_assign_active_course = Terms::autoAssignActiveCourse($term_id,Auth::user()->client_id,Auth::user()->id);

        $result = DB::select('call 	termCreateActiveCourse('.$term_id.')');
				
        Session::flash('success',__('adminstaticword.all_assign_courses_are_active'));
        return redirect()->route('course.index');
			}
			catch(Exception $e) {
				DB::rollback(); 
				return back();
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
				//'academic_group_id' => 'required',
				'academic_struct_id' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'semester_type_id'=>'required'
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
        // Check for duplicate record (excluding current record being updated)
        $duplicateCheck = Terms::where('client_id', Auth::User()->client_id)
                              ->where('term_name', $request->term_name)
                              ->where('semester_type_id', $request->semester_type_id)
                              ->where('academic_struct_id', $request->academic_struct_id)
                              ->where('start_date', date('Y-m-d',strtotime($request->start_date)))
                              ->where('end_date', date('Y-m-d',strtotime($request->end_date)))
                              ->where('is_active', 'y')
                              ->where('term_id', '!=', $id) // Exclude current record
                              ->first();
        
        if($duplicateCheck) {
          return \Response::json(['error' => 'A semester with this name, type, and promotion details already exists.']);
        }
				DB::beginTransaction();
				try {
					$data = Terms::findOrFail($id);
					$input = array(
						'term_name'        		=> $request->term_name,
						'academic_group_id' 	=> AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first()->academic_group_id,
						'academic_struct_id' 	=> $request->academic_struct_id,
						'semester_type_id'=>$request->semester_type_id,
						'start_date' 					=> date('Y-m-d',strtotime($request->start_date)),
						'end_date' 						=> date('Y-m-d',strtotime($request->end_date)),
            'is_department_specific' => $request->has('is_department_specific') ? 'y' : 'n',
            'referral_term_id'       =>$request->referral_term_id,
						'updated_by'					=> Auth::User()->id	
					);
					$data->update($input);
          ActivityLog::create_activity_log('update', 'Terms', $id);
					DB::commit();


					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->term_name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			// $this->data['row'] = Terms::join('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')->findOrFail($id);
      $this->data['row'] = Terms::join('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')
        ->select('adm_trn_term.*')
        ->findOrFail($id);

			//$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['examination_name_list'] = SemesterTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        $this->data['referral_term'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['show_referral_term'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('is_copy_prev_yr_course_structure', 'y')->exists();

			$formHtml = view(theme_admin.'.terms.form', $this->data)->render();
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
              ActivityLog::create_activity_log('change status', 'Terms', $request->id);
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
              //$is_update = Terms::where('client_id',Auth::User()->client_id)->update(['is_admission'=>'n']);
              $set_as_addmission_term = Terms::where('term_id',$request->id)->update(['is_admission'=>$request->status]);
              ActivityLog::create_activity_log('update', 'Terms', $request->id);
              DB::commit();
              $data1 = Terms::findOrFail($request->id);

							$status_change = ['module'=>__('adminstaticword.Term'),'title'=>$data1->term_name];
              return response()->json(['success' => ($data1->is_admission == 'y') ? 'Registration Status - '. ' ' .trans('flash.StatusActive', $status_change) : 'Registration Status - '. ' ' .trans('flash.StatusInactive', $status_change)]);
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
          ActivityLog::create_activity_log('delete', 'Terms', $id);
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

		return view(theme_admin.'.terms.test', $this->data);

    }


  public function program_by_term(Request $request,$term_id = null)
  {

    if(is_null($term_id)){
      
      $active_term = Terms::getActiveTerms();
      if($active_term){
        $term_id = $active_term->term_id;
      }
      
      $this->data['term_id'] = $term_id;
      
    } else {
      $this->data['term_id'] = $term_id;
    }

    $this->data['terms'] = Terms::where('term_id',$term_id)->first();
  	
   
    if(!permissionCheck(['program_list', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $client_id = Auth::User()->client_id;
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

    if ($request->ajax())
    {
      try
      {
        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')

        

        ->leftJoin('adm_tran_program_student as ps',function($join) use($term_id) { $join->on('ps.university_program_id', 'adm_mst_university_program.university_program_id')->where('ps.term_id', $term_id);} )
        ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->LeftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
        

          ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
          ->where('c.term_id', '=' , $term_id)
          ->groupBy('adm_mst_university_program.university_program_id');
          
          if(!empty($parentChildAccount))
          {
            $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
          }
          if($request->name)
          {
            $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
          }
          if($request->status!='')
          {
            $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
          }
          $programs = $programs ->select([
        'adm_mst_university_program.university_program_id',
        'adm_mst_university_program.name',
        'as.name as department',
        'adm_mst_university_program.is_active',
        'a.name as award_name',
        'amp.name as duration',
        'c.term_id',
        DB::raw('count(DISTINCT ps.user_id) as number_student')
      ]);
          //->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'as.name as department', 'adm_mst_university_program.is_active','a.name as award_name','amp.name as duration,DB::raw(count("ps.user_id") as number_student)']);

                //  dd($programs->get());

                if($request->input('search.value')){
                  $programs = $programs->get();
                }
        
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('universityprogram.courseList',$row->university_program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
               ->addColumn('no_of_student', function($row){
                $name = $row->number_student;
                return $name;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';

                            

                              if(permissionCheck(['student_enroll','All Permission'])) {
                                $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['program_term',$row->university_program_id,$row->term_id]).'" class="dropdown-item change-status">Auto Assign Student to Course </a>';
                              }

                              if(permissionCheck(['student_enroll','All Permission'])) {
                                $btn.= '<div class="dropdown-divider"></div>';
                              }

                              if(permissionCheck(['programbytermSemester','All Permission'])) {
                              $btn.= '<a href="'.route('terms.programbytermSemester',[$row->university_program_id,$row->term_id]).'" class="dropdown-item change-status">Semester wise students</a>'; 
                              }

                              if(permissionCheck(['programbytermSemester','All Permission'])) {
                                $btn.= '<div class="dropdown-divider"></div>';
                              }

                              if(permissionCheck(['course_wise_students','All Permission'])) {
                                $btn.= '<a href="'.route('terms.course_wise_students',[$row->university_program_id,$row->term_id]).'" class="dropdown-item change-status">Course wise students</a>';
                              }


                            $btn.= '</div>
                          </div>';
               


                  return $btn;
              })
              ->rawColumns(['action','name','no_of_student'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      return view(theme_admin.'.terms.program_by_term', $this->data);
    }
  }



  public function programbytermSemester(Request $request, $unv_program_id = null, $term_id = null)
  {

    $this->data['term_id'] = $term_id;
    $this->data['unv_program_id']=$unv_program_id;
    $this->data['university_program'] = UniversityProgramModel::where('university_program_id', $unv_program_id)->first();
    


    if ($request->ajax())
    {
      try
      {
        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')

        

        ->Join('adm_tran_program_student as ps',function($join) use($term_id) { 
        	$join->on('ps.university_program_id', 'adm_mst_university_program.university_program_id')
        	->where('ps.term_id', $term_id);
        	} )
        
        ->Join('adm_mst_program as amp', 'amp.program_id', 'ps.program_id')
        

        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('c.term_id', '=' , $term_id)
        ->where('adm_mst_university_program.university_program_id', '=' , $unv_program_id)
        ->groupBy('ps.program_id');





          if($request->name)
          {
            $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
          }
          if($request->status!='')
          {
            $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
          }
          $programs = $programs ->select([
        'adm_mst_university_program.university_program_id',
        //'adm_mst_university_program.name',
        'amp.program_id',
        'amp.name',
        'as.name as department',
        'adm_mst_university_program.is_active',
        'amp.name as duration',
        'c.term_id',
        DB::raw('count(DISTINCT ps.user_id) as number_student')
      ]);
          
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('universityprogram.courseList',$row->university_program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
               ->addColumn('no_of_student', function($row){
                $name = $row->number_student;
                return $name;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';


                              if(permissionCheck(['student_enroll','All Permission'])) {
                                $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['program_term_semester',$row->university_program_id,$row->program_id,$row->term_id]).'" class="dropdown-item change-status">Auto Assign Student to Course </a>';
                              }


                              if(permissionCheck(['student_enroll','All Permission'])) {
                                $btn.= '<div class="dropdown-divider"></div>';
                              }

                              if(permissionCheck(['course_wise_students','All Permission'])) {
                                $btn.= '<a href="'.route('terms.course_wise_students',[$row->university_program_id,$row->term_id,$row->program_id]).'" class="dropdown-item change-status">Course wise student</a>';
                              }

                            $btn.= '</div>
                          </div>';
               


                  return $btn;
              })
              ->rawColumns(['action','name','no_of_student'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      return view(theme_admin.'.terms.program_by_term_course', $this->data);
    }

  }


  public function course_wise_students(Request $request, $program_id = null, $term_id = null, $sem_id = null)
  {

  	try
  	{

      $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
      if(empty($term)){
        $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
      }
        


      $subQueryCourses = Course::from('courses as c')
      ->leftJoin('adm_tran_course_student as cs', 'c.id', '=', 'cs.course_id')
      ->select('c.id', 'c.term_id', 'c.mst_courses_id', 'c.title', DB::raw('COUNT(DISTINCT cs.user_id) AS course_n_student'))
      ->groupBy('c.id');

      $query = UniversityProgramModel::join('adm_tran_academic_struct as as', 'as.academic_struct_id', '=', 'adm_mst_university_program.academic_struct_id')
      ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'adm_mst_university_program.university_program_id')
      ->joinSub($subQueryCourses, 'c', function ($join) {
          $join->on('c.mst_courses_id', '=', 'upc.mst_courses_id');
      })
      ->join('adm_tran_program_student as ps', function ($join) use($term_id) {
          $join->on('ps.university_program_id', '=', 'adm_mst_university_program.university_program_id')
              ->where('ps.term_id', '=', $term_id);
      })
      ->leftJoin('adm_mst_award as a', 'a.award_id', '=', 'adm_mst_university_program.award_id')
      ->leftJoin('adm_mst_program as amp', 'amp.program_id', '=', 'adm_mst_university_program.duration')
      ->where('adm_mst_university_program.client_id', Auth::user()->client_id);

      // if(!is_null($sem_id)){
      //   $query = $query->where('amp.program_id', $sem_id);
      // }
      $query = $query->where('c.term_id', $term_id)
      ->groupBy('c.id')
      ->select(
          'adm_mst_university_program.university_program_id',
          'c.id as course_id',
          'c.term_id',
          'adm_mst_university_program.name',
          'as.name as department',
          'adm_mst_university_program.is_active',
          'a.name as award_name',
          'amp.name as duration',
          DB::raw('COUNT(DISTINCT ps.user_id) AS number_student'),
          'c.course_n_student',
          DB::raw('COALESCE(COUNT(DISTINCT ps.user_id), 0) - COALESCE(c.course_n_student, 0) AS unallocated_student'),
          'c.title'
      )
      ->get();

      $this->data['course_list'] = $query;
      $this->data['program_id'] = $program_id;
    }
    catch(Exception $e)
    {

      return null;
    } 

    return view(theme_admin.'.terms.course_wise_students', $this->data);
  }



  public function createTermActiveCourse(Request $request, $term_id = null){
    $this->data['term_id'] = $term_id;
    
    $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
    if($request->isMethod('post')) {

    	TermUpProgramSemesterModel::where('created_by',Auth::user()->id)->delete();
      $multi_ids = $request->input('multi_id');
      $term_id = $request->input('term_id');
      $ins_data = [];
      $rand_number =rand();
      if(!empty($multi_ids)) {
        foreach ($multi_ids as $key => $value) {
          if(!empty($value)) {
            foreach ($value as $k => $v) {
              $ins_data[] = [
                'term_id' => $term_id,
                'university_program_id' => $key,
                'program_id' => $v,
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id,
                'rand_number' => $rand_number,
              ];
            }
            
          }
          
        }
      }

      if(!empty($ins_data)) {
        $reult = TermUpProgramSemesterModel::insert($ins_data);
        if($reult) {
          $active_course = DB::select('call termCreateActiveCourse('.$term_id.','.$rand_number.')');
          return redirect()->route('terms.index')->with('success', 'Active course created successfully.');
        }else {
          return redirect()->route('terms.index')->with('error', 'Some error occurred! Please try again.');
        }
      }
      return redirect()->route('terms.index')->with('error', 'Some error occurred! Please try again.');
    } 
    else 
    {



      $this->data['term_details'] = Terms::select('term_name','term_id','start_date','end_date')->where(['client_id' => Auth::User()->client_id, 'term_id' => $term_id])->first();


      $sub_con = '';

      if(!empty($parentChildAccount))
			{
			  $sub_con = 'AND up.academic_struct_id in('.implode(',',$parentChildAccount).')';
			}
			//dd($sub_con);


      $results = DB::select("

    	SELECT
            t1.*,
            COUNT(c.id) AS have_active_course
        FROM
            (
            SELECT
                `up`.`university_program_id`,
                `up`.`name` AS `uv_program`,
                COUNT(
                    upc.university_program_course_id
                ) AS number_of_have_course,
                `p`.`program_id`,
                `p`.`name` AS `semester_name`
            FROM
                `adm_mst_university_program` AS `up`
            INNER JOIN `adm_mst_university_program_course` AS `upc`
            ON
                `up`.`university_program_id` = `upc`.`university_program_id`


						INNER JOIN `adm_mst_university_program_course_semester` AS `upcs`
            ON
                `upc`.`university_program_course_id` = `upcs`.`university_program_course_id`


            INNER JOIN `adm_mst_program` AS `p`
            ON
                `p`.`program_id` = `upcs`.`program_id`
            INNER JOIN `adm_trn_term` AS `t`
            ON
                `t`.`semester_type_id` = `p`.`semester_type_id` AND `t`.`term_id` = $term_id
            WHERE
                `up`.`client_id` = ".Auth::user()->client_id ."  ".$sub_con."  
            GROUP BY
                `up`.`university_program_id`,
                `upcs`.`program_id`
        ) AS t1
        JOIN adm_mst_university_program_course AS upc
        ON
            upc.university_program_id = t1.university_program_id 

        INNER JOIN `adm_mst_university_program_course_semester` AS `upcs`
            ON
                `upc`.`university_program_course_id` = `upcs`.`university_program_course_id` AND upcs.program_id = t1.program_id
        LEFT JOIN courses AS c
        ON
            c.mst_courses_id = upc.mst_courses_id AND t1.program_id = upcs.program_id AND c.term_id = ".$term_id."
        GROUP BY
            t1.university_program_id,
            t1.program_id;
    	");


      $program_result = [];
      foreach ($results as $result) {
            $programId = $result->university_program_id;
            $programName = $result->uv_program;

            if (!isset($program_result[$programId])) {
                $program_result[$programId] = [
                    'program_name' => $programName,
                    'program_id' => $programId,
                    'semesters' => []
                ];
            }

            $program_result[$programId]['semesters'][] = [
                'name' => $result->semester_name,
                'sem_id' => $result->program_id,
                'is_checked' => $result->number_of_have_course == $result->have_active_course ? 'checked disabled' : ''
            ];
        }

      $this->data['programs'] = $program_result;
      $this->data['route_list'] = route('terms.index');

      return view(theme_admin.'.terms.create_active_course', $this->data);
    }
  }

  public function result_process(Request $request, $term_id)
  {
    $this->data['term_id'] = $term_id;
    $rand_number = rand();

    DB::select('call user_selection_result_process('.$term_id.','.$rand_number.')');

    if ($request->ajax()) {
      try {
        $status = ActiveCourseStudentGrade::leftJoin('adm_tran_selected_user_result_process as surp', function ($join) {
          $join->on('surp.term_id', '=', 'adm_tran_active_course_student_grade.term_id')
                ->on('surp.mst_course_id', '=', 'adm_tran_active_course_student_grade.mst_course_id')
                ->on('surp.student_id', '=', 'adm_tran_active_course_student_grade.student_id')
                ->where('surp.result_process_type', 'ac');
          })
          ->where('adm_tran_active_course_student_grade.term_id', $term_id)
          ->selectRaw('
            COUNT(adm_tran_active_course_student_grade.active_course_student_grade_id) as total_acsg,
            SUM(CASE WHEN surp.selected_user_result_process_id IS NULL THEN 1 ELSE 0 END) as total_surp,
            SUM(CASE WHEN adm_tran_active_course_student_grade.is_publish = "y" THEN 1 ELSE 0 END) as publish,
            SUM(CASE WHEN adm_tran_active_course_student_grade.process_status = "f" THEN 1 ELSE 0 END) as finalize
          ')
          ->first();

        $data = [
          ['process_name' => 'Academic Result Process'],
          ['process_name' => 'Review Result Process'],
        ];

        return DataTables::of($data)
          ->addIndexColumn()
          ->addColumn('status', function($row) use ($status) {
              if ($status->total_surp > 0) {
                return '<span class="badge bg-label-info">' . __('adminstaticword.Inprocessed') . '</span>';
              } elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->finalize == $status->total_acsg) {
                  return '<span class="badge bg-label-primary">' . __('adminstaticword.Finalized') . '</span>';
              } elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->publish == $status->total_acsg) {
                  return '<span class="badge bg-label-success">' . __('adminstaticword.Published') . '</span>';
              } else {
                  return '<span class="badge bg-label-warning">' . __('adminstaticword.ProvisionalResultProcessed') . '</span>';
              }
          })
          ->addColumn('action', function($row) use ($status, $term_id) {
              if ($status->total_surp > 0) $currentStatus = 'i';
              elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->finalize == $status->total_acsg) $currentStatus = 'f';
              elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->publish == $status->total_acsg) $currentStatus = 'p';
              else $currentStatus = 'prf';

              $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="text-primary ti ti-dots-vertical"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end m-0">';
              
              if ($currentStatus === 'i') {
                  $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.ProvisionalResultProcess') . '</a>';
              } elseif ($currentStatus === 'prf') {
                  $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.Finalize') . '</a>';
                  $btn .= '<div class="dropdown-divider"></div>';
                  $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.RollBack') . '</a>';
              } elseif ($currentStatus === 'f') {
                  $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.Publish') . '</a>';
                  $btn .= '<div class="dropdown-divider"></div>';
                  $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.RollBack') . '</a>';
              } elseif ($currentStatus === 'p') {
                  $btn .= '';
              }

              $btn .= '</div></div>';
              return $btn;
          })
          ->rawColumns(['status', 'action'])
          ->make(true);

      } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
      }

    } else {
        $this->data['route_list'] = route('terms.index');
        return view(theme_admin.'.terms.result_process_index', $this->data);
      }
  }
}