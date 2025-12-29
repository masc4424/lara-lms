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

class PaperReviewController extends Controller
{
	public function index(Request $request)
	{

		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		if($request->ajax()) {
			try {
					sleep(1);
					$terms = Terms::leftJoin('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')->where('adm_trn_term.client_id', '=' , Auth::User()->client_id)->orderBy('adm_trn_term.term_id', 'desc');

					if($request->term_id) {
		        $terms =$terms->where('adm_trn_term.term_id','like',$request->term_id);
		      }
					$terms =$terms->select(['adm_trn_term.term_id','adm_trn_term.term_serial_id','adm_trn_term.term_name','adm_trn_term.start_date','adm_trn_term.end_date','adm_trn_term.is_active','adm_trn_term.is_admission','st.name as semester_type']);
					
          if($request->input('search.value')){
            $terms = $terms->get();
          }

          // if(permissionCheck(['program_by_term','All Permission'])){
          //   $program_by_term = true;
          // } else{
          //   $program_by_term = false;
          // }

          // if(permissionCheck(['term_view_program','All Permission'])){
          //   $term_view_program = true;
          // } else{
          //   $term_view_program = false;
          // }

          // if(permissionCheck(['active_course_create','All Permission'])){
          //   $active_course_create = true;
          // } else{
          //   $active_course_create = false;
          // }
          // if(permissionCheck(['terms_update','All Permission'])){
          //   $terms_update = true;
          // } else{
          //   $terms_update = false;
          // }
          // if(permissionCheck(['student_enroll','All Permission'])) {
          //   $student_enroll = true;
          // } else{
          //   $student_enroll = false;
          // }

          // if(permissionCheck(['ecom','All Permission'])) {
          //   $ecom = true;
          // } else{
          //   $ecom = false;
          // }
          // if(permissionCheck(['terms_delete','All Permission'])){
          //   $terms_delete = true;
          // } else{
          //   $terms_delete = false;
          // }

          // if(permissionCheck(['terms_result_process','All Permission'])){
          //   $terms_result_process = true;
          // } else{
          //   $terms_result_process = false;
          // }


          return DataTables::of($terms)
						->addIndexColumn()
						->addColumn('term_name', function($row) {
							return $row->term_name;
						})
            ->addColumn('schedule', function($row) {
							//$title = '<a href="'.route('course.create_active_course',$row->term_id).'" class=""  data-title="'. __("adminstaticword.Active") .' '. __('adminstaticword.Course').'">'.$row->term_name.'</a>';
              // if($program_by_term){
              //}
							return 'Mid Term';
						})
            ->addColumn('student_count', function($row){
              return '45';
            })
            ->addColumn('schedule_window', function($row){
              $btn = '<div class="d-flex align-items-center gap-2">
                          <div>
                              <div>Starts On: 20-Sep-2025</div>
                              <small class="text-muted">
                                  Ends on: 20-Sep-2025 
                              </small>
                          </div>';
                      
              $btn .= '</div>';
              return $btn;
            })
						->addColumn('action', function($row) {
							$btn = '';
							// if($term_view_program || $active_course_create || $terms_update || $student_enroll || $ecom || $terms_delete || $terms_result_process) {
								$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';
													
                          // if($term_view_program){
                            $btn .= '<a href="'.route('terms_details.terms_wise_program_details',$row->term_id).'" class="dropdown-item" data-id="'.$row->term_id.'" data-action="'.route('terms_details.terms_wise_program_details',$row->term_id).'">Payment Info</a>';
                          //}

								$btn .= '</div>
												</div>';
								//if($terms_update){
									$btn.= '<a href="javascript:void(0);" class="btn btn-icon btn-label-primary btn-sm" data-action="'.route("terms.update",$row->term_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Term').'"><i class="text-primary ti ti-arrow-right"></i></a>';
								//}
							//}
							return $btn;
						})
						->rawColumns(['action','term_name','schedule_window'])
            
						->make(true);

			}
			//catch exception
			catch(Exception $e) {
				return null;

			}
		} else {
				// if(!permissionCheck(['term_list','All Permission']))
				// {
					//return redirect()->back()->withErrors(trans('flash.NoPermission'));
				//}

				if(Auth::user()->academic_group_id)
        {
           $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }
        else
        {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        }
        $terms = Terms::leftJoin('adm_mst_semester_type as st', 'st.semester_type_id', 'adm_trn_term.semester_type_id')
        ->where('adm_trn_term.client_id', '=', Auth::User()->client_id)
        ->orderBy('adm_trn_term.term_id', 'desc')
        ->select([
            'adm_trn_term.term_id',
            'adm_trn_term.term_serial_id', 
            'adm_trn_term.term_name',
            'adm_trn_term.start_date',
            'adm_trn_term.end_date',
            'adm_trn_term.is_active',
            'adm_trn_term.is_admission',
            'st.name as semester_type'
        ])
        ->get();
      $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;
 
      $this->data['terms'] = $terms;
      return view(theme_admin.'.paper_review.index', $this->data);
		}      
	}
	
}