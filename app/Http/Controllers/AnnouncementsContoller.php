<?php

namespace App\Http\Controllers;


use Auth;
use DB;
use Image;
use DataTables;

use Illuminate\Http\Request;

use App\Course;


class AnnouncementsContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {



      if ($request->ajax()) {
      $pages = DB::table('adm_tran_announcements as ca')
                      ->leftJoin('users as u','u.id','ca.created_by')
                      ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                      ->leftJoin("courses as c",'c.id','ca.course_id')
                      ->leftJoin("adm_mst_program as p",'p.program_id','ca.program_id')

                      ->where('ca.client_id', Auth::User()->client_id)
                      //->where('ca.course_id', $id)
                      ->select(['announcements_id', 'ca.course_id', 'ca.name as title', 'ca.description','ca.is_active', 's.name as section_name'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by,p.name as program,c.title as course");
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

      //dd($pages);
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->announcements_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
               
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
      } 
      else {
       
        $this->data['title'] = __('adminstaticword.Announcements');


        return view(view_admin.'.announcements.index',$this->data);
      }

      
    }

}