<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Illuminate\Support\Facades\File;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Carbon\Carbon;

use App\AnnouncementModel;
use App\Course;
use App\Terms;


class CourseAnnouncementController extends Controller
{
  public function index(Request $request, $id)
  {
    if ($request->ajax()) {
      $announcements =  DB::table('adm_tran_announcements as ca') 
                  ->join('users as u','u.id','ca.created_by')
                  ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                  ->where('ca.client_id', Auth::User()->client_id)
                  ->where('ca.course_id', $id)
                  ->where('ca.is_active', 'y')
                  ->whereRaw('CURDATE() BETWEEN ca.publish_on AND ca.expires_on')
                  

                  ->select(['announcements_id', 'ca.name as title']);
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $announcements = $announcements->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $announcements = $announcements->orderBy('cp.publish_on', 'asc');
        } else {
          $announcements = $announcements->orderBy('cp.publish_on', 'desc');
        }
      }
      $announcements = $announcements->get();
      return DataTables::of($announcements)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('student.announcement.view',$row->announcements_id).'" class="btn btn-label-primary">'.__('adminstaticword.view_announcement').'</a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['custom_js'] = 'course_announcements.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }     
}
