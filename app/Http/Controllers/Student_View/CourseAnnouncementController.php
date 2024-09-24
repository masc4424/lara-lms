<?php

namespace App\Http\Controllers\Student_view;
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

use App\Helpers\ImageHelper;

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
      //$announcements = $announcements->get();

      if($request->input('search.value')){
        $announcements = $announcements->get();
      }
      return DataTables::of($announcements)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('teacher_student_view.announcement.view',$row->announcements_id).'" class="btn btn-label-primary">'.__('adminstaticword.view_announcement').'</a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['custom_js'] = 'view_course_announcements.js';
      $this->data['tab_content'] = view(teacher_student_view.'.course.tabs.announcements', $this->data)->render();
      $this->data['parent_page_url'] = route('teacher_student_view.course.announcement',$id);
      $this->data['parent_title'] = __('adminstaticword.Student'). ' ' .__('adminstaticword.Announcements');
      return view(teacher_student_view.'.announcements.index', $this->data);
    }
  }
  public function view(Request $request, $id)
  {

    $this->data['id'] = $id;
    $this->data['row'] = AnnouncementModel::findOrFail($id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Announcements');
    $this->data['parent_title'] = __('adminstaticword.Student'). ' ' .__('adminstaticword.Announcements');
    $this->data['route_list'] = route('student.announcement.index');
    $this->data['parent_page_url'] = route('teacher_student_view.course.announcement',$this->data['row']->course_id);
    return view(teacher_student_view.'.announcements.view',$this->data);
  }

  public function download_file(Request $request, $id)
  {
    $row = AnnouncementModel::findOrFail($id);
    $this->data['row'] = $row;
  
    if(ImageHelper::file_exists_check('announcements/'.$row->announcement_file)){
    //if(file_exists(AWS_PATH.'/announcements/'.$row->announcement_file)){
      $filepath = AWS_PATH.'/announcements/'.$row->announcement_file;

    
      //return \Response::download($filepath,$row->announcement_file,$headers);
      return \Response::download($filepath,$row->announcement_file);
    }
  }     
}
