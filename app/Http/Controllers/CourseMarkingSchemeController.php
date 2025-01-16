<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use App\Course;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeCourse;
use DB;
use DataTables;
use Log;

use Illuminate\Http\Request;

class CourseMarkingSchemeController extends Controller
{
  public function marking_scheme(Request $request, $id)
  {
    if ($request->ajax()) {
      // $pages = DB::table('adm_trn_course_page as cp')
      //                 ->join('users as u','u.id','cp.created_by')
      //                 ->where('cp.client_id', Auth::User()->client_id)
      //                 ->where('cp.course_id', $id)
      //                 ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active','publish_on'])
      //                 ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      // if($request->sortby){
      //   if($request->sortby == 'id_desc') {
      //     $pages = $pages->orderBy('cp.course_page_id', 'desc');
      //   } else if($request->sortby == 'date_asc') {
      //     $pages = $pages->orderBy('cp.publish_on', 'asc');
      //   } else {
      //     $pages = $pages->orderBy('cp.publish_on', 'desc');
      //   }
      // }

      // if($request->input('search.value')){
      //   $pages = $pages->get();
      // }
      // //$pages = $pages->get();
      // return DataTables::of($pages)
      //       ->addIndexColumn()
      //       ->addColumn('publish_on', function($row){
      //         return date('d-M-Y',strtotime($row->publish_on));
      //       })
      //       ->addColumn('action', function($row){
      //         $btn='';
      //         if(permissionCheck(['course_page_delete','All Permission'])) {
      //           $btn = '<div class="d-inline-block">
      //                   <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
      //                   <div class="dropdown-menu dropdown-menu-end m-0">
      //                       <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
      //                       <div class="dropdown-divider"></div>
      //                       <a href="'.route('pages.viewpage', ['id' => $row->course_page_id, 'course_id' => $row->course_id]).'" class="dropdown-item">View Page </a>
      //                       <div class="dropdown-divider"></div>
      //                       <form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.delete_page",$row->course_page_id).'" method="post">
      //                       '.csrf_field().'
      //                       <button type="submit" class="dropdown-item text-danger">Delete</button>
      //                       </form>
      //                   </div>
      //                   </div>';
      //         }
      //         if(permissionCheck(['course_page_edit','All Permission'])) {
      //           $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                
      //         }
      //         return $btn;
      //       })
      //       ->rawColumns(['publish_on','action'])
      //       ->make(true);
    } else {
      $this->data['scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
      $this->data['row'] = Course::find($id);
      $this->data['selected_marking_scheme'] = MarkingSchemeCourse::select(
        'adm_gc_marking_scheme_course.*',
        'adm_mst_gc_marking_scheme_header.name as scheme_name'
      )
      ->join('adm_mst_gc_marking_scheme_header', 'adm_gc_marking_scheme_course.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
      ->where('course_id', $id)
      ->first();

      if ($this->data['selected_marking_scheme']) {
        $marking_scheme_data = MarkingScheme::getMarschemeDetails($this->data['selected_marking_scheme']->gc_marking_scheme_header_id);
        $this->data['initial_marking_scheme'] = view(theme_admin.'.course.tabs.course_marking_scheme_ajax', [
            'marking_scheme' => $marking_scheme_data,
            'course_id' => $id,
            'tran_gc_marking_scheme_id' => $this->data['selected_marking_scheme']->gc_marking_scheme_header_id,
        ])->render();
      }
      $this->data['marking_scheme_count'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
      $this->data['title'] = __('adminstaticword.MarkingScheme');
      $this->data['custom_js'] = 'course_marking_scheme.js';
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.course_marking_scheme', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function getMarkingSchemeByAjax(Request $request) 
  {
    try {
      if ($request->ajax()) {
        $gc_marking_scheme_header_id = $request->id;
        $course_id = $request->course_id;
        
        $marking_scheme_data = MarkingScheme::getMarschemeDetails($gc_marking_scheme_header_id);
        
        $view_data = [
            'marking_scheme' => $marking_scheme_data,
            'course_id' => $course_id,
        ];
        

        // dd($view_data);
        
        $html = view(theme_admin.'.course.tabs.course_marking_scheme_ajax', $view_data)->render();
        
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }
      
      return response()->json([
          'success' => false,
          'message' => 'Invalid request'
      ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong! ' . $e->getMessage()
        ]);
    }
  }

  public function saveMarkingScheme(Request $request)
  {
    // dd(123);
    try {
      $validated = $request->validate([
          'gc_marking_scheme_header_id' => 'required',
          'course_id' => 'required',
      ]);

      $existingScheme = MarkingSchemeCourse::where('course_id', $request->input('course_id'))->first();

      if ($existingScheme) {
        $existingScheme->update([
          'gc_marking_scheme_header_id' => $request->input('gc_marking_scheme_header_id'),
          'updated_by' => Auth::user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Marking scheme updated successfully'
        ]);
      } else {
        MarkingSchemeCourse::create([
          'gc_marking_scheme_header_id'=>$request->input('gc_marking_scheme_header_id'),
          'course_id' =>$request->input('course_id'),
          'client_id' => Auth::user()->client_id,
          'is_active' => 'y',
          'created_by' => Auth::user()->id,
        ]);

        return response()->json([
          'success' => true,
          'message' => 'Marking scheme saved successfully'
        ]);
      }
    
    } catch (\Exception $e) {
        return response()->json([
          'success' => false,
          'message' => 'Failed to save marking scheme'
        ], 500);
    }
  }

  public function create_rubric(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'course_id' => 'required',
        'tran_gc_marking_scheme_id' => 'required',
        'criterion_name' => 'required',
        'criterion_point' => 'required',
        'criterion_description' => 'required',
      ]);

      try {           
        $data = [];
        foreach ($request->criterion_name as $key => $name) {
          $data[] = [
            'course_id' => $request->course_id,
            'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
            'name' => $name,
            'points' => $request->criterion_point[$key],
            'description' => $request->criterion_description[$key],
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id,
          ];
        }

        // dd($data);
        DB::table('adm_tran_rubric')->insert($data);

        return response()->json([
          'success' => true,
          'message' => 'Rubric saved successfully',
          'redirect_url' => route('course.marking_scheme', $request->course_id)
        ]);

      } catch (\Exception $e) {
          return response()->json([
            'status' => 'error',
            'message' => 'Error saving rubric criteria: ' . $e->getMessage()
          ], 500);
      }
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_rubric.js';
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function getRubricRowTemplate(Request $request, $id)
  {
    $this->data['i'] = $request->i;
    $this->data['id'] = $id;
    return view(theme_admin.'.course.tabs.get_rubric_row_template', $this->data);
  }
}
