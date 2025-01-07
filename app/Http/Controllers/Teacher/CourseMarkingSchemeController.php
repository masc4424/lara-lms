<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;


use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use App\Course;


use Illuminate\Http\Request;

class CourseMarkingSchemeController extends Controller
{


  public function evaluation_marking(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = DB::table('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active','publish_on'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if($request->sortby){
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }

      if($request->input('search.value')){
        $pages = $pages->get();
      }
      //$pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('publish_on', function($row){
              return date('d-M-Y',strtotime($row->publish_on));
            })
            ->addColumn('action', function($row){
              $btn='';
              if(permissionCheck(['course_page_delete','All Permission'])) {
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <a href="'.route('pages.viewpage', ['id' => $row->course_page_id, 'course_id' => $row->course_id]).'" class="dropdown-item">View Page </a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.delete_page",$row->course_page_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
              }
              if(permissionCheck(['course_page_edit','All Permission'])) {
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                
              }
              return $btn;
            })
            ->rawColumns(['publish_on','action'])
            ->make(true);
    } else {
      $this->data['id'] = $id;
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.MarkingScheme');
      $this->data['custom_js'] = 'course_marking_scheme.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.course_marking_scheme', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function create_rubric(Request $request, $id)
  {

    if($request->isMethod('post')) {
      dd($request);
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_rubric.js';


      $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function getRubricRowTemplate(Request $request, $id)
  {
    $this->data['i'] = $request->i;
    $this->data['id'] = $id;
    return view(view_teacher.'.course.tabs.get_rubric_row_template', $this->data);
  }

}
