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

class TermsDetailsController extends Controller
{
	public function index(Request $request)
	{

		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		if($request->ajax()) {
			try {
					sleep(1);
					$terms = Terms::leftJoin('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')->where('adm_trn_term.client_id', '=' , Auth::User()->client_id);
			

						if(!empty($parentChildAccount))
						{
						  $terms = $terms->whereIn('adm_trn_term.academic_struct_id',$parentChildAccount);
						}
					if($request->term_name) {
		        $terms =$terms->where('adm_trn_term.term_name','like','%'.$request->term_name.'%');
		      }
					$terms =$terms->select(['adm_trn_term.term_id','adm_trn_term.term_serial_id','adm_trn_term.term_name','adm_trn_term.end_date','adm_trn_term.is_active','adm_trn_term.is_admission','st.name as semester_type']);
					
          if($request->input('search.value')){
            $terms = $terms->get();
          }

          return DataTables::of($terms)
						->addIndexColumn()
						->addColumn('term_name', function($row){
							//$title = '<a href="'.route('course.create_active_course',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';

							$title = '<a href="'.route('terms.program_by_term',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
							return $title;
						})
						->addColumn('action', function($row){
							$btn = '';
							//	if(permissionCheck(['terms_update','All Permission'])){
									$btn.= '<a href="'.route("terms_details.terms_wise_program_details",$row->term_id).'" class="btn btn-sm btn-icon" data-title="'.__('adminstaticword.Terms').' '.__('adminstaticword.wise').' '.__('adminstaticword.program').' '.__('adminstaticword.details').'"><i class="text-primary ti ti-eye"></i></a>';
							//	}
						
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

				return view(view_admin.'.terms_details.index', $this->data);
		}      
	}
	public function terms_wise_program_details(Request $request,$terms_id)
	{
		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		if($request->ajax()) {
			try {
					sleep(1);
					$terms = Terms::leftJoin('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')->where('adm_trn_term.client_id', '=' , Auth::User()->client_id);
			

						if(!empty($parentChildAccount))
						{
						  $terms = $terms->whereIn('adm_trn_term.academic_struct_id',$parentChildAccount);
						}
					if($request->term_name) {
		        $terms =$terms->where('adm_trn_term.term_name','like','%'.$request->term_name.'%');
		      }
					$terms =$terms->select(['adm_trn_term.term_id','adm_trn_term.term_serial_id','adm_trn_term.term_name','adm_trn_term.end_date','adm_trn_term.is_active','adm_trn_term.is_admission','st.name as semester_type']);
					
          if($request->input('search.value')){
            $terms = $terms->get();
          }

          return DataTables::of($terms)
						->addIndexColumn()
						->addColumn('term_name', function($row){
							//$title = '<a href="'.route('course.create_active_course',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';

							$title = '<a href="'.route('terms.program_by_term',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
							return $title;
						})
						->addColumn('action', function($row){
							$btn = '';
							//	if(permissionCheck(['terms_update','All Permission'])){
									$btn.= '<a href="'.route("terms_details.terms_wise_program_details",$row->term_id).'" class="btn btn-sm btn-icon" data-title="'.__('adminstaticword.Terms').' '.__('adminstaticword.wise').' '.__('adminstaticword.program').' '.__('adminstaticword.details').'"><i class="text-primary ti ti-eye"></i></a>';
							//	}
						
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
				return view(view_admin.'.terms_details.term_wise_program_details', $this->data);
		} 
	}
}