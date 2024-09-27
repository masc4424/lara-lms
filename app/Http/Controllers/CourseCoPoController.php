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
use Carbon\Carbon;


class CourseCoPoController extends Controller
{
  public function index(Request $request, $id)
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
      $this->data['row'] = Course::find($id);
     

      $sql_result = DB::table('courses as c')
    ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
    ->join('adm_mst_university_program_course as upc', function ($join) {
        $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
            ->where('upc.is_active', '=', 'y');
    })
    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
    ->join('adm_mst_po_account as poa', 'poa.academic_struct_id', '=', 'up.academic_struct_id')
    ->join('adm_mst_po as po', function ($join) {
        $join->on('po.po_id', '=', 'poa.po_id')
            ->where('po.is_active', '=', 'y');
    })
    ->join('adm_mst_po_program as pop', function ($join) {
        $join->on('pop.po_id', '=', 'po.po_id')
            ->on('pop.university_program_id', '=', 'up.university_program_id')
            ->where('pop.is_deleted', '=', 'n');
    })
    ->join('adm_mst_co as co', function ($join) {
        $join->on('co.mst_courses_id', '=', 'c.mst_courses_id')
            ->where('co.is_active', '=', 'y');
    })
    ->leftJoin('adm_mst_co_po as co_po', function ($join) {
        $join->on('co_po.co_id', '=', 'co.co_id')
            ->on('co_po.po_program_id', '=', 'pop.po_program_id');
    })
    ->where('c.id', '=', $id)
    ->select(
        'up.university_program_id',
        'up.academic_struct_id',
        'up.name as program_name',
        'c.id as course_id',
        'mc.mst_courses_id',
        'c.title as course_title',
        'po.name as po_name',
        'co.name as co_name',
        'co.co_id',
        'pop.po_program_id',
        'co_po.points'
    )
    ->get();

    //dd($sql_result);

    $result = array();

    foreach($sql_result as $key=>$value)
    {
      $result[$value->university_program_id]['program'][]=$value->program_name;
      $result[$value->university_program_id]['po'][]=$value->po_name;
      $result[$value->university_program_id]['co'][]=$value->co_name;
      $result[$value->university_program_id]['co_po'][$value->co_name][$value->po_name]=$value->points;
    }
    foreach($result as $key=>$value)
    {
      //dd($value);
      $result1[$key]['program'] = array_unique($result[$key]['program']);
      $result1[$key]['po'] = array_unique($result[$key]['po']);
      $result1[$key]['co'] = array_unique($result[$key]['co']);


    }
    $this->data['result1']=$result1;
    //dd($this->data['result1']);
    $this->data['result']=$result;

    $this->data['title'] = __('adminstaticword.copo');
    $this->data['custom_js'] = 'course_pages.js';
    $this->data['tab_content'] = view(view_admin.'.course.tabs.co-po', $this->data)->render();

    return view(view_admin.'.course.form', $this->data);
    }
  }

}