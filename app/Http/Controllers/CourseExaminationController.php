<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;

use App\CoursePageModel;
use App\Course;
use App\Terms;


class CourseExaminationController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = CoursePageModel::from('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }
      $pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->course_page_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Examination');
      $this->data['custom_js'] = 'course_examination.js';
      $this->data['tab_content'] = view(view_admin.'.course.tabs.examination', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }

  public function confirm_paper_checked(Request $request, $examination_id)
  {
    $countExaminationPaperCheck =  ExaminationModel::countExaminationPaperCheck($examination_id);
    $countStudentExamGiven =  ExaminationModel::countStudentExamGiven($examination_id);
    return \Response::json(['countExaminationPaperCheck'=>$countExaminationPaperCheck, 'countStudentExamGiven' => $countStudentExamGiven]);
  }
  
  public function result_process(Request $request,$examination_id,$examination_lesson_plan_schedule_id = null)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {
        ExaminationResultDetailsModel::prepare_exam_result($examination_id,$examination_lesson_plan_schedule_id);
        return \Response::json(['status' => 'true', 'success'=> 'Examination Result', 'success_details'=> 'Result has been published successfully']);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
    
  }
       
}
